
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kerjakan Kuis - QuizTech</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f4f7fb;
            color: #142d49;
        }

        header {
            background: #142d49;
            color: white;
            padding: 22px 8%;
        }

        header span {
            color: #70c943;
            font-weight: bold;
        }

        main {
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .quiz-box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.06);
        }

        .question {
            margin-bottom: 30px;
        }

        .question h3 {
            margin-bottom: 15px;
        }

        .option {
            display: block;
            padding: 13px;
            margin: 9px 0;
            border: 1px solid #dce3ec;
            border-radius: 8px;
            cursor: pointer;
        }

        .option:hover {
            background: #f0f9eb;
            border-color: #70c943;
        }

        .option input {
            margin-right: 10px;
        }

        button {
            background: #70c943;
            color: #142d49;
            border: none;
            padding: 14px 25px;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #5db52f;
        }
    </style>
</head>
<body>

<header>
    <h2><span>Quiz</span>Tech</h2>
    <p>Kerjakan kuis dan uji pengetahuanmu!</p>
</header>

<main>
    <div class="quiz-box">
        <h1>Kuis Pengetahuan Teknologi</h1>
        <p>Pilih satu jawaban yang paling benar untuk setiap soal.</p>

        <form action="{{ route('quiz.submit') }}" method="POST">
            @csrf

            @foreach ($questions as $number => $question)
                <div class="question">
                    <h3>{{ $number }}. {{ $question['question'] }}</h3>

                    @foreach ($question['options'] as $key => $option)
                        <label class="option">
                            <input
                                type="radio"
                                name="answers[{{ $number }}]"
                                value="{{ $key }}"
                                required
                            >
                            {{ $key }}. {{ $option }}
                        </label>
                    @endforeach
                </div>
            @endforeach

            <button type="submit">Kirim Jawaban</button>
        </form>
    </div>
</main>

</body>
</html>
