(()=>{'use strict';
const menu=document.getElementById('menuBtn'),side=document.querySelector('.sidebar');
const closeMenu=()=>{if(!menu||!side)return;side.classList.remove('open');menu.setAttribute('aria-expanded','false')};
if(menu&&side){
 menu.addEventListener('click',()=>{const open=side.classList.toggle('open');menu.setAttribute('aria-expanded',open?'true':'false')});
 side.querySelectorAll('a').forEach(link=>link.addEventListener('click',closeMenu));
 document.addEventListener('keydown',event=>{if(event.key==='Escape')closeMenu()});
 document.addEventListener('click',event=>{if(side.classList.contains('open')&&!side.contains(event.target)&&!menu.contains(event.target))closeMenu()});
}
document.querySelectorAll('[data-confirm]').forEach(el=>el.addEventListener('click',e=>{if(!confirm(el.dataset.confirm||'Are you sure?'))e.preventDefault()}));
document.querySelectorAll('[data-search]').forEach(input=>input.addEventListener('input',()=>{const target=document.querySelector(input.dataset.search);if(!target)return;const q=input.value.toLowerCase();target.querySelectorAll('tbody tr').forEach(row=>row.hidden=!row.innerText.toLowerCase().includes(q))}));
document.querySelectorAll('.animate').forEach((el,i)=>{el.style.animationDelay=Math.min(i*45,300)+'ms'});
document.querySelectorAll('[data-question-target]').forEach(button=>button.addEventListener('click',()=>{const target=document.getElementById('cbt-question-'+button.dataset.questionTarget);if(target)target.scrollIntoView({behavior:'smooth',block:'start'})}));
const exam=document.getElementById('cbtExamForm'),timer=document.getElementById('cbtTimer');
if(exam&&timer){
 const deadline=Number(timer.dataset.deadline||0)*1000;let saving=false,submitting=false,saveTimer=null;
 const save=()=>{if(saving||submitting)return Promise.resolve();saving=true;const data=new FormData(exam);data.set('action','cbt_save');return fetch(location.href,{method:'POST',body:data,credentials:'same-origin'}).catch(()=>{}).finally(()=>{saving=false})};
 exam.addEventListener('change',e=>{if(e.target.matches('input[type=radio]')){clearTimeout(saveTimer);saveTimer=setTimeout(save,350)}});
 exam.addEventListener('submit',()=>{submitting=true;const button=exam.querySelector('button[type=submit],button:not([type])');if(button)button.disabled=true});
 const tick=()=>{const left=Math.max(0,Math.ceil((deadline-Date.now())/1000));const minutes=Math.floor(left/60),seconds=left%60;timer.textContent='Time remaining: '+String(minutes).padStart(2,'0')+':'+String(seconds).padStart(2,'0');if(left<=0){timer.textContent='Time is up — saving your final answers…';clearTimeout(saveTimer);const finish=()=>{if(saving){window.setTimeout(finish,150);return;}submitting=true;exam.requestSubmit()};if(saving)finish();else save().finally(finish);return}window.setTimeout(tick,1000)};
 tick();
 window.addEventListener('beforeunload',e=>{if(!submitting&&exam.querySelector('input[type=radio]:checked')){e.preventDefault();e.returnValue='Your exam is in progress.'}});
}

// Role-based product preview on the public landing page.
const portalData={
 admin:{kicker:'ADMINISTRATOR OVERVIEW',title:'Good morning, school leader.',subtitle:"Here is what's happening across your school today.",labels:['ENROLLED STUDENTS',"TODAY'S ATTENDANCE",'FEES COLLECTED'],values:['1,248','96.8%','₦8.4m'],chart:'School performance',activity:'Recent activity',items:['New admission recorded','Attendance submitted','Term report prepared'],caption:'A clear command centre for school leadership, with a live view of people, learning and operations.'},
 teacher:{kicker:'TEACHER WORKSPACE',title:'Your classes, in focus.',subtitle:'Plan lessons, take attendance and follow student progress.',labels:['MY STUDENTS','CLASSES TODAY','WORK TO REVIEW'],values:['142','5','18'],chart:'Class progress',activity:'Your next actions',items:['JSS 2 Mathematics lesson','Mark attendance for SS 1','Review 18 assignments'],caption:'A practical teaching desk that keeps lesson delivery, classroom routines and assessment together.'},
 student:{kicker:'STUDENT PORTAL',title:'Ready for a great school day?',subtitle:'Your timetable, assignments and learning progress in one place.',labels:['MY SUBJECTS','TASKS DUE','LATEST RESULT'],values:['9','3','84%'],chart:'Learning progress',activity:'Your updates',items:['Mathematics assignment due','New lesson note published','Term result is available'],caption:'A calm, student-friendly space for learning materials, deadlines, exams and published results.'},
 parent:{kicker:'PARENT CONNECTION',title:'Stay close to their progress.',subtitle:'Keep up with attendance, school updates and important payments.',labels:['CHILDREN','ATTENDANCE','FEE STATUS'],values:['2','98%','Up to date'],chart:'Attendance history',activity:'School updates',items:['Attendance recorded today','New notice from the school','Term calendar updated'],caption:'A family portal that makes school communication and each child’s progress easier to follow.'}
};
document.querySelectorAll('[data-portal-tab]').forEach(btn=>btn.addEventListener('click',()=>{const key=btn.dataset.portalTab,data=portalData[key];if(!data)return;document.querySelectorAll('[data-portal-tab]').forEach(b=>b.classList.toggle('active',b===btn));const set=(id,value)=>{const el=document.getElementById(id);if(el)el.textContent=value};set('portal-kicker',data.kicker);set('portal-title',data.title);set('portal-subtitle',data.subtitle);set('chart-title',data.chart);set('activity-title',data.activity);set('portal-caption',data.caption);data.labels.forEach((v,i)=>set('metric-'+['one','two','three'][i]+'-label',v));data.values.forEach((v,i)=>set('metric-'+['one','two','three'][i],v));data.items.forEach((v,i)=>set('activity-'+['one','two','three'][i],v));const n=document.querySelector('.showcase-caption>span');if(n)n.textContent=String(Object.keys(portalData).indexOf(key)+1).padStart(2,'0')+' / 04';const mock=document.querySelector('.showcase-window');if(mock){mock.classList.remove('switching');void mock.offsetWidth;mock.classList.add('switching')}}));
// Subtle scroll reveals; content remains visible when motion is reduced or JS is unavailable.
if('IntersectionObserver' in window&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches){const reveal=document.querySelectorAll('.landing-journey,.landing-audience,.landing-section,.landing-cta,.product-showcase,.landing-metrics,.landing-strip');reveal.forEach(el=>el.setAttribute('data-reveal',''));const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target)}}),{threshold:.12});reveal.forEach(el=>observer.observe(el))}
})();
(()=>{'use strict';
const form=document.getElementById('websiteStudioForm');
if(!form||!window.ACEDRA_SCHOOL_WEBSITE_DRAFT)return;
const data=JSON.parse(JSON.stringify(window.ACEDRA_SCHOOL_WEBSITE_DRAFT));
let pageIndex=0,selectedSection=null;
const $=s=>document.querySelector(s),fields=$('#studioFields'),list=$('#studioSectionList'),pages=$('#studioPageList'),canvas=$('#studioCanvas');
const esc=value=>String(value??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const currentPage=()=>data.pages[pageIndex];
const validImage=value=>{try{const url=new URL(String(value||''),window.location.href);return ['https:','http:'].includes(url.protocol)?url.href:''}catch{return ''}};
const sectionTypes=['intro','features','quote','cta','gallery','contact'];
function sync(){
 data.theme=$('input[name=theme_choice]:checked')?.value||data.theme;
 data.primary=$('#brandPrimary').value;data.accent=$('#brandAccent').value;
 data.announcement=$('#siteAnnouncement').value;
 $('#websiteJson').value=JSON.stringify(data);
 renderPreview();
}
function field(label,key,value,full=false,kind='text'){
 const cls=full?'full':'';
 if(kind==='textarea')return '<label class="'+cls+'">'+label+'<textarea data-field="'+key+'">'+esc(value)+'</textarea></label>';
 if(kind==='section-type')return '<label class="'+cls+'">'+label+'<select data-field="'+key+'">'+sectionTypes.map(t=>'<option value="'+t+'" '+(t===value?'selected':'')+'>'+t.charAt(0).toUpperCase()+t.slice(1)+'</option>').join('')+'</select></label>';
 return '<label class="'+cls+'">'+label+'<input data-field="'+key+'" value="'+esc(value)+'"></label>';
}
function bindFields(model){
 fields.querySelectorAll('[data-field]').forEach(el=>{
  const update=()=>{model[el.dataset.field]=el.value;renderPreview()};
  el.addEventListener('input',update);el.addEventListener('change',update);
 });
}
function renderPreview(){
 const p=currentPage();
 $('#previewKicker').textContent=p.hero_kicker||'';
 $('#previewTitle').textContent=p.hero_title||'';
 $('#previewBody').textContent=p.hero_body||'';
 $('#previewButton').textContent=p.hero_cta||'';
 const heroImage=validImage(p.hero_image);
 $('#studioHero').style.setProperty('--preview-image',heroImage?'linear-gradient(90deg,#18223be0,#18223b60),url("'+heroImage.replace(/["\\]/g,'')+'")':'linear-gradient(120deg,#33445a,#9b8b78)');
 $('#studioHero').style.setProperty('--studio-accent',data.accent);
 ['heritage','modern','minimal','vibrant','prestige'].forEach(theme=>canvas.classList.toggle('theme-'+theme,theme===data.theme));
 const nav=$('#studioPreviewNavLinks');
 if(nav)nav.innerHTML=data.pages.map((page,i)=>'<span class="'+(i===pageIndex?'active':'')+'">'+esc(page.label)+'</span>').join('');
 $('#studioPreviewSections').innerHTML=(p.sections||[]).map(section=>{
  const img=validImage(section.image);
  return '<article class="studio-preview-block">'+(img?'<img src="'+esc(img)+'" alt="" loading="lazy">':'')+'<small>'+esc(section.eyebrow)+'</small><b>'+esc(section.title)+'</b><p>'+esc(section.body)+'</p></article>';
 }).join('');
 $('#studioCurrentPage').textContent=p.label;$('#editorPageTitle').textContent=selectedSection===null?p.label:'Edit section';
 $('#websiteJson').value=JSON.stringify(data);
}
function renderPageList(){
 pages.innerHTML=data.pages.map((p,i)=>'<div class="studio-page-row"><button type="button" class="studio-page-item '+(i===pageIndex?'active':'')+'" data-page-index="'+i+'">'+esc(p.label)+'</button><div><button type="button" aria-label="Move page up" data-page-up="'+i+'" '+(i===0?'disabled':'')+'>↑</button><button type="button" aria-label="Move page down" data-page-down="'+i+'" '+(i===data.pages.length-1?'disabled':'')+'>↓</button><button type="button" aria-label="Delete page" class="page-delete" data-page-delete="'+i+'" '+(data.pages.length===1?'disabled':'')+'>×</button></div></div>').join('');
 pages.querySelectorAll('[data-page-index]').forEach(button=>button.onclick=()=>{pageIndex=Number(button.dataset.pageIndex);selectedSection=null;render()});
 pages.querySelectorAll('[data-page-up],[data-page-down]').forEach(button=>button.onclick=()=>{
  const i=Number(button.dataset.pageUp??button.dataset.pageDown),next=i+(button.dataset.pageUp!==undefined?-1:1);
  if(next<0||next>=data.pages.length)return;
  [data.pages[i],data.pages[next]]=[data.pages[next],data.pages[i]];pageIndex=next;render();
 });
 pages.querySelectorAll('[data-page-delete]').forEach(button=>button.onclick=()=>{
  const i=Number(button.dataset.pageDelete);if(data.pages.length<2)return;
  if(!confirm('Delete the '+data.pages[i].label+' page? This cannot be undone after saving.'))return;
  data.pages.splice(i,1);pageIndex=Math.min(pageIndex,data.pages.length-1);selectedSection=null;render();
 });
}
function renderSectionList(){
 const p=currentPage();
 list.innerHTML=(p.sections||[]).map((section,i)=>'<div class="studio-section-row '+(selectedSection===i?'selected':'')+'"><button type="button" aria-label="Move section up" data-up="'+i+'" '+(i===0?'disabled':'')+'>↑</button><button type="button" aria-label="Move section down" data-down="'+i+'" '+(i===p.sections.length-1?'disabled':'')+'>↓</button><button type="button" class="section-select" data-edit="'+i+'">'+esc(section.type.toUpperCase())+' · '+esc(section.title)+'</button><button type="button" class="section-delete" aria-label="Delete section" data-del="'+i+'">×</button></div>').join('')||'<p class="muted">No sections yet. Add one to build out this page.</p>';
 list.querySelectorAll('[data-edit]').forEach(button=>button.onclick=()=>editSection(Number(button.dataset.edit)));
 list.querySelectorAll('[data-del]').forEach(button=>button.onclick=()=>{p.sections.splice(Number(button.dataset.del),1);selectedSection=null;render()});
 list.querySelectorAll('[data-up],[data-down]').forEach(button=>button.onclick=()=>{
  const i=Number(button.dataset.up??button.dataset.down),next=i+(button.dataset.up!==undefined?-1:1);
  if(next<0||next>=p.sections.length)return;
  [p.sections[i],p.sections[next]]=[p.sections[next],p.sections[i]];selectedSection=next;render();
 });
}
function editSection(index){
 selectedSection=index;const section=currentPage().sections[index];
 fields.innerHTML=field('Section eyebrow','eyebrow',section.eyebrow)+field('Section heading','title',section.title,true)+field('Section type','type',section.type,false,'section-type')+field('Section copy','body',section.body,true,'textarea')+field('Image URL (https://)','image',section.image,true);
 bindFields(section);renderSectionList();renderPreview();
}
function render(){
 const p=currentPage();selectedSection=null;
 renderPageList();renderSectionList();
 fields.innerHTML=field('Navigation label','label',p.label)+field('Hero eyebrow','hero_kicker',p.hero_kicker)+field('Main headline','hero_title',p.hero_title,true)+field('Introduction text','hero_body',p.hero_body,true,'textarea')+field('Hero image URL (https://)','hero_image',p.hero_image,true)+field('Button label','hero_cta',''+p.hero_cta)+field('Button destination','hero_cta_url',p.hero_cta_url,true);
 bindFields(p);renderPreview();
}
$('#addWebsitePage').onclick=()=>{
 if(data.pages.length>=20){alert('This school website already has the maximum of 20 pages.');return}
 const label=prompt('New page name (for example, Sports or Alumni):');if(!label)return;
 const slug=label.toLowerCase().trim().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'');
 if(!slug||data.pages.some(p=>p.slug===slug)){alert('Choose a different page name.');return}
 data.pages.push({slug,label:label.trim(),hero_kicker:'DISCOVER MORE',hero_title:label.trim(),hero_body:'Add an introduction for this page.',hero_image:'',hero_cta:'Contact us',hero_cta_url:'index.php?page=apply',sections:[]});
 pageIndex=data.pages.length-1;render();
};
$('#studioAddSection').onclick=()=>{
 const p=currentPage();if(p.sections.length>=16){alert('This page already has the maximum of 16 sections.');return}
 const type=prompt('Section type: intro, features, quote, cta, gallery or contact','intro');
 if(!sectionTypes.includes(type||''))return;
 p.sections.push({type,eyebrow:'A CLOSER LOOK',title:'Add your section heading',body:'Write the story you want visitors to discover.',image:''});
 render();editSection(p.sections.length-1);
};
['brandPrimary','brandAccent','siteAnnouncement'].forEach(id=>$('#'+id).addEventListener('input',sync));
document.querySelectorAll('input[name=theme_choice]').forEach(el=>el.addEventListener('change',sync));
document.querySelectorAll('[data-device]').forEach(button=>button.onclick=()=>{
 document.querySelectorAll('[data-device]').forEach(item=>item.classList.toggle('active',item===button));
 canvas.classList.remove('device-tablet','device-mobile');
 if(button.dataset.device!=='desktop')canvas.classList.add('device-'+button.dataset.device);
});
form.addEventListener('submit',sync);render();
})();



/* ACEDRA practice session: server deadline, resilient autosave and local recovery. */
const practiceForm=document.getElementById('practiceExamForm'),practiceTimer=document.getElementById('practiceTimer');
if(practiceForm&&practiceTimer){
 const sessionField=practiceForm.querySelector('input[name="session_id"]');
 const sessionId=sessionField?sessionField.value:'0',storageKey='acedra-practice-'+sessionId;
 let saving=false,finishing=false,saveQueue=Promise.resolve(),saveDelay=null;
 const collect=()=>{const answers={};practiceForm.querySelectorAll('input[type=radio]:checked').forEach(input=>{const m=input.name.match(/^answers\[(\d+)\]$/);if(m)answers[m[1]]=input.value});return answers};
 const restore=()=>{try{const saved=JSON.parse(localStorage.getItem(storageKey)||'{}');Object.entries(saved).forEach(([id,value])=>{const input=practiceForm.querySelector('input[name="answers['+id+']"][value="'+value+'"]');if(input)input.checked=true})}catch(e){}};
 const save=()=>{if(saving||finishing)return saveQueue;const answers=collect();try{localStorage.setItem(storageKey,JSON.stringify(answers))}catch(e){}const data=new FormData(practiceForm);data.set('action','practice_save');saving=true;saveQueue=saveQueue.then(()=>fetch(location.href,{method:'POST',body:data,credentials:'same-origin'})).then(r=>{if(!r.ok)throw new Error('offline')}).catch(()=>{const status=document.getElementById('practiceSaveStatus');if(status)status.textContent='Offline - Saved Locally';}).finally(()=>{saving=false});return saveQueue};
 restore();
 practiceForm.addEventListener('change',e=>{if(e.target.matches('input[type=radio]')){const status=document.getElementById('practiceSaveStatus');if(status)status.textContent='Saving answers…';clearTimeout(saveDelay);saveDelay=setTimeout(()=>save().then(()=>{if(status)status.textContent=navigator.onLine?'All answers saved':'Offline - Saved Locally'}),180)}});
 window.addEventListener('online',()=>save());
 const deadline=Number(practiceTimer.dataset.deadline||0)*1000;
 const tick=()=>{const left=Math.max(0,Math.ceil((deadline-Date.now())/1000));practiceTimer.textContent=Math.floor(left/60)+':'+String(left%60).padStart(2,'0')+' remaining';if(left>0){setTimeout(tick,1000);return}if(!finishing){clearTimeout(saveDelay);save();finishing=true;practiceTimer.textContent='Time is up — submitting saved answers';saveQueue.finally(()=>practiceForm.requestSubmit())}};
 practiceForm.addEventListener('submit',()=>{finishing=true;try{localStorage.removeItem(storageKey)}catch(e){}});
 const status=document.createElement('p');status.id='practiceSaveStatus';status.className='muted';status.textContent='Answers save automatically';practiceForm.prepend(status);
 tick();
}


/* Exact-eight subject selection guard for ACEDRA Practice Centre. */
const practiceSubjectForm=document.getElementById('practiceSubjectForm');
if(practiceSubjectForm){
 const boxes=[...practiceSubjectForm.querySelectorAll('input[name="subject_ids[]"]')],counter=document.getElementById('practiceSubjectCount'),start=document.getElementById('practiceStartButton');
 const update=()=>{const count=boxes.filter(box=>box.checked).length;if(counter)counter.textContent=count+'/8 selected';if(start)start.disabled=count!==8;if(counter){counter.classList.toggle('pill',true);counter.setAttribute('aria-live','polite');counter.title=count>8?'Select no more than eight subjects':''}};
 boxes.forEach(box=>box.addEventListener('change',update));update();
 practiceSubjectForm.addEventListener('submit',event=>{const count=boxes.filter(box=>box.checked).length;if(count!==8){event.preventDefault();if(counter)counter.textContent='Please select exactly 8 subjects ('+count+'/8)'}});
}


/* Offline answer cache for live examination rooms. Server remains authoritative for deadlines. */
const roomForm=document.getElementById('roomExamForm');
if(roomForm){
 const memberField=roomForm.querySelector('input[name="member_id"]'),memberId=memberField?memberField.value:'0',roomKey='acedra-live-room-'+memberId;
 let syncBusy=false;
 const getAnswers=()=>{const answers={};roomForm.querySelectorAll('input[type=radio]:checked').forEach(input=>{const m=input.name.match(/^answers\[(\d+)\]$/);if(m)answers[m[1]]=input.value});return answers};
 const cacheAnswers=()=>{try{localStorage.setItem(roomKey,JSON.stringify(getAnswers()))}catch(e){}};
 const restoreAnswers=()=>{try{const saved=JSON.parse(localStorage.getItem(roomKey)||'{}');Object.entries(saved).forEach(([id,value])=>{const input=roomForm.querySelector('input[name="answers['+id+']"][value="'+value+'"]');if(input)input.checked=true})}catch(e){}};
 const status=document.createElement('p');status.id='roomOfflineStatus';status.className='muted';status.textContent=navigator.onLine?'Answers save automatically':'Offline - Saved Locally';roomForm.prepend(status);
 const sync=()=>{if(!navigator.onLine||syncBusy)return;cacheAnswers();syncBusy=true;const data=new FormData(roomForm);data.set('action','room_save');fetch(location.href,{method:'POST',body:data,credentials:'same-origin'}).then(response=>{if(!response.ok)throw new Error('sync failed');status.textContent='All answers saved'}).catch(()=>{status.textContent='Offline - Saved Locally'}).finally(()=>{syncBusy=false})};
 restoreAnswers();
 roomForm.addEventListener('change',event=>{if(event.target.matches('input[type=radio]')){cacheAnswers();status.textContent=navigator.onLine?'Saving answers…':'Offline - Saved Locally';if(navigator.onLine)sync()}});
 window.addEventListener('online',sync);
 window.addEventListener('offline',()=>{status.textContent='Offline - Saved Locally'});
 roomForm.addEventListener('submit',()=>{cacheAnswers();try{localStorage.removeItem(roomKey)}catch(e){}});
 document.addEventListener('visibilitychange',()=>{if(document.visibilityState==='hidden')cacheAnswers()});
}


document.querySelectorAll('[data-copy-code]').forEach(button=>button.addEventListener('click',async()=>{const code=button.dataset.copyCode||'';try{await navigator.clipboard.writeText(code);button.textContent='Copied';}catch(e){button.textContent=code;}}));

(()=>{'use strict';const root=document.querySelector('.super-dashboard');if(!root)return;
const collapse=document.getElementById('sdCollapse');collapse?.addEventListener('click',()=>{root.classList.toggle('is-collapsed');localStorage.setItem('acedra-super-sidebar',root.classList.contains('is-collapsed')?'collapsed':'expanded')});if(localStorage.getItem('acedra-super-sidebar')==='collapsed')root.classList.add('is-collapsed');
const theme=document.getElementById('sdTheme');if(localStorage.getItem('acedra-super-theme')==='dark')root.classList.add('dark');theme?.addEventListener('click',()=>{root.classList.toggle('dark');localStorage.setItem('acedra-super-theme',root.classList.contains('dark')?'dark':'light');theme.textContent=root.classList.contains('dark')?'☀':'◐'});
const bell=document.getElementById('sdBell'),wrap=document.querySelector('.sd-notice-wrap');bell?.addEventListener('click',()=>{wrap.classList.toggle('open');bell.classList.remove('shake')});document.addEventListener('click',e=>{if(wrap&&!wrap.contains(e.target))wrap.classList.remove('open')});if(bell&&bell.dataset.hasNotice==='1'){bell.classList.add('shake');setTimeout(()=>bell.classList.remove('shake'),350)}
const search=document.getElementById('sdSearch'),results=document.getElementById('sdSearchResults');let searchTimer=null,searchController=null;const escapeHtml=value=>String(value??'').replace(/[&<>"']/g,ch=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]));const closeSearch=()=>{if(results){results.hidden=true;search?.setAttribute('aria-expanded','false')}};
search?.addEventListener('input',()=>{const q=search.value.trim();clearTimeout(searchTimer);document.querySelectorAll('[data-school-row]').forEach(row=>row.hidden=q.length>0&&!row.innerText.toLowerCase().includes(q.toLowerCase()));if(q.length<2){closeSearch();return}searchTimer=setTimeout(async()=>{try{searchController?.abort();searchController=new AbortController();const response=await fetch(search.dataset.searchUrl+'&q='+encodeURIComponent(q),{credentials:'same-origin',headers:{Accept:'application/json'},signal:searchController.signal});if(!response.ok)throw new Error('Search failed');const data=await response.json();let html='';if(data.schools?.length){html+='<div class="sd-search-group">Schools</div>'+data.schools.map(s=>'<a class="sd-search-result" href="'+escapeHtml(search.dataset.schoolsUrl)+'"><b>'+escapeHtml(s.name)+'</b><small>'+escapeHtml(s.slug)+' · '+escapeHtml(s.status)+'</small></a>').join('')}if(data.students?.length){html+='<div class="sd-search-group">Students</div>'+data.students.map(s=>'<div class="sd-search-result"><b>'+escapeHtml(s.first_name+' '+s.last_name)+'</b><small>'+escapeHtml(s.admission_no)+' · '+escapeHtml(s.school_name)+' · '+escapeHtml(s.class_name)+'</small></div>').join('')}results.innerHTML=html||'<div class="sd-search-empty">No schools or students matched your search.</div>';results.hidden=false;search.setAttribute('aria-expanded','true')}catch(error){if(error.name!=='AbortError'){results.innerHTML='<div class="sd-search-empty">Search is temporarily unavailable.</div>';results.hidden=false;search.setAttribute('aria-expanded','true')}}},220)});
document.addEventListener('click',event=>{if(results&&!results.parentElement.contains(event.target))closeSearch()});document.addEventListener('keydown',event=>{if(event.key==='Escape')closeSearch()});
document.querySelectorAll('[data-count]').forEach(el=>{const n=Number(el.dataset.count||0),start=performance.now();function step(now){const p=Math.min(1,(now-start)/1000);el.textContent=new Intl.NumberFormat('en-NG').format(Math.round(n*(1-Math.pow(1-p,3))));if(p<1)requestAnimationFrame(step)}requestAnimationFrame(step)});
const detail=document.getElementById('sdDetail'),closeDetail=()=>{if(detail)detail.hidden=true};document.getElementById('sdDetailClose')?.addEventListener('click',closeDetail);detail?.addEventListener('click',e=>{if(e.target===detail)closeDetail()});document.addEventListener('keydown',e=>{if(e.key==='Escape')closeDetail()});document.querySelectorAll('[data-school-row]').forEach(row=>row.addEventListener('click',e=>{if(e.target.closest('a,button,form')||!detail)return;document.getElementById('sdDetailTitle').textContent=row.dataset.schoolName||'School';document.getElementById('sdDetailSlug').textContent=row.dataset.schoolSlug||'';document.getElementById('sdDetailStudents').textContent=row.dataset.schoolStudents||'0';document.getElementById('sdDetailStatus').textContent=row.dataset.schoolStatus||'—';document.getElementById('sdDetailLast').textContent=row.dataset.schoolLast||'—';document.getElementById('sdDetailLogo').textContent=(row.dataset.schoolName||'A').slice(0,1).toUpperCase();detail.hidden=false}));
document.querySelector('[data-export]')?.addEventListener('click',()=>{const rows=[['School','Students','Plan','Status','Last Active'],...Array.from(document.querySelectorAll('[data-school-row]')).map(row=>Array.from(row.querySelectorAll('[data-col]')).map(cell=>cell.innerText.trim()))];const csv=rows.map(row=>row.map(v=>'"'+String(v).replace(/"/g,'""')+'"').join(',')).join('\n');const blob=new Blob([csv],{type:'text/csv;charset=utf-8'}),href=URL.createObjectURL(blob),a=document.createElement('a');a.href=href;a.download='acedra-schools-report.csv';a.click();URL.revokeObjectURL(href)});
})();
