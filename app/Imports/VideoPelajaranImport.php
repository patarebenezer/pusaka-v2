<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use App\Models\{
    VideoPelajaran,
    Agama,
};
use DB;

class VideoPelajaranImport implements ToModel, WithStartRow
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

        DB::beginTransaction();
        try {

            $data = [
                'agama_id' => $agama->id,
                'judul' => $row[1],
                'video_url' => $row[2],
                'jenjang' => $row[3],
                'status_publish' => 1,
            ];
            
            $data = VideoPelajaran::create($data);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }
}
