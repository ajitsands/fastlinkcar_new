<?php
// ini_set('display_errors', 1);
// error_reporting(E_ALL);
$db = new ClassDatabaseConnection();
$pdo = $db->pdo;

$term = trim($_GET['term'] ?? '');
$customerCode = trim($_GET['customer_code'] ?? '');

$sql = "SELECT id, quotation_no, customer_code, customer_name, attention, DATE_FORMAT(quotation_date, '%d-%b-%Y') AS qtnformatted_date
        FROM quotations
        WHERE quotation_status = 'Approved'
          AND (quotation_no LIKE :term1 OR customer_name LIKE :term2)";
$params = [
    ':term1' => "%$term%",
    ':term2' => "%$term%"
];

if ($customerCode !== '') {
    $sql .= " AND customer_code = :customer_code";
    $params[':customer_code'] = $customerCode;
}

$sql .= " ORDER BY id DESC LIMIT 50";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);


$data = [];

while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

   $data[] = $row;
}

echo json_encode($data);