<div class="modal fade" id="termsAndConditionModal" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      
      <div class="modal-header text-white py-2" style="background: linear-gradient(135deg, #1b3d94, #153075);">
        <div>
          <h5 class="modal-title text-white mb-0">
            <i class="ri-file-list-3-line me-1"></i> Terms &amp; Conditions Configurator
          </h5>
          <small class="text-white-50">Apply saved terms, set a company default, or create/edit templates</small>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <style>
            #termsAndConditionModal .ql-editor.ql-blank::before {
                font-style: normal !important;
                color: #a1acb8 !important; 
                font-family: var(--bs-font-sans-serif) !important;
                font-size: 0.8125rem !important; 
                padding-top: 5px; 
            }
            #termsAndConditionModal .ql-editor {
                font-family: var(--bs-font-sans-serif) !important;
            }
            #termsTable > thead > tr > th {
                background-color: #eef3fc !important;
                color: #1b3d94 !important;
                border-bottom: 2px solid #1b3d94 !important;
                font-weight: 600 !important;
                text-transform: uppercase !important;
                font-size: 0.74rem !important;
            }
        </style>
        <div class="row g-3">
            <div class="col-12 col-lg-7">
                 <div class="table-responsive">
                        <table id="termsTable" class="table table-bordered table-hover table-sm align-middle w-100">
                            <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Title</th>
                                <th>Content</th>
                                <th class="text-center">Default</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <div class="col-12 col-lg-5">
                <div class="p-3 rounded border h-100 d-flex flex-column" style="background-color: #f4f7ff; border-color: #cfe0ff !important;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold small" style="color: #1b3d94;">
                            <i class="ri-edit-line me-1"></i> Create / Edit Terms &amp; Conditions Template
                        </span>
                        <button type="button" id="btnClearTermsEditor" class="btn btn-xs btn-outline-secondary">
                            <i class="ri-add-line me-1"></i> New Template
                        </button>
                    </div>
                    <div class="bg-white rounded border mb-2 flex-grow-1">
                        <div id="full-editor" style="min-height: 220px;"></div>
                    </div>
                    <div class="input-group input-group-sm">
                        <input type="hidden" id="t_c_id" name="t_c_id">
                        <span class="input-group-text bg-white fw-semibold">Title</span>
                        <input class="form-control" type="text" placeholder="Enter template title..." id="t_c_name" name="t_c_name">
                        <button class="btn btn-primary waves-effect" id="saveTermsAndConditions" type="button">
                            <i class="ri-save-line me-1"></i> Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
      </div>

      <div class="modal-footer border-top d-flex justify-content-between align-items-center py-2">
          <button class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" id="copyTCBtn" class="btn btn-sm btn-success">
              <i class="ri-check-line me-1"></i> Apply Editor Content to Quotation
          </button>
      </div>

    </div>
  </div>
</div>