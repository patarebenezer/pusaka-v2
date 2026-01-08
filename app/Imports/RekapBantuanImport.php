<?php

namespace App\Imports;

use App\Models\Bantuan;
use App\Models\Kabupaten;
use App\Models\Provinsi;
use App\Models\RekapBantuan;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Row;

class RekapBantuanImport implements OnEachRow, WithStartRow, WithValidation
{

    private $agama_id;
    private $satker_id;
    private $bantuan_id;
    private $type;

    /**
     * 
     * @param int $jenis_tempat_ibadah_id
     * @return mixed
     */
    public function __construct(int $agama_id, $satker_id, int $bantuan_id, string $type)
    {
        $this->agama_id = $agama_id;
        $this->satker_id = $satker_id;
        $this->bantuan_id = $bantuan_id;
        $this->type = $type;
    }

    public function rules(): array
    {
        return [
            '0' => ['nullable', 'numeric'],
            '1' => ['required', 'string'],
            '2' => ['required', 'string'],
            '3' => ['required', 'numeric'],
            '4' => ['required', 'numeric'],
            '5' => ['required', 'numeric'],
            '6' => ['nullable', 'email'],
            '7' => ['nullable', 'numeric'],
            '8' => ['required', 'digits:4'],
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
        $provinsi = Provinsi::where('nama_provinsi', 'like', '%' . trim($row[4]) . '%')->first() ?? null;
        $kabupaten = Kabupaten::where('nama_kabupaten', 'like', '%' . trim($row[5]) . '%')->first() ?? null;

        $dataBantuan = Bantuan::where('id', $this->bantuan_id)->first();

        RekapBantuan::create([
            'id_lembaga' => $row[0] ?? null,
            'nama_lembaga' => $row[1] ?? null,
            'alamat' => $row[2] ?? null,
            'jumlah' => $row[3] ?? null,
            'provinsi_id' => $provinsi->id ?? null,
            'kabupaten_id' => $kabupaten->id ?? null,
            'agama_id' => $this->agama_id,
            'email' => $row[6] ?? null,
            'tlp_lembaga' => $row[7] ?? null,
            'tahun_anggaran' => $row[8] ?? null,
            'status_publish' => 1,
            'satker_id' => $this->satker_id,
            'type' => $this->type,
            'bantuan_id' => $this->bantuan_id,
            'pendis' => $dataBantuan->pendis
        ]);
    }
}
