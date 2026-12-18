<?php
/**
 * Title: El ritual Almaé
 * Slug: almae/ritual
 * Categories: almae
 * Inserter: yes
 */
$steps = array(
	array( 'I', 'Elige tu intención', 'Piensa en lo que quieres cultivar: calma, un nuevo comienzo, equilibrio o buena fortuna.' ),
	array( 'II', 'Póntela con una respiración', 'Al ajustarla en tu muñeca, inhala profundo y repite tu intención en voz baja.' ),
	array( 'III', 'Vuelve a ella', 'Durante el día, cuando la mires, haz una pausa breve. Es un recordatorio para volver a ti.' ),
);
?>
<!-- wp:group {"anchor":"ritual","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|60"}},"backgroundColor":"accent-5","layout":{"type":"constrained","contentSize":"1100px"}} -->
<div id="ritual" class="wp-block-group alignfull has-accent-5-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center","className":"almae-eyebrow","style":{"typography":{"fontSize":"0.75rem"}},"textColor":"accent-1"} -->
<p class="has-text-align-center almae-eyebrow has-accent-1-color has-text-color" style="font-size:0.75rem">El ritual</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"clamp(2rem, 4vw, 3rem)"}}} -->
<h2 class="wp-block-heading has-text-align-center" style="font-size:clamp(2rem, 4vw, 3rem)">Cómo usar tu pulsera</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60","top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns">
<?php foreach ( $steps as $step ) : ?>
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"align":"center","className":"almae-step-number","style":{"typography":{"fontSize":"2.5rem","lineHeight":"1"}},"textColor":"accent-1"} -->
<p class="has-text-align-center almae-step-number has-accent-1-color has-text-color" style="font-size:2.5rem;line-height:1"><?php echo esc_html( $step[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontSize":"1.5rem"}}} -->
<h3 class="wp-block-heading has-text-align-center" style="font-size:1.5rem"><?php echo esc_html( $step[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"0.9375rem"}},"textColor":"accent-4"} -->
<p class="has-text-align-center has-accent-4-color has-text-color" style="font-size:0.9375rem"><?php echo esc_html( $step[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
