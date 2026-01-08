<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use App\Models\{
    JenisOrmas,
    Ormas,
    Provinsi,
    Kabupaten
};
use DB;

class OrmasImport implements ToModel, WithStartRow
{
    private $jenis_ormas_id;

    /**
     * 
     * @param int $jenis_ormas_id
     * @return mixed
     */
    public function __construct(int $jenis_ormas_id) 
    {
        $this->jenis_ormas_id = $jenis_ormas_id;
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
        $jenisOrmas = JenisOrmas::find($this->jenis_ormas_id);
        $provinsi = Provinsi::where('nama_provinsi', 'like', '%' . trim($row[2]) . '%')->first();
        $kabupaten = Kabupaten::where('nama_kabupaten', 'like', '%' . trim($row[3]) . '%')->first();

        DB::beginTransaction();
        try {

            $data = [
                'jenis_ormas_id' => $jenisOrmas->id,
                'agama_id' => $jenisOrmas->agama_id,
                'nama_ormas' => $row[1],
                'provinsi_id' => $provinsi->id ?? null,
                'kabupaten_id' => $kabupaten->id ?? null,
                'alamat' => $row[4],
                'kode_pos' => $row[5],
                'telepon' => $row[6],
                'fax' => $row[7],
                'email' => $row[8],
                'latitude' => $row[9],
                'longitude' => $row[10],
                'status_publish' => 1,
                'path_thumbnail' => $row[11] ?? null
            ];
            
            $data = Ormas::create($data);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }
}
