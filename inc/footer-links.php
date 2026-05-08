<!-- JS here -->
<script src="assets/js/vendor/jquery-3.7.1.min.js"></script>
<script src="assets/js/vendor/bootstrap.bundle.min.js"></script>
<script src="assets/js/plugins/meanmenu.min.js"></script>
<script src="assets/js/plugins/swiper.min.js"></script>
<script src="assets/js/plugins/wow.min.js"></script>
<script src="assets/js/vendor/magnific-popup.min.js"></script>
<script src="assets/js/vendor/isotope.pkgd.min.js"></script>
<script src="assets/js/vendor/imagesloaded.pkgd.min.js"></script>
<script src="assets/js/vendor/ajax-form.js"></script>
<script src="assets/js/plugins/lenis.min.js"></script>
<script src="assets/js/plugins/gsap.min.js"></script>
<script src="assets/js/plugins/rs-anim-int.js"></script>
<script src="assets/js/plugins/rs-scroll-trigger.min.js"></script>
<script src="assets/js/plugins/rs-splitText.min.js"></script>
<script src="assets/js/plugins/jquery.appear.min.js"></script>
<script src="assets/js/plugins/nice-select.min.js"></script>
<script src="assets/js/plugins/flatpickr.min.js"></script>
<script src="assets/js/plugins/nouislider.min.js"></script>
<script src="assets/js/vendor/odometer.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
$(function () {
  $(".indsutries-fot").each(function () {
    const items = $(this).find("ul li");

    if (items.length <= 6) {
      $(this).find(".read-toggle").hide();
    }
  });

  $(".read-toggle").on("click", function () {
    const list = $(this).prev("ul");

    list.toggleClass("open");

    if (list.hasClass("open")) {
      $(this).html("Read Less ▲");
    } else {
      $(this).html("Read More ▼");
    }
  });
});
</script>