<?php
/**
 * Title: Club100 Women's Care
 * Slug: club100/for-women-landing-intro
 * Categories: featured
 * Inserter: no
 */
$fitness = [
 ['general-fitness','Everyday Fitness','Build strength, mobility and endurance for everyday life.'],
 ['weight-management','Weight Management','Build sustainable fitness and healthy activity habits.'],
 ['active-50','Active 50+','Stay strong, mobile and active.'],
];
?>
<!-- wp:html -->
<section class="c100-women c100-women-hero alignfull" aria-labelledby="c100-women-title">
 <picture class="c100-women-hero-picture">
 <source media="(max-width: 760px)" srcset="<?php echo esc_url(get_theme_file_uri('assets/images/womens-care/hero-mobile.webp')); ?>">
 <img class="c100-women-hero-image" src="<?php echo esc_url(get_theme_file_uri('assets/images/womens-care/hero.webp')); ?>" alt="" width="1920" height="640" fetchpriority="high" decoding="async">
 </picture>
 <div class="c100-women-hero-copy"><p class="club100-eyebrow">CLUB100 WOMEN’S CARE</p><h1 id="c100-women-title">Your Wellness.<br>Every Stage of Your Life.</h1><p>From everyday fitness and self-care to specialised wellness and motherhood, discover guided programs from the comfort of your home.</p><a class="c100-directory-button" href="#c100-women-programs">Explore Programs</a></div>
</section>
<section class="c100-women c100-women-section alignfull" id="c100-women-programs" aria-labelledby="c100-women-fitness-title">
 <div class="c100-women-container"><header class="c100-women-heading"><p class="club100-eyebrow">FITNESS FOR EVERYDAY LIFE</p><h2 id="c100-women-fitness-title">Everyday Fitness &amp; Wellness</h2><p>Build a fitness routine that fits your life.</p></header>
 <div class="c100-directory-grid c100-visual-directory c100-women-grid">
 <?php foreach ($fitness as $program): ?>
 <a class="c100-directory-card c100-visual-card" href="<?php echo esc_url(add_query_arg('program',$program[0],home_url('/ways-to-train/'))); ?>"><img class="c100-directory-image" src="<?php echo esc_url(get_theme_file_uri('assets/images/womens-care/'.$program[0].'.webp')); ?>" alt="" width="640" height="420" loading="lazy" decoding="async"><div class="c100-directory-content"><h3><?php echo esc_html($program[1]); ?></h3><p class="c100-directory-description"><?php echo esc_html($program[2]); ?></p><span class="c100-directory-cta">Explore program &rarr;</span></div></a>
 <?php endforeach; ?>
 </div><p class="c100-women-price">Fitness memberships starting from <strong>₹499/month*</strong></p><p class="c100-women-small">*Self membership, ₹5,988 paid annually.</p></div>
</section>
<!-- /wp:html -->
<!-- wp:group {"align":"full","className":"c100-women c100-women-section c100-women-specialised","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull c100-women c100-women-section c100-women-specialised">
<!-- wp:group {"className":"c100-women-container","layout":{"type":"default"}} -->
<div class="wp-block-group c100-women-container">
<!-- wp:html -->
<header class="c100-women-heading"><p class="club100-eyebrow">SPECIALISED WOMEN’S WELLNESS</p><h2>Specialised Care for Your Wellness Needs</h2><p>Explore focused programs for different stages of life.</p></header>
<!-- /wp:html -->
<!-- wp:club100/program-directory {"women":true,"heading":"h3"} /-->
<!-- wp:paragraph {"className":"c100-women-small"} --><p class="c100-women-small">Condition-specific and maternity programs require appropriate professional oversight and screening.</p><!-- /wp:paragraph -->
</div><!-- /wp:group -->
</div><!-- /wp:group -->
<!-- wp:html -->
<section class="c100-women c100-women-section alignfull" aria-labelledby="c100-women-expert-title"><div class="c100-women-container c100-women-expert"><img src="<?php echo esc_url(get_theme_file_uri('assets/images/banners/expert-services-banner.webp')); ?>" alt="" loading="lazy" decoding="async"><div><p class="club100-eyebrow">PERSONALISED GUIDANCE</p><h2 id="c100-women-expert-title">Sometimes, You Need a More Personal Approach.</h2><p>Explore upcoming one-on-one yoga, nutrition and fitness coaching services.</p><a class="c100-directory-button" href="<?php echo esc_url(home_url('/book-an-expert/')); ?>">Explore Expert Services</a></div></div></section>
<!-- /wp:html -->
