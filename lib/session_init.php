<?php

// Session restore: ha van auto-login cookie és nincs aktív session, vissza-loginolunk.
// Online state frissítése a session-höz tartozó user-rekordon.

global $config;

if (!isset($_SESSION['username']) || $_SESSION['username'] == '') {
    if (isset($_COOKIE['remember_user']) && $_COOKIE['remember_user'] != '') {
        $row = db_one("SELECT id, username, email, signature, avatar FROM users WHERE username = '" . db_escape($_COOKIE['remember_user']) . "'");
        if ($row) {
            $_SESSION['username']  = $row[1];
            $_SESSION['email']     = $row[2];
            $_SESSION['signature'] = $row[3];
            $_SESSION['avatar']    = $row[4];
        }
    }
}

if (isset($_SESSION['username']) && $_SESSION['username'] != '') {
    $now           = date('U');
    $formatted_now = date("Y.n.j. H:i");
    $escaped_user  = db_escape($_SESSION['username']);
    db_query("UPDATE users SET last_seen_at = '$now', last_seen_label = '$formatted_now', online = 1 WHERE username = '$escaped_user'");
}

// Offline-jelzés a régóta inaktív user-eknek
$limit = (int)$config['online_limit'];
db_query("UPDATE users SET online = 0 WHERE last_seen_at < UNIX_TIMESTAMP() - $limit");

?>
