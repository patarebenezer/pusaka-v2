<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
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
                                                KUA
                                            </a>
                                        </div>
                                </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="section-gap-top-15 tabs-underliner">
                        <button onclick="selectTabs('terdekat','ContentTerdekat')" class="btn_tabs item_active" id="terdekat">KUA Terdekat</button>
                        <button onclick="selectTabs('daftar','ContentDaftar')" class="btn_tabs item" id="daftar">Daftar KUA</button>
                    </div>

                    <div id="filter" style="display:none;padding-top:20px;">
                        <div class="between-input-select">
                            <select class="between-input-item-select"  style="width: 49%;" id="provinsi-dropdown">
                                <option value="" disable>Pilih Provinsi</option>
                                @foreach($prov as $k)
                                <option value="{{$k->id}}">{{$k->nama_provinsi}}</option>
                                @endforeach
                            </select>
                            <select class="between-input-item-select" style="width: 49%;" id="kabupaten-dropdown">
                                <option value="AL">Pilih Kota</option>
                                <option value="AL">-</option>
                            </select>
                        </div>
                        <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item">
                                    <input type="text" id="cari" placeholder="Cari KUA" oninput="changeSearch()">
                                    <span class="icon">
                                        <svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10 18C11.775 17.9996 13.4988 17.4054 14.897 16.312L19.293 20.708L20.707 19.294L16.311 14.898C17.405 13.4997 17.9996 11.7754 18 10C18 5.589 14.411 2 10 2C5.589 2 2 5.589 2 10C2 14.411 5.589 18 10 18ZM10 4C13.309 4 16 6.691 16 10C16 13.309 13.309 16 10 16C6.691 16 4 13.309 4 10C4 6.691 6.691 4 10 4Z" fill="#42CAB4"/>
                                        </svg>
                                    </span>
                                </li>
                        </ul>
                    </div>
                <!-- End Navbar Area -->
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->

           
           <div class="section-gap-top-110 ph-15px">

                <div id="ContentTerdekat" class="content_tabs " style="padding-top:20px;">
                    <div class="alert-success">
                        KUA terdekat dari lokasi anda
                    </div>

                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1 section-gap-top-15">
                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                        
          
                    <div class="results">
                    </div>

                    <div align="center" style="vertical-align: middle;height:100%;display:none;" class="notfound_data">
                        <img  width="230" height="230" src="{{ asset('mobile') }}/assets/images/img_data_notfound2.svg" alt="">
                    </div> 

                    <button class="load-more-btn load_more"  onclick="load_more()" style="margin-bottom:40px;">load more</button>

                    <div align="center" style="display:none;margin-bottom:40px;" class="loading_more">
                        <img src="https://tenor.com/view/loading-gif-12709366.gif" style="width:60px;height:60px;"/>
                    </div>
                </div>

                <div id="ContentDaftar" class="content_tabs" style="display:none;padding-top:170px;">

                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1 section-gap-top-15">
                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                        
          
                    <div class="results">
                    </div>

                    <div align="center" style="vertical-align: middle;height:100%;display:none;" class="notfound_data">
                        <img  width="230" height="230" src="{{ asset('mobile') }}/assets/images/img_data_notfound2.svg" alt="">
                    </div> 

                    <button class="load-more-btn load_more"  onclick="load_more()" style="margin-bottom:40px;">load more</button>

                    <div align="center" style="display:none;margin-bottom:40px;" class="loading_more">
                        <img src="https://tenor.com/view/loading-gif-12709366.gif" style="width:60px;height:60px;"/>
                    </div>

                </div>
            </div>

        </div>

    </main>

    @include('mobile.partials.js')

    <script>


        var page = 1;
        var search = "";
        var terdekat = 1;
        var provinsi_id = "";
        var kabupaten_id = "";
        var latitude = "";
        var longitude = "";

        getLocation();

        /**
         * Funtion allow location permission cordinates device
        */    
        function getLocation() {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(showPosition);
                } else { 
                    x.innerHTML = "Geolocation is not supported by this browser.";
                }
        }

        /**
         * Funtion get latitude , longitude location from device and send to function load.
        */ 
        function showPosition(position) {
            latitude = position.coords.latitude;
            longitude = position.coords.longitude;
            load(page,search,terdekat,provinsi_id,kabupaten_id,latitude,longitude);
        }


        $(document).ready(function() {
            
            $('#provinsi-dropdown').on('change', function() {
                $(".results").html("");

                var prov_id = this.value;
                kabupaten_id = "";

                provinsi_id = prov_id;
                kabupaten_id = "";
                page = 1; 
                terdekat = 0;
                load(page,search,0,provinsi_id,kabupaten_id,latitude,longitude);  

                $("#kabupaten-dropdown").html('');
                $.ajax({
                    url:"{{url('public/getKabupaten')}}/" + prov_id,
                    type: "GET",
                    dataType : 'json',
                    success: function(result){
                        $('#kabupaten-dropdown').html('<option value="" disable>Pilih Kota</option>'); 
                        result.map(function(value){
                            $("#kabupaten-dropdown").append('<option value="'+value.id+'">'+value.nama_kabupaten+'</option>');
                        });
                    }
                });
            });    
            
            $('#kabupaten-dropdown').on('change', function() {
                $(".results").html("");
                kabupaten_id = this.value;
                page = 1;
                terdekat = 0;
                load(page,search,0,provinsi_id,kabupaten_id,latitude,longitude);  
            });

        });


        /**
         * Funtion select item tabs
         * 
         * @param {string} item
         * @param {string} content
        */     
        function selectTabs(item,content) {

            $(".results").html("");
            page = 1;

            if(content=="ContentTerdekat"){
                search = "";
                terdekat = 1;
                provinsi_id = "";
                kabupaten_id = "";
                load(page,search,1,provinsi_id,kabupaten_id,latitude,longitude);   
            }else{
                terdekat = 0;
                load(page,search,0,provinsi_id,kabupaten_id,latitude,longitude);   
            }         
            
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
            if(content=="ContentDaftar"){
                document.getElementById("filter").style.display = "block";  
            }else{
                document.getElementById("filter").style.display = "none";  
            }
        }


        /**
         * Funtion to search data resend load function with data search.
        */
        function changeSearch() {
            $(".results").html("");
            var s = document.getElementById("cari").value;
            search = s;
            page = 1;
            terdekat = 0;
            load(page,search,0,provinsi_id,kabupaten_id,latitude,longitude);
        }

        /**
         * Funtion to load more data 
        */
        function load_more(){
            page++;
            load(page,search,terdekat,provinsi_id,kabupaten_id,latitude,longitude);
        }

        /**
         * Funtion to send ajax method get to get data , response append to class results
         * 
         * @param {number} page
         * @param {string} search
         * @param {number} sTerdekat
         * @param {string} provinsi_id
         * @param {string} kabupaten_id
         * @param {string} latitude
         * @param {string} longitude
        */
        function load(page,search,sTerdekat,provinsi_id,kabupaten_id,latitude,longitude){
            var lokasi = "";
            var latlong  = "&latitude="+latitude+"&longitude=" + longitude;

            if(sTerdekat==1){
                lokasi = latlong ;
            }else{
                lokasi = "";
            }

            console.log(lokasi);
            
            $.ajax({
            url:  "{{url('public/agama/islam/kua/data')}}"+  "?page=" + page + "&rows=10&q=" + search + lokasi + "&provinsi_id=" + provinsi_id + "&kabupaten_id=" +kabupaten_id, 
            type: "get",
            datatype: "html",
            beforeSend: function()
            {
                if(page==1){
                    $('.shimmer').show();
                }
                $('.loading_more').show();
                $('.load_more').hide();
            }
            })
            .done(function(data)
            {      
                if(page==1&&search!=""){
                    $(".results").html("");
                }
                    
                $('.loading_more').hide();   
                $('.shimmer').hide();
            
                if(data.length==0 && page==1){
                    $('.notfound_data').show();
                }else if(data.length==0){
                    $('.notfound_data').hide();
                    $('.load_more').hide();    
                }else{
                    $('.load_more').show();
                    $('.notfound_data').hide();
                    $(".results").append(data);
                }
            })
            .fail(function(jqXHR, ajaxOptions, thrownError)
            {
            if(page==1){
                $('.notfound_data').show();
            }
            alert('No response from server');
            });
        }

       

    </script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // In your Javascript (external .js resource or <script> tag)
        $(document).ready(function() {
            $('.between-input-item-select').select2();
        });
    </script>

</body>

</html>