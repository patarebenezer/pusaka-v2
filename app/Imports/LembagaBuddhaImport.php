<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use App\Models\{
    LembagaBuddha,
    Provinsi,
    Kabupaten
};
use DB;

class LembagaBuddhaImport implements ToModel, WithStartRow
{
    private $jenisLembaga;

    /**
     * 
     * @param string $jenisLembaga
     * @return mixed
     */
    public function __construct(string $jenisLembaga) 
    {
        $this->jenisLembaga = $jenisLembaga;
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
        $provinsi = Provinsi::where('nama_provinsi', 'like', '%' . $row[1] . '%')->first();
        $kabupaten = Kabupaten::where('nama_kabupaten', 'like', '%' . $row[2] . '%')->first();

        DB::beginTransaction();
        try {

            $data = [
                'provinsi_id' => $provinsi->id ?? null,
                'kabupaten_id' => $kabupaten->id ?? null,
                'no_registrasi' => $row[3],
                'nama_lembaga' => $row[4],
                'ketua' => $row[5],
                'tahun_berdiri' => $row[6],
                'alamat' => $row[7],
                'tgl_penerbitan' => $row[8],
                'bulan' => $row[9],
                'tahun' => $row[10],
                'status' => $row[11],
                'status_badan_hukum' => $row[12],
                'jenis_lembaga' => $this->jenisLembaga,
            ];
            
            $data = LembagaBuddha::create($data);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }
}
