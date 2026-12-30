<?php
/**
 * Title: Process in steps
 * Slug: kheroa/steps
 * Categories: kheroa, text
 * Viewport Width: 1280
 * Description: How you work, as a numbered list the reader can follow.
 *
 * @package Kheroa
 * @since 0.1.0
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--40)">

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'How it works', 'kheroa' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true} -->
<ol class="wp-block-list">

<!-- wp:list-item -->
<li><?php echo esc_html__( 'First step: what the client does and what they receive.', 'kheroa' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Second step: what you do, and how long it takes.', 'kheroa' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Third step: the result and what comes next.', 'kheroa' ); ?></li>
<!-- /wp:list-item -->

</ol>
<!-- /wp:list -->

</section>
<!-- /wp:group -->
