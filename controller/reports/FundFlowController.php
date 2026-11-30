<?php
header('Content-Type: application/json');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(dirname(__DIR__)));
}

include_once(ROOT_PATH . '/model/db_connection/pdo_db_connection.php');
include_once(ROOT_PATH . '/model/common/pdoCommonFunctions.php');

class FundFlowController
{
    private $varPDOModelObj;
    private $pdo;

    public function __construct()
    {
        $this->varPDOModelObj = new CommonPDOModel();
        $this->pdo = $this->varPDOModelObj->varDBPDO;
    }

    private function getAllowedCompanyIds()
    {
        $ids = [];
        if (!empty($_SESSION['company_json'])) {
            $cData = json_decode($_SESSION['company_json'], true);
            if (is_array($cData)) {
                foreach ($cData as $c) {
                    if (isset($c['ids'])) {
                        $ids[] = (int)$c['ids'];
                    }
                }
            }
        }
        if (empty($ids)) {
            $ids = [(int)($_SESSION['company_id'] ?? 1)];
        }
        return array_values(array_unique($ids));
    }

    private function resolveCompanyFilter($reqCompanyId)
    {
        $allowed = $this->getAllowedCompanyIds();
        $req = trim((string)$reqCompanyId);
        if ($req !== '' && strtolower($req) !== 'all') {
            $cid = (int)$req;
            return in_array($cid, $allowed, true) ? [$cid] : [-1];
        }
        return $allowed;
    }

    public function handleRequest()
    {
        $action = $_GET['action'] ?? $_POST['action'] ?? '';
        switch ($action) {
            case 'GetMonthlySummary':
                $this->getMonthlySummary();
                break;
            case 'GetMonthlyDetails':
                $this->getMonthlyDetails();
                break;
            case 'GetOverdueDetails':
                $this->getOverdueDetails();
                break;
            case 'UpdateChequeStatus':
                $this->updateChequeStatus();
                break;
            default:
                echo json_encode(['status' => false, 'message' => 'Invalid Action']);
                break;
        }
    }

    private function getMonthlySummary()
    {
        $start = !empty($_GET['start_date']) ? date('Y-m-d', strtotime($_GET['start_date'])) : date('Y-01-01');
        $end   = !empty($_GET['end_date']) ? date('Y-m-d', strtotime($_GET['end_date'])) : date('Y-12-31');
        if ($start > $end) {
            $tmp = $start; $start = $end; $end = $tmp;
        }

        $companyIds = $this->resolveCompanyFilter($_GET['company_id'] ?? 'all');
        $inCompSql  = implode(',', array_map('intval', $companyIds));

        $targetDateSql = "CASE WHEN LOWER(COALESCE(l.payment_method, '')) LIKE '%cheque%' THEN COALESCE(l.cheque_date, l.trans_date) ELSE l.trans_date END";
        $effCompSql    = "COALESCE(NULLIF(l.company_id, 0), vc.company_id, 1)";

        $sqlLedger = "
            SELECT
                DATE_FORMAT($targetDateSql, '%Y-%m') AS month_key,
                DATE_FORMAT($targetDateSql, '%b %Y') AS month_name,
                SUM(COALESCE(l.debit, 0)) AS total_billed,
                SUM(CASE WHEN LOWER(REPLACE(COALESCE(l.payment_method, ''), ' ', '')) = 'cash' THEN COALESCE(l.credit, 0) ELSE 0 END) AS cash_credit,
                SUM(CASE WHEN LOWER(REPLACE(COALESCE(l.payment_method, ''), ' ', '')) IN ('banktransfer', 'bank') THEN COALESCE(l.credit, 0) ELSE 0 END) AS bank_transfer_credit,
                SUM(CASE WHEN LOWER(REPLACE(COALESCE(l.payment_method, ''), ' ', '')) IN ('card', 'creditcard', 'debitcard', 'benefit', 'benefitpay') THEN COALESCE(l.credit, 0) ELSE 0 END) AS card_benefit_credit,
                SUM(CASE WHEN LOWER(COALESCE(l.payment_method, '')) LIKE '%cheque%' AND l.cheque_status = 'Collected' THEN COALESCE(l.credit, 0) ELSE 0 END) AS collected_cheques,
                SUM(CASE WHEN LOWER(COALESCE(l.payment_method, '')) NOT LIKE '%cheque%'
                          AND LOWER(REPLACE(COALESCE(l.payment_method, ''), ' ', '')) NOT IN ('cash', 'banktransfer', 'bank', 'card', 'creditcard', 'debitcard', 'benefit', 'benefitpay', 'n/a', '')
                         THEN COALESCE(l.credit, 0) ELSE 0 END) AS other_payment_credit,
                SUM(CASE WHEN LOWER(COALESCE(l.payment_method, '')) LIKE '%cheque%' AND (l.cheque_status = 'Pending' OR l.cheque_status IS NULL OR l.cheque_status = '') THEN COALESCE(l.credit, 0) ELSE 0 END) AS pending_cheques,
                SUM(CASE WHEN LOWER(COALESCE(l.payment_method, '')) LIKE '%cheque%' AND l.cheque_status = 'Bounced' THEN COALESCE(l.credit, 0) ELSE 0 END) AS bounced_cheques
            FROM tbl_customer_ledger l
            LEFT JOIN tbl_vehicle_rentout_contracts vc ON vc.ids = l.contract_ids
            WHERE $effCompSql IN ($inCompSql)
              AND $targetDateSql BETWEEN ? AND ?
            GROUP BY month_key, month_name
            ORDER BY month_key ASC
        ";
        $stmt = $this->pdo->prepare($sqlLedger);
        $stmt->execute([$start, $end]);
        $ledgerRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Expense Vouchers (finalized only)
        $expenseByMonth = [];
        try {
            $sqlExp = "
                SELECT
                    DATE_FORMAT(ev.expensevoucher_date, '%Y-%m') AS month_key,
                    DATE_FORMAT(ev.expensevoucher_date, '%b %Y') AS month_name,
                    SUM(COALESCE(ev.grand_total, 0)) AS expense_total
                FROM expensevoucher ev
                WHERE COALESCE(ev.draft, 'No') = 'No'
                  AND COALESCE(NULLIF(ev.company_id, 0), 1) IN ($inCompSql)
                  AND ev.expensevoucher_date BETWEEN ? AND ?
                GROUP BY month_key, month_name
            ";
            $stmtExp = $this->pdo->prepare($sqlExp);
            $stmtExp->execute([$start, $end]);
            foreach ($stmtExp->fetchAll(PDO::FETCH_ASSOC) as $er) {
                $expenseByMonth[$er['month_key']] = [
                    'month_name' => $er['month_name'],
                    'amount'     => (float)$er['expense_total']
                ];
            }
        } catch (\Throwable $e) {}

        // Approved Refunds
        $refundByMonth = [];
        try {
            $sqlRef = "
                SELECT
                    DATE_FORMAT(r.date, '%Y-%m') AS month_key,
                    DATE_FORMAT(r.date, '%b %Y') AS month_name,
                    SUM(COALESCE(r.amount, 0)) AS refund_total
                FROM tbl_refund_requests r
                LEFT JOIN tbl_vehicle_rentout_contracts vc ON vc.agreement_no = r.agreement_no
                WHERE r.status = 'Approved'
                  AND COALESCE(NULLIF(vc.company_id, 0), 1) IN ($inCompSql)
                  AND r.date BETWEEN ? AND ?
                GROUP BY month_key, month_name
            ";
            $stmtRef = $this->pdo->prepare($sqlRef);
            $stmtRef->execute([$start, $end]);
            foreach ($stmtRef->fetchAll(PDO::FETCH_ASSOC) as $rr) {
                $refundByMonth[$rr['month_key']] = [
                    'month_name' => $rr['month_name'],
                    'amount'     => (float)$rr['refund_total']
                ];
            }
        } catch (\Throwable $e) {}

        // Backdate Overdue Cheques (Pending before start_date)
        $backdateOverdue = 0.0;
        try {
            $sqlOverdue = "
                SELECT SUM(COALESCE(l.credit, 0)) AS total_pending
                FROM tbl_customer_ledger l
                LEFT JOIN tbl_vehicle_rentout_contracts vc ON vc.ids = l.contract_ids
                WHERE $effCompSql IN ($inCompSql)
                  AND LOWER(COALESCE(l.payment_method, '')) LIKE '%cheque%'
                  AND (l.cheque_status = 'Pending' OR l.cheque_status IS NULL OR l.cheque_status = '')
                  AND $targetDateSql < ?
            ";
            $stmtOv = $this->pdo->prepare($sqlOverdue);
            $stmtOv->execute([$start]);
            $backdateOverdue = (float)($stmtOv->fetchColumn() ?: 0);
        } catch (\Throwable $e) {}

        // Merge monthly timeline
        $timelineMap = [];
        foreach ($ledgerRows as $lr) {
            $mk = $lr['month_key'];
            $realized = (float)$lr['cash_credit']
                + (float)$lr['bank_transfer_credit']
                + (float)$lr['card_benefit_credit']
                + (float)$lr['collected_cheques']
                + (float)$lr['other_payment_credit'];

            $timelineMap[$mk] = [
                'month_key'            => $mk,
                'month_name'           => $lr['month_name'],
                'total_billed'         => (float)$lr['total_billed'],
                'cash_credit'          => (float)$lr['cash_credit'],
                'bank_transfer_credit' => (float)$lr['bank_transfer_credit'],
                'card_benefit_credit'  => (float)$lr['card_benefit_credit'],
                'collected_cheques'    => (float)$lr['collected_cheques'],
                'other_payment_credit' => (float)$lr['other_payment_credit'],
                'realized_inflow'      => $realized,
                'pending_cheques'      => (float)$lr['pending_cheques'],
                'bounced_cheques'      => (float)$lr['bounced_cheques'],
                'expense_outflow'      => 0.0,
                'refund_outflow'       => 0.0,
                'total_outflow'        => 0.0,
            ];
        }

        foreach ($expenseByMonth as $mk => $info) {
            if (!isset($timelineMap[$mk])) {
                $timelineMap[$mk] = [
                    'month_key' => $mk, 'month_name' => $info['month_name'],
                    'total_billed' => 0.0, 'cash_credit' => 0.0, 'bank_transfer_credit' => 0.0,
                    'card_benefit_credit' => 0.0, 'collected_cheques' => 0.0, 'other_payment_credit' => 0.0,
                    'realized_inflow' => 0.0, 'pending_cheques' => 0.0, 'bounced_cheques' => 0.0,
                    'expense_outflow' => 0.0, 'refund_outflow' => 0.0, 'total_outflow' => 0.0,
                ];
            }
            $timelineMap[$mk]['expense_outflow'] += $info['amount'];
        }

        foreach ($refundByMonth as $mk => $info) {
            if (!isset($timelineMap[$mk])) {
                $timelineMap[$mk] = [
                    'month_key' => $mk, 'month_name' => $info['month_name'],
                    'total_billed' => 0.0, 'cash_credit' => 0.0, 'bank_transfer_credit' => 0.0,
                    'card_benefit_credit' => 0.0, 'collected_cheques' => 0.0, 'other_payment_credit' => 0.0,
                    'realized_inflow' => 0.0, 'pending_cheques' => 0.0, 'bounced_cheques' => 0.0,
                    'expense_outflow' => 0.0, 'refund_outflow' => 0.0, 'total_outflow' => 0.0,
                ];
            }
            $timelineMap[$mk]['refund_outflow'] += $info['amount'];
        }

        ksort($timelineMap);

        $totals = [
            'total_billed'         => 0.0,
            'realized_inflow'      => 0.0,
            'cash_credit'          => 0.0,
            'bank_transfer_credit' => 0.0,
            'card_benefit_credit'  => 0.0,
            'collected_cheques'    => 0.0,
            'other_payment_credit' => 0.0,
            'pending_cheques'      => 0.0,
            'bounced_cheques'      => 0.0,
            'backdate_overdue'     => $backdateOverdue,
            'expense_outflow'      => 0.0,
            'refund_outflow'       => 0.0,
            'total_outflow'        => 0.0,
        ];

        $timeline = [];
        foreach ($timelineMap as $mk => $row) {
            $row['total_outflow'] = $row['expense_outflow'] + $row['refund_outflow'];
            $timeline[] = $row;

            $totals['total_billed']         += $row['total_billed'];
            $totals['realized_inflow']      += $row['realized_inflow'];
            $totals['cash_credit']          += $row['cash_credit'];
            $totals['bank_transfer_credit'] += $row['bank_transfer_credit'];
            $totals['card_benefit_credit']  += $row['card_benefit_credit'];
            $totals['collected_cheques']    += $row['collected_cheques'];
            $totals['other_payment_credit'] += $row['other_payment_credit'];
            $totals['pending_cheques']      += $row['pending_cheques'];
            $totals['bounced_cheques']      += $row['bounced_cheques'];
            $totals['expense_outflow']      += $row['expense_outflow'];
            $totals['refund_outflow']       += $row['refund_outflow'];
            $totals['total_outflow']        += $row['total_outflow'];
        }

        $totals['unpaid_balance'] = $totals['total_billed'] - $totals['realized_inflow'];
        $totals['expected_in']    = $totals['unpaid_balance'] + $totals['pending_cheques'];
        $totals['net_cash_flow']  = $totals['realized_inflow'] - $totals['total_outflow'];

        echo json_encode([
            'status'   => true,
            'data'     => $timeline,
            'totals'   => $totals,
            'overdue'  => $backdateOverdue
        ], JSON_INVALID_UTF8_SUBSTITUTE);
    }

    private function getMonthlyDetails()
    {
        $month = trim((string)($_GET['month'] ?? date('Y-m')));
        $companyIds = $this->resolveCompanyFilter($_GET['company_id'] ?? 'all');
        $inCompSql  = implode(',', array_map('intval', $companyIds));

        $targetDateSql = "CASE WHEN LOWER(COALESCE(l.payment_method, '')) LIKE '%cheque%' THEN COALESCE(l.cheque_date, l.trans_date) ELSE l.trans_date END";
        $effCompSql    = "COALESCE(NULLIF(l.company_id, 0), vc.company_id, 1)";

        $sql = "
            SELECT
                c.customer_name,
                c.customer_mobile,
                SUM(COALESCE(l.debit, 0)) AS billed,
                SUM(CASE WHEN LOWER(COALESCE(l.payment_method, '')) NOT LIKE '%cheque%' OR l.cheque_status = 'Collected' THEN COALESCE(l.credit, 0) ELSE 0 END) AS realized,
                SUM(COALESCE(l.debit, 0)) - SUM(CASE WHEN LOWER(COALESCE(l.payment_method, '')) NOT LIKE '%cheque%' OR l.cheque_status = 'Collected' THEN COALESCE(l.credit, 0) ELSE 0 END) AS balance,
                SUM(CASE WHEN LOWER(COALESCE(l.payment_method, '')) LIKE '%cheque%' AND (l.cheque_status = 'Pending' OR l.cheque_status IS NULL OR l.cheque_status = '') THEN COALESCE(l.credit, 0) ELSE 0 END) AS pending_cheque_amount
            FROM tbl_customer_ledger l
            JOIN customer_details c ON l.customer_code = c.customer_id
            LEFT JOIN tbl_vehicle_rentout_contracts vc ON vc.ids = l.contract_ids
            WHERE $effCompSql IN ($inCompSql)
              AND DATE_FORMAT($targetDateSql, '%Y-%m') = ?
            GROUP BY c.customer_id, c.customer_name, c.customer_mobile
            HAVING billed != 0 OR realized != 0 OR balance != 0 OR pending_cheque_amount != 0
            ORDER BY balance DESC, billed DESC
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$month]);
        echo json_encode([
            'status' => true,
            'data'   => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ], JSON_INVALID_UTF8_SUBSTITUTE);
    }

    private function getOverdueDetails()
    {
        $start = !empty($_GET['start_date']) ? date('Y-m-d', strtotime($_GET['start_date'])) : date('Y-01-01');
        $end   = !empty($_GET['end_date']) ? date('Y-m-d', strtotime($_GET['end_date'])) : date('Y-12-31');
        $companyIds = $this->resolveCompanyFilter($_GET['company_id'] ?? 'all');
        $inCompSql  = implode(',', array_map('intval', $companyIds));

        $targetDateSql = "CASE WHEN LOWER(COALESCE(l.payment_method, '')) LIKE '%cheque%' THEN COALESCE(l.cheque_date, l.trans_date) ELSE l.trans_date END";
        $effCompSql    = "COALESCE(NULLIF(l.company_id, 0), vc.company_id, 1)";

        $sql = "
            SELECT
                l.ids,
                COALESCE(NULLIF(l.cheque_status, ''), 'Pending') AS cheque_status,
                c.customer_name,
                c.customer_mobile,
                l.credit AS amount,
                COALESCE(l.cheque_date, l.trans_date) AS cheque_date,
                l.ref_no,
                b1.bank_name AS from_bank,
                b2.bank_name AS to_bank,
                CASE WHEN $targetDateSql < ? THEN 1 ELSE 0 END AS is_backdate_overdue
            FROM tbl_customer_ledger l
            JOIN customer_details c ON l.customer_code = c.customer_id
            LEFT JOIN tbl_vehicle_rentout_contracts vc ON vc.ids = l.contract_ids
            LEFT JOIN tbl_banks b1 ON l.bank_id = b1.ids
            LEFT JOIN tbl_banks b2 ON l.company_bank_id = b2.ids
            WHERE $effCompSql IN ($inCompSql)
              AND LOWER(COALESCE(l.payment_method, '')) LIKE '%cheque%'
              AND (l.cheque_status = 'Pending' OR l.cheque_status IS NULL OR l.cheque_status = '')
              AND $targetDateSql <= ?
            ORDER BY is_backdate_overdue DESC, cheque_date ASC
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$start, $end]);
        echo json_encode([
            'status' => true,
            'data'   => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ], JSON_INVALID_UTF8_SUBSTITUTE);
    }

    private function updateChequeStatus()
    {
        $id = (int)($_POST['id'] ?? 0);
        $actionType = trim((string)($_POST['status_action'] ?? ''));
        $statusMap = [
            'Collect' => 'Collected',
            'Bounce'  => 'Bounced',
            'Revoke'  => 'Pending',
        ];
        if ($id <= 0 || !isset($statusMap[$actionType])) {
            echo json_encode(['status' => false, 'message' => 'Invalid cheque status update request.']);
            return;
        }

        $allowed = $this->getAllowedCompanyIds();
        $inAllowed = implode(',', array_map('intval', $allowed));

        $newStatus = $statusMap[$actionType];
        $stmt = $this->pdo->prepare("
            UPDATE tbl_customer_ledger l
            LEFT JOIN tbl_vehicle_rentout_contracts vc ON vc.ids = l.contract_ids
            SET l.cheque_status = ?
            WHERE l.ids = ?
              AND COALESCE(NULLIF(l.company_id, 0), vc.company_id, 1) IN ($inAllowed)
        ");
        $stmt->execute([$newStatus, $id]);

        echo json_encode([
            'status'  => true,
            'message' => "Cheque marked as {$newStatus}."
        ]);
    }
}

$controller = new FundFlowController();
$controller->handleRequest();
