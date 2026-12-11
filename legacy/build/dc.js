const {chromium}=require('/opt/node22/lib/node_modules/playwright');const fs=require('fs');
(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:400,height:900}});
const f=process.argv[2];fs.writeFileSync(f+'.tmp.html',fs.readFileSync(f,'utf8').replace('<script src="./support.js"></script>',''));
await p.goto('file://'+f+'.tmp.html');await p.waitForTimeout(300);
console.log(await p.evaluate(()=>document.querySelector('article').getBoundingClientRect().bottom));await b.close();})();
