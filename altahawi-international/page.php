<?php
/**
 * Default interior page template.
 */
get_header();

while ( have_posts() ) : the_post();
	$parent = wp_get_post_parent_id( get_the_ID() );

	// Themed hero image per page: legal imagery on legal/regulatory pages,
	// Wall Street imagery on capital markets pages.
	$hero_map = array(
		'about'                  => 'central-park-skyline.jpg',
		'international-advisory' => 'advisory-1.jpg',
		'direct-nasdaq-listings' => 'stock-market.jpg',
		'direct-nyse-listings'   => 'nyse-floor.jpg',
		'equity-line-facility'   => 'nyse-floor.jpg',
		'record'                 => 'advisory-2.jpg',
		'longfin-statement'      => 'advisory-2.jpg',
		'contact'                => 'central-park-skyline.jpg',
		'gallery'                => 'stock-market.jpg',
		'sitemap'                => 'central-park-skyline.jpg',
	);
	$slug      = get_post_field( 'post_name', get_the_ID() );
	$hero_img  = isset( $hero_map[ $slug ] ) ? $hero_map[ $slug ] : 'central-park-skyline.jpg';
?>

<section class="page-hero">
	<div class="hero-bg" style="background-image:url('<?php echo altahawi_asset( $hero_img ); ?>');"></div>
	<div class="hero-grad"></div>
	<div class="hero-inner">
		<p class="crumbs">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
			<?php if ( $parent ) : ?>
				&nbsp;/&nbsp;<a href="<?php echo esc_url( get_permalink( $parent ) ); ?>"><?php echo esc_html( get_the_title( $parent ) ); ?></a>
			<?php endif; ?>
			&nbsp;/&nbsp;<?php the_title(); ?>
		</p>
		<h1><?php the_title(); ?></h1>
	</div>
</section>

<article class="entry <?php echo is_page( 'contact' ) ? 'entry-wide' : ''; ?>">
	<?php the_content(); ?>
</article>

<?php if ( ! is_page( 'contact' ) ) : ?>
<div class="cta-band">
	<h2>Discuss your matter in confidence</h2>
	<p>Consultations on exchange listings, cross-border transactions, and international disputes are confidential and without obligation.</p>
	<a class="btn btn-gold" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Request a Consultation</a>
	&nbsp;&nbsp;
	<a class="whatsapp-inline" href="<?php echo esc_url( altahawi_whatsapp_url() ); ?>" target="_blank" rel="noopener">WhatsApp <?php echo esc_html( ALTAHAWI_WHATSAPP_DISPLAY ); ?></a>
</div>
<?php endif; ?>

<?php
endwhile;
get_footer();
?>
