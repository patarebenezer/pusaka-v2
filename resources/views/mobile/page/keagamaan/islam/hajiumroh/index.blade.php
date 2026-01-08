<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<style>
    .single-form-item input {
        padding: 18px 20px 18px 20px !important;
        text-align: center;
    }
</style>

<body>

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
                                            <a href="{{ url()->previous() }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                {{ $title }}
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                            @if (Request::path() == 'public/agama/islam/haji/pelunasan')
                                <div
                                    style="margin-top: 20px; background-color: #B6F3E9; padding: 10px; border-radius: 5px;">
                                    <p style="font-weight: bold; margin-bottom: 5px">
                                        Pemberitahuan!
                                    </p>
                                    <p>
                                        Cek pelunasan hanya bisa dilakukan setelah terbitnya keputusan ditjen tentang
                                        jemaah berhak melunasi pada tahun berjalan.
                                    </p>
                                </div>
                            @endif
                            <form action="{{ route('public.agama.islam.haji.cek_nomor_porsi') }}"
                                class="default-form-wrapper ection-gap-top-15" method="post">
                                @csrf
                                <ul class="default-form-list">
                                    <input type="hidden" name="jenis" value="{{ $jenis }}">
                                    <li class="single-form-item">
                                        <input class="" type="text" name="nomor_porsi" id="nomor_porsi"
                                            placeholder="Nomor Porsi">
                                    </li>
                                </ul>

                                <button onclick="submitForm(this.form, this)"
                                    class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-maya-green-costume text-center"
                                    style="margin-top:20px;width:100%;">Cari Nomor Porsi</button>
                            </form>
                        </div>
                    </div>

                    <!-- End Navbar Area -->
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->
            <div class="section-gap-top-200 ph-15px">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1"
                    style="display: none;">
                <div align="center" style="vertical-align: middle;height:100%;display: none;" id="404">
                    <img width="230" height="230"
                        src="{{ asset('mobile') }}/assets/images/img_data_notfound2.svg" alt=""
                        style="margin-top:10px">
                </div>
                <div class="results"></div>
            </div>
        </div>
    </main>

    @include('mobile.partials.js')
    <script>
        function submitForm(originalForm, selector = "") {
            let oldValue = `<i class="fas fa-upload mr-2"></i> ` + $(selector).text();
            $(selector)
                .html(`<i class="fas fa-spinner fa-spin mr-2"></i> Loading...`)
                .attr('disabled', true);
            document.getElementById('404').style.display = 'none';
            $('.results').html('');

            $.post({
                    url: $(originalForm).attr('action'),
                    data: new FormData(originalForm),
                    dataType: 'json',
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $('.shimmer').show();
                    }
                })
                .done(response => {
                    $(selector).html(oldValue).attr('disabled', false);
                    $('.shimmer').hide();
                    $('.results').html(response.data);
                })
                .fail(errors => {
                    $(selector).html(oldValue).attr('disabled', false);
                    $('.shimmer').hide();
                    document.getElementById('404').style.display = '';
                    return;
                });
        }
    </script>
</body>

</html>
