<?php
/**
 * Title: Club100 Home Training and Pricing
 * Slug: club100/home-platform-training
 * Categories: featured
 * Inserter: yes
 */
$choices = [
 ['Self-Guided Training','Follow structured guided workouts at home.','₹499','₹5,988 paid annually.','<rect x="3" y="4" width="18" height="14" rx="2"/><path d="m10 8 5 3-5 3zM8 21h8"/>'],
 ['Live Group Training','Join live online sessions with a trainer and fellow members.','₹899','₹10,788 paid annually.','<circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M16 5a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 4v2"/>'],
 ['Personalised Guidance','Choose more individual attention with our trainer-led options.','','Based on your training needs.','<circle cx="12" cy="7" r="3"/><path d="M5 21v-3a7 7 0 0 1 14 0v3M19 5l1 2 2 1-2 1-1 2-1-2-2-1 2-1z"/>'],
];
?>
<!-- wp:html -->
<section class="c100-home-section c100-tint alignfull" id="home-training"><div class="club100-container"><div class="club100-center"><p class="club100-eyebrow">TRAIN YOUR WAY</p><h2>Your Home. Your Fitness. Your Way.</h2><p class="club100-section-intro">Choose the level of guidance that fits your lifestyle.</p></div><div class="c100-grid c100-three">
<?php foreach ($choices as $choice): ?>
<div class="c100-card c100-training-card"><span class="c100-training-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><?php echo $choice[4]; ?></svg></span><h3><?php echo esc_html($choice[0]); ?></h3><p class="c100-training-description"><?php echo esc_html($choice[1]); ?></p>
<div class="c100-training-pricing"><?php if ($choice[2]): ?><p class="c100-training-price-label">Starting from</p><p class="c100-plan-price"><?php echo esc_html($choice[2]); ?><span>/month*</span></p><?php else: ?><p class="c100-training-price-label">Personalised support</p><p class="c100-plan-price c100-flexible-price">Flexible Plans</p><?php endif; ?><p class="c100-fine"><?php echo esc_html($choice[3]); ?></p></div></div>
<?php endforeach; ?></div><p class="c100-fine club100-center">*Monthly equivalent when paid for 12 months. Memberships are also available for 1, 3 and 6 months.</p><div class="c100-value club100-center"><h3>Three Training Formats. One Affordable Membership.</h3><p>Strength training, yoga &amp; mobility and musical cardio — without needing separate memberships.</p><a class="c100-button" href="<?php echo esc_url(home_url('/#club100-programs')); ?>">Find Your Fitness Program</a></div></div></section>
<!-- /wp:html -->
