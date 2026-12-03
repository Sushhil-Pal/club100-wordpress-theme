(function(){
 'use strict';
 const money=new Intl.NumberFormat('en-IN',{style:'currency',currency:'INR',maximumFractionDigits:2,minimumFractionDigits:0});
 const local=['localhost','127.0.0.1'].includes(location.hostname);
 const erp=local?'http://club100.local:8000':'https://erp.club100.fit';
 const app=local?'http://club100.local:5173':'https://app.club100.fit';
 let generation=0;
 function text(tag,value,cls){const el=document.createElement(tag);el.textContent=value;if(cls)el.className=cls;return el;}
 function render(el,state,row){
  const status=el.querySelector('.c100-program-status'); if(!status)return;
  status.textContent={loading:'Checking availability…',upcoming:'Coming soon',unavailable:'Booking currently unavailable',error:'Availability temporarily unavailable',open:'Booking open'}[state];
  const old=el.querySelector('.c100-expert-price');if(old)old.remove();
  const oldMeta=el.querySelector('.c100-expert-meta');if(oldMeta)oldMeta.remove();
  const detail=el.classList.contains('c100-expert-detail');
  const area=detail?el.querySelector('.c100-product-availability'):null;
  const facts=detail?el.querySelector('.c100-product-facts'):null;
  if(facts)facts.replaceChildren(text('li','Online — from your home'),text('li','One-to-one expert guidance'),text('li',row?row.durationMinutes+' minutes':'Session duration to be announced'));
  if(area)area.replaceChildren(text('h2','Session availability'));
  if(row){
   if(area)area.append(text('p',money.format(Number(row.price))+' / session','c100-wellness-price c100-expert-price'));
   else {
    const price=text('p','','c100-expert-price');
    price.append(text('strong',money.format(Number(row.price))),text('span',' / session'));
    const meta=text('p',row.durationMinutes+' minutes · Online','c100-expert-meta');
    const heading=el.querySelector('.c100-directory-content h2, .c100-directory-content h3');
    (heading||status).after(price,meta);
   }
  }
  if(!area)return;
  if(state==='open'){
   const link=text('a','Book Now','c100-directory-button');link.href=app+'/explore/experts/'+encodeURIComponent(row.id);area.append(link,text('p','Choose your expert and available time in the Club100 app.'));
  }else area.append(text('p',{loading:'Checking appointment availability.',upcoming:'Online booking is not yet open.',unavailable:'Please check back for appointment availability.',error:'Please refresh to check availability.'}[state]));
 }
 async function load(){
  const run=++generation,nodes=Array.from(document.querySelectorAll('[data-c100-erp-expert]'));if(!nodes.length)return;
  nodes.forEach(el=>render(el,'loading',null));
  const controller=new AbortController(),timer=setTimeout(()=>controller.abort(),10000);
  try{
   const response=await fetch(erp+'/api/method/club100_core.api.expert_services.website_catalogue',{credentials:'omit',cache:'no-store',signal:controller.signal});
   if(!response.ok)throw Error('catalogue');const {message}=await response.json();
   if(!message||message.version!==1||message.channel!=='website'||message.currency!=='INR'||!Array.isArray(message.services))throw Error('catalogue');
   if(run!==generation)return;
   nodes.forEach(el=>{const matches=message.services.filter(r=>r&&r.code===el.dataset.c100ErpExpert);if(!matches.length){render(el,'upcoming',null);return;}
    const r=matches[0];if(matches.length!==1||typeof r.id!=='string'||!r.id.trim()||/[\/\\\x00-\x1f]/.test(r.id)||r.id==='.'||r.id==='..'||!Number.isInteger(r.durationMinutes)||r.durationMinutes<15||r.durationMinutes>180||r.durationMinutes%15||typeof r.price!=='string'||!/^\d+\.\d{2}$/.test(r.price)||Number(r.price)<=0||Number(r.price)>1000000){render(el,'error',null);return;}
    render(el,message.bookingEnabled===true&&r.bookingAvailable===true?'open':'unavailable',r);
   });
  }catch(_){if(run===generation)nodes.forEach(el=>render(el,'error',null));}finally{clearTimeout(timer);}
 }
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',load);else load();window.addEventListener('pageshow',e=>{if(e.persisted)load();});
})();
