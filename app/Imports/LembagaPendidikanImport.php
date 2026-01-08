<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use App\Models\{
    Agama,
    LembagaPendidikan,
    Provinsi,
    Kabupaten
};
use DB;

class LembagaPendidikanImport implements ToModel, WithStartRow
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
        $provinsi = Provinsi::where('nama_provinsi', 'like', '%' . trim($row[3]) . '%')->orWhere('id', $row[3])->first();
        $kabupaten = Kabupaten::where('nama_kabupaten', 'like', '%' . trim($row[4]) . '%')->orWhere('id', $row[4])->first();

        DB::beginTransaction();
        try {

            $data = [
                'agama_id' => $agama->id,
                'nama_lembaga' => $row[1],
                'jenjang_pendidikan' => $row[2],
                'provinsi_id' => $provinsi->id ?? null,
                'kabupaten_id' => $kabupaten->id ?? null,
                'npsn' => $row[5],
                'alamat' => $row[6],
                'status_publish' => 1,
                'latitude' => $row[7] ?? null,
                'longitude' => $row[8] ?? null,
                'telpon' => $row[9] ?? null,
                'pimpinan' => $row[10] ?? null,
                'email' => $row[11] ?? null,
                'tanggal_sk' => $row[12] ?? null
            ];
            
            $data = LembagaPendidikan::create($data);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }
}
