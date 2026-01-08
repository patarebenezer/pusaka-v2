<div class="tabs-navbar-top">
    <div class="catagories-area">
        <div class="catagories-nav-2">
            <!-- Slider main container -->
            <div style="display: flex;flex-wrap: wrap; justify-content: center;">
                <!-- Slides -->
                <div class="($title=='home_keagamaan') ? tabs-menu-top-active : tabs-menu-top ">
                    <a href="{{ route('public.keagamaan') }}" aria-label="keagamaan"
                        class="@if ($title == 'home_keagamaan') btn-active @else btn btn-2 @endif">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M6.5625 1.31249C5.84281 1.31249 5.25 1.9053 5.25 2.62499L5.257 2.55324L4.82606 5.13887L3.99919 7.40162C3.98344 7.42218 3.96462 7.43749 3.9375 7.43749H3.5V6.99999H1.3125V12.6875H3.5V11.375H5.21762C5.93687 11.375 6.58481 11.0263 7 10.4847C7.41563 11.0263 8.06312 11.375 8.78237 11.375H10.5V12.6875H12.6875V6.99999H10.5V7.43749H10.0625C10.0349 7.43749 10.0166 7.42218 10.0013 7.40162L9.17394 5.13887L8.743 2.55324L8.75 2.62499C8.75 1.9053 8.15719 1.31249 7.4375 1.31249C7.28875 1.31249 7.1365 1.34137 7 1.4118C6.86408 1.34454 6.71414 1.3105 6.5625 1.31249ZM6.54719 2.19449C6.55594 2.25749 6.5625 2.40099 6.5625 2.62499V9.37912C6.50519 9.69392 6.33914 9.9786 6.09334 10.1835C5.84754 10.3883 5.5376 10.5003 5.21762 10.5H3.5V8.31249H3.9375C4.10673 8.31224 4.27288 8.26718 4.41904 8.18188C4.56521 8.09658 4.68617 7.97409 4.76963 7.82687L4.78713 7.79449L5.67394 5.36112L6.125 2.66087V2.62499C6.125 2.38437 6.30963 2.2028 6.54719 2.19449ZM7.45281 2.19449C7.69037 2.20324 7.875 2.38393 7.875 2.62499V2.66087L8.32606 5.36112L9.21331 7.79449L9.23037 7.8273C9.31392 7.97441 9.43492 8.09679 9.58107 8.18201C9.72722 8.26723 9.89332 8.31224 10.0625 8.31249H10.5V10.5H8.78237C8.46234 10.5003 8.15235 10.3882 7.90654 10.1833C7.66073 9.97834 7.49472 9.69356 7.4375 9.37868V2.62499C7.4375 2.40099 7.4445 2.25749 7.45281 2.19449ZM2.1875 7.87499H2.625V11.8125H2.1875V7.87499ZM11.375 7.87499H11.8125V11.8125H11.375V7.87499Z"
                                fill="@if ($title == 'home_keagamaan') #171717 @elseif($title == 'home_internal') #FFF @else #2C2C2C @endif" />
                        </svg>&nbsp;
                        <span class="text-tabs-top" @if ($title == 'home_internal') style="color:white;" @endif>
                            Keagamaan </span>
                    </a>
                </div>
                <div class="($title=='home_pendidikan') ? tabs-menu-top-active : tabs-menu-top">
                    <a href="{{ route('public.pendidikan') }}" aria-label="pendidikan"
                        class="@if ($title == 'home_pendidikan') btn-active @elseif ($title == 'Registered Profile') btn btn-2 @else btn btn-2 @endif">
                        <svg width="13" height="12" viewBox="0 0 13 12" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M11.9688 7.09375V4.25L6.5 1.40625L1.03125 4.25L6.5 7.09375L9.34375 5.78125V8.84375C9.34375 9.71875 8.03125 10.5938 6.5 10.5938C4.96875 10.5938 3.65625 9.71875 3.65625 8.84375V5.78125"
                                stroke="@if ($title == 'home_pendidikan') #171717 @elseif($title == 'home_internal') #fff @else #2C2C2C @endif"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>&nbsp;
                        <span class="text-tabs-top" @if ($title == 'home_internal') style="color:#fff;" @endif>
                            Pendidikan </span>
                    </a>
                </div>
                <div class="($title=='Registered Profile' || 'Profile') ? tabs-menu-top-active : tabs-menu-top">
                    <a href="{{ url('profile') }}" aria-label="internal"
                        class="@if ($title == 'Registered Profile' || $title == 'Profile') btn-active @elseif ($title == 'home_pendidikan') btn btn-2 @else btn btn-2 @endif">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M10.0833 2.5H8.33333V1.91667C8.33333 1.60725 8.21041 1.3105 7.99162 1.09171C7.77283 0.872916 7.47608 0.75 7.16666 0.75H4.83333C4.52391 0.75 4.22717 0.872916 4.00837 1.09171C3.78958 1.3105 3.66666 1.60725 3.66666 1.91667V2.5H1.91666C1.45254 2.5 1.00742 2.68437 0.679227 3.01256C0.351039 3.34075 0.166664 3.78587 0.166664 4.25V9.5C0.166664 9.96413 0.351039 10.4092 0.679227 10.7374C1.00742 11.0656 1.45254 11.25 1.91666 11.25H10.0833C10.5475 11.25 10.9926 11.0656 11.3208 10.7374C11.649 10.4092 11.8333 9.96413 11.8333 9.5V4.25C11.8333 3.78587 11.649 3.34075 11.3208 3.01256C10.9926 2.68437 10.5475 2.5 10.0833 2.5ZM4.83333 1.91667H7.16666V2.5H4.83333V1.91667ZM10.6667 9.5C10.6667 9.65471 10.6052 9.80308 10.4958 9.91248C10.3864 10.0219 10.238 10.0833 10.0833 10.0833H1.91666C1.76195 10.0833 1.61358 10.0219 1.50419 9.91248C1.39479 9.80308 1.33333 9.65471 1.33333 9.5V6.2275L4.06333 7.16667C4.12527 7.17507 4.18806 7.17507 4.25 7.16667H7.75C7.81326 7.1655 7.87606 7.15568 7.93666 7.1375L10.6667 6.2275V9.5ZM10.6667 4.99667L7.65666 6H4.34333L1.33333 4.99667V4.25C1.33333 4.09529 1.39479 3.94692 1.50419 3.83752C1.61358 3.72812 1.76195 3.66667 1.91666 3.66667H10.0833C10.238 3.66667 10.3864 3.72812 10.4958 3.83752C10.6052 3.94692 10.6667 4.09529 10.6667 4.25V4.99667Z"
                                fill="@if ($title == 'home_internal') #171717 @else #2C2C2C @endif" />
                        </svg>&nbsp;
                        <span class="text-tabs-top" @if ($title == 'home_internal') style="color:#fff;" @endif>
                            Internal
                        </span>
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
