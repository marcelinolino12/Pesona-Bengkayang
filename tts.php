<?php
header("Content-Type: audio/mpeg");
header("Cache-Control: public, max-age=86400");
$q = isset($_GET['q']) ? substr(trim($_GET['q']), 0, 200) : 'Halo';
$url = "https://translate.googleapis.com/translate_tts?ie=UTF-8&client=gtx&tl=id&q=" . urlencode($q);
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0");
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
$audio = curl_exec($ch);
curl_close($ch);
echo $audio;
