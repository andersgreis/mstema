<?php
/**
 * Default menu fallback
 */
function momentus_shift_default_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Hjem</a></li>';
    echo '<li><a href="' . esc_url(home_url('/om-mig')) . '">Om</a></li>';
    echo '<li class="menu-item-has-children">';
    echo '<a href="#">Ydelser</a>';
    echo '<ul class="sub-menu">';
    echo '<li><a href="' . esc_url(home_url('/ledere')) . '">Ledere</a></li>';
    echo '<li><a href="' . esc_url(home_url('/specialister')) . '">Specialister</a></li>';
    echo '<li><a href="' . esc_url(home_url('/organisationsudvikling')) . '">Organisationsudvikling</a></li>';
    echo '</ul>';
    echo '</li>';
    echo '<li><a href="' . esc_url(home_url('/blog')) . '">Blog</a></li>';
    echo '<li><a href="' . esc_url(home_url('/kontakt')) . '" class="nav-cta">Book samtale</a></li>';
    echo '</ul>';
}
