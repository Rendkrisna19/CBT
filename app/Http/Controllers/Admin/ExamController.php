<?php

namespace App\Http\Controllers\Admin;

use App\Exports\QuestionsExport;
use App\Models\Exam;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Classroom;
use Illuminate\Http\Request;
use App\Imports\QuestionsImport;
use App\Http\Controllers\Controller;
use App\Models\ExamQuestion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\IOFactory;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory as ExcelFactory;

class ExamController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //get exams
        $exams = Exam::when(request()->q, function ($exams) {
            $exams = $exams->where('title', 'like', '%' . request()->q . '%');
        })->with('lesson', 'classroom', 'questions')->latest()->paginate(10);

        //append query string to pagination links
        $exams->appends(['q' => request()->q]);

        //render with inertia
        return inertia('Admin/Exams/Index', [
            'exams' => $exams,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //get lessons
        $lessons = Lesson::all();

        //get classrooms
        $classrooms = Classroom::all();
        $examQuestions = ExamQuestion::with(['question', 'lesson'])->get();

        // Group berdasarkan grouping_id, lalu ambil first() dari tiap group
        $examQuestionsUnique = $examQuestions->groupBy('grouping_id')->map(function ($group) {
            return $group->first();
        })->values();



        //render with inertia
        return inertia('Admin/Exams/Create', [
            'lessons' => $lessons,
            'classrooms' => $classrooms,
            'examQuestions' => $examQuestionsUnique,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'                 => 'required',
            'lesson_id'             => 'required|integer',
            'classroom_id'          => 'required|integer',
            'duration'              => 'required|integer',
            'description'           => 'required',
            'random_question'       => 'required',
            'random_answer'         => 'required',
            'show_answer'           => 'required',
            'selected_question_id'  => 'nullable', // ini grouping_id sebenarnya
        ]);

        // Simpan exam
        $exam = Exam::create([
            'title'             => $request->title,
            'lesson_id'         => $request->lesson_id,
            'classroom_id'      => $request->classroom_id,
            'duration'          => $request->duration,
            'description'       => $request->description,
            'random_question'   => $request->random_question,
            'random_answer'     => $request->random_answer,
            'show_answer'       => $request->show_answer,
        ]);

        Log::info('Exam created', [
            'exam_id' => $exam->id,
            'title'   => $exam->title,
            'user_id' => auth()->id(),
        ]);

        // Ambil question_id dari exam_question berdasarkan grouping_id
        $questionIds = DB::table('exam_question')
            ->where('grouping_id', $request->selected_question_id)
            ->pluck('question_id');

        // Ambil soal dari tabel questions berdasarkan id tersebut
        $questions = Question::whereIn('id', $questionIds)->get();

        foreach ($questions as $q) {
            $newQuestion = $q->replicate();
            $newQuestion->exam_id = $exam->id;
            $newQuestion->save();

            Log::info('Question duplicated', [
                'original_question_id' => $q->id,
                'new_question_id'      => $newQuestion->id,
                'exam_id'              => $exam->id,
            ]);
        }

        return redirect()->route('admin.exams.index')->with('success', 'Ujian dan soal berhasil disalin.');
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //get exam
        $exam = Exam::with('lesson', 'classroom')->findOrFail($id);

        //get relation questions with pagination
        $exam->setRelation('questions', $exam->questions()->paginate(5));

        //render with inertia
        return inertia('Admin/Exams/Show', [
            'exam' => $exam,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //get exam
        $exam = Exam::findOrFail($id);

        //get lessons
        $lessons = Lesson::all();

        //get classrooms
        $classrooms = Classroom::all();
        $examQuestions = ExamQuestion::with(['question', 'lesson'])->get();

        // Group berdasarkan grouping_id, lalu ambil first() dari tiap group
        $examQuestionsUnique = $examQuestions->groupBy('grouping_id')->map(function ($group) {
            return $group->first();
        })->values();
        //render with inertia
        return inertia('Admin/Exams/Edit', [
            'exam' => $exam,
            'lessons' => $lessons,
            'classrooms' => $classrooms,
            'examQuestions' => $examQuestionsUnique,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Exam $exam)
    {
        //validate request
        $request->validate([
            'title'                => 'required',
            'lesson_id'            => 'required|integer',
            'classroom_id'         => 'required|integer',
            'duration'             => 'required|integer',
            'description'          => 'required',
            'random_question'      => 'required',
            'random_answer'        => 'required',
            'show_answer'          => 'required',
            'selected_question_id' => 'nullable', // tambahkan validasi ini
        ]);

        // update exam
        $exam->update([
            'title'             => $request->title,
            'lesson_id'         => $request->lesson_id,
            'classroom_id'      => $request->classroom_id,
            'duration'          => $request->duration,
            'description'       => $request->description,
            'random_question'   => $request->random_question,
            'random_answer'     => $request->random_answer,
            'show_answer'       => $request->show_answer,
        ]);

        // Jika ada selected_question_id (grouping_id), duplikasikan soalnya
        if ($request->selected_question_id) {

            // Hapus soal lama terkait ujian ini jika kamu ingin mengganti semuanya
            $exam->questions()->delete();

            // Ambil question_id dari exam_question berdasarkan grouping_id
            $questionIds = DB::table('exam_question')
                ->where('grouping_id', $request->selected_question_id)
                ->pluck('question_id');

            // Ambil soal dari tabel questions berdasarkan id tersebut
            $questions = Question::whereIn('id', $questionIds)->get();

            foreach ($questions as $q) {
                $newQuestion = $q->replicate();
                $newQuestion->exam_id = $exam->id;
                $newQuestion->save();

                Log::info('Question duplicated (update)', [
                    'original_question_id' => $q->id,
                    'new_question_id'      => $newQuestion->id,
                    'exam_id'              => $exam->id,
                ]);
            }
        }

        //redirect
        return redirect()->route('admin.exams.index')->with('success', 'Ujian berhasil diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //get exam
        $exam = Exam::findOrFail($id);

        //delete exam
        $exam->delete();

        //redirect
        return redirect()->route('admin.exams.index');
    }

    /**
     * createQuestion
     *
     * @param  mixed $exam
     * @return void
     */
    public function createQuestion(Exam $exam)
    {
        //render with inertia
        return inertia('Admin/Questions/Create', [
            'exam' => $exam,
        ]);
    }

    /**
     * storeQuestion
     *
     * @param  mixed $request
     * @param  mixed $exam
     * @return void
     */
    public function storeQuestion(Request $request, Exam $exam)
    {
        // Validasi awal untuk tipe dan jawaban
        $request->validate([
            'question_type' => 'required|in:text,image',
            'answer'        => 'required|in:1,2,3,4,5',
        ]);

        // Siapkan data yang akan disimpan
        $data = [
            'exam_id' => $exam->id,
            'answer'  => $request->answer,
        ];

        // Proses soal
        if ($request->question_type === 'text') {
            $request->validate(['question' => 'required|string']);
            $data['question'] = $request->question;
            $data['question_type'] = 'text';
        } else {
            $request->validate(['question_image' => 'required|image|mimes:jpg,jpeg,png|max:2048']);
            $questionImagePath = $request->file('question_image')->store('questions', 'public');
            $data['question'] = $questionImagePath;
            $data['question_type'] = 'image';
        }

        // Loop untuk opsi A–E (option_1 sampai option_5)
        for ($i = 1; $i <= 5; $i++) {
            $typeField = "option_{$i}_type";
            $textField = "option_{$i}";
            $imageField = "option_{$i}_image";

            $request->validate([
                $typeField => 'required|in:text,image',
            ]);

            if ($request->$typeField === 'text') {
                $request->validate([
                    $textField => 'required|string',
                ]);
                $data["option_{$i}"] = $request->$textField;
                $data["option_{$i}_type"] = 'text';
            } else {
                $request->validate([
                    $imageField => 'required|image|mimes:jpg,jpeg,png|max:2048',
                ]);
                $imagePath = $request->file($imageField)->store("options", 'public');
                $data["option_{$i}"] = $imagePath;
                $data["option_{$i}_type"] = 'image';
            }
        }

        // Simpan soal
        Question::create($data);

        // Redirect kembali ke halaman soal
        return redirect()->route('admin.exams.show', $exam->id);
    }


    /**
     * editQuestion
     *
     * @param  mixed $exam
     * @param  mixed $question
     * @return void
     */
    public function editQuestion(Exam $exam, Question $question)
    {
        //render with inertia
        return inertia('Admin/Questions/Edit', [
            'exam' => $exam,
            'question' => $question,
        ]);
    }

    /**
     * updateQuestion
     *
     * @param  mixed $request
     * @param  mixed $exam
     * @param  mixed $question
     * @return void
     */
    public function updateQuestion(Request $request, Exam $exam, Question $question)
    {
        $request->validate([
            'question'              => 'nullable|string',
            'option_1'              => 'nullable|string',
            'option_2'              => 'nullable|string',
            'option_3'              => 'nullable|string',
            'option_4'              => 'nullable|string',
            'option_5'              => 'nullable|string',
            'answer'                => 'required|in:1,2,3,4,5',
            'question_image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'option_1_image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'option_2_image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'option_3_image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'option_4_image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'option_5_image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'question'  => $request->question,
            'option_1'  => $request->option_1,
            'option_2'  => $request->option_2,
            'option_3'  => $request->option_3,
            'option_4'  => $request->option_4,
            'option_5'  => $request->option_5,
            'answer'    => $request->answer,
        ];

        // Proses upload gambar
        $imageFields = [
            'question_image'   => 'question',
            'option_1_image'   => 'option_1',
            'option_2_image'   => 'option_2',
            'option_3_image'   => 'option_3',
            'option_4_image'   => 'option_4',
            'option_5_image'   => 'option_5',
        ];

        foreach ($imageFields as $field => $dbField) {
            if ($request->hasFile($field)) {
                // Hapus gambar lama jika ada
                if ($question->$dbField && Storage::disk('public')->exists($question->$dbField)) {
                    Storage::disk('public')->delete($question->$dbField);
                }

                // Simpan file baru
                $path = $request->file($field)->store('questions', 'public');
                $data[$dbField] = $path;
            }
        }

        $question->update($data);

        return redirect()->route('admin.exams.show', $exam->id)->with('success', 'Soal berhasil diperbarui.');
    }



    /**
     * destroyQuestion
     *
     * @param  mixed $exam
     * @param  mixed $question
     * @return void
     */
    public function destroyQuestion(Exam $exam, Question $question)
    {
        //delete question
        $question->delete();

        //redirect
        return redirect()->route('admin.exams.show', $exam->id);
    }

    /**
     * import
     *
     * @return void
     */
    public function import(Exam $exam)
    {
        return inertia('Admin/Questions/Import', [
            'exam' => $exam
        ]);
    }

    /**
     * storeImport
     *
     * @param  mixed $request
     * @return void
     */
    public function storeImport(Request $request, Exam $exam)
    {
        // Validasi file, bisa berupa CSV, Excel, atau Word
        $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx,docx'
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();
        Log::info('File yang diterima: ' . $file->getClientOriginalName());

        // Jika file adalah Excel
        if (in_array($extension, ['xls', 'xlsx', 'csv'])) {
            try {
                Log::info('Memulai import dari file Excel...');
                Excel::import(new QuestionsImport(), $file);
                Log::info('Import soal dari Excel berhasil.');
            } catch (\Exception $e) {
                Log::error('Error saat mengimpor file Excel: ' . $e->getMessage());
                return redirect()->route('admin.exams.show', $exam->id)
                    ->with('error', 'Terjadi kesalahan saat mengimpor file Excel.');
            }
        }
        // Jika file adalah Word
        elseif ($extension === 'docx') {
            try {
                Log::info('Memulai proses file Word...');
                $phpWord = IOFactory::load($file);
                $questions = [];

                foreach ($phpWord->getSections() as $section) {
                    foreach ($section->getElements() as $element) {
                        if ($element instanceof \PhpOffice\PhpWord\Element\Table) {
                            foreach ($element->getRows() as $index => $row) {
                                // Skip header
                                if ($index === 0) {
                                    continue;
                                }

                                $cells = $row->getCells();

                                if (count($cells) >= 7) {
                                    $question = $this->extractTextFromCell($cells[0]);
                                    $option1  = $this->extractTextFromCell($cells[1]);
                                    $option2  = $this->extractTextFromCell($cells[2]);
                                    $option3  = $this->extractTextFromCell($cells[3]);
                                    $option4  = $this->extractTextFromCell($cells[4]);
                                    $option5  = $this->extractTextFromCell($cells[5]);
                                    $answerRaw = strtoupper(trim($this->extractTextFromCell($cells[6])));

                                    // Mapping huruf ke indeks
                                    $answerMap = ['A' => 1, 'B' => 2, 'C' => 3, 'D' => 4, 'E' => 5];
                                    $answerIndex = $answerMap[$answerRaw] ?? null;

                                    if ($question && $answerIndex !== null) {
                                        $questions[] = [
                                            'exam_id'    => $exam->id,
                                            'question'   => $question,
                                            'option_1'   => $option1,
                                            'option_2'   => $option2,
                                            'option_3'   => $option3,
                                            'option_4'   => $option4,
                                            'option_5'   => $option5,
                                            'answer'     => $answerIndex,
                                            'created_at' => now(),
                                            'updated_at' => now(),
                                        ];
                                    }
                                } else {
                                    Log::warning('Baris dilewati karena jumlah kolom kurang dari 7.');
                                }
                            }
                        }
                    }
                }

                if (!empty($questions)) {
                    Question::insert($questions);
                    Log::info('Soal berhasil disimpan ke database.');
                } else {
                    Log::warning('Tidak ada soal yang ditemukan dalam file Word.');
                }
            } catch (\Exception $e) {
                Log::error('Error saat mengimpor file Word: ' . $e->getMessage());
                return redirect()->route('admin.exams.show', $exam->id)
                    ->with('error', 'Terjadi kesalahan saat mengimpor file Word.');
            }
        }


        return redirect()->route('admin.exams.show', $exam->id)
            ->with('success', 'Soal berhasil diimpor.');
    }

    /**
     * Helper untuk mengambil teks dari cell Word.
     */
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
    public function massDelete(Request $request)
    {
        Exam::whereIn('id', $request->ids)->delete();
        return redirect()->back()->with('success', 'Ujian terpilih telah dihapus.');
    }
    public function export(Exam $exam, Request $request)
    {
        try {
            // Proses export
            $filename = 'soal-ujian-' . Str::slug($exam->title) . '.xlsx';
            $export = new QuestionsExport($exam);

            // Logging sebelum export (opsional)
            Log::info('Proses export dimulai', [
                'exam_id' => $exam->id,
                'user_id' => auth()->id(),
            ]);

            // Return file download
            $response = Excel::download($export, $filename);

            // Log berhasil
            Log::info('Export berhasil', [
                'exam_id' => $exam->id,
                'exam_title' => $exam->title,
                'file' => $filename,
                'user_id' => auth()->id(),
                'exported_at' => now()->toDateTimeString(),
            ]);

            return $response;
        } catch (\Exception $e) {
            // Log error
            Log::error('Export gagal', [
                'exam_id' => $exam->id,
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Bisa redirect atau response error
            return back()->with('error', 'Gagal mengekspor soal ujian. Silakan coba lagi.');
        }
    }
}
