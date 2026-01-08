<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use App\Models\{
    PenyuluhKhonghucu,
    Provinsi,
    Kabupaten
};
use DB;

class PenyuluhKhonghucuImport implements ToModel, WithStartRow
{
    

    /**
     * @return mixed
     */
    public function __construct() {}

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
        $provinsi = Provinsi::where('nama_provinsi', 'like', '%' . trim($row[1]) . '%')->first();
        $kabupaten = Kabupaten::where('nama_kabupaten', 'like', '%' . trim($row[2]) . '%')->first();

        DB::beginTransaction();
        try {

            $data = [
                'provinsi_id' => $provinsi->id ?? null,
                'kabupaten_id' => $kabupaten->id ?? null,
                'nama' => $row[3],
                'status_kepegawaian' => $row[4]
            ];
            
            $data = PenyuluhKhonghucu::create($data);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }
}
