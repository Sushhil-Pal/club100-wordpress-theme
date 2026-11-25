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
