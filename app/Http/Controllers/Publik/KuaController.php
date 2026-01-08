<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Repositories\KuaRepository;
use App\Repositories\ProvinsiRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Stevebauman\Location\Facades\Location;

class KuaController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @var KUARepository $kua
     * @var ProvinsiRepository $provinsi
     * @return mixed
    */
    protected $kua;

    public function __construct(KuaRepository $kua,ProvinsiRepository $provinsi)
    {
        $this->kua = $kua;
        $this->provinsi = $provinsi;
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
    */
    public function index()
    {
        $title = "KUA";
        $checkIP = Http::get("http://www.geoplugin.net/json.gp");
        $currentUserInfo = Location::get($checkIP['geoplugin_request']);
        $prov = $this->provinsi->getToSelect();

        return view('mobile.page.keagamaan.islam.kua',compact('title','currentUserInfo','prov'));
    }
    

    /**
     * Return a responses data for pagination scroll
     *
     *  @param  Request $request
     * @return \Illuminate\Http\Response
    */
    public function data_kua(Request $request)
	{

        $kua = $this->kua->publicAll($request);

        $html = '';

        if(count($kua)==0){
            return $html;
        }

        $html.='<div class="cart-items-wrapper"><ul class="cart-item-list">';

        foreach ($kua as $k) {
            $html.=' <li class="single-cart-item" onclick="location.href='.route('public.agama.islam.kua.detail_kua', ['id' => $k->id]).'">
                    <div class="image">
                        <img width="90" height="90" src="'.asset('mobile').'/assets/images/img_asrama_haji.svg" alt="image">
                    </div>
                    <div class="content">
                        <a href="'.route('public.agama.islam.kua.detail_kua', ['id' => $k->id]).'" class="title">'.$k->nama_kua.'</a>
                        <div class="details">
                            <div class="left">
                                <span class="brand">'.$k->alamat. ' , '. $k->nama_kabupaten. ' , '. $k->nama_provinsi.'</span>
                            </div>
                        </div>
                    </div>
                </li>';
        }

        $html.='</ul></div>';
        return $html;
	}

    
    /**
     * Display a listing of the resource.
     * 
     * @param $id required
     * @return \Illuminate\Http\Response
    */
    public function detail_kua($id)
    {
        $title = "Detail KUA";
        $kua = $this->kua->getById($id);
        return view('mobile.page.keagamaan.islam.detail_kua',compact('title','kua'));
    }
}
