<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuizController extends Controller
{
    private function questions()
    {
        return [
            1 => [
                'question' => 'Apa kepanjangan dari CPU?',
                'options' => [
                    'A' => 'Central Processing Unit',
                    'B' => 'Computer Personal Unit',
                    'C' => 'Central Program Utility',
                    'D' => 'Computer Processing User',
                ],
                'answer' => 'A',
            ],
            2 => [
                'question' => 'Bahasa yang digunakan untuk membuat halaman web adalah?',
                'options' => [
                    'A' => 'Python',
                    'B' => 'HTML',
                    'C' => 'C++',
                    'D' => 'Java',
                ],
                'answer' => 'B',
            ],
            3 => [
                'question' => 'Apa fungsi utama database?',
                'options' => [
                    'A' => 'Mengedit gambar',
                    'B' => 'Memutar video',
                    'C' => 'Menyimpan data',
                    'D' => 'Menghapus sistem operasi',
                ],
                'answer' => 'C',
            ],
            4 => [
                'question' => 'Apa kepanjangan dari HTTP?',
                'options' => [
                    'A' => 'HyperText Transfer Protocol',
                    'B' => 'High Transfer Text Program',
                    'C' => 'Hyper Tool Transfer Process',
                    'D' => 'Home Text Transfer Protocol',
                ],
                'answer' => 'A',
            ],
            5 => [
                'question' => 'Manakah yang termasuk sistem operasi?',
                'options' => [
                    'A' => 'Google Chrome',
                    'B' => 'Microsoft Word',
                    'C' => 'Windows',
                    'D' => 'HTML',
                ],
                'answer' => 'C',
            ],
        ];
    }

    public function index()
    {
        $questions = $this->questions();

        foreach ($questions as &$question) {
            unset($question['answer']);
        }

        return view('quiz.index', compact('questions'));
    }

    public function submit(Request $request)
    {
        $questions = $this->questions();

        $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['required', 'in:A,B,C,D'],
        ]);

        $answers = $request->input('answers');
        $correct = 0;

        foreach ($questions as $number => $question) {
            if (($answers[$number] ?? null) === $question['answer']) {
                $correct++;
            }
        }

        $total = count($questions);
        $score = ($correct / $total) * 100;

        return view('quiz.result', [
            'correct' => $correct,
            'total' => $total,
            'score' => $score,
        ]);
    }
}
