<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\{
    RefServerSimpeg
};
use DB;

class RefServerSimpegImport implements ToModel, WithStartRow ,WithChunkReading , ShouldQueue
{
  

    /**
     * 
     * @param int $jenis_tempat_ibadah_id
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
        $data = [
            'nip' => $row[0] ?? '-',
            'server' => $row[1] ?? '-'
        ];
        
        $data = RefServerSimpeg::create($data);
    }

}
