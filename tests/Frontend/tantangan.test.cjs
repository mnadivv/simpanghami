const assert=require('assert'),vm=require('vm'),fs=require('fs');
let els=[];
const root={appendChild:e=>els.push(e),replaceChildren:()=>els=[]};
vm.runInNewContext(fs.readFileSync('public/simpanghami/tantangan11.js','utf8'),{document:{querySelector:s=>s==="[data-sh10]"?root:null,createElement:tag=>({tag,setAttribute(){},focus(){},addEventListener(k,f){this.click=f}})}});
const click=n=>els.filter(e=>e.tag==='button')[n].click(),txt=()=>els.map(e=>e.textContent).join(' ');
for(let n=0;n<1728;n++){
 click(0);
 let x=n,ok=0,follow=0,wrong=0;
 for(let i=0;i<3;i++){
 const a=x%3,b=Math.floor(x/3)%2,c=Math.floor(x/6)%2;
 x=Math.floor(x/12);
 click(a);click(b);
 const right=a===[1,2,0][i];
 assert.equal(txt().includes('Keputusan tepat'),right);
 assert.equal(els.some(e=>e.className==='sh10-tip'),!right||!!b);
 ok+=right;wrong+=!right&&!b;
 click(c);
 follow+=c===[0,1,1][i];click(0)
 }
 assert(txt().includes(ok+' dari 3 keputusan awal tepat. '+follow+' dari 3 pertanyaan'));
 assert.equal(txt().includes('Kamu yakin saat'),!!wrong);
 assert.equal(txt().includes('Keenam'),ok+follow===6)
}
console.log('1728 OK')
