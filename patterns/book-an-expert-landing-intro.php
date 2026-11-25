<?php
/**
 * Title: Club100 expert services
 * Slug: club100/book-an-expert-landing-intro
 * Categories: featured
 * Inserter: no
 */
?>
<!-- wp:html -->
<section class="club100-section club100-bg-light alignfull"><div class="club100-container club100-center"><h1>Book an Expert</h1><p>Upcoming one-on-one online sessions with fitness and wellness professionals. Booking is not yet available.</p><div class="c100-directory-grid">
<?php foreach ([['yoga','Personal Yoga','Individual yoga and mobility guidance.'],['nutrition','Dietitian Consultation','Personalised guidance on food habits and nutrition.'],['fitness-coach','Personal Fitness Training','Individual fitness coaching aligned with your goals.'],['face-yoga','Face Yoga Session','Guided facial exercises and relaxation routines.']] as $service): ?>
<article class="c100-directory-card" id="<?php echo esc_attr($service[0]); ?>" style="scroll-margin-top:110px"><p class="c100-program-status">Coming soon</p><h2><?php echo esc_html($service[1]); ?></h2><p><?php echo esc_html($service[2]); ?></p></article><?php endforeach; ?>
</div></div></section>
<!-- /wp:html -->
