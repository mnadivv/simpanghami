const fs = require('node:fs'),vm=require('node:vm'),assert=require('node:assert/strict');
const src=fs.readFileSync('public/simpanghami/studio.js','utf8');
function el(props={}){
 const classes=new Set(),attrs={},events={};
 return {hidden:true, textContent:'', classList:{toggle(k,b){b?classes.add(k):classes.delete(k)},contains:k=>classes.has(k)},setAttribute(k,v){attrs[k]=v},getAttribute:k=>attrs[k],addEventListener(k,f){events[k]=f},fire(k,e={}){events[k]?.(e)},...props};
}
const focus=el(),large=el(),radio=[el({name:'choice',checked:false}),el({name:'choice',checked:false}),el({name:'proof',checked:false})], note=el(),btn=el({disabled:false});
const form=el({dataset:{},querySelectorAll:()=>radio,querySelector:s=>s.includes('status')?note:btn,checkValidity:()=>radio.some(x=>x.name==='choice'&&x.checked)&&radio[2].checked});
const reading=el({querySelector:s=>s.includes('large')?large:focus});
const pass=el({type:'password'}),toggle=el({getAttribute:k=>k==='aria-controls'?'password':undefined});
const mistakes=el(),expand=el(),controls=el(),empty=el(),q=[el({dataset:{correct:'yes'},hidden:false,open:false}),el({dataset:{correct:'no'},hidden:false,open:false})];
const review=el({querySelector:s=>({'.review-controls':controls,'[data-mistakes]':mistakes,'[data-expand]':expand,'[data-review-empty]':empty}[s]),querySelectorAll:()=>q});
const store={},windowEvents={};
let feedback=vm.runInNewContext(src,{
 document:{querySelector:s=>s==='[data-reading]'?reading:review,querySelectorAll:s=>s==='form[data-answer]'?[form]:[toggle],getElementById:()=>pass},
 localStorage:{getItem:k=>store[k],setItem:(k,v)=>store[k]=v},
 window:{addEventListener:(k,f)=>windowEvents[k]=f}
});
assert.equal(note.textContent,'0 dari 2 bagian terisi');
radio[0].checked=true;form.fire('change');assert.equal(note.textContent,'1 dari 2 bagian terisi');
radio[2].checked=true;form.fire('change');assert.equal(note.textContent,'✓ Siap disimpan');
form.fire('submit');assert.equal(btn.disabled,true);
let prevented=false;form.fire('submit',{preventDefault:()=>prevented=true});assert(prevented);
windowEvents.pageshow();assert.equal(btn.disabled,false);
large.fire('click');assert(reading.classList.contains('large-reading'));assert.equal(store['sh-reader-large'],'1');
focus.fire('click');assert(reading.classList.contains('focus-reading'));focus.fire('click');assert(!reading.classList.contains('focus-reading'));
toggle.fire('click');assert.equal(pass.type,'text');toggle.fire('click');assert.equal(pass.type,'password');
mistakes.fire('click');assert.equal(q[0].hidden,true);assert.equal(q[1].hidden,false);
expand.fire('click');assert.equal(q[1].open,true);expand.fire('click');assert.equal(q[1].open,false);
mistakes.fire('click');assert.equal(q[0].hidden,false);
console.log('PASS: form readiness, submit lock, page restore, reading preferences, password visibility, report filter and expand');
