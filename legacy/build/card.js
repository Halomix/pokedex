const {chromium}=require('/opt/node22/lib/node_modules/playwright');
(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1440,height:1100}});
await p.goto('file://'+process.argv[2]+'#people');await p.waitForTimeout(500);
await p.locator('#app').locator('article').first().screenshot({path:process.argv[3]});await b.close();})();
