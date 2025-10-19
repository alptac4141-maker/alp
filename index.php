<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@alptac_</title>

  <!-- Font Awesome ikonlar için -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
      position: relative;
    }

    /* Arka Plan */
    .background {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, #1a2a6c, #b21f1f, #1a2a6c);
      background-size: 400% 400%;
      animation: gradientBG 15s ease infinite;
      z-index: -1;
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* Ana Kutu */
    .container {
      text-align: center;
      padding: 30px;
      background: rgba(0, 0, 0, 0.6);
      border-radius: 20px;
      backdrop-filter: blur(10px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
      max-width: 90%;
      width: 400px;
    }

    /* Logo Kutusu */
    .logo-box {
      margin-bottom: 20px;
    }

    .logo-img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
    }

    /* Animasyonlu Yazı */
    .animated-text {
      font-size: 28px;
      font-weight: bold;
      color: white;
      margin: 20px 0;
      min-height: 36px;
    }

    /* Alıntı */
    .quote {
      color: #ddd;
      font-size: 14px;
      margin: 15px 0;
      font-style: italic;
    }

    /* Sosyal Medya İkonları */
    .social-icons {
      margin: 20px 0;
    }

    .social-icons a {
      color: white;
      font-size: 24px;
      margin: 0 10px;
      text-decoration: none;
      transition: transform 0.3s ease;
    }

    .social-icons a:hover {
      transform: scale(1.2);
    }

    /* Müzik Butonu */
    .music-btn {
      background: #ff4d4d;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 30px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
      margin-top: 15px;
    }

    .music-btn:hover {
      background: #ff1a1a;
    }
  </style>
</head>

<body>
  <div class="background"></div>

  <div class="container">
    <!-- Yuvarlak Logo Alanı -->
    <div class="logo-box">
      <img src="4747.jpg" alt="Logo" class="logo-img">
    </div>

    <!-- Animasyonlu Yazı -->
    <div class="animated-text" id="animatedText"></div>

    <!-- Küçük Yazı -->
    <p class="quote">God Level.</p>

    <!-- Sosyal Medya İkonları -->
    <div class="social-icons">
      <a href="https://tiktok.com/@xalptacc" target="_blank" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
      <a href="https://wa.me/NUMARAN" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
      <a href="https://t.me/roesing" target="_blank" aria-label="Telegram"><i class="fab fa-telegram"></i></a>
    </div>

    <!-- Müzik Çal Butonu -->
    <button class="music-btn" id="musicBtn">
      <i class="fas fa-play"></i> Müzik Çal
    </button>

    <!-- Gizli Müzik Elementi -->
    <audio id="backgroundMusic" src="ayaklar.mp3" preload="auto"></audio>
  </div>

  <script>
    // Animasyonlu Yazı
    const text = "@αlptαc_";
    const animatedText = document.getElementById("animatedText");
    let i = 0;

    function typeWriter() {
      if (i < text.length) {
        animatedText.innerHTML += text.charAt(i);
        i++;
        setTimeout(typeWriter, 200);
      }
    }

    window.onload = () => {
      typeWriter();
    };

    // Müzik Çalma
    const musicBtn = document.getElementById("musicBtn");
    const audio = document.getElementById("backgroundMusic");

    musicBtn.addEventListener("click", () => {
      if (audio.paused) {
        audio.play();
        musicBtn.innerHTML = '<i class="fas fa-pause"></i> Müzik Durdur';
      } else {
        audio.pause();
        musicBtn.innerHTML = '<i class="fas fa-play"></i> Müzik Çal';
      }
    });
  </script>
</body>
</html>
