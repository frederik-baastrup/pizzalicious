<?php
/** Skabelon for gaveidé-sider (inc/gifts.php): hero som kampagnesiderne + indholdet fra [playform_gaver]. */
defined( 'ABSPATH' ) || exit;
$g = playform_gift_current();
get_header();
while ( have_posts() ) :
	the_post();
	$occ   = playform_gift_occasions()[ $g['occasion'] ] ?? playform_gift_occasions()['jul'];
	$count = playform_gift_count( $g );
	$crumb = [ [ 'Forside', home_url( '/' ) ] ];
	$hub   = playform_gift_hub( $g['occasion'] );
	if ( $hub && $hub !== $g['slug'] ) {
		$crumb[] = [ playform_gifts()[ $hub ]['title'], playform_gift_url( $hub ) ];
	}
	$crumb[] = [ get_the_title(), '' ];
	?>
	<section class="camp-hero camp-hero--pattern gift-hero">
		<?php get_template_part( 'template-parts/gift-pattern' ); ?>
		<div class="camp-hero__inner">
			<?php playform_breadcrumbs( $crumb ); ?>
			<p class="camp-hero__when"><?php echo esc_html( $occ['eyebrow'] . ' ' . wp_date( 'Y' ) ); ?></p>
			<h1><span class="camp-hero__name"><?php echo esc_html( $g['hero'] ?? $occ['name'] ); ?></span><span class="screen-reader-text"> – </span><span class="camp-hero__sub"><?php the_title(); ?></span></h1>
			<?php if ( ! empty( $g['description'] ) ) : ?><p class="camp-hero__intro"><?php echo esc_html( $g['description'] ); ?></p><?php endif; ?>
			<div class="gift-hero__budget" role="group" aria-label="Vælg budget">
				<button type="button" data-max="200">Under 200 kr</button>
				<button type="button" data-max="500">Under 500 kr</button>
				<button type="button" data-max="1000">Under 1.000 kr</button>
			</div>
			<a class="camp-hero__btn" href="#gaver">Se alle <?php echo (int) $count; ?> gaveidéer<?php echo playform_icon( 'chevron', 16, 1.8 ); // phpcs:ignore ?></a>
			<p class="gift-hero__trust"><span>Priser opdateret i dag</span><span>Kun varer på lager</span><span>Fra de butikker, vi samarbejder med</span></p>
		</div>
	</section>
	<article class="wrap page-wrap prose gift" id="gaver">
		<?php the_content(); ?>
	</article>
	<?php
endwhile;
get_footer();
