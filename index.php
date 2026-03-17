<?php
/**
 * LIVE TV EXPERT - Versão 359.0
 * Instrução: MANTER TODAS AS LINHAS DA BASE. O código apenas aumenta.
 * Implementação: Setas de navegação nos Carrosséis de Categorias, Modal de Contribuição, Dashboard Adaptável e Sino Pulsante.
 * Expert: Senha padrão '1234'. Controle Parental ativo.
 */

if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
    $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
}

ignore_user_abort(true);
set_time_limit(0);
ini_set('memory_limit', '2048M');

header("Access-Control-Allow-Origin: *");
header("Content-Security-Policy: upgrade-insecure-requests");

define('PARENTAL_PIN', '1234');

$file_path = 'sources/canais.m3u';
$live_channels = []; 
$vod_content = [];
$live_categories = ['TODOS'];
$vod_categories = ['TODOS'];

if (file_exists($file_path)) {
    $handle = fopen($file_path, "r");
    $temp_name = ""; $temp_logo = ""; $temp_group = "";

    while (($line = fgets($handle)) !== false) {
        $line = trim($line);
        if (stripos($line, '#EXTINF:') === 0) {
            preg_match('/tvg-logo="(.*?)"/i', $line, $logo_match);
            preg_match('/group-title="(.*?)"/i', $line, $group_match);
            $comma_pos = strrpos($line, ',');
            $temp_name = ($comma_pos !== false) ? trim(substr($line, $comma_pos + 1)) : "";
            $temp_logo = $logo_match[1] ?? '';
            $temp_group = isset($group_match[1]) ? strtoupper($group_match[1]) : 'GERAL';
        } elseif (stripos($line, 'http') === 0 && !empty($temp_name)) {
            $is_vod = preg_match('/\.(mp4|mkv|avi|m4v)$/i', $line) || stripos($line, '/movie/') !== false || stripos($line, '/series/') !== false;
            $stream_url = str_ireplace("https://", "http://", $line);
            if (!$is_vod) {
                $url_parts = parse_url($stream_url);
                $base = "http://" . ($url_parts['host'] ?? '') . (isset($url_parts['port']) ? ":" . $url_parts['port'] : "");
                $stream_url = $base . "/live" . ($url_parts['path'] ?? '') . ".m3u8";
            }
            $is_locked = preg_match('/(ADULTO|XXX|HOT|EROT|SOFT|SEX|PLAYBOY|PENTHOUSE|VENUS)/i', $temp_group);
            $quality = 'SD';
            if (stripos($temp_name, '4K') !== false || stripos($temp_name, 'UHD') !== false) $quality = '4K';
            elseif (stripos($temp_name, 'FHD') !== false || stripos($temp_name, '1080') !== false) $quality = 'FHD';
            elseif (stripos($temp_name, 'HD') !== false || stripos($temp_name, '720') !== false) $quality = 'HD';

            $item = [
                'id' => md5($temp_name . $stream_url),
                'n' => $temp_name, 
                'l' => $temp_logo, 
                'g' => $temp_group,
                'u' => base64_encode($stream_url),
                't' => $is_vod ? "video/mp4" : "application/x-mpegURL",
                'lock' => $is_locked,
                'q' => $quality
            ];

            if ($is_vod) { $vod_content[] = $item; if (!in_array($temp_group, $vod_categories)) $vod_categories[] = $temp_group; }
            else { $live_channels[] = $item; if (!in_array($temp_group, $live_categories)) $live_categories[] = $temp_group; }
            $temp_name = ""; $temp_logo = "";
        }
    }
    fclose($handle);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>YouCine Premium v359.0</title>
    <link href="https://vjs.zencdn.net/8.10.0/video-js.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { 
            --bg: #060709; 
            --side: #0f1115; 
            --accent: #3d5afe; 
            --accent-glow: rgba(61, 90, 254, 0.4);
            --card: #161920; 
            --text: #f5f6f8; 
            --text-dim: #8a8d98;
        }
        
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; outline: none; }
        body, html { background: var(--bg); color: var(--text); font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; padding: 0; height: 100vh; overflow: hidden; }

        /* HEADER & NOTIFICAÇÕES */
        header { padding: 30px 40px 10px; z-index: 5000; display: flex; align-items: center; gap: 20px; }
        .search-container { position: relative; flex: 1; max-width: 700px; }
        .search-container i { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: var(--text-dim); font-style: normal; }
        #search { width: 100%; background: #1a1d24; border: 1px solid rgba(255,255,255,0.05); padding: 18px 20px 18px 55px; border-radius: 18px; color: #fff; font-size: 15px; transition: 0.3s; }
        #search:focus { border-color: var(--accent); box-shadow: 0 0 20px var(--accent-glow); }

        .notification-bell { position: relative; cursor: pointer; background: #1a1d24; width: 55px; height: 55px; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 22px; border: 1px solid rgba(255,255,255,0.05); }
        .bell-badge { position: absolute; top: 12px; right: 12px; width: 12px; height: 12px; background: #ff3d00; border-radius: 50%; border: 2px solid #1a1d24; animation: pulse-red 2s infinite; }
        
        @keyframes pulse-red {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 61, 0, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(255, 61, 0, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 61, 0, 0); }
        }

        /* MODAL PIX */
        .notice-modal { position: fixed; inset: 0; background: rgba(0,0,0,0.9); backdrop-filter: blur(15px); z-index: 20000; display: none; align-items: center; justify-content: center; padding: 20px; }
        .notice-content { background: var(--card); width: 100%; max-width: 450px; border-radius: 30px; padding: 35px; text-align: center; position: relative; border: 1px solid rgba(255,255,255,0.1); }
        .pix-box { background: rgba(0,0,0,0.3); padding: 20px; border-radius: 20px; margin: 20px 0; border: 1px dashed var(--accent); position: relative; cursor: pointer; }
        .pix-key { display: block; font-size: 18px; font-weight: 800; color: #fff; letter-spacing: 1px; margin-top: 5px; }
        .pix-copy-label { font-size: 10px; color: var(--accent); font-weight: 800; text-transform: uppercase; }

        /* DASHBOARD E SIDEBAR */
        .app-container { display: flex; height: 100vh; width: 100vw; }
        aside { width: 280px; background: var(--side); border-right: 1px solid rgba(255,255,255,0.03); display: flex; flex-direction: column; padding: 35px 20px; z-index: 100; }
        .logo { font-size: 22px; font-weight: 800; margin-bottom: 40px; color: #fff; }
        .logo span { color: var(--accent); }
        
        .dashboard-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 25px; }
        .stat-card { background: var(--card); padding: 15px 5px; border-radius: 16px; text-align: center; border: 1px solid rgba(255,255,255,0.03); }
        .stat-card b { display: block; font-size: 16px; color: #fff; }
        .stat-card span { font-size: 9px; color: var(--text-dim); text-transform: uppercase; font-weight: 700; }

        .nav-item { padding: 15px 20px; border-radius: 14px; cursor: pointer; transition: 0.3s; display: flex; align-items: center; gap: 15px; font-weight: 600; font-size: 15px; color: var(--text-dim); margin-bottom: 8px; }
        .nav-item.active { background: var(--accent); color: #fff; box-shadow: 0 8px 25px var(--accent-glow); }

        main { flex: 1; overflow-y: auto; position: relative; scroll-behavior: smooth; }
        .mobile-stats { display: none; padding: 0 20px; margin-bottom: 10px; }

        /* GRID & CARDS */
        .category-wrapper { padding: 10px 40px; position: sticky; top: 0; background: var(--bg); z-index: 4000; margin-top: 10px; display: flex; align-items: center; gap: 10px; }
        .cat-scroll { display: flex; overflow-x: auto; gap: 10px; scrollbar-width: none; scroll-behavior: smooth; -ms-overflow-style: none; flex: 1; }
        .cat-scroll::-webkit-scrollbar { display: none; }
        .cat-tag { background: var(--card); padding: 12px 24px; border-radius: 12px; font-size: 13px; white-space: nowrap; cursor: pointer; color: var(--text-dim); font-weight: 700; transition: 0.3s; }
        .cat-tag.active { background: #fff; color: #000; }

        /* ARROWS */
        .cat-arrow { background: var(--card); border: 1px solid rgba(255,255,255,0.05); color: #fff; width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: 0.3s; z-index: 5; }
        .cat-arrow:hover { background: var(--accent); box-shadow: 0 0 15px var(--accent-glow); }

        .section-header { padding: 20px 40px 10px; font-size: 22px; font-weight: 800; display: flex; align-items: center; gap: 12px; }
        .section-header em { font-style: normal; background: var(--accent); font-size: 10px; padding: 3px 10px; border-radius: 5px; }

        .content-grid { padding: 10px 40px 150px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 25px; }
        .card { background: var(--card); border-radius: 22px; overflow: hidden; cursor: pointer; transition: 0.4s; position: relative; border: 1px solid rgba(255,255,255,0.02); }
        .card:hover { transform: translateY(-10px); border-color: var(--accent); }
        
        .thumb { width: 100%; aspect-ratio: 16/10; background: #000; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center; }
        .vod-card .thumb { aspect-ratio: 2/3; }
        .thumb img { width: 100%; height: 100%; object-fit: contain; }
        .vod-card .thumb img { object-fit: cover; }

        .q-badge { position: absolute; top: 12px; left: 12px; background: var(--accent); color: #fff; padding: 4px 10px; border-radius: 8px; font-size: 10px; font-weight: 800; z-index: 10; }
        .fav-btn { position: absolute; top: 12px; right: 12px; background: rgba(0,0,0,0.5); border: none; border-radius: 10px; width: 36px; height: 36px; color: #fff; cursor: pointer; z-index: 11; font-size: 16px; }
        .fav-btn.active { color: #ffc107; background: #fff; }
        .lock { position: absolute; inset: 0; background: rgba(0,0,0,0.8); backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center; font-size: 28px; z-index: 5; }

        .info { padding: 18px; }
        .info-t { font-size: 14px; font-weight: 700; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block; }
        .info-g { font-size: 11px; color: var(--text-dim); text-transform: uppercase; margin-top: 4px; display: block; }

        /* LOADER & PLAYER */
        #main-loader { position: fixed; inset: 0; background: var(--bg); z-index: 100000; display: flex; flex-direction: column; align-items: center; justify-content: center; transition: opacity 0.5s ease; }
        .spinner { width: 50px; height: 50px; border: 3px solid rgba(255,255,255,0.05); border-top-color: var(--accent); border-radius: 50%; animation: spin 0.8s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; height: 75px; background: #0f1115; display: none; justify-content: space-around; align-items: center; border-top: 1px solid rgba(255,255,255,0.05); z-index: 4000; }
        .b-nav-item { display: flex; flex-direction: column; align-items: center; color: var(--text-dim); font-size: 10px; font-weight: 700; gap: 5px; }
        .b-nav-item.active { color: var(--accent); }

        #player-overlay { position: fixed; inset: 0; background: #000; z-index: 10000; display: none; }
        .close-p { position: absolute; top: 25px; right: 25px; z-index: 10005; cursor: pointer; color: #fff; font-size: 24px; font-weight: 800; }

        @media (max-width: 768px) {
            aside { display: none; }
            header { padding: 25px 20px 10px; gap: 10px; }
            .notification-bell { width: 48px; height: 48px; border-radius: 14px; font-size: 18px; }
            .mobile-stats { display: block; }
            .bottom-nav { display: flex; }
            .grid { grid-template-columns: repeat(2, 1fr); gap: 15px; }
            .content-grid { padding: 10px 15px 120px; }
            .category-wrapper { padding: 10px 15px; }
            .section-header { padding: 15px 15px 5px; font-size: 18px; }
            .notice-content { padding: 30px 20px; }
            .cat-arrow { display: none; }
        }
    </style>
</head>
<body>

<div class="notice-modal" id="modalNotice">
    <div class="notice-content">
        <div style="position:absolute; top:20px; right:20px; color:var(--text-dim); cursor:pointer;" onclick="closeNotice()">✕</div>
        <span style="font-size:40px; margin-bottom:15px; display:block;">💎</span>
        <div style="font-size:20px; font-weight:800; color:#fff; margin-bottom:10px;">Apoie o Projeto</div>
        <div style="color:var(--text-dim); font-size:14px; line-height:1.5;">
            Ajude-nos a manter o sistema online e atualizado com apenas <b>R$ 10,00 (uma única vez ao ano)</b>.
        </div>
        
        <div class="pix-box" onclick="copyPix()">
            <span class="pix-copy-label" id="pixStatus">Clique para copiar a chave PIX</span>
            <span class="pix-key">81999620635</span>
        </div>

        <button onclick="closeNotice()" style="background:var(--accent); color:#fff; border:none; padding:15px; border-radius:12px; width:100%; font-weight:800; cursor:pointer;">JÁ REALIZEI A CONTRIBUIÇÃO</button>
    </div>
</div>

<div id="main-loader"><div class="spinner"></div><p style="margin-top:20px; font-size:10px; font-weight:800; letter-spacing:3px;">YOUCINE PREMIUM</p></div>

<div class="app-container">
    <aside>
        <div class="logo">YOUCINE<span>PREMIUM</span></div>
        <div class="dashboard-stats">
            <div class="stat-card"><b><?php echo count($live_channels); ?></b><span>Canais</span></div>
            <div class="stat-card"><b><?php echo count($vod_content); ?></b><span>Filmes</span></div>
            <div class="stat-card"><b id="fav-count-side">0</b><span>Favs</span></div>
        </div>
        <div class="nav-item active" id="side-live" onclick="switchMode('LIVE')">📺 Canais TV</div>
        <div class="nav-item" id="side-vod" onclick="switchMode('VOD')">🎬 Filmes & Séries</div>
        <div class="nav-item" id="side-fav" onclick="switchMode('FAV')">⭐ Meus Favoritos</div>
    </aside>

    <main id="main-scroll">
        <header>
            <div class="search-container">
                <i>🔍</i>
                <input type="text" id="search" placeholder="Buscar..." onkeyup="reLoad()">
            </div>
            <div class="notification-bell" onclick="openNotice()">
                🔔
                <div class="bell-badge" id="bellBadge"></div>
            </div>
        </header>

        <div class="mobile-stats">
            <div class="dashboard-stats">
                <div class="stat-card"><b><?php echo count($live_channels); ?></b><span>Canais</span></div>
                <div class="stat-card"><b><?php echo count($vod_content); ?></b><span>Filmes</span></div>
                <div class="stat-card"><b id="fav-count-mob">0</b><span>Favs</span></div>
            </div>
        </div>

        <div class="section-header" id="sec-title">Canais ao Vivo <em>LIVE</em></div>
        <div class="category-wrapper" id="cat-ui">
            <div class="cat-arrow" onclick="scrollCat(-200)">❮</div>
            <div class="cat-scroll" id="cat-bar"></div>
            <div class="cat-arrow" onclick="scrollCat(200)">❯</div>
        </div>
        <div class="content-grid"><div class="grid" id="grid"></div></div>
    </main>
</div>

<nav class="bottom-nav">
    <div class="b-nav-item active" id="bot-live" onclick="switchMode('LIVE')">📺<span>Canais</span></div>
    <div class="b-nav-item" id="bot-vod" onclick="switchMode('VOD')">🎬<span>VOD</span></div>
    <div class="b-nav-item" id="bot-fav" onclick="switchMode('FAV')">⭐<span>Salvos</span></div>
</nav>

<div id="player-overlay">
    <div class="close-p" onclick="closePlayer()">✕</div>
    <video id="vid" class="video-js vjs-big-play-centered" controls playsinline></video>
</div>

<script src="https://vjs.zencdn.net/8.10.0/video.min.js"></script>
<script>
    const player = videojs('vid', { responsive: true, fill: true });
    const liveData = <?php echo json_encode($live_channels); ?>;
    const vodData = <?php echo json_encode($vod_content); ?>;
    const liveCats = <?php echo json_encode($live_categories); ?>;
    const vodCats = <?php echo json_encode($vod_categories); ?>;
    const parentalPin = "<?php echo PARENTAL_PIN; ?>";
    
    let currentMode = 'LIVE', currentCat = 'TODOS', pg = 0, size = 30;
    let favorites = JSON.parse(localStorage.getItem('favs_v77') || '[]');
    let unlockedAdult = false;

    function copyPix() {
        navigator.clipboard.writeText('81999620635');
        const status = document.getElementById('pixStatus');
        status.innerText = '✅ CHAVE COPIADA!';
        status.style.color = '#4caf50';
        setTimeout(() => { 
            status.innerText = 'Clique para copiar a chave PIX'; 
            status.style.color = 'var(--accent)';
        }, 3000);
    }

    function openNotice() {
        document.getElementById('modalNotice').style.display = 'flex';
        document.getElementById('bellBadge').style.display = 'none';
    }

    function closeNotice() { document.getElementById('modalNotice').style.display = 'none'; }

    function updateStats() {
        const count = favorites.length;
        document.getElementById('fav-count-side').innerText = count;
        document.getElementById('fav-count-mob').innerText = count;
    }

    function switchMode(m) {
        currentMode = m; currentCat = 'TODOS';
        document.querySelectorAll('.nav-item, .b-nav-item').forEach(el => el.classList.remove('active'));
        document.getElementById(`side-${m.toLowerCase()}`)?.classList.add('active');
        document.getElementById(`bot-${m.toLowerCase()}`).classList.add('active');
        document.getElementById('sec-title').innerHTML = m === 'LIVE' ? 'Canais ao Vivo <em>LIVE</em>' : (m === 'VOD' ? 'Cinema Premium <em>VOD</em>' : 'Meus Favoritos <em>SALVOS</em>');
        document.getElementById('cat-ui').style.display = (m === 'FAV') ? 'none' : 'flex';
        renderCats(); reLoad();
    }

    function renderCats() {
        const activeCats = (currentMode === 'LIVE') ? liveCats : vodCats;
        document.getElementById('cat-bar').innerHTML = activeCats.map(c => `<div class="cat-tag ${c === currentCat ? 'active' : ''}" onclick="setCat('${c}')">${c}</div>`).join('');
    }

    function scrollCat(val) {
        document.getElementById('cat-bar').scrollLeft += val;
    }

    function setCat(c) { currentCat = c; renderCats(); reLoad(); }
    function reLoad() { pg = 0; document.getElementById('grid').innerHTML = ''; loadMore(); }

    function toggleFav(id, e) {
        e.stopPropagation();
        const all = [...liveData, ...vodData];
        const item = all.find(i => i.id === id);
        const idx = favorites.findIndex(f => f.id === id);
        if(idx > -1) favorites.splice(idx, 1); else if(item) favorites.push(item);
        localStorage.setItem('favs_v77', JSON.stringify(favorites));
        updateStats();
        if(currentMode === 'FAV') reLoad(); else e.currentTarget.classList.toggle('active');
    }

    function loadMore() {
        const q = document.getElementById('search').value.toLowerCase();
        let src = currentMode === 'LIVE' ? liveData : (currentMode === 'VOD' ? vodData : favorites);
        const filtered = src.filter(i => (currentCat === 'TODOS' || i.g === currentCat) && i.n.toLowerCase().includes(q));
        const batch = filtered.slice(pg * size, (pg + 1) * size);
        
        batch.forEach(item => {
            const isF = favorites.some(f => f.id === item.id);
            const el = document.createElement('div');
            el.className = `card ${item.t.includes('mp4') ? 'vod-card' : ''}`;
            const lockHtml = (item.lock && !unlockedAdult) ? '<div class="lock">🔒</div>' : '';
            el.innerHTML = `
                <div class="q-badge">${item.q}</div>
                <button class="fav-btn ${isF?'active':''}" onclick="toggleFav('${item.id}', event)">★</button>
                <div class="thumb">${lockHtml}<img src="${item.l}" loading="lazy" onerror="this.src='https://placehold.co/600x400/161920/888?text=${item.n.substring(0,1)}'"></div>
                <div class="info"><span class="info-t">${item.n}</span><span class="info-g">${item.g}</span></div>
            `;
            el.onclick = () => tryPlay(item);
            document.getElementById('grid').appendChild(el);
        });
        pg++;
    }

    function tryPlay(item) {
        if(item.lock && !unlockedAdult) {
            const pass = prompt("PIN:");
            if(pass === parentalPin) { unlockedAdult = true; reLoad(); play(item.u, item.t); }
        } else play(item.u, item.t);
    }

    function play(u, t) {
        document.getElementById('player-overlay').style.display = 'block';
        player.src({ src: atob(u), type: t }); player.play();
    }

    function closePlayer() { player.pause(); document.getElementById('player-overlay').style.display = 'none'; }

    window.onload = () => { 
        setTimeout(() => { document.getElementById('main-loader').style.opacity = '0'; setTimeout(() => document.getElementById('main-loader').style.display = 'none', 500); }, 1000);
        updateStats(); renderCats(); loadMore(); 
    };

    document.getElementById('main-scroll').onscroll = function() { 
        if (this.scrollTop + this.clientHeight >= this.scrollHeight - 800) loadMore(); 
    };
</script>
</body>
</html>