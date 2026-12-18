<?php
/**
 * Title: Portada Almaé
 * Slug: almae/hero
 * Categories: almae, banner
 * Inserter: yes
 */
$img = esc_url( get_theme_file_uri( 'assets/images/ritual-meditacion.webp' ) );
?>
<!-- wp:cover {"url":"<?php echo $img; ?>","dimRatio":30,"overlayColor":"contrast","isUserOverlayColor":true,"focalPoint":{"x":0.62,"y":0.4},"minHeight":86,"minHeightUnit":"vh","contentPosition":"center left","isDark":true,"align":"full","className":"almae-hero","style":{"spacing":{"padding":{"left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}}} -->
<div class="wp-block-cover alignfull is-dark has-custom-content-position is-position-center-left almae-hero" style="padding-right:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);min-height:86vh"><span aria-hidden="true" class="wp-block-cover__background has-contrast-background-color has-background-dim-30 has-background-dim"></span><img class="wp-block-cover__image-background" alt="Mujer en pausa, con los ojos cerrados, usando una pulsera Almaé" src="<?php echo $img; ?>" style="object-position:62% 40%" data-object-fit="cover" data-object-position="62% 40%"/><div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"560px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"almae-eyebrow","style":{"typography":{"fontSize":"0.75rem"}},"textColor":"base"} -->
<p class="almae-eyebrow has-base-color has-text-color" style="font-size:0.75rem">Joyería con intención</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(2.6rem, 6vw, 4.75rem)","lineHeight":"1.05"}},"textColor":"base"} -->
<h1 class="wp-block-heading has-base-color has-text-color" style="font-size:clamp(2.6rem, 6vw, 4.75rem);line-height:1.05">Pequeños rituales para volver a ti</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.125rem"}},"textColor":"base"} -->
<p class="has-base-color has-text-color" style="font-size:1.125rem">Pulseras hechas a mano y cajas de regalo para acompañar tus pausas, tus comienzos y tus intenciones.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button {"backgroundColor":"base","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-base-background-color has-text-color has-background wp-element-button" href="/#colecciones">Ver colecciones</a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"base","className":"is-style-outline","style":{"border":{"color":"#FBF8F3","width":"1px"}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-base-color has-text-color has-border-color wp-element-button" href="/#cajas" style="border-color:#FBF8F3;border-width:1px">Cajas de regalo</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
