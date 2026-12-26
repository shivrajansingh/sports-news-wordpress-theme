<?php
/**
 * Template Name: Player Template
 * Template Post Type: post
 *
 * Optional athlete/profile layout. Data is read from the section_1, section_2
 * and section_3 post meta fields (stored as arrays). When Advanced Custom Fields
 * is active the same field names can be used with get_field(). Without any
 * profile data the template falls back to a regular article layout.
 *
 * @package Sports_News_WordPress_Theme
 */

get_header();

$sports_news_post_id = get_the_ID();

$sports_news_profile_meta = static function ( $key ) use ( $sports_news_post_id ) {
	$value = get_post_meta( $sports_news_post_id, $key, true );

	if ( empty( $value ) && function_exists( 'get_field' ) ) {
		$value = get_field( $key, $sports_news_post_id );
	}

	return is_array( $value ) ? $value : array();
};

$section_1 = $sports_news_profile_meta( 'section_1' );
$section_2 = $sports_news_profile_meta( 'section_2' );
$section_3 = $sports_news_profile_meta( 'section_3' );

$sports_news_profile_name = trim( (string) sports_news_array_get( $section_1, 'name', get_the_title() ) );

if ( '' === $sports_news_profile_name ) {
	$sports_news_profile_name = get_the_title();
}

$sports_news_nickname            = trim( (string) sports_news_array_get( $section_1, 'nickname' ) );
$sports_news_tags_raw            = (string) sports_news_array_get( $section_1, 'tags' );
$sports_news_tags                = array_filter( array_map( 'trim', explode( ',', $sports_news_tags_raw ) ) );
$sports_news_division_title      = (string) sports_news_array_get( $section_1, 'division_title' );
$sports_news_division_body       = (string) sports_news_array_get( $section_1, 'division_body' );
$sports_news_wins_ko             = (string) sports_news_array_get( $section_1, 'wins_by_knockout' );
$sports_news_wins_sub            = (string) sports_news_array_get( $section_1, 'wins_by_submission' );
$sports_news_first_round_finishes = (string) sports_news_array_get( $section_1, 'first_round_finishes' );
$sports_news_full_image          = trim( (string) sports_news_array_get( $section_1, 'full_image' ) );

if ( '' === $sports_news_full_image ) {
	$sports_news_full_image = sports_news_get_featured_image_url( $sports_news_post_id, 'large' );
}

$sports_news_stat = static function ( $path, $default = '' ) use ( $section_2 ) {
	$value = sports_news_array_get( $section_2, $path, $default );

	return is_scalar( $value ) ? (string) $value : (string) $default;
};

$sports_news_has_profile_stats = ! empty( $section_1 ) || ! empty( $section_2 );
$sports_news_has_records       = ! empty( $section_2 ) || '' !== $sports_news_wins_ko || '' !== $sports_news_wins_sub || '' !== $sports_news_first_round_finishes;
$sports_news_has_striking      = '' !== $sports_news_stat( 'striking/sig_strikes_landed' ) || '' !== $sports_news_stat( 'striking/sig_strikes_attempted' );
$sports_news_has_takedowns     = '' !== $sports_news_stat( 'takedowns/takedowns_landed' ) || '' !== $sports_news_stat( 'takedowns/takedowns_attempted' );
$sports_news_post_content      = get_the_content();
$sports_news_has_content       = '' !== trim( wp_strip_all_tags( (string) $sports_news_post_content ) );
?>

<?php if ( $sports_news_has_profile_stats ) : ?>
<section class="container">
	<div class="profile-sec-cls">
		<div class="profile-sec-cls__info">
			<?php if ( ! empty( $sports_news_tags ) ) : ?>
				<div class="profile-sec-cls__tags">
					<?php foreach ( $sports_news_tags as $sports_news_tag ) : ?>
						<p class="profile-sec-cls__tag"><?php echo esc_html( $sports_news_tag ); ?></p>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( '' !== $sports_news_nickname ) : ?>
				<p class="profile-sec-cls__nickname">"<?php echo esc_html( $sports_news_nickname ); ?>"</p>
			<?php endif; ?>

			<h1 class="profile-sec-cls__name"><?php echo esc_html( $sports_news_profile_name ); ?></h1>

			<?php if ( '' !== $sports_news_division_title || '' !== $sports_news_division_body ) : ?>
				<div class="profile-sec-cls__division">
					<?php if ( '' !== $sports_news_division_title ) : ?>
						<p class="profile-sec-cls__division-title"><?php echo esc_html( $sports_news_division_title ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $sports_news_division_body ) : ?>
						<p class="profile-sec-cls__division-body"><?php echo esc_html( $sports_news_division_body ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="profile-sec-cls__stats">
				<?php if ( '' !== $sports_news_wins_ko ) : ?>
					<div class="profile-sec-cls__stat">
						<p class="profile-sec-cls__stat-numb"><?php echo esc_html( $sports_news_wins_ko ); ?></p>
						<p class="profile-sec-cls__stat-text"><?php esc_html_e( 'Wins by Knockout', 'sports-news-wordpress-theme' ); ?></p>
					</div>
				<?php endif; ?>
				<?php if ( '' !== $sports_news_wins_sub ) : ?>
					<div class="profile-sec-cls__stat">
						<p class="profile-sec-cls__stat-numb"><?php echo esc_html( $sports_news_wins_sub ); ?></p>
						<p class="profile-sec-cls__stat-text"><?php esc_html_e( 'Wins by Submission', 'sports-news-wordpress-theme' ); ?></p>
					</div>
				<?php endif; ?>
				<?php if ( '' !== $sports_news_first_round_finishes ) : ?>
					<div class="profile-sec-cls__stat">
						<p class="profile-sec-cls__stat-numb"><?php echo esc_html( $sports_news_first_round_finishes ); ?></p>
						<p class="profile-sec-cls__stat-text"><?php esc_html_e( 'First Round Finishes', 'sports-news-wordpress-theme' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="profile-sec-cls__image-wrap">
			<img src="<?php echo esc_url( $sports_news_full_image ); ?>" alt="<?php echo esc_attr( $sports_news_profile_name ); ?>" class="profile-sec-cls__image">
		</div>

		<?php if ( $sports_news_has_content ) : ?>
			<div class="profile-sec-cls__fight">
				<?php the_content(); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php else : ?>
<section class="container pt-4">
	<div class="article-cls">
		<div class="main-title">
			<h1><?php the_title(); ?></h1>
		</div>
		<?php the_post_thumbnail( 'large', array( 'class' => 'w-100 h-100 object-cover mt-3' ) ); ?>
		<div class="common-text mt-4">
			<?php the_content(); ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php
$sports_news_post_tags = wp_get_post_tags( $sports_news_post_id, array( 'fields' => 'ids' ) );

if ( ! empty( $sports_news_post_tags ) ) :
	$sports_news_spotlight = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 4,
			'post__not_in'        => array( $sports_news_post_id ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'tax_query'           => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'post_tag',
					'field'    => 'term_id',
					'terms'    => $sports_news_post_tags,
				),
			),
		)
	);

	if ( $sports_news_spotlight->have_posts() ) :
		?>
		<section class="category-wrapper pt-5 pb-5 bg-white">
			<div class="container">
				<h2 class="main-title text-dark mb-4 text-uppercase font-600"><?php esc_html_e( 'Player Spotlight', 'sports-news-wordpress-theme' ); ?></h2>
				<div class="row">
					<?php
					while ( $sports_news_spotlight->have_posts() ) :
						$sports_news_spotlight->the_post();
						?>
						<div class="col-lg-3 col-md-3 col-12">
							<div class="blog-wrapper-new d-block position-relative text-white profile-spotlights">
								<a href="<?php the_permalink(); ?>" class="blog-group-img blog-overlay-bg" tabindex="-1" aria-hidden="true">
									<figure>
										<img src="<?php echo esc_url( sports_news_get_featured_image_url( get_the_ID(), 'sports-news-card' ) ); ?>" alt="" loading="lazy" class="w-100 h-100">
									</figure>
								</a>
								<div class="blog-content-new p-lg-3 p-sm-3">
									<div class="blog-title text-white inter-font text-2-line mb-lg-2">
										<a href="<?php the_permalink(); ?>" class="text-white anchor-link text-decoration-none"><?php the_title(); ?></a>
									</div>
								</div>
							</div>
						</div>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endif;
?>

<?php if ( $sports_news_has_records ) : ?>
<section class="records-sec">
	<div class="container">
		<div class="records-sec-stats-record-wrap">
			<div class="mb-4">
				<div class="stats-records__header carousel-section-title-wrap carousel-section-title-wrap--multiple">
					<h2 class="main-title text-white mb-4 text-uppercase font-600"><?php esc_html_e( 'Stats & Records', 'sports-news-wordpress-theme' ); ?></h2>
				</div>

				<?php if ( '' !== $sports_news_wins_ko || '' !== $sports_news_wins_sub || '' !== $sports_news_first_round_finishes ) : ?>
					<div class="records-sec-stats-records records-sec-stats-records__container records-sec-stats-records--one-column">
						<div class="records-sec-stats-records-inner">
							<div class="records-sec-athlete-stats">
								<?php if ( '' !== $sports_news_wins_ko ) : ?>
									<div class="records-sec-athlete-stats__stat">
										<p class="records-sec-athlete-stats__text records-sec-athlete-stats__stat-numb"><?php echo esc_html( $sports_news_wins_ko ); ?></p>
										<p class="records-sec-athlete-stats__text records-sec-athlete-stats__stat-text"><?php esc_html_e( 'Wins by Knockout', 'sports-news-wordpress-theme' ); ?></p>
									</div>
								<?php endif; ?>
								<?php if ( '' !== $sports_news_wins_sub ) : ?>
									<div class="records-sec-athlete-stats__stat">
										<p class="records-sec-athlete-stats__text records-sec-athlete-stats__stat-numb"><?php echo esc_html( $sports_news_wins_sub ); ?></p>
										<p class="records-sec-athlete-stats__text records-sec-athlete-stats__stat-text"><?php esc_html_e( 'Wins by Submission', 'sports-news-wordpress-theme' ); ?></p>
									</div>
								<?php endif; ?>
								<?php if ( '' !== $sports_news_first_round_finishes ) : ?>
									<div class="records-sec-athlete-stats__stat">
										<p class="records-sec-athlete-stats__text records-sec-athlete-stats__stat-numb"><?php echo esc_html( $sports_news_first_round_finishes ); ?></p>
										<p class="records-sec-athlete-stats__text records-sec-athlete-stats__stat-text"><?php esc_html_e( 'First Round Finishes', 'sports-news-wordpress-theme' ); ?></p>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $sports_news_has_striking || $sports_news_has_takedowns ) : ?>
				<div class="row mb-4">
					<?php if ( $sports_news_has_striking ) : ?>
						<div class="col-lg-6 col-md-6 col-12">
							<div class="records-sec-stats-records records-sec-stats-records--two-column">
								<div class="records-sec-stats-records-inner">
									<div class="records-sec-overlap-athlete-content records-sec-overlap-athlete-content--horizontal">
										<div class="records-sec-c-overlap__chart">
											<canvas id="striking-accuracy"></canvas>
										</div>
										<div class="records-sec-c-overlap__inner">
											<div class="records-sec-c-overlap--stats__title">
												<h2 class="records-sec-e-t3 text-uppercase font-24 font-800"><?php esc_html_e( 'Striking accuracy', 'sports-news-wordpress-theme' ); ?></h2>
											</div>
											<div class="records-sec-c-overlap__stats-wrap">
												<?php if ( '' !== $sports_news_stat( 'striking/sig_strikes_landed' ) ) : ?>
													<dl class="records-sec-c-overlap__stats">
														<dt class="records-sec-c-overlap__stats-text"><?php esc_html_e( 'Sig. Strikes Landed', 'sports-news-wordpress-theme' ); ?></dt>
														<dd class="records-sec-c-overlap__stats-value"><?php echo esc_html( $sports_news_stat( 'striking/sig_strikes_landed' ) ); ?></dd>
													</dl>
												<?php endif; ?>
												<?php if ( '' !== $sports_news_stat( 'striking/sig_strikes_attempted' ) ) : ?>
													<dl class="records-sec-c-overlap__stats">
														<dt class="records-sec-c-overlap__stats-text"><?php esc_html_e( 'Sig. Strikes Attempted', 'sports-news-wordpress-theme' ); ?></dt>
														<dd class="records-sec-c-overlap__stats-value"><?php echo esc_html( $sports_news_stat( 'striking/sig_strikes_attempted' ) ); ?></dd>
													</dl>
												<?php endif; ?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					<?php endif; ?>

					<?php if ( $sports_news_has_takedowns ) : ?>
						<div class="col-lg-6 col-md-6 col-12">
							<div class="records-sec-stats-records records-sec-stats-records--two-column">
								<div class="records-sec-stats-records-inner">
									<div class="records-sec-overlap-athlete-content records-sec-overlap-athlete-content--horizontal">
										<div class="records-sec-c-overlap__chart">
											<canvas id="takedown-accuracy"></canvas>
										</div>
										<div class="records-sec-c-overlap__inner">
											<div class="records-sec-c-overlap--stats__title">
												<h2 class="records-sec-e-t3 text-uppercase font-24 font-800"><?php esc_html_e( 'Takedown accuracy', 'sports-news-wordpress-theme' ); ?></h2>
											</div>
											<div class="records-sec-c-overlap__stats-wrap">
												<?php if ( '' !== $sports_news_stat( 'takedowns/takedowns_landed' ) ) : ?>
													<dl class="records-sec-c-overlap__stats">
														<dt class="records-sec-c-overlap__stats-text"><?php esc_html_e( 'Takedowns Landed', 'sports-news-wordpress-theme' ); ?></dt>
														<dd class="records-sec-c-overlap__stats-value"><?php echo esc_html( $sports_news_stat( 'takedowns/takedowns_landed' ) ); ?></dd>
													</dl>
												<?php endif; ?>
												<?php if ( '' !== $sports_news_stat( 'takedowns/takedowns_attempted' ) ) : ?>
													<dl class="records-sec-c-overlap__stats">
														<dt class="records-sec-c-overlap__stats-text"><?php esc_html_e( 'Takedowns Attempted', 'sports-news-wordpress-theme' ); ?></dt>
														<dd class="records-sec-c-overlap__stats-value"><?php echo esc_html( $sports_news_stat( 'takedowns/takedowns_attempted' ) ); ?></dd>
													</dl>
												<?php endif; ?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php
			$sports_news_card3 = array(
				'sig_str_landed' => $sports_news_stat( 'card3/sig_str_landed' ),
				'sig_str_absorbed' => $sports_news_stat( 'card3/sig_str_absorbed' ),
				'submission_avg' => $sports_news_stat( 'card3/submission_avg' ),
				'takedown_avg'   => $sports_news_stat( 'card3/takedown_avg' ),
			);
			$sports_news_card4 = array(
				'average_fight_time' => $sports_news_stat( 'card4/average_fight_time' ),
				'knockdown_avg'      => $sports_news_stat( 'card4/knockdown_avg' ),
				'sig_str_defense'    => $sports_news_stat( 'card4/sig_str_defense' ),
				'takedown_defense'   => $sports_news_stat( 'card4/takedown_defense' ),
			);
			$sports_news_position = array(
				'standing' => $sports_news_stat( 'sig_str_by_position/standing' ),
				'clinch'   => $sports_news_stat( 'sig_str_by_position/clinch' ),
				'ground'   => $sports_news_stat( 'sig_str_by_position/ground' ),
			);
			$sports_news_method = array(
				'dec'   => $sports_news_stat( 'win_by_method/dec' ),
				'kotko' => $sports_news_stat( 'win_by_method/kotko' ),
				'sub'   => $sports_news_stat( 'win_by_method/sub' ),
			);
			$sports_news_compare_groups = array(
				array(
					'left'  => array( 'label' => __( 'Sig. Str. Landed', 'sports-news-wordpress-theme' ), 'suffix' => __( 'Per Min', 'sports-news-wordpress-theme' ), 'value' => $sports_news_card3['sig_str_landed'] ),
					'right' => array( 'label' => __( 'Sig. Str. Absorbed', 'sports-news-wordpress-theme' ), 'suffix' => __( 'Per Min', 'sports-news-wordpress-theme' ), 'value' => $sports_news_card3['sig_str_absorbed'] ),
				),
				array(
					'left'  => array( 'label' => __( 'Submission Avg', 'sports-news-wordpress-theme' ), 'suffix' => __( 'Per 15 Min', 'sports-news-wordpress-theme' ), 'value' => $sports_news_card3['submission_avg'] ),
					'right' => array( 'label' => __( 'Takedown Avg', 'sports-news-wordpress-theme' ), 'suffix' => __( 'Per 15 Min', 'sports-news-wordpress-theme' ), 'value' => $sports_news_card3['takedown_avg'] ),
				),
				array(
					'left'  => array( 'label' => __( 'Average Fight Time', 'sports-news-wordpress-theme' ), 'suffix' => '', 'value' => $sports_news_card4['average_fight_time'] ),
					'right' => array( 'label' => __( 'Knockdown Avg', 'sports-news-wordpress-theme' ), 'suffix' => '', 'value' => $sports_news_card4['knockdown_avg'] ),
				),
				array(
					'left'  => array( 'label' => __( 'Sig. Str. Defense', 'sports-news-wordpress-theme' ), 'suffix' => '', 'value' => $sports_news_card4['sig_str_defense'] ),
					'right' => array( 'label' => __( 'Takedown Defense', 'sports-news-wordpress-theme' ), 'suffix' => '', 'value' => $sports_news_card4['takedown_defense'] ),
				),
			);

			$sports_news_compare_rows = array_filter(
				$sports_news_compare_groups,
				static function ( $group ) {
					return '' !== $group['left']['value'] || '' !== $group['right']['value'];
				}
			);
			?>

			<?php if ( ! empty( $sports_news_compare_rows ) ) : ?>
				<div class="row mb-4">
					<div class="col-lg-6 col-md-6 col-12">
						<div class="records-sec-stats-records--compare records-sec-stats-records-inner">
							<?php foreach ( array_slice( $sports_news_compare_rows, 0, 2, true ) as $sports_news_row ) : ?>
								<div class="records-sec-c-stat-compare records-sec-c-stat-compare--no-bar">
									<div class="records-sec-c-stat-compare__group records-sec-c-stat-compare__group-1">
										<div class="records-sec-c-stat-compare__number font-800"><?php echo esc_html( $sports_news_row['left']['value'] ); ?></div>
										<div class="records-sec-c-stat-compare__label text-uppercase"><?php echo esc_html( $sports_news_row['left']['label'] ); ?></div>
										<?php if ( '' !== $sports_news_row['left']['suffix'] ) : ?>
											<div class="records-sec-c-stat-compare__label-suffix"><?php echo esc_html( $sports_news_row['left']['suffix'] ); ?></div>
										<?php endif; ?>
									</div>
									<div class="records-sec-c-stat-compare__group records-sec-c-stat-compare__group-2">
										<div class="records-sec-c-stat-compare__number font-800"><?php echo esc_html( $sports_news_row['right']['value'] ); ?></div>
										<div class="records-sec-c-stat-compare__label text-uppercase"><?php echo esc_html( $sports_news_row['right']['label'] ); ?></div>
										<?php if ( '' !== $sports_news_row['right']['suffix'] ) : ?>
											<div class="records-sec-c-stat-compare__label-suffix"><?php echo esc_html( $sports_news_row['right']['suffix'] ); ?></div>
										<?php endif; ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
					<div class="col-lg-6 col-md-6 col-12">
						<div class="records-sec-stats-records--compare records-sec-stats-records-inner height-240">
							<?php foreach ( array_slice( $sports_news_compare_rows, 2, 2, true ) as $sports_news_row ) : ?>
								<div class="records-sec-c-stat-compare records-sec-c-stat-compare--no-bar">
									<div class="records-sec-c-stat-compare__group records-sec-c-stat-compare__group-1">
										<div class="records-sec-c-stat-compare__number font-800"><?php echo esc_html( $sports_news_row['left']['value'] ); ?></div>
										<div class="records-sec-c-stat-compare__label text-uppercase"><?php echo esc_html( $sports_news_row['left']['label'] ); ?></div>
									</div>
									<div class="records-sec-c-stat-compare__group records-sec-c-stat-compare__group-2">
										<div class="records-sec-c-stat-compare__number font-800"><?php echo esc_html( $sports_news_row['right']['value'] ); ?></div>
										<div class="records-sec-c-stat-compare__label text-uppercase"><?php echo esc_html( $sports_news_row['right']['label'] ); ?></div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			<?php endif; ?>

			<?php
			$sports_news_position_rows = array_filter(
				$sports_news_position,
				static function ( $value ) {
					return '' !== $value;
				}
			);
			$sports_news_method_rows = array_filter(
				array(
					'dec'   => array( 'label' => __( 'Decision (DEC)', 'sports-news-wordpress-theme' ), 'value' => $sports_news_method['dec'] ),
					'kotko' => array( 'label' => __( 'KO / TKO', 'sports-news-wordpress-theme' ), 'value' => $sports_news_method['kotko'] ),
					'sub'   => array( 'label' => __( 'Submission (SUB)', 'sports-news-wordpress-theme' ), 'value' => $sports_news_method['sub'] ),
				),
				static function ( $row ) {
					return '' !== $row['value'];
				}
			);
			$sports_news_position_labels = array(
				'standing' => __( 'Standing', 'sports-news-wordpress-theme' ),
				'clinch'   => __( 'Clinch', 'sports-news-wordpress-theme' ),
				'ground'   => __( 'Ground', 'sports-news-wordpress-theme' ),
			);
			?>

			<?php if ( ! empty( $sports_news_position_rows ) || ! empty( $sports_news_method_rows ) ) : ?>
				<div class="row mb-4">
					<?php if ( ! empty( $sports_news_position_rows ) ) : ?>
						<div class="col-lg-6 col-md-6 col-12">
							<div class="records-sec-stats-records-inner">
								<div class="records-sec-c-stat-3bar records-sec-c-stat-3bar--no-chart">
									<h2 class="records-sec-e-t3 text-uppercase font-24 font-800 mb-4"><?php esc_html_e( 'Sig. Str. By Position', 'sports-news-wordpress-theme' ); ?></h2>
									<div class="records-sec-c-stat-3bar__legend">
										<?php foreach ( $sports_news_position_rows as $sports_news_key => $sports_news_value ) : ?>
											<div class="records-sec-c-stat-3bar__group">
												<div class="records-sec-c-stat-3bar__label text-uppercase"><?php echo esc_html( $sports_news_position_labels[ $sports_news_key ] ); ?></div>
												<div class="records-sec-c-stat-3bar__value"><?php echo esc_html( $sports_news_value ); ?></div>
											</div>
										<?php endforeach; ?>
									</div>
								</div>
							</div>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $sports_news_method_rows ) ) : ?>
						<div class="col-lg-6 col-md-6 col-12">
							<div class="records-sec-stats-records-inner">
								<div class="records-sec-c-stat-3bar records-sec-c-stat-3bar--no-chart">
									<h2 class="records-sec-e-t3 text-uppercase font-24 font-800 mb-4"><?php esc_html_e( 'Win By Method', 'sports-news-wordpress-theme' ); ?></h2>
									<div class="records-sec-c-stat-3bar__legend">
										<?php foreach ( $sports_news_method_rows as $sports_news_row ) : ?>
											<div class="records-sec-c-stat-3bar__group">
												<div class="records-sec-c-stat-3bar__label text-uppercase"><?php echo esc_html( $sports_news_row['label'] ); ?></div>
												<div class="records-sec-c-stat-3bar__value"><?php echo esc_html( $sports_news_row['value'] ); ?></div>
											</div>
										<?php endforeach; ?>
									</div>
								</div>
							</div>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php if ( $sports_news_has_striking || $sports_news_has_takedowns ) : ?>
<script>
(function () {
	if (typeof Chart === 'undefined') {
		return;
	}

	var chartColors = ['rgb(255, 0, 0)', 'rgb(54, 162, 235)'];
	var charts = [
		<?php if ( $sports_news_has_striking ) : ?>
		{
			id: 'striking-accuracy',
			label: <?php echo wp_json_encode( __( 'Striking Accuracy', 'sports-news-wordpress-theme' ) ); ?>,
			labels: [<?php echo wp_json_encode( __( 'Strikes Landed', 'sports-news-wordpress-theme' ) ); ?>, <?php echo wp_json_encode( __( 'Strikes Attempted', 'sports-news-wordpress-theme' ) ); ?>],
			data: [<?php echo wp_json_encode( (float) $sports_news_stat( 'striking/sig_strikes_landed', '0' ) ); ?>, <?php echo wp_json_encode( (float) $sports_news_stat( 'striking/sig_strikes_attempted', '0' ) ); ?>]
		},
		<?php endif; ?>
		<?php if ( $sports_news_has_takedowns ) : ?>
		{
			id: 'takedown-accuracy',
			label: <?php echo wp_json_encode( __( 'Takedown Accuracy', 'sports-news-wordpress-theme' ) ); ?>,
			labels: [<?php echo wp_json_encode( __( 'Takedowns Landed', 'sports-news-wordpress-theme' ) ); ?>, <?php echo wp_json_encode( __( 'Takedowns Attempted', 'sports-news-wordpress-theme' ) ); ?>],
			data: [<?php echo wp_json_encode( (float) $sports_news_stat( 'takedowns/takedowns_landed', '0' ) ); ?>, <?php echo wp_json_encode( (float) $sports_news_stat( 'takedowns/takedowns_attempted', '0' ) ); ?>]
		},
		<?php endif; ?>
	];

	charts.forEach(function (config) {
		var canvas = document.getElementById(config.id);

		if (!canvas) {
			return;
		}

		new Chart(canvas, {
			type: 'doughnut',
			data: {
				labels: config.labels,
				datasets: [{
					label: config.label,
					data: config.data,
					backgroundColor: chartColors,
					hoverOffset: 4
				}]
			},
			options: {
				plugins: {
					legend: {
						display: false
					}
				}
			}
		});
	});
})();
</script>
<?php endif; ?>
<?php endif; ?>

<?php
$sports_news_bio_rows = sports_news_array_get( $section_3, 'bio', array() );
$sports_news_bio_rows = is_array( $sports_news_bio_rows ) ? array_filter(
	$sports_news_bio_rows,
	static function ( $row ) {
		return is_array( $row ) && ! empty( $row['key'] ) && ! empty( $row['value'] );
	}
) : array();

$sports_news_facts = sports_news_array_get( $section_3, 'fighter_facts', array() );
$sports_news_facts = is_array( $sports_news_facts ) ? array_filter(
	$sports_news_facts,
	static function ( $row ) {
		return is_array( $row ) && ! empty( $row['fact'] );
	}
) : array();

$sports_news_history = sports_news_array_get( $section_3, 'ufc_history', array() );
$sports_news_history = is_array( $sports_news_history ) ? array_filter(
	$sports_news_history,
	static function ( $row ) {
		return is_array( $row ) && ! empty( $row['history'] );
	}
) : array();

$sports_news_faq = sports_news_array_get( $section_3, 'faq', array() );
$sports_news_faq = is_array( $sports_news_faq ) ? array_filter(
	$sports_news_faq,
	static function ( $row ) {
		return is_array( $row ) && ! empty( $row['question'] ) && ! empty( $row['answer'] );
	}
) : array();

$sports_news_info_tabs = array();

if ( ! empty( $sports_news_bio_rows ) ) {
	$sports_news_info_tabs['bio'] = __( 'Bio', 'sports-news-wordpress-theme' );
}
if ( ! empty( $sports_news_facts ) ) {
	$sports_news_info_tabs['fighter-facts'] = __( 'Fighter Facts', 'sports-news-wordpress-theme' );
}
if ( ! empty( $sports_news_history ) ) {
	$sports_news_info_tabs['career-history'] = __( 'Career History', 'sports-news-wordpress-theme' );
}
if ( ! empty( $sports_news_faq ) ) {
	$sports_news_info_tabs['qa'] = __( 'Q & A', 'sports-news-wordpress-theme' );
}
?>

<?php if ( ! empty( $sports_news_info_tabs ) ) : ?>
<div class="info-sec bg-white pt-5 pb-5">
	<div class="container">
		<h2 class="main-title text-dark mb-4 text-uppercase font-600"><?php esc_html_e( 'Info', 'sports-news-wordpress-theme' ); ?></h2>
		<p class="common-text text-dark">
			<?php
			printf(
				/* translators: %s: athlete name. */
				esc_html__( 'Learn more about %s: career history, player facts and Q&A below.', 'sports-news-wordpress-theme' ),
				esc_html( $sports_news_profile_name )
			);
			?>
		</p>

		<ul class="nav nav-pills mt-4 pb-4 border-bottom infotabs" role="tablist">
			<?php $sports_news_tab_index = 0; ?>
			<?php foreach ( $sports_news_info_tabs as $sports_news_tab_id => $sports_news_tab_label ) : ?>
				<li class="nav-item" role="presentation">
					<a class="nav-link text-uppercase<?php echo 0 === $sports_news_tab_index ? ' active' : ''; ?>" id="tab-<?php echo esc_attr( $sports_news_tab_id ); ?>" data-bs-toggle="pill" href="#<?php echo esc_attr( $sports_news_tab_id ); ?>" role="tab" aria-controls="<?php echo esc_attr( $sports_news_tab_id ); ?>" aria-selected="<?php echo 0 === $sports_news_tab_index ? 'true' : 'false'; ?>"><?php echo esc_html( $sports_news_tab_label ); ?></a>
				</li>
				<?php ++$sports_news_tab_index; ?>
			<?php endforeach; ?>
		</ul>

		<div class="tab-content">
			<?php $sports_news_tab_index = 0; ?>
			<?php foreach ( $sports_news_info_tabs as $sports_news_tab_id => $sports_news_tab_label ) : ?>
				<div id="<?php echo esc_attr( $sports_news_tab_id ); ?>" class="container tab-pane fade<?php echo 0 === $sports_news_tab_index ? ' show active' : ''; ?>" role="tabpanel" aria-labelledby="tab-<?php echo esc_attr( $sports_news_tab_id ); ?>">
					<br>
					<?php if ( 'bio' === $sports_news_tab_id ) : ?>
						<div class="row">
							<?php foreach ( $sports_news_bio_rows as $sports_news_bio_item ) : ?>
								<div class="col-lg-3 col-md-6 col-12">
									<div class="c-bio__row--1col pt-3 pb-3">
										<div class="c-bio__field">
											<div class="c-bio__label font-14 text-uppercase mb-2 font-500"><?php echo esc_html( $sports_news_bio_item['key'] ); ?></div>
											<div class="c-bio__text font-20 text-uppercase font-600"><?php echo esc_html( $sports_news_bio_item['value'] ); ?></div>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php elseif ( 'fighter-facts' === $sports_news_tab_id ) : ?>
						<ul class="infolist">
							<?php foreach ( $sports_news_facts as $sports_news_fact ) : ?>
								<li><?php echo esc_html( $sports_news_fact['fact'] ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php elseif ( 'career-history' === $sports_news_tab_id ) : ?>
						<?php foreach ( $sports_news_history as $sports_news_history_item ) : ?>
							<p><strong><?php echo esc_html( $sports_news_history_item['history'] ); ?></strong></p>
						<?php endforeach; ?>
					<?php elseif ( 'qa' === $sports_news_tab_id ) : ?>
						<?php foreach ( $sports_news_faq as $sports_news_faq_item ) : ?>
							<div class="ques-sec">
								<p><strong><?php echo esc_html( $sports_news_faq_item['question'] ); ?></strong></p>
								<p><?php echo esc_html( $sports_news_faq_item['answer'] ); ?></p>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
				<?php ++$sports_news_tab_index; ?>
			<?php endforeach; ?>
		</div>
	</div>
</div>
<?php endif; ?>

<?php
get_footer();
