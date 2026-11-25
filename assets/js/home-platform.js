(function () {
 'use strict';
 document.querySelectorAll('[data-c100-carousel]').forEach(function(root){
  const slides=Array.from(root.querySelectorAll('[data-c100-slide]'));
  const tabs=Array.from(root.querySelectorAll('[data-c100-index]'));
  const controls=root.querySelector('.c100-carousel-controls');
  const toggle=root.querySelector('[data-c100-toggle]');
  const status=root.querySelector('[data-c100-status]');
  if(slides.length<2||!controls||!toggle||tabs.length!==slides.length)return;
  const motion=window.matchMedia('(prefers-reduced-motion: reduce)');
  let current=0,timer=null,playing=!motion.matches,hover=false,focused=false,visible=true,start=null;
  function show(index,announce){
   current=(index+slides.length)%slides.length;
   slides.forEach((s,i)=>{s.hidden=i!==current;s.classList.remove('is-entering');});
   if(announce||index!==0)slides[current].classList.add('is-entering');
   tabs.forEach((t,i)=>{if(i===current)t.setAttribute('aria-current','true');else t.removeAttribute('aria-current');});
   if(announce&&status)status.textContent='Slide '+(current+1)+' of '+slides.length+': '+tabs[current].getAttribute('aria-label');
  }
  function schedule(){
   clearTimeout(timer);timer=null;
   toggle.textContent=playing?'Pause':'Play';
   toggle.setAttribute('aria-label',playing?'Pause automatic rotation':'Start automatic rotation');
   if(playing&&!hover&&!focused&&visible&&!document.hidden)timer=setTimeout(()=>{show(current+1,false);schedule();},6000);
  }
  function move(i){show(i,true);schedule();}
  tabs.forEach((t,i)=>t.addEventListener('click',()=>move(i)));
  root.querySelector('[data-c100-prev]').addEventListener('click',()=>move(current-1));
  root.querySelector('[data-c100-next]').addEventListener('click',()=>move(current+1));
  toggle.addEventListener('click',()=>{playing=!playing;schedule();});
  root.addEventListener('mouseenter',()=>{hover=true;schedule();});
  root.addEventListener('mouseleave',()=>{hover=false;schedule();});
  root.addEventListener('focusin',()=>{focused=true;schedule();});
  root.addEventListener('focusout',()=>{setTimeout(()=>{focused=root.contains(document.activeElement);schedule();},0);});
  root.addEventListener('keydown',e=>{if(e.key==='ArrowLeft'||e.key==='ArrowRight'){if(e.target.closest('a,button')&&!e.target.closest('.c100-carousel-controls'))return;e.preventDefault();move(current+(e.key==='ArrowRight'?1:-1));}});
  root.addEventListener('touchstart',e=>{if(e.target.closest('a,button'))return;const t=e.changedTouches[0];start={x:t.clientX,y:t.clientY};},{passive:true});
  root.addEventListener('touchend',e=>{if(!start)return;const t=e.changedTouches[0],dx=t.clientX-start.x,dy=t.clientY-start.y;start=null;if(Math.abs(dx)>55&&Math.abs(dx)>Math.abs(dy)*1.5)move(current+(dx<0?1:-1));},{passive:true});
  root.addEventListener('touchcancel',()=>{start=null;});
  document.addEventListener('visibilitychange',schedule);
  if(motion.addEventListener)motion.addEventListener('change',e=>{if(e.matches)playing=false;schedule();});
  if('IntersectionObserver' in window)new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;schedule();},{threshold:0.15}).observe(root);
  show(0,false);controls.hidden=false;schedule();
 });
})();
