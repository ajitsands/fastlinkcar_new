<?php
$ccCompanies = [];
if (!empty($_SESSION['company_json'])) {
    $cArr = json_decode($_SESSION['company_json'], true);
    if (is_array($cArr)) {
        $ccCompanies = $cArr;
    }
}
if (empty($ccCompanies)) {
    $ccPdoObj = new CommonPDOModel();
    $ccRes = json_decode($ccPdoObj->ListFromTable("SELECT ids, company_name, company_code FROM tbl_company WHERE status = 'Active' ORDER BY ids ASC"), true);
    $ccCompanies = $ccRes['data'] ?? [];
}
?>
<!-- Contract Terms & Conditions Configurator Modal -->
<div class="modal fade" id="contractConditionsModal" tabindex="-1" aria-hidden="true" style="z-index: 10095 !important;">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header py-2 px-3" style="background: var(--brand-primary, #1b3d94); color: #fff;">
        <div class="d-flex align-items-center gap-2">
          <h6 class="modal-title mb-0 fw-bold text-white">
            <i class="ri-list-settings-line me-1"></i> Contract Terms &amp; Conditions Configurator
          </h6>
          <span class="badge bg-white text-primary fw-bold" id="cc_count_badge">0 Conditions</span>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 p-2 rounded border" style="background-color: var(--brand-tint, #f4f7ff); border-color: var(--brand-border-subtle, #cfe0ff) !important;">
          <div class="d-flex flex-wrap align-items-center gap-2">
            <label for="cc_company_id" class="form-label mb-0 fw-semibold small text-nowrap">Company:</label>
            <select id="cc_company_id" class="form-select form-select-sm" style="min-width: 210px; width: auto;">
              <?php foreach ($ccCompanies as $comp): ?>
                <option value="<?= htmlspecialchars($comp['ids']) ?>">
                  <?= htmlspecialchars($comp['company_name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <div class="input-group input-group-sm" style="width: 220px;">
              <span class="input-group-text bg-white"><i class="ri-search-line"></i></span>
              <input type="text" id="cc_search_input" class="form-control" placeholder="Filter conditions...">
            </div>
          </div>
          <button type="button" class="btn btn-sm btn-success text-nowrap" id="btnAddConditionRow">
            <i class="ri-add-line me-1"></i> Add Condition
          </button>
        </div>

        <div class="alert alert-info py-2 px-3 small mb-3 d-flex align-items-center gap-2">
          <i class="ri-information-line fs-5"></i>
          <div>
            Configure contract conditions in <strong>English</strong>, <strong>Arabic</strong>, or both (leave either language blank if not needed).
            Click <code>{EXTRA_DAY_RATE}</code> on any row to insert the contract's daily extra rate automatically.
          </div>
        </div>

        <div id="ccConditionsContainer" class="d-flex flex-column gap-2">
          <div class="text-center text-muted py-4">Loading conditions...</div>
        </div>
      </div>
      <div class="modal-footer justify-content-between py-2 px-3">
        <div class="d-flex align-items-center gap-2">
          <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-sm btn-outline-success" id="btnAddConditionRowBottom">
            <i class="ri-add-line me-1"></i> Add Condition
          </button>
        </div>
        <button type="button" class="btn btn-sm btn-primary px-3" id="btnSaveContractConditions">
          <i class="ri-save-line me-1"></i> Save Conditions
        </button>
      </div>
    </div>
  </div>
</div>
