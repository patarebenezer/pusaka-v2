<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body>

    <main class="main-wrapper">

        <div class="container">
            <!-- ...:::Start Navbar Section:::... -->
            <div class="header-section ph-15px navbar-top-white"
                style="background: linear-gradient(180deg, #6370E7 0%, #41D8BF 90%);border-bottom-right-radius: 15px;border-bottom-left-radius: 15px;padding-bottom:20px;">
                <div class="container">
                    <!-- Start Navbar Area -->
                    <div class="header-area">
                        <div class="header-top-area header-top-area--style-1">
                            <ul class="event-list">
                                <li>
                                    <div class="login-wrapper">
                                        <div class="section-content">
                                            <a href="{{ route('pegawai.laporan_kerja') }}" style="color:#FFFFFF;">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#FFFFFF" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                {{ $title }}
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


            <div class="section-gap-top-90 ph-15px">

                <form
                    action="{{ !empty($data) ? route('pegawai.update_laporan_kerja', $data->id) : route('pegawai.store_laporan_kerja') }}"
                    method="post" enctype="multipart/form-data">
                    @if (!empty($data))
                        @method('PUT')
                    @endif
                    @csrf


                    <ul class="default-form-list">
                        <li class="single-form-item">
                            <span style="font-size: 16px;font-weight:700;"><span
                                    style="color:#FF0000;">*</span>Hari/Tanggal :<span>
                        </li>
                    </ul>

                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item-v2">
                            {{ Form::date('tanggal', !empty($data) ? $data->tanggal : null, ['class' => 'form-control ' . ($errors->has('tanggal') ? 'is-invalid' : ''), 'placeholder' => 'Tanggal']) }}
                        </li>
                    </ul>

                    <ul class="default-form-list">
                        <li class="single-form-item">
                            <span style="font-size: 16px;font-weight:700;"><span style="color:#FF0000;">*</span>Satuan
                                :<span>
                        </li>
                    </ul>

                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item-v2">
                            {{ Form::select('satuan', ['dokumen' => 'Dokumen', 'volume' => 'Volume', 'laporan' => 'Laporan', 'kali' => 'Kali', 'kegiatan' => 'Kegiatan', 'modul' => 'Modul', 'jam' => 'Jam'], !empty($data) ? $data->satuan : null, ['class' => 'form-control select2' . ($errors->has('satuan') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Satuan']) }}
                        </li>
                    </ul>

                    <ul class="default-form-list">
                        <li class="single-form-item">
                            <span style="font-size: 16px;font-weight:700;"><span style="color:#FF0000;">*</span>Jumlah
                                :<span>
                        </li>
                    </ul>

                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item-v2">
                            {{ Form::number('jumlah', !empty($data) ? $data->jumlah : null, ['class' => 'form-control ' . ($errors->has('jumlah') ? 'is-invalid' : ''), 'placeholder' => 'Jumlah Satuan']) }}
                        </li>
                    </ul>

                    <ul class="default-form-list">
                        <li class="single-form-item">
                            <span style="font-size: 16px;font-weight:700;"><span style="color:#FF0000;">*</span>Judul
                                Laporan
                                :<span>
                        </li>
                    </ul>

                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item-v2">
                            {{ Form::text('judul_laporan', !empty($data) ? $data->kegiatan : null, ['class' => 'form-control ' . ($errors->has('judul_laporan') ? 'is-invalid' : ''), 'placeholder' => 'Judul Laporan']) }}
                        </li>
                    </ul>

                    <ul class="default-form-list">
                        <li class="single-form-item">
                            <span style="font-size: 16px;font-weight:700;"><span
                                    style="color:#FF0000;">*</span>Deskripsi Laporan Kerja:<span>
                        </li>
                    </ul>

                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item">
                            <textarea
                                style="border: 2px solid #e2e7ea; border-radius: 10px; padding: 18px 20px 18px 20px; font-size: 14px; width: 100%; margin-bottom:10px;"
                                placeholder="Masukkan Deskripsi" rows="7" name="deskripsi" id="deskripsi">
                                            {{ !empty($data) ? $data->output : '' }}
                                </textarea>
                        </li>
                    </ul>


                    <button type="submit"
                        style="background:#6370E7;padding-top:15px;padding-bottom:15px;border-radius:10px;width:100%;border:none;color:#FFFFFF;">
                        Submit
                    </button>

                </form>

            </div>

        </div>

    </main>

    @include('mobile.partials.js')


    <script>
        document.getElementById('deskripsi').innerHTML = document.getElementById('deskripsi').innerHTML.trim();
    </script>


</body>

</html>
