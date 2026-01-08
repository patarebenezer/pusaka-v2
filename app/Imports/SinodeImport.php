<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use App\Models\{
    JenisTempatIbadah,
    TempatIbadah,
    Provinsi,
    Kabupaten,
    Sinode
};
use DB;

class SinodeImport implements ToModel, WithStartRow
{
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
        $provinsi = Provinsi::where('nama_provinsi', 'like', '%' . $row[2] . '%')->first();
        $kabupaten = Kabupaten::where('nama_kabupaten', 'like', '%' . $row[3] . '%')->first();

        DB::beginTransaction();
        try {

            $data = [
                'nama_sinode' => $row[1],
                'provinsi_id' => $provinsi->id  ?? null,
                'kabupaten_id' => $kabupaten->id  ?? null,
                'alamat' => $row[4],
                'jumlah_anggota_klasis' => $row[5],
                'no_pendaftaran' => $row[6],
                'masa_berlaku' => $row[7],
                'akta_notaris' => $row[8],
                'ketua' => $row[9],
                'sekretaris' => $row[10],
                'bendahara' => $row[11],
            ];
            $data = Sinode::create($data);

            DB::commit();
        } catch (\Exception $e) {
            dd($e);
            DB::rollBack();
        }
    }
}
