<?php
// Jika nanti mau memproses form, bisa tulis PHP di sini
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kontak - SweetBite!</title>
  <link rel="stylesheet" href=" ../../css/style.css">
</head>
<body>

  <header>
    <h1>SweetBite!</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="about.php">About</a>
      <a href="gallery.php">Gallery</a>
      <a href="contact.php" class="active">Contact</a>
      <a href="data.php">Data</a>
    </nav>
  </header>

  <section class="contact">
    <h2>Hubungi Kami 🍭</h2>
    <p>Ingin pesan dessert lucu atau bertanya sesuatu? Kirim pesanmu di bawah ini!</p>

    <form method="post" action="">
      <input type="text" name="nama" placeholder="Nama Kamu" required>
      <input type="email" name="email" placeholder="Email" required>
      <textarea name="pesan" placeholder="Tulis pesanmu di sini..." rows="5" required></textarea>
      <button type="submit">Kirim Pesan</button>
    </form>
  </section>

  <footer>
    <p>© 2025 SweetBite! | Divani💕</p>
  </footer>

  <!-- JAVASCRIPT -->
  <script>
    const form = document.querySelector("form");

    form.addEventListener("submit", function(e) {
      const nama = document.querySelector("input[name='nama']").value.trim();
      const email = document.querySelector("input[name='email']").value.trim();
      const pesan = document.querySelector("textarea[name='pesan']").value.trim();

      if (nama === "") {
        alert("Nama tidak boleh kosong 🍬");
        e.preventDefault();
      } else if (email === "") {
        alert("Email wajib diisi yaa ✉️");
        e.preventDefault();
      } else if (pesan.length < 5) {
        alert("Pesan terlalu singkat, ceritain sedikit dong 🍰");
        e.preventDefault();
      } else {
        alert("Pesan berhasil dikirim 💕 Terima kasih sudah menghubungi SweetBite!");
      }
    });
  </script>

</body>
</html>
