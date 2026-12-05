<?php
/**
 * Electronic Press Kit (EPK) homepage sections:
 * 1. Editorial Artist Hero
 * 2. Music & Releases (Spotlight, Filterable Tracklist, Streaming Platforms)
 * 3. About (Artist Statement, Short Biography, Press Fact Sheet)
 * 4. Contact & Booking (Direct Email + Copy, WhatsApp/Direct Booking, Social Media)
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

$musicdj_epk_opts         = musicdj_epk_get_options();
$musicdj_epk_svg          = musicdj_epk_allowed_svg_tags();
$musicdj_epk_hero_img     = musicdj_epk_get_hero_image_url();
$musicdj_epk_featured_art = ! empty( $musicdj_epk_opts['featured_art'] )
	? $musicdj_epk_opts['featured_art']
	: get_template_directory_uri() . '/assets/images/release-featured.svg';
$musicdj_epk_releases     = musicdj_epk_parse_releases( $musicdj_epk_opts['releases_list'] );

$musicdj_epk_platforms = array(
	array(
		'key'      => 'spotify',
		'name'     => 'Spotify',
		'subtitle' => __( 'Catalog & Artist Radio', 'musicdj-epk' ),
		'url'      => $musicdj_epk_opts['spotify_url'],
	),
	array(
		'key'      => 'apple',
		'name'     => 'Apple Music',
		'subtitle' => __( 'Lossless Singles & EPs', 'musicdj-epk' ),
		'url'      => $musicdj_epk_opts['apple_music_url'],
	),
	array(
		'key'      => 'soundcloud',
		'name'     => 'SoundCloud',
		'subtitle' => __( 'Remixes & Exclusive Edits', 'musicdj-epk' ),
		'url'      => $musicdj_epk_opts['soundcloud_url'],
	),
	array(
		'key'      => 'youtube',
		'name'     => 'YouTube',
		'subtitle' => __( 'Live DJ Sets & Official Audio', 'musicdj-epk' ),
		'url'      => $musicdj_epk_opts['youtube_url'],
	),
);
$musicdj_epk_active_platforms = array_values(
	array_filter(
		$musicdj_epk_platforms,
		static function ( $musicdj_epk_p ) {
			return ! empty( $musicdj_epk_p['url'] );
		}
	)
);

$musicdj_epk_release_cats = array();
foreach ( $musicdj_epk_releases as $musicdj_epk_r ) {
	$musicdj_epk_release_cats[ $musicdj_epk_r['category'] ] = true;
}

$musicdj_epk_has_specs = ! empty( $musicdj_epk_opts['spec_genres'] )
	|| ! empty( $musicdj_epk_opts['spec_releases'] )
	|| ! empty( $musicdj_epk_opts['spec_format'] )
	|| ! empty( $musicdj_epk_opts['spec_press'] );

$musicdj_epk_has_socials = ! empty( musicdj_epk_get_social_items() );
?>

<!-- 1. Editorial Artist Hero -->
<section class="mdj-section mdj-hero" aria-labelledby="mdj-hero-heading">
	<div class="mdj-container mdj-hero-grid">
		<div class="mdj-hero-copy">
			<?php if ( ! empty( $musicdj_epk_opts['eyebrow_text'] ) ) : ?>
				<p class="mdj-eyebrow"><?php echo esc_html( $musicdj_epk_opts['eyebrow_text'] ); ?></p>
			<?php endif; ?>

			<h1 id="mdj-hero-heading" class="mdj-hero-title">
				<?php echo esc_html( ! empty( $musicdj_epk_opts['stage_name'] ) ? $musicdj_epk_opts['stage_name'] : get_bloginfo( 'name' ) ); ?>
			</h1>

			<?php if ( ! empty( $musicdj_epk_opts['hero_tagline'] ) ) : ?>
				<p class="mdj-hero-tagline"><?php echo esc_html( $musicdj_epk_opts['hero_tagline'] ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $musicdj_epk_opts['primary_cta_label'] ) || ! empty( $musicdj_epk_opts['secondary_cta_label'] ) ) : ?>
				<div class="mdj-hero-actions">
					<?php if ( ! empty( $musicdj_epk_opts['primary_cta_label'] ) ) : ?>
						<a class="mdj-btn mdj-btn-primary" href="<?php echo esc_url( $musicdj_epk_opts['primary_cta_url'] ); ?>">
							<?php echo wp_kses( musicdj_epk_icon_svg( 'play' ), $musicdj_epk_svg ); ?>
							<span><?php echo esc_html( $musicdj_epk_opts['primary_cta_label'] ); ?></span>
						</a>
					<?php endif; ?>

					<?php if ( ! empty( $musicdj_epk_opts['secondary_cta_label'] ) ) : ?>
						<a class="mdj-btn mdj-btn-ghost" href="<?php echo esc_url( $musicdj_epk_opts['secondary_cta_url'] ); ?>">
							<span><?php echo esc_html( $musicdj_epk_opts['secondary_cta_label'] ); ?></span>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $musicdj_epk_active_platforms ) ) : ?>
				<div class="mdj-hero-platforms" aria-label="<?php esc_attr_e( 'Streaming Platforms', 'musicdj-epk' ); ?>">
					<span class="mdj-micro-label"><?php esc_html_e( 'Stream On', 'musicdj-epk' ); ?></span>
					<ul class="mdj-hero-platform-links">
						<?php foreach ( $musicdj_epk_active_platforms as $musicdj_epk_plat ) : ?>
							<li>
								<a href="<?php echo esc_url( $musicdj_epk_plat['url'] ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo wp_kses( musicdj_epk_icon_svg( $musicdj_epk_plat['key'] ), $musicdj_epk_svg ); ?>
									<span><?php echo esc_html( $musicdj_epk_plat['name'] ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>

		<figure class="mdj-hero-media">
			<div class="mdj-portrait-frame">
				<img
					src="<?php echo esc_url( $musicdj_epk_hero_img ); ?>"
					alt="<?php echo esc_attr( ! empty( $musicdj_epk_opts['stage_name'] ) ? $musicdj_epk_opts['stage_name'] : get_bloginfo( 'name' ) ); ?>"
					width="400"
					height="400"
					loading="eager"
					decoding="sync"
					fetchpriority="high"
					class="mdj-portrait-img"
				/>
			</div>
			<?php if ( ! empty( $musicdj_epk_opts['hero_caption'] ) || ! empty( $musicdj_epk_opts['artist_handle'] ) ) : ?>
				<figcaption class="mdj-portrait-caption">
					<?php if ( ! empty( $musicdj_epk_opts['hero_caption'] ) ) : ?>
						<span><?php echo esc_html( $musicdj_epk_opts['hero_caption'] ); ?></span>
					<?php endif; ?>
					<?php if ( ! empty( $musicdj_epk_opts['artist_handle'] ) ) : ?>
						<span class="mdj-portrait-handle"><?php echo esc_html( $musicdj_epk_opts['artist_handle'] ); ?></span>
					<?php endif; ?>
				</figcaption>
			<?php endif; ?>
		</figure>
	</div>
</section>

<!-- 2. Music & Releases -->
<section id="music" class="mdj-section mdj-section-music" aria-labelledby="mdj-music-heading">
	<div class="mdj-container">
		<div class="mdj-section-head">
			<div>
				<p class="mdj-section-index"><?php esc_html_e( '01 / Music & Releases', 'musicdj-epk' ); ?></p>
				<h2 id="mdj-music-heading" class="mdj-section-title"><?php esc_html_e( 'Selected Discography & Mixes', 'musicdj-epk' ); ?></h2>
			</div>

			<?php if ( ! empty( $musicdj_epk_releases ) && count( $musicdj_epk_release_cats ) > 1 ) : ?>
				<div class="mdj-filter-bar" role="tablist" aria-label="<?php esc_attr_e( 'Filter releases by category', 'musicdj-epk' ); ?>">
					<button type="button" class="mdj-filter-btn is-active" data-mdj-filter="all" role="tab" aria-selected="true">
						<?php esc_html_e( 'All', 'musicdj-epk' ); ?>
					</button>
					<?php if ( ! empty( $musicdj_epk_release_cats['single'] ) ) : ?>
						<button type="button" class="mdj-filter-btn" data-mdj-filter="single" role="tab" aria-selected="false">
							<?php esc_html_e( 'Singles & EPs', 'musicdj-epk' ); ?>
						</button>
					<?php endif; ?>
					<?php if ( ! empty( $musicdj_epk_release_cats['remix'] ) ) : ?>
						<button type="button" class="mdj-filter-btn" data-mdj-filter="remix" role="tab" aria-selected="false">
							<?php esc_html_e( 'Remixes', 'musicdj-epk' ); ?>
						</button>
					<?php endif; ?>
					<?php if ( ! empty( $musicdj_epk_release_cats['set'] ) ) : ?>
						<button type="button" class="mdj-filter-btn" data-mdj-filter="set" role="tab" aria-selected="false">
							<?php esc_html_e( 'DJ Sets', 'musicdj-epk' ); ?>
						</button>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $musicdj_epk_opts['featured_title'] ) ) : ?>
			<div class="mdj-surface mdj-spotlight">
				<div class="mdj-spotlight-art">
					<img
						src="<?php echo esc_url( $musicdj_epk_featured_art ); ?>"
						alt="<?php echo esc_attr( $musicdj_epk_opts['featured_title'] ); ?>"
						width="320"
						height="320"
						loading="lazy"
						decoding="async"
					/>
				</div>
				<div class="mdj-spotlight-body">
					<?php if ( ! empty( $musicdj_epk_opts['featured_badge'] ) ) : ?>
						<p class="mdj-eyebrow mdj-eyebrow-accent"><?php echo esc_html( $musicdj_epk_opts['featured_badge'] ); ?></p>
					<?php endif; ?>
					<h3 class="mdj-spotlight-title"><?php echo esc_html( $musicdj_epk_opts['featured_title'] ); ?></h3>
					<?php if ( ! empty( $musicdj_epk_opts['featured_meta'] ) ) : ?>
						<p class="mdj-spotlight-meta"><?php echo esc_html( $musicdj_epk_opts['featured_meta'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $musicdj_epk_opts['featured_desc'] ) ) : ?>
						<p class="mdj-spotlight-desc"><?php echo esc_html( $musicdj_epk_opts['featured_desc'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $musicdj_epk_opts['featured_url'] ) || ! empty( $musicdj_epk_opts['linktree_url'] ) ) : ?>
						<div class="mdj-spotlight-actions">
							<?php if ( ! empty( $musicdj_epk_opts['featured_url'] ) ) : ?>
								<a class="mdj-btn mdj-btn-primary" href="<?php echo esc_url( $musicdj_epk_opts['featured_url'] ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo wp_kses( musicdj_epk_icon_svg( 'play' ), $musicdj_epk_svg ); ?>
									<span><?php echo esc_html( ! empty( $musicdj_epk_opts['featured_cta'] ) ? $musicdj_epk_opts['featured_cta'] : __( 'Listen Now', 'musicdj-epk' ) ); ?></span>
								</a>
							<?php endif; ?>
							<?php if ( ! empty( $musicdj_epk_opts['linktree_url'] ) ) : ?>
								<a class="mdj-btn mdj-btn-ghost" href="<?php echo esc_url( $musicdj_epk_opts['linktree_url'] ); ?>" target="_blank" rel="noopener noreferrer">
									<span><?php esc_html_e( 'All Streaming Links', 'musicdj-epk' ); ?></span>
									<?php echo wp_kses( musicdj_epk_icon_svg( 'arrow-ur' ), $musicdj_epk_svg ); ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $musicdj_epk_releases ) ) : ?>
			<ol class="mdj-release-ledger" id="mdj-release-ledger">
				<?php foreach ( $musicdj_epk_releases as $musicdj_epk_ridx => $musicdj_epk_rel ) : ?>
					<li class="mdj-release-row" data-mdj-category="<?php echo esc_attr( $musicdj_epk_rel['category'] ); ?>">
						<span class="mdj-release-num" aria-hidden="true">
							<?php echo esc_html( str_pad( (string) ( $musicdj_epk_ridx + 1 ), 2, '0', STR_PAD_LEFT ) ); ?>
						</span>
						<div class="mdj-release-main">
							<h3 class="mdj-release-title"><?php echo esc_html( $musicdj_epk_rel['title'] ); ?></h3>
							<p class="mdj-release-format"><?php echo esc_html( $musicdj_epk_rel['format'] ); ?></p>
						</div>
						<div class="mdj-release-meta">
							<?php if ( ! empty( $musicdj_epk_rel['year'] ) ) : ?>
								<span class="mdj-release-year"><?php echo esc_html( $musicdj_epk_rel['year'] ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $musicdj_epk_rel['duration'] ) ) : ?>
								<span class="mdj-release-dur"><?php echo esc_html( $musicdj_epk_rel['duration'] ); ?></span>
							<?php endif; ?>
						</div>
						<div class="mdj-release-action">
							<?php
							$musicdj_epk_row_url   = ! empty( $musicdj_epk_rel['url'] ) ? $musicdj_epk_rel['url'] : $musicdj_epk_opts['linktree_url'];
							$musicdj_epk_row_icon  = musicdj_epk_detect_icon_from_url( $musicdj_epk_row_url );
							$musicdj_epk_row_links = array(
								array(
									'key'   => 'youtube',
									'label' => 'YouTube',
									'url'   => ( 'youtube' === $musicdj_epk_row_icon ) ? $musicdj_epk_row_url : ( ! empty( $musicdj_epk_opts['youtube_url'] ) ? $musicdj_epk_opts['youtube_url'] : $musicdj_epk_row_url ),
								),
								array(
									'key'   => 'soundcloud',
									'label' => 'SoundCloud',
									'url'   => ( 'soundcloud' === $musicdj_epk_row_icon ) ? $musicdj_epk_row_url : $musicdj_epk_opts['soundcloud_url'],
								),
								array(
									'key'   => 'spotify',
									'label' => 'Spotify',
									'url'   => ( 'spotify' === $musicdj_epk_row_icon ) ? $musicdj_epk_row_url : $musicdj_epk_opts['spotify_url'],
								),
								array(
									'key'   => 'apple',
									'label' => 'Apple Music',
									'url'   => ( 'apple' === $musicdj_epk_row_icon ) ? $musicdj_epk_row_url : $musicdj_epk_opts['apple_music_url'],
								),
							);
							foreach ( $musicdj_epk_row_links as $musicdj_epk_rlink ) :
								if ( empty( $musicdj_epk_rlink['url'] ) ) {
									continue;
								}
								?>
								<a
									class="mdj-track-link"
									href="<?php echo esc_url( $musicdj_epk_rlink['url'] ); ?>"
									target="_blank"
									rel="noopener noreferrer"
									aria-label="<?php echo esc_attr( sprintf( '%s — %s', $musicdj_epk_rel['title'], $musicdj_epk_rlink['label'] ) ); ?>"
								>
									<?php echo wp_kses( musicdj_epk_icon_svg( $musicdj_epk_rlink['key'] ), $musicdj_epk_svg ); ?>
									<span><?php echo esc_html( $musicdj_epk_rlink['label'] ); ?></span>
								</a>
							<?php endforeach; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>

		<?php if ( ! empty( $musicdj_epk_active_platforms ) ) : ?>
			<div class="mdj-platform-grid" aria-label="<?php esc_attr_e( 'Listen on Streaming Platforms', 'musicdj-epk' ); ?>">
				<?php foreach ( $musicdj_epk_active_platforms as $musicdj_epk_plat ) : ?>
					<a class="mdj-surface mdj-platform-card" href="<?php echo esc_url( $musicdj_epk_plat['url'] ); ?>" target="_blank" rel="noopener noreferrer">
						<span class="mdj-platform-icon">
							<?php echo wp_kses( musicdj_epk_icon_svg( $musicdj_epk_plat['key'] ), $musicdj_epk_svg ); ?>
						</span>
						<span class="mdj-platform-copy">
							<strong class="mdj-platform-name"><?php echo esc_html( $musicdj_epk_plat['name'] ); ?></strong>
							<span class="mdj-platform-sub"><?php echo esc_html( $musicdj_epk_plat['subtitle'] ); ?></span>
						</span>
						<span class="mdj-platform-arrow" aria-hidden="true">
							<?php echo wp_kses( musicdj_epk_icon_svg( 'arrow-ur' ), $musicdj_epk_svg ); ?>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<!-- 3. About / Biography -->
<section id="about" class="mdj-section mdj-section-about" aria-labelledby="mdj-about-heading">
	<div class="mdj-container">
		<div class="mdj-section-head">
			<div>
				<p class="mdj-section-index"><?php esc_html_e( '02 / About', 'musicdj-epk' ); ?></p>
				<h2 id="mdj-about-heading" class="mdj-section-title"><?php esc_html_e( 'Artist Biography & Press Profile', 'musicdj-epk' ); ?></h2>
			</div>
		</div>

		<div class="mdj-about-grid">
			<div class="mdj-about-lead">
				<?php if ( ! empty( $musicdj_epk_opts['about_headline'] ) ) : ?>
					<blockquote class="mdj-artist-statement">
						<?php echo esc_html( $musicdj_epk_opts['about_headline'] ); ?>
					</blockquote>
				<?php endif; ?>

				<?php if ( $musicdj_epk_has_specs ) : ?>
					<dl class="mdj-spec-list">
						<?php if ( ! empty( $musicdj_epk_opts['spec_genres'] ) ) : ?>
							<div class="mdj-spec-item">
								<dt><?php esc_html_e( 'Sound', 'musicdj-epk' ); ?></dt>
								<dd><?php echo esc_html( $musicdj_epk_opts['spec_genres'] ); ?></dd>
							</div>
						<?php endif; ?>
						<?php if ( ! empty( $musicdj_epk_opts['spec_releases'] ) ) : ?>
							<div class="mdj-spec-item">
								<dt><?php esc_html_e( 'Catalog', 'musicdj-epk' ); ?></dt>
								<dd><?php echo esc_html( $musicdj_epk_opts['spec_releases'] ); ?></dd>
							</div>
						<?php endif; ?>
						<?php if ( ! empty( $musicdj_epk_opts['spec_format'] ) ) : ?>
							<div class="mdj-spec-item">
								<dt><?php esc_html_e( 'Performances', 'musicdj-epk' ); ?></dt>
								<dd><?php echo esc_html( $musicdj_epk_opts['spec_format'] ); ?></dd>
							</div>
						<?php endif; ?>
						<?php if ( ! empty( $musicdj_epk_opts['spec_press'] ) ) : ?>
							<div class="mdj-spec-item">
								<dt><?php esc_html_e( 'Press Assets', 'musicdj-epk' ); ?></dt>
								<dd><?php echo esc_html( $musicdj_epk_opts['spec_press'] ); ?></dd>
							</div>
						<?php endif; ?>
					</dl>
				<?php endif; ?>
			</div>

			<div class="mdj-about-bio">
				<?php if ( ! empty( $musicdj_epk_opts['about_bio_1'] ) ) : ?>
					<p class="mdj-bio-lead"><?php echo esc_html( $musicdj_epk_opts['about_bio_1'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $musicdj_epk_opts['about_bio_2'] ) ) : ?>
					<p><?php echo esc_html( $musicdj_epk_opts['about_bio_2'] ); ?></p>
				<?php endif; ?>

				<?php if ( ! empty( $musicdj_epk_opts['linktree_url'] ) ) : ?>
					<div class="mdj-about-cta">
						<a class="mdj-text-link" href="<?php echo esc_url( $musicdj_epk_opts['linktree_url'] ); ?>" target="_blank" rel="noopener noreferrer">
							<span><?php esc_html_e( 'Explore Official Linktree & Releases Hub', 'musicdj-epk' ); ?></span>
							<?php echo wp_kses( musicdj_epk_icon_svg( 'arrow-ur' ), $musicdj_epk_svg ); ?>
						</a>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<!-- 4. Contact & Booking -->
<section id="contact" class="mdj-section mdj-section-contact" aria-labelledby="mdj-contact-heading">
	<div class="mdj-container">
		<div class="mdj-surface mdj-booking-panel">
			<div class="mdj-booking-intro">
				<p class="mdj-section-index"><?php esc_html_e( '03 / Contact & Booking', 'musicdj-epk' ); ?></p>
				<h2 id="mdj-contact-heading" class="mdj-booking-title">
					<?php echo esc_html( ! empty( $musicdj_epk_opts['booking_headline'] ) ? $musicdj_epk_opts['booking_headline'] : __( 'Bookings & Press Inquiries', 'musicdj-epk' ) ); ?>
				</h2>
				<?php if ( ! empty( $musicdj_epk_opts['booking_subtitle'] ) ) : ?>
					<p class="mdj-booking-desc"><?php echo esc_html( $musicdj_epk_opts['booking_subtitle'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $musicdj_epk_opts['booking_location'] ) ) : ?>
					<p class="mdj-booking-territory"><?php echo esc_html( $musicdj_epk_opts['booking_location'] ); ?></p>
				<?php endif; ?>
			</div>

			<div class="mdj-booking-channels">
				<?php if ( ! empty( $musicdj_epk_opts['booking_email'] ) ) : ?>
					<div class="mdj-contact-row">
						<span class="mdj-micro-label"><?php esc_html_e( 'Direct Booking Email', 'musicdj-epk' ); ?></span>
						<div class="mdj-email-bar">
							<a class="mdj-email-link" href="mailto:<?php echo esc_attr( antispambot( $musicdj_epk_opts['booking_email'] ) ); ?>">
								<?php echo wp_kses( musicdj_epk_icon_svg( 'mail' ), $musicdj_epk_svg ); ?>
								<span><?php echo esc_html( antispambot( $musicdj_epk_opts['booking_email'] ) ); ?></span>
							</a>
							<button
								type="button"
								class="mdj-copy-btn"
								data-mdj-copy="<?php echo esc_attr( $musicdj_epk_opts['booking_email'] ); ?>"
								aria-label="<?php esc_attr_e( 'Copy booking email address', 'musicdj-epk' ); ?>"
							>
								<?php echo wp_kses( musicdj_epk_icon_svg( 'copy' ), $musicdj_epk_svg ); ?>
								<span class="mdj-copy-label"><?php esc_html_e( 'Copy', 'musicdj-epk' ); ?></span>
							</button>
						</div>
						<span class="mdj-copy-status screen-reader-text" role="status" aria-live="polite"></span>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $musicdj_epk_opts['booking_whatsapp'] ) || ! empty( $musicdj_epk_opts['linktree_url'] ) ) : ?>
					<div class="mdj-booking-buttons">
						<?php if ( ! empty( $musicdj_epk_opts['booking_whatsapp'] ) ) : ?>
							<a class="mdj-btn mdj-btn-primary" href="<?php echo esc_url( $musicdj_epk_opts['booking_whatsapp'] ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo wp_kses( musicdj_epk_icon_svg( 'whatsapp' ), $musicdj_epk_svg ); ?>
								<span><?php esc_html_e( 'Direct Message / WhatsApp', 'musicdj-epk' ); ?></span>
							</a>
						<?php endif; ?>
						<?php if ( ! empty( $musicdj_epk_opts['linktree_url'] ) ) : ?>
							<a class="mdj-btn mdj-btn-ghost" href="<?php echo esc_url( $musicdj_epk_opts['linktree_url'] ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo wp_kses( musicdj_epk_icon_svg( 'disc' ), $musicdj_epk_svg ); ?>
								<span><?php esc_html_e( 'Official Press & Linktree', 'musicdj-epk' ); ?></span>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( $musicdj_epk_has_socials ) : ?>
					<div class="mdj-booking-socials">
						<span class="mdj-micro-label"><?php esc_html_e( 'Social Media & Platforms', 'musicdj-epk' ); ?></span>
						<?php musicdj_epk_render_social_menu( 'pill' ); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
