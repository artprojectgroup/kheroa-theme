<?php
/**
 * Title: Testimonials
 * Slug: kheroa/testimonials
 * Categories: kheroa, testimonials
 * Viewport Width: 1280
 * Description: Two quotes from clients, with their name and role.
 *
 * @package Kheroa
 * @since 0.1.0
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-section-inverse","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<section class="wp-block-group alignfull is-style-section-inverse" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--40)">

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'What clients say', 'kheroa' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide">

<!-- wp:column -->
<div class="wp-block-column">

<!-- wp:quote -->
<blockquote class="wp-block-quote">

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Write the client’s words as they said them: a specific result is worth more than praise.', 'kheroa' ); ?></p>
<!-- /wp:paragraph -->

<cite><?php echo esc_html__( 'Name Surname, role and company', 'kheroa' ); ?></cite></blockquote>
<!-- /wp:quote -->

</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">

<!-- wp:quote -->
<blockquote class="wp-block-quote">

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'A second, different point of view: another sector, size or need.', 'kheroa' ); ?></p>
<!-- /wp:paragraph -->

<cite><?php echo esc_html__( 'Name Surname, role and company', 'kheroa' ); ?></cite></blockquote>
<!-- /wp:quote -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->
