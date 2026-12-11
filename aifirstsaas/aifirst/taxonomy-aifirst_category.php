<?php
/**
 * Category taxonomy archive template.
 *
 * Compatible with: aifirstsaas-directory >= 0.8.3, < 1.0.0
 * Theme version:   1.4.0
 *
 * Renders the aifirst_category taxonomy pages with proper heading
 * hierarchy, Category Intelligence, tool listing, and FAQ (B4).
 *
 * Expected term meta (set by the plugin):
 *   aifirst_category_intelligence – string, 4-5 editorial sentences
 *   aifirst_category_faq          – array of {question, answer} pairs
 *
 * @package AIFirstSaaS
 * @since   1.2.0
 */

defined( 'ABSPATH' ) || exit;

get_header();

$term       = get_queried_object();
$term_name  = $term->name;
$term_desc  = term_description( $term->term_id, 'aifirst_category' );

// Term meta with graceful fallbacks.
$intelligence = get_term_meta( $term->term_id, 'aifirst_category_intelligence', true );
$faq_items    = get_term_meta( $term->term_id, 'aifirst_category_faq', true );
if ( ! is_array( $faq_items ) ) {
	$faq_items = array();
}
?>

<div class="aifirst-tax aifirst-tax--category">
	<div class="aifirst-tax__shell">

		<?php // ── Breadcrumb ──────────────────────────────────────── ?>
		<nav class="aifirst-tax__breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'aifirstsaas' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'aifirstsaas' ); ?></a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url( home_url( '/categories/' ) ); ?>"><?php esc_html_e( 'Categories', 'aifirstsaas' ); ?></a>
			<span aria-hidden="true">/</span>
			<span aria-current="page"><?php echo esc_html( $term_name ); ?></span>
		</nav>

		<?php // ── H1 ─────────────────────────────────────────────── ?>
		<header class="aifirst-tax__header">
			<h1 class="aifirst-tax__title">
				<?php
				printf(
					/* translators: %s: category name */
					esc_html__( '%s AI Features', 'aifirstsaas' ),
					esc_html( $term_name )
				);
				?>
			</h1>
			<?php if ( $term_desc ) : ?>
				<div class="aifirst-tax__desc"><?php echo wp_kses_post( $term_desc ); ?></div>
			<?php endif; ?>
		</header>

		<?php // ── H2: Category Intelligence ──────────────────────── ?>
		<?php if ( $intelligence ) : ?>
			<section class="aifirst-tax__section aifirst-tax__intelligence">
				<h2><?php esc_html_e( 'Category Intelligence', 'aifirstsaas' ); ?></h2>
				<div class="aifirst-tax__intelligence-content">
					<?php echo wp_kses_post( wpautop( $intelligence ) ); ?>
				</div>
			</section>
		<?php endif; ?>

		<?php // ── H2: Tools in {Category} ────────────────────────── ?>
		<?php if ( have_posts() ) : ?>
			<section class="aifirst-tax__section aifirst-tax__tools">
				<h2>
					<?php
					printf(
						/* translators: %s: category name */
						esc_html__( 'Tools in %s', 'aifirstsaas' ),
						esc_html( $term_name )
					);
					?>
				</h2>
				<div class="aifirst-tax__tools-grid">
					<?php while ( have_posts() ) : the_post();
						$logo_url = get_post_meta( get_the_ID(), '_aifirst_logo_url', true );
						$score    = (int) get_post_meta( get_the_ID(), '_aifirst_maturity_score', true );
						$tool_alt = sprintf( __( '%s logo', 'aifirstsaas' ), get_the_title() );
					?>
						<a class="aifirst-tax__tool-card" href="<?php the_permalink(); ?>">
							<?php if ( $logo_url ) : ?>
								<img src="<?php echo esc_url( $logo_url ); ?>"
									alt="<?php echo esc_attr( $tool_alt ); ?>"
									width="40" height="40"
									loading="lazy"
									class="aifirst-tax__tool-logo">
							<?php endif; ?>
							<div class="aifirst-tax__tool-info">
								<span class="aifirst-tax__tool-name"><?php the_title(); ?></span>
								<?php if ( $score > 0 ) : ?>
									<span class="aifirst-tax__tool-score"><?php echo esc_html( $score ); ?>/100</span>
								<?php endif; ?>
							</div>
						</a>
					<?php endwhile; ?>
				</div>

				<?php
				the_posts_pagination( array(
					'mid_size'  => 2,
					'prev_text' => __( '&larr; Previous', 'aifirstsaas' ),
					'next_text' => __( 'Next &rarr;', 'aifirstsaas' ),
				) );
				?>
			</section>
		<?php endif; ?>

		<?php // ── H2: Frequently Asked Questions ─────────────────── ?>
		<?php if ( ! empty( $faq_items ) ) : ?>
			<section class="aifirst-tax__section aifirst-tax__faq" id="faq">
				<h2><?php esc_html_e( 'Frequently Asked Questions', 'aifirstsaas' ); ?></h2>
				<div class="aifirst-tax__faq-list">
					<?php foreach ( $faq_items as $faq ) :
						$question = isset( $faq['question'] ) ? $faq['question'] : '';
						$answer   = isset( $faq['answer'] ) ? $faq['answer'] : '';
						if ( ! $question ) {
							continue;
						}
					?>
						<details class="aifirst-tax__faq-item">
							<summary>
								<h3><?php echo esc_html( $question ); ?></h3>
							</summary>
							<div class="aifirst-tax__faq-answer">
								<?php echo wp_kses_post( $answer ); ?>
							</div>
						</details>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

	</div>
</div>

<?php get_footer(); ?>
