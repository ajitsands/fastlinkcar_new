<div class="modal fade" id="customerLedgerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable" style="max-width:92%;">
    <div class="modal-content">

      <!-- COMPACT BRAND HEADER -->
      <div class="modal-header text-white py-2" style="background: linear-gradient(135deg, #1b3d94, #153075);">
        <div class="d-flex align-items-center gap-2">
          <h6 class="mb-0 text-white fw-bold"><i class="ri-book-2-line me-1"></i>Customer Ledger</h6>
          <span class="badge bg-white text-primary" id="customer_ledger_customer_name"></span>
        </div>
        <input type="hidden" value="" id="txt_customer_ledger_modal_customer_code">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-3">
        <!-- SINGLE-ROW TINTED INFO STRIP -->
        <div class="p-2 rounded mb-2 small" id="customer_customer_info_div" style="background-color: #f4f7ff; border: 1px solid #cfe0ff;">
          <div class="row g-2 align-items-center">
            <div class="col-md-3"><strong>Customer:</strong> <span id="customer_display_customer_name">-</span></div>
            <div class="col-md-3"><strong>Mobile:</strong> <span id="customer_display_mobile">-</span></div>
            <div class="col-md-3"><strong>CPR/CR:</strong> <span id="customer_display_cprcr">-</span></div>
            <div class="col-md-3"><strong>Email:</strong> <span id="customer_display_email">-</span></div>
          </div>
        </div>

        <!-- COMPACT 3-COLUMN KPI STRIP -->
        <div class="row g-2 mb-3">
          <div class="col-md-4">
            <div class="p-2 rounded border bg-white d-flex justify-content-between align-items-center">
              <span class="text-muted small fw-semibold">Total Debit (Owed)</span>
              <span class="fw-bold text-danger fs-6" id="customer_lblTotalDebit">0.000</span>
            </div>
          </div>
          <div class="col-md-4">
            <div class="p-2 rounded border bg-white d-flex justify-content-between align-items-center">
              <span class="text-muted small fw-semibold">Total Credit (Paid)</span>
              <span class="fw-bold text-success fs-6" id="customer_lblTotalCredit">0.000</span>
            </div>
          </div>
          <div class="col-md-4">
            <div class="p-2 rounded border bg-white d-flex justify-content-between align-items-center">
              <span class="text-muted small fw-semibold">Current Balance</span>
              <span class="fw-bold text-primary fs-6" id="customer_lblBalance">0.000</span>
            </div>
          </div>
        </div>

        <!-- STATEMENT TABLE -->
        <div class="card shadow-none border mb-0">
          <div class="card-header py-2 d-flex justify-content-between align-items-center bg-light">
            <span class="fw-bold small text-primary"><i class="ri-list-check me-1"></i>Ledger Statement</span>
          </div>
          <div class="card-body p-2">
            <div class="table-responsive">
              <table id="tblCustomerLedger" class="table table-sm table-hover table-bordered align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Date</th>
                    <th>Agreement No.</th>
                    <th>Type / Method</th>
                    <th>Description / Ref</th>
                    <th class="text-end">Debit</th>
                    <th class="text-end">Credit</th>
                    <th class="text-end">Balance</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="modal-footer py-2">
        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>