<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Masjid An-Namiroh Firdaus</title>

    <!-- bagian css
     !-->
    <style>
        :root {
            --primary: #1a2a6c;
            --accent: #f2994a;
            --glass: rgba(255, 255, 255, 0.12);
            --text: #ffffff;
            --glow: rgba(242, 153, 74, 0.5);
            --secondary: #2d3748;
            --shadow: rgba(0, 0, 0, 0.3);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; -webkit-tap-highlight-color: transparent; }

        body {
            font-family: 'Inter', -apple-system, system-ui, sans-serif;
            background: #0a1118;
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
            font-size: 16px;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .bg-animation {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1;
            background: linear-gradient(rgba(10, 17, 24, 0.8), rgba(10, 17, 24, 0.8)), 
                        url('masjidimg.jpg') center/cover no-repeat;
            animation: bgShift 30s infinite linear;
        }

        @keyframes bgShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .blob {
            position: absolute; width: 300px; height: 300px;
            background: var(--primary); filter: blur(120px);
            border-radius: 50%; opacity: 0.2;
            z-index: -1;
            animation: move 20s infinite alternate ease-in-out;
        }

        .blob:nth-child(2) {
            top: 20%; left: 70%; width: 250px; height: 250px;
            background: var(--accent); animation-delay: -10s;
        }

        @keyframes move {
            from { transform: translate(-10%, 10%) rotate(0deg); }
            to { transform: translate(50%, 50%) rotate(360deg); }
        }

        nav {
            position: fixed; top: 15px; left: 50%;
            transform: translateX(-50%);
            width: 95%; max-width: 500px;
            background: rgba(20, 30, 40, 0.85);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            padding: 8px; border-radius: 100px;
            display: flex; justify-content: center;
            z-index: 3000; border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px var(--shadow);
            transition: all 0.3s ease;
        }
        nav:hover { transform: translateX(-50%) translateY(-2px); box-shadow: 0 12px 40px var(--shadow); }
        nav ul { list-style: none; display: flex; gap: 5px; width: 100%; justify-content: space-around; }
        nav a {
            text-decoration: none; color: rgba(255,255,255,0.7); 
            font-size: 0.9rem; font-weight: 700;
            padding: 12px 18px; border-radius: 50px; transition: 0.4s;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        nav a::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        nav a:hover::before { left: 100%; }
        nav a:hover { 
            transform: scale(1.1) rotate(2deg); 
            color: #fff; 
            box-shadow: 0 4px 15px var(--glow); 
            animation: bounce 0.6s ease-in-out;
        }
        nav a.active { background: var(--accent); color: #000; box-shadow: 0 4px 15px var(--glow); }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0) scale(1.1) rotate(2deg); }
            40% { transform: translateY(-10px) scale(1.1) rotate(2deg); }
            60% { transform: translateY(-5px) scale(1.1) rotate(2deg); }
        }

        .social-float {
            position: fixed;
            bottom: 25px;
            right: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            z-index: 4000;
        }
        .social-icon {
            width: 45px; height: 45px;
            background: var(--accent);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; color: black; font-weight: bold;
            box-shadow: 0 4px 15px var(--shadow);
            transition: 0.3s;
        }
        .social-icon:hover { transform: scale(1.2) rotate(10deg); }

        .page { 
            display: none; 
            opacity: 0; 
            transform: translateY(20px); 
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); 
        }
        .page.active { display: block; opacity: 1; transform: translateY(0); }

        .hero {
            min-height: 95svh;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            text-align: center; padding: 100px 20px 40px;
            animation: slideUp 1s ease-out;
        }

        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .hero h1 { 
            font-size: clamp(2.8rem, 11vw, 4.8rem); font-weight: 900; 
            line-height: 1; margin: 15px 0;
            text-shadow: 0 10px 30px rgba(0,0,0,0.5);
            background: linear-gradient(45deg, var(--accent), #fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .next-prayer-widget {
            margin-top: 30px; 
            padding: 30px 20px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(0px);
            border-radius: 40px;
            border: 2px solid var(--accent);
            width: 100%; max-width: 420px;
            animation: floating 4s infinite ease-in-out;
            box-shadow: 0 10px 40px var(--shadow);
            transition: transform 0.3s ease;
        }

        .next-prayer-widget:hover { transform: translateY(-5px); }

        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .countdown-container {
            display: flex; gap: 10px; justify-content: center; margin: 20px 0;
        }

        .time-box {
            background: rgba(0,0,0,0.4);
            padding: 15px 5px; border-radius: 20px;
            min-width: 90px; border: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }

        .time-box:hover { background: rgba(0,0,0,0.6); transform: scale(1.05); }

        .time-box span {
            display: block; font-size: 2.4rem; font-weight: 800;
            color: var(--accent); line-height: 1; font-family: 'Arial', light;
        }

        .time-box label {
            font-size: 0.75rem; color: rgba(255,255,255,0.6);
            text-transform: uppercase; margin-top: 8px; display: block; font-weight: 700;
        }

        .separator { font-size: 2rem; color: #fff; align-self: center; opacity: 0.5; }

        #prayer-target { font-size: 1.2rem; font-weight: 700; margin-top: 10px; letter-spacing: 0.5px; }

        .container { width: 100%; max-width: 900px; margin: 0 auto; padding: 25px; }
        
        .glass-card, .stat-item, .section-title, .news-item, .map-wrapper, .kajian-item, li { 
            opacity: 0;
            transform: translateY(50px);
            transition: opacity 0.6s cubic-bezier(0.4, 0, 0.2, 1), transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .glass-card.animate-on-scroll, 
        .stat-item.animate-on-scroll, 
        .section-title.animate-on-scroll, 
        .news-item.animate-on-scroll, 
        .map-wrapper.animate-on-scroll,
        .kajian-item.animate-on-scroll,
        li.animate-on-scroll { 
            opacity: 1; 
            transform: translateY(0); 
            
        }

        .glass-card { 
            background: var(--glass); padding: 30px; border-radius: 35px; 
            border: 1px solid rgba(255,255,255,0.15); margin-bottom: 30px;
            backdrop-filter: blur(15px);
            box-shadow: 0 8px 32px var(--shadow);
        }
        
        .glass-card:hover { 
            transform: scale(1.02); 
            border-color: var(--accent);
            box-shadow: 0 12px 40px var(--glow); 
        }

        .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: -60px; position: relative; z-index: 10; }
        .stat-item { 
            background: #141e28; padding: 25px 15px; border-radius: 30px; text-align: center; border: 1px solid var(--accent); 
        }
        .stat-item:hover { background: var(--secondary); transform: translateY(-5px) scale(1.05); }

        .stat-item span { font-size: 1.8rem; font-weight: 900; color: var(--accent); }

        .btn-action { 
            display: inline-flex; align-items: center; justify-content: center; gap: 12px;
            background: var(--accent); color: #000; padding: 20px 30px; 
            border-radius: 100px; text-decoration: none; font-weight: 800; 
            font-size: 1.1rem; width: 100%; transition: 0.3s;
            box-shadow: 0 4px 15px var(--glow);
        }
        .btn-action:hover { background: #e68a3e; transform: translateY(-2px) scale(1.05); box-shadow: 0 6px 20px var(--glow); animation: pulse 0.5s infinite; }
        .btn-action:active { transform: scale(0.95); }

        @keyframes pulse {
            0% { box-shadow: 0 4px 15px var(--glow); }
            50% { box-shadow: 0 6px 25px var(--glow); }
            100% { box-shadow: 0 4px 15px var(--glow); }
        }

        .section-title { 
            font-size: 1rem; letter-spacing: 6px; color: var(--accent); 
            text-transform: uppercase; text-align: center; margin: 50px 0 30px; font-weight: 900;
        }

        .news-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .news-item { 
            background: var(--glass); padding: 20px; border-radius: 25px; border: 1px solid rgba(255,255,255,0.1); 
            cursor: pointer;
        }
        .news-item:hover { 
            transform: translateY(-5px) scale(1.03); 
            border-color: var(--accent);
            box-shadow: 0 10px 30px var(--glow); 
        }
        .card:hover,
        .card.active{
        transform: scale(1.03);
        }
        button,
        a,
        .nav-item{
        min-height: 44px;
        min-width: 44px;
        padding: 10px 14px;
        }
        .news-item img { width: 100%; height: 150px; object-fit: cover; border-radius: 15px; margin-bottom: 15px; }
        .news-item h4 { color: var(--accent); font-size: 1.2rem; margin-bottom: 10px; }
        .news-item p { font-size: 0.9rem; opacity: 0.8; }

        .schedule-table { width: 100%; border-collapse: collapse; margin-top: 10px; color: #fff; font-size: 0.9rem; }
        .schedule-table th, .schedule-table td { padding: 12px 8px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .schedule-table th { color: var(--accent); text-transform: uppercase; font-size: 0.75rem; }
        .highlight-row { background: rgba(242, 153, 74, 0.1); font-weight: bold; }

        .kajian-list { list-style: none; }
        .kajian-item { padding: 15px 0; border-bottom: 1px solid rgba(255,255,255,0.1); transition: 0.3s; }
        .kajian-item:hover { padding-left: 10px; background: rgba(255,255,255,0.05); border-radius: 10px; }
        .kajian-item:last-child { border: none; }
        .kajian-day { color: var(--accent); font-weight: 800; display: block; font-size: 1.1rem; }

        .misi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .misi-box {
            background: var(--glass); padding: 20px; border-radius: 25px;
            border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(10px);
            transition: 0.3s;
        }
        .misi-box:hover {
            transform: translateY(-5px); border-color: var(--accent);
            box-shadow: 0 10px 30px var(--glow);
        }

        .misi-words { margin-top: 10px; }
        .misi-word {
            display: inline-block;
            background: rgba(255,255,255,0.1);
            padding: 5px 10px;
            margin: 2px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.2);
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .misi-word:hover {
            background: var(--accent);
            color: #000;
            transform: scale(1.05);
        }
        .map-wrapper {
            overflow: hidden; border-radius: 25px; border: 2px solid rgba(255,255,255,0.1);
        }
        details {
}

details summary {
    cursor: pointer;
}

details[open] .content {
    opacity: 1;
    max-height: 500px;
    transition: opacity 0.3s ease, max-height 0.3s ease;
}

details .content {
    opacity: 0;
    max-height: 0;
    overflow: hidden;
    transition: opacity 0.3s ease, max-height 0.3s ease;
}
.mission-container {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    justify-items: center;
    padding: 0 20px;
}
.mission-card {
    opacity: 0;
    transform: scale(0.5) translateY(20px);
    animation: popUp 0.8s ease-out forwards;
    animation-play-state: paused;
    width: 100%;
    max-width: 600px;
}

@keyframes popUp {
    from {
        opacity: 0;
        transform: scale(0.5) translateY(20px);
    }
    50% {
        opacity: 0.7;
        transform: scale(1.1) translateY(-5px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}
.mission-card[data-delay="0"] {
    animation-delay: 0s;
}
.mission-card[data-delay="0.3"] {
    animation-delay: 0.3s;
}
.mission-card[data-delay="0.6"] {
    animation-delay: 0.6s;
}
.mission-card[data-delay="0.9"] {
    animation-delay: 0.9s;
}
@media (min-width: 768px) {
    .mission-container {
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .mission-card {
        width: 100%;
    }
}
@media (min-width: 768px) {
    .mission-container {
        display: grid;
        grid-template-columns: repeat(2, 1fr); 
        gap: 20px;
        justify-content: center;
    }
    .mission-card:nth-child(5) {
        grid-column: 1 / span 2; 
        justify-self: center;    
        max-width: 50%;          
    }
}

@media (max-width: 767px) {
    .mission-card {
        max-width: 100%;
    }
}
@media (max-width: 768px){

  .blob,
  .glow,
  .floating,
  .blur-bg{
    animation: none !important;
    filter: none !important;
  }

}
@media (max-width: 768px){
  body{
    font-size: 15px;
  }

  h1{ font-size: 22px; }
  h2{ font-size: 18px; }
}
@media (max-width: 768px){
  .glass,
  .blur,
  .bg-blur{
    backdrop-filter: none !important;
    background: rgba(255,255,255,0.85);
  }
}

    </style>

    <!-- bagian html
     !-->
</head>
<body>

    <div class="bg-animation"></div>
    <div class="blob"></div>
    <div class="blob"></div>

    <div class="social-float">
    <a href="https://instagram.com/usernameanda" class="social-icon">
        <img src="instagram-icon.png" alt="IG" style="width: 100%; height: auto;">
    </a>

    <a href="https://youtube.com/channelanda" class="social-icon">
        <img src="—Pngtree—youtube color icon_3547792.png" alt="YT" style="width: 100%; height: auto;">
    </a>
    
    <a href="https://youtube.com/channelanda" class="social-icon">
        <img src="—Pngtree—facebook logo social media icon_3572492.png" alt= "FB" style="width: 100%; height: auto;">
    </a>
        <span style="font-size: 10px;">FB</span>
    </a>
</div>

    <nav>
        <ul>
            <li><a onclick="showPage('home')" id="nav-home" class="active">Home</a></li>
            <li><a onclick="showPage('profil')" id="nav-profil">Profil</a></li>
            <li><a onclick="showPage('jadwal')" id="nav-jadwal">Jadwal</a></li>
            <li><a onclick="showPage('donasi')" id="nav-donasi">Donasi</a></li>
        </ul>
    </nav>

    <div id="page-home" class="page active">
        <div class="hero">
            <p style="letter-spacing: 10px; color: var(--accent); font-weight: 900; font-size: 1.5rem; margin-top: 20px;">MASJID</p>
            <h1>An-Namiroh<br>Firdaus</h1>
            <h3>Ketidur, Mojokerto</h3>
            
            <div class="next-prayer-widget">
                <div id="loading" style="display:none">
                Data sedang loading...
                </div>
                <span id="label-top" style="font-size: 1rem; color: var(--accent); letter-spacing: 4px; font-weight: 900;">HITUNG MUNDUR</span>
                <div class="countdown-container">
                    <div class="time-box">
                        <span id="cd-hours">00</span>
                        <label>Jam</label>
                    </div>
                    <div class="separator">:</div>
                    <div class="time-box">
                        <span id="cd-mins">00</span>
                        <label>Menit</label>
                    </div>
                    <div class="separator">:</div>
                    <div class="time-box">
                        <span id="cd-secs">00</span>
                        <label>Detik</label>
                    </div>
                </div>
                <p id="prayer-target">Memuat jadwal...</p>
            </div>
        </div>
<br>
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <small style="display:block; margin-bottom:5px; font-weight:700; opacity:0.8;">Kapasitas Jemaah</small>
                    <span class="counter" data-target="1200">0</span>
                </div>
                <div class="stat-item">
                    <small style="display:block; margin-bottom:5px; font-weight:700; opacity:0.8;">Cuaca Mojokerto</small>
                    <div style="display: flex; align-items: center; justify-content: center; gap: 10px;">
                        <span class="counter" data-target="29">0</span><span style="font-size: 1.5rem; color: var(--accent); margin-left:-10px;">°C</span>
                    </div>
                    <small id="weather-desc" style="display:block; font-size: 0.7rem; opacity:0.6; margin-top:5px;">Cerah Berawan</small>
                </div>
            </div>

            <h2 class="section-title" style="font-size: 1.5rem"; font-weight: bold;>Berita Terkini</h2>
            <div class="glass-card">
                <div class="news-grid">
                    <div class="news-item" onclick="openNews('Kegiatan Ramadhan', 'Persiapan menyambut bulan suci 1447H akan diisi dengan agenda I\'tikaf, Buka Bersama, dan kajian menjelang berbuka setiap harinya.')">
                        <img src="ramdhan.jpg" alt="Berita 1">
                        <h4>Kegiatan Ramadhan 1447H</h4>
                        <p>Persiapan menyambut bulan suci dengan agenda I'tikaf dan Buka Bersama jamaah.</p>
                    </div>
                    <div class="news-item" onclick="openNews('Update Pembangunan', 'Alhamdulillah, progres pembangunan tempat wudhu baru di sisi utara telah mencapai 90%. Fasilitas ini akan segera digunakan.')">
                        <img src="wudhu.jpg" alt="Berita 2">
                        <h4>Update Pembangunan</h4>
                        <p>Penyelesaian fasilitas tempat wudhu baru untuk kenyamanan jamaah Gg. 1.</p>
                    </div>
                </div>
            </div>

            <h2 class="section-title" style="font-size: 1.5rem"; font-weight: bold;>Lokasi Masjid</h2>
            <div class="glass-card">
                <div class="map-wrapper">
                    <iframe width="100%" height="350" frameborder="0" style="border:0" 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3954.9602506824985!2d112.5322!3d-7.5547!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMzMnMTYuOSJTIDExMsKwMzEnNTUuOSJF!5e0!3m2!1sid!2sid!4v1645000000000!5m2!1sid!2sid">
                    </iframe>
                </div>
                <p style="text-align:center; margin-top:15px; opacity:0.8; font-size: 0.9rem;">
                    Ketidur, Gg. 1, Pesanggrahan, Kec. Kutorejo, Kabupaten Mojokerto, Jawa Timur 61383
                </p>
            </div>

            <h2 class="section-title">Hubungi Kami</h2>
            <div class="glass-card" style="text-align: center;">
                <p style="margin-bottom:15px;">Ada pertanyaan atau keperluan mendesak? Silakan hubungi pengurus:</p>
                <a href="https://wa.me/628123456789" class="btn-action">
                    <span>WhatsApp Pengurus</span>
                </a>
            </div>
        </div>
    </div>

<div id="page-profil" class="page">
    <div class="container" style="padding-top: 120px;">
        <h1 class="section-title" style="font-size: 2rem; font-weight: bold;">Sejarah Masjid</h1>
        <div class="glass-card scroll-reveal">
            <p style="text-align: justify; font-weight: bold; font-size: 1.1rem; line-height: 1.8;">
                1. Latar Belakang & Inisiasi
            </p>
            <details style="text-align: justify; font-size: 1rem; line-height: 1.8;">
                <summary>Details</summary>
                <p class="content">
                    Pembangunan Masjid An-Namiroh Firdaus yang terletak di Ketidur, Gg. 1, Desa Pesanggrahan, Kecamatan Kutorejo, Kabupaten Mojokerto bermula dari aspirasi warga sekitar pada tahun 2018. Sebelum masjid ini berdiri, warga Ketidur harus menempuh jarak yang cukup jauh ke Masjid Al-Ikhlas Dusun Krajan untuk melaksanakan ibadah shalat berjamaah, terutama Shalat Jumat.

Kondisi tersebut dinilai kurang efektif, khususnya bagi lansia, anak-anak, serta warga yang memiliki keterbatasan waktu dan mobilitas. Selain itu, keterbatasan sarana ibadah di lingkungan Ketidur juga menyebabkan kegiatan keagamaan seperti pengajian rutin, kegiatan remaja masjid, dan pembinaan keislaman belum dapat berjalan secara optimal.

Atas dasar kebutuhan tersebut, tokoh masyarakat, tokoh agama, serta warga setempat kemudian bermusyawarah dan berinisiatif untuk mendirikan sebuah masjid yang dapat menjadi pusat ibadah dan kegiatan keagamaan warga. Inisiatif ini selanjutnya disepakati bersama sebagai langkah awal pembangunan Masjid An-Namiroh Firdaus, yang diharapkan mampu menjadi sarana peningkatan kualitas ibadah, pembinaan umat, serta penguatan ukhuwah Islamiyah di lingkungan Ketidur.
<br><sub> *ini adalah teks dummy
</br></sub>                
</p>
            </details>
        </div>
        <div class="glass-card scroll-reveal">
            <p style="text-align: justify; font-weight: bold; font-size: 1.1rem; line-height: 1.8;">
                2. Hibah Tanah & Swadaya
            </p>
            <details style="text-align: justify; font-size: 1rem; line-height: 1.8;">
                <summary>Details</summary>
                <p class="content">
                    Lahan tempat berdirinya masjid ini merupakan tanah wakaf dari Bapak H. Ahmad Syafi’i seluas kurang lebih 350 m². Berbekal semangat gotong royong, warga Ketidur Gg. 1 mulai membentuk panitia pembangunan yang diketuai oleh Bapak H. Abdul Karim.

Pembentukan panitia ini menjadi langkah awal yang penting dalam proses perencanaan pembangunan masjid, mulai dari penggalangan dana, pengurusan perizinan, hingga koordinasi pelaksanaan pembangunan bersama masyarakat setempat. Dengan dukungan penuh warga, proses pembangunan Masjid An-Namiroh Firdaus dilaksanakan secara swadaya dan partisipatif sebagai wujud kebersamaan serta kepedulian terhadap sarana ibadah di lingkungan Ketidur.
<br><sub> *ini adalah teks dummy
</br></sub>
                </p>
            </details>
        </div>
        <div class="glass-card scroll-reveal">
            <p style="text-align: justify; font-weight: bold; font-size: 1.1rem; line-height: 1.8;">
                3. Proses Pembangunan
            </p>
            <details style="text-align: justify; font-size: 1rem; line-height: 1.8;">
                <summary>Details</summary>
                <p class="content">
Peletakan batu pertama dilaksanakan pada tanggal 15 Juli 2019. Proses pembangunan masjid ini memakan waktu selama kurang lebih 18 bulan hingga dapat digunakan secara bertahap oleh masyarakat.
<br>
Adapun sumber dana utama pembangunan berasal dari:
</br>
a. Swadaya murni warga Gang 1 Ketidur. <br>
b. Bantuan dari para donatur (muhsinin), baik dari dalam maupun luar lingkungan desa. <br>
c. Sumbangan dari Pemerintah Kabupaten Mojokerto serta pihak lainnya yang turut mendukung pembangunan sarana ibadah di lingkungan Desa Pesanggrahan.
</br>
Seluruh sumber dana tersebut dikelola oleh panitia pembangunan secara transparan dan bertanggung jawab untuk menunjang kelancaran proses pembangunan Masjid An-Namiroh Firdaus.
                <br><sub> *ini adalah teks dummy
</br></sub>
                </p>
            </details>
        </div>
        <div class="glass-card scroll-reveal">
            <p style="text-align: justify; font-weight: bold; font-size: 1.1rem; line-height: 1.8;">
                4. Peresmian & Penamaan
            </p>
            <details style="text-align: justify; font-size: 1rem; line-height: 1.8;">
                <summary>Details</summary>
                <p class="content">
                    Masjid ini resmi digunakan untuk ibadah pada tahun 2021. Pemberian nama “An-Namiroh Firdaus” disepakati sebagai simbol harapan agar masjid ini menjadi tempat yang mulia seperti tempat wukuf di Arafah (An-Namiroh) dan menjadi jalan bagi para jamaahnya untuk meraih surga tertinggi (Firdaus).
                <br><sub> *ini adalah teks dummy
</br></sub>
                </p>
            </details>
        </div>
        <div class="glass-card scroll-reveal">
            <p style="text-align: justify; font-weight: bold; font-size: 1.1rem; line-height: 1.8;">
                5. Perkembangan Saat Ini
            </p>
            <details style="text-align: justify; font-size: 1rem; line-height: 1.8;">
                <summary>Details</summary>
                <p class="content">
                   Kini, Masjid An-Namiroh Firdaus bukan hanya sekadar tempat shalat, namun telah berkembang menjadi pusat kegiatan umat di wilayah Pesanggrahan, meliputi kegiatan Taman Pendidikan Al-Qur’an (TPQ), pengajian rutin ibu-ibu, pengajian bapak-bapak, kegiatan remaja masjid, serta program santunan anak yatim dan dhuafa yang dilaksanakan secara berkala.
                <br><sub> *ini adalah teks dummy
</br></sub>
                </p>
            </details>
        </div>
        <h1 class="section-title" style="font-size: 2rem; font-weight: bold;">Visi</h1>
        <div class="glass-card scroll-reveal">
            <p style="text-align: center; font-style: italic; font-size: 1.1rem; line-height: 1.8;">
                "Menjadi Pusat Syiar Islam yang Unggul dalam Membangun Peradaban Berbasis Masjid demi Meraih Ridha Allah dan Kebahagiaan Dunia Akhirat (Firdaus)."
            <br><sub> *ini adalah teks dummy
</br></sub>
            </p>
        </div>

        <h1 class="section-title" style="font-size: 2rem; font-weight: bold;">Misi Utama</h1>
        <div class="mission-container" style="padding-top: 50px;">
            <div class="glass-card scroll-reveal mission-card" style="animation-delay: 0.1s;">
                <h4 style="color: var(--accent); margin-bottom: 10px;">Pemberdayaan Ibadah</h4>
                <p style="text-align: justify; font-size: 1rem; line-height: 1.6;">
                    Menyelenggarakan kegiatan ibadah fardu dan sunnah secara istiqamah sesuai Al-Qur'an dan Sunnah untuk meningkatkan ketakwaan jamaah.
                <br><sub> *ini adalah teks dummy
</br></sub>
                </p>
            </div>
            <div class="glass-card scroll-reveal mission-card" style="animation-delay: 0.4s;">
                <h4 style="color: var(--accent); margin-bottom: 10px;">Pusat Ilmu & Literasi</h4>
                <p style="text-align: justify; font-size: 1rem; line-height: 1.6;">
                    Mengembangkan program pendidikan agama (TPA/TPQ, kajian, perpustakaan) untuk mencetak generasi yang cerdas dan berakhlak mulia.
                <br><sub> *ini adalah teks dummy
</br></sub>
                </p>
            </div>
            <div class="glass-card scroll-reveal mission-card" style="animation-delay: 0.7s;">
                <h4 style="color: var(--accent); margin-bottom: 10px;">Kemandirian Ekonomi</h4>
                <p style="text-align: justify; font-size: 1rem; line-height: 1.6;">
                    Mengelola zakat, infak, dan sedekah secara profesional serta mengembangkan ekonomi umat berbasis masjid.
                <br><sub> *ini adalah teks dummy
</br></sub>
                </p>
            </div>
            <div class="glass-card scroll-reveal mission-card" style="animation-delay: 1.0s;">
                <h4 style="color: var(--accent); margin-bottom: 10px;">Sosial & Kemanusiaan</h4>
                <p style="text-align: justify; font-size: 1rem; line-height: 1.6;">
                    Menjadi simpul kepedulian sosial yang responsif terhadap kebutuhan masyarakat sekitar tanpa membeda-bedakan.
                <br><sub> *ini adalah teks dummy
</br></sub>
                </p>
            </div>
            <div class="glass-card scroll-reveal mission-card" style="animation-delay: 1.3s;">
                <h4 style="color: var(--accent); margin-bottom: 10px;">Manajemen Modern</h4>
                <p style="text-align: justify; font-size: 1rem; line-height: 1.6;">
                    Mengelola administrasi dan keuangan masjid dengan prinsip keterbukaan, akuntabilitas, dan pemanfaatan teknologi informasi.
                <br><sub> *ini adalah teks dummy
</br></sub>
                </p>
            </div>
        </div>
        <a onclick="showPage('home')" class="btn-home">Kembali Ke Beranda</a>
    </div>
</div>

    <div id="page-jadwal" class="page">
        <div class="container" style="padding-top: 100px;">
            <h2 class="section-title" style="font-size: 2rem; font-weigh: bold";>Imsakiyah & Shalat</h2>
            <div class="glass-card" style="overflow-x: auto;">
                <h4 id="month-label" style="margin-bottom:15px; color:var(--accent);">Februari 2026 / 1447 H</h4>
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th>Tgl</th>
                            <th>Imsak</th>
                            <th>Subuh</th>
                            <th>Dzuhur</th>
                            <th>Ashar</th>
                            <th>Maghrib</th>
                            <th>Isya</th>
                        </tr>
                    </thead>
                    <tbody id="api-schedule-body">
                        </tbody>
                </table>
                <p style="font-size:0.7rem; margin-top:15px; opacity:0.6;">* Data diperbarui otomatis berdasarkan lokasi Kutorejo, Mojokerto.</p>
            </div>

            <h2 class="section-title" style="font-size: 2rem; font-weigh: bold">Kajian & Kegiatan</h2>
            <div class="glass-card">
                <div class="kajian-list">
                    <div class="kajian-item">
                        <span class="kajian-day">Senin Malam (Ba'da Maghrib)</span>
                        <p>Kajian Kitab Akhlak/Adab (Washiyatul Mustafa).</p>
                    </div>
                    <div class="kajian-item">
                        <span class="kajian-day">Rabu Malam (Ba'da Isya)</span>
                        <p>Pembacaan Ratib Al-Haddad atau Istighosah jamaah Gg. 1.</p>
                    </div>
                    <div class="kajian-item">
                        <span class="kajian-day">Jumat Subuh</span>
                        <p>Kajian Tafsir Ringkas atau Hadits Arba'in Nawawi.</p>
                    </div>
                    <div class="kajian-item">
                        <span class="kajian-day">Minggu Sore</span>
                        <p>Pembinaan TPQ & Hafalan Surat Pendek (Anak-anak).</p>
                    </div>
                </div>
            </div>

            <h2 class="section-title" style="font-size: 2rem; font-weigh: bold">Agenda Sosial</h2>
            <div class="glass-card">
                <ul style="padding-left:15px;">
                    <li style="margin-bottom:10px;"><strong>Jumat Berkah:</strong> Sedekah nasi bungkus setelah Shalat Jumat.</li>
                    <li style="margin-bottom:10px;"><strong>Santunan Yatim:</strong> Rutin setiap bulan.</li>
                    <li><strong>Kerja Bakti:</strong> Setiap Minggu Legi pembersihan area Gg. 1.</li>
                </ul>
            </div>
        </div>
    </div>

    <div id="page-donasi" class="page">
        <div class="container" style="padding-top: 100px;">
            <h2 class="section-title" style="font-size: 2rem; font-weigh: bold">Donasi & Infaq</h2>
            <div class="glass-card" style="text-align: justify;">
                <p style="margin-bottom:20px;">Mari titipkan <b>donasi dan infaq</b> terbaik Anda untuk mendukung operasional masjid, kegiatan ibadah, pendidikan Al-Qur’an, serta program sosial kemasyarakatan. <br>
Setiap rupiah yang Anda berikan akan dikelola secara <b>amanah dan transparan</b>, demi terwujudnya masjid yang semakin makmur dan bermanfaat bagi umat.<br>
✨ Donasi & infaq Anda adalah bagian dari amal jariyah.<br>
✨ InsyaAllah menjadi pahala yang terus mengalir.<br>
<br>
Terima kasih atas keikhlasan dan kepedulian Anda.
</p>
                <div style="background:white; width:200px; height:200px; margin:0 auto 20px; border-radius:20px; padding:10px;">
                    <img src="A.n Masjid An-Namiroh Firdaus.png" style="width:100%">
                </div>
                <h3 style="color:#fff; text-align: center">BSI (Bank Syariah Indonesia)</h3>
                <p style="font-size: 1.8rem; font-weight: 900; color: var(--accent); text-align: center">712 345 6789</p>
                <p style="text-align: center">A.n Masjid An-Namiroh Firdaus</p>
            </div>
        </div>
    </div>

<!-- bagian js
     !-->

    <script>
        const lat = -7.5547;
        const lon = 112.5322;
        let cachedPrayerTimes = null;

    async function fetchPrayerTimes() {

    const loading = document.getElementById("loading");
    loading.style.display = "block";

    try {
        const now = new Date();
        const year = now.getFullYear();
        const month = now.getMonth() + 1;

        const response = await fetch(
          `https://api.aladhan.com/v1/calendar/${year}/${month}?latitude=${lat}&longitude=${lon}&method=11`
        );

        const data = await response.json();

        cachedPrayerTimes = data.data;

        renderRealtimeSchedule();
        updateHeroCountdown();

    } catch (error) {

        console.error("Gagal mengambil jadwal:", error);
        document.getElementById("prayer-target").innerText =
          "Gagal memuat jadwal. Cek koneksi.";

    } finally {

        loading.style.display = "none";

    }
}
        function renderRealtimeSchedule() {
            const tableBody = document.getElementById('api-schedule-body');
            const monthLabel = document.getElementById('month-label');
            if(!cachedPrayerTimes) return;

            const todayStr = new Date().getDate();
            let html = '';

            const hijriMonth = cachedPrayerTimes[0].date.hijri.month.en;
            const hijriYear = cachedPrayerTimes[0].date.hijri.year;
            monthLabel.innerText = `Februari 2026 / ${hijriMonth} ${hijriYear} H`;

            cachedPrayerTimes.forEach(day => {
                const date = day.date.gregorian.day;
                const isToday = (parseInt(date) === todayStr);
                const classHighlight = isToday ? 'class="highlight-row"' : '';
                
                html += `<tr ${classHighlight}>
                    <td>${date}${isToday ? '<b>⭐</b>' : ''}</td>
                    <td>${day.timings.Imsak.split(' ')[0]}</td>
                    <td>${day.timings.Fajr.split(' ')[0]}</td>
                    <td>${day.timings.Dhuhr.split(' ')[0]}</td>
                    <td>${day.timings.Asr.split(' ')[0]}</td>
                    <td>${day.timings.Maghrib.split(' ')[0]}</td>
                    <td>${day.timings.Isha.split(' ')[0]}</td>
                </tr>`;
            });
            tableBody.innerHTML = html;

            if(cachedPrayerTimes[todayStr-1].date.hijri.month.number === 9) {
                document.getElementById('label-top').innerText = "MARHABAN YA RAMADHAN";
            }
        }

        function updateHeroCountdown() {
            if(!cachedPrayerTimes) return;
            const now = new Date();
            const todayIdx = now.getDate() - 1;
            const timings = cachedPrayerTimes[todayIdx].timings;

            const prayerMap = [
                { name: 'Imsak', time: timings.Imsak.split(' ')[0] },
                { name: 'Subuh', time: timings.Fajr.split(' ')[0] },
                { name: 'Dzuhur', time: timings.Dhuhr.split(' ')[0] },
                { name: 'Ashar', time: timings.Asr.split(' ')[0] },
                { name: 'Maghrib', time: timings.Maghrib.split(' ')[0] },
                { name: 'Isya', time: timings.Isha.split(' ')[0] }
            ];

            let nextPrayer = null;
            let diff = 0;

            for (let prayer of prayerMap) {
                const [h, m] = prayer.time.split(':');
                const pDate = new Date();
                pDate.setHours(h, m, 0);
                
                if (pDate > now) {
                    nextPrayer = prayer;
                    diff = pDate - now;
                    break;
                }
            }

            if (!nextPrayer) {
                nextPrayer = { name: 'Imsak', time: cachedPrayerTimes[todayIdx+1].timings.Imsak.split(' ')[0] };
                const [h, m] = nextPrayer.time.split(':');
                const pDate = new Date();
                pDate.setDate(pDate.getDate() + 1);
                pDate.setHours(h, m, 0);
                diff = pDate - now;
            }

            const hrs = Math.floor((diff / (1000 * 60 * 60)) % 24);
            const mins = Math.floor((diff / (1000 * 60)) % 60);
            const secs = Math.floor((diff / 1000) % 60);

            document.getElementById('cd-hours').innerText = String(hrs).padStart(2, '0');
            document.getElementById('cd-mins').innerText = String(mins).padStart(2, '0');
            document.getElementById('cd-secs').innerText = String(secs).padStart(2, '0');
            document.getElementById('prayer-target').innerHTML = `Menuju <strong>${nextPrayer.name}</strong> • ${nextPrayer.time}`;
        }

        // News Interactivity
        function openNews(title, text) {
            alert(`${title}\n\n${text}`);
        }

        function showPage(pageId) {
            document.querySelectorAll('.page').forEach(p => {
                p.classList.remove('active');
                setTimeout(() => { p.style.display = 'none'; }, 300);
            });

            setTimeout(() => {
                const target = document.getElementById('page-' + pageId);
                target.style.display = 'block';
                setTimeout(() => target.classList.add('active'), 50);
            }, 300);

            document.querySelectorAll('nav a').forEach(a => a.classList.remove('active'));
            document.getElementById('nav-' + pageId).classList.add('active');
            document.querySelectorAll(".card, .item, .menu").forEach(el => {

            el.addEventListener("click", function () {
              this.classList.toggle("active");
            });

        });

            if(pageId === 'home') runCounters();
            window.scrollTo({top: 0, behavior: 'smooth'});
        }

        function runCounters() {
            document.querySelectorAll('.counter').forEach(counter => {
                const target = +counter.getAttribute('data-target');
                let count = 0;
                const update = () => {
                    const inc = target / 30;
                    if(count < target) {
                        count += inc;
                        counter.innerText = Math.ceil(count);
                        setTimeout(update, 40);
                    } else { counter.innerText = target; }
                };
                update();
            });
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-on-scroll');
                } else {
                    entry.target.classList.remove('animate-on-scroll');
                }
            });
        }, { threshold: 0.1 });

        function observeAll() {
            document.querySelectorAll('.glass-card, .stat-item, .section-title, .news-item, .map-wrapper, .kajian-item, li').forEach(el => observer.observe(el));
        }

        fetchPrayerTimes();
        setInterval(updateHeroCountdown, 1000);
        window.onload = () => {
            runCounters();
            observeAll();
        };
        document.addEventListener('DOMContentLoaded', function() {
    const detailsElements = document.querySelectorAll('details');
    
    detailsElements.forEach(details => {
        details.addEventListener('mouseenter', function() {
            this.setAttribute('open', '');
        });
        
        details.addEventListener('mouseleave', function() {
            this.removeAttribute('open');
        });
    });
});

    </script>
</body>
</html>