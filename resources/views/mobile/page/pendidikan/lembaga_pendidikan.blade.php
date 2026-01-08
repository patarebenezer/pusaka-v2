<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body>  
    
    <!-- Data table css -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link href="{{ asset('sparic') }}/assets/css/style.css" rel="stylesheet" />
	<link href="{{ asset('sparic') }}/assets/plugins/datatable/dataTables.bootstrap4.min.css" rel="stylesheet" />
	<link href="{{ asset('sparic') }}/assets/plugins/datatable/css/buttons.bootstrap4.min.css"  rel="stylesheet">
	<link href="{{ asset('sparic') }}/plugins/datatable/responsivebootstrap4.min.css" rel="stylesheet" />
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
                                            <a href="{{ route('public.pendidikan.menu_lembaga_pendidikan') }}">
                                            <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25" stroke="#222222" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            &nbsp;&nbsp;
                                             Lembaga Pendidikan - {{ ucwords($agama) }}
                                            </a>
                                        </div>
                                </div>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                        <li class="single-form-item">
                                            <input type="text" id="cari" placeholder="Cari Lembaga Pendidikan" oninput="changeSearch()">
                                            <span class="icon">
                                                <svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M10 18C11.775 17.9996 13.4988 17.4054 14.897 16.312L19.293 20.708L20.707 19.294L16.311 14.898C17.405 13.4997 17.9996 11.7754 18 10C18 5.589 14.411 2 10 2C5.589 2 2 5.589 2 10C2 14.411 5.589 18 10 18ZM10 4C13.309 4 16 6.691 16 10C16 13.309 13.309 16 10 16C6.691 16 4 13.309 4 10C4 6.691 6.691 4 10 4Z" fill="#42CAB4"/>
                                                </svg>
                                            </span>
                                        </li>
                            </ul>

                            <div class="between-input-select section-gap-top-15">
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

                            <div class="section-gap-top-15">
                                <select class="between-input-item-select"  style="width: 100%;padding-top:10px;" id="jenjang-dropdown">
                                        <option value="">Pilih Jenjang Pendidikan</option>
                                        <option value="TK">TK</option>
                                        <option value="SD">SD</option>
                                        <option value="SMP">SMP</option>
                                        <option value="SMA">SMA</option>
                                </select>
                            </div>
                            
                        </div>
                    </div>
                <!-- End Navbar Area -->
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->

           
           <div class="section-gap-top-260 ph-15px">

            <table class="table table-striped table-bordered text-nowrap w-100 table-responsive" id="dataTable">
                 
                 <thead style="background:#6370E7;color:#FFFFFF;">
                     <th width="5%">#</th>
                     <th>NPSN</th>
                     <th>Nama Lembaga</th>
                 </thead>

                 <tbody></tbody>
             </table>
               
            </div>

        </div>

    </main>

    @include('mobile.partials.js')

      <!-- INTERNAL Data tables -->
	<script src="{{ asset('sparic') }}/assets/plugins/datatable/js/jquery.dataTables.js"></script>
	<script src="{{ asset('sparic') }}/assets/plugins/datatable/js/dataTables.bootstrap4.js"></script>
	<script src="{{ asset('sparic') }}/assets/plugins/datatable/dataTables.responsive.min.js"></script>
	<script src="{{ asset('sparic') }}/assets/plugins/datatable/responsive.bootstrap4.min.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // In your Javascript (external .js resource or <script> tag)
        $(document).ready(function() {
            $('.between-input-item-select').select2();
        });
    </script>

    <script>

         var search = "";
         var provinsi_id = "";
         var kabupaten_id = "";
         var jenjang = "";

          let table = $('#dataTable').DataTable({
                processing: true,
                autoWidth: false,
                serverside: true,
                searching: false,
                bLengthChange: false,
                ajax: {
                    url: "{{url('public/lembaga_pendidikan')}}/{{$agama}}/data"+  "?search=" + search + provinsi_id + kabupaten_id + jenjang,
                    data: function (d) {

                    }
                },
                columns: [
                    {data: 'DT_RowIndex', searchable: false, sortable: false},
                    {data: 'npsn'},
                    {data: 'nama_lembaga'}
                ]    
            });


         $(document).ready(function() {
            
            $('#provinsi-dropdown').on('change', function() {
                $(".results").html("");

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

                table.ajax.url("{{url('public/lembaga_pendidikan')}}/{{$agama}}/data" + "?search=" + search  + provinsi_id + kabupaten_id + jenjang).load();

                
            });    
            
            $('#kabupaten-dropdown').on('change', function() {
                $(".results").html("");
                if(this.value!=""){
                    kabupaten_id = "&kabupaten_id=" + this.value;
                }else{
                    kabupaten_id = "";
                }
                table.ajax.url("{{url('public/lembaga_pendidikan')}}/{{$agama}}/data" + "?search=" + search  + provinsi_id + kabupaten_id + jenjang).load();
            });

            $('#jenjang-dropdown').on('change', function() {
                $(".results").html("");
                if(this.value!=""){
                    jenjang = "&jenjang=" + this.value;
                }else{
                    jenjang = "";
                }
                table.ajax.url("{{url('public/lembaga_pendidikan')}}/{{$agama}}/data" + "?search=" + search  + provinsi_id + kabupaten_id + jenjang).load();
            });

        });

        function changeSearch() {
            $(".results").html("");
            var s = document.getElementById("cari").value;
            search = s;
            table.ajax.url("{{url('public/lembaga_pendidikan')}}/{{$agama}}/data" + "?search=" + search  + provinsi_id + kabupaten_id).load();
        }

    </script>

</body>

</html>