<?php
/**
 * Title: Valores Almaé
 * Slug: almae/valores
 * Categories: almae
 * Inserter: yes
 */
$items = array(
	array( 'Hecho a mano', 'Cada pulsera se arma pieza por pieza, con atención al detalle.' ),
	array( 'Una intención en cada pieza', 'Calma, nuevos comienzos, equilibrio o buena fortuna: elige la tuya.' ),
	array( 'Listo para regalar', 'Llega en su bolsita o caja, con una tarjeta para escribir tu intención.' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"accent-5","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-accent-5-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns">
<?php foreach ( $items as $item ) : ?>
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontSize":"1.5rem"}}} -->
<h3 class="wp-block-heading has-text-align-center" style="font-size:1.5rem"><?php echo esc_html( $item[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"0.9375rem"}},"textColor":"accent-4"} -->
<p class="has-text-align-center has-accent-4-color has-text-color" style="font-size:0.9375rem"><?php echo esc_html( $item[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
