<?php
// pastikan file ini disimpan sebagai .php (mis. index.php / berita.php)
include "config.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Triple A Advisory - News & Updates</title>
    <style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
    color: #e0e0e0;
    background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 100%);
    background-attachment: fixed;
    min-height: 100vh;
}

/* ==========================
   HEADER
========================== */
header{
    width:100%;
    padding:15px 40px;
    background:rgba(0,0,0,0.25);
    backdrop-filter:blur(12px);
    border-bottom:1px solid rgba(0,212,255,0.2);
    display:flex;
    align-items:center;
    justify-content:space-between;
    top:0;
    z-index:999;
    box-shadow:0 0 25px rgba(0,212,255,0.15);
}

/* Logo kiri */
header .logo-box{
    display:flex;
    align-items:center;
    gap:10px;
}

header .logo-box img{
    height:60px;
    filter:drop-shadow(0 0 8px rgba(0,212,255,0.6));
}

/* Judul tengah */
header .title{
    flex:1;
    text-align:center;
    font-size:2rem;
    font-weight:700;
    color:#00d4ff;
    text-shadow:0 0 15px rgba(0,212,255,0.7);
}

/* Menu kanan */
header nav ul{
    list-style:none;
    display:flex;
    gap:20px;
}

header nav ul li a{
    color:#e0e0e0;
    text-decoration:none;
    font-size:1rem;
    padding:8px 14px;
    border-radius:8px;
    transition:0.3s;
}

header nav ul li a:hover{
    background:rgba(0,212,255,0.3);
    color:#000;
}

        /* ---------- Ticker ---------- */
       .ticker-container {
    background: linear-gradient(135deg, #1a1a2e 0%, #0f0f23 100%);
    box-shadow: 0 0 20px rgba(0,212,255,0.2);
}

        /* ---------- Main layout ---------- */
        .container{
            max-width:1200px;
            margin:22px auto;
            padding:0 18px;
            display:grid;
            grid-template-columns: 2fr 1fr;
            gap:24px;
            align-items:start;
        }

        /* ---------- News Section (Bloomberg style) ---------- */
       /* ---------- News Section (Bloomberg Futuristic Glassmorphism) ---------- */
.news-section h2{
    color:#00d4ff;
    margin-bottom:16px;
    font-size:1.45rem;
    border-bottom:2px solid rgba(0,212,255,0.25);
    padding-bottom:8px;
    text-shadow:0 0 12px rgba(0,212,255,0.5);
}

.news-list{
    display:flex;
    flex-direction:column;
    gap:20px;
}

.news-card{
    display:flex;
    gap:18px;
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-radius:14px;
    padding:16px;
    border:1px solid rgba(0,212,255,0.25);
    box-shadow:0 0 25px rgba(0,212,255,0.18);
    transition: transform .2s ease, box-shadow .2s ease, border .2s;
}

.news-card:hover{
    transform:translateY(-5px);
    box-shadow:0 0 35px rgba(0,212,255,0.35);
    border:1px solid rgba(0,255,170,0.45);
}

.news-thumb{
    width:220px;
    height:135px;
    border-radius:12px;
    overflow:hidden;
    flex-shrink:0;
    background:#111;
    border:1px solid rgba(0,212,255,0.2);
    box-shadow:0 0 18px rgba(0,212,255,0.15);
}

.news-thumb img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}

.news-content{
    flex:1;
    display:flex;
    flex-direction:column;
}

.news-title{
    font-size:1.25rem;
    color:#fff;
    font-weight:700;
    margin-bottom:6px;
    text-shadow:0 0 8px rgba(255,255,255,0.25);
    line-height:1.3;
}

.news-meta{
    font-size:0.88rem;
    color:#a8c4d8;
    margin-bottom:12px;
    opacity:0.9;
}

.news-summary{
    color:#d3d9df;
    font-size:1rem;
    margin-bottom:14px;
    line-height:1.55;
    opacity:0.95;
}

.read-more{
    align-self:flex-start;
    display:inline-block;
    padding:9px 16px;
    border-radius:8px;
    text-decoration:none;
    font-weight:700;
    color:#000;
    background:#00d4ff;
    box-shadow:0 0 12px rgba(0,212,255,0.4);
    border:1px solid rgba(255,255,255,0.3);
    transition: all .2s ease;
}

.read-more:hover{
    transform:translateX(6px);
    background:#00ffaa;
    box-shadow:0 0 14px rgba(0,255,170,0.5);
}

        /* =========================================================
   SIDEBAR
   ========================================================= */
.sidebar {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.sidebar-widget {
    background: linear-gradient(135deg, #1a1a2e 0%, #0f0f23 100%);
    color: #e0e0e0;
    text-align: center;
    padding: 1.5rem;
    border: 1px solid rgba(0,212,255,0.3);
    box-shadow: 0 0 20px rgba(0,212,255,0.2);
}

.sidebar-widget h3 {
    color: #00d4ff;
    margin-bottom: 1rem;
    font-size: 1.4rem;
    border-bottom: 2px solid #333;
    padding-bottom: 0.5rem;
}

/* =========================================================
   TOPIK POPULER (Special Widget)
   ========================================================= */
.topic-widget {
    padding: 1.2rem;
}

.topic-widget .topic-item a {
    padding: 0.5rem 0.7rem;
    font-size: 0.95rem;
}

.topic-widget h3 {
    margin-bottom: 1rem;
    font-size: 1.3rem;
}

.topic-widget .topic-item {
    margin-bottom: 0.5rem;
}

.topic-list {
    list-style: none;
}

.topic-item {
    margin-bottom: 0.8rem;
}

.topic-item a {
    display: flex;
    align-items: center;
    padding: 0.8rem;
    background: rgba(255,255,255,0.1);
    border-radius: 8px;
    color: #e0e0e0;
    text-decoration: none;
    transition: all 0.3s;
    border-left: 3px solid transparent;
}

.topic-item a:hover {
    background: #00d4ff;
    color: #000;
    border-left-color: #764ba2;
    transform: translateX(5px);
}

.topic-item a::before {
    content: '📌';
    margin-right: 0.8rem;
    font-size: 1.2rem;
}

/* =========================================================
   STATS WIDGET
   ========================================================= */
.stats-widget {
    background: linear-gradient(135deg, #1a1a2e 0%, #0f0f23 100%);
    color: #e0e0e0;
    text-align: center;
    padding: 1.5rem;
    border: 1px solid rgba(0,212,255,0.3);
    box-shadow: 0 0 20px rgba(0,212,255,0.2);
}

.stats-widget h3 {
    color: #00d4ff;
    border-bottom: 2px solid rgba(0,212,255,0.5);
    padding-bottom: 0.5rem;
    text-shadow: 0 0 10px rgba(0,212,255,0.5);
}

.stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-top: 1rem;
}

.stat-box {
    background: rgba(0,0,0,0.6);
    padding: 1rem;
    border-radius: 8px;
    border: 1px solid rgba(0,212,255,0.2);
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
}

.stat-box::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(0,212,255,0.1), transparent);
    transition: left 0.5s;
}

.stat-box:hover::before {
    left: 100%;
}

.stat-box h4 {
    font-size: 2rem;
    margin-bottom: 0.5rem;
    color: #00ff88;
    text-shadow: 0 0 10px rgba(0,255,136,0.5);
}

.stat-box p {
    font-size: 0.9rem;
    opacity: 0.9;
    color: #bbb;
}

/* =========================================================
   CHART WIDGET
   ========================================================= */
.chart-widget {
    background: linear-gradient(135deg, #1a1a2e 0%, #0f0f23 100%);
    color: #e0e0e0;
    text-align: center;
    padding: 1.5rem;
    border: 1px solid rgba(0,212,255,0.3);
    box-shadow: 0 0 20px rgba(0,212,255,0.2);
}

.chart-widget h3 {
    color: #00d4ff;
    margin-bottom: 1rem;
    font-size: 1.4rem;
    border-bottom: 2px solid #333;
    padding-bottom: 0.5rem;
}

/* =========================================================
   FOOTER
   ========================================================= */
footer {
    margin-top: 60px;
    padding: 40px 20px;
    background: rgba(0,0,0,0.25);
    backdrop-filter: blur(12px);
    border-top: 1px solid rgba(0,212,255,0.25);
    text-align: center;
    color: #e0e0e0;
    box-shadow: 0 0 25px rgba(0,212,255,0.2);
}

footer .footer-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: #00d4ff;
    margin-bottom: 10px;
}

footer p {
    opacity: 0.8;
    margin-top: 10px;
    font-size: 0.9rem;
}

footer .social {
    margin-top: 15px;
}

footer .social a {
    margin: 0 10px;
    color: #00d4ff;
    text-decoration: none;
    font-size: 1.4rem;
    transition: 0.3s;
}

footer .social a:hover {
    color: #00ffaa;
}

/* =========================================================
   RESPONSIVE
   ========================================================= */
@media (max-width: 968px) {
    .container {
        grid-template-columns: 1fr;
    }

    .news-article h2 {
        font-size: 1.5rem;
    }

    .news-meta {
        flex-direction: column;
        gap: 0.5rem;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }
}

/* =========================================================
   LOADING ANIMATION
   ========================================================= */
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.loading {
    animation: pulse 1.5s ease-in-out infinite;
}

/* =========================================================
   LOGO IMAGE
   ========================================================= */
.logo img {
    height: 70px;
    width: auto;
    display: block;
    filter: drop-shadow(0 0 10px rgba(0,212,255,0.6));
}

    </style>
      
</head>
<body>

<header>
    <div class="logo-box">
        <img src="logo.img.png" alt="Triple A Advisory Logo">
    </div>

    <div class="title">Professional Trading Advisory</div>

    <nav>
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="berita.php">Berita</a></li>
            <li><a href="login.php">Login Admin</a></li>
        </ul>
    </nav>
</header>

<!-- Ticker -->
<div class="ticker-container">
<script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
{
  "symbols": [
    {"proName":"BITSTAMP:BTCUSD","title":"Bitcoin"},
    {"proName":"BITSTAMP:ETHUSD","title":"Ethereum"},
    {"description":"IHSG","proName":"IDX:COMPOSITE"},
    {"description":"BBCA","proName":"IDX:BBCA"},
    {"description":"BBRI","proName":"IDX:BBRI"},
    {"description":"BMRI","proName":"IDX:BMRI"},
    {"description":"BBNI","proName":"IDX:BBNI"},
    {"description":"ASII","proName":"IDX:ASII"},
    {"description":"TLKM","proName":"IDX:TLKM"},
    {"description":"USD/IDR","proName":"FX_IDC:USDIDR"}
  ],
  "showSymbolLogo": true,
  "isTransparent": false,
  "displayMode": "adaptive",
  "colorTheme": "dark",
  "locale": "id"
}
</script>
</div>

<!-- Main -->
<div class="container">

    <!-- News -->
    <div class="news-section">
    <h2>BERITA TERBARU</h2>

    <div class="news-list">
        <?php
        $sql = "SELECT * FROM berita ORDER BY berita_id DESC";
        $hasil = mysqli_query($config, $sql);

        while ($data = mysqli_fetch_array($hasil)) {
        ?>
        <article class="news-card">
            
            <div class="news-thumb">
                <img src="admin/<?php echo $data['berita_gambar']; ?>" alt="">
            </div>

            <div class="news-content">
                <h3 class="news-title"><?php echo $data['berita_judul']; ?></h3>
                <p class="news-summary"><?php echo $data['berita_isi']; ?></p>

                <!-- Read More: jika ada link eksternal → buka link, jika kosong → ke detail -->
                <?php if ($data['berita_link'] != "") { ?>
                    <a class="read-more" 
                       href="<?php echo $data['berita_link']; ?>" 
                       target="_blank">
                       Read More →
                    </a>
                <?php } else { ?>
                   <a class="read-more" href="<?php echo $data['berita_link']; ?>" 
                     target="_blank" rel="noopener noreferrer">
                        Read More →
                        </a>

                <?php } ?>

            </div>

        </article>
        <?php } ?>
    </div>
</div>


    <!-- Sidebar -->
    <aside class="sidebar">
        <!-- Topik Populer -->
        <div class="sidebar-widget topic-widget">
            <h3>Topik Populer</h3>
            <ul class="topic-list">
                <?php
                $topik = mysqli_query($config, "SELECT * FROM topik_populer ORDER BY topik_id DESC LIMIT 8");
                while ($t = mysqli_fetch_array($topik)) {
                ?>
                    <li class="topic-item"><a href="#"><?php echo htmlspecialchars($t['topik_nama']); ?></a></li>
                <?php } ?>
            </ul>
        </div>

        <!-- Our Impact -->
        <div class="sidebar-widget stats-widget">
            <h3>Our Impact</h3>
            <div class="stats-grid">
                <div class="stat-box"><h4>$5.5B</h4><p>Transactions</p></div>
                <div class="stat-box"><h4>93%</h4><p>Success Rate</p></div>
                <div class="stat-box"><h4>25+</h4><p>Years Exp</p></div>
                <div class="stat-box"><h4>100+</h4><p>Clients</p></div>
            </div>
        </div>

        <!-- Chart IHSG -->
        <div class="sidebar-widget chart-widget">
            <h3>Chart IHSG</h3>
            <div class="tradingview-widget-container">
                <div class="tradingview-widget-container__widget"></div>
                <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-mini-symbol-overview.js" async>
                {
                  "symbol": "IDX:COMPOSITE",
                  "width": "100%",
                  "height": 220,
                  "locale": "id",
                  "dateRange": "12M",
                  "colorTheme": "dark",
                  "trendLineColor": "#37a6ef",
                  "underLineColor": "#1a1a2e",
                  "isTransparent": false,
                  "autosize": false,
                  "largeChartUrl": ""
                }
                </script>
            </div>
        </div>

        <!-- Kategori -->
        <div class="sidebar-widget">
            <h3>Kategori</h3>
            <ul class="topic-list">
                <?php
                $kategori = mysqli_query($config, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                while ($row = mysqli_fetch_assoc($kategori)) {
                ?>
                <li class="topic-item">
                    <a href="<?php echo htmlspecialchars($row['link_kategori']); ?>" target="_blank" rel="noopener noreferrer">
                        <?php echo htmlspecialchars($row['nama_kategori']); ?>
                    </a>
                </li>
                <?php } ?>
            </ul>
        </div>

    </aside>

</div> <!-- end container -->

<footer>
    <div class="footer-title">Triple A Advisory</div>
    <p>Professional Trading Advisory – Market Insights • News • Analysis</p>
    <div style="margin-top:12px">
        <a style="color:#00d4ff;margin:0 8px;text-decoration:none" href="#">🌐</a>
        <a style="color:#00d4ff;margin:0 8px;text-decoration:none" href="#">📘</a>
        <a style="color:#00d4ff;margin:0 8px;text-decoration:none" href="#">▶️</a>
        <a style="color:#00d4ff;margin:0 8px;text-decoration:none" href="#">📸</a>
    </div>
    <p style="margin-top:14px;opacity:.85">© <?php echo date('Y'); ?> Triple A Advisory. All rights reserved.</p>
</footer>

</body>
</html>
