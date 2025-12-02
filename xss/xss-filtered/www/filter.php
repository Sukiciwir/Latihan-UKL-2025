<?php
function sanitize_xss($input) {
    $input = trim($input);
    
    // Blacklist yang sering dipelajari siswa SMK
    $blacklist = [
        '/script/i',
        '/javascript:/i',
        '/onload/i', '/onerror/i', '/onclick/i', '/onmouseover/i',
        '/onfocus/i', '/onblur/i', '/onchange/i',
        '/alert/i', '/confirm/i', '/prompt/i',
        '/document\./i', '/window\./i', '/location/i',
        '/<img/i', '/<iframe/i', '/<svg/i', '/<body/i', '/<embed/i',
        '/src\s*=/i', '/data:/i', '/base64/i'
    ];
    
    foreach ($blacklist as $pattern) {
        if (preg_match($pattern, $input)) {
            return "<div class='blocked'>[Diblokir oleh WAF]</div>";
        }
    }
    
    // Blokir encode yang terlalu obvious
    if (strpos($input, '&lt;') !== false || strpos($input, '&gt;') !== false) {
        return "<div class='blocked'>[HTML entity diblokir]</div>";
    }
    
    return $input;   // ← KALAU LOLOS, LANGSUNG DI-ECHO TANPA htmlspecialchars()!!
}
?>