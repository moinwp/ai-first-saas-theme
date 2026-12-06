<?php
/**
 * Single post template.
 *
 * Hero section (featured image banner or accent fallback), breadcrumbs,
 * two-column layout with sticky sidebar TOC + share buttons, reading
 * progress bar, author bio card, related posts, comments.
 *
 * @package AIFirstSaaS
 * @since   1.1.0
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>

<?php
$categories = get_the_category();
$author_id  = get_the_author_meta( 'ID' );
$author_url = get_author_posts_url( $author_id );
$avatar     = get_avatar( $author_id, 40, '', '', array( 'class' => 'aifirst-sp__avatar' ) );
?>

<div class="aifirst-sp__progress-bar" aria-hidden="true"><div class="aifirst-sp__progress-fill"></div></div>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'aifirst-sp' ); ?>>

	<!-- Hero -->
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="aifirst-sp__hero aifirst-sp__hero--img">
			<?php the_post_thumbnail( 'aifirst-hero', array( 'class' => 'aifirst-sp__hero-img' ) ); ?>
			<div class="aifirst-sp__hero-overlay"></div>
			<div class="aifirst-sp__hero-inner">
				<nav class="aifirst-sp__breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'aifirstsaas' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'aifirstsaas' ); ?></a>
					<span>/</span>
					<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blog', 'aifirstsaas' ); ?></a>
					<?php if ( ! empty( $categories ) ) : ?>
						<span>/</span>
						<a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
					<?php endif; ?>
				</nav>
				<h1 class="aifirst-sp__title"><?php the_title(); ?></h1>
				<div class="aifirst-sp__meta">
					<?php if ( ! empty( $categories ) ) : ?>
						<a class="aifirst-sp__cat-pill" href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
					<?php endif; ?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<span>&middot;</span>
					<span><?php echo esc_html( aifirstsaas_read_time() ); ?></span>
					<span>&middot;</span>
					<?php if ( $avatar ) : ?>
						<a href="<?php echo esc_url( $author_url ); ?>" class="aifirst-sp__meta-avatar"><?php echo $avatar; // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
					<?php endif; ?>
					<a href="<?php echo esc_url( $author_url ); ?>" class="aifirst-sp__meta-author"><?php the_author(); ?></a>
				</div>
			</div>
		</div>
	<?php else : ?>
		<div class="aifirst-sp__hero aifirst-sp__hero--solid">
			<div class="aifirst-sp__hero-inner">
				<nav class="aifirst-sp__breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'aifirstsaas' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'aifirstsaas' ); ?></a>
					<span>/</span>
					<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blog', 'aifirstsaas' ); ?></a>
					<?php if ( ! empty( $categories ) ) : ?>
						<span>/</span>
						<a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
					<?php endif; ?>
				</nav>
				<h1 class="aifirst-sp__title"><?php the_title(); ?></h1>
				<div class="aifirst-sp__meta">
					<?php if ( ! empty( $categories ) ) : ?>
						<a class="aifirst-sp__cat-pill" href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
					<?php endif; ?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<span>&middot;</span>
					<span><?php echo esc_html( aifirstsaas_read_time() ); ?></span>
					<span>&middot;</span>
					<?php if ( $avatar ) : ?>
						<a href="<?php echo esc_url( $author_url ); ?>" class="aifirst-sp__meta-avatar"><?php echo $avatar; // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
					<?php endif; ?>
					<a href="<?php echo esc_url( $author_url ); ?>" class="aifirst-sp__meta-author"><?php the_author(); ?></a>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<!-- Two-column body -->
	<div class="aifirst-sp__body">

		<!-- Sidebar (sticky) -->
		<aside class="aifirst-sp__sidebar" aria-label="<?php esc_attr_e( 'Article navigation', 'aifirstsaas' ); ?>">
			<div class="aifirst-sp__sidebar-inner">
				<nav class="aifirst-sp__toc" aria-label="<?php esc_attr_e( 'Table of contents', 'aifirstsaas' ); ?>">
					<div class="aifirst-sp__toc-title"><?php esc_html_e( 'On this page', 'aifirstsaas' ); ?></div>
					<ol class="aifirst-sp__toc-list"></ol>
				</nav>
				<div class="aifirst-sp__share">
					<div class="aifirst-sp__share-title"><?php esc_html_e( 'Share', 'aifirstsaas' ); ?></div>
					<div class="aifirst-sp__share-btns">
						<button type="button" data-share="twitter" aria-label="<?php esc_attr_e( 'Share on X', 'aifirstsaas' ); ?>" title="X">
							<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231L18.244 2.25Zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77Z"/></svg>
						</button>
						<button type="button" data-share="linkedin" aria-label="<?php esc_attr_e( 'Share on LinkedIn', 'aifirstsaas' ); ?>" title="LinkedIn">
							<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286ZM5.337 7.433a2.062 2.062 0 1 1 0-4.125 2.062 2.062 0 0 1 0 4.125ZM6.868 20.452H3.804V9h3.064v11.452Z"/></svg>
						</button>
						<button type="button" data-share="copy" aria-label="<?php esc_attr_e( 'Copy link', 'aifirstsaas' ); ?>" title="<?php esc_attr_e( 'Copy link', 'aifirstsaas' ); ?>">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
						</button>
					</div>
				</div>
			</div>
		</aside>

		<!-- Main content -->
		<div class="aifirst-sp__main">

			<!-- Inline TOC accordion (mobile) -->
			<details class="aifirst-sp__toc-mobile">
				<summary class="aifirst-sp__toc-mobile-toggle"><?php esc_html_e( 'Table of contents', 'aifirstsaas' ); ?></summary>
				<ol class="aifirst-sp__toc-list aifirst-sp__toc-list--mobile"></ol>
			</details>

			<div class="aifirst-sp__content aifirst-entry-content">
				<?php the_content(); ?>
				<?php wp_link_pages( array(
					'before' => '<nav class="aifirst-page-links"><span>' . esc_html__( 'Pages:', 'aifirstsaas' ) . '</span>',
					'after'  => '</nav>',
				) ); ?>
			</div>

			<?php
			$tags = get_the_tags();
			if ( ! empty( $tags ) ) :
			?>
			<div class="aifirst-sp__tags">
				<?php foreach ( $tags as $tag ) : ?>
					<a class="aifirst-sp__tag" href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>">#<?php echo esc_html( $tag->name ); ?></a>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>

			<!-- Author bio -->
			<div class="aifirst-sp__author-card">
				<div class="aifirst-sp__author-avatar">
					<?php echo get_avatar( $author_id, 64, '', '', array( 'class' => 'aifirst-sp__author-img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
				<div class="aifirst-sp__author-info">
					<div class="aifirst-sp__author-label"><?php esc_html_e( 'Written by', 'aifirstsaas' ); ?></div>
					<a href="<?php echo esc_url( $author_url ); ?>" class="aifirst-sp__author-name"><?php the_author(); ?></a>
					<?php $bio = get_the_author_meta( 'description' ); if ( $bio ) : ?>
						<p class="aifirst-sp__author-bio"><?php echo esc_html( $bio ); ?></p>
					<?php endif; ?>
					<a href="<?php echo esc_url( $author_url ); ?>" class="aifirst-sp__author-posts"><?php esc_html_e( 'View all posts', 'aifirstsaas' ); ?> →</a>
				</div>
			</div>

			<!-- Related posts -->
			<?php
			$related = aifirstsaas_related_posts( get_the_ID(), 3 );
			if ( $related->have_posts() ) :
			?>
			<div class="aifirst-sp__related">
				<h2 class="aifirst-sp__related-title"><?php esc_html_e( 'Related posts', 'aifirstsaas' ); ?></h2>
				<div class="aifirst-sp__related-grid">
					<?php while ( $related->have_posts() ) : $related->the_post(); ?>
					<a class="aifirst-sp__related-card" href="<?php the_permalink(); ?>">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="aifirst-sp__related-thumb">
								<?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) ); ?>
							</div>
						<?php endif; ?>
						<div class="aifirst-sp__related-body">
							<span class="aifirst-sp__related-card-title"><?php the_title(); ?></span>
							<span class="aifirst-sp__related-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 12 ) ); ?></span>
						</div>
					</a>
					<?php endwhile; ?>
				</div>
			</div>
			<?php wp_reset_postdata(); endif; ?>

			<!-- Post navigation -->
			<?php
			$prev = get_previous_post();
			$next = get_next_post();
			if ( $prev || $next ) :
			?>
			<nav class="aifirst-sp__post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'aifirstsaas' ); ?>">
				<?php if ( $prev ) : ?>
					<a class="aifirst-sp__nav-link aifirst-sp__nav-prev" href="<?php echo esc_url( get_permalink( $prev ) ); ?>">
						<span class="aifirst-sp__nav-label"><?php esc_html_e( '← Previous', 'aifirstsaas' ); ?></span>
						<span class="aifirst-sp__nav-title"><?php echo esc_html( get_the_title( $prev ) ); ?></span>
					</a>
				<?php else : ?>
					<span></span>
				<?php endif; ?>
				<?php if ( $next ) : ?>
					<a class="aifirst-sp__nav-link aifirst-sp__nav-next" href="<?php echo esc_url( get_permalink( $next ) ); ?>">
						<span class="aifirst-sp__nav-label"><?php esc_html_e( 'Next →', 'aifirstsaas' ); ?></span>
						<span class="aifirst-sp__nav-title"><?php echo esc_html( get_the_title( $next ) ); ?></span>
					</a>
				<?php else : ?>
					<span></span>
				<?php endif; ?>
			</nav>
			<?php endif; ?>

			<!-- Comments -->
			<?php if ( comments_open() || get_comments_number() ) : ?>
				<div class="aifirst-sp__comments">
					<?php comments_template(); ?>
				</div>
			<?php endif; ?>

		</div><!-- /.aifirst-sp__main -->
	</div><!-- /.aifirst-sp__body -->

</article>

<!-- Mobile share bar -->
<div class="aifirst-sp__share-mobile" role="toolbar" aria-label="<?php esc_attr_e( 'Share', 'aifirstsaas' ); ?>">
	<button type="button" data-share="twitter" aria-label="<?php esc_attr_e( 'Share on X', 'aifirstsaas' ); ?>">
		<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231L18.244 2.25Zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77Z"/></svg>
	</button>
	<button type="button" data-share="linkedin" aria-label="<?php esc_attr_e( 'Share on LinkedIn', 'aifirstsaas' ); ?>">
		<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286ZM5.337 7.433a2.062 2.062 0 1 1 0-4.125 2.062 2.062 0 0 1 0 4.125ZM6.868 20.452H3.804V9h3.064v11.452Z"/></svg>
	</button>
	<button type="button" data-share="copy" aria-label="<?php esc_attr_e( 'Copy link', 'aifirstsaas' ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
	</button>
</div>

<button type="button" class="aifirst-sp__btt" aria-label="<?php esc_attr_e( 'Back to top', 'aifirstsaas' ); ?>" title="<?php esc_attr_e( 'Back to top', 'aifirstsaas' ); ?>">↑</button>

<?php endwhile; ?>

<?php get_footer(); ?>
