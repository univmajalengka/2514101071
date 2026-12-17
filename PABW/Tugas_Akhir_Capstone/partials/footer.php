  </main>

  <footer id="kontak">
    <p><strong>Terasering Panyaweuyan</strong> &mdash; Majalengka, Jawa Barat</p>
    <p>Disusun oleh Aulia Rahman &middot; NPM 2514101071</p>
    <p>Program Studi Informatika, Fakultas Teknik, Universitas Majalengka</p>
    <p class="kredit">Foto pendukung: Wikimedia Commons (Vyacheslav Argenberg, Dare2Leap, Gaelen) &mdash; CC BY / CC
      BY-SA.</p>
  </footer>

  <div class="video-modal" id="videoModal" aria-hidden="true">
    <button class="lb-btn lb-tutup" id="videoModalTutup" aria-label="Tutup video">&#10005;</button>
    <div class="video-modal-box">
      <video id="videoModalPlayer" controls playsinline preload="metadata"></video>
      <p id="videoModalJudul"></p>
    </div>
  </div>

  <button id="themeToggle" aria-label="Ubah tema gelap/terang">&#x1F319;</button>
  <button id="backToTop" aria-label="Kembali ke atas">&#x2B06;</button>

  <script>
    (function () {
      var toggle = document.getElementById('menuToggle');
      var menu = document.getElementById('menu');
      if (toggle && menu) {
        toggle.addEventListener('click', function () {
          var buka = menu.classList.toggle('buka');
          toggle.setAttribute('aria-expanded', buka ? 'true' : 'false');
        });
        menu.addEventListener('click', function (e) {
          if (e.target.tagName === 'A') {
            menu.classList.remove('buka');
            toggle.setAttribute('aria-expanded', 'false');
          }
        });
      }

      var btn = document.getElementById('themeToggle');
      var html = document.documentElement;
      var saved = localStorage.getItem('theme');
      if (saved === 'dark') {
        html.classList.add('dark');
        btn.classList.add('dark-mode');
      }
      btn.addEventListener('click', function () {
        var isDark = html.classList.toggle('dark');
        btn.classList.toggle('dark-mode', isDark);
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
      });

      var btnTop = document.getElementById('backToTop');
      window.addEventListener('scroll', function () {
        btnTop.classList.toggle('show', window.scrollY > 400);
      });
      btnTop.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });

      var modal = document.getElementById('videoModal');
      if (modal) {
        var player = document.getElementById('videoModalPlayer');
        var judulVideo = document.getElementById('videoModalJudul');
        var tombolTutup = document.getElementById('videoModalTutup');

        function bukaVideo(video, poster, judul) {
          player.src = video;
          if (poster) {
            player.poster = poster;
          } else {
            player.removeAttribute('poster');
          }
          judulVideo.textContent = judul || '';
          modal.classList.add('tampil');
          modal.setAttribute('aria-hidden', 'false');
          document.body.style.overflow = 'hidden';
          player.play().catch(function () { });
        }

        function tutupVideo() {
          player.pause();
          player.removeAttribute('src');
          player.load();
          modal.classList.remove('tampil');
          modal.setAttribute('aria-hidden', 'true');
          document.body.style.overflow = '';
        }

        var tombolVideo = document.querySelectorAll('.btn-tonton');
        tombolVideo.forEach(function (tombol) {
          tombol.addEventListener('click', function () {
            bukaVideo(tombol.getAttribute('data-video'), tombol.getAttribute('data-poster'), tombol.getAttribute('data-judul'));
          });
        });
        tombolTutup.addEventListener('click', tutupVideo);
        modal.addEventListener('click', function (e) {
          if (e.target === modal) {
            tutupVideo();
          }
        });
        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape' && modal.classList.contains('tampil')) {
            tutupVideo();
          }
        });
      }
    })();
  </script>
</body>

</html>
