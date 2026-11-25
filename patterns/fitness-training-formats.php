<?php
/**
 * Title: Club100 Fitness Training Formats
 * Slug: club100/fitness-training-formats
 * Categories: featured
 * Inserter: no
 */
$formats = array(
 array('power','POWER','Strength Training','Build strength, muscular endurance and functional fitness.','Woman performing a dumbbell squat at home'),
 array('flow','FLOW','Yoga & Mobility','Improve flexibility, balance and movement quality.','Man practising Warrior II yoga at home'),
 array('pulse','PULSE','Musical Cardio','Build stamina, cardiovascular fitness and endurance.','Woman enjoying a musical cardio workout at home'),
);
?>
<!-- wp:html -->
<section class="alignfull c100-fit-formats" id="fitness-training-formats"><div class="club100-container"><div class="club100-center"><p class="club100-eyebrow">OUR TRAINING FORMATS</p><h2>Three Training Formats. One Complete Membership.</h2><p class="c100-fit-intro">A balanced mix of strength, mobility and cardio to keep your workouts varied and engaging.</p></div><div class="c100-fit-grid">
<?php foreach ($formats as $format) : ?>
<article class="c100-fit-format c100-fit-<?php echo esc_attr($format[0]); ?>"><img loading="lazy" decoding="async" width="800" height="600" src="<?php echo esc_url(get_template_directory_uri().'/assets/images/fitness/'.$format[0].'.webp'); ?>" alt="<?php echo esc_attr($format[4]); ?>"><div class="c100-fit-format-copy"><p class="c100-fit-format-label"><?php echo esc_html($format[1]); ?></p><h3><?php echo esc_html($format[2]); ?></h3><p><?php echo esc_html($format[3]); ?></p></div></article>
<?php endforeach; ?>
</div><p class="c100-fit-tagline">Different formats. One goal — better all-round fitness.</p></div></section>
<!-- /wp:html -->
