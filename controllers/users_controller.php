<?php

class UsersController extends BaseController {

    function UsersController() {
        parent::BaseController();
    }

    // Taglista
    function index() {
        $users = db_all("SELECT id, username, email, avatar, website FROM users ORDER BY username");

        $rows_html = '';
        foreach ($users as $u) {
            $id       = (int)$u[0];
            $username = e($u[1]);
            $email    = e($u[2]);
            $avatar   = e($u[3]);
            $website  = e($u[4]);
            $website_url = e(safe_url('http://' . $u[4]));

            $admin_delete = is_admin()
                ? '<a href="?controller=users&action=destroy&id=' . $id . '"><img src="images/delete.gif" border="0" title="Törlés (ADMIN JOG)"></a>'
                : '';

            $rows_html .=
                '<tr>'.
                '<td><img src="' . $avatar . '" width="35" height="35"></td>'.
                '<td>' . $username . $admin_delete . '</td>'.
                '<td><a href="mailto:' . $email . '">' . $email . '</a></td>'.
                '<td><a href="' . $website_url . '" target="_blank">' . $website . '</a></td>'.
                '<td><a href="?controller=users&action=show&id=' . $id . '"><img src="images/nevjegy.gif" border="0" title="Névjegykártya"></a></td>'.
                '<td><a href="?controller=messages&action=new&to=' . $username . '"><img src="images/sendpriv.gif" border="0" title="Privát neki"></a></td>'.
                '</tr>';
        }

        $this->template->assign('user_rows', $rows_html);
        $this->render('index');
    }

    // Regisztrációs űrlap
    function new_action() {
        $this->template->assign('csrf_field', csrf_field());
        $this->template->assign('status_message', '');
        $this->render('new');
    }

    // Regisztráció feldolgozása
    function create() {
        csrf_check();

        $username  = isset($_POST['username'])  ? $_POST['username']  : '';
        $password  = isset($_POST['password'])  ? $_POST['password']  : '';
        $password2 = isset($_POST['password2']) ? $_POST['password2'] : '';
        $email     = isset($_POST['email'])     ? $_POST['email']     : '';
        $signature = isset($_POST['signature']) ? $_POST['signature'] : '';
        $avatar    = isset($_POST['avatar'])    ? $_POST['avatar']    : '';
        $website   = isset($_POST['website'])   ? $_POST['website']   : '';

        if ($username == '' || $password == '' || $email == '' || $avatar == '' || $signature == '') {
            $this->template->assign('csrf_field', csrf_field());
            $this->template->assign('status_message', 'Nem töltöttél ki minden rublikát!');
            $this->render('new');
            return;
        }

        if ($password !== $password2) {
            $this->template->assign('csrf_field', csrf_field());
            $this->template->assign('status_message', 'A két jelszó nem egyezik!');
            $this->render('new');
            return;
        }

        $exists = db_one("SELECT id FROM users WHERE username = '" . db_escape($username) . "'");
        if ($exists) {
            $this->template->assign('csrf_field', csrf_field());
            $this->template->assign('status_message', 'A felhasználónév már létezik!');
            $this->render('new');
            return;
        }

        $signature = preg_replace('/[<>]/', '/', $signature);
        $avatar    = 'avatars/' . $avatar;
        $hash      = password_make($password);

        db_query(
            "INSERT INTO users (username, password_hash, email, signature, avatar, website)
             VALUES (
                '" . db_escape($username) . "',
                '" . db_escape($hash) . "',
                '" . db_escape($email) . "',
                '" . db_escape($signature) . "',
                '" . db_escape($avatar) . "',
                '" . db_escape($website) . "'
             )"
        ) or die(mysql_error());

        $this->template->assign('csrf_field', csrf_field());
        $this->template->assign('status_message', 'A regisztráció sikeres! Most már bejelentkezhetsz.');
        $this->render('new');
    }

    // Névjegykártya popup
    function show() {
        if (isset($_GET['username']) && $_GET['username'] != '') {
            $user = db_one("SELECT id, username, email, signature, avatar, website, last_seen_label FROM users WHERE username = '" . db_escape($_GET['username']) . "'");
        } else {
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $user = db_one("SELECT id, username, email, signature, avatar, website, last_seen_label FROM users WHERE id = $id");
        }

        if (!$user) {
            $card_html = 'A felhasználó nem található az adatbázisban.';
        } else {
            $post_count_row = db_one("SELECT COUNT(*) FROM posts WHERE author = '" . db_escape($user[1]) . "'");
            $post_count     = $post_count_row ? (int)$post_count_row[0] : 0;
            $rank           = $this->compute_rank($post_count);

            $card_html =
                '<table border="0" width="100%" cellpadding="30"><tr valign="top">' .
                '<td width="100"><center>' .
                '<img src="' . e($user[4]) . '" width="100" height="100" class="border">' .
                '<p class="username">' . e($user[1]) . '</p>' .
                '<p class="username">' . $rank . '</p>' .
                '</center></td>' .
                '<td>' .
                'Honlap: <a href="' . e(safe_url('http://' . $user[5])) . '" target="_blank">' . e($user[5]) . '</a><br>' .
                'E-mail cím: <a href="mailto:' . e($user[2]) . '">' . e($user[2]) . '</a><br>' .
                'Hozzászólások száma: ' . $post_count . '<br>' .
                'Utolsó belépés: ' . e($user[6]) . '</td></tr></table>';
        }

        $popup = new Template();
        global $config;
        $popup->assign('site_title', $config['site_title']);
        $popup->assign('theme',      e(current_theme()));
        $popup->assign('card',       $card_html);
        echo $popup->render('views/users/show.tpl');
    }

    function compute_rank($post_count) {
        if ($post_count > 100) return "Iskolás";
        if ($post_count > 50)  return "Óvodás";
        if ($post_count > 15)  return "Csecsemő";
        return "Embrió";
    }

    // Profil módosító űrlap
    function edit() {
        $this->require_login();
        $username = current_username();
        $row = db_one("SELECT email, signature, website, avatar FROM users WHERE username = '" . db_escape($username) . "'");

        $this->template->assign('csrf_field', csrf_field());
        $this->template->assign('email',     e($row[0]));
        $this->template->assign('signature', e($row[1]));
        $this->template->assign('website',   e($row[2]));
        $this->template->assign('avatar',    e($row[3]));
        $this->render('edit');
    }

    // Profil módosítás feldolgozása
    function update() {
        $this->require_login();
        csrf_check();

        $username = current_username();
        $password  = isset($_POST['password'])  ? $_POST['password']  : '';
        $password2 = isset($_POST['password2']) ? $_POST['password2'] : '';
        $email     = isset($_POST['email'])     ? $_POST['email']     : '';
        $website   = isset($_POST['website'])   ? $_POST['website']   : '';
        $signature = isset($_POST['signature']) ? $_POST['signature'] : '';
        $new_avatar = isset($_POST['avatar'])   ? $_POST['avatar']    : '';

        $changes = array();

        if ($password != '' && $password === $password2) {
            $hash = password_make($password);
            db_query("UPDATE users SET password_hash = '" . db_escape($hash) . "' WHERE username = '" . db_escape($username) . "'");
            $changes[] = '+ A jelszavadat sikeresen megváltoztattad!';
        } elseif ($password != '') {
            $changes[] = '- A két jelszó nem egyezik!';
        } else {
            $changes[] = '- A jelszavadat nem változtattad meg';
        }

        if ($new_avatar != '') {
            $av_full = 'avatars/' . $new_avatar;
            db_query("UPDATE users SET avatar = '" . db_escape($av_full) . "' WHERE username = '" . db_escape($username) . "'");
            $_SESSION['avatar'] = $av_full;
            $changes[] = '+ Az avatarodat sikeresen megváltoztattad!';
        } else {
            $changes[] = '- Az avatarodat nem változtattad meg';
        }

        if ($email != '') {
            $email = preg_replace('/[<>]/', '/', $email);
            db_query("UPDATE users SET email = '" . db_escape($email) . "' WHERE username = '" . db_escape($username) . "'");
            $_SESSION['email'] = $email;
            $changes[] = '+ Az e-mail címedet sikeresen megváltoztattad!';
        } else {
            $changes[] = '- Az e-mail címedet nem változtattad meg';
        }

        if ($website != '') {
            $website = preg_replace('/[<>]/', '/', $website);
            db_query("UPDATE users SET website = '" . db_escape($website) . "' WHERE username = '" . db_escape($username) . "'");
            $changes[] = '+ A weblapod címét sikeresen megváltoztattad!';
        } else {
            $changes[] = '- A weblapod címét nem változtattad meg';
        }

        if ($signature != '') {
            $signature = preg_replace('/[<>]/', '/', $signature);
            db_query("UPDATE users SET signature = '" . db_escape($signature) . "' WHERE username = '" . db_escape($username) . "'");
            $_SESSION['signature'] = $signature;
            $changes[] = '+ Az aláírásodat sikeresen megváltoztattad!';
        } else {
            $changes[] = '- Az aláírásodat nem változtattad meg';
        }

        $this->template->assign('changes_html', implode('<br>', array_map('e', $changes)));
        $this->render('update');
    }

    // Admin törlés
    function destroy() {
        $this->require_admin();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        db_query("DELETE FROM users WHERE id = $id");
        $this->redirect_to('?controller=users&action=index');
    }
}

?>
