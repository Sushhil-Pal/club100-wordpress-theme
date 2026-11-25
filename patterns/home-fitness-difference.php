<?php
/**
 * Title: Club100 Fitness Difference
 * Slug: club100/home-fitness-difference
 * Categories: featured
 * Inserter: yes
 */
?>
<!-- wp:html -->
<section id="free-fitness-assessment" class="c100-home-section c100-fitness-difference club100-free-fitness-assessment alignfull">
 <div class="club100-container">
  <div class="club100-center">
   <p class="club100-eyebrow">THE CLUB100 DIFFERENCE</p>
   <h2>Don't Just Work Out. Know How You're Improving.</h2>
   <p class="club100-section-intro">A structured fitness journey with measurable progress.</p>
  </div>
  <ol class="c100-difference-steps" aria-label="Your fitness journey">
   <?php foreach (array(
    array('Assess','Know your fitness level.','<path d="M9 5h6m-6 0a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2H9zM8 5H6a2 2 0 0 0-2 2v13h16V7a2 2 0 0 0-2-2h-2M8 13l3 3 5-6"/>'),
    array('Train','Follow structured workouts.','<path d="M3 8v8m4-11v14m10-14v14m4-11v8M7 12h10M1 12h2m18 0h2"/>'),
    array('Track','Monitor your progress.','<path d="M4 3v17h17M8 16v-4m5 4V8m5 8V5"/>'),
    array('Improve','Measure your improvement.','<path d="m3 18 7-7 4 4 7-9m-6 0h6v6"/>')
   ) as $step) : ?>
    <li><span class="c100-difference-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php echo $step[2]; // Static theme SVG. ?></svg></span><h3><?php echo esc_html($step[0]); ?></h3><p><?php echo esc_html($step[1]); ?></p></li>
   <?php endforeach; ?>
  </ol>
  <div class="c100-difference-report">
   <figure><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/club100-fitness-report.jpg'); ?>" alt="Sample Club100 Fitness Assessment Report" width="1122" height="1402" loading="lazy" decoding="async"><figcaption>Sample Club100 Fitness Assessment Report</figcaption></figure>
   <div class="c100-difference-copy">
    <p class="club100-eyebrow">YOUR FITNESS SCORE</p>
    <h3>Discover Where You Stand Today.</h3>
    <p>Understand your strength, endurance, mobility, balance and other fitness indicators. Reassess over time to see how you're improving.</p>
    <ul><li>Overall Club100 Fitness Score</li><li>Category-wise scores and improvement areas</li><li>Progress comparison during reassessment</li></ul>
    <a class="c100-button" href="https://app.club100.fit/register?next=%2Ffree-assessment">Take Your Free Fitness Assessment</a>
    <p class="c100-difference-note">Free baseline assessment · No membership or payment required · Create your Club100 account to begin.</p>
    <a class="c100-difference-sample" href="<?php echo esc_url(home_url('/wp-content/uploads/2026/09/club100-sample-fitness-report.pdf')); ?>" target="_blank" rel="noopener">View Sample Fitness Report <span aria-hidden="true">↗</span></a>
   </div>
  </div>
 </div>
</section>
<!-- /wp:html -->
