<?php

// Auth helper-ek. PHP 4 register_globals világban a session-változók
// global scope-ban vannak, így itt csak olvassuk őket.

function is_logged_in() {
    global $nev;
    return isset($nev) && $nev != '';
}

function is_admin() {
    global $admin, $adminpass;
    return isset($admin) && $admin == $adminpass;
}

function current_user() {
    global $nev;
    return isset($nev) ? $nev : '';
}

?>
