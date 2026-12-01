<?php
// Fetch allowed companies based on user session
$loggedInCompanyId = strval($_SESSION['company_id'] ?? '1');
$userCompanyIds = [$loggedInCompanyId];
if (!empty($_SESSION['company_json'])) {
    $cArr = json_decode($_SESSION['company_json'], true);
    if (is_array($cArr)) {
        foreach ($cArr as $c) {
            if (!empty($c['ids'])) {
                $userCompanyIds[] = strval($c['ids']);
            }
        }
    }
}
$userCompanyIds = array_unique($userCompanyIds);
$allowedCompanies = [];

$pdoObj = new CommonPDOModel();
if (in_array($_SESSION['role_name'] ?? '', ['Super Admin', 'Administrator']) || ($_SESSION['role_id'] ?? 0) == 3 || ($_SESSION['role_id'] ?? 0) == 1) {
    // Super admin/admin sees all
    $sqlComp = "SELECT ids, company_name, company_code FROM tbl_company WHERE status='Active' ORDER BY ids ASC";
    $compRes = $pdoObj->ListFromTable($sqlComp);
    $allowedCompanies = json_decode($compRes, true)['data'] ?? [];
} else {
    $idListStr = implode("','", array_map('addslashes', $userCompanyIds));
    $sqlComp = "SELECT ids, company_name, company_code FROM tbl_company WHERE status='Active' AND ids IN ('{$idListStr}') ORDER BY ids ASC";
    $compRes = $pdoObj->ListFromTable($sqlComp);
    $allowedCompanies = json_decode($compRes, true)['data'] ?? [];
}

// Select the first company by default or logged in company
$defaultCompanyId = !empty($allowedCompanies) ? $allowedCompanies[0]['ids'] : $loggedInCompanyId;
$isMultiCompany = count($allowedCompanies) > 1;
?>
<div class="container-fluid px-2 mt-0">

  <div class="bs-stepper wizard-modern wizard-modern-example mt-0 rw-single-page" id="reservationWizard" style="background: transparent; box-shadow: none;">
    <!-- Wizard Header -->
    <div class="bs-stepper-header">
      <!-- Step 1 -->
      <div class="step active" data-target="#step-booking-type">
        <button type="button" class="step-trigger">
          <span class="bs-stepper-circle"><i class="icon-base ri ri-check-line"></i></span>
          <span class="bs-stepper-label">
            <span class="bs-stepper-number">01</span>
            <span class="d-flex flex-column ms-2">
              <span class="bs-stepper-title">Booking Type</span>
              <span class="bs-stepper-subtitle">Select Customer</span>
            </span>
          </span>
        </button>
      </div>
      <div class="line"></div>
      <!-- Step 2 -->
      <div class="step" data-target="#step-booking-details">
        <button type="button" class="step-trigger">
          <span class="bs-stepper-circle"><i class="icon-base ri ri-check-line"></i></span>
          <span class="bs-stepper-label">
            <span class="bs-stepper-number">02</span>
            <span class="d-flex flex-column ms-2">
              <span class="bs-stepper-title">Booking Details</span>
              <span class="bs-stepper-subtitle">Setup dates & prices</span>
            </span>
          </span>
        </button>
      </div>
      <div class="line"></div>
      <!-- Step 3 -->
      <div class="step" data-target="#step-vehicle-selection">
        <button type="button" class="step-trigger">
          <span class="bs-stepper-circle"><i class="icon-base ri ri-check-line"></i></span>
          <span class="bs-stepper-label">
            <span class="bs-stepper-number">03</span>
            <span class="d-flex flex-column ms-2">
              <span class="bs-stepper-title">Vehicle Selection</span>
              <span class="bs-stepper-subtitle">Check availability</span>
            </span>
          </span>
        </button>
      </div>
    </div>

    <!-- Wizard Content -->
    <div class="bs-stepper-content p-0">
      <form onSubmit="return false">

        <!-- Section 1: Company & Customer -->
        <div id="step-booking-type" class="content active dstepper-block">
          <div class="card shadow-sm border mb-3">
            <div class="card-header py-2 px-3 d-flex align-items-center" style="background-color: var(--brand-tint, #f4f7ff); border-bottom: 1px solid var(--brand-border-subtle, #cfe0ff);">
              <h6 class="mb-0 fw-bold" style="color: var(--brand-primary, #1b3d94);">
                <i class="ri-user-settings-line me-1"></i> 1. Company &amp; Customer
              </h6>
            </div>
            <div class="card-body p-3">
              <div class="row g-3">
                <div class="col-12 col-lg-5">
                  <div class="card mb-0 shadow-none border h-100">
                    <div class="card-header py-2 px-3 fw-semibold small" style="background-color: var(--brand-tint, #f4f7ff); border-bottom: 1px solid var(--brand-border-subtle, #cfe0ff);">1. Company, Customer &amp; Booking Type</div>
                    <div class="card-body p-3 d-flex flex-column gap-3">
                      <div>
                        <label class="form-label small fw-semibold mb-1">Registration Company</label>
                        <select id="reservationCompanySelect" class="form-select form-select-sm" <?= !$isMultiCompany ? 'disabled' : '' ?>>
                          <?php foreach($allowedCompanies as $comp): ?>
                            <option value="<?= $comp['ids'] ?>" data-code="<?= htmlspecialchars($comp['company_code']) ?>" <?= $comp['ids'] == $defaultCompanyId ? 'selected' : '' ?>>
                              <?= htmlspecialchars($comp['company_name']) ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                      </div>

                      <div id="directSection">
                        <label class="form-label small fw-semibold mb-1">Search Customer</label>
                        <div class="d-flex align-items-stretch gap-2">
                          <div class="flex-grow-1" style="min-width:0;">
                            <select id="selectCustomerFromSelect2" name="customer_name" class="select2 form-select form-select-sm" data-allow-clear="true" style="width:100%"></select>
                          </div>
                          <button type="button" id="addCustomerBtn" class="btn btn-sm btn-primary d-flex align-items-center justify-content-center px-3" title="Add New Customer">
                            <i class="ri ri-user-add-line" style="font-size:18px;"></i>
                          </button>
                        </div>
                      </div>

                      <div>
                        <label class="form-label small fw-semibold mb-1">Booking Type</label>
                        <select id="bookingTypeMain" class="form-select form-select-sm">
                          <option value="direct" selected>Direct Booking</option>
                          <option value="quotation">Against Quotation</option>
                        </select>
                      </div>

                      <!-- QUOTATION SECTION -->
                      <div id="quotationSection" class="d-none">
                        <label class="form-label small fw-semibold mb-1">Approved Quotation</label>
                        <div class="d-flex align-items-stretch gap-2">
                          <div class="flex-grow-1" style="min-width:0;">
                            <select id="approvedQuotationSelect" class="form-select form-select-sm" data-allow-clear="true" style="width:100%">
                              <option value="">Select Approved Quotation...</option>
                            </select>
                          </div>
                          <button type="button" id="btnViewQuotationDetails" class="btn btn-sm btn-primary text-nowrap px-3" disabled>
                            <i class="ri-eye-line me-1"></i> View Details
                          </button>
                        </div>
                        <div id="quotationSummaryBanner" class="mt-2 bg-light border rounded px-3 py-2 text-center text-muted small">
                          Select an approved quotation and click View Details to load a line item
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-lg-7">
                  <!-- CUSTOMER DETAILS -->
                  <div class="card mb-0 shadow-none border h-100">
                    <div class="card-header py-2 px-3 fw-semibold small" style="background-color: var(--brand-tint, #f4f7ff); border-bottom: 1px solid var(--brand-border-subtle, #cfe0ff);">Customer Information</div>
                    <div class="card-body p-3">
                      <input type="hidden" id="customer_code" name="customer_code">
                      <div class="row g-2">
                        <div class="col-12 col-md-4">
                          <label class="form-label small">ID - CPR Number <span class="text-danger">*</span></label>
                          <input type="text" class="form-control form-control-sm" id="customercprcr" placeholder="ID - CPR Number">
                        </div>
                        <div class="col-12 col-md-4">
                          <label class="form-label small">Customer Name</label>
                          <input type="text" class="form-control form-control-sm" id="customerName" placeholder="Customer Name" readonly>
                        </div>
                        <div class="col-12 col-md-4">
                          <label class="form-label small">Nationality</label>
                          <input type="text" class="form-control form-control-sm" id="customerNationality" placeholder="Nationality" readonly>
                        </div>
                        <div class="col-12 col-md-4">
                          <label class="form-label small">Licence No.</label>
                          <input type="text" class="form-control form-control-sm" id="customerLicenseNo" placeholder="Licence No." readonly>
                        </div>
                        <div class="col-12 col-md-4">
                          <label class="form-label small">Issue Place</label>
                          <input type="text" class="form-control form-control-sm" id="customerLicenseIssuePlace" placeholder="Issue Place" readonly>
                        </div>
                        <div class="col-12 col-md-4">
                          <label class="form-label small">Expire Date</label>
                          <input type="date" class="form-control form-control-sm" id="customerLicenseExpiry" readonly>
                        </div>
                        <div class="col-12 col-md-4">
                          <label class="form-label small">Mobile</label>
                          <input type="text" class="form-control form-control-sm" id="customerPhone" placeholder="Mobile">
                        </div>
                        <div class="col-12 col-md-4">
                          <label class="form-label small">Telephone</label>
                          <input type="text" class="form-control form-control-sm" id="customerTelephone" placeholder="Telephone" readonly>
                        </div>
                        <div class="col-12 col-md-4">
                          <label class="form-label small">Customer Account <span class="text-danger">*</span></label>
                          <select class="form-select form-select-sm" id="customerAccountId">
                            <option value="">Select a Customer Account</option>
                          </select>
                        </div>
                        <div class="col-12 col-md-4">
                          <label class="form-label small">Email</label>
                          <input type="email" class="form-control form-control-sm" id="customerEmail" placeholder="Email">
                        </div>
                        <div class="col-12 col-md-4">
                          <label class="form-label small">Attention</label>
                          <input type="text" class="form-control form-control-sm" id="customerAttention" placeholder="Attention">
                        </div>
                        <div class="col-12 col-md-4">
                          <label class="form-label small">Address</label>
                          <input type="text" class="form-control form-control-sm" id="customerAddress" placeholder="Address">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Section 2: Booking Details -->
        <div id="step-booking-details" class="content active dstepper-block">
          <div class="card shadow-sm border mb-3">
            <div class="card-header py-2 px-3 d-flex justify-content-between align-items-center" style="background-color: var(--brand-tint, #f4f7ff); border-bottom: 1px solid var(--brand-border-subtle, #cfe0ff);">
              <h6 class="mb-0 fw-bold" style="color: var(--brand-primary, #1b3d94);">
                <i class="ri-file-list-2-line me-1"></i> 2. Booking Details
              </h6>
              <span class="badge fw-bold" style="background-color: var(--brand-primary, #1b3d94); color: #fff;">
                Total: <span id="lineTotal">0.000</span>
              </span>
            </div>
            <div class="card-body p-3">
              <input type="hidden" id="quotationRef">
              <input type="hidden" id="ModelRef" class="watch-field">

              <div class="row g-2 mb-2">
                <div class="col-12 col-md-4">
                  <label class="form-label small">Vehicle Model</label>
                  <div id="dropdownContainer" class="w-100"></div>
                </div>
                <div class="col-12 col-md-4">
                  <label class="form-label small">From Date</label>
                  <input type="text" class="from_datetime form-control form-control-sm watch-field datetime_col" placeholder="DD-MM-YYYY HH:mm" maxlength="16">
                </div>
                <div class="col-12 col-md-4">
                  <label class="form-label small">To Date</label>
                  <input type="text" class="to_datetime form-control form-control-sm watch-field datetime_col" placeholder="DD-MM-YYYY HH:mm" maxlength="16">
                </div>
              </div>

              <div class="row g-2 mb-2">
                <div class="col-12 col-md-3">
                  <label class="form-label small">Type</label>
                  <select class="rate_type form-control form-control-sm watch-field">
                    <option value="0">Select</option>
                    <option value="hour">Hourly</option>
                    <option value="day">Daily</option>
                    <option value="week">Weekly</option>
                    <option value="month">Monthly</option>
                  </select>
                </div>
                <div class="col-12 col-md-3">
                  <label class="form-label small">Service</label>
                  <select class="service form-control form-control-sm watch-field">
                    <option value="0">Select Service</option>
                    <option value="1" data-id="10">Rental Without Driver</option>
                    <option value="2" data-id="0">Rental With Driver</option>
                  </select>
                </div>
                <div class="col-6 col-md-2">
                  <label class="form-label small">Duration</label>
                  <input type="number" class="duration nav form-control form-control-sm" value="0">
                </div>
                <div class="col-6 col-md-2">
                  <label class="form-label small">Unit Price</label>
                  <div style="position:relative;">
                    <span class="min-price-text badge bg-danger" style="position:absolute; top:-8px; right:8px; font-size:10px; z-index:2;">Min: 0.000</span>
                    <input type="number" step="0.001" min="0" class="price nav form-control form-control-sm" value="0" style="padding-top:12px;">
                  </div>
                  <input type="hidden" class="minprice nav form-control">
                </div>
                <div class="col-12 col-md-2">
                  <label class="form-label small">VAT %</label>
                  <input type="number" class="vat nav form-control form-control-sm" value="10">
                </div>
              </div>

              <div class="row g-2">
                <div class="col-12">
                  <label class="form-label small">Booking Notes</label>
                  <textarea id="booking_notes" class="form-control form-control-sm" rows="2" placeholder="Booking notes if any..."></textarea>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Section 3: Vehicle Selection -->
        <div id="step-vehicle-selection" class="content active dstepper-block">
          <div class="card shadow-sm border mb-3">
            <div class="card-header py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2" style="background-color: var(--brand-tint, #f4f7ff); border-bottom: 1px solid var(--brand-border-subtle, #cfe0ff);">
              <h6 class="mb-0 fw-bold" style="color: var(--brand-primary, #1b3d94);">
                <i class="ri-car-line me-1"></i> 3. Vehicle Selection <small class="fw-normal text-muted">(Available &amp; Parking)</small>
              </h6>
              <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="input-group input-group-sm" style="width: 240px;">
                  <input type="text" id="vehicleSearch" class="form-control" placeholder="Search by vehicle no...">
                  <button class="btn btn-primary" type="button" id="btnSearchVehicle">
                    <i class="ri ri-search-line"></i>
                  </button>
                  <button class="btn btn-success d-none" type="button" id="btnCheckAvailability" data-bs-toggle="tooltip" data-bs-placement="top" title="Check Availability">
                    <i class="ri ri-checkbox-circle-line"></i>
                  </button>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary text-nowrap" id="btnShowAllModels">
                  <i class="ri-car-line me-1"></i> Show All Models
                </button>
              </div>
            </div>
            <div class="card-body p-3 vehicle-scroll">
              <div class="row g-2" id="vehicleContainer"></div>
            </div>
          </div>
          <button type="button" class="btn btn-success btn-submit d-none" id="proceedSelectedVehicles">Submit Reservation</button>
        </div>

      </form>
    </div>
  </div>
</div>

<!-- Quotation Details & Line Items Modal -->
<div class="modal fade" id="quotationItemsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header py-2 px-3" style="background-color: var(--brand-tint, #f4f7ff); border-bottom: 1px solid var(--brand-border-subtle, #cfe0ff);">
        <h6 class="modal-title fw-bold mb-0" style="color: var(--brand-primary, #1b3d94);">
          <i class="ri-file-list-3-line me-1"></i> Approved Quotation Details <span id="qtnModalNoBadge" class="badge bg-primary ms-2"></span>
        </h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-3">
        <div id="qtnModalHeaderInfo" class="border rounded p-2 px-3 mb-3 bg-light small"></div>
        <div class="table-responsive">
          <table class="table table-sm table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width:45px;">#</th>
                <th>Vehicle Model / Item</th>
                <th>Service &amp; Rate Type</th>
                <th>Period</th>
                <th class="text-center">Duration</th>
                <th class="text-end">Unit Price</th>
                <th class="text-center">VAT %</th>
                <th class="text-center" style="width:100px;">Action</th>
              </tr>
            </thead>
            <tbody id="qtnModalItemsBody"></tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer py-2 px-3">
        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
