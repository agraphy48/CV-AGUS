<?php

namespace App\Http\Controllers;

use App\Services\SisterTemplateService;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SisterTemplateController extends Controller
{
    public function download(string $category, SisterTemplateService $templates): StreamedResponse
    {
        abort_unless(in_array($category, $templates->categories(), true), 404);

        $spreadsheet = $templates->build($category);
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(
            fn () => $writer->save('php://output'),
            "template-sister-{$category}.xlsx",
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }
}
