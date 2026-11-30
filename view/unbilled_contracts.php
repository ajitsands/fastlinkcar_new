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
?>
<?php
include ROOT_PATH . '/view/envinclude.php';
$unbilledCompanies = [];
if (!empty($_SESSION['company_json'])) {
    $cData = json_decode($_SESSION['company_json'], true);
    if (is_array($cData)) {
        $unbilledCompanies = $cData;
    }
}
$hasMultipleCompanies = count($unbilledCompanies) > 1;
$defaultFromDate = date('Y-m-01');
$defaultToDate   = date('Y-m-d');
?>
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
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    
    <?php include ROOT_PATH . '/view/templates/title.php'; ?>
    <?php include ROOT_PATH . '/view/templates/head.php'; ?>

    <!-- Vendors CSS -->

    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?>assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- endbuild -->

    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?>assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css" />
    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?>assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css" />
    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?>assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css" />
    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?>assets/vendor/libs/select2/select2.css" />
 <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">

    <link rel="stylesheet" href="../assets/sands/sands_popup.css" />
    <link rel="stylesheet" href="alertmessage/css/sands_alert_style.css">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/vendor/libs/fullcalendar/fullcalendar.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/notyf/notyf.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/quill/typography.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/quill/katex.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/quill/editor.css" />
    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="<?= $_ENV['BASE_URL'] ?>assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Config: Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file. -->

    <script src="<?= $_ENV['BASE_URL'] ?>assets/js/config.js"></script>
    <style>
        
        .spin {
    animation: spin 1s linear infinite;
}
@keyframes spin {
    100% { transform: rotate(360deg); }
}
.custom-modal-header {
    background: linear-gradient(135deg, #1b3d94, #153075);
    color: white !important; 
    border-bottom: none;
}

.custom-modal-header .modal-title {
    color: #fff;
}

.custom-modal-header .btn-close {
    filter: invert(1); /* makes the close (X) icon white */
    opacity: 1;
}
.select2-container {
    width: 100% !important;
}

.select2-container .select2-selection--single {
    height: 38px !important;
    display: flex !important;
    align-items: center !important;
    border: 1px solid #ced4da;
}

.select2-container .select2-selection__rendered {
    line-height: 38px !important;
    padding-left: 12px !important;
}

.select2-container .select2-selection__arrow {
    height: 38px !important;
}

.select2-dropdown {
    z-index: 99999 !important;
}
#vehicleTable thead th {
    background-color: var(--brand-tint, #f4f7ff) !important;
    color: var(--brand-primary, #1b3d94) !important;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    border-bottom: 1px solid var(--brand-border-subtle, #cfe0ff) !important;
}
    </style>
  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
      <div class="layout-container">
        <!-- Navbar -->
            <?php include ROOT_PATH . '/view/templates/nav.php'; ?>
        <!-- / Navbar -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Menu -->
                <?php include ROOT_PATH . '/view/templates/menu.php'; ?>
           <!-- / Menu -->

            <!-- Content -->
            <div class="container-fluid flex-grow-1 container-p-y">
             
              <!-- Unbilled Contracts Table -->
              <div class="card shadow-sm border-0">
                <div class="card-header border-bottom py-3">
                  <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <h6 class="card-title mb-0 fw-bold d-inline-flex align-items-center" style="color: var(--brand-primary, #1b3d94);">
                      <i class="ri-file-unknow-line me-1"></i> Unbilled Contracts
                    </h6>
                    <button type="button" class="btn btn-xs btn-outline-primary rounded-pill px-2" id="btnUnbilledRules" title="View Unbilled Contracts Rules">
                      <i class="ri-information-line me-1"></i> Rules
                    </button>
                    <span class="badge" id="unbilledCompanyBadge" style="display:none;"></span>
                  </div>

                  <div class="row align-items-center g-2">
                    <div class="col-12 col-md-2">
                      <div class="form-floating form-floating-outline">
                        <select id="filter_company" class="form-select form-select-sm">
                          <?php if ($hasMultipleCompanies): ?>
                            <option value="all" selected>All Companies</option>
                          <?php endif; ?>
                          <?php foreach ($unbilledCompanies as $comp): ?>
                            <option value="<?= htmlspecialchars($comp['ids']) ?>"
                                    data-bg="<?= htmlspecialchars($comp['badge_bg_color'] ?? '') ?>"
                                    data-text="<?= htmlspecialchars($comp['badge_text_color'] ?? '') ?>"
                                    <?= !$hasMultipleCompanies ? 'selected' : '' ?>>
                              <?= htmlspecialchars($comp['company_name']) ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                        <label for="filter_company">Company</label>
                      </div>
                    </div>

                    <div class="col-12 col-md-2">
                      <div class="form-floating form-floating-outline">
                        <select id="filter_period_preset" class="form-select form-select-sm">
                          <option value="as_on_today" selected>As On Today</option>
                          <option value="full_month">Full Current Month</option>
                          <option value="last_month">Last Month</option>
                          <option value="ytd">Year-to-Date</option>
                          <option value="custom">Custom Range</option>
                        </select>
                        <label for="filter_period_preset">Period Preset</label>
                      </div>
                    </div>

                    <div class="col-6 col-md-2">
                      <div class="form-floating form-floating-outline">
                        <input type="date" id="filter_from_date" class="form-control form-control-sm" value="<?= htmlspecialchars($defaultFromDate) ?>">
                        <label for="filter_from_date">From Date</label>
                      </div>
                    </div>

                    <div class="col-6 col-md-2">
                      <div class="form-floating form-floating-outline">
                        <input type="date" id="filter_to_date" class="form-control form-control-sm" value="<?= htmlspecialchars($defaultToDate) ?>">
                        <label for="filter_to_date">As On Date (To)</label>
                      </div>
                    </div>

                    <div class="col-12 col-md-2">
                      <div class="form-floating form-floating-outline">
                        <select class="form-select form-select-sm" id="sel_contract_status">
                          <option value="All" selected>All</option>
                          <option value="Rentout">Rentout &amp; Extended</option>
                          <option value="Closed">Closed</option>
                        </select>
                        <label for="sel_contract_status">Contract Status</label>
                      </div>
                    </div>

                    <div class="col-12 col-md-2">
                      <button class="btn btn-primary btn-sm w-100 rounded-pill" id="btnSearch" style="height: 38px;">
                        <i class="ri ri-search-line me-1"></i> Search
                      </button>
                    </div>
                  </div>
                </div>
                <div class="card-datatable table-responsive">
                  <table class="datatables-products table table-hover align-middle" id="vehicleTable">
                    <thead>
                      <tr>
                        <th class="text-center" style="width: 45px;">#</th>
                        <th>Agreement No</th>
                        <th>Customer</th>
                        <th>Vehicle</th>
                        <th class="text-center" style="width: 175px;">Actions</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              </div>
              <?php include('templates/VehicleStatus/vehicle_filepreview_modal.php'); ?>
              <?php include('templates/VehicleContractList/quick_view_contract_modal.php'); ?>
              <?php include('templates/VehicleContractList/contract_ledger_return_style_modal.php'); ?>

              <!-- Generated Invoices Modal -->
              <div class="modal fade" id="modalAgreementInvoices" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                  <div class="modal-content">
                    <div class="modal-header custom-modal-header py-2">
                      <h6 class="modal-title mb-0 fw-bold">
                        <i class="ri-file-list-3-line me-1"></i> Generated Invoices — <span id="invModalAgrNo">-</span>
                      </h6>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-3">
                      <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover align-middle mb-0" style="width:100%; table-layout: fixed;">
                          <thead class="table-light">
                            <tr>
                              <th style="width: 19%;">Invoice No</th>
                              <th style="width: 12%;">Date</th>
                              <th style="width: 26%;">Billed Period</th>
                              <th class="text-end" style="width: 12%;">Subtotal</th>
                              <th class="text-end" style="width: 10%;">VAT</th>
                              <th class="text-end" style="width: 13%;">Total (BHD)</th>
                              <th class="text-center" style="width: 8%;">Print</th>
                            </tr>
                          </thead>
                          <tbody id="contractInvoicesTbody">
                            <tr><td colspan="7" class="text-center text-muted py-3">Loading...</td></tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Unbilled Rules Modal -->
              <div class="modal fade" id="modalUnbilledRules" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                  <div class="modal-content">
                    <div class="modal-header custom-modal-header py-2">
                      <h6 class="modal-title mb-0 fw-bold">
                        <i class="ri-scales-3-line me-1"></i> Unbilled Contracts — Calculation &amp; Business Rules
                      </h6>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-3">
                      <div class="row g-3">
                        <div class="col-12">
                          <div class="border rounded p-3 bg-lighter">
                            <h6 class="fw-bold text-primary mb-1"><i class="ri-calendar-check-line me-1"></i> 1. As On Date &amp; Eligible Contracts</h6>
                            <p class="small text-muted mb-0">
                              Evaluates contracts whose base rental period or extensions (<code>tbl_vehicle_contract_extensions</code>) overlap the selected <strong>[From Date, As On Date]</strong> window.
                              For <strong>Returned</strong> or <strong>Closed</strong> contracts, the recorded <code>return_date</code> is used as the effective end date so early-returned contracts are not flagged in later periods.
                              <strong>Cancelled</strong> contracts are always excluded.
                            </p>
                          </div>
                        </div>
                        <div class="col-12">
                          <div class="border rounded p-3 bg-lighter">
                            <h6 class="fw-bold text-info mb-1"><i class="ri-bill-line me-1"></i> 2. Billed vs. Unbilled Check (Monthly Billing Cycle Safe)</h6>
                            <p class="small text-muted mb-0">
                              Only <strong>finalized invoices</strong> (<code>COALESCE(draft, 'No') = 'No'</code>) are counted.
                              Active days are computed inside <code>[GREATEST(Contract Start, From Date), LEAST(Effective End, As On Date)]</code>.
                              A contract is hidden <strong>only when finalized invoice line items cover 100% of those active days</strong>.
                              Mid-month billing cycles (e.g., 15th to 14th) remain visible with their <strong>Billed Upto</strong> date shown for any uncovered days.
                            </p>
                          </div>
                        </div>
                        <div class="col-12">
                          <div class="border rounded p-3 bg-lighter">
                            <h6 class="fw-bold text-success mb-1"><i class="ri-shield-user-line me-1"></i> 3. Company Privilege &amp; Quick Actions</h6>
                            <p class="small text-muted mb-0">
                              Results are strictly scoped to the user's permitted companies from <code>$_SESSION['company_json']</code>.
                              Each row provides quick access to <strong>View</strong> (Full Contract Details), <strong>Ledger</strong> (Contract Ledger &amp; Receipts), <strong>Invoices</strong> (all finalized invoices for the agreement with direct Print), and <strong>Print Agreement</strong>.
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
                   <!-- slider modal -->
 
  <!--/ slider modal -->
             
            </div>
            <!--/ Content -->

           
            <!-- Footer -->
                <?php include ROOT_PATH . '/view/templates/footer.php'; ?>
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
          </div>
          <!--/ Content wrapper -->
        </div>

        <!--/ Layout container -->
      </div>
    </div>

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>

    <!-- Drag Target Area To SlideIn Menu On Small Screens -->
    <div class="drag-target"></div>

    <!--/ Layout wrapper -->

    <!-- Core JS -->

    <!-- build:js assets/vendor/js/theme.js  -->
    <?php include ROOT_PATH . '/view/templates/scripts.php'; ?>

    <!-- endbuild -->

    <!-- Vendors JS -->
    
 <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="../assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
    <script src="../assets/vendor/libs/select2/select2.js"></script>
    <script src="../assets/js/forms-selects.js"></script>
    <script src="../assets/sands/settings.js"></script>
    <script src="../assets/sands/sands_popup.js"></script>
    <script src="../alertmessage/js/sandsalert.js"></script>
     <script src="../httpdocs/user_js/vehicle_info.js"></script>
     <script src="<?= $_ENV['BASE_URL'] ?>httpdocs/user_js/car_survey_widget.js?v=<?= time() ?>"></script>
     <script src="<?= $_ENV['BASE_URL'] ?>httpdocs/user_js/contract_ledger_return_style.js?v=<?= time() ?>"></script>
     <script src="../assets/vendor/libs/fullcalendar/fullcalendar.js"></script>
     <script src="../assets/vendor/libs/notyf/notyf.js"></script>
    <script src="../assets/vendor/libs/quill/katex.js"></script>
    <script src="../assets/vendor/libs/highlight/highlight.js"></script>
    <script src="../assets/vendor/libs/quill/quill.js"></script>
    <script src="../assets/vendor/libs/moment/moment.js"></script>
    <script>
         const fullToolbar = [
                [
                  {
                    font: []
                  },
                  {
                    size: []
                  }
                ],
                ['bold', 'italic', 'underline', 'strike'],
                [
                  {
                    color: []
                  },
                  {
                    background: []
                  }
                ],
                [
                  {
                    script: 'super'
                  },
                  {
                    script: 'sub'
                  }
                ],
                [
                  {
                    header: '1'
                  },
                  {
                    header: '2'
                  },
                  'blockquote',
                  'code-block'
                ],
                [
                  {
                    list: 'ordered'
                  },
                  {
                    indent: '-1'
                  },
                  {
                    indent: '+1'
                  }
                ],
                [{ direction: 'rtl' }, { align: [] }],
                ['link', 'image', 'video', 'formula'],
                ['clean']
              ];
             const fullEditorOnBody = new Quill('#full-editor-onbody', {
                bounds: '#full-editor-onbody',
                placeholder: 'Terms & Condition',
                modules: {
                  syntax: true,
                  toolbar: fullToolbar
                },
                theme: 'snow'
              });
             
    </script>
<script>
$(document).ready(function() {

  $('#vehicleModelAvail').select2({
    dropdownParent: $('#dropdownContaineravail'),
    width: '100%',
     allowClear: true
}); 


   
    
    function escUnb(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;')
            .replace(/>/g, '&gt;').replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function syncUnbilledCompanyBadge() {
        const $opt = $('#filter_company option:selected');
        const val = $('#filter_company').val();
        const name = $opt.text().trim();
        const bg = $opt.data('bg');
        const fg = $opt.data('text');
        const $badge = $('#unbilledCompanyBadge');
        if (val && val !== 'all' && name) {
            $badge.text(name).removeAttr('style').removeClass('bg-label-primary');
            if (bg || fg) {
                if (bg) $badge.css('background-color', bg);
                if (fg) $badge.css('color', fg);
            } else {
                $badge.addClass('bg-label-primary');
            }
            $badge.show();
        } else {
            $badge.hide();
        }
    }

    syncUnbilledCompanyBadge();
    $('#filter_company').on('change', function() {
        syncUnbilledCompanyBadge();
    });

    function fmtYmdLocal(d) {
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${yyyy}-${mm}-${dd}`;
    }

    $(document).on('change', '#filter_period_preset', function() {
        const preset = $(this).val();
        if (preset === 'custom') {
            $('#filter_from_date').focus();
            return;
        }
        const now = new Date();
        let fDate = now;
        let tDate = now;
        if (preset === 'as_on_today') {
            fDate = new Date(now.getFullYear(), now.getMonth(), 1);
            tDate = now;
        } else if (preset === 'full_month') {
            fDate = new Date(now.getFullYear(), now.getMonth(), 1);
            tDate = new Date(now.getFullYear(), now.getMonth() + 1, 0);
        } else if (preset === 'last_month') {
            fDate = new Date(now.getFullYear(), now.getMonth() - 1, 1);
            tDate = new Date(now.getFullYear(), now.getMonth(), 0);
        } else if (preset === 'ytd') {
            fDate = new Date(now.getFullYear(), 0, 1);
            tDate = now;
        }
        $('#filter_from_date').val(fmtYmdLocal(fDate));
        $('#filter_to_date').val(fmtYmdLocal(tDate));
        table.ajax.reload();
    });

    $('#filter_from_date, #filter_to_date').on('change', function() {
        $('#filter_period_preset').val('custom');
    });

    // ✅ Initialize DataTable
    var table = $('#vehicleTable').DataTable({
        pageLength: 100,
        processing: true,
        ajax: {
            url: '/LoadVehicleByUserSellection',
            type: 'POST',
            contentType: 'application/json',
            data: function (d) {
                return JSON.stringify({
                    action: 'unbilled_invocies',
                    filter_start_date: $('#filter_from_date').val(),
                    filter_end_date: $('#filter_to_date').val(),
                    company_id: $('#filter_company').val() || 'all',
                    contract_status: $('#sel_contract_status').val() || 'All'
                });
            },
            dataSrc: 'data',
            error: function (xhr) {
                console.log(xhr.responseText);
            }
        },

        columns: [
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                data: 'agreement_no',
                render: function (data, type, row) {
                    const stStyle = row.status_badge_style ? `style="${row.status_badge_style}"` : '';
                    const stBadge = `<span class="badge status-cell" ${stStyle}>${escUnb(row.agreement_status || row.source_type || '-')}</span>`;

                    let compBadge = '';
                    if (row.company_name) {
                        const cBg = row.badge_bg_color ? `background-color:${escUnb(row.badge_bg_color)};` : '';
                        const cFg = row.badge_text_color ? `color:${escUnb(row.badge_text_color)};` : '';
                        const cStyle = (cBg || cFg) ? `style="${cBg}${cFg}"` : '';
                        const cCls = (cBg || cFg) ? '' : 'bg-label-primary';
                        compBadge = `<span class="badge ${cCls}" ${cStyle}>${escUnb(row.company_name)}</span>`;
                    }

                    const periodStr = `Contract: ${escUnb(row.contract_start || '-')} → ${escUnb(row.effective_end || '-')}`;
                    const billedLine = row.billed_upto
                        ? `<div class="small text-info fw-semibold">Billed upto: ${escUnb(row.billed_upto)} <span class="text-muted">(${row.unbilled_days ?? 0}/${row.active_days ?? 0}d unbilled)</span></div>`
                        : `<div class="small text-danger fw-semibold">Not Billed Yet</div>`;

                    return `
                        <div class="view_contract fw-bold small" style="cursor:pointer; color: var(--brand-primary, #1b3d94);" data-contract="${escUnb(data)}">
                            ${escUnb(data)}
                        </div>
                        <div class="mt-1 d-flex flex-wrap align-items-center gap-1">
                            ${stBadge}${compBadge}
                        </div>
                        <div class="small text-muted mt-1">${periodStr}</div>
                        ${billedLine}
                    `;
                }
            },
            {
                data: 'customer_name',
                render: function (data, type, row) {
                    const codePart = row.customer_code ? `Code: ${escUnb(row.customer_code)}` : '';
                    const cprPart = row.customer_cpr_cr ? `CPR: ${escUnb(row.customer_cpr_cr)}` : '';
                    const line2 = [codePart, cprPart].filter(Boolean).join(' &nbsp;|&nbsp; ');
                    const phoneLine = row.customer_phone
                        ? `<div class="small text-muted"><i class="ri-phone-line me-1"></i>${escUnb(row.customer_phone)}</div>`
                        : '';
                    return `
                        <div class="fw-bold small">${escUnb(data || '-')}</div>
                        ${line2 ? `<div class="small text-muted">${line2}</div>` : ''}
                        ${phoneLine}
                    `;
                }
            },
            {
                data: 'vehicle_no',
                render: function (data, type, row) {
                    const plateBadge = row.vehicle_no
                        ? `<span class="badge me-1" style="background-color: var(--brand-tint, #f4f7ff); color: var(--brand-primary, #1b3d94); border: 1px solid var(--brand-border-subtle, #cfe0ff);">${escUnb(row.vehicle_no)}</span>`
                        : '';
                    const modelStr = row.model_name ? `<span class="fw-bold small">${escUnb(row.model_name)}</span>` : '';
                    const line2 = [
                        row.category_name ? `Cat: ${escUnb(row.category_name)}` : '',
                        row.vehicle_year ? `Yr: ${escUnb(row.vehicle_year)}` : '',
                        row.vehicle_color ? `Clr: ${escUnb(row.vehicle_color)}` : ''
                    ].filter(Boolean).join(' &nbsp;|&nbsp; ');
                    const chassisLine = `<div class="small text-muted">Chassis: ${escUnb(row.chassis_number || '-')}</div>`;
                    return `
                        <div>${plateBadge}${modelStr}</div>
                        ${line2 ? `<div class="small text-muted mt-1">${line2}</div>` : ''}
                        ${chassisLine}
                    `;
                }
            },
            {
                data: 'ids',
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function (data, type, row) {
                    const invCnt = parseInt(row.invoice_count || 0, 10);
                    const invBadge = invCnt > 0 ? `<span class="badge bg-info text-white ms-1">${invCnt}</span>` : '';
                    return `
                        <div class="d-flex flex-column align-items-center gap-1">
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-primary qv-trigger"
                                        data-id="${row.ids}"
                                        title="View Full Contract Details">
                                    <i class="ri-eye-line me-1"></i> View
                                </button>
                                <button type="button" class="btn btn-outline-warning btn-contract-ledger"
                                        data-id="${row.ids}"
                                        title="Contract Ledger &amp; Receipts">
                                    <i class="ri-book-2-line me-1"></i> Ledger
                                </button>
                            </div>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-info btn_contract_invoices"
                                        data-contract="${escUnb(row.agreement_no)}"
                                        title="View Generated Invoices">
                                    <i class="ri-file-list-3-line me-1"></i> Invoices${invBadge}
                                </button>
                                <button type="button" class="btn btn-outline-dark ac-print-btn"
                                        data-contract="${escUnb(row.agreement_no)}"
                                        title="Print Agreement">
                                    <i class="ri-printer-line me-1"></i> Print
                                </button>
                            </div>
                        </div>
                    `;
                }
            }
        ]
    });

    // ✅ Search Button Click
    $('#btnSearch').on('click', function () {
        let btn = $(this);
        btn.prop('disabled', true).html('<i class="ri ri-loader-4-line spin"></i>');
        table.ajax.reload(function () {
            btn.prop('disabled', false).html('<i class="ri-search-line me-1"></i> Search');
        });
    });

    // Rules Modal
    $(document).on('click', '#btnUnbilledRules', function () {
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalUnbilledRules')).show();
    });

    // Generated Invoices Modal
    $(document).on('click', '.btn_contract_invoices', function () {
        const agrNo = $(this).data('contract');
        $('#invModalAgrNo').text(agrNo || '-');
        $('#contractInvoicesTbody').html('<tr><td colspan="7" class="text-center text-muted py-3">Loading invoices...</td></tr>');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalAgreementInvoices')).show();

        $.ajax({
            url: '/LoadVehicleByUserSellection',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                action: 'get_contract_invoices',
                agreement_no: agrNo
            }),
            success: function (res) {
                const d = (typeof res === 'string') ? JSON.parse(res) : res;
                const rows = (d && Array.isArray(d.data)) ? d.data : [];
                if (!rows.length) {
                    $('#contractInvoicesTbody').html('<tr><td colspan="7" class="text-center text-muted py-3">No finalized invoices found for this agreement.</td></tr>');
                    return;
                }
                let html = '';
                rows.forEach(function (inv) {
                    html += `
                        <tr>
                            <td class="fw-bold text-primary text-truncate">${escUnb(inv.invoice_no)}</td>
                            <td class="text-nowrap small">${escUnb(inv.invoice_date)}</td>
                            <td class="small">${inv.periods || '-'}</td>
                            <td class="text-end small">${escUnb(inv.subtotal)}</td>
                            <td class="text-end small">${escUnb(inv.vat_total)}</td>
                            <td class="text-end fw-semibold small">${escUnb(inv.grand_total)}</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-xs btn-outline-primary btn-print-unbilled-inv" data-invoice="${escUnb(inv.invoice_no)}" title="Print Invoice">
                                    <i class="ri-printer-line"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
                $('#contractInvoicesTbody').html(html);
            },
            error: function () {
                $('#contractInvoicesTbody').html('<tr><td colspan="7" class="text-center text-danger py-3">Failed to load invoices.</td></tr>');
            }
        });
    });

    $(document).on('click', '.btn-print-unbilled-inv', function () {
        const invNo = $(this).data('invoice');
        if (!invNo) return;
        fetch('/controller/ajax_encrypt_contract.php?contract_no=' + encodeURIComponent(String(invNo).trim()))
            .then(res => res.text())
            .then(token => {
                if (!token || !token.trim()) { Swal.fire('Error', 'Encryption failed.', 'error'); return; }
                window.open('/InvoicePrint?token=' + encodeURIComponent(token.trim()), '_blank');
            });
    });

    $(document).on('click', '#vehicleTable div.view_contract, #vehicleTable .ac-print-btn', function () {
        let agreement_no = $(this).data('contract');
        if (!agreement_no) return;
        fetch('/controller/ajax_encrypt_contract.php?contract_no=' + encodeURIComponent($.trim(agreement_no)))
            .then(res => res.text())
            .then(token => {
                if (!token || !token.trim()) { Swal.fire('Error', 'Encryption failed.', 'error'); return; }
                window.open('/PrintAgreement?token=' + encodeURIComponent(token.trim()), '_blank');
            });
    });

    // Quick View Contract Modal (matching ActiveContractsDashboard)
    let unbCurrentAgreementNo = '';
    function formatQvDateTime(val) {
        if (!val || String(val).startsWith('0000-00-00')) return '-';
        const s = String(val).replace('T', ' ').trim();
        const m = s.match(/^(\d{4})-(\d{2})-(\d{2})(?:\s+(\d{2}):(\d{2}))?/);
        if (!m) return escUnb(s);
        const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        const mon = months[parseInt(m[2], 10) - 1] || m[2];
        const time = (m[4] !== undefined && m[5] !== undefined) ? ` ${m[4]}:${m[5]}` : '';
        return `${m[3]} ${mon} ${m[1]}${time}`;
    }

    $(document).on('click', '.qv-trigger', function () {
        const id = parseInt($(this).data('id'), 10);
        if (!id) return;
        const rowData = table.rows().data().toArray().find(r => parseInt(r.ids, 10) === id) || {};

        unbCurrentAgreementNo = rowData.agreement_no || '';
        $('#qvReturnBtn').addClass('d-none');
        $('#qvAgreementNo').text(rowData.agreement_no || '-');
        $('#qvAgreementDate').text('-');
        $('#qvBookingNo').text('-');
        $('#qvCompanyName').text(rowData.company_name || 'Fast Link');
        const stStyle = rowData.status_badge_style ? `style="${rowData.status_badge_style}"` : '';
        $('#qvStatus').html(`<span class="badge" ${stStyle}>${escUnb(rowData.agreement_status || '-')}</span>`);

        $('#qvCustomerName').text(rowData.customer_name || 'N/A');
        $('#qvCustomerCode').text(rowData.customer_code || '-');
        $('#qvCustomerCpr').text(rowData.customer_cpr_cr || '-');
        $('#qvCustomerPhone').text(rowData.customer_phone || '-');
        $('#qvCustomerEmail').text('-');

        $('#qvVehicleNo').text(rowData.vehicle_no || 'N/A');
        $('#qvVehicleCategory').text(rowData.category_name || '-');
        $('#qvVehicleModel').text(rowData.model_name || '-');
        $('#qvVehicleYear').text(rowData.vehicle_year || '-');
        $('#qvVehicleColor').text(rowData.vehicle_color || '-');
        $('#qvChassisNo').text(rowData.chassis_number || '-');
        $('#qvRateType').text('-');
        $('#qvStartDate').text(rowData.contract_start || '-');
        $('#qvEndDate').text(rowData.effective_end || '-');

        $('#qvContractTotal, #qvReceivedAmt, #qvToCollectExcl, #qvOverdueAmt, #qvToCollectIncl, #qvTotalAmount').text('0.000 BHD');
        $('#qvOverdueDays').text('');
        $('#qvNotes').text('');

        $('#qvKmOut, #qvFuelOut, #qvDtOut, #qvCustDriverName, #qvCustDriverCpr, #qvCustDriverContact, #qvCompanyDriver').text('Loading...');
        $('#qvChecklistBadges, #qvExtensionsBody').empty();
        $('#qvReturnChecklistBadges').html('<span class="text-muted small">-</span>');
        $('#qvRentoutImages').html('<span class="text-muted small">No rentout images</span>');
        $('#qvReturnImages').html('<span class="text-muted small">No return images</span>');
        $('#qvExtensionsSection, #qvSurveyInCol, #qvReturnImagesWrap, #qvReceiverSignCol').addClass('d-none');
        $('#qvSurveyOutCol').attr('class', 'col-12');
        $('#qvHirerSignCol, #qvDeliveredSignCol').attr('class', 'col-6');
        $('#qvHirerSignBox, #qvDeliveredSignBox, #qvReceiverSignBox').html('-');
        $('#qvHirerSignName, #qvHirerSignDate, #qvDeliveredSignName, #qvDeliveredSignDate, #qvReceiverSignName, #qvReceiverSignDate').text('-');
        $('#qvReplacementCountInfo').html('<span class="badge bg-label-secondary">0</span>');
        $('#qvReplTabBadge').text('0').attr('class', 'badge bg-secondary ms-1');
        $('#qvReplacementsContainer').html('<div class="text-center text-muted py-4">Loading...</div>');
        $('#qv-tab-main-btn').tab('show');
        if (window.CarSurveyWidget) {
            CarSurveyWidget.init('qvSurveyOutCanvas', [], { readOnly: true });
            CarSurveyWidget.init('qvSurveyInCanvas', [], { readOnly: true });
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('quickViewContractModal')).show();

        $.ajax({
            url: '/ContractListController',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                action: 'GetContractDetails',
                agreementid: id,
                vehicleid: rowData.vehicle_id || '',
                customer_code: rowData.customer_code || '',
                model_ids: rowData.model_id || ''
            }),
            success: function (res) {
                const d = (typeof res === 'string') ? JSON.parse(res) : res;
                if (!d || !d.contract) return;
                const c = d.contract;
                const cust = d.customer || {};
                let acc = {};
                let drv = {};
                let cd = {};
                try { acc = JSON.parse(c.vehicle_accessories_details || '{}') || {}; } catch (e) {}
                try { drv = JSON.parse(c.driver_details || '{}') || {}; } catch (e) {}
                try { cd = JSON.parse(c.contract_details || '{}') || {}; } catch (e) {}

                unbCurrentAgreementNo = c.agreement_no || unbCurrentAgreementNo;
                $('#qvAgreementNo').text(c.agreement_no || '-');
                $('#qvAgreementDate').text(formatQvDateTime(c.agreement_date || c.created_at));
                $('#qvBookingNo').text(c.booking_no || c.quotation_no || '-');
                $('#qvCustomerEmail').text(cust.customer_email || '-');
                $('#qvRateType').text(cd.rate_type || '-');
                if (c.service_start_date_time) $('#qvStartDate').text(formatQvDateTime(c.service_start_date_time));
                if (c.service_end_date_time) $('#qvEndDate').text(formatQvDateTime(c.service_end_date_time));
                if (c.notes) $('#qvNotes').text('Notes: ' + c.notes);

                const cTotal = Number(c.total_amount || cd.total_amount || 0);
                $('#qvContractTotal').text(cTotal.toFixed(3) + ' BHD');
                $('#qvTotalAmount').text(cTotal.toFixed(3) + ' BHD');

                $('#qvKmOut').text(acc.vehicle_km_out || c.km_out || '-');
                $('#qvFuelOut').text(acc.fuel_level || '-');
                $('#qvDtOut').text(acc.date_out ? formatQvDateTime(acc.date_out) : formatQvDateTime(c.service_start_date_time));

                const chkList = [
                    ['Tools Kit', acc.chk_tools], ['S. Wheel', acc.chk_spare], ['W. Cup', acc.chk_wcup],
                    ['Radio', acc.chk_radio], ['Scratches Mark X', acc.chk_scratches], ['Seats Cleanness', acc.chk_seats]
                ];
                $('#qvChecklistBadges').html(chkList.map(([lbl, val]) => {
                    const yes = String(val || '').toLowerCase() === 'yes';
                    return `<span class="badge ${yes ? 'bg-label-success' : 'bg-label-secondary'}">${yes ? '✓' : '✗'} ${lbl}</span>`;
                }).join(''));

                $('#qvCustDriverName').text(c.customer_driver_name || acc.cust_driver_name || '-');
                $('#qvCustDriverCpr').text(acc.cust_driver_cpr || '-');
                const drvPhones = [c.customer_driver_contact_number || acc.cust_driver_contact_no, acc.cust_driver_phone].filter(Boolean).join(' / ');
                $('#qvCustDriverContact').text(drvPhones || '-');
                $('#qvCompanyDriver').text(drv.driver_name && drv.driver_name !== 'Select Driver' ? `${drv.driver_name}${drv.driver_mobile ? ' (' + drv.driver_mobile + ')' : ''}` : '-');

                const extsArr = Array.isArray(d.extensions) ? d.extensions : [];
                $('#qvExtTabBadge').text(extsArr.length).toggleClass('bg-primary', extsArr.length > 0).toggleClass('bg-secondary', extsArr.length === 0);
                if (extsArr.length > 0) {
                    $('#qvExtensionsBody').html(extsArr.map((ext, i) => {
                        let ed = {};
                        try { ed = JSON.parse(ext.extend_details || '{}') || {}; } catch (e) {}
                        return `<tr>
                            <td>${i + 1}</td>
                            <td class="text-nowrap fw-semibold">${formatQvDateTime(ext.extend_start_date)} → ${formatQvDateTime(ext.extend_end_date)}</td>
                            <td><div>${escUnb(ed.service_name || 'Rental')}</div><small class="text-muted">${escUnb((ed.duration || '') + ' ' + (ed.rate_type || ''))}</small></td>
                            <td class="text-end">${Number(ed.unit_price || 0).toFixed(3)}</td>
                            <td class="text-end">${Number(ed.vat || 0).toFixed(1)}%</td>
                            <td class="text-end fw-semibold text-primary">${Number(ed.total_amt || 0).toFixed(3)}</td>
                            <td>${escUnb(ed.booking_notes || '-')}</td>
                            <td><div class="fw-semibold">${escUnb(ext.made_by || '-')}</div><small class="text-muted">${ext.made_at ? formatQvDateTime(ext.made_at) : ''}</small></td>
                        </tr>`;
                    }).join(''));
                } else {
                    $('#qvExtensionsBody').html('<tr><td colspan="8" class="text-center text-muted py-4">No extensions recorded on this contract.</td></tr>');
                }

                const agStatus = String(c.agreement_status || '').toLowerCase();
                const isReturned = agStatus === 'returned' || agStatus === 'closed' || !!(c.return_date && c.return_date !== '0000-00-00 00:00:00') || !!c.receiver_signature;
                if (isReturned) {
                    $('#qvSurveyOutCol').attr('class', 'col-md-6');
                    $('#qvSurveyInCol, #qvReturnImagesWrap, #qvReceiverSignCol').removeClass('d-none');
                    $('#qvHirerSignCol, #qvDeliveredSignCol').attr('class', 'col-4');
                }
                if (window.CarSurveyWidget) {
                    CarSurveyWidget.init('qvSurveyOutCanvas', Array.isArray(acc.car_survey_out) ? acc.car_survey_out : [], { readOnly: true });
                    if (isReturned) CarSurveyWidget.init('qvSurveyInCanvas', Array.isArray(acc.car_survey_in) ? acc.car_survey_in : [], { readOnly: true });
                }

                const retChk = acc.return_checklist || {};
                if (Object.keys(retChk).length > 0) {
                    $('#qvReturnChecklistBadges').html([
                        ['Tools Kit', retChk.chk_tools], ['S. Wheel', retChk.chk_spare], ['W. Cup', retChk.chk_wcup],
                        ['Radio', retChk.chk_radio], ['Scratches Mark X', retChk.chk_scratches], ['Seats Cleanness', retChk.chk_seats]
                    ].map(([lbl, val]) => {
                        const yes = String(val || '').toLowerCase() === 'yes';
                        return `<span class="badge ${yes ? 'bg-label-success' : 'bg-label-secondary'}">${yes ? '✓' : '✗'} ${lbl}</span>`;
                    }).join(''));
                }

                const renderSignImg = (raw) => {
                    if (!raw) return '-';
                    const src = (raw.startsWith('data:') || raw.startsWith('http') || raw.startsWith('/')) ? raw : '/' + raw;
                    return `<img src="${src}" style="max-height:50px; max-width:100%;" onerror="this.parentNode.innerText='-'">`;
                };
                if (c.hirer_signature) $('#qvHirerSignBox').html(renderSignImg(c.hirer_signature));
                $('#qvHirerSignName').text(c.hirer_name || '-');
                $('#qvHirerSignDate').text(c.hirer_signature_date ? formatQvDateTime(c.hirer_signature_date) : '-');
                if (c.delivered_signature) $('#qvDeliveredSignBox').html(renderSignImg(c.delivered_signature));
                $('#qvDeliveredSignName').text(c.delivered_signatory || c.delivered_by || '-');
                $('#qvDeliveredSignDate').text(c.delivered_signature_date ? formatQvDateTime(c.delivered_signature_date) : '-');
                if (c.receiver_signature) $('#qvReceiverSignBox').html(renderSignImg(c.receiver_signature));
                $('#qvReceiverSignName').text(c.receiver_name || '-');
                $('#qvReceiverSignDate').text(c.receiver_signature_datetime ? formatQvDateTime(c.receiver_signature_datetime) : '-');

                const renderImgThumbs = (jsonStr, defaultFolder, emptyMsg) => {
                    let arr = [];
                    try { arr = JSON.parse(jsonStr || '[]') || []; } catch (e) {}
                    if (!Array.isArray(arr) || !arr.length) return `<span class="text-muted small">${emptyMsg}</span>`;
                    return arr.map(im => {
                        const file = (typeof im === 'string') ? im : (im.image || im.file || '');
                        if (!file) return '';
                        const src = file.includes('/') ? (file.startsWith('/') ? file : '/' + file) : defaultFolder + file;
                        return `<a href="${src}" target="_blank"><img src="${src}" class="rounded border" style="width:64px; height:48px; object-fit:cover;"></a>`;
                    }).join('') || `<span class="text-muted small">${emptyMsg}</span>`;
                };
                $('#qvRentoutImages').html(renderImgThumbs(c.vehicle_rentout_images, '/uploads/rentvehicleImages/', 'No rentout images'));
                $('#qvReturnImages').html(renderImgThumbs(c.vehicle_return_images, '/uploads/returnvehicleImages/', 'No return images'));

                let replList = [];
                try { replList = JSON.parse(c.replaced_vehicle_json || '[]') || []; } catch (e) {}
                if (!Array.isArray(replList)) replList = [];
                $('#qvReplTabBadge').text(replList.length).attr('class', replList.length > 0 ? 'badge bg-warning text-dark ms-1' : 'badge bg-secondary ms-1');
                if (replList.length > 0) {
                    $('#qvReplacementCountInfo').html(`<button type="button" class="btn btn-xs btn-warning text-dark fw-bold" onclick="document.getElementById('qv-tab-repl-btn').click();">${replList.length} Replacement${replList.length > 1 ? 's' : ''}</button>`);
                    $('#qvReplacementsContainer').html(replList.map((r, idx) => {
                        const ov = r.old_vehicle || {}, nv = r.new_vehicle || {};
                        return `<div class="p-3 rounded border mb-3" style="background-color:#f4f7ff; border-color:#cfe0ff !important;">
                            <div class="d-flex justify-content-between pb-2 mb-2 border-bottom">
                                <span class="fw-bold" style="color:#1b3d94;">Replacement #${idx + 1}</span>
                                <span class="small fw-semibold">${r.replaced_on ? formatQvDateTime(r.replaced_on) : '-'} · By: ${escUnb(r.staff_name || 'Staff')}</span>
                            </div>
                            <div class="small">Old: <strong>${escUnb(ov.vehicle_number || '-')}</strong> → New: <strong>${escUnb(nv.vehicle_number || '-')}</strong> | Reason: ${escUnb(r.remarks || '-')}</div>
                        </div>`;
                    }).join(''));
                } else {
                    $('#qvReplacementCountInfo').html('<span class="badge bg-label-secondary">0 (None)</span>');
                    $('#qvReplacementsContainer').html('<div class="text-center text-muted py-4">No vehicle replacements occurred on this contract.</div>');
                }
            }
        });

        // Load Contract Ledger inside QuickView
        $('#qvLedgerBody').html('<tr><td colspan="7" class="text-center text-muted py-2">Loading ledger...</td></tr>');
        $('#qvLedDebit, #qvLedCredit, #qvLedBalance').text('0.000');
        $.getJSON('/CustomerLedgerController', { action: 'GetContractLedgerData', contract_id: id }, function (lRes) {
            const ld = (typeof lRes === 'string') ? JSON.parse(lRes) : lRes;
            const rows = (ld && Array.isArray(ld.data)) ? ld.data : (Array.isArray(ld) ? ld : []);
            if (!rows.length) {
                $('#qvLedgerBody').html('<tr><td colspan="7" class="text-center text-muted py-2">No ledger entries found</td></tr>');
                return;
            }
            let totD = 0, totC = 0, run = 0;
            const html = rows.map((r, i) => {
                const deb = parseFloat(r.debit || 0);
                const cred = ((r.cheque_status || '') === 'Bounced') ? 0 : parseFloat(r.credit || 0);
                totD += deb; totC += cred; run += (deb - cred);
                const desc = r.description || r.remarks || r.notes || '-';
                const mBadge = (r.payment_method && r.payment_method !== 'N/A') ? ` <span class="badge bg-label-info">${escUnb(r.payment_method)}</span>` : '';
                return `<tr>
                    <td>${i + 1}</td>
                    <td class="text-nowrap">${escUnb(String(r.trans_date || '-').substring(0, 10))}</td>
                    <td class="text-nowrap"><span class="badge bg-label-primary">${escUnb(r.trans_type || '-')}</span>${mBadge}</td>
                    <td>${escUnb(desc)}</td>
                    <td class="text-end">${deb > 0 ? deb.toFixed(3) : '-'}</td>
                    <td class="text-end text-success">${cred > 0 ? cred.toFixed(3) : '-'}</td>
                    <td class="text-end fw-semibold">${run.toFixed(3)}</td>
                </tr>`;
            }).join('');
            $('#qvLedgerBody').html(html);
            $('#qvLedDebit').text(totD.toFixed(3));
            $('#qvLedCredit').text(totC.toFixed(3));
            $('#qvLedBalance').text(Math.max(0, totD - totC).toFixed(3));
            $('#qvReceivedAmt').text(totC.toFixed(3) + ' BHD');
            const bal = Math.max(0, totD - totC);
            $('#qvToCollectExcl, #qvToCollectIncl').text(bal.toFixed(3) + ' BHD');
        });
    });

    $(document).on('click', '#qvPrintBtn', function () {
        if (!unbCurrentAgreementNo) return;
        fetch('/controller/ajax_encrypt_contract.php?contract_no=' + encodeURIComponent(unbCurrentAgreementNo.trim()))
            .then(res => res.text())
            .then(token => {
                if (token && token.trim()) window.open('/PrintAgreement?token=' + encodeURIComponent(token.trim()), '_blank');
            });
    });       


//Contract Ledger
const userRole = '<?= $_SESSION['user_role_name'] ?? '' ?>';
const currentUserId = '<?= $_SESSION['user_id'] ?? 0 ?>';
const todayStr = '<?= date('Y-m-d') ?>';
let ledgerTable = null;
$(document).on('click', '#vehicleTable .contract_ledger', function (e) {

     let btn = this;

     let id = $(this).data('id'); 

     let vehicleid = $(this).data('vehicle');
     let customer_code = $(this).data('customer');
     let agreement_no = $(this).data('contract');
     let model_ids = $(this).data('model');
     let booking_ids = $(this).data('booking_id');
     
    let status = $(this).closest('tr').find('.status-cell span').text().trim();


        $('#ledger_agreement_ref').text(agreement_no);
         $('#txt_ledger_modal_agreement_id').val(id);
         $('#txt_ledger_modal_agreement_no').val(agreement_no);
          $('#txt_ledger_modal_booking_ids').val(booking_ids);
          $('#txt_ledger_modal_vehicle_ids').val(vehicleid);
          $('#txt_ledger_modal_model_ids').val(model_ids);
          $('#txt_ledger_modal_customer_code').val(customer_code);
          $('#display_agreement_no').text(agreement_no);
          
          
         let tooltip = bootstrap.Tooltip.getInstance(btn);
            if (tooltip) {
                tooltip.hide();
            }
       opencontractLedgerModal(id,vehicleid,customer_code,model_ids);
   
});

function opencontractLedgerModal(id,vehicleid,customer_code,model_ids) {

    $.ajax({
        url: '/ContractListController',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({
            action: 'GetContractDetails',
            agreementid:id,vehicleid:vehicleid,customer_code:customer_code,model_ids:model_ids
        }),
        success: function (res) {
         populatecontractLedgerModal(res);
            new bootstrap.Modal(document.getElementById('contractLedgerModal')).show();
        }
    });
}
function populatecontractLedgerModal(d) {

    let data = (typeof d === "string") ? JSON.parse(d) : d;
 
        $('#display_customer_name').text(data.customer.customer_name +' | '+data.customer.customer_id || '');
        $('#hid_customer_code_ledger').val(data.customer.customer_id || '');
        $('#display_mobile').text(data.customer.customer_mobile || '');
        $('#display_email').text(data.customer.customer_email || '');
       
        let contract = data.contract || {};
        $('#display_booking_ref').text(data.contract.agreement_group_ref_no || '');
        $('#display_quotation_no').text(data.contract.quotation_number || '');
        $('#txt_ledger_modal_quotation_number').val(data.contract.quotation_number);
        $('#txt_ledger_modal_booking_ref').val(data.contract.agreement_group_ref_no);
        $('.min-pricing-text').text('Min: 0.000');
        $('#txtAmounthidden').val('0');
         $('#txtAmount').val('');
        loadHeads();
        refreshLedger(data.contract.ids);
        
       
   
} 
    
        
function loadHeads(selectedName = null) {

    const $select = $('#selTransType');

    // destroy old select2
    if ($select.data('select2')) {
        $select.select2('destroy');
    }

    $.get(
        '/CustomerLedgerController',
        { action: 'GetLedgerHeadsContract' },

        function(data) {

            $select.empty();

            $select.append(
                '<option value="">Select Type</option>'
            );

            if (data.status) {

                data.data.forEach(function(head) {

                    $select.append(`
                        <option 
                            value="${head.id}"
                            data-head-type="${head.head_type}" data-ledger-type="${head.ledger_type}"
                            ${selectedName == head.id ? 'selected' : ''}
                        >
                            ${head.text}
                        </option>
                    `);

                });

                // initialize AFTER append
                $select.select2({
                    placeholder: 'Search Type',
                    width: '100%'
                });

            }

        },
        'json'
    );
}
function refreshLedger(code) {
            if ($.fn.DataTable.isDataTable('#tblLedger')) {
                $('#tblLedger').DataTable().destroy();
            }

            ledgerTable = $('#tblLedger').DataTable({
                ajax: {
                    url: '/CustomerLedgerController',
                    data: { action: 'GetContractLedgerData', contract_id: code },
                    dataSrc: function(json) {
                        let totDebit = 0, totCredit = 0;
                        json.data.forEach(r => {
                            totDebit += parseFloat(r.debit);
                            totCredit += parseFloat(r.credit);
                        });
                        $('#lblTotalDebit').text(totDebit.toFixed(3));
                        $('#lblTotalCredit').text(totCredit.toFixed(3));
                        $('#lblBalance').text((totDebit - totCredit).toFixed(3));
                        return json.data;
                    }
                },
                columns: [
                    { 
                        data: 'trans_date',
                        render: v => moment(v).format('DD-MM-YYYY')
                    },
                    { 
                        data: null, 
                        render: r => `<div class="fw-bold">${r.trans_type}</div><small class="text-muted">${r.payment_method}</small>`
                    },
                    { 
                        data: null, 
                        render: r => {
                            let out = '';
                            
                            // Top Line: Ref / Check No and Cheque Date
                            out += `<div class="fw-bold">
                                ${r.ref_no || '-'}
                                ${r.cheque_date ? `<span class="text-info fw-normal ms-2" style="font-size:11px">(${moment(r.cheque_date).format('DD-MM-YYYY')})</span>` : ''}
                            </div>`;

                            // Bank Details
                            if(r.bank_name) {
                                out += `<div style="font-size:10px" class="text-primary"><i class="ri-bank-line me-1"></i>From: ${r.bank_name} ${r.account_no ? '('+r.account_no+')' : ''}</div>`;
                            }
                            if(r.company_bank_name) {
                                out += `<div style="font-size:10px" class="text-success"><i class="ri-bank-fill me-1"></i>To: ${r.company_bank_name} ${r.company_account_no ? '('+r.company_account_no+')' : ''}</div>`;
                            }
                            
                            // Collection Details
                            if(r.cheque_status === 'Collected' && r.collected_at) {
                                out += `<div style="font-size:10px" class="text-success fw-medium"><i class="ri-checkbox-circle-line me-1"></i>Collected: ${moment(r.collected_at).format('DD-MM-YYYY')}</div>`;
                            }

                            // References (Quotation/Booking)
                            if(r.quotation_no || r.booking_no || r.agreement_no) {
                               
                                out += `<div style="font-size:10px" class="text-muted">`;

                                    if (r.agreement_no) {
                                        out += `<div><i class="ri-links-line me-1"></i>Agreement No.: ${r.agreement_no}</div>`;
                                    }
                                    
                                    if (r.booking_no) {
                                        out += `<div><i class="ri-bookmark-line me-1"></i>Booking Ref: ${r.booking_no}</div>`;
                                    }
                                    
                                    if (r.quotation_no) {
                                        out += `<div><i class="ri-file-list-line me-1"></i>Qtn Ref No: ${r.quotation_no}</div>`;
                                    }
                                    if (r.description) {
                                        out += `<div><i class="ri-file-list-line me-1"></i>Des: ${r.description}</div>`;
                                    }
                                    
                                    out += `</div>`;
                            }
                            
                            return out;
                        }
                    },
                    { data: 'debit', className: 'text-end text-danger', render: v => v > 0 ? parseFloat(v).toFixed(3) : '-' },
                    { data: 'credit', className: 'text-end text-success', render: v => v > 0 ? parseFloat(v).toFixed(3) : '-' },
                    { 
                        data: 'running_balance', 
                        className: 'text-end fw-bold', 
                        render: v => `<span class="${v >= 0 ? 'text-primary' : 'text-danger'}">${v.toFixed(3)}</span>`
                    },
                    {
                        data: 'ids',
                        render: (id, type, row) => {
                            const isAdmin = userRole.toLowerCase().includes('admin');
                            const isToday = moment(row.created_at).format('YYYY-MM-DD') === todayStr;
                            const canModify = true; // Enabled for all users as requested
                            
                            if(!canModify) return '';

                            let btns = `<div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm btn-icon text-primary btn-edit" data-id="${id}" title="Edit"><span class="ri ri-edit-line ri-xl"></span></button>
                                <button type="button" class="btn btn-sm btn-icon text-danger btn-delete" data-id="${id}" title="Delete"><span class="ri ri-delete-bin-line ri-xl"></span></button>`;
                            
                            if (row.payment_method === 'Cheque') {
                                if (row.cheque_status === 'Pending') {
                                    btns += `
                                        <button class="btn btn-sm btn-icon text-success btn-status-main" data-id="${id}" data-status="Collected" title="Collect Cheque"><span class="ri ri-check-line ri-xl"></span></button>
                                        <button class="btn btn-sm btn-icon text-warning btn-status-main" data-id="${id}" data-status="Bounced" title="Bounce Cheque"><span class="ri ri-close-line ri-xl"></span></button>
                                    `;
                                } else {
                                    btns += `<button class="btn btn-sm btn-icon text-secondary btn-status-main" data-id="${id}" data-status="Pending" title="Revoke Status"><span class="ri ri-refresh-line ri-xl"></span></button>`;
                                }
                            }
                            
                            btns += `</div>`;
                            return btns;
                        }
                    }
                ],
                createdRow: function(row, data) {
                    if (data.cheque_status === 'Collected') $(row).addClass('row-collected');
                    else if (data.cheque_status === 'Bounced') $(row).addClass('row-bounced');
                },
                order: [[0, 'asc'], [5, 'asc']], // Sort by date then by id
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                pageLength: 25
            });
        }
        
   // Add Head Modal logic
        $('#btnAddHead').on('click', () => $('#modalAddHead').modal('show'));
        $('#frmAddHead').on('submit', function(e) {
            e.preventDefault();
            const name = $('#txtNewHeadName').val();
            const type = $('#selNewHeadType').val();
            $.post('/CustomerLedgerController', { action: 'SaveLedgerHead', head_name: name, head_type: type }, function(res) {
                if(res.status) {
                    setupDropdown(
                        'dropdownContent',
                        'success',
                        svgSuccess + 'Ledger Head added successfully',
                        'click'
                    );
                  
                    $('#modalAddHead').modal('hide');
                    $('#frmAddHead')[0].reset();
                    loadHeads(name);
                }
            }, 'json');
        });

        // Add Bank Modal logic
        $('#btnAddBank').on('click', () => $('#modalAddBank').modal('show'));
        $('#frmAddBank').on('submit', function(e) {
            e.preventDefault();
            const name = $('#txtNewBankName').val();
            const acc = $('#txtNewAccountNo').val();
            $.post('/CustomerLedgerController', { action: 'SaveBank', bank_name: name, account_no: acc }, function(res) {
                if(res.status) {
                     setupDropdown(
                        'dropdownContent',
                        'success',
                        svgSuccess + 'Bank added successfully',
                        'click'
                    );
                   
                    $('#modalAddBank').modal('hide');
                    $('#frmAddBank')[0].reset();
                    loadBanks(res.last_id); 
                }
            }, 'json');
        });
        $(document).on('input', '#txtAmount', function () {
        
            let value = $(this).val();
        
            // Allow only numbers and one decimal point
            value = value.replace(/[^0-9.]/g, '');
        
            // Prevent multiple decimal points
            value = value.replace(/(\..*?)\..*/g, '$1');
        
            $(this).val(value);
        
        });
        // Toggle Payment Method select based on type
        $('#selTransType').on('change', function() {
            const headType = $(this).find(':selected').data('head-type');
             const ledgerType = $(this).find(':selected').data('ledger-type');
             
              let model_ids = $('#txt_ledger_modal_model_ids').val();
              let head_ids = $(this).val();
               $('.min-pricing-text').text('Min: 0.000');
               $('#txtAmounthidden').val('0');
               $('#txtAmount').val('');
            if(headType === 'Debit') {
                $('#divPaymentMethod').addClass('d-none');
                $('#selPaymentMethod').val('N/A').trigger('change');
                 $('#divReference').addClass('d-none');
                 
                if(ledgerType=='Yes')
                {
                    
                     $.post('/CustomerLedgerController', { action: 'getmodel_price', model_ids: model_ids, head_ids: head_ids }, function(res) {
                          let amount = 0.000;

                            if (res.status && res.data.length > 0) {
                                amount = parseFloat(res.data[0].amount || 0).toFixed(3);
                            }
                        
                            $('#txtAmount').val(amount);

                           
                            $('.min-pricing-text').text('Min: '+amount);
                            $('#txtAmounthidden').val(amount);
                        
                       
                    }, 'json');
                }
            } else {
                $('#divPaymentMethod').removeClass('d-none');
                 $('#divReference').removeClass('d-none');
            }
        });
        
         // Handle Payment Method change for Bank visibility
        $('#selPaymentMethod').on('change', function() {
            const method = $(this).val();
            if(method === 'Cheque') {
                $('#divBank').removeClass('d-none');
                $('#divCompanyBank').removeClass('d-none');
                $('#divChequeDate').removeClass('d-none');
                $('#divReference').removeClass('col-12').addClass('col-6');
                $('#txtChequeDate').attr('required', true);
                loadBanks();
                loadCompanyBanks();
            } else if(method === 'BankTransfer') {
                $('#divBank').addClass('d-none');
                $('#divCompanyBank').removeClass('d-none');
                $('#divChequeDate').addClass('d-none');
                $('#divReference').removeClass('col-6').addClass('col-12');
                $('#txtChequeDate').attr('required', false);
                loadCompanyBanks();
            } else {
                $('#divBank').addClass('d-none');
                $('#divCompanyBank').addClass('d-none');
                $('#divChequeDate').addClass('d-none');
                $('#divReference').removeClass('col-6').addClass('col-12');
                $('#txtChequeDate').attr('required', false);
                $('#selBank').val(null).trigger('change');
                $('#selCompanyBank').val(null).trigger('change');
            }
        });

        function loadCompanyBanks(selectedId = null) {
            $.get('/CustomerLedgerController', { action: 'GetBanks' }, function(data) {
                $('#selCompanyBank').empty().append('<option value="">Select Company Bank</option>');
                if(data.status && data.data) {
                    data.data.forEach(bank => {
                        const option = new Option(`${bank.text} (${bank.account_no})`, bank.id, false, bank.id == selectedId);
                        $('#selCompanyBank').append(option);
                    });
                    $('#selCompanyBank').trigger('change');
                }
            }, 'json');
        }

        function loadBanks(selectedId = null) {
            $.get('/CustomerLedgerController', { action: 'GetBanks' }, function(data) {
                $('#selBank').empty().append('<option value="">Select Bank</option>');
                // res is already parsed if dataType is 'json'
                if(data.status && data.data) {
                    data.data.forEach(bank => {
                        const option = new Option(bank.text, bank.id, false, bank.id == selectedId);
                        $('#selBank').append(option);
                    });
                    $('#selBank').trigger('change');
                }
            }, 'json');
        }
        
    // Form Submission
        $('#frmTransaction').on('submit', function(e) {
            e.preventDefault();
            let headType = $('#selTransType option:selected').data('head-type');
            const formData = $(this).serialize() + '&quotation_no=' + $('#txt_ledger_modal_quotation_number').val() + '&booking_no=' + $('#txt_ledger_modal_booking_ref').val()+ '&customer_code=' + $('#txt_ledger_modal_customer_code').val()+ '&agreement_no=' + $('#txt_ledger_modal_agreement_no').val()+ '&agreement_id=' + $('#txt_ledger_modal_agreement_id').val()+ '&booking_id=' + $('#txt_ledger_modal_booking_ids').val()+ '&trans_name=' + $('#selTransType option:selected').text()+ '&head_type=' + headType;
            
            $.post('/CustomerLedgerController', formData, function(res) {
                if(res.status) {
                    $('#frmTransaction')[0].reset();
                    $('#txtTransId').val('');
                    $('#btnCancelEdit').addClass('d-none');
                    $('#btnSave').text('Save Transaction');
                    refreshLedger($('#txt_ledger_modal_agreement_id').val());
                    setupDropdown(
                        'dropdownContent',
                        'success',
                        svgSuccess + res.message,
                        'click'
                    );
                    
                } else {
                     setupDropdown(
                        'dropdownContent',
                        'error',
                        svgError + res.message,
                        'click'
                    );
                   
                }
            }, 'json');
        });

        // Edit Button Click
        $(document).on('click', '.btn-edit', function() {
            const id = $(this).data('id');
            $.get('/CustomerLedgerController', { action: 'GetTransaction', ids: id }, function(res) {
                if(res.status && res.data.length > 0) {
                    const row = res.data[0];
                    $('#txtTransId').val(row.ids);
                    $('#txtDate').val(row.trans_date);
                    //$('#selTransType').val(row.trans_type).trigger('change');
                    $('#selTransType option').filter(function() {

                        return $(this).text().trim().toLowerCase() === 
                               row.trans_type.trim().toLowerCase();
                    
                    }).prop('selected', true);
                    
                    $('#selTransType').trigger('change');
                    $('#selPaymentMethod').val(row.payment_method).trigger('change');
                    $('#txtAmount').val(row.debit > 0 ? row.debit : row.credit);
                    $('#txtReference').val(row.ref_no);
                    $('#txtDescription').val(row.description);
                    if(row.bank_id) {
                        setTimeout(() => loadBanks(row.bank_id), 100);
                    }
                    if(row.company_bank_id) {
                        setTimeout(() => loadCompanyBanks(row.company_bank_id), 100);
                    }
                    $('#txtChequeDate').val(row.cheque_date);
                    $('#selQuotation').val(row.quotation_no);
                    $('#selBooking').val(row.booking_no);
                    
                    $('#btnSave').text('Update Transaction');
                    $('#btnCancelEdit').removeClass('d-none');
                    $('html, body').animate({ scrollTop: $('#frmTransaction').offset().top - 100 }, 500);
                }
            }, 'json');
        });

        $('#btnCancelEdit').on('click', function() {
            $('#frmTransaction')[0].reset();
            $('#txtTransId').val('');
            $('#selPaymentMethod').trigger('change');
            $('#btnCancelEdit').addClass('d-none');
            $('#btnSave').text('Save Transaction');
        });

        // Delete Button Click
        $(document).on('click', '.btn-delete', function() {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "You want to delete this transaction? This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post('/CustomerLedgerController', { action: 'DeleteTransaction', ids: id }, function(res) {
                        if(res.status) {
                            ledgerTable.ajax.reload(null, false);
                             setupDropdown(
                                    'dropdownContent',
                                    'success',
                                    svgSuccess + 'Transaction deleted successfully',
                                    'click'
                                );
                          
                        } else {
                            setupDropdown(
                                    'dropdownContent',
                                    'error',
                                    svgError + res.message,
                                    'click'
                                );
                           
                        }
                    }, 'json');
                }
            });
        });

        // Cheque Status Update from Main Table
        $(document).on('click', '.btn-status-main', function() {
            const id = $(this).data('id');
            const status = $(this).data('status');
            const msg = status === 'Pending' ? 'Revoke cheque status back to Pending?' : `Mark cheque as ${status}?`;
            
            Swal.fire({
                title: 'Are you sure?',
                text: msg,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, proceed!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post('/CustomerLedgerController', { action: 'UpdateChequeStatus', ids: id, status: status }, function(res) {
                        if(res.status) {
                            ledgerTable.ajax.reload(null, false);
                            if(calendar) calendar.refetchEvents();
                            setupDropdown(
                                    'dropdownContent',
                                    'success',
                                    svgSuccess + 'Status updated successfully',
                                    'click'
                                );
                            
                        } else {
                             setupDropdown(
                                    'dropdownContent',
                                    'error',
                                    svgError + res.message,
                                    'click'
                                );
                            
                        }
                    }, 'json');
                }
            });
        });
        
        // Initialize Notyf
        const notyf = new Notyf({
            duration: 3000,
            position: { x: 'right', y: 'top' },
            types: [
                { type: 'success', background: '#72e128', icon: { className: 'ri-checkbox-circle-fill', tagName: 'i', color: 'white' } },
                { type: 'error', background: '#ff4d49', icon: { className: 'ri-close-circle-fill', tagName: 'i', color: 'white' } }
            ]
        });

        function showToast(msg, type = 'success') {
            notyf.open({ type: type, message: msg });
        }
       // --- Cheque Calendar Logic ---
 let calendar = null;
let detailsTable = null;

$('#btnOpenCalendar').on('click', function() {

    $('#chequecollectioncalenderagrno')
        .text($.trim($('#txt_ledger_modal_agreement_no').val()));

    $('#chequecollectioncalenderagrid')
        .val($('#txt_ledger_modal_agreement_id').val());

    $('#modalChequeCalendar').modal('show');

    setTimeout(() => {

        if (!calendar) {
            initCalendar();
        } else {

            calendar.refetchEvents();
            calendar.render();
        }

    }, 300);

});

function initCalendar() {

    const calendarEl = document.getElementById('chequeCalendar');

    calendar = new Calendar(calendarEl, {

        plugins: [dayGridPlugin],

        initialView: 'dayGridMonth',

        contentHeight: 450,

        aspectRatio: 1.8,

        events: function(info, successCallback, failureCallback) {

            $.get('/CustomerLedgerController', {
        
                action: 'GetChequeCalendarEventsContract',
                contract_id: $('#chequecollectioncalenderagrid').val()
        
            }, function(data) {
        
                console.log(data);
        
                successCallback(data);
        
            }, 'json')
        
            .fail(function(err) {
        
                console.log(err);
        
                failureCallback(err);
        
            });
        
        },

        eventClick: function(info) {

            showChequeDetails(info.event.extendedProps.date);

        }

    });

    calendar.render();
}

// $('#modalChequeCalendar').on('shown.bs.modal', function () {

//     if (calendar) {

//         calendar.updateSize();

//     }

// });
        // $('#selCalendarCustomer').select2({
        //     dropdownParent: $('#modalChequeCalendar'),
        //     placeholder: 'Filter by Customer...',
        //     allowClear: true,
        //     ajax: {
        //         url: '/CustomerLedgerController',
        //         dataType: 'json',
        //         delay: 250,
        //         data: params => ({ q: params.term, action: 'SearchCustomer' }),
        //         processResults: data => ({ results: data.map(i => ({ id: i.customer_code, text: i.customer_name })) })
        //     }
        // }).on('change', function() {
        //     const code = $(this).val();
        //     if(code) {
        //         loadPendingSummary(code);
        //     } else {
        //         $('#divPendingSummary').addClass('d-none');
        //     }
        //     if(calendar) calendar.refetchEvents();
        // });

        function loadPendingSummary(code) {
            $.get('/CustomerLedgerController', { action: 'GetPendingCheques', customer_code: code }, function(res) {
                if(res.status && res.data.length > 0) {
                    $('#divPendingSummary').removeClass('d-none');
                    $('#pendingBadges').empty();
                    res.data.forEach(c => {
                        const dateStr = moment(c.cheque_date).format('DD MMM');
                        const amountStr = parseFloat(c.amount).toFixed(3);
                        const badge = `<span class="badge bg-label-warning border border-warning" title="Ref: ${c.ref_no}">
                            <small class="d-block text-dark" style="font-size:9px">${dateStr}</small>
                            ${amountStr}
                        </span>`;
                        $('#pendingBadges').append(badge);
                    });
                } else {
                    $('#divPendingSummary').addClass('d-none');
                }
            }, 'json');
        }

        function showChequeDetails(date) {
            $('#lblSelectedDate').text(moment(date).format('DD MMM YYYY'));
            if (detailsTable) detailsTable.destroy();

            detailsTable = $('#tblChequeDetails').DataTable({
                ajax: {
                    url: '/CustomerLedgerController',
                    data: { action: 'GetChequesByDateContract', date: date, contract_id: $('#chequecollectioncalenderagrid').val() },
                    dataSrc: 'data'
                },
                columns: [
                    { data: 'customer_name' },
                    { data: 'ref_no' },
                    { 
                        data: 'credit', 
                        className: 'text-end fw-bold',
                        render: v => parseFloat(v).toFixed(3)
                    },
                    { 
                        data: 'cheque_status',
                        render: v => `<span class="badge ${v === 'Collected' ? 'bg-success' : (v === 'Bounced' ? 'bg-danger' : 'bg-warning')}">${v}</span>`
                    },
                    {
                        data: 'ids',
                        render: (id, type, row) => {
                            if (row.cheque_status === 'Pending') {
                                return `
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-sm btn-success btn-status px-2" data-id="${id}" data-status="Collected">Collect</button>
                                        <button class="btn btn-sm btn-danger btn-status px-2" data-id="${id}" data-status="Bounced">Bounce</button>
                                    </div>
                                `;
                            } else {
                                return `<button class="btn btn-sm btn-outline-secondary btn-status" data-id="${id}" data-status="Pending"><span class="ri-refresh-line me-1"></span>Revert</button>`;
                            }
                        }
                    }
                ],
                paging: false,
                info: false,
                searching: false,
                createdRow: function(row, data) {
                    if (data.cheque_status === 'Collected') $(row).addClass('row-collected');
                    else if (data.cheque_status === 'Bounced') $(row).addClass('row-bounced');
                }
            });
            $('#modalChequeDetails').modal('show');
        }

        $(document).on('click', '.btn-status', function() {
            const id = $(this).data('id');
            const status = $(this).data('status');
            $.post('/CustomerLedgerController', { action: 'UpdateChequeStatus', ids: id, status: status }, function(res) {
                if(res.status) {
                    detailsTable.ajax.reload();
                    calendar.refetchEvents();
                    if(ledgerTable) ledgerTable.ajax.reload();
                    showToast('Status updated successfully', 'success');
                } else {
                    showToast(res.message, 'error');
                }
            }, 'json');
        });
       //Get Contract Details

$(document).on('click', '#vehicleTable button.view_contract_details', function (e) {

     let btn = this;

     let id = $(this).data('id'); 

     let vehicleid = $(this).data('vehicle');
     let customer_code = $(this).data('customer');
     let agreement_no = $(this).data('contract');
     let model_ids = $(this).data('model');
     let booking_ids = $(this).data('booking_id');
     
    let status = $(this).closest('tr').find('.status-cell span').text().trim();


        $('#viewcontract_agreement_ref').text(agreement_no);
         $('#txt_viewcontract_modal_agreement_id').val(id);
         $('#txt_viewcontract_modal_agreement_no').val(agreement_no);
          $('#txt_viewcontract_modal_booking_ids').val(booking_ids);
         
        openviewcontractModal(id,vehicleid,customer_code,model_ids);
   
});

function openviewcontractModal(id,vehicleid,customer_code,model_ids) {

    $.ajax({
        url: '/ContractListController',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({
            action: 'GetContractDetails',
            agreementid:id,vehicleid:vehicleid,customer_code:customer_code,model_ids:model_ids
        }),
        success: function (res) {
          populateviewContractModal(res);
            new bootstrap.Modal(document.getElementById('viewcontractModal')).show();
        }
    });
}
function populateviewContractModal(d) {

    let data = (typeof d === "string") ? JSON.parse(d) : d;
 
        $('#viewcontract_c_name').text(data.customer.customer_name || '');
        $('#viewcontract_c_code').text(data.customer.customer_id || '');
        $('#viewcontract_c_mobile').text(data.customer.customer_mobile || '');
        $('#viewcontract_c_email').text(data.customer.customer_email || '');
        $('#viewcontract_c_attn').text(data.customer.customer_attn || '');
        $('#viewcontract_c_attr').text(data.customer.customer_addr || '');
         
        $('#viewcontract_v_no').text(data.vehicle.vehicle_number || '');
        $('#viewcontract_v_model').text(data.vehicle.model_names || '');
        $('#viewcontract_v_brand').text(data.vehicle.brand_name || '');
        $('#viewcontract_v_category').text(data.vehicle.category_name || '');
        $('#viewcontract_v_color').text(data.vehicle.vehicle_color || '');
        $('#viewcontract_v_year').text(data.vehicle.vehicle_year || '');
        $('#viewcontract_v_passing').text(data.vehicle.formatted_next_passing_date || '');
        $('#viewcontract_hid_nxt_passing').val(data.vehicle.next_passing_date || '');  
        $('#viewcontract_v_maintenance').text(data.vehicle.formatted_next_maintenance_date || '');
        $('#viewcontract_hid_nxt_maintenance').val(data.vehicle.next_maintenance_date || '');  
        $('#viewcontract_v_insurance').text(data.vehicle.formatted_next_insurance_date || ''); 
        $('#viewcontract_hid_nxt_insurance').val(data.vehicle.next_insurance_date || '');  
        
        
        $('#viewcontract_hid_vehicle_id').val(data.vehicle.ids || '');
        $('#viewcontract_hid_category_id').val(data.vehicle.category_id || '');
        $('#viewcontract_hid_model_id').val(data.vehicle.model_id || '');
        $('#viewcontract_hid_vehicle_no').val(data.vehicle.vehicle_number || '');
        
       
        
        
        data.price_list.forEach(function(item) {
        
            switch(item.item) {
                case "Price per hour rental without driver":
                    $('#viewcontract_wod_hourly').text(parseFloat(item.amount).toFixed(3) || '0.000');
                    break;
                case "Price per hour rental with driver":
                    $('#viewcontract_wd_hourly').text(parseFloat(item.amount).toFixed(3) || '0.000');
                    break;
                case "Price per day rental without driver":
                    $('#viewcontract_wod_daily').text(parseFloat(item.amount).toFixed(3) || '0.000');
                    break;
                case "Price per day rental with driver":
                    $('#viewcontract_wd_daily').text(parseFloat(item.amount).toFixed(3) || '0.000');
                    break;
                case "Price per week rental without driver":
                    $('#viewcontract_wod_weekly').text(parseFloat(item.amount).toFixed(3) || '0.000');
                    break;
                case "Price per week rental with driver":
                    $('#viewcontract_wd_weekly').text(parseFloat(item.amount).toFixed(3) || '0.000');
                    break;
                case "Price per month rental without driver":
                    $('#viewcontract_wod_monthly').text(parseFloat(item.amount).toFixed(3) || '0.000');
                    break;
                case "Price per month rental with driver":
                   $('#viewcontract_wd_monthly').text(parseFloat(item.amount).toFixed(3) || '0.000');
                    break;
            }
        });
       
        let contract = data.contract || {};
        let bookDetails = JSON.parse(contract.book_details_json || '{}');
         let driverDetails = JSON.parse(contract.driver_details || '{}');
         let vehicle_accessiories_details = JSON.parse(contract.vehicle_accessories_details || '{}');
         let customer_driver_attachments = JSON.parse(contract.customer_driver_attachments || '[]');
         let vehicerentoutImages = JSON.parse(contract.vehicle_rentout_images || '[]');
        $('#viewcontractchk_tools').prop(
            'checked',
            vehicle_accessiories_details.chk_tools && vehicle_accessiories_details.chk_tools === 'Yes'
        );
         $('#viewcontractchk_spare').prop(
            'checked',
            vehicle_accessiories_details.chk_spare && vehicle_accessiories_details.chk_spare === 'Yes'
        );
         $('#viewcontractchk_radio').prop(
            'checked',
            vehicle_accessiories_details.chk_radio && vehicle_accessiories_details.chk_radio === 'Yes'
        );
        $('#viewcontractkm_out').val(vehicle_accessiories_details.vehicle_km_out || 0);
         $('#viewcontractkm_in').val(contract.km_in || 0);
        $('#viewcontractfuel_level').val(vehicle_accessiories_details.fuel_level || '');
        
        $('#viewcontractdt_out').val(vehicle_accessiories_details.date_out || '');
        $('#viewcontractdt_in').val(contract.return_date || '');
        $('#viewcontractdt_contract_date').val(contract.agreement_date || '');
        
       $('#viewcontractcust_driver').val(contract.customer_driver_name || '');
        $('#viewcontract_agreement_status').html(typeof window.getContractStatusBadgeHtml === 'function' ? window.getContractStatusBadgeHtml(contract.agreement_status) : (contract.agreement_status || ''));
       
       $('#viewcontractcust_driver_contact_no').val(contract.customer_driver_contact_number || '');
        $('.driverclass').show(); 
     
        $('#viewcontractd_name').text(
            driverDetails.driver_name === 'Select Driver'
                ? ''
                : driverDetails.driver_name
        );
        $('#viewcontractd_mobile').text(driverDetails.driver_mobile);
        $('#viewcontractd_license_no').text(driverDetails.driver_license_no);
        $('#viewcontractd_license_issue_place').text(driverDetails.driver_license_issplace);
        $('#viewcontractd_licenseissueDate').text(driverDetails.driver_license_expdate);
        $('#viewcontractd_licenseexpiryDate').text(driverDetails.driver_license_expdate);
        let termsCondition = contract.terms_condition || '';
       fullEditorOnBody.root.innerHTML = termsCondition;
         if (
            contract.hirer_signature &&
            contract.hirer_signature.trim() !== ''
        ) {

            $('#latest_hirer_signature')
                .attr('src', contract.hirer_signature)
                .show();

            $('#no_hirer_signature')
                .hide();

        } else {

            $('#latest_hirer_signature')
                .hide();

            $('#no_hirer_signature')
                .show()
                .text('No Hirer Signature Applied');

        }

        $('#latest_hirer_name')
            .text(contract.hirer_name || '-');

        $('#latest_hirer_date')
            .text(contract.hirer_signature_date || '-');

        if (
            contract.delivered_signature &&
            contract.delivered_signature.trim() !== ''
        ) {

            $('#latest_delivery_signature')
                .attr('src', contract.delivered_signature)
                .show();

            $('#no_delivery_signature')
                .hide();

        }
        else {

            $('#latest_delivery_signature')
                .hide();

            $('#no_delivery_signature')
                .show()
                .text('No Delivered Signature Applied');

        }

        $('#latest_delivery_name')
            .text(contract.delivered_signatory || '-');

        $('#latest_delivery_date')
            .text(contract.delivered_signature_date || '-');
          if (
            contract.receiver_signature &&
            contract.receiver_signature.trim() !== ''
        ) {

            $('#latest_receiver_signature')
                .attr('src', contract.receiver_signature)
                .show();

            $('#no_receiver_signature')
                .hide();

        }else {

            $('#latest_receiver_signature')
                .hide();

            $('#no_receiver_signature')
                .show()
                .text('No Delivered Signature Applied');

        }

        $('#latest_receiver_name')
            .text(contract.receiver_name || '-');

        $('#latest_receiver_date')
            .text(contract.receiver_signature_datetime || '-');

    
$('#viewcontractcontractcustdriverdocpreview').empty();
 existingAttachments = {
    vehicles: []
};
 existingAttachments = JSON.parse(
    contract.customer_driver_attachments || '{"vehicles":[]}'
);

 bookingMaster = {
    vehicles: []
};
 carImageQueue = [];
if (
    existingAttachments.vehicles &&
    Array.isArray(existingAttachments.vehicles)
) {

    existingAttachments.vehicles.forEach(vehicle => {

         vehiclesObj = {
            documentName: vehicle.documentName || '',
            files: []
        };

        if (Array.isArray(vehicle.files)) {

            vehicle.files.forEach(fileUrl => {

                vehiclesObj.files.push(fileUrl);

                let previewSrc = getDocumentPreview(fileUrl);

                let id = 'db_' + Math.random().toString(36).substr(2, 9);

                let liHtml = `
                    <li
                        id="doc-${id}"
                        data-img="${fileUrl}"
                        data-file="${fileUrl}"
                        data-type="db"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="${vehicle.documentName}"
                        class="avatar avatar-lg pull-up position-relative">

                        <img class="rounded-circle vehicle-doc-preview"
                             src="${previewSrc}"
                             style="
                                width:70px;
                                height:70px;
                                object-fit:cover;
                                cursor:pointer;
                             " />
                    </li>
                `;

                $('#viewcontractcontractcustdriverdocpreview').append(liHtml);

            });
        }

        bookingMaster.vehicles.push(vehiclesObj);
    });
}
             $('#viewcontractpreview').empty();  
          existingVehicleImages = [];
          existingFileNames = [];
          uploadedFileNames = [];
         existingVehicleImages = JSON.parse(contract.vehicle_rentout_images || '[]');
        
        
         existingVehicleImages.forEach(img => {
             
        existingFileNames.push(img);
        let id = 'db_' + Math.random().toString(36).substr(2, 9);

        $('#viewcontractpreview').append(`
            <div class="position-relative" id="img-${id}" data-file="${img}">
                
                <img src="../uploads/rentvehicleImages/${img}" 
                     class="rounded border vehicle-preview-img"
                     data-id="${id}"
                      data-file="${img}"
                     style="width:80px;height:80px;object-fit:cover;cursor:pointer;">

                
            </div>
        `);
        
         });
        $('#viewcontractreturnpreview').empty();  
          existingVehicleImagesReturn = [];
          existingFileNamesReturn = [];
          uploadedFileNamesReturn = [];
         existingVehicleImagesReturn = JSON.parse(contract.vehicle_return_images || '[]');
        
        
         existingVehicleImagesReturn.forEach(img => {
             
        existingFileNamesReturn.push(img);
        let id = 'db_' + Math.random().toString(36).substr(2, 9);

        $('#viewcontractreturnpreview').append(`
            <div class="position-relative" id="img-${id}" data-file="${img}">
                
                <img src="../uploads/returntvehicleImages/${img}" 
                     class="rounded border vehicle-preview-img"
                     data-id="${id}"
                      data-file="${img}"
                     style="width:80px;height:80px;object-fit:cover;cursor:pointer;">

                
            </div>
        `);

    });

      listExtendedListviewcontract(data.contract.ids);
} 
  var viewcontractextensiontable;
function listExtendedListviewcontract(agreement_ids) 
{

    if ($.fn.DataTable.isDataTable('#contractviewcontractTable')) {
       $('#contractviewcontractTable').DataTable().destroy();
        $('#contractviewcontractTable tbody').empty();
    }
    
    
   viewcontractextensiontable = $('#contractviewcontractTable').DataTable({
    processing: true,
    serverSide: false,
    ajax: {
        url: '/ContractListController',
        type: 'POST',
        contentType: 'application/json',
        data: function () {

            return JSON.stringify({
                action: 'ListContractExtensionsReturn',
                  agreementid: agreement_ids
            });
        },
        dataSrc: 'data'
    },
     dom: 't',
    columns: [

       {
            data: null,
            orderable: false,
            searchable: false,
           
            render: function (data, type, row, meta) {
        
                return `
                    <div class="d-flex align-items-center gap-2">
        
                        <span>
                            ${meta.row + 1}
                        </span>
        
                        
                    </div>
                `;
            }
        },
 
       
        {
            data: 'extension_date_format'
        },
        {
            data: null,
            render: function (data, type, row) {
                return `
                        <div>
                            <strong><small>${row.from_date_format} - ${row.to_date_format}</small>
                         </strong>
                        </div>
                        `;
               
            }
        },
       
        {
            data: null,
            render: function (data, type, row) {
                return `
                        <div>
                            <strong>${row.service_name}</strong><br>
                            <small>${row.rate_type}</small><small>, Duration: ${row.duration}</small><br>
                         <small>Min Price: ${row.min_price}</small> , Qtn Ref: ${row.qtn_ref_no}</small>
                        </div>
                        `;
                
            }
        },
        {
            data: null,
            render: function (data, type, row) {
                return `
                        <div>
                            <strong>Total: ${row.total_amt}</strong><br>
                            <small>Unit Price: ${row.unit_price}</small><small>, VAT: ${row.duration}</small><br>
                            <small>${row.otp_details}</small>
                            
                        </div>
                        `;
                
            }
        },
       {
            data: 'booking_notes'
        }
    ]
});
    
    
}

   $('#contractviewcontractTable').on('draw.dt', function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));

    tooltipTriggerList.forEach(function (el) {
        new bootstrap.Tooltip(el);
    });
});
 $(document).on('click', '#viewcontractcontractcustdriverdocpreview li', function() {

    currentPreviewLi = $(this);

    let fileUrl = $(this).data('img');

    if (!fileUrl) return;

    let ext = fileUrl.split('.').pop().toLowerCase();

    let html = '';

    // IMAGE FILES
    if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {

        html = `<img src="${fileUrl}" class="img-fluid rounded" style="max-height:70vh;">`;
    }

    // PDF FILE
    else if (ext === 'pdf') {

        html = `<iframe src="${fileUrl}" width="100%" height="600px" style="border:none;"></iframe>`;
    }

    // DOC / EXCEL / PPT
    else if (['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'].includes(ext)) {

        html = `
        <iframe
            src="https://docs.google.com/gview?url=${encodeURIComponent(fileUrl)}&embedded=true"
            width="100%"
            height="600px"
            style="border:none;">
        </iframe>`;
    }

    // FALLBACK
    else {

        html = `
        <div class="alert alert-warning">
            Preview not available.
            <br>
            <a href="${fileUrl}" target="_blank" class="btn btn-primary mt-2">
                Download File
            </a>
        </div>`;
    }

    $('#filePreviewBody').html(html);

    $('#filePreviewModal').modal('show');
});         
});

</script>

   
  </body>
  
</html>
