<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use App\Models\{
    KalenderAgama
};
use DB;

class KalenderAgamaImport implements ToModel, WithStartRow
{
    private $agama;

    /**
     * 
     * @param string $agama
     * @return mixed
     */
    public function __construct(int $agama) 
    {
        $this->agama = $agama;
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
        DB::beginTransaction();
        try {

            $data = [
                'agama_id' => $this->agama,
                'event' => $row[1],
                'keterangan' => $row[2],
                'tanggal' => date('Y-m-d', strtotime($row[3])), 
            ];
            
            $data = KalenderAgama::create($data);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }
}
