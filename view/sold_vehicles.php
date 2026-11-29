<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: /Logout");
    exit();
}
include ROOT_PATH . '/view/envinclude.php';
?>
<!doctype html>
<html
    lang="en"
    class="layout-navbar-fixed layout-menu-fixed layout-wide"
    dir="ltr"
    data-skin="default"
    data-bs-theme="light"
    data-assets-path="<?= $_ENV['BASE_URL'] ?>assets/"
    data-template="horizontal-menu-template-no-customizer">
<head>
    <?php include ROOT_PATH . '/view/templates/head.php'; ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" />
    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?>assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css" />
    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?>assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css" />
    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?>assets/vendor/libs/select2/select2.css" />
    <style>
        .sv-card {
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            background: #ffffff;
        }
        .sv-section-title {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #1b3d94;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }
        #soldVehiclesTable { font-size: 12.5px; }
        #soldVehiclesTable > thead > tr > th {
            background-color: #eef3fc !important;
            color: #1b3d94 !important;
            border-bottom: 2px solid #1b3d94 !important;
            font-weight: 600 !important;
            text-transform: uppercase !important;
            font-size: 0.76rem !important;
            white-space: nowrap;
        }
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
                        <!-- Page Header -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                            <div>
                                <h4 class="mb-0 fw-bold" style="color: #1b3d94;">
                                    <i class="ri-price-tag-3-line me-1"></i> Sold Vehicles
                                </h4>
                                <small class="text-muted">Record vehicle sales and manage sold fleet records</small>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-label-primary px-3 py-2" id="svTotalBadge">0 Sold</span>
                                <span class="badge bg-label-success px-3 py-2" id="svTotalAmountBadge">Total: 0.000 BHD</span>
                            </div>
                        </div>

                        <div class="row g-4">
                            <!-- Left: Sold Vehicle Form -->
                            <div class="col-12 col-lg-5">
                                <div class="card sv-card h-100">
                                    <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0 fw-bold" style="color: #1b3d94;">
                                            <i class="ri-car-line me-1"></i> Sold Vehicle Details
                                        </h5>
                                        <span class="badge bg-label-warning d-none" id="svEditBadge">Editing Sale</span>
                                    </div>
                                    <div class="card-body pt-3">
                                        <form id="soldVehicleForm">
                                            <input type="hidden" id="sv_sale_id" value="0">
                                            <input type="hidden" id="sv_vehicle_id" value="0">

                                            <div class="sv-section-title">Vehicle Information</div>
                                            <div class="row g-3 mb-3">
                                                <div class="col-12">
                                                    <label class="form-label form-label-sm fw-semibold mb-1">Vehicle No. <span class="text-danger">*</span></label>
                                                    <select id="sv_car_select" class="form-select select2" style="width:100%;">
                                                        <option value="">Select Vehicle No.</option>
                                                    </select>
                                                    <input type="text" id="sv_car_no_readonly" class="form-control bg-light d-none" readonly>
                                                </div>

                                                <div class="col-12 col-sm-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" id="sv_car_type" class="form-control bg-light" placeholder="Vehicle Type" readonly>
                                                        <label for="sv_car_type">Brand / Model</label>
                                                    </div>
                                                </div>

                                                <div class="col-6 col-sm-3">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" id="sv_model_year" class="form-control bg-light" placeholder="Year" readonly>
                                                        <label for="sv_model_year">Year</label>
                                                    </div>
                                                </div>

                                                <div class="col-6 col-sm-3">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" id="sv_car_color" class="form-control bg-light" placeholder="Color" readonly>
                                                        <label for="sv_car_color">Color</label>
                                                    </div>
                                                </div>

                                                <!-- Selected Vehicle Summary Card -->
                                                <div class="col-12 d-none" id="svSelectedVehicleCard">
                                                    <div class="p-2 rounded border d-flex align-items-center justify-content-between gap-2" style="background-color: #f4f7ff; border-color: #cfe0ff !important;">
                                                        <div class="d-flex align-items-center gap-2 min-w-0">
                                                            <img id="svCardImg" src="/uploads/vehicleImages/default.jpg" alt="Vehicle" class="rounded border flex-shrink-0" style="width: 58px; height: 46px; object-fit: cover; background: #fff;" onerror="this.src='/uploads/vehicleImages/default.jpg'">
                                                            <div class="min-w-0">
                                                                <div class="d-flex align-items-center gap-1 flex-wrap">
                                                                    <span class="fw-bold text-primary" id="svCardVehNo">-</span>
                                                                    <span class="badge rounded-pill" id="svCardStatusBadge" style="font-size: 10px;">Available</span>
                                                                </div>
                                                                <div class="small text-dark fw-semibold text-truncate" id="svCardModel">-</div>
                                                                <div class="text-muted" style="font-size: 11px;">
                                                                    <span id="svCardCategory">-</span> · Chassis: <strong id="svCardChassis">-</strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button type="button" id="svBtnVehicleProfile" class="btn btn-sm btn-outline-primary flex-shrink-0" title="View Full Vehicle Profile">
                                                            <i class="ri-user-search-line me-1"></i> Profile
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="sv-section-title">Sale &amp; Buyer Details</div>
                                            <div class="row g-3 mb-3">
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="date" id="sv_sale_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                                        <label for="sv_sale_date">Sale Date <span class="text-danger">*</span></label>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-sm-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="number" min="0" id="sv_mileage_km" class="form-control" placeholder="e.g. 85000">
                                                        <label for="sv_mileage_km">Current Mileage (km)</label>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-sm-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" id="sv_buyer_name" class="form-control" required placeholder="Buyer Name">
                                                        <label for="sv_buyer_name">Buyer Name <span class="text-danger">*</span></label>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-sm-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" id="sv_cpr_id" class="form-control" placeholder="CPR / CR / ID Number">
                                                        <label for="sv_cpr_id">CPR / ID Number</label>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-sm-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" id="sv_contact_mobile" class="form-control" placeholder="Mobile">
                                                        <label for="sv_contact_mobile">Contact Mobile</label>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-sm-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" id="sv_contact_phone" class="form-control" placeholder="Phone">
                                                        <label for="sv_contact_phone">Contact Phone</label>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-sm-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="email" id="sv_email" class="form-control" placeholder="Email">
                                                        <label for="sv_email">Email</label>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-sm-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="number" step="0.001" min="0" id="sv_sale_amount" class="form-control fw-bold" required placeholder="0.000">
                                                        <label for="sv_sale_amount">Sale Amount (BHD) <span class="text-danger">*</span></label>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="form-floating form-floating-outline">
                                                        <textarea id="sv_note" class="form-control" style="height: 76px;" placeholder="Remarks / Notes"></textarea>
                                                        <label for="sv_note">Remarks / Notes</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                                                <button type="button" class="btn btn-outline-secondary" id="btnCancelSale">
                                                    <i class="ri-refresh-line me-1"></i> Reset
                                                </button>
                                                <button type="submit" class="btn btn-primary" id="btnSaveSale">
                                                    <i class="ri-save-line me-1"></i> Save Sale
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Sold Vehicles List -->
                            <div class="col-12 col-lg-7">
                                <div class="card sv-card h-100">
                                    <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0 fw-bold" style="color: #1b3d94;">
                                            <i class="ri-list-check-2 me-1"></i> Sold Vehicles List
                                        </h5>
                                    </div>
                                    <div class="card-body pt-3">
                                        <div class="table-responsive">
                                            <table id="soldVehiclesTable" class="table table-hover table-bordered table-sm align-middle w-100">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center">#</th>
                                                        <th>Sale Date</th>
                                                        <th>Vehicle Details</th>
                                                        <th>Buyer / Contact</th>
                                                        <th class="text-end">Mileage</th>
                                                        <th class="text-end">Amount (BHD)</th>
                                                        <th class="text-center">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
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
        <div class="layout-overlay layout-menu-toggle"></div>
        <div class="drag-target"></div>
    </div>

    <?php include ROOT_PATH . '/view/templates/vehicles/vehicle_profile_modal.php'; ?>
    <?php include ROOT_PATH . '/view/templates/scripts.php'; ?>
    <script src="<?= $_ENV['BASE_URL'] ?>assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>
    <script src="<?= $_ENV['BASE_URL'] ?>assets/vendor/libs/select2/select2.js"></script>
    <script>
    (function() {
        let availableVehicles = [];
        let soldRows = [];
        let dt = null;

        function esc(s) {
            return String(s || '').replace(/[&<>"']/g, ch => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            }[ch]));
        }

        function fmtDate(val) {
            if (!val) return '-';
            const s = String(val).substring(0, 10);
            const p = s.split('-');
            if (p.length === 3 && p[0].length === 4) {
                const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                const mIdx = parseInt(p[1], 10) - 1;
                if (mIdx >= 0 && mIdx < 12) return `${p[2]} ${months[mIdx]} ${p[0]}`;
            }
            return s;
        }

        function notify(msg, type = 'success') {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: type === 'error' ? 'error' : 'success',
                    title: msg,
                    showConfirmButton: false,
                    timer: 2600
                });
            } else {
                alert(msg);
            }
        }

        function resetForm() {
            $('#sv_sale_id').val('0');
            $('#sv_vehicle_id').val('0');
            $('#sv_car_select').removeClass('d-none').val('').trigger('change');
            if ($('#sv_car_select').data('select2')) {
                $('#sv_car_select').next('.select2-container').show();
            }
            $('#sv_car_no_readonly').addClass('d-none').val('');
            $('#sv_car_type, #sv_model_year, #sv_car_color, #sv_mileage_km, #sv_buyer_name, #sv_cpr_id, #sv_contact_phone, #sv_contact_mobile, #sv_email, #sv_sale_amount, #sv_note').val('');
            $('#sv_sale_date').val(new Date().toISOString().slice(0, 10));
            $('#svSelectedVehicleCard').addClass('d-none');
            $('#svEditBadge').addClass('d-none');
            $('#btnSaveSale').html('<i class="ri-save-line me-1"></i> Save Sale');
        }

        function renderVehicleCard(v) {
            if (!v || !v.ids) {
                $('#svSelectedVehicleCard').addClass('d-none');
                return;
            }
            let imgs = [];
            try { imgs = JSON.parse(v.image_json || '[]') || []; } catch (e) {}
            if (!Array.isArray(imgs)) imgs = [];
            const validImg = imgs.find(x => x && x !== 'default.jpg');
            const imgSrc = validImg ? ('/uploads/vehicleImages/' + validImg) : '/uploads/vehicleImages/default.jpg';

            $('#svCardImg').attr('src', imgSrc);
            $('#svCardVehNo').text(v.vehicle_number || '-');
            $('#svCardModel').text([v.brand_name, v.model_names].filter(Boolean).join(' - ') || '-');
            $('#svCardCategory').text([v.category_name, v.vehicle_year, v.vehicle_color].filter(Boolean).join(' / ') || '-');
            $('#svCardChassis').text(v.chassis_number || 'N/A');

            const st = v.vehicle_status || 'Available';
            if (typeof window.applyVehicleStatusBadge === 'function') {
                window.applyVehicleStatusBadge('#svCardStatusBadge', st);
            } else {
                $('#svCardStatusBadge').attr('class', 'badge bg-label-primary rounded-pill').text(st);
            }
            $('#svBtnVehicleProfile').data('vehicle-id', v.ids);
            $('#svSelectedVehicleCard').removeClass('d-none');
        }

        function openVehicleProfile(vehicleId) {
            if (!vehicleId) return;
            $.ajax({
                url: '/AddVehicles',
                type: 'POST',
                dataType: 'json',
                contentType: 'application/json',
                data: JSON.stringify({ action: 'get_vehicle_profile', vehicle_id: vehicleId }),
                success: function(response) {
                    if (!response || !response.status || !response.data) {
                        notify('Could not load vehicle profile.', 'error');
                        return;
                    }
                    const v = response.data;
                    $('#vpVehicleNumber').text(v.vehicle_number || 'N/A');
                    $('#vpVehicleNumBody').text(v.vehicle_number || 'N/A');
                    $('#vpCategory').text(v.category_name || 'N/A');
                    $('#vpBrand').text(v.brand_name || 'N/A');
                    $('#vpModel').text(v.model_names || 'N/A');
                    $('#vpChassis').text(v.chassis_number || 'N/A');
                    $('#vpYear').text(v.vehicle_year || 'N/A');
                    $('#vpColor').text(v.vehicle_color || 'N/A');
                    $('#vpPurchaseDate').text(v.formatted_purchase_date || 'Not Set');
                    $('#vpNextInsurance').text(v.formatted_insurance_date || 'Not Set');
                    $('#vpNextPassing').text(v.formatted_passing_date || 'Not Set');
                    $('#vpRentoutDiv, #vpStaffDiv, #vpRemarksDiv').hide();
                    if (typeof window.applyVehicleStatusBadge === 'function') {
                        window.applyVehicleStatusBadge('#vpStatusBadge', v.vehicle_status);
                    } else {
                        $('#vpStatusBadge').attr('class', 'badge bg-label-primary').text(v.vehicle_status || 'Unknown');
                    }
                    $('#vpRegCompany').text(v.ownership_company || 'N/A');
                    if (v.is_outsourced === 'Yes') {
                        $('#vpOutsourceDiv').show();
                        $('#vpOutsourceCompany').text(v.outsourcing_company_name || 'N/A');
                    } else {
                        $('#vpOutsourceDiv').hide();
                    }
                    const od = v.other_details || {};
                    $('#vpFuelType').text(od.vehicleFuelType || 'N/A');
                    $('#vpGearType').text(od.vehicleGearType || 'N/A');
                    $('#vpPricingList').empty();
                    if (v.model_price_json) {
                        try {
                            const prices = JSON.parse(v.model_price_json) || [];
                            const groups = { Hour: [], Day: [], Week: [], Month: [], Year: [], Other: [] };
                            prices.forEach(p => {
                                if (p.amount !== undefined && p.amount !== null && String(p.amount).trim() !== '') {
                                    const itemLower = String(p.item || '').toLowerCase();
                                    let groupName = 'Other';
                                    if (itemLower.includes('hour')) groupName = 'Hour';
                                    else if (itemLower.includes('day')) groupName = 'Day';
                                    else if (itemLower.includes('week')) groupName = 'Week';
                                    else if (itemLower.includes('month')) groupName = 'Month';
                                    else if (itemLower.includes('year')) groupName = 'Year';

                                    let displayName = p.item || '';
                                    if (itemLower.includes('without driver')) displayName = 'W/O Driver';
                                    else if (itemLower.includes('with driver')) displayName = 'With Driver';
                                    groups[groupName].push({ name: displayName, amount: p.amount });
                                }
                            });
                            let html = '<div class="row g-2 w-100">';
                            let hasAny = false;
                            for (const [gName, items] of Object.entries(groups)) {
                                if (items.length > 0) {
                                    hasAny = true;
                                    html += `<div class="col-6"><div class="border rounded px-2 py-1 bg-lighter"><div class="text-center text-muted fw-bold border-bottom mb-1" style="font-size: 11px;">${esc(gName)}</div>`;
                                    items.forEach(i => {
                                        html += `<div class="d-flex justify-content-between align-items-center mb-1"><span class="text-muted" style="font-size: 11px;">${esc(i.name)}</span><strong class="text-success" style="font-size: 11px;">${Number(i.amount || 0).toFixed(3)} BHD</strong></div>`;
                                    });
                                    html += '</div></div>';
                                }
                            }
                            html += '</div>';
                            $('#vpPricingList').html(hasAny ? html : '<div class="text-muted small">No pricing configured.</div>');
                        } catch (e) {}
                    }
                    $('#vehicleProfileModal').modal('show');
                },
                error: function() {
                    notify('Error loading vehicle profile.', 'error');
                }
            });
        }

        $(document).on('click', '#svBtnVehicleProfile, .btn-sv-profile', function() {
            const vid = parseInt($(this).data('vehicle-id') || $('#sv_vehicle_id').val() || '0', 10);
            if (vid > 0) openVehicleProfile(vid);
        });

        function loadAvailableVehicles() {
            $.get('/SoldVehicleController', { action: 'list_available_vehicles' }, function(res) {
                if (!res || !res.status) return;
                availableVehicles = res.data || [];
                const $sel = $('#sv_car_select');
                if ($sel.data('select2')) $sel.select2('destroy');
                $sel.empty().append('<option value="">Select Vehicle No.</option>');
                availableVehicles.forEach(v => {
                    const label = `${v.vehicle_number} - ${v.brand_name ? v.brand_name + ' ' : ''}${v.model_names || ''} (${v.vehicle_status || 'Available'})`;
                    $sel.append(`<option value="${v.ids}">${esc(label)}</option>`);
                });
                $sel.select2({ placeholder: 'Select Vehicle No.', width: '100%' });
            }, 'json');
        }

        function loadSoldVehicles() {
            $.get('/SoldVehicleController', { action: 'list_sold_vehicles' }, function(res) {
                if (!res || !res.status) return;
                soldRows = res.data || [];
                const totalAmt = soldRows.reduce((s, r) => s + (parseFloat(r.sale_amount) || 0), 0);
                $('#svTotalBadge').text(`${soldRows.length} Sold`);
                $('#svTotalAmountBadge').text(`Total: ${totalAmt.toFixed(3)} BHD`);
                if (!dt) {
                    dt = $('#soldVehiclesTable').DataTable({
                        data: soldRows,
                        pageLength: 15,
                        order: [],
                        drawCallback: function() {
                            if (typeof window.applyVehicleStatusBadge === 'function') {
                                $('#soldVehiclesTable .sv-status-badge').each(function() {
                                    window.applyVehicleStatusBadge(this, 'Sale Out');
                                });
                            }
                        },
                        columns: [
                            { data: null, className: 'text-center', render: (d, t, r, m) => m.row + 1 },
                            { data: 'sale_date', className: 'text-nowrap', render: v => fmtDate(v) },
                            {
                                data: null,
                                render: r => `<div class="fw-bold text-primary">${esc(r.vehicle_number || '')} <span class="badge rounded-pill ms-1 sv-status-badge" style="font-size:10px;">Sale Out</span></div><small class="text-muted">${esc(r.car_type || '')} ${r.model_year ? '(' + esc(r.model_year) + ')' : ''}</small>`
                            },
                            {
                                data: null,
                                render: r => `<div class="fw-semibold">${esc(r.buyer_name || '')}</div><small class="text-muted">${esc(r.contact_mobile || r.contact_phone || r.cpr_id_number || '')}</small>`
                            },
                            { data: 'mileage_km', className: 'text-end', render: v => v !== null && v !== '' ? Number(v).toLocaleString() + ' km' : '-' },
                            { data: 'sale_amount', className: 'text-end fw-bold text-success', render: v => Number(v || 0).toFixed(3) },
                            {
                                data: null,
                                className: 'text-center text-nowrap',
                                orderable: false,
                                render: r => `
                                    <button type="button" class="btn btn-sm btn-icon text-info btn-sv-profile" data-vehicle-id="${r.vehicle_id}" title="Vehicle Profile"><i class="ri-car-line"></i></button>
                                    <button type="button" class="btn btn-sm btn-icon text-primary btn-sv-edit" data-id="${r.ids}" title="Edit"><i class="ri-edit-line"></i></button>
                                    <button type="button" class="btn btn-sm btn-icon text-danger btn-sv-revert" data-id="${r.ids}" title="Revert Sale"><i class="ri-arrow-go-back-line"></i></button>
                                `
                            }
                        ]
                    });
                } else {
                    dt.clear().rows.add(soldRows).draw();
                }
            }, 'json');
        }

        $('#sv_car_select').on('change', function() {
            const vid = parseInt($(this).val() || '0', 10);
            $('#sv_vehicle_id').val(vid);
            const v = availableVehicles.find(x => parseInt(x.ids, 10) === vid);
            if (!v) {
                if (parseInt($('#sv_sale_id').val() || '0', 10) === 0) {
                    $('#sv_car_type, #sv_model_year, #sv_car_color, #sv_mileage_km').val('');
                    $('#svSelectedVehicleCard').addClass('d-none');
                }
                return;
            }
            const cType = [v.brand_name, v.model_names].filter(Boolean).join(' - ');
            $('#sv_car_type').val(cType);
            $('#sv_model_year').val(v.vehicle_year || '');
            $('#sv_car_color').val(v.vehicle_color || '');
            $('#sv_mileage_km').val(v.mileage_km || '');
            renderVehicleCard(v);
        });

        $('#btnCancelSale').on('click', function() {
            resetForm();
        });

        $('#soldVehicleForm').on('submit', function(e) {
            e.preventDefault();
            const vid = parseInt($('#sv_vehicle_id').val() || '0', 10);
            if (vid <= 0) {
                notify('Please select a Car No.', 'error');
                return;
            }
            const payload = {
                action: 'save_sale',
                ids: parseInt($('#sv_sale_id').val() || '0', 10),
                vehicle_id: vid,
                sale_date: $('#sv_sale_date').val(),
                mileage_km: $('#sv_mileage_km').val(),
                buyer_name: $.trim($('#sv_buyer_name').val()),
                cpr_id_number: $.trim($('#sv_cpr_id').val()),
                contact_phone: $.trim($('#sv_contact_phone').val()),
                contact_mobile: $.trim($('#sv_contact_mobile').val()),
                email: $.trim($('#sv_email').val()),
                sale_amount: $('#sv_sale_amount').val(),
                note: $.trim($('#sv_note').val())
            };

            $.ajax({
                url: '/SoldVehicleController',
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(payload),
                success: function(res) {
                    if (res && res.status) {
                        notify(res.message || 'Saved successfully.', 'success');
                        resetForm();
                        loadAvailableVehicles();
                        loadSoldVehicles();
                    } else {
                        notify((res && res.message) || 'Failed to save.', 'error');
                    }
                },
                error: function() {
                    notify('Network error saving vehicle sale.', 'error');
                }
            });
        });

        $(document).on('click', '.btn-sv-edit', function() {
            const id = parseInt($(this).data('id'), 10);
            const r = soldRows.find(x => parseInt(x.ids, 10) === id);
            if (!r) return;

            $('#sv_sale_id').val(r.ids);
            $('#sv_vehicle_id').val(r.vehicle_id);
            if ($('#sv_car_select').data('select2')) {
                $('#sv_car_select').next('.select2-container').hide();
            }
            $('#sv_car_select').addClass('d-none');
            $('#sv_car_no_readonly').removeClass('d-none').val(r.vehicle_number || '');
            $('#sv_car_type').val(r.car_type || '');
            $('#sv_model_year').val(r.model_year || '');
            $('#sv_car_color').val(r.car_color || '');
            $('#sv_sale_date').val(String(r.sale_date || '').substring(0, 10));
            $('#sv_mileage_km').val(r.mileage_km || '');
            $('#sv_buyer_name').val(r.buyer_name || '');
            $('#sv_cpr_id').val(r.cpr_id_number || '');
            $('#sv_contact_phone').val(r.contact_phone || '');
            $('#sv_contact_mobile').val(r.contact_mobile || '');
            $('#sv_email').val(r.email || '');
            $('#sv_sale_amount').val(Number(r.sale_amount || 0).toFixed(3));
            $('#sv_note').val(r.note || '');
            $('#svEditBadge').removeClass('d-none');
            $('#btnSaveSale').html('<i class="ri-save-line me-1"></i> Update Sale');
            renderVehicleCard({
                ids: r.vehicle_id,
                vehicle_number: r.vehicle_number,
                brand_name: '',
                model_names: r.car_type || '',
                category_name: '',
                vehicle_year: r.model_year || '',
                vehicle_color: r.car_color || '',
                chassis_number: '',
                vehicle_status: 'Sale Out',
                image_json: '[]'
            });
        });

        $(document).on('click', '.btn-sv-revert', function() {
            const id = parseInt($(this).data('id'), 10);
            const doRevert = () => {
                $.ajax({
                    url: '/SoldVehicleController',
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({ action: 'delete_sale', ids: id }),
                    success: function(res) {
                        if (res && res.status) {
                            notify(res.message || 'Sale reverted.', 'success');
                            loadAvailableVehicles();
                            loadSoldVehicles();
                        } else {
                            notify((res && res.message) || 'Failed to revert sale.', 'error');
                        }
                    }
                });
            };
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Revert Vehicle Sale?',
                    text: 'This will remove the sale entry and restore the vehicle status to Available.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, revert'
                }).then(r => { if (r.isConfirmed) doRevert(); });
            } else if (confirm('Revert this sale and restore vehicle to Available?')) {
                doRevert();
            }
        });

        loadAvailableVehicles();
        loadSoldVehicles();
    })();
    </script>
</body>
</html>
