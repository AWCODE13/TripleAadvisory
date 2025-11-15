<?php
session_start();
include "config.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Triple A Advisory - News & Updates</title>

<style>
/* RESET */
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

/* ==========================
   TICKER
========================== */
.ticker-container {
    background: linear-gradient(135deg, #1a1a2e 0%, #0f0f23 100%);
    box-shadow: 0 0 20px rgba(0,212,255,0.2);
}

/* ==========================
   CONTAINER
========================== */
.container {
    max-width: 1200px;
    margin: 2rem auto;
    padding: 0 2rem;
}

/* ==========================
   BLOOMBERG STYLE NEWS LIST
========================== */

.news-section h2 {
    color: #00d4ff;
    margin-bottom: 1rem;
    font-size: 1.6rem;
    border-bottom: 2px solid #333;
    padding-bottom: 0.5rem;
}

/* wrapper list */
.news-list {
    display: flex;
    flex-direction: column;
    gap: 22px;
    margin-top: 20px;
}

/* Card */
.news-card {
    display: flex;
    gap: 18px;
    background: rgba(255, 255, 255, 0.08);
    padding: 15px;
    border-radius: 14px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.12);
    transition: 0.25s ease;
}

.news-card:hover {
    transform: translateY(-3px);
    border-color: rgba(0, 195, 255, 0.6);
}

/* Thumbnail */
.news-thumb {
    width: 200px;
    height: 130px;
    border-radius: 10px;
    overflow: hidden;
    flex-shrink: 0;
}

.news-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Content */
.news-content {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.news-title {
    margin: 0;
    font-size: 22px;
    color: white;
    font-weight: 700;
    line-height: 1.25;
}

.news-summary {
    margin: 10px 0;
    color: #d5d5d5;
    line-height: 1.45;
}

/* Read More Button */
.read-more {
    margin-top: auto;
    color: #00c3ff;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s;
}

.read-more:hover {
    color: #3dd9ff;
    padding-left: 5px;
}

/* Responsive */
@media screen and (max-width: 600px) {
    .news-card {
        flex-direction: column;
    }

    .news-thumb {
        width: 100%;
        height: 200px;
    }
}

/* ==========================
   FOOTER
========================== */
footer{
    margin-top:60px;
    padding:40px 20px;
    background:rgba(0,0,0,0.25);
    backdrop-filter:blur(12px);
    border-top:1px solid rgba(0,212,255,0.25);
    text-align:center;
    color:#e0e0e0;
    box-shadow:0 0 25px rgba(0,212,255,0.2);
}

footer .footer-title{
    font-size:1.4rem;
    font-weight:700;
    color:#00d4ff;
    margin-bottom:10px;
}

footer .social a{
    margin:0 10px;
    color:#00d4ff;
    font-size:1.4rem;
}

footer .social a:hover{
    color:#00ffaa;
}
</style>

</head>

<body>

<!-- ==========================
     HEADER
========================== -->
<header>
    <div class="logo-box">
        <img src="logo.img.png" alt="Triple A Advisory">
    </div>

    <div class="title">Professional Trading Advisory</div>

    <nav>
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="#">Berita</a></li>
            <li><a href="#">Analisis</a></li>
            <li><a href="#">Kontak</a></li>
        </ul>
    </nav>
</header>

<!-- ==========================
     TICKER
========================== -->
<div class="ticker-container">
<script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
{
    "symbols": [
        {"proName": "BITSTAMP:BTCUSD", "title": "Bitcoin"},
        {"proName": "BITSTAMP:ETHUSD", "title": "Ethereum"},
        {"description": "IHSG", "proName": "IDX:COMPOSITE"},
        {"description": "BBCA", "proName": "IDX:BBCA"},
        {"description": "BBRI", "proName": "IDX:BBRI"},
        {"description": "BMRI", "proName": "IDX:BMRI"},
        {"description": "BBNI", "proName": "IDX:BBNI"},
        {"description": "ASII", "proName": "IDX:ASII"},
        {"description": "TLKM", "proName": "IDX:TLKM"},
        {"description": "USD/IDR", "proName": "FX_IDC:USDIDR"}
    ],
    "showSymbolLogo": true,
    "isTransparent": false,
    "displayMode": "adaptive",
    "colorTheme": "dark",
    "locale": "id"
}
</script>
</div>

<!-- ==========================
     NEWS CONTENT
========================== -->
<div class="container">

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

                    <p class="news-summary">
                        <?php echo mb_substr(strip_tags($data['berita_isi']), 0, 180); ?>...
                    </p>

                    <!-- ==========================
                         SIMPLE READ MORE
                    =========================== -->
                    <a class="read-more" 
                       href="<?php echo $data['berita_link']; ?>" 
                       target="_blank" 
                       rel="noopener noreferrer">
                       Read More →
                    </a>

                </div>

            </article>
            <?php } ?>
        </div>

    </div>

</div>

<!-- ==========================
     FOOTER
========================== -->
<footer>
    <div class="footer-title">Triple A Advisory</div>
    <p>Professional Trading Advisory – Market Insights • News • Analysis</p>

    <div class="social">
        <a href="#">🌐</a>
        <a href="#">📘</a>
        <a href="#">▶️</a>
        <a href="#">📸</a>
    </div>

    <p style="margin-top:20px;">© 2025 Triple A Advisory. All rights reserved.</p>
</footer>

</body>
</html>
