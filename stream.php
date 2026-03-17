<?php
// Permite que seu sistema acesse os dados sem bloqueio de CORS
header("Access-Control-Allow-Origin: *");

// Pega a URL codificada vinda do index.php
$url = base64_decode(urldecode($_GET['u']));
if (!$url) die("URL Inválida");

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, false); // Repassa o fluxo de vídeo diretamente
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');

// O segredo: Simula que o acesso está vindo do próprio domínio tyzic.xyz
curl_setopt($ch, CURLOPT_REFERER, 'https://tyzic.xyz/'); 

// Define o cabeçalho correto para o player reconhecer o vídeo
if (strpos($url, 'm3u8') !== false) {
    header("Content-Type: application/x-mpegURL");
} else {
    header("Content-Type: video/mp4");
}

curl_exec($ch);
curl_close($ch);