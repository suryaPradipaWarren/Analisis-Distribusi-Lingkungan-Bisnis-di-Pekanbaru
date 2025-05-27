<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Custom Header</title>
    <style>
        /* Styling Header */
        #custom-header {
            position: fixed;
            top: 0;
            width: 100%;
            background-color: #2c3e50; /* Warna latar belakang header */
            color: #ffffff; /* Warna teks header */
            z-index: 1000; /* Memastikan header tetap di atas */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Bayangan bawah */
        }

        #custom-header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }

        #custom-header .logo {
            font-size: 24px;
            font-weight: bold;
        }

        #custom-header nav ul {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }

        #custom-header nav ul li {
            margin: 0 15px;
        }

        #custom-header nav ul li a {
            text-decoration: none;
            color: #ffffff;
            font-size: 18px;
            transition: color 0.3s ease;
        }

        #custom-header nav ul li a:hover {
            color: #1abc9c; /* Warna teks saat hover */
        }

        /* Responsif untuk layar kecil */
        @media (max-width: 768px) {
            #custom-header .container {
                flex-direction: column;
                align-items: flex-start;
            }

            #custom-header nav ul {
                flex-direction: column;
                align-items: flex-start;
                width: 100%;
            }

            #custom-header nav ul li {
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <header id="custom-header">
        <div class="container">
            <div class="logo">My Custom Header</div>
            <nav>
                <ul>
                    <li><a href="/views/intro.php">Intro</a></li>
                    <li><a href="/views/persentase.php">Analisis Distribusi</a></li>
                    <li><a href="/views/contact.php">Contact</a></li>
                    <li><a href="index.html">Maps</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main style="margin-top: 80px; padding: 20px;">
        <h1>Welcome to My Page</h1>
        <p>This is an example of a page with a custom header.</p>
    </main>
</body>
</html>
