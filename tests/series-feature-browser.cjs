'use strict';
const {chromium}=require('playwright');
const assert=require('node:assert/strict');
const fs=require('node:fs');
(async()=>{
  const browser=await chromium.launch({headless:true,executablePath:process.env.CHROMIUM_PATH||undefined,args:['--no-sandbox']});
  try{
    const page=await browser.newPage();
    // Placeholder assets preserve image proportions without network requests.
    await page.route('https://example.com/**',route=>route.fulfill({
      contentType:'image/svg+xml',body:'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 900 400"><rect width="900" height="400" fill="#34515b"/></svg>'
    }));
    await page.setViewportSize({width:1280,height:900});
    await page.setContent(fs.readFileSync(process.argv[2],'utf8'));
    await page.locator('.mfsf').first().waitFor();
    const getColumns=()=>page.locator('.mfsf-columns').first().evaluate(e=>e.getBoundingClientRect().width>0&&getComputedStyle(e).gridTemplateColumns.split(' ').length);
    assert.equal(await getColumns(),2,'Desktop has two columns');
    assert.equal(await page.locator('.mfsf-layout-overlay .mfsf-backdrop').count(),1,'One overlay backdrop');
    for(const width of [390,320]){
      await page.setViewportSize({width,height:844});
      assert.equal(await getColumns(),1,'Mobile stacks the columns');
      const overflow=await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth+1);
      assert.equal(overflow,false,'No mobile horizontal overflow at '+width);
    }
    console.log('Series Feature responsive checks passed.');
  }finally{await browser.close();}
})().catch(e=>{console.error(e);process.exit(1);});
