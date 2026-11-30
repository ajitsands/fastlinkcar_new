<form id="cashmemoForm">
    <input type="hidden" id="cashmemo_id" name="cashmemo_id">
    <input type="hidden" id="cashmemo_number" name="cashmemo_number">
    <input type="hidden" id="original_draft" name="original_draft">
    <input type="hidden" id="save_type_hidden" name="save_type_hidden">
    <input type="hidden" id="customer_code" name="customer_code">
    <input type="hidden" id="company_code" name="company_code" value="<?php echo count($companies) === 1 ? htmlspecialchars($companies[0]['company_code']) : ''; ?>">
    <input type="hidden" id="company_name" name="company_name" value="<?php echo count($companies) === 1 ? htmlspecialchars($companies[0]['company_name']) : ''; ?>">
    <input id="cashmemo_hidvehicle_id" name="cashmemo_hidvehicle_id" type="hidden">
    <input id="cashmemo_hidbooking_ids" name="cashmemo_hidbooking_ids" type="hidden">
    <input id="cashmemo_hidvehicle_model_id" name="cashmemo_hidvehicle_model_id" type="hidden">

    <!-- CARD 1: EXPENSE VOUCHER DETAILS -->
    <div class="card shadow-sm mb-3">
        <div class="card-header border-bottom py-2 d-flex flex-wrap justify-content-between align-items-center gap-2 bg-white">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h6 class="mb-0 fw-bold text-primary">
                    <i class="ri-file-list-3-line me-1"></i> Expense Voucher Details
                </h6>
                <span id="evCompanyBadgeSlot"></span>
                <span class="badge bg-label-primary" id="cashmemoNumber"></span>
            </div>
            <div>
                <button type="button" class="btn btn-sm btn-outline-primary" id="opencashmemo">
                    <i class="ri-list-check-2 me-1"></i> Expense Voucher List
                </button>
            </div>
        </div>

        <div class="card-body pt-3">
            <!-- Company, Date, Customer & Agreement Row -->
            <div class="row g-3 mb-3">
                <div class="col-12 col-xl-2">
                    <div class="form-floating form-floating-outline">
                        <select class="form-select form-select-sm" id="company_id" name="company_id">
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
                        <label for="company_id">Company</label>
                    </div>
                </div>

                <div class="col-12 col-xl-2">
                    <div class="form-floating form-floating-outline">
                        <input class="form-control form-control-sm" id="cashmemo_date" name="cashmemo_date" type="date" value="<?php echo date('Y-m-d'); ?>">
                        <label for="cashmemo_date">Date</label>
                    </div>
                </div>

                <div class="col-12 col-xl-4">
                    <div class="d-flex align-items-stretch gap-2">
                        <div class="form-floating form-floating-outline flex-grow-1">
                            <select id="selectCustomerFromSelect2" name="customer_name" class="select2 form-select form-select-sm" data-allow-clear="true" style="width:100%"></select>
                            <label for="selectCustomerFromSelect2">Select Customer</label>
                        </div>
                        <a href="javascript:void(0)" class="btn btn-outline-primary d-flex align-items-center justify-content-center viewCustomerLedgerBtn" title="View Customer Ledger">
                            <i class="ri ri-book-2-line fs-5"></i>
                        </a>
                    </div>
                </div>

                <div class="col-12 col-xl-4">
                    <div class="d-flex align-items-stretch gap-2">
                        <div class="form-floating form-floating-outline flex-grow-1">
                            <select id="cashmemo_selagreement" name="cashmemo_selagreement" class="form-select form-select-sm select2" style="width:100%">
                                <option value="">Select Agreement</option>
                            </select>
                            <label for="cashmemo_selagreement">Select Agreement</label>
                        </div>
                        <a href="javascript:void(0)" class="btn btn-outline-primary d-flex align-items-center justify-content-center viewContractLedgerBtn" title="View Contract Ledger">
                            <i class="ri ri-book-2-line fs-5"></i>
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
                            <div id="evCustomerMetaBadges" class="d-flex align-items-center gap-1 flex-wrap"></div>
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
                                    <input class="form-control form-control-sm bg-white" id="cashmemo_car_type" name="cashmemo_car_type" type="text" placeholder="Type of Car">
                                    <label for="cashmemo_car_type">Type of Car</label>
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
                                    <input class="form-control form-control-sm bg-white" id="cashmemo_color" name="cashmemo_color" type="text" placeholder="Color">
                                    <label for="cashmemo_color">Color</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <textarea class="form-control form-control-sm bg-white" id="customer_address" name="customer_address" placeholder="Address" rows="2" style="height: 50px;"></textarea>
                                    <label for="customer_address">Address</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Payment & Reference Details -->
                <div class="col-12 col-lg-4">
                    <div class="p-3 rounded h-100 bg-white" style="border: 1px solid var(--brand-border-subtle);">
                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2" style="border-bottom: 1px solid var(--brand-border-subtle);">
                            <h6 class="mb-0 fw-bold text-primary">
                                <i class="ri-bank-card-line me-1"></i> Payment &amp; Reference Details
                            </h6>
                        </div>
                        <div class="row g-2">
                            <div class="col-12" id="divCashmemoPaymentMethod">
                                <div class="form-floating form-floating-outline">
                                    <select id="cash_memo_payment_method" class="form-select form-select-sm" data-placeholder="Select Payment Mode">
                                        <option value="Cash" selected>CASH</option>
                                        <option value="Card">CARD</option>
                                        <option value="Bank Transfer">BANK TRANSFER</option>
                                        <option value="Benefit Pay">BENEFIT PAY</option>
                                        <option value="Cheque">CHEQUE</option>
                                    </select>
                                    <label for="cash_memo_payment_method">Payment Mode</label>
                                </div>
                            </div>
                            <div class="col-6 ev-cheque-field d-none">
                                <div class="form-floating form-floating-outline">
                                    <input type="date" name="cash_memo_cheque_date" id="cash_memo_cheque_date" class="form-control form-control-sm">
                                    <label for="cash_memo_cheque_date">Cheque Date</label>
                                </div>
                            </div>
                            <div class="col-6 ev-cheque-field d-none">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" name="cash_memo_cheque_ref_no" id="cash_memo_cheque_ref_no" class="form-control form-control-sm" placeholder="Cheque/Ref No">
                                    <label for="cash_memo_cheque_ref_no">Cheque / Ref No</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <textarea class="form-control form-control-sm" id="cashmemo_notes" name="cashmemo_notes" placeholder="Notes" rows="3" style="height: 82px;"></textarea>
                                    <label for="cashmemo_notes">Notes</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CARD 2: VOUCHER ITEMS & PRICING -->
    <div class="card shadow-sm">
        <div class="card-header border-bottom py-2 d-flex flex-wrap justify-content-between align-items-center gap-2 bg-white">
            <h6 class="mb-0 fw-bold text-primary">
                <i class="ri-briefcase-line me-1"></i> Voucher Items &amp; Pricing
            </h6>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary" id="btnOpenExpenseItemMaster">
                    <i class="ri-list-settings-line me-1"></i> Line Item Master
                </button>
                <button type="button" class="btn btn-sm btn-primary waves-effect waves-light" id="addRow">
                    <span class="ri ri-add-box-line icon-18px"></span>
                    &nbsp;&nbsp;Add Item (Alt+N)
                </button>
            </div>
        </div>

        <div class="card-body pt-3">
            <div class="table-responsive">
                <table id="itemTable" class="table table-sm table-bordered align-middle">
                    <thead>
                        <tr>
                            <th class="col-sl">Sl No</th>
                            <th class="col-item">Item</th>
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

            <!-- Summary Card on Right -->
            <div class="row g-3 mt-2 justify-content-end">
                <div class="col-12 col-lg-5">
                    <div class="p-3 rounded" style="background-color: var(--brand-tint); border: 1px solid var(--brand-border-subtle);">
                        <h6 class="mb-3 fw-bold text-primary pb-2" style="border-bottom: 1px solid var(--brand-border-subtle);">
                            <i class="ri-calculator-line me-1"></i> Voucher Summary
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
                            <span class="text-muted small">Discount %</span>
                            <input class="form-control form-control-sm text-end total_discount bg-white" style="width: 110px;" id="total_discount" name="total_discount" type="text" placeholder="0">
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Discount Amount</span>
                            <span class="fw-semibold text-danger" id="total_discount_amount">0.000</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">After Discount</span>
                            <span class="fw-semibold" id="after_discount_amount">0.000</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">VAT Total</span>
                            <span class="fw-semibold" id="vat_total">0.000</span>
                        </div>
                        <hr class="my-2" style="border-color: var(--brand-border-subtle);">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold fs-6 text-primary">Grand Total (BHD)</span>
                            <span class="fw-bold fs-5 text-primary" id="grand_total">0.000</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Action Bar -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-3 border-top">
                <div>
                    <button type="button" id="btnPrintExpenseVoucher" class="btn btn-sm btn-outline-primary d-none">
                        <i class="ri-printer-line me-1"></i> Print Expense Voucher
                    </button>
                </div>
                <div>
                    <button type="submit" name="save_type" value="final" id="btn_save_cashmemo" class="btn btn-sm btn-primary waves-effect waves-light">
                        <span class="ri ri-save-line icon-18px"></span>
                        &nbsp;&nbsp;Generate Voucher
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>