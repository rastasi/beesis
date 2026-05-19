<?php

// XSS escape helper: minden DB-ből vagy user-input-ból származó string,
// ami HTML-be kerül kiírásra, ezen át kell menjen.
function e($s) {
    return htmlspecialchars($s, ENT_QUOTES);
}

// URL ellenőrzés BBCode-link target-ekhez: csak http(s) és mailto.
// Ezzel kizárjuk a javascript: és data: URL-eket.
function safe_url($url) {
    if (preg_match('/^(https?:|mailto:)/i', $url)) {
        return $url;
    }
    return '#';
}

?>
