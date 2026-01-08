<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    
    <main class="main-wrapper">

        <div class="container">


             <!-- ...:::Start Navbar Section:::... -->
            <div class="header-section ph-15px navbar-top-white" >
                <div class="container">
                    <!-- Start Navbar Area -->
                    <div class="header-area">
                        <div class="header-top-area header-top-area--style-1">
                            <ul class="event-list" >
                                <li >
                                <div class="login-wrapper">
                                    <div class="section-content">
                                            <a href="{{ route('public.agama.islam') }}">
                                            <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25" stroke="#222222" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            &nbsp;&nbsp;
                                                Jadwal Salat
                                            </a>
                                        </div>
                                </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="section-gap-top-15 tabs-underliner">
                        <button onclick="selectTabs('hari_ini','ContentHariIni')" class="btn_tabs item_active" id="hari_ini">Hari Ini</button>
                        <button onclick="selectTabs('cari','ContentCari')" class="btn_tabs item" id="cari">Cari</button>
                        <!-- <a href="{{ route('public.setting_adzan') }}" class="btn_tabs item"> Setting</a> -->
                    </div>
                <!-- End Navbar Area -->
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->

           
           <div class="section-gap-top-100 ph-15px">

                <div id="ContentHariIni" class="content_tabs " style="padding-top:20px;">
                
                    <div style="margin-top:10px;" class="alert-default">
                                    <li class="single-cart-item" style="padding:0px;background:#f2f2f2;">
                                        <div>
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12 2C9.87827 2 7.84344 2.84285 6.34315 4.34315C4.84285 5.84344 4 7.87827 4 10C4 15.4 11.05 21.5 11.35 21.76C11.5311 21.9149 11.7616 22.0001 12 22.0001C12.2384 22.0001 12.4689 21.9149 12.65 21.76C13 21.5 20 15.4 20 10C20 7.87827 19.1571 5.84344 17.6569 4.34315C16.1566 2.84285 14.1217 2 12 2ZM12 19.65C9.87 17.65 6 13.34 6 10C6 8.4087 6.63214 6.88258 7.75736 5.75736C8.88258 4.63214 10.4087 4 12 4C13.5913 4 15.1174 4.63214 16.2426 5.75736C17.3679 6.88258 18 8.4087 18 10C18 13.34 14.13 17.66 12 19.65ZM12 6C11.2089 6 10.4355 6.2346 9.77772 6.67412C9.11992 7.11365 8.60723 7.73836 8.30448 8.46927C8.00173 9.20017 7.92252 10.0044 8.07686 10.7804C8.2312 11.5563 8.61216 12.269 9.17157 12.8284C9.73098 13.3878 10.4437 13.7688 11.2196 13.9231C11.9956 14.0775 12.7998 13.9983 13.5307 13.6955C14.2616 13.3928 14.8864 12.8801 15.3259 12.2223C15.7654 11.5645 16 10.7911 16 10C16 8.93913 15.5786 7.92172 14.8284 7.17157C14.0783 6.42143 13.0609 6 12 6ZM12 12C11.6044 12 11.2178 11.8827 10.8889 11.6629C10.56 11.4432 10.3036 11.1308 10.1522 10.7654C10.0009 10.3999 9.96126 9.99778 10.0384 9.60982C10.1156 9.22186 10.3061 8.86549 10.5858 8.58579C10.8655 8.30608 11.2219 8.1156 11.6098 8.03843C11.9978 7.96126 12.3999 8.00087 12.7654 8.15224C13.1308 8.30362 13.4432 8.55996 13.6629 8.88886C13.8827 9.21776 14 9.60444 14 10C14 10.5304 13.7893 11.0391 13.4142 11.4142C13.0391 11.7893 12.5304 12 12 12Z" fill="#6370E7"/>
                                            </svg>
                                        </div>
                                        <div class="content">
                                            <div class="details" >
                                                <div class="left" style="margin-left:10px;">
                                                    <span class="brand" id="textAlamat">-</span>
                                                </div>
                                            </div>
                                        </div>
                                    </li>    
                    </div>

                    <div style="margin-top:10px;" class="alert-default">
                                    <li class="single-cart-item" style="padding:0px;background:#f2f2f2;">
                                        <div>
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7 11H9V13H7V11ZM7 15H9V17H7V15ZM11 11H13V13H11V11ZM11 15H13V17H11V15ZM15 11H17V13H15V11ZM15 15H17V17H15V15Z" fill="#EB5757"/>
                                                <path d="M5 22H19C20.103 22 21 21.103 21 20V6C21 4.897 20.103 4 19 4H17V2H15V4H9V2H7V4H5C3.897 4 3 4.897 3 6V20C3 21.103 3.897 22 5 22ZM19 8L19.001 20H5V8H19Z" fill="#EB5757"/>
                                            </svg>
                                        </div>
                                        <div class="content">
                                            <div class="details" >
                                                <div class="left" style="margin-left:10px;">
                                                    <span class="brand">{{  date("D , d M Y") }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </li>    
                    </div>

                    <div class="alert-danger" id="jadwalsholat_notfound" style="display: none;">
                        <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8 13.5C9.5913 13.5 11.1174 12.8679 12.2426 11.7426C13.3679 10.6174 14 9.0913 14 7.5C14 5.9087 13.3679 4.38258 12.2426 3.25736C11.1174 2.13214 9.5913 1.5 8 1.5C6.4087 1.5 4.88258 2.13214 3.75736 3.25736C2.63214 4.38258 2 5.9087 2 7.5C2 9.0913 2.63214 10.6174 3.75736 11.7426C4.88258 12.8679 6.4087 13.5 8 13.5ZM8 15C3.85775 15 0.5 11.6423 0.5 7.5C0.5 3.35775 3.85775 0 8 0C12.1423 0 15.5 3.35775 15.5 7.5C15.5 11.6423 12.1423 15 8 15ZM7.25 10.5H8.75V12H7.25V10.5ZM7.25 3H8.75V9H7.25V3Z" fill="#EB5757"/>
                        </svg>&nbsp;&nbsp;
                            Jadwal Sholat Tidak Ditemukan
                    </div>

                    <div align="center" style="margin-bottom:40px;margin-top:20px;" class="loading">
                        <img src="https://tenor.com/view/loading-gif-12709366.gif" style="width:60px;height:60px;"/>
                    </div>

                    <div id="results" style="margin-top:20px;"></div>

                </div>

                <div id="ContentCari" class="content_tabs section-gap-top-10" style="display:none;padding-top:20px;">
                    <div class="between-input-select">
                        <select class="between-input-item-select"  style="width: 49%;" id="provinsi-dropdown">
                            <option value="" disable>Pilih Provinsi</option>
                        </select>
                        <select class="between-input-item-select" style="width: 49%;" id="kabupaten-dropdown">
                            <option value="" disable>Pilih Kota</option>
                        </select>
                    </div>
                    <div class="between-input-select section-gap-top-10">
                        <select class="between-input-item-select"  style="width: 49%;" id="tahun-dropdown">
                            <option value="" disable>Pilih Tahun</option>
                            @for($i=2000;$i<=2100;$i++)
                                <option value="{{$i}}" >{{$i}}</option>
                            @endfor
                        </select>
                        <select class="between-input-item-select" style="width: 49%;" id="bulan-dropdown">
                            <option value="" disable>Pilih Bulan</option>
                            <option value="1" disable>Januari</option>
                            <option value="2" disable>Februari</option>
                            <option value="3" disable>Maret</option>
                            <option value="4" disable>April</option>
                            <option value="5" disable>Mei</option>
                            <option value="6" disable>Juni</option>
                            <option value="7" disable>Juli</option>
                            <option value="8" disable>Agustus</option>
                            <option value="9" disable>September</option>
                            <option value="10" disable>Oktober</option>
                            <option value="11" disable>November</option>
                            <option value="12" disable>Desember</option>
                        </select>
                    </div>
                    <button class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-maya-green-costume text-center" style="margin-top:20px;width:100%;" id="lihat-jadwal">Lihat Jadwal</button>

                    <div align="center" style="margin-bottom:40px;margin-top:20px;display:none;" id="loadings">
                        <img src="https://tenor.com/view/loading-gif-12709366.gif" style="width:60px;height:60px;"/>
                    </div>

                    <div id="results2" style="margin-top:20px;"></div>

                </div>
            </div>

        </div>

    </main>

    @include('mobile.partials.js')

    <script>
        function selectTabs(item,content) {
            var a;
            var btn = document.getElementsByClassName("btn_tabs");
            for (a = 0; a < btn.length; a++) {
                btn[a].classList.remove('item_active');
                btn[a].classList.add('item');
            }

            var element = document.getElementById(item);
            element.classList.remove("item");
            element.classList.add("item_active");

            var i;
            var x = document.getElementsByClassName("content_tabs");
            for (i = 0; i < x.length; i++) {
                x[i].style.display = "none";  
            }
            console.log(content);
            document.getElementById(content).style.display = "block";  
        }

    </script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // In your Javascript (external .js resource or <script> tag)
        $(document).ready(function() {
            $('.between-input-item-select').select2();
        });
    </script>


    <script>

                var param_prov = '';
                var param_kabko = '';
                var param_thn = '';
                var param_bln = '';

                getLocation();

                function getLocation() {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(showPosition);
                } else { 
                    x.innerHTML = "Geolocation is not supported by this browser.";
                }
                }

                function showPosition(position) {
                    load(position.coords.latitude,position.coords.longitude);
                }


                function load(lat,long){
                    $.ajax({
                    url:  "{{url('public/agama/islam/jadwal_sholat/data_bylocation')}}"+  "?latitude=" + lat + "&longitude=" +long,
                    type: "get",
                    datatype: "html",
                    beforeSend: function()
                    {
                        $('.loading').show();
                    }
                    })
                    .done(function(data)
                    {         
                        $('.loading').hide(); 
                        $('.jadwalsholat_notfound').hide(); 
                        $("#textAlamat").html(data['kabko'].toLowerCase().replace(/\b[a-z]/g, function(letter) {
                            return letter.toUpperCase();
                        })+" dan Wilayah Sekitarnya");
                        var currentdate = new Date();
                        const yyyy = currentdate.getFullYear();
                        let mm = currentdate.getMonth() + 1; // Months start at 0!
                        let dd = currentdate.getDate();

                        if (dd < 10) dd = '0' + dd;
                        if (mm < 10) mm = '0' + mm;

                        const formattedToday = yyyy + '-' + mm + '-' + dd ;
                        var dataFix = data['data'][formattedToday];
                        $("#results").append(
                            '<ul class="billing-information-lists alert-default" >'+
                                '<li class="billing-information-list">'+
                                    '<span>Imsak</span>'+
                                    '<span>'+dataFix['imsak']+'</span>'+
                                '</li>'+
                                '<li class="billing-information-list">'+
                                    '<span>Subuh</span>'+
                                    '<span>'+dataFix['subuh']+'</span>'+
                                '</li>'+
                                '<li class="billing-information-list">'+
                                    '<span>Terbit</span>'+
                                   '<span>'+dataFix['terbit']+'</span>'+
                                '</li>'+
                                '<li class="billing-information-list">'+
                                  '<span>Dzuhur</span>'+
                                   '<span>'+dataFix['dzuhur']+'</span>'+
                                '</li>'+
                                '<li class="billing-information-list">'+
                                    '<span>Ashar</span>'+
                                    '<span>'+dataFix['ashar']+'</span>'+
                                '</li>'+
                                '<li class="billing-information-list">'+
                                    '<span>Maghrib</span>'+
                                    '<span>'+dataFix['maghrib']+'</span>'+
                                '</li>'+
                                '<li class="billing-information-list">'+
                                    '<span>Isya</span>'+
                                    '<span>'+dataFix['isya']+'</span>'+
                                '</li>'+
                            '</ul>'        
                        );

                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError)
                    {
                        $('.loading').hide(); 
                        $('.jadwalsholat_notfound').show(); 
                    });
                }


                $(document).ready(function() {

                    getProvinsi();

                    function getProvinsi(){
                        $.ajax({
                            url:"{{url('public/get_provinsi_bimas')}}",
                            type: "GET",
                            dataType : 'json',
                            success: function(result){
                                $('#provinsi-dropdown').html('<option value="" disable>Pilih Provinsi</option>'); 
                                result.map(function(value){
                                    if(value.provNama!="PUSAT"){
                                        $("#provinsi-dropdown").append('<option value="'+value.provKode+'">'+value.provNama+'</option>');
                                    }
                                });
                            }
                        });
                    }
            
                    $('#provinsi-dropdown').on('change', function() {
                        var prov_id = this.value;
                        param_prov = prov_id;

                        $("#kabupaten-dropdown").html('');
                        $.ajax({
                            url:"{{url('public/get_kabko_bimas')}}/" + prov_id,
                            type: "GET",
                            dataType : 'json',
                            success: function(result){
                                $('#kabupaten-dropdown').html('<option value="" disable>Pilih Kota</option>'); 
                                result.map(function(value){
                                    $("#kabupaten-dropdown").append('<option value="'+value.kabkoKode+'">'+value.kabkoNama+'</option>');
                                });
                            }
                        });
                    });    

                    $('#kabupaten-dropdown').on('change', function() {
                        param_kabko = this.value;
                    });

                    $('#tahun-dropdown').on('change', function() {
                        param_thn = this.value;
                    });

                    $('#bulan-dropdown').on('change', function() {
                        param_bln = this.value;
                    });
                    
                    $("#lihat-jadwal").click(function(){
                        getJadwalSholat();
                    });
                    
                    function getJadwalSholat(){
                        

                        if(param_prov==''){
                            alert("Belum Memilih Provinsi");
                            return;
                        }else if(param_kabko==''){
                            alert("Belum Memilih Kabupaten/Kota");
                            return;
                        }else if(param_thn==''){
                            alert("Belum Memilih Tahun");
                            return;
                        }else if(param_bln==''){
                            alert("Belum Memilih Bulan");
                            return;
                        }

                        $("#results2").html('');

                        $.ajax({
                            url:"{{url('public/agama/islam/jadwal_sholat/data_jadwal_sholat_bimas')}}",
                            type: "GET",
                            datatype: "html",
                            data:{
                                param_prov: param_prov,
                                param_kabko : param_kabko,
                                param_thn : param_thn,
                                param_bln : param_bln
                            },
                            beforeSend: function()
                            {
                                $('#loadings').show();
                            },
                            success: function(result){
                                $('#loadings').hide();
                                $("#results2").append(result);
                            },
                            error:function(e){
                                $('#loadings').hide();
                                console.log(e);
                                alert("Ada Kesalahan , Silahkan Coba Lagi");
                            }
                        });
                    }

                });



    </script>



</body>

</html>