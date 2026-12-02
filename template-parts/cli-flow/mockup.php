<?php
/**
 * CLI Flow — Mockup com seletor flutuante.
 *
 * Slider de telas com seletor dark sobreposto na parte inferior da imagem.
 * As telas ficam lado a lado num trilho que desliza na troca de aba
 * (page-cli-flow.js). A moldura translúcida, os cantos e a sombra são CSS; a
 * arte é só a tela. O conjunto tem a proporção do Figma (1316×691) e desbota
 * a base para o branco. No celular, a lupa abre a tela ampliada num <dialog>; o fundo azul do hero continua atrás do
 * mockup até ~62% da altura dele, com a textura do Figma
 * (assets/img/cf-hero-textura.png) apoiada na divisa azul/branco.
 *
 * @package Cliconnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$legenda = cliconnect_campo_pagina( 'cf_mockup_legenda' );
$ampliar = cliconnect_campo_pagina( 'cf_mockup_ampliar' );

$abas = array();
for ( $i = 1; $i <= 3; $i++ ) {
	$label  = cliconnect_campo_pagina( "cf_mockup_{$i}_label" );
	$imagem = cliconnect_campo_pagina( "cf_mockup_{$i}_imagem" );
	if ( $label || $imagem ) {
		$abas[] = array(
			'indice' => $i,
			'label'  => $label,
			'imagem' => $imagem,
		);
	}
}

if ( ! $abas ) {
	return;
}
?>
<section class="cf-mockup">
	<div class="container">

		<div class="cf-mockup__viewport">
			<?php /* Moldura: recorta a tela e desbota a base para o branco ---- */ ?>
			<div class="cf-mockup__moldura">
			<div class="cf-mockup__janela">
			<div class="cf-mockup__trilho" data-cf-mockup-trilho>
			<?php foreach ( $abas as $index => $aba ) : ?>
				<div
					class="cf-mockup__painel<?php echo 0 === $index ? ' ativo' : ''; ?>"
					data-cf-panel="<?php echo absint( $aba['indice'] ); ?>"
					<?php echo 0 === $index ? '' : 'aria-hidden="true"'; ?>
				>
					<?php if ( $aba['imagem'] ) : ?>
						<?php
						echo wp_get_attachment_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							(int) $aba['imagem'],
							'full',
							false,
							array(
								'class'   => 'cf-mockup__img',
								'alt'     => esc_attr( $aba['label'] ?? '' ),
								'loading' => 0 === $index ? 'eager' : 'lazy',
							)
						);
						?>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
			</div>
			</div>
			<?php if ( $ampliar ) : ?>
				<button class="cf-mockup__lupa" type="button" aria-label="<?php echo esc_attr( $ampliar ); ?>" data-cf-ampliar>
					<?php echo cliconnect_icone_ms( 'zoom_in' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapa internamente. ?>
				</button>
			<?php endif; ?>
			</div>

			<?php /* Seletor flutuante (dark bar) ------------------------------ */ ?>
			<div class="cf-mockup__seletor">
				<div class="cf-mockup__seletor-bar" role="tablist" aria-label="<?php esc_attr_e( 'Capturas de tela', 'cli' ); ?>">
					<?php foreach ( $abas as $index => $aba ) : ?>
						<button
							class="cf-mockup__tab<?php echo 0 === $index ? ' ativo' : ''; ?>"
							role="tab"
							type="button"
							aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
							data-cf-mockup-tab="<?php echo absint( $aba['indice'] ); ?>"
						>
							<?php echo esc_html( $aba['label'] ); ?>
						</button>
					<?php endforeach; ?>
				</div>

				<?php if ( $legenda ) : ?>
					<p class="cf-mockup__legenda"><?php echo esc_html( $legenda ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( $ampliar ) : ?>
			<dialog class="cf-ampliada" aria-label="<?php echo esc_attr( $ampliar ); ?>" data-cf-ampliada>
				<button class="cf-ampliada__fechar" type="button" aria-label="<?php esc_attr_e( 'Fechar', 'cli' ); ?>" data-cf-ampliada-fechar>
					<?php echo cliconnect_icone( 'fechar', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG estático do tema. ?>
				</button>
				<?php /* O JS põe aqui uma cópia da tela ativa. */ ?>
				<div class="cf-ampliada__rolagem" tabindex="0" data-cf-ampliada-rolagem></div>
			</dialog>
		<?php endif; ?>

	</div>
</section>
