document.getElementById('burger')?.addEventListener('click',()=>document.getElementById('links').classList.toggle('open'));
document.querySelectorAll('[data-count]').forEach(el=>{const t=parseFloat(el.dataset.count),m=el.dataset.money,s=performance.now();
 (function f(n){const p=Math.min((n-s)/900,1),v=t*p;el.textContent=(m?'₱':'')+(m?v.toLocaleString('en-PH',{minimumFractionDigits:2,maximumFractionDigits:2}):Math.round(v));if(p<1)requestAnimationFrame(f)})(s)});
document.querySelectorAll('[data-tab]').forEach(b=>b.addEventListener('click',()=>{document.querySelectorAll('[data-tab],.auth form').forEach(x=>x.classList.remove('on'));b.classList.add('on');document.getElementById(b.dataset.tab).classList.add('on')}));
const bf=document.getElementById('bookform');
if(bf){const i=bf.querySelector('[name=in]'),o=bf.querySelector('[name=out]'),r=document.getElementById('res'),btn=bf.querySelector('button'),base=bf.dataset.base;
 async function chk(){btn.disabled=true;if(!i.value||!o.value){r.textContent='';return}
  r.textContent='Checking availability…';
  try{const d=await (await fetch(`${base}/api/check_availability.php?room_id=${bf.dataset.room}&in=${i.value}&out=${o.value}`)).json();
   if(!d.ok){r.className='no';r.textContent=d.msg;return}
   r.className=d.available?'ok':'no';r.textContent=d.available?`✔ Available · ${d.nights} night(s) · Total ₱${d.total.toLocaleString('en-PH',{minimumFractionDigits:2})}`:'✖ Not available for those dates.';btn.disabled=!d.available}
  catch(e){r.className='no';r.textContent='Could not check availability.'}}
 i.addEventListener('change',()=>{if(o.value<=i.value){const d=new Date(i.value);d.setDate(d.getDate()+1);o.value=d.toISOString().slice(0,10)}o.min=o.value;chk()});o.addEventListener('change',chk);chk()}
