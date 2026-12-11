<?php
/**
 * Tools archive template.
 *
 * Compatible with: aifirstsaas-directory >= 0.8.3, < 1.0.0
 * Theme version:   1.4.0
 *
 * Overrides the plugin's tool archive with proper H1 (B12), intro
 * content (B6), logo alt text (B3), and lazy-loaded favicons (B11).
 *
 * @package AIFirstSaaS
 * @since   1.2.0
 */

defined( 'ABSPATH' ) || exit;

get_header();

$tool_count = wp_count_posts( 'aifirst_tool' );
$total      = isset( $tool_count->publish ) ? (int) $tool_count->publish : 0;
?>

<div class="aifirst-archive aifirst-archive--tools">
	<div class="aifirst-archive__shell">

		<?php // ── Breadcrumb ──────────────────────────────────────── ?>
		<nav class="aifirst-archive__breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'aifirstsaas' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'aifirstsaas' ); ?></a>
			<span aria-hidden="true">/</span>
			<span aria-current="page"><?php esc_html_e( 'Tools', 'aifirstsaas' ); ?></span>
		</nav>

		<?php // ── H1 (B12 — dynamic count) ───────────────────────── ?>
		<header class="aifirst-archive__header">
			<h1 class="aifirst-archive__title">
				<?php
				printf(
					/* translators: %d: number of tracked tools */
					esc_html__( 'All AI-First SaaS Tools (%d Tracked)', 'aifirstsaas' ),
					$total
				);
				?>
			</h1>
			<?php // ── Intro (B6) ─────────────────────────────────── ?>
			<p class="aifirst-archive__intro">
				<?php esc_html_e( 'Every tool tracked in the AI First SaaS Directory, with verified AI maturity scores, feature breakdowns, and pricing data. Filter by category or sort by score to find the right tool for your team.', 'aifirstsaas' ); ?>
			</p>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="aifirst-archive__grid">
				<?php while ( have_posts() ) : the_post();
					$logo_url = get_post_meta( get_the_ID(), '_aifirst_logo_url', true );
					$score    = (int) get_post_meta( get_the_ID(), '_aifirst_maturity_score', true );
					$tool_alt = sprintf( __( '%s logo', 'aifirstsaas' ), get_the_title() );
					$cats     = wp_get_object_terms( get_the_ID(), 'aifirst_category' );
					$cat_name = ( ! empty( $cats ) && ! is_wp_error( $cats ) ) ? $cats[0]->name : '';
				?>
					<a class="aifirst-archive__tool-card" href="<?php the_permalink(); ?>">
						<?php if ( $logo_url ) : ?>
							<img src="<?php echo esc_url( $logo_url ); ?>"
								alt="<?php echo esc_attr( $tool_alt ); ?>"
								width="40" height="40"
								loading="lazy"
								class="aifirst-archive__tool-logo">
						<?php endif; ?>
						<div class="aifirst-archive__tool-info">
							<span class="aifirst-archive__tool-name"><?php the_title(); ?></span>
							<?php if ( $cat_name ) : ?>
								<span class="aifirst-archive__tool-cat"><?php echo esc_html( $cat_name ); ?></span>
							<?php endif; ?>
						</div>
						<?php if ( $score > 0 ) : ?>
							<span class="aifirst-archive__tool-score"><?php echo esc_html( $score ); ?></span>
						<?php endif; ?>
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
		<?php endif; ?>

	</div>
</div>

<?php get_footer(); ?>
