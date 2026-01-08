<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <main class="main-wrapper">

        <div class="container">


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
                                            <a href="{{ route('public.halal') }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                Cek Sertifikat Halal
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            </ul>

                            <ul class="default-form-list section-gap-top-25 ">
                                <li class="single-form-item-v2">
                                    <input type="text" id="nomor_sertifikat" placeholder="Masukkan Nomor">
                                </li>
                            </ul>


                            <ul class="default-form-list" style="padding-bottom:20px;">
                                <li class="single-form-item">
                                    <button href="index.html"
                                        class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-maya-green-costume text-center"
                                        style="margin-top:20px;width:100%;" onclick="cekNomor()">Cek Nomor</button>
                                </li>
                            </ul>

                        </div>
                    </div>

                    <!-- End Navbar Area -->
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->


            <div class="section-gap-top-260 ph-15px">


                <div id="results"></div>

                <div align="center" style="display:none;margin-bottom:40px;" id="loading_more">
                    <img src="https://tenor.com/view/loading-gif-12709366.gif" style="width:60px;height:60px;" />
                </div>

                <div class="alert-danger section-gap-top-15" style="vertical-align: middle;height:100%;display:none;"
                    id="notfound_data">
                    <svg width="16" height="15" viewBox="0 0 16 15" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8 13.5C9.5913 13.5 11.1174 12.8679 12.2426 11.7426C13.3679 10.6174 14 9.0913 14 7.5C14 5.9087 13.3679 4.38258 12.2426 3.25736C11.1174 2.13214 9.5913 1.5 8 1.5C6.4087 1.5 4.88258 2.13214 3.75736 3.25736C2.63214 4.38258 2 5.9087 2 7.5C2 9.0913 2.63214 10.6174 3.75736 11.7426C4.88258 12.8679 6.4087 13.5 8 13.5ZM8 15C3.85775 15 0.5 11.6423 0.5 7.5C0.5 3.35775 3.85775 0 8 0C12.1423 0 15.5 3.35775 15.5 7.5C15.5 11.6423 12.1423 15 8 15ZM7.25 10.5H8.75V12H7.25V10.5ZM7.25 3H8.75V9H7.25V3Z"
                            fill="#EB5757" />
                    </svg>&nbsp;&nbsp;
                    Tidak ada Produk yang ditemukan
                </div>

            </div>

        </div>

    </main>

    @include('mobile.partials.js')

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // In your Javascript (external .js resource or <script> tag)
        $(document).ready(function() {
            $('.between-input-item-select').select2();
        });


        /**
         * Funtion to search data resend load function with data nomor.
         */
        function cekNomor() {
            $("#results").html("");
            var nomor = document.getElementById("nomor_sertifikat").value;
            if (nomor == "") {
                alert("Nomor Harus Di Isi");
                return;
            }
            load(nomor);
        }

        /**
         * Funtion to send ajax method get to get data , response append to id results
         * 
         * @param {number} nomor
         */
        function load(nomor) {
            $.ajax({
                    url: "{{ url('public/data_sertifikat_halal') }}" + "?nomor=" + nomor,
                    type: "get",
                    datatype: "html",
                    beforeSend: function() {
                        $('#loading_more').show();
                    }
                })
                .done(function(data) {
                    console.log(data);
                    $('#loading_more').hide();

                    if (data.length == 0) {
                        $('#notfound_data').hide();
                    } else {
                        $('#notfound_data').hide();
                        $("#results").append(data);
                    }
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    document.getElementById("notfound_data").style.display = "block";
                    alert('No response from server');
                });
        }
    </script>

</body>

</html>
