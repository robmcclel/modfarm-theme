/** Run after fixture creation: node tests/series-explorer-browser.cjs fixture.html */
const fs = require('node:fs');
const path = require('node:path');
const assert = require('node:assert/strict');
const { chromium } = require('playwright');
const block = path.join(__dirname,'../modfarm-theme/modfarm-theme/blocks/series-explorer');
(async()=>{
  const browser = await chromium.launch({headless:true,...(process.env.CHROMIUM_PATH?{executablePath:process.env.CHROMIUM_PATH}:{}),args:['--no-sandbox']});
  try {
    const page=await browser.newPage({viewport:{width:1100,height:900}});
    const markup=fs.readFileSync(process.argv[2],'utf8');
    const css=fs.readFileSync(path.join(block,'style.css'),'utf8');
    const js=fs.readFileSync(path.join(block,'view.js'),'utf8');
    await page.setContent('<style>body{margin:20px;font:16px system-ui}'+css+'</style>'+markup);
    const showcase=page.locator('.mfse--showcase').first();
    assert.equal(await showcase.locator('[data-mfse-panel]:visible').count(),3,'No-JS content remains available');
    await page.addScriptTag({content:js});
    const blocks=page.locator('.mfse');
    assert.equal(await blocks.count(),5);
    for(let i=0;i<4;i++){
      const root=blocks.nth(i);
      await root.getByRole('tab',{name:/Military SF/}).click();
      const group=root.locator('[data-mfse-panel]:not([hidden])');
      assert.equal(await group.count(),1);
      assert.equal(await group.locator('[data-mfse-page]:not([hidden])').count(),1);
      assert.match(await group.locator('[data-mfse-page]:not([hidden])').innerText(),/Iron Dawn|The Fleet/);
      if(i===0) await group.getByRole('button',{name:'The Fleet'}).click();
      else await group.getByRole('button',{name:'Next series page'}).click();
      assert.match(await group.locator('[data-mfse-page]:not([hidden])').innerText(),/The Fleet/);
      assert.equal(await root.locator('[data-mfse-panel][hidden]').evaluateAll(items=>items.every(x=>x.inert)),true);
    }
    const root=blocks.nth(0);
    const selected=root.getByRole('tab',{selected:true});
    await selected.focus(); await page.keyboard.press('Home');
    assert.match(await root.getByRole('tab',{selected:true}).innerText(),/Apocalyptic/);
    assert.match(await blocks.nth(1).getByRole('tab',{selected:true}).innerText(),/Military SF/,'Independent block state');
    await root.locator('[data-mfse-panel]').nth(1).evaluate(el=>{el.style.minHeight='650px';});
    const height1=await root.locator('.mfse-panels').evaluate(el=>el.getBoundingClientRect().height);
    assert.ok(height1>=650,'Equalization includes the taller inactive panel');
    await root.getByRole('tab',{name:/Military SF/}).click();
    const height2=await root.locator('.mfse-panels').evaluate(el=>el.getBoundingClientRect().height);
    assert.ok(Math.abs(height1-height2)<2,'Equalized group height');
    await page.setViewportSize({width:390,height:844});
    const dropdown=root.locator('[data-mfse-group-select]');
    assert.ok(await dropdown.isVisible(),'Mobile dropdown');
    assert.equal(await root.locator('[data-mfse-nav]').isVisible(),false,'Mobile tabs hidden');
    await dropdown.selectOption('0');
    assert.match(await root.locator('[data-mfse-panel]:not([hidden])').innerText(),/Dead Horizon/);
    assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),'No horizontal page overflow');
    const accord=blocks.nth(4);
    const accordion=accord.locator('[data-mfse-accordion]');
    await accordion.first().waitFor({state:'visible'});
    assert.equal(await accordion.count(),3);
    assert.equal(await accord.locator('[data-mfse-accordion]:visible').count(),3,'All group headers remain visible');
    assert.equal(await accord.locator('[data-mfse-panel]:visible').count(),1);
    await accordion.nth(1).click();
    assert.equal(await accordion.nth(1).getAttribute('aria-expanded'),'true');
    assert.equal(await accord.locator('[data-mfse-panel]:visible').count(),1);
    await accordion.nth(1).click();
    assert.equal(await accord.locator('[data-mfse-panel]:visible').count(),0,'Can collapse selected group');
    await page.setViewportSize({width:1100,height:900});
    await accord.locator('[data-mfse-nav]').waitFor({state:'visible'});
    assert.equal(await accord.getByRole('tab',{selected:true}).count(),1);
    assert.equal(await accord.locator('.mfse-group-name').count(),0);
    console.log('Series Explorer browser tests passed.');
  } finally {await browser.close();}
})().catch(error=>{console.error(error);process.exit(1);});

