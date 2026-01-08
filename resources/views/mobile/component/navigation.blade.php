        <div class="user-event-section">
            <!-- Start User Event Area -->
            <div class="col pos-relative tambahan-menu-bottom">

                <div class="user-event-area">
                    <div class="user-event user-event--merging">
                        {{-- <a href="https://api.whatsapp.com/send?phone=+6281110683146&text=Halo%20admin%20,%20Ada%20yang%20ingin%20saya%20tanyakan"
                            class="event-btn-link" align="center"><img alt="img_live_agent"
                                src="{{ asset('mobile') }}/assets/images/icons/ic_live_agent.svg"><br>
                            <span class="text"> Live Agent </span>
                        </a> --}}
                        <a href="{{ route('public.kalender_hari_besar') }}" class="event-btn-link" align="center"><img
                                alt="img_kalender"
                                src="{{ asset('mobile') }}/assets/images/icons/ic_calendar_keagamaan.svg"
                                style="width: 32px height: 32px;"><br>
                            <span class="text"> Kalender </span>
                        </a>
                        <a href="{{ route('public.list_berita') }}" class="event-btn-link" align="center"><img
                                alt="img_berita" src="{{ asset('mobile') }}/assets/images/icons/ic_berita.svg"
                                style="width: 32px height: 32px;"><br>
                            <span class="text"> Berita </span>
                        </a>
                        <a href="{{ Auth::guest() ? route('public.login') : route('profile.profile') }}"
                            class="event-btn-link" align="center"><img alt="img_profile"
                                src="{{ asset('mobile') }}/assets/images/icons/ic_login.svg"
                                style="width: 32px height: 32px;"><br>
                            <span class="text">
                                @if (Auth::guest())
                                    Login
                                @else
                                    Profile
                                @endif
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <!-- End User Event Area -->
        </div>
