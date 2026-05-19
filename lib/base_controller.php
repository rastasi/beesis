<?php

// Minden controller őse: közös template/render/redirect helper-ekkel.

class BaseController {

    var $template;

    function BaseController() {
        $this->template = new Template();
    }

    // Példa: UsersController + 'index' → views/users/index.tpl renderelve.
    // A teljes layout (header/sidebar/footer) is köré kerül.
    function render($action_name) {
        global $config;

        $controller_dir = strtolower(get_class($this));
        $controller_dir = preg_replace('/_?controller$/', '', $controller_dir);

        $content = $this->template->render("views/$controller_dir/$action_name.tpl");

        $layout = new Template();
        $layout->assign('site_title',   e($config['site_title']));
        $layout->assign('theme',        e(current_theme()));
        $layout->assign('admin_banner', is_admin() ? '<p class="alert">Figyelem!<br>ADMIN MÓD</p>' : '');
        $layout->assign('sidebar',      $this->render_sidebar());
        $layout->assign('content',      $content);
        echo $layout->render('views/layouts/main.tpl');
    }

    // Sidebar minden oldalon ugyanaz: nav-link-ek + statisztikák + online lista.
    function render_sidebar() {
        global $config;

        $sidebar = new Template();

        $username  = current_username();
        $logged_in = is_logged_in();
        $admin     = is_admin();
        $current_topic_id = isset($_SESSION['current_topic_id']) ? (int)$_SESSION['current_topic_id'] : 0;

        $sidebar->assign('admin_links',       $admin ? '' : '<a href="?controller=sessions&action=admin_new">BeeAdmin belépés</a><br>');
        $sidebar->assign('admin_exit_link',   $admin ? '<a href="?controller=sessions&action=destroy&admin=1">BeeAdmin kilépés</a><br>' : '');

        if ($logged_in) {
            $sidebar->assign('user_links',
                '<a href="?controller=users&action=edit">Adatmódosítás</a><br>' .
                '<a href="?controller=sessions&action=destroy">Kijelentkezés [ ' . e($username) . ' ]</a><br>'
            );
        } else {
            $sidebar->assign('user_links',
                '<a href="?controller=sessions&action=new">Bejelentkezés</a><br>' .
                '<a href="?controller=users&action=new">Regisztráció</a><br>'
            );
        }

        $topic_link = '';
        if ($logged_in && $current_topic_id > 0) {
            $topic_link = '<a href="?controller=posts&action=new&topic_id=' . $current_topic_id . '">Új hozzászólás</a><br>';
        }
        $current_topic_link = $current_topic_id > 0
            ? '<a href="?controller=topics&action=show&id=' . $current_topic_id . '">Aktuális téma</a><br>'
            : '';
        $sidebar->assign('topic_new_link',     $topic_link);
        $sidebar->assign('current_topic_link', $current_topic_link);

        // Privát üzenet darabszámok (csak bejelentkezve)
        $unread_count = 0;
        $total_count  = 0;
        if ($logged_in) {
            $u = db_one("SELECT COUNT(*) FROM messages WHERE recipient = '" . db_escape($username) . "' AND read_status = 0");
            $t = db_one("SELECT COUNT(*) FROM messages WHERE recipient = '" . db_escape($username) . "'");
            $unread_count = $u ? (int)$u[0] : 0;
            $total_count  = $t ? (int)$t[0] : 0;
            $sidebar->assign('messages_link',
                '<a href="?controller=messages&action=index">Privát üzenetek [ ' . $unread_count . '/' . $total_count . ' ]</a><br>'
            );
        } else {
            $sidebar->assign('messages_link', '');
        }

        // Statisztikák
        $cat_count   = db_one("SELECT COUNT(*) FROM categories");
        $topic_count = db_one("SELECT COUNT(*) FROM topics");
        $user_count  = db_one("SELECT COUNT(*) FROM users");
        $sidebar->assign('category_count', $cat_count ? (int)$cat_count[0] : 0);
        $sidebar->assign('topic_count',    $topic_count ? (int)$topic_count[0] : 0);
        $sidebar->assign('user_count',     $user_count ? (int)$user_count[0] : 0);

        // Online tagok
        $online = db_all("SELECT username FROM users WHERE online = 1");
        $online_html = '';
        if (count($online) == 0) {
            $online_html = '<span style="font-size: 10">(nincs bejelentkezett tag)</span>';
        } else {
            foreach ($online as $u) {
                $online_html .= e($u[0]) . '<br>';
            }
        }
        $sidebar->assign('online_count', count($online));
        $sidebar->assign('online_users', $online_html);

        return $sidebar->render('views/layouts/sidebar.tpl');
    }

    function redirect_to($url) {
        header("Location: $url");
        exit;
    }

    function require_login() {
        if (!is_logged_in()) {
            $this->redirect_to('?controller=sessions&action=new');
        }
    }

    function require_admin() {
        if (!is_admin()) {
            $this->redirect_to('?controller=categories&action=index');
        }
    }
}

?>
