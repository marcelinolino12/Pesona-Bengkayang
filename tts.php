<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: audio/mpeg");
header("Cache-Control: no-cache, must-revalidate");
$q = isset($_GET['q']) ? substr(trim($_GET['q']), 0, 200) : 'Halo';
function ambilAudio($url) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36");
    curl_setopt($ch, CURLOPT_REFERER, "https://translate.google.com/");
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 8);
    $data = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($code === 200 && strlen($data) > 500) ? $data : false;
}
// Coba server 1 (tw-ob)
$audio = ambilAudio("https://translate.google.com/translate_tts?ie=UTF-8&client=tw-ob&tl=id&q=" . urlencode($q));
// Jika diblokir, coba server 2 (gtx)
if (!$audio) {
    $audio = ambilAudio("https://translate.googleapis.com/translate_tts?ie=UTF-8&client=gtx&tl=id&q=" . urlencode($q));
}
if ($audio) {
    echo $audio;
} else {
    http_response_code(502);
}
