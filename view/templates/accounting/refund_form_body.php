<div class="row">
    <div class="col-md-12 mb-3">
        <div class="card shadow-sm">
            <div class="card-header border-bottom py-2 d-flex flex-wrap justify-content-between align-items-center gap-2 bg-white">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h6 class="card-title mb-0 fw-bold text-primary">
                        <i class="ri-refund-2-line me-1"></i> Create Refund
                    </h6>
                    <span id="refundCompanyBadgeSlot"></span>
                </div>
            </div>
            <div class="card-body pt-3">
                <form id="refundForm">
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-2">
                            <div class="form-floating form-floating-outline">
                                <select class="form-select form-select-sm" id="company_id" name="company_id">
                                    <?php if (count($companies) > 1): ?>
                                        <option value="" selected>Select Company</option>
                                    <?php endif; ?>
                                    <?php foreach ($companies as $c): ?>
                                        <option value="<?php echo htmlspecialchars($c['company_code']); ?>"
                                            data-id="<?php echo (int)$c['ids']; ?>"
                                            data-name="<?php echo htmlspecialchars($c['company_name']); ?>"
                                            data-badge-bg="<?php echo htmlspecialchars($c['badge_bg_color'] ?? ((int)$c['ids'] === 2 ? '#e0f2fe' : '#e8eefc')); ?>"
                                            data-badge-text="<?php echo htmlspecialchars($c['badge_text_color'] ?? ((int)$c['ids'] === 2 ? '#0369a1' : '#1b3d94')); ?>">
                                            <?php echo htmlspecialchars($c['company_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <label for="company_id">Company</label>
                            </div>
                        </div>

                        <div class="col-12 col-md-2">
                            <div class="form-floating form-floating-outline">
                                <input type="date" class="form-control form-control-sm" id="refund_date" name="refund_date" value="<?php echo date('Y-m-d'); ?>">
                                <label for="refund_date">Refund Date</label>
                            </div>
                        </div>

                        <div class="col-12 col-md-3">
                            <div class="form-floating form-floating-outline">
                                <select id="selectCustomerFromSelect2" name="customer_name" class="select2 form-select form-select-sm" data-allow-clear="true" style="width:100%"></select>
                                <label for="selectCustomerFromSelect2">Search Customer</label>
                            </div>
                            <input type="hidden" id="customer_code" name="customer_code">
                        </div>

                        <div class="col-12 col-md-3">
                            <div class="form-floating form-floating-outline">
                                <select class="form-select form-select-sm" id="agreement_no" name="agreement_no"></select>
                                <label for="agreement_no">Agreement No</label>
                            </div>
                        </div>

                        <div class="col-12 col-md-2">
                            <div class="form-floating form-floating-outline">
                                <input type="number" step="0.001" class="form-control form-control-sm fw-bold text-end" id="amount" name="amount" placeholder="0.000">
                                <label for="amount">Amount (BHD)</label>
                            </div>
                        </div>
                    </div>

                    <!-- Brand-Tinted Customer & Refund Details Panel -->
                    <div class="p-3 rounded mb-3" style="background-color: var(--brand-tint); border: 1px solid var(--brand-border-subtle);">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2 pb-2" style="border-bottom: 1px solid var(--brand-border-subtle);">
                            <h6 class="mb-0 fw-bold text-primary">
                                <i class="ri-user-3-line me-1"></i> Customer &amp; Refund Details
                            </h6>
                            <div id="refundCustomerMetaBadges" class="d-flex align-items-center gap-1 flex-wrap"></div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6 col-md-3">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control form-control-sm bg-white" id="customer_type_display" placeholder="Customer Type" readonly>
                                    <label for="customer_type_display">Customer Type</label>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control form-control-sm bg-white" id="customer_account_display" placeholder="Customer Account" readonly>
                                    <label for="customer_account_display">Customer Account</label>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control form-control-sm bg-white" id="refund_customer_phone" placeholder="Telephone" readonly>
                                    <label for="refund_customer_phone">Telephone</label>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control form-control-sm bg-white" id="refund_customer_cpr" placeholder="CPR / CR" readonly>
                                    <label for="refund_customer_cpr">CPR / CR</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-2 align-items-center">
                            <div class="col-12 col-md-5">
                                <label class="form-label form-label-sm fw-semibold d-block mb-1">Refund Mode</label>
                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input" type="radio" name="refund_mode" id="modeCash" value="Cash" checked>
                                        <label class="form-check-label small" for="modeCash">Cash</label>
                                    </div>
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input" type="radio" name="refund_mode" id="modeBank" value="Bank Transfer">
                                        <label class="form-check-label small" for="modeBank">Bank Transfer</label>
                                    </div>
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input" type="radio" name="refund_mode" id="modeCard" value="Credit Card">
                                        <label class="form-check-label small" for="modeCard">Credit Card</label>
                                    </div>
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input" type="radio" name="refund_mode" id="modeCheque" value="Cheque">
                                        <label class="form-check-label small" for="modeCheque">Cheque</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-7">
                                <div class="form-floating form-floating-outline">
                                    <textarea class="form-control form-control-sm bg-white" id="reason" name="reason" rows="2" style="height: 54px;" placeholder="Reason / Remarks"></textarea>
                                    <label for="reason">Reason / Remarks</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Agreement Summary -->
                    <div class="mb-3" id="agreementSummarySection" style="display: none;">
                        <div class="p-3 rounded mb-0" role="alert" style="background-color: var(--brand-tint); border: 1px solid var(--brand-border-subtle);">
                            <h6 class="fw-bold mb-2 text-primary">
                                <i class="ri-file-list-line me-1"></i> Agreement Summary
                            </h6>
                            <div class="row" id="agreementSummaryContent">
                                <!-- Populated via AJAX -->
                            </div>
                        </div>
                    </div>

                    <!-- Hidden Additional Charges Section -->
                    <div class="col-md-12 mb-3 mt-2 text-end d-none" id="btnShowChargesContainer">
                        <button type="button" class="btn btn-outline-primary btn-sm" id="btnShowChargesSection"><i class="ri ri-add-line"></i> Add Additional Charges</button>
                    </div>
                    <div class="col-md-12 mb-3 d-none" id="additionalChargesSection" style="display: none;">
                        <div class="card shadow-none border">
                            <div class="card-header border-bottom py-2 d-flex justify-content-between align-items-center bg-light">
                                <h6 class="m-0 fw-bold">Additional Charges (Violations, Damage, etc.)</h6>
                                <div>
                                    <button type="button" class="btn btn-sm btn-primary" id="btnAddChargeRow">Add Charge Row</button>
                                    <button type="button" class="btn btn-sm btn-outline-danger ms-2" id="btnHideChargesSection"><i class="ri ri-close-line"></i></button>
                                </div>
                            </div>
                            <div class="card-body p-0 table-responsive">
                                <table class="table table-bordered table-sm mb-0" id="chargesTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="30%">Charge Type</th>
                                            <th width="40%">Description / Remarks</th>
                                            <th width="20%">Amount</th>
                                            <th width="10%" class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="chargesTableBody">
                                        <tr class="empty-row"><td colspan="4" class="text-center text-muted">No additional charges added</td></tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="2" class="text-end">Total Charges:</th>
                                            <th colspan="2"><input type="number" class="form-control form-control-sm" id="totalCharges" readonly value="0.000"></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="card-footer border-top bg-white p-2 text-end">
                                <button type="button" class="btn btn-sm btn-success" id="btnSubmitCharges">Submit Charges</button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end pt-2 border-top">
                        <button type="button" class="btn btn-sm btn-primary px-4" id="saveRefundBtn">
                            <i class="ri-save-line me-1"></i> Save Refund
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- CARD 2 (BOTTOM ONLY): REFUND LIST -->
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header card-headernew border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 bg-white">
                <h6 class="card-title mb-0 fw-bold text-primary">
                    <i class="ri-refund-2-line me-1"></i> Refund List
                </h6>
                <div class="d-flex align-items-center gap-2">
                    <label class="form-label form-label-sm me-1 mb-0 fw-semibold" for="filter_company_id">Company</label>
                    <select class="form-select form-select-sm" id="filter_company_id" name="filter_company_id" style="width: auto;">
                        <option value="All" selected>All</option>
                        <?php foreach ($companies as $c): ?>
                            <option value="<?php echo htmlspecialchars($c['company_code']); ?>" data-id="<?php echo (int)$c['ids']; ?>">
                                <?php echo htmlspecialchars($c['company_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="button" class="btn btn-sm btn-primary" id="btnExportRefundPDF">
                        <i class="ri-file-pdf-line me-1"></i> Export PDF
                    </button>
                </div>
            </div>
            <div class="card-body pt-3">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-hover align-middle mb-0" id="refundTable" style="font-size: 13px; width: 100%;">
                        <thead>
                            <tr>
                                <th>Refund No / Status</th>
                                <th>Date</th>
                                <th>Customer</th>
                                <th>Agreement Details</th>
                                <th class="text-end">Amount</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody id="refundTableBody">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>