{{-- CSS --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css"
    integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css"
    integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/font-awesome-animation@1.1.1/css/font-awesome-animation.min.css"
    integrity="sha256-fz3QUpW/OLPVUdMJQbwi0m4WWv/X9/ADhf4M/uhVAc8=" crossorigin="anonymous">
<link
    href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
    rel="stylesheet">
<link
    href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
    rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ion-rangeslider/2.3.1/css/ion.rangeSlider.min.css"
    integrity="sha512-NWCafukXClS6fKch6bSMl/WvPzZrD1OGMf1oMAnFYXSSKZ7hgeswls+r4SdK4bFJauVwmvFf7HlMwji2TsjROA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    .swal-modal {
        background-color: rgba(63, 255, 106, 0.69);
        border-radius: 10px;
    }
</style>

<!--Plugins JS-->
<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
<script src="{{ asset('mobile') }}/bundle/app.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/ion-rangeslider/2.3.1/js/ion.rangeSlider.min.js"
    integrity="sha512-kZsqvmw94Y8hyhwtWZJvDtobwQ9pLhF1DuIvcqSuracbRn6WJs1Ih+04fpH/8d1CFKysp7XA1tR0Aa2jKLTQUg=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js"
    integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/js/all.min.js"
    integrity="sha512-naukR7I+Nk6gp7p5TMA4ycgfxaZBJ7MO5iC3Fp6ySQyKFHOGfpkSZkYVWV5R7u7cfAicxanwYQ5D1e17EfJcMA=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js"
    integrity="sha512-q583ppKrCRc7N5O0n2nzUiJ+suUv7Et1JGels4bXOaMFQcamPk9HjdUknZuuFjBNs7tsMuadge5k9RzdmO+1GQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"
    integrity="sha512-3j3VU6WC5rPQB4Ld1jnLV7Kd5xr+cq9avvhwqzbH/taCRNURoeEpoPBK9pDyeukwSxwRPJ8fDgvYXd6SkaZ2TA=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.min.js"
    integrity="sha512-jNDtFf7qgU0eH/+Z42FG4fw3w7DM/9zbgNPe3wfJlCylVDTT3IgKW5r92Vy9IHa6U50vyMz5gRByIu4YIXFtaQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>

<script>
    $(document).ready(function() {
        $("#preloader").delay(100).fadeOut("slow");
        $("#status").fadeOut();

        $("a").click(function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            if (url == "#") {
                return window.location.href = url;
            }

            $("#preloader").show();
            $("#status").show();

            window.location.href = url

            setTimeout(function() {
                $("#preloader").fadeOut("slow");
            }, 8000)
        })
    });

    function filterFunction(that, event) {
        let container, input, filter, li, input_val;
        container = $(that).closest(".searchable");
        input_val = container.find("input").val().toUpperCase();
        if (["ArrowDown", "ArrowUp", "Enter"].indexOf(event.key) != -1) {
            keyControl(event, container);
        } else {
            li = container.find("ul li");
            li.each(function(i, obj) {
                if ($(this).text().toUpperCase().indexOf(input_val) > -1) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
            container.find("ul li").removeClass("selected");
            setTimeout(function() {
                container.find("ul li:visible").first().addClass("selected");
            }, 100);
        }
    }

    function keyControl(e, container) {
        if (e.key == "ArrowDown") {
            if (container.find("ul li").hasClass("selected")) {
                if (
                    container
                    .find("ul li:visible")
                    .index(container.find("ul li.selected")) +
                    1 <
                    container.find("ul li:visible").length
                ) {
                    container
                        .find("ul li.selected")
                        .removeClass("selected")
                        .nextAll()
                        .not('[style*="display: none"]')
                        .first()
                        .addClass("selected");
                }
            } else {
                container.find("ul li:first-child").addClass("selected");
            }
        } else if (e.key == "ArrowUp") {
            if (
                container.find("ul li:visible").index(container.find("ul li.selected")) >
                0
            ) {
                container
                    .find("ul li.selected")
                    .removeClass("selected")
                    .prevAll()
                    .not('[style*="display: none"]')
                    .first()
                    .addClass("selected");
            }
        } else if (e.key == "Enter") {
            container.find("input").val(container.find("ul li.selected").text()).blur();
            onSelect(container.find("ul li.selected").text());
        }
    }

    function onSelect(val) {}
    $(".searchable input").focus(function() {
        $(this).closest(".searchable").find("ul").show();
        $(this).closest(".searchable").find("ul li").show();
        $('.submit__btn').css({
            "display": "block"
        })
        $('.close__btn').css({
            "display": "block"
        })
        $('.search__btn').css({
            'display': "none"
        })
    });
    $(".searchable input").blur(function() {
        let that = this;
        setTimeout(function() {
            $(that).closest(".searchable").find("ul").hide();
            $('.search__btn').css({
                'display': "block"
            })
            $('.submit__btn').css({
                "display": "none"
            })
            $('.close__btn').css({
                "display": "none"
            })
        }, 300);
    });
    $('.search__btn').on("click", function() {
        $(this).closest(".searchable").find("input").val($(this).text()).blur();
        onSelect($(this).text());
    });
    $(document).on("click", ".searchable ul li", function() {
        $(this).closest(".searchable").find("input").val($(this).text()).blur();
        onSelect($(this).text());
    });
    $(".searchable ul li").hover(function() {
        $(this).closest(".searchable").find("ul li.selected").removeClass("selected");
        $(this).addClass("selected");
    });
    $('.close__btn').on('click', function() {
        $('.searchable').find("input").val($(this).text()).blur();
        $(this).css({
            "display": "none"
        })
    })

    function notification_success_with_confirm(message = null, route = null) {
        iziToast.question({
            message: message,
            displayMode: 'once',
            close: false,
            timeout: 9999999,
            progressBar: false,
            position: 'topCenter',
            buttons: [
                ['<button><b>Ya</b></button>', function(instance, toast) {

                    instance.hide({
                        transitionOut: 'fadeOut'
                    }, toast, 'button');

                    window.location.href = route

                }, true],
                ['<button>Tidak</button>', function(instance, toast) {

                    instance.hide({
                        transitionOut: 'fadeOut'
                    }, toast, 'button');

                }],
            ]
        });
    }

    function notification_success(message = null) {
        iziToast.success({
            title: 'Success',
            message: message,
            position: 'topCenter',
        });
    }

    function notification_error(message = null) {
        iziToast.error({
            title: 'Error',
            message: message,
            position: 'topCenter',
        });
    }

    function open_modal(selector = null, func = null, modal = null) {
        if (func) {
            func($(selector));
        }

        if (modal) {
            $(modal).addClass('show');
        } else {
            $('#' + $(selector).attr('data-modal')).addClass('show');
        }
    }

    $(document).ready(function() {
        $(window).scroll(function() {
            if ($(window).scrollTop() == 0) {
                $(".tabs-navbar-top").css({
                    "background-color": "transparent"
                });
            } else if ($(window).scrollTop() > 80) {
                @if ($title == 'home_keagamaan')
                    $(".tabs-navbar-top").css({
                        "background-color": "#55DBC5"
                    });
                @elseif ($title == 'home_pendidikan')
                    $(".tabs-navbar-top").css({
                        "background-color": "#EBFBFF"
                    });
                @endif
            } else {
                $(".tabs-navbar-top").css({
                    "background-color": "transparent"
                });
            }
        })
    })

    $(document).ready(function() {
        $(window).scroll(function() {
            if ($(window).scrollTop() == 0) {
                $(".navbar-top").css({
                    "background-color": "transparent"
                });
            } else if ($(window).scrollTop() > 80) {
                $(".navbar-top").css({
                    "background-color": "#55DBC5"
                });
            } else {
                $(".navbar-top").css({
                    "background-color": "transparent"
                });
            }

        })
    })
</script>
