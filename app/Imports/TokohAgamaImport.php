<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use App\Models\{
    JenisTokohAgama,
    TokohAgama,
    Provinsi,
    Kabupaten
};
use DB;

class TokohAgamaImport implements ToModel, WithStartRow
{
    private $jenis_tokoh_agama_id;

    /**
     * 
     * @param int $jenis_tokoh_agama_id
     * @return mixed
     */
    public function __construct(int $jenis_tokoh_agama_id) 
    {
        $this->jenis_tokoh_agama_id = $jenis_tokoh_agama_id;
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
        $jenis_tokoh_agama = JenisTokohAgama::find($this->jenis_tokoh_agama_id);
        $provinsi = Provinsi::where('nama_provinsi', 'like', '%' . $row[6] . '%')->first();
        $kabupaten = Kabupaten::where('nama_kabupaten', 'like', '%' . $row[7] . '%')->first() ?? null;

        DB::beginTransaction();
        try {

            $data = [
                'jenis_tokoh_agama_id' => $jenis_tokoh_agama->id,
                'agama_id' => $jenis_tokoh_agama->agama_id,
                'nama' => $row[1],
                'nik' => $row[2],
                'jenis_kelamin' => $row[3],
                'tanggal_lahir' => $row[4],
                'alamat' => $row[5],
                'provinsi_id' => $provinsi->id,
                'kabupaten_id' => $kabupaten->id,
                'status_publish' => 1,
                'image' => $row[8]
            ];
            
            $data = TokohAgama::create($data);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }
}
