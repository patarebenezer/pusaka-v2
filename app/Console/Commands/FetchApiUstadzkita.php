<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\{
    Agama,
    JenisTokohAgama,
    JenisDoa,
    Provinsi,
    Kabupaten,
    Kecamatan,
    TokohAgama,
    MateriKeagamaan,
    Doa
};
use DB;

class FetchApiUstadzkita extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fetch:ustadzkita {jenis_data}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch data from services Ustadzkita';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $jenisData = $this->argument('jenis_data');
        $token = $this->getToken();

        try {

            if (is_null($token)) {
                throw new \Exception("Tidak dapat mengambil token");
            }

            switch ($jenisData) {
                case 'ustadz':
                    $this->fetchUstadz($token);
                    break;
                case 'doa':
                    $this->fetchDoa($token);
                    break;
                case 'materi':
                    $this->fetchMateri($token);
                    break;
                default:
                    $this->info("\nData tidak ditemukan");
                    break;
            }

        } catch (\Throwable $e) {
            DB::rollBack();
            $this->info($e->getMessage());
        }
    }

    /**
     * Get data ustadz from Ustadzkita services
     *
     * @param string $token access token from getToken() function
     * @return array
     */
    private function fetchUstadz($token) {

        $agama = Agama::where('nama_agama', 'Islam')->first();
        $jenisTokohAgama = JenisTokohAgama::updateOrCreate(['jenis_tokoh_agama' => 'Ustadz'], ['agama_id' => $agama->id]);

        // Services Ustadzkita
        $endpoint = config('services.ustadzkita.endpoint');
        try {
            
            $response = Http::withToken($token)->retry(5, 100)->timeout(20)
            ->withOptions(['verify' => false])
            ->accept('application/json')
            ->post($endpoint.'system/ustad/all');

            $responseJson = json_decode($response->getBody());
            $data = $responseJson->data;

            $jumlahData  = count($data);
            $progressBar = $this->output->createProgressBar($jumlahData);
            $progressBar->start();

            $this->info("\n$jumlahData data ustadz ditemukan");

            foreach ($data as $key => $value) {
                $progressBar->advance();

                $cekData = TokohAgama::where('nama', $value->name)->count();
                if ($cekData <= 0) {
                    $this->info("\nFetch Detail Ustadz $value->name");

                    $responseDetail = Http::withToken($token)->retry(5, 100)->timeout(20)
                    ->withOptions(['verify' => false])
                    ->accept('application/json')
                    ->post($endpoint.'system/ustad/detail', [
                        'public_id' => $value->public_id
                    ]);
        
                    $responseDetailJson = json_decode($responseDetail->getBody());
                    $dataDetail = $responseDetailJson->data;

                    TokohAgama::create([
                        'nama' => $dataDetail->name,
                        'agama_id' => $jenisTokohAgama->agama_id,
                        'jenis_tokoh_agama_id' => $jenisTokohAgama->id,
                        'provinsi_id' => $dataDetail->id_provinsi,
                        'kabupaten_id' => $dataDetail->id_kab,
                        'alamat' => $dataDetail->alamat,
                        'tanggal_lahir' => $dataDetail->tgl_lahir,
                        'alamat' => $dataDetail->alamat,
                        'jenis_kelamin' => $dataDetail->jenis_kelamin == 1 ? 'Laki-laki' : 'Perempuan',
                        'status_publish' => 1
                    ]);

                    $this->info("Ustadz $value->name berhasil diambil");
                }
            }

            $progressBar->finish();
            $this->info("\n..............................");
            $this->info("Data Ustadz Berhasil di Fetching Sekaligus Mengupdate");
            $this->info("\n..............................");
            $this->info("OK");

        } catch (\Exception $e) {
            $this->info($e);
        }
    }

    /**
     * Get data doa from Ustadzkita services
     *
     * @param string $token access token from getToken() function
     * @return array
     */
    private function fetchDoa($token) {

        $agama = Agama::where('nama_agama', 'Islam')->first();
        // Services Ustadzkita
        $endpoint = config('services.ustadzkita.endpoint');
        try {
            
            $response = Http::withToken($token)->retry(5, 100)->timeout(20)
            ->withOptions(['verify' => false])
            ->accept('application/json')
            ->post($endpoint.'system/doa/data');

            $responseJson = json_decode($response->getBody());
            $data = $responseJson->data->data;

            $jumlahData  = count($data);
            $progressBar = $this->output->createProgressBar($jumlahData);
            $progressBar->start();

            $this->info("\n$jumlahData data doa ditemukan");

            foreach ($data as $key => $value) {
                $progressBar->advance();
                $cekData = Doa::where('judul', $value->judul)->count();

                if ($cekData <= 0) {
                    $this->info("\nFetch Detail Doa $value->judul");

                    $responseDetail = Http::withToken($token)->retry(5, 100)->timeout(20)
                    ->withOptions(['verify' => false])
                    ->accept('application/json')
                    ->post($endpoint.'system/doa/detail', [
                        'public_id' => $value->public_id
                    ]);
        
                    $responseDetailJson = json_decode($responseDetail->getBody());
                    $dataDetail = $responseDetailJson->data;

                    $jenisDoa = JenisDoa::updateOrCreate(['jenis_doa' => $dataDetail->label], ['agama_id' => $agama->id]);
                    Doa::create([
                        'judul' => $dataDetail->judul,
                        'agama_id' => $jenisDoa->agama_id,
                        'jenis_doa_id' => $jenisDoa->id,
                        'konten' => $dataDetail->kontent,
                        'status_publish' => $dataDetail->status
                    ]);

                    $this->info("Doa $value->judul berhasil diambil");
                }
            }
            
            $progressBar->finish();
            $this->info("\n..............................");
            $this->info("Data Doa Berhasil di Fetching Sekaligus Mengupdate");
            $this->info("\n..............................");
            $this->info("OK");

        } catch (\Exception $e) {
            $this->info($e);
        }
    }

     /**
     * Get data doa from Ustadzkita services
     *
     * @param string $token access token from getToken() function
     * @return array
     */
    private function fetchMateri($token) {

        $agama = Agama::where('nama_agama', 'Islam')->first();
        // Services Ustadzkita
        $endpoint = config('services.ustadzkita.endpoint');
        try {
            
            $response = Http::withToken($token)->retry(5, 100)->timeout(20)
            ->withOptions(['verify' => false])
            ->accept('application/json')
            ->post($endpoint.'system/naskah-khutbah/data');

            $responseJson = json_decode($response->getBody());
            $data = $responseJson->data->data;

            $jumlahData  = count($data);
            $progressBar = $this->output->createProgressBar($jumlahData);
            $progressBar->start();

            $this->info("\n$jumlahData data doa ditemukan");

            foreach ($data as $key => $value) {
                $progressBar->advance();

                $cekData = MateriKeagamaan::where('judul', $value->judul)->count();

                if ($cekData <= 0) {
                    $this->info("\nFetch Detail Materi $value->judul");

                    $responseDetail = Http::withToken($token)->retry(5, 100)->timeout(20)
                    ->withOptions(['verify' => false])
                    ->accept('application/json')
                    ->post($endpoint.'system/naskah-khutbah/detail', [
                        'public_id' => $value->public_id
                    ]);
        
                    $responseDetailJson = json_decode($responseDetail->getBody());
                    $dataDetail = $responseDetailJson->data;

                    MateriKeagamaan::create([
                        'judul' => $dataDetail->judul,
                        'agama_id' => $agama->id,
                        'materi' => $dataDetail->kontent,
                        'status_publish' => $dataDetail->status
                    ]);

                    $this->info("Materi $value->judul berhasil diambil");
                }
            }
            
            $progressBar->finish();
            $this->info("\n..............................");
            $this->info("Data Materi Keagamaan Berhasil di Fetching Sekaligus Mengupdate");
            $this->info("\n..............................");
            $this->info("OK");

        } catch (\Exception $e) {
            $this->info($e);
        }
    }

     /**
     * Get token from Ustadzkita services
     *
     * @return string
     */
    private function getToken()
    {
        // Services Ustadzkita
        $endpoint = config('services.ustadzkita.endpoint').'auth/login';
        $email    = config('services.ustadzkita.email');
        $password = config('services.ustadzkita.password');

        try {
            
            $response = Http::withOptions(['verify' => false])->retry(5, 100)->timeout(20)->post($endpoint, [
                'email' => $email,
                'password' => $password,
            ]);

            $responseJson = json_decode($response->getBody());
            return $responseJson->data->access_token;

        } catch (\Exception $e) {
            return null;
        }
    }
}
