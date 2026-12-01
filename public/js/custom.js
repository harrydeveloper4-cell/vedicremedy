// Wrap all JavaScript in DOM ready to ensure jQuery is loaded
$(document).ready(function () {
    // Check if jQuery and required plugins are loaded
    if (typeof $ === "undefined" || typeof $.fn.slick === "undefined") {
        console.error("jQuery or Slick carousel not loaded properly");
        return;
    }

    // Slide Vedie Slider - Only initialize if element exists
    if ($(".slide-vedie").length) {
        $(".slide-vedie").slick({
            dots: true,
            infinite: true,
            speed: 300,
            slidesToShow: 5,
            slidesToScroll: 5,
            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 3,
                        infinite: true,
                        dots: true,
                    },
                },
                {
                    breakpoint: 600,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 2,
                    },
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                    },
                },
            ],
        });
    }

    // Product Slider - Only initialize if element exists
    if ($(".prod-slider").length) {
        $(".prod-slider").slick({
            dots: true,
            infinite: true,
            speed: 300,
            slidesToShow: 3,
            slidesToScroll: 1,
            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 2,
                        infinite: true,
                        dots: true,
                    },
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 2,
                    },
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                    },
                },
            ],
        });
    }

    // Services Slider - Only initialize if element exists
    if ($(".serv-slider").length) {
        $(".serv-slider").slick({
            centerMode: true,
            centerPadding: "60px",
            slidesToShow: 1,
            responsive: [
                {
                    breakpoint: 768,
                    settings: {
                        arrows: true,
                        centerMode: true,
                        centerPadding: "40px",
                        slidesToShow: 1,
                    },
                },
                {
                    breakpoint: 480,
                    settings: {
                        arrows: true,
                        centerMode: false,
                        centerPadding: "0px",
                        slidesToShow: 1,
                    },
                },
            ],
        });
    }

    // Circle Slick Slider - Only initialize if element exists
    if ($(".slider-for").length) {
        var $slider = $(".slider-for");
        $slider
            .on("init", function () {})
            .slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: true,
                fade: true,
                asNavFor: ".round-slider",
                infinite: true,
            });
    }

    if ($(".round-slider").length) {
        $(".round-slider").slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            asNavFor: ".slider-for",
            dots: true,
            centerMode: false,
            arrows: false,
            fade: true,
            focusOnSelect: true,
            dotsClass: "slider-paging-number",
        });

        // Zodiac signs positioning
        var type = 1, // circle type - 1 whole, 0.5 half, 0.25 quarter
            radius = "18em", // distance from center
            start = -90, // shift start from 0
            $elements = $(".round-slider .slider-paging-number li"),
            numberOfElements =
                type === 1 ? $elements.length : $elements.length - 1,
            slice = (360 * type) / numberOfElements;

        var zodiacSigns = [
            "Cancer",
            "Leo",
            "Virgo",
            "Libra",
            "Scorpio",
            "Sagittarius",
            "Capricorn",
            "Aries",
            "Taurus",
            "Gemini",
            "Aquarius",
            "Pisces",
        ];

        $elements.each(function (i) {
            var $self = $(this),
                rotate = slice * i + start,
                rotateReverse = rotate * -1;

            // Assign new text and unique class from zodiacSigns array
            if (i < zodiacSigns.length) {
                var className = "zodiac-" + zodiacSigns[i].toLowerCase();
                $self.text(zodiacSigns[i]);
                $self.addClass(className);
            }

            $self.css({
                transform:
                    "rotate(" +
                    rotate +
                    "deg) translate(" +
                    radius +
                    ") rotate(" +
                    rotateReverse +
                    "deg)",
            });
        });
    }

    // Gallery filter - Only initialize if element exists
    if ($(".filter-button").length) {
        $(".filter-button").click(function () {
            var value = $(this).attr("data-filter");

            if (value == "all") {
                $(".filter").show("1000");
            } else {
                $(".filter")
                    .not("." + value)
                    .hide("3000");
                $(".filter")
                    .filter("." + value)
                    .show("3000");
            }

            $(".filter-button").removeClass("active");
            $(this).addClass("active");
        });
    }

    // Menu initialization - Only initialize if element exists
    if ($("#cssmenu").length) {
        $("#cssmenu").menumaker({
            format: "multitoggle",
        });
    }
});

// Mouse wheel handler function
function mouseWheel($slider) {
    $(window).on(
        "mousewheel",
        {
            $slider: $slider,
        },
        mouseWheelHandler,
    );
}

function mouseWheelHandler(event) {
    event.preventDefault();
    var $slider = event.data.$slider;
    var delta = event.originalEvent.deltaY;
    if (delta > 80) {
        $slider.slick("slickPrev");
    } else {
        $slider.slick("slickNext");
    }
}

// Menu plugin
(function ($) {
    $.fn.menumaker = function (options) {
        var cssmenu = $(this),
            settings = $.extend(
                {
                    format: "dropdown",
                    sticky: false,
                },
                options,
            );
        return this.each(function () {
            $(this)
                .find(".button")
                .on("click", function () {
                    $(this).toggleClass("menu-opened");
                    var mainmenu = $(this).next("ul");
                    if (mainmenu.hasClass("open")) {
                        mainmenu.slideToggle().removeClass("open");
                    } else {
                        mainmenu.slideToggle().addClass("open");
                        if (settings.format === "dropdown") {
                            mainmenu.find("ul").show();
                        }
                    }
                });
            cssmenu.find("li ul").parent().addClass("has-sub");
            multiTg = function () {
                cssmenu
                    .find(".has-sub")
                    .prepend('<span class="submenu-button"></span>');
                cssmenu.find(".submenu-button").on("click", function () {
                    $(this).toggleClass("submenu-opened");
                    if ($(this).siblings("ul").hasClass("open")) {
                        $(this)
                            .siblings("ul")
                            .removeClass("open")
                            .slideToggle();
                    } else {
                        $(this).siblings("ul").addClass("open").slideToggle();
                    }
                });
            };
            if (settings.format === "multitoggle") multiTg();
            else cssmenu.addClass("dropdown");
            if (settings.sticky === true) cssmenu.css("position", "fixed");
            resizeFix = function () {
                var mediasize = 1000;
                if ($(window).width() > mediasize) {
                    cssmenu.find("ul").show();
                }
                if ($(window).width() <= mediasize) {
                    cssmenu.find("ul").hide().removeClass("open");
                }
            };
            resizeFix();
            return $(window).on("resize", resizeFix);
        });
    };
})(jQuery);
