<?php
header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once ROOT_PATH . '/__db.php';
require_once ROOT_PATH . '/pdf/print_settings_helper.php';

class PrintFormatMasterController
{
    private $pdo;
    private $companyId;
    private $userId;

    public function __construct()
    {
        $this->pdo = getPDO();
        $reqCompId = $_POST['company_id'] ?? $_GET['company_id'] ?? null;
        $this->companyId = !empty($reqCompId) ? (int)$reqCompId : (!empty($_SESSION['company_id']) ? (int)$_SESSION['company_id'] : 1);
        $this->userId = !empty($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 1;

        try {
            $chkSeal = $this->pdo->query("SHOW COLUMNS FROM tbl_print_settings LIKE 'seal_signature_path'");
            if ($chkSeal && $chkSeal->rowCount() == 0) {
                $this->pdo->exec("ALTER TABLE tbl_print_settings ADD COLUMN seal_signature_path VARCHAR(500) NULL");
            }
            $chkSig = $this->pdo->query("SHOW COLUMNS FROM tbl_print_settings LIKE 'signature_path'");
            if ($chkSig && $chkSig->rowCount() == 0) {
                $this->pdo->exec("ALTER TABLE tbl_print_settings ADD COLUMN signature_path VARCHAR(500) NULL");
            }
        } catch (Throwable $ignore) {}

        $action = $_POST['action'] ?? $_GET['action'] ?? null;
        if ($action === null) {
            $rawInput = file_get_contents('php://input');
            $json = json_decode($rawInput, true);
            if (is_array($json)) {
                $action = $json['action'] ?? null;
                if (!empty($json['company_id'])) {
                    $this->companyId = (int)$json['company_id'];
                }
            }
        }

        if ($action === 'get_settings') {
            $this->getSettings();
        } elseif ($action === 'save_settings') {
            $this->saveSettings();
        } elseif ($action === 'save_seal') {
            $this->saveSealOnly();
        } elseif ($action === 'reset_logo') {
            $this->resetLogo();
        } elseif ($action === 'remove_seal') {
            $this->removeSeal();
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
        }
    }

    private function getSettings()
    {
        try {
            $settings = getPrintSettings($this->pdo, $this->companyId);
            echo json_encode(['status' => 'success', 'data' => $settings]);
        } catch (Throwable $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    private function saveSettings()
    {
        try {
            $current = getPrintSettings($this->pdo, $this->companyId);

            $companyName    = array_key_exists('company_name', $_POST) ? trim($_POST['company_name']) : ($current['company_name'] ?? 'FAST LINK');
            $companyNameAr  = array_key_exists('company_name_ar', $_POST) ? trim($_POST['company_name_ar']) : ($current['company_name_ar'] ?? '');
            $headerSubtitle = array_key_exists('header_subtitle', $_POST) ? trim($_POST['header_subtitle']) : ($current['header_subtitle'] ?? '');
            $headerAddress  = array_key_exists('header_address', $_POST) ? trim($_POST['header_address']) : ($current['header_address'] ?? '');
            $headerPhone    = array_key_exists('header_phone', $_POST) ? trim($_POST['header_phone']) : ($current['header_phone'] ?? '');
            $headerEmail    = array_key_exists('header_email', $_POST) ? trim($_POST['header_email']) : ($current['header_email'] ?? '');
            $headerWebsite  = array_key_exists('header_website', $_POST) ? trim($_POST['header_website']) : ($current['header_website'] ?? '');
            $showLogo       = array_key_exists('show_logo', $_POST) ? (!empty($_POST['show_logo']) ? 1 : 0) : (int)($current['show_logo'] ?? 1);
            $logoWidth      = array_key_exists('logo_width', $_POST) ? max(60, min(260, (int)$_POST['logo_width'])) : max(60, min(260, (int)($current['logo_width'] ?? 150)));
            $footerText     = array_key_exists('footer_text', $_POST) ? trim($_POST['footer_text']) : ($current['footer_text'] ?? '');
            $footerTextAr   = array_key_exists('footer_text_ar', $_POST) ? trim($_POST['footer_text_ar']) : ($current['footer_text_ar'] ?? '');
            $footerNote     = array_key_exists('footer_note', $_POST) ? trim($_POST['footer_note']) : ($current['footer_note'] ?? '');
            $showFooter     = array_key_exists('show_footer', $_POST) ? (!empty($_POST['show_footer']) ? 1 : 0) : (int)($current['show_footer'] ?? 1);
            $accentColor    = array_key_exists('accent_color', $_POST) ? trim($_POST['accent_color']) : ($current['accent_color'] ?? '#1b3d94');
            if (!preg_match('/^#[0-9a-fA-F]{6}$/', $accentColor)) {
                $accentColor = '#1b3d94';
            }

            $headerLogo = trim($_POST['header_logo_choice'] ?? $current['header_logo']);
            if ($headerLogo === '') {
                $headerLogo = 'assets/img/logo_new/fastlinklogoblue.png';
            }

            // Handle optional custom logo upload
            if (!empty($_FILES['logo_file']['name']) && $_FILES['logo_file']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['logo_file']['name'], PATHINFO_EXTENSION));
                $allowed = ['png', 'jpg', 'jpeg', 'webp'];
                if (!in_array($ext, $allowed, true)) {
                    echo json_encode(['status' => 'error', 'message' => 'Only PNG, JPG, JPEG, or WEBP logos are allowed.']);
                    return;
                }
                $uploadDir = ROOT_PATH . '/uploads/print_logos';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $fileName = 'print_logo_c' . $this->companyId . '_' . time() . '.' . $ext;
                $destPath = $uploadDir . '/' . $fileName;
                if (!move_uploaded_file($_FILES['logo_file']['tmp_name'], $destPath)) {
                    echo json_encode(['status' => 'error', 'message' => 'Failed to save uploaded logo.']);
                    return;
                }
                $headerLogo = 'uploads/print_logos/' . $fileName;
            }

            $sealPath = trim($_POST['seal_signature_choice'] ?? ($current['seal_signature_path'] ?? ''));
            if (!empty($_FILES['seal_file']['name']) && $_FILES['seal_file']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['seal_file']['name'], PATHINFO_EXTENSION));
                $allowed = ['png', 'jpg', 'jpeg', 'webp'];
                if (!in_array($ext, $allowed, true)) {
                    echo json_encode(['status' => 'error', 'message' => 'Only PNG, JPG, JPEG, or WEBP seal images are allowed.']);
                    return;
                }
                $uploadDir = ROOT_PATH . '/uploads/print_logos';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $sealFileName = 'seal_c' . $this->companyId . '_' . time() . '.' . $ext;
                $sealDestPath = $uploadDir . '/' . $sealFileName;
                if (!move_uploaded_file($_FILES['seal_file']['tmp_name'], $sealDestPath)) {
                    echo json_encode(['status' => 'error', 'message' => 'Failed to save uploaded seal & signature image.']);
                    return;
                }
                $sealPath = 'uploads/print_logos/' . $sealFileName;
            }

            $sql = "INSERT INTO tbl_print_settings (
                        company_id, company_name, company_name_ar, header_subtitle,
                        header_address, header_phone, header_email, header_website,
                        header_logo, seal_signature_path, show_logo, logo_width,
                        footer_text, footer_text_ar, footer_note, show_footer,
                        accent_color, updated_by
                    ) VALUES (
                        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
                    )
                    ON DUPLICATE KEY UPDATE
                        company_name    = VALUES(company_name),
                        company_name_ar = VALUES(company_name_ar),
                        header_subtitle = VALUES(header_subtitle),
                        header_address  = VALUES(header_address),
                        header_phone    = VALUES(header_phone),
                        header_email    = VALUES(header_email),
                        header_website  = VALUES(header_website),
                        header_logo     = VALUES(header_logo),
                        seal_signature_path = VALUES(seal_signature_path),
                        show_logo       = VALUES(show_logo),
                        logo_width      = VALUES(logo_width),
                        footer_text     = VALUES(footer_text),
                        footer_text_ar  = VALUES(footer_text_ar),
                        footer_note     = VALUES(footer_note),
                        show_footer     = VALUES(show_footer),
                        accent_color    = VALUES(accent_color),
                        updated_by      = VALUES(updated_by)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $this->companyId, $companyName, $companyNameAr, $headerSubtitle,
                $headerAddress, $headerPhone, $headerEmail, $headerWebsite,
                $headerLogo, $sealPath, $showLogo, $logoWidth,
                $footerText, $footerTextAr, $footerNote, $showFooter,
                $accentColor, $this->userId
            ]);

            $updated = getPrintSettings($this->pdo, $this->companyId);
            echo json_encode([
                'status'  => 'success',
                'message' => 'Print header and footer settings saved successfully.',
                'data'    => $updated
            ]);
        } catch (Throwable $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    private function uploadPrintAsset($fileKey, $prefix, $label)
    {
        if (empty($_FILES[$fileKey]['name']) || $_FILES[$fileKey]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $ext = strtolower(pathinfo($_FILES[$fileKey]['name'], PATHINFO_EXTENSION));
        $allowed = ['png', 'jpg', 'jpeg', 'webp'];
        if (!in_array($ext, $allowed, true)) {
            throw new RuntimeException("Only PNG, JPG, JPEG, or WEBP {$label} images are allowed.");
        }
        $uploadDir = ROOT_PATH . '/uploads/print_logos';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $fileName = $prefix . '_c' . $this->companyId . '_' . time() . '.' . $ext;
        $destPath = $uploadDir . '/' . $fileName;
        if (!move_uploaded_file($_FILES[$fileKey]['tmp_name'], $destPath)) {
            throw new RuntimeException("Failed to save uploaded {$label} image.");
        }
        return 'uploads/print_logos/' . $fileName;
    }

    private function saveSealOnly()
    {
        try {
            $newSealPath = $this->uploadPrintAsset('seal_file', 'seal', 'Company Seal');
            $newSigPath  = $this->uploadPrintAsset('signature_file', 'sign', 'Authorized Signature');

            if ($newSealPath === null && $newSigPath === null) {
                echo json_encode(['status' => 'error', 'message' => 'Please choose a Company Seal or Authorized Signature image to upload.']);
                return;
            }

            $current = getPrintSettings($this->pdo, $this->companyId);
            $sealPath = $newSealPath !== null ? $newSealPath : ($current['seal_signature_path'] ?? 'uploads/print_logos/default_company_seal.png');
            $sigPath  = $newSigPath !== null ? $newSigPath : ($current['signature_path'] ?? 'uploads/print_logos/default_authorized_signature.png');

            $sql = "INSERT INTO tbl_print_settings (
                        company_id, company_name, header_logo, seal_signature_path, signature_path, updated_by
                    ) VALUES (?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        seal_signature_path = VALUES(seal_signature_path),
                        signature_path = VALUES(signature_path),
                        updated_by = VALUES(updated_by)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $this->companyId,
                $current['company_name'] ?? 'FAST LINK',
                $current['header_logo'] ?? 'assets/img/logo_new/fastlinklogoblue.png',
                $sealPath,
                $sigPath,
                $this->userId
            ]);

            $updated = getPrintSettings($this->pdo, $this->companyId);
            echo json_encode([
                'status'  => 'success',
                'message' => 'Seal & Signature saved successfully.',
                'data'    => $updated
            ]);
        } catch (Throwable $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    private function removeSeal()
    {
        try {
            $type = $_POST['type'] ?? 'seal';
            $current = getPrintSettings($this->pdo, $this->companyId);
            $sealPath = ($type === 'seal' || $type === 'both') ? '' : ($current['seal_signature_path'] ?? '');
            $sigPath  = ($type === 'signature' || $type === 'both') ? '' : ($current['signature_path'] ?? '');

            $sql = "INSERT INTO tbl_print_settings (
                        company_id, company_name, header_logo, seal_signature_path, signature_path, updated_by
                    ) VALUES (?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        seal_signature_path = VALUES(seal_signature_path),
                        signature_path = VALUES(signature_path),
                        updated_by = VALUES(updated_by)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $this->companyId,
                $current['company_name'] ?? 'FAST LINK',
                $current['header_logo'] ?? 'assets/img/logo_new/fastlinklogoblue.png',
                $sealPath,
                $sigPath,
                $this->userId
            ]);

            $updated = getPrintSettings($this->pdo, $this->companyId);
            echo json_encode([
                'status'  => 'success',
                'message' => $type === 'signature' ? 'Authorized Signature removed.' : 'Company Seal removed.',
                'data'    => $updated
            ]);
        } catch (Throwable $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    private function resetLogo()
    {
        try {
            $defaultLogo = 'assets/img/logo_new/fastlinklogoblue.png';
            $stmt = $this->pdo->prepare("UPDATE tbl_print_settings SET header_logo = ?, updated_by = ? WHERE company_id = ?");
            $stmt->execute([$defaultLogo, $this->userId, $this->companyId]);

            $updated = getPrintSettings($this->pdo, $this->companyId);
            echo json_encode([
                'status'  => 'success',
                'message' => 'Logo reset to Fast Link Blue.',
                'data'    => $updated
            ]);
        } catch (Throwable $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}

new PrintFormatMasterController();
