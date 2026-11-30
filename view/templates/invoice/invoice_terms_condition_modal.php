<div class="modal fade" id="invoiceTermsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header text-white py-2" style="background: linear-gradient(135deg, #1b3d94, #153075);">
                <div>
                    <h5 class="modal-title text-white mb-0">
                        <i class="ri-file-list-2-line me-1"></i> Invoice Terms &amp; Conditions Configurator
                    </h5>
                    <small class="text-white-50">Create, edit, set default, or apply Terms &amp; Conditions templates for invoices</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="invTermsAlert" class="alert d-none py-2 small" role="alert"></div>
                <div class="row g-3">
                    <!-- Left: Saved Templates Table -->
                    <div class="col-12 col-lg-5">
                        <div class="border rounded p-2 h-100" style="border-color: #dce3f5 !important; background: #fbfcff;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold small text-primary">
                                    <i class="ri-list-check-2 me-1"></i> Saved Templates
                                </span>
                                <button type="button" id="btnNewInvTermsTemplate" class="btn btn-xs btn-outline-primary">
                                    <i class="ri-add-line me-1"></i> + New Template
                                </button>
                            </div>
                            <div class="table-responsive" style="max-height: 360px;">
                                <table class="table table-sm table-bordered table-hover align-middle mb-0" id="invTermsTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Template Name</th>
                                            <th class="text-center" style="width: 155px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Template Editor -->
                    <div class="col-12 col-lg-7">
                        <div class="border rounded p-3 h-100 d-flex flex-column" style="border-color: #dce3f5 !important;">
                            <input type="hidden" id="inv_terms_edit_id" value="">
                            <div class="mb-2">
                                <label class="form-label form-label-sm fw-semibold mb-1" for="inv_terms_name">Template Name *</label>
                                <input type="text" id="inv_terms_name" class="form-control form-control-sm" placeholder="e.g. Standard Invoice Payment Terms">
                            </div>
                            <div class="mb-2 flex-grow-1 d-flex flex-column">
                                <label class="form-label form-label-sm fw-semibold mb-1">Terms &amp; Conditions Content</label>
                                <div class="border rounded flex-grow-1">
                                    <div id="full-editor-inv-terms-modal" style="min-height: 220px;"></div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2">
                                <button type="button" id="btnSaveInvTermsTemplate" class="btn btn-sm btn-primary">
                                    <i class="ri-save-line me-1"></i> Save Template
                                </button>
                                <button type="button" id="btnInsertInvTermsToInvoice" class="btn btn-sm btn-success">
                                    <i class="ri-check-double-line me-1"></i> Insert into Invoice
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>