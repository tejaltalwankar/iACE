$(window).on("load", function () {
   
    // setTimeout(() => {
       
    // }, 400);
    // AOS.refresh();
});

$(document).ready(function () {
    var loaderWidth = $('.preloader-primary').width();
    $('.preloader-primary').css('height', loaderWidth);
    $('.preloader').removeClass('load');
    setTimeout(() => {
		$('.preloader').addClass('load');
    }, 20);
    // setTimeout(() => {
    //     AOS.init({
    //         mirror: true,
    //     });
    // }, 400);

    // AOS.init();

    var bannerVideo = 'assets/video/file.mp4';
    $("#video-main-0").attr('src', bannerVideo);

    $(".form-select-custom").niceSelect();
 
    // $('.tab-item').click(function(){
    //     var tab_id=this.id;

       


    //     if($(this).hasClass('active')){
    //         $('.program-wrapper').slick("refresh");

    //     }
    //     else
    //     {
    //         $('.active').parent().find('.tab-item-container').fadeOut();
    //         $('.tab-item').removeClass('active');
    //     }
    //     $('.' + tab_id).delay(400).fadeToggle("slow");
    //     $(this).toggleClass('active');
    // });


        setTimeout(function () {
            $('.tab-item').click(function(){
                $('.program-wrapper').slick("refresh");
                $('.tab-item').removeClass('active');
                $(this).addClass('active');
                var tagid = $(this).data('tag');
                $('.tab-item-container').removeClass('active');
                $('#'+tagid).addClass('active');
            });
        }, 500);
        


    $('.accordion-head').click(function(){
        var acc_id=this.id;
        if($(this).hasClass('open')){

        }
        else 
        {
            $('.open').parent().find('.accordion-body').slideUp();
            $('.accordion-head').removeClass('open');
        }
        $('.' + acc_id).slideToggle("slow");
        $(this).toggleClass('open');
    });

    $('.student-wrapper').slick({
        dots: true,
        infinite: false,
        speed: 300,
        slidesToShow: 2,
        slidesToScroll: 2,
        responsive: [
            {
                breakpoint: 500,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    dots: true,
                }
            },
        ]
    });    
    


    $('.program-wrapper').slick({
        dots: false,
        infinite: true,
        speed: 300,
        slidesToShow: 2,
        slidesToScroll: 1,
        responsive: [
            {
                breakpoint: 500,
                settings: {
                    slidesToShow: 1,
                    dots: true,
                }
            },
            {
                breakpoint: 1000,
                settings: {
                    slidesToShow: 2,
                    dots: true
                }
            }
        ]
    });

    /* $('.news-wrapper').slick({
        dots: true,
        infinite: false,
        speed: 300,
        slidesToShow: 3,
        slidesToScroll: 1,
        responsive: [
            {
                breakpoint: 500,
                settings: {
                    slidesToShow: 1,
                    dots: true,
                }
            },
            {
                breakpoint: 1000,
                settings: {
                    slidesToShow: 2,
                    dots: true
                }
            },
            {
                breakpoint: 1100,
                settings: {
                    slidesToShow: 2.5,
                    dots: true,
                }
            },
            {
                breakpoint: 1200,
                settings: {
                    slidesToShow: 2.5,
                }
            },
            {
                breakpoint: 1300,
                settings: {
                    slidesToShow: 2.5,
                }
            },
        ]
    }); */

   
    $('.partner-wrapper-main').slick({
        infinite: true,
        dots: false,
        autoplay: true,
        arrows:false,
        autoplaySpeed: 0,
        speed: 7000,
        slidesToShow: 6,
        slidesToScroll: 1,
        centerMode: true,
        centerPadding:'115px',
        cssEase: 'linear',
        pauseOnHover: false,
        responsive: [
            {
                breakpoint: 500,
                settings: {
                    slidesToShow: 1,
                }
            },
            {
                breakpoint: 1100,
                settings: {
                    slidesToShow: 5,
                }
            },
        ]
    });

    $('.partner-wrapper-reverse').slick({
        infinite: true,
        dots: false,
        autoplay: true,
        arrows:false,
        autoplaySpeed: 0,
        speed: 7000,
        slidesToShow: 6,
        slidesToScroll: 1,
        centerMode: true,
        centerPadding:'115px',
        cssEase: 'linear',
        rtl: true,
        pauseOnHover: false,
        responsive: [
            {
                breakpoint: 500,
                settings: {
                    slidesToShow: 1,
                }
            },
            {
                breakpoint: 1100,
                settings: {
                    slidesToShow: 5,
                }
            },
        ]
    });

    /* $('.programmes-wrapper').slick({
        dots: true,
        infinite: false,
        speed: 300,
        slidesToShow: 2,
        slidesToScroll: 2,
        responsive: [
            {
                breakpoint: 500,
                settings: {
                    slidesToShow: 1,
                }
            },
        ]
    }); */

    // setTimeout(() => {
    //     $('.tab-item-container:not(.active)').css('display','none');
    // }, 300);

    $(".campus-item").hover(function () {
        $(".campus-item").removeClass('active')
        $(this).toggleClass("active");
    });

    if ($(window).width() <= 820) {

        $('.more-content').click(function(){
            if (($(this).text()) == "View More") {
                $('.iace-content-less').slideToggle();
                $(this).text("View Less");
            } else {
                $('.iace-content-less').slideToggle();
                $(this).text("View More");
            }
        });

        $('.offer-wrapper').slick({
            dots: true,
            infinite: true,
            speed: 300,
            slidesToShow: 1,
            slidesToScroll: 1,
            responsive: [
                {
                    breakpoint: 500,
                    settings: {
                        slidesToShow: 1,
                    }
                },
                {
                    breakpoint: 1000,
                    settings: {
                        slidesToShow: 2,
                        dots: true,
                    }
                },
            ]
        });

        var section_1 = $('.why-iace');
        var section_2 = $('.who-should-apply');
        $(window).scroll(function() {
            var scroll_lvl = $(document).scrollTop(),
                section_1_lvl = section_1.offset().top,
                section_2_lvl = section_2.offset().top - 180 ;
      
            if(scroll_lvl >= section_1_lvl && scroll_lvl < section_2_lvl) {
                $(".why-ace-sticky").addClass( "section-sticky");
            } else {
                $(".why-ace-sticky").removeClass( "section-sticky");
            }
      
      
        });

    } else {
        $('.offer-wrapper').slick('unslick');
    }

});