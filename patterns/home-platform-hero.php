<?php
/**
 * Title: Club100 Platform Hero
 * Slug: club100/home-platform-hero
 * Categories: featured
 * Inserter: yes
 */
?>
<!-- wp:html -->
<section class="c100-platform-hero alignfull" aria-label="Featured Club100 offerings" aria-roledescription="carousel" data-c100-carousel>
<div class="c100-hero-shell">
<div class="c100-slides" id="c100-hero-slides">
<?php
$slides = [
 ['Fitness & Wellness','Strength, Yoga & Cardio. Right From Your Home.','Structured fitness programs, expert guidance and measurable progress.','Fitness memberships from','₹499/month*','Explore Fitness','/#club100-programs','Explore Programs','/wellness/','brand','Adults exercising with dumbbells and a yoga mat at home'],
 ['Women’s Care','Your Wellness. Every Stage of Life.','Explore fitness and upcoming wellness programs for women.','','','Explore Women’s Care','/womens-care/','','','women','Women of different ages enjoying gentle movement together'],
 ['Specialised Programs','Feel Better. Live Better.','Discover upcoming face yoga, nutrition and metabolic wellness programs.','','','Explore Programs','/wellness/','','','wellness','Woman practising facial massage beside nutritious food'],
 ['Book an Expert','Personal Guidance. Focused on You.','Explore upcoming one-on-one yoga, fitness and nutrition sessions.','','','Explore Expert Services','/book-an-expert/','','','expert','Woman speaking with a fitness coach on a laptop at home'],
 ['Corporate Wellness','You Fund. Your Employees Choose.','Empower your employees with flexible fitness and wellness benefits through the Club100 Employee Wallet.','','','Explore Corporate Wellness','/corporate/','','','corporate','Working professionals in a bright office'],
];
foreach ($slides as $i => $s) :
$image_base = $s[9] === 'corporate' ? 'corporate-wellness/hero' : 'hero/' . $s[9];
?>
<article class="c100-slide c100-slide-<?php echo (int)$i; ?> c100-slide-kind-<?php echo esc_attr($s[9]); ?>" data-c100-slide role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr(($i+1).' of '.count($slides)); ?>">
<div class="c100-slide-copy"><p class="club100-eyebrow"><?php echo esc_html($s[0]); ?></p>
<?php if ($i===0): ?><h1><?php echo esc_html($s[1]); ?></h1><?php else: ?><h2><?php echo esc_html($s[1]); ?></h2><?php endif; ?>
<p class="c100-lead"><?php echo esc_html($s[2]); ?></p>
<?php if ($s[3]): ?><div class="c100-price"><span><?php echo esc_html($s[3]); ?></span><strong><?php echo esc_html($s[4]); ?></strong></div><p class="c100-fine"><?php echo '*Self: ₹5,988 paid annually.'; ?></p><?php endif; ?>
<div class="c100-actions"><a class="c100-button" href="<?php echo esc_url(home_url($s[6])); ?>"><?php echo esc_html($s[5]); ?></a><?php if ($s[7]): ?><a class="c100-button c100-secondary" href="<?php echo esc_url(home_url($s[8])); ?>"><?php echo esc_html($s[7]); ?></a><?php endif; ?></div></div>
<div class="c100-slide-art"><picture><source media="(max-width: 700px)" srcset="<?php echo esc_url(get_template_directory_uri().'/assets/images/'.$image_base.'-mobile.webp'); ?>"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/'.$image_base.'.webp'); ?>" alt="<?php echo esc_attr($s[10]); ?>" width="<?php echo $s[9] === 'corporate' ? 1648 : 1440; ?>" height="<?php echo $s[9] === 'corporate' ? 927 : 810; ?>" <?php echo $i === 0 ? 'fetchpriority="high" loading="eager"' : 'loading="lazy"'; ?> decoding="async"></picture></div>
</article><?php endforeach; ?>
</div>
<div class="c100-carousel-controls" hidden><button type="button" data-c100-prev aria-label="Previous slide">&#10094;</button><button type="button" data-c100-next aria-label="Next slide">&#10095;</button><div class="c100-slide-tabs" aria-label="Choose featured offering"><?php foreach ($slides as $i=>$s): ?><button type="button" data-c100-index="<?php echo (int)$i; ?>" aria-controls="c100-hero-slides" aria-label="<?php echo esc_attr($s[0]); ?>"><span aria-hidden="true"></span></button><?php endforeach; ?></div><button type="button" data-c100-toggle aria-label="Pause automatic rotation">Pause</button><span class="c100-sr" data-c100-status aria-live="polite"></span></div>
</div></section>
<!-- /wp:html -->
