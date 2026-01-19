// Styles
import './styles/app.scss';

// externe Libraries

import 'select2';
import 'htmx.org';

// interne Libraries
import Slider from './ux/slider.js';
import Navbar from "./ux/navbar.js";

// Jquery & Bootstrap
const $ = require('jquery');
const slider = new Slider();
const navbar = new Navbar();
require('bootstrap');


// Main
$(document).ready(function() {
    navbar.init();
    slider.init();
    /*let $elements = $('.select-single').select2({
        theme: 'bootstrap-5',
        minimumResultsForSearch: 6,
        multiple: false
    });*/

    $('.select-multiple').select2({
        theme: 'bootstrap-5',
        multiple: true,
        tags: false,
    });


});