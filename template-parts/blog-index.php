<?php
/**
 * Shared blog listing layout.
 *
 * @package Advay_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$blog_url   = advay_blog_url();
$demo_mode  = ! empty( $args['demo'] );
$categories = get_categories(
	array(
		'hide_empty' => true,
	)
);

if ( ! $categories && $demo_mode ) {
	$categories = array_map(
		function ( $name ) {
			$term              = new stdClass();
			$term->term_id     = sanitize_title( $name );
			$term->name        = $name;
			$term->slug        = sanitize_title( $name );
			return $term;
		},
		advay_demo_blog_categories()
	);
}
?>
<div class="container blog-shell">
	<header class="blog-hero">
		<h1><?php echo esc_html( advay_get_acf( 'blog_index_heading', __( 'Blog', 'advay-theme' ), 'option' ) ); ?></h1>
		<p class="blog-hero-lead">
			<?php echo esc_html( advay_get_acf( 'blog_index_lead', __( 'Prep playbooks, marketplace updates, and seller wins from ElitePrep.', 'advay-theme' ), 'option' ) ); ?>
		</p>

		<div class="blog-toolbar">
			<label class="screen-reader-text" for="blog-category"><?php esc_html_e( 'Filter by category', 'advay-theme' ); ?></label>
			<select class="blog-category" id="blog-category" data-blog-category>
				<option value="<?php echo esc_url( $blog_url ); ?>" selected>
					<?php echo esc_html( advay_get_acf( 'blog_index_all_topics', __( 'All topics', 'advay-theme' ), 'option' ) ); ?>
				</option>
				<?php foreach ( $categories as $category ) : ?>
					<option value="<?php echo esc_url( $demo_mode ? $blog_url : get_category_link( $category->term_id ) ); ?>">
						<?php echo esc_html( $category->name ); ?>
					</option>
				<?php endforeach; ?>
			</select>

			<form class="blog-search" role="search" method="get" action="<?php echo esc_url( $blog_url ); ?>">
				<label class="screen-reader-text" for="blog-search-input"><?php esc_html_e( 'Search blog', 'advay-theme' ); ?></label>
				<input
					id="blog-search-input"
					type="search"
					name="s"
					value="<?php echo esc_attr( get_search_query() ); ?>"
					placeholder="<?php echo esc_attr( advay_label( 'label_blog_search', __( 'Search', 'advay-theme' ) ) ); ?>"
				>
				<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'advay-theme' ); ?>">
					<span aria-hidden="true">&#128269;</span>
				</button>
			</form>
		</div>
	</header>

	<?php if ( ! $demo_mode && have_posts() ) : ?>
		<div class="blog-stream">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/blog-card', null, array( 'featured' => false ) );
			endwhile;
			?>
		</div>

	<?php elseif ( $demo_mode ) : ?>
		<div class="blog-stream">
			<?php
			foreach ( advay_demo_blog_posts() as $index => $card ) :
				get_template_part(
					'template-parts/blog-card-demo',
					null,
					array(
						'card'     => $card,
						'featured' => false,
					)
				);
			endforeach;
			?>
		</div>
	<?php else : ?>
		<p class="blog-empty"><?php echo esc_html( advay_get_acf( 'blog_index_empty', __( 'No posts yet. Check back soon.', 'advay-theme' ), 'option' ) ); ?></p>
	<?php endif; ?>
</div>
