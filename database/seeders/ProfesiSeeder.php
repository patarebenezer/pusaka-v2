<?php

namespace Database\Seeders;

use App\Models\Profesi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfesiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $listProfession = collect([
            ['nama_profesi' => "Belum/Tidak Bekerja",],
            ['nama_profesi' => "Mengurus Rumah Tangga"],
            ['nama_profesi' => "Pelajar/Mahasiswa"],
            ['nama_profesi' => 'Pensiunan'],
            ['nama_profesi' => 'Perdagangan'],
            ['nama_profesi' => 'Petani/Pekebun'],
            ['nama_profesi' => 'Peternak'],
            ['nama_profesi' => 'Nelayan Perikanan'],
            ['nama_profesi' => 'Industri'],
            ['nama_profesi' => 'Konstruksi'],
            ['nama_profesi' => 'Transportasi'],
            ['nama_profesi' => 'Karyawan Swasta'],
            ['nama_profesi' => 'Karyawan BUMN (Badan Usaha Milik Negara)'],
            ['nama_profesi' => 'Karyawan BUMD (Badan Usaha Milik Daerah)'],
            ['nama_profesi' => 'Karyawan Honorer'],
            ['nama_profesi' => 'Buruh Harian Lepas'],
            ['nama_profesi' => 'Buruh Tani/Perkebunan'],
            ['nama_profesi' => 'Buruh Nelayan Perikanan'],
            ['nama_profesi' => 'Buruh Peternakan'],
            ['nama_profesi' => 'Pembantu Rumah Tangga'],
            ['nama_profesi' => 'Tukang Cukur'],
            ['nama_profesi' => 'Tukang Listrik'],
            ['nama_profesi' => 'Tukang Batu'],
            ['nama_profesi' => 'Tukang Kayu'],
            ['nama_profesi' => 'Tukang Sol Sepatu'],
            ['nama_profesi' => 'Tukang Las/Pandai Besi'],
            ['nama_profesi' => 'Tukang Jahit'],
            ['nama_profesi' => 'Tukang Gigi'],
            ['nama_profesi' => 'Penata Rias'],
            ['nama_profesi' => 'Penata Busana'],
            ['nama_profesi' => 'Penata Rambut'],
            ['nama_profesi' => 'Mekanik'],
            ['nama_profesi' => 'Seniman'],
            ['nama_profesi' => 'Tabib'],
            ['nama_profesi' => 'Paraji'],
            ['nama_profesi' => 'Perancang Busana'],
            ['nama_profesi' => 'Penterjemah'],
            ['nama_profesi' => 'Imam Masjid'],
            ['nama_profesi' => 'Pendeta'],
            ['nama_profesi' => 'Pastor'],
            ['nama_profesi' => 'Wartawan'],
            ['nama_profesi' => 'Ustadz/Mubaligh'],
            ['nama_profesi' => 'Juru Masak'],
            ['nama_profesi' => 'Promotor Acara'],
            ['nama_profesi' => 'Anggota DPR RI'],
            ['nama_profesi' => 'Anggota DPD RI'],
            ['nama_profesi' => 'Anggota BPK (Badan Pemeriksa Keuangan)'],
            ['nama_profesi' => 'Presiden'],
            ['nama_profesi' => 'Wakil Presiden'],
            ['nama_profesi' => 'Anggota Mahkamah Konstitusi'],
            ['nama_profesi' => 'Anggota Kabinet Kementrian'],
            ['nama_profesi' => 'Duta Besar'],
            ['nama_profesi' => 'Gubernur'],
            ['nama_profesi' => 'Wakil Gubernur'],
            ['nama_profesi' => 'Bupati'],
            ['nama_profesi' => 'Wakil Bupati'],
            ['nama_profesi' => 'Walikota'],
            ['nama_profesi' => 'Wakil Walikota'],
            ['nama_profesi' => 'Anggota DPRD Propinsi'],
            ['nama_profesi' => 'Anggota DPRD Kabupaten/Kota'],
            ['nama_profesi' => 'Dosen'],
            ['nama_profesi' => 'Guru'],
            ['nama_profesi' => 'Pilot'],
            ['nama_profesi' => 'Pengacara'],
            ['nama_profesi' => 'Notaris'],
            ['nama_profesi' => 'Arsitek'],
            ['nama_profesi' => 'Akuntan'],
            ['nama_profesi' => 'Konsultan'],
            ['nama_profesi' => 'Dokter'],
            ['nama_profesi' => 'Bidan'],
            ['nama_profesi' => 'Perawat'],
            ['nama_profesi' => 'Apoteker'],
            ['nama_profesi' => 'Psikiater/Psikolog'],
            ['nama_profesi' => 'Penyiar Televisi'],
            ['nama_profesi' => 'Penyiar Radio'],
            ['nama_profesi' => 'Pelaut'],
            ['nama_profesi' => 'Peneliti'],
            ['nama_profesi' => 'Sopir'],
            ['nama_profesi' => 'Pialang'],
            ['nama_profesi' => 'Paranormal'],
            ['nama_profesi' => 'Pedagang'],
            ['nama_profesi' => 'Perangkat Desa'],
            ['nama_profesi' => 'Kepala Desa'],
            ['nama_profesi' => 'Biarawan/Biarawati'],
            ['nama_profesi' => 'Wiraswasta'],
            ['nama_profesi' => 'Lainnya'],
        ]);

        $listProfession->map(function ($data) {
            $nama_profesi = $data['nama_profesi'];

            Profesi::query()
                ->updateOrCreate(compact('nama_profesi'), compact('nama_profesi'));
        });
    }
}
