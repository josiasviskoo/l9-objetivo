<?php
/**
 * Ajustes pedidos no "Guia visual de ajustes do site do Objetivo"
 * (estado das páginas em 18/11/2026). Tudo aqui é reversível sem mexer no
 * banco: os itens de menu e as páginas continuam existindo, só deixam de
 * aparecer para o visitante.
 *
 * 1. Esconder itens do menu principal (Exame de bolsas, Sobre, Shop) -
 *    lista editável em Personalizar → Cabeçalho.
 * 2. Página "Unidades": remover o botão "Informações" (link do Google) dos
 *    cards e deixar só "Agendar visita", centralizado.
 * 3. Não mostrar avisos/erros do PHP para o visitante (o aviso do Elementor
 *    "Attempt to read property ID on null" aparecia acima do cabeçalho).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * 3. Avisos técnicos no topo das páginas
 * ---------------------------------------------------------------------- */

/**
 * Desliga a exibição de erros no front-end. Os erros continuam indo para o
 * log se WP_DEBUG_LOG estiver ligado no wp-config.php. Para depurar na
 * tela de novo, defina OBJETIVO_SHOW_PHP_ERRORS como true no wp-config.php.
 *
 * Avisos gerados antes do tema carregar (dentro de plugins, no
 * carregamento) não são alcançados daqui - para esses, o certo é
 * define( 'WP_DEBUG_DISPLAY', false ) no wp-config.php.
 */
function objetivo_hide_php_errors_on_front() {
	if ( defined( 'OBJETIVO_SHOW_PHP_ERRORS' ) && OBJETIVO_SHOW_PHP_ERRORS ) {
		return;
	}
	if ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return;
	}
	@ini_set( 'display_errors', '0' ); // phpcs:ignore WordPress.PHP.NoSilencedErrors,WordPress.PHP.IniSet
}
objetivo_hide_php_errors_on_front();

/* -------------------------------------------------------------------------
 * 1. Itens ocultos no menu principal
 * ---------------------------------------------------------------------- */

function objetivo_normalize_menu_title( $title ) {
	$title = wp_strip_all_tags( (string) $title );
	$title = remove_accents( html_entity_decode( $title, ENT_QUOTES, 'UTF-8' ) );
	$title = preg_replace( '/\s+/', ' ', $title );
	return strtolower( trim( $title ) );
}

function objetivo_hidden_menu_titles() {
	$raw = (string) objetivo_opt( 'header', 'menu_ocultos' );
	$out = array();
	foreach ( explode( ',', $raw ) as $part ) {
		$part = objetivo_normalize_menu_title( $part );
		if ( '' !== $part ) {
			$out[] = $part;
		}
	}
	return $out;
}

/**
 * Remove do menu principal os itens cujo título bate exatamente (sem
 * diferenciar maiúsculas/acentos) com a lista do Customizer - e os
 * subitens deles. O item "Shop" também é reconhecido pela classe
 * menu-item-shop (inc/woocommerce.php), caso tenha sido renomeado.
 */
function objetivo_filter_hidden_menu_items( $items, $args ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $items;
	}

	$hidden = objetivo_hidden_menu_titles();
	if ( ! $hidden ) {
		return $items;
	}

	$removed = array();
	foreach ( $items as $item ) {
		$title   = objetivo_normalize_menu_title( $item->title );
		$is_shop = in_array( 'menu-item-shop', (array) $item->classes, true );
		if ( in_array( $title, $hidden, true ) || ( $is_shop && in_array( 'shop', $hidden, true ) ) ) {
			$removed[ (int) $item->ID ] = true;
		}
	}
	if ( ! $removed ) {
		return $items;
	}

	// Subitens de itens removidos também saem (o array vem em ordem de
	// menu, pai antes dos filhos).
	$kept = array();
	foreach ( $items as $item ) {
		if ( isset( $removed[ (int) $item->ID ] ) || isset( $removed[ (int) $item->menu_item_parent ] ) ) {
			$removed[ (int) $item->ID ] = true;
			continue;
		}
		$kept[] = $item;
	}
	return $kept;
}
add_filter( 'wp_nav_menu_objects', 'objetivo_filter_hidden_menu_items', 20, 2 );

/* -------------------------------------------------------------------------
 * 2. Página "Unidades": só o botão "Agendar visita"
 * ---------------------------------------------------------------------- */

/**
 * O conteúdo da página Unidades foi colado no editor a partir de
 * Conteúdo das Páginas/HTML/unidades.html. Em vez de exigir que alguém
 * cole o HTML de novo, o botão "Informações" (link do Google) é removido
 * na saída - funciona com o editor de blocos, HTML personalizado e
 * Elementor (prioridade alta, depois do Elementor montar o conteúdo).
 * O CSS em style-main.css centraliza o botão que sobra.
 */
function objetivo_remove_unidades_info_button( $content ) {
	if ( false === strpos( $content, 'unit-card-actions' ) ) {
		return $content;
	}
	$clean = preg_replace(
		'~\s*<a\b[^>]*\bclass="[^"]*\bbtn-outline\b[^"]*"[^>]*>\s*Informa(?:ç|&ccedil;|&#231;)(?:õ|&otilde;|&#245;)es\s*</a>~iu',
		'',
		$content
	);
	// Se a regex falhar por qualquer motivo, nunca apagar o conteúdo.
	return null === $clean ? $content : $clean;
}
add_filter( 'the_content', 'objetivo_remove_unidades_info_button', 999 );
