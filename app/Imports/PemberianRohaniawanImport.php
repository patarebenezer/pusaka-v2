<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use App\Models\{
    PemberianRohaniawan,
    Agama
};
use DB;

class PemberianRohaniawanImport implements ToModel, WithStartRow
{
    private $agama_id;

    /**
     * 
     * @param int $agama_id
     * @return mixed
     */
    public function __construct(int $agama_id) 
    {
        $this->agama_id = $agama_id;
    }

    /**
     * @return int
     */
    public function startRow(): int
    {
        return 2;
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $agama = Agama::find($this->agama_id);

        DB::beginTransaction();
        try {

            $data = [
                'agama_id' => $agama->id,
                'lembaga_sponsor' => $row[1],
                'nama_rohaniwan' => $row[2],
                'warga_negara' => $row[3],
                'passport' => $row[4],
                'no_kitas_visa' => $row[5],
                'perihal_surat' => $row[6],
                'no_tgl_surat' =>  $row[7],
                'jabatan' => $row[8],
                'keterangan' => $row[9],
            ];
            $data = PemberianRohaniawan::create($data);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }
}
