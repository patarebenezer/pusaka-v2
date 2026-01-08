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
                                <li>
                                    <div class="login-wrapper">
                                        <div class="section-content">
                                                <a href="{{ route('public.agama.hindu') }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25" stroke="#222222" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                &nbsp;&nbsp;
                                                 Pasraman
                                                </a>
                                            </div>
                                    </div>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                            <li class="single-form-item">
                                <input type="text" id="cari" placeholder="Cari Pasraman" oninput="changeSearch()">
                                <span class="icon">
                                    <svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M10 18C11.775 17.9996 13.4988 17.4054 14.897 16.312L19.293 20.708L20.707 19.294L16.311 14.898C17.405 13.4997 17.9996 11.7754 18 10C18 5.589 14.411 2 10 2C5.589 2 2 5.589 2 10C2 14.411 5.589 18 10 18ZM10 4C13.309 4 16 6.691 16 10C16 13.309 13.309 16 10 16C6.691 16 4 13.309 4 10C4 6.691 6.691 4 10 4Z" fill="#42CAB4"/>
                                    </svg>
                                </span>
                            </li>
                            <li class="single-form-item">
                                <div class="between-input-select">
                                    <select class="between-input-item-select"  style="width: 49%;" id="provinsi-dropdown">
                                        <option value="">Pilih Provinsi</option>
                                        @foreach($prov as $k)
                                        <option value="{{$k->id}}">{{$k->nama_provinsi}}</option>
                                        @endforeach
                                    </select>
                                    <select class="between-input-item-select" style="width: 49%;" id="kabupaten-dropdown">
                                        <option value="">Pilih Kota</option>
                                    </select>
                                </div>
                            </li>
                            <li class="single-form-item">
                                    <select class="between-input-item-select" style="width: 100%;" id="jenjang-dropdown">
                                        <option value="">Pilih Jenjang Pendidikan</option>
                                        <option value="Pratama Widya Pasraman">Pratama Widya Pasraman</option>
                                        <option value="Adi Widya Pasraman">Adi Widya Pasraman</option>
                                        <option value="Madyama Widya Pasraman">Madyama Widya Pasraman</option>
                                        <option value="Utama Widya Pasraman">Utama Widya Pasraman</option>
                                    </select>
                            </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->


            <div class="section-gap-top-260 ph-15px">

                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img  src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                        
                    
          
                    <div id="results">
                    </div>

                    <div align="center" style="vertical-align: middle;height:100%;display:none;" id="notfound_data">
                        <img  width="230" height="230" src="{{ asset('mobile') }}/assets/images/img_data_notfound2.svg" alt="">
                    </div> 

                    <button class="load-more-btn" id="load_more" onclick="load_more()" style="margin-bottom:40px;">load more</button>

                    <div align="center" style="display:none;margin-bottom:40px;" id="loading_more">
                        <img src="https://tenor.com/view/loading-gif-12709366.gif" style="width:60px;height:60px;"/>
                    </div>

            </div>

        </div>

    </main>

    @include('mobile.partials.js')


    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>

         var page = 1;
         var search = "";
         var provinsi_id = "";
         var kabupaten_id = "";
         var jenjang = "";

         load(page,search);

         $(document).ready(function() {
            
            $('#provinsi-dropdown').on('change', function() {
                $("#results").html("");

                kabupaten_id = "";

                if(this.value!=""){
                    provinsi_id = "&provinsi_id=" + this.value;
                }else{
                    provinsi_id = "";
                }

                $("#kabupaten-dropdown").html('');
                $.ajax({
                        url:"{{url('public/getKabupaten')}}/" + this.value,
                        type: "GET",
                        dataType : 'json',
                        success: function(result){
                            $('#kabupaten-dropdown').html('<option value="" disable>Pilih Kota</option>'); 
                            result.map(function(value){
                                $("#kabupaten-dropdown").append('<option value="'+value.id+'">'+value.nama_kabupaten+'</option>');
                            });
                        }
                });

                load(page,search);

                
            });    
            
            $('#kabupaten-dropdown').on('change', function() {
                $("#results").html("");
                if(this.value!=""){
                    kabupaten_id = "&kabupaten_id=" + this.value;
                }else{
                    kabupaten_id = "";
                }
                load(page,search);

            });

            $('#jenjang-dropdown').on('change', function() {
                $("#results").html("");
                if(this.value!=""){
                    jenjang = "&jenjang=" + this.value;
                }else{
                    jenjang = "";
                }
                load(page,search);
            });

        });

        /**
         * Funtion to search data resend load function with data search.
        */
        function changeSearch() {
            $("#results").html("");
            var s = document.getElementById("cari").value;
            search = s;
            page = 1;
            load(page,search);
        }


        /**
         * Funtion to load more data 
        */
        function load_more(){
            page++;
            load(page,search);
        }

        /**
         * Funtion to send ajax method get to get data , response append to id results
         * 
         * @param {number} page
         * @param {string} search
        */
        function load(page,search){
            $.ajax({
            url:  "{{url('public/agama/hindu/pasraman/data')}}"+  "?page=" + page + "&rows=10" + "&search=" + search + provinsi_id + kabupaten_id + jenjang,
            type: "get",
            datatype: "html",
            beforeSend: function()
            {
                if(page==1){
                    $('.shimmer').show();
                }
                $('#loading_more').show();
                $('#load_more').hide();
            }
            })
            .done(function(data)
            {          
                if(page==1&&search!=""){
                    $("#results").html("");
                }
                
                $('#loading_more').hide();   
                $('.shimmer').hide();
                if((data.length == 0) && (page == 1)){
                    document.getElementById("notfound_data").style.display = "block";
                }else if(data.length==0){
                    document.getElementById("notfound_data").style.display = "none";
                    $('#load_more').hide();    
                }else{
                    $('#load_more').show();
                    document.getElementById("notfound_data").style.display = "none";
                    $("#results").append(data);
                }
            })
            .fail(function(jqXHR, ajaxOptions, thrownError)
            {
            if(page==1){
                document.getElementById("notfound_data").style.display = "block";
            }
            alert('No response from server');
            });
        }

        // In your Javascript (external .js resource or <script> tag)
        $(document).ready(function() {
            $('.between-input-item-select').select2();
        });
    </script>

</body>

</html>