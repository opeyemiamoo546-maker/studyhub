(()=>{'use strict';
const menu=document.getElementById('menuBtn'),side=document.querySelector('.sidebar');
if(menu&&side)menu.addEventListener('click',()=>side.classList.toggle('open'));
document.querySelectorAll('[data-confirm]').forEach(el=>el.addEventListener('click',e=>{if(!confirm(el.dataset.confirm||'Are you sure?'))e.preventDefault()}));
document.querySelectorAll('[data-search]').forEach(input=>input.addEventListener('input',()=>{const target=document.querySelector(input.dataset.search);if(!target)return;const q=input.value.toLowerCase();target.querySelectorAll('tbody tr').forEach(row=>row.hidden=!row.innerText.toLowerCase().includes(q))}));
document.querySelectorAll('.animate').forEach((el,i)=>{el.style.animationDelay=Math.min(i*45,300)+'ms'});
const exam=document.getElementById('cbtExamForm'),timer=document.getElementById('cbtTimer');
if(exam&&timer){
 const deadline=Number(timer.dataset.deadline||0)*1000;let saving=false,submitting=false,saveTimer=null;
 const save=()=>{if(saving||submitting)return;saving=true;const data=new FormData(exam);data.set('action','cbt_save');fetch(location.href,{method:'POST',body:data,credentials:'same-origin'}).catch(()=>{}).finally(()=>{saving=false})};
 exam.addEventListener('change',e=>{if(e.target.matches('input[type=radio]')){clearTimeout(saveTimer);saveTimer=setTimeout(save,350)}});
 exam.addEventListener('submit',()=>{submitting=true;const button=exam.querySelector('button[type=submit],button:not([type])');if(button)button.disabled=true});
 const tick=()=>{const left=Math.max(0,Math.ceil((deadline-Date.now())/1000));const minutes=Math.floor(left/60),seconds=left%60;timer.textContent='Time remaining: '+String(minutes).padStart(2,'0')+':'+String(seconds).padStart(2,'0');if(left<=0){timer.textContent='Time is up — submitting saved answers…';submitting=true;exam.requestSubmit();return}window.setTimeout(tick,1000)};
 tick();
 window.addEventListener('beforeunload',e=>{if(!submitting&&exam.querySelector('input[type=radio]:checked')){e.preventDefault();e.returnValue='Your exam is in progress.'}});
}
})();