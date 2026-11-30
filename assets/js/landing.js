(()=>{'use strict';
const menu=document.querySelector('.al-menu'),nav=document.querySelector('.al-nav');
if(menu&&nav)menu.addEventListener('click',()=>{const open=nav.classList.toggle('menu-open');menu.setAttribute('aria-expanded',open?'true':'false')});
if(nav)nav.querySelectorAll('.al-links a').forEach(a=>a.addEventListener('click',()=>{nav.classList.remove('menu-open');menu?.setAttribute('aria-expanded','false')}));
const bank={
 mathematics:[
  ['What is 15% of 200?',['20','25','30','35'],2],
  ['Solve: 3x + 5 = 20. What is x?',['3','5','6','8'],1],
  ['What is the area of a rectangle of length 8 cm and width 5 cm?',['13 cm²','26 cm²','40 cm²','80 cm²'],2],
  ['Simplify 2/3 + 1/6.',['1/2','5/6','1','3/4'],1],
  ['What is the value of 7² − 4²?',['9','21','33','45'],2]
 ],
 biology:[
  ['Which organelle is the main site of photosynthesis?',['Mitochondrion','Chloroplast','Ribosome','Nucleus'],1],
  ['What is the basic structural unit of life?',['Tissue','Organ','Cell','System'],2],
  ['Which blood cells help defend the body against infection?',['Red blood cells','White blood cells','Platelets','Plasma'],1],
  ['Which gas is released during photosynthesis?',['Carbon dioxide','Nitrogen','Oxygen','Hydrogen'],2],
  ['The male reproductive part of a flower is the:',['Stigma','Ovary','Stamen','Sepal'],2]
 ],
 english:[
  ['Choose the correctly spelt word.',['Accomodation','Accommodation','Acommodation','Acomodation'],1],
  ['What is the plural of “criterion”?',['Criterions','Criteria','Criterias','Criterion'],1],
  ['Identify the adjective: “The bright student answered.”',['student','answered','bright','the'],2],
  ['Which word is closest in meaning to “brief”?',['Lengthy','Concise','Complex','Unclear'],1],
  ['Choose the correct sentence.',['She have gone home.','She has gone home.','She gone has home.','She having gone home.'],1]
 ],
 chemistry:[
  ['What is the chemical symbol for sodium?',['S','So','Na','N'],2],
  ['A solution with pH 3 is:',['Acidic','Neutral','Alkaline','Saturated'],0],
  ['Which particle has a negative charge?',['Proton','Neutron','Electron','Nucleus'],2],
  ['What is the formula for water?',['CO₂','H₂O','O₂','NaCl'],1],
  ['Which gas is commonly used in fire extinguishers?',['Oxygen','Hydrogen','Carbon dioxide','Chlorine'],2]
 ],
 physics:[
  ['What is the SI unit of force?',['Joule','Watt','Newton','Pascal'],2],
  ['Speed is calculated as:',['Distance × time','Distance ÷ time','Time ÷ distance','Mass × acceleration'],1],
  ['Which instrument measures electric current?',['Voltmeter','Ammeter','Barometer','Thermometer'],1],
  ['The image formed by a plane mirror is:',['Real and inverted','Virtual and upright','Real and enlarged','Virtual and inverted'],1],
  ['What is the approximate acceleration due to gravity on Earth?',['4.9 m/s²','9.8 m/s²','15 m/s²','20 m/s²'],1]
 ]
};
const start=document.getElementById('quizStart'),run=document.getElementById('quizRun'),result=document.getElementById('quizResult');
const subject=document.getElementById('quizSubject'),begin=document.getElementById('quizBegin'),question=document.getElementById('quizQuestion'),options=document.getElementById('quizOptions'),next=document.getElementById('quizNext'),progress=document.getElementById('quizProgress'),clock=document.getElementById('quizClock'),track=document.getElementById('quizTrack'),score=document.getElementById('quizScore'),message=document.getElementById('quizMessage'),again=document.getElementById('quizAgain');
let questions=[],index=0,points=0,selected=null,seconds=300,interval=null,finished=false;
const render=()=>{
 const q=questions[index];selected=null;progress.textContent='Question '+(index+1)+' of 5';track.style.width=((index)/5*100)+'%';question.textContent=q[0];options.innerHTML='';
 q[1].forEach((answer,i)=>{const button=document.createElement('button');button.type='button';button.className='al-quiz-option';const letter=document.createElement('b');letter.textContent=String.fromCharCode(65+i);const label=document.createElement('span');label.textContent=answer;button.append(letter,label);button.addEventListener('click',()=>{selected=i;options.querySelectorAll('button').forEach(el=>el.classList.remove('selected'));button.classList.add('selected');next.disabled=false});options.append(button)});
 next.textContent=index===4?'Submit answers':'Next question';next.disabled=true;
};
const finish=()=>{if(finished)return;finished=true;clearInterval(interval);run.hidden=true;result.hidden=false;score.textContent=points+' / 5';track.style.width='100%';message.textContent=points>=4?'Excellent work. Keep practising and reviewing explanations.':points>=3?'Good effort. A little more practice will strengthen your confidence.':'Keep learning. Try another practice round and review the topics you missed.'};
begin?.addEventListener('click',()=>{questions=bank[subject.value]||bank.mathematics;index=0;points=0;seconds=300;finished=false;start.hidden=true;result.hidden=true;run.hidden=false;render();clearInterval(interval);interval=setInterval(()=>{seconds=Math.max(0,seconds-1);clock.textContent=String(Math.floor(seconds/60)).padStart(2,'0')+':'+String(seconds%60).padStart(2,'0');if(seconds===0)finish()},1000)});
next?.addEventListener('click',()=>{if(selected===null)return;if(selected===questions[index][2])points++;index++;if(index>=questions.length)finish();else render()});
again?.addEventListener('click',()=>{result.hidden=true;run.hidden=true;start.hidden=false;clock.textContent='05:00'});
})();
