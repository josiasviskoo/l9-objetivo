<?php
/**
 * "Conheça o Objetivo" (guia de ajustes nov/2026, itens 2 e 3):
 *
 * - Página de escolha (hub) com a tela dividida na diagonal entre
 *   Objetivo Jr. e Objetivo São Carlos  → template-conheca.php
 * - Duas landing pages, uma por marca      → template-lp-objetivo-jr.php
 *                                            template-lp-objetivo-sao-carlos.php
 * - Agrupamento das unidades por segmento usado na home.
 *
 * Textos, imagens e links ficam em Personalizar → Conteúdo do site
 * Objetivo → "Conheça o Objetivo" (campos definidos em inc/customizer.php).
 * As 3 páginas são criadas sozinhas uma única vez (migração no fim deste
 * arquivo), e o botão "Conheça o Objetivo" do topo passa a apontar para o
 * hub.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Blocos de unidades da home (3 blocos). As chaves são as de
 * objetivo_unidades() em inc/setup.php.
 */
function objetivo_unidades_grupos() {
	return array(
		'jr'      => array(
			'title'    => 'Objetivo Jr.',
			'etapas'   => 'Educação Infantil ao 5º ano do Ensino Fundamental I',
			'unidades' => array( 'infantil', 'fund1-campos-salles', 'fund1-jesuino' ),
		),
		'colegio' => array(
			'title'    => 'Colégio Objetivo',
			'etapas'   => '6º ano do Ensino Fundamental II ao Ensino Médio',
			'unidades' => array( 'jesuino', 'sao-joaquim' ),
		),
		'curso'   => array(
			'title'    => 'Curso Objetivo',
			'etapas'   => 'Pré-vestibular',
			'unidades' => array( 'pre-vestibular' ),
		),
	);
}

/**
 * As duas marcas do hub/landing pages. "segmentos" lista as páginas de
 * cada etapa; como o slug real pode variar, cada etapa aceita mais de um
 * slug candidato - o primeiro que existir no site é usado.
 */
function objetivo_conheca_marcas() {
	return array(
		'jr' => array(
			'key'       => 'jr',
			'title'     => objetivo_opt( 'conheca', 'jr_title' ),
			'etapas'    => 'Educação Infantil ao 5º ano',
			'desc'      => objetivo_opt( 'conheca', 'jr_desc' ),
			'btn'       => objetivo_opt( 'conheca', 'jr_btn' ),
			'hub_image' => objetivo_opt( 'conheca', 'jr_image' ),
			'lp_image'  => objetivo_opt( 'conheca', 'jr_lp_image' ),
			'lp_intro'  => objetivo_opt( 'conheca', 'jr_lp_intro' ),
			'instagram' => objetivo_opt( 'conheca', 'jr_instagram' ) ? objetivo_opt( 'conheca', 'jr_instagram' ) : objetivo_opt( 'footer', 'instagram_junior_url' ),
			'slug'      => 'objetivo-jr',
			'unidades'  => array( 'infantil', 'fund1-campos-salles', 'fund1-jesuino' ),
			'segmentos' => array(
				array( 'Educação Infantil', 'Berçário ao Pré-escola', array( 'educacao-infantil' ) ),
				array( 'Ensino Fundamental I', '1º ao 5º ano', array( 'ensino-fundamental-i', 'ensino-fundamental-1', 'ensino-fundamental' ) ),
			),
		),
		'sc' => array(
			'key'       => 'sc',
			'title'     => objetivo_opt( 'conheca', 'sc_title' ),
			'etapas'    => '6º ano ao pré-vestibular',
			'desc'      => objetivo_opt( 'conheca', 'sc_desc' ),
			'btn'       => objetivo_opt( 'conheca', 'sc_btn' ),
			'hub_image' => objetivo_opt( 'conheca', 'sc_image' ),
			'lp_image'  => objetivo_opt( 'conheca', 'sc_lp_image' ),
			'lp_intro'  => objetivo_opt( 'conheca', 'sc_lp_intro' ),
			'instagram' => objetivo_opt( 'conheca', 'sc_instagram' ) ? objetivo_opt( 'conheca', 'sc_instagram' ) : objetivo_opt( 'footer', 'instagram_url' ),
			'slug'      => 'objetivo-sao-carlos',
			'unidades'  => array( 'jesuino', 'sao-joaquim', 'pre-vestibular' ),
			'segmentos' => array(
				array( 'Ensino Fundamental II', '6º ao 9º ano', array( 'ensino-fundamental-ii', 'ensino-fundamental-2' ) ),
				array( 'Ensino Médio', '1ª à 3ª série', array( 'ensino-medio' ) ),
				array( 'Pré-Vestibular', 'Curso Extensivo', array( 'cursinho-extensivo-pre-vestibular', 'cursinho-pre-vestibular', 'pre-vestibular' ) ),
			),
		),
	);
}

/** URL da primeira página existente entre os slugs candidatos ('' se nenhuma). */
function objetivo_conheca_find_page_url( $slugs ) {
	foreach ( (array) $slugs as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			return get_permalink( $page );
		}
	}
	return '';
}

/** URL da landing page de uma marca (ou '#' se ainda não existir). */
function objetivo_conheca_lp_url( $marca ) {
	$url = objetivo_conheca_find_page_url( array( $marca['slug'] ) );
	return $url ? $url : '#';
}

/**
 * Cria as 3 páginas (hub + 2 landing pages) uma única vez e aponta o botão
 * "Conheça o Objetivo" do topo para o hub - só se o botão ainda estiver
 * sem destino ("#" ou vazio), para não sobrescrever um link já escolhido.
 */
function objetivo_migrate_conheca_pages() {
	if ( get_option( 'objetivo_migrated_conheca_pages_v1' ) ) {
		return;
	}

	$pages = array(
		'conheca-o-objetivo'  => array( 'Conheça o Objetivo', 'template-conheca.php' ),
		'objetivo-jr'         => array( 'Objetivo Jr.', 'template-lp-objetivo-jr.php' ),
		'objetivo-sao-carlos' => array( 'Objetivo São Carlos', 'template-lp-objetivo-sao-carlos.php' ),
	);

	$hub_id = 0;
	foreach ( $pages as $slug => $page ) {
		list( $title, $template ) = $page;
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$page_id = $existing->ID;
		} else {
			$page_id = wp_insert_post( array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => '',
			) );
			if ( is_wp_error( $page_id ) || ! $page_id ) {
				continue;
			}
		}
		update_post_meta( $page_id, '_wp_page_template', $template );
		if ( 'conheca-o-objetivo' === $slug ) {
			$hub_id = $page_id;
		}
	}

	if ( $hub_id ) {
		$current = trim( (string) get_theme_mod( 'objetivo_contato_topbar_cta_url', '#' ) );
		$sem_destino = array( '', '#', home_url( '/' ), home_url( '/#' ), untrailingslashit( home_url() ) . '#' );
		if ( in_array( $current, $sem_destino, true ) ) {
			set_theme_mod( 'objetivo_contato_topbar_cta_url', get_permalink( $hub_id ) );
		}
	}

	update_option( 'objetivo_migrated_conheca_pages_v1', 1 );
}
add_action( 'init', 'objetivo_migrate_conheca_pages', 23 );

/** Classe no <body> para o hub ocupar a tela inteira sem o page-hero. */
function objetivo_conheca_body_class( $classes ) {
	if ( is_page_template( 'template-conheca.php' ) ) {
		$classes[] = 'is-conheca-hub';
	}
	if ( is_page_template( array( 'template-lp-objetivo-jr.php', 'template-lp-objetivo-sao-carlos.php' ) ) ) {
		$classes[] = 'is-conheca-lp';
	}
	return $classes;
}
add_filter( 'body_class', 'objetivo_conheca_body_class' );
