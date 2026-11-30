<form id="invocieForm">
    <!-- CARD 1: INVOICE INFORMATION -->
    <div class="card shadow-sm mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 border-bottom bg-white">
            <div class="d-flex align-items-center gap-2">
                <h6 class="mb-0 fw-bold text-primary">
                    <i class="ri-file-list-3-line me-1"></i> Invoice Information
                </h6>
                <span class="badge bg-label-primary" id="invCompanyBadge" style="display:none;"></span>
                <span class="badge bg-label-danger" id="invoiceNumber"></span>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-success" id="btnOpenApprovedQtnModal">
                    <i class="ri-file-check-line me-1"></i> From Approved Quotation
                </button>
                <button type="button" class="btn btn-sm btn-outline-primary" id="openInvoice">
                    <i class="ri-file-list-3-line me-1"></i> Invoice List
                </button>
                <button type="button" class="btn btn-sm btn-outline-dark" id="btnOpenInvoiceSettings">
                    <i class="ri-settings-3-line me-1"></i> Invoice Settings
                </button>
            </div>
        </div>

        <div class="card-body pt-3">
            <input type="hidden" id="invoice_id" name="invoice_id">
            <input type="hidden" id="invoice_number" name="invoice_number">
            <input type="hidden" id="original_draft" name="original_draft">
            <input type="hidden" id="save_type_hidden" name="save_type_hidden">

                            <!-- Company / Customer / Dates Row -->
                            <div class="row g-3 mb-3">
                                <div class="col-12 col-xl-3">
                                    <div class="form-floating form-floating-outline">
                                        <select class="form-select form-select-sm" id="company_id" name="company_id">
                                            <?php if (count($companies) > 1): ?>
                                                <option value="" selected>Select Company</option>
                                            <?php endif; ?>
                                            <?php foreach ($companies as $c): ?>
                                                <option value="<?php echo htmlspecialchars($c['ids']); ?>" data-code="<?php echo htmlspecialchars($c['company_code']); ?>" data-name="<?php echo htmlspecialchars($c['company_name']); ?>">
                                                    <?php echo htmlspecialchars($c['company_name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <label for="company_id">Company</label>
                                        <input type="hidden" id="company_code" name="company_code">
                                        <input type="hidden" id="company_name" name="company_name">
                                    </div>
                                </div>

                                <div class="col-12 col-xl-5">
                                    <div class="d-flex align-items-stretch gap-2">
                                        <div class="form-floating form-floating-outline flex-grow-1">
                                            <select id="selectCustomerFromSelect2"
                                                    name="customer_name"
                                                    class="select2 form-select"
                                                    data-allow-clear="true"
                                                    style="width:100%">
                                            </select>
                                            <label>Select Customer</label>
                                        </div>
                                        <a href="javascript:void(0)" class="btn btn-outline-primary d-flex align-items-center justify-content-center viewCustomerLedgerBtn" title="View Customer Ledger">
                                            <i class="ri ri-book-2-line" style="font-size:20px;"></i>
                                        </a>
                                    </div>
                                    <input type="hidden" id="customer_code" name="customer_code">
                                </div>

                                <div class="col-6 col-xl-2">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control form-control-sm" id="invoice_date" name="invoice_date" type="date" placeholder="dd-mm-yyyy">
                                        <label for="invoice_date">Invoice Date</label>
                                    </div>
                                </div>

                                <div class="col-6 col-xl-2">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control form-control-sm" id="invoice_due_date" name="invoice_due_date" type="date" placeholder="dd-mm-yyyy">
                                        <label for="invoice_due_date">Invoice Due Date</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Customer Contact Details (Left) & Invoice References (Right) -->
                            <div class="row g-3">
                                <div class="col-12 col-lg-7">
                                    <div class="p-3 rounded h-100" style="background-color: #f4f7ff; border: 1px solid #cfe0ff;">
                                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2" style="border-bottom: 1px solid #cfe0ff;">
                                            <h6 class="mb-0 fw-bold" style="color: #1b3d94;">
                                                <i class="ri-user-3-line me-1"></i> Customer Contact Details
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
                                                    <input class="form-control form-control-sm bg-white" id="customer_account_type" name="customer_account_type" type="text" placeholder="Customer Account" readonly>
                                                    <label for="customer_account_type">Customer Account</label>
                                                </div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <div class="form-floating form-floating-outline">
                                                    <input class="form-control form-control-sm bg-white" id="customer_phone" name="customer_phone" type="text" placeholder="Telephone">
                                                    <label for="customer_phone">Telephone</label>
                                                </div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <div class="form-floating form-floating-outline">
                                                    <input class="form-control form-control-sm bg-white" id="customer_cpr_cr" name="customer_cpr_cr" type="text" placeholder="CPR/CR">
                                                    <label for="customer_cpr_cr">CPR / CR</label>
                                                </div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <div class="form-floating form-floating-outline">
                                                    <input class="form-control form-control-sm bg-white" id="customer_email" name="customer_email" type="email" placeholder="Email">
                                                    <label for="customer_email">Email</label>
                                                </div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <div class="form-floating form-floating-outline">
                                                    <input class="form-control form-control-sm bg-white" id="invoice_attention" name="invoice_attention" type="text" placeholder="Attention">
                                                    <label for="invoice_attention">Attention</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-floating form-floating-outline">
                                                    <textarea class="form-control form-control-sm bg-white" id="customer_address" name="customer_address" placeholder="Address" rows="2" style="height: 54px;"></textarea>
                                                    <label for="customer_address">Address</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-5">
                                    <div class="p-3 rounded h-100" style="background-color: #ffffff; border: 1px solid #cfe0ff;">
                                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2" style="border-bottom: 1px solid #e2e8f0;">
                                            <h6 class="mb-0 fw-bold" style="color: #1b3d94;">
                                                <i class="ri-links-line me-1"></i> Invoice References
                                            </h6>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-12">
                                                <div class="form-floating form-floating-outline">
                                                    <input class="form-control form-control-sm" id="transaction_no" name="transaction_no" type="text" placeholder="TRN No.">
                                                    <label for="transaction_no">TRN</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-floating form-floating-outline">
                                                    <input class="form-control form-control-sm" id="lpo_no" name="lpo_no" type="text" placeholder="LPO No.">
                                                    <label for="lpo_no">LPO No.</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-floating form-floating-outline">
                                                    <input class="form-control form-control-sm" id="qtn_ref_no" name="qtn_ref_no" type="text" placeholder="Quotation Ref No.">
                                                    <label for="qtn_ref_no">Quotation Ref No.</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
        </div>
    </div>

    <!-- CARD 2: INVOICE ITEMS & PRICING -->
    <div class="card shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 border-bottom bg-white">
            <h6 class="mb-0 fw-bold text-primary">
                <i class="ri-briefcase-line me-1"></i> Invoice Items &amp; Pricing
            </h6>
            <button type="button" class="btn btn-sm btn-primary waves-effect waves-light" id="addRow">
                <span class="ri ri-add-box-line icon-18px"></span>
                &nbsp;&nbsp;Add Item (Alt+N)
            </button>
        </div>
        <div class="card-body pt-3">

                            <div class="table-responsive">
                                <table id="itemTable" class="table table-sm align-middle">
                                    <thead>
                                        <tr>
                                            <th class="col-sl">Sl No</th>
                                            <th class="col-service">Agreement No</th>
                                            <th class="col-item">Item</th>
                                            <th class="col-from">From</th>
                                            <th class="col-to">To</th>
                                            <th class="col-qty">Qty</th>
                                            <th class="col-price">Unit Price</th>
                                            <th class="col-vat">VAT %</th>
                                            <th class="col-total">Total</th>
                                            <th class="col-action">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>

                            <!-- Terms & Conditions (Left) & Invoice Summary (Right) -->
                            <div class="row g-3 mt-2">
                                <div class="col-12 col-lg-7">
                                    <div class="p-3 rounded h-100 d-flex flex-column" style="background-color: #ffffff; border: 1px solid #cfe0ff;">
                                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2" style="border-bottom: 1px solid #e2e8f0;">
                                            <h6 class="mb-0 fw-bold" style="color: #1b3d94;">
                                                <i class="ri-file-text-line me-1"></i> Terms &amp; Conditions
                                            </h6>
                                            <button type="button" id="btn_open_inv_terms_modal" class="btn btn-sm btn-outline-primary">
                                                <i class="ri-settings-3-line me-1"></i> Select / Configure Terms
                                            </button>
                                        </div>
                                        <div class="card shadow-none border flex-grow-1 mb-0">
                                            <div class="card-body p-0">
                                                <div id="full-editor-invoice-terms" style="min-height: 140px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-5">
                                    <div class="p-3 rounded h-100" style="background-color: #f4f7ff; border: 1px solid #cfe0ff;">
                                        <h6 class="mb-3 fw-bold pb-2" style="color: #1b3d94; border-bottom: 1px solid #cfe0ff;">
                                            <i class="ri-calculator-line me-1"></i> Invoice Summary
                                        </h6>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-muted small">Items Subtotal</span>
                                            <span class="fw-semibold" id="allItemSubtotal">0.000</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-muted small">Subtotal Before VAT</span>
                                            <span class="fw-semibold" id="subtotal">0.000</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-muted small">VAT Total</span>
                                            <span class="fw-semibold" id="vat_total">0.000</span>
                                        </div>
                                        <hr class="my-2" style="border-color: #b8c8f5;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold fs-6" style="color: #1b3d94;">Grand Total (BHD)</span>
                                            <span class="fw-bold fs-5 text-primary" id="grand_total">0.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Action Bar -->
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-3 border-top">
                                <div>
                                    <button type="button" id="btnPrintInvoice" class="btn btn-sm btn-outline-primary d-none">
                                        <i class="ri-printer-line me-1"></i> Print Invoice
                                    </button>
                                </div>
                                <div>
                                    <button type="submit" name="save_type" value="final" id="btn_save_invoice" class="btn btn-sm btn-primary waves-effect waves-light">
                                        <span class="ri ri-save-line icon-18px"></span>
                                        &nbsp;&nbsp;Generate Invoice
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

<!-- Approved Quotation Modal -->
<div class="modal fade" id="approvedQuotationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header py-2" style="background: var(--brand-nav-gradient, linear-gradient(135deg, #1b3d94 0%, #2a52be 100%)); color: #fff;">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="ri-file-check-line me-1"></i> Generate Invoice from Approved Quotation
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="mb-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="ri-search-line"></i></span>
                        <input type="text" id="approvedQtnSearch" class="form-control" placeholder="Search by Quotation No, Customer Name, Mobile, CPR/CR, or Company...">
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="approvedQtnTable" class="table table-sm table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Quotation No</th>
                                <th style="width: 110px;">Date</th>
                                <th>Customer</th>
                                <th class="text-end" style="width: 130px;">Total (BHD)</th>
                                <th class="text-center" style="width: 100px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="approvedQtnTbody">
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Click "From Approved Quotation" to load approved quotations.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>