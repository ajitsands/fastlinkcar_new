<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
ob_start();
// Fix for TCPDF missing cURL constants on some local setups without the cURL extension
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
//define('ROOT_PATH', __DIR__);
//$rootPath = realpath(__DIR__ );
// require_once ROOT_PATH . '/../envfiles/vendor/autoload.php';
// $dotenv = Dotenv\Dotenv::createImmutable(ROOT_PATH . '/../envfiles');
// $dotenv->load();

require_once 'vendor/autoload.php';

// Database configurations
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

// Restore Base64 padding
$remainder = strlen($token) % 4;

if ($remainder) {
    $token .= str_repeat('=', 4 - $remainder);
}

// Convert URL-safe Base64 back
$combined = base64_decode(strtr($token, '-_', '+/'));

// Extract IV length
$iv_length = openssl_cipher_iv_length('aes-256-cbc');

// Extract IV
$iv = substr($combined, 0, $iv_length);

// Extract encrypted data
$encrypted = substr($combined, $iv_length);

// Decrypt
$contract_no = openssl_decrypt(
    $encrypted,
    'aes-256-cbc',
    $key,
    OPENSSL_RAW_DATA,
    $iv
);
// Support for POST or GET parameters
//$params = !empty($_POST) ? $_POST : $_GET;

$quotation_id = $contract_no;
//$orientation = (isset($params['orientation']) && strtoupper($params['orientation']) == 'P') ? 'P' : 'L';
$orientation = 'P';
//$font_size_table = isset($params['font_size_table']) ? (float) $params['font_size_table'] : 8;
$font_size_table = 7.5;
$footer_logo_x = isset($params['footer_logo_x']) ? (float) $params['footer_logo_x'] : 15;
$footer_logo_y = isset($params['footer_logo_y']) ? (float) $params['footer_logo_y'] : -35;
$footer_logo_pg = $params['footer_logo_pg'] ?? 'last'; // 'last' or 'all'
$page_break_threshold = isset($params['page_break_threshold']) ? (float) $params['page_break_threshold'] : 30; // Reduced default to 30

$seal_last_pg = $params['seal_last_pg'] ?? 'last_center';
$seal_last_x = isset($params['seal_last_x']) ? (float) $params['seal_last_x'] : 0;
$seal_last_y = isset($params['seal_last_y']) ? (float) $params['seal_last_y'] : 0;

// Database Connection
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

$sample_mode = false;
if ($mysqli->connect_error) {
    $sample_mode = true;
}

if (!$sample_mode) {
    $stmt = $mysqli->prepare("SELECT * FROM quotations WHERE id = ?");
    $stmt->bind_param("i", $quotation_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    if (!$data)
        $sample_mode = true;
}

$quotation_no = $data['quotation_no'];
$quotation_date = date('d-m-Y', strtotime($data['quotation_date']));
$customer_name = $data['customer_name'];
$customer_email = $data['customer_email'] ?? '';
$customer_phone = $data['customer_phone'] ?? '';
$customer_cpr_cr = $data['customer_cpr_cr'] ?? '';
$attention = $data['attention'] ?? '';
$introduction = !empty($data['introduction']) ? $data['introduction'] : "With reference to your inquiry regarding the rental of Vehicles, we are pleased to quote our best prices as mention below:";
$custom_notes = !empty($data['terms']) ? $data['terms'] : ($params['notes'] ?? "");
$items = json_decode($data['items'], true);
$customer_address = $data['customer_address'] ?? '';

require_once __DIR__ . '/print_settings_helper.php';
$qtnCompanyId = !empty($data['company_id']) ? (int)$data['company_id'] : 1;
$printSettings = getPrintSettings($mysqli ?? null, $qtnCompanyId);

class AA_PDF extends TCPDF
{
    public $footer_logo_x;
    public $footer_logo_y;
    public $footer_logo_pg;
    public $seal_pg;
    public $isLastPage = false;
    public $printSettings = [];

    public function Header()
    {
        $ps = $this->printSettings;
        $accentRgb = $ps['accent_rgb'] ?? [27, 61, 148];
        $logo_file = !empty($ps['show_logo']) ? ($ps['logo_abs_path'] ?? '') : '';
        if ($logo_file === '' && !empty($ps['show_logo'])) {
            $logo_file = file_exists('assets/img/logo_new/fastlinklogoblue.png') ? 'assets/img/logo_new/fastlinklogoblue.png' : dirname(__DIR__) . '/assets/img/logo_new/fastlinklogoblue.png';
        }
        if ($logo_file !== '' && file_exists($logo_file)) {
            $this->Image($logo_file, 10, 5, 0, 19, '', '', 'T', false, 300, '', false, false, 0, false, false, false);
        }

        $this->SetTextColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
        $this->SetFont('helvetica', 'B', 15);
        $this->SetXY(10, 5);
        $this->Cell(0, 6.5, strtoupper($ps['company_name'] ?? 'FAST LINK'), 0, 1, 'R');
        $this->SetTextColor(70, 70, 70);
        $this->SetFont('helvetica', '', 8.5);
        if (!empty($ps['header_subtitle'])) {
            $this->Cell(0, 4, $ps['header_subtitle'], 0, 1, 'R');
        }
        $addrLine = trim((string)($ps['header_address'] ?? ''));
        if ($addrLine !== '') {
            $this->Cell(0, 4, $addrLine, 0, 1, 'R');
        }
        $contactParts = [];
        if (!empty($ps['header_phone'])) $contactParts[] = 'Tel: ' . $ps['header_phone'];
        if (!empty($ps['header_email'])) $contactParts[] = 'Email: ' . $ps['header_email'];
        if (!empty($contactParts)) {
            $this->Cell(0, 4, implode('  |  ', $contactParts), 0, 1, 'R');
        }
        $this->SetDrawColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
        $this->SetLineWidth(0.5);
        $this->Line(10, 28, $this->getPageWidth() - 10, 28);
    }

   public function Footer()
{
    $page_w = $this->getPageWidth();
    $page_h = $this->getPageHeight();
    $ps = $this->printSettings;
    $accentRgb = $ps['accent_rgb'] ?? [27, 61, 148];

    /* --------------------------
       FOOTER LINE & NOTE
    -------------------------- */
    $this->SetY(-20);
    $this->SetDrawColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
    $this->Line(10, $this->GetY(), $page_w - 10, $this->GetY());
    $this->Ln(2);

    if (!empty($ps['show_footer'])) {
        $fText = trim((string)($ps['footer_text'] ?? ''));
        $fNote = trim((string)($ps['footer_note'] ?? ''));
        $line = $fText !== '' ? $fText : $fNote;
        if ($line !== '') {
            $this->SetFont('dejavusans', '', 8);
            $this->SetTextColor(100, 116, 139);
            $this->Cell(0, 4.5, $line, 0, 1, 'C');
        }
    }

    /* --------------------------
       PAGE NUMBER
    -------------------------- */
    $this->SetY(-10);
    $this->SetFont('helvetica', '', 8);
    $this->SetTextColor(90, 90, 90);
    $this->Cell(0, 5, 'Page ' . $this->getAliasNumPage() . ' / ' . $this->getAliasNbPages(), 0, 0, 'C');
}
}

$pdf = new AA_PDF($orientation, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->printSettings = $printSettings;
$pdf->footer_logo_x = $footer_logo_x;
$pdf->footer_logo_y = $footer_logo_y;
$pdf->footer_logo_pg = $footer_logo_pg;
$pdf->seal_pg = $seal_last_pg;

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetTitle('Quotation ' . $quotation_no);
$pdf->SetMargins(10, 31, 10);
$pdf->SetHeaderMargin(5);
$pdf->SetFooterMargin(22);
$pdf->SetAutoPageBreak(TRUE, $page_break_threshold);
$pdf->setHtmlVSpace([
    'p'   => [0 => ['h' => 1, 'n' => 1], 1 => ['h' => 1, 'n' => 1]],
    'div' => [0 => ['h' => 0.5, 'n' => 1], 1 => ['h' => 0.5, 'n' => 1]],
    'ul'  => [0 => ['h' => 1, 'n' => 1], 1 => ['h' => 1, 'n' => 1]],
    'ol'  => [0 => ['h' => 1, 'n' => 1], 1 => ['h' => 1, 'n' => 1]],
    'li'  => [0 => ['h' => 0.5, 'n' => 1], 1 => ['h' => 0.5, 'n' => 1]],
]);
$pdf->SetFont('dejavusans', '', 10);
$pdf->AddPage();

// Brand Bar "QUOTATION"
$accentRgb = $printSettings['accent_rgb'] ?? [27, 61, 148];
$pdf->setCellPaddings(1, 1, 1, 1);
$pdf->Ln(1);
$pdf->SetFillColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', 'B', 13);
$pdf->Cell(0, 9, 'QUOTATION', 0, 1, 'C', 1);

// Client & Metadata
$pdf->Ln(3);
$pdf->SetTextColor(0, 0, 0);
$startY = $pdf->GetY();
$colWidth = ($pdf->getPageWidth() - 35) / 2;

// Left Info
// ------------------------------------
// CUSTOMER & QUOTATION HEADER
// ------------------------------------

$startY = $pdf->GetY();

$leftWidth  = 110;
$rightWidth = 65;

// ===== LEFT SECTION =====
$labelWidth = 18;
$dataWidth  = 88;

$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell($labelWidth, 5.5, 'M/s.', 0, 0);
$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell($dataWidth, 5.5, strtoupper($customer_name), 0, 1);

if (!empty($attention)) {
    $pdf->SetFont('helvetica', 'B', 9.5);
    $pdf->Cell($labelWidth, 5.5, 'Attn :', 0, 0);
    $pdf->SetFont('helvetica', '', 9.5);
    $pdf->Cell($dataWidth, 5.5, $attention, 0, 1);
}

if (!empty($customer_phone)) {
    $pdf->SetFont('helvetica', 'B', 9.5);
    $pdf->Cell($labelWidth, 5.5, 'Tel  :', 0, 0);
    $pdf->SetFont('helvetica', '', 9.5);
    $pdf->Cell($dataWidth, 5.5, $customer_phone . (!empty($customer_cpr_cr) ? '  |  CPR/CR: ' . $customer_cpr_cr : ''), 0, 1);
}

if (!empty($customer_email)) {
    $pdf->SetFont('helvetica', 'B', 9.5);
    $pdf->Cell($labelWidth, 5.5, 'Email:', 0, 0);
    $pdf->SetFont('helvetica', '', 9.5);
    $pdf->Cell($dataWidth, 5.5, $customer_email, 0, 1);
}

if (!empty($customer_address)) {
    $pdf->SetFont('helvetica', 'B', 9.5);
    $pdf->Cell($labelWidth, 5.5, 'Addr :', 0, 0);
    $pdf->SetFont('helvetica', '', 9);
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    $pdf->MultiCell($dataWidth, 5, $customer_address, 0, 'L', false, 1, $x, $y, true);
}
$leftEndY = $pdf->GetY();

// ===== RIGHT SECTION =====
$pdf->SetXY(135, $startY);
$pdf->SetFont('helvetica', 'B', 9.5);
$pdf->SetTextColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
$pdf->Cell(25, 5.5, 'Date', 0, 0, 'R');
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(5, 5.5, ':', 0, 0, 'C');
$pdf->SetFont('helvetica', '', 9.5);
$pdf->Cell(35, 5.5, $quotation_date, 0, 1, 'L');

$pdf->SetX(135);
$pdf->SetFont('helvetica', 'B', 9.5);
$pdf->SetTextColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
$pdf->Cell(25, 5.5, 'Qtn. No', 0, 0, 'R');
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(5, 5.5, ':', 0, 0, 'C');
$pdf->SetFont('helvetica', 'B', 9.5);
$pdf->Cell(35, 5.5, $quotation_no, 0, 1, 'L');
$rightEndY = $pdf->GetY();

// ===== MOVE BELOW THE TALLEST BLOCK =====
$nextY = max($leftEndY, $rightEndY, $startY + 18);
$pdf->SetY($nextY + 2);

// ------------------------------------
// INTRODUCTION
// ------------------------------------

$pdf->SetFont('helvetica', '', 10);
$pdf->SetTextColor(0, 0, 0);

$pdf->writeHTML(
    $introduction,
    true,
    false,
    true,
    false,
    'L'
);

// Table scaling
$pdf->SetMargins(10, 28, 10); // left, top, right
$pdf->Ln(1);
$availWidth = 190;

$p = [
    'no'      => 4,
    'car'     => 18,
    'service' => 14,
    'period'  => 16,
    'months'  => 10,  // Duration
    'qty'     => 5,   // Qty
    'unit'    => 10,
    'excl'    => 10,
    'vat_p'   => 6,   // VAT %
    'vat_a'   => 8,   // VAT Amount
    'incl'    => 12
];
$total_p = array_sum($p);
$w = [];
foreach ($p as $k => $v) {
    $w[$k] = ($v / $total_p) * $availWidth;
}

$pdf->SetFillColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetDrawColor(200, 210, 225);
$pdf->SetFont('helvetica', 'B', $font_size_table);

$h_h = 9.5;

$pdf->MultiCell($w['no'],      $h_h, 'No',                 1, 'C', 1, 0, '', '', true, 0, false, true, $h_h, 'M');
$pdf->MultiCell($w['car'],     $h_h, 'Item / Vehicle',     1, 'C', 1, 0, '', '', true, 0, false, true, $h_h, 'M');
$pdf->MultiCell($w['service'], $h_h, 'Service',            1, 'C', 1, 0, '', '', true, 0, false, true, $h_h, 'M');
$pdf->MultiCell($w['period'],  $h_h, 'Period',             1, 'C', 1, 0, '', '', true, 0, false, true, $h_h, 'M');
$pdf->MultiCell($w['months'],  $h_h, 'Duration',           1, 'C', 1, 0, '', '', true, 0, false, true, $h_h, 'M');
$pdf->MultiCell($w['qty'],     $h_h, 'Qty',                1, 'C', 1, 0, '', '', true, 0, false, true, $h_h, 'M');
$pdf->MultiCell($w['unit'],    $h_h, "Unit Price\n(BHD)",  1, 'C', 1, 0, '', '', true, 0, false, true, $h_h, 'M');
$pdf->MultiCell($w['excl'],    $h_h, "Excl. VAT\n(BHD)",   1, 'C', 1, 0, '', '', true, 0, false, true, $h_h, 'M');
$pdf->MultiCell($w['vat_p'],   $h_h, "VAT\n%",             1, 'C', 1, 0, '', '', true, 0, false, true, $h_h, 'M');
$pdf->MultiCell($w['vat_a'],   $h_h, "VAT Amt\n(BHD)",     1, 'C', 1, 0, '', '', true, 0, false, true, $h_h, 'M');
$pdf->MultiCell($w['incl'],    $h_h, "Total\n(BHD)",       1, 'C', 1, 1, '', '', true, 0, false, true, $h_h, 'M');

$pdf->SetTextColor(30, 41, 59);
$pdf->SetFont('helvetica', '', $font_size_table);
$count = 1;
$sumExcl = 0;
$sumVat  = 0;
$sumIncl = 0;
$quotation_images = [];
if (!is_array($items)) $items = [];
foreach ($items as $idx => $item) {
    $qty      = (float)($item['qty'] ?? 0);
    $durNum   = (float)($item['duration'] ?? 1);
    $effDur   = $durNum > 0 ? $durNum : 1;
    $price    = (float)($item['price'] ?? 0);
    $vat_p    = (float)($item['vat'] ?? 0);
    $amount_excl = $qty * $effDur * $price;
    $vat_amt     = ($amount_excl * $vat_p) / 100;
    $amount_incl = isset($item['total']) && is_numeric($item['total']) ? (float)$item['total'] : ($amount_excl + $vat_amt);

    $sumExcl += $amount_excl;
    $sumVat  += $vat_amt;
    $sumIncl += $amount_incl;

    $rateLbl = trim((string)($item['rate_type_id'] ?? ''));
    $dur = $durNum . ($rateLbl !== '' ? (' ' . $rateLbl . ($durNum > 1 ? 's' : '')) : '');
    $pFrom = !empty($item['period_from']) ? date('d-M-Y H:i', strtotime($item['period_from'])) : '-';
    $pTo   = !empty($item['period_to']) ? date('d-M-Y H:i', strtotime($item['period_to'])) : '-';
    $period = ($pFrom !== '-' || $pTo !== '-') ? ($pFrom . "\nto\n" . $pTo) : '-';

    if (!empty($item['item_model_pic'])) {
       $img_file = 'httpdocs/images/vehicle_model_images/'.$item['item_model_pic'];
       if (!in_array($img_file, $quotation_images)) {
           $quotation_images[] = $img_file;
       }
    }

    $fill = ($idx % 2 === 1) ? 1 : 0;
    $pdf->SetFillColor(248, 250, 253);
    $h_r = 14;
    $pdf->MultiCell($w['no'], $h_r, $count++, 1, 'C', $fill, 0, '', '', true, 0, false, true, $h_r, 'M');
    $pdf->MultiCell($w['car'], $h_r, $item['item_name'] ?? '-', 1, 'L', $fill, 0, '', '', true, 0, false, true, $h_r, 'M');
    $pdf->MultiCell($w['service'], $h_r, $item['service_type'] ?? 'Rental Without Driver', 1, 'L', $fill, 0, '', '', true, 0, false, true, $h_r, 'M');
    $pdf->MultiCell($w['period'], $h_r, $period, 1, 'C', $fill, 0, '', '', true, 0, false, true, $h_r, 'M');
    $pdf->MultiCell($w['months'], $h_r, $dur, 1, 'C', $fill, 0, '', '', true, 0, false, true, $h_r, 'M');
    $pdf->MultiCell($w['qty'], $h_r, $qty, 1, 'C', $fill, 0, '', '', true, 0, false, true, $h_r, 'M');
    $pdf->MultiCell($w['unit'], $h_r, number_format($price, 3), 1, 'R', $fill, 0, '', '', true, 0, false, true, $h_r, 'M');
    $pdf->MultiCell($w['excl'], $h_r, number_format($amount_excl, 3), 1, 'R', $fill, 0, '', '', true, 0, false, true, $h_r, 'M');
    $pdf->MultiCell($w['vat_p'], $h_r, $vat_p . '%', 1, 'C', $fill, 0, '', '', true, 0, false, true, $h_r, 'M');
    $pdf->MultiCell($w['vat_a'], $h_r, number_format($vat_amt, 3), 1, 'R', $fill, 0, '', '', true, 0, false, true, $h_r, 'M');
    $pdf->MultiCell($w['incl'], $h_r, number_format($amount_incl, 3), 1, 'R', $fill, 1, '', '', true, 0, false, true, $h_r, 'M');
}

$subtotalBeforeVat = (isset($data['subtotal']) && (float)$data['subtotal'] > 0) ? (float)$data['subtotal'] : $sumExcl;
$discountPct       = (float)($data['total_discount'] ?? 0);
$discountAmt       = (float)($data['total_discount_amount'] ?? 0);
$afterDiscount     = (isset($data['after_discount_amount']) && (float)$data['after_discount_amount'] > 0)
    ? (float)$data['after_discount_amount']
    : max(0, $subtotalBeforeVat - $discountAmt);
$finalVatTotal     = (isset($data['vat_total']) && (float)$data['vat_total'] > 0) ? (float)$data['vat_total'] : $sumVat;
$finalGrandTotal   = (isset($data['grand_total']) && (float)$data['grand_total'] > 0) ? (float)$data['grand_total'] : $sumIncl;

$total_w_label = array_sum(array_slice(array_values($w), 0, 10));
$pdf->SetFillColor(244, 247, 255);
$pdf->SetTextColor(30, 41, 59);
$pdf->SetFont('helvetica', 'B', 8.5);
$pdf->Cell($total_w_label, 6, 'Subtotal (Excl. VAT)', 1, 0, 'R', 1);
$pdf->Cell($w['incl'], 6, number_format($subtotalBeforeVat, 3), 1, 1, 'R', 1);

if ($discountPct > 0 || $discountAmt > 0) {
    $pdf->SetTextColor(185, 28, 28);
    $discLabel = 'Discount' . ($discountPct > 0 ? ' (' . rtrim(rtrim(number_format($discountPct, 2), '0'), '.') . '%)' : '');
    $pdf->Cell($total_w_label, 6, $discLabel, 1, 0, 'R', 1);
    $pdf->Cell($w['incl'], 6, '-' . number_format($discountAmt, 3), 1, 1, 'R', 1);

    $pdf->SetTextColor(30, 41, 59);
    $pdf->Cell($total_w_label, 6, 'After Discount', 1, 0, 'R', 1);
    $pdf->Cell($w['incl'], 6, number_format($afterDiscount, 3), 1, 1, 'R', 1);
}

$pdf->SetTextColor(30, 41, 59);
$pdf->Cell($total_w_label, 6, 'VAT Total', 1, 0, 'R', 1);
$pdf->Cell($w['incl'], 6, number_format($finalVatTotal, 3), 1, 1, 'R', 1);

$pdf->SetFillColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', 'B', 9);
$pdf->Cell($total_w_label, 7.5, 'NET TOTAL (BHD)', 1, 0, 'R', 1);
$pdf->Cell($w['incl'], 7.5, number_format($finalGrandTotal, 3), 1, 1, 'R', 1);

// Notes section
$pdf->Ln(2);
$pdf->SetTextColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
$pdf->SetFont('helvetica', 'B', 9.5);
$pdf->Cell(0, 4.5, 'Terms & Notes :', 0, 1);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', '', 9);
$compPhone = !empty($printSettings['header_phone']) ? $printSettings['header_phone'] : '';
$defaultNote = 'We feel certain you will find our quotation meeting with your kind approval.' . ($compPhone !== '' ? ' For further information, please contact us on ' . $compPhone . '.' : '');
$display_notes = !empty($custom_notes) ? $custom_notes : $defaultNote;
$pdf->writeHTML($display_notes, true, false, true, false, 'L');

$total_pages = $pdf->getNumPages();
$pdf->setPage($total_pages);

function drawQuotationSealAndSignature($pdf, $printSettings, $topY)
{
    $seal_file = !empty($printSettings['seal_abs_path']) ? $printSettings['seal_abs_path'] : '';
    $sig_file  = !empty($printSettings['signature_abs_path']) ? $printSettings['signature_abs_path'] : '';
    $hasSeal = ($seal_file !== '' && file_exists($seal_file) && is_file($seal_file) && @getimagesize($seal_file) !== false);
    $hasSig  = ($sig_file !== '' && file_exists($sig_file) && is_file($sig_file) && @getimagesize($sig_file) !== false);
    if (!$hasSeal && !$hasSig) {
        return $topY;
    }

    $rightEdge = $pdf->getPageWidth() - 10;
    $boxW = 36;
    $imgH = 22;
    $lineY = $topY + $imgH + 2;
    $sealBoxX = $rightEdge - $boxW;
    $sigBoxX = $hasSeal ? ($sealBoxX - $boxW - 6) : ($rightEdge - $boxW);

    $prevAutoBreak = $pdf->getAutoPageBreak();
    $prevBreakMargin = $pdf->getBreakMargin();
    $pdf->SetAutoPageBreak(false, 0);

    if ($hasSig) {
        $imgW = 32;
        $pdf->Image($sig_file, $sigBoxX + (($boxW - $imgW) / 2), $topY, $imgW, $imgH, '', '', 'T', true, 300, '', false, false, 0, 'CM');
        $pdf->SetDrawColor(180, 188, 204);
        $pdf->SetLineWidth(0.3);
        $pdf->Line($sigBoxX, $lineY, $sigBoxX + $boxW, $lineY);
        $pdf->SetXY($sigBoxX, $lineY + 1.5);
        $pdf->SetTextColor(90, 95, 105);
        $pdf->SetFont('helvetica', '', 8.5);
        $pdf->Cell($boxW, 4.5, 'Authorized Signature', 0, 0, 'C');
    }

    if ($hasSeal) {
        $imgW = 22;
        $pdf->Image($seal_file, $sealBoxX + (($boxW - $imgW) / 2), $topY, $imgW, $imgH, '', '', 'T', true, 300, '', false, false, 0, 'CM');
        $pdf->SetDrawColor(180, 188, 204);
        $pdf->SetLineWidth(0.3);
        $pdf->Line($sealBoxX, $lineY, $sealBoxX + $boxW, $lineY);
        $pdf->SetXY($sealBoxX, $lineY + 1.5);
        $pdf->SetTextColor(90, 95, 105);
        $pdf->SetFont('helvetica', '', 8.5);
        $pdf->Cell($boxW, 4.5, 'Company Seal', 0, 0, 'C');
    }

    $pdf->SetAutoPageBreak($prevAutoBreak, $prevBreakMargin);
    return $lineY + 8;
}

// Ensure enough space remains for closing remarks + seal & signature
$sig_threshold = (strtoupper($orientation) == 'L') ? 55 : 65;

if ($pdf->GetY() > ($pdf->getPageHeight() - $sig_threshold)) {
    $pdf->AddPage();
}

$pdf->Ln(4);
$blockTopY = $pdf->GetY();

$prevAutoBreak = $pdf->getAutoPageBreak();
$prevBreakMargin = $pdf->getBreakMargin();
$pdf->SetAutoPageBreak(false, 0);

// Left side: Thank you + For Company + Authorized Signatory
$pdf->SetXY(10, $blockTopY);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', '', 9.5);
$pdf->MultiCell(95, 5, 'Thank you for your interest in our services. We look forward to serving you.', 0, 'L', false, 1);

$pdf->Ln(2);
$pdf->SetX(10);
$pdf->SetFont('helvetica', 'B', 11);
$pdf->SetTextColor($accentRgb[0], $accentRgb[1], $accentRgb[2]);
$pdf->Cell(95, 6, 'For ' . strtoupper($printSettings['company_name'] ?? 'FAST LINK'), 0, 1, 'L');

$pdf->SetX(10);
$pdf->SetTextColor(90, 95, 105);
$pdf->SetFont('helvetica', '', 9);
$pdf->Cell(88, 5, 'Authorized Signatory', 0, 1, 'L');
$leftEndY = $pdf->GetY();

$pdf->SetAutoPageBreak($prevAutoBreak, $prevBreakMargin);

$rightEndY = drawQuotationSealAndSignature($pdf, $printSettings, $blockTopY);
$pdf->SetY(max($leftEndY, $rightEndY));
if (!empty($quotation_images)) {
    // Only add a new page if we are too far down the current page.
    // This prevents leaving a nearly blank page (e.g. if only "Best Regards" is on it).
    if ($pdf->GetY() > 70) {
        $pdf->AddPage();
    } else {
        $pdf->Ln(10);
    }
    
    $pdf->SetFont('dejavusans', 'B', 12);
  $pdf->Cell(0, 10, '', 0, 1, 'C');
    $pdf->SetFont('dejavusans', '', 9);

    $html_images = '<table cellpadding="5" border="0" width="100%">';
    $col = 0;
    
    foreach ($quotation_images as $idx => $img_url) {
        if ($col == 0) {
            $html_images .= '<tr>';
        }
        
        $html_images .= '<td width="50%" align="center">';
        $html_images .= '<img src="' . htmlspecialchars($img_url) . '" width="250" height="180">';
        $html_images .= '</td>';
        
        $col++;
        if ($col == 2) {
            $html_images .= '</tr>';
            $col = 0;
        }
    }
    
    if ($col == 1) {
        $html_images .= '<td width="50%"></td></tr>';
    }
    $html_images .= '</table>';
    
    $pdf->writeHTML($html_images, true, false, true, false, '');

    if ($pdf->GetY() > ($pdf->getPageHeight() - 58)) {
        $pdf->AddPage();
    }
    $imgPageBottomY = $pdf->getPageHeight() - 56;
    drawQuotationSealAndSignature($pdf, $printSettings, $imgPageBottomY);
}

$pdf->isLastPage = true;
while (ob_get_level()) {
    ob_end_clean();
}
$pdf->Output('Quotation_' . $quotation_no . '.pdf', 'I');
