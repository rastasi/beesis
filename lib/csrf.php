<?php

// CSRF token kezelés. A token a session-ben él, minden POST form-ba
// beágyazva _csrf hidden input-ként. Feldolgozáskor a csrf_check() ellenőriz.

function csrf_token() {
    if (!isset($_SESSION['_csrf']) || $_SESSION['_csrf'] == '') {
        $_SESSION['_csrf'] = md5(uniqid(mt_rand(), true));
    }
    return $_SESSION['_csrf'];
}

function csrf_field() {
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

// POST kérésnél ellenőrzi a tokent. Ha érvénytelen, megszakítja a kérést.
function csrf_check() {
    if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
        return true;
    }
    if (!isset($_POST['_csrf']) || $_POST['_csrf'] !== csrf_token()) {
        die('CSRF token érvénytelen. Kérlek frissítsd az oldalt és próbáld újra.');
    }
    return true;
}

?>
