<?php

namespace App\Exports;

use App\Invoice;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CetakLaporanExport implements FromArray , WithHeadings
{
    protected $laporan;

    public function __construct(array $laporan)
    {
        $this->laporan = $laporan;
    }

    public function array(): array
    {
        return $this->laporan;
    }

    public function headings(): array
    {
        return [
            ['Laporan Kerja'],
            [
                'ID',
                'NIP',
                'Tanggal',
                'Kegiatan',
                'Satuan',
                'Jumlah',
                'Deskripsi Laporan',
                '',
                'Tanggal Buat',
                'Tanggal Ubah'
            ]
        ];
    }
}

?>