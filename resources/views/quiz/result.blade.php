
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Kuis - QuizTech</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #142d49;
            text-align: center;
            padding: 60px 20px;
        }

        .result {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,.07);
        }

        .score {
            font-size: 55px;
            font-weight: bold;
            color: #70c943;
            margin: 25px 0;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            background: #142d49;
            color: white;
            padding: 13px 25px;
            border-radius: 7px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="result">
    <h1>Hasil Kuis QuizTech</h1>

    <div class="score">{{ number_format($score, 0) }}</div>

    <h3>Nilai Kamu</h3>

    <p>Jawaban benar: {{ $correct }} dari {{ $total }} soal.</p>

    <p>
        @if ($score >= 80)
            Selamat! Hasil kuismu sangat baik!
        @elseif ($score >= 60)
            Bagus! Terus tingkatkan kemampuanmu.
        @else
            Tetap semangat dan coba belajar lagi!
        @endif
    </p>

    <a href="{{ route('quiz.index') }}">Kerjakan Lagi</a>
    <a href="{{ route('home') }}">Beranda</a>
</div>

</body>
</html>
