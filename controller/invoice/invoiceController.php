<?php
session_start();
header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
class InvocieController
{
    var $varPDOModelObj;
    public $json, $actionevents;
    public $params = array();

    public $userId, $name, $role_id, $role_name, $username, $password, $id;
    public $email, $phoneNumber, $companies, $image, $createdDate, $ReturnData, $userStatus, $t_c_name, $terms_condition;
    public $invoice_id, $original_draft, $action_type, $save_type, $draft_flag,$customer_code, $customer_name, $customer_phone, $customer_email, $customer_address, $invoice_date, $invoice_due_date;
    public $items, $subtotal, $vat_total, $grand_total, $total_discount, $total_discount_amount, $after_discount_amount, $storage_company_id, $storage_company_name, $storage_username, $storage_userid;
    public $allItemSubtotal, $reference_number,$attentionValue, $doc_type, $draft, $invoice_number, $startDate, $endDate, $lpo_no, $qtn_ref_no, $transaction_no,$company_code,$customer_cpr_cr,$customer_type,$customer_account_type,$termsContentValue;
    public $company_id, $user_id, $company_name;
    function __construct()
    {
        $this->varPDOModelObj = new CommonPDOModel();

        
        // User fields
    
        $this->id = $_POST['id'] ?? null;
        
        $this->company_id = $_POST['company_id'] ?? $_SESSION['company_id'] ?? 1;
        $this->user_id = $_SESSION['user_id'] ?? 1;
        $this->actionevents = $_POST['action'] ?? null;
        date_default_timezone_set('Asia/Bahrain');
        $this->createdDate = date('Y-m-d H:i:s');
        
        $this->invoice_id = $_POST['invoice_id'] ?? null;
        $this->invoice_number = $_POST['invoice_number'] ?? null;
        
        $this->original_draft = $_POST['original_draft'] ?? null;
        $this->action_type = $_POST['action_type'] ?? null;
        $this->save_type = $_POST['save_type'] ?? null;
        if($this->save_type == "draft"){
            $this->doc_type = "QD";
            $this->draft_flag = "Yes";
        } else {
           $this->doc_type = "QT";
            $this->draft_flag = "No";
        }
        $this->customer_code = $_POST['customer_code'] ?? null;
        $this->customer_name = $_POST['customer_name'] ?? null;
        $this->customer_phone = $_POST['customer_phone'] ?? null;
        $this->customer_email = $_POST['customer_email'] ?? null;
        $this->customer_cpr_cr = $_POST['customer_cpr_cr'] ?? null;
        $this->customer_type = $_POST['customer_type'] ?? null;
        $this->customer_account_type = $_POST['customer_account_type'] ?? null;
        $this->termsContentValue = $_POST['termsContentValue'] ?? null;
        
        $this->customer_address = $_POST['customer_address'] ?? null;
        $this->invoice_date = !empty($_POST['invoice_date']) ? $_POST['invoice_date'] : null;
        $this->invoice_due_date = !empty($_POST['invoice_due_date']) ? $_POST['invoice_due_date'] : null;
        
        $this->items = $_POST['items'] ?? [];
        $this->subtotal = isset($_POST['subtotal']) && $_POST['subtotal'] !== '' ? floatval($_POST['subtotal']) : 0;
        $this->vat_total = isset($_POST['vat_total']) && $_POST['vat_total'] !== '' ? floatval($_POST['vat_total']) : 0;
        $this->grand_total = isset($_POST['grand_total']) && $_POST['grand_total'] !== '' ? floatval($_POST['grand_total']) : 0; 
        
        $this->total_discount = isset($_POST['total_discount']) && $_POST['total_discount'] !== '' ? floatval($_POST['total_discount']) : 0;
        $this->total_discount_amount = isset($_POST['total_discount_amount']) && $_POST['total_discount_amount'] !== '' ? floatval($_POST['total_discount_amount']) : 0;
        $this->after_discount_amount = isset($_POST['after_discount_amount']) && $_POST['after_discount_amount'] !== '' ? floatval($_POST['after_discount_amount']) : 0;
        $this->storage_company_id = $_POST['company_id'] ?? $_SESSION['company_id'] ?? 1;
        $this->storage_company_name = $_POST['company_name'] ?? $_SESSION['company_name'] ?? '';
        $this->storage_username = $_SESSION['user_name'] ?? '';
        $this->storage_userid = $_SESSION['user_id'] ?? 1;
        $this->company_code = $_POST['company_code'] ?? $_SESSION['company_code'] ?? 'FL';
        $this->allItemSubtotal = $_POST['allItemSubtotal'] ?? null;
        
        $this->reference_number  = $_POST['reference_number'] ?? null;
       // $this->itemNamesThroughPost = $_POST['items'];
        
      
        $this->attentionValue = $_POST['attentionValue'] ?? null;
        
        $this->lpo_no = $_POST['lpo_no'] ?? null;
        $this->qtn_ref_no = $_POST['qtn_ref_no'] ?? null;
        $this->transaction_no = $_POST['transaction_no'] ?? null;
        
        $this->draft = $_POST['draft'] ?? null;
        
        $this->startDate = !empty($_POST['startDate']) 
            ? date('Y-m-d', strtotime($_POST['startDate'])) 
            : date('Y-01-01');
        
        $this->endDate = !empty($_POST['endDate']) 
            ? date('Y-m-d', strtotime($_POST['endDate'])) 
            : date('Y-12-31');
        
        
        
       
    }

    private function ensureInvoiceSchema()
    {
        try {
            $cols = [
                'customer_type' => "ALTER TABLE invoices ADD COLUMN customer_type VARCHAR(100) NULL AFTER customer_cpr_cr",
                'customer_account_type' => "ALTER TABLE invoices ADD COLUMN customer_account_type VARCHAR(150) NULL AFTER customer_type",
                'terms' => "ALTER TABLE invoices ADD COLUMN terms LONGTEXT NULL AFTER quotation_ref_no",
            ];
            foreach ($cols as $col => $ddl) {
                $chk = $this->varPDOModelObj->selectexecuteQuery("SHOW COLUMNS FROM invoices LIKE '{$col}'");
                if ($chk && $chk->rowCount() == 0) {
                    $this->varPDOModelObj->executeQuery($ddl);
                }
            }

            $this->varPDOModelObj->executeQuery("
                CREATE TABLE IF NOT EXISTS tbl_invoice_terms_condition (
                    ids INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
                    t_c_name VARCHAR(255) NOT NULL,
                    terms_condition LONGTEXT NOT NULL,
                    company_id INT NOT NULL DEFAULT 1,
                    user_id INT NULL,
                    is_default TINYINT(1) NOT NULL DEFAULT 0,
                    created_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");

            $this->varPDOModelObj->executeQuery("
                CREATE TABLE IF NOT EXISTS tbl_invoice_print_settings (
                    ids INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
                    company_id INT NOT NULL DEFAULT 1,
                    seal_signature_path VARCHAR(500) NULL,
                    signature_path VARCHAR(500) NULL,
                    payment_account_name VARCHAR(255) NULL,
                    payment_account_no VARCHAR(150) NULL,
                    payment_bank_name VARCHAR(255) NULL,
                    payment_branch VARCHAR(255) NULL,
                    payment_iban VARCHAR(150) NULL,
                    payment_swift_code VARCHAR(100) NULL,
                    payment_accounts_email VARCHAR(255) NULL,
                    updated_by INT NULL,
                    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY uq_inv_print_company (company_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        } catch (\Throwable $ignore) {}
    }

    private function getDefaultInvoiceSettingsForCompany($companyId)
    {
        $companyId = (int)$companyId;
        $compName = 'FASTLINK TRADING SERVICES Co W.L.L';
        $compEmail = 'accounts@fastlinkcarrental.com';
        try {
            $st = $this->varPDOModelObj->selectexecuteQuery("SELECT company_name, company_email FROM tbl_company WHERE ids = ? LIMIT 1", [$companyId]);
            if ($st) {
                $c = $st->fetch(PDO::FETCH_ASSOC);
                if (!empty($c['company_name'])) $compName = $c['company_name'];
                if (!empty($c['company_email'])) $compEmail = $c['company_email'];
            }
        } catch (\Throwable $ignore) {}

        $defaults = [
            'company_id'             => $companyId,
            'seal_signature_path'    => 'assets/img/logo_new/default_company_seal.png',
            'signature_path'         => 'assets/img/logo_new/default_authorized_signature.png',
            'payment_account_name'   => strtoupper($compName),
            'payment_account_no'     => '0010 578804 001',
            'payment_bank_name'      => 'AHLI UNITED BANK',
            'payment_branch'         => 'SEEF DISTRICT',
            'payment_iban'           => 'BH28AUBB00010578804001',
            'payment_swift_code'     => 'AUBBB HBM',
            'payment_accounts_email' => $compEmail,
        ];

        try {
            $st2 = $this->varPDOModelObj->selectexecuteQuery("SELECT * FROM tbl_invoice_print_settings WHERE company_id = ? LIMIT 1", [$companyId]);
            if ($st2) {
                $row = $st2->fetch(PDO::FETCH_ASSOC);
                if ($row) {
                    foreach ($defaults as $k => $v) {
                        if ($k === 'seal_signature_path' || $k === 'signature_path') {
                            if (array_key_exists($k, $row) && $row[$k] !== null) {
                                $defaults[$k] = $row[$k];
                            }
                        } elseif (isset($row[$k]) && $row[$k] !== null && $row[$k] !== '') {
                            $defaults[$k] = $row[$k];
                        }
                    }
                }
            }
        } catch (\Throwable $ignore) {}

        $rootDir = defined('ROOT_PATH') ? ROOT_PATH : dirname(__DIR__, 2);
        $relSeal = ltrim(str_replace('\\', '/', (string)$defaults['seal_signature_path']), '/');
        $absSeal = $relSeal !== '' ? ($rootDir . '/' . $relSeal) : '';
        $defaults['seal_rel_path'] = ($absSeal !== '' && file_exists($absSeal)) ? $relSeal : '';

        $relSig = ltrim(str_replace('\\', '/', (string)$defaults['signature_path']), '/');
        $absSig = $relSig !== '' ? ($rootDir . '/' . $relSig) : '';
        $defaults['signature_rel_path'] = ($absSig !== '' && file_exists($absSig)) ? $relSig : '';

        return $defaults;
    }

    function SQLArray()
    {
        $array = array();

       
        $array[8] = "SELECT * FROM invoices WHERE company_id = :company_ids and draft =:draft AND invoice_date BETWEEN :start_date AND :end_date order by id desc ";
        
        $this->params[8] = [
             ':company_ids' => $this->company_id,
             ':draft' => $this->draft,
             ':start_date'  => $this->startDate,
             ':end_date'    => $this->endDate
             
        ];
        
        $array[9] = "SELECT i.*,
                            COALESCE(NULLIF(i.customer_type, ''), cd.customer_type, '') AS customer_type,
                            COALESCE(NULLIF(i.customer_account_type, ''), ca.account_name, cd.customer_type, '') AS customer_account_type
                     FROM invoices i
                     LEFT JOIN customer_details cd ON cd.customer_id = i.customer_code
                     LEFT JOIN tbl_customer_accounts ca ON ca.ids = cd.customer_account_id
                     WHERE i.id = :invoiceId ";
        
        $this->params[9] = [
             ':invoiceId' => $this->invoice_id
             
        ];
       
        return $array;
    }

    function DataRequest($action)
    {
        $var = $this->SQLArray();

        switch ($action) {

            
            case 'SaveInvocie':
                    try {
                        $this->ensureInvoiceSchema();
                        $isUpdate = ($this->action_type === 'update' && !empty($this->invoice_id));
                
                        if ($isUpdate) {
                            
                              
                                
                            $sqlUpdate = "UPDATE invoices SET
                                        customer_code = :customer_code,
                                        customer_name = :customer_name,
                                        invoice_date = :invoice_date,
                                        invoice_due_date = :invoice_due_date,
                                        customer_phone = :customer_phone,
                                        customer_email = :customer_email,
                                        customer_cpr_cr = :customer_cpr_cr,
                                        customer_type = :customer_type,
                                        customer_account_type = :customer_account_type,
                                        customer_address = :customer_address,
                                        items = :items,
                                        subtotal = :subtotal,
                                        vat_total = :vat_total,
                                        grand_total = :grand_total,
                                        draft = :draft,
                                        reference_number = :reference_number,
                                        total_discount = :total_discount,
                                        total_discount_amount = :total_discount_amount,
                                        after_discount_amount = :after_discount_amount,
                                        user_id = :user_id,
                                        user_name = :user_name,
                                        company_id = :company_id,
                                        company_name = :company_name,
                                        allItemSubtotal = :allItemSubtotal,
                                        attention = :attention,
                                        lpo_number = :lpo_number, 
                                        trn_no = :trn_no,
                                        quotation_ref_no = :quotation_ref_no,
                                        terms = :terms
                                    WHERE id = :invoice_id";
                            $updateParams = [
                                ':customer_code' => $this->customer_code,
                                ':customer_name' => $this->customer_name,
                                ':invoice_date' => $this->invoice_date,
                                ':invoice_due_date' => $this->invoice_due_date,
                                ':customer_phone' => $this->customer_phone,
                                ':customer_email' => $this->customer_email,
                                ':customer_cpr_cr' => $this->customer_cpr_cr,
                                ':customer_type' => $this->customer_type,
                                ':customer_account_type' => $this->customer_account_type,
                                ':customer_address' => $this->customer_address,
                                ':items' => json_encode($this->items),
                                ':subtotal' => $this->subtotal,
                                ':vat_total' => $this->vat_total,
                                ':grand_total' => $this->grand_total,
                                ':draft' => $this->draft_flag,
                                ':reference_number' => $this->reference_number,
                                ':total_discount' => $this->total_discount,
                                ':total_discount_amount' => $this->total_discount_amount,
                                ':after_discount_amount' => $this->after_discount_amount,
                                ':user_id' => $this->storage_userid,
                                ':user_name' => $this->storage_username,
                                ':company_id' => $this->storage_company_id,
                                ':company_name' => $this->storage_company_name,
                                ':allItemSubtotal' => $this->allItemSubtotal,
                                ':attention' => $this->attentionValue,
                                ':lpo_number' => $this->lpo_no,
                                ':trn_no' => $this->transaction_no,
                                ':quotation_ref_no' => $this->qtn_ref_no,
                                ':terms' => $this->termsContentValue,
                                ':invoice_id' => $this->invoice_id
                             ];
                             
                             $result =$this->varPDOModelObj->UpdateTable($sqlUpdate,$updateParams);
                             
                              echo json_encode([
                                "status"  => 'Success',
                                "msg_text"  => 'Updated successfully',
                                "message" =>  $this->invoice_number
                            ]);
                            
                           // echo "Quotation updated successfully.";
                        } else {
                            
                            $this->varPDOModelObj->Begin();
                           
                         
                            $invoiceNo=$this->generateInvoiceNo($this->varPDOModelObj,$this->invoice_date,$this->company_code);
                            $sqlInsert = "INSERT INTO invoices
                                    (invoice_no, invoice_date,invoice_due_date, customer_code,
                                     customer_name, customer_phone, customer_email,customer_cpr_cr, customer_type, customer_account_type, customer_address,
                                     items, subtotal, vat_total, grand_total, draft, reference_number,
                                     total_discount, total_discount_amount, after_discount_amount,
                                     user_id, user_name, company_id, company_name,
                                     allItemSubtotal, attention, lpo_number, trn_no, quotation_ref_no, terms)
                                    VALUES
                                    (:invoice_no, :invoice_date, :invoice_due_date, :customer_code,
                                     :customer_name, :customer_phone, :customer_email, :customer_cpr_cr, :customer_type, :customer_account_type, :customer_address,
                                     :items, :subtotal, :vat_total, :grand_total, :draft, :reference_number,
                                     :total_discount, :total_discount_amount, :after_discount_amount,
                                     :user_id, :user_name, :company_id, :company_name,
                                     :allItemSubtotal, :attention, :lpo_number, :trn_no, :quotation_ref_no, :terms)";
                            $insertParams = [
                                
                                ':invoice_no' => $invoiceNo,
                                ':invoice_date' => $this->invoice_date,
                                ':invoice_due_date' => $this->invoice_due_date,
                                ':customer_code' => $this->customer_code,
                                ':customer_name' => $this->customer_name,
                                ':customer_phone' => $this->customer_phone,
                                ':customer_email' => $this->customer_email,
                                 ':customer_cpr_cr' => $this->customer_cpr_cr,
                                ':customer_type' => $this->customer_type,
                                ':customer_account_type' => $this->customer_account_type,
                                ':customer_address' => $this->customer_address,
                                ':items' => json_encode($this->items),
                                ':subtotal' => $this->subtotal,
                                ':vat_total' => $this->vat_total,
                                ':grand_total' => $this->grand_total,
                                ':draft' => $this->draft_flag,
                                ':reference_number' => $this->reference_number,
                                ':total_discount' => $this->total_discount,
                                ':total_discount_amount' => $this->total_discount_amount,
                                ':after_discount_amount' => $this->after_discount_amount,
                                ':user_id' => $this->storage_userid,
                                ':user_name' => $this->storage_username,
                                ':company_id' => $this->storage_company_id,
                                ':company_name' => $this->storage_company_name,
                                ':allItemSubtotal' => $this->allItemSubtotal,
                                ':attention' => $this->attentionValue,
                                ':lpo_number' => $this->lpo_no,
                                ':trn_no' => $this->transaction_no,
                                ':quotation_ref_no' => $this->qtn_ref_no,
                                ':terms' => $this->termsContentValue
                                ];
                                
                            $this->ReturnData =  $this->varPDOModelObj->AddToTable($sqlInsert,$insertParams);
                            
                            $this->varPDOModelObj->Commit();
                            echo json_encode([
                                "status"  => 'Success',
                                "msg_text"  => 'Created successfully',
                                "message" => $invoiceNo
                            ]);
                            //echo "New quotation created: " . $quotation_no;
                        }
                    } catch (Exception $e) {
                        if (!$isUpdate) {
                             $this->varPDOModelObj->RollBack();

                        }
                        die("Error: " . $e->getMessage());
                    }
                break;
           case 'GetInvoices':

           $sql = "SELECT i.*, c.company_name AS c_company_name FROM invoices i LEFT JOIN tbl_company c ON i.company_id = c.ids WHERE i.draft = :draft AND i.invoice_date BETWEEN :start_date AND :end_date";
           $params = [
             ':draft' => $this->draft,
             ':start_date'  => $this->startDate,
             ':end_date'    => $this->endDate
           ];

           if ($this->company_id !== 'all' && !empty($this->company_id)) {
               $sql .= " AND i.company_id = :company_ids";
               $params[':company_ids'] = $this->company_id;
           } else {
               $userCompanyJson = isset($_SESSION['company_json']) ? json_decode($_SESSION['company_json'], true) : [];
               $userCompanyIds = [];
               if (is_array($userCompanyJson)) {
                   foreach ($userCompanyJson as $c) {
                       if (isset($c['ids'])) {
                           $userCompanyIds[] = (int)$c['ids'];
                       }
                   }
               }
               if (!empty($userCompanyIds)) {
                   $placeholders = implode(',', $userCompanyIds);
                   $sql .= " AND i.company_id IN ($placeholders)";
               }
           }
           
            if (!empty($this->customer_code) && $this->customer_code != 'All') {
                    $sql .= " AND i.customer_code = :customer_code";
                    $params[':customer_code'] = trim($this->customer_code);
                }
            
            $sql .= " ORDER BY i.id DESC";
 
            $this->ReturnData = $this->varPDOModelObj->ListFromTable($sql, $params);
           
        
            $result = json_decode($this->ReturnData, true);
        
            $decimals = 3; // adjust if needed
            $data = [];
        
            if (!empty($result['data'])) {
                foreach ($result['data'] as $row) {
        
                    $date = date("d-m-Y", strtotime($row['invoice_date']));
                    $subtotal = number_format((float)$row['subtotal'], $decimals);
                    $vat      = number_format((float)$row['vat_total'], $decimals);
                    $grand    = number_format((float)$row['grand_total'], $decimals);
        
                    $id = (int)$row['id'];
                    $raw_invoice_no = htmlspecialchars($row['invoice_no']);
                    $comp_name = !empty($row['c_company_name']) ? htmlspecialchars($row['c_company_name']) : htmlspecialchars($row['company_name'] ?? '');
                    $compBadgeCls = ((int)($row['company_id'] ?? 1) === 2) ? 'bg-label-info' : 'bg-label-primary';
                    $invoice_no = "<div class='fw-bold text-primary'>{$raw_invoice_no}</div><span class='badge {$compBadgeCls} mt-1'><i class='ri-building-line me-1'></i>{$comp_name}</span>";
                    $customer_name = htmlspecialchars($row['customer_name']);
                    $customer_phone = htmlspecialchars($row['customer_phone']);
                    $customer_cpr_cr = htmlspecialchars($row['customer_cpr_cr']);
                    $metaParts = array_filter([$customer_phone, $customer_cpr_cr]);
                    $customer_val = "<div class='fw-semibold'>{$customer_name}</div>" . (!empty($metaParts) ? "<small class='text-muted'>" . implode(' · ', $metaParts) . "</small>" : "");
                    $data[] = [
                        $invoice_no,
                        $date,
                        $customer_val,
                        "<div style='text-align:right'>{$subtotal}</div>",
                        "<div style='text-align:right'>{$vat}</div>",
                        "<div style='text-align:right'>{$grand}</div>",
                        "<div class='text-center'><button class='btn btn-sm btn-primary viewInvoice' data-id='{$id}' title='Open / Edit Invoice'>
                            <span class='ri ri-list-view icon-18px'></span>
                        </button></div>",
                        "<div class='d-flex justify-content-center gap-1'>
                            
                            <button class='btn btn-sm btn-outline-primary invoiceprint' data-bs-toggle='tooltip' title='Print Tax Invoice' data-id={$id} data-ref=\"{$raw_invoice_no}\" >
                                <span class='ri ri-printer-line icon-18px'></span>
                            </button>
                        </div>"
                       
                    ];
                }
            }
        
            echo json_encode([
                "data" => $data
            ]);
        
            break;
            case 'GetInvoicesDetails':
                $this->ensureInvoiceSchema();
                $this->ReturnData = $this->varPDOModelObj->ListFromTable(
                    $var[9],
                    $this->params[9]
                );
            
                $result = json_decode($this->ReturnData, true);
            
                echo json_encode([
                    "data" => $result['data'] ?? []
                ]);
            
            break;

            case 'GetApprovedQuotations':
                $reqCompId = trim((string)($_POST['company_id'] ?? ''));
                $sqlQ = "SELECT q.id, q.quotation_no, q.quotation_date, q.customer_code, q.customer_name,
                                q.customer_phone, q.customer_cpr_cr, q.grand_total, q.company_id,
                                COALESCE(c.company_name, q.company_name, '') AS company_name,
                                COALESCE(c.badge_bg_color, '') AS badge_bg_color,
                                COALESCE(c.badge_text_color, '') AS badge_text_color
                         FROM quotations q
                         LEFT JOIN tbl_company c ON q.company_id = c.ids
                         WHERE q.quotation_status = 'Approved'
                           AND COALESCE(q.draft, 'No') = 'No'";
                $qParams = [];

                if ($reqCompId !== '' && strtolower($reqCompId) !== 'all') {
                    $sqlQ .= " AND q.company_id = ?";
                    $qParams[] = (int)$reqCompId;
                } else {
                    $userCompanyJson = isset($_SESSION['company_json']) ? json_decode($_SESSION['company_json'], true) : [];
                    $userCompanyIds = [];
                    if (is_array($userCompanyJson)) {
                        foreach ($userCompanyJson as $c) {
                            if (isset($c['ids'])) {
                                $userCompanyIds[] = (int)$c['ids'];
                            }
                        }
                    }
                    if (!empty($userCompanyIds)) {
                        $inList = implode(',', $userCompanyIds);
                        $sqlQ .= " AND q.company_id IN ($inList)";
                    }
                }

                $sqlQ .= " ORDER BY q.quotation_date DESC, q.id DESC";
                $resQ = json_decode($this->varPDOModelObj->ListFromTable($sqlQ, $qParams), true);
                echo json_encode([
                    'status' => true,
                    'data'   => $resQ['data'] ?? []
                ], JSON_INVALID_UTF8_SUBSTITUTE);
            break;

            case 'GetApprovedQuotationDetails':
                $quotationId = (int)($_POST['quotation_id'] ?? $_POST['id'] ?? 0);
                if ($quotationId <= 0) {
                    echo json_encode([
                        'status'  => false,
                        'message' => 'Invalid quotation ID.',
                        'data'    => null
                    ], JSON_INVALID_UTF8_SUBSTITUTE);
                    break;
                }

                $sqlQD = "SELECT q.*,
                                 COALESCE(c.company_name, q.company_name, '') AS company_name,
                                 COALESCE(c.company_code, '') AS company_code
                          FROM quotations q
                          LEFT JOIN tbl_company c ON q.company_id = c.ids
                          WHERE q.id = ? AND q.quotation_status = 'Approved'
                          LIMIT 1";
                $resQD = json_decode($this->varPDOModelObj->ListFromTable($sqlQD, [$quotationId]), true);
                $rowQD = $resQD['data'][0] ?? null;

                if (!$rowQD) {
                    echo json_encode([
                        'status'  => false,
                        'message' => 'Approved quotation not found.',
                        'data'    => null
                    ], JSON_INVALID_UTF8_SUBSTITUTE);
                    break;
                }

                if (empty($rowQD['account_name']) && !empty($rowQD['customer_account_type'])) {
                    $rowQD['account_name'] = $rowQD['customer_account_type'];
                }

                if (!empty($rowQD['customer_code'])) {
                    try {
                        $resCust = json_decode($this->varPDOModelObj->ListFromTable(
                            "SELECT cd.customer_type, ca.account_name
                             FROM customer_details cd
                             LEFT JOIN tbl_customer_accounts ca ON ca.ids = cd.customer_account_id
                             WHERE cd.customer_code = ?
                             LIMIT 1",
                            [trim((string)$rowQD['customer_code'])]
                        ), true);
                        $custRow = $resCust['data'][0] ?? null;
                        if ($custRow) {
                            if (empty($rowQD['customer_type']) && !empty($custRow['customer_type'])) {
                                $rowQD['customer_type'] = $custRow['customer_type'];
                            }
                            if (empty($rowQD['account_name']) && !empty($custRow['account_name'])) {
                                $rowQD['account_name'] = $custRow['account_name'];
                            }
                        }
                    } catch (\Throwable $e) {
                        // Ignore optional lookup errors
                    }
                }

                echo json_encode([
                    'status'  => true,
                    'message' => 'Approved quotation loaded.',
                    'data'    => $rowQD
                ], JSON_INVALID_UTF8_SUBSTITUTE);
            break;

            case 'GetInvoiceTermsList':
                $this->ensureInvoiceSchema();
                $res = json_decode($this->varPDOModelObj->ListFromTable(
                    "SELECT * FROM tbl_invoice_terms_condition WHERE company_id = ? ORDER BY is_default DESC, ids DESC",
                    [(int)$this->company_id]
                ), true);
                echo json_encode(['status' => true, 'data' => $res['data'] ?? []]);
            break;

            case 'GetDefaultInvoiceTerms':
                $this->ensureInvoiceSchema();
                $res = json_decode($this->varPDOModelObj->ListFromTable(
                    "SELECT ids, t_c_name, terms_condition FROM tbl_invoice_terms_condition WHERE company_id = ? AND is_default = 1 ORDER BY ids DESC LIMIT 1",
                    [(int)$this->company_id]
                ), true);
                echo json_encode([
                    'status' => true,
                    'terms'  => $res['data'][0]['terms_condition'] ?? ''
                ]);
            break;

            case 'SaveInvoiceTerms':
                $this->ensureInvoiceSchema();
                $tid = (int)($_POST['id'] ?? 0);
                $tName = trim($_POST['t_c_name'] ?? '');
                $tBody = $_POST['terms_condition'] ?? '';
                if ($tName === '') {
                    echo json_encode(['status' => false, 'message' => 'Template name is required.']);
                    break;
                }
                if ($tid > 0) {
                    $this->varPDOModelObj->UpdateTable(
                        "UPDATE tbl_invoice_terms_condition SET t_c_name = ?, terms_condition = ? WHERE ids = ?",
                        [$tName, $tBody, $tid]
                    );
                    echo json_encode(['status' => true, 'message' => 'Invoice Terms & Conditions updated.']);
                } else {
                    $this->varPDOModelObj->AddToTable(
                        "INSERT INTO tbl_invoice_terms_condition (t_c_name, terms_condition, company_id, user_id) VALUES (?, ?, ?, ?)",
                        [$tName, $tBody, (int)$this->company_id, (int)$this->user_id]
                    );
                    echo json_encode(['status' => true, 'message' => 'Invoice Terms & Conditions saved.']);
                }
            break;

            case 'SetDefaultInvoiceTerms':
                $this->ensureInvoiceSchema();
                $tid = (int)($_POST['id'] ?? 0);
                if ($tid > 0) {
                    $this->varPDOModelObj->UpdateTable("UPDATE tbl_invoice_terms_condition SET is_default = 0 WHERE company_id = ?", [(int)$this->company_id]);
                    $this->varPDOModelObj->UpdateTable("UPDATE tbl_invoice_terms_condition SET is_default = 1 WHERE ids = ?", [$tid]);
                }
                echo json_encode(['status' => true, 'message' => 'Default Invoice Terms & Conditions updated.']);
            break;

            case 'DeleteInvoiceTerms':
                $this->ensureInvoiceSchema();
                $tid = (int)($_POST['id'] ?? 0);
                if ($tid > 0) {
                    $this->varPDOModelObj->executeQuery("DELETE FROM tbl_invoice_terms_condition WHERE ids = ?", [$tid]);
                }
                echo json_encode(['status' => true, 'message' => 'Template deleted.']);
            break;

            case 'GetInvoiceSettings':
                $this->ensureInvoiceSchema();
                echo json_encode([
                    'status' => 'success',
                    'data'   => $this->getDefaultInvoiceSettingsForCompany($this->company_id)
                ]);
            break;

            case 'SaveInvoiceSettings':
                $this->ensureInvoiceSchema();
                try {
                    $compId = (int)$this->company_id;
                    $current = $this->getDefaultInvoiceSettingsForCompany($compId);
                    $uploadDir = (defined('ROOT_PATH') ? ROOT_PATH : dirname(__DIR__, 2)) . '/uploads/print_logos';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    $allowed = ['png', 'jpg', 'jpeg', 'webp'];

                    $sealPath = $current['seal_signature_path'];
                    if (!empty($_FILES['seal_file']['name']) && $_FILES['seal_file']['error'] === UPLOAD_ERR_OK) {
                        $ext = strtolower(pathinfo($_FILES['seal_file']['name'], PATHINFO_EXTENSION));
                        if (!in_array($ext, $allowed, true)) {
                            echo json_encode(['status' => 'error', 'message' => 'Only PNG, JPG, JPEG, or WEBP images are allowed for Company Seal.']);
                            break;
                        }
                        $fn = 'inv_seal_c' . $compId . '_' . time() . '.' . $ext;
                        if (move_uploaded_file($_FILES['seal_file']['tmp_name'], $uploadDir . '/' . $fn)) {
                            $sealPath = 'uploads/print_logos/' . $fn;
                        }
                    }

                    $sigPath = $current['signature_path'];
                    if (!empty($_FILES['signature_file']['name']) && $_FILES['signature_file']['error'] === UPLOAD_ERR_OK) {
                        $ext = strtolower(pathinfo($_FILES['signature_file']['name'], PATHINFO_EXTENSION));
                        if (!in_array($ext, $allowed, true)) {
                            echo json_encode(['status' => 'error', 'message' => 'Only PNG, JPG, JPEG, or WEBP images are allowed for Authorized Signature.']);
                            break;
                        }
                        $fn = 'inv_sign_c' . $compId . '_' . time() . '.' . $ext;
                        if (move_uploaded_file($_FILES['signature_file']['tmp_name'], $uploadDir . '/' . $fn)) {
                            $sigPath = 'uploads/print_logos/' . $fn;
                        }
                    }

                    $accName  = trim($_POST['payment_account_name'] ?? $current['payment_account_name']);
                    $accNo    = trim($_POST['payment_account_no'] ?? $current['payment_account_no']);
                    $bankName = trim($_POST['payment_bank_name'] ?? $current['payment_bank_name']);
                    $branch   = trim($_POST['payment_branch'] ?? $current['payment_branch']);
                    $iban     = trim($_POST['payment_iban'] ?? $current['payment_iban']);
                    $swift    = trim($_POST['payment_swift_code'] ?? $current['payment_swift_code']);
                    $accEmail = trim($_POST['payment_accounts_email'] ?? $current['payment_accounts_email']);

                    $sql = "INSERT INTO tbl_invoice_print_settings (
                                company_id, seal_signature_path, signature_path,
                                payment_account_name, payment_account_no, payment_bank_name,
                                payment_branch, payment_iban, payment_swift_code, payment_accounts_email, updated_by
                            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                            ON DUPLICATE KEY UPDATE
                                seal_signature_path = VALUES(seal_signature_path),
                                signature_path = VALUES(signature_path),
                                payment_account_name = VALUES(payment_account_name),
                                payment_account_no = VALUES(payment_account_no),
                                payment_bank_name = VALUES(payment_bank_name),
                                payment_branch = VALUES(payment_branch),
                                payment_iban = VALUES(payment_iban),
                                payment_swift_code = VALUES(payment_swift_code),
                                payment_accounts_email = VALUES(payment_accounts_email),
                                updated_by = VALUES(updated_by)";
                    $this->varPDOModelObj->executeQuery($sql, [
                        $compId, $sealPath, $sigPath,
                        $accName, $accNo, $bankName, $branch, $iban, $swift, $accEmail, (int)$this->user_id
                    ]);

                    echo json_encode([
                        'status'  => 'success',
                        'message' => 'Invoice Settings saved successfully.',
                        'data'    => $this->getDefaultInvoiceSettingsForCompany($compId)
                    ]);
                } catch (\Throwable $e) {
                    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
                }
            break;

            case 'RemoveInvoiceSettingAsset':
                $this->ensureInvoiceSchema();
                $compId = (int)$this->company_id;
                $type = $_POST['type'] ?? 'seal';
                $current = $this->getDefaultInvoiceSettingsForCompany($compId);
                $sealPath = ($type === 'seal') ? '' : $current['seal_signature_path'];
                $sigPath  = ($type === 'signature') ? '' : $current['signature_path'];
                $sql = "INSERT INTO tbl_invoice_print_settings (
                            company_id, seal_signature_path, signature_path,
                            payment_account_name, payment_account_no, payment_bank_name,
                            payment_branch, payment_iban, payment_swift_code, payment_accounts_email, updated_by
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                        ON DUPLICATE KEY UPDATE
                            seal_signature_path = VALUES(seal_signature_path),
                            signature_path = VALUES(signature_path),
                            updated_by = VALUES(updated_by)";
                $this->varPDOModelObj->executeQuery($sql, [
                    $compId, $sealPath, $sigPath,
                    $current['payment_account_name'], $current['payment_account_no'], $current['payment_bank_name'],
                    $current['payment_branch'], $current['payment_iban'], $current['payment_swift_code'],
                    $current['payment_accounts_email'], (int)$this->user_id
                ]);
                echo json_encode([
                    'status'  => 'success',
                    'message' => $type === 'signature' ? 'Authorized Signature removed.' : 'Company Seal removed.',
                    'data'    => $this->getDefaultInvoiceSettingsForCompany($compId)
                ]);
            break;
            default:
                $noAction = json_encode([
                    'status' => false,
                    'message' => "No Action Found"
                ]);

                echo $noAction;

                Logger::ActivityLog(
                    'InvoiceController',
                    "default",
                    [json_decode($noAction)]
                );

           break;
        }
    }
    
   function generateInvoiceNo($pdo, $invoice_date, $company_code)
{
    $year = date('Y', strtotime($invoice_date));

    $prefix = $company_code . '/' . $year . '/PO/';

    $sql = "SELECT MAX(CAST(RIGHT(invoice_no, 4) AS UNSIGNED)) AS last_no
            FROM invoices
            WHERE invoice_no LIKE :prefix";

    $stmt = $pdo->selectexecuteQuery(
        $sql,
        [':prefix' => $prefix . '%']
    );

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    $nextNo = ((int)($row['last_no'] ?? 0)) + 1;

    return $prefix . str_pad($nextNo, 4, '0', STR_PAD_LEFT);
}
}

$obj = new InvocieController();
$obj->DataRequest($obj->actionevents);
