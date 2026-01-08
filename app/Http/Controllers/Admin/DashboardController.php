<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\{
   Agama,
   TokohAgama,
   Doa,
   TempatIbadah,
   Masjid,
   Ormas,
   VideoKerohanian,
   MateriKeagamaan,
   AsramaHaji,
   Pihk,
   Plhut,
   PpiuTravel,
   Kua,
   VideoPelajaran,
   BukuPelajaran,
   Lembaga,
   Madrasah,
   LembagaPendidikan,
   LembagaPendidikanBuddha,
   KelolaMenu
};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use DB;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{

    public function __construct(){}

    /**
     * Get dashboard view / contents.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        
        $ormas = 0;
        $tempatIbadah = 0;
        $asramaHaji =  0;
        $pihk = 0;
        $plhut = 0;
        $ppiu = 0;
        $kua = 0;
        $pesantren = 0;
        $pdf = 0;
        $spm = 0;
        $mahadAly = 0;
        $lpq = 0;
        $mdt = 0;
        $kesetaraan = 0;
        $madrasah = 0;
        $sekolahMengahTeologi = 0;
        $perguruanTinggi = 0;
        $tamanSeminari = 0;
        $sekolahMenengahAgama = 0;
        $pasraman = 0;
        $sekolahMingguBuddha = 0;
        $navaDhammaseka = 0;
        $mulaDhammaseka = 0;
        $pusdiklat = 0;
        $dhammaseka = 0;
        $budhasiswa = 0;
        $mudaDhammasekha = 0;
        $sekolahMinggu = 0;


        switch ($request->agama) {
            case 'islam':

                $agamaId = Agama::where('nama_agama','islam')->first()->id;

                $tokohAgama =  TokohAgama::where('agama_id',$agamaId)->count();
                $pilihanDoa =  Doa::where('agama_id',$agamaId)->count();
                $materiKeagamaan =  MateriKeagamaan::where('agama_id',$agamaId)->count();
                $tempatIbadah =  Masjid::count();
                $ormas =  Doa::where('agama_id',$agamaId)->count();
                $videoRohani =  VideoKerohanian::where('agama_id',$agamaId)->count();

                $asramaHaji =  AsramaHaji::count();
                $pihk =  Pihk::count();
                $plhut =  Plhut::count();
                $ppiu =  PpiuTravel::count();
                $kua =  Kua::count();

                $videoPelajaran =  VideoPelajaran::where('agama_id',$agamaId)->count();
                $bukuPelajaran =  BukuPelajaran::where('agama_id',$agamaId)->count();

                $pesantren = Lembaga::join('m_provinsi', 'm_provinsi.id', '=', 'm_lembaga.provinsi_id')
                ->join('m_agama', 'm_agama.id', '=', 'm_lembaga.agama_id')
                ->join('m_jenis_lembaga', 'm_jenis_lembaga.id', '=', 'm_lembaga.jenis_lembaga_id')
                ->where('m_agama.nama_agama','islam')
                ->where('m_jenis_lembaga.jenis_lembaga','PP')
                ->count();
                $pdf = Lembaga::join('m_provinsi', 'm_provinsi.id', '=', 'm_lembaga.provinsi_id')
                ->join('m_agama', 'm_agama.id', '=', 'm_lembaga.agama_id')
                ->join('m_jenis_lembaga', 'm_jenis_lembaga.id', '=', 'm_lembaga.jenis_lembaga_id')
                ->where('m_agama.nama_agama','islam')
                ->where('m_jenis_lembaga.jenis_lembaga','PDF')
                ->count();
                $spm = Lembaga::join('m_provinsi', 'm_provinsi.id', '=', 'm_lembaga.provinsi_id')
                ->join('m_agama', 'm_agama.id', '=', 'm_lembaga.agama_id')
                ->join('m_jenis_lembaga', 'm_jenis_lembaga.id', '=', 'm_lembaga.jenis_lembaga_id')
                ->where('m_agama.nama_agama','islam')
                ->where('m_jenis_lembaga.jenis_lembaga','SPM')
                ->count();
                $mahadAly = Lembaga::join('m_provinsi', 'm_provinsi.id', '=', 'm_lembaga.provinsi_id')
                ->join('m_agama', 'm_agama.id', '=', 'm_lembaga.agama_id')
                ->join('m_jenis_lembaga', 'm_jenis_lembaga.id', '=', 'm_lembaga.jenis_lembaga_id')
                ->where('m_agama.nama_agama','islam')
                ->where('m_jenis_lembaga.jenis_lembaga',"Ma'had Aly")
                ->count();
                $lpq = Lembaga::join('m_provinsi', 'm_provinsi.id', '=', 'm_lembaga.provinsi_id')
                ->join('m_agama', 'm_agama.id', '=', 'm_lembaga.agama_id')
                ->join('m_jenis_lembaga', 'm_jenis_lembaga.id', '=', 'm_lembaga.jenis_lembaga_id')
                ->where('m_agama.nama_agama','islam')
                ->where('m_jenis_lembaga.jenis_lembaga',"LPQ")
                ->count();
                $mdt = Lembaga::join('m_provinsi', 'm_provinsi.id', '=', 'm_lembaga.provinsi_id')
                ->join('m_agama', 'm_agama.id', '=', 'm_lembaga.agama_id')
                ->join('m_jenis_lembaga', 'm_jenis_lembaga.id', '=', 'm_lembaga.jenis_lembaga_id')
                ->where('m_agama.nama_agama','islam')
                ->where('m_jenis_lembaga.jenis_lembaga',"MDT")
                ->count();
                $kesetaraan = Lembaga::join('m_provinsi', 'm_provinsi.id', '=', 'm_lembaga.provinsi_id')
                ->join('m_agama', 'm_agama.id', '=', 'm_lembaga.agama_id')
                ->join('m_jenis_lembaga', 'm_jenis_lembaga.id', '=', 'm_lembaga.jenis_lembaga_id')
                ->where('m_agama.nama_agama','islam')
                ->where('m_jenis_lembaga.jenis_lembaga',"PKPPS")
                ->count();
                $madrasah =  Madrasah::count();

                break;

            case 'kristen':
                  
                $agamaId = Agama::where('nama_agama','kristen')->first()->id;

                $tokohAgama =  TokohAgama::where('agama_id',$agamaId)->count();
                $pilihanDoa =  Doa::where('agama_id',$agamaId)->count();
                $materiKeagamaan =  MateriKeagamaan::where('agama_id',$agamaId)->count();
                $tempatIbadah = TempatIbadah::where('agama_id',$agamaId)->count();
                $ormas =  Doa::where('agama_id',$agamaId)->count();
                $videoRohani =  VideoKerohanian::where('agama_id',$agamaId)->count();

                $videoPelajaran =  VideoPelajaran::where('agama_id',$agamaId)->count();
                $bukuPelajaran =  BukuPelajaran::where('agama_id',$agamaId)->count();

                $sekolahMengahTeologi = LembagaPendidikan::join('m_agama', 'm_agama.id', '=', 'm_lembaga_pendidikan.agama_id')
                ->where('m_agama.nama_agama','kristen')
                ->where('m_lembaga_pendidikan.jenjang_pendidikan', 'Sekolah Menengah Teologi')
                ->count();
                $perguruanTinggi = LembagaPendidikan::join('m_agama', 'm_agama.id', '=', 'm_lembaga_pendidikan.agama_id')
                ->where('m_agama.nama_agama','kristen')
                ->where('m_lembaga_pendidikan.jenjang_pendidikan', 'Perguruan Tinggi')
                ->count();

                break;
                
            case 'katolik':

                $agamaId = Agama::where('nama_agama','katolik')->first()->id;

                $tokohAgama =  TokohAgama::where('agama_id',$agamaId)->count();
                $pilihanDoa =  Doa::where('agama_id',$agamaId)->count();
                $materiKeagamaan =  MateriKeagamaan::where('agama_id',$agamaId)->count();
                $tempatIbadah =  TempatIbadah::where('agama_id',$agamaId)->count();
                $videoRohani =  VideoKerohanian::where('agama_id',$agamaId)->count();

                $videoPelajaran =  VideoPelajaran::where('agama_id',$agamaId)->count();
                $bukuPelajaran =  BukuPelajaran::where('agama_id',$agamaId)->count();

                $tamanSeminari = LembagaPendidikan::join('m_agama', 'm_agama.id', '=', 'm_lembaga_pendidikan.agama_id')
                ->where('m_agama.nama_agama','katolik')
                ->where('m_lembaga_pendidikan.jenjang_pendidikan', 'TK')
                ->count();

                $sekolahMenengahAgama = LembagaPendidikan::join('m_agama', 'm_agama.id', '=', 'm_lembaga_pendidikan.agama_id')
                ->where('m_agama.nama_agama','katolik')
                ->where('m_lembaga_pendidikan.jenjang_pendidikan', 'SMA')
                ->count();

                $perguruanTinggi = LembagaPendidikan::join('m_agama', 'm_agama.id', '=', 'm_lembaga_pendidikan.agama_id')
                ->where('m_agama.nama_agama','katolik')
                ->where('m_lembaga_pendidikan.jenjang_pendidikan', 'Perguruan Tinggi')
                ->count();


                break;

            case 'hindu':
                  
                $agamaId = Agama::where('nama_agama','hindu')->first()->id;

                $tokohAgama =  TokohAgama::where('agama_id',$agamaId)->count();
                $pilihanDoa =  Doa::where('agama_id',$agamaId)->count();
                $materiKeagamaan =  MateriKeagamaan::where('agama_id',$agamaId)->count();
                $tempatIbadah =  TempatIbadah::where('agama_id',$agamaId)->count();
                $videoRohani =  VideoKerohanian::where('agama_id',$agamaId)->count();

                $videoPelajaran =  VideoPelajaran::where('agama_id',$agamaId)->count();
                $bukuPelajaran =  BukuPelajaran::where('agama_id',$agamaId)->count();

                $pasraman = LembagaPendidikan::join('m_agama', 'm_agama.id', '=', 'm_lembaga_pendidikan.agama_id')
                ->where('m_agama.nama_agama','hindu')
                ->count();

                break;
    
            case 'buddha':

                $agamaId = Agama::where('nama_agama','buddha')->first()->id;

                $tokohAgama =  TokohAgama::where('agama_id',$agamaId)->count();
                $pilihanDoa =  Doa::where('agama_id',$agamaId)->count();
                $materiKeagamaan =  MateriKeagamaan::where('agama_id',$agamaId)->count();
                $tempatIbadah =  TempatIbadah::where('agama_id',$agamaId)->count();
                $videoRohani =  VideoKerohanian::where('agama_id',$agamaId)->count();

                $videoPelajaran =  VideoPelajaran::where('agama_id',$agamaId)->count();
                $bukuPelajaran =  BukuPelajaran::where('agama_id',$agamaId)->count();

                $sekolahMingguBuddha = LembagaPendidikanBuddha::where('jenis_lembaga','Sekolah Minggu Buddha')->count();
                $navaDhammaseka = LembagaPendidikanBuddha::where('jenis_lembaga','Nava Dhammasekha')->count();
                $mulaDhammaseka = LembagaPendidikanBuddha::where('jenis_lembaga','Mula Dhammasekha')->count();
                $pusdiklat = LembagaPendidikanBuddha::where('jenis_lembaga','Pusdiklat')->count();
                $dhammaseka = LembagaPendidikanBuddha::where('jenis_lembaga','Dhammasekha')->count();
                $budhasiswa = LembagaPendidikanBuddha::where('jenis_lembaga','Buddhasiswa')->count();
                $mudaDhammasekha = LembagaPendidikanBuddha::where('jenis_lembaga','Muda Dhammasekha')->count();

                break;
                    
            case 'khonghucu':

                $agamaId = Agama::where('nama_agama','khonghucu')->first()->id;

                $tokohAgama =  TokohAgama::where('agama_id',$agamaId)->count();
                $pilihanDoa =  Doa::where('agama_id',$agamaId)->count();
                $materiKeagamaan =  MateriKeagamaan::where('agama_id',$agamaId)->count();
                $videoRohani =  VideoKerohanian::where('agama_id',$agamaId)->count();

                $videoPelajaran =  VideoPelajaran::where('agama_id',$agamaId)->count();
                $bukuPelajaran =  BukuPelajaran::where('agama_id',$agamaId)->count();

                $sekolahMinggu = LembagaPendidikan::join('m_agama', 'm_agama.id', '=', 'm_lembaga_pendidikan.agama_id')
                ->where('m_agama.nama_agama','khonghucu')
                ->count();

            break;
    
            default:

                $agamaId = Agama::where('nama_agama','islam')->first()->id;

                $tokohAgama =  TokohAgama::where('agama_id',$agamaId)->count();
                $pilihanDoa =  Doa::where('agama_id',$agamaId)->count();
                $materiKeagamaan =  MateriKeagamaan::where('agama_id',$agamaId)->count();
                $tempatIbadah =  Masjid::count();
                $ormas =  Doa::where('agama_id',$agamaId)->count();
                $videoRohani =  VideoKerohanian::where('agama_id',$agamaId)->count();

                $asramaHaji =  AsramaHaji::count();
                $pihk =  Pihk::count();
                $plhut =  Plhut::count();
                $ppiu =  PpiuTravel::count();
                $kua =  Kua::count();

                $videoPelajaran =  VideoPelajaran::where('agama_id',$agamaId)->count();
                $bukuPelajaran =  BukuPelajaran::where('agama_id',$agamaId)->count();

                break;
        }

        $kelolaMenu = KelolaMenu::get();

        return view('admin.dashboard',compact(
            'request','tokohAgama','pilihanDoa','materiKeagamaan',
            'tempatIbadah','ormas','videoRohani','asramaHaji',
            'pihk','plhut','ppiu','kua','videoPelajaran','bukuPelajaran',
            'pesantren','pdf','spm','mahadAly','lpq','mdt','kesetaraan','madrasah',
            'sekolahMengahTeologi','perguruanTinggi', 'tamanSeminari' , 'sekolahMenengahAgama',
            'pasraman', 'sekolahMingguBuddha', 'navaDhammaseka' , 'mulaDhammaseka', 'pusdiklat',
            'dhammaseka' , 'budhasiswa' , 'mudaDhammasekha','sekolahMinggu','kelolaMenu'
        ));
    }


    /**
     * Change Password
     *
     * @return \Illuminate\View\View
    */
    public function ganti_password()
    {
        $kelolaMenu = KelolaMenu::get();
        return view('admin.ganti_password' , compact('kelolaMenu'));
    }


     /**
     * Action Change Password
     *
     * @param  Request $request
     * @return \Illuminate\Http\Response
     */
    public function action_ganti_password(Request $request)
    {

        DB::beginTransaction();
        try {

            $validator = Validator::make($request->all(), [
                'old_password' => [
                    'required', function ($attribute, $value, $fail) {
                        if(!Hash::check($value, Auth::user()->password)) {
                            $fail('Password lama tidak sama , harap masukkan password yang sesuai.');
                        }
                    },
                ],
                'new_password' => 'min:6',
                'confirm_new_password' => 'required_with:new_password|same:new_password|min:6'
            ]);


            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } 
            
            $user = Auth::user();

            $user->password = Hash::make($request->new_password);
            $user->save();

            DB::commit();
            return redirect()->back()->withSuccess('Berhasil ubah kata sandi!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withError('Data gagal ditambah!');
        }
    }


}
