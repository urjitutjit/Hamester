$(document).ready(function () {
  $(".slider-container").slick({
    infinite: true,
    slidesToShow: 1,
    arrows: false,
    slidesToScroll: 1,
    fade: true,
    autoplay: true,
    autoplaySpeed: 2000,
  });
});

// Mobile menu toggle - only runs on mobile
if (window.innerWidth <= 768) {
  $(".ham-menu-button").on("click", function () {
    $(".nav-list").toggleClass("active");
    $("body").toggleClass("menu-open");
  });

  // Close menu when clicking on a link
  $(".nav-list a").on("click", function () {
    $(".nav-list").removeClass("active");
    $("body").removeClass("menu-open");
  });

  // Close menu when clicking outside
  $(document).on("click", function (e) {
    if (!$(e.target).closest(".nav").length) {
      $(".nav-list").removeClass("active");
      $("body").removeClass("menu-open");
    }
  });

  // Prevent body scroll when menu is open
  $("body").on("touchmove", function (e) {
    if ($("body").hasClass("menu-open")) {
      e.preventDefault();
    }
  });
}
