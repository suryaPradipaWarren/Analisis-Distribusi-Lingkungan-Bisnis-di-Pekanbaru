<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
    <style>
        /* Navbar styling */
      #tm-nav {
        position: fixed;
        top: 0;
        width: 100%;
        background-color: rgba(0, 0, 0, 0.8); /* Navbar dengan latar belakang semi-transparan */
        z-index: 1000; /* Memastikan navbar di atas elemen lain */
        font-size: 18px; /* Membesarkan ukuran font navbar */
      }

      #tm-nav ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: flex-end;
        align-items: center;
      }

      #tm-nav li {
        margin: 0 15px;
      }

      #tm-nav a {
        color: #fff; /* Warna teks putih */
        text-decoration: none;
        padding: 10px 15px;
        border-radius: 5px;
        transition: background-color 0.3s ease;
      }

      #tm-nav a:hover {
        background-color: #444; /* Warna saat hover */
      }

      .tm-container {
        padding: 10px 20px;
      }

       /* Styling untuk judul dan ikon sosial */
        .hubungi-kami-title {
        background-color: white;
        padding: 5px 15px;  /* Sesuaikan padding agar tidak terlalu besar */
        border-radius: 3px; 
        display: inline-block; /* Agar lebar background hanya sebesar konten */
        }


        .social-icon {
            width: 40px; /* Ukuran lebar gambar */
            height: 40px; /* Ukuran tinggi gambar */
            object-fit: contain; /* Pastikan gambar tidak terdistorsi */
        }

        .parallax-window {
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav id="tm-nav">
    <div class="tm-container mx-auto">
          <ul>
              <li>
                  <a href="/views/intro.php">Intro</a>
              </li>
              <li>
                  <a href="/views/persentase.php">Analisis Distribusi</a>
              </li>
              <li>
                  <a href="/views/contact.php">Contact</a>
              </li>

              <li><a href="/maps.php">Maps</a></li>
            </li>   
          </ul>
      </div>
      </nav>

    <!-- Parallax Section -->
    <div id="contact" class="parallax-window" 
         style="background-image: url('../Icon/antique-cafe-bg-05.jpg'); height: 100vh; display: flex; justify-content: center; align-items: center;">
        <div class="container text-center py-5">
            <!-- Konten Hubungi Kami -->
            <h2 class="hubungi-kami-title">Hubungi Kami</h2>

            <!-- Row untuk icon media sosial dengan gambar eksternal -->
            <div class="d-flex justify-content-center gap-4 mt-4">
                <!-- WhatsApp Icon -->
                <a href="https://wa.me/yourphonenumber" target="_blank">
                    <img src="../Icon/wa.png" alt="WhatsApp" class="social-icon">
                </a>

                <!-- Instagram Icon -->
                <a href="https://www.instagram.com/yourusername" target="_blank">
                    <img src="../Icon/instagram.png" alt="Instagram" class="social-icon">
                </a>

                <!-- Facebook Icon -->
                <a href="https://www.facebook.com/yourpage" target="_blank">
                    <img src="../Icon/facebook.png" alt="Facebook" class="social-icon">
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
