<?php
/**
 * Feature taxonomy archive template.
 *
 * Compatible with: aifirstsaas-directory >= 0.8.3, < 1.0.0
 * Theme version:   1.4.0
 *
 * Renders the aifirst_feature taxonomy pages with intro, tools that
 * have the feature, tools that don't, and FAQ (B5).
 *
 * Expected term meta (set by the plugin):
 *   aifirst_feature_intro – string, ~150-word intro
 *   aifirst_feature_faq   – array of {question, answer} pairs
 *
 * @package AIFirstSaaS
 * @since   1.2.0
 */

defined( 'ABSPATH' ) || exit;

get_header();

$term       = get_queried_object();
$term_name  = $term->name;
$term_desc  = term_description( $term->term_id, 'aifirst_feature' );

// Term meta with graceful fallbacks.
$feature_intro = get_term_meta( $term->term_id, 'aifirst_feature_intro', true );
$faq_items     = get_term_meta( $term->term_id, 'aifirst_feature_faq', true );
if ( ! is_array( $faq_items ) ) {
	$faq_items = array();
}
?>

<div class="aifirst-tax aifirst-tax--feature">
	<div class="aifirst-tax__shell">

		<?php // ── Breadcrumb ──────────────────────────────────────── ?>
		<nav class="aifirst-tax__breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'aifirstsaas' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'aifirstsaas' ); ?></a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url( home_url( '/ai-features/' ) ); ?>"><?php esc_html_e( 'AI Features', 'aifirstsaas' ); ?></a>
			<span aria-hidden="true">/</span>
			<span aria-current="page"><?php echo esc_html( $term_name ); ?></span>
		</nav>

		<?php // ── H1 ─────────────────────────────────────────────── ?>
		<header class="aifirst-tax__header">
			<h1 class="aifirst-tax__title"><?php echo esc_html( $term_name ); ?></h1>
		</header>

		<?php // ── Intro paragraph ────────────────────────────────── ?>
		<?php if ( $feature_intro ) : ?>
			<div class="aifirst-tax__intro">
				<?php echo wp_kses_post( wpautop( $feature_intro ) ); ?>
			</div>
		<?php elseif ( $term_desc ) : ?>
			<div class="aifirst-tax__intro">
				<?php echo wp_kses_post( $term_desc ); ?>
			</div>
		<?php endif; ?>

		<?php // ── H2: Tools that have {Feature} ──────────────────── ?>
		<?php if ( have_posts() ) : ?>
			<section class="aifirst-tax__section aifirst-tax__tools">
				<h2>
					<?php
					printf(
						/* translators: %s: feature name */
						esc_html__( 'Tools that have %s', 'aifirstsaas' ),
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

		<?php // ── H2: Tools that do not have it yet ──────────────── ?>
		<?php
		$tools_without = aifirstsaas_tools_without_feature( $term->term_id );
		if ( $tools_without && $tools_without->have_posts() ) :
		?>
			<section class="aifirst-tax__section aifirst-tax__tools-without">
				<h2>
					<?php
					printf(
						/* translators: %s: feature name */
						esc_html__( 'Tools that do not have %s yet', 'aifirstsaas' ),
						esc_html( $term_name )
					);
					?>
				</h2>
				<p class="aifirst-tax__without-intro">
					<?php
					printf(
						/* translators: %s: feature name */
						esc_html__( 'These tools are tracked in the directory but have not yet shipped %s as a verified feature.', 'aifirstsaas' ),
						esc_html( $term_name )
					);
					?>
				</p>
				<div class="aifirst-tax__tools-grid aifirst-tax__tools-grid--muted">
					<?php while ( $tools_without->have_posts() ) : $tools_without->the_post();
						$logo_url = get_post_meta( get_the_ID(), '_aifirst_logo_url', true );
						$tool_alt = sprintf( __( '%s logo', 'aifirstsaas' ), get_the_title() );
					?>
						<a class="aifirst-tax__tool-card aifirst-tax__tool-card--muted" href="<?php the_permalink(); ?>">
							<?php if ( $logo_url ) : ?>
								<img src="<?php echo esc_url( $logo_url ); ?>"
									alt="<?php echo esc_attr( $tool_alt ); ?>"
									width="40" height="40"
									loading="lazy"
									class="aifirst-tax__tool-logo">
							<?php endif; ?>
							<div class="aifirst-tax__tool-info">
								<span class="aifirst-tax__tool-name"><?php the_title(); ?></span>
							</div>
						</a>
					<?php endwhile; ?>
				</div>
			</section>
		<?php
			wp_reset_postdata();
		endif;
		?>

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
