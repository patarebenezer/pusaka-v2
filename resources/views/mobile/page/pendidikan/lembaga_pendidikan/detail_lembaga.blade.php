<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <main class="main-wrapper">

        <div class="container">

            {{-- @include('mobile.component.loader') --}}
            <!-- ...:::Start Navbar Section:::... -->
            <div class="header-section ph-15px navbar-top-white">
                <div class="container">
                    <!-- Start Navbar Area -->
                    <div class="header-area">
                        <div class="header-top-area header-top-area--style-1">
                            <ul class="event-list">
                                <li>
                                    <div class="login-wrapper">
                                        <div class="section-content">
                                            <a
                                                href="{{ route('public.pendidikan.lembaga_pendidikan', ['agama' => $agama, 'jenisLembaga' => $jenisLembaga]) }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                @if ($jenisLembaga == 'Madrasah')
                                                    {{ $data->name }}
                                                @elseif($jenisLembaga == 'PTKI')
                                                    {{ $data->nama_ptki }}
                                                @else
                                                    {{ $data->nama_lembaga }}
                                                @endif
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- End Navbar Area -->
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->

            <div class="section-gap-top-50 detail">
                <img class="img-detail" src="{{ $img }}" alt="">
                <div class="ph-15px">
                    <h3 class="title">
                        @if ($jenisLembaga == 'Madrasah')
                            {{ $data->name }}
                        @elseif($jenisLembaga == 'PTKI')
                            {{ $data->nama_ptki }}
                        @else
                            {{ $data->nama_lembaga }}
                        @endif
                    </h3>
                    <p class="address">
                        @if ($jenisLembaga == 'Madrasah')
                            {{ $data->location->formatted_address }}
                        @elseif($jenisLembaga == 'PTKI')
                            {{ $data->alamat }}
                        @elseif($jenisLembaga != 'Madrasah' && $agama == 'islam')
                            {{ $data->lokasi_jalan . ',' . $data->kabupaten . ',' . $data->propinsi }}
                        @else
                            {{ $data->alamat }}
                        @endif
                    </p>

                    <table class="tb-data">
                        @if ($agama == 'kristen' || $agama == 'katolik' || $agama == 'khonghucu' || $agama == 'hindu')

                            @if ($data->npsn)
                                <tr>
                                    <td class="label">Nomer Statistik</td>
                                    <td>:</td>
                                    <td>{{ $data->npsn }}</td>
                                </tr>
                            @endif

                            @if ($data->tanggal_sk)
                                <tr>
                                    <td class="label">Tgl SK</td>
                                    <td>:</td>
                                    <td> {{ $data->tanggal_sk }}</td>
                                </tr>
                            @endif

                            @if ($data->telpon && $data->telpon != '-')
                                <tr>
                                    <td class="label">Telp</td>
                                    <td>:</td>
                                    <td>
                                        {{ $data->telpon }}
                                    </td>
                                </tr>
                            @endif
                        @elseif($agama == 'islam')
                            @if ($jenisLembaga == 'Madrasah')
                                <tr>
                                    <td class="label">Provinsi</td>
                                    <td>:</td>
                                    <td>{{ $data->location->province->province }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Kabupaten</td>
                                    <td>:</td>
                                    <td>{{ $data->location->city->city }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Kecamatan</td>
                                    <td>:</td>
                                    <td>{{ $data->location->district->district }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Status Negeri/Swasta</td>
                                    <td>:</td>
                                    <td>{{ $data->status }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Nomer Statistik</td>
                                    <td>:</td>
                                    <td>{{ $data->statistic_num }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Telp</td>
                                    <td>:</td>
                                    <td>
                                        {{ $data->phone ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="label">Website</td>
                                    <td>:</td>
                                    <td> {{ $data->website == null || $data->website == '' ? '-' : $data->website }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="label">Jumlah Siswa</td>
                                    <td>:</td>
                                    <td> {{ $data->jumlah_siswa ?? '-' }} Siswa</td>
                                </tr>

                                <tr>
                                    <td class="label">Jumlah Tenaga Pendidik</td>
                                    <td>:</td>
                                    <td> {{ $data->personnel_count ?? '-' }} Pendidik</td>
                                </tr>

                                @if ($sarpras != null)
                                    <tr>
                                        <td class="label">Luas Tanah</td>
                                        <td>:</td>
                                        <td> {{ $sarpras->land_total ?? '-' }} m²</td>
                                    </tr>

                                    <tr>
                                        <td class="label">Ruang Kelas</td>
                                        <td>:</td>
                                        <td> {{ $sarpras->class_total ?? '-' }} Ruangan</td>
                                    </tr>

                                    <tr>
                                        <td class="label">Perpustakaan</td>
                                        <td>:</td>
                                        <td> {{ $sarpras->library_total ?? '-' }} Ruangan</td>
                                    </tr>
                                @endif
                            @elseif($jenisLembaga == 'PTKI')
                                <tr>
                                    <td class="label">NSS</td>
                                    <td>:</td>
                                    <td>{{ $data->nss_baru }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Telepon</td>
                                    <td>:</td>
                                    <td>{{ $data->telepon }}</td>
                                </tr>

                                <tr>
                                    <td class="label">Fax</td>
                                    <td>:</td>
                                    <td>{{ $data->fax }}</td>
                                </tr>

                                <tr>
                                    <td class="label">Kode Pos</td>
                                    <td>:</td>
                                    <td>{{ $data->kode_pos }}</td>
                                </tr>
                                
                                <tr>
                                    <td class="label">Website</td>
                                    <td>:</td>
                                    <td>{{ $data->website }}</td>
                                </tr>

                                <tr>
                                    <td class="label">Email</td>
                                    <td>:</td>
                                    <td>{{ $data->email }}</td>
                                </tr>

                                <tr>
                                    <td class="label">Tahun Berdiri</td>
                                    <td>:</td>
                                    <td>{{ $data->tahun_berdiri }}</td>
                                </tr>

                                <tr>
                                    <td class="label">Jenis Ptki</td>
                                    <td>:</td>
                                    <td>{{ $data->jenis_ptki }}</td>
                                </tr>

                                <tr>
                                    <td class="label">Status PTKI</td>
                                    <td>:</td>
                                    <td>{{ $data->status_ptki }}</td>
                                </tr>
                            @else
                                <tr>
                                    <td class="label">Provinsi</td>
                                    <td>:</td>
                                    <td>{{ $data->propinsi }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Kabupaten</td>
                                    <td>:</td>
                                    <td>{{ $data->kabupaten }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Kecamatan</td>
                                    <td>:</td>
                                    <td>{{ $data->kecamatan }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Kodepos</td>
                                    <td>:</td>
                                    <td>{{ $data->lokasi_kodepos }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Nomer Statistik</td>
                                    <td>:</td>
                                    <td>{{ $data->pp_nsm }}</td>
                                </tr>

                                <tr>
                                    <td class="label">Tgl SK</td>
                                    <td>:</td>
                                    <td> {{ $data->ijop_sk_tgl ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <td class="label">Telp</td>
                                    <td>:</td>
                                    <td>
                                        {{ $data->kontak_telp ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="label">Jenis Pontren</td>
                                    <td>:</td>
                                    <td> {{ $data->jenis_pontren == null || $data->jenis_pontren == '' ? '-' : $data->jenis_pontren }}
                                    </td>
                                </tr>


                            @endif
                        @elseif($agama == 'buddha')
                            @if ($data->no_statistik)
                                <tr>
                                    <td class="label">Nomer Statistik</td>
                                    <td>:</td>
                                    <td>{{ $data->no_statistik }}
                                    </td>
                                </tr>
                            @endif

                            @if ($data->nama_pj_lembaga)
                                <tr>
                                    <td class="label">Pimpinan</td>
                                    <td>:</td>
                                    <td>{{ $data->nama_pj_lembaga }}
                                    </td>
                                </tr>
                            @endif

                            @if ($data->tanggal_sk_lembaga)
                                <tr>
                                    <td class="label">Tgl SK</td>
                                    <td>:</td>
                                    <td>{{ $data->tanggal_sk_lembaga }}
                                    </td>
                                </tr>
                            @endif

                            @if ($data->phone && $data->phone != '-')
                                <tr>
                                    <td class="label">Telp</td>
                                    <td>:</td>
                                    <td>
                                        {{ $data->phone }}
                                    </td>
                                </tr>
                            @endif

                        @endif
                    </table>

                    @if ($jenisLembaga == 'Madrasah')

                        @if ($data->location->latitude != null && $data->location->longitude != null)
                            <ul class="default-form-list" style="padding-bottom:30px;">
                                <li class="single-form-item">
                                    <a href="https://maps.google.com/?q={{ $data->location->latitude }},{{ $data->location->longitude }}"
                                        class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-maya-green-costume text-center"
                                        style="margin-top:20px;width:100%;" download>Arahkan Lokasi</a>
                                </li>
                            </ul>
                        @endif
                    @elseif($jenisLembaga == 'PTKI')

                        @if ($data->latitude != null && $data->longitude != null)
                            <ul class="default-form-list" style="padding-bottom:30px;">
                                <li class="single-form-item">
                                    <a href="https://maps.google.com/?q={{ $data->latitude }},{{ $data->longitude }}"
                                        class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-maya-green-costume text-center"
                                        style="margin-top:20px;width:100%;" download>Arahkan Lokasi</a>
                                </li>
                            </ul>
                        @endif
                    @elseif($jenisLembaga != 'Madrasah' && $agama == 'islam')
                        @if (($data->lokasi_kord_lintang != null && $data->lokasi_kord_bujur != null) ||
                            ($data->lokasi_kord_lintang != '' && $data->lokasi_kord_bujur != ''))
                            <ul class="default-form-list" style="padding-bottom:30px;">
                                <li class="single-form-item">
                                    <a href="https://maps.google.com/?q={{ $data->lokasi_kord_bujur }},{{ $data->lokasi_kord_lintang }}"
                                        class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-maya-green-costume text-center"
                                        style="margin-top:20px;width:100%;" download>Arahkan Lokasi</a>
                                </li>
                            </ul>
                        @endif
                    @else
                        @if ($data->latitude != null && $data->longitude != null && $data->latitude != '-' && $data->longitude != '-')
                            <ul class="default-form-list" style="padding-bottom:30px;">
                                <li class="single-form-item">
                                    <a href="https://maps.google.com/?q={{ $data->latitude }},{{ $data->longitude }}"
                                        class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-maya-green-costume text-center"
                                        style="margin-top:20px;width:100%;" download>Arahkan Lokasi</a>
                                </li>
                            </ul>
                        @endif

                    @endif
                </div>
            </div>

        </div>


    </main>

    @include('mobile.partials.js')

</body>

</html>
