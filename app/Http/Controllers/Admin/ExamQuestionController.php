<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamQuestion;
use App\Models\Lesson;
use Illuminate\Http\Request;
use App\Imports\QuestionsImport;
use App\Models\Question;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpSpreadsheet\IOFactory as ExcelFactory;

class ExamQuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = ExamQuestion::with(['question', 'lesson']);

        if ($request->has('q') && $request->q != '') {
            $search = $request->q;

            $query->whereHas('lesson', function ($q) use ($search) {
                $q->where('title', 'like', "%$search%");
            });
        }

       $examQuestions = $query->orderBy('id', 'desc')->paginate(5);
        return inertia('Admin/ExamQuestions/Index', [
            'examQuestions' => $examQuestions,
            'filters' => $request->only('q'),
        ]);
    }
    public function create()
    {
        $lessons = Lesson::all();
        return inertia('Admin/ExamQuestions/Create', [
            'lessons' => $lessons,
        ]);
    }
    public function show($lesson_id)
    {
        // Load lesson beserta soal yang terkait (with question)
        $lesson = Lesson::with(['examQuestions.question'])->findOrFail($lesson_id);

        // Ambil semua soal dari lesson tersebut
        $questions = $lesson->examQuestions->map(function ($examQuestion) {
            return $examQuestion->question;
        });

        return inertia('Admin/ExamQuestions/Show', [
            'lesson' => $lesson,
            'questions' => $questions,
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'excelFile' => 'nullable|file|mimes:xls,xlsx',
            'wordFile'  => 'nullable|file|mimes:docx',
        ]);

        $lessonId = $request->lesson_id;
        $questionIds = [];

        Log::info('Import dimulai', ['lesson_id' => $lessonId]);

        // Generate grouping_id unik untuk batch ini
        $groupingId = now()->timestamp;

        // Import dari Excel
        if ($request->hasFile('excelFile')) {
            try {
                Log::info('Memproses file Excel...');
                $import = new \App\Imports\QuestionsImport();
                Excel::import($import, $request->file('excelFile'));
                Log::info('Import Excel berhasil');

                // Ambil ID soal dari import Excel
                $questionIds = array_merge($questionIds, $import->insertedIds ?? []);
            } catch (\Exception $e) {
                Log::error('Gagal import Excel', ['error' => $e->getMessage()]);
                return back()->with('error', 'Gagal import Excel: ' . $e->getMessage());
            }
        }

        // Import dari Word
        if ($request->hasFile('wordFile')) {
            try {
                Log::info('Memproses file Word...');
                $phpWord = \PhpOffice\PhpWord\IOFactory::load($request->file('wordFile'));
                $insertedIds = [];

                foreach ($phpWord->getSections() as $section) {
                    foreach ($section->getElements() as $element) {
                        if ($element instanceof \PhpOffice\PhpWord\Element\Table) {
                            foreach ($element->getRows() as $index => $row) {
                                if ($index === 0) continue;

                                $cells = $row->getCells();
                                if (count($cells) >= 7) {
                                    $question = $this->extractTextFromCell($cells[0]);
                                    $option1  = $this->extractTextFromCell($cells[1]);
                                    $option2  = $this->extractTextFromCell($cells[2]);
                                    $option3  = $this->extractTextFromCell($cells[3]);
                                    $option4  = $this->extractTextFromCell($cells[4]);
                                    $option5  = $this->extractTextFromCell($cells[5]);
                                    $answerRaw = strtoupper(trim($this->extractTextFromCell($cells[6])));
                                    $answerMap = ['A' => 1, 'B' => 2, 'C' => 3, 'D' => 4, 'E' => 5];
                                    $answerIndex = $answerMap[$answerRaw] ?? null;

                                    if ($question && $answerIndex !== null) {
                                        $newQuestion = Question::create([
                                            'question' => $question,
                                            'option_1' => $option1,
                                            'option_2' => $option2,
                                            'option_3' => $option3,
                                            'option_4' => $option4,
                                            'option_5' => $option5,
                                            'answer'   => $answerIndex,
                                            'exam_id'  => 0,
                                        ]);
                                        $insertedIds[] = $newQuestion->id;

                                        Log::info('Soal baru ditambahkan', [
                                            'id' => $newQuestion->id,
                                            'question' => $newQuestion->question
                                        ]);
                                    } else {
                                        Log::warning('Baris tidak valid di Word', [
                                            'row_index' => $index,
                                            'question' => $question,
                                            'answer_raw' => $answerRaw
                                        ]);
                                    }
                                }
                            }
                        }
                    }
                }

                if (!empty($insertedIds)) {
                    $questionIds = array_merge($questionIds, $insertedIds);
                    Log::info('Import Word berhasil', ['jumlah_soal' => count($insertedIds)]);
                } else {
                    Log::warning('Tidak ada soal valid ditemukan di file Word');
                }
            } catch (\Exception $e) {
                Log::error('Gagal import Word', ['error' => $e->getMessage()]);
                return back()->with('error', 'Gagal import Word: ' . $e->getMessage());
            }
        }

        // Hubungkan soal-soal yang diimport ke lesson dengan grouping_id yang sama
        foreach ($questionIds as $qid) {
            ExamQuestion::create([
                'lesson_id'   => $lessonId,
                'question_id' => $qid,
                'grouping_id' => $groupingId,
            ]);
            Log::info('Soal dikaitkan dengan lesson dan grouping_id', [
                'question_id' => $qid,
                'lesson_id' => $lessonId,
                'grouping_id' => $groupingId,
            ]);
        }

        Log::info('Import selesai', ['total_soal' => count($questionIds), 'grouping_id' => $groupingId]);

        return redirect()->route('admin.exam_questions.index');
    }

    private function extractTextFromCell($cell)
    {
        $text = '';
        foreach ($cell->getElements() as $element) {
            if ($element instanceof \PhpOffice\PhpWord\Element\Text) {
                $text .= $element->getText();
            } elseif ($element instanceof \PhpOffice\PhpWord\Element\TextRun) {
                foreach ($element->getElements() as $subElement) {
                    if ($subElement instanceof \PhpOffice\PhpWord\Element\Text) {
                        $text .= $subElement->getText();
                    }
                }
            }
        }
        return trim($text);
    }

    public function destroyGroup($grouping_id)
    {
        // Hapus semua relasi di exam_question berdasarkan grouping_id
        DB::table('exam_question')->where('grouping_id', $grouping_id)->delete();

        // Jika mau hapus soal juga yang sudah tidak punya relasi, bisa ditambahkan logika di sini

        return redirect()->route('admin.exam_questions.index');
    }
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'option_1' => 'nullable|string',
            'option_2' => 'nullable|string',
            'option_3' => 'nullable|string',
            'option_4' => 'nullable|string',
            'option_5' => 'nullable|string',
            'answer'   => 'required|string',
        ]);

        $question = Question::findOrFail($id);

        // update data dengan exam_id = 0
        $question->update(array_merge($validated, [
            'exam_id' => 0,
        ]));

        return back()->with('success', 'Soal berhasil diimpor dan dikaitkan ke mata pelajaran.');
    }
}
