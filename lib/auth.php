<?php

// Auth helper-ek. A session-változókat olvassák.

function is_logged_in() {
    return isset($_SESSION['username']) && $_SESSION['username'] != '';
}

function is_admin() {
    global $config;
    return isset($_SESSION['admin']) && $_SESSION['admin'] == $config['admin_password'];
}

function current_username() {
    return isset($_SESSION['username']) ? $_SESSION['username'] : '';
}

function current_theme() {
    global $config;
    return isset($_SESSION['theme']) && $_SESSION['theme'] != '' ? $_SESSION['theme'] : $config['default_style'];
}

?>
