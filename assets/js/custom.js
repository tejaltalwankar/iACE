var baseurl = 'https://admin.iace.ac.in/api/v1/';
// var baseurl = 'http://13.127.196.168:2100/api/v1/';
// var baseurl = "http://127.0.0.1:8000/api/v1/";
// var baseurl = "http://127.0.0.1/iACE-backend/api/v1/";
$(document).ready(function () {
    $(window).resize(function () {
        var scrWidth = $(window).width();
        if (scrWidth < 820) {
            $("#facebook").attr("src", "assets/images/icons/facebook-mb.svg");
        } else {
            $("#facebook").attr(
                "src",
                "assets/images/icons/facebook-login.svg"
            );
        }
    });

    $(".text-apply-now, .close-admission").click(function () {
        $(".floating-popup").fadeToggle();
        $(".text-apply-now").toggleClass("active");
    });

    $("body").on("click", ".btn-apply-now", function () {
        if($(this).hasClass('no-toggle') && $(this).attr('href') !== "javascript:;"){
            return;
        }
        $(".floating-popup").fadeToggle();
        $(".text-apply-now").toggleClass("active");
    });

    $("body").on("keyup", "#Subscribe", function () {
        $(".invalid-feedback.error-newsletter-email .sub-error").html("");
    });

    $("ul.menu-inner li").each(function () {
        var $this = $(this);
        var width = $this.width();
        $(this)
            .children("a")
            .css("width", width + 6);
        // $this.after($('<div style="width:' + width + 'px" >'));
    });

    var page;
    var prevPage; // doesn't seem to be used.
    $("ul#menu-main li a").click(function () {
        prevPage = getPrevUrl(location.href); // doesn't seem to be used.
        page = $(this).attr("href");
        $("#content").load(page + " #content"); // just load the content, not the whole page!
        // note the space before #content!
        if (page != location.href) {
            window.history.pushState({ page: page }, "", page); //
        }
        return false;
    });

    //   $("#login").click(function (e) {
    //     $(".login-bg-main").fadeIn(200);

    //     // $(".login-bg-main").addClass("active");
    //   });
    $("#automotiveClick").click(function (e) {
        $(".popup-admission").fadeIn();
    });
    // $(body).on('click', '.login-page-mob', function(){
    $(document.body).on("click", ".login-page-mob", function () {
        // $(".login-bg-main").fadeIn();
        setTimeout(() => {
            $(".menu-btn").removeClass("menu-btn-active");
            $(".menu-wrapper").removeClass("menu-wrapper-active");
        }, 2000);
    });

    $(".close-login").click(function (e) {
        $(".login-bg-main").fadeOut(200);
        $(".popup-signup, .popup-forget-password").fadeOut();
        setTimeout(() => {
            $(".popup-login").fadeIn();
        }, 600);
    });
    $(".offer-sub-inner .offer-item").click(function (e) {
        $(".automobile-popup.login-bg, .overlay").fadeIn();
    });
    $(".close-automobile, .overlay").click(function (e) {
        $(".automobile-popup.login-bg, .overlay").fadeOut();
    });

    $(".courses-list li").click(function (e) {
        $(".automobile-popup.login-bg, .overlay").fadeOut();
        setTimeout(() => {
            $(".floating-popup").fadeToggle();
            $(".text-apply-now").toggleClass("active");
        }, 800);
    });

    $(".link-signup").click(function (e) {
        $(".popup-login").fadeOut();
        setTimeout(() => {
            $(".popup-signup").fadeIn();
        }, 800);
    });

    $(".forgot-text").click(function (e) {
        $(".popup-login").fadeOut();
        setTimeout(() => {
            $(".popup-forget-password").fadeIn();
        }, 800);
    });

    $(".link-login").click(function (e) {
        $(".popup-signup, .popup-forget-password").fadeOut();
        setTimeout(() => {
            $(".popup-login").fadeIn();
        }, 800);
    });

    $(".menu-btn").click(function (e) {
        $(".submenu").slideUp();
        $(".menu-wrapper").toggleClass("menu-wrapper-active");
        $(".menu-btn").toggleClass("menu-btn-active");
    });

    if ($(window).width() < 1200) {
        $(".menu-inner li").click(function () {
            var nav_id = this.id;
            if ($(this).hasClass("open")) {
            } else {
                $(".open").find("ul").slideUp();
                $(".menu-inner li").toggleClass("open");
            }
            $("." + nav_id).slideToggle("slow");
            $(this).toggleClass("open");
        });
    }
});

function objectjoin(params) {
    return Object.keys(params)
        .map((key) => [key, params[key]].join("="))
        .join("&");
}

function newsHtml(params, listing) {
    var image = params.image;
    var title = params.title;
    var description = params.description;
    // var url = 'news-details/' + params.slug + '.html';
    var url = "news-details/" + params.slug;
    if (listing == "short") {
        return `<a href="${url}" class="news-item">
            <div class="news-img">
                <img src="${image}" alt="${title}">
            </div>
            <h3>${title}</h3>
            <p class="news-content">${description}</p>
            <p class="link d-inline-flex align-items-center">Read More <img src="assets/images/icons/btn-right-orange.svg" alt=""></p>
        </a>`;
    } else {
        return `<div class="col-12 col-md-6 col-lg-4">
            <a href="${url}" class="news-item news-item-2">
                <div class="news-img">
                    <img src="${image}" alt="${title}">
                </div>
                <h3>${title}</h3>
                <p class="news-content news-content-2">${description}</p>
                <p class="link d-inline-flex align-items-center">Read More <img src="assets/images/icons/btn-right-orange.svg" alt=""></p>
            </a>
        </div>`;
    }
}

function BlogsHtml(params, listing) {
    var image = params.image;
    var title = params.title;
    var description = params.description;
    // var url = 'news-details/' + params.slug + '.html';
    var url = "blogs/" + params.slug;
    if (listing == "short") {
        return `<a href="${url}" class="news-item">
            <div class="news-img">
                <img src="${image}" alt="${title}">
            </div>
            <h3>${title}</h3>
            <p class="news-content">${description}</p>
            <p class="link d-inline-flex align-items-center">Read More <img src="assets/images/icons/btn-right-orange.svg" alt=""></p>
        </a>`;
    } else {
        return `<div class="col-12 col-md-6 col-lg-4">
            <a href="${url}" class="news-item news-item-2">
                <div class="news-img">
                    <img src="${image}" alt="${title}">
                </div>
                <h3>${title}</h3>
                <p class="news-content news-content-2">${description}</p>
                <p class="link d-inline-flex align-items-center">Read More <img src="assets/images/icons/btn-right-orange.svg" alt=""></p>
            </a>
        </div>`;
    }
}

function keyhighlightsHtml(params, listing, key_highlight_title) {
    var image = params.image;
    var title = params.title;
    var description = params.description;
    let key_highlight = "";
    if (key_highlight_title == title) {
        key_highlight = "present";
    }
    // var url = 'news-details/' + params.slug + '.html';
    // image = image.replace("/app/public", "");

    let newurl = baseurl.replace('/api/v1', "");
    // var url = newurl + "key-highlight/" + params.slug;
    var url = "key-highlights-details/" + params.slug;
    if (listing == "short") {
        return `<a href="${url}" class="news-item">
                <div class="news-img">
                    <img src="${image}" alt="${title}">
                </div>
                <h3>${title}</h3>
                <p class="link d-inline-flex align-items-center">Read More <img src="assets/images/icons/btn-right-orange.svg" alt=""></p>
            </a>`;
    } else {
        return `<div class="col-12 col-md-6 col-lg-4">
            <a href="${url}" class="news-item news-item-2">
                <div class="news-img">
                    <img src="${image}" alt="${title}">
                </div>
                <h3>${title}</h3>
                <p class="news-content news-content-2">${description}</p>
                <p class="link d-inline-flex align-items-center">Read More <img src="assets/images/icons/btn-right-orange.svg" alt=""></p>
            </a>
        </div>`;
    }
}

function academicsHtml(params, listing, iteration) {
    var image = params.image;
    var title = params.title;
    var description = params.description;
    var attachments = params.attachments;
    let url = params.redirect_url;
    if(url == null || url == ""){
        url = "javascript:;";
    }
    if (listing == "short") {
        return `<div class="programmes-item">
            <div class="programmes-content">
                <div>
                    <span class="programmes-tile">New Program</span>
                </div>
                <h3 class="programmes-title">${title}</h3>
                <p>${description}</p>
                <a href="#" class="btn btn-dark btn-know-more d-inline-flex align-items-center mt-4 mb-5 pb-3">Know more <img class="ms-2" src="assets/images/icons/btn-right.svg" alt=""></a>
                <ul>
                    <li><img src="assets/images/icons/instagram-dark.svg" alt=""></li>
                    <li><img src="assets/images/icons/facebook-dark.svg" alt=""></li>
                    <li><img src="assets/images/icons/twitter-dark.svg" alt=""></li>
                    <li><img src="assets/images/icons/whatsapp-dark.svg" alt=""></li>
                </ul>
            </div>
            <div class="programmes-img">
                <img src="${image}" alt="${title}">
            </div>
        </div>`;
    } else if (listing == "sections") {
        var iterationtype = iteration % 2 == 0 ? "even" : "odd";
        var bgcolorclass = "";
        if (iterationtype == "even") {
            bgcolorclass = "bg-blue-light";
        } else {
        }

        var acahtml = "";
        acahtml +=
            '<section class="' +
            bgcolorclass +
            '" id="pgp">' +
            '<div class="container">' +
            '<div class="row" data-aos="fade-up" data-aos-duration="800" data-aos-delay="500">';
        if (iterationtype == "even") {
            acahtml +=
                '<div class="col-12 col-md-6">' +
                '<div class="image-border-wrapper image-border-rectangle rectangle-3 rectangle-z rectangle-sticky">' +
                '<img src="' +
                image +
                '" alt="' +
                title +
                '">' +
                "</div>" +
                "</div>";
            acahtml +=
                '<div class="col-12 col-md-6 list-of-program">' +
                '<h2 class="section-title mb-4 pb-2">' +
                title +
                "</h2>" +
                "" +
                description +
                "";
            if (attachments.length > 0) {
                acahtml +=
                    '<ul class="pdf-listing d-flex flex-nowrap mb-5 mt-5">';
                $.each(attachments, function (key, value) {
                    acahtml +=
                        "<li>" +
                        '<a href="' +
                        value.url +
                        '" target="_blank">' +
                        '<img src="assets/images/icons/pdf.svg" alt="">' +
                        '<span class="text-decoration-underline">' +
                        value.title +
                        "</span>" +
                        "</a>" +
                        "</li>";
                });
                acahtml += "</ul>";
            }
            acahtml +=
                '<a href="'+url+'" class="btn btn-dark btn-shadow btn-apply-now no-toggle d-inline-flex align-items-center enroll_button">Enroll Now <img class="ms-2" src="assets/images/icons/btn-right.svg" alt=""></a>' +
            "</div>";
        } else {
            acahtml +=
                '<div class="col-12 col-md-6 list-of-program order-2 order-md-1">' +
                '<h2 class="section-title mb-4 pb-2">' +
                title +
                "</h2>" +
                "" +
                description +
                "";
            if (attachments.length > 0) {
                acahtml +=
                    '<ul class="pdf-listing d-flex flex-nowrap mb-5 mt-5">';
                $.each(attachments, function (key, value) {
                    acahtml +=
                        "<li>" +
                        '<a href="' +
                        value.url +
                        '" target="_blank">' +
                        '<img src="assets/images/icons/pdf.svg" alt="">' +
                        '<span class="text-decoration-underline">' +
                        value.title +
                        "</span>" +
                        "</a>" +
                        "</li>";
                });
                acahtml += "</ul>";
            }
            acahtml +=
                '<a href="javascript:;" class="btn btn-dark btn-shadow btn-apply-now d-inline-flex align-items-center enroll_button">Enroll Now <img class="ms-2" src="assets/images/icons/btn-right.svg" alt=""></a>' +
                "</div>";
            acahtml +=
                '<div class="col-12 col-md-6 order-1 order-md-2 my-5 my-md-0">' +
                '<div class="image-border-wrapper image-border-rectangle rectangle-1 mt-4 mb-5 text-end rectangle-sticky">' +
                '<img src="' +
                image +
                '" alt="' +
                title +
                '">' +
                "</div>" +
                "</div>";
        }
        acahtml += "</div>" + "</div>" + "</section>";

        return acahtml;
    }
}

function article(params) {
    var parameter = objectjoin(params.parameter);
    let title = params.parameter.title

    if (params.type == "pagination") {
        var url = params.url;
    } else {
        var url = baseurl + "articles/" + params.article + "?" + parameter;
    }

    $.ajax({
        url: url,
        type: "GET",
        dataType: "json",
        encode: true,
        beforeSend: function () {
            /* f.find('.is-invalid').removeClass('is-invalid');
            f.find('button[type=submit]').prop('disabled',true).html('Submiting...');
            f.find('.invalid-feedback').html('').css('display','none'); */
        },
        complete: function () {
            // f.find('button[type=submit]').prop('disabled',false).html('Submit');
        },
        success: function (value, textStatus, xhr) {
            if (xhr.status == 200) {
                let params_values = ['blogs', 'news'];

                if (params_values.includes(params.article)) {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });

                    if (value.data.current_page === 1 && value.data.last_page === 1) {
                        $('#pagination-line').hide();
                        $('#pagination-navigation').hide();
                    } else {
                        $('#pagination-line').show();
                        $('#pagination-navigation').show();
                    }
                }

                if (value.success == true) {
                    var html = "";
                    $.each(value.data.articles, function (key, value) {
                        if (params.article == "news") {
                            html += newsHtml(value, params.listing);
                        }

                        if (params.article == "blogs") {
                            html += BlogsHtml(value, params.listing);
                        }

                        if (params.article == "academics") {
                            var hm = academicsHtml(value, params.listing, key);
                            html += hm;
                        }

                        if (params.article == "key-highlights") {
                            html += keyhighlightsHtml(
                                value,
                                params.listing,
                                title
                            );
                            // console.log("hello world");
                            // keyhighlightSlick()
                            $("#keyhighlights").html(html);
                            // html += hm;
                        }
                    });
                    if (params.listing == "sections") {
                        $("#programs-listing").html(html);
                        AOS.init({
                            mirror: false,
                        });
                    } else {
                        $("#" + params.article + "-article").html(html);
                        $(".current-page").html(value.data.current_page);
                        $(".last-page").html(value.data.last_page);
                        value.data.prev_page_url != ""
                            ? $(".btn-pagination.pagination-prev").removeClass(
                                "d-none"
                            )
                            : $(".btn-pagination.pagination-prev").addClass(
                                "d-none"
                            );
                        value.data.next_page_url != ""
                            ? $(".btn-pagination.pagination-next").removeClass(
                                "d-none"
                            )
                            : $(".btn-pagination.pagination-next").addClass(
                                "d-none"
                            );
                        $(".btn-pagination.pagination-prev").data(
                            "paginate-page",
                            value.data.prev_page_url
                        );
                        $(".btn-pagination.pagination-next").data(
                            "paginate-page",
                            value.data.next_page_url
                        );
                        if (params.article == "news") {
                            newsSlick();
                        }

                        if (params.article == "academics") {
                            academicsSlick();
                        }

                        if (params.article == "key-highlights") {
                            keyhighlightSlick();
                        }

                        if (params.article == "blogs") {
                            blogsSlick();
                        }
                    }
                } else {
                    /* var i = 1;
                    f.find('button[type=submit]').prop('disabled',false).html('Submit');
                    $.each(value.errors, function(key, value) {
                        $('.invalid-feedback.'+key+'-error').html(value).css('display','block');
                        $('#' + key).addClass('is-invalid');
                        if(i == 1) {
                            $('#' + key).focus();
                        }
                        i++;
                    }); */
                    // functions.notification('failed',value.message);
                }
            } else {
                // functions.notification('failed','Something went wrong! Try again later!');
            }
        },
        error: function (xhr, ajaxOptions, thrownError) {
            if (params.article == "blogs" && xhr.status == 404) {
                $(`#${params.article}-article`).html(`<h2 class="text-center section-title banner-title mb-2">No Blogs Found</h2>`);
                $('#pagination-line').hide();
                $('#pagination-navigation').hide();
            }
            f.find("button[type=submit]")
                .prop("disabled", false)
                .html("Submit");
            functions.notification(
                "failed",
                "Something went wrong! Try again later!"
            );
            console.log(
                thrownError +
                "\r\n" +
                xhr.statusText +
                "\r\n" +
                xhr.status +
                "\r\n" +
                xhr.responseText
            );
        },
    });
}

function newsSlick() {
    // $('.news-wrapper').slick('unslick');
    $(".news-wrapper").slick({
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
                },
            },
            {
                breakpoint: 1000,
                settings: {
                    slidesToShow: 2,
                    dots: true,
                },
            },
            {
                breakpoint: 1100,
                settings: {
                    slidesToShow: 2.5,
                    dots: true,
                },
            },
            {
                breakpoint: 1200,
                settings: {
                    slidesToShow: 2.5,
                },
            },
            {
                breakpoint: 1300,
                settings: {
                    slidesToShow: 2.5,
                },
            },
        ],
    });
}

function blogsSlick() {
    // $('.news-wrapper').slick('unslick');
    $(".news-wrapper").slick({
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
                },
            },
            {
                breakpoint: 1000,
                settings: {
                    slidesToShow: 2,
                    dots: true,
                },
            },
            {
                breakpoint: 1100,
                settings: {
                    slidesToShow: 2.5,
                    dots: true,
                },
            },
            {
                breakpoint: 1200,
                settings: {
                    slidesToShow: 2.5,
                },
            },
            {
                breakpoint: 1300,
                settings: {
                    slidesToShow: 2.5,
                },
            },
        ],
    });
}

function academicsSlick() {
    // $('.programmes-wrapper').slick('unslick');
    $(".programmes-wrapper").slick({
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
                },
            },
        ],
    });
}

function keyhighlightSlick() {
    // $('.programmes-wrapper').slick('unslick');
    $("#keyhighlights").slick({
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
                    slidesToScroll: 1,
                    dots: true,
                },
            },
            {
                breakpoint: 1000,
                settings: {
                    slidesToShow: 2,
                    dots: true,
                },
            },
            {
                breakpoint: 1100,
                settings: {
                    slidesToShow: 2.5,
                    dots: true,
                },
            },
            {
                breakpoint: 1200,
                settings: {
                    slidesToShow: 2.5,
                },
            },
            {
                breakpoint: 1300,
                settings: {
                    slidesToShow: 2.5,
                },
            },
        ],
    });
}

function convertFormToJSON(form) {
    return form.reduce(function (json, { name, value }) {
        json[name] = value;
        return json;
    }, {});
}

$(
    "#newsletter_form, #admission_form, #startup_form, #bookvisit_form, #contact_us_form"
).on("submit", function (e) {
    try {
        e.preventDefault();

        var f = $(this);
        if (f.attr("id") == "startup_form") {
            if ($("#select_industry").val() == "Select Industry") {
                $(".invalid-feedback.proposal-error-industry").html(
                    '<ul class="parsley-errors-list filled"><li class="parsley-required">This field is required</li></ul>'
                );
                return false;
            }
        }

        if (f.attr("id") == "bookvisit_form") {
            // if($.trim($("#select_purpose").val()) == "") {
            //     $('.invalid-feedback.proposal-error-purpose').html('<ul class="parsley-errors-list filled"><li class="parsley-required">This field is required</li></ul>');
            //     return false;
            // }

            if ($("#select_purpose").val() == "") {
                $(".invalid-feedback.proposal-error-purpose").html(
                    '<ul class="parsley-errors-list filled"><li class="parsley-required">This field is required</li></ul>'
                );
                return false;
            }

            // if($.trim($("#select_time_slot").val()) == "") {
            //     $('.invalid-feedback.proposal-error-purpose').html('<ul class="parsley-errors-list filled"><li class="parsley-required">This field is required</li></ul>');
            //     return false;
            // }

            if ($("#select_time_slot").val() == "") {
                $(".invalid-feedback.proposal-error-purpose").html(
                    '<ul class="parsley-errors-list filled"><li class="parsley-required">This field is required</li></ul>'
                );
                return false;
            }
        }

        f.parsley().validate();
        if (f.parsley().isValid()) {
            var url = baseurl + f.attr("action");
            var form_data = f.serializeArray();
            var subbtn = f.find('button[type="submit"]');
            var defaulttxt = subbtn.attr("data-default");
            var clicktxt = subbtn.attr("data-click");
            var frmid = f.attr("id");

            $.ajax({
                url: url,
                type: "POST",
                data: JSON.stringify(convertFormToJSON(form_data)),
                contentType: "application/json",
                dataType: "json",
                encode: true,
                beforeSend: function () {
                    f.find(".is-invalid").removeClass("is-invalid");
                    subbtn.prop("disabled", true).html(clicktxt);
                    f.find(".invalid-feedback").html("").css("display", "none");
                },
                complete: function () {
                    subbtn.prop("disabled", false).html(defaulttxt);
                },
                success: function (value, textStatus, xhr) {
                    //  console.log(xhr.status);
                    if (xhr.status == 200) {
                        console.log(value.status);
                        // if(value.status == 'success') {
                        document.getElementById(frmid).reset();
                        if (
                            value.message == "This subscriber already exists."
                        ) {
                            $(".invalid-feedback.error-newsletter-email")
                                .css("display", "block")
                                .html(
                                    '<span class="sub-error">This subscriber already exists</span>'
                                );
                        } else {
                            if (f.attr("id") != "contact_us_form") {
                                alert(value.message);
                            }
                        }
                        f.trigger("reset");
                        $("form")[0].reset();

                        if (f.attr("id") == "startup_form") {
                            $("#select_industry").val(
                                $("#select_industry option:first").val()
                            );
                            $("#select_industry").niceSelect("update");
                        }

                        if (f.attr("id") == "bookvisit_form") {
                            $("#select_purpose").val(
                                $("#select_purpose option:first").val()
                            );
                            $("#select_purpose").niceSelect("update");
                            $("#select_time_slot").val(
                                $("#select_time_slot option:first").val()
                            );
                            $("#select_time_slot").niceSelect("update");
                        }

                        if (f.attr("id") == "contact_us_form") {
                            // $('#thank_you_modal').show();
                            $('#thank_you_modal').css({
                                "opacity": 1,
                                "display": "block"
                            });
                        }
                        // functions.page_redirect(value.redirect);
                        // functions.notification('success',value.message);
                    } else {
                        var i = 1;
                        subbtn.prop("disabled", false).html(defaulttxt);
                        $.each(value.errors, function (key, value) {
                            $(".invalid-feedback." + key + "-error")
                                .html(value)
                                .css("display", "block");
                            $("#" + key).addClass("is-invalid");
                            if (i == 1) {
                                $("#" + key).focus();
                            }
                            i++;
                        });
                        alert(value.message);
                        // functions.notification('failed',value.message);
                    }
                    // } else {
                    //     alert('Something went wrong! Try again later!');
                    // 	// functions.notification('failed','Something went wrong! Try again later!');
                    // }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    subbtn.prop("disabled", false).html(defaulttxt);
                    // functions.notification('failed','Something went wrong! Try again later!');
                    alert("Something went wrong! Try again later!");
                    console.log(
                        thrownError +
                        "\r\n" +
                        xhr.statusText +
                        "\r\n" +
                        xhr.status +
                        "\r\n" +
                        xhr.responseText
                    );
                },
            });
        } else {
            e.preventDefault();
        }
    } catch (error) {
        console.log(error);
    }
});

function removeLastPart(url) {
    return url.split("/").at(-1);
}

function articleDetail(params) {
    var url = baseurl + "articles/" + params.article + "/" + params.slug;
    $.ajax({
        url: url,
        type: "GET",
        dataType: "json",
        encode: true,
        beforeSend: function () {
            /* f.find('.is-invalid').removeClass('is-invalid');
            f.find('button[type=submit]').prop('disabled',true).html('Submiting...');
            f.find('.invalid-feedback').html('').css('display','none'); */
        },
        complete: function () {
            // f.find('button[type=submit]').prop('disabled',false).html('Submit');
        },
        success: function (value, textStatus, xhr) {
            if (xhr.status == 200) {
                if (value.success == true) {
                    var html = "";
                    $.each(value.data.article_contents, function (key, value) {
                        html += value.description;
                    });
                    $(".news-main-img").attr("src", value.data.image);
                    $(".article-title").html(value.data.title);
                    $(".news-date").html(value.data.published_on);
                    $(".article-content").html(html);
                    $("#breadcrumb-title").html(value.data.title);
                } else {
                    /* var i = 1;
                    f.find('button[type=submit]').prop('disabled',false).html('Submit');
                    $.each(value.errors, function(key, value) {
                        $('.invalid-feedback.'+key+'-error').html(value).css('display','block');
                        $('#' + key).addClass('is-invalid');
                        if(i == 1) {
                            $('#' + key).focus();
                        }
                        i++;
                    }); */
                    // functions.notification('failed',value.message);
                }
            } else {
                // functions.notification('failed','Something went wrong! Try again later!');
            }
        },
        error: function (xhr, ajaxOptions, thrownError) {
            f.find("button[type=submit]")
                .prop("disabled", false)
                .html("Submit");
            functions.notification(
                "failed",
                "Something went wrong! Try again later!"
            );
            console.log(
                thrownError +
                "\r\n" +
                xhr.statusText +
                "\r\n" +
                xhr.status +
                "\r\n" +
                xhr.responseText
            );
        },
    });
}

function keyhighlightDetail(params) {
    var url = baseurl + "articles/" + params.article + "/" + params.slug;
    $.ajax({
        url: url,
        type: "GET",
        dataType: "json",
        encode: true,
        beforeSend: function () {
            /* f.find('.is-invalid').removeClass('is-invalid');
            f.find('button[type=submit]').prop('disabled',true).html('Submiting...');
            f.find('.invalid-feedback').html('').css('display','none'); */
        },
        complete: function () {
            // f.find('button[type=submit]').prop('disabled',false).html('Submit');
        },
        success: function (value, textStatus, xhr) {
            if (xhr.status == 200) {
                if (value.success == true) {
                    var html = "";
                    $.each(value.data.article_contents, function (key, value) {
                        html += value.description;
                    });
                    $(".news-main-img").attr("src", value.data.image);
                    $(".article-title").html(value.data.title);
                    $(".breadcrumb-title").html(value.data.title);
                    $(".article-content").html(html);
                    // $(".news-date").html(value.data.published_on);
                } else {
                    /* var i = 1;
                    f.find('button[type=submit]').prop('disabled',false).html('Submit');
                    $.each(value.errors, function(key, value) {
                        $('.invalid-feedback.'+key+'-error').html(value).css('display','block');
                        $('#' + key).addClass('is-invalid');
                        if(i == 1) {
                            $('#' + key).focus();
                        }
                        i++;
                    }); */
                    // functions.notification('failed',value.message);
                }
            } else {
                // functions.notification('failed','Something went wrong! Try again later!');
            }
        },
        error: function (xhr, ajaxOptions, thrownError) {
            f.find("button[type=submit]")
                .prop("disabled", false)
                .html("Submit");
            functions.notification(
                "failed",
                "Something went wrong! Try again later!"
            );
            console.log(
                thrownError +
                "\r\n" +
                xhr.statusText +
                "\r\n" +
                xhr.status +
                "\r\n" +
                xhr.responseText
            );
        },
    });
}
