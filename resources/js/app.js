import './bootstrap';
import 'bootstrap';

import Swiper from 'swiper/bundle';
import AOS from 'aos';

// Daftarkan ke global window agar bisa diakses di script Blade
window.Swiper = Swiper;
window.AOS = AOS;

// Inisialisasi AOS
AOS.init({
    duration: 1000,
    once: true,
});

import $ from 'jquery';
window.$ = window.jQuery = $;

import 'datatables.net-bs5';

