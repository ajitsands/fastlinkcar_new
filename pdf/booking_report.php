<?php
ob_start();
error_reporting(0);

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
} elseif (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
} elseif (file_exists(__DIR__ . '/../envfiles/vendor/autoload.php')) {
    require_once __DIR__ . '/../envfiles/vendor/autoload.php';
}
if (!class_exists('TCPDF') && file_exists(__DIR__ . '/vendor/tecnickcom/tcpdf/tcpdf.php')) {
    require_once __DIR__ . '/vendor/tecnickcom/tcpdf/tcpdf.php';
}

require_once __DIR__ . '/print_settings_helper.php';

$db = new CommonPDOModel();
$pdo = $db->varDBPDO;

$booking_ref = trim((string)($_GET['booking_ref'] ?? ''));
if ($booking_ref === '') {
    die("Invalid Booking Reference.");
}

$stmt = $pdo->prepare("
    SELECT b.*, c.company_name
    FROM tbl_vehicle_bookings b
    LEFT JOIN tbl_company c ON b.company_id = c.ids
    WHERE b.booking_no = ?
    LIMIT 1
");
$stmt->execute([$booking_ref]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    die("Booking not found.");
}

$stmtE = $pdo->prepare("
    SELECT b.*, v.chassis_number, v.vehicle_year, v.vehicle_color, cat.category_name
    FROM tbl_vehicle_bookings b
    LEFT JOIN tbl_vehicles v ON b.vehicle_id = v.ids
    LEFT JOIN tbl_vehicle_category cat ON v.category_id = cat.ids
    WHERE b.booking_no = ?
    ORDER BY b.ids ASC
");
$stmtE->execute([$booking_ref]);
$entries = $stmtE->fetchAll(PDO::FETCH_ASSOC);

$custDetails = json_decode((string)($booking['customer_details_json'] ?? '{}'), true) ?: [];
$companyId = !empty($booking['company_id']) ? (int)$booking['company_id'] : 1;
$ps = getPrintSettings(null, $companyId);

class AA_BookingReport_PDF extends TCPDF
{
    public $ps = [];

    public function Header()
    {
        $pageWidth = $this->getPageWidth();
        $ps = $this->ps;
        $accentRgb = $ps['accent_rgb'] ?? [27, 61, 148];

        // Left: Logo (if show_logo) + Company Name + Subtitle + Address from PrintFormatMaster
        $yLeft = 5;
        $logoPath = !empty($ps['show_logo']) ? ($ps['logo_abs_path'] ?? '') : '';
        if (!empty($ps['show_logo']) && ($logoPath === '' || !file_exists($logoPath))) {
            $fallback = dirname(__DIR__) . '/assets/img/logo_new/fastlinklogoblue.png';
            if (file_exists($fallback)) {
                $logoPath = $fallback;
            }
        }
        if (!empty($ps['show_logo']) && $logoPath !== '' && file_exists($logoPath)) {
            $this->Image($logoPath, 10, 4, 28, 0, '');
            $yLeft = max(17.5, $this->getImageRBY() + 0.8);
        }

        $this->SetTextColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
        $this->SetFont('helvetica', 'B', 8);
        $this->SetXY(10, $yLeft);
        $this->Cell(85, 3.8, strtoupper($ps['company_name'] ?? 'FAST LINK'), 0, 1, 'L');
        $yLeft += 3.8;

        if (!empty($ps['header_subtitle'])) {
            $this->SetTextColor(25, 25, 25);
            $this->SetFont('helvetica', 'BI', 7.3);
            $this->SetXY(10, $yLeft);
            $this->Cell(85, 3.5, $ps['header_subtitle'], 0, 1, 'L');
            $yLeft += 3.6;
        }
        if (!empty($ps['header_address'])) {
            $this->SetFont('helvetica', '', 7.2);
            $this->SetTextColor(40, 40, 40);
            $this->SetXY(10, $yLeft);
            $this->MultiCell(85, 3.4, $ps['header_address'], 0, 'L', false, 1);
        }

        // Center: BOOKING REPORT in brand color with underline
        $this->SetTextColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
        $this->SetFont('helvetica', 'B', 12);
        $this->SetDrawColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
        $this->SetLineWidth(0.45);
        $this->SetXY(75, 9);
        $this->Cell(60, 7, 'BOOKING REPORT', 'B', 1, 'C');

        // Right: TEL + stacked phone numbers + email/website + Page X of Y from PrintFormatMaster
        $this->SetTextColor(25, 25, 25);
        $this->SetFont('helvetica', '', 7.5);
        $yPos = 6;
        if (!empty($ps['header_phone'])) {
            $phones = array_values(array_filter(array_map('trim', explode(',', $ps['header_phone']))));
            $this->SetFont('helvetica', 'B', 7.5);
            $this->SetXY($pageWidth - 48, $yPos);
            $this->Cell(12, 3.6, 'TEL :', 0, 0, 'R');
            $this->SetFont('helvetica', '', 7.5);
            $phoneText = '';
            $cnt = count($phones);
            foreach ($phones as $idx => $ph) {
                $phoneText .= $ph . ($idx < $cnt - 1 ? ",\n" : '');
            }
            $this->SetXY($pageWidth - 36, $yPos);
            $this->MultiCell(26, 3.6, $phoneText, 0, 'R', false, 1);
            $yPos = $this->GetY() + 1.0;
        }
        if (!empty($ps['header_email'])) {
            $this->SetXY($pageWidth - 65, $yPos);
            $this->Cell(55, 3.4, $ps['header_email'], 0, 1, 'R');
            $yPos += 3.6;
        }
        if (!empty($ps['header_website'])) {
            $this->SetXY($pageWidth - 65, $yPos);
            $this->Cell(55, 3.4, $ps['header_website'], 0, 1, 'R');
            $yPos += 3.6;
        }
        $this->SetXY($pageWidth - 45, $yPos);
        $this->Cell(35, 3.6, 'Page ' . $this->getAliasNumPage() . ' of ' . $this->getAliasNbPages(), 0, 1, 'R');

        $this->SetDrawColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
        $this->SetLineWidth(0.45);
        $this->Line(10, 36.5, $pageWidth - 10, 36.5);
    }

    public function Footer()
    {
        $ps = $this->ps;
        $this->SetY(-13);
        $this->SetFont('helvetica', 'I', 7.5);
        $this->SetTextColor(90, 90, 90);
        $parts = [];
        if (!empty($ps['show_footer'])) {
            if (!empty($ps['footer_text'])) {
                $parts[] = $ps['footer_text'];
            }
            if (!empty($ps['footer_note'])) {
                $parts[] = $ps['footer_note'];
            }
        }
        $parts[] = 'Page ' . $this->getAliasNumPage() . ' of ' . $this->getAliasNbPages();
        $this->Cell(0, 8, implode('   |   ', $parts), 0, false, 'C');
    }
}

$pdf = new AA_BookingReport_PDF('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->ps = $ps;
$pdf->SetCreator('Fastlink Car Rental');
$pdf->SetTitle('Booking Report - ' . $booking['booking_no']);
$pdf->SetMargins(10, 38, 10);
$pdf->SetHeaderMargin(5);
$pdf->SetFooterMargin(10);
$pdf->SetAutoPageBreak(true, 14);
$pdf->AddPage('P', 'A4');

$primaryRgb = $ps['accent_rgb'] ?? ($ps['primary_rgb'] ?? [27, 61, 148]);
$primaryHex = sprintf('#%02x%02x%02x', $primaryRgb[0], $primaryRgb[1], $primaryRgb[2]);

// 8mm Accent Banner
$pdf->SetFillColorArray($primaryRgb);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('dejavusans', 'B', 11);
$pdf->Cell(0, 8, 'RESERVATION / BOOKING REPORT', 0, 1, 'C', true);
$pdf->Ln(3);

// 2-Column Borderless Metadata
$pdf->SetTextColor(33, 37, 41);
$pdf->SetFont('dejavusans', '', 8.5);
$resDate = !empty($booking['created_date']) ? date('d-M-Y H:i', strtotime($booking['created_date'])) : '-';

$metaHtml = '
<table cellpadding="2.5" cellspacing="0" border="0" width="100%" style="font-size:8.5pt;">
    <tr>
        <td width="15%"><b>Customer:</b></td>
        <td width="38%">' . htmlspecialchars($booking['customer_name'] ?? '-') . ' (' . htmlspecialchars($booking['customer_code'] ?? '-') . ')</td>
        <td width="18%"><b>Booking Ref:</b></td>
        <td width="29%"><b>' . htmlspecialchars($booking['booking_no'] ?? '-') . '</b></td>
    </tr>
    <tr>
        <td><b>Mobile:</b></td>
        <td>' . htmlspecialchars($custDetails['phone'] ?? '-') . '</td>
        <td><b>Booked On:</b></td>
        <td>' . htmlspecialchars($resDate) . '</td>
    </tr>
    <tr>
        <td><b>Email:</b></td>
        <td>' . htmlspecialchars($custDetails['email'] ?? '-') . '</td>
        <td><b>Company:</b></td>
        <td>' . htmlspecialchars($booking['company_name'] ?? '-') . '</td>
    </tr>
</table>';
$pdf->writeHTML($metaHtml, true, false, false, false, '');
$pdf->Ln(2);

// Zebra-striped Entries Table
$tblHtml = '
<table cellpadding="4" cellspacing="0" border="0.5" bordercolor="#dee2e6" width="100%" style="font-size:8pt;">
    <thead>
        <tr style="background-color:' . $primaryHex . '; color:#ffffff; font-weight:bold;">
            <th width="5%" align="center">#</th>
            <th width="23%">Vehicle &amp; Model</th>
            <th width="18%" align="center">From</th>
            <th width="18%" align="center">To</th>
            <th width="14%">Rate / Service</th>
            <th width="12%" align="right">Total (BHD)</th>
            <th width="10%" align="center">Status</th>
        </tr>
    </thead>
    <tbody>';

$grandTotal = 0.0;
foreach ($entries as $idx => $e) {
    $bd = json_decode((string)($e['book_details_json'] ?? '{}'), true) ?: [];
    $bg = ($idx % 2 === 1) ? 'background-color:#f8f9fa;' : '';
    $fromDisp = !empty($e['book_from_date']) ? date('d-M-Y H:i', strtotime($e['book_from_date'])) : '-';
    $toDisp   = !empty($e['book_to_date']) ? date('d-M-Y H:i', strtotime($e['book_to_date'])) : '-';
    $vehDesc  = htmlspecialchars(($e['vehicle_no'] ?? '-') . ' - ' . ($e['model_name'] ?? ''));
    if (!empty($e['chassis_number'])) {
        $vehDesc .= '<br><span style="color:#6c757d; font-size:7pt;">Chassis: ' . htmlspecialchars($e['chassis_number']) . '</span>';
    }
    $rateStr  = htmlspecialchars(trim(($bd['duration'] ?? '') . ' ' . ($bd['rate_type'] ?? $bd['rateTypeText'] ?? '')));
    $lineTot  = (float)($bd['total'] ?? $bd['total_amt'] ?? 0);
    $grandTotal += $lineTot;

    $tblHtml .= '
        <tr style="' . $bg . '">
            <td align="center">' . ($idx + 1) . '</td>
            <td>' . $vehDesc . '</td>
            <td align="center">' . htmlspecialchars($fromDisp) . '</td>
            <td align="center">' . htmlspecialchars($toDisp) . '</td>
            <td>' . ($rateStr !== '' ? $rateStr : '-') . '</td>
            <td align="right"><b>' . number_format($lineTot, 3) . '</b></td>
            <td align="center">' . htmlspecialchars($e['book_status'] ?? '-') . '</td>
        </tr>';
}

$tblHtml .= '
        <tr style="background-color:#eef3fc; font-weight:bold;">
            <td colspan="5" align="right">GRAND TOTAL (BHD)</td>
            <td align="right">' . number_format($grandTotal, 3) . '</td>
            <td></td>
        </tr>
    </tbody>
</table>';

$pdf->writeHTML($tblHtml, true, false, false, false, '');

if (ob_get_length()) {
    ob_end_clean();
}
$pdf->Output('Booking_Report_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $booking['booking_no']) . '.pdf', 'I');
