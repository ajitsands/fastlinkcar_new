<?php
error_reporting(0);
ini_set('display_errors', 0);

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

// define('ROOT_PATH', __DIR__);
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
$invoice_no = openssl_decrypt(
    $encrypted,
    'aes-256-cbc',
    $key,
    OPENSSL_RAW_DATA,
    $iv
);
// Support for POST or GET parameters
$params = !empty($_POST) ? $_POST : $_GET;
//$invoice_no = $params['invoice_no'] ?? '';

// Database Connection
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

$sample_mode = false;
if ($mysqli->connect_error) {
    $sample_mode = true;
}

$data = null;
if (!$sample_mode && !empty($invoice_no)) {
    // Attempt to fetch from invoices.
    $stmt = $mysqli->prepare("
        SELECT i.*, c.company_logo, c.company_name AS c_company_name 
        FROM invoices i 
        LEFT JOIN tbl_company c ON i.company_id = c.ids 
        WHERE i.invoice_no = ?
    ");
    if ($stmt) {
        $stmt->bind_param("s", $invoice_no);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
    }
}


$items = is_string($data['items']) ? json_decode($data['items'], true) : $data['items'];
if (!is_array($items)) {
    $items = [];
}


// Initialize TCPDF
class AA_TaxInvoice_PDF extends TCPDF {
    // Custom thin headers and footers for precise control
    public function Header() {}
  public function Footer() {

        $this->SetY(-25); // distance from bottom

        $this->SetFont('dejavusans', '', 8);

        // Top line (instead of <hr>)
        $this->SetDrawColor(27, 61, 148); // red

        $this->Cell(0, 0, '', 'T', 1, 'C', false);
        
        // reset back to default (important!)
        $this->SetDrawColor(0, 0, 0);

        $this->Ln(2);

        // Company info (line 1)
        $this->Cell(
            0,
            5,
            'FAST LINK - اي اي لتأجير السيارات ذ.م.م - CR. 92201-1',
            0,
            1,
            'C'
        );

        // Contact line
        $this->Cell(
            0,
            5,
            'Tel: +973 17300322 | Fax: +973 17300311 | info@aarentalbh.com',
            0,
            1,
            'C'
        );

        // Bahrain line (English + Arabic)
        $this->SetFont('dejavusans', 'B', 8);
        $this->Cell(
            0,
            5,
            'Kingdom of Bahrain - مملكة البحرين',
            0,
            1,
            'C'
        );

        // Page number
       $this->SetY(-10);
        $this->SetFont('dejavusans', 'I', 8);
        
        // Right side page number
        $this->Cell(
            0,
            5,
            'Page ' . $this->getAliasNumPage() . ' of ' . $this->getAliasNbPages(),
            0,
            0,
            'R'
        );
    }
}

$pdf = new AA_TaxInvoice_PDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetTitle('Tax Invoice ' . $data['invoice_no']);
$pdf->SetFooterMargin(18);
// Set 10 mm left/right margins (190 mm usable width) and compact vertical spacing
$pdf->SetMargins(10, 8, 10);
$pdf->SetAutoPageBreak(TRUE, 18);
$pdf->setHtmlVSpace([
    'p'   => [0 => ['h' => 1, 'n' => 1], 1 => ['h' => 1, 'n' => 1]],
    'div' => [0 => ['h' => 0.5, 'n' => 1], 1 => ['h' => 0.5, 'n' => 1]],
    'ul'  => [0 => ['h' => 1, 'n' => 1], 1 => ['h' => 1, 'n' => 1]],
    'ol'  => [0 => ['h' => 1, 'n' => 1], 1 => ['h' => 1, 'n' => 1]],
    'li'  => [0 => ['h' => 0.5, 'n' => 1], 1 => ['h' => 0.5, 'n' => 1]],
]);
$pdf->AddPage();

// Set font to DejaVuSans for dual English/Arabic support
$pdf->SetFont('dejavusans', '', 8);

// Prepare Logo & Print Settings Data (Header/Footer/Accent only)
require_once __DIR__ . '/print_settings_helper.php';
$printSettings = getPrintSettings($mysqli ?? null, $data['company_id'] ?? null);
$logo_base64 = !empty($printSettings['show_logo']) ? ($printSettings['logo_base64'] ?? '') : '';
$logo_width = (int)($printSettings['logo_width'] ?? 140);
$printAccent = $printSettings['accent_color'] ?? '#1b3d94';

// Fetch Invoice-specific Settings (Seal, Signature & Payment Details) without touching print_settings_helper.php
$invCompId = !empty($data['company_id']) ? (int)$data['company_id'] : 1;
$invCompName = !empty($data['c_company_name']) ? $data['c_company_name'] : ($printSettings['company_name'] ?? 'FASTLINK TRADING SERVICES Co W.L.L');
$invSettings = [
    'seal_signature_path'    => 'assets/img/logo_new/default_company_seal.png',
    'signature_path'         => 'assets/img/logo_new/default_authorized_signature.png',
    'payment_account_name'   => strtoupper($invCompName),
    'payment_account_no'     => '0010 578804 001',
    'payment_bank_name'      => 'AHLI UNITED BANK',
    'payment_branch'         => 'SEEF DISTRICT',
    'payment_iban'           => 'BH28AUBB00010578804001',
    'payment_swift_code'     => 'AUBBB HBM',
    'payment_accounts_email' => !empty($printSettings['header_email']) ? $printSettings['header_email'] : 'accounts@fastlinkcarrental.com',
];
if (!$sample_mode && $mysqli) {
    $stInvSet = @$mysqli->prepare("SELECT * FROM tbl_invoice_print_settings WHERE company_id = ? LIMIT 1");
    if ($stInvSet) {
        $stInvSet->bind_param('i', $invCompId);
        $stInvSet->execute();
        $resInvSet = $stInvSet->get_result();
        if ($resInvSet && ($rowInvSet = $resInvSet->fetch_assoc())) {
            foreach ($invSettings as $k => $v) {
                if ($k === 'seal_signature_path' || $k === 'signature_path') {
                    if (array_key_exists($k, $rowInvSet) && $rowInvSet[$k] !== null) {
                        $invSettings[$k] = $rowInvSet[$k];
                    }
                } elseif (!empty($rowInvSet[$k])) {
                    $invSettings[$k] = $rowInvSet[$k];
                }
            }
        }
    }
}

$invTermsHtml = trim((string)($data['terms'] ?? ''));
if ($invTermsHtml === '' && !$sample_mode && $mysqli) {
    $stDefTc = @$mysqli->prepare("SELECT terms_condition FROM tbl_invoice_terms_condition WHERE company_id = ? AND is_default = 1 ORDER BY ids DESC LIMIT 1");
    if ($stDefTc) {
        $stDefTc->bind_param('i', $invCompId);
        $stDefTc->execute();
        $resDefTc = $stDefTc->get_result();
        if ($resDefTc && ($rowDefTc = $resDefTc->fetch_assoc())) {
            $invTermsHtml = trim((string)($rowDefTc['terms_condition'] ?? ''));
        }
    }
}

$html = '
<style>
    table { width: 100%; border-collapse: collapse; }
    td, th { vertical-align: middle; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .text-left { text-align: left; }
    .bold { font-weight: bold; }
    .bg-dark { background-color: ' . $printAccent . '; color: #ffffff; }
    .bg-light { background-color: #f4f7ff; color: ' . $printAccent . '; }
    .bordered td { border: 1px solid #cbd5e1; }
    .bordered th { border: 1px solid ' . $printAccent . '; color: #ffffff; }
    .payment-table { border: 1px solid ' . $printAccent . '; color: #1e293b; }
    .payment-table td { border: 1px solid #cbd5e1; color: #1e293b; }
</style>

<!-- MAIN HEADER -->
<table cellpadding="1" border="0" width="100%" style="border-bottom: 1.5px solid ' . $printAccent . ';">
    <tr>
        <td width="52%" style="vertical-align: middle; padding-bottom:4px;">
            ' . (!empty($logo_base64) ? '<img src="@' . $logo_base64 . '" width="' . $logo_width . '">' : '<b style="font-size: 14pt; color:' . $printAccent . ';">' . htmlspecialchars(strtoupper($printSettings['company_name'] ?? 'FAST LINK')) . '</b>') . '
        </td>
        <td width="48%" align="right" style="vertical-align: top; font-size: 7.5pt; line-height: 1.3; color:#334155; padding-bottom:4px;">
            <b style="font-size: 9.5pt; color:' . $printAccent . ';">' . htmlspecialchars(strtoupper($printSettings['company_name'] ?? 'FAST LINK')) . '</b><br>
            ' . (!empty($printSettings['header_address']) ? nl2br(htmlspecialchars($printSettings['header_address'])) . '<br>' : '') . '
            ' . (!empty($printSettings['header_phone']) ? 'Tel: ' . htmlspecialchars($printSettings['header_phone']) . '<br>' : '') . '
            ' . (!empty($printSettings['header_email']) ? htmlspecialchars($printSettings['header_email']) . '<br>' : '') . '
            ' . (!empty($printSettings['header_subtitle']) ? '<span class="bold" style="color:#0f172a;">' . htmlspecialchars($printSettings['header_subtitle']) . '</span>' : '') . '
        </td>
    </tr>
</table>

<!-- TAX INVOICE BANNER -->
<table cellpadding="4" cellspacing="0" width="100%" style="margin-top:5px;">
    <tr class="bg-dark">
        <td class="text-center bold" style="font-size:9.5pt; letter-spacing:2px; line-height:1.1;">
            TAX INVOICE
        </td>
    </tr>
</table>

<!-- CLIENT AND INVOICE METADATA -->
<table cellpadding="2" border="0" width="100%" style="font-size: 7.8pt; margin-top:5px;">
    <tr>
        <td width="58%" style="vertical-align: top;">
            <table cellpadding="1.5" border="0" width="100%">
                <tr>
                    <td width="20%" class="bold" style="color:#1e293b;">M/s.</td>
                    <td width="4%" class="bold">:</td>
                    <td width="76%" class="bold" style="color:#0f172a;">' . htmlspecialchars(strtoupper($data['customer_name'] ?? '')) . '</td>
                </tr>' .
                (!empty($data['attention']) ? '<tr><td class="bold" style="color:#1e293b;">Attn</td><td class="bold">:</td><td>' . htmlspecialchars($data['attention']) . '</td></tr>' : '') . '
                <tr>
                    <td class="bold" style="color:#1e293b;">Tel</td>
                    <td class="bold">:</td>
                    <td>' . htmlspecialchars($data['customer_phone'] ?? '-') . '</td>
                </tr>
                <tr>
                    <td class="bold" style="color:#1e293b;">Email</td>
                    <td class="bold">:</td>
                    <td>' . htmlspecialchars($data['customer_email'] ?? '-') . '</td>
                </tr>
                <tr>
                    <td class="bold" style="color:#1e293b;">CPR / CR</td>
                    <td class="bold">:</td>
                    <td>' . htmlspecialchars($data['customer_cpr_cr'] ?? '-') . '</td>
                </tr>
                <tr>
                    <td class="bold" style="color:#1e293b;">Address</td>
                    <td class="bold">:</td>
                    <td>' . nl2br(htmlspecialchars($data['customer_address'] ?? '-')) . '</td>
                </tr>' .
                (!empty($data['trn_no']) ? '<tr><td class="bold" style="color:#1e293b;">TRN</td><td class="bold">:</td><td>' . htmlspecialchars($data['trn_no']) . '</td></tr>' : '') . '
            </table>
        </td>
        <td width="42%" style="vertical-align: top;">
            <table cellpadding="1.5" border="0" width="100%">
                <tr>
                    <td width="38%" class="bold text-right" style="color:' . $printAccent . ';">Invoice No</td>
                    <td width="5%" class="bold text-center">:</td>
                    <td width="57%" class="bold" style="color:#0f172a;">' . htmlspecialchars($data['invoice_no'] ?? '') . '</td>
                </tr>
                <tr>
                    <td class="bold text-right" style="color:' . $printAccent . ';">Inv Date</td>
                    <td class="bold text-center">:</td>
                    <td>' . (!empty($data['invoice_date']) ? htmlspecialchars(date('d-M-Y', strtotime($data['invoice_date']))) : '-') . '</td>
                </tr>
                <tr>
                    <td class="bold text-right" style="color:' . $printAccent . ';">Due Date</td>
                    <td class="bold text-center">:</td>
                    <td>' . (!empty($data['invoice_due_date']) ? htmlspecialchars(date('d-M-Y', strtotime($data['invoice_due_date']))) : '-') . '</td>
                </tr>' .
                (!empty($data['lpo_number']) ? '<tr><td class="bold text-right" style="color:' . $printAccent . ';">LPO No</td><td class="bold text-center">:</td><td>' . htmlspecialchars($data['lpo_number']) . '</td></tr>' : '') .
                (!empty($data['quotation_ref_no']) ? '<tr><td class="bold text-right" style="color:' . $printAccent . ';">Qtn Ref</td><td class="bold text-center">:</td><td>' . htmlspecialchars($data['quotation_ref_no']) . '</td></tr>' : '') . '
            </table>
        </td>
    </tr>
</table>

<!-- MAIN TAX GRID (Aligned with Invoice Editor) -->
<table class="bordered" cellpadding="3.5" style="font-size: 7.2pt; border-collapse: collapse; margin-top:6px;">
<thead>
<tr class="bg-dark bold">
    <th width="4%" align="center">No</th>
    <th width="18%" align="center">Agreement No</th>
    <th width="21%" align="left">Item / Description</th>
    <th width="8%" align="center">From</th>
    <th width="8%" align="center">To</th>
    <th width="4%" align="center">Qty</th>
    <th width="8%" align="right">Unit Price<br>(BHD)</th>
    <th width="9%" align="right">Excl.<br>VAT</th>
    <th width="5%" align="center">VAT<br>%</th>
    <th width="6%" align="right">VAT<br>Amt</th>
    <th width="9%" align="right">Total<br>(BHD)</th>
</tr>
</thead>
<tbody>';

foreach ($items as $index => $item) {
    $no = $index + 1;
    $agr_no = !empty($item['agreement_no']) ? htmlspecialchars($item['agreement_no']) : '-';
    $srv = !empty($item['item_name']) ? htmlspecialchars($item['item_name']) : '';
    $from = !empty($item['period_from']) ? date('d-m-y', strtotime($item['period_from'])) : '';
    $to = !empty($item['period_to']) ? date('d-m-y', strtotime($item['period_to'])) : '';
    $qty = is_numeric($item['qty'] ?? null) ? (float)$item['qty'] : 0;
    $u_price = is_numeric($item['price'] ?? null) ? (float)$item['price'] : 0;
    $amt_excl = $qty * $u_price;
    $vat_percent = is_numeric($item['vat'] ?? null) ? (float)$item['vat'] : 0;
    $vat_amount = ($amt_excl * $vat_percent) / 100;
    $amount_incl = $amt_excl + $vat_amount;

    $html .= '
        <tr>
            <td width="4%" class="text-center">' . $no . '</td>
            <td width="18%" class="text-center" style="white-space:nowrap;">' . $agr_no . '</td>
            <td width="21%">' . $srv . '</td>
            <td width="8%" class="text-center">' . $from . '</td>
            <td width="8%" class="text-center">' . $to . '</td>
            <td width="4%" class="text-center">' . $qty . '</td>
            <td width="8%" class="text-right">' . number_format($u_price, 3) . '</td>
            <td width="9%" class="text-right">' . number_format($amt_excl, 3) . '</td>
            <td width="5%" class="text-center">' . $vat_percent . '%</td>
            <td width="6%" class="text-right">' . number_format($vat_amount, 3) . '</td>
            <td width="9%" class="text-right bold">' . number_format($amount_incl, 3) . '</td>
        </tr>';
}

$html .= '
        <tr style="background-color:#ffffff; font-weight:bold; color:#0f172a;">
            <td colspan="9" class="text-right">SUBTOTAL (EXCL. VAT)</td>
            <td colspan="2" class="text-right">' . number_format((float)$data['subtotal'], 3) . '</td>
        </tr>
        <tr style="background-color:#ffffff; font-weight:bold; color:#0f172a;">
            <td colspan="9" class="text-right">VAT TOTAL</td>
            <td colspan="2" class="text-right">' . number_format((float)$data['vat_total'], 3) . '</td>
        </tr>
        <tr class="bg-dark bold" style="font-size:8pt;">
            <td colspan="9" class="text-right" style="color:#ffffff;">NET TOTAL (BHD)</td>
            <td colspan="2" class="text-right" style="color:#ffffff;">' . number_format((float)$data['grand_total'], 3) . '</td>
        </tr>
</tbody>
</table>';

if ($invTermsHtml !== '') {
    $html .= '
    <div style="margin-top:6px; font-size:7.5pt; color:#1e293b;">
        <b style="color:' . $printAccent . '; font-size:8pt;">Terms &amp; Conditions:</b>
        <div style="margin-top:2px; line-height:1.3;">' . $invTermsHtml . '</div>
    </div>';
}

$pdf->writeHTML($html, true, false, true, false, '');

// Payment Information (Left) + Company Seal & Authorized Signature (Right)
$pdf->Ln(3);
$blockTopY = $pdf->GetY();
$pageH = $pdf->getPageHeight();
if ($blockTopY > ($pageH - 62)) {
    $pdf->AddPage();
    $blockTopY = $pdf->GetY();
}

$payHtml = '
<table cellpadding="3" cellspacing="0" class="payment-table" style="width: 100%; font-size: 7.3pt; border: 1px solid ' . $printAccent . '; border-collapse: collapse; color:#1e293b;">
    <tr style="background-color:' . $printAccent . '; color:#ffffff; font-weight:bold;">
        <td colspan="2" align="center" style="font-size: 7.8pt; letter-spacing:1px; border: 1px solid ' . $printAccent . '; color:#ffffff;">PAYMENT INFORMATION</td>
    </tr>
    <tr style="background-color: #f8fafc;">
        <td width="34%" style="font-weight:bold; border:1px solid #cbd5e1; color:#0f172a;">ACCOUNT NAME:</td>
        <td width="66%" style="border:1px solid #cbd5e1; color:#1e293b;">' . htmlspecialchars($invSettings['payment_account_name']) . '</td>
    </tr>
    <tr>
        <td style="font-weight:bold; border:1px solid #cbd5e1; color:#0f172a;">A/C NUMBER:</td>
        <td style="border:1px solid #cbd5e1; color:#1e293b;">' . htmlspecialchars($invSettings['payment_account_no']) . '</td>
    </tr>
    <tr style="background-color: #f8fafc;">
        <td style="font-weight:bold; border:1px solid #cbd5e1; color:#0f172a;">BANK NAME:</td>
        <td style="border:1px solid #cbd5e1; color:#1e293b;">' . htmlspecialchars($invSettings['payment_bank_name']) . '</td>
    </tr>
    <tr>
        <td style="font-weight:bold; border:1px solid #cbd5e1; color:#0f172a;">BRANCH:</td>
        <td style="border:1px solid #cbd5e1; color:#1e293b;">' . htmlspecialchars($invSettings['payment_branch']) . '</td>
    </tr>
    <tr style="background-color: #f8fafc;">
        <td style="font-weight:bold; border:1px solid #cbd5e1; color:#0f172a;">IBAN:</td>
        <td style="font-weight:bold; border:1px solid #cbd5e1; color:#0f172a;">' . htmlspecialchars($invSettings['payment_iban']) . '</td>
    </tr>
    <tr>
        <td style="font-weight:bold; border:1px solid #cbd5e1; color:#0f172a;">SWIFT CODE:</td>
        <td style="border:1px solid #cbd5e1; color:#1e293b;">' . htmlspecialchars($invSettings['payment_swift_code']) . '</td>
    </tr>
    <tr style="background-color: #f8fafc;">
        <td style="font-weight:bold; border:1px solid #cbd5e1; color:#0f172a;">ACCOUNTS EMAIL:</td>
        <td style="border:1px solid #cbd5e1; color:#1e293b;">' . htmlspecialchars($invSettings['payment_accounts_email']) . '</td>
    </tr>
</table>';

$pdf->SetXY(10, $blockTopY);
$pdf->writeHTMLCell(102, 0, 10, $blockTopY, $payHtml, 0, 0, false, true, 'L', true);

// Right side: Authorized Signature & Company Seal
$rootDir = dirname(__DIR__);
$relSeal = ltrim(str_replace('\\', '/', (string)$invSettings['seal_signature_path']), '/');
$absSeal = $relSeal !== '' ? ($rootDir . '/' . $relSeal) : '';
$relSig  = ltrim(str_replace('\\', '/', (string)$invSettings['signature_path']), '/');
$absSig  = $relSig !== '' ? ($rootDir . '/' . $relSig) : '';
$hasSeal = ($absSeal !== '' && file_exists($absSeal) && is_file($absSeal) && @getimagesize($absSeal) !== false);
$hasSig  = ($absSig !== '' && file_exists($absSig) && is_file($absSig) && @getimagesize($absSig) !== false);

if ($hasSeal || $hasSig) {
    $rightEdge = $pdf->getPageWidth() - 10;
    $boxW = 36;
    $imgH = 22;
    $sigTopY = $blockTopY + 8;
    $lineY = $sigTopY + $imgH + 2;
    $sealBoxX = $rightEdge - $boxW;
    $sigBoxX = $hasSeal ? ($sealBoxX - $boxW - 6) : ($rightEdge - $boxW);

    $prevAutoBreak = $pdf->getAutoPageBreak();
    $prevBreakMargin = $pdf->getBreakMargin();
    $pdf->SetAutoPageBreak(false, 0);

    if ($hasSig) {
        $imgW = 32;
        $pdf->Image($absSig, $sigBoxX + (($boxW - $imgW) / 2), $sigTopY, $imgW, $imgH, '', '', 'T', true, 300, '', false, false, 0, 'CM');
        $pdf->SetDrawColor(180, 188, 204);
        $pdf->SetLineWidth(0.3);
        $pdf->Line($sigBoxX, $lineY, $sigBoxX + $boxW, $lineY);
        $pdf->SetXY($sigBoxX, $lineY + 1.5);
        $pdf->SetTextColor(90, 95, 105);
        $pdf->SetFont('helvetica', '', 8);
        $pdf->Cell($boxW, 4.5, 'Authorized Signature', 0, 0, 'C');
    }

    if ($hasSeal) {
        $imgW = 22;
        $pdf->Image($absSeal, $sealBoxX + (($boxW - $imgW) / 2), $sigTopY, $imgW, $imgH, '', '', 'T', true, 300, '', false, false, 0, 'CM');
        $pdf->SetDrawColor(180, 188, 204);
        $pdf->SetLineWidth(0.3);
        $pdf->Line($sealBoxX, $lineY, $sealBoxX + $boxW, $lineY);
        $pdf->SetXY($sealBoxX, $lineY + 1.5);
        $pdf->SetTextColor(90, 95, 105);
        $pdf->SetFont('helvetica', '', 8);
        $pdf->Cell($boxW, 4.5, 'Company Seal', 0, 0, 'C');
    }

    $pdf->SetAutoPageBreak($prevAutoBreak, $prevBreakMargin);
}

// Clean output buffer
while (ob_get_level() > 0) {
    ob_end_clean();
}

$pdf->Output('TaxInvoice_' . $data['invoice_no'] . '.pdf', 'I');
