<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use App\Models\{
    LembagaHindu,
    Provinsi,
    Kabupaten
};
use DB;

class LembagaHinduImport implements ToModel, WithStartRow
{
    private $jenis;

    /**
     * 
     * @param string $jenis
     * @return mixed
     */
    public function __construct(string $jenis) 
    {
        $this->jenis = $jenis;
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
        $provinsi = Provinsi::where('nama_provinsi', 'like', '%' . $row[3] . '%')->first();
        $kabupaten = Kabupaten::where('nama_kabupaten', 'like', '%' . $row[4] . '%')->first();

        DB::beginTransaction();
        try {

            $data = [
                'nama_lembaga' => $row[1],
                'alamat' => $row[2],
                'provinsi_id' => ($provinsi!=null) ?  $provinsi->id : null,
                'kabupaten_id' =>($kabupaten!=null) ?  $kabupaten->id : null,
                'jenis' => $this->jenis               
            ];
            
            $data = LembagaHindu::create($data);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }
}
