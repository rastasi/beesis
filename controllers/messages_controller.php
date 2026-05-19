<?php

class MessagesController extends BaseController {

    function MessagesController() {
        parent::BaseController();
    }

    // Inbox lista
    function index() {
        $this->require_login();
        $username = current_username();
        $messages = db_all(
            "SELECT id, sender, sent_at, read_status FROM messages WHERE recipient = '" . db_escape($username) . "' ORDER BY id DESC"
        );

        if (count($messages) == 0) {
            $this->template->assign('rows_html', '<p class="szoveg">Nincs privát üzeneted!</p>');
            $this->render('index');
            return;
        }

        $rows_html = '';
        foreach ($messages as $m) {
            $mid     = (int)$m[0];
            $sender  = e($m[1]);
            $sender_raw = $m[1];
            $sent_at = e($m[2]);
            $status  = $m[3] == 0 ? 'Olvasatlan' : 'Olvasott';

            $rows_html .=
                '<tr>'.
                '<td class="topicsor szoveg"><a href="?controller=messages&action=show&id=' . $mid . '">' . $sender . '</a></td>'.
                '<td class="topicsor szoveg">' . $sent_at . '</td>'.
                '<td class="topicsor szoveg">' . $status . '</td>'.
                '<td class="topicsor szoveg"><a href="?controller=messages&action=destroy&id=' . $mid . '"><img src="images/delpriv.gif" border="0" title="Üzenet törlés"></a></td>'.
                '<td class="topicsor szoveg"><a href="?controller=users&action=show&username=' . rawurlencode($sender_raw) . '"><img src="images/nevjegy.gif" border="0" title="Névjegykártya"></a></td>'.
                '</tr>';
        }

        $this->template->assign('rows_html', '<center><table width="100%" border="0" cellpadding="5" cellspacing="3">'.
            '<tr><td width="100" class="topicsor szoveg"><i>Feladó</i></td>'.
            '<td width="200" class="topicsor szoveg"><i>Dátum</i></td>'.
            '<td class="topicsor szoveg"><i>Státusz</i></td>'.
            '<td class="topicsor szoveg" width="50"><i>T</i></td>'.
            '<td class="topicsor szoveg" width="50"><i>N</i></td></tr>'.
            $rows_html . '</table></center>');
        $this->render('index');
    }

    // Egy üzenet részletek
    function show() {
        $this->require_login();
        $username = current_username();
        $id       = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        $message = db_one(
            "SELECT id, sender, sent_at, content FROM messages WHERE id = $id AND recipient = '" . db_escape($username) . "'"
        );
        if (!$message) {
            $this->redirect_to('?controller=messages&action=index');
            return;
        }

        db_query("UPDATE messages SET read_status = 1 WHERE id = $id");

        $sender_row    = db_one("SELECT email, signature, avatar, website FROM users WHERE username = '" . db_escape($message[1]) . "'");
        $sender_email  = $sender_row ? e($sender_row[0]) : '';
        $sender_sig    = $sender_row ? e($sender_row[1]) : '';
        $sender_avatar = $sender_row ? e($sender_row[2]) : '';
        $sender_web    = $sender_row ? e(safe_url('http://' . $sender_row[3])) : '#';

        $card_html =
            '<table width="550" style="margin-top: 10" cellspacing="0" cellpadding="5" border="0" class="topicsor szegely">'.
            '<tr valign="top">'.
            '<td rowspan="3" width="100"><center>'.
            '<p class="nev">' . e($message[1]) . '</p>'.
            '<img src="' . $sender_avatar . '" width="50" height="50" style="margin-top: 10">'.
            '</center></td>'.
            '<td>'.
            '<a href="?controller=users&action=show&username=' . rawurlencode($message[1]) . '"><img src="images/nevjegy.gif" border="0" title="Névjegykártya"></a>'.
            '<a href="mailto:' . $sender_email . '"><img src="images/mail.gif" border="0" title="E-mail"></a>'.
            '<a href="' . $sender_web . '" target="_blank"><img src="images/internet.gif" border="0" title="Weblap"></a>'.
            '</td>'.
            '<td><div align="right">' . e($message[2]) . '</div></td>'.
            '</tr>'.
            '<tr><td colspan="2"><p>' . nl2br(bbcode_to_html($message[3])) . '</p></td></tr>'.
            '<tr valign="bottom">'.
            '<td><p><i>' . $sender_sig . '</i></p></td>'.
            '<td><div align="right">'.
            '<a href="?controller=messages&action=destroy&id=' . (int)$message[0] . '"><img src="images/delpriv.gif" border="0" title="Üzenet törlés"></a>'.
            '<a href="?controller=messages&action=new&to=' . rawurlencode($message[1]) . '"><img src="images/reply.gif" border="0" title="Válasz erre"></a>'.
            '</div></td>'.
            '</tr></table>';

        $this->template->assign('message_card', $card_html);
        $this->render('show');
    }

    // Új üzenet űrlap
    function new_action() {
        $this->require_login();
        $recipient = isset($_GET['to']) ? $_GET['to'] : '';
        $this->template->assign('csrf_field', csrf_field());
        $this->template->assign('recipient',  e($recipient));
        $this->render('new');
    }

    // Új üzenet mentése
    function create() {
        $this->require_login();
        csrf_check();

        $recipient = isset($_POST['recipient']) ? $_POST['recipient'] : '';
        $content   = isset($_POST['content'])   ? $_POST['content']   : '';
        $sender    = current_username();
        $sent_at   = date("Y.n.j. H:i");

        if ($recipient != '' && $content != '') {
            db_query(
                "INSERT INTO messages (sender, recipient, sent_at, content)
                 VALUES ('" . db_escape($sender) . "', '" . db_escape($recipient) . "', '" . db_escape($sent_at) . "', '" . db_escape($content) . "')"
            );
        }
        $this->redirect_to('?controller=messages&action=index');
    }

    // Üzenet törlése
    function destroy() {
        $this->require_login();
        $username = current_username();
        $id       = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        db_query("DELETE FROM messages WHERE id = $id AND recipient = '" . db_escape($username) . "'");
        $this->redirect_to('?controller=messages&action=index');
    }
}

?>
