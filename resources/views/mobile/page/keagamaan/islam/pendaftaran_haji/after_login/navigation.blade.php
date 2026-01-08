<div class="user-event-section">
    <!-- Start User Event Area -->
    <div class="col pos-relative tambahan-menu-bottom">

        <div class="user-event-area">
            <div class="user-event user-event--merging" style="background-color: #2B8BE9;">
                @if (session()->has('pendaftaran_haji.token'))
                <a href="{{ route('public.pendaftaran_haji.list_akun') }}" align="center" style="font-size: 12px; color: white;">
                    <img
                        src="{{ asset('mobile') }}/assets/images/icons/ic_logout.svg"><br>
                    <span class="text">
                        Kembali
                    </span>
                </a>
                @endif
            </div>
        </div>
    </div>
    <!-- End User Event Area -->
</div>

