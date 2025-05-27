<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/x-icon" href="https://openlayers.org/favicon.ico" />
  
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
  
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  
    <title>OpenLayers</title>
    <style>
    /* Mengubah ukuran checkbox */
    .custom-checkbox {
        width: 20px;
        height: 20px;
        cursor: pointer;
      }
      
      label {
        display: flex;
        align-items: center;
        gap: 10px; /* Memberi jarak antara checkbox dan teks */
        font-size: 16px;
      }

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

      #map {
        margin-top: 20px; /* Menyesuaikan posisi map di bawah navbar */
      }
    </style>
  </head>
  <body>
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
              <li>
                <a href="index.html">Maps</a>
            </li>   
          </ul>
      </div>
    </nav>
  
    <div id="map" class="map"></div>
    <!-- Popup -->
    <div id="popup" class="ol-popup">
      <a href="#" id="popup-closer" class="ol-popup-closer"></a>
      <div id="popup-content"></div>
    </div>
   
    <div class="overlay-container">
      <!-- Kontrol Layer -->
      <label>
        <input type="checkbox" id="polygon" class="custom-checkbox" checked /> Polygon Prov Riau
      </label>
      <label>
        <input type="checkbox" id="point" class="custom-checkbox" checked /> Titik Persebaran Caffe/RM
      </label>
      <label>
        <input type="checkbox" id="kat1" class="custom-checkbox" checked> Radius Sangat Rendah
      </label>
      <label>
        <input type="checkbox" id="kat2" class="custom-checkbox" checked> Radius Rendah
      </label>
      <label>
        <input type="checkbox" id="kat3" class="custom-checkbox" checked> Radius Sedang
      </label>
      <label>
        <input type="checkbox" id="kat4" class="custom-checkbox" checked> Radius Tinggi
      </label>
    </div>

    <!-- Skrip -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
    <script type="module" src="./main.js"></script>
  
  </body>
</html>
