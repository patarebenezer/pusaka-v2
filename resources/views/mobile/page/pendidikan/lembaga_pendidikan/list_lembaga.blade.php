<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<style>
    a {
        color: #222222 !important;
    }

    .col-2 {
        display: grid !important;
        grid-template-columns: repeat(2, 47%) !important;
        gap: 20px !important;
        width: auto !important;
    }
</style>

<body class="bg-grey">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('mobile') }}/assets/css/grid.css">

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
                                            <a href="{{ route('public.lembaga_pendidikan.' . $agama) }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                @if ($jenisLembaga == 'PP')
                                                    Pondok Pesantren
                                                @else
                                                    @if ($agama == 'kristen')
                                                        @switch($jenisLembaga)
                                                            @case('Sekolah Menengah Teologi')
                                                            SMTK
                                                                @break
                                                            @case('Perguruan Tinggi')
                                                            SMPTK
                                                            @break
                                                            
                                                            @case('SD')
                                                            SDK
                                                            @break
                                                            
                                                            @case('SMP')
                                                            SMPK
                                                            @break
                                                            
                                                            @case('SMA')
                                                            SMAK
                                                                @break
                                                            @default
                                                        @endswitch
                                                    @else 
                                                    {{$jenisLembaga}}
                                                    @endif
                                                @endif
                                            </a>

                                        </div>
                                    </div>
                                </li>
                                @if($jenisLembaga!='PTKI')
                                <li class="list-item section-content">
                                    <ul class="list-child">
                                        <li class="list-item">
                                            <a href="#" area-label="" class="btn-filter" data-toggle="modal"
                                                data-target="#lokasi">
                                                <img src="{{ asset('mobile') }}/assets/images/icons/ic_setting.svg"
                                                    alt="">
                                                Filter
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                    @if($jenisLembaga!="PTKI")
                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item">
                            <input type="text" id="cari"
                                placeholder="Cari @if ($jenisLembaga == 'Madrasah') Nomor Statistik @endif Lembaga"
                                onkeydown="changeSearch()">
                            <span class="icon">
                                <svg width="25" height="24" viewBox="0 0 25 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M10 18C11.775 17.9996 13.4988 17.4054 14.897 16.312L19.293 20.708L20.707 19.294L16.311 14.898C17.405 13.4997 17.9996 11.7754 18 10C18 5.589 14.411 2 10 2C5.589 2 2 5.589 2 10C2 14.411 5.589 18 10 18ZM10 4C13.309 4 16 6.691 16 10C16 13.309 13.309 16 10 16C6.691 16 4 13.309 4 10C4 6.691 6.691 4 10 4Z"
                                        fill="#42CAB4" />
                                </svg>
                            </span>
                        </li>
                        <span>info : tekan enter untuk mulai mencari data</span>
                    </ul>
                    @endif
                    <!-- End Navbar Area -->
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->

            <div class="@if($jenisLembaga!='PTKI') section-gap-top-190 @else section-gap-top-100 @endif ph-15px">

                <div class="col-2">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type2">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type2">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type2">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type2">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type2">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type2">
                </div>

                <div class="col-2" id="results">
                </div>

                <div align="center" style="vertical-align: middle;height:100%;display:none;" id="notfound_data">
                    <img width="230" height="230" src="{{ asset('mobile') }}/assets/images/img_data_notfound2.svg"
                        alt="">
                </div>

                <div align="center" style="display:none;margin-bottom:40px; margin-top: 40px" id="loading_more">
                    {{-- <img src="https://tenor.com/view/loading-gif-12709366.gif" style="width:60px;height:60px;" /> --}}
                    <i class="fa-solid fa-circle-notch animated faa-spin" style="font-size: 20px"></i>
                </div>

                @if($jenisLembaga!='PTKI')
                <button class="load-more-btn" id="load_more" onclick="load_more()" style="margin-bottom:40px;">load
                    more</button>
                @endif

            </div>

        </div>


        <div class="modal fade" id="lab-slide-bottom-popup" data-keyboard="false">
            <div class="lab-modal-body">
                <h3>Filter</h3>
                <h5 class="sub-title">Lokasi</h5>
                @foreach ($provLimit as $k)
                    <div class="check">
                        <label class="checkbox-inline">
                            {{ $k->nama_provinsi }} <input type="checkbox" id="inlineCheckbox1" value="option1">
                        </label>
                    </div>
                @endforeach
                <a href="#" class="btn btn-green btn-block mt-10" data-toggle="modal" data-target="#lokasi">
                    Lihat Semua </a>

            </div>
            <!-- /.modal-body -->
        </div>
        <!-- /.modal -->

        <div class="modal fade" id="lokasi" data-keyboard="false">
            <div class="lab-modal-body">
                <h3>Filter</h3>
                <form method="GET"
                    action="{{ route('public.pendidikan.lembaga_pendidikan', ['agama' => $agama, 'jenisLembaga' => $jenisLembaga]) }}"
                    class="default-form-wrapper">
                    @if ($jenjang != null)
                        <h5 class="sub-title">Jenjang</h5>
                        @foreach ($jenjang as $j)
                            @if ($request->jenjang != null && in_array($j->id, $request->jenjang))
                                <div class="check">
                                    <label class="checkbox-inline">
                                        {{ ucwords($j->desc) }}
                                        <input type="checkbox" name="jenjang[]" value="{{ $j->id }}" checked>
                                    </label>
                                </div>
                            @else
                                <div class="check">
                                    <label class="checkbox-inline">
                                        {{ ucwords($j->desc) }}
                                        <input type="checkbox" name="jenjang[]" value="{{ $j->id }}">
                                    </label>
                                </div>
                            @endif
                        @endforeach
                    @endif
                    @if ($jenisLembaga == 'Passraman')
                        <div class="check">
                            <label class="checkbox-inline">
                                Pratama Widya Pasraman
                                <input type="checkbox" name="jenjang[]" value="Pratama Widya Pasraman"
                                    onclick="onlyOne(this)" @if ($request->jenjangh == 'Pratama Widya Pasrama') checked @endif>
                            </label>
                        </div>
                        <div class="check">
                            <label class="checkbox-inline">
                                Adi Widya Pasraman
                                <input type="checkbox" name="jenjang[]" value="Adi Widya Pasraman"
                                    onclick="onlyOne(this)" @if ($request->jenjangh == 'Adi Widya Pasraman') checked @endif>
                            </label>
                        </div>
                        <div class="check">
                            <label class="checkbox-inline">
                                Madyama Widya Pasraman
                                <input type="checkbox" name="jenjang[]" value="Madyama Widya Pasraman"
                                    onclick="onlyOne(this)" @if ($request->jenjangh == 'Madyama Widya Pasraman') checked @endif>
                            </label>
                        </div>
                        <div class="check">
                            <label class="checkbox-inline">
                                Utama Widya Pasraman
                                <input type="checkbox" name="jenjang[]" value="Adi Widya Pasraman"
                                    onclick="onlyOne(this)" @if ($request->jenjangh == 'Utama Widya Pasraman') checked @endif>
                            </label>
                        </div>
                    @endif
                    @if ($jenisLembaga == 'Madrasah')
                    <h5 class="sub-title">Jenjang</h5>
                    <?php $idx; ?>
                        @foreach ($m_jenjang_madrasah as $mj)
                        <div class="check">
                            <label class="checkbox-inline">
                                {{ ucwords($mj['nama_jenjang']) }}
                                <input type="checkbox" name="jenjang_madrasah" value="{{ $mj['nama_jenjang'] }}" >
                            </label>
                        </div>
                        {{-- <div class="check">
                            <label class="checkbox-inline">
                                {{ ucwords($p['nama_jenjang']) }}
                                <input type="checkbox" name="jenjang_madrasah" value="{{ $mj['nama_jenjang'] }}"
                                    onclick="onlyOneJenjangMadrasah(this)"
                                    @if ($request->jenjang_madrasah == $p['nama_jenjang']) checked @endif>
                            </label>
                        </div> --}}
                        @endforeach
                    @endif
                    <h5 class="sub-title">Lokasi</h5>
                    <?php $idx; ?>
                    @if ($jenisLembaga == 'Madrasah')
                        @foreach ($prov as $p)
                            <div class="check">
                                <label class="checkbox-inline">
                                    {{ ucwords($p['nama_provinsi']) }}
                                    <input type="checkbox" name="prov" value="{{ $p['id'] }}"
                                        onclick="onlyOneProvinsi(this)"
                                        @if ($request->prov == $p['id']) checked @endif>
                                </label>
                            </div>
                        @endforeach
                    @elseif($jenisLembaga != 'Madrasah' && $agama == 'islam')
                        <div id="provinsi_lembaga_islam">
                        </div>
                    @else
                        @foreach ($prov as $k)
                            @if ($request->prov != null && in_array($k->id, $request->prov))
                                <div class="check">
                                    <label class="checkbox-inline">
                                        {{ ucwords($k->nama_provinsi) }}
                                        <input type="checkbox" name="prov[]" value="{{ $k->id }}" checked>
                                    </label>
                                </div>
                            @else
                                <div class="check">
                                    <label class="checkbox-inline">
                                        {{ ucwords($k->nama_provinsi) }}
                                        <input type="checkbox" name="prov[]" value="{{ $k->id }}">
                                    </label>
                                </div>
                                
                            @endif
                        @endforeach
                    @endif
                    <button class="btn btn-green btn-block mt-10" type="submit">Filter</button>
                    <form>
            </div>
            <!-- /.modal-body -->
        </div>
        <!-- /.modal -->

        {{-- modal jenjang --}}
        <div class="modal fade" id="jenjang" data-keyboard="false">
            <div class="lab-modal-body">
                <h3>Lokasi</h3>
                <ul class="default-form-list section-gap-top-15">
                    <li class="single-form-mj">
                        <input type="text" id="cari" placeholder="Cari Pesantren" oninput="changeSearch()">
                        <span class="icon">
                            <svg width="25" height="24" viewBox="0 0 25 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M10 18C11.775 17.9996 13.4988 17.4054 14.897 16.312L19.293 20.708L20.707 19.294L16.311 14.898C17.405 13.4997 17.9996 11.7754 18 10C18 5.589 14.411 2 10 2C5.589 2 2 5.589 2 10C2 14.411 5.589 18 10 18ZM10 4C13.309 4 16 6.691 16 10C16 13.309 13.309 16 10 16C6.691 16 4 13.309 4 10C4 6.691 6.691 4 10 4Z"
                                    fill="#42CAB4" />
                            </svg>
                        </span>
                    </li>
                </ul>
                <form action="">
                    <div class="check">
                        <label class="checkbox-inline">
                            Jenjang <input type="checkbox" id="inlineCheckbox1" value="option1">
                        </label>
                    </div>
                    <div class="check">
                        <label class="checkbox-inline">
                            Jenjang <input type="checkbox" id="inlineCheckbox1" value="option2">
                        </label>
                    </div>
                    <div class="check">
                        <label class="checkbox-inline">
                            Jenjang <input type="checkbox" id="inlineCheckbox1" value="option3">
                        </label>
                    </div>
                    <div class="check">
                        <label class="checkbox-inline">
                            Jenjang <input type="checkbox" id="inlineCheckbox1" value="option4">
                        </label>
                    </div>
                    <div class="check">
                        <label class="checkbox-inline">
                            Jenjang <input type="checkbox" id="inlineCheckbox1" value="option5">
                        </label>
                    </div>
                    <div class="check">
                        <label class="checkbox-inline">
                            Jenjang <input type="checkbox" id="inlineCheckbox1" value="option6">
                        </label>
                    </div>
                    <div class="check">
                        <label class="checkbox-inline">
                            Jenjang <input type="checkbox" id="inlineCheckbox1" value="option7">
                        </label>
                    </div>
                </form>
            </div>
            <!-- /.modal-body -->
        </div>
        <!-- /.modal -->

    </main>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>

    @include('mobile.partials.js')

    <script>

        
        @if($agama=='islam' && $jenisLembaga != 'Madrasah')

                $.ajax({
                    url: "{{ url('public/pendidikan/lembaga_pendidikan/get_provinsi_lembaga_islam') }}" ,
                    type: "GET",
                    dataType: 'json',
                    success: function(result) {
                        result.map(function(value) {
                            var check = '';
                            if(value.id == '{{$request->prov}}'){
                                check = 'checked';
                            } 
                            $("#provinsi_lembaga_islam").append('<div class="check"><label class="checkbox-inline">'+value.desc+'<input type="checkbox" name="prov" value="'+value.id+'" onclick="onlyOneProvinsi(this)" '+check + '>');
                            $("#provinsi_lembaga_islam").append('</label></div>');
                        });
                    }
                });

        @endif

        jQuery(document).ready(function($) {
            // auto timer
            setTimeout(function() {
                $("#lab-slide-bottom-popup").modal("show");
            }, 5000); // optional - automatically opens in xxxx milliseconds

            $(document).ready(function() {
                $(".lab-slide-up").find("a").attr("data-toggle", "modal");
                $(".lab-slide-up").find("a").attr("data-target", "#lab-slide-bottom-popup");
            });
        });

        jQuery(document).ready(function($) {
            // auto timer
            setTimeout(function() {
                $('#lab-slide-bottom-popup').modal("hide");
                $("#lokasi").modal("show");
            }, 5000); // optional - automatically opens in xxxx milliseconds

            $(document).ready(function() {
                $(".lab-slide-up").find("a").attr("data-toggle", "modal");
                $(".lab-slide-up").find("a").attr("data-target", "#lokasi");
            });
        });

        jQuery(document).ready(function($) {
            // auto timer
            setTimeout(function() {
                $("#jenjang").modal("show");
            }, 5000); // optional - automatically opens in xxxx milliseconds

            $(document).ready(function() {
                $(".lab-slide-up").find("a").attr("data-toggle", "modal");
                $(".lab-slide-up").find("a").attr("data-target", "#jenjang");
            });
        });


        var page = 1;
        var search = "";

        load(page, search);


        /**
         * Funtion to search data resend load function with data search.
         */
        function changeSearch() {
            if (event.key === 'Enter') {

                @if($agama=="islam"&&$jenisLembaga!="Madrasah"&&$request->prov==null)
                    alert("Harus memilih satu provinsi terlebih dahulu di filter!");
                @endif

                $("#results").html("");
                var s = document.getElementById("cari").value;
                search = s;
                page = 1;
                load(page, search);
            }
        }

        /**
         * Funtion to choose only one checkbox jenjang.
         */
        function onlyOne(checkbox) {
            var checkboxes = document.getElementsByName('jenjangh')
            checkboxes.forEach((item) => {
                if (item !== checkbox) item.checked = false
            })
        }


        /**
         * Funtion to choose only one checkbox jenjang.
         */
        function onlyOneProvinsi(checkbox) {
            var checkboxes = document.getElementsByName('prov')
            checkboxes.forEach((item) => {
                if (item !== checkbox) item.checked = false
            })
        }

        /**
         * Funtion to load more data
         */
        function load_more() {
            page++;
            load(page, search);
        }

        /**
         * Funtion to send ajax method get to get data , response append to id results
         *
         * @param {number} page
         * @param {string} search
         */
        function load(page, search) {
            var prov =
                @if ($jenisLembaga == 'Madrasah')
                    '&prov=31'
                @else
                    ''
                @endif ;
            var jenjang_madrasah =
                @if ($jenisLembaga == 'Madrasah')
                    '&jenjang_madrasah=RA'
                @else
                    ''
                @endif ;
            var jenjang = '';



            @if ($jenisLembaga != 'Madrasah')


                @if ($request->prov != null && $agama != 'islam')
                    @for ($i = 0; $i < count($request->prov); $i++)
                        prov += "&prov[]={{ $request->prov[$i] }}";
                    @endfor

                @elseif ($request->prov != null && $agama == 'islam')
                    prov = '&prov=' + '{{ $request->prov }}';
                @endif

                @if ($request->jenjang != null)
                    @for ($i = 0; $i < count($request->jenjang); $i++)
                        jenjang += "&jenjang[]={{ $request->jenjang[$i] }}";
                    @endfor
                @endif
            @else

                @if ($request->prov != null)
                    prov = '&prov=' + '{{ $request->prov }}';
                @endif
                @if ($request->jenjang_madrasah != null)
                     jenjang_madrasah = '&jenjang_madrasah=' + '{{ $request->jenjang_madrasah }}';

                @endif
            @endif
            console.log(jenjang_madrasah)

            $.ajax({
                    url: @if ($jenisLembaga == 'Madrasah')
                        "{{ route('public.pendidikan.data_lembaga_pendidikan', [$agama, $jenisLembaga]) }}" +
                        "?page=" + page + "&search=" + search + prov + jenjang_madrasah
                    @else
                        "{{ route('public.pendidikan.data_lembaga_pendidikan', [$agama, $jenisLembaga]) }}" +
                        "?page=" + page + "&search=" + search + prov + jenjang
                    @endif ,
                    type: "get",
                    datatype: "html",
                    beforeSend: function() {
                        if (page == 1) {
                            $('.shimmer').show();
                        }
                        $('#loading_more').show();
                        $('#load_more').hide();
                    }
                })
                .done(function(data) {
                    if (page == 1 && search != "") {
                        $("#results").html("");
                    }

                    $('#loading_more').hide();
                    $('.shimmer').hide();

                    if (data.length == 0 && page == 1) {
                        $('#notfound_data').show();
                    } else if (data.length == 0) {
                        $('#notfound_data').hide();
                        $('#load_more').hide();
                    } else {
                        $('#load_more').show();
                        $('#notfound_data').hide();
                        $("#results").append(data);
                    }
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    if (page == 1) {
                        document.getElementById("notfound_data").style.display = "block";
                    }
                    alert('No response from server');
                });
        }
    </script>

</body>

</html>
