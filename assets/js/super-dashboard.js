(()=>{'use strict';
const root=document.querySelector('.sd-dashboard');if(!root)return;
const $=(s,r=document)=>r.querySelector(s),$$=(s,r=document)=>[...r.querySelectorAll(s)];
const modal=$('#sdSchoolModal'),drawer=$('#sdSchoolDrawer'),toast=$('#sdToast');
let toastTimer=0,activeSchool=null;
function showToast(message){if(!toast)return;toast.textContent=message;toast.classList.add('show');clearTimeout(toastTimer);toastTimer=setTimeout(()=>toast.classList.remove('show'),4000)}
function openModal(){if(!modal)return;modal.hidden=false;document.body.style.overflow='hidden';const first=$('input[name=name]',modal);setTimeout(()=>first?.focus(),40)}
function closeModal(){if(!modal)return;modal.hidden=true;document.body.style.overflow=''}
$$('[data-open-school]').forEach(b=>b.addEventListener('click',openModal));
$$('[data-close-school]').forEach(b=>b.addEventListener('click',closeModal));
modal?.addEventListener('click',e=>{if(e.target===modal)e.preventDefault()});
const form=$('#sdSchoolForm');form?.addEventListener('submit',e=>{if(!form.reportValidity()){e.preventDefault();showToast('Please complete the required school and administrator fields.');return}const pass=$('input[name=admin_password]',form);if(pass&&pass.value.length<12){e.preventDefault();pass.setCustomValidity('Use at least 12 characters.');pass.reportValidity();pass.addEventListener('input',()=>pass.setCustomValidity(''),{once:true})}});
const filter=$('#sdSchoolFilter'),status=$('#sdStatusFilter');
function filterRows(){const q=(filter?.value||'').trim().toLowerCase(),st=status?.value||'';$$('[data-school-row]').forEach(row=>{row.hidden=!!((q&&!row.dataset.schoolName.toLowerCase().includes(q)&&!row.dataset.schoolSlug.toLowerCase().includes(q))||(st&&row.dataset.schoolStatus!==st))})}
filter?.addEventListener('input',filterRows);status?.addEventListener('change',filterRows);
function setDrawerTab(tab){$$('[data-tab]',drawer).forEach(b=>b.classList.toggle('active',b.dataset.tab===tab));const content=$('#sdDrawerContent');if(!content||!activeSchool)return;const d=activeSchool.dataset;const stats='<div class="sd-drawer-stats"><div><small>Students</small><b>'+d.schoolStudents+'</b></div><div><small>Teachers</small><b>'+d.schoolTeachers+'</b></div><div><small>CBT attempts</small><b>'+d.schoolExams+'</b></div></div>';
if(tab==='overview')content.innerHTML=stats+'<p>'+escapeHtml(d.schoolLocation)+'</p><p class="sd-muted">Joined '+escapeHtml(d.schoolCreated)+'</p><a class="sd-button sd-secondary" href="'+escapeHtml($('#sdSchoolManagementUrl')?.value||'index.php?page=schools')+'">Open school management</a>';
if(tab==='students')content.innerHTML='<div class="sd-drawer-stats"><div><small>Enrolled students</small><b>'+d.schoolStudents+'</b></div></div><p class="sd-muted">Student records are available in the school management area.</p>';
if(tab==='exams')content.innerHTML='<div class="sd-drawer-stats"><div><small>All CBT attempts</small><b>'+d.schoolExams+'</b></div></div><p class="sd-muted">Attempt totals include recorded CBT attempts for this school.</p>';
if(tab==='contact')content.innerHTML='<p><b>School email</b><br>'+escapeHtml(d.schoolEmail||'Not provided')+'</p><p><b>Phone</b><br>'+escapeHtml(d.schoolPhone||'Not provided')+'</p><p><b>Address</b><br>'+escapeHtml(d.schoolLocation)+'</p>';
}
function escapeHtml(v){return String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}
function openDrawer(row){activeSchool=row;const d=row.dataset;$('#sdDrawerTitle').textContent=d.schoolName;$('#sdDrawerSlug').textContent=d.schoolSlug;$('#sdDrawerLogo').textContent=(d.schoolName||'A').slice(0,1).toUpperCase();$('#sdDrawerStatus').textContent=d.schoolStatus;$('#sdDrawerStatus').className='sd-pill '+d.schoolStatus;drawer.hidden=false;document.body.style.overflow='hidden';setDrawerTab('overview')}
$$('[data-school-row]').forEach(row=>{row.addEventListener('click',e=>{if(e.target.closest('a,button,form')){if(e.target.closest('.sd-view-row'))openDrawer(row);return}openDrawer(row)})});
$$('[data-close-drawer]').forEach(b=>b.addEventListener('click',()=>{drawer.hidden=true;document.body.style.overflow=''}));
drawer?.addEventListener('click',e=>{if(e.target===drawer){drawer.hidden=true;document.body.style.overflow=''}});
$$('[data-tab]',drawer||document).forEach(b=>b.addEventListener('click',()=>setDrawerTab(b.dataset.tab)));
document.addEventListener('keydown',e=>{if(e.key==='Escape'){if(modal&&!modal.hidden)closeModal();if(drawer&&!drawer.hidden){drawer.hidden=true;document.body.style.overflow=''}}});
$('#sdSchoolCreateForm')?.addEventListener('submit',()=>showToast('Creating school workspace…'));
$('[data-export]')?.addEventListener('click',()=>{const table=$('.sd-recent-schools table');if(!table){showToast('No school records to export yet.');return}const rows=$$('tr',table).filter(r=>!r.hidden).map(tr=>$$('th,td',tr).slice(0,6).map(cell=>cell.innerText.trim()));const csv=rows.map(row=>row.map(v=>'"'+String(v).replace(/"/g,'""')+'"').join(',')).join('\r\n');const blob=new Blob(['\ufeff'+csv],{type:'text/csv;charset=utf-8'}),href=URL.createObjectURL(blob),a=document.createElement('a');a.href=href;a.download='acedra-platform-schools-'+new Date().toISOString().slice(0,10)+'.csv';document.body.appendChild(a);a.click();a.remove();URL.revokeObjectURL(href);showToast('School report exported.')});
$$('[data-period]').forEach(b=>b.addEventListener('click',()=>{ $$('[data-period]').forEach(x=>x.classList.toggle('active',x===b));showToast('Showing verified totals for the current dashboard view. The date selector is a visual filter only at this stage.')}));
if(location.search.includes('created=1'))showToast('School created successfully.');
})();