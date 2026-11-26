<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/MenuImage.php';
require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../models/Employee.php';

class MenuImageController
{
    private MenuImage $menuImage;
    private Menu $menu;
    private Employee $employee;

    private const MAX_SIZE = 5 * 1024 * 1024;

    private const ALLOWED_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    public function __construct()
    {
        $this->menuImage = new MenuImage();
        $this->menu = new Menu();
        $this->employee = new Employee();
    }

    // ==========================================
    // SECURITE
    // ==========================================

    private function requireEmployee(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        if (
            !in_array($_SESSION['user_role'] ?? '', ['employe', 'administrateur'], true) ||
            !$this->employee->isEmployee(
                (int) $_SESSION['user_id']
            )
        ) {
            http_response_code(403);
            exit('Accès interdit.');
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] =
                bin2hex(random_bytes(32));
        }
    }

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit;
        }

        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Jeton de sécurité invalide.');
        }
    }

    private function requireMenu(int $menuId): array
    {
        $menu = $this->menu->findById($menuId);

        if (!$menu) {
            http_response_code(404);
            exit('Menu introuvable.');
        }

        return $menu;
    }

    private function uploadDirectory(): string
    {
        return __DIR__ . '/../../public/uploads/menus/';
    }

    // ==========================================
    // AFFICHAGE DES IMAGES
    // ==========================================

    public function index(int $menuId): void
    {
        $this->requireEmployee();

        $menu = $this->requireMenu($menuId);

        $images = $this->menuImage->findByMenuId($menuId);

        $csrfToken = $_SESSION['csrf_token'];

        $pageTitle = 'Gestion des images';

        require __DIR__ .
            '/../views/employee/menus/images.php';
    }

    // ==========================================
    // AJOUT D'UNE IMAGE
    // ==========================================

    public function upload(int $menuId): void
    {
        $this->requireEmployee();
        $this->requirePost();
        $this->requireMenu($menuId);

        $destination = null;
        $stored = false;

        try {
            $file = $_FILES['image'] ?? null;

            if (
                !is_array($file) ||
                ($file['error'] ?? null) !== UPLOAD_ERR_OK ||
                !is_string($file['tmp_name'] ?? null)
            ) {
                throw new InvalidArgumentException(
                    'Veuillez sélectionner une image valide.'
                );
            }

            $temporaryFile = $file['tmp_name'];

            if (!is_uploaded_file($temporaryFile)) {
                throw new InvalidArgumentException(
                    'Fichier invalide.'
                );
            }

            $size = filesize($temporaryFile);

            if (
                $size === false ||
                $size <= 0 ||
                $size > self::MAX_SIZE
            ) {
                throw new InvalidArgumentException(
                    'La taille maximale est de 5 Mo.'
                );
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file($temporaryFile);

            if (
                !is_string($mime) ||
                !isset(self::ALLOWED_TYPES[$mime])
            ) {
                throw new InvalidArgumentException(
                    'Formats autorisés : JPEG, PNG et WebP.'
                );
            }

            $imageInfo = @getimagesize($temporaryFile);

            if (
                $imageInfo === false ||
                ($imageInfo['mime'] ?? '') !== $mime
            ) {
                throw new InvalidArgumentException(
                    'Le fichier ne contient pas une image valide.'
                );
            }

            $alt = $_POST['texte_alternatif'] ?? '';

            if (!is_string($alt)) {
                throw new InvalidArgumentException(
                    'Texte alternatif invalide.'
                );
            }

            $alt = trim($alt);

            if ($alt === '' || mb_strlen($alt) > 255) {
                throw new InvalidArgumentException(
                    'Le texte alternatif doit contenir entre 1 et 255 caractères.'
                );
            }

            $directory = $this->uploadDirectory();

            if (
                !is_dir($directory) &&
                !mkdir($directory, 0755, true) &&
                !is_dir($directory)
            ) {
                throw new RuntimeException(
                    'Impossible de créer le dossier des images.'
                );
            }

            $extension = self::ALLOWED_TYPES[$mime];

            $filename = bin2hex(random_bytes(16))
                . '.'
                . $extension;

            $destination = $directory . $filename;

            if (!move_uploaded_file(
                $temporaryFile,
                $destination
            )) {
                throw new RuntimeException(
                    'Impossible d’enregistrer l’image.'
                );
            }

            $stored = true;

            $this->menuImage->create(
                $menuId,
                '/uploads/menus/' . $filename,
                $alt
            );

            $_SESSION['success'] =
                'Image ajoutée avec succès.';

        } catch (Throwable $e) {

            if (
                $stored &&
                $destination !== null &&
                is_file($destination)
            ) {
                unlink($destination);
            }

            if ($e instanceof InvalidArgumentException) {
                $_SESSION['error'] = $e->getMessage();
            } else {
                error_log($e->getMessage());

                $_SESSION['error'] =
                    'Impossible d’enregistrer l’image.';
            }
        }

        $this->redirect($menuId);
    }

    // ==========================================
    // SUPPRESSION D'UNE IMAGE
    // ==========================================

    public function delete(
        int $menuId,
        int $imageId
    ): void {
        $this->requireEmployee();
        $this->requirePost();
        $this->requireMenu($menuId);

        try {
            $image = $this->menuImage->findById(
                $imageId,
                $menuId
            );

            if (!$image) {
                throw new InvalidArgumentException(
                    'Image introuvable.'
                );
            }

            $chemin = $image['chemin'];

            $this->menuImage->delete(
                $imageId,
                $menuId
            );

            if (preg_match(
                '#^/uploads/menus/([a-f0-9]{32}\.(jpg|png|webp))$#D',
                $chemin,
                $matches
            )) {
                $path = $this->uploadDirectory()
                    . $matches[1];

                if (is_file($path) && !unlink($path)) {
                    error_log(
                        'Impossible de supprimer : ' . $path
                    );
                }
            }

            $_SESSION['success'] =
                'Image supprimée avec succès.';

        } catch (Throwable $e) {

            if ($e instanceof InvalidArgumentException) {
                $_SESSION['error'] = $e->getMessage();
            } else {
                error_log($e->getMessage());

                $_SESSION['error'] =
                    'Impossible de supprimer l’image.';
            }
        }

        $this->redirect($menuId);
    }

    private function redirect(int $menuId): void
    {
        header(
            'Location: /employe/menus/'
            . $menuId
            . '/images',
            true,
            303
        );

        exit;
    }
}
