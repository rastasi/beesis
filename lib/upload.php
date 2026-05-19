<?php

// File upload validációs helper-ek.
// A PHP 4 register_globals = on miatt a feltöltött fájl tmp_name elérhető
// a $foo változóban, de a teljes metaadat csak $_FILES['foo']-ban.

// Sikeres a feltöltés és kép-validáció után true-t ad vissza.
function validate_image_upload($field) {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] != 0) {
        return false;
    }
    $f = $_FILES[$field];
    if (!is_uploaded_file($f['tmp_name'])) {
        return false;
    }
    if ($f['size'] > 200 * 1024) {
        return false;
    }
    $info = @getimagesize($f['tmp_name']);
    if ($info === false) {
        return false;
    }
    $allowed_types = array(1, 2, 3); // GIF, JPEG, PNG (IMAGETYPE_*)
    if (!in_array($info[2], $allowed_types)) {
        return false;
    }
    return true;
}

// CSS upload: csak .css kiterjesztés, max 50KB, nincs benne PHP-tag.
function validate_css_upload($field) {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] != 0) {
        return false;
    }
    $f = $_FILES[$field];
    if (!is_uploaded_file($f['tmp_name'])) {
        return false;
    }
    if ($f['size'] > 50 * 1024) {
        return false;
    }
    if (!preg_match('/\.css$/i', $f['name'])) {
        return false;
    }
    $content = file_get_contents($f['tmp_name']);
    if (strpos($content, '<?') !== false || strpos($content, '<%') !== false) {
        return false;
    }
    return true;
}

// Filename sanitize: csak alfanumerikus + . _ -
function safe_filename($name) {
    return preg_replace('/[^a-zA-Z0-9._-]/', '', $name);
}

?>
