<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Exports\BooksExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    // Validate the report filters
    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'category' => 'nullable|in:Fiction,Nonfiction,Academic,Children\'s Books',
            'availability_status' => 'nullable|in:Available,Unavailable',
        ]);
    }

    // Retrieve books using the selected filters
    private function filteredBooks(array $filters)
    {
        return Book::query()
            ->when(
                $filters['category'] ?? null,
                fn($query, $category) => $query->where('category', $category)
            )
            ->when(
                $filters['availability_status'] ?? null,
                fn($query, $status) => $query->where('availability_status', $status)
            )
            ->orderBy('title')
            ->get();
    }

    // Display inventory report
    public function index(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $books = $this->filteredBooks($filters);

        return view('reports.index', compact('books'));
    }

    // Export matching records to PDF
    public function exportPdf(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $books = $this->filteredBooks($filters);

        $pdf = Pdf::loadView('reports.pdf', compact('books'));

        return $pdf->download('book-inventory-report.pdf');
    }

    // Export matching records to Excel
    public function exportExcel(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $books = $this->filteredBooks($filters);

        return Excel::download(
            new BooksExport($books),
            'book-inventory-report.xlsx'
        );
    }
}
