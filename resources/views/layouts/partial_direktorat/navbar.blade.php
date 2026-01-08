<div class="top-header hor-topheader">
    <div class="app-header header d-flex" style="background-color: #03662D ">
        <div class="container">
            <div class="row d-flex justify-content-around" style="height: 80px;">
                <div class="col-3 ">

                </div>
                <div class="col-5 ">
                    <a  class="header-brand header-brand2 d-none d-lg-block  align-items-center justify-content-center"
                    href="index.html">
                    <img src="{{ asset('asset_direktorat/') }}/img/logoatas.png"
                        style=" margin-top: 1px; width: 280px; height: 79px;"
                        class="header-brand-img main-logo" alt="Sparic logo">
                </a>
                </div>
                <div class="col-3 d-flex mr-5 mt-2">
                    <a class="nav-link icon full-screen-link text-light " id="fullscreen-button">
                        <i class="fe fe-maximize-2"></i>
                    </a>
                    <div class="input-group mt-4 mr-3" >
                        <input type="text" class="form-control border-search-color-ponpes" style="height: 30px; border-right: none;" placeholder="Cari..">
                    </div>
                    <div class="btn-group  mb-2 mt-2" >
                        <a href="#" id="profile_dropdown"  class="bg-transparent border-0 dropdown-toggle" data-toggle="dropdown">
                            <img class="rounded-circle" style=" width: 40px; height: 40px;" src="{{ auth()->user()->direktorat->images != null ? url('/storage'.auth()->user()->direktorat->images) :  asset('asset_direktorat/icons/profile-direktorat.png') }}" alt="" class=" dropdown-toggle" data-toggle="dropdown" srcset="">
                            <i class="fa-solid fa-caret-down text-light"></i>
                        </a>
                        <ul class="dropdown-menu " style="width: 110px; border-radius: 8px;" role="menu">
                            <li>
                                <div class="row p-3 "> 
                                    <div class="col-4">
                                        <img class="rounded-circle" style=" width: 35px; height: 35px;" src="{{ auth()->user()->direktorat->images != null ? url('/storage'.auth()->user()->direktorat->images) :  asset('asset_direktorat/icons/profile-direktorat.png') }}" alt="" class=" dropdown-toggle" data-toggle="dropdown" srcset="">
                                    </div>
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="col-12">
                                                <span class="font-size16">Direktorat</span>
                                            </div>
                                            <div class="col-12" style="margin-top: -3px;">
                                                <a id="view_profile" href="{{ route('direktorat.profile') }}">View Profile</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                            <a style="cursor: pointer"
                            onclick="document.getElementById('form_logout').submit();" class="">
                                <div class="row "> 
                                    <div class="col-2">
                                        <i class="fa-solid fa-door-open" style="color: #105E30;"></i>
                                    </div>
                                    <div class="col-8">
                                        <span class="text-dark font-weight600 font-size15">Log out</span>
                                    </div>
                                </div>
                            </a>
                            </li>
                            <form action="{{route('logout')}}" method="POST" id="form_logout">
                                @csrf
                            </form>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>