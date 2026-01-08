<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Laporan Kerja</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            text-align: justify;
        }

        @font-face {
            font-family: 'Monotype Corsiva';
            src: url("{{ base_path('/public/fonts/Monotype Corsiva.ttf') }}");
        }

        @font-face {
            font-family: 'bookman old style';
            font-style: normal;
            font-weight: normal;
            src: url("{{ base_path('/public/fonts/bookman old style.ttf') }}");
        }

        @font-face {
            font-family: 'bookman old style';
            font-style: normal;
            font-weight: bold;
            src: url("{{ base_path('/public/fonts/bookman old style bold.ttf') }}");
        }

        body {
            font-family: 'bookman old style, Arial, Helvetica, sans-serif';
            margin-top: 1.8cm;
            margin-left: 2.1cm;
            margin-right: 2.1cm;
            line-height: 100%;
        }

        strong {
            font-family: 'bookman old style, Arial, Helvetica, sans-serif';
        }

        .text-center {
            text-align: center !important;
        }

        p,
        td,
        ol>li,
        ul>li {
            font-size: 12pt;
            margin-top: 0rem;
        }

        .text-sm {
            font-size: 8pt;
        }

        .page-break-always {
            page-break-after: always;
        }

        .page-break-never {
            page-break-after: never;
        }

        .kan-image {
            position: fixed;
            bottom: 1.5cm;
            left: 2.1cm;
            right: 0px;
            height: 50px;
        }

        footer {
            position: fixed;
            bottom: 10px;
            left: 0px;
            right: 0px;
            height: 50px;
            text-align: center;
            margin-left: 2.1cm;
            margin-right: 2.1cm;
        }

        .col-image {
            float: left;
            width: 5%;
            padding: 10px;
            height: 300px;
        }

        .col-text {
            float: left;
            width: 95%;
            padding: 10px;
            height: 300px;
        }

        .row:after {
            content: "";
            display: table;
            clear: both;
        }

        table, td, th {  
        border: 1px solid #ddd;
        text-align: left;
        }

        table {
        border-collapse: collapse;
        width: 100%;
        }

        th, td {
        padding: 15px;
        }
    </style>
</head>

<body>
        <section class="header" style="margin-top: -20px">
                <h3>Laporan Kerja</h3>
                <table style="margin-top: 20px">
                    <tr>
                        <td>Nama</td>
                        <td>{{($dataProfile!=null) ? $dataProfile->NAMA : '-' }}</td>
                    </tr>
                    <tr>
                        <td>NIP</td>
                        <td>{{($dataProfile!=null) ? $dataProfile->NIP_BARU : '-' }}</td>
                    </tr>
                    <tr>
                        <td>Level Jabatan</td>
                        <td>{{($dataProfile!=null) ? $dataProfile->LEVEL_JABATAN : '-' }}</td>
                    </tr>
                    <tr>
                        <td>Pangkat</td>
                        <td>{{($dataProfile!=null) ? $dataProfile->PANGKAT : '-' }}</td>
                    </tr>
                    <tr>
                        <td>Golongan Ruang</td>
                        <td>{{($dataProfile!=null) ? $dataProfile->GOL_RUANG : '-' }}</td>
                    </tr>
                </table>

                <div style="margin-top: 20px">
                    <p>Tanggal dicetak : {{$today}}</p>
                </div>
        </section>

        <section class="content">

             <table style="margin-top: 20px">
                    <thead>
                        <tr>
                            <td>No.</td>
                            <td>Kegiatan</td>
                            <td>Pekerjaan</td>
                            <td>Tanggal</td>
                        </tr>
                    </thead>
                   <tbody>
                        @if(count($filter)>0)
                            <?php $no=1;?>
                            @foreach($filter as $k)
                            <tr>
                                <td>{{$no++}}</td>
                                <td>{{$k->kegiatan}}</td>
                                <td>{{$k->output}}</td>
                                <td>{{$k->tanggal}}</td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="3">Data tidak ditemukan</td>
                            </tr>
                        @endif
                   </tbody>
                </table>


        </section>
</body>

</html>
