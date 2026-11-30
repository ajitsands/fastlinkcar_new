<?php
ob_start();
error_reporting(0);
ini_set('display_errors', 0);

if (!extension_loaded('curl')) {
    $curl_constants = [
        'CURLOPT_CONNECTTIMEOUT', 'CURLOPT_TIMEOUT', 'CURLOPT_MAXREDIRS',
        'CURLOPT_FOLLOWLOCATION', 'CURLOPT_URL', 'CURLOPT_RETURNTRANSFER',
        'CURLOPT_SSL_VERIFYPEER', 'CURLOPT_SSL_VERIFYHOST', 'CURLOPT_USERAGENT',
        'CURLINFO_HTTP_CODE', 'CURLOPT_HTTPGET', 'CURLOPT_POST', 'CURLOPT_POSTFIELDS',
        'CURLOPT_PROTOCOLS', 'CURLPROTO_HTTPS', 'CURLPROTO_HTTP', 'CURLPROTO_FTP',
        'CURLPROTO_FTPS', 'CURLOPT_FAILONERROR'
    ];
    foreach ($curl_constants as $c) {
        if (!defined($c)) define($c, 1);
    }
}

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
} elseif (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
} else {
    require_once 'vendor/autoload.php';
}

define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
define('DB_USER', $_ENV['DB_USER'] ?? 'root');
define('DB_PASS', $_ENV['DB_PASS'] ?? '');
define('DB_NAME', $_ENV['DB_NAME'] ?? 'sandsl23_aa_car_rental');

if (isset($_ENV['APP_TIMEZONE'])) {
    date_default_timezone_set($_ENV['APP_TIMEZONE']);
}

$key = "AA_CAR_RENTAL_SECRET_KEY_2026";
if (!isset($_GET['token'])) {
    die("Invalid token");
}

$token = $_GET['token'];
$remainder = strlen($token) % 4;
if ($remainder) {
    $token .= str_repeat('=', 4 - $remainder);
}
$combined = base64_decode(strtr($token, '-_', '+/'));
$iv_length = openssl_cipher_iv_length('aes-256-cbc');
$iv = substr($combined, 0, $iv_length);
$encrypted = substr($combined, $iv_length);
$memo_no = trim((string)openssl_decrypt($encrypted, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv));

mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli && !$mysqli->connect_error) {
    $mysqli->set_charset('utf8mb4');
}

$sample_mode = (!$mysqli || $mysqli->connect_error);
$data = null;
if (!$sample_mode && $memo_no !== '') {
    $stmt = $mysqli->prepare("
        SELECT ev.*, c.company_name AS c_company_name, c.company_logo
        FROM expensevoucher ev
        LEFT JOIN tbl_company c ON ev.company_id = c.ids
        WHERE TRIM(ev.expensevoucher_no) = ?
        LIMIT 1
    ");
    if ($stmt) {
        $stmt->bind_param("s", $memo_no);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
    }
}

if (!$data) {
    die("Expense Voucher not found or invalid token.");
}

$items = is_string($data['items']) ? json_decode($data['items'], true) : $data['items'];
if (!is_array($items)) {
    $items = [];
}

require_once __DIR__ . '/print_settings_helper.php';
$printSettings = getPrintSettings($mysqli ?? null, $data['company_id'] ?? null);

class AA_ExpenseVoucher_PDF extends TCPDF {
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

$pdf = new AA_ExpenseVoucher_PDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->printSettings = $printSettings;
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetTitle('Expense Voucher ' . $data['expensevoucher_no']);
$pdf->SetMargins(10, 33, 10);
$pdf->SetHeaderMargin(5);
$pdf->SetFooterMargin(24);
$pdf->SetAutoPageBreak(TRUE, 26);
$pdf->AddPage();
$pdf->SetFont('dejavusans', '', 8.5);

$printAccent = $printSettings['accent_color'] ?? '#1b3d94';
$evDate = !empty($data['expensevoucher_date']) ? date('d M Y', strtotime($data['expensevoucher_date'])) : '-';
$payMode = $data['expensevoucher_payment_type'] ?? 'Cash';
$chqRef = trim((string)($data['expensevoucher_cheque_ref_no'] ?? ''));
$chqDate = (!empty($data['expensevoucher_cheque_date']) && $data['expensevoucher_cheque_date'] !== '0000-00-00')
    ? date('d M Y', strtotime($data['expensevoucher_cheque_date'])) : '';
$notesText = trim((string)($data['expensevoucher_notes'] ?? ''));

$html = '
<style>
    table { width: 100%; border-collapse: collapse; }
    .bold { font-weight: bold; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .header-bg { background-color: ' . $printAccent . '; color: #ffffff; }
    .bordered td { border: 1px solid #cbd5e1; }
    .bordered th { border: 1px solid ' . $printAccent . '; color: #ffffff; }
</style>

<!-- 8mm ACCENT BANNER -->
<table cellpadding="4" cellspacing="0" width="100%">
    <tr class="header-bg">
        <td class="text-center bold" style="font-size: 10pt; letter-spacing: 1.5px; height: 8mm; line-height: 1.2;">EXPENSE VOUCHER</td>
    </tr>
</table>

<!-- 2-COLUMN BORDERLESS METADATA -->
<table cellpadding="2" border="0" width="100%" style="font-size: 8pt; margin-top: 6px;">
    <tr>
        <td width="56%" valign="top">
            <table cellpadding="1.5" border="0" width="100%">
                <tr><td width="24%" class="bold" style="color:#1e293b;">Payee / Cust.</td><td width="4%" class="bold">:</td><td width="72%" class="bold" style="color:#0f172a;">' . htmlspecialchars(strtoupper($data['customer_name'] ?? '-')) . '</td></tr>
                <tr><td class="bold" style="color:#1e293b;">Tel / Email</td><td class="bold">:</td><td>' . htmlspecialchars(($data['customer_phone'] ?? '-') . (!empty($data['customer_email']) ? ' | ' . $data['customer_email'] : '')) . '</td></tr>
                <tr><td class="bold" style="color:#1e293b;">CPR / CR</td><td class="bold">:</td><td>' . htmlspecialchars($data['customer_cpr_cr'] ?? '-') . '</td></tr>
                <tr><td class="bold" style="color:#1e293b;">Vehicle</td><td class="bold">:</td><td>' . htmlspecialchars(trim(($data['model_names'] ?? '') . (!empty($data['vehicle_no']) ? ' (' . $data['vehicle_no'] . ')' : '')) ?: '-') . '</td></tr>
                <tr><td class="bold" style="color:#1e293b;">Address</td><td class="bold">:</td><td>' . nl2br(htmlspecialchars($data['customer_address'] ?? '-')) . '</td></tr>
            </table>
        </td>
        <td width="44%" valign="top">
            <table cellpadding="1.5" border="0" width="100%">
                <tr><td width="40%" class="bold text-right" style="color:' . $printAccent . ';">Voucher No</td><td width="5%" class="bold text-center">:</td><td width="55%" class="bold" style="color:#0f172a;">' . htmlspecialchars($data['expensevoucher_no']) . '</td></tr>
                <tr><td class="bold text-right" style="color:' . $printAccent . ';">Voucher Date</td><td class="bold text-center">:</td><td>' . htmlspecialchars($evDate) . '</td></tr>
                <tr><td class="bold text-right" style="color:' . $printAccent . ';">Payment Mode</td><td class="bold text-center">:</td><td class="bold">' . htmlspecialchars(strtoupper($payMode)) . '</td></tr>' .
                ($chqRef !== '' ? '<tr><td class="bold text-right" style="color:' . $printAccent . ';">Cheque / Ref</td><td class="bold text-center">:</td><td>' . htmlspecialchars($chqRef . ($chqDate !== '' ? ' (' . $chqDate . ')' : '')) . '</td></tr>' : '') . '
                <tr><td class="bold text-right" style="color:' . $printAccent . ';">Agreement No</td><td class="bold text-center">:</td><td class="bold">' . htmlspecialchars($data['agreement_no'] ?: '-') . '</td></tr>
            </table>
        </td>
    </tr>
</table>

<!-- ZEBRA-STRIPED ITEMS TABLE -->
<table class="bordered" cellpadding="4" cellspacing="0" width="100%" style="font-size: 7.8pt; margin-top: 7px;">
    <thead>
        <tr class="header-bg bold">
            <th width="6%" align="center">No</th>
            <th width="44%" align="left">Item / Description</th>
            <th width="10%" align="center">Qty</th>
            <th width="14%" align="right">Unit Price (BHD)</th>
            <th width="10%" align="center">VAT %</th>
            <th width="16%" align="right">Total (BHD)</th>
        </tr>
    </thead>
    <tbody>';

foreach ($items as $idx => $item) {
    $bg = ($idx % 2 === 1) ? 'background-color:#f8fafc;' : 'background-color:#ffffff;';
    $html .= '
        <tr style="' . $bg . '">
            <td width="6%" class="text-center">' . ($idx + 1) . '</td>
            <td width="44%">' . htmlspecialchars($item['item_name'] ?? '') . '</td>
            <td width="10%" class="text-center">' . htmlspecialchars($item['qty'] ?? '1') . '</td>
            <td width="14%" class="text-right">' . number_format((float)($item['price'] ?? 0), 3) . '</td>
            <td width="10%" class="text-center">' . number_format((float)($item['vat'] ?? 0), 1) . '%</td>
            <td width="16%" class="text-right bold">' . number_format((float)($item['total'] ?? 0), 3) . '</td>
        </tr>';
}

$discAmt = (float)($data['total_discount_amount'] ?? 0);
$html .= '
    </tbody>
</table>

<!-- COMPACT TOTALS SUMMARY -->
<table cellpadding="0" cellspacing="0" border="0" width="100%" style="margin-top: 6px;">
    <tr>
        <td width="54%" valign="top">' .
            ($notesText !== '' ? '<div style="border:1px solid #cbd5e1; background:#f4f7ff; padding:6px; font-size:7.8pt;"><strong style="color:' . $printAccent . ';">Notes:</strong><br>' . nl2br(htmlspecialchars($notesText)) . '</div>' : '&nbsp;') . '
        </td>
        <td width="4%"></td>
        <td width="42%" valign="top">
            <table class="bordered" cellpadding="3.5" cellspacing="0" width="100%" style="font-size: 7.8pt;">
                <tr style="background:#ffffff;">
                    <td width="55%" class="bold text-right">Items Subtotal</td>
                    <td width="45%" class="text-right">' . number_format((float)($data['allItemSubtotal'] ?? $data['subtotal'] ?? 0), 3) . '</td>
                </tr>' .
                ($discAmt > 0 ? '
                <tr style="background:#f8fafc; color:#b91c1c;">
                    <td class="bold text-right">Discount</td>
                    <td class="text-right">-' . number_format($discAmt, 3) . '</td>
                </tr>
                <tr style="background:#ffffff;">
                    <td class="bold text-right">After Discount</td>
                    <td class="text-right">' . number_format((float)($data['after_discount_amount'] ?? 0), 3) . '</td>
                </tr>' : '') . '
                <tr style="background:#f8fafc;">
                    <td class="bold text-right">VAT Total</td>
                    <td class="text-right">' . number_format((float)($data['vat_total'] ?? 0), 3) . '</td>
                </tr>
                <tr class="header-bg bold" style="font-size:8.5pt;">
                    <td class="text-right" style="color:#ffffff;">NET TOTAL (BHD)</td>
                    <td class="text-right" style="color:#ffffff;">' . number_format((float)($data['grand_total'] ?? 0), 3) . '</td>
                </tr>
            </table>
        </td>
    </tr>
</table>';

$pdf->writeHTML($html, true, false, true, false, '');

// Page-break-guarded Signature, Seal & Customer Acceptance Block
if ($pdf->GetY() > ($pdf->getPageHeight() - 62)) {
    $pdf->AddPage();
}

$compSigPath = !empty($data['company_signature']) ? dirname(__DIR__) . '/' . ltrim($data['company_signature'], '/') : '';
$custSigPath = !empty($data['customer_signature']) ? dirname(__DIR__) . '/' . ltrim($data['customer_signature'], '/') : '';
$psSealPath  = !empty($printSettings['seal_abs_path']) ? $printSettings['seal_abs_path'] : '';
$psSigPath   = !empty($printSettings['signature_abs_path']) ? $printSettings['signature_abs_path'] : '';

$compSigImg = ($compSigPath !== '' && file_exists($compSigPath)) ? $compSigPath : (($psSigPath !== '' && file_exists($psSigPath)) ? $psSigPath : '');
$custSigImg = ($custSigPath !== '' && file_exists($custSigPath)) ? $custSigPath : '';
$sealImg    = ($psSealPath !== '' && file_exists($psSealPath)) ? $psSealPath : '';

$compSignerLabel = trim((string)($data['company_sign_name'] ?: ($data['user_name'] ?? 'Authorized Signatory')));
$custSignerLabel = trim((string)($data['customer_sign_name'] ?: ($data['customer_name'] ?? 'Customer')));

$sigHtml = '
<table cellpadding="3" border="0" width="100%" style="font-size: 8pt; margin-top: 14px;">
    <tr>
        <td width="34%" class="text-center" valign="bottom">
            ' . ($compSigImg !== '' ? '<img src="' . htmlspecialchars($compSigImg) . '" height="38">' : '<div style="height:38px;">&nbsp;</div>') . '<br>
            <span style="color:#94a3b8;">__________________________</span><br>
            <strong style="color:#0f172a;">Authorized Signature</strong><br>
            <span style="font-size:7.3pt; color:#475569;">' . htmlspecialchars($compSignerLabel) . '</span>
        </td>
        <td width="32%" class="text-center" valign="bottom">
            ' . ($sealImg !== '' ? '<img src="' . htmlspecialchars($sealImg) . '" height="44">' : '<div style="height:44px;">&nbsp;</div>') . '<br>
            <strong style="color:#475569; font-size:7.5pt;">Company Seal</strong>
        </td>
        <td width="34%" class="text-center" valign="bottom">
            ' . ($custSigImg !== '' ? '<img src="' . htmlspecialchars($custSigImg) . '" height="38">' : '<div style="height:38px;">&nbsp;</div>') . '<br>
            <span style="color:#94a3b8;">__________________________</span><br>
            <strong style="color:#0f172a;">Customer Acceptance</strong><br>
            <span style="font-size:7.3pt; color:#475569;">' . htmlspecialchars($custSignerLabel) . '</span>
        </td>
    </tr>
</table>';

$pdf->writeHTML($sigHtml, true, false, true, false, '');

while (ob_get_level() > 0) {
    ob_end_clean();
}

$pdf->Output('ExpenseVoucher_' . $data['expensevoucher_no'] . '.pdf', 'I');
