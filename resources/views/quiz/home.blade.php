
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizTech - Platform Kuis</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #172b4d;
        }

        header {
            background: #142d49;
            color: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            color: #70c943;
        }

        .hero {
            padding: 75px 8%;
            background: #142d49;
            color: white;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 18px;
        }

        .hero p {
            color: #d5dfeb;
            line-height: 1.7;
            max-width: 550px;
        }

        .hero button {
            margin-top: 25px;
            padding: 13px 25px;
            border: none;
            border-radius: 7px;
            background: #70c943;
            color: #142d49;
            font-weight: bold;
            cursor: pointer;
        }

        .content {
            padding: 50px 8%;
        }

        .content h2 {
            margin-bottom: 25px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }

        .card h3 {
            margin: 12px 0;
        }

        .card p {
            color: #64748b;
            line-height: 1.6;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        @media(max-width: 600px) {
            .hero h1 {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>

    <header>
        <h2>QuizTech</h2>
        <span>Platform Kuis Online</span>
    </header>

    <section class="hero">
        <h1>Uji Pengetahuanmu!</h1>
        <p>
            Selamat datang di QuizTech, platform kuis online
            untuk menguji kemampuan dan menambah pengetahuanmu.
        </p>

        <button onclick="document.getElementById('daftar-kuis').scrollIntoView({behavior:'smooth'})">
    Mulai Belajar
</button>
    </section>

    <section class="content" id="daftar-kuis">
        <h2>Daftar Kuis</h2>

        <div class="cards">
            <div class="card">
                <h3>💻 Pemrograman</h3>
                <p>Uji pengetahuan tentang dasar-dasar pemrograman.</p>
            </div>

            <div class="card">
                <h3>🌐 Teknologi Informasi</h3>
                <p>Pelajari jaringan komputer dan teknologi informasi.</p>
            </div>

            <div class="card">
                <h3>🔐 Keamanan Siber</h3>
                <p>Uji pemahaman tentang keamanan sistem dan jaringan.</p>
            </div>
        </div>
    </section>

    <footer>
        © 2026 QuizTech - Platform Kuis Online
    </footer>

</body>
</html>
