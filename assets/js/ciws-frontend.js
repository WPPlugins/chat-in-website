jQuery(document).ready(function ($) {
  $("a.ciws-floating-box").click(function () {
    $(".ciws-floating-box-wrap").toggle();
  });
    $(".ciws-close-btn").click(function () {
    $(".ciws-floating-box-wrap").hide();
  });
    $("a.ciws-floating-box").click(function () {
    $(".ciws-greeting-box-wrap").toggle();
  });
      $("body").on('click','.ciws-close-btn.ciws-gretting-close',function () {
    $(".ciws-greeting-box-wrap").hide();
  });


  
});
