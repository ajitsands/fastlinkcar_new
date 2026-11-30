<div class="modal fade" id="expenseItemMasterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header text-white py-2" style="background: var(--brand-nav-gradient);">
                <div>
                    <h5 class="modal-title text-white mb-0">
                        <i class="ri-list-settings-line me-1"></i> Expense Line Item Master
                    </h5>
                    <small class="text-white-50">Manage Debit expense line items and insert them into voucher rows</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="evItemMasterAlert" class="alert d-none py-2 small" role="alert"></div>

                <!-- Add / Edit Form -->
                <div class="p-3 rounded mb-3" style="background-color: var(--brand-tint); border: 1px solid var(--brand-border-subtle);">
                    <input type="hidden" id="ev_im_edit_id" value="">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-8">
                            <label class="form-label form-label-sm fw-semibold mb-1" for="ev_im_head_name">Line Item Name *</label>
                            <input type="text" id="ev_im_head_name" class="form-control form-control-sm bg-white" placeholder="e.g. Fuel Expense, Car Wash, Maintenance...">
                        </div>
                        <div class="col-md-4 d-flex gap-2">
                            <button type="button" id="ev_im_save_btn" class="btn btn-sm btn-primary flex-grow-1">
                                <i class="ri-save-line me-1"></i> Save Item
                            </button>
                            <button type="button" id="ev_im_reset_btn" class="btn btn-sm btn-outline-secondary d-none" title="Cancel Edit">
                                <i class="ri-close-line"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Live Search -->
                <div class="mb-2">
                    <input type="text" id="ev_im_search" class="form-control form-control-sm" placeholder="Search line items...">
                </div>

                <!-- Items Table -->
                <div class="table-responsive" style="max-height: 320px;">
                    <table class="table table-sm table-bordered table-hover align-middle mb-0" id="evItemMasterTable">
                        <thead class="table-light">
                            <tr>
                                <th>Line Item</th>
                                <th class="text-center" style="width: 170px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>