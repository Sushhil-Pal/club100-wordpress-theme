(function () {
  'use strict';

  const CONFIG = window.club100TrialOfferConfig || {};
  const REVEALED_KEY = 'club100_self_trial_revealed_v1';
  const DISMISSED_KEY = 'club100_self_trial_popup_dismissed_v1';
  const SESSION_KEY = 'club100_self_trial_popup_this_session';
  const isHome = Boolean(CONFIG.isHome);

  const selectedProgram = new URLSearchParams(window.location.search).get('program');
  const eligibleProgram = ['general-fitness', 'weight-management', 'active-50'].includes(selectedProgram)
    ? selectedProgram
    : '';

  function appLink() {
    const local = ['localhost', '127.0.0.1', 'club100.local'].includes(window.location.hostname);
    const url = new URL(local ? 'http://club100.local:5173/register' : 'https://app.club100.fit/register');
    url.searchParams.set('next', '/free-trial');
    if (eligibleProgram) url.searchParams.set('program', eligibleProgram);
    return url.href;
  }

  // These browser flags control marketing visibility ONLY.
  // The PWA / ERP must independently enforce trial eligibility.
  function safeGet(key) {
    try { return localStorage.getItem(key); } catch (_) { return null; }
  }
  function safeSet(key, value) {
    try { localStorage.setItem(key, value); } catch (_) {}
  }
  function sessionGet() {
    try { return sessionStorage.getItem(SESSION_KEY); } catch (_) { return null; }
  }
  function sessionSet() {
    try { sessionStorage.setItem(SESSION_KEY, '1'); } catch (_) {}
  }

  function makeEl(tag, className, content) {
    const el = document.createElement(tag);
    if (className) el.className = className;
    if (content) el.textContent = content;
    return el;
  }

  function makeButton(label, className) {
    const link = makeEl('a', className, label);
    link.href = appLink();
    return link;
  }

  function revealSections() {
    if (document.getElementById('club100-trial-revealed-section')) return;

    if (isHome) {
      const target = document.querySelector('.club100-free-fitness-assessment')
        || document.querySelector('main .club100-section');
      if (!target) return;

      const section = makeEl('section', 'club100-trial-section club100-section');
      section.id = 'club100-trial-revealed-section';
      const wrap = makeEl('div', 'club100-container club100-trial-section-inner');
      wrap.append(makeEl('p', 'club100-eyebrow', 'YOUR FITNESS JOURNEY STARTS HERE'));
      wrap.append(makeEl('h2', 'club100-section-title', '14 Days. Zero Cost. Experience Club100.'));
      wrap.append(makeEl('p', 'club100-section-intro',
        'Experience structured Strength, Yoga & Cardio workouts from the comfort of your home.'));
      const benefits = makeEl('ul', 'club100-trial-benefits');
      ['No payment required', 'No automatic charges', 'Train on your schedule'].forEach(text => {
        benefits.append(makeEl('li', '', text));
      });
      wrap.append(benefits);
      wrap.append(makeButton('Start My Free Trial', 'club100-trial-cta'));
      wrap.append(makeEl('p', 'club100-trial-fineprint', 'Available once per eligible member.'));
      section.append(wrap);
      target.insertAdjacentElement('afterend', section);
      return;
    }

    const selfLink = document.querySelector('.club100-plan-cta[data-plan="self"]');
    const card = selfLink && selfLink.closest('.club100-plan-card');
    if (!card) return;

    const box = makeEl('div', 'club100-trial-self-option');
    box.id = 'club100-trial-revealed-section';
    box.append(makeEl('strong', '', 'Want to try Self first?'));
    box.append(makeEl('p', '', 'Try 14 days free before subscribing. No payment details required.'));
    box.append(makeButton('Start 14-Day Free Trial', 'club100-trial-cta'));
    const grid = card.closest('.c100-membership-selection .club100-plan-grid');
    if (grid) {
      box.classList.add('c100-trial-wide');
      grid.insertAdjacentElement('afterend', box);
    } else {
      card.append(box);
    }
  }

  function reveal() {
    safeSet(REVEALED_KEY, '1');
    revealSections();
  }

  function popup() {
    if (safeGet(REVEALED_KEY) === '1' || safeGet(DISMISSED_KEY) === '1' || sessionGet()) return;
    if (document.querySelector('.club100-trial-overlay')) return;

    reveal();
    sessionSet();

    const priorFocus = document.activeElement;
    const overlay = makeEl('div', 'club100-trial-overlay');
    overlay.setAttribute('role', 'presentation');
    const dialog = makeEl('div', 'club100-trial-dialog');
    dialog.setAttribute('role', 'dialog');
    dialog.setAttribute('aria-modal', 'true');
    dialog.setAttribute('aria-labelledby', 'club100-trial-title');

    const close = makeEl('button', 'club100-trial-close', '×');
    close.type = 'button';
    close.setAttribute('aria-label', 'Close free trial offer');
    dialog.append(close);
    dialog.append(makeEl('p', 'club100-eyebrow', 'BEFORE YOU GO'));
    const heading = makeEl('h2', '', 'Not Ready to Subscribe?');
    heading.id = 'club100-trial-title';
    dialog.append(heading);
    dialog.append(makeEl('p', '',
      'Try Club100 Self free for 14 days. Explore guided workouts and build your routine before committing.'));
    const cta = makeButton('Start My Free Trial', 'club100-trial-cta');
    dialog.append(cta);
    dialog.append(makeEl('p', 'club100-trial-fineprint',
      'No payment details required · No automatic charges'));
    overlay.append(dialog);
    document.body.append(overlay);

    function onKey(event) {
      if (event.key === 'Escape') {
        dismiss();
      } else if (event.key === 'Tab') {
        if (event.shiftKey && document.activeElement === close) {
          event.preventDefault();
          cta.focus();
        } else if (!event.shiftKey && document.activeElement === cta) {
          event.preventDefault();
          close.focus();
        }
      }
    }

    function dismiss() {
      safeSet(DISMISSED_KEY, '1');
      overlay.remove();
      document.removeEventListener('keydown', onKey);
      if (priorFocus && typeof priorFocus.focus === 'function') priorFocus.focus();
    }

    close.addEventListener('click', dismiss);
    overlay.addEventListener('click', event => {
      if (event.target === overlay) dismiss();
    });
    document.addEventListener('keydown', onKey);
    close.focus();
  }

  function init() {
    if (safeGet(REVEALED_KEY) === '1') revealSections();

    // A temporary, local-only diagnostic: explicitly opt in via ?trial_debug=1.
    // The browser console can then invoke club100DebugTrialPopup().
    const debugEnabled = new URLSearchParams(window.location.search).get('trial_debug') === '1'
      && ['localhost', '127.0.0.1'].includes(window.location.hostname);
    if (debugEnabled) window.club100DebugTrialPopup = popup;

    // Browser media queries can report no fine pointer even on a Mac trackpad.
    // Enable exit intent only after observing a real mouse/trackpad movement;
    // touching or scrolling a phone does not activate this mechanism.
    const enteredAt = Date.now();
    let engaged = window.scrollY > 160;
    let mouseDetected = false;

    document.addEventListener('pointermove', event => {
      if (event.pointerType === 'mouse') mouseDetected = true;
    }, { passive: true });

    // Do NOT use {once: true}: the first scroll can be less than 160px.
    window.addEventListener('scroll', () => {
      if (window.scrollY > 160) engaged = true;
    }, { passive: true });
    document.addEventListener('pointerdown', () => { engaged = true; }, { once: true });

    // Leaving through the top edge is a useful (though imperfect) desktop signal.
    document.addEventListener('mouseout', event => {
      if (!mouseDetected) return;
      if (event.relatedTarget || event.toElement) return;
      if (event.clientY > 10) return;
      if (Date.now() - enteredAt < 15000 || !engaged) return;
      popup();
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
