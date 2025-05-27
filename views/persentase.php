<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Food and Beverage Pekanbaru</title>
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


        /* Tabel styling */
        .table-container {
            margin: 80px auto; /* Jarak dari navbar */
            max-width: 1200px; /* Batas lebar tabel */
            padding: 20px;
            overflow-x: auto; /* Agar tabel tidak terpotong di layar kecil */
        }

        .table-auto {
            width: 100%;
            border-collapse: collapse;
        }

        .table-auto th, .table-auto td {
            border: 2px solid #4a5568;
            padding: 0.75rem;
            text-align: center;
        }

        .table-auto th {
            background-color: #edf2f7;
            font-weight: bold;
        }

        .table-auto tr:hover {
            background-color: #f7fafc;
        }

        .table-auto img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 0.375rem;
        }

        h1 {
            margin-top: 80px;
            text-align: center;
            font-size: 2rem;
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
              <li>
              <li><a href="/maps.php">Maps</a></li>
            </li>   
          </ul>
      </div>
    </nav>  

    <!-- Content -->
    <h1>Data Food and Beverage Pekanbaru</h1>
    <div class="table-container">
        <table class="table-auto">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Bisnis</th>
                    <th>Alamat</th>
                    <th>Jam Buka</th>
                    <th>Jam Tutup</th>
                    <th>Frekuensi Kunjungan</th>
                    <th>Foto</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody id="data-table-body">
                <!-- Data akan dimuat secara dinamis -->
            </tbody>
        </table>
    </div>

    <script>
        // Fungsi untuk memuat data dari server
        async function loadData() {
            try {
                const response = await fetch('http://localhost/ProjectGIS/views/database.php');
                const data = await response.json();
                const tbody = document.getElementById('data-table-body');

                // Kosongkan tabel sebelum mengisi data
                tbody.innerHTML = '';

                data.forEach(row => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${row.ID}</td>
                        <td>${row.Nama_Bisnis}</td>
                        <td>${row.Alamat}</td>
                        <td>${row.jam_buka}</td>
                        <td>${row.jam_tutup}</td>
                        <td>${row.frekuensi_kunjungan}</td>
                        <td><img src="${row.foto}" alt="Foto Bisnis"></td>
                        <td><a href="detail.php?id=${row.ID}" class="text-blue-500 hover:underline hover:text-blue-700">Lihat Detail</a></td>
                    `;
                    tbody.appendChild(tr);
                });
            } catch (error) {
                console.error('Gagal memuat data:', error);
            }
        }

        // Panggil fungsi saat halaman selesai dimuat
        document.addEventListener('DOMContentLoaded', loadData);
    </script>
</body>
</html>
