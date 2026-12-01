<?php
// ini_set('display_errors', 1);
// error_reporting(E_ALL);
$db = new ClassDatabaseConnection();
$pdo = $db->pdo;

$ids = $_GET['id'] ?? '';


$stmt = $pdo->prepare("
    SELECT
        q.id,
        q.quotation_no,
        q.customer_code,
        COALESCE(NULLIF(q.customer_name, ''), cd.customer_name) AS customer_name,
        DATE_FORMAT(q.quotation_date, '%d-%b-%Y') AS qtnformatted_date,
        COALESCE(NULLIF(q.customer_phone, ''), cd.customer_mobile) AS customer_phone,
        COALESCE(NULLIF(q.customer_email, ''), cd.customer_email) AS customer_email,
        COALESCE(NULLIF(q.customer_address, ''), cd.customer_addr, cd.customer_address) AS customer_address,
        COALESCE(NULLIF(q.attention, ''), cd.customer_attn) AS attention,
        q.items,
        COALESCE(NULLIF(q.customer_cpr_cr, ''), cd.customer_cr_cpr) AS customer_cr_cpr,
        cd.nationality,
        cd.license_no,
        cd.license_issue_place,
        cd.license_expiry_date,
        cd.phone_1,
        cd.customer_account_id,
        ca.account_name
    FROM quotations q
    LEFT JOIN customer_details cd ON cd.customer_id = q.customer_code
    LEFT JOIN tbl_customer_accounts ca ON ca.ids = cd.customer_account_id
    WHERE q.quotation_status = 'Approved' AND q.id = :ids
");

$stmt->execute([
    ':ids' => $ids
]);


$data = [];

while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

   $data[] = $row;
}

echo json_encode($data);