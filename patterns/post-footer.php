<?php
/**
 * Title: Post footer
 * Slug: kheroa/post-footer
 * Categories: kheroa
 * Inserter: no
 * Description: Categories, tags, author box and links to the previous and next posts.
 *
 * Terms and post links give readers and crawlers paths to related content.
 * The author box shows the biography from Users > Profile, without an avatar,
 * so no request goes to Gravatar.
 *
 * @package Kheroa
 * @since 0.1.0
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group <?php echo serialize_block_attributes( array( 'metadata' => array( 'name' => __( 'Post footer', 'kheroa' ) ), 'style' => array( 'spacing' => array( 'margin' => array( 'top' => 'var:preset|spacing|60' ), 'blockGap' => 'var:preset|spacing|40' ) ), 'layout' => array( 'type' => 'constrained' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound -- Block comment JSON, encoded by core; the block delimiter must stay on one line. ?> -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:post-terms <?php echo serialize_block_attributes( array( 'term' => 'category', 'prefix' => __( 'Categories: ', 'kheroa' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound -- Block comment JSON, encoded by core; the block delimiter must stay on one line. ?> /-->

<!-- wp:post-terms <?php echo serialize_block_attributes( array( 'term' => 'post_tag', 'prefix' => __( 'Tags: ', 'kheroa' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound -- Block comment JSON, encoded by core; the block delimiter must stay on one line. ?> /-->

<!-- wp:post-author <?php echo serialize_block_attributes( array( 'showAvatar' => false, 'showBio' => true, 'isLink' => true, 'byline' => __( 'Written by', 'kheroa' ), 'backgroundColor' => 'surface', 'style' => array( 'spacing' => array( 'padding' => array( 'top' => 'var:preset|spacing|40', 'bottom' => 'var:preset|spacing|40', 'left' => 'var:preset|spacing|40', 'right' => 'var:preset|spacing|40' ) ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound -- Block comment JSON, encoded by core; the block delimiter must stay on one line. ?> /-->

<!-- wp:group <?php echo serialize_block_attributes( array( 'tagName' => 'nav', 'ariaLabel' => __( 'More posts', 'kheroa' ), 'layout' => array( 'type' => 'flex', 'flexWrap' => 'wrap', 'justifyContent' => 'space-between' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound -- Block comment JSON, encoded by core; the block delimiter must stay on one line. ?> -->
<nav class="wp-block-group" aria-label="<?php echo esc_attr__( 'More posts', 'kheroa' ); ?>"><!-- wp:post-navigation-link {"type":"previous","showTitle":true,"arrow":"arrow"} /-->

<!-- wp:post-navigation-link {"showTitle":true,"arrow":"arrow"} /--></nav>
<!-- /wp:group --></div>
<!-- /wp:group -->
