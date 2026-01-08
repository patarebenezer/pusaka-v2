<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<style>
    .bandage {
        display: inline-block;
        padding: 0.25em 0.4em;
        font-size: 75%;
        font-weight: 700;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        background-color: #EAEAEA;
        width: auto;
    }

    .bandage-rounded {
        padding-right: 0.6em;
        padding-left: 0.6em;
        border-radius: 10rem;
    }

    .bandage-green {
        background-color: #42CAB4 !important;
        color: white;
    }

    .bandage-outline-green {
        border: 1px solid #42CAB4;
        background-color: white;
        color: #42CAB4;
    }

    .profile-image-berita {
        width: 25px;
        height: 25px;
        border-radius: 100px;
    }

    .normal{
        font-size: 16px;
        line-height: 20px;
    }

    p{
        margin-top:8px;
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
                                            <a href="{{ route('public.list_berita') }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                {{ Str::substr($title, 0, 30) }}...
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- End Navbar Area -->
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->


            <div class="section-gap-top-70 ph-15px" style="padding-bottom: 20px">

                <div class="container">
                    {{-- Category --}}
                    <span class="bandage bandage-rounded bandage-green">{{ $berita->data->category->name }}</span>

                    {{-- Title --}}
                    <p style="font-weight: bold; font-size: 18px; margin-top: 5px">
                        {{ $berita->data->title }}
                    </p>

                    {{-- Author --}}
                    @foreach ($berita->data->authors as $item)
                        @if ($loop->first)
                            <div style="display: flex; margin-top: 10px">
                                @if ($item->type == 'Kontributor')
                                    <img src="{{ $item->avatar }}"
                                        alt="author_image_{{ $berita->data->id }}" class="profile-image-berita">
                                    <p style="margin-left: 10px; font-size: 12px; margin-top: 4px; font-weight: 600">
                                        {{ $item->name }}
                                    </p>
                                @endif
                                <p style="font-size: 12px; margin-top: 4px; font-weight: 600; color: #A9A9A9">
                                    {{ $berita->data->published_at }}</p>
                            </div>
                        @endif
                    @endforeach

                    {{-- Image --}}
                    <img src="{{ $berita->data->image->medium }}"
                        alt="content_image_{{ $berita->data->id }}"
                        style="width: 100%; border-radius: 5px; margin-top: 10px">

                    {{-- Content --}}
                    <div style="margin-top: 10px; text-align: justify">
                        {!! $berita->data->content !!}
                    </div>

                    {{-- Keyword --}}
                    <div style="display: flex; margin-top: 30px; flex-wrap: wrap;">
                        @foreach ($berita->data->tags as $item)
                            <span class="bandage bandage-rounded bandage-outline-green"
                                style="width: auto; margin-right: 5px; margin-bottom: 10px">{{ $item }}</span>
                        @endforeach
                    </div>

                    {{-- Artikel Terkait --}}
                    <div style="margin-top: 20px">
                        <p style="font-size: 14px; font-weight: bold"><span style="color: #959595">Artikel
                                Terkait,</span>
                            {{ $berita->data->title }}</p>

                        {{-- Slider --}}
                        {{-- <div class="hero-area hero-area--style-2 hero-slider-active" style="margin-top: 20px">
                            <div class="swiper">
                                <!-- Additional required wrapper -->
                                <div class="swiper-wrapper">
                                    @if ($berita->data->jumlah_linkage > 0)
                                        @foreach ($berita->data->linkage as $k)
                                            <!-- Slides -->
                                            <div class="swiper-slide"
                                                style="background-color: #F6F6F6; border-radius: 5px; padding: 15px">
                                                <a href="{{ route('public.detail_berita', $k->id) }}"
                                                    aria-label="berita agama {{ $k->id }}">
                                                    <div style="display: flex">
                                                        @if (isset($k->image))
                                                            <img class="image"
                                                                alt="https://cdn.kemenag.go.id/storage/posts/16_9/mid/{{ $k->image->full->url }}"
                                                                src="https://cdn.kemenag.go.id/storage/posts/16_9/mid/{{ $k->image->full->url }}"
                                                                style="width: 100px; height: 100px; border-radius: 5px"
                                                                class="lazyload" />
                                                        @endif
                                                        <div style="margin-left: 10px">
                                                            <span class="bandage bandage-rounded bandage-green"
                                                                style="margin-bottom: 5px">{{ $k->category->name }}</span>
                                                            <p style="font-size: 12px; font-weight: bold;">
                                                                {{ $k->title }}.</p>
                                                            <p style="font-size: 10px; margin-top: -5px">
                                                                {{ $k->date }}</p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>

        </div>

    </main>

    @include('mobile.partials.js')

</body>

</html>
