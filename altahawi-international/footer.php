<footer class="site-footer">
	<div class="footer-top">
		<div class="footer-brand">
			<span class="name">Andy Altahawi</span>
			<p>International attorney, veteran investment banker, and capital markets consultant. Four decades at the intersection of U.S. securities practice, exchange qualification on NYSE and NASDAQ, and cross-border corporate law.</p>
		</div>
		<div>
			<h4>Practice</h4>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/international-advisory/' ) ); ?>">International Advisory</a></li>
				<li><a href="<?php echo esc_url( home_url( '/direct-nasdaq-listings/' ) ); ?>">Direct NASDAQ Listings</a></li>
				<li><a href="<?php echo esc_url( home_url( '/direct-nyse-listings/' ) ); ?>">Direct NYSE Listings</a></li>
				<li><a href="<?php echo esc_url( home_url( '/equity-line-facility/' ) ); ?>">Equity Line Facility</a></li>
			</ul>
		</div>
		<div>
			<h4>Firm</h4>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a></li>
				<li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">FAQ</a></li>
				<li><a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>">Gallery</a></li>
				<li><a href="<?php echo esc_url( home_url( '/record/' ) ); ?>">Record &amp; Regulatory History</a></li>
				<li><a href="<?php echo esc_url( home_url( '/record/longfin-statement/' ) ); ?>">The Longfin Matter</a></li>
				<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
			</ul>
		</div>
		<div>
			<h4>Contact</h4>
			<ul>
				<li><a href="mailto:<?php echo esc_attr( ALTAHAWI_CONTACT_EMAIL ); ?>"><?php echo esc_html( ALTAHAWI_CONTACT_EMAIL ); ?></a></li>
				<li><a href="<?php echo esc_url( altahawi_whatsapp_url() ); ?>" target="_blank" rel="noopener">WhatsApp <?php echo esc_html( ALTAHAWI_WHATSAPP_DISPLAY ); ?></a></li>
				<li><a href="https://www.directlylisted.com" target="_blank" rel="noopener">directlylisted.com</a></li>
			</ul>
		</div>
	</div>

	<div class="footer-disclaimer">
		<strong>Important message:</strong> Andy Altahawi is an international non-U.S. attorney and capital markets consultant. Neither he nor Adamson Brothers Corp. is a registered broker-dealer, investment adviser or funding portal. Matters requiring U.S. legal advice or legal opinions are handled by U.S.-admitted counsel. Nothing on this website constitutes legal, investment, or tax advice, an offer to sell securities, or a solicitation of an offer to buy securities. Visitors should consult their own qualified advisors before acting on any information presented here.
	</div>

	<div class="footer-legal">
		&copy; <?php echo esc_html( date( 'Y' ) ); ?> Andy Altahawi &middot; Adamson Brothers Corp. &middot; All rights reserved. &middot;
		<a href="<?php echo esc_url( home_url( '/record/' ) ); ?>">Regulatory History</a> &middot;
		<a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>">Gallery</a> &middot;
		<a href="<?php echo esc_url( home_url( '/sitemap/' ) ); ?>">Sitemap</a>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
