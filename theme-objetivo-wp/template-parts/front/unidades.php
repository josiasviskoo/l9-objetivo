<?php
/**
 * Unidades da home, logo abaixo da seção "Motivos para estudar no
 * Objetivo", agrupadas em blocos por segmento (guia de ajustes nov/2026,
 * item 3): Objetivo Jr., Colégio Objetivo e Curso Objetivo - o visitante
 * reconhece de cara qual unidade atende qual etapa.
 *
 * Dados das unidades: objetivo_unidades() em inc/setup.php (também usada
 * no rodapé). Grupos: objetivo_unidades_grupos() em inc/conheca.php.
 * Cada card tem só o botão "Agendar visita" (o link do Google continua no
 * endereço do rodapé).
 */
$unidades = objetivo_unidades();
$grupos   = objetivo_unidades_grupos();
?>
<section class="unidades-grupos" id="unidades">
	<div class="container">
		<div class="unidades-header">
			<p class="section-label" style="justify-content:center;"><?php echo esc_html( objetivo_opt( 'sec_unidades', 'label' ) ); ?></p>
			<h2 class="section-title" style="margin:0 auto .8rem;"><?php echo objetivo_kses_em( objetivo_opt( 'sec_unidades', 'title' ) ); ?></h2>
			<p class="section-desc" style="margin:0 auto;"><?php echo esc_html( objetivo_opt( 'sec_unidades', 'desc' ) ); ?></p>
		</div>

		<div class="unidades-grupos-grid">
			<?php foreach ( $grupos as $grupo_key => $grupo ) : ?>
				<div class="unidades-grupo unidades-grupo--<?php echo esc_attr( $grupo_key ); ?>">
					<div class="unidades-grupo-head">
						<h3><?php echo esc_html( $grupo['title'] ); ?></h3>
						<p><?php echo esc_html( $grupo['etapas'] ); ?></p>
					</div>
					<div class="unidades-grupo-list">
						<?php foreach ( $grupo['unidades'] as $chave ) :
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
								<?php if ( ! empty( $unidade['address'] ) ) : ?>
									<p class="unidade-card-row"><span class="ico">📍</span><span><?php echo esc_html( $unidade['address'] ); ?></span></p>
								<?php endif; ?>
								<?php if ( ! empty( $unidade['phone'] ) ) : ?>
									<p class="unidade-card-row"><span class="ico">📞</span><span><?php echo esc_html( $unidade['phone'] ); ?></span></p>
								<?php endif; ?>
								<?php if ( ! empty( $unidade['url'] ) ) : ?>
									<div class="unidade-card-links">
										<a href="<?php echo esc_url( $unidade['url'] ); ?>" class="unidade-card-btn" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Agendar visita', 'objetivo' ); ?></a>
									</div>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
