<?php
/**
 * Corpo das landing pages Objetivo Jr. / Objetivo São Carlos.
 *
 * 1. Topo com imagem, nome, etapas, texto de abertura e botões (Agendar
 *    visita + Instagram).
 * 2. Etapas atendidas, com link para a página de cada segmento (quando
 *    existir no site).
 * 3. Conteúdo livre digitado no editor da página (opcional).
 * 4. Motivos para estudar no Objetivo (mesma seção da home).
 * 5. Unidades da marca, com "Agendar visita".
 * 6. Faixa final com o Instagram da marca.
 *
 * @var array $args { marca: 'jr'|'sc' }
 */
$marcas   = objetivo_conheca_marcas();
$marca    = $marcas[ $args['marca'] ?? 'jr' ] ?? $marcas['jr'];
$unidades = objetivo_unidades();

// Primeiro WhatsApp de agendamento da marca, para o botão do topo.
$agendar_url = '';
foreach ( $marca['unidades'] as $chave ) {
	if ( ! empty( $unidades[ $chave ]['url'] ) ) {
		$agendar_url = $unidades[ $chave ]['url'];
		break;
	}
}
$bg = $marca['lp_image'] ? 'background-image:url(' . esc_url( $marca['lp_image'] ) . ');' : '';
?>
<main id="content" class="conheca-lp conheca-lp--<?php echo esc_attr( $marca['key'] ); ?>">

	<section class="conheca-lp-hero<?php echo $marca['lp_image'] ? ' has-image' : ''; ?>">
		<span class="conheca-lp-hero-bg" style="<?php echo esc_attr( $bg ); ?>" aria-hidden="true"></span>
		<div class="container conheca-lp-hero-inner">
			<p class="conheca-lp-etapas"><?php echo esc_html( $marca['etapas'] ); ?></p>
			<h1><?php echo esc_html( $marca['title'] ); ?></h1>
			<p class="conheca-lp-intro"><?php echo esc_html( $marca['lp_intro'] ); ?></p>
			<div class="conheca-lp-actions">
				<?php if ( $agendar_url ) : ?>
					<a class="conheca-btn conheca-btn--gold" href="<?php echo esc_url( $agendar_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Agendar visita', 'objetivo' ); ?></a>
				<?php endif; ?>
				<?php if ( $marca['instagram'] ) : ?>
					<a class="conheca-btn conheca-btn--ghost" href="<?php echo esc_url( $marca['instagram'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Siga no Instagram', 'objetivo' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="conheca-lp-segmentos">
		<div class="container">
			<p class="section-label" style="justify-content:center;"><?php esc_html_e( 'Etapas atendidas', 'objetivo' ); ?></p>
			<h2 class="section-title" style="margin:0 auto 2rem;text-align:center;"><?php echo esc_html( $marca['etapas'] ); ?></h2>
			<div class="conheca-lp-seg-grid">
				<?php foreach ( $marca['segmentos'] as $seg ) :
					list( $seg_title, $seg_sub, $seg_slugs ) = $seg;
					$seg_url = objetivo_conheca_find_page_url( $seg_slugs );
					$tag     = $seg_url ? 'a' : 'div';
					?>
					<<?php echo $tag; // phpcs:ignore ?> class="conheca-lp-seg"<?php echo $seg_url ? ' href="' . esc_url( $seg_url ) . '"' : ''; ?>>
						<strong><?php echo esc_html( $seg_title ); ?></strong>
						<span><?php echo esc_html( $seg_sub ); ?></span>
						<?php if ( $seg_url ) : ?><em><?php esc_html_e( 'Saiba mais →', 'objetivo' ); ?></em><?php endif; ?>
					</<?php echo $tag; // phpcs:ignore ?>>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php while ( have_posts() ) : the_post();
		if ( get_the_content() ) : ?>
			<section class="conheca-lp-content">
				<div class="container page-content">
					<?php the_content(); ?>
				</div>
			</section>
		<?php endif;
	endwhile; ?>

	<?php get_template_part( 'template-parts/front/motivos' ); ?>

	<section class="conheca-lp-unidades">
		<div class="container">
			<p class="section-label" style="justify-content:center;"><?php esc_html_e( 'Nossas unidades', 'objetivo' ); ?></p>
			<h2 class="section-title" style="margin:0 auto 2rem;text-align:center;"><?php esc_html_e( 'Venha nos conhecer', 'objetivo' ); ?></h2>
			<div class="unidades-grupo-list conheca-lp-unid-grid">
				<?php foreach ( $marca['unidades'] as $chave ) :
					if ( empty( $unidades[ $chave ] ) ) {
						continue;
					}
					$unidade = $unidades[ $chave ];
					?>
					<div class="unidade-card">
						<?php if ( ! empty( $unidade['badge'] ) ) : ?>
							<span class="unidade-card-badge"><?php echo esc_html( $unidade['badge'] ); ?></span>
						<?php endif; ?>
						<h4><?php echo esc_html( $unidade['title'] ); ?></h4>
						<p class="unidade-card-row"><span class="ico">📍</span><span><?php echo esc_html( $unidade['address'] ); ?></span></p>
						<p class="unidade-card-row"><span class="ico">📞</span><span><?php echo esc_html( $unidade['phone'] ); ?></span></p>
						<?php if ( ! empty( $unidade['url'] ) ) : ?>
							<div class="unidade-card-links">
								<a href="<?php echo esc_url( $unidade['url'] ); ?>" class="unidade-card-btn" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Agendar visita', 'objetivo' ); ?></a>
							</div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php if ( $marca['instagram'] ) : ?>
		<section class="conheca-lp-insta">
			<div class="container">
				<h2><?php printf( esc_html__( 'Acompanhe o dia a dia do %s', 'objetivo' ), esc_html( $marca['title'] ) ); ?></h2>
				<a class="conheca-btn conheca-btn--gold" href="<?php echo esc_url( $marca['instagram'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Ver no Instagram', 'objetivo' ); ?></a>
			</div>
		</section>
	<?php endif; ?>
</main>
