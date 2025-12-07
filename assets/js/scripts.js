jQuery(document).ready(function ($) {
  /* scroll to top */
  jQuery("<div/>", {
    id: "totop",
  }).appendTo("body");
  $(window).scroll(function () {
    if ($(this).scrollTop() > 500) $("#totop").fadeIn(500);
    else $("#totop").fadeOut(500);
  });
  $("#totop").click(function (e) {
    e.stopPropagation();
    $("body,html").animate({ scrollTop: 0 }, 800);
    return false;
  });

  // don't go to an empty anchor # while click on modal trigger
  $(".modal").click(function (e) {
    e.preventDefault();
  });

  /* form field placeholder appearing effect */
  var labelEnabled =
    ".elementor-form:not(.disable-appearing) input, .elementor-form:not(.disable-appearing) textarea, .elementor-form:not(.disable-appearing) select";
  $("body").on("focus", labelEnabled, function () {
    $(this)
      .closest(".elementor-field-group")
      .find(".elementor-field-label")
      .addClass("elementor-field-label_active");
  });
  $("body").on("blur", labelEnabled, function () {
    if (!$(this).val()) {
      $(this)
        .closest(".elementor-field-group")
        .find(".elementor-field-label")
        .removeClass("elementor-field-label_active");
    }
  });
});
