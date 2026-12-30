<?php

namespace App\Exports;

use App\Models\NamaModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DataExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        // Pilih kolom spesifik yang ingin di-export
        return NamaModel::select('kode', 'jenis', 'nama', 'supplier', 'laba', 'harga_beli')->get();
    }

    public function headings(): array
    {
        // Nama header pada baris pertama di Excel
        return [
            'No',
            'Kode',
            'Jenis',
            'Nama',
            'Supplier',
            'Laba',
            'Harga Beli',
        ];
    }
}