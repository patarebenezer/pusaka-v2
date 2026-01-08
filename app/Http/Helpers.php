<?php

use Aws\Credentials\Credentials;
use Aws\S3\S3Client;
use Illuminate\Support\Facades\Storage;
use Illuminate\Encryption\Encrypter;

if (!function_exists('upload_in_local')) {
    /**
     *
     * @param string $directory
     * @param mixed $file
     * @param string|null $filename
     */
    function upload_in_local($directory, $file, $filename = "")
    {
        $extensi  = $file->getClientOriginalExtension();
        $filename = "{$filename}_" . date('Ymdhis') . ".{$extensi}";

        Storage::disk('public')->putFileAs($directory, $file, $filename);

        return "/{$directory}/{$filename}";
    }
}


if (!function_exists('upload_file')) {
    /**
     * Fungsi untuk upload file dan menyimpan ke storage public
     * 
     * @param string $directory
     * @param mixed $file
     * @param string|null $filename
     * @return string
     */
    function uploadFile($directory, $file, $filename = null)
    {
        if (is_null($filename) || strlen(pathinfo($filename, PATHINFO_EXTENSION)) < 3) {
            $extensi  = $file->getClientOriginalExtension();
            $filename = "{$filename}_" . date('Ymdhis') . ".{$extensi}";
        }

        $mime = $file->getMimeType();
        $dir = "public/$directory/";

        $credentials = new Credentials(\config('do.credentials.key'), \config('do.credentials.secret'));

        $s3 = new S3Client([
            'version'     => 'latest',
            'region'      => \config('do.region'),
            'credentials' => $credentials,
            'endpoint' => \config('do.endpoint'),
        ]);

        $upload = $s3->putObject(array(
            'Bucket'     => \config('do.bucket'),
            'Key'        => $dir . $filename,
            'SourceFile' => $file,
            'ContentType' => $mime,
        ));

        return "/{$directory}/{$filename}";
    }
}


if (!function_exists('removeFile')) {
    /**
     *
     * @param string $filepath
     * @return bool
     */
    function removeFile($filepath)
    {
        $credentials = new Credentials(\config('do.credentials.key'), \config('do.credentials.secret'));

        $s3 = new S3Client([
            'version'     => 'latest',
            'region'      => \config('do.region'),
            'credentials' => $credentials,
            'endpoint' => \config('do.endpoint'),
        ]);

        $delete = $s3->deleteObject([
            'Bucket' => 'pusaka',
            'Key' => 'public' . $filepath,
        ]);

        return 0;
    }
}

if (!function_exists('remove_in_local')) {
    /**
     *
     * @param string $filepath
     * @return bool
     */
    function remove_in_local($filepath)
    {
        return Storage::disk('public')->delete($filepath);

        return 0;
    }
}

if (!function_exists('tanggalIndonesia')) {
    /**
     * @param string $date
     * @param boolean $hari
     *
     * @return string
     */
    function tanggalIndonesia($date, $hari = false)
    {
        if ($date == null or $date == "" or $date == '0000-00-00') {
            return false;
        }

        $days   = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum`at", 'Sabtu');
        $months = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
        $year  = substr($date, 0, 4);
        $month = $months[(int) substr($date, 5, 2)];
        $time  = substr($date, 11, 10);
        $date  = substr($date, 8, 2);
        $text  = '';

        if ($hari) {
            $urutan_hari = date('w', mktime(0, 0, 0, substr($date, 5, 2), $date, $year));
            $hari = $days[$urutan_hari];
            $text .= "{$hari}, {$date} {$month} {$year}";

            return $text;
        }

        if ($time) {
            $text .= "{$date} {$month} {$year} {$time}";
            return $text;
        }

        $text .= "{$date} {$month} {$year}";
        return $text;
    }
}

if (!function_exists('tanggalIndonesiaTanpaWaktu')) {
    /**
     * @param string $date
     * @param boolean $hari
     *
     * @return string
     */
    function tanggalIndonesiaTanpaWaktu($date, $hari = false)
    {
        if ($date == null or $date == "" or $date == '0000-00-00') {
            return false;
        }

        $days   = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum`at", 'Sabtu');
        $months = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
        $year  = substr($date, 0, 4);
        $month = $months[(int) substr($date, 5, 2)];
        $date  = substr($date, 8, 2);
        $text  = '';

        if ($hari) {
            $urutan_hari = date('w', mktime(0, 0, 0, substr($date, 5, 2), $date, $year));
            $hari = $days[$urutan_hari];
            $text .= "{$hari}, {$date} {$month} {$year}";

            return $text;
        }

        $text .= "{$date} {$month} {$year}";
        return $text;
    }
}


if (!function_exists('_moneyFormat')) {
    /**
     * Format numbers as currency strings
     * 
     * @param string $number
     * @return string
     */
    function _moneyFormat($number)
    {
        return number_format($number, 0, ',', '.');
    }
}
if (!function_exists('_ribuanFormat')) {
    /**
     * Format numbers as currency strings
     * 
     * @param string $number
     * @return string
     */
    function _ribuanFormat($number)
    {
        return number_format($number, 0, ',');
    }
}
if (!function_exists('cek_jenis_lembaga')) {
    /**
     *
     * @param string $directory
     * @param mixed $file
     * @param string|null $filename
     */
    function cek_jenis_lembaga($nama_jenis_lembaga)
    {
        if (count($nama_jenis_lembaga) > 1) {
            foreach ($nama_jenis_lembaga as $key => $value) {
                if ($nama_jenis_lembaga[$key] == 'Pesantren') {
                    $arr[] = 1;
                } elseif ($nama_jenis_lembaga[$key] == 'Satuan Pendidikan Muadalah') {
                    $arr[] = 3;
                } elseif ($nama_jenis_lembaga[$key] == 'Pendidikan Kesetaraan Pada Pondok Pesantren Salafiyah') {
                    $arr[] = 7;
                } elseif ($nama_jenis_lembaga[$key] == 'Pendidikan Diniyah Formal') {
                    $arr[] = 2;
                } elseif ($nama_jenis_lembaga[$key] == 'Mahad Aly') {
                    $arr[] = 4;
                } elseif ($nama_jenis_lembaga[$key] == "Lembaga Pendidikan Al-Qur'an") {
                    $arr[] = 5;
                } elseif ($nama_jenis_lembaga[$key] == "Madrasah Diniyah Takmiliyah") {
                    $arr[] = 6;
                } else {
                    $arr[] = $value;
                }
            }
            $lembaga_id = implode(',', $arr);
        } else {
            if (str_contains($nama_jenis_lembaga[0], ',')) {
                $pecah_deep = explode(',', $nama_jenis_lembaga[0]);
                foreach ($pecah_deep as $key => $value) {
                    if (str_contains($value, 'dan')) {
                        $pecah_deep_2 = explode('dan', $value);
                        foreach ($pecah_deep_2 as $key_deep_2 => $value_deep_2) {
                            if (str_replace(' ', '', $value_deep_2) == 'Pesantren') {
                                $arr[] = 1;
                            } elseif (str_replace(' ', '', $value_deep_2) == 'Satuan Pendidikan Muadalah') {
                                $arr[] = 3;
                            } elseif (str_replace(' ', '', $value_deep_2) == 'Pendidikan Kesetaraan Pada Pondok Pesantren Salafiyah') {
                                $arr[] = 7;
                            } elseif (str_replace(' ', '', $value_deep_2) == 'Pendidikan Diniyah Formal') {
                                $arr[] = 2;
                            } elseif (str_replace(' ', '', $value_deep_2) == 'Mahad Aly') {
                                $arr[] = 4;
                            } elseif (str_replace(' ', '', $value_deep_2) == "LPQ") {
                                $arr[] = 5;
                            } elseif (str_replace(' ', '', $value_deep_2) == "MDT") {
                                $arr[] = 6;
                            } else {
                                $arr[] = $value_deep_2;
                            }
                        }
                        // dd($arr);
                    } else {
                        if ($value == 'Pesantren') {
                            $arr[] = 1;
                        } elseif ($value == 'Satuan Pendidikan Muadalah') {
                            $arr[] = 3;
                        } elseif ($value == 'Pendidikan Kesetaraan Pada Pondok Pesantren Salafiyah') {
                            $arr[] = 7;
                        } elseif ($value == 'Pendidikan Diniyah Formal') {
                            $arr[] = 2;
                        } elseif ($value == 'Mahad Aly') {
                            $arr[] = 4;
                        } elseif ($value == " LPQ") {
                            $arr[] = 5;
                        } elseif ($value == " MDT") {
                            $arr[] = 6;
                        } else {
                            $arr[] = $value;
                        }
                    }
                }
                $lembaga_id = implode(',', $arr);
            } else {
                if ($nama_jenis_lembaga[0] == 'Pesantren') {
                    $lembaga_id = 1;
                } elseif ($nama_jenis_lembaga[0] == 'Satuan Pendidikan Muadalah') {
                    $lembaga_id = 3;
                } elseif ($nama_jenis_lembaga[0] == 'Pendidikan Kesetaraan Pada Pondok Pesantren Salafiyah') {
                    $lembaga_id = 7;
                } elseif ($nama_jenis_lembaga[0] == 'Pendidikan Diniyah Formal') {
                    $lembaga_id = 2;
                } elseif ($nama_jenis_lembaga[0] == 'Mahad Aly') {
                    $lembaga_id = 4;
                } elseif ($nama_jenis_lembaga[0] == "Lembaga Pendidikan Al-Qur'an") {
                    $lembaga_id = 5;
                } elseif ($nama_jenis_lembaga[0] == "Madrasah Diniyah Takmiliyah") {
                    $lembaga_id = 6;
                } else {
                    $lembaga_id =   $nama_jenis_lembaga[0];
                }
            }
        }
        // dd($lembaga_id);
        return $lembaga_id;
    }

    if (!function_exists('cetak_bukti_pendaftaran_nikah')) {

        /**
         * description
         *
         * @param
         * @return
         */
        function cetak_bukti_pendaftaran_nikah($type = 'POST', $body = [], $preview = false)
        {
            $endpoint = null;
            $token = null;

            $endpoint = config('services.simkah.endpoint') . '/api/daftarnikah/cetakbuktidaftar';
            $token = config('services.simkah.token');

            $client = new \GuzzleHttp\Client();

            try {
                $res = $client->request($type, $endpoint, [
                    'form_params' => [
                        'token' => $token,
                        'no_daftar' => $body['no_daftar'],
                    ]
                ]);

                if ($preview) {
                    header('Content-Type: application/pdf; charset=utf-8');
                    header('Content-Length: ' . $res->getHeader('Content-Length')[0] ?? 10000);
                    header("Content-Disposition: inline; filename=" . "{$body['no_daftar']}" . ".pdf");

                    echo $res->getBody()->getContents();
                }

                return $res->getBody()->getContents();
            } catch (\GuzzleHttp\Exception\RequestException $e) {
                if (is_null($e->getResponse())) {
                    return (object) ['status' => 500, 'message' => 'Gagal mengambil data dari SIMKAH', 'data' => 'Gagal mengambil data dari SIMKAH'];
                } else {
                    return (object) ['status' => 500, 'message' => 'Gagal mengambil data dari SIMKAH', 'data' => 'Gagal mengambil data dari SIMKAH'];
                }
            } catch (\GuzzleHttp\Exception\GuzzleException $e) {
                logger('Error : ', ['type' => 'bssn_curl', 'message' => $e->getMessage()]);
                return (object) ['status' => 500, 'message' => 'Server SIMKAH sedang down, coba lagi secara berkala', 'data' => 'Server SIMKAH sedang down, coba lagi secara berkala'];
            } catch (\Exception $e) {
                logger('Error : ', ['type' => 'bssn_curl', 'message' => $e->getMessage()]);
                return (object) ['status' => 500, 'message' => 'Terjadi kesalahan pada server', 'data' => 'Terjadi kesalahan pada server'];
            }
        }
    }
}

if (!function_exists('generateTokenBantuan')) {
    /**
     * Generate token untuk login bantuan
     *
     * @return string
     */
    function generateTokenBantuan()
    {
        $params = [
            'nama' => config('services.bantuan.nama_token'),
            'token' => config('services.bantuan.token'),
            'email' => auth()->user()->email
        ];

        $encrypter = new Encrypter(base64_decode(config('services.bantuan.key_encription')), 'AES-256-CBC');
        
        return $encrypter->encrypt($params);
    }
}
