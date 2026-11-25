<?php
/**
 * Title: Contact Enquiry
 * Slug: club100/contact-enquiry
 * Categories: featured
 * Inserter: yes
 */
?>

<!-- wp:group {"align":"full","className":"club100-section club100-bg-blue-light c100-contact-enquiry","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull club100-section club100-bg-blue-light c100-contact-enquiry">

	<div class="club100-container">

		<div class="club100-contact-grid">

			<div class="club100-contact-copy">

				<p class="club100-eyebrow">
					GET IN TOUCH
				</p>

				<h2>
					Let’s Talk About Your Wellness Needs.
				</h2>

				<p class="club100-contact-intro">
					Our team can help you with:
				</p>

				<ul class="club100-contact-topics">
					<li><svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4v16M18 4v16M3 8v8M21 8v8M6 12h12"/></svg><span>Fitness &amp; Memberships</span></li>
					<li><svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 5.8a5 5 0 0 0-7.1 0L12 7.5l-1.7-1.7a5 5 0 0 0-7.1 7.1L12 21l8.8-8.1a5 5 0 0 0 0-7.1z"/></svg><span>Specialised Wellness &amp; Expert Services</span></li>
					<li><svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="7" r="3"/><path d="M3 21v-3a6 6 0 0 1 12 0v3M16 4a3 3 0 0 1 0 6M21 21v-3a6 6 0 0 0-4-5"/></svg><span>Personal &amp; Private Group Training</span></li>
					<li><svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="1"/><path d="M8 7h2m4 0h2M8 11h2m4 0h2M10 21v-5h4v5"/></svg><span>Corporate Wellness</span></li>
					<li><svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M11 18h2"/></svg><span>Member App &amp; Support</span></li>
					<li><svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11a9 9 0 0 1-9 9H3l2-5a9 9 0 1 1 16-4z"/></svg><span>General Enquiries</span></li>
				</ul>

                <div class="c100-contact-email">
                    <svg width="24" height="24" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    <div>
                        <h3>Prefer to Email Us?</h3>
                        <a href="mailto:hello@club100.fit">hello@club100.fit</a>
                    </div>
                </div>

			</div>

			<div class="club100-contact-form-card">

				<p class="club100-form-eyebrow">
					SEND AN ENQUIRY
				</p>

				<h3>
					Send Us an Enquiry
				</h3>

				<p>
					Our team will get back to you.
				</p>

				<div class="club100-contact-form">

					<?php
					/*
					 * Replace 6 with the actual Fluent Forms form ID.
					 */
					if ( shortcode_exists( 'fluentform' ) ) {
						echo do_shortcode( '[fluentform id="6"]' );
					} else {
						echo '<p>The enquiry form is currently unavailable. Please email <a href="mailto:hello@club100.fit">hello@club100.fit</a>.</p>';
					}
					?>

				</div>

			</div>

		</div>

	</div>

</div>
<!-- /wp:group -->
