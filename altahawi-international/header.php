<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="brand-mark">AA</span>
			<span class="brand-name">
				<span class="name">Andy Altahawi</span>
				<span class="tag">International Advisory &amp; Cross-Border Counsel</span>
			</span>
		</a>

		<button class="nav-toggle" aria-label="Toggle navigation">&#9776;</button>

		<nav class="main-nav" aria-label="Primary">
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a></li>
				<li><a href="<?php echo esc_url( home_url( '/international-advisory/' ) ); ?>">International Advisory</a></li>
				<li class="has-sub">
					<a href="<?php echo esc_url( home_url( '/direct-nasdaq-listings/' ) ); ?>">Capital Markets</a>
					<div class="sub">
						<a href="<?php echo esc_url( home_url( '/direct-nasdaq-listings/' ) ); ?>">Direct NASDAQ Listings</a>
						<a href="<?php echo esc_url( home_url( '/direct-nyse-listings/' ) ); ?>">Direct NYSE Listings</a>
						<a href="<?php echo esc_url( home_url( '/equity-line-facility/' ) ); ?>">Equity Line Facility</a>
					</div>
				</li>
				<li class="has-sub">
					<a href="<?php echo esc_url( home_url( '/record/' ) ); ?>">Regulatory</a>
					<div class="sub">
						<a href="<?php echo esc_url( home_url( '/record/' ) ); ?>">Record &amp; Regulatory History</a>
						<a href="<?php echo esc_url( home_url( '/record/longfin-statement/' ) ); ?>">The Longfin Matter — Statement</a>
					</div>
				</li>
				<li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">FAQ</a></li>
				<li class="nav-cta"><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
			</ul>
		</nav>
	</div>
</header>
