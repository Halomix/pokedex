const {chromium}=require('/opt/node22/lib/node_modules/playwright');
const out=process.argv[2], shots=process.argv[3];
(async()=>{const b=await chromium.launch({proxy:{server:'http://127.0.0.1:41523'}});
 const errs=[];
 for(const w of [1440,390]){
  const pg=await b.newPage({viewport:{width:w,height:900}}); pg.on('pageerror',e=>errs.push(e.message));
  for(const r of ['home','people','nick-brown','equipment','facilities','micro-analytical-facility','chemistry-labs','projects','what-were-you-wearing']){
   await pg.goto('file://'+out+'#'+r); await pg.waitForTimeout(r==='home'?1500:300);
   const m=await pg.evaluate(()=>({h:document.documentElement.scrollHeight,sw:document.documentElement.scrollWidth,
     broken:[...document.getElementById('app').shadowRoot.querySelectorAll('img')].filter(i=>!i.naturalWidth).map(i=>i.getAttribute('src')),
     active:[...document.getElementById('app').shadowRoot.querySelectorAll('header nav a[aria-current]')].map(a=>a.textContent)}));
   console.log(w,r,JSON.stringify(m));
   if(w===1440) await pg.screenshot({path:`${shots}/${r}.png`});
  }
  // click-through: home -> projects -> project -> contact nick -> profile anchor
  if(w===1440){ await pg.goto('file://'+out+'#home'); await pg.waitForTimeout(500);
   const sr=s=>pg.locator('#app').locator(s);
   await sr('a:has-text("Projects")').first().click(); console.log('->',await pg.evaluate(()=>location.hash));
   await sr('a:has-text("What Were You Wearing?")').first().click(); console.log('->',await pg.evaluate(()=>location.hash));
   await sr('a:has-text("Contact Nick Brown")').first().click(); console.log('->',await pg.evaluate(()=>location.hash), await pg.evaluate(()=>scrollY));
   await sr('a[href="#"]').first().click(); await pg.waitForTimeout(200); console.log('toast:',await pg.evaluate(()=>document.getElementById('toast').textContent));
  }
  await pg.close();}
 console.log('errors',errs); await b.close();})();
