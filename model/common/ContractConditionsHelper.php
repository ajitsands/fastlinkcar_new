<?php

class ContractConditionsHelper
{
    public static function ensureTable($pdo)
    {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS tbl_contract_conditions (
                ids INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
                company_id INT NOT NULL DEFAULT 1,
                label_en VARCHAR(500) NULL,
                label_ar VARCHAR(500) NULL,
                value_text VARCHAR(500) NULL,
                sort_order INT NOT NULL DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX idx_cc_company_sort (company_id, sort_order)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    public static function getDefaultConditions()
    {
        return [
            ['label_en' => 'Limit of KM Per Day',                  'label_ar' => 'الحد الأقصى للكيلومترات في اليوم',       'value_text' => '100 KM'],
            ['label_en' => 'Exceeding KM Every 500 KM',            'label_ar' => 'تعدي الكيلومتر لكل 500 كم',              'value_text' => 'BD 16.500/-'],
            ['label_en' => 'Less Fuel',                            'label_ar' => 'إرجاع السيارة بدون وقود',                'value_text' => 'BD 5/-'],
            ['label_en' => 'Deductible',                           'label_ar' => 'مبلغ التحمل',                            'value_text' => 'BD 200/-'],
            ['label_en' => 'Deductible under 25 year',             'label_ar' => 'مبلغ التحمل لعمر أقل من 25 سنة',         'value_text' => 'BD 500/-'],
            ['label_en' => 'Deductible under 2 years driving Exp', 'label_ar' => 'مبلغ التحمل لخبرة السياقة أقل من سنتين', 'value_text' => 'BD 500/-'],
            ['label_en' => 'Rent for Extra days',                  'label_ar' => 'مبلغ إيجار الأيام الإضافية',             'value_text' => '{EXTRA_DAY_RATE}'],
        ];
    }

    public static function getConditionsByCompany($pdo, $companyId, $seedIfEmpty = true)
    {
        self::ensureTable($pdo);
        $cid = max(1, (int)$companyId);

        $stmt = $pdo->prepare("SELECT ids, label_en, label_ar, value_text, sort_order FROM tbl_contract_conditions WHERE company_id = ? ORDER BY sort_order ASC, ids ASC");
        $stmt->execute([$cid]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($rows) && $seedIfEmpty) {
            $defaults = self::getDefaultConditions();
            $ins = $pdo->prepare("INSERT INTO tbl_contract_conditions (company_id, label_en, label_ar, value_text, sort_order) VALUES (?, ?, ?, ?, ?)");
            foreach ($defaults as $idx => $d) {
                $ins->execute([$cid, $d['label_en'], $d['label_ar'], $d['value_text'], $idx + 1]);
            }
            $stmt->execute([$cid]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return $rows;
    }

    public static function saveConditions($pdo, $companyId, $rows)
    {
        self::ensureTable($pdo);
        $cid = max(1, (int)$companyId);

        $pdo->beginTransaction();
        try {
            $del = $pdo->prepare("DELETE FROM tbl_contract_conditions WHERE company_id = ?");
            $del->execute([$cid]);

            if (is_array($rows) && !empty($rows)) {
                $ins = $pdo->prepare("INSERT INTO tbl_contract_conditions (company_id, label_en, label_ar, value_text, sort_order) VALUES (?, ?, ?, ?, ?)");
                $order = 1;
                foreach ($rows as $r) {
                    $en  = trim((string)($r['label_en'] ?? ''));
                    $ar  = trim((string)($r['label_ar'] ?? ''));
                    $val = trim((string)($r['value_text'] ?? ''));
                    if ($en === '' && $ar === '' && $val === '') {
                        continue;
                    }
                    $ins->execute([$cid, $en, $ar, $val, $order++]);
                }
            }
            $pdo->commit();
            return true;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}
