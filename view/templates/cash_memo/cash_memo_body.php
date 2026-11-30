<form id="cashmemoForm">
    <input type="hidden" id="cashmemo_id" name="cashmemo_id">
    <input type="hidden" id="cashmemo_number" name="cashmemo_number">
    <input type="hidden" id="original_draft" name="original_draft" value="No">
    <input type="hidden" id="save_type_hidden" name="save_type_hidden" value="final">
    <input type="hidden" id="customer_code" name="customer_code">
    <input type="hidden" id="company_code" name="company_code" value="<?php echo count($companies) === 1 ? htmlspecialchars($companies[0]['company_code']) : ''; ?>">
    <input type="hidden" id="company_name" name="company_name" value="<?php echo count($companies) === 1 ? htmlspecialchars($companies[0]['company_name']) : ''; ?>">
    <input type="hidden" id="cashmemo_hidvehicle_id" name="cashmemo_hidvehicle_id">
    <input type="hidden" id="cashmemo_hidbooking_ids" name="cashmemo_hidbooking_ids">
    <input type="hidden" id="cashmemo_hidvehicle_model_id" name="cashmemo_hidvehicle_model_id">
    <input type="hidden" id="cm_generated_receipt_no">

    <!-- CARD 1: CASH MEMO / RECEIPT -->
    <div class="card shadow-sm mb-3">
        <div class="card-header border-bottom py-2 d-flex flex-wrap justify-content-between align-items-center gap-2 bg-white">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h6 class="mb-0 fw-bold text-primary">
                    <i class="ri-receipt-line me-1"></i> Cash Memo / Receipt
                </h6>
                <span id="cmCompanyBadgeSlot"></span>
                <span class="badge bg-label-primary" id="cashmemoNumber"></span>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary" id="opencashmemo">
                    <i class="ri-list-check-2 me-1"></i> Receipt List
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="btnNewReceiptTop">
                    <i class="ri-add-line me-1"></i> New Receipt
                </button>
            </div>
        </div>

        <div class="card-body pt-3">
            <!-- Success / Print Banner -->
            <div id="cm_success_banner" class="alert alert-success d-none align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <div>
                    <i class="ri-checkbox-circle-fill me-1"></i>
                    <strong>Receipt Saved:</strong> <span id="cm_generated_no_badge" class="badge bg-success ms-1"></span>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-primary" id="cm_banner_print_btn">
                        <i class="ri-printer-line me-1"></i> Print / Export PDF
                    </button>
                    <button type="button" class="btn btn-sm btn-success" id="cm_banner_wa_btn">
                        <i class="ri-whatsapp-line me-1"></i> Send to WhatsApp
                    </button>
                </div>
            </div>

            <!-- Company, Customer & Agreement Row (Floating Labels) -->
            <div class="row g-3 mb-3">
                <div class="col-12 col-xl-3">
                    <div class="form-floating form-floating-outline">
                        <select class="form-select form-select-sm" id="company_id" name="company_id" required>
                            <?php if (count($companies) !== 1): ?>
                                <option value="">Select Company</option>
                            <?php endif; ?>
                            <?php foreach ($companies as $c): ?>
                                <option value="<?php echo htmlspecialchars($c['ids']); ?>"
                                    data-code="<?php echo htmlspecialchars($c['company_code']); ?>"
                                    data-name="<?php echo htmlspecialchars($c['company_name']); ?>"
                                    data-badge-bg="<?php echo htmlspecialchars($c['badge_bg_color'] ?? ((int)$c['ids'] === 2 ? '#e0f2fe' : '#e8eefc')); ?>"
                                    data-badge-text="<?php echo htmlspecialchars($c['badge_text_color'] ?? ((int)$c['ids'] === 2 ? '#0369a1' : '#1b3d94')); ?>"
                                    <?php echo count($companies) === 1 ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['company_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label for="company_id">Company *</label>
                    </div>
                </div>

                <div class="col-12 col-xl-5">
                    <div class="d-flex align-items-stretch gap-2">
                        <div class="form-floating form-floating-outline flex-grow-1">
                            <select id="selectCustomerFromSelect2" name="customer_name" class="select2 form-select form-select-sm" data-allow-clear="true" style="width:100%"></select>
                            <label for="selectCustomerFromSelect2">Search Customer *</label>
                        </div>
                        <a href="javascript:void(0)" class="btn btn-outline-primary d-flex align-items-center justify-content-center viewCustomerLedgerBtn" title="View Customer Ledger">
                            <i class="ri-book-2-line fs-5"></i>
                        </a>
                    </div>
                </div>

                <div class="col-12 col-xl-4">
                    <div class="d-flex align-items-stretch gap-2">
                        <div class="form-floating form-floating-outline flex-grow-1">
                            <select id="cashmemo_selagreement" name="cashmemo_selagreement" class="form-select form-select-sm select2" style="width:100%">
                                <option value="">Select Agreement</option>
                            </select>
                            <label for="cashmemo_selagreement">Select Agreement *</label>
                        </div>
                        <a href="javascript:void(0)" class="btn btn-outline-primary d-flex align-items-center justify-content-center viewContractLedgerBtn" title="View Contract Ledger">
                            <i class="ri-book-2-line fs-5"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Split Details Row -->
            <div class="row g-3">
                <!-- Left: Customer & Vehicle Details -->
                <div class="col-12 col-lg-8">
                    <div class="p-3 rounded h-100" style="background-color: var(--brand-tint); border: 1px solid var(--brand-border-subtle);">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2 pb-2" style="border-bottom: 1px solid var(--brand-border-subtle);">
                            <h6 class="mb-0 fw-bold text-primary">
                                <i class="ri-user-3-line me-1"></i> Customer &amp; Vehicle Details
                            </h6>
                            <div id="cmCustomerMetaBadges" class="d-flex align-items-center gap-1 flex-wrap"></div>
                        </div>
                        <div class="row g-2">
                            <div class="col-6 col-md-3">
                                <div class="form-floating form-floating-outline">
                                    <input class="form-control form-control-sm bg-white" id="customer_type_display" name="customer_type" type="text" placeholder="Customer Type" readonly>
                                    <label for="customer_type_display">Customer Type</label>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="form-floating form-floating-outline">
                                    <input class="form-control form-control-sm bg-white" id="customer_account_display" name="customer_account" type="text" placeholder="Customer Account" readonly>
                                    <label for="customer_account_display">Customer Account</label>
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
                                    <input class="form-control form-control-sm bg-white" id="cashmemo_car_no" name="cashmemo_car_no" type="text" placeholder="Vehicle No">
                                    <label for="cashmemo_car_no">Vehicle No</label>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="form-floating form-floating-outline">
                                    <input class="form-control form-control-sm bg-white" id="cashmemo_car_type" name="cashmemo_car_type" type="text" placeholder="Type of Car">
                                    <label for="cashmemo_car_type">Type of Car</label>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="form-floating form-floating-outline">
                                    <input class="form-control form-control-sm bg-white" id="cashmemo_color" name="cashmemo_color" type="text" placeholder="Color">
                                    <label for="cashmemo_color">Color</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <input class="form-control form-control-sm bg-white" id="customer_address" name="customer_address" type="text" placeholder="Customer Address">
                                    <label for="customer_address">Address</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Receipt References & Balance -->
                <div class="col-12 col-lg-4">
                    <div class="p-3 rounded h-100 bg-white" style="border: 1px solid var(--brand-border-subtle);">
                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2" style="border-bottom: 1px solid var(--brand-border-subtle);">
                            <h6 class="mb-0 fw-bold text-primary">
                                <i class="ri-links-line me-1"></i> Receipt References &amp; Balance
                            </h6>
                        </div>
                        <div class="row g-2">
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="cm_receipt_no_display" class="form-control form-control-sm bg-light fw-bold text-primary" value="Auto (Sequential)" readonly>
                                    <label for="cm_receipt_no_display">Receipt No.</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <input type="date" id="cashmemo_date" name="cashmemo_date" class="form-control form-control-sm" value="<?php echo date('Y-m-d'); ?>">
                                    <label for="cashmemo_date">Receipt Date *</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="cm_paid_advance" class="form-control form-control-sm bg-light fw-semibold text-success text-end" value="0.000" readonly>
                                    <label for="cm_paid_advance">Paid (Advance)</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="cm_balance_due" class="form-control form-control-sm bg-light fw-bold text-danger text-end" value="0.000" readonly>
                                    <label for="cm_balance_due">Balance Due</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CARD 2: PAYMENT & SETTLEMENT DETAILS -->
    <div class="card shadow-sm">
        <div class="card-header border-bottom py-2 bg-white">
            <h6 class="mb-0 fw-bold text-primary">
                <i class="ri-money-dollar-circle-line me-1"></i> Payment &amp; Settlement Details
            </h6>
        </div>
        <div class="card-body pt-3">
            <div class="p-3 rounded" style="background-color: var(--brand-tint); border: 1px solid var(--brand-border-subtle);">
                <div class="row g-3">
                    <div class="col-12 col-md-3">
                        <label class="form-label form-label-sm mb-1 fw-semibold" for="cm_payment_type">Payment Type</label>
                        <div class="input-group input-group-sm">
                            <select id="cm_payment_type" class="form-select form-select-sm bg-white">
                                <option value="RENT">RENT</option>
                                <option value="FULL SETTLEMENT" selected>FULL SETTLEMENT</option>
                                <option value="OVERDUE CHARGES">OVERDUE CHARGES</option>
                                <option value="VIOLATION / FINE">VIOLATION / FINE</option>
                                <option value="OTHER FEES">OTHER FEES</option>
                                <option value="ADVANCE / DEPOSIT">ADVANCE / DEPOSIT</option>
                            </select>
                            <button type="button" class="btn btn-outline-primary bg-white" id="btnAddPaymentType" title="Add Payment Type">
                                <i class="ri-add-line"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <label class="form-label form-label-sm mb-1 fw-semibold" for="cash_memo_payment_method">Payment Mode</label>
                        <select id="cash_memo_payment_method" class="form-select form-select-sm bg-white">
                            <option value="Cash" selected>CASH</option>
                            <option value="Card">CARD</option>
                            <option value="Bank Transfer">BANK TRANSFER</option>
                            <option value="Benefit Pay">BENEFIT PAY</option>
                            <option value="Cheque">CHEQUE</option>
                        </select>
                    </div>

                    <div class="col-6 col-md-3">
                        <label class="form-label form-label-sm mb-1 fw-semibold" for="cm_amount">Amount <span class="text-danger">*</span></label>
                        <input type="number" step="0.001" min="0" id="cm_amount" class="form-control form-control-sm fw-bold text-end" value="0.000" style="background-color: #e6f2ff; border-color: #60a5fa;">
                    </div>

                    <div class="col-6 col-md-3">
                        <label class="form-label form-label-sm mb-1 fw-semibold" for="cm_tax_amount">Tax Amount</label>
                        <input type="number" step="0.001" min="0" id="cm_tax_amount" class="form-control form-control-sm fw-bold text-end" value="0.000" style="background-color: #e6f9ed; border-color: #4ade80;">
                    </div>

                    <div class="col-12">
                        <label class="form-label form-label-sm mb-1 fw-semibold" for="cashmemo_notes">Note / Remarks</label>
                        <input type="text" id="cashmemo_notes" name="cashmemo_notes" class="form-control form-control-sm bg-white" placeholder="Receipt remarks...">
                    </div>

                    <div class="col-md-6 cm-cheque-field d-none">
                        <label class="form-label form-label-sm mb-1 fw-semibold" for="cash_memo_cheque_ref_no">Cheque / Ref No.</label>
                        <input type="text" id="cash_memo_cheque_ref_no" name="cash_memo_cheque_ref_no" class="form-control form-control-sm bg-white" placeholder="Cheque / Ref No.">
                    </div>
                    <div class="col-md-6 cm-cheque-field d-none">
                        <label class="form-label form-label-sm mb-1 fw-semibold" for="cash_memo_cheque_date">Cheque Date</label>
                        <input type="date" id="cash_memo_cheque_date" name="cash_memo_cheque_date" class="form-control form-control-sm bg-white">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3 pt-2 border-top" style="border-color: var(--brand-border-subtle) !important;">
                    <button type="submit" name="save_type" value="final" id="btn_save_cashmemo" class="btn btn-primary btn-sm px-4">
                        <i class="ri-check-double-line me-1"></i> Generate Receipt
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>