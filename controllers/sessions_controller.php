<?php

class SessionsController extends BaseController {

    function SessionsController() {
        parent::BaseController();
    }

    // Bejelentkező űrlap
    function new_action() {
        $this->template->assign('csrf_field', csrf_field());
        $this->template->assign('login_status', '');
        $this->render('new');
    }

    // Bejelentkezés feldolgozása
    function create() {
        csrf_check();

        $username = isset($_POST['username']) ? $_POST['username'] : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';

        $row = db_one("SELECT id, username, password_hash, email, signature, avatar FROM users WHERE username = '" . db_escape($username) . "'");

        $message_html = '';

        if ($row && password_check($password, $row[2])) {
            $_SESSION['username']  = $row[1];
            $_SESSION['email']     = $row[3];
            $_SESSION['signature'] = $row[4];
            $_SESSION['avatar']    = $row[5];

            if (password_needs_rehash($row[2])) {
                $new_hash = password_make($password);
                db_query("UPDATE users SET password_hash = '" . db_escape($new_hash) . "' WHERE id = " . (int)$row[0]);
            }

            setcookie('remember_user', $row[1], time() + 432000, '/');

            $message_html = 'Kedves ' . e($row[1]) . '!<br>Bejelentkezésed sikeres!<br><br>
                <a href="?controller=categories&action=index">Kategória választása</a><br>';
        } else {
            $message_html = 'NEM SIKERÜLT a bejelentkezés!<br><br>
                <a href="?controller=sessions&action=new">Újra próbálom</a><br>
                <a href="?controller=categories&action=index">Kategória választása</a><br>';
        }

        $this->template->assign('csrf_field', csrf_field());
        $this->template->assign('login_status', $message_html);
        $this->render('new');
    }

    // Kijelentkezés
    function destroy() {
        $admin_only = isset($_GET['admin']) && $_GET['admin'] == '1';

        if ($admin_only) {
            unset($_SESSION['admin']);
            $this->redirect_to('?controller=categories&action=index');
            return;
        }

        $username = current_username();
        if ($username != '') {
            db_query("UPDATE users SET online = 0 WHERE username = '" . db_escape($username) . "'");
        }
        setcookie('remember_user', '', time() - 3600, '/');
        session_unset();
        session_destroy();
        $this->redirect_to('?controller=categories&action=index');
    }

    // Admin bejelentkező űrlap
    function admin_new() {
        $this->template->assign('csrf_field', csrf_field());
        $this->render('admin_new');
    }

    // Admin bejelentkezés feldolgozása
    function admin_create() {
        csrf_check();
        $candidate = isset($_POST['admin_password']) ? $_POST['admin_password'] : '';
        $_SESSION['admin'] = $candidate;
        $this->redirect_to('?controller=categories&action=index');
    }
}

?>
