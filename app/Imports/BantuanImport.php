<?php

namespace App\Imports;

use App\Models\Bantuan;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Row;

class BantuanImport implements OnEachRow, WithStartRow, WithValidation
{
    private $agama_id;
    private $jenis;
    private $eselonPendis;
    private $type;

    /**
     * 
     * @param int $direktorat_id
     * @return mixed
     */
    public function __construct(int $agama_id, string $jenis, string $eselonPendis, string $type)
    {
        $this->agama_id = $agama_id;
        $this->jenis = $jenis;
        $this->eselonPendis = $eselonPendis;
        $this->type = $type;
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
            '2' => 'Nama Bantuan',
            '3' => 'Jenis Bantuan',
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

            Bantuan::create([
                'penyelenggara' => $row[0],
                'agama_id' => $this->agama_id,
                'tahun' => $row[1],
                'nama_bantuan' => $row[2],
                'jenis' => $row[3],
                'target_penerima_bantuan' => $row[4] ?? null,
                'tanggal_pembukaan' => $row[5],
                'tanggal_penutupan' => $row[6],
                'kuota_penerima' => $row[7] ?? null,
                'deskripsi' => $row[8] ?? null,
                'file_url' => $row[9] ?? null,
                'registration_url' => $row[10] ?? null,
                'status_publish' => 1,
                'type' => $this->type,
                'pendis' => $this->eselonPendis
            ]);

            DB::commit();
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            DB::rollBack();
        }
    }
}
