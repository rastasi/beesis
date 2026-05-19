<?php

class PostsController extends BaseController {

    function PostsController() {
        parent::BaseController();
    }

    // Új hozzászólás űrlapja
    function new_action() {
        $this->require_login();

        $topic_id  = isset($_GET['topic_id'])  ? (int)$_GET['topic_id']  : 0;
        $parent_id = isset($_GET['parent_id']) ? (int)$_GET['parent_id'] : 0;

        $this->template->assign('csrf_field', csrf_field());
        $this->template->assign('topic_id',   $topic_id);
        $this->template->assign('parent_id',  $parent_id);
        $this->render('new');
    }

    // Új hozzászólás mentése
    function create() {
        $this->require_login();
        csrf_check();

        $topic_id  = isset($_POST['topic_id'])  ? (int)$_POST['topic_id']  : 0;
        $parent_id = isset($_POST['parent_id']) ? (int)$_POST['parent_id'] : 0;
        $content   = isset($_POST['content'])   ? $_POST['content']        : '';
        $author    = current_username();

        if ($content == '' || $topic_id <= 0) {
            $this->redirect_to('?controller=topics&action=show&id=' . $topic_id);
            return;
        }

        $parent_author = '';
        $parent_date   = '';
        if ($parent_id > 0) {
            $parent_row = db_one("SELECT author, created_at FROM posts WHERE id = $parent_id");
            if ($parent_row) {
                $parent_author = $parent_row[0];
                $parent_date   = $parent_row[1];
            }
        }

        $created_at = date("Y.n.j. H:i");
        db_query(
            "INSERT INTO posts (topic_id, author, parent_author, parent_date, content, created_at)
             VALUES (
                $topic_id,
                '" . db_escape($author) . "',
                '" . db_escape($parent_author) . "',
                '" . db_escape($parent_date) . "',
                '" . db_escape($content) . "',
                '" . db_escape($created_at) . "'
             )"
        );

        $now_unix = (int)date('U');
        db_query("UPDATE topics SET last_post_at = $now_unix WHERE id = $topic_id");

        $this->redirect_to('?controller=topics&action=show&id=' . $topic_id);
    }

    // Szerkesztő űrlap
    function edit() {
        $this->require_login();
        $id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $post = db_one("SELECT id, topic_id, author, content FROM posts WHERE id = $id");

        if (!$post || $post[2] != current_username()) {
            $this->redirect_to('?controller=categories&action=index');
            return;
        }

        $this->template->assign('csrf_field', csrf_field());
        $this->template->assign('id',         (int)$post[0]);
        $this->template->assign('topic_id',   (int)$post[1]);
        $this->template->assign('content',    e($post[3]));
        $this->render('edit');
    }

    // Szerkesztés mentése
    function update() {
        $this->require_login();
        csrf_check();

        $id      = isset($_POST['id'])      ? (int)$_POST['id']      : 0;
        $content = isset($_POST['content']) ? $_POST['content']      : '';
        $author  = current_username();

        $post = db_one("SELECT topic_id FROM posts WHERE id = $id AND author = '" . db_escape($author) . "'");
        if (!$post || $content == '') {
            $this->redirect_to('?controller=categories&action=index');
            return;
        }

        $modified_at = date("Y.n.j. H:i");
        db_query(
            "UPDATE posts
             SET content = '" . db_escape($content) . "', modified_at = '" . db_escape($modified_at) . "'
             WHERE id = $id"
        );

        $this->redirect_to('?controller=topics&action=show&id=' . (int)$post[0]);
    }

    // Admin törlés
    function destroy() {
        $this->require_admin();
        $id       = isset($_GET['id'])       ? (int)$_GET['id']       : 0;
        $topic_id = isset($_GET['topic_id']) ? (int)$_GET['topic_id'] : 0;
        db_query("DELETE FROM posts WHERE id = $id");
        $this->redirect_to('?controller=topics&action=show&id=' . $topic_id);
    }
}

?>
