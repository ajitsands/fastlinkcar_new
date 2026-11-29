<div class="modal fade" id="quotationModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Quotation Configurator</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <!--<form action="generate_quotation.php" method="POST" target="_blank" id="configForm">-->
                  <form id="configForm" target="_blank">
                    <div class="row g-3">
                        
                        <!-- ID -->
                        <div class="col-12">
                            <label class="form-label">Quotation ID</label>
                            <input type="hidden" name="id" id="id" class="form-control" placeholder="e.g. 2939" required>
                            <input type="text" name="QtnRef" id="QtnRef" class="form-control"  required>
                        </div>

                        <!-- Orientation -->
                        <div class="col-md-6">
                            <label class="form-label">Page Orientation</label>
                            <select name="orientation" id="orientation" class="form-select">
                                <option value="L">Landscape</option>
                                <option value="P">Portrait</option>
                            </select>
                        </div>

                        <!-- Table Font -->
                        <div class="col-md-6">
                            <label class="form-label">Table Font Size</label>
                            <input type="number" step="0.5" name="font_size_table" id="font_size_table"
                                class="form-control" value="8">
                        </div>

                        <!-- Footer Logo X -->
                        <div class="col-md-6">
                            <label class="form-label">Footer Logo X (mm)</label>
                            <input type="number" name="footer_logo_x" id="footer_logo_x"
                                class="form-control" value="15">
                        </div>

                        <!-- Footer Logo Y -->
                        <div class="col-md-6">
                            <label class="form-label">Footer Logo Y (mm)</label>
                            <input type="number" name="footer_logo_y" id="footer_logo_y"
                                class="form-control" value="-35">
                        </div>

                        <!-- Page Break -->
                        <div class="col-md-6">
                            <label class="form-label">Page Break Threshold</label>
                            <input type="number" name="page_break_threshold" id="page_break_threshold"
                                class="form-control" value="30">
                        </div>

                        <!-- Seal Section -->
                        <div class="col-12 mt-3 border-top pt-3">
                            <h6 class="text-danger">Seal & Signature (Last Page)</h6>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Seal Placement</label>
                            <select name="seal_last_pg" id="seal_last_pg" class="form-select">
                                <option value="none">None</option>
                                <option value="last_left">Bottom Left</option>
                                <option value="last_center">Bottom Center</option>
                                <option value="last_right">Bottom Right</option>
                                <option value="last_custom">Custom</option>
                            </select>
                        </div>

                        <div class="col-md-6" id="seal_last_x_group">
                            <label class="form-label">Seal X</label>
                            <input type="number" name="seal_last_x" id="seal_last_x"
                                class="form-control" value="160">
                        </div>

                        <div class="col-md-6" id="seal_last_y_group">
                            <label class="form-label">Seal Y</label>
                            <input type="number" name="seal_last_y" id="seal_last_y"
                                class="form-control" value="0">
                        </div>

                    </div>

                    <div class="mt-4">
                        <button type="button" id="btnStandard" class="btn btn-danger w-100">
                            Generate Standard Quotation
                        </button>

                        <button type="button" 
                            class="btn btn-secondary w-100 mt-2" id="btnV2">
                            Generate Quotation V2 (With Images)
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- Quotation Seal & Signature Settings Modal -->
<div class="modal fade" id="quotationSettingsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white py-2" style="background: linear-gradient(135deg, #1b3d94, #153075);">
                <h5 class="modal-title text-white mb-0">
                    <i class="ri-settings-3-line me-1"></i> Quotation Settings &mdash; Seal &amp; Signature
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="qsAlert" class="alert d-none py-2 small" role="alert"></div>
                <div class="mb-3">
                    <label class="form-label form-label-sm fw-semibold mb-1" for="qs_company_id">Company</label>
                    <select id="qs_company_id" class="form-select form-select-sm"></select>
                    <small class="text-muted d-block mt-1">Upload the Company Seal and Authorized Signature for the selected company. These appear on printed quotations.</small>
                </div>

                <div class="row g-3">
                    <!-- Company Seal Card -->
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100" style="border-color: #dce3f5 !important; background: #fbfcff;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold text-dark small"><i class="ri-verified-badge-line me-1 text-primary"></i>Company Seal</span>
                                <button type="button" id="qs_btn_remove_seal" class="btn btn-xs btn-outline-danger py-0 px-2 d-none">
                                    <i class="ri-delete-bin-line me-1"></i>Remove
                                </button>
                            </div>
                            <div class="p-2 rounded border text-center mb-2 bg-white" style="border-color: #e2e8f0 !important; height: 140px; display:flex; align-items:center; justify-content:center;">
                                <img id="qs_seal_preview" src="" alt="Company Seal" class="d-none" style="max-height: 120px; max-width: 100%; object-fit: contain;">
                                <span id="qs_seal_placeholder" class="text-muted small">No Company Seal uploaded</span>
                            </div>
                            <input type="file" id="qs_seal_file" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp">
                            <small class="text-muted d-block mt-1">Recommended: transparent PNG</small>
                        </div>
                    </div>

                    <!-- Authorized Signature Card -->
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100" style="border-color: #dce3f5 !important; background: #fbfcff;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold text-dark small"><i class="ri-pen-nib-line me-1 text-primary"></i>Authorized Signature</span>
                                <button type="button" id="qs_btn_remove_signature" class="btn btn-xs btn-outline-danger py-0 px-2 d-none">
                                    <i class="ri-delete-bin-line me-1"></i>Remove
                                </button>
                            </div>
                            <div class="p-2 rounded border text-center mb-2 bg-white" style="border-color: #e2e8f0 !important; height: 140px; display:flex; align-items:center; justify-content:center;">
                                <img id="qs_signature_preview" src="" alt="Authorized Signature" class="d-none" style="max-height: 120px; max-width: 100%; object-fit: contain;">
                                <span id="qs_signature_placeholder" class="text-muted small">No Authorized Signature uploaded</span>
                            </div>
                            <input type="file" id="qs_signature_file" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp">
                            <small class="text-muted d-block mt-1">Recommended: transparent PNG</small>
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
                    <button type="button" id="qs_btn_save" class="btn btn-sm btn-primary" style="background-color:#1b3d94; border-color:#1b3d94;">
                        <i class="ri-save-line me-1"></i> Save Seal &amp; Signature
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>