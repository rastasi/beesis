<?php

// Jelszó hash helper. PHP 4.x-en nincs password_hash() — a crypt()
// szolgáltat hasonló célt (Linux/glibc-en MD5-crypt: $1$salt$hash).
// A stored hash a salt-ot is tartalmazza, így crypt($plain, $stored)
// pontosan reprodukálja a hash-t ha a $plain helyes.

function password_make($plain) {
    return crypt($plain);
}

function password_check($plain, $stored) {
    if ($stored == '') {
        return false;
    }
    // Legacy plain-text: ha a stored érték nem $-prefixű, plain egyenlőség.
    if (substr($stored, 0, 1) != '$') {
        return $plain === $stored;
    }
    return crypt($plain, $stored) === $stored;
}

// Ha még nincs hash-elve (régi plain-text rekord), újra-hash-elendő login után.
function password_needs_rehash($stored) {
    return $stored == '' || substr($stored, 0, 1) != '$';
}

?>
