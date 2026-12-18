<?php
/**
 * Title: Cajas de regalo Almaé
 * Slug: almae/cajas
 * Categories: almae
 * Inserter: yes
 */
$boxes = array(
	array( 'caja-calma.webp', 'Caja Calma', 'Pulsera Calma, vela en forma de rosa, amatista en bruto, lavanda seca y tarjeta de afirmación.', 'Caja de regalo Calma con pulsera violeta, vela de rosa, amatista y lavanda' ),
	array( 'caja-abundancia.webp', 'Caja Abundancia', 'Pulsera de aventurina verde, vela de soja, piedra en bruto, dije de loto, bolsita de terciopelo y tarjeta de intención.', 'Caja de regalo Abundancia con pulsera de aventurina, vela de soja y bolsita' ),
);
?>
<!-- wp:group {"anchor":"cajas","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"1100px"}} -->
<div id="cajas" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center","className":"almae-eyebrow","style":{"typography":{"fontSize":"0.75rem"}},"textColor":"accent-1"} -->
<p class="has-text-align-center almae-eyebrow has-accent-1-color has-text-color" style="font-size:0.75rem">Cajas de regalo</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"clamp(2rem, 4vw, 3rem)"}}} -->
<h2 class="wp-block-heading has-text-align-center" style="font-size:clamp(2rem, 4vw, 3rem)">Un ritual completo, listo para regalar</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"accent-4"} -->
<p class="has-text-align-center has-accent-4-color has-text-color">Para cumpleaños, nuevos trabajos o simplemente para decirle a alguien que piensas en su bienestar.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60","top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns">
<?php foreach ( $boxes as $box ) : $src = esc_url( get_theme_file_uri( 'assets/images/' . $box[0] ) ); ?>
<!-- wp:column {"className":"almae-card"} -->
<div class="wp-block-column almae-card"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full"><a href="/shop/"><img src="<?php echo $src; ?>" alt="<?php echo esc_attr( $box[3] ); ?>" style="aspect-ratio:1;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.875rem"},"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h3 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--30);font-size:1.875rem"><?php echo esc_html( $box[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9375rem"}},"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color" style="font-size:0.9375rem"><?php echo esc_html( $box[2] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline","style":{"border":{"width":"1px"}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/shop/" style="border-width:1px">Ver la caja</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
