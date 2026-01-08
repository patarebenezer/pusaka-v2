@if ($jenis == 'estimasi')
<span class="billing-information-title">Estimasi Keberangkatan</span>
<ul class="billing-information-lists">
    <li class="billing-information-list"> 
        <span>Nomor Porsi</span>
        <span>{{ $data->kd_porsi }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Nama</span>
        <span>{{ $data->nama }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Kabupaten/Kota</span>
        <span>{{ $data->kabupaten }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Provinsi</span>
        <span>{{ $data->propinsi }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Posisi Porsi Pada Kuota Provinsi/Kab/Kota/Khusus</span>
        <span>{{ $data->posisiporsi }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Kuota Provinsi/Kab/Kota/Khusus</span>
        <span>{{ $data->kuotapropinsi }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Perkiraan Berangkat Tahun Masehi</span>
        <span>{{ $data->berangkatmasehi }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Perkiraan Berangkat Tahun Hijriah</span>
        <span>{{ $data->berangkathijriah }}</span>
    </li>
</ul>
@elseif($jenis == 'pembatalan')
<span class="billing-information-title">Pembatalan Haji</span>
<ul class="billing-information-lists">
    <li class="billing-information-list"> 
        <span> Nomor Porsi</span>
        <span>{{ $data->nomor_porsi }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Status Pembatalan</span>
        <span>{{ $data->status_pembatalan }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Nama Ahli Waris</span>
        <span>{{ $data->nama_ahli_waris }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Nama</span>
        <span>{{ $data->nama }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Tanggal Batal Kankemenag</span>
        <span>{{ tanggalIndonesia($data->tgl_batal_kankemenag) }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Tanggal Batal Pendaftaran</span>
        <span>{{ tanggalIndonesia($data->tgl_batal_pendaftaran) }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Tanggal SPM BPKH</span>
        <span>{{ tanggalIndonesia($data->tgl_spm_bpkh) }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Tanggal Transfer BPS</span>
        <span>{{ tanggalIndonesia($data->tgl_transfer_bps) }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Bank</span>
        <span>{{ $data->bank }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Nomor Rekening</span>
        <span>{{ $data->nomor_rekening }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Status Transfer</span>
        <span>{{ $data->status_transfer }}</span>
    </li>
</ul>
@elseif($jenis == 'pelunasan')
<span class="billing-information-title">Pelunasan Haji</span>
<ul class="billing-information-lists">
    <li class="billing-information-list"> 
        <span>Nomor Porsi</span>
        <span>{{ $data->nomor_porsi }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Nama</span>
        <span>{{ $data->nama }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Tahap Pelunasan</span>
        <span>{{ $data->tahap_pelunasan }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Tahun Pelunasan</span>
        <span>{{ $data->tahun_pelunasan }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Status Pelunasan</span>
        <span>{{ $data->status_pelunasan }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Status Cadangan</span>
        <span>{{ $data->status_cadangan }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Status Istithaah</span>
        <span>{{ $data->status_istithaah }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Embarkasi</span>
        <span>{{ $data->embarkasi }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Bank</span>
        <span>{{ $data->bank }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Nomor Rekening</span>
        <span>{{ $data->nomor_rekening }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Jumlah Pelunasan</span>
        <span>{{ 'Rp. '._moneyFormat($data->jumlah_pelunasan) }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Nilai Manfaat</span>
        <span>{{ 'Rp. '._moneyFormat($data->nilai_manfaat) }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Setoran Awal</span>
        <span>{{ 'Rp. '._moneyFormat($data->setoran_awal) }}</span>
    </li>
    <li class="billing-information-list"> 
        <span>Bipih</span>
        <span>{{ 'Rp. '._moneyFormat($data->biaya_bipih) }}</span>
    </li>
</ul>
@else
-
@endif