<?php
/**
 * Default menu fallback
 */
function momentus_shift_default_menu() {
    echo '<ul class="nav-menu">';
    echo '<li class="current-menu-item"><a href="' . esc_url(home_url('/')) . '">Hjem</a></li>';
    echo '<li><a href="' . esc_url(home_url('/om-mig')) . '">Om Momentus Shift</a></li>';
    echo '<li class="menu-item-has-children">';
    echo '<a href="#">Forløb</a>';
    echo '<ul class="sub-menu">';
    echo '<li><a href="' . esc_url(home_url('/ledere')) . '">Lederudvikling</a></li>';
    echo '<li><a href="' . esc_url(home_url('/specialister')) . '">Samarbejde</a></li>';
    echo '<li><a href="' . esc_url(home_url('/organisationsudvikling')) . '">Organisationsudvikling</a></li>';
    echo '</ul>';
    echo '</li>';
    echo '<li><a href="' . esc_url(home_url('/blog')) . '">Vidensbank</a></li>';
    echo '<li><a href="' . esc_url(home_url('/kontakt')) . '" class="nav-cta">Kontakt</a></li>';
    echo '</ul>';
}
