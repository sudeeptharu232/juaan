Fancybox.bind("[data-fancybox]", {});

(function ($) {
  $(".banner .flexslider").flexslider({
    animation: "slide",
    controlNav: true,
    directionNav: false,
    prevText: "Previous",
    nextText: "Next",
    autoPlay: true,
    slideshowSpeed: 4000,
  });

  $(
    ".menu--mobile > div > ul > li > ul > li.menu-item-has-children, .menu--mobile > div > ul > li.menu-item-has-children,  .header-navigation > div > ul > li.menu-item-has-children, .header-navigation > div > ul > li > ul > li.menu-item-has-children"
  ).append('<span class="zmdi zmdi-chevron-down"></span>');

  $(".menu--mobile > div > ul > li.menu-item-has-children  > span").click(
    function () {
      $(this).parents("li").children("ul").slideToggle(400);
    }
  );

  $(
    ".menu--mobile > div > ul > li > ul > li.menu-item-has-children  > span"
  ).click(function () {
    $(this).parent("li").find("ul").slideToggle(400);
  });

  $(".events--block .flexslider").flexslider({
    animation: "slide",
    animationLoop: true,
    itemWidth: 380,
    itemMargin: 30,
    controlNav: false,
    mousewheel: false,
  });

  var owl = $(".partners__slider .owl-carousel");
  owl.owlCarousel({
    items: 3,
    loop: true,
    margin: 10,
    autoplay: true,
    nav: false,
    dots: false,
  });

  $(".video-block  #carousel").flexslider({
    animation: "slide",
    controlNav: false,
    animationLoop: false,
    slideshow: false,
    // itemWidth: 210,
    itemMargin: 5,
    asNavFor: "#slider",
  });
  $(".video-block  #slider").flexslider({
    animation: "slide",
    controlNav: false,
    animationLoop: false,
    slideshow: false,
    sync: "#carousel",
  });
  $(".contentarea  .gallery-icon a").each(function () {
    $(this).attr("data-fancybox", "gallery");
  });
})(jQuery);
