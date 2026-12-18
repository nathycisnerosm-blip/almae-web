<?php
/**
 * Title: Colecciones Almaé
 * Slug: almae/colecciones
 * Categories: almae
 * Inserter: yes
 */
$cards = array(
	array( 'calma-muneca.webp', 'Calma', 'Tonos violetas y azules para bajar el ritmo y darte una pausa.', 'Pulsera Calma en tonos violeta y azul, puesta en la muñeca' ),
	array( 'nuevos-comienzos.webp', 'Nuevos Comienzos', 'Para cerrar una etapa y abrir otra con claridad.', 'Pulsera Nuevos Comienzos sobre la palma de una mano, al amanecer' ),
	array( 'buena-fortuna.webp', 'Buena Fortuna', 'Aventurina verde y detalles dorados para salir con buena energía.', 'Pulsera Buena Fortuna de aventurina verde con separadores dorados' ),
);
?>
<!-- wp:group {"anchor":"colecciones","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div id="colecciones" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center","className":"almae-eyebrow","style":{"typography":{"fontSize":"0.75rem"}},"textColor":"accent-1"} -->
<p class="has-text-align-center almae-eyebrow has-accent-1-color has-text-color" style="font-size:0.75rem">Colecciones</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"clamp(2rem, 4vw, 3rem)"}}} -->
<h2 class="wp-block-heading has-text-align-center" style="font-size:clamp(2rem, 4vw, 3rem)">Una pulsera para cada intención</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"accent-4"} -->
<p class="has-text-align-center has-accent-4-color has-text-color">Elige la que te acompañe hoy. Póntela, respira y vuelve a ella cada vez que la mires.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns">
<?php foreach ( $cards as $card ) : $src = esc_url( get_theme_file_uri( 'assets/images/' . $card[0] ) ); ?>
<!-- wp:column {"className":"almae-card"} -->
<div class="wp-block-column almae-card"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full"><a href="/shop/"><img src="<?php echo $src; ?>" alt="<?php echo esc_attr( $card[3] ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.75rem"},"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h3 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--30);font-size:1.75rem"><a href="/shop/"><?php echo esc_html( $card[1] ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9375rem"}},"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color" style="font-size:0.9375rem"><?php echo esc_html( $card[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/shop/">Ver toda la tienda</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
