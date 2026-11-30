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
    $singleCompanyId = count($allowedCompanies) === 1 ? $allowedCompanies[0]['ids'] : '';
    $isSingleCompany = count($allowedCompanies) === 1;

    $userPermissions = isset($_SESSION['permissions']) ? (is_array($_SESSION['permissions']) ? $_SESSION['permissions'] : explode(',', $_SESSION['permissions'])) : [];
    $loggedInRoleIds = array_map('intval', explode(',', $_SESSION['user_role_id'] ?? ''));
    $isSuperAdmin = (!empty($_SESSION['is_super_admin'])) || in_array($_SESSION['user_role_name'] ?? '', ['Super Admin', 'Admin']) || in_array(3, $loggedInRoleIds) || in_array(1, $loggedInRoleIds);
    $canManageQuotation = $isSuperAdmin || in_array('*', $userPermissions) || in_array('quotation_manage', $userPermissions);
?>

<form id="quotationForm">
               

 <!--New Accordation Starts Here -->
 
 <div class="accordion mt-0" id="accordionWithIcon">
                    <div class="accordion-item active">
                      <h2 class="accordion-header d-flex align-items-center">
                        <button
                          type="button"
                          class="accordion-button"
                          data-bs-toggle="collapse"
                          data-bs-target="#accordionWithIcon-1"
                          aria-expanded="true">
                          <i class="icon-base ri ri-bar-chart-fill me-2"></i>
                           Quotation Information
                        </button>
                      </h2>

                      <div id="accordionWithIcon-1" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <!--Client Information-->
                                        <input type="hidden" id="quotation_id" name="quotation_id">
                                        <input type="hidden" id="quotation_number" name="quotation_number">
                                        <input type="hidden" id="original_draft" name="original_draft">
                                        <input type="hidden" id="save_type_hidden" name="save_type_hidden">

                                        <!-- Top Action Strip (Quotation List, Drafts List, Quotation Settings) -->
                                        <div class="d-flex flex-wrap justify-content-end align-items-center gap-2 mb-3">
                                            <button type="button" class="btn btn-sm btn-outline-primary" id="openQuotations">
                                                <i class="ri-file-list-3-line me-1"></i> Quotation List
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary" id="openDraftQuotations">
                                                <i class="ri-draft-line me-1"></i> Drafts List
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-dark" id="btnOpenQuotationSettings">
                                                <i class="ri-settings-3-line me-1"></i> Quotation Settings
                                            </button>
                                        </div>

                                        <div class="row">
                                            <div class="col-12 col-xl-3">
                                                <div class="form-floating form-floating-outline mb-3">
                                                    <select class="form-select select2" id="selCompany" name="company_id" data-placeholder="Select company" <?= $isSingleCompany ? 'readonly' : '' ?> required>
                                                        <?php if (!$isSingleCompany): ?>
                                                            <option value="">Choose Company...</option>
                                                        <?php endif; ?>
                                                        <?php foreach ($allowedCompanies as $comp): ?>
                                                            <option value="<?= htmlspecialchars($comp['ids']) ?>"><?= htmlspecialchars($comp['company_name']) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <label for="selCompany">Company</label>
                                                </div>
                                            </div>
                                            <div class="col-12 col-xl-5">
                                                <div class="d-flex align-items-stretch gap-2 mb-3">
                                                    <div class="form-floating form-floating-outline flex-grow-1">
                                                        <select id="selectCustomerFromSelect2"
                                                                name="customer_name"
                                                                class="select2 form-select"
                                                                data-allow-clear="true"
                                                                style="width:100%">
                                                        </select>
                                                        <label>Select Customer</label>
                                                    </div>
                                                    <button type="button"
                                                            id="addCustomerBtn"
                                                            data-permission="customers_manage"
                                                            class="btn btn-primary d-flex align-items-center justify-content-center"
                                                            title="Add New Customer">
                                                        <i class="ri ri-user-add-line" style="font-size:20px;"></i>
                                                    </button>
                                                </div>
                                                <input type="hidden" id="customer_code" name="customer_code">
                                            </div>
                                            <div class="col-12 col-xl-2">
                                                <div class="form-floating form-floating-outline mb-3">
                                                    <input class="form-control form-control-sm" id="quotation_date" name ="quotation_date" type="date" placeholder="dd-mm-yyyy" required>
                                                    <label for="quotation_date">Date</label>
                                                </div>
                                            </div>
                                            <div class="col-12 col-xl-2">
                                                <div class="form-floating form-floating-outline mb-3" >
                                                    <input class="form-control form-control-sm" id="quotation_prefix" name ="quotation_prefix" type="text" placeholder="Eg: CMN or LS" >
                                                    <label for="quotation_prefix">Quotation Prefix</label>
                                                </div>
                                            </div>
                                        </div>
                                           
                                            <div class="row g-3">

                                                <!-- LEFT COLUMN: Customer Details Card -->
                                                <div class="col-12 col-lg-5">
                                                    <div class="p-3 rounded h-100" style="background-color: #f4f7ff; border: 1px solid #cfe0ff;">
                                                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2" style="border-bottom: 1px solid #cfe0ff;">
                                                            <h6 class="mb-0 fw-bold" style="color: #1b3d94;">
                                                                <i class="ri-user-3-line me-1"></i> Customer Details
                                                            </h6>
                                                            <div class="d-flex align-items-center gap-1">
                                                                <span class="badge bg-label-info" id="customer_type_badge">-</span>
                                                                <span class="badge bg-label-primary" id="customer_account_badge">-</span>
                                                            </div>
                                                        </div>
                                                        <div class="row g-2">
                                                            <div class="col-4">
                                                                <div class="form-floating form-floating-outline">
                                                                    <input class="form-control form-control-sm bg-white" id="customer_code_display" type="text" placeholder="Customer Code" readonly>
                                                                    <label for="customer_code_display">Customer Code</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-4">
                                                                <div class="form-floating form-floating-outline">
                                                                    <input class="form-control form-control-sm bg-white" id="customer_type" name="customer_type" type="text" placeholder="Customer Type" readonly>
                                                                    <label for="customer_type">Customer Type</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-4">
                                                                <div class="form-floating form-floating-outline">
                                                                    <input class="form-control form-control-sm bg-white" id="customer_account_type" name="customer_account_type" type="text" placeholder="Account" readonly>
                                                                    <label for="customer_account_type">Customer Account</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="form-floating form-floating-outline">
                                                                    <input class="form-control form-control-sm bg-white" id="customer_phone" name="customer_phone" type="text" placeholder="Telephone">
                                                                    <label for="customer_phone">Telephone / Mobile</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="form-floating form-floating-outline">
                                                                    <input class="form-control form-control-sm bg-white" id="customer_cpr_cr" name="customer_cpr_cr" type="text" placeholder="CPR/CR">
                                                                    <label for="customer_cpr_cr">CPR / CR No.</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="form-floating form-floating-outline">
                                                                    <input class="form-control form-control-sm bg-white" id="customer_email" name="customer_email" type="email" placeholder="Email">
                                                                    <label for="customer_email">Email</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="form-floating form-floating-outline">
                                                                    <input class="form-control form-control-sm bg-white" id="quotation_attention" name="quotation_attention" type="text" placeholder="Attention">
                                                                    <label for="quotation_attention">Attention</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="form-floating form-floating-outline">
                                                                    <textarea class="form-control form-control-sm bg-white" id="customer_address" name="customer_address" placeholder="Address" rows="2" style="height: 60px;"></textarea>
                                                                    <label for="customer_address">Address</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            
                                                <!-- RIGHT COLUMN: Introduction Editor -->
                                                <div class="col-12 col-lg-7">
                                                    <div class="p-3 rounded h-100 d-flex flex-column" style="background-color: #ffffff; border: 1px solid #cfe0ff;">
                                                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2" style="border-bottom: 1px solid #e2e8f0;">
                                                            <h6 class="mb-0 fw-bold" style="color: #1b3d94;">
                                                                <i class="ri-file-text-line me-1"></i> Quotation Introduction
                                                            </h6>
                                                            <button id="btn_open_intn_modal"
                                                                type="button"
                                                                class="btn btn-sm btn-outline-primary"
                                                                title="Configure / Select Introduction">
                                                                <i class="ri-settings-3-line me-1"></i> Configure / Select
                                                            </button>
                                                        </div>
                                                        <div class="card shadow-none border flex-grow-1 mb-0">
                                                            <style>
                                                                /* Make the Quill placeholder look like a standard template placeholder */
                                                                .ql-editor.ql-blank::before {
                                                                    font-style: normal !important;
                                                                    color: #a1acb8 !important; /* Bootstrap placeholder color used in Materio */
                                                                    font-family: var(--bs-font-sans-serif) !important;
                                                                    font-size: 0.8125rem !important; /* Matches form-control-sm */
                                                                    padding-top: 5px; /* Alignment tweak */
                                                                }
                                                                .ql-editor {
                                                                    font-family: var(--bs-font-sans-serif) !important;
                                                                }
                                                            </style>
                                                            <div class="card-body p-0">
                                                                <div id="full-editor-introduction-onbody"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            
                                            </div>

                         
                                <!--Client Information End-->
                        </div>
                      </div>
                    </div>

                    <div class="accordion-item">
                      <h2 class="accordion-header d-flex align-items-center">
                        <button
                          type="button"
                          class="accordion-button"
                          data-bs-toggle="collapse"
                          data-bs-target="#accordionWithIcon-2"
                          aria-expanded="true">
                          <i class="icon-base ri ri-briefcase-line me-2"></i>
                           Quotation Items &amp; Pricing &nbsp;&nbsp;<span id="quotationNumber" class="text-primary fw-bold"></span>
                        </button>
                      </h2>
                      <div id="accordionWithIcon-2" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <style>
                                #itemTable { width: 100%; border-collapse: collapse; }
                                #itemTable > thead > tr > th {
                                    background-color: #eef3fc !important;
                                    color: #1b3d94 !important;
                                    border-bottom: 2px solid #1b3d94 !important;
                                    font-weight: 600 !important;
                                    text-transform: uppercase !important;
                                    font-size: 0.74rem !important;
                                    white-space: nowrap !important;
                                    padding: 8px 6px !important;
                                }
                            </style>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-semibold text-muted">Add vehicle rental items, dates, rates, and quantities</span>
                                <button type="button"
                                    class="btn btn-sm btn-primary waves-effect waves-light"
                                    id="addRow"
                                    data-permission="quotation_manage">
                                    <i class="ri ri-add-box-line me-1"></i> Add Item (Alt+N)
                                </button>
                            </div>

                            <!-- Item Details Table -->
                            <div class="table-responsive">
                                <table id="itemTable" class="table table-bordered table-sm align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="col-sl text-center">Sl No</th>
                                            <th class="col-item">Item</th>
                                            <th class="col-service">Service</th>
                                            <th class="col-unit">Type</th>
                                            <th class="col-from">From</th>
                                            <th class="col-to">To</th>
                                            <th class="col-duration">Duration</th>
                                            <th class="col-qty">Qty</th>
                                            <th class="col-price">Unit Price</th>
                                            <th class="col-vat">VAT %</th>
                                            <th class="col-total">Total</th>
                                            <th class="col-action text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>

                            <!-- Side-by-Side Terms & Conditions + Pricing Summary -->
                            <div class="row g-3 mt-3">
                                <div class="col-12 col-lg-7">
                                    <div class="p-3 rounded h-100 d-flex flex-column" style="background-color: #ffffff; border: 1px solid #cfe0ff;">
                                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2" style="border-bottom: 1px solid #e2e8f0;">
                                            <h6 class="mb-0 fw-bold text-uppercase" style="color: #1b3d94; font-size: 0.78rem;">
                                                <i class="ri-file-list-3-line me-1"></i> Terms &amp; Conditions
                                            </h6>
                                            <button id="btn_terms_condition"
                                                type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                title="Configure / Select Terms &amp; Conditions">
                                                <i class="ri-search-line me-1"></i> Select Terms
                                            </button>
                                        </div>
                                        <div class="card shadow-none border flex-grow-1 mb-0">
                                            <style>
                                                #full-editor-onbody.ql-container .ql-editor.ql-blank::before {
                                                    font-style: normal !important;
                                                    color: #a1acb8 !important; 
                                                    font-family: var(--bs-font-sans-serif) !important;
                                                    font-size: 0.8125rem !important; 
                                                    padding-top: 5px; 
                                                }
                                                #full-editor-onbody.ql-container .ql-editor {
                                                    font-family: var(--bs-font-sans-serif) !important;
                                                }
                                            </style>
                                            <div class="card-body p-0">
                                                <div id="full-editor-onbody"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-5">
                                    <div class="p-3 rounded h-100" style="background-color: #f4f7ff; border: 1px solid #cfe0ff;">
                                        <h6 class="mb-2 pb-2 fw-bold text-uppercase" style="color: #1b3d94; font-size: 0.78rem; border-bottom: 1px solid #cfe0ff;">
                                            <i class="ri-calculator-line me-1"></i> Pricing Summary
                                        </h6>
                                        <div class="d-flex justify-content-between align-items-center py-1 small">
                                            <span class="text-muted">Items Subtotal</span>
                                            <span class="fw-semibold" id="allItemSubtotal">0.00</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center py-1 small">
                                            <span class="text-muted">Subtotal Before VAT</span>
                                            <span class="fw-semibold" id="subtotal">0.00</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center py-1 small">
                                            <span class="text-muted">Discount %</span>
                                            <input class="form-control form-control-sm text-end bg-white total_discount" style="width: 110px;" id="total_discount" name="total_discount" type="number" step="0.01" min="0" max="100" placeholder="0.00">
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center py-1 small">
                                            <span class="text-muted">Discount Amount</span>
                                            <span class="fw-semibold text-danger" id="total_discount_amount">0.00</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center py-1 small">
                                            <span class="text-muted">After Discount</span>
                                            <span class="fw-semibold" id="after_discount_amount">0.00</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center py-1 small">
                                            <span class="text-muted">VAT Total</span>
                                            <span class="fw-semibold" id="vat_total">0.00</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center pt-2 mt-2" style="border-top: 2px solid #1b3d94;">
                                            <span class="fw-bold" style="color: #1b3d94;">Grand Total</span>
                                            <span class="fw-bold fs-6" style="color: #1b3d94;" id="grand_total">0.00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                           
                            <!-- Bottom Action Bar -->
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-3 border-top">
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <div class="btn-group" role="group">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            id="btnPrint"
                                            title="Print">
                                            <i class="ri ri-printer-line me-1"></i> Print
                                        </button>
                                        <button type="button"
                                            class="btn btn-sm btn-outline-success"
                                            id="btnPrintWithImages"
                                            title="Print With Images">
                                            <i class="ri ri-image-add-line me-1"></i> Print With Images
                                        </button>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <button type="submit"
                                        name="save_type" value="draft"
                                        id="btn_save_quotation_draft"
                                        class="btn btn-sm btn-secondary waves-effect waves-light ladda-button"
                                        data-style="expand-left"
                                        title="Save Draft (alt+D)"
                                        data-permission="quotation_manage">
                                        <span class="ladda-label d-flex align-items-center">
                                            <i class="ri ri-save-line me-1"></i> Save Draft
                                        </span>
                                    </button>
                                    <button type="submit"
                                        name="save_type" value="final"
                                        id="btn_save_quotation"
                                        class="btn btn-sm btn-primary waves-effect waves-light ladda-button"
                                        data-style="expand-left"
                                        title="Save Quotation (alt+S)"
                                        data-permission="quotation_manage">
                                        <span class="ladda-label d-flex align-items-center">
                                            <i class="ri ri-save-line me-1"></i> Save Quotation
                                        </span>
                                    </button>
                                </div>
                            </div>
                            <!--Item Details End-->
                         
                        </div>
                      </div>
                    </div>

         
                  </div>

    <!--<button type="submit" class="btn">Save Quotation</button>-->
</form>

<?php if (!$canManageQuotation): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    setTimeout(function() {
        // Disable all inputs, selects, and textareas inside the quotation form
        const form = document.getElementById('quotationForm');
        if (form) {
            const elements = form.querySelectorAll('input, select, textarea');
            elements.forEach(el => {
                el.disabled = true;
                // If it's a select2, force it to be disabled using jQuery
                if (el.classList.contains('select2-hidden-accessible')) {
                    $(el).prop('disabled', true).trigger('change.select2');
                }
            });
            
            // Remove 'Add Item' button explicitly if they can't manage
            $('.add-item-btn').remove();
            
            // Disable Quill editors
            if (typeof fullEditorOnBody !== 'undefined') {
                fullEditorOnBody.disable();
            }
            if (typeof fullEditorIntroductionOnBody !== 'undefined') {
                fullEditorIntroductionOnBody.disable();
            }
        }
    }, 500); // Give select2 and Quill time to initialize
});
</script>
<?php endif; ?>
