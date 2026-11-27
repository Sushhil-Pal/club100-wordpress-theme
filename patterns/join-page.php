<?php
/**
 * Title: Join Club100
 * Slug: club100/join-page
 * Categories: featured
 * Inserter: yes
 */
?>

<!-- wp:group {"align":"full","className":"club100-join-page club100-bg-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull club100-join-page club100-bg-light">

	<div class="club100-container">

		<div class="club100-join-layout">

			<!-- LEFT: FORM -->
			<div class="club100-join-main">
                <header class="club100-join-heading">

				<p class="club100-eyebrow">
					JOIN CLUB100
				</p>

				<h1>
					Complete Your Enrollment
				</h1>

				<p class="club100-join-intro">
					Choose your membership and enter your details. Review everything before payment.
				</p>

                </header>

				<form
					id="club100-join-form"
					class="club100-join-form"
					novalidate
				>

					<div class="club100-join-field club100-choice-field">
                        <div class="club100-choice-row"><label for="club100-program-choice">Fitness Program</label><button type="button" class="club100-change-choice" id="club100-program-change" aria-controls="club100-program-choice" hidden>Change</button></div>
                        <strong class="club100-chosen-value" id="club100-program-chosen" hidden></strong>
                        <select id="club100-program-choice" disabled></select>
                    </div>
                    <div class="club100-join-field club100-choice-field">
                        <div class="club100-choice-row"><label for="club100-plan-choice">Membership Plan</label><button type="button" class="club100-change-choice" id="club100-plan-change" aria-controls="club100-plan-choice" hidden>Change</button></div>
                        <strong class="club100-chosen-value" id="club100-plan-chosen" hidden></strong>
                        <select id="club100-plan-choice" disabled></select>
                    </div>
                    <p id="club100-catalogue-status" role="status">Checking membership availability…</p>
                    <!-- MEMBERSHIP DURATION -->
					<fieldset class="club100-duration-section">

						<legend>
							Choose Membership Duration
						</legend>

						<p class="club100-duration-intro">
							Choose from the available membership durations.
						</p>


						<div class="club100-duration-grid">

							<label class="club100-duration-option">

								<input
									type="radio"
									name="membership_duration"
									value="12"
									checked
								/>

								<span class="club100-duration-card-inner">

									<span class="club100-duration-card-top">

										<strong>12 Months</strong>



									</span>

									<span class="club100-duration-rate">
										<strong data-duration-monthly="12">—</strong>
										<span>/month</span>
									</span>

									<span class="club100-duration-payable">
										<strong data-duration-payable="12">—</strong>
										payable today
									</span>

									<span class="club100-duration-saving" data-duration-saving="12">
										Save —
									</span>

								</span>

							</label>


							<label class="club100-duration-option">

								<input
									type="radio"
									name="membership_duration"
									value="6"
								/>

								<span class="club100-duration-card-inner">

									<span class="club100-duration-card-top">

										<strong>6 Months</strong>



									</span>

									<span class="club100-duration-rate">
										<strong data-duration-monthly="6">—</strong>
										<span>/month</span>
									</span>

									<span class="club100-duration-payable">
										<strong data-duration-payable="6">—</strong>
										payable today
									</span>

									<span class="club100-duration-saving" data-duration-saving="6">
										Save —
									</span>

								</span>

							</label>


							<label class="club100-duration-option">

								<input
									type="radio"
									name="membership_duration"
									value="3"
								/>

								<span class="club100-duration-card-inner">

									<span class="club100-duration-card-top">
										<strong>3 Months</strong>
									</span>

									<span class="club100-duration-rate">
										<strong data-duration-monthly="3">—</strong>
										<span>/month</span>
									</span>

									<span class="club100-duration-payable">
										<strong data-duration-payable="3">—</strong>
										payable today
									</span>

									<span class="club100-duration-saving" data-duration-saving="3">
										Save —
									</span>

								</span>

							</label>


							<label class="club100-duration-option">

								<input
									type="radio"
									name="membership_duration"
									value="1"
								/>

								<span class="club100-duration-card-inner">

									<span class="club100-duration-card-top">
										<strong>1 Month</strong>
									</span>

									<span class="club100-duration-rate">
										<strong data-duration-monthly="1">—</strong>
										<span>/month</span>
									</span>

									<span class="club100-duration-payable">
										<strong data-duration-payable="1">—</strong>
										payable today
									</span>

								</span>

							</label>

						</div>

					</fieldset>


					<div class="club100-join-details-heading">

						<h2>Your Details</h2>

						<p>
							We only need a few details to prepare your enrollment.
						</p>

					</div>


					<div class="club100-join-field">
						<label for="club100-name">
							Full Name
						</label>

						<input
							type="text"
							id="club100-name"
							name="full_name"
							autocomplete="name"
							required
						/>

						<span class="club100-field-error"></span>
					</div>


					<div class="club100-join-field">
						<label for="club100-mobile">
							Mobile Number
						</label>

						<input
							type="tel"
							id="club100-mobile"
							name="mobile"
							autocomplete="tel"
							inputmode="numeric"
							required
						/>

						<span class="club100-field-error"></span>
					</div>


					<div class="club100-join-field">
						<label for="club100-email">
							Email
						</label>

						<input
							type="email"
							id="club100-email"
							name="email"
							autocomplete="email"
							required
						/>

						<span class="club100-field-error"></span>
					</div>


					<input
						type="hidden"
						id="club100-program"
						name="program"
					/>

					<input
						type="hidden"
						id="club100-plan"
						name="plan"
					/>

					<input
						type="hidden"
						id="club100-duration-months"
						name="duration_months"
					/>

					<input
						type="hidden"
						id="club100-monthly-equivalent"
						name="monthly_equivalent"
					/>

					<input
						type="hidden"
						id="club100-amount-payable"
						name="amount_payable"
					/>

					<input
						type="hidden"
						id="club100-enrollment-id"
						name="enrollment_id"
					/>


                    <div class="club100-join-action">
                        <p id="club100-review-hint" class="club100-review-hint" role="status" aria-live="polite" aria-atomic="true">Checking membership availability…</p>
                        <div class="club100-mobile-total" aria-live="polite">
                            <span>Payable today</span>
                            <strong id="club100-mobile-payable">—</strong>
                            <small id="club100-mobile-duration"></small>
                        </div>
                        <button type="submit" disabled aria-describedby="club100-review-hint" class="club100-join-submit">Review &amp; Continue</button>
                    </div>

					<p class="club100-join-payment-note">
						No payment will be taken until you review your enrollment.
					</p>

				</form>

			</div>


			<!-- RIGHT: SELECTION -->
			<aside class="club100-join-summary">

				<p class="club100-join-summary-label">
					YOUR SELECTION
				</p>

				<div class="club100-join-summary-row">

					<span>Program</span>

					<strong id="club100-summary-program">
						—
					</strong>

				</div>


				<div class="club100-join-summary-row">

					<span>Plan</span>

					<strong id="club100-summary-plan">
						—
					</strong>

				</div>


				<div class="club100-join-summary-row">

					<span>Membership</span>

					<strong id="club100-summary-duration">
						—
					</strong>

				</div>


				<div class="club100-join-summary-row">

					<span>Effective Monthly Rate</span>

					<strong id="club100-summary-monthly">
						—
					</strong>

				</div>


				<div class="club100-join-price">

					<span>Payable Today</span>

					<strong id="club100-summary-payable">
						—
					</strong>

				</div>


				<p class="club100-join-summary-note">
					The full membership amount shown above is what will be charged when you proceed to payment.
				</p>

			</aside>

		</div>


		<!-- REVIEW -->
		<div
			id="club100-join-review"
			class="club100-join-review"
			hidden
		>

			<p class="club100-eyebrow">
				REVIEW YOUR ENROLLMENT
			</p>

			<h2>
				You're Ready to Join Club100
			</h2>


			<div class="club100-join-review-grid">

				<div>
					<span>Name</span>
					<strong id="club100-review-name"></strong>
				</div>

				<div>
					<span>Mobile</span>
					<strong id="club100-review-mobile"></strong>
				</div>

				<div>
					<span>Email</span>
					<strong id="club100-review-email"></strong>
				</div>

				<div>
					<span>Program</span>
					<strong id="club100-review-program"></strong>
				</div>

				<div>
					<span>Plan</span>
					<strong id="club100-review-plan"></strong>
				</div>

				<div>
					<span>Membership</span>
					<strong id="club100-review-duration"></strong>
				</div>

				<div>
					<span>Effective Monthly Rate</span>
					<strong id="club100-review-monthly"></strong>
				</div>

				<div class="club100-join-review-payable">
					<span>Payable Today</span>
					<strong id="club100-review-payable"></strong>
				</div>

			</div>


			<div class="club100-join-review-actions">

				<button
					type="button"
					id="club100-edit-details"
					class="club100-join-secondary"
				>
					Edit Details
				</button>


				<button
					type="button"
					id="club100-continue-payment"
					class="club100-join-submit"
				>
					Continue to Payment
				</button>

			</div>

			<p
				id="club100-payment-status"
				class="club100-payment-status"
				hidden
				aria-live="polite"
			></p>

			<div
				id="club100-post-payment-actions"
				class="club100-post-payment-actions"
				hidden
			>
				<p>
					Your membership is active. Create your Club100 account to complete onboarding and access your program.
				</p>

				<a
					id="club100-create-account"
					class="club100-join-submit club100-create-account-cta"
					href="#"
				>
					Create Your Club100 Account →
				</a>
			</div>

		</div>

	</div>

    <nav class="club100-compact-join-footer" aria-label="Checkout support">
        <a href="/contact/">Contact us</a><a href="/privacy-policy/">Privacy Policy</a><a href="/disclaimer/">Disclaimer</a>
    </nav>
</div>
<!-- /wp:group -->


<style>
/* Scoped to online enrollment; Society enrollment is unaffected. */
.club100-join-page:not(.club100-society-join-page) > .club100-container {
    width: 100%; max-width: 1200px !important; box-sizing: border-box;
}
.club100-join-page:not(.club100-society-join-page) .club100-join-layout:not([hidden]) {
    grid-template-columns: minmax(0, 1.65fr) minmax(300px, 1fr);
    column-gap: 32px; row-gap: 24px;
}
.club100-join-page:not(.club100-society-join-page) .club100-join-main {display: contents;}
.club100-join-heading {grid-column: 1 / -1; min-width: 0;}
.club100-join-heading .club100-join-intro {margin-bottom: 0;}
.club100-join-layout > .club100-join-summary {grid-column: 2; grid-row: 2; min-width: 0;}
#club100-join-form {grid-column: 1; grid-row: 2; min-width: 0;}
#club100-join-form select {
    width: 100%; min-width: 0; min-height: 50px; box-sizing: border-box;
    padding: 11px 14px; border: 1px solid var(--club100-border);
    border-radius: var(--club100-radius-sm); background: #fff; color: var(--club100-navy); font: inherit;
}
#club100-join-form select:focus {outline: 2px solid var(--club100-blue); outline-offset: 2px;}
#club100-catalogue-status {margin: 0; font-size: 14px; color: var(--club100-text-muted);}
#club100-catalogue-status:empty {display: none;}
#club100-join-form button:disabled {opacity:.5; cursor:not-allowed; pointer-events:none;}
.club100-join-layout > .club100-join-summary strong {min-width: 0; overflow-wrap: anywhere;}
@media (max-width: 900px) {
    .club100-join-page:not(.club100-society-join-page) .club100-join-layout:not([hidden]) {grid-template-columns: minmax(0, 1fr); gap: 24px;}
    .club100-join-heading {grid-column: 1; grid-row: 1;}
    #club100-join-form {grid-column: 1; grid-row: 2;}
    .club100-join-layout > .club100-join-summary {grid-column: 1; grid-row: 3; order: 0; position: static;}
}
/* Compact online checkout; do not affect Society or global navigation. */
#club100-join-form [hidden] {display:none !important;}
#club100-join-form .club100-choice-row {display:flex; justify-content:space-between; align-items:center; gap:12px;}
#club100-join-form .club100-change-choice {background:none; border:0; color:var(--club100-blue); font:inherit; font-size:14px; font-weight:700; padding:4px 0; cursor:pointer; min-height:32px;}
#club100-join-form .club100-chosen-value {color:var(--club100-navy); font-size:17px; overflow-wrap:anywhere;}
#club100-join-form .club100-join-action > button {width:100%;}
.club100-mobile-total {display:none;}
#club100-join-form .club100-review-hint {margin:0 0 8px; color:#B45309; font-weight:600; font-size:13px; line-height:1.35;}
#club100-join-form .club100-review-hint:empty {display:none;}
.club100-compact-join-footer {display:none;}
@media (max-width:900px) {
    .club100-join-page:not(.club100-society-join-page) {padding:24px 0 calc(170px + env(safe-area-inset-bottom, 0px));}
    .club100-join-page:not(.club100-society-join-page) .club100-join-layout:not([hidden]) {gap:14px;}
    .club100-join-heading h1 {font-size:clamp(25px, 6vw, 34px); margin-bottom:8px;}
    .club100-join-heading .club100-eyebrow {margin-bottom:6px;}
    .club100-join-heading .club100-join-intro {font-size:14px; line-height:1.45;}
    #club100-join-form {padding:16px; gap:12px;}
    #club100-join-form .club100-join-field {gap:3px;}
    #club100-join-form .club100-join-field input, #club100-join-form select {min-height:44px; padding:8px 12px; font-size:16px; box-sizing:border-box; scroll-margin-bottom:180px;}
    #club100-join-form .club100-field-error:empty {display:none;}
    #club100-join-form .club100-choice-field {padding-bottom:8px; border-bottom:1px solid var(--club100-border);}
    #club100-join-form .club100-duration-section {padding-bottom:14px; margin-bottom:0;}
    #club100-join-form .club100-duration-section legend, #club100-join-form .club100-join-details-heading h2 {font-size:17px;}
    #club100-join-form .club100-duration-intro, #club100-join-form .club100-join-details-heading p {display:none;}
    #club100-join-form .club100-duration-grid {grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px; margin-top:8px;}
    #club100-join-form .club100-duration-card-inner {min-height:0; height:100%; box-sizing:border-box; padding:10px; gap:2px;}
    #club100-join-form .club100-duration-card-top > strong {font-size:13px;}
    #club100-join-form .club100-duration-rate {margin:2px 0;}
    #club100-join-form .club100-duration-rate strong {font-size:22px;}
    #club100-join-form .club100-duration-payable, #club100-join-form .club100-duration-saving {font-size:11px; line-height:1.3; margin:2px 0 0;}
    .club100-join-layout > .club100-join-summary {display:none;}
    #club100-join-form .club100-join-action {position:fixed; left:0; right:0; bottom:0; z-index:100; background:#fff; border-top:1px solid var(--club100-border); box-shadow:0 -4px 18px rgba(15,42,68,.10); display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:8px 10px; padding:10px 14px calc(10px + env(safe-area-inset-bottom, 0px)); box-sizing:border-box;}
    #club100-join-form .club100-join-action > button {width:auto; flex:0 1 auto; min-height:46px; padding:10px 14px; font-size:14px; white-space:normal;}
    #club100-join-form .club100-review-hint {flex:0 0 100%; margin:0; font-size:12px;}
    .club100-mobile-total {display:flex; flex:1; min-width:0; flex-direction:column; gap:2px; color:var(--club100-navy);}
    .club100-mobile-total > span, .club100-mobile-total > small {font-size:11px; line-height:1.25;}
    .club100-mobile-total > strong {font-size:23px; line-height:1.15; overflow-wrap:anywhere;}
    #club100-join-form .club100-join-payment-note {margin:0; font-size:12px;}
    .club100-compact-join-footer {display:flex; flex-wrap:wrap; gap:8px 16px; justify-content:center; padding:16px 0 0; font-size:12px;}
    body:has(.club100-join-page:not(.club100-society-join-page)) .club100-footer {display:none;}
    /* Avoid leaving a checkout bar over the existing review/payment screen. */
    .club100-join-layout[hidden] {display:none !important;}
}
</style>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
document.addEventListener('DOMContentLoaded', async function () {

	const durations = {
		12: '12 Month Membership',
		6: '6 Month Membership',
		3: '3 Month Membership',
		1: '1 Month Membership'
	};


	const params =
		new URLSearchParams(
			window.location.search
		);

	let programKey = params.get('program');
	let planKey = params.get('plan');
	let selectedProgram = '';
	let selectedPlan = {name:'', pricing:{}, totals:{}};
	let offerings = [];
	/*
	 * ERP endpoint.
	 *
	 * Local WordPress runs on localhost:8080 and local ERP
	 * runs on club100.local:8000.
	 *
	 * Production will use the Club100 ERP domain.
	 */
	const erpBaseUrl =
		(
			window.location.hostname === 'localhost' ||
			window.location.hostname === '127.0.0.1'
		)
			? 'http://club100.local:8000'
			: 'https://erp.club100.fit';

	const enrollmentEndpoint =
		erpBaseUrl +
		'/api/method/club100_core.api.enrollment.create_pending_enrollment';

	const paymentOrderEndpoint =
		erpBaseUrl +
		'/api/method/club100_core.api.enrollment.create_payment_order';

	const verifyPaymentEndpoint =
		erpBaseUrl +
		'/api/method/club100_core.api.enrollment.verify_payment';


	const appRegisterUrl =
		(
			window.location.hostname === 'localhost' ||
			window.location.hostname === '127.0.0.1'
		)
			? 'http://club100.local:5173/register'
			: 'https://app.club100.fit/register';


	const createAccountLink =
		document.getElementById(
			'club100-create-account'
		);

	if (createAccountLink) {
		createAccountLink.href =
			appRegisterUrl;
	}


	const formatRupees =
		function (amount) {

			return (
				'₹' +
				amount.toLocaleString('en-IN', {maximumFractionDigits:2})
			);

		};


	const getSelectedDuration =
		function () {

			const selected =
				document.querySelector(
					'input[name="membership_duration"]:checked'
				);

			return selected
				? Number(selected.value)
				: 12;

		};


	const getPricing =
		function () {

			const durationMonths =
				getSelectedDuration();

			const monthlyEquivalent =
				selectedPlan.pricing[durationMonths];

			const amountPayable =
				selectedPlan.totals[durationMonths];

			return {
				durationMonths: durationMonths,
				monthlyEquivalent: monthlyEquivalent,
				amountPayable: amountPayable
			};

		};


	const programChoice = document.getElementById('club100-program-choice');
    const planChoice = document.getElementById('club100-plan-choice');
    const status = document.getElementById('club100-catalogue-status');
    const submit = document.querySelector('#club100-join-form button[type="submit"]');
    document.getElementById('club100-join-form').addEventListener('submit', e => {if (submit.disabled) e.preventDefault();});
    const radios = Array.from(document.querySelectorAll('input[name="membership_duration"]'));
    const details = ['name','mobile','email'].map(id => document.getElementById('club100-'+id));
    let catalogueState = 'loading';
    const reviewHint = document.getElementById('club100-review-hint');
    const missingDetails = () => {
        const missing = [];
        if (details[0].value.trim().length < 2) missing.push('full name');
        if (!/^[0-9]{7,15}$/.test(details[1].value.replace(/\D/g,''))) missing.push('valid mobile number');
        if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(details[2].value.trim()) || !details[2].checkValidity()) missing.push('valid email address');
        return missing;
    };
    const validDetails = () => missingDetails().length === 0;
    function syncSubmit() {
        const available = radios.some(r => r.checked && !r.disabled) && Number.isFinite(getPricing().amountPayable);
        const missing = missingDetails();
        submit.disabled = catalogueState !== 'ready' || !available || missing.length > 0;
        let message = '';
        if (catalogueState === 'loading') message = 'Checking membership availability…';
        else if (catalogueState === 'error') message = 'Pricing is temporarily unavailable. Please refresh the page.';
        else if (!available) message = 'Select an available program, plan and duration to continue.';
        else if (missing.length) message = 'Please enter your ' + (missing.length === 1 ? missing[0] : missing.slice(0,-1).join(', ') + ' and ' + missing[missing.length-1]) + ' to continue.';
        if (reviewHint.textContent !== message) reviewHint.textContent = message;
    }
    details.forEach(el => el.addEventListener('input', () => {
        document.getElementById('club100-enrollment-id').value = '';
        syncSubmit();
    }));
    function choiceState(key, collapse) {
        const select = document.getElementById('club100-'+key+'-choice');
        const chosen = document.getElementById('club100-'+key+'-chosen');
        const change = document.getElementById('club100-'+key+'-change');
        const hasValue = !!select.value;
        select.hidden = hasValue && collapse;
        chosen.hidden = !select.hidden;
        chosen.textContent = hasValue ? select.selectedOptions[0].textContent : '';
        change.hidden = !hasValue;
        change.textContent = select.hidden ? 'Change' : 'Done';
        change.setAttribute('aria-expanded', String(!select.hidden));
    }
    for (const key of ['program','plan']) {
        document.getElementById('club100-'+key+'-change').addEventListener('click', () => {
            const select = document.getElementById('club100-'+key+'-choice');
            const opening = select.hidden;
            choiceState(key, !opening);
            if (opening) select.focus();
        });
    }
    function options(select, rows, wanted) {
        select.replaceChildren(new Option('Select an option', ''));
        for (const row of rows) select.add(new Option(row.name, row.code));
        select.value = rows.some(r => r.code === wanted) ? wanted : '';
        select.disabled = !rows.length;
    }
    function renderSelection() {
        programKey = programChoice.value;
        planKey = planChoice.value;
        const offer = offerings.find(o => o.program.code === programKey && o.plan.code === planKey);
        selectedProgram = offer ? offer.program.name : '';
        selectedPlan = {name:offer ? offer.plan.name : '', pricing:{}, totals:{}};
        if (offer && offer.checkoutAvailable === true) for (const p of offer.offers) {
            if ([1,3,6,12].includes(p.durationMonths) && Number.isFinite(p.monthlyEquivalent) && p.monthlyEquivalent > 0 && Number.isFinite(p.amountPayable) && p.amountPayable > 0) {
                selectedPlan.pricing[p.durationMonths] = p.monthlyEquivalent;
                selectedPlan.totals[p.durationMonths] = p.amountPayable;
            }
        }
        for (const radio of radios) {
            const m = Number(radio.value), available = !!selectedPlan.pricing[m];
            radio.disabled = !available;
            radio.closest('label').style.display = available ? '' : 'none';
            if (!available) radio.checked = false;
            const rate = document.querySelector(`[data-duration-monthly="${m}"]`);
            const total = document.querySelector(`[data-duration-payable="${m}"]`);
            const saving = document.querySelector(`[data-duration-saving="${m}"]`);
            rate.textContent = available ? formatRupees(selectedPlan.pricing[m]) : '—';
            total.textContent = available ? formatRupees(selectedPlan.totals[m]) : '—';
            const saved = selectedPlan.totals[1] * m - selectedPlan.totals[m];
            if (saving) saving.textContent = saved > 0 ? 'Save ' + formatRupees(saved) + ' vs monthly' : '';
        }
        if (!radios.some(r => r.checked && !r.disabled)) {
            const first = radios.find(r => !r.disabled); if (first) first.checked = true;
        }
        const unavailable = !radios.some(r => r.checked && !r.disabled);
        status.textContent = unavailable ? (offer ? 'This membership is currently unavailable. Please choose another plan or program.' : 'Please select a fitness program and membership plan.') : '';
        document.getElementById('club100-program').value = programKey;
        document.getElementById('club100-plan').value = planKey;
        choiceState('program', true);
        choiceState('plan', true);
        updateSelection();
    }
    function renderPlans(wanted) {
        options(planChoice, offerings.filter(o => o.program.code === programChoice.value).map(o => o.plan), wanted);
        renderSelection();
    }

	const updateSelection =
		function () {

			const pricing = getPricing();
            if (!Number.isFinite(pricing.amountPayable)) {
                for (const id of ['program','plan','duration','monthly','payable']) document.getElementById('club100-summary-'+id).textContent = '—';
                for (const id of ['duration-months','monthly-equivalent','amount-payable','enrollment-id']) document.getElementById('club100-'+id).value = '';
                document.getElementById('club100-mobile-payable').textContent = '—';
                document.getElementById('club100-mobile-duration').textContent = '';
                syncSubmit();
                return;
            }

			document.getElementById(
				'club100-enrollment-id'
			).value = '';


			const monthlyText =
				formatRupees(
					pricing.monthlyEquivalent
				) +
				'/month';

			const payableText =
				formatRupees(
					pricing.amountPayable
				);


			document.getElementById(
				'club100-duration-months'
			).value =
				pricing.durationMonths;

			document.getElementById(
				'club100-monthly-equivalent'
			).value =
				pricing.monthlyEquivalent;

			document.getElementById(
				'club100-amount-payable'
			).value =
				pricing.amountPayable;


			document.getElementById(
				'club100-summary-program'
			).textContent =
				selectedProgram;

			document.getElementById(
				'club100-summary-plan'
			).textContent =
				selectedPlan.name;

			document.getElementById(
				'club100-summary-duration'
			).textContent =
				durations[
					pricing.durationMonths
				];

			document.getElementById(
				'club100-summary-monthly'
			).textContent =
				monthlyText;

			document.getElementById(
				'club100-summary-payable'
			).textContent =
				payableText;
            document.getElementById('club100-mobile-payable').textContent = payableText;
            document.getElementById('club100-mobile-duration').textContent = durations[pricing.durationMonths] || '';
            syncSubmit();

		};


	document
		.querySelectorAll(
			'input[name="membership_duration"]'
		)
		.forEach(
			function (radio) {

				radio.addEventListener(
					'change',
					updateSelection
				);

			}
		);


    radios.forEach(r => {r.disabled = true; r.closest('label').style.display = 'none';});
    syncSubmit();
    try {
        const response = await fetch(erpBaseUrl + '/api/method/club100_core.api.program_catalogue.website_catalogue', {credentials:'omit', cache:'no-store'});
        if (!response.ok) throw Error('Catalogue unavailable');
        const {message} = await response.json();
        if (!message || message.version !== 1 || message.channel !== 'website' || message.currency !== 'INR' || !Array.isArray(message.offerings)) throw Error('Invalid catalogue');
        offerings = message.offerings.filter(o => o.published === true && o.program && o.plan && Array.isArray(o.offers));
        options(programChoice, Array.from(new Map(offerings.map(o => [o.program.code,o.program])).values()), programKey);
        catalogueState = 'ready';
        renderPlans(planKey);
        programChoice.addEventListener('change', () => renderPlans(''));
        planChoice.addEventListener('change', renderSelection);
    } catch (_) {
        catalogueState = 'error';
        syncSubmit();
        status.textContent = 'Membership pricing is temporarily unavailable. Please refresh the page.';
        return;
    }

	const form =
		document.getElementById(
			'club100-join-form'
		);

	const review =
		document.getElementById(
			'club100-join-review'
		);


	form.addEventListener(
		'submit',
		function (event) {

			event.preventDefault();
            if (submit.disabled || !validDetails() || !Number.isFinite(getPricing().amountPayable)) return;


			const name =
				document.getElementById(
					'club100-name'
				).value.trim();

			const mobile =
				document.getElementById(
					'club100-mobile'
				).value.trim();

			const email =
				document.getElementById(
					'club100-email'
				).value.trim();


			if (
				!name ||
				!mobile ||
				!email
			) {

				form.reportValidity();
				return;

			}


			const pricing =
				getPricing();

			const monthlyText =
				formatRupees(
					pricing.monthlyEquivalent
				) +
				'/month';

			const payableText =
				formatRupees(
					pricing.amountPayable
				);


			document.getElementById(
				'club100-review-name'
			).textContent = name;

			document.getElementById(
				'club100-review-mobile'
			).textContent = mobile;

			document.getElementById(
				'club100-review-email'
			).textContent = email;

			document.getElementById(
				'club100-review-program'
			).textContent = selectedProgram;

			document.getElementById(
				'club100-review-plan'
			).textContent = selectedPlan.name;

			document.getElementById(
				'club100-review-duration'
			).textContent =
				durations[
					pricing.durationMonths
				];

			document.getElementById(
				'club100-review-monthly'
			).textContent =
				monthlyText;

			document.getElementById(
				'club100-review-payable'
			).textContent =
				payableText;


			document.querySelector(
				'.club100-join-layout'
			).hidden = true;

			review.hidden = false;


			review.scrollIntoView({
				behavior: 'smooth',
				block: 'start'
			});

		}
	);


	document.getElementById(
		'club100-edit-details'
	).addEventListener(
		'click',
		function () {

			review.hidden = true;

			document.querySelector(
				'.club100-join-layout'
			).hidden = false;

			document.querySelector(
				'.club100-join-page'
			).scrollIntoView({
				behavior: 'smooth',
				block: 'start'
			});

		}
	);


	/*
	 * PAYMENT FLOW
	 *
	 * 1. Create/reuse pending Club100 Enrollment.
	 * 2. Create/reuse Razorpay Order from ERP.
	 * 3. Open Razorpay Checkout.
	 * 4. Send Razorpay success fields back to ERP.
	 * 5. ERP verifies signature + captured payment before marking Paid.
	 */
	const paymentButton =
		document.getElementById(
			'club100-continue-payment'
		);

	const paymentStatus =
		document.getElementById(
			'club100-payment-status'
		);

	const editDetailsButton =
		document.getElementById(
			'club100-edit-details'
		);

	const postPaymentActions =
		document.getElementById(
			'club100-post-payment-actions'
		);


	const showPaymentStatus =
		function (
			message,
			type
		) {

			paymentStatus.textContent =
				message;

			paymentStatus.className =
				'club100-payment-status' +
				(
					type
						? ' club100-payment-status-' + type
						: ''
				);

			paymentStatus.hidden = false;

		};


	const postToErp =
		async function (
			url,
			values
		) {

			const body =
				new URLSearchParams(
					values
				);

			const response =
				await fetch(
					url,
					{
						method: 'POST',

						headers: {
							'Content-Type':
								'application/x-www-form-urlencoded;charset=UTF-8'
						},

						body:
							body.toString(),

						credentials:
							'omit'
					}
				);


			let data = null;

			try {
				data =
					await response.json();
			} catch (error) {
				throw new Error(
					'Club100 ERP returned an invalid response.'
				);
			}


			if (
				!response.ok ||
				!data ||
				!data.message ||
				(!data.message.success && !(url === verifyPaymentEndpoint && data.message.do_not_retry_payment))
			) {

				throw new Error(
					(
						data &&
						data._server_messages
					)
						? 'Club100 ERP rejected the request.'
						: 'Unable to complete the request.'
				);

			}


			return data.message;

		};


	const prepareEnrollment =
		async function () {

			const pricing =
				getPricing();

			const existingEnrollment =
				document.getElementById(
					'club100-enrollment-id'
				).value.trim();


			if (existingEnrollment) {

				return {
					enrollment:
						existingEnrollment,
					monthly_equivalent:
						pricing.monthlyEquivalent,
					amount_payable:
						pricing.amountPayable
				};

			}


			const enrollment =
				await postToErp(
					enrollmentEndpoint,
					{
						full_name:
							document.getElementById(
								'club100-name'
							).value.trim(),

						mobile:
							document.getElementById(
								'club100-mobile'
							).value.trim(),

						email:
							document.getElementById(
								'club100-email'
							).value.trim(),

						program:
							programKey,

						plan:
							planKey,

                        duration_months: String(pricing.durationMonths),
                        expected_monthly_equivalent: pricing.monthlyEquivalent.toFixed(2),
                        expected_amount_payable: pricing.amountPayable.toFixed(2)
					}
				);


			/*
			 * ERP is the source of truth for pricing.
			 *
			 * If pricing changed since the page loaded,
			 * update the review and require another explicit click.
			 */
			if (
                enrollment.confirmation_required === true ||
				Number(
					enrollment.monthly_equivalent
				) !==
					pricing.monthlyEquivalent ||
				Number(
					enrollment.amount_payable
				) !==
					pricing.amountPayable
			) {

                if (!Number.isFinite(Number(enrollment.monthly_equivalent)) || Number(enrollment.monthly_equivalent) <= 0 || !Number.isFinite(Number(enrollment.amount_payable)) || Number(enrollment.amount_payable) <= 0) throw new Error('Invalid updated quotation.');
				selectedPlan.pricing[
					pricing.durationMonths
				] =
					Number(
						enrollment.monthly_equivalent
					);


				selectedPlan.totals[pricing.durationMonths] = Number(enrollment.amount_payable);
                const m = pricing.durationMonths;
                document.querySelector(`[data-duration-monthly="${m}"]`).textContent = formatRupees(selectedPlan.pricing[m]);
                document.querySelector(`[data-duration-payable="${m}"]`).textContent = formatRupees(selectedPlan.totals[m]);
                for (const radio of radios) {
                    const d = Number(radio.value), saving = document.querySelector(`[data-duration-saving="${d}"]`);
                    const saved = selectedPlan.totals[1] * d - selectedPlan.totals[d];
                    if (saving) saving.textContent = saved > 0 ? 'Save ' + formatRupees(saved) + ' vs monthly' : '';
                }
                updateSelection();


				document.getElementById(
					'club100-review-monthly'
				).textContent =
					formatRupees(
						Number(
							enrollment.monthly_equivalent
						)
					) +
					'/month';

				document.getElementById(
					'club100-review-payable'
				).textContent =
					formatRupees(
						Number(
							enrollment.amount_payable
						)
					);


				showPaymentStatus(
					enrollment.reused ? 'An unfinished checkout has a different saved price. Please review that amount before continuing. No new payment was initiated.' : 'Your membership price has changed. Please review the updated amount and click Continue to Payment again. No new payment was initiated.',
					'warning'
				);


				return null;

			}


            if (!enrollment.enrollment) throw new Error('Enrollment was not created.');
			document.getElementById(
				'club100-enrollment-id'
			).value =
				enrollment.enrollment;


			return enrollment;

		};


	const openRazorpayCheckout =
		function (
			enrollment,
			order
		) {

			if (
				typeof window.Razorpay !==
				'function'
			) {

				throw new Error(
					'Razorpay Checkout could not be loaded.'
				);

			}


			const pricing =
				getPricing();


			let paymentReceived = false;
			const options = {

				key:
					order.key_id,

				amount:
					order.amount,

				currency:
					order.currency,

				name:
					'Club100',

				description:
					selectedProgram +
					' · ' +
					selectedPlan.name +
					' · ' +
					durations[
						pricing.durationMonths
					],

				order_id:
					order.order_id,

				prefill: {

					name:
						document.getElementById(
							'club100-name'
						).value.trim(),

					email:
						document.getElementById(
							'club100-email'
						).value.trim(),

					contact:
						document.getElementById(
							'club100-mobile'
						).value.trim()

				},

				notes: {
					club100_enrollment:
						enrollment.enrollment
				},

				theme: {
					color:
						'#2F80ED'
				},

				modal: {

					ondismiss:
						function () {
                            if (paymentReceived) return;

							paymentButton.disabled =
								false;

							paymentButton.textContent =
								'Continue to Payment';

							showPaymentStatus(
								'Payment was not completed. You can continue whenever you are ready.',
								'warning'
							);

						}

				},

				handler:
					async function (
						response
					) {
                            paymentReceived = true;
                            if (editDetailsButton) editDetailsButton.hidden = true;

						paymentButton.disabled =
							true;

						paymentButton.textContent =
							'Verifying Payment...';


						showPaymentStatus(
							'Payment received. Verifying with Razorpay...',
							'warning'
						);


						try {

							const verified =
								await postToErp(
									verifyPaymentEndpoint,
									{
										enrollment_id:
											enrollment.enrollment,

										razorpay_payment_id:
											response.razorpay_payment_id,

										razorpay_order_id:
											response.razorpay_order_id,

										razorpay_signature:
											response.razorpay_signature
									}
								);


							paymentButton.disabled =
								true;

                            if (verified.do_not_retry_payment || verified.manual_review) {
                                paymentButton.textContent = 'Payment Under Review';
                                showPaymentStatus('Payment received. Your enrollment ' + enrollment.enrollment + ' is awaiting reconciliation. Do not pay again. Please contact Club100.', 'warning');
                                return;
                            }
							paymentButton.textContent =
								'Payment Completed';


							if (editDetailsButton) {
								editDetailsButton.hidden =
									true;
							}


							if (postPaymentActions) {
								postPaymentActions.hidden =
									false;
							}


							if (
								createAccountLink &&
								verified.next_action ===
									'create_account' &&
								verified.registration_token
							) {

								createAccountLink.href =
									appRegisterUrl +
									'?token=' +
									encodeURIComponent(
										verified.registration_token
									);

							}


							showPaymentStatus(
								'Payment successful. Enrollment ' +
									verified.enrollment +
									(verified.training_onboarding_status === 'Pending' ? ' is paid and awaiting training onboarding.' : ' is confirmed.'),
								'success'
							);


							console.log(
								'Club100 payment verified:',
								verified
							);

						} catch (error) {

							console.error(
								'Club100 payment verification error:',
								error
							);


							paymentButton.disabled = true;
                            paymentButton.textContent = 'Payment Verification Pending';


							showPaymentStatus(
								'Payment was received, but Club100 could not verify it yet. Please do not make another payment. Please contact Club100 with enrollment ' + enrollment.enrollment + '.',
								'error'
							);

						}

					}

			};


			const razorpay =
				new window.Razorpay(
					options
				);


			razorpay.on(
				'payment.failed',
				function (
					response
				) {
                    if (paymentReceived) return;

					paymentButton.disabled =
						false;

					paymentButton.textContent =
						'Continue to Payment';


					const description =
						(
							response &&
							response.error &&
							response.error.description
						)
							? response.error.description
							: 'The payment could not be completed.';


					showPaymentStatus(
						description,
						'error'
					);

				}
			);


			razorpay.open();

		};


	paymentButton.addEventListener(
		'click',
		async function () {

			paymentButton.disabled =
				true;

			paymentButton.textContent =
				'Preparing Payment...';
            editDetailsButton.disabled = true;

			paymentStatus.hidden =
				true;


			try {

				const enrollment =
					await prepareEnrollment();


				if (!enrollment) {

					paymentButton.disabled =
						false;

					paymentButton.textContent =
						'Continue to Payment';

					return;

				}


				const order =
					await postToErp(
						paymentOrderEndpoint,
						{
							enrollment_id:
								enrollment.enrollment,

							mobile:
								document.getElementById(
									'club100-mobile'
								).value.trim(),

							email:
								document.getElementById(
									'club100-email'
								).value.trim()
						}
					);


				paymentButton.textContent =
					'Opening Razorpay...';


				openRazorpayCheckout(
					enrollment,
					order
				);

			} catch (error) {

				console.error(
					'Club100 payment preparation error:',
					error
				);


				paymentButton.disabled =
					false;

				paymentButton.textContent =
					'Continue to Payment';


				showPaymentStatus(
					'We could not prepare your payment. Please try again.',
					'error'
				);

			} finally {
                editDetailsButton.disabled = false;
            }

		}
	);

});
</script>
