<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use App\Models\{
    AsramaHaji,
    Provinsi,
    Kabupaten
};
use DB;

class AsramaHajiImport implements ToModel, WithStartRow
{
   
    /**
     * 
     *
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


             $endpoint = $this->endpoint($row[4]);

             $get_json = file_get_contents($endpoint);
    
             $toArray = json_decode($get_json, TRUE);

             if($toArray['status'] != 'ZERO_RESULTS'){
            
                $get_result = $toArray['results'][0]['geometry']['location'];
                $lat = $get_result['lat'];
                $lng = $get_result['lng'];

                $data = [
                    'provinsi_id' => $provinsi->id,
                    'kabupaten_id' => $kabupaten->id,
                    'nama_asrama' => $row[1],
                    'alamat' => $row[4],
                    'kode_pos' => $row[5],
                    'telepon' => $row[6],
                    'fax' => $row[7],
                    'email' => $row[8],
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'status_publish' => 1,
                ];
                
                $data = AsramaHaji::create($data);

            }else{

                $data = [
                    'provinsi_id' => $provinsi->id ?? null,
                    'kabupaten_id' => $kabupaten->id ?? null,
                    'nama_asrama' => $row[1],
                    'alamat' => $row[4],
                    'kode_pos' => $row[5],
                    'telepon' => $row[6],
                    'fax' => $row[7],
                    'email' => $row[8],
                    'latitude' => 0,
                    'longitude' => 0,
                    'status_publish' => 1,
                ];
                
                $data = AsramaHaji::create($data);
            }

            DB::commit();
        } catch (Exception $e) {
            return $e;
            DB::rollBack();
        }
    }


    /**
    * Function to set template end point api geocode maps with key maps 
    * @param string $alamat
    *
    * @return string
    */
    public function endpoint($alamat){
        return "https://maps.googleapis.com/maps/api/geocode/json?address=".urlencode($alamat)."&key=AIzaSyCa3H1Hv3Ak3gPITaYp5YLwh-ToSABAUCY";
    }

}
