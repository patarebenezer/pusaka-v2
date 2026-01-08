<ul class="side-menu toggle-menu">
    <li class="slide">
        <a class="side-menu__item"  data-toggle="slide" href="{{ route('satker.dashboard') }}"><i class="side-menu__icon typcn typcn typcn-device-desktop"></i><span class="side-menu__label">Dashboard</span></a>
    </li>
    <li class="slide">
        <a class="side-menu__item @yield('menu_beasiswa')"  data-toggle="slide" href="{{ config('services.bantuan.url')  . generateTokenBantuan() }}" target="_blank"><i class="side-menu__icon typcn typcn-th-large-outline"></i><span class="side-menu__label">Bantuan</span></a>
    </li>
    <li class="slide">
        <a class="side-menu__item @yield('menu_beasiswa')"  data-toggle="slide" href="{{ route('beasiswa.index') }}"><i class="side-menu__icon typcn typcn typcn-group"></i><span class="side-menu__label">Beasiswa</span></a>
    </li>
    <li class="slide">
        <a class="side-menu__item @yield('menu_pelatihan')"  data-toggle="slide" href="{{ route('pelatihan.index') }}"><i class="side-menu__icon typcn typcn typcn-group"></i><span class="side-menu__label">Pelatihan</span></a>
    </li>
</ul>
