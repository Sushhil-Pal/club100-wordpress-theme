<?php
/**
 * Title: Club100 Home Fitness Showcase
 * Slug: club100/home-fitness-showcase
 * Categories: featured
 * Inserter: yes
 */
$programs = [
 ['general-fitness','Everyday Fitness','Build strength, mobility and endurance for everyday life.'],
 ['weight-management','Weight Management','Combine strength, cardio and healthy activity habits.'],
 ['active-50','Active 50+','Stay strong, mobile, balanced and active.'],
 ['sports-fitness','Sports Fitness','Build agility, strength and stamina for the sports you enjoy.'],
 ['performance-training','Performance Training','Challenge yourself with higher-intensity strength and conditioning.'],
];
?>
<!-- wp:html -->
<section id="club100-programs" class="c100-home-section c100-fitness-showcase alignfull" aria-labelledby="c100-fitness-title">
<div class="club100-container">
<div class="club100-center"><p class="club100-eyebrow">CHOOSE YOUR PROGRAM</p><h2 id="c100-fitness-title">What Do You Want to Achieve?</h2><p class="club100-section-intro">Choose your fitness goal. Train from home at a level that works for you.</p></div>
<div class="c100-grid c100-fitness-grid">
<?php foreach ($programs as $program): ?>
<a class="c100-card c100-card-link c100-fitness-tile" href="<?php echo esc_url(add_query_arg('program',$program[0],home_url('/ways-to-train/'))); ?>">
<img src="<?php echo esc_url(get_theme_file_uri('assets/images/programs/'.$program[0].'.webp')); ?>" alt="" width="640" height="420" loading="lazy" decoding="async">
<div class="c100-fitness-copy"><h3><?php echo esc_html($program[1]); ?></h3><p><?php echo esc_html($program[2]); ?></p><strong>Choose program <span aria-hidden="true">&rarr;</span></strong></div></a>
<?php endforeach; ?>
</div><p class="club100-center c100-fitness-note"><strong>Not sure where to start?</strong> Your Club100 fitness assessment can help you decide.</p>
</div></section>
<!-- /wp:html -->
