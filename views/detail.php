<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail</title>
    <style>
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
            margin-top: 20px;
            text-align: center;
        }

        /* Styling untuk modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            width: 70%;
            max-width: 600px;
            animation: fadeIn 0.3s ease-in-out;
        }

        .close-btn {
            cursor: pointer;
            background-color: #ff4d4d;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            float: right;
        }

        button.back-btn {
            margin: 20px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button.back-btn:focus {
            outline: none;
        }

        button.back-btn:hover {
            background-color: #45a049;
        }

        @keyframes fadeIn {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }
    </style>
</head>
<body>
    <!-- Tombol Back -->
    <button onclick="goBack()" class="back-btn">Kembali ke Persentase</button>

    <h1>Detail</h1>
    <table class="table-auto">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Bisnis</th>
                <th>Alamat</th>
                <th>X</th>
                <th>Y</th>
                <th>Jam Buka</th>
                <th>Jam Tutup</th>
                <th>Frekuensi Kunjungan</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody id="data-table-body">
            <!-- Data akan dimuat secara dinamis -->
        </tbody>
    </table>

    <!-- Modal untuk menampilkan detail -->
    <div class="modal" id="detailModal">
        <div class="modal-content">
            <span class="close-btn" id="closeBtn">&times; Tutup</span>
            <h2>Detail Bisnis</h2>
            <div id="detailContent">
                <!-- Konten detail akan dimuat di sini -->
            </div>
        </div>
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
                        <td>${row.X}</td>
                        <td>${row.Y}</td>
                        <td>${row.jam_buka}</td>
                        <td>${row.jam_tutup}</td>
                        <td>${row.frekuensi_kunjungan}</td>
                        <td><img src="${row.foto}" alt="Foto Bisnis"></td>
                    `;
                    tbody.appendChild(tr);

                    // Tambahkan event listener untuk menampilkan detail
                    tr.addEventListener('click', () => showDetail(row.ID));
                });
            } catch (error) {
                console.error('Gagal memuat data:', error);
            }
        }

        // Fungsi untuk menampilkan detail dalam modal
        async function showDetail(id) {
            try {
                const response = await fetch('persentase.php?id=' + id);
                const data = await response.json();

                // Menampilkan data di dalam modal
                const content = document.getElementById('detailContent');
                content.innerHTML = `
                    <p><strong>Nama Bisnis:</strong> ${data.Nama_Bisnis}</p>
                    <p><strong>Alamat:</strong> ${data.Alamat}</p>
                    <p><strong>X:</strong> ${data.X}</p>
                    <p><strong>Y:</strong> ${data.Y}</p>
                    <p><strong>Jam Buka:</strong> ${data.jam_buka}</p>
                    <p><strong>Jam Tutup:</strong> ${data.jam_tutup}</p>
                    <p><strong>Frekuensi Kunjungan:</strong> ${data.frekuensi_kunjungan}</p>
                    <p><strong>Foto:</strong><br><img src="${data.foto}" alt="Foto Bisnis" style="width: 300px; height: 300px; object-fit: cover; border-radius: 10px;"></p>
                `;

                // Tampilkan modal
                const modal = document.getElementById('detailModal');
                modal.style.display = 'flex';
            } catch (error) {
                console.error('Gagal memuat detail:', error);
            }
        }

        // Fungsi untuk kembali ke halaman sebelumnya
        function goBack() {
            window.location.href = 'persentase.php';
        }

        // Menutup modal ketika klik tombol close
        document.getElementById('closeBtn').onclick = function() {
            document.getElementById('detailModal').style.display = 'none';
        };

        // Menutup modal jika klik di luar modal
        window.onclick = function(event) {
            const modal = document.getElementById('detailModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        };

        // Panggil fungsi saat halaman selesai dimuat
        document.addEventListener('DOMContentLoaded', loadData);
    </script>
</body>
</html>
