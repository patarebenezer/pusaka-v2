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
    
    <style>
        .page-item.active .page-link {
            z-index: 1;
            color: #fff;
            background: blue;
        }
    </style>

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
                                                <a href="{{ route('public.agama.'.$agama) }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25" stroke="#222222" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                &nbsp;&nbsp;
                                                 Pemberian Rekomendasi - {{ucwords($agama)}}
                                                </a>
                                            </div>
                                    </div>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item">
                                    <input type="text" id="cari" placeholder="Cari Rohaniawan Asing" onInput="changeSearch()">
                                    <span class="icon">
                                        <svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10 18C11.775 17.9996 13.4988 17.4054 14.897 16.312L19.293 20.708L20.707 19.294L16.311 14.898C17.405 13.4997 17.9996 11.7754 18 10C18 5.589 14.411 2 10 2C5.589 2 2 5.589 2 10C2 14.411 5.589 18 10 18ZM10 4C13.309 4 16 6.691 16 10C16 13.309 13.309 16 10 16C6.691 16 4 13.309 4 10C4 6.691 6.691 4 10 4Z" fill="#42CAB4"/>
                                        </svg>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->


            <div class="section-gap-top-190 ph-15px">

                <table class="table table-striped table-bordered text-nowrap w-100 table-responsive" id="dataTable">
                    
                    <thead style="background:#6370E7;color:#FFFFFF;">
                        <th width="5%">#</th>
                        <th>Nama </th>
                        <th>Lembaga</th>
                        <th>Warga Negara</th>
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


    <script>

    var search = "";
    let timeoutID = null;


    let table = $('#dataTable').DataTable({
        processing: true,
        autoWidth: false,
        serverside: true,
        searching: false,
        bLengthChange: false,
        ajax: {
            url: "{{url('public/agama')}}/{{$agama}}/pemberian_rekomendasi_rohaniawan_asing/data"+  "?search=" + search ,
            data: function (d) {
            }
        },
        columns: [
            {data: 'DT_RowIndex', searchable: false, sortable: false},
            {data: 'nama_rohaniwan'},
            {data: 'lembaga_sponsor'},
            {data: 'warga_negara'}
        ]    
    });

    /**
     * Funtion to search data  reload table ajax with data search.
    */
    function changeSearch() {
        var s = document.getElementById("cari").value;
        search = s;
        clearTimeout(timeoutID);
        timeoutID = setTimeout(() => table.ajax.url("{{url('public/agama')}}/{{$agama}}/pemberian_rekomendasi_rohaniawan_asing/data"+"?search=" + search ).load(), 500);
    }


    
    </script>

</body>

</html>