<?php
/**
 * Single post template.
 *
 * Featured image, category badges, title, author/date/read-time
 * meta, full content in a reading-width column, post navigation
 * and comments.
 *
 * @package AIFirstSaaS
 * @since   1.0.2
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'aifirst-single' ); ?>>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="aifirst-single__hero">
			<?php the_post_thumbnail( 'large', array( 'class' => 'aifirst-single__featured' ) ); ?>
		</div>
	<?php endif; ?>

	<header class="aifirst-single__header">
		<?php
		$categories = get_the_category();
		if ( ! empty( $categories ) ) :
		?>
			<div class="aifirst-single__cats">
				<?php foreach ( $categories as $cat ) : ?>
					<a class="aifirst-single__cat" href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
						<?php echo esc_html( $cat->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<h1 class="aifirst-single__title"><?php the_title(); ?></h1>

		<div class="aifirst-single__meta">
			<?php
			$author_url = get_author_posts_url( get_the_author_meta( 'ID' ) );
			$avatar     = get_avatar( get_the_author_meta( 'ID' ), 32, '', '', array( 'class' => 'aifirst-single__avatar' ) );
			?>
			<?php if ( $avatar ) : ?>
				<a href="<?php echo esc_url( $author_url ); ?>" class="aifirst-single__avatar-link"><?php echo $avatar; // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			<?php endif; ?>
			<div class="aifirst-single__meta-text">
				<a href="<?php echo esc_url( $author_url ); ?>" class="aifirst-single__author"><?php the_author(); ?></a>
				<div class="aifirst-single__meta-sub">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<span>&middot;</span>
					<span><?php echo esc_html( aifirstsaas_read_time() ); ?></span>
				</div>
			</div>
		</div>
	</header>

	<div class="aifirst-single__content aifirst-entry">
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
		<footer class="aifirst-single__tags">
			<?php foreach ( $tags as $tag ) : ?>
				<a class="aifirst-single__tag" href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>">
					#<?php echo esc_html( $tag->name ); ?>
				</a>
			<?php endforeach; ?>
		</footer>
	<?php endif; ?>

</article>

<?php
$prev = get_previous_post();
$next = get_next_post();
if ( $prev || $next ) :
?>
<nav class="aifirst-post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'aifirstsaas' ); ?>">
	<?php if ( $prev ) : ?>
		<a class="aifirst-post-nav__link aifirst-post-nav__prev" href="<?php echo esc_url( get_permalink( $prev ) ); ?>">
			<span class="aifirst-post-nav__label"><?php esc_html_e( '← Previous', 'aifirstsaas' ); ?></span>
			<span class="aifirst-post-nav__title"><?php echo esc_html( get_the_title( $prev ) ); ?></span>
		</a>
	<?php else : ?>
		<span></span>
	<?php endif; ?>
	<?php if ( $next ) : ?>
		<a class="aifirst-post-nav__link aifirst-post-nav__next" href="<?php echo esc_url( get_permalink( $next ) ); ?>">
			<span class="aifirst-post-nav__label"><?php esc_html_e( 'Next →', 'aifirstsaas' ); ?></span>
			<span class="aifirst-post-nav__title"><?php echo esc_html( get_the_title( $next ) ); ?></span>
		</a>
	<?php else : ?>
		<span></span>
	<?php endif; ?>
</nav>
<?php endif; ?>

<?php if ( comments_open() || get_comments_number() ) : ?>
	<div class="aifirst-single__comments">
		<?php comments_template(); ?>
	</div>
<?php endif; ?>

<?php endwhile; ?>

<?php get_footer(); ?>
