<div class="offcanvas offcanvas-end offcanvas-half" tabindex="-1" id="invoiceCanvas">
    <div class="offcanvas-header text-white pb-2" style="background: linear-gradient(135deg, #1b3d94, #153075);">
        <div>
            <h5 id="canvasTitle" class="offcanvas-title text-white mb-0">
                <i class="ri-file-list-3-line me-1"></i> Invoices
            </h5>
            <small class="text-white-50">Search, open, or print generated invoices</small>
        </div>
        <input type="hidden" id="txt_qtn_draft">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body pt-3">
        <div class="p-3 rounded mb-3" style="background-color: #f4f7ff; border: 1px solid #cfe0ff;">
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label for="company_id_filter" class="form-label form-label-sm fw-semibold mb-1">Company</label>
                    <select class="form-select form-select-sm bg-white" id="company_id_filter" name="company_id_filter">
                        <option value="all">All Companies</option>
                        <?php foreach ($companies as $c): ?>
                            <option value="<?php echo htmlspecialchars($c['ids']); ?>" data-code="<?php echo htmlspecialchars($c['company_code']); ?>" data-name="<?php echo htmlspecialchars($c['company_name']); ?>">
                                <?php echo htmlspecialchars($c['company_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="from_date_filter" class="form-label form-label-sm fw-semibold mb-1">From Date</label>
                    <input type="date" id="from_date_filter" class="form-control form-control-sm bg-white" value="<?= date('Y-01-01') ?>">
                </div>

                <div class="col-md-2">
                    <label for="to_date_filter" class="form-label form-label-sm fw-semibold mb-1">To Date</label>
                    <input type="date" id="to_date_filter" class="form-control form-control-sm bg-white" value="<?= date('Y-12-31') ?>">
                </div>

                <div class="col-md-4">
                    <label for="selectCustomerFromSelect2_filter" class="form-label form-label-sm fw-semibold mb-1">Customer</label>
                    <select id="selectCustomerFromSelect2_filter"
                            name="customer_name_filter"
                            class="select2 form-select form-select-sm"
                            data-allow-clear="true"
                            style="width:100%;">
                    </select>
                    <input type="hidden" id="customer_code_filter" name="customer_code_filter">
                </div>

                <div class="col-md-2">
                    <button type="button" class="btn btn-sm btn-primary w-100" id="btn_filter">
                        <i class="ri-search-line me-1"></i> Search
                    </button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-bordered table-hover align-middle" id="invoiceList">
                <thead class="table-light">
                    <tr>
                        <th>Invoice No</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">VAT</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Action</th>
                        <th class="text-center">Print</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>