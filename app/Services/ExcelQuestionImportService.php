<?php

namespace App\Services;

use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ExcelQuestionImportService
{
    private const REQUIRED_COLUMNS = [
        'Question', 'Option A', 'Option B', 'Option C', 'Option D', 'Correct Answer',
    ];

    public function import(int $examId, UploadedFile $file): void
    {
        $spreadsheet = IOFactory::load($file->getPathname());
        $rows = $spreadsheet->getActiveSheet()->toArray();

        if (empty($rows)) {
            throw ValidationException::withMessages(['xlsx_file' => 'Excel file is empty.']);
        }

        $header = array_map('trim', $rows[0]);
        foreach (self::REQUIRED_COLUMNS as $column) {
            if (!in_array($column, $header, true)) {
                throw ValidationException::withMessages(['xlsx_file' => "Missing required column: {$column}"]);
            }
        }

        $index = array_flip($header);
        DB::transaction(function () use ($rows, $index, $examId): void {
            for ($i = 1; $i < count($rows); $i++) {
                $row = $rows[$i];
                $questionText = trim((string) ($row[$index['Question']] ?? ''));
                $options = [
                    'A' => trim((string) ($row[$index['Option A']] ?? '')),
                    'B' => trim((string) ($row[$index['Option B']] ?? '')),
                    'C' => trim((string) ($row[$index['Option C']] ?? '')),
                    'D' => trim((string) ($row[$index['Option D']] ?? '')),
                ];
                $correct = trim((string) ($row[$index['Correct Answer']] ?? ''));

                if ($questionText === '' || in_array('', $options, true) || $correct === '') {
                    throw ValidationException::withMessages(['xlsx_file' => 'No empty values allowed in required columns.']);
                }

                if (!in_array($correct, $options, true)) {
                    throw ValidationException::withMessages([
                        'xlsx_file' => "Correct answer mismatch at row " . ($i + 1),
                    ]);
                }

                $question = Question::create([
                    'exam_id' => $examId,
                    'type' => 'mcq',
                    'question_text' => $questionText,
                    'correct_answer' => $correct,
                    'marks' => 1,
                ]);

                foreach ($options as $label => $value) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'label' => $label,
                        'value' => $value,
                    ]);
                }
            }
        });
    }
}
