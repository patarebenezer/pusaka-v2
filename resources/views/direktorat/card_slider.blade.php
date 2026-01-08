@push('css')
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
<style>
    .slide-container {
        max-width: 1110px;
        width: 100%;
        height: 300px;
        /* padding: 40px 0; */
    }

    .slide-content {
        margin: 0 40px;
        overflow: hidden;
        border-radius: 10px;
    }

    .card {
        border-radius: 10px;
        background-color: #F4FAF9;
        transition: 0.2s;
        border: none;
    }

    .card:hover {
        width: 250px;
        background-color: #FFF;
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    }

    .image-content,
    .card-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 10px 14px;
    }

    .image-content {
        position: relative;
        row-gap: 5px;
        padding: 25px 0;
    }


    .name {
        font-size: 18px;
        font-weight: 500;
        color: #333;
    }

    .description {
        font-size: 14px;
        color: #707070;
        text-align: start;
        font-weight: 400;
    }


    .swiper-navBtn {
        color: #ffffff;
        font-weight: bold;
        transition: color 0.3s ease;
    }

    .swiper-navBtn:hover {
        color: #ffffff;
        font-weight: bold;
    }

    .swiper-navBtn::before,
    .swiper-navBtn::after {
        font-size: 10px;
    }

    .swiper-button-next {
        right: 0;
        border-radius: 40px;
        width: 30px;
        height: 30px;
        background-color: #109657;
    }

    .swiper-button-next:hover {
        background-color: #1bc274;

    }

    .swiper-button-prev {
        left: 0;
        border-radius: 50px;
        width: 30px;
        height: 30px;
        background-color: #109657;
    }

    .swiper-button-prev:hover {
        background-color: #1bc274;

    }

    .swiper-pagination-bullet {
        background-color: #1bc274;
        opacity: 1;
    }

    .swiper-pagination-bullet-active {
        background-color: #109657;
    }

    @media screen and (max-width: 1000px) {
        .slide-content {
            margin: 0 10px;
        }

        .swiper-navBtn {
            display: none;
        }
    }
</style>
@endpush

<div class="slide-container swiper">
    <div class="slide-content">
        <div class="card-wrapper swiper-wrapper">
            <div class="card swiper-slide ">
                <div class="card-image mt-3" style="width: 100px; height: 150px;">
                    <img src="{{ asset('asset_direktorat/img/Sitren2.png') }}" alt=".png"  class="mx-2 card-img">
                </div>
                <div class="card-content just" style="margin-top: -60px;">
                    {{-- <div class="col-12 ">
                        <h2 class="name mx-3 fw-bolder">Izop</h2>
                    </div> --}}
                    <div class="col-12 ">
                        <p class="description mx-3  justify-content-start">Lorem ipsum dolor sit amet consectetur
                            adipisicing elit. Architecto quod unde eos, modi aliquam repudiandae rerum  .</p>
                        <button class="mx-3 button btn btn-md  text-light" style="background-color: #17A051">Lebih
                            Lenkap &nbsp;&nbsp; <i class="fa-solid fa-angle-right"></i></button>
                    </div>
                </div>
            </div>
            <div class="card swiper-slide ">
                <div class="card-image mt-3" style="width: 100px; height: 150px;">
                    <img src="{{ asset('asset_direktorat/img/simba_pdpontren2.png') }}" alt=".png"  class="mx-2 card-img">
                </div>
                <div class="card-content just" style="margin-top: -60px;">
                    {{-- <div class="col-12 ">
                        <h2 class="name mx-3 fw-bolder">Bantuan</h2>
                    </div> --}}
                    <div class="col-12 ">
                        <p class="description mx-3  justify-content-start">Lorem ipsum dolor sit amet consectetur
                            adipisicing elit. Architecto quod unde eos, modi aliquam repudiandae rerum  .</p>
                        <button class="mx-3 button btn btn-md  text-light" style="background-color: #FDC62E">Lebih
                            Lenkap &nbsp;&nbsp; <i class="fa-solid fa-angle-right"></i></button>
                    </div>
                </div>
            </div>
            <div class="card swiper-slide ">
                <div class="card-image mt-3" style="width: 100px; height: 150px;">
                    <img src="{{ asset('asset_direktorat/img/ijop_pdma2.png') }}" alt=".png" class=" mx-2 card-img">
                </div>
                <div class="card-content just" style="margin-top: -60px;">
                    {{-- <div class="col-12 ">
                        <h2 class="name mx-3 fw-bolder">Ketenagaan</h2>
                    </div> --}}
                    <div class="col-12 ">
                        <p class="description mx-3  justify-content-start">Lorem ipsum dolor sit amet consectetur
                            adipisicing elit. Architecto quod unde eos, modi aliquam repudiandae rerum  .</p>
                        <button class="mx-3 button btn btn-md  text-light" style="background-color: #2D9CDB">Lebih
                            Lenkap &nbsp;&nbsp; <i class="fa-solid fa-angle-right"></i></button>
                    </div>
                </div>
            </div>
            <div class="card swiper-slide ">
                <div class="card-image mt-3" style="width: 100px; height: 150px;">
                    <img src="{{ asset('asset_direktorat/img/sikap2.png') }}" alt=".png" class=" mx-2 card-img">
                </div>
                <div class="card-content just" style="margin-top: -60px;">
                    {{-- <div class="col-12 ">
                        <h2 class="name mx-3 fw-bolder">Penjaminan Mutu</h2>
                    </div> --}}
                    <div class="col-12 ">
                        <p class="description mx-3  justify-content-start">Lorem ipsum dolor sit amet consectetur
                            adipisicing elit. Architecto quod unde eos, modi aliquam repudiandae rerum  .</p>
                        <button class="mx-3 button btn btn-md  text-light" style="background-color: #FBA040">Lebih
                            Lenkap &nbsp;&nbsp; <i class="fa-solid fa-angle-right"></i></button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="swiper-button-next swiper-navBtn"></div>
    <div class="swiper-button-prev swiper-navBtn"></div>
    <div class="swiper-pagination"></div>
</div>
@push('js')
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script type="text/javascript">
    var swiper = new Swiper(".slide-content", {
        slidesPerView: 4,
        spaceBetween: 25,
        loop: true,
        centerSlide: 'true',
        fade: 'true',
        grabCursor: 'true',
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
            dynamicBullets: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },

        breakpoints: {
            0: {
                slidesPerView: 1,
            },
            520: {
                slidesPerView: 2,
            },
            720: {
                slidesPerView: 3,
            },
            950: {
                slidesPerView: 4,
            }
        },
    });
</script>
@endpush
