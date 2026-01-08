
@if(Route::is('direktorat.daftar_sebaran_ponpes') || Route::is('direktorat.daftar_lembaga') || Route::is('direktorat.profile_ponpes')  )
<div class=" header-style-1 d-flex justify-content-center py-5  rounded-3"   style=" border-radius: 10px;">
@else
<div class=" header-style-1 d-flex justify-content-center py-5  rounded-3"  style=" border-radius: 10px;">

@endif

<div class="pr-3 pl-3  mx-3  "
style="width:  95%; background-image: url({{ asset('asset_direktorat/img/background-map.png') }}); background-size: cover ; background-position: center;  ">

<div class=" header  d-lg-flex p-3   w-100"
    style="margin-top: 40px; border-radius: 8px; z-index: 2;  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);"
    >
    <div class="container">
        <div class="row align-items-center ">
            <div class="col-lg order-lg-first m-2">
                <ul class="nav nav-tabs border-0 justify-content-center flex-column flex-lg-row">
                    <li class="nav-item  mt-2 mx-5">
                        <a href="{{ route('direktorat.kelembagaan') }}"
                            class=" {{ request()->is('direktorat/kelembagaan*') ? 'text-success font-weight-bold' : 'text-dark font-weight500' }}">Kelembagaan</a>
                    </li>
                    <li class="nav-item  mt-2 mx-5">
                        <a href="{{ route('direktorat.asatidz') }}"
                        class=" {{ request()->is('direktorat/asatidz*') ? 'text-success font-weight-bold' : 'text-dark font-weight500' }}">Asatidz</a>
                    </li>
                    <li class="nav-item  mt-2 mx-5">
                        <a href="{{ route('direktorat.santri') }}"
                            class=" {{ request()->is('direktorat/santri*') ? 'text-success font-weight-bold' : 'text-dark font-weight500' }}">Santri</a>
                    </li>
                    <li class="nav-item  mt-2 mx-5">
                        <a href="{{ route('direktorat.kurikulum') }}"
                            class="{{ request()->is('direktorat/kurikulum*') ? 'text-success font-weight-bold' : 'text-dark font-weight500' }}">Kurikulum</a>
                    </li>
                    <li class="nav-item  mt-2 mx-5">
                        <a href="/test"
                            class="text-dark font-weight500">Beasiswa & Bantuan</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
    @if(Route::is('direktorat.daftar_sebaran_ponpes') || Route::is('direktorat.daftar_lembaga') || Route::is('direktorat.profile_ponpes') )

    @else
    {{-- <div id="container-map">

    </div> --}}
    @endif

</div>
</div>
