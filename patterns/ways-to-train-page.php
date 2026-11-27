<?php
/**
 * Title: Ways to Train Page
 * Slug: club100/ways-to-train-page
 * Categories: featured
 * Inserter: yes
 */
?>

<!-- HERO -->
<!-- wp:group {"align":"full","className":"club100-training-options-hero club100-bg-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull club100-training-options-hero club100-bg-light">

	<!-- wp:group {"className":"club100-container club100-center","layout":{"type":"default"}} -->
	<div class="wp-block-group club100-container club100-center">

		<!-- wp:paragraph {"className":"club100-eyebrow"} -->
		<p class="club100-eyebrow">
			WAYS TO TRAIN
		</p>
		<!-- /wp:paragraph -->

		<!-- Generic state: shown when no program has been selected -->
		<div class="club100-training-options-generic">

			<!-- wp:heading {"level":1,"className":"club100-training-options-title"} -->
			<h1 class="wp-block-heading club100-training-options-title">
				Choose How You Want to Train
			</h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"club100-training-options-intro"} -->
			<p class="club100-training-options-intro">
				Choose the level of flexibility, trainer guidance and personal support that works best for you.
			</p>
			<!-- /wp:paragraph -->

		</div>


		<!-- Selected program state -->
		<div class="club100-selected-program" hidden>

			<span class="club100-selected-program-label">
				Selected Program
			</span>

			<strong class="club100-selected-program-name"></strong>

			<span class="club100-selected-program-copy">
				Now choose the level of guidance that suits you.
				<a class="c100-change-program" href="<?php echo esc_url(home_url('/#club100-programs')); ?>">Change fitness program &rarr;</a>
			</span>

		</div>

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->


<!-- MAIN PLAN OPTIONS -->
<!-- wp:group {"align":"full","className":"club100-section club100-bg-white c100-membership-selection","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull club100-section club100-bg-white c100-membership-selection">

	<div class="club100-container">

		<div class="club100-center">

			<p class="club100-eyebrow">
				CHOOSE YOUR PLAN
			</p>

			<h2 class="club100-section-title">
				Choose Your Membership
			</h2>

			<p class="club100-section-intro">
				Same structured fitness program. Choose the flexibility, group size and level of coach attention that suit you.
			</p>

		</div>


		<div class="club100-plan-grid club100-plan-grid-five">

			<!-- SELF -->
			<div class="club100-plan-card">

				<p class="club100-plan-label">
					FLEXIBLE
				</p>

				<h3>Self</h3>
				<div class="club100-plan-capacity">Self-guided</div>

				<div class="club100-plan-price">
					<span class="club100-plan-price-prefix" hidden>From</span>
					<div class="club100-plan-price-main">
						<strong>—</strong>
						<span hidden>/month</span>
					</div>
					<small class="club100-plan-price-note">Checking availability…</small>
				</div>

				<p class="club100-plan-summary">
					Train on your schedule with structured pre-recorded Club100 sessions.
				</p>

				<ul class="club100-plan-features">
					<li>Pre-recorded guided workouts</li>
					<li>Train on your own schedule</li>
					<li>Self-assessment</li>
				</ul>

				<a class="club100-plan-cta" data-plan="self" aria-disabled="true" tabindex="-1">
					Choose Self
				</a>

			</div>


			<!-- GROUP -->
			<div class="club100-plan-card">

				<p class="club100-plan-label">
					LIVE &amp; SOCIAL
				</p>

				<h3>Group</h3>

				<div class="club100-plan-capacity">
					Maximum 25 members
				</div>

				<div class="club100-plan-price">
					<span class="club100-plan-price-prefix" hidden>From</span>
					<div class="club100-plan-price-main">
						<strong>—</strong>
						<span hidden>/month</span>
					</div>
					<small class="club100-plan-price-note">Checking availability…</small>
				</div>

				<p class="club100-plan-summary">
					Live coaching with the motivation and energy of a larger Club100 group.
				</p>

				<ul class="club100-plan-features">
					<li>Live trainer-led sessions</li>
					<li>Group motivation and accountability</li>
					<li>Regular fitness journey guidance</li>
				</ul>

				<a class="club100-plan-cta" data-plan="group" aria-disabled="true" tabindex="-1">
					Choose Group
				</a>

			</div>


			<!-- GROUP PLUS -->
			<div class="club100-plan-card">

				<p class="club100-plan-label">
					MORE INTERACTION
				</p>

				<h3>Group Plus</h3>

				<div class="club100-plan-capacity">
					Maximum 15 members
				</div>

				<div class="club100-plan-price">
					<span class="club100-plan-price-prefix" hidden>From</span>
					<div class="club100-plan-price-main">
						<strong>—</strong>
						<span hidden>/month</span>
					</div>
					<small class="club100-plan-price-note">Checking availability…</small>
				</div>

				<p class="club100-plan-summary">
					Smaller live sessions make it easier to interact, ask questions and get coach feedback.
				</p>

				<ul class="club100-plan-features">
					<li>Live trainer-led sessions</li>
					<li>More coach interaction and easier Q&amp;A</li>
					<li>More form and technique feedback</li>
				</ul>

				<a class="club100-plan-cta" data-plan="group-plus" aria-disabled="true" tabindex="-1">
					Choose Group Plus
				</a>

			</div>


			<!-- FOCUS -->
			<div class="club100-plan-card">

				<p class="club100-plan-label">
					HIGH ATTENTION
				</p>

				<h3>Focus</h3>

				<div class="club100-plan-capacity">
					Maximum 10 members
				</div>

				<div class="club100-plan-price">
					<span class="club100-plan-price-prefix" hidden>From</span>
					<div class="club100-plan-price-main">
						<strong>—</strong>
						<span hidden>/month</span>
					</div>
					<small class="club100-plan-price-note">Checking availability…</small>
				</div>

				<p class="club100-plan-summary">
					A focused small-group experience with noticeably greater individual coaching and correction.
				</p>

				<ul class="club100-plan-features">
					<li>Live trainer-led sessions</li>
					<li>Higher individual coach attention</li>
					<li>Frequent technique correction and feedback</li>
				</ul>

				<a class="club100-plan-cta" data-plan="focus" aria-disabled="true" tabindex="-1">
					Choose Focus
				</a>

			</div>


			<!-- COACH -->
			<div class="club100-plan-card">

				<p class="club100-plan-label">
					HIGHEST SUPPORT
				</p>

				<h3>Coach</h3>

				<div class="club100-plan-capacity">
					Maximum 5 members
				</div>

				<div class="club100-plan-price">
					<span class="club100-plan-price-prefix" hidden>From</span>
					<div class="club100-plan-price-main">
						<strong>—</strong>
						<span hidden>/month</span>
					</div>
					<small class="club100-plan-price-note">Checking availability…</small>
				</div>

				<p class="club100-plan-summary">
					Our highest-touch online plan with close supervision, frequent feedback and enhanced progress reviews.
				</p>

				<ul class="club100-plan-features">
					<li>Live trainer-led sessions</li>
					<li>Closest coach supervision</li>
					<li>Enhanced progress reviews</li>
				</ul>

				<a class="club100-plan-cta" data-plan="coach" aria-disabled="true" tabindex="-1">
					Choose Coach
				</a>

			</div>

		</div>

		<div class="c100-membership-common">
            <h3>Included in every membership</h3>
            <ul><li>POWER — Strength Training</li><li>FLOW — Yoga &amp; Mobility</li><li>PULSE — Musical Cardio</li><li>Fitness Assessment</li><li>Progress Tracking</li><li>Club100 App Access</li></ul>
        </div>
        <p class="club100-plan-note">
			<strong>
				Same Club100 program structure. Smaller groups mean more coach attention.
			</strong>
			Choose the training format and support level that fits you best.
		</p>

	</div>

</div>
<!-- /wp:group -->


<?php
$formats = array(
 array('power','POWER','Strength Training','Build strength, muscular endurance and functional fitness.','Woman performing a dumbbell squat at home'),
 array('flow','FLOW','Yoga & Mobility','Improve flexibility, balance and movement quality.','Man practising Warrior II yoga at home'),
 array('pulse','PULSE','Musical Cardio','Build stamina, cardiovascular fitness and endurance.','Woman enjoying a musical cardio workout at home'),
);
?>
<!-- wp:html -->
<section class="alignfull c100-fit-formats c100-ways-detail" id="fitness-training-formats"><div class="club100-container"><div class="club100-center"><p class="club100-eyebrow">OUR TRAINING FORMATS</p><h2>Three Training Formats. One Complete Membership.</h2><p class="c100-fit-intro">A balanced mix of strength, mobility and cardio to keep your workouts varied and engaging.</p></div><div class="c100-fit-grid">
<?php foreach ($formats as $format) : ?>
<article class="c100-fit-format c100-fit-<?php echo esc_attr($format[0]); ?>"><img loading="lazy" decoding="async" width="800" height="600" src="<?php echo esc_url(get_template_directory_uri().'/assets/images/fitness/'.$format[0].'.webp'); ?>" alt="<?php echo esc_attr($format[4]); ?>"><div class="c100-fit-format-copy"><p class="c100-fit-format-label"><?php echo esc_html($format[1]); ?></p><h3><?php echo esc_html($format[2]); ?></h3><p><?php echo esc_html($format[3]); ?></p></div></article>
<?php endforeach; ?>
</div><p class="c100-fit-tagline">Different formats. One goal — better all-round fitness.</p></div></section>
<!-- /wp:html -->


<!-- wp:html -->
<section class="alignfull c100-ways-detail c100-ways-levels" id="fitness-levels"><div class="club100-container"><div class="club100-center"><p class="club100-eyebrow">FITNESS LEVELS</p><h2>Train at Your Fitness Level</h2><p>Start at an intensity that suits you. Progress when you are ready.</p></div><div class="c100-fit-grid">
<?php foreach (array(array('Core','Build your foundation with approachable workouts and consistent practice.',1),array('Strong','Challenge yourself with more demanding workouts.',2),array('Performance','Higher-intensity workouts for experienced members.',3)) as $level) : ?>
<article class="c100-fit-level"><div class="c100-level-bars" aria-hidden="true"><?php for ($i=1;$i<=3;$i++) : ?><span class="<?php echo $i <= $level[2] ? 'is-filled' : ''; ?>"></span><?php endfor; ?></div><h3><?php echo esc_html($level[0]); ?></h3><p><?php echo esc_html($level[1]); ?></p></article>
<?php endforeach; ?>
</div><p class="c100-fit-tagline">Self members choose their level. For trainer-led memberships, your trainer guides level selection and progression.</p></div></section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="alignfull c100-ways-detail c100-ways-private" aria-labelledby="c100-private-title"><div class="club100-container"><div class="club100-center"><p class="club100-eyebrow">MORE PERSONALISED OPTIONS</p><h2 id="c100-private-title">Want to Train Your Own Way?</h2><p>Flexible training options designed around you.</p></div><div class="c100-private-grid"><article class="c100-private-card"><svg class="c100-private-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-3a6 6 0 0 1 12 0v3M16 5a3 3 0 0 1 0 6m1 3a5 5 0 0 1 4 5v1"/></svg><h3>Private Group</h3><p>Train with your friends, family or colleagues, even from different locations.</p><ul><li>Your own private group</li><li>Dedicated trainer-led sessions</li><li>Scheduling arranged with your group</li><li>Group-based pricing</li></ul><a class="c100-private-link" href="/contact/">Enquire About Private Groups</a></article><article class="c100-private-card"><svg class="c100-private-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="7" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></svg><h3>Personal Training</h3><p>One-on-one training with dedicated attention and personalised guidance.</p><ul><li>Dedicated personal trainer</li><li>Personalised workout guidance</li><li>Flexible scheduling</li><li>Individual progress monitoring</li></ul><a class="c100-private-link" href="/contact/">Enquire About Personal Training</a></article></div></div></section>
<!-- /wp:html -->
<!-- wp:html -->
<section class="alignfull c100-ways-detail c100-ways-faq" aria-labelledby="c100-faq-title"><div class="club100-container"><div class="club100-center"><p class="club100-eyebrow">GOOD TO KNOW</p><h2 id="c100-faq-title">Frequently Asked Questions</h2></div><div class="c100-faq-list"><details><summary>Do I need fitness equipment?</summary><p>Equipment requirements depend on the workouts and your fitness level. Many exercises can be performed using your body weight.</p></details><details><summary>Can I join if I am a beginner?</summary><p>Yes. Our Core level provides an approachable starting point.</p></details><details><summary>Do I get Strength, Yoga and Cardio in one membership?</summary><p>Yes. POWER, FLOW and PULSE are part of the structured Club100 fitness program.</p></details><details><summary>What is the difference between the membership plans?</summary><p>The plans primarily differ in training delivery, group size and the level of individual coach attention.</p></details><details><summary>When does my membership start?</summary><p>Self memberships follow the existing activation process. Trainer-led membership validity begins when training commences after onboarding.</p></details><details><summary>How do I track my fitness progress?</summary><p>Use the Club100 app to track workouts, fitness assessments and progress over time.</p></details><details><summary>Can I choose my membership duration?</summary><p>Yes. Membership duration and applicable pricing can be selected on the Join page.</p></details></div></div></section>
<!-- /wp:html -->
<!-- FINAL CTA -->
<!-- wp:group {"align":"full","className":"club100-section club100-bg-white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull club100-section club100-bg-white">

	<div class="club100-container">

		<div class="club100-training-options-final">

			<p class="club100-eyebrow">
				NOT SURE?
			</p>

			<h2>
				Still Not Sure Which Plan Is Right for You?
			</h2>

			<p>
				We’ll help you find a fitness membership that suits your goals, lifestyle and budget.
			</p>

			<a
				href="/contact/"
				class="club100-plan-cta"
			>
				Help Me Choose
			</a>

		</div>

	</div>

</div>
<!-- /wp:group -->


<style>
.c100-membership-selection .club100-plan-cta[aria-disabled="true"],
.c100-membership-selection .club100-plan-cta[aria-disabled="true"]:hover,
.c100-membership-selection .club100-plan-cta[aria-disabled="true"]:focus {
  background: #e5e7eb !important;
  border-color: #e5e7eb !important;
  color: #667085 !important;
  box-shadow: none !important;
  transform: none !important;
  cursor: not-allowed !important;
  text-decoration: none !important;
}
</style>
<script>
(function () {
  function init() {
    const selected = new URLSearchParams(location.search).get('program');
    const cards = Array.from(document.querySelectorAll('.c100-membership-selection .club100-plan-cta[data-plan]'));
    if (!cards.length) return;
    const base = ['localhost','127.0.0.1'].includes(location.hostname) ? 'http://club100.local:8000' : 'https://erp.club100.fit';
    const money = new Intl.NumberFormat('en-IN', {style:'currency', currency:'INR', maximumFractionDigits:2, minimumFractionDigits:0});
    const labels = new Map(cards.map(link => [link, link.textContent.trim()]));
    function disable(link, note) {
      const card = link.closest('.club100-plan-card');
      link.removeAttribute('href'); link.setAttribute('aria-disabled','true'); link.tabIndex = -1;
      link.textContent = note === 'Checking availability…' ? 'Checking availability…' : 'Currently unavailable';
      card.querySelector('.club100-plan-price-main strong').textContent = '—';
      card.querySelector('.club100-plan-price-main span').hidden = true;
      card.querySelector('.club100-plan-price-prefix').hidden = true;
      card.querySelector('.club100-plan-price-note').textContent = note;
    }
    cards.forEach(link => { link.addEventListener('click', e => {if (link.getAttribute('aria-disabled') === 'true') e.preventDefault();}); disable(link,'Checking availability…'); });
    async function load() {
      try {
        const response = await fetch(base + '/api/method/club100_core.api.program_catalogue.website_catalogue', {credentials:'omit',cache:'no-store'});
        if (!response.ok) throw Error('catalogue');
        const {message} = await response.json();
        if (!message || message.version !== 1 || message.channel !== 'website' || message.currency !== 'INR' || !Array.isArray(message.offerings)) throw Error('catalogue');
        const all = message.offerings.filter(o => o.published === true);
        const program = selected && all.find(o => o.program.code === selected);
        if (selected && program) {
          document.querySelector('.club100-training-options-generic').style.display = 'none';
          document.querySelector('.club100-selected-program-name').textContent = program.program.name;
          document.querySelector('.club100-selected-program').hidden = false;
        }
        cards.forEach(link => {
          const card = link.closest('.club100-plan-card');
          const matching = all.filter(o => o.plan.code === link.dataset.plan && (!selected || o.program.code === selected));
          const choices = matching.filter(o => o.checkoutAvailable === true).flatMap(o => o.offers.filter(p => Number.isFinite(p.monthlyEquivalent) && p.monthlyEquivalent > 0 && Number.isFinite(p.amountPayable) && p.amountPayable > 0 && [1,3,6,12].includes(p.durationMonths)));
          if (!choices.length) { disable(link, matching.length ? 'Currently unavailable' : 'Not offered for this program'); return; }
          const best = choices.reduce((a,b) => b.monthlyEquivalent < a.monthlyEquivalent ? b : a);
          card.querySelector('.club100-plan-price-main strong').textContent = money.format(best.monthlyEquivalent);
          card.querySelector('.club100-plan-price-main span').hidden = false;
          card.querySelector('.club100-plan-price-prefix').hidden = false;
          card.querySelector('.club100-plan-price-note').textContent = 'Monthly equivalent, paid for ' + best.durationMonths + (best.durationMonths === 1 ? ' month' : ' months') + (selected ? '' : '; varies by program');
          const url = new URL('/join/',location.origin);
          if (selected) {url.searchParams.set('program',selected); url.searchParams.set('plan',link.dataset.plan);}
          link.href = selected ? url.pathname + url.search : '/#club100-programs';
          link.removeAttribute('aria-disabled'); link.removeAttribute('tabindex');
          link.textContent = labels.get(link);
        });
      } catch (_) { cards.forEach(link => disable(link,'Pricing temporarily unavailable. Please refresh.')); }
    }
    load();
    window.addEventListener('pageshow', e => {if(e.persisted) {cards.forEach(link => disable(link,'Checking availability…')); load();}});
  }
  if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded',init); else init();
})();
</script>
