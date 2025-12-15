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

  // filter batches on product page
  jQuery(function ($) {
    let t;
    const $input = $("#batch_number");
    const $rows = $(
      "#batches .jet-dynamic-table__body .jet-dynamic-table__row",
    );

    $input.on("input", function () {
      clearTimeout(t);
      t = setTimeout(() => {
        const v = $input.val().trim().toLowerCase();

        if (v === "") {
          $rows.stop(true, true).fadeIn(200);
          return;
        }

        $rows.each(function () {
          const $row = $(this);
          const $cols = $row.find(".jet-dynamic-table__col");
          let match = false;

          $cols.each(function () {
            const text = $(this).text().toLowerCase();
            if (text.includes(v) === true) {
              match = true;
              return false;
            }
          });

          if (match === true) {
            $row.stop(true, true).fadeIn(200);
          } else {
            $row.stop(true, true).fadeOut(200);
          }
        });
      }, 200);
    });
  });

  jQuery(function ($) {
    const $table = $("#batches");
    const $headerCols = $table.find(
      ".jet-dynamic-table__header .jet-dynamic-table__row .jet-dynamic-table__col",
    );
    const $body = $table.find(".jet-dynamic-table__body");
    let directions = {};

    $headerCols.each(function (index) {
      directions[index] = "asc";

      $(this).on("click", function () {
        const rows = $body.find(".jet-dynamic-table__row").get();

        rows.sort((a, b) => {
          const aText = $(a)
            .find(".jet-dynamic-table__col")
            .eq(index)
            .text()
            .toLowerCase()
            .trim();
          const bText = $(b)
            .find(".jet-dynamic-table__col")
            .eq(index)
            .text()
            .toLowerCase()
            .trim();

          if (aText === bText) {
            return 0;
          }

          if (directions[index] === "asc") {
            return aText > bText ? 1 : -1;
          }

          return aText < bText ? 1 : -1;
        });

        directions[index] = directions[index] === "asc" ? "desc" : "asc";

        $headerCols.removeClass("asc desc");
        $(this).addClass(directions[index]);

        $.each(rows, function (_, row) {
          $body.append(row);
        });
      });
    });
  });

  if ($("#product-search form.e-search-form").length) {
    const $form = $("#product-search form.e-search-form");

    $form.on("submit", function (e) {
      e.preventDefault();

      const s = $.trim($form.find('input[type="search"]').val());
      const target =
        $form.attr("action") +
        "/search-discovery/?jsf=epro-loop-builder:products&_s=" +
        encodeURIComponent(s);

      window.location.href = target;
    });
  }

  jQuery(function ($) {
    if ($("#searchfield").length) {
      const params = new URLSearchParams(window.location.search);

      if (params.has("_s") === true) {
        const v = params.get("_s");

        const $input = $("#searchfield .jet-search-filter__input");
        const $btn = $("#searchfield .apply-filters__button");

        $input.val(v);
        $btn.trigger("click");
      }
    }
  });

});
