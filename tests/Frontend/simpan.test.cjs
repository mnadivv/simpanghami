const assert=require('assert'),vm=require('vm'),fs=require('fs');
const el=()=>({children:[],addEventListener(k,f){this.click=f},setAttribute(){},focus(){},replaceChildren(){this.children=[]},appendChild(e){this.children.push(e)},get lastElementChild(){return this.children.at(-1)}});
let root=el(),hist=el(),sent=[];
hist.dataset={history:'[]',url:'/save',token:'test'};
const fetch=async(u,o)=>{sent.push(JSON.parse(o.body));if(sent.length===1)throw Error();return {ok:true,json:async()=>({rows:[{when:'x',initial:3,follow:3,errors:0},{when:'y',initial:1,follow:2,errors:1}]})}};
vm.runInNewContext(fs.readFileSync('public/simpanghami/tantangan11.js','utf8'),{document:{querySelector:s=>s==='[data-sh10]'?root:hist,createElement:tag=>({...el(),tag})},fetch,crypto:require('crypto').webcrypto,AbortController,clearTimeout,setTimeout});
const btn=n=>root.children.filter(e=>e.tag==='button')[n];
(async()=>{
 btn(0).click();
 for(let i of [1,2,0]){btn(i).click();btn(0).click();btn(i===1?0:1).click();btn(0).click()}
 await btn(0).click();assert(!btn(0).disabled);await btn(0).click();assert(btn(0).disabled);
 assert.deepStrictEqual(sent[0],sent[1]);assert.deepStrictEqual(sent[1].answers.map(a=>a.choice),[1,2,0]);assert(hist.children.some(e=>e.textContent.includes('naik 3')));
 btn(1).click();assert(!btn(0).disabled);console.log('retry and history OK')
})();
