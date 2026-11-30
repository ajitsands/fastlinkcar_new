<div class="modal fade" id="contractLedgerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable" style="max-width:92%;">
    <div class="modal-content">

      <!-- COMPACT BRAND HEADER -->
      <div class="modal-header text-white py-2" style="background: linear-gradient(135deg, #1b3d94, #153075);">
        <div class="d-flex align-items-center gap-2">
          <h6 class="mb-0 text-white fw-bold"><i class="ri-book-2-line me-1"></i>Contract Ledger</h6>
          <span class="badge bg-white text-primary" id="ledger_agreement_ref"></span>
        </div>
        <input type="hidden" value="" id="txt_ledger_modal_agreement_id">
        <input type="hidden" value="" id="txt_ledger_modal_agreement_no">
        <input type="hidden" value="" id="txt_ledger_modal_booking_ids">
        <input type="hidden" value="" id="txt_ledger_modal_quotation_number">
        <input type="hidden" value="" id="txt_ledger_modal_booking_ref">
        <input type="hidden" value="" id="txt_ledger_modal_vehicle_ids">
        <input type="hidden" value="" id="txt_ledger_modal_model_ids">
        <input type="hidden" value="" id="txt_ledger_modal_customer_code">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-3">
        <!-- SINGLE-ROW TINTED CONTRACT / CUSTOMER INFO STRIP -->
        <div class="p-2 rounded mb-2 small" id="customer_info_div" style="background-color: #f4f7ff; border: 1px solid #cfe0ff;">
          <div class="row g-2 align-items-center">
            <div class="col-md-3"><strong>Customer:</strong> <span id="display_customer_name">-</span></div>
            <div class="col-md-3"><strong>Mobile | CPR:</strong> <span id="display_mobile">-</span></div>
            <div class="col-md-3"><strong>Agreement:</strong> <span id="display_agreement_no">-</span></div>
            <div class="col-md-3"><strong>Vehicle:</strong> <span id="display_vehicle_model">-</span> (<span id="display_vehicleno">-</span>)</div>
            <div class="col-md-3 d-none"><strong>Email:</strong> <span id="display_email"></span></div>
            <div class="col-md-3 d-none"><strong>Booking:</strong> <span id="display_booking_ref"></span></div>
            <div class="col-md-3 d-none"><strong>Qtn:</strong> <span id="display_quotation_no"></span></div>
            <div class="col-md-3 d-none"><strong>Category:</strong> <span id="display_vehicle_category"></span></div>
          </div>
        </div>

        <!-- COMPACT 3-COLUMN KPI STRIP -->
        <div class="row g-2 mb-3">
          <div class="col-md-4">
            <div class="p-2 rounded border bg-white d-flex justify-content-between align-items-center">
              <span class="text-muted small fw-semibold">Total Debit (Owed)</span>
              <span class="fw-bold text-danger fs-6" id="lblTotalDebit">0.000</span>
            </div>
          </div>
          <div class="col-md-4">
            <div class="p-2 rounded border bg-white d-flex justify-content-between align-items-center">
              <span class="text-muted small fw-semibold">Total Credit (Paid)</span>
              <span class="fw-bold text-success fs-6" id="lblTotalCredit">0.000</span>
            </div>
          </div>
          <div class="col-md-4">
            <div class="p-2 rounded border bg-white d-flex justify-content-between align-items-center">
              <span class="text-muted small fw-semibold">Current Balance</span>
              <span class="fw-bold text-primary fs-6" id="lblBalance">0.000</span>
            </div>
          </div>
        </div>

        <!-- FULL-WIDTH LEDGER STATEMENT TABLE -->
        <div class="card shadow-none border mb-0">
          <div class="card-header py-2 d-flex justify-content-between align-items-center bg-light">
            <span class="fw-bold small text-primary"><i class="ri-list-check me-1"></i>Ledger Statement</span>
            <button type="button" class="btn btn-xs btn-outline-primary" id="btnOpenCalendar">
              <span class="ri-calendar-line me-1"></span> Cheque Calendar
            </button>
          </div>
          <div class="card-body p-2">
            <div class="table-responsive">
              <table id="tblLedger" class="table table-sm table-hover table-bordered align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Date</th>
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