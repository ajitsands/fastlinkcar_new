<?php
$allowedCompanies = [];
if (!empty($_SESSION['company_json'])) {
    $companyData = json_decode($_SESSION['company_json'], true);
    if (is_array($companyData)) {
        $allowedCompanies = $companyData;
    }
}
if (empty($allowedCompanies) && !empty($_SESSION['company_id'])) {
    $allowedCompanies = [
        ['ids' => $_SESSION['company_id'], 'company_name' => $_SESSION['company_name'] ?? 'Default Company']
    ];
}

// Refresh company names from tbl_company master
try {
    $qDb = new ClassDatabaseConnection();
    $qMasterComps = $qDb->pdo->query("SELECT ids, company_name FROM tbl_company WHERE status = 'Active' ORDER BY ids ASC")->fetchAll(PDO::FETCH_ASSOC);
    if (!empty($qMasterComps)) {
        $allowedIds = array_map(fn($c) => (int)($c['ids'] ?? 0), $allowedCompanies);
        $isSuper = !empty($_SESSION['is_super_admin']) || in_array($_SESSION['user_role_name'] ?? '', ['Super Admin', 'Admin']);
        $refreshed = [];
        foreach ($qMasterComps as $mc) {
            if ($isSuper || empty($allowedIds) || in_array((int)$mc['ids'], $allowedIds, true)) {
                $refreshed[] = $mc;
            }
        }
        if (!empty($refreshed)) {
            $allowedCompanies = $refreshed;
        }
    }
} catch (\Throwable $ignore) {}

$isSingleCompany = count($allowedCompanies) <= 1;
?>
<div class="offcanvas offcanvas-end offcanvas-half" tabindex="-1" id="quotationCanvas">
    <div class="offcanvas-header text-white py-2" style="background: linear-gradient(135deg, #1b3d94, #153075);">
        <div>
            <h5 id="canvasTitle" class="offcanvas-title text-white mb-0">
                <i class="ri-file-list-3-line me-1"></i> Quotations
            </h5>
            <small class="text-white-50">Filter, approve, or load quotations and drafts</small>
        </div>
        <input type="hidden" id="txt_qtn_draft">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body pt-3">
        <style>
            #quotationList > thead > tr > th {
                background-color: #eef3fc !important;
                color: #1b3d94 !important;
                border-bottom: 2px solid #1b3d94 !important;
                font-weight: 600 !important;
                text-transform: uppercase !important;
                font-size: 0.74rem !important;
                white-space: nowrap !important;
            }
        </style>
        <div class="p-3 rounded mb-3" style="background-color: #f4f7ff; border: 1px solid #cfe0ff;">
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label for="company_id_filter" class="form-label form-label-sm fw-semibold mb-1">Company</label>
                    <select id="company_id_filter" class="form-select form-select-sm bg-white" <?= $isSingleCompany ? 'readonly' : '' ?>>
                        <?php if (!$isSingleCompany): ?>
                            <option value="All">All Companies</option>
                        <?php endif; ?>
                        <?php foreach ($allowedCompanies as $comp): ?>
                            <option value="<?= htmlspecialchars($comp['ids']) ?>"><?= htmlspecialchars($comp['company_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="from_date_filter" class="form-label form-label-sm fw-semibold mb-1">From Date</label>
                    <input type="date" id="from_date_filter" class="form-control form-control-sm bg-white">
                </div>

                <div class="col-md-2">
                    <label for="to_date_filter" class="form-label form-label-sm fw-semibold mb-1">To Date</label>
                    <input type="date" id="to_date_filter" class="form-control form-control-sm bg-white">
                </div>

                <div class="col-md-4">
                    <label for="selectCustomerFromSelect2_filter" class="form-label form-label-sm fw-semibold mb-1">Customer</label>
                    <select id="selectCustomerFromSelect2_filter"
                            name="customer_name_filter"
                            class="select2 form-select form-select-sm bg-white"
                            data-allow-clear="true"
                            style="width:100%;">
                    </select>
                    <input type="hidden" id="customer_code_filter" name="customer_code_filter">
                </div>

                <div class="col-md-2 d-flex gap-1">
                    <button type="button" class="btn btn-sm btn-primary flex-grow-1" id="btn_filter">
                        <i class="ri ri-search-line me-1"></i> Search
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="btn_filter_reset" title="Reset Filters">
                        <i class="ri-refresh-line"></i>
                    </button>
                </div>
            </div>
        </div>
       
        <div class="table-responsive">
            <table class="table table-bordered table-sm table-hover align-middle w-100" id="quotationList">
                <thead>
                    <tr>
                        <th>Quotation No / Company</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">VAT</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Approval Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
