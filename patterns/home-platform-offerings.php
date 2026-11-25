<?php
/**
 * Title: Club100 Explore Offerings
 * Slug: club100/home-platform-offerings
 * Categories: featured
 * Inserter: yes
 */
?>
<!-- wp:html -->
<section class="c100-home-section c100-explore alignfull" aria-labelledby="c100-explore-heading">
<div class="club100-container">
<div class="club100-center"><p class="club100-eyebrow">EXPLORE CLUB100</p><h2 id="c100-explore-heading">Find What Works for You</h2></div>
<div class="c100-grid c100-four c100-category-grid">
<?php
$categories = [
 ['fitness','Fitness','Strength, Yoga & Cardio from home.','/#club100-programs'],
 ['wellness','Specialised Programs','Focused wellness for your specific needs.','/wellness/'],
 ['women','Women’s Care','Wellness for every stage of life.','/womens-care/'],
 ['expert','Book an Expert','Explore upcoming one-on-one services.','/book-an-expert/'],
];
foreach ($categories as $card):
?>
<a class="c100-card c100-card-link c100-category-card" href="<?php echo esc_url(home_url($card[3])); ?>">
<img class="c100-category-photo" src="<?php echo esc_url(get_theme_file_uri('assets/images/categories/' . $card[0] . '.webp')); ?>" alt="" width="640" height="420" loading="lazy" decoding="async">
<div class="c100-category-copy"><h3><?php echo esc_html($card[1]); ?></h3><p><?php echo esc_html($card[2]); ?></p><strong>Explore <span aria-hidden="true">&rarr;</span></strong></div>
</a>
<?php endforeach; ?>
</div></div></section>
<section class="c100-home-section c100-tint c100-benefits alignfull"><div class="club100-container"><div class="club100-center"><p class="club100-eyebrow">WHY CLUB100</p><h2>Fitness That Fits Your Life</h2></div><div class="c100-grid c100-four"><?php $benefit_icons = ['<path d="m3 10 9-7 9 7v10H3z"/><path d="M9 20v-7h6v7"/>','<rect x="3" y="6" width="18" height="14" rx="3"/><path d="M3 9V6l14-3v3m4 7h-5a2 2 0 0 0 0 4h5"/>','<circle cx="12" cy="7" r="3"/><path d="M5 20v-2a7 7 0 0 1 14 0v2M3 10l2 2 3-3"/>','<path d="M3 3v18h18M7 15l4-4 4 2 5-7m-5 0h5v5"/>']; foreach ([['Train at Home','No gym commute. Access guided sessions from your own space.'],['Affordable Memberships','Three training formats in one fitness membership.'],['Expert Guidance','Choose independent, live group or personalised coaching.'],['Measurable Progress','Assess, train, track and improve with Club100.']] as $index => $card): ?><div class="c100-card"><span class="c100-benefit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><?php echo $benefit_icons[$index]; ?></svg></span><h3><?php echo esc_html($card[0]); ?></h3><p><?php echo esc_html($card[1]); ?></p></div><?php endforeach; ?></div></div></section>
<!-- /wp:html -->
