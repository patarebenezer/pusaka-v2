<?php

namespace App\Http\Controllers\Registered;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\t_history_pengajuan_layanan;

class RiwayatPendaftaran extends Controller
{
    private $history_pengajuan_layanan;

    public function __construct(t_history_pengajuan_layanan $history_pengajuan_layanan)
    {
        $this->history_pengajuan_layanan = $history_pengajuan_layanan;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($jenis_pendaftaran)
    {
        if ($jenis_pendaftaran == 'nikah') {
            $title = 'Riwayat Pengajuan Nikah';
        } elseif ($jenis_pendaftaran == 'haji') {
            $title = 'Riwayat Pengajuan Haji';
        } elseif ($jenis_pendaftaran == 'halal') {
            $title = 'Riwayat Pengajuan Produk Halal';
        } else {
            $title = 'Riwayat Pengajuan';
        }

        if ($jenis_pendaftaran == 'semua') {
            $jenis_pendaftaran = '';
        }

        $user_id = auth()->user()->id;

        $history_pengajuan_layanan = $this->history_pengajuan_layanan
        ->when($jenis_pendaftaran, function($query) use($jenis_pendaftaran){
            $query->where('registered_app', '=', $jenis_pendaftaran);
        })
        ->when($user_id, function($query) use($user_id) {
            $query->where('user_id', '=', $user_id);
        });

        $data = $history_pengajuan_layanan->get();

        return view('mobile.page.keagamaan.islam.riwayat_pendaftaran.riwayat_pendaftaran', compact('title', 'data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
