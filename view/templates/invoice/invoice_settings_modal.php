<div class="modal fade" id="invoiceSettingsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header text-white py-2" style="background: linear-gradient(135deg, #1b3d94, #153075);">
                <div>
                    <h5 class="modal-title text-white mb-0">
                        <i class="ri-settings-3-line me-1"></i> Invoice Settings &mdash; Seal, Signature &amp; Payment Details
                    </h5>
                    <small class="text-white-50">Configure per-company Seal, Authorized Signature, and Bank Payment Information for Tax Invoice PDF</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="invSettingsAlert" class="alert d-none py-2 small" role="alert"></div>

                <div class="mb-3">
                    <label class="form-label form-label-sm fw-semibold mb-1" for="is_company_id">Company</label>
                    <select id="is_company_id" class="form-select form-select-sm"></select>
                </div>

                <!-- Seal & Signature Cards -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100" style="border-color: #dce3f5 !important; background: #fbfcff;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold text-dark small"><i class="ri-verified-badge-line me-1 text-primary"></i>Company Seal</span>
                                <button type="button" id="is_btn_remove_seal" class="btn btn-xs btn-outline-danger py-0 px-2 d-none">
                                    <i class="ri-delete-bin-line me-1"></i>Remove
                                </button>
                            </div>
                            <div class="p-2 rounded border text-center mb-2 bg-white" style="border-color: #e2e8f0 !important; height: 120px; display:flex; align-items:center; justify-content:center;">
                                <img id="is_seal_preview" src="" alt="Company Seal" class="d-none" style="max-height: 105px; max-width: 100%; object-fit: contain;">
                                <span id="is_seal_placeholder" class="text-muted small">No Company Seal uploaded</span>
                            </div>
                            <input type="file" id="is_seal_file" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp">
                            <small class="text-muted d-block mt-1">Recommended: transparent PNG</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100" style="border-color: #dce3f5 !important; background: #fbfcff;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold text-dark small"><i class="ri-pen-nib-line me-1 text-primary"></i>Authorized Signature</span>
                                <button type="button" id="is_btn_remove_signature" class="btn btn-xs btn-outline-danger py-0 px-2 d-none">
                                    <i class="ri-delete-bin-line me-1"></i>Remove
                                </button>
                            </div>
                            <div class="p-2 rounded border text-center mb-2 bg-white" style="border-color: #e2e8f0 !important; height: 120px; display:flex; align-items:center; justify-content:center;">
                                <img id="is_signature_preview" src="" alt="Authorized Signature" class="d-none" style="max-height: 105px; max-width: 100%; object-fit: contain;">
                                <span id="is_signature_placeholder" class="text-muted small">No Authorized Signature uploaded</span>
                            </div>
                            <input type="file" id="is_signature_file" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp">
                            <small class="text-muted d-block mt-1">Recommended: transparent PNG</small>
                        </div>
                    </div>
                </div>

                <!-- Payment Information -->
                <div class="p-3 rounded border" style="background-color: #f4f7ff; border-color: #cfe0ff !important;">
                    <h6 class="fw-bold mb-2 pb-1" style="color: #1b3d94; border-bottom: 1px solid #cfe0ff;">
                        <i class="ri-bank-card-line me-1"></i> Payment Information (Printed on Tax Invoice)
                    </h6>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label form-label-sm fw-semibold mb-1" for="is_payment_account_name">Account Name</label>
                            <input type="text" id="is_payment_account_name" class="form-control form-control-sm bg-white">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-sm fw-semibold mb-1" for="is_payment_account_no">A/C Number</label>
                            <input type="text" id="is_payment_account_no" class="form-control form-control-sm bg-white">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-sm fw-semibold mb-1" for="is_payment_bank_name">Bank Name</label>
                            <input type="text" id="is_payment_bank_name" class="form-control form-control-sm bg-white">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-sm fw-semibold mb-1" for="is_payment_branch">Branch</label>
                            <input type="text" id="is_payment_branch" class="form-control form-control-sm bg-white">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label form-label-sm fw-semibold mb-1" for="is_payment_iban">IBAN</label>
                            <input type="text" id="is_payment_iban" class="form-control form-control-sm bg-white">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label form-label-sm fw-semibold mb-1" for="is_payment_swift_code">SWIFT Code</label>
                            <input type="text" id="is_payment_swift_code" class="form-control form-control-sm bg-white">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label form-label-sm fw-semibold mb-1" for="is_payment_accounts_email">Accounts Email</label>
                            <input type="email" id="is_payment_accounts_email" class="form-control form-control-sm bg-white">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between py-2">
                <a href="/PrintFormatMaster" target="_blank" class="btn btn-sm btn-outline-secondary">
                    <i class="ri-printer-line me-1"></i> Full Header/Footer &amp; Theme Settings
                </a>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="is_btn_save" class="btn btn-sm btn-primary" style="background-color:#1b3d94; border-color:#1b3d94;">
                        <i class="ri-save-line me-1"></i> Save Invoice Settings
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>