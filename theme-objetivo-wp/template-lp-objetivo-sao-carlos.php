<?php
/**
 * Template Name: Landing page - Objetivo São Carlos
 *
 * Landing page do Objetivo São Carlos (6º ano ao pré-vestibular), destino
 * do lado direito da página "Conheça o Objetivo". Ver
 * template-parts/conheca/landing.php.
 */
get_header();
get_template_part( 'template-parts/conheca/landing', null, array( 'marca' => 'sc' ) );
get_footer();
