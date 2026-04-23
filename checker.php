<?php

$replace = array(
    "/[\x{FF21}-\x{FF3A}]/u", // fullwidth A–Z
    "/[\x{FF41}-\x{FF5A}]/u",  
    "/[\x{FF10}-\x{FF19}]/u",
    "/[\x{2460}-\x{2473}]/u",
    "/[\x{24F5}-\x{24FE}]/u",
    "/[\x{24B6}-\x{24CF}]/u",
    "/[\x{24D0}-\x{24E9}]/u",
    "/[\x{2474}-\x{2487}]/u",
    "/!/", "/\?/", "/＝/", "/＆/", "/&/", "/％/",
    "/©/", "/＃/", "/×/", "/™/", "/①/", "/②/", "/�/", "/Ⓒ/", "/®/", "/☆/", "/♡/", "/●/", "/ ̶/"
);

$fullText = $_POST["text"] ?? ""; // Fallback if not posted

// Escape the text to prevent XSS (do this *after* replacements if you want to preserve styling)
$safe_text = htmlspecialchars($fullText, ENT_QUOTES, 'UTF-8');

$foundAny = false;
$foundChars = [];

if( isset($_POST['submit'])) {
// Go through each regex and find matches
foreach ($replace as $pattern) {
    if (preg_match_all($pattern, $fullText, $matches)) {
        $foundAny = true;
        
        foreach ($matches[0] as $match) {
            $escaped = htmlspecialchars($match, ENT_QUOTES, 'UTF-8');
            // Avoid re-highlighting same character
            if (!in_array($escaped, $foundChars)) {
                $foundChars[] = $escaped;
            }

            // Highlight in the main text
            $safe_text = preg_replace(
                '/' . preg_quote($escaped, '/') . '/',
                "<span style='background-color: tomato; font-weight: bold; '>$escaped</span>",
                $safe_text
            );
        }
    }
}

}

// Output the found characters
echo "<b>Found:</b>";
if ($foundAny) {
    foreach ($foundChars as $char) {
        echo "<span style='background-color: yellow; font-weight: bold; border-radius: 4px;'>$char</span> ";
    }
} else {
    echo "None";
}

echo "<br><br><b>Full text:</b><br><div style='white-space: pre-wrap;'>$safe_text</div>";


?>
