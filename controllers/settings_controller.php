<?php

class SettingsController extends BaseController {

    function SettingsController() {
        parent::BaseController();
    }

    // Skin választás + CSS feltöltés
    function theme() {
        $stilusok = opendir('styles') or die('nem találom a styles könyvtárat');
        $options  = '';
        while ($entry = readdir($stilusok)) {
            if ($entry != '.' && $entry != '..') {
                $options .= '<option value="' . e($entry) . '">' . e($entry) . '</option>';
            }
        }
        closedir($stilusok);

        $this->template->assign('csrf_field',       csrf_field());
        $this->template->assign('theme_options',    $options);
        $this->template->assign('upload_form',
            is_logged_in()
                ? '<center><p class="subtitle">Új stíluslap feltöltése</p></center>'.
                  '<form enctype="multipart/form-data" action="?controller=settings&action=theme_update" method="post">'.
                  csrf_field().
                  'Feltöltendő stíluslap: <input type="file" name="theme_file">'.
                  '<input type="submit" value="Feltölt"></form>'
                : 'Tipp: A regisztrált felhasználók létrehozhatnak saját stíluslapokat!'
        );
        $this->render('theme');
    }

    // Theme alkalmazása vagy CSS upload
    function theme_update() {
        csrf_check();

        if (isset($_POST['theme_name']) && $_POST['theme_name'] != '') {
            $_SESSION['theme'] = $_POST['theme_name'];
            $this->redirect_to('?controller=categories&action=index');
            return;
        }

        if (is_logged_in() && isset($_FILES['theme_file'])) {
            if (validate_css_upload('theme_file')) {
                $safe = safe_filename($_FILES['theme_file']['name']);
                move_uploaded_file($_FILES['theme_file']['tmp_name'], './styles/' . $safe);
                $this->template->assign('status_message', 'A feltöltés sikeres!');
            } else {
                $this->template->assign('status_message', 'Érvénytelen CSS fájl (max 50KB, csak .css, nincs PHP-tag).');
            }
            $this->render('theme_update');
            return;
        }

        $this->redirect_to('?controller=settings&action=theme');
    }

    // Új avatar feltöltése
    function avatar() {
        $this->require_login();
        $this->template->assign('csrf_field', csrf_field());
        $this->template->assign('status_message', '');
        $this->render('avatar');
    }

    // Avatar feltöltés feldolgozása
    function avatar_update() {
        $this->require_login();
        csrf_check();

        $message = '';
        if (validate_image_upload('avatar_file')) {
            $now = (int)date('U');
            $ext = preg_replace('/.*\./', '', $_FILES['avatar_file']['name']);
            $ext = preg_replace('/[^a-zA-Z0-9]/', '', $ext);
            move_uploaded_file($_FILES['avatar_file']['tmp_name'], './avatars/' . $now . '.' . $ext);
            $message = 'A feltöltés sikeres!';
        } else {
            $message = 'Érvénytelen kép (max 200KB, JPG/GIF/PNG).';
        }

        $this->template->assign('csrf_field', csrf_field());
        $this->template->assign('status_message', $message);
        $this->render('avatar');
    }
}

?>
