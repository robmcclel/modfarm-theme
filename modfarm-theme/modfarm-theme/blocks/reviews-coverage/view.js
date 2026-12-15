(function () {
    'use strict';
    function init(root) {
        const groups = [];
        if (root.matches?.('[data-coverage-tabs]')) groups.push(root);
        groups.push(...root.querySelectorAll('[data-coverage-tabs]'));
        groups.forEach(group => {
            if (group.dataset.coverageReady) return;
            const list = group.querySelector('.mfcov-tabs');
            const tabs = [...(list?.querySelectorAll('[data-coverage-tab]') || [])];
            const panels = [...group.querySelectorAll('[data-coverage-panel]')];
            if (!list || !tabs.length || tabs.length !== panels.length) return;
            const activate = index => {
                tabs.forEach((tab, i) => {
                    tab.setAttribute('aria-selected', String(i === index));
                    tab.tabIndex = i === index ? 0 : -1;
                    panels[i].hidden = i !== index;
                });
            };
            list.setAttribute('role', 'tablist');
            tabs.forEach((tab, index) => {
                tab.setAttribute('role', 'tab');
                panels[index].setAttribute('role', 'tabpanel');
                panels[index].setAttribute('aria-labelledby', tab.id);
                panels[index].tabIndex = 0;
                tab.addEventListener('click', () => activate(index));
                tab.addEventListener('keydown', event => {
                    const rtl = getComputedStyle(list).direction === 'rtl';
                    const step = rtl ? -1 : 1;
                    let next;
                    if (event.key === 'ArrowRight') next = (index + step + tabs.length) % tabs.length;
                    if (event.key === 'ArrowLeft') next = (index - step + tabs.length) % tabs.length;
                    if (event.key === 'Home') next = 0;
                    if (event.key === 'End') next = tabs.length - 1;
                    if (next !== undefined) { event.preventDefault(); activate(next); tabs[next].focus(); }
                });
            });
            const initial = tabs.findIndex(tab => tab.dataset.coverageTab === group.dataset.coverageInitial);
            activate(initial < 0 ? 0 : initial);
            list.hidden = false;
            group.dataset.coverageReady = '1';
        });
    }
    window.ModFarmCoverageInit = init;
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => init(document));
    else init(document);
})();
