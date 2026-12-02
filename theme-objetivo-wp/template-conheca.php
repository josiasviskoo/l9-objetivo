<?php
/**
 * Template Name: Conheça o Objetivo (página de escolha)
 *
 * Página roteadora (hub) do botão "Conheça o Objetivo": primeira tela
 * dividida na diagonal entre Objetivo Jr. e Objetivo São Carlos, cada lado
 * com descrição breve e botão para a sua landing page. Textos e imagens em
 * Personalizar → Conteúdo do site Objetivo → Conheça o Objetivo.
 * Conteúdo digitado no editor da página (opcional) aparece abaixo.
 */
get_header();
$marcas = objetivo_conheca_marcas();
?>

<main id="content">
	<section class="conheca-hub" aria-label="<?php esc_attr_e( 'Escolha o segmento', 'objetivo' ); ?>">
		<?php if ( objetivo_opt( 'conheca', 'hub_title' ) ) : ?>
			<h1 class="conheca-hub-title"><?php echo objetivo_kses_em( objetivo_opt( 'conheca', 'hub_title' ) ); ?></h1>
		<?php endif; ?>

		<?php foreach ( $marcas as $marca ) :
			$bg = $marca['hub_image'] ? 'background-image:url(' . esc_url( $marca['hub_image'] ) . ');' : '';
			?>
			<a class="conheca-side conheca-side--<?php echo esc_attr( $marca['key'] ); ?><?php echo $marca['hub_image'] ? ' has-image' : ''; ?>" href="<?php echo esc_url( objetivo_conheca_lp_url( $marca ) ); ?>">
				<span class="conheca-side-bg" style="<?php echo esc_attr( $bg ); ?>" aria-hidden="true"></span>
				<span class="conheca-side-inner">
					<span class="conheca-side-etapas"><?php echo esc_html( $marca['etapas'] ); ?></span>
					<span class="conheca-side-title"><?php echo esc_html( $marca['title'] ); ?></span>
					<span class="conheca-side-desc"><?php echo esc_html( $marca['desc'] ); ?></span>
					<span class="conheca-side-btn"><?php echo esc_html( $marca['btn'] ); ?> →</span>
				</span>
			</a>
		<?php endforeach; ?>
	</section>

	<?php while ( have_posts() ) : the_post();
		if ( get_the_content() ) : ?>
			<div class="container page-content">
				<?php the_content(); ?>
			</div>
		<?php endif;
	endwhile; ?>
</main>

<?php get_footer(); ?>
