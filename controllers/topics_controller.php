<?php

class TopicsController extends BaseController {

    function TopicsController() {
        parent::BaseController();
    }

    // Témalista (esetleg kategóriára szűrve)
    function index() {
        $category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

        if ($category_id > 0) {
            $topics = db_all("SELECT id, name, owner, last_post_at FROM topics WHERE category_id = $category_id ORDER BY last_post_at DESC");
        } else {
            $topics = db_all("SELECT id, name, owner, last_post_at FROM topics ORDER BY last_post_at DESC");
        }

        $rows_html = '';
        foreach ($topics as $t) {
            $tid    = (int)$t[0];
            $name   = e($t[1]);
            $owner  = e($t[2]);

            $count_row = db_one("SELECT COUNT(*) FROM posts WHERE topic_id = $tid");
            $count     = $count_row ? (int)$count_row[0] : 0;
            $latest    = db_one("SELECT author, created_at FROM posts WHERE topic_id = $tid ORDER BY id DESC");
            $last_author  = $latest ? e($latest[0]) : '';
            $last_created = $latest ? e($latest[1]) : '';

            $admin_delete = is_admin()
                ? '<a href="?controller=topics&action=destroy&id=' . $tid . '"><img src="images/delete.gif" border="0" title="Törlés (ADMIN JOG)"></a>'
                : '';

            $rows_html .=
                '<tr class="topic_row">'.
                '<td><a href="?controller=topics&action=show&id=' . $tid . '"><p>' . $name . '</p></a>' . $admin_delete . '</td>'.
                '<td><p>' . $count . '</p></td>'.
                '<td><p>' . $last_created . '</td>'.
                '<td>' . $last_author . '</td>'.
                '<td><p>' . $owner . '</p></td>'.
                '</tr>';
        }

        $this->template->assign('topic_rows', $rows_html);
        $this->render('index');
    }

    // Új téma űrlap
    function new_action() {
        $this->require_login();
        $categories = db_all("SELECT id, name FROM categories ORDER BY name");
        $options_html = '';
        foreach ($categories as $c) {
            $options_html .= '<option value="' . (int)$c[0] . '">' . e($c[1]) . '</option>';
        }
        $this->template->assign('csrf_field', csrf_field());
        $this->template->assign('category_options', $options_html);
        $this->render('new');
    }

    // Új téma mentése
    function create() {
        $this->require_login();
        csrf_check();

        $name        = isset($_POST['name'])        ? $_POST['name']        : '';
        $category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
        $owner       = current_username();
        $now         = (int)date('U');

        if ($name != '' && $category_id > 0) {
            db_query(
                "INSERT INTO topics (name, owner, category_id, last_post_at)
                 VALUES ('" . db_escape($name) . "', '" . db_escape($owner) . "', $category_id, $now)"
            );
        }
        $this->redirect_to('?controller=categories&action=index');
    }

    // Egy téma + hozzászólások (a régi print.php)
    function show() {
        global $config;

        $topic_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $topic    = db_one("SELECT id, name, owner FROM topics WHERE id = $topic_id");

        if (!$topic) {
            $this->redirect_to('?controller=categories&action=index');
            return;
        }

        $_SESSION['current_topic_id'] = $topic_id;

        $page_size = (int)$config['page_limit'];
        $offset    = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
        $total_row = db_one("SELECT COUNT(*) FROM posts WHERE topic_id = $topic_id");
        $total     = $total_row ? (int)$total_row[0] : 0;
        $pages     = (int)(($total + $page_size - 1) / $page_size);

        $pagination_html = '';
        for ($p = 0; $p < $pages; $p++) {
            $start = $p * $page_size;
            $label = $p + 1;
            if ($start == $offset) {
                $pagination_html .= '<a href="?controller=topics&action=show&id=' . $topic_id . '&offset=' . $start . '">[' . $label . ']</a> ';
            } else {
                $pagination_html .= '<a href="?controller=topics&action=show&id=' . $topic_id . '&offset=' . $start . '">' . $label . '</a> ';
            }
        }

        $posts = db_all("SELECT id, author, created_at, parent_author, content, modified_at, parent_date FROM posts WHERE topic_id = $topic_id ORDER BY id DESC LIMIT $offset, $page_size");

        $posts_html = '';
        foreach ($posts as $p) {
            $pid          = (int)$p[0];
            $author       = $p[1];
            $author_e     = e($author);
            $created      = e($p[2]);
            $parent       = $p[3];
            $content_html = nl2br(bbcode_to_html($p[4]));
            $modified     = $p[5];
            $parent_date  = $p[6];

            $reply_label = '';
            if ($parent != '') {
                $reply_label = 'Válasz neki: ' . e($parent);
                if ($parent == current_username() && $parent_date != '') {
                    $reply_label .= ', ' . e($parent_date);
                }
            }

            $modified_html = $modified != '' ? '<br>Módosítva: ' . e($modified) : '';

            $author_row = db_one("SELECT email, signature, avatar, website FROM users WHERE username = '" . db_escape($author) . "'");
            $author_email     = $author_row ? e($author_row[0]) : '';
            $author_signature = $author_row ? e($author_row[1]) : '';
            $author_avatar    = $author_row ? e($author_row[2]) : '';
            $author_website   = $author_row ? safe_url('http://' . $author_row[3]) : '#';
            $author_website_e = e($author_website);

            $edit_link = '';
            if ($author == current_username()) {
                $edit_link = '<a href="?controller=posts&action=edit&id=' . $pid . '"><img src="images/edit.gif" border="0" title="Szerkeszt"></a>';
            }
            $admin_delete = is_admin()
                ? '<a href="?controller=posts&action=destroy&id=' . $pid . '&topic_id=' . $topic_id . '"><img src="images/delete.gif" border="0" title="Törlés (ADMIN JOG)"></a>'
                : '';

            $posts_html .=
                '<table width="550" style="margin-top: 10" cellspacing="0" cellpadding="5" border="0" class="topic_row border">'.
                '<tr valign="top">'.
                '<td rowspan="3" width="100"><center>'.
                '<p class="username">' . $author_e . ' ' . $admin_delete . '</p>'.
                '<img src="' . $author_avatar . '" width="50" height="50" style="margin-top: 10">'.
                '</center></td>'.
                '<td>'.
                '<a href="?controller=users&action=show&username=' . rawurlencode($author) . '"><img src="images/nevjegy.gif" border="0" title="Névjegykártya"></a>'.
                '<a href="mailto:' . $author_email . '"><img src="images/mail.gif" border="0" title="E-mail"></a>'.
                '<a href="' . $author_website_e . '" target="_blank"><img src="images/internet.gif" border="0" title="Weblap"></a>'.
                '<a href="?controller=messages&action=new&to=' . rawurlencode($author) . '"><img src="images/sendpriv.gif" border="0" title="Privát küldése"></a>'.
                '</td>'.
                '<td><div align="right">' . $created . '<br>' . $reply_label . '</div></td>'.
                '</tr>'.
                '<tr><td colspan="2"><p>' . $content_html . '</p>' . $modified_html . '</td></tr>'.
                '<tr valign="bottom">'.
                '<td><p><i>' . $author_signature . '</i></p></td>'.
                '<td><div align="right">' . $edit_link .
                '<a href="?controller=posts&action=new&topic_id=' . $topic_id . '&parent_id=' . $pid . '"><img src="images/reply.gif" border="0" title="Válasz erre"></a>'.
                '</div></td>'.
                '</tr></table>';
        }

        $new_post_button = '';
        if (is_logged_in()) {
            $new_post_button = '<p><center>'.
                '<form action="?controller=posts&action=new" method="get">'.
                '<input type="hidden" name="controller" value="posts">'.
                '<input type="hidden" name="action" value="new">'.
                '<input type="hidden" name="topic_id" value="' . $topic_id . '">'.
                '<input type="submit" value="ÚJ HOZZÁSZÓLÁS" class="topic_row">'.
                '</form></center></p>';
        }

        $this->template->assign('topic_name',     e($topic[1]));
        $this->template->assign('pagination',     '<p style="text-align: left; margin-left: 50">Oldalak: ' . $pagination_html . '</p>');
        $this->template->assign('new_post_form',  $new_post_button);
        $this->template->assign('posts',          $posts_html != '' ? $posts_html : '<p class="text">A téma üres</p>');
        $this->render('show');
    }

    // Admin törlés
    function destroy() {
        $this->require_admin();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        db_query("DELETE FROM topics WHERE id = $id");
        db_query("DELETE FROM posts WHERE topic_id = $id");
        $this->redirect_to('?controller=topics&action=index');
    }
}

?>
