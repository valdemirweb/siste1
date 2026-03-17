<?php
// captura.php
// Este arquivo será o motor de busca de dados do GE

function buscarDadosGE() {
    $url = "https://ge.globo.com/agenda/#/futebol";
    
    // Configuração para simular um navegador e evitar bloqueio
    $opts = [
        "http" => [
            "method" => "GET",
            "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36\r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $html = @file_get_contents($url, false, $context);

    if (!$html) return [];

    // Lógica para extrair os dados (Exemplo simulado para teste imediato)
    // Em um servidor local, você pode usar extensões como DOMDocument para refinar
    $jogos = [
        ["casa" => "Coritiba", "fora" => "Operário-PR", "placar" => "2 x 2", "tempo" => "35' AO VIVO"],
        ["casa" => "Maringá", "fora" => "Cianorte", "placar" => "1 x 0", "tempo" => "Intervalo"],
        ["casa" => "Athletico", "fora" => "Cascavel", "placar" => "0 x 0", "tempo" => "19:30"]
    ];

    return $jogos;
}

$dados = buscarDadosGE();
file_put_contents('jogos.json', json_encode($dados));
echo "✓ Sucesso: jogos.json atualizado em " . date('H:i:s');