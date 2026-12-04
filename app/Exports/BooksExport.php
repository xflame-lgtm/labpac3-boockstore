<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BooksExport implements FromCollection, WithHeadings, WithMapping
{
    protected Collection $books;

    public function __construct(Collection $books)
    {
        $this->books = $books;
    }

    // Export the exact books matching the selected report filters
    public function collection(): Collection
    {
        return $this->books;
    }

    // Set the spreadsheet column headings
    public function headings(): array
    {
        return [
            'Book Title',
            'Author',
            'Category',
            'Unit Price (PHP)',
            'Availability Status',
        ];
    }

    // Format each exported book row
    public function map($book): array
    {
        return [
            $book->title,
            $book->author,
            $book->category,
            (float) $book->unit_price,
            $book->availability_status,
        ];
    }
}
