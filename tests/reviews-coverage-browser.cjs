const {chromium} = require('playwright');
const fs = require('node:fs');
const path = require('node:path');
const assert = require('node:assert/strict');
(async () => {
    const browser = await chromium.launch({executablePath: process.env.CHROME_PATH || '/usr/bin/chromium', headless:true, args:['--no-sandbox']});
    try {
        const page = await browser.newPage();
        const errors=[];page.on('pageerror', error=>errors.push(error.message));
        await page.setContent(fs.readFileSync(process.argv[2] || '/tmp/reviews-coverage.html','utf8'));
        const groups=page.locator('[data-coverage-tabs]');
        assert.equal(await groups.count(),2);
        // Progressive enhancement: content stays readable without JavaScript.
        assert.equal(await groups.nth(0).locator('[data-coverage-panel]:visible').count(),2);
        assert.equal(await groups.nth(0).locator('.mfcov-tabs').isVisible(),false);
        await page.addScriptTag({path:path.join(__dirname,'../modfarm-theme/modfarm-theme/blocks/reviews-coverage/view.js')});
        assert.equal(await groups.nth(0).locator('[role=tab][aria-selected=true]').innerText(),'Reader reviews');
        await groups.nth(0).getByRole('tab',{name:'Author endorsements'}).click();
        assert.equal(await groups.nth(0).locator('[role=tabpanel]:visible').count(),1);
        assert.equal(await groups.nth(1).locator('[role=tab][aria-selected=true]').innerText(),'Reader reviews');
        await page.keyboard.press('End');
        assert.equal(await groups.nth(0).locator('[role=tab][aria-selected=true]').innerText(),'Reader reviews');
        await page.keyboard.press('ArrowRight');
        assert.equal(await groups.nth(0).locator('[role=tab][aria-selected=true]').innerText(),'Author endorsements');
        await page.keyboard.press('Home');
        assert.equal(await groups.nth(0).locator('[role=tab][aria-selected=true]').getAttribute('tabindex'),'0');
        await page.evaluate(()=>window.ModFarmCoverageInit(document));
        await page.keyboard.press('ArrowRight');
        assert.equal(await groups.nth(0).locator('[role=tab][aria-selected=true]').innerText(),'Reader reviews');
        // A removed/unavailable initial region falls back to the first eligible one.
        await page.evaluate(()=>{
            const clone=document.querySelector('[data-coverage-tabs]').cloneNode(true);
            delete clone.dataset.coverageReady;clone.dataset.coverageInitial='coverage-missing';
            clone.querySelectorAll('[id]').forEach(el=>el.id+='-clone');document.body.append(clone);window.ModFarmCoverageInit(clone);
        });
        assert.equal(await groups.nth(2).locator('[role=tab][aria-selected=true]').innerText(),'Author endorsements');
        for(const [width,columns] of [[1440,4],[768,2],[390,1]]) {
            await page.setViewportSize({width,height:1000});
            const result=await page.locator('.mfcov:not([data-coverage-tabs]) .mfcov--cards .mfcov-entries').evaluate(el=>({columns:getComputedStyle(el).gridTemplateColumns.split(' ').length,overflow:document.documentElement.scrollWidth>innerWidth}));
            assert.equal(result.columns,columns,`Columns at ${width}`);assert.equal(result.overflow,false,`Overflow at ${width}`);
            await page.screenshot({path:`/tmp/coverage-${width}.png`,fullPage:true});
        }
        assert.deepEqual(errors,[]);
        console.log('Coverage tabs, keyboard, multiple instances and responsive layouts: passed');
    } finally {await browser.close();}
})().catch(error=>{console.error(error);process.exitCode=1;});
