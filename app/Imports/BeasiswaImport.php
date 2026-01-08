<?php

namespace App\Imports;

use App\Models\Beasiswa;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Row;

class BeasiswaImport implements OnEachRow, WithStartRow, WithValidation
{
    private $agamaId;

    /**
     * 
     * @param int $direktorat_id
     * @return mixed
     */
    public function __construct(int $agamaId)
    {
        $this->agamaId = $agamaId;
    }


    /**
     * @return int
     */
    public function startRow(): int
    {
        return 4;
    }

    public function rules(): array
    {
        return [
            '0' => ['required', 'string'],
            '1' => ['required', 'digits:4'],
            '2' => ['required', 'string'],
            '3' => ['required', 'string'],
            '4' => ['nullable', 'string'],
            '5' => ['nullable', 'numeric'],
            '6' => ['required', 'date_format:Y-m-d'],
            '7' => ['required', 'date_format:Y-m-d'],
            '8' => ['nullable', 'string'],
            '9' => ['nullable', 'url'],
            '10' => ['nullable', 'url'],
        ];
    }


    /**
     * @return array
     */
    public function customValidationAttributes()
    {
        return [
            '0' => 'Penyelenggara',
            '1' => 'Tahun',
            '2' => 'Nama Beasiswa',
            '3' => 'Jenis Beasiswa',
            '4' => 'Target Penerima',
            '5' => 'Kuota Penerima',
            '6' => 'Tanggal Pembukaan',
            '7' => 'Tanggal Penutupan',
            '8' => 'Deskripsi',
            '9' => 'URL File Petunjuk Teknis',
            '10' => 'URL Pendaftaran',
        ];
    }

    
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function onRow(Row $row)
    {
        DB::beginTransaction();

        try {

            Beasiswa::create([
                'penyelenggara' => $row[0],
                'agama_id' => $this->agamaId,
                'tahun' => $row[1],
                'nama_beasiswa' => $row[2],
                'jenis_beasiswa' => $row[3],
                'target_penerima_beasiswa' => $row[4] ?? null,
                'tanggal_pembukaan' => $row[5],
                'tanggal_penutupan' => $row[6],
                'kuota_penerima' => $row[7] ?? null,
                'deskripsi' => $row[8] ?? null,
                'file_url' => $row[9] ?? null,
                'registration_url' => $row[10] ?? null,
                'status_publish' => 1,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            DB::rollBack();
        }
    }

}
