<?php
/**
 * Title: Post byline
 * Slug: kheroa/post-meta
 * Categories: kheroa
 * Inserter: no
 * Description: Author, publication date, last update and reading time of a post.
 *
 * Visible authorship and dates help readers, search engines and AI assistants
 * judge who wrote a post and how current it is. The "Updated" date only shows
 * when the post changed after publication (see kheroa_label_modified_date()).
 *
 * @package Kheroa
 * @since 0.1.0
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group <?php echo serialize_block_attributes( array( 'metadata' => array( 'name' => __( 'Byline', 'kheroa' ) ), 'className' => 'kheroa-post-meta', 'style' => array( 'typography' => array( 'fontSize' => '14px' ), 'spacing' => array( 'blockGap' => '0.25rem 1.25rem' ) ), 'layout' => array( 'type' => 'flex', 'flexWrap' => 'wrap' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound -- Block comment JSON, encoded by core; the block delimiter must stay on one line. ?> -->
<div class="wp-block-group kheroa-post-meta" style="font-size:14px"><!-- wp:post-author-name {"isLink":true} /-->

<!-- wp:post-date /-->

<!-- wp:post-date {"displayType":"modified"} /-->

<!-- wp:post-time-to-read {"displayAsRange":false} /--></div>
<!-- /wp:group -->
