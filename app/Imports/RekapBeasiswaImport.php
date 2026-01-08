<?php

namespace App\Imports;

use App\Models\Kabupaten;
use App\Models\Provinsi;
use App\Models\RekapBeasiswa;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Row;

class RekapBeasiswaImport implements OnEachRow, WithStartRow, WithValidation
{
    private $agama_id;
    private $satker_id;
    private $beasiswa_id;

    /**
     * 
     * @param int $jenis_tempat_ibadah_id
     * @return mixed
     */
    public function __construct(int $agama_id, $satker_id, int $beasiswa_id)
    {
        $this->agama_id = $agama_id;
        $this->satker_id = $satker_id;
        $this->beasiswa_id = $beasiswa_id;
    }


    public function rules(): array
    {
        return [
            '0' => ['required', 'string'],
            '1' => ['required', 'string'],
            '2' => ['required', 'string'],
            '3' => ['required', 'string'],
            '4' => ['required', 'string'],
            '5' => ['required', 'numeric'],
            '6' => ['required', 'digits:4'],
            '7' => ['required', 'numeric'],
            '8' => ['nullable', 'digits:16'],
            '9' => ['required', 'string'],
        ];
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
    public function onRow(Row $row)
    {
        $provinsi = Provinsi::where('nama_provinsi', 'like', '%' . trim($row[3]) . '%')->first() ?? null;
        $kabupaten = Kabupaten::where('nama_kabupaten', 'like', '%' . trim($row[4]) . '%')->first() ?? null;

        RekapBeasiswa::create([
            'beasiswa_id' => $this->beasiswa_id,
            'satker_id' => $this->satker_id,
            'agama_id' => $this->agama_id,
            'provinsi_id' => $provinsi->id ?? null,
            'kabupaten_id' => $kabupaten->id ?? null,
            'nama' => $row[0] ?? null,
            'asal_sekolah' => $row[1] ?? null,
            'alamat' => $row[2] ?? null,
            'nama_kabupaten' => $row[4] ?? null,
            'nama_provinsi' => $row[3] ?? null,
            'jumlah' => $row[5] ?? null,
            'tahun' => $row[6] ?? null,
            'no_telp' => $row[7] ?? null,
            'nik' => $row[8] ?? null,
            'jenis_kelamin' => $row[9] ?? null,
            'status_publish' => 1,
        ]);
    }
}
