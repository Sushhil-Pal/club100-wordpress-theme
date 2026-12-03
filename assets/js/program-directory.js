(function(){
 'use strict';
 function init(){document.querySelectorAll('.c100-nav-wrap').forEach(function(wrap){
  const toggle=wrap.querySelector('.c100-nav-toggle'); const nav=wrap.querySelector('.c100-primary-menu'); if(!toggle||!nav)return;
  const groups=Array.from(nav.querySelectorAll('details'));
  const mobile=window.matchMedia('(max-width:1050px)');
  const closeGroups=()=>groups.forEach(g=>g.open=false);
  function setOpen(open){wrap.classList.toggle('c100-nav-open',open);toggle.setAttribute('aria-expanded',String(open));toggle.setAttribute('aria-label',open?'Close navigation':'Open navigation');toggle.querySelector('span').textContent=open?'×':'☰';if(!open)closeGroups();}
  wrap.classList.add('c100-nav-ready');setOpen(false);
  toggle.addEventListener('click',()=>setOpen(!wrap.classList.contains('c100-nav-open')));
  groups.forEach(g=>g.addEventListener('toggle',()=>{if(g.open)groups.forEach(other=>{if(other!==g)other.open=false;});}));
  document.addEventListener('click',e=>{if(!wrap.contains(e.target))setOpen(false);});
  wrap.addEventListener('keydown',e=>{if(e.key!=='Escape')return;const active=groups.find(g=>g.open);if(active){active.open=false;active.querySelector('summary').focus();}else if(mobile.matches){setOpen(false);toggle.focus();}});
  nav.addEventListener('click',e=>{if(e.target.closest('a'))setOpen(false);});
  mobile.addEventListener('change',()=>setOpen(false));
 });}
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();

/* ERP-backed specialised programme availability. Never enable enrollment on a failed fetch. */
(function () {
  'use strict';
  const money = new Intl.NumberFormat('en-IN', {style:'currency',currency:'INR',maximumFractionDigits:2,minimumFractionDigits:0});
  let generation = 0;
  function text(tag, value, cls) {
    const el = document.createElement(tag); el.textContent = value;
    if (cls) el.className = cls;
    return el;
  }
  function render(el, state, choices) {
    const status = el.querySelector('.c100-program-status');
    if (!status) return;
    const detail = el.classList.contains('c100-product-detail');
    const labels = {loading:'Checking availability…', upcoming:detail?'Coming soon':'Upcoming program', unavailable:'Currently unavailable', error:'Availability temporarily unavailable', open:'Enrollment open'};
    status.textContent = labels[state];
    const area = el.querySelector('.c100-product-availability');
    if (!detail || !area) return;
    area.replaceChildren(text('h2','Program availability'));
    if (state !== 'open') {
      const notes = {loading:'Checking membership availability.',upcoming:'Enrollment is not yet open.',unavailable:'Enrollment is currently unavailable.',error:'Please refresh to check availability.'};
      area.append(text('p',notes[state])); return;
    }
    const facts = el.querySelector('.c100-product-facts');
    if (facts) {
      const configured = (area.dataset.sessionFacts || '').split(/\r?\n/).map(s=>s.trim()).filter(Boolean);
      facts.replaceChildren(...(configured.length?configured:['Online — from your home','Expert guidance','Schedule confirmed during onboarding']).map(s=>text('li',s)));
    }
    const best = choices.reduce((a,b)=>b.price.monthlyEquivalent<a.price.monthlyEquivalent?b:a);
    area.append(text('p','From '+money.format(best.price.monthlyEquivalent)+'/month','c100-wellness-price'),text('p',best.price.durationMonths+'-month membership · '+money.format(best.price.amountPayable)+' payable'));
    const plans = [...new Map(choices.map(c=>[c.plan.code,c.plan])).values()];
    plans.forEach(plan=>{
      const url = new URL(area.dataset.joinUrl,location.origin);
      if (url.origin !== location.origin) return;
      url.searchParams.set('program',el.dataset.c100ErpProgram); url.searchParams.set('plan',plan.code);
      const link = text('a',plans.length===1?'Join Now':'Join '+plan.name,'c100-directory-button');
      link.href=url.href; area.append(link);
    });
    area.append(text('p','Trainer and schedule confirmed during onboarding.'));
  }
  async function load() {
    const run=++generation;
    const nodes=Array.from(document.querySelectorAll('[data-c100-erp-program]'));
    if (!nodes.length) return;
    nodes.forEach(el=>render(el,'loading',[]));
    const base=['localhost','127.0.0.1'].includes(location.hostname)?'http://club100.local:8000':'https://erp.club100.fit';
    const controller=new AbortController(); const timeout=setTimeout(()=>controller.abort(),10000);
    try {
      const response=await fetch(base+'/api/method/club100_core.api.program_catalogue.website_catalogue',{credentials:'omit',cache:'no-store',signal:controller.signal});
      if(!response.ok) throw Error('catalogue');
      const {message}=await response.json();
      if(!message||message.version!==1||message.channel!=='website'||message.currency!=='INR'||!Array.isArray(message.offerings)) throw Error('catalogue');
      if(run!==generation)return;
      nodes.forEach(el=>{
        const matches=message.offerings.filter(o=>o && o.published===true && o.program?.code===el.dataset.c100ErpProgram);
        const choices=matches.filter(o=>o.checkoutAvailable===true && o.newPurchaseAvailable===true && typeof o.plan?.code==='string' && Array.isArray(o.offers)).flatMap(o=>o.offers.filter(p=>p && [1,3,6,12].includes(p.durationMonths)&&Number.isFinite(p.monthlyEquivalent)&&p.monthlyEquivalent>0&&Number.isFinite(p.amountPayable)&&p.amountPayable>0).map(price=>({price,plan:o.plan})));
        render(el,choices.length?'open':matches.length?'unavailable':'upcoming',choices);
      });
    } catch (_) {if(run===generation)nodes.forEach(el=>render(el,'error',[]));}
    finally {clearTimeout(timeout);}
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',load);else load();
  window.addEventListener('pageshow',e=>{if(e.persisted)load();});
})();
