<?php
session_start();

function checkLogin()
{
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        header("Location: /Logout");
        exit();
    }
}

checkLogin();

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}
include ROOT_PATH . '/view/envinclude.php';

$ffCompanies = [];
if (!empty($_SESSION['company_json'])) {
    $cData = json_decode($_SESSION['company_json'], true);
    if (is_array($cData)) {
        $ffCompanies = $cData;
    }
}
$hasMultipleCompanies = count($ffCompanies) > 1;
$defaultStartDate = date('Y-01-01');
$defaultEndDate   = date('Y-12-31');
?>
<!DOCTYPE html>
<html lang="en" class="layout-navbar-fixed layout-menu-fixed layout-wide" dir="ltr" data-skin="default" data-bs-theme="light" data-assets-path="<?= $_ENV['BASE_URL'] ?>assets/" data-template="horizontal-menu-template-no-customizer">
<head>
    <?php include ROOT_PATH . '/view/templates/head.php'; ?>
    <title>Fund Flow Report | Fastlink Car Rental</title>
    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?>assets/vendor/libs/apex-charts/apex-charts.css" />
    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?>assets/vendor/libs/sweetalert2/sweetalert2.css" />
    <style>
        .ff-kpi-card { transition: all 0.2s ease; }
        .ff-kpi-card:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(0,0,0,0.08) !important; }
        #cardOverdue { cursor: pointer; }
        .month-detail-card { display: none; }
    </style>
</head>
<body>
    <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
        <div class="layout-container">
            <?php include ROOT_PATH . '/view/templates/nav.php'; ?>
            <div class="layout-page">
                <div class="content-wrapper">
                    <?php include ROOT_PATH . '/view/templates/menu.php'; ?>
                    <div class="container-fluid flex-grow-1 container-p-y">

                        <!-- Filter Bar -->
                        <div class="card shadow-sm border-0 mb-3">
                            <div class="card-body py-3">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span class="fw-bold fs-6 d-inline-flex align-items-center" style="color: var(--brand-primary, #1b3d94);">
                                            <i class="ri-compass-3-line me-2"></i> Fund Flow Overview
                                        </span>
                                        <span id="ffCompanyBadgeSlot"></span>
                                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" id="btnFundFlowRules" title="View Fund Flow Rules">
                                            <i class="ri-information-line me-1"></i> Rules
                                        </button>
                                    </div>
                                    <div class="d-flex flex-wrap align-items-end gap-2">
                                        <div>
                                            <label class="form-label small fw-semibold mb-1 text-muted" for="companyFilter">Company</label>
                                            <select id="companyFilter" class="form-select form-select-sm" style="min-width: 185px;">
                                                <?php if ($hasMultipleCompanies): ?>
                                                    <option value="all" selected>All Companies (<?= count($ffCompanies) ?>)</option>
                                                <?php endif; ?>
                                                <?php foreach ($ffCompanies as $comp): ?>
                                                    <option value="<?= htmlspecialchars($comp['ids']) ?>"
                                                            data-bg="<?= htmlspecialchars($comp['badge_bg_color'] ?? '') ?>"
                                                            data-text="<?= htmlspecialchars($comp['badge_text_color'] ?? '') ?>"
                                                            <?= !$hasMultipleCompanies ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($comp['company_name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="form-label small fw-semibold mb-1 text-muted" for="startDate">From Date</label>
                                            <input type="date" id="startDate" class="form-control form-control-sm" value="<?= htmlspecialchars($defaultStartDate) ?>">
                                        </div>
                                        <div>
                                            <label class="form-label small fw-semibold mb-1 text-muted" for="endDate">To Date</label>
                                            <input type="date" id="endDate" class="form-control form-control-sm" value="<?= htmlspecialchars($defaultEndDate) ?>">
                                        </div>
                                        <button type="button" class="btn btn-sm btn-primary px-3" id="btnFilter" style="height: 32px;">
                                            <i class="ri-filter-3-line me-1"></i> Apply
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Row 1: Primary KPI Cards -->
                        <div class="row g-3 mb-3">
                            <!-- 1. Total Billed -->
                            <div class="col-12 col-sm-6 col-xl-3">
                                <div class="card ff-kpi-card h-100 border-start border-primary border-3 shadow-sm">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="text-muted small fw-bold">Total Billed (BHD)</span>
                                            <span class="avatar avatar-xs bg-label-primary rounded"><i class="ri-file-list-3-line"></i></span>
                                        </div>
                                        <h3 class="mb-1 text-primary fw-bold" id="lblTotalBilled">0.000</h3>
                                        <div class="small text-muted">
                                            Unpaid Balance: <strong class="text-danger" id="lblNetReceivables">0.000</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Realized Inflow -->
                            <div class="col-12 col-sm-6 col-xl-3">
                                <div class="card ff-kpi-card h-100 border-start border-success border-3 shadow-sm">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="text-muted small fw-bold">Realized Inflow (BHD)</span>
                                            <span class="avatar avatar-xs bg-label-success rounded"><i class="ri-arrow-down-circle-line"></i></span>
                                        </div>
                                        <h3 class="mb-1 text-success fw-bold" id="lblTotalReceived">0.000</h3>
                                        <div class="small text-muted">
                                            Cash + Bank + Card + Collected Cheques
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. Pending Cheques (Clickable for Cheque Management) -->
                            <div class="col-12 col-sm-6 col-xl-3">
                                <div class="card ff-kpi-card h-100 border-start border-warning border-3 shadow-sm" id="cardOverdue" title="Click to manage Pending / Overdue Cheques">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="text-muted small fw-bold">Pending Cheques (BHD)</span>
                                            <span class="avatar avatar-xs bg-label-warning rounded"><i class="ri-bank-card-line"></i></span>
                                        </div>
                                        <h3 class="mb-1 text-warning fw-bold" id="lblPendingCheques">0.000</h3>
                                        <div class="small text-muted d-flex flex-wrap gap-2">
                                            <span>Overdue: <strong class="text-danger" id="lblOverdue">0.000</strong></span>
                                            <span>Bounced: <strong class="text-secondary" id="lblBouncedCheques">0.000</strong></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 4. Net Cash Flow -->
                            <div class="col-12 col-sm-6 col-xl-3">
                                <div class="card ff-kpi-card h-100 border-start border-info border-3 shadow-sm">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="text-muted small fw-bold">Net Cash Flow (BHD)</span>
                                            <span class="avatar avatar-xs bg-label-info rounded"><i class="ri-funds-line"></i></span>
                                        </div>
                                        <h3 class="mb-1 text-info fw-bold" id="lblNetCashFlow">0.000</h3>
                                        <div class="small text-muted d-flex flex-wrap gap-2">
                                            <span>Outflow: <strong class="text-danger" id="lblTotalOutflow">0.000</strong></span>
                                            <span>Expected In: <strong class="text-primary" id="lblTotalExpected">0.000</strong></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Row 2: Channel & Outflow Breakdown Strip -->
                        <div class="row g-2 mb-3">
                            <div class="col-6 col-md-4 col-xl-2">
                                <div class="card shadow-sm border-0 h-100">
                                    <div class="card-body p-2 text-center">
                                        <div class="small text-muted fw-semibold">Cash</div>
                                        <div class="fw-bold fs-6 text-success" id="lblCashReceived">0.000</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-xl-2">
                                <div class="card shadow-sm border-0 h-100">
                                    <div class="card-body p-2 text-center">
                                        <div class="small text-muted fw-semibold">Bank Transfer</div>
                                        <div class="fw-bold fs-6 text-primary" id="lblBankReceived">0.000</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-xl-2">
                                <div class="card shadow-sm border-0 h-100">
                                    <div class="card-body p-2 text-center">
                                        <div class="small text-muted fw-semibold">Card / Benefit</div>
                                        <div class="fw-bold fs-6 text-info" id="lblCardReceived">0.000</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-xl-2">
                                <div class="card shadow-sm border-0 h-100">
                                    <div class="card-body p-2 text-center">
                                        <div class="small text-muted fw-semibold">Cheques Collected</div>
                                        <div class="fw-bold fs-6 text-dark" id="lblByCheque">0.000</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-xl-2">
                                <div class="card shadow-sm border-0 h-100">
                                    <div class="card-body p-2 text-center">
                                        <div class="small text-muted fw-semibold">Expense Vouchers</div>
                                        <div class="fw-bold fs-6 text-danger" id="lblExpenseOutflow">0.000</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-xl-2">
                                <div class="card shadow-sm border-0 h-100">
                                    <div class="card-body p-2 text-center">
                                        <div class="small text-muted fw-semibold">Approved Refunds</div>
                                        <div class="fw-bold fs-6 text-warning" id="lblRefundOutflow">0.000</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Interactive Charts -->
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-xl-8">
                                <div class="card shadow-sm border-0 h-100">
                                    <div class="card-header border-bottom py-2 d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0 fw-bold" style="color: var(--brand-primary, #1b3d94);">
                                            <i class="ri-bar-chart-grouped-line me-1"></i> Monthly Fund Flow Timeline
                                        </h6>
                                        <small class="text-muted">Click any month bar to view customer breakdown</small>
                                    </div>
                                    <div class="card-body">
                                        <div id="fundFlowChart" style="min-height: 330px;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-xl-4">
                                <div class="row g-3 h-100">
                                    <div class="col-12 col-md-6 col-xl-12">
                                        <div class="card shadow-sm border-0 h-100">
                                            <div class="card-header border-bottom py-2">
                                                <h6 class="mb-0 fw-bold" style="color: var(--brand-primary, #1b3d94);">
                                                    <i class="ri-pie-chart-2-line me-1"></i> Inflow by Payment Mode
                                                </h6>
                                            </div>
                                            <div class="card-body py-2">
                                                <div id="paymentModeChart" style="min-height: 165px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-xl-12">
                                        <div class="card shadow-sm border-0 h-100">
                                            <div class="card-header border-bottom py-2">
                                                <h6 class="mb-0 fw-bold" style="color: var(--brand-primary, #1b3d94);">
                                                    <i class="ri-scales-line me-1"></i> Inflow vs Outflow
                                                </h6>
                                            </div>
                                            <div class="card-body py-2">
                                                <div id="inflowOutflowChart" style="min-height: 165px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Monthly Customer Drill-Down -->
                        <div class="card shadow-sm border-0 month-detail-card mb-3" id="detailSection">
                            <div class="card-header border-bottom py-2 d-flex justify-content-between align-items-center" style="background: var(--brand-tint, #f4f7ff);">
                                <h6 class="mb-0 fw-bold" style="color: var(--brand-primary, #1b3d94);">
                                    <i class="ri-group-line me-1"></i> Customer Breakdown for <span id="detailMonthLabel">-</span>
                                </h6>
                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="$('#detailSection').slideUp();">Close</button>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered table-hover align-middle mb-0" id="tblDetails">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Customer</th>
                                                <th>Mobile</th>
                                                <th class="text-end">Billed (BHD)</th>
                                                <th class="text-end">Realized (BHD)</th>
                                                <th class="text-end">Unpaid Balance (BHD)</th>
                                                <th class="text-end">Pending Cheques (BHD)</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php include ROOT_PATH . '/view/templates/footer.php'; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Overdue / Pending Cheques Management Modal -->
    <div class="modal fade" id="modalOverdueDetails" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header py-2" style="background: var(--brand-nav-gradient, linear-gradient(135deg, #1b3d94 0%, #2a52be 100%)); color: #fff;">
                    <h6 class="modal-title mb-0 fw-bold text-white">
                        <i class="ri-bank-card-line me-1"></i> Pending &amp; Backdate Overdue Cheques
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Customer</th>
                                    <th>Cheque Date</th>
                                    <th>Ref No</th>
                                    <th>Banks (From → To)</th>
                                    <th class="text-end">Amount (BHD)</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="overdueChequeList">
                                <tr><td colspan="7" class="text-center text-muted py-3">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fund Flow Rules Modal -->
    <div class="modal fade" id="modalFundFlowRules" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header py-2" style="background: var(--brand-nav-gradient, linear-gradient(135deg, #1b3d94 0%, #2a52be 100%)); color: #fff;">
                    <h6 class="modal-title mb-0 fw-bold text-white">
                        <i class="ri-scales-3-line me-1"></i> Fund Flow Statement — Rules &amp; Calculation Logic
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100 bg-lighter">
                                <h6 class="fw-bold text-primary mb-1"><i class="ri-calendar-event-line me-1"></i> 1. Date &amp; Company Attribution</h6>
                                <p class="small text-muted mb-0">
                                    For <strong>Cheque</strong> entries, the effective date uses <code>Cheque Date</code> (falling back to <code>Entry Date</code>); all other entries use <code>Entry Date</code>.
                                    Results are strictly scoped to companies permitted in <code>$_SESSION['company_json']</code>.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100 bg-lighter">
                                <h6 class="fw-bold text-info mb-1"><i class="ri-money-dollar-circle-line me-1"></i> 2. Inflows &amp; Receivables</h6>
                                <p class="small text-muted mb-0">
                                    <strong>Total Billed:</strong> Sum of debit entries in range.<br>
                                    <strong>Realized Inflow:</strong> Cash + Bank Transfer + Card / Benefit + Collected Cheques + Other.<br>
                                    <strong>Unpaid Balance:</strong> <code>Total Billed &minus; Realized Inflow</code>.<br>
                                    <strong>Expected In:</strong> <code>Unpaid Balance + Pending Cheques</code>.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100 bg-lighter">
                                <h6 class="fw-bold text-warning mb-1"><i class="ri-bank-card-line me-1"></i> 3. Cheque Status Rules</h6>
                                <p class="small text-muted mb-0">
                                    <strong>Pending:</strong> Uncollected cheques within <code>[start_date, end_date]</code>.<br>
                                    <strong>Backdate Overdue:</strong> Pending cheques dated before <code>start_date</code>.<br>
                                    <strong>Collected vs. Bounced:</strong> Only <code>Collected</code> cheques count toward Realized Inflow; <code>Bounced</code> cheques are excluded.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100 bg-lighter">
                                <h6 class="fw-bold text-success mb-1"><i class="ri-exchange-funds-line me-1"></i> 4. Outflows &amp; Net Cash Flow</h6>
                                <p class="small text-muted mb-0">
                                    <strong>Outflows</strong> combine finalized <strong>Expense Vouchers</strong> and <strong>Approved Refunds</strong>.<br>
                                    <strong>Net Cash Flow:</strong> <code>Realized Inflow &minus; Total Outflow</code>.<br>
                                    Click any month bar in the timeline for the <strong>Monthly Drill-Down</strong> per customer.
                                </p>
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

    <?php include ROOT_PATH . '/view/templates/scripts.php'; ?>
    <script src="<?= $_ENV['BASE_URL'] ?>assets/vendor/libs/apex-charts/apexcharts.js"></script>
    <script src="<?= $_ENV['BASE_URL'] ?>assets/vendor/libs/sweetalert2/sweetalert2.js"></script>

    <script>
    let timelineChart = null;
    let modeChart = null;
    let ioChart = null;
    let timelineRows = [];

    function escFF(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;')
            .replace(/>/g, '&gt;').replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function syncFFCompanyBadge() {
        const $opt = $('#companyFilter option:selected');
        const val = $('#companyFilter').val();
        const name = $opt.text().trim();
        const bg = $opt.data('bg');
        const fg = $opt.data('text');
        const $slot = $('#ffCompanyBadgeSlot');
        if (val && val !== 'all' && name) {
            const style = (bg ? `background-color:${escFF(bg)};` : '') + (fg ? `color:${escFF(fg)};` : '');
            const cls = style ? '' : 'bg-label-primary';
            $slot.html(`<span class="badge ${cls}" style="${style}">${escFF(name)}</span>`);
        } else {
            $slot.empty();
        }
    }

    function loadReport() {
        const params = {
            action: 'GetMonthlySummary',
            company_id: $('#companyFilter').val() || 'all',
            start_date: $('#startDate').val(),
            end_date: $('#endDate').val()
        };

        $.get('/FundFlowController', params, function(res) {
            if (!res || !res.status) return;
            const t = res.totals || {};
            timelineRows = Array.isArray(res.data) ? res.data : [];

            $('#lblTotalBilled').text(Number(t.total_billed || 0).toFixed(3));
            $('#lblNetReceivables').text(Number(t.unpaid_balance || 0).toFixed(3));
            $('#lblTotalReceived').text(Number(t.realized_inflow || 0).toFixed(3));
            $('#lblPendingCheques').text(Number(t.pending_cheques || 0).toFixed(3));
            $('#lblOverdue').text(Number(t.backdate_overdue || 0).toFixed(3));
            $('#lblBouncedCheques').text(Number(t.bounced_cheques || 0).toFixed(3));
            $('#lblNetCashFlow').text(Number(t.net_cash_flow || 0).toFixed(3));
            $('#lblTotalOutflow').text(Number(t.total_outflow || 0).toFixed(3));
            $('#lblTotalExpected').text(Number(t.expected_in || 0).toFixed(3));

            $('#lblCashReceived').text(Number(t.cash_credit || 0).toFixed(3));
            $('#lblBankReceived').text(Number(t.bank_transfer_credit || 0).toFixed(3));
            $('#lblCardReceived').text(Number(t.card_benefit_credit || 0).toFixed(3));
            $('#lblByCheque').text(Number(t.collected_cheques || 0).toFixed(3));
            $('#lblExpenseOutflow').text(Number(t.expense_outflow || 0).toFixed(3));
            $('#lblRefundOutflow').text(Number(t.refund_outflow || 0).toFixed(3));

            renderTimelineChart(timelineRows);
            renderModeChart(t);
            renderIOChart(t);
        }, 'json');
    }

    function renderTimelineChart(rows) {
        const categories = rows.map(r => r.month_name);
        const options = {
            series: [
                { name: 'Total Billed', data: rows.map(r => Number(r.total_billed || 0).toFixed(3)) },
                { name: 'Realized Inflow', data: rows.map(r => Number(r.realized_inflow || 0).toFixed(3)) },
                { name: 'Pending Cheques', data: rows.map(r => Number(r.pending_cheques || 0).toFixed(3)) },
                { name: 'Total Outflow', data: rows.map(r => Number(r.total_outflow || 0).toFixed(3)) }
            ],
            chart: {
                type: 'bar',
                height: 330,
                toolbar: { show: false },
                events: {
                    dataPointSelection: function(event, chartContext, config) {
                        const row = timelineRows[config.dataPointIndex];
                        if (row && row.month_key) {
                            loadMonthDetails(row.month_key, row.month_name);
                        }
                    }
                }
            },
            colors: ['#1b3d94', '#28c76f', '#ff9f43', '#ea5455'],
            plotOptions: { bar: { horizontal: false, columnWidth: '58%', borderRadius: 3 } },
            dataLabels: { enabled: false },
            xaxis: { categories: categories },
            yaxis: { labels: { formatter: val => Number(val).toFixed(3) } },
            tooltip: { y: { formatter: val => Number(val).toFixed(3) + ' BHD' } },
            legend: { position: 'top' }
        };
        if (timelineChart) timelineChart.destroy();
        timelineChart = new ApexCharts(document.querySelector('#fundFlowChart'), options);
        timelineChart.render();
    }

    function renderModeChart(t) {
        const vals = [
            Number(t.cash_credit || 0),
            Number(t.bank_transfer_credit || 0),
            Number(t.card_benefit_credit || 0),
            Number(t.collected_cheques || 0),
            Number(t.other_payment_credit || 0)
        ];
        const options = {
            series: vals,
            labels: ['Cash', 'Bank Transfer', 'Card / Benefit', 'Collected Cheques', 'Other'],
            chart: { type: 'donut', height: 170 },
            colors: ['#28c76f', '#1b3d94', '#00cfe8', '#ff9f43', '#82868b'],
            legend: { position: 'right', fontSize: '11px' },
            dataLabels: { enabled: false },
            tooltip: { y: { formatter: val => Number(val).toFixed(3) + ' BHD' } }
        };
        if (modeChart) modeChart.destroy();
        modeChart = new ApexCharts(document.querySelector('#paymentModeChart'), options);
        modeChart.render();
    }

    function renderIOChart(t) {
        const options = {
            series: [{
                name: 'Amount (BHD)',
                data: [
                    Number(t.realized_inflow || 0).toFixed(3),
                    Number(t.total_outflow || 0).toFixed(3),
                    Number(t.net_cash_flow || 0).toFixed(3)
                ]
            }],
            chart: { type: 'bar', height: 170, toolbar: { show: false } },
            colors: ['#28c76f', '#ea5455', '#00cfe8'],
            plotOptions: { bar: { distributed: true, columnWidth: '45%', borderRadius: 4 } },
            dataLabels: { enabled: false },
            legend: { show: false },
            xaxis: { categories: ['Realized Inflow', 'Total Outflow', 'Net Cash Flow'] },
            yaxis: { labels: { formatter: val => Number(val).toFixed(0) } },
            tooltip: { y: { formatter: val => Number(val).toFixed(3) + ' BHD' } }
        };
        if (ioChart) ioChart.destroy();
        ioChart = new ApexCharts(document.querySelector('#inflowOutflowChart'), options);
        ioChart.render();
    }

    function loadMonthDetails(monthKey, monthName) {
        $('#detailMonthLabel').text(monthName || monthKey);
        $('#tblDetails tbody').html('<tr><td colspan="6" class="text-center text-muted py-3">Loading...</td></tr>');
        $('#detailSection').slideDown();

        $.get('/FundFlowController', {
            action: 'GetMonthlyDetails',
            month: monthKey,
            company_id: $('#companyFilter').val() || 'all'
        }, function(res) {
            const rows = (res && Array.isArray(res.data)) ? res.data : [];
            if (!rows.length) {
                $('#tblDetails tbody').html('<tr><td colspan="6" class="text-center text-muted py-3">No customer ledger entries for this month.</td></tr>');
                return;
            }
            let html = '';
            rows.forEach(r => {
                html += `
                    <tr>
                        <td class="fw-semibold">${escFF(r.customer_name)}</td>
                        <td>${escFF(r.customer_mobile || '-')}</td>
                        <td class="text-end">${Number(r.billed || 0).toFixed(3)}</td>
                        <td class="text-end text-success">${Number(r.realized || 0).toFixed(3)}</td>
                        <td class="text-end text-danger fw-bold">${Number(r.balance || 0).toFixed(3)}</td>
                        <td class="text-end text-warning fw-semibold">${Number(r.pending_cheque_amount || 0).toFixed(3)}</td>
                    </tr>
                `;
            });
            $('#tblDetails tbody').html(html);
        }, 'json');
    }

    function loadOverdueChequesModal() {
        $('#overdueChequeList').html('<tr><td colspan="7" class="text-center text-muted py-3">Loading cheques...</td></tr>');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalOverdueDetails')).show();

        $.get('/FundFlowController', {
            action: 'GetOverdueDetails',
            company_id: $('#companyFilter').val() || 'all',
            start_date: $('#startDate').val(),
            end_date: $('#endDate').val()
        }, function(res) {
            const rows = (res && Array.isArray(res.data)) ? res.data : [];
            if (!rows.length) {
                $('#overdueChequeList').html('<tr><td colspan="7" class="text-center text-muted py-3">No pending or overdue cheques found.</td></tr>');
                return;
            }
            let html = '';
            rows.forEach(r => {
                const ovBadge = Number(r.is_backdate_overdue) === 1
                    ? '<span class="badge bg-label-danger">Backdate Overdue</span>'
                    : '<span class="badge bg-label-warning">Pending</span>';
                const banks = [r.from_bank, r.to_bank].filter(Boolean).join(' → ') || '-';
                html += `
                    <tr>
                        <td>
                            <div class="fw-semibold">${escFF(r.customer_name)}</div>
                            <small class="text-muted">${escFF(r.customer_mobile || '')}</small>
                        </td>
                        <td class="text-nowrap">${escFF(r.cheque_date || '-')}</td>
                        <td>${escFF(r.ref_no || '-')}</td>
                        <td class="small">${escFF(banks)}</td>
                        <td class="text-end fw-bold">${Number(r.amount || 0).toFixed(3)}</td>
                        <td class="text-center">${ovBadge}</td>
                        <td class="text-center text-nowrap">
                            <div class="btn-group btn-group-xs">
                                <button type="button" class="btn btn-outline-success btn-cheque-action" data-id="${r.ids}" data-action="Collect" title="Mark Collected">Collect</button>
                                <button type="button" class="btn btn-outline-danger btn-cheque-action" data-id="${r.ids}" data-action="Bounce" title="Mark Bounced">Bounce</button>
                                <button type="button" class="btn btn-outline-secondary btn-cheque-action" data-id="${r.ids}" data-action="Revoke" title="Keep Pending">Revoke</button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            $('#overdueChequeList').html(html);
        }, 'json');
    }

    $(document).on('click', '#cardOverdue', function() {
        loadOverdueChequesModal();
    });

    $(document).on('click', '.btn-cheque-action', function() {
        const id = $(this).data('id');
        const statusAction = $(this).data('action');
        $.post('/FundFlowController', {
            action: 'UpdateChequeStatus',
            id: id,
            status_action: statusAction
        }, function(res) {
            if (res && res.status) {
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.message, showConfirmButton: false, timer: 2000 });
                loadOverdueChequesModal();
                loadReport();
            } else {
                Swal.fire('Error', (res && res.message) ? res.message : 'Update failed.', 'error');
            }
        }, 'json');
    });

    $(document).on('click', '#btnFundFlowRules', function() {
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalFundFlowRules')).show();
    });

    $(document).ready(function() {
        syncFFCompanyBadge();
        $('#companyFilter').on('change', function() {
            syncFFCompanyBadge();
            loadReport();
        });
        $('#btnFilter').on('click', loadReport);
        loadReport();
    });
    </script>
</body>
</html>
