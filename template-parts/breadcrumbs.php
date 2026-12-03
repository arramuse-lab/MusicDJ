<?php
/**
 * Accessible breadcrumb navigation template part.
 *
 * @package MusicDJ_EPK
 */

defined( 'ABSPATH' ) || exit;

$musicdj_epk_crumbs = musicdj_epk_get_breadcrumbs();
if ( empty( $musicdj_epk_crumbs ) ) {
	return;
}
?>
<nav class="mdj-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'musicdj-epk' ); ?>">
	<ol class="mdj-breadcrumb-list">
		<?php
		$musicdj_epk_total = count( $musicdj_epk_crumbs );
		foreach ( $musicdj_epk_crumbs as $musicdj_epk_cidx => $musicdj_epk_crumb ) :
			$musicdj_epk_is_last = ( $musicdj_epk_cidx === $musicdj_epk_total - 1 );
			?>
			<li class="mdj-breadcrumb-item">
				<?php if ( ! $musicdj_epk_is_last && ! empty( $musicdj_epk_crumb['url'] ) ) : ?>
					<a href="<?php echo esc_url( $musicdj_epk_crumb['url'] ); ?>"><?php echo esc_html( $musicdj_epk_crumb['label'] ); ?></a>
					<span class="mdj-breadcrumb-sep" aria-hidden="true">/</span>
				<?php else : ?>
					<span aria-current="page"><?php echo esc_html( $musicdj_epk_crumb['label'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
