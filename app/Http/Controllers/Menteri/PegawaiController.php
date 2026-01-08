<?php

namespace App\Http\Controllers\Menteri;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{
    ListPegawai
};
use DB;
use DataTables;
use App\Repositories\{
    ListPegawaiRepository,
};
use App\Jobs\GetLatLongListPegawaiJob;
use App\Jobs\GetLatLongMasjid;
use App\Jobs\GetProvKabIdMasjid;

class PegawaiController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param ListPegawaiRepository $listPegawai
     * @return mixed
     */
    public function __construct(
        ListPegawaiRepository $listPegawai
    )
    {
        $this->listPegawai  = $listPegawai;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('menteri.pegawai.index');
    }

    /**
     * Return a responses data for datatable
     * 
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function data(Request $request)
    {
        $data = $this->listPegawai->paginate($request);

        $start = $request->get("start"); 

        $search_arr = $request->get('search'); 

        $searchValue = $search_arr['value']; 

        $totalRecords = ListPegawai::select('count(*) as allcount')
        ->count(); 

        $totalRecordswithFilter = ListPegawai::select('count(*) as allcount')
        ->where('nama_lengkap', 'like', '%' .$searchValue . '%')
        ->count();

        $data_arr = array(); 

        $sno = $start+1; 

        foreach($data as $record){ 
 
            if ($record->status_publish) {
                $button = '<span class="badge badge-success mr-1 mb-1 mt-1">Published</span>';
            } else {
                $button = '<span class="badge badge-danger mr-1 mb-1 mt-1">Unpublished</span>';
            }
                
            $data_arr[] = array( 
                "DT_RowIndex" => $sno++, 
                "nip_baru" => $record->nip_baru, 
                "nama_lengkap" => $record->nama_lengkap, 
                "jabatan" => $record->tampil_jabatan, 
                "satuan_kerja" => $record->satuan_kerja, 
                "email" => $record->email ?? "-", 
                "telepon" => $record->telepon ?? "-",
                "nama_provinsi" => $record->provinsi->nama_provinsi ?? "-",
                "nama_kabupaten" =>  $record->kabupaten->nama_kabupaten ?? "-",
                "alamat_1" => $record->alamat_1
            ); 

        } 

        $response = array( 

            "draw" => intval($request->draw), 

            "iTotalRecords" => $totalRecords, 

            "iTotalDisplayRecords" => $totalRecordswithFilter, 

            "aaData" => $data_arr 

        );  

        return json_encode($response); 
    }

  
    
}
