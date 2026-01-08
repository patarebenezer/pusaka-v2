<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body>
   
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
                                            <a href="{{ route('public.agama.pilihan_doa',['agama' => $agama ]) }}">
                                            <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25" stroke="#222222" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            &nbsp;&nbsp;
                                                Pilihan Doa - {{ucwords($agama)}}
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                            <ul class="cart-item-list" >
                                <li class="kitab-list-item" >
                                    <div class="number" style="background-image:url({{asset('mobile')}}/assets/images/icons/ic_star.svg);background-size: cover;  background-repeat: no-repeat;background-color:#42CAB4;margin-right:10px;">
                                        #
                                    </div>
                                    <div class="content">
                                        <div class="details">
                                            <div>
                                                <p>{{$request->label}}</p>
                                            </div>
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

           
           <div class="section-gap-top-130 ph-15px">
                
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

    <script>

    var page = 1;
    var search = "";


    load(page,search);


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
        url:  "{{url('public/agama')}}/{{$agama}}/data_pilihan_doa"+ "?idJenisDoa=" + "{{$idJenisDoa}}" + "&page=" + page + "&search=" + search,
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
            $('#load_more').hide();    
            $('.shimmer').hide();  
            if(data.length == 0 && page == 1){
                document.getElementById("notfound_data").style.display = "block";
            }
            if(data.length == 0){
                $('#load_more').hide();    
                return;
            }else{
                $('#load_more').show();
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

    </script>

</body>

</html>