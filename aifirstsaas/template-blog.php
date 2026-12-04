<?php
/**
 * Template Name: Blog
 *
 * Fallback page template that renders the blog post grid on any
 * page the admin assigns it to — useful when the page isn't set as
 * the "Posts page" in Settings → Reading.
 *
 * @package AIFirstSaaS
 * @since   1.0.2
 */

defined( 'ABSPATH' ) || exit;

get_header();

$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
$blog  = new WP_Query( array(
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'paged'          => $paged,
	'posts_per_page' => get_option( 'posts_per_page' ),
) );
?>

<div class="aifirst-blog-wrap">

	<header class="aifirst-blog-header">
		<h1 class="aifirst-page-title"><?php the_title(); ?></h1>
		<p class="aifirst-blog-subtitle"><?php esc_html_e( 'Insights on AI features, SaaS trends, and product comparisons.', 'aifirstsaas' ); ?></p>
	</header>

	<?php if ( $blog->have_posts() ) : ?>

		<div class="aifirst-blog-grid">
			<?php while ( $blog->have_posts() ) : $blog->the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'aifirst-post-card' ); ?>>

					<?php if ( has_post_thumbnail() ) : ?>
						<a class="aifirst-post-card__thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
							<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
						</a>
					<?php else : ?>
						<a class="aifirst-post-card__thumb aifirst-post-card__thumb--empty" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
							<span><?php echo esc_html( mb_strtoupper( mb_substr( get_the_title(), 0, 1 ) ) ); ?></span>
						</a>
					<?php endif; ?>

					<div class="aifirst-post-card__body">
						<?php
						$categories = get_the_category();
						if ( ! empty( $categories ) ) :
						?>
							<a class="aifirst-post-card__cat" href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>">
								<?php echo esc_html( $categories[0]->name ); ?>
							</a>
						<?php endif; ?>

						<h2 class="aifirst-post-card__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>

						<div class="aifirst-post-card__excerpt"><?php the_excerpt(); ?></div>

						<div class="aifirst-post-card__meta">
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
							<span class="aifirst-post-card__sep">&middot;</span>
							<span><?php echo esc_html( aifirstsaas_read_time() ); ?></span>
						</div>
					</div>

				</article>
			<?php endwhile; ?>
		</div>

		<?php
		echo paginate_links( array( // phpcs:ignore WordPress.Security.EscapeOutput
			'total'     => $blog->max_num_pages,
			'current'   => $paged,
			'prev_text' => __( '&larr; Previous', 'aifirstsaas' ),
			'next_text' => __( 'Next &rarr;', 'aifirstsaas' ),
		) );
		?>

	<?php else : ?>

		<section class="aifirst-no-results">
			<h2 class="aifirst-page-title"><?php esc_html_e( 'Nothing to show here yet', 'aifirstsaas' ); ?></h2>
			<p><?php esc_html_e( 'No posts have been published. Check back soon.', 'aifirstsaas' ); ?></p>
		</section>

	<?php endif; ?>

	<?php wp_reset_postdata(); ?>

</div>

<?php get_footer(); ?>
