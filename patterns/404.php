<?php
/**
 * Title: Page not found
 * Slug: kheroa/404
 * Categories: kheroa
 * Inserter: no
 * Description: Translatable content for the 404 template.
 *
 * Template HTML files cannot run gettext, so the 404 template loads this
 * pattern to keep its visible text translatable in any language.
 *
 * @package Kheroa
 * @since 0.1.0
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Page not found', 'kheroa' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'The page you are looking for does not exist or has moved. Try a search instead.', 'kheroa' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search /-->
