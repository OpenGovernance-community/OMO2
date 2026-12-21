'use strict';
// node tests/structure_hatch_test.js /path/to/playwright /path/to/chrome
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const {chromium} = require(process.argv[2] || 'playwright');

(async () => {
    const browser = await chromium.launch({headless: true, ...(process.argv[3] ? {executablePath: process.argv[3]} : {})});
    try {
        const page = await browser.newPage();
        const source = fs.readFileSync(path.join(__dirname, '../omo/assets/js/app.js'), 'utf8');
        const start = source.indexOf('const omoStructureHatchPatterns');
        const end = source.indexOf('const omoStructureDataRequestCache', start);
        assert(start >= 0 && end > start);
        await page.addScriptTag({content: source.slice(start, end)});

        // Compare the same physical circle in the full map and the scaled mini-map/picker.
        let reference;
        for (const scale of [1, 1.25, 1.5, 2, 3]) {
            const result = await page.evaluate(ratio => {
                const canvas = document.createElement('canvas');
                canvas.width = canvas.height = 120;
                const ctx = canvas.getContext('2d');
                ctx.scale(ratio, ratio);
                ctx.beginPath();
                ctx.arc(60 / ratio, 60 / ratio, 54 / ratio, 0, 2 * Math.PI);
                window.omoDrawStructureHatch(ctx, {type: '1', isCrossLink: true}, 0.8);
                const pixels = ctx.getImageData(24, 24, 72, 72).data;
                return {
                    alpha: Array.from(pixels.filter((_, i) => i % 4 === 3)),
                    outside: ctx.getImageData(0, 0, 1, 1).data[3],
                    scale: ctx.getTransform().a,
                    opacity: ctx.globalAlpha
                };
            }, scale);
            assert.equal(result.scale, scale);
            assert.equal(result.opacity, 1);
            assert.equal(result.outside, 0);
            if (scale === 1) {
                assert(result.alpha.some(a => a > 0) && result.alpha.includes(0));
                reference = result.alpha;
            } else {
                assert(result.alpha.every((a, i) => a === reference[i]), 'Hatch differs at scale ' + scale);
            }
        }
        console.log('structure_hatch_test: OK');
    } finally {
        await browser.close();
    }
})().catch(error => { console.error(error); process.exitCode = 1; });
