<?php
/**
 * Single tool page template.
 *
 * Compatible with: aifirstsaas-directory >= 0.8.3, < 1.0.0
 * Theme version:   1.4.0
 *
 * Overrides the plugin's default single-aifirst_tool template to fix
 * heading hierarchy (B1), FAQ markup (B2), logo alt text (B3), and
 * add Related Tools / Comparison links (B14).
 *
 * Expected post meta keys (set by the plugin):
 *   _aifirst_maturity_score   – int 0-100
 *   _aifirst_logo_url         – string URL to tool logo image
 *   _aifirst_website           – string URL to tool website
 *   _aifirst_pricing           – string or array of pricing data
 *   _aifirst_expert_take       – string HTML
 *   _aifirst_faq               – array of {question, answer} pairs
 *   _aifirst_last_verified     – string date
 *   _aifirst_report_url        – string URL for change reports
 *
 * @package AIFirstSaaS
 * @since   1.2.0
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$tool_id   = get_the_ID();
	$tool_name = get_the_title();

	// Post meta with fallbacks.
	$maturity_score = (int) get_post_meta( $tool_id, '_aifirst_maturity_score', true );
	$logo_url       = get_post_meta( $tool_id, '_aifirst_logo_url', true );
	$website_url    = get_post_meta( $tool_id, '_aifirst_website', true );
	$pricing_data   = get_post_meta( $tool_id, '_aifirst_pricing', true );
	$expert_take    = get_post_meta( $tool_id, '_aifirst_expert_take', true );
	$faq_items      = get_post_meta( $tool_id, '_aifirst_faq', true );
	$last_verified  = get_post_meta( $tool_id, '_aifirst_last_verified', true );
	$report_url     = get_post_meta( $tool_id, '_aifirst_report_url', true );

	if ( ! is_array( $faq_items ) ) {
		$faq_items = array();
	}

	// Taxonomy data.
	$categories = wp_get_object_terms( $tool_id, 'aifirst_category' );
	$features   = wp_get_object_terms( $tool_id, 'aifirst_feature' );
	$primary_cat = ! empty( $categories ) && ! is_wp_error( $categories ) ? $categories[0] : null;

	// Logo alt text (B3).
	$logo_alt = sprintf(
		/* translators: %s: tool name */
		__( '%s logo', 'aifirstsaas' ),
		$tool_name
	);
?>

<article class="aifirst-tool" itemscope itemtype="https://schema.org/SoftwareApplication">
	<div class="aifirst-tool__shell">

		<?php // ── Breadcrumb ──────────────────────────────────────── ?>
		<nav class="aifirst-tool__breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'aifirstsaas' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'aifirstsaas' ); ?></a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url( home_url( '/tools/' ) ); ?>"><?php esc_html_e( 'Tools', 'aifirstsaas' ); ?></a>
			<span aria-hidden="true">/</span>
			<?php if ( $primary_cat ) : ?>
				<a href="<?php echo esc_url( get_term_link( $primary_cat ) ); ?>"><?php echo esc_html( $primary_cat->name ); ?></a>
				<span aria-hidden="true">/</span>
			<?php endif; ?>
			<span aria-current="page"><?php echo esc_html( $tool_name ); ?></span>
		</nav>

		<?php // ── Header: logo + H1 + meta ───────────────────────── ?>
		<header class="aifirst-tool__header">
			<?php if ( $logo_url ) : ?>
				<img class="aifirst-tool__logo"
					src="<?php echo esc_url( $logo_url ); ?>"
					alt="<?php echo esc_attr( $logo_alt ); ?>"
					width="64" height="64"
					loading="eager"
					fetchpriority="high"
					itemprop="image">
			<?php elseif ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'thumbnail', array(
					'class'         => 'aifirst-tool__logo',
					'alt'           => $logo_alt,
					'loading'       => 'eager',
					'fetchpriority' => 'high',
					'itemprop'      => 'image',
				) ); ?>
			<?php endif; ?>

			<div class="aifirst-tool__header-text">
				<h1 class="aifirst-tool__title" itemprop="name"><?php echo esc_html( $tool_name ); ?></h1>

				<div class="aifirst-tool__meta">
					<?php if ( $primary_cat ) : ?>
						<a class="aifirst-tool__cat-pill" href="<?php echo esc_url( get_term_link( $primary_cat ) ); ?>">
							<?php echo esc_html( $primary_cat->name ); ?>
						</a>
					<?php endif; ?>
					<?php if ( $website_url ) : ?>
						<a class="aifirst-tool__website" href="<?php echo esc_url( $website_url ); ?>" rel="noopener" target="_blank" itemprop="url">
							<?php esc_html_e( 'Visit website', 'aifirstsaas' ); ?> ↗
						</a>
					<?php endif; ?>
					<?php if ( $last_verified ) : ?>
						<span class="aifirst-tool__verified">
							<?php
							printf(
								/* translators: %s: date */
								esc_html__( 'Last verified %s', 'aifirstsaas' ),
								esc_html( $last_verified )
							);
							?>
							<?php if ( $report_url ) : ?>
								<a class="aifirst-tool__report-link" href="<?php echo esc_url( $report_url ); ?>"><?php esc_html_e( 'Report a change', 'aifirstsaas' ); ?></a>
							<?php endif; ?>
						</span>
					<?php endif; ?>
				</div>
			</div>
		</header>

		<?php // ── H2: AI Maturity Score (B1) ─────────────────────── ?>
		<?php if ( $maturity_score > 0 ) : ?>
			<section class="aifirst-tool__section aifirst-tool__maturity">
				<h2><?php esc_html_e( 'AI Maturity Score', 'aifirstsaas' ); ?></h2>
				<div class="aifirst-tool__score-display">
					<div class="aifirst-tool__score-bar">
						<div class="aifirst-tool__score-fill" style="width:<?php echo esc_attr( $maturity_score ); ?>%"></div>
					</div>
					<span class="aifirst-tool__score-value" itemprop="aggregateRating" itemscope itemtype="https://schema.org/AggregateRating">
						<span itemprop="ratingValue"><?php echo esc_html( $maturity_score ); ?></span><span class="aifirst-tool__score-max">/<span itemprop="bestRating">100</span></span>
					</span>
				</div>
			</section>
		<?php endif; ?>

		<?php // ── H2: AI Features Overview (B1) ──────────────────── ?>
		<?php if ( ! empty( $features ) && ! is_wp_error( $features ) ) : ?>
			<section class="aifirst-tool__section aifirst-tool__features">
				<h2><?php esc_html_e( 'AI Features Overview', 'aifirstsaas' ); ?></h2>
				<div class="aifirst-tool__features-grid">
					<?php foreach ( $features as $feature ) :
						$feature_desc = term_description( $feature->term_id, 'aifirst_feature' );
					?>
						<div class="aifirst-tool__feature-item">
							<h3>
								<a href="<?php echo esc_url( get_term_link( $feature ) ); ?>">
									<?php echo esc_html( $feature->name ); ?>
								</a>
							</h3>
							<?php if ( $feature_desc ) : ?>
								<div class="aifirst-tool__feature-desc"><?php echo wp_kses_post( $feature_desc ); ?></div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php // ── H2: Plans & Pricing (B1) ───────────────────────── ?>
		<?php if ( $pricing_data ) : ?>
			<section class="aifirst-tool__section aifirst-tool__pricing">
				<h2><?php esc_html_e( 'Plans & Pricing', 'aifirstsaas' ); ?></h2>
				<div class="aifirst-tool__pricing-content">
					<?php
					if ( is_array( $pricing_data ) ) {
						echo '<div class="aifirst-tool__pricing-grid">';
						foreach ( $pricing_data as $plan ) {
							$plan_name  = isset( $plan['name'] ) ? $plan['name'] : '';
							$plan_price = isset( $plan['price'] ) ? $plan['price'] : '';
							$plan_ai    = isset( $plan['ai_included'] ) ? $plan['ai_included'] : false;
							echo '<div class="aifirst-tool__plan-card">';
							echo '<h3>' . esc_html( $plan_name ) . '</h3>';
							if ( $plan_price ) {
								echo '<div class="aifirst-tool__plan-price">' . esc_html( $plan_price ) . '</div>';
							}
							if ( $plan_ai ) {
								echo '<span class="aifirst-tool__plan-ai-badge">' . esc_html__( 'AI included', 'aifirstsaas' ) . '</span>';
							}
							echo '</div>';
						}
						echo '</div>';
					} else {
						echo wp_kses_post( $pricing_data );
					}
					?>
				</div>
			</section>
		<?php endif; ?>

		<?php // ── H2: Expert Take (B1 — keep existing) ───────────── ?>
		<?php if ( $expert_take ) : ?>
			<section class="aifirst-tool__section aifirst-tool__expert">
				<h2><?php esc_html_e( 'Expert Take', 'aifirstsaas' ); ?></h2>
				<div class="aifirst-tool__expert-content">
					<?php echo wp_kses_post( $expert_take ); ?>
				</div>
			</section>
		<?php endif; ?>

		<?php // ── Main content (the_content for any additional blocks) ?>
		<?php
		$content = get_the_content();
		if ( trim( $content ) ) :
		?>
			<div class="aifirst-tool__content aifirst-entry-content">
				<?php the_content(); ?>
			</div>
		<?php endif; ?>

		<?php // ── H2: Frequently Asked Questions (B1 + B2) ────────── ?>
		<?php if ( ! empty( $faq_items ) ) : ?>
			<section class="aifirst-tool__section aifirst-tool__faq" id="faq">
				<h2><?php esc_html_e( 'Frequently Asked Questions', 'aifirstsaas' ); ?></h2>
				<div class="aifirst-tool__faq-list">
					<?php foreach ( $faq_items as $faq ) :
						$question = isset( $faq['question'] ) ? $faq['question'] : '';
						$answer   = isset( $faq['answer'] ) ? $faq['answer'] : '';
						if ( ! $question ) {
							continue;
						}
					?>
						<details class="aifirst-tool__faq-item">
							<summary>
								<h3><?php echo esc_html( $question ); ?></h3>
							</summary>
							<div class="aifirst-tool__faq-answer">
								<?php echo wp_kses_post( $answer ); ?>
							</div>
						</details>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php // ── H2: AI Radar (B1) ──────────────────────────────── ?>
		<?php
		$radar_posts = new WP_Query( array(
			'post_type'      => 'aifirst_radar',
			'posts_per_page' => 5,
			'post_status'    => 'publish',
			'meta_query'     => array( array(
				'key'   => '_aifirst_radar_tool',
				'value' => $tool_id,
			) ),
			'no_found_rows'  => true,
		) );
		if ( $radar_posts->have_posts() ) :
		?>
			<section class="aifirst-tool__section aifirst-tool__radar">
				<h2><?php esc_html_e( 'AI Radar', 'aifirstsaas' ); ?></h2>
				<p class="aifirst-tool__radar-intro">
					<?php
					printf(
						/* translators: %s: tool name */
						esc_html__( 'Recent AI feature changes tracked for %s.', 'aifirstsaas' ),
						esc_html( $tool_name )
					);
					?>
				</p>
				<ul class="aifirst-tool__radar-list">
					<?php while ( $radar_posts->have_posts() ) : $radar_posts->the_post(); ?>
						<li class="aifirst-tool__radar-item">
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
							<span><?php the_title(); ?></span>
						</li>
					<?php endwhile; ?>
				</ul>
			</section>
		<?php
			wp_reset_postdata();
		endif;
		?>

		<?php // ── H2: Related Tools (B14) ────────────────────────── ?>
		<?php
		$related_tools = aifirstsaas_related_tools( $tool_id, $primary_cat, 5 );
		if ( $related_tools && $related_tools->have_posts() ) :
		?>
			<section class="aifirst-tool__section aifirst-tool__related">
				<h2><?php esc_html_e( 'Related Tools', 'aifirstsaas' ); ?></h2>
				<div class="aifirst-tool__related-grid">
					<?php while ( $related_tools->have_posts() ) : $related_tools->the_post();
						$rel_logo   = get_post_meta( get_the_ID(), '_aifirst_logo_url', true );
						$rel_score  = (int) get_post_meta( get_the_ID(), '_aifirst_maturity_score', true );
						$rel_alt    = sprintf( __( '%s logo', 'aifirstsaas' ), get_the_title() );
					?>
						<a class="aifirst-tool__related-card" href="<?php the_permalink(); ?>">
							<?php if ( $rel_logo ) : ?>
								<img src="<?php echo esc_url( $rel_logo ); ?>"
									alt="<?php echo esc_attr( $rel_alt ); ?>"
									width="32" height="32"
									loading="lazy"
									class="aifirst-tool__related-logo">
							<?php endif; ?>
							<span class="aifirst-tool__related-name"><?php the_title(); ?></span>
							<?php if ( $rel_score > 0 ) : ?>
								<span class="aifirst-tool__related-score"><?php echo esc_html( $rel_score ); ?>/100</span>
							<?php endif; ?>
						</a>
					<?php endwhile; ?>
				</div>
			</section>
		<?php
			wp_reset_postdata();
		endif;
		?>

		<?php // ── H2: Compared with {Tool Name} (B14) ────────────── ?>
		<?php
		$comparisons = aifirstsaas_tool_comparisons( $tool_id );
		if ( ! empty( $comparisons ) ) :
		?>
			<section class="aifirst-tool__section aifirst-tool__comparisons">
				<h2>
					<?php
					printf(
						/* translators: %s: tool name */
						esc_html__( 'Compared with %s', 'aifirstsaas' ),
						esc_html( $tool_name )
					);
					?>
				</h2>
				<div class="aifirst-tool__comparisons-list">
					<?php foreach ( $comparisons as $comp ) : ?>
						<a class="aifirst-tool__comparison-link" href="<?php echo esc_url( get_permalink( $comp ) ); ?>">
							<?php echo esc_html( get_the_title( $comp ) ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

	</div>
</article>

<?php
endwhile;
get_footer();
