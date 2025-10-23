<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class ProductImportErrorsExport implements FromCollection, WithHeadings
{
    protected array $errors;

    public function __construct(array $errors)
    {
        $this->errors = $errors;
    }

    /**
    * @return Collection
    */
    public function collection()
    {
        $rows = [];
        foreach ($this->errors as $error) {
            $rows[] = [
                json_encode($error['row']), // Store the raw row data as JSON string
                implode(', ', $error['errors']) // Concatenate error messages
            ];
        }
        return new Collection($rows);
    }

    public function headings(): array
    {
        return [
            'Row Data (JSON)',
            'Validation Errors',
        ];
    }
}