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
    // Reproduce native block background styling on the actual rendered markup.
    await page.evaluate(()=>{
      const plain=document.querySelector('.mfsf');
      const colored=plain.cloneNode(true);
      colored.id='colored-feature';
      colored.classList.add('has-background');
      colored.style.backgroundColor='#312e81';
      document.body.append(colored);
      const artwork=colored.cloneNode(true);
      artwork.id='colored-artwork-feature';
      artwork.querySelector('.mfsf-region-left').replaceChildren(
        artwork.querySelector('.mfsf-region-top .mfsf-element-artwork').cloneNode(true)
      );
      document.body.append(artwork);
    });
    const checkInsets=async()=>{
      const sizes=await page.evaluate(()=>{
        const read=e=>{const s=getComputedStyle(e);return [parseFloat(s.paddingTop),parseFloat(s.paddingRight),parseFloat(s.paddingBottom),parseFloat(s.paddingLeft)];};
        const tinted=document.querySelector('.mfsf-region-tinted').closest('.mfsf');
        const colored=document.querySelector('#colored-feature');
        const artwork=document.querySelector('#colored-artwork-feature');
        const plain=document.querySelector('.mfsf');
        const overlay=document.querySelector('.mfsf-layout-overlay');
        const regions=root=>['left','right'].map(side=>read(root.querySelector('.mfsf-region-'+side)));
        return {tinted:regions(tinted),colored:regions(colored),artwork:regions(artwork),plain:regions(plain),overlay:regions(overlay),
          hero:read(colored.querySelector('.mfsf-region-top')),
          books:read(document.querySelector('.mfsf-element-books').closest('.mfsf-region')),
          overlayMain:read(overlay.querySelector('.mfsf-main-content'))};
      });
      assert.ok(sizes.tinted[0][1]>0,'Tinted column has padding');
      assert.deepEqual(sizes.tinted[1],sizes.tinted[0],'Untinted content column matches tinted sibling');
      assert.ok(sizes.colored[0][1]>0,'Native block background requires inset');
      assert.deepEqual(sizes.colored[0],sizes.colored[1],'Both colored-block content columns are equally inset');
      assert.deepEqual(sizes.artwork[0],[0,0,0,0],'Artwork-only column stays flush');
      assert.deepEqual(sizes.artwork[1],sizes.colored[1],'Adjacent copy keeps its inset');
      assert.deepEqual(sizes.plain,[[0,0,0,0],[0,0,0,0]],'Uncolored columns retain original spacing');
      assert.deepEqual(sizes.hero,[0,0,0,0],'Hero stays full-width');
      assert.deepEqual(sizes.books,[0,0,0,0],'Bottom book region stays full-width');
      assert.deepEqual(sizes.overlay,[[0,0,0,0],[0,0,0,0]],'Cinematic columns avoid a second inset');
      assert.ok(sizes.overlayMain[1]>0,'Cinematic outer inset is retained');
    };
    await checkInsets();
    for(const width of [390,320]){
      await page.setViewportSize({width,height:844});
      assert.equal(await getColumns(),1,'Mobile stacks the columns');
      await checkInsets();
      const overflow=await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth+1);
      assert.equal(overflow,false,'No mobile horizontal overflow at '+width);
    }
    console.log('Series Feature responsive checks passed.');
  }finally{await browser.close();}
})().catch(e=>{console.error(e);process.exit(1);});
