<?php
/**
 * Template Name: Landing page - Objetivo Jr.
 *
 * Landing page do Objetivo Jr. (Educação Infantil ao 5º ano), destino do
 * lado esquerdo da página "Conheça o Objetivo". Ver
 * template-parts/conheca/landing.php.
 */
get_header();
get_template_part( 'template-parts/conheca/landing', null, array( 'marca' => 'jr' ) );
get_footer();
