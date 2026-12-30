<?php
/**
 * Title: Hero with call to action
 * Slug: kheroa/hero
 * Categories: kheroa, banner
 * Viewport Width: 1280
 * Description: A page opening with the main heading, a short summary and two buttons. Use it with the Full width template, which has no automatic title.
 *
 * @package Kheroa
 * @since 0.1.0
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-section-surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-section-surface" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--40)">

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'A clear promise in one line', 'kheroa' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Explain in one or two sentences who you help and what they get. Search engines and AI assistants quote this paragraph, so make it concrete.', 'kheroa' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">

<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Get in touch', 'kheroa' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'See the work', 'kheroa' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</section>
<!-- /wp:group -->
