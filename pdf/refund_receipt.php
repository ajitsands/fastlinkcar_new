<?php
error_reporting(0);
ini_set('display_errors', 0);
session_start();
if (file_exists('vendor/autoload.php')) {
    require_once 'vendor/autoload.php';
}

function loadEnv($path) {
    if (!file_exists($path)) return;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $_ENV[trim($name)] = trim($value, " \t\n\r\0\x0B\"'");
        }
    }
}
loadEnv(__DIR__ . '/../.env');

require_once '../model/db_connection/pdo_db_connection.php';

if (isset($_ENV['APP_TIMEZONE'])) {
    date_default_timezone_set($_ENV['APP_TIMEZONE']);
}

$id = $_GET['id'] ?? 0;
if (!$id) {
    die("Invalid ID");
}

$db = new ClassDatabaseConnection();
$pdo = $db->pdo;

$stmt = $pdo->prepare("
    SELECT r.*, c.customer_name, c.customer_mobile, c.customer_cr_cpr, c.customer_addr,
           comp.company_name, comp.company_logo, comp.ids AS resolved_company_id,
           COALESCE(NULLIF(u_prep.profile_name, ''), u_prep.user_name, '') AS prepared_by_name,
           COALESCE(NULLIF(u_app.profile_name, ''), u_app.user_name, '') AS approved_by_name
    FROM tbl_refund_requests r
    LEFT JOIN customer_details c ON r.customer_code = c.customer_id
    LEFT JOIN tbl_company comp ON SUBSTRING_INDEX(r.refund_no, '/', 1) = comp.company_code
    LEFT JOIN tbl_users u_prep ON r.created_by = u_prep.user_id
    LEFT JOIN tbl_users u_app ON r.approved_by = u_app.user_id
    WHERE r.id = ?
");
$stmt->execute([$id]);
$refund = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$refund) {
    die("Refund not found.");
}

$agreement_no = $refund['agreement_no'];

$stmtContract = $pdo->prepare("SELECT service_start_date_time, return_date, km_used, vechile_details, vehicle_no, company_id FROM tbl_vehicle_rentout_contracts WHERE agreement_no = ?");
$stmtContract->execute([$agreement_no]);
$contract = $stmtContract->fetch(PDO::FETCH_ASSOC);
if ($contract) {
    $contract['vechile_details'] = json_decode($contract['vechile_details'], true);
}

$stmtLedgerSum = $pdo->prepare("SELECT SUM(debit) as total_debit, SUM(credit) as total_credit FROM tbl_customer_ledger WHERE booking_no = ? OR agreement_no = ? OR ref_no = ?");
$stmtLedgerSum->execute([$agreement_no, $agreement_no, $agreement_no]);
$ledger_sum = $stmtLedgerSum->fetch(PDO::FETCH_ASSOC);

$totalPaid = $ledger_sum ? floatval($ledger_sum['total_credit'] ?? 0) : 0;
$totalCharged = $ledger_sum ? floatval($ledger_sum['total_debit'] ?? 0) : 0;
$balance = $totalPaid - $totalCharged;

$make = '';
$model = '';
$vehicleColor = 'N/A';
$chassisNo = 'N/A';
if ($contract && isset($contract['vechile_details'])) {
    $make = $contract['vechile_details']['make'] ?? $contract['vechile_details']['brand'] ?? $contract['vechile_details']['brand_name'] ?? '';
    $model = $contract['vechile_details']['model_name'] ?? $contract['vechile_details']['model'] ?? '';
    $vehicleColor = $contract['vechile_details']['vehicle_color'] ?? $contract['vechile_details']['color'] ?? 'N/A';
    $chassisNo = $contract['vechile_details']['chassis_number'] ?? $contract['vechile_details']['chassis_no'] ?? 'N/A';
}
$vehicleName = trim($make . ' ' . $model) ?: 'N/A';

require_once __DIR__ . '/print_settings_helper.php';
$resolvedCompanyId = $refund['resolved_company_id'] ?? ($contract['company_id'] ?? null);
$printSettings = getPrintSettings(null, $resolvedCompanyId);

class AA_RefundReceipt_PDF extends TCPDF {
    public $printSettings = [];

    public function Header() {
        $ps = $this->printSettings;
        $accentRgb = $ps['accent_rgb'] ?? [27, 61, 148];
        $logo_file = !empty($ps['show_logo']) ? ($ps['logo_abs_path'] ?? '') : '';

        if ($logo_file !== '' && file_exists($logo_file)) {
            $this->Image($logo_file, 10, 5, 0, 19, '', '', 'T', false, 300, '', false, false, 0, false, false, false);
        }

        $this->SetXY(10, 5);
        $this->SetTextColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
        $this->SetFont('dejavusans', 'B', 12);
        $this->Cell(0, 5.5, strtoupper($ps['company_name'] ?? 'FAST LINK'), 0, 1, 'R');

        if (!empty($ps['company_name_ar'])) {
            $this->SetFont('dejavusans', 'B', 9.5);
            $this->Cell(0, 4.5, $ps['company_name_ar'], 0, 1, 'R');
        }

        $this->SetTextColor(70, 70, 70);
        $this->SetFont('dejavusans', '', 7.8);
        if (!empty($ps['header_subtitle'])) {
            $this->Cell(0, 3.8, $ps['header_subtitle'], 0, 1, 'R');
        }
        $addrLine = trim((string)($ps['header_address'] ?? ''));
        if ($addrLine !== '') {
            $this->Cell(0, 3.8, str_replace(["\r", "\n"], ' ', $addrLine), 0, 1, 'R');
        }
        $contactParts = [];
        if (!empty($ps['header_phone'])) $contactParts[] = 'Tel: ' . $ps['header_phone'];
        if (!empty($ps['header_email'])) $contactParts[] = 'Email: ' . $ps['header_email'];
        if (!empty($ps['header_website'])) $contactParts[] = $ps['header_website'];
        if (!empty($contactParts)) {
            $this->Cell(0, 3.8, implode('  |  ', $contactParts), 0, 1, 'R');
        }

        $this->SetDrawColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
        $this->SetLineWidth(0.5);
        $this->Line(10, 30, 200, 30);
    }

    public function Footer() {
        $ps = $this->printSettings;
        $showFooter = !isset($ps['show_footer']) || !empty($ps['show_footer']);
        $accentRgb = $ps['accent_rgb'] ?? [27, 61, 148];

        $this->SetY(-24);
        $y = $this->GetY();
        $this->SetDrawColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
        $this->SetLineWidth(0.4);
        $this->Line(10, $y, 200, $y);
        if ($showFooter) {
            $footerText = trim((string)($ps['footer_text'] ?? ''));
            $footerTextAr = trim((string)($ps['footer_text_ar'] ?? ''));
            $footerNote = trim((string)($ps['footer_note'] ?? ''));
            $curY = $y + 1.5;
            if ($footerText !== '') {
                $this->SetXY(10, $curY);
                $this->SetFont('dejavusans', 'B', 8);
                $this->SetTextColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
                $this->Cell(190, 4, $footerText, 0, 1, 'C');
                $curY = $this->GetY();
            }
            if ($footerTextAr !== '') {
                $this->SetXY(10, $curY);
                $this->SetFont('dejavusans', '', 7.8);
                $this->SetTextColor(80, 90, 105);
                $this->Cell(190, 3.8, $footerTextAr, 0, 1, 'C');
                $curY = $this->GetY();
            }
            if ($footerNote !== '') {
                $this->SetXY(10, $curY);
                $this->SetFont('dejavusans', '', 7.2);
                $this->SetTextColor(100, 116, 139);
                $this->Cell(190, 3.6, $footerNote, 0, 1, 'C');
            }
        }
        $this->SetY(-8);
        $this->SetFont('dejavusans', '', 7.5);
        $this->SetTextColor(100, 116, 139);
        $this->Cell(0, 4, 'Page ' . $this->getAliasNumPage() . ' of ' . $this->getAliasNbPages(), 0, 0, 'C');
    }
}

$pdf = new AA_RefundReceipt_PDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->printSettings = $printSettings;
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetTitle('Refund Receipt ' . $refund['refund_no']);
$pdf->SetMargins(10, 33, 10);
$pdf->SetHeaderMargin(5);
$pdf->SetFooterMargin(24);
$pdf->SetAutoPageBreak(TRUE, 26);
$pdf->AddPage();
$pdf->SetFont('dejavusans', '', 8.5);

$printAccent = $printSettings['accent_color'] ?? '#1b3d94';

$fmtRefundDate = !empty($refund['date']) ? date('d M Y', strtotime($refund['date'])) : 'N/A';
$fmtStartDate = !empty($contract['service_start_date_time']) ? date('d M Y, H:i', strtotime($contract['service_start_date_time'])) : 'N/A';
$fmtReturnDate = (!empty($contract['return_date']) && $contract['return_date'] !== '0000-00-00 00:00:00') ? date('d M Y, H:i', strtotime($contract['return_date'])) : 'N/A';
$sealAbs = !empty($printSettings['seal_abs_path']) && file_exists($printSettings['seal_abs_path']) ? $printSettings['seal_abs_path'] : '';
$sigAbs  = !empty($printSettings['signature_abs_path']) && file_exists($printSettings['signature_abs_path']) ? $printSettings['signature_abs_path'] : '';
$reasonText = trim((string)($refund['reason'] ?? ''));

$html = '
<style>
    table { width: 100%; border-collapse: collapse; }
    .bold { font-weight: bold; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .header-bg { background-color: ' . $printAccent . '; color: #ffffff; }
    .bordered td, .bordered th { border: 1px solid #cbd5e1; }
</style>

<!-- 8mm ACCENT BANNER -->
<table cellpadding="4" cellspacing="0" width="100%">
    <tr class="header-bg">
        <td class="text-center bold" style="font-size: 10pt; letter-spacing: 1.5px; height: 8mm; line-height: 1.2;">REFUND RECEIPT</td>
    </tr>
</table>

<!-- 2-COLUMN BORDERLESS METADATA -->
<table cellpadding="2" border="0" width="100%" style="font-size: 8.2pt; margin-top: 6px;">
    <tr>
        <td width="56%" valign="top">
            <table cellpadding="1.5" border="0" width="100%">
                <tr><td width="28%" class="bold" style="color:#1e293b;">Customer</td><td width="4%" class="bold">:</td><td width="68%" class="bold" style="color:#0f172a;">' . htmlspecialchars(strtoupper($refund['customer_name'] ?? 'N/A')) . '</td></tr>
                <tr><td class="bold" style="color:#1e293b;">Customer Code</td><td class="bold">:</td><td>' . htmlspecialchars($refund['customer_code'] ?? 'N/A') . '</td></tr>
                <tr><td class="bold" style="color:#1e293b;">Tel / Mobile</td><td class="bold">:</td><td>' . htmlspecialchars($refund['customer_mobile'] ?? 'N/A') . '</td></tr>
                <tr><td class="bold" style="color:#1e293b;">CPR / CR</td><td class="bold">:</td><td>' . htmlspecialchars($refund['customer_cr_cpr'] ?? 'N/A') . '</td></tr>
                <tr><td class="bold" style="color:#1e293b;">Address</td><td class="bold">:</td><td>' . nl2br(htmlspecialchars($refund['customer_addr'] ?? 'N/A')) . '</td></tr>
            </table>
        </td>
        <td width="44%" valign="top">
            <table cellpadding="1.5" border="0" width="100%">
                <tr><td width="40%" class="bold text-right" style="color:' . $printAccent . ';">Refund No</td><td width="5%" class="bold text-center">:</td><td width="55%" class="bold" style="color:#0f172a;">' . htmlspecialchars($refund['refund_no']) . '</td></tr>
                <tr><td class="bold text-right" style="color:' . $printAccent . ';">Refund Date</td><td class="bold text-center">:</td><td>' . htmlspecialchars($fmtRefundDate) . '</td></tr>
                <tr><td class="bold text-right" style="color:' . $printAccent . ';">Status</td><td class="bold text-center">:</td><td class="bold">' . htmlspecialchars($refund['status']) . '</td></tr>
                <tr><td class="bold text-right" style="color:' . $printAccent . ';">Refund Mode</td><td class="bold text-center">:</td><td>' . htmlspecialchars($refund['refund_mode'] ?? 'Cash') . '</td></tr>
                <tr><td class="bold text-right" style="color:' . $printAccent . ';">Agreement No</td><td class="bold text-center">:</td><td class="bold">' . htmlspecialchars($refund['agreement_no'] ?? 'N/A') . '</td></tr>
            </table>
        </td>
    </tr>
</table>

<!-- AGREEMENT & VEHICLE DETAILS | FINANCIAL SUMMARY (BHD) -->
<table class="bordered" cellpadding="4" cellspacing="0" width="100%" style="font-size: 8pt; margin-top: 8px;">
    <tr class="header-bg">
        <th width="55%" class="bold" align="left">AGREEMENT &amp; VEHICLE DETAILS</th>
        <th width="45%" class="bold" align="left" colspan="2">FINANCIAL SUMMARY (BHD)</th>
    </tr>
    <tr style="background-color: #ffffff;">
        <td width="55%"><strong>Vehicle:</strong> ' . htmlspecialchars($vehicleName) . ' (' . htmlspecialchars($contract['vehicle_no'] ?? 'N/A') . ')</td>
        <td width="27%"><strong>Total Payable:</strong></td>
        <td width="18%" class="text-right">' . number_format($totalCharged, 3) . '</td>
    </tr>
    <tr style="background-color: #f8fafc;">
        <td><strong>Chassis No:</strong> ' . htmlspecialchars($chassisNo) . ' &nbsp;|&nbsp; <strong>Color:</strong> ' . htmlspecialchars($vehicleColor) . '</td>
        <td><strong>Total Paid:</strong></td>
        <td class="text-right">' . number_format($totalPaid, 3) . '</td>
    </tr>
    <tr style="background-color: #ffffff;">
        <td><strong>Rentout Date:</strong> ' . htmlspecialchars($fmtStartDate) . '</td>
        <td><strong>Net Balance:</strong></td>
        <td class="text-right">' . number_format($balance, 3) . '</td>
    </tr>
    <tr style="background-color: #f8fafc;">
        <td><strong>Return Date:</strong> ' . htmlspecialchars($fmtReturnDate) . ' &nbsp;|&nbsp; <strong>KM Used:</strong> ' . htmlspecialchars($contract['km_used'] ?? '0') . '</td>
        <td style="background-color:#eef3fc; color:' . $printAccent . ';" class="bold">REFUND AMOUNT (BHD):</td>
        <td style="background-color:#eef3fc; color:' . $printAccent . ';" class="text-right bold">' . number_format((float)$refund['amount'], 3) . '</td>
    </tr>
</table>';

if ($reasonText !== '') {
    $html .= '
    <table class="bordered" cellpadding="4" cellspacing="0" width="100%" style="font-size: 8pt; margin-top: 8px;">
        <tr style="background-color: #f4f7ff;">
            <td style="color:#0f172a;"><strong style="color:' . $printAccent . ';">Reason / Remarks:</strong> ' . nl2br(htmlspecialchars($reasonText)) . '</td>
        </tr>
    </table>';
}

$sealHtml = $sealAbs !== '' ? '<img src="' . htmlspecialchars($sealAbs) . '" height="48">' : '&nbsp;';
$sigHtml  = ($refund['status'] === 'Approved' && $sigAbs !== '') ? '<img src="' . htmlspecialchars($sigAbs) . '" height="42">' : '&nbsp;';

$html .= '
<table cellpadding="3" border="0" width="100%" style="font-size: 8.2pt; margin-top: 22px;">
    <tr>
        <td width="34%" class="text-center" valign="bottom">
            <div style="height:44px;">&nbsp;</div>
            <span class="bold">' . htmlspecialchars($refund['prepared_by_name'] ?? '') . '</span><br>
            <span style="color:#94a3b8;">__________________________</span><br>
            <strong>Prepared By</strong>
        </td>
        <td width="32%" class="text-center" valign="bottom">
            ' . $sealHtml . '<br>
            <strong style="color:#475569; font-size:7.5pt;">Company Seal</strong>
        </td>
        <td width="34%" class="text-center" valign="bottom">
            ' . $sigHtml . '<br>
            <span class="bold">' . ($refund['status'] === 'Approved' ? htmlspecialchars($refund['approved_by_name'] ?? '') : '') . '</span><br>
            <span style="color:#94a3b8;">__________________________</span><br>
            <strong>Approved By</strong>
        </td>
    </tr>
</table>
';

$pdf->writeHTML($html, true, false, true, false, '');
while (ob_get_level() > 0) {
    ob_end_clean();
}
$pdf->Output('Refund_Receipt_' . $refund['refund_no'] . '.pdf', 'I');
?>
