<?php

class CategoriesController extends BaseController {

    function CategoriesController() {
        parent::BaseController();
    }

    // Kategória-fa: minden kategória aatti aggregált topic + post statisztikákkal
    function index() {
        $categories = db_all("SELECT id, name, description FROM categories ORDER BY id");

        $blocks_html = '';
        foreach ($categories as $cat) {
            $cat_id          = (int)$cat[0];
            $cat_name        = e($cat[1]);
            $cat_description = e($cat[2]);

            $topics = db_all("SELECT id, name, last_post_at FROM topics WHERE category_id = $cat_id ORDER BY last_post_at DESC");
            $topic_count = count($topics);

            $body_html = '';
            if ($topic_count == 0) {
                $body_html = '<br><br>Ez a kategória üres!<br>';
                if (!is_logged_in()) {
                    $body_html .= 'Tipp: Regisztrált felhasználóként hozhatsz létre új témákat!';
                } else {
                    $body_html .= '<a href="?controller=topics&action=new">Téma létrehozása</a>';
                }
            } else {
                $post_count_total = 0;
                $first_topic_name = '';
                $first_topic_id   = 0;
                $first_topic_last_author  = '';
                $first_topic_last_created = '';

                foreach ($topics as $i => $t) {
                    $tid     = (int)$t[0];
                    $cnt_row = db_one("SELECT COUNT(*) FROM posts WHERE topic_id = $tid");
                    $cnt     = $cnt_row ? (int)$cnt_row[0] : 0;
                    $post_count_total += $cnt;

                    if ($i == 0) {
                        $first_topic_name = $t[1];
                        $first_topic_id   = $tid;
                        $latest = db_one("SELECT author, created_at FROM posts WHERE topic_id = $tid ORDER BY id DESC");
                        if ($latest) {
                            $first_topic_last_author  = $latest[0];
                            $first_topic_last_created = $latest[1];
                        }
                    }
                }

                $last_post_html = '<a href="?controller=topics&action=show&id=' . $first_topic_id . '">' . e($first_topic_name) . '</a>';
                if ($post_count_total > 0) {
                    $last_post_html .= '<br>' . e($first_topic_last_author) . ', ' . e($first_topic_last_created);
                }

                $body_html =
                    '<table width="100%" border="0" cellpadding=3 cellspacing=3>'.
                    '<tr class="topic_row">'.
                    '<td width="80">Témák</td>'.
                    '<td width="80">Hozzászólások</td>'.
                    '<td>Utolsó hozzászólás</td>'.
                    '</tr>'.
                    '<tr class="topic_row">'.
                    '<td>' . $topic_count . ' db</td>'.
                    '<td>' . $post_count_total . ' db</td>'.
                    '<td>' . $last_post_html . '</td>'.
                    '</tr>'.
                    '</table>';
            }

            $blocks_html .=
                '<table style="margin-top: 2; margin-bottom: 2;" width="100%"><tr><td>'.
                '<img src="images/gnome-folder.gif" align="left" border="0">'.
                '<a href="?controller=topics&action=index&category_id=' . $cat_id . '"><p class="topic">' . $cat_name . '</p></a>'.
                '<p style="margin-left: 20;margin-top: 0"><i>' . $cat_description . '</i></p>'.
                $body_html.
                '</td></tr></table>';
        }

        $this->template->assign('category_blocks', $blocks_html);
        $this->render('index');
    }

    // Új kategória űrlap (admin)
    function new_action() {
        $this->require_admin();
        $this->template->assign('csrf_field', csrf_field());
        $this->render('new');
    }

    // Új kategória mentése
    function create() {
        $this->require_admin();
        csrf_check();
        $name        = isset($_POST['name'])        ? $_POST['name']        : '';
        $description = isset($_POST['description']) ? $_POST['description'] : '';
        if ($name != '') {
            db_query("INSERT INTO categories (name, description) VALUES ('" . db_escape($name) . "', '" . db_escape($description) . "')");
        }
        $this->redirect_to('?controller=categories&action=index');
    }

    // Admin törlés
    function destroy() {
        $this->require_admin();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        db_query("DELETE FROM categories WHERE id = $id");
        $this->redirect_to('?controller=categories&action=index');
    }
}

?>
