// app.js
import "./bootstrap";
import $ from "jquery";

// DataTables core + styling
import DataTable from "datatables.net-dt";

import Alpine from "alpinejs";
import "slick-carousel";
import "lazysizes";
import { Fancybox } from "@fancyapps/ui/dist/fancybox/fancybox.esm.js";
import Swal from "sweetalert2";
import AOS from "aos";
import "flowbite";
import Swiper from "swiper/bundle";
import select2 from "select2";

window.$ = window.jQuery = $;
window.AOS = AOS;
window.Fancybox = Fancybox;
window.Swal = Swal;
window.Alpine = Alpine;
window.Swiper = Swiper;
window.DataTable = DataTable;
window.select2 = select2;
$(function () {
    // Khởi chạy các plugin khác
    AOS.init();
    Fancybox.bind("[data-fancybox]", {});
    Alpine.start();
});

// Import weather widget
import "./weather-openmeteo.js";
