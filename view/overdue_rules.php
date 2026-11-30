<!doctype html>
<html
  lang="en"
  class="layout-navbar-fixed layout-menu-fixed layout-compact"
  dir="ltr"
  data-skin="default"
  data-bs-theme="light"
  data-assets-path="<?= $_ENV['BASE_URL'] ?>assets/"
  data-template="horizontal-menu-template-no-customizer">
<head>
  <title>Overdue Calculation Rules - Fastlink Car Rental</title>
  <?php include ROOT_PATH . '/view/templates/head.php'; ?>
</head>
<body>
  <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
    <div class="layout-container">
      <?php include ROOT_PATH . '/view/templates/nav.php'; ?>

      <div class="layout-page">
        <div class="content-wrapper">
          <?php include ROOT_PATH . '/view/templates/menu.php'; ?>

          <div class="container-fluid flex-grow-1" style="padding-top: 12px !important;">
            <div class="row g-4">
              <!-- Summary Banner -->
              <div class="col-12">
                <div class="card border-0 shadow-sm">
                  <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                      <div>
                        <h5 class="mb-1 fw-bold text-primary">
                          <i class="ri ri-calculator-line me-2"></i>How Overdue Charges Are Calculated
                        </h5>
                        <p class="text-muted mb-0">
                          Reference guide for how overdue charges, unbilled contracts, and fund flow calculations work across the <strong>Active Contracts Dashboard</strong>, <strong>Contract Return Overdue Report</strong>, <strong>Unbilled Contracts</strong>, and <strong>Fund Flow Statement</strong>.
                        </p>
                      </div>
                      <div class="d-flex gap-2">
                        <a href="/ContractReturnOverdueReport?val=<?= $this->encryption->encrypt('6,6-9') ?>" class="btn btn-outline-primary btn-sm">
                          <i class="ri ri-file-chart-line me-1"></i> Overdue Report
                        </a>
                        <a href="/ActiveContractsDashboard?val=<?= $this->encryption->encrypt('7,7-1') ?>" class="btn btn-primary btn-sm">
                          <i class="ri ri-arrow-left-line me-1"></i> Back to Active Contracts
                        </a>
                      </div>
                    </div>

                    <div class="row g-3">
                      <div class="col-md-4">
                        <div class="border rounded p-3 h-100 bg-lighter">
                          <div class="fw-bold text-dark mb-1"><i class="ri ri-calendar-event-line text-primary me-1"></i> 1. Effective Return Date</div>
                          <small class="text-muted">
                            Uses the <strong>latest extension end date/time</strong> if the contract has been extended; otherwise uses the original contract return date/time (<code>period_to</code> / <code>service_end_date_time</code>).
                          </small>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="border rounded p-3 h-100 bg-lighter">
                          <div class="fw-bold text-dark mb-1"><i class="ri ri-time-line text-warning me-1"></i> 2. Grace Period &amp; Same-Day Rule</div>
                          <small class="text-muted">
                            A uniform <strong>1-hour (3,600 seconds)</strong> grace period applies after the effective return time.<br>
                            <strong>Note:</strong> If the return time is <code>00:00:00</code> (date-only), the contract stays <span class="badge bg-label-warning">Due Today</span> until <code>23:59:59</code>, and overdue starts after <code>01:00 AM</code> the next day.
                          </small>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="border rounded p-3 h-100 bg-lighter">
                          <div class="fw-bold text-dark mb-1"><i class="ri ri-price-tag-3-line text-success me-1"></i> 3. Rate Source Priority</div>
                          <small class="text-muted">
                            <strong>Primary:</strong> Vehicle Model Pricing Configuration (<code>With Driver</code> or <code>Without Driver</code>).<br>
                            <strong>Fallback:</strong> Contract/Extension unit price formula if model pricing is not configured.
                          </small>
                        </div>
                      </div>
                    </div>

                    <div class="alert alert-info d-flex align-items-start gap-2 mt-3 mb-0">
                      <i class="ri ri-information-line fs-5 mt-1"></i>
                      <div class="small">
                        <strong>Note on Midnight (<code>00:00:00</code>) Return Dates:</strong>
                        Contracts saved with a date-only expected return (e.g., <code>26-11-2026 00:00</code>) are not charged overdue during that same calendar day. They are flagged as <strong>Due Today</strong> for the full day (grace anchor at <code>23:59:59</code>) and begin accruing overdue charges only after <code>01:00 AM</code> the next day. Contracts with a specific return time (e.g., <code>26-11-2026 14:00</code>) begin accruing overdue after <code>15:00</code>.
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Rate Type Breakdown Table -->
              <div class="col-12">
                <div class="card border-0 shadow-sm">
                  <div class="card-header border-bottom">
                    <h6 class="mb-0 fw-bold"><i class="ri ri-list-check-2 me-2 text-primary"></i>Overdue Formula by Contract Type</h6>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                      <thead class="table-light">
                        <tr>
                          <th style="width: 15%;">Contract Type</th>
                          <th style="width: 15%;">Grace Period</th>
                          <th style="width: 35%;">Calculation Rule</th>
                          <th style="width: 35%;">Fallback Formula (When Model Price Not Set)</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td><span class="badge bg-label-info">Hourly</span></td>
                          <td>1 Hour</td>
                          <td>
                            <code>overdue_hours = ceil((now - effective_end) / 3600)</code><br>
                            <strong>Charge =</strong> <code>overdue_hours × Model Hourly Rate</code>
                          </td>
                          <td>
                            Uses contract/extension <code>unit_price</code> (or <code>formulaDaily / 24</code>).
                          </td>
                        </tr>
                        <tr>
                          <td><span class="badge bg-label-primary">Daily</span></td>
                          <td>1 Hour</td>
                          <td>
                            <code>overdue_days = ceil((now - effective_end) / 86400)</code><br>
                            <strong>Charge =</strong> <code>overdue_days × Model Daily Rate</code>
                          </td>
                          <td>
                            Uses contract/extension <code>unit_price</code> (or <code>baseAmount / duration</code>).
                          </td>
                        </tr>
                        <tr>
                          <td><span class="badge bg-label-warning">Weekly</span></td>
                          <td>1 Hour</td>
                          <td>
                            <code>completed_weeks = floor(overdue_days / 7)</code><br>
                            <code>extra_days = overdue_days % 7</code><br>
                            <strong>Charge =</strong> <code>(completed_weeks × Model Weekly Rate) + (extra_days × Model Daily Rate)</code>
                          </td>
                          <td>
                            Weekly rate = <code>unit_price</code> (or <code>formulaDaily × 7</code>);<br>
                            Daily rate = <code>unit_price / 7</code>.
                          </td>
                        </tr>
                        <tr>
                          <td><span class="badge bg-label-success">Monthly</span></td>
                          <td>1 Hour</td>
                          <td>
                            Uses calendar difference between effective return date and current time:<br>
                            <code>completed_months</code> (full calendar months) + <code>extra_days</code> (remaining days, rounded up for partial day).<br>
                            <strong>Charge =</strong> <code>(completed_months × Model Monthly Rate) + (extra_days × Model Daily Rate)</code>
                          </td>
                          <td>
                            Monthly rate = <code>unit_price</code> (or <code>formulaDaily × 30</code>);<br>
                            Daily rate = <code>unit_price / 30</code>.
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>

              <!-- Worked Examples -->
              <div class="col-12">
                <div class="card border-0 shadow-sm">
                  <div class="card-header border-bottom">
                    <h6 class="mb-0 fw-bold"><i class="ri ri-lightbulb-line me-2 text-warning"></i>Worked Examples</h6>
                  </div>
                  <div class="card-body">
                    <div class="row g-3">
                      <div class="col-md-4">
                        <div class="border rounded p-3 h-100">
                          <div class="fw-bold mb-1">Monthly Contract (1 Month + 4 Days Late)</div>
                          <p class="small text-muted mb-0">
                            Model Monthly = <code>150.000 BHD</code>, Model Daily = <code>8.000 BHD</code>.<br>
                            Overdue = <code>(1 × 150.000) + (4 × 8.000) = <strong>182.000 BHD</strong></code>.
                          </p>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="border rounded p-3 h-100">
                          <div class="fw-bold mb-1">Weekly Contract (10 Days Late)</div>
                          <p class="small text-muted mb-0">
                            Model Weekly = <code>45.000 BHD</code>, Model Daily = <code>8.000 BHD</code>.<br>
                            10 days = 1 week + 3 days.<br>
                            Overdue = <code>(1 × 45.000) + (3 × 8.000) = <strong>69.000 BHD</strong></code>.
                          </p>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="border rounded p-3 h-100">
                          <div class="fw-bold mb-1">Hourly Contract (3 Hours Late)</div>
                          <p class="small text-muted mb-0">
                            Model Hourly = <code>3.000 BHD</code>.<br>
                            Past 1-hour grace period → 3 overdue hours.<br>
                            Overdue = <code>3 × 3.000 = <strong>9.000 BHD</strong></code>.
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Unbilled Contracts Logic & Rules -->
              <div class="col-12">
                <div class="card border-0 shadow-sm">
                  <div class="card-header border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="background: var(--brand-tint, #f4f7ff); border-color: var(--brand-border-subtle, #cfe0ff) !important;">
                    <h6 class="mb-0 fw-bold" style="color: var(--brand-primary, #1b3d94);"><i class="ri ri-file-unknow-line me-2"></i>Unbilled Contracts Logic &amp; Rules</h6>
                    <a href="/UnbilledContracts?val=<?= $this->encryption->encrypt('6,6-5') ?>" class="btn btn-outline-primary btn-sm">
                      <i class="ri ri-external-link-line me-1"></i> Open Unbilled Contracts
                    </a>
                  </div>
                  <div class="card-body pt-3">
                    <div class="row g-3">
                      <div class="col-md-4">
                        <div class="rounded p-3 h-100" style="background: var(--brand-tint, #f8fafc); border: 1px solid var(--brand-border-subtle, #e2e8f0);">
                          <div class="fw-bold mb-1" style="color: var(--brand-primary, #1b3d94);"><i class="ri ri-calendar-check-line me-1"></i> 1. As On Date &amp; Eligible Contracts</div>
                          <small class="text-muted">
                            Evaluates contracts whose base rental period or extensions (<code>tbl_vehicle_contract_extensions</code>) overlap the selected <strong>[From Date, As On Date]</strong> window.
                            Supports <strong>All</strong> (excludes <code>Cancelled</code>), <strong>Rentout</strong> (includes <code>Rentout</code> &amp; <code>Extended</code>), and <strong>Closed</strong>.
                            For <strong>Returned</strong> or <strong>Closed</strong> contracts, <code>return_date</code> is used as the effective end date.
                          </small>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="rounded p-3 h-100" style="background: var(--brand-tint, #f8fafc); border: 1px solid var(--brand-border-subtle, #e2e8f0);">
                          <div class="fw-bold mb-1" style="color: var(--brand-primary, #1b3d94);"><i class="ri ri-bill-line me-1"></i> 2. Billed vs. Unbilled Check (Monthly Cycle Safe)</div>
                          <small class="text-muted">
                            Checks <strong>finalized invoices only</strong> (<code>COALESCE(draft, 'No') = 'No'</code>).
                            Computes active days inside <code>[GREATEST(Contract Start, From Date), LEAST(Effective End, As On Date)]</code> and hides a contract <strong>only when finalized invoice line items cover 100% of those days</strong>.
                            Mid-month billing cycles (e.g., 15th to 14th) remain visible with their <strong>Billed Upto</strong> date shown.
                          </small>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="rounded p-3 h-100" style="background: var(--brand-tint, #f8fafc); border: 1px solid var(--brand-border-subtle, #e2e8f0);">
                          <div class="fw-bold mb-1" style="color: var(--brand-primary, #1b3d94);"><i class="ri ri-shield-user-line me-1"></i> 3. Company Privilege &amp; Quick Actions</div>
                          <small class="text-muted">
                            Company filter and results are strictly scoped to permitted companies in <code>$_SESSION['company_json']</code>.
                            Agreement status badges use master colors from <code>tbl_contract_status_colors</code>, with quick actions for <strong>View</strong>, <strong>Ledger</strong>, <strong>Invoices</strong> (count + print), and <strong>Print Agreement</strong>.
                          </small>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Fund Flow Statement Rules & Calculation Logic -->
              <div class="col-12">
                <div class="card border-0 shadow-sm">
                  <div class="card-header border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="background: var(--brand-tint, #f4f7ff); border-color: var(--brand-border-subtle, #cfe0ff) !important;">
                    <h6 class="mb-0 fw-bold" style="color: var(--brand-primary, #1b3d94);"><i class="ri ri-exchange-funds-line me-2"></i>Fund Flow Statement Rules &amp; Calculation Logic</h6>
                    <a href="/FundFlow?val=<?= $this->encryption->encrypt('6,6-4') ?>" class="btn btn-outline-primary btn-sm">
                      <i class="ri ri-external-link-line me-1"></i> Open Fund Flow Statement
                    </a>
                  </div>
                  <div class="card-body pt-3">
                    <div class="row g-3 mb-3">
                      <div class="col-md-3">
                        <div class="rounded p-3 h-100" style="background: var(--brand-tint, #f8fafc); border: 1px solid var(--brand-border-subtle, #e2e8f0);">
                          <div class="fw-bold mb-1" style="color: var(--brand-primary, #1b3d94);"><i class="ri ri-calendar-event-line me-1"></i> 1. Date &amp; Company Attribution</div>
                          <small class="text-muted">
                            Cheques use <code>COALESCE(cheque_date, trans_date)</code> (Cheque Date fallback to Entry Date); other methods use <code>trans_date</code>. Scoped by <code>$_SESSION['company_json']</code>.
                          </small>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="rounded p-3 h-100" style="background: var(--brand-tint, #f8fafc); border: 1px solid var(--brand-border-subtle, #e2e8f0);">
                          <div class="fw-bold mb-1" style="color: var(--brand-primary, #1b3d94);"><i class="ri ri-money-dollar-circle-line me-1"></i> 2. Inflows &amp; Receivables</div>
                          <small class="text-muted">
                            Tracks <strong>Total Billed</strong> (debits), <strong>Realized Inflow</strong> (Cash, Bank Transfer, Other, Collected Cheques), <strong>Unpaid Balance</strong>, and <strong>Expected In</strong>.
                          </small>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="rounded p-3 h-100" style="background: var(--brand-tint, #f8fafc); border: 1px solid var(--brand-border-subtle, #e2e8f0);">
                          <div class="fw-bold mb-1" style="color: var(--brand-primary, #1b3d94);"><i class="ri ri-bank-card-line me-1"></i> 3. Cheque Status Rules</div>
                          <small class="text-muted">
                            Distinguishes <strong>Pending</strong> (current range), <strong>Backdate Overdue</strong> (<code>targetDate &lt; start_date</code>), and <strong>Collected vs. Bounced</strong> cheques.
                          </small>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="rounded p-3 h-100" style="background: var(--brand-tint, #f8fafc); border: 1px solid var(--brand-border-subtle, #e2e8f0);">
                          <div class="fw-bold mb-1" style="color: var(--brand-primary, #1b3d94);"><i class="ri ri-exchange-funds-line me-1"></i> 4. Outflows &amp; Net Cash Flow</div>
                          <small class="text-muted">
                            Accounts for finalized <strong>Expense Vouchers</strong> + <strong>Approved Refunds</strong>, computing <strong>Net Cash Flow</strong> with <strong>Monthly Drill-Down</strong> per customer.
                          </small>
                        </div>
                      </div>
                    </div>

                    <div class="table-responsive">
                      <table class="table table-bordered table-sm align-middle mb-0">
                        <thead class="table-light">
                          <tr>
                            <th style="width: 28%;">Fund Flow Metric</th>
                            <th>Formula / Rule</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td><strong>Realized Inflow (Total Received)</strong></td>
                            <td><code>Cash Credit + Bank Transfer Credit + Other Payment Credits + Collected Cheques</code></td>
                          </tr>
                          <tr>
                            <td><strong>Unpaid Balance (Pending Invoices)</strong></td>
                            <td><code>Total Billed (Debit) &minus; Realized Inflow</code> <em>(pending/bounced cheques are not deducted until collected)</em></td>
                          </tr>
                          <tr>
                            <td><strong>Pending Cheques (Current Range)</strong></td>
                            <td><code>SUM(credit)</code> for <code>Cheque</code> with <code>cheque_status = 'Pending'</code> within <code>[start_date, end_date]</code></td>
                          </tr>
                          <tr>
                            <td><strong>Expected In</strong></td>
                            <td><code>Unpaid Balance + Pending Cheques (Current Range)</code></td>
                          </tr>
                          <tr>
                            <td><strong>Backdate Overdue Cheques</strong></td>
                            <td><code>SUM(credit)</code> for <code>Cheque</code> with <code>cheque_status = 'Pending'</code> and <code>COALESCE(cheque_date, trans_date) &lt; start_date</code></td>
                          </tr>
                          <tr>
                            <td><strong>Net Cash Flow</strong></td>
                            <td><code>Realized Inflow &minus; (Finalized Expense Vouchers + Approved Refunds)</code></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <?php include ROOT_PATH . '/view/templates/footer.php'; ?>
          <div class="content-backdrop fade"></div>
        </div>
      </div>
    </div>
  </div>
  <?php include ROOT_PATH . '/view/templates/scripts.php'; ?>
</body>
</html>
