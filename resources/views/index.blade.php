<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DailyScope - Berita Harian Terkini</title>
  <link rel="stylesheet" href="../style.css">
  <link rel="stylesheet" href="../index.css">
</head>
<body>
  <header>
    <img src="../asset/DailyScope.jpg" alt="DailyScope Logo">
    <input type="text" id="searchInput" class="search-bar" placeholder="Cari berita...">
    <div class="header-right">
      <button id="modeToggle" class="category-btn">🌙 Mode Gelap</button>
      <?php if (isset($_SESSION['user'])): ?>
        <a href="dashboard.php" class="login-btn">Dashboard</a>
        <a href="logout.php" class="login-btn">Logout</a>
      <?php else: ?>
        <a href="login" class="login-btn">Login</a>
      <?php endif; ?>
      <a href="index.php" class="login-btn">Home</a>
    </div>
  </header>

  <div class="categories" style="text-align:center; margin-top:20px;">
    <button class="category-btn" data-category="semua">Semua</button>
    <button class="category-btn" data-category="internasional">Internasional</button>
    <button class="category-btn" data-category="teknologi">Teknologi</button>
    <button class="category-btn" data-category="olahraga">Olahraga</button>
  </div>

  <div class="news-container">
    <div class="news-card" data-category="internasional" data-article="prabowo">
      <img src="asset/prabowo.jpg" alt="Prabowo di Belanda">
      <div class="news-card-content">
        <h3>Prabowo di Belanda Sempatkan Ziarah ke Makam Kakek-Neneknya</h3>
        <p>Presiden Prabowo Subianto di sela kunjungannya ke Belanda, menyempatkan berziarah ke makam kakek dan nenek dari sisi ibunya di Den Haag...</p>
        <a href="#" class="read-more-link">Baca Selengkapnya</a>
      </div>
    </div>

    <div class="news-card" data-category="teknologi" data-article="ai">
      <img src="asset/ai.jpg" alt="Teknologi AI">
      <div class="news-card-content">
        <h3>Teknologi: Inovasi AI Terbaru</h3>
        <p>Kecerdasan buatan kini berkembang pesat, membantu manusia dalam berbagai bidang seperti kesehatan, pendidikan, dan keamanan...</p>
        <a href="#" class="read-more-link">Baca Selengkapnya</a>
      </div>
    </div>

    <div class="news-card" data-category="olahraga" data-article="olahraga">
      <img src="asset/Kemenangan Tim Nasional.jpg" alt="Tim Nasional">
      <div class="news-card-content">
        <h3>Olahraga: Kemenangan Tim Nasional</h3>
        <p>Tim nasional meraih kemenangan gemilang pada pertandingan terakhir bulan ini...</p>
        <a href="#" class="read-more-link">Baca Selengkapnya</a>
      </div>
    </div>
  </div>

  <!-- PopUp Box Selamat Datang -->
  <div id="popupWelcome" class="popup-box" style="display:none;">
    <div class="popup-content">
      <h2>Selamat Datang di DailyScope!</h2>
      <p>Temukan berita menarik setiap harinya 🎉</p>
      <button id="closePopup">Tutup</button>
    </div>
  </div>

  <script>
  document.addEventListener("DOMContentLoaded", () => {
    const body = document.body;
    const toggleButton = document.getElementById("modeToggle");
    const popupWelcome = document.getElementById("popupWelcome");
    const closeWelcome = document.getElementById("closePopup");

    // ✅ POPUP SELAMAT DATANG
    window.addEventListener("load", () => {
      popupWelcome.style.display = "flex";
    });
    closeWelcome.addEventListener("click", () => {
      popupWelcome.style.display = "none";
    });

    // ✅ MODE GELAP / TERANG
    const savedMode = localStorage.getItem("theme");
    if (savedMode === "dark") {
      body.classList.add("dark-mode");
      toggleButton.textContent = "☀️ Mode Terang";
    }
    toggleButton.addEventListener("click", () => {
      const isDark = body.classList.toggle("dark-mode");
      toggleButton.textContent = isDark ? "☀️ Mode Terang" : "🌙 Mode Gelap";
      localStorage.setItem("theme", isDark ? "dark" : "light");
    });

    // ✅ FILTER KATEGORI BERITA
    const categoryButtons = document.querySelectorAll(".category-btn[data-category]");
    const newsCards = document.querySelectorAll(".news-card");
    categoryButtons.forEach(button => {
      button.addEventListener("click", () => {
        const category = button.getAttribute("data-category");
        newsCards.forEach(card => {
          card.style.display = (category === "semua" || card.dataset.category === category)
            ? "block" : "none";
        });
      });
    });

    // ✅ FITUR PENCARIAN BERITA
    const searchInput = document.getElementById("searchInput");
    searchInput.addEventListener("input", () => {
      const searchTerm = searchInput.value.toLowerCase().trim();
      newsCards.forEach(card => {
        const title = card.querySelector("h3").textContent.toLowerCase();
        const desc = card.querySelector("p").textContent.toLowerCase();

        if (title.includes(searchTerm) || desc.includes(searchTerm)) {
          card.style.display = "block";
        } else {
          card.style.display = "none";
        }
      });
    });

    // ✅ ISI ARTIKEL LENGKAP
    const fullArticles = {
      prabowo: `
        <img src="asset/prabowo.jpg" alt="Prabowo di Belanda" style="width:100%; border-radius:10px; margin-bottom:15px;">
        <h3>Prabowo Ziarah ke Makam Kakek-Neneknya di Belanda</h3>
        <p>Presiden Prabowo Subianto di sela-sela kunjungan kerjanya ke Belanda menyempatkan diri berziarah ke makam kakek dan nenek dari pihak ibunya.</p>
        <p>Keduanya dimakamkan di pemakaman umum <i>Oud Eik en Duinen</i> di Den Haag, Belanda. Dalam unggahan di akun Instagram pribadinya, Prabowo tampak menundukkan kepala dan berdoa di depan makam sambil menaruh bunga sebagai tanda penghormatan.</p>
        <p>Ia juga menuliskan pesan singkat mengenang jasa orang tuanya yang telah mendidik generasi penerus bangsa dengan nilai-nilai kebangsaan dan tanggung jawab.</p>
        <p>Momen tersebut mendapat banyak tanggapan positif dari masyarakat dan warganet yang mengapresiasi sikap hormatnya kepada leluhur.</p>
      `,
      ai: `
        <img src="asset/ai.jpg" alt="Teknologi AI" style="width:100%; border-radius:10px; margin-bottom:15px;">
        <h3>Teknologi: Inovasi AI Terbaru</h3>
        <p>Kecerdasan buatan (AI) kini berkembang pesat dan menjadi bagian penting dalam berbagai bidang kehidupan.</p>
        <p>Teknologi AI digunakan untuk membantu diagnosis penyakit, menganalisis data bisnis, hingga menciptakan karya seni digital.</p>
        <p>Inovasi terbaru fokus pada kemampuan mesin untuk memahami konteks dan emosi manusia. Perusahaan besar dunia kini berlomba mengembangkan sistem AI yang lebih etis, transparan, dan bertanggung jawab.</p>
        <p>Para pakar memperkirakan AI akan semakin berperan besar dalam dunia pendidikan, pertanian, serta keamanan siber lima tahun ke depan.</p>
      `,
      olahraga: `
        <img src="asset/Kemenangan Tim Nasional.jpg" alt="Tim Nasional" style="width:100%; border-radius:10px; margin-bottom:15px;">
        <h3>Olahraga: Kemenangan Tim Nasional</h3>
        <p>Tim Nasional Indonesia kembali menunjukkan performa gemilang dengan kemenangan 3-1 atas lawannya dalam pertandingan internasional bulan ini.</p>
        <p>Strategi pelatih yang efektif dan kerja sama tim yang solid membuat permainan Timnas semakin matang dan disiplin.</p>
        <p>Kemenangan ini menjadi modal penting menjelang kejuaraan Asia mendatang dan disambut meriah oleh para suporter di seluruh Indonesia.</p>
        <p>Semangat juang dan kebersamaan para pemain menjadi inspirasi bagi generasi muda untuk terus berprestasi.</p>
      `
    };

    // ✅ EVENT "BACA SELENGKAPNYA"
    document.querySelectorAll(".read-more-link").forEach(link => {
      link.addEventListener("click", e => {
        e.preventDefault();
        const articleKey = e.target.closest(".news-card").dataset.article;
        const articleContent = fullArticles[articleKey];

        if (!articleContent) return;

        const overlay = document.createElement("div");
        overlay.style = `
          position: fixed; top:0; left:0; width:100%; height:100%;
          background: rgba(0,0,0,0.6); display:flex; align-items:center; justify-content:center;
          z-index:9999; animation: fadeIn 0.3s ease;
        `;

        const popup = document.createElement("div");
        popup.style = `
          background: ${body.classList.contains("dark-mode") ? "#1e1e1e" : "#fff"};
          color: ${body.classList.contains("dark-mode") ? "#fff" : "#222"};
          padding:20px; border-radius:12px; max-width:700px; width:90%;
          box-shadow:0 5px 20px rgba(0,0,0,0.3); animation: popupSlide 0.3s ease;
          overflow-y:auto; max-height:90vh;
        `;
        popup.innerHTML = `
          ${articleContent}
          <div style="text-align:right; margin-top:15px;">
            <button class="close-article-popup category-btn" style="background:#d32f2f;">Tutup</button>
          </div>
        `;

        overlay.appendChild(popup);
        document.body.appendChild(overlay);

        popup.querySelector(".close-article-popup").addEventListener("click", () => overlay.remove());
      });
    });
  });
  </script>
</body>
</html>
