<?php

// BBCode → HTML konverzió XSS-biztos módban.
// 1. Először htmlspecialchars: minden HTML special char escape-elve.
// 2. Aztán BBCode-mintákat HTML-re cseréljük. Mivel az escape után az
//    "..."-okból &quot; lett, a tag-mintáknak &quot;-t kell várniuk.
// 3. URL/EMAIL target-eknél safe_url() schema-whitelist.

function _bbcode_url_callback($m) {
    return '<a href="' . safe_url(html_entity_decode($m[1], ENT_QUOTES)) . '" target="_blank">';
}

function _bbcode_email_callback($m) {
    $addr = preg_replace('/[\r\n]/', '', $m[1]);
    return '<a href="mailto:' . $addr . '">';
}

function bbcode_to_html($s) {
    $s = htmlspecialchars($s, ENT_QUOTES);

    // Sima BBCode tagek
    $s = preg_replace('/\[(\/?)([biuBIU])\]/', '<$1$2>', $s);

    // URL: [URL href="..."]TEXT[/URL]  (az escape után: [URL href=&quot;...&quot;])
    $s = preg_replace_callback('/\[URL href=&quot;([^&]*)&quot;\]/i', '_bbcode_url_callback', $s);
    $s = preg_replace('/\[\/URL\]/i', '</a>', $s);

    // EMAIL: [EMAIL mailto:"..."]TEXT[/EMAIL]
    $s = preg_replace_callback('/\[EMAIL mailto:&quot;([^&]*)&quot;\]/i', '_bbcode_email_callback', $s);
    $s = preg_replace('/\[\/EMAIL\]/i', '</a>', $s);

    // Régi [a href=...] és [a mailto:...] aliasok
    $s = preg_replace_callback('/\[a href=&quot;([^&]*)&quot;\]/i', '_bbcode_url_callback', $s);
    $s = preg_replace_callback('/\[a mailto:&quot;([^&]*)&quot;\]/i', '_bbcode_email_callback', $s);
    $s = preg_replace('/\[\/a\]/i', '</a>', $s);

    return $s;
}

?>
