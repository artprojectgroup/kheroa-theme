<?php
/**
 * Title: Frequently asked questions
 * Slug: kheroa/faq
 * Categories: kheroa, text
 * Viewport Width: 1280
 * Description: Questions and answers with native disclosure blocks: readable by screen readers, search engines and AI assistants.
 *
 * @package Kheroa
 * @since 0.1.0
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--40)">

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Frequently asked questions', 'kheroa' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'What does the first question ask?', 'kheroa' ); ?></summary>

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Answer it directly in the first sentence, then add the detail. Short, complete answers are the ones search engines and AI assistants quote.', 'kheroa' ); ?></p>
<!-- /wp:paragraph -->

</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'How long does it take?', 'kheroa' ); ?></summary>

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Give a real range and what it depends on.', 'kheroa' ); ?></p>
<!-- /wp:paragraph -->

</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'How much does it cost?', 'kheroa' ); ?></summary>

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Give a price or a starting price, and what is included.', 'kheroa' ); ?></p>
<!-- /wp:paragraph -->

</details>
<!-- /wp:details -->

</section>
<!-- /wp:group -->
