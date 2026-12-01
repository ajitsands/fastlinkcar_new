(function () {
    function escCC(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;')
            .replace(/>/g, '&gt;').replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function updateConditionIndices() {
        const $cards = $('#ccConditionsContainer .cc-card');
        const total = $cards.length;
        $cards.each(function (idx) {
            const $c = $(this);
            $c.find('.cc-sl').text('#' + (idx + 1));
            $c.find('.cc-move-up').prop('disabled', idx === 0);
            $c.find('.cc-move-down').prop('disabled', idx === total - 1);
        });
        $('#cc_count_badge').text(total + ' ' + (total === 1 ? 'Condition' : 'Conditions'));
    }

    function buildConditionCardHtml(idx, row) {
        const en = escCC(row.label_en || '');
        const ar = escCC(row.label_ar || '');
        const val = escCC(row.value_text || '');
        const previewTitle = escCC((row.label_en || '').trim() || 'New Condition');
        return `
            <div class="card border shadow-none cc-card" style="border-color: var(--brand-border-subtle, #cfe0ff) !important;">
                <div class="card-header py-1 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2" style="background-color: var(--brand-tint, #f4f7ff); border-bottom: 1px solid var(--brand-border-subtle, #cfe0ff);">
                    <div class="d-flex align-items-center gap-2 text-truncate" style="max-width: 65%;">
                        <span class="badge bg-primary cc-sl">#${idx + 1}</span>
                        <span class="fw-semibold small text-truncate cc-title-preview">${previewTitle}</span>
                    </div>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary cc-move-up" title="Move Up">
                            <i class="ri-arrow-up-s-line"></i> Up
                        </button>
                        <button type="button" class="btn btn-outline-secondary cc-move-down" title="Move Down">
                            <i class="ri-arrow-down-s-line"></i> Down
                        </button>
                        <button type="button" class="btn btn-outline-danger cc-delete" title="Delete Condition">
                            <i class="ri-delete-bin-line"></i> Delete
                        </button>
                    </div>
                </div>
                <div class="card-body p-2 px-3">
                    <div class="row g-2 align-items-start">
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold mb-1">Condition (English)</label>
                            <textarea rows="2" class="form-control form-control-sm cc-en" placeholder="English condition...">${en}</textarea>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold mb-1">Condition (Arabic / عربي)</label>
                            <textarea rows="2" class="form-control form-control-sm cc-ar text-end" dir="rtl" placeholder="الشرط بالعربية...">${ar}</textarea>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold mb-1">Value / Rate</label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control cc-val" value="${val}" placeholder="Value or {EXTRA_DAY_RATE}">
                                <button type="button" class="btn btn-outline-primary cc-insert-extra-rate" title="Insert {EXTRA_DAY_RATE}">
                                    {EXTRA_DAY_RATE}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    function loadContractConditions(companyId) {
        $('#ccConditionsContainer').html('<div class="text-center text-muted py-4">Loading conditions...</div>');
        $.post('/VehicleStatusController', {
            action: 'get_contract_conditions',
            company_id: companyId
        }, function (res) {
            const d = (typeof res === 'string') ? JSON.parse(res) : res;
            const rows = (d && Array.isArray(d.data)) ? d.data : [];
            if (!rows.length) {
                $('#ccConditionsContainer').html('<div class="text-center text-muted py-4 cc-empty">No conditions configured. Click "+ Add Condition" to add one.</div>');
                updateConditionIndices();
                return;
            }
            $('#ccConditionsContainer').html(rows.map((r, i) => buildConditionCardHtml(i, r)).join(''));
            updateConditionIndices();
        }, 'json').fail(function () {
            $('#ccConditionsContainer').html('<div class="text-center text-danger py-4">Failed to load conditions.</div>');
        });
    }

    $(document).on('click', '#btnOpenContractConditions', function () {
        const activeComp = $('#reservationCompanySelect').val()
            || $('#companySelect').val()
            || $('#filter_company').val()
            || $('#cc_company_id option:first').val()
            || '1';
        if ($('#cc_company_id option[value="' + activeComp + '"]').length) {
            $('#cc_company_id').val(activeComp);
        } else {
            $('#cc_company_id').prop('selectedIndex', 0);
        }
        loadContractConditions($('#cc_company_id').val() || '1');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('contractConditionsModal')).show();
    });

    $(document).on('change', '#cc_company_id', function () {
        loadContractConditions($(this).val());
    });

    $(document).on('input', '#ccConditionsContainer .cc-en', function () {
        const txt = $.trim($(this).val());
        $(this).closest('.cc-card').find('.cc-title-preview').text(txt || 'New Condition');
    });

    $(document).on('input', '#cc_search_input', function () {
        const term = ($(this).val() || '').toLowerCase().trim();
        $('#ccConditionsContainer .cc-card').each(function () {
            const $c = $(this);
            const hay = (
                ($c.find('.cc-en').val() || '') + ' ' +
                ($c.find('.cc-ar').val() || '') + ' ' +
                ($c.find('.cc-val').val() || '')
            ).toLowerCase();
            $c.toggle(!term || hay.indexOf(term) !== -1);
        });
    });

    $(document).on('click', '#btnAddConditionRow, #btnAddConditionRowBottom', function () {
        $('#cc_search_input').val('').trigger('input');
        $('#ccConditionsContainer .cc-empty').remove();
        const idx = $('#ccConditionsContainer .cc-card').length;
        $('#ccConditionsContainer').append(buildConditionCardHtml(idx, { label_en: '', label_ar: '', value_text: '' }));
        updateConditionIndices();
        const $last = $('#ccConditionsContainer .cc-card:last');
        if ($last.length && $last[0].scrollIntoView) {
            $last[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
        $last.find('.cc-en').focus();
    });

    $(document).on('click', '.cc-insert-extra-rate', function () {
        $(this).closest('.input-group').find('.cc-val').val('{EXTRA_DAY_RATE}').focus();
    });

    $(document).on('click', '.cc-move-up', function () {
        const $card = $(this).closest('.cc-card');
        const $prev = $card.prev('.cc-card');
        if ($prev.length) {
            $card.insertBefore($prev);
            updateConditionIndices();
        }
    });

    $(document).on('click', '.cc-move-down', function () {
        const $card = $(this).closest('.cc-card');
        const $next = $card.next('.cc-card');
        if ($next.length) {
            $card.insertAfter($next);
            updateConditionIndices();
        }
    });

    $(document).on('click', '.cc-delete', function () {
        $(this).closest('.cc-card').remove();
        updateConditionIndices();
        if (!$('#ccConditionsContainer .cc-card').length) {
            $('#ccConditionsContainer').html('<div class="text-center text-muted py-4 cc-empty">No conditions configured. Click "+ Add Condition" to add one.</div>');
        }
    });

    $(document).on('click', '#btnSaveContractConditions', function () {
        const $btn = $(this);
        const companyId = $('#cc_company_id').val() || '1';
        const rows = [];
        $('#ccConditionsContainer .cc-card').each(function () {
            const en = $.trim($(this).find('.cc-en').val());
            const ar = $.trim($(this).find('.cc-ar').val());
            const val = $.trim($(this).find('.cc-val').val());
            if (en !== '' || ar !== '' || val !== '') {
                rows.push({ label_en: en, label_ar: ar, value_text: val });
            }
        });

        $btn.prop('disabled', true);
        $.post('/VehicleStatusController', {
            action: 'save_contract_conditions',
            company_id: companyId,
            conditions: JSON.stringify(rows)
        }, function (res) {
            $btn.prop('disabled', false);
            const d = (typeof res === 'string') ? JSON.parse(res) : res;
            if (d && d.status) {
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: d.message || 'Conditions saved.', showConfirmButton: false, timer: 2500 });
                const inst = bootstrap.Modal.getInstance(document.getElementById('contractConditionsModal'));
                if (inst) inst.hide();
            } else {
                Swal.fire('Error', (d && d.message) ? d.message : 'Failed to save conditions.', 'error');
            }
        }, 'json').fail(function () {
            $btn.prop('disabled', false);
            Swal.fire('Error', 'Network error saving conditions.', 'error');
        });
    });
})();
