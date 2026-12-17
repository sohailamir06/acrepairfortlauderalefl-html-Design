<?php
/**
 * Comments (only shown when comments are switched on for an article or page).
 *
 * @package acrepairfortlauderdale
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments">
<?php if ( have_comments() ) : ?>
  <h2 class="h3-lg">
	<?php
	printf(
		/* translators: %s: number of comments */
		esc_html( _n( '%s comment', '%s comments', get_comments_number(), 'acrepairfortlauderdale' ) ),
		esc_html( number_format_i18n( get_comments_number() ) )
	);
	?>
  </h2>
  <ol class="comment-list">
	<?php
	wp_list_comments(
		array(
			'style'       => 'ol',
			'short_ping'  => true,
			'avatar_size' => 40,
		)
	);
	?>
  </ol>
	<?php the_comments_navigation(); ?>
<?php endif; ?>
<?php
if ( comments_open() ) {
	comment_form(
		array(
			'class_submit' => 'btn btn--primary',
		)
	);
}
?>
</section>
