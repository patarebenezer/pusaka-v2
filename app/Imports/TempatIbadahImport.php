<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\{
    JenisTempatIbadah,
    TempatIbadah,
    Provinsi,
    Kabupaten
};
use DB;

class TempatIbadahImport implements ToModel, WithStartRow ,WithChunkReading , ShouldQueue
{
    private $jenis_tempat_ibadah_id;

    /**
     * 
     * @param int $jenis_tempat_ibadah_id
     * @return mixed
     */
    public function __construct(int $jenis_tempat_ibadah_id) 
    {
        $this->jenis_tempat_ibadah_id = $jenis_tempat_ibadah_id;
    }

    /**
     * @return int
     */
    public function startRow(): int
    {
        return 2;
    }

    /**
     * @return int
     */
    public function chunkSize(): int
    {
        return 1000;
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $jenis_tempat_ibadah = JenisTempatIbadah::find($this->jenis_tempat_ibadah_id);
        $provinsi = Provinsi::where('nama_provinsi', 'like', '%' . trim($row[2]) . '%')->first() ?? null;
        $kabupaten = Kabupaten::where('nama_kabupaten', 'like', '%' . trim($row[3]) . '%')->first() ?? null;
        
        $data = [
            'jenis_tempat_ibadah_id' => $jenis_tempat_ibadah->id,
            'agama_id' => $jenis_tempat_ibadah->agama_id,
            'nama_tempat_ibadah' => $row[1] ?? '-',
            'provinsi_id' => $provinsi->id ?? null,
            'kabupaten_id' => $kabupaten->id ?? null,
            'nama_provinsi' => $row[2] ?? null,
            'nama_kabupaten' =>  $row[3] ?? null,
            'alamat' => $row[4] ?? null,    
            'kode_pos' => $row[5] ?? null,
            'telepon' => $row[6] ?? null,
            'fax' => $row[7] ?? null,
            'email' => $row[8] ?? null,
            'latitude' => $row[9] ?? null,
            'longitude' => $row[10] ?? null,
            'status_publish' => 1,
            'keuskupan' => $row[11] ?? null,
            'paroki' => $row[12] ?? null
        ];
        
        $data = TempatIbadah::create($data);
    }


      /**
    * @param string $alamat
    *
    * @return string
    */
    public function endpoint($alamat){
        return "https://maps.googleapis.com/maps/api/geocode/json?address=".urlencode($alamat)."&key=AIzaSyDJVJyY0mths9inBpJ4ZAueiNkWvXHaAMk";
    }

}
