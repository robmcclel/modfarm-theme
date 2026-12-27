(function () {
  'use strict';
  function initRoot(root) {
    if (root.classList.contains('is-enhanced')) return;
    const tabs = Array.from(root.querySelectorAll('[data-mfse-tab]'));
    const panels = Array.from(root.querySelectorAll('[data-mfse-panel]'));
    const nav = root.querySelector('[data-mfse-nav]');
    const select = root.querySelector('[data-mfse-group-select]');
    const accordion = Array.from(root.querySelectorAll('[data-mfse-accordion]'));
    let accordionMode = false, activeGroup = 0, lastGroup = 0;
    if (!panels.length) return;
    function group(index, focus) {
      if (index !== -1 && !panels[index]) return;
      if (index === -1 && !accordionMode) index = lastGroup;
      activeGroup = index;
      if (index >= 0) lastGroup = index;
      tabs.forEach((tab, i) => {
        tab.setAttribute('aria-selected', String(i === index));
        tab.tabIndex = i === index ? 0 : -1;
      });
      accordion.forEach((button,i)=>button.setAttribute('aria-expanded',String(i===index)));
      panels.forEach((panel, i) => {
        if (accordion.length) {
          panel.setAttribute('role', accordionMode ? 'region' : 'tabpanel');
          panel.setAttribute('aria-labelledby', accordionMode ? accordion[i].id : tabs[i].id);
        }
        panel.hidden = i !== index;
        panel.inert = i !== index;
      });
      if (select && index >= 0) select.value = String(index);
      if (focus && tabs[index]) tabs[index].focus();
    }
    tabs.forEach((tab, index) => {
      tab.addEventListener('click', () => group(index, false));
      tab.addEventListener('keydown', event => {
        const vertical = nav && nav.getAttribute('aria-orientation') === 'vertical';
        let next;
        if (event.key === 'Home') next = 0;
        if (event.key === 'End') next = tabs.length - 1;
        if (event.key === 'ArrowRight' || (vertical && event.key === 'ArrowDown')) next = (index + 1) % tabs.length;
        if (event.key === 'ArrowLeft' || (vertical && event.key === 'ArrowUp')) next = (index + tabs.length - 1) % tabs.length;
        if (next === undefined) return;
        event.preventDefault(); group(next, true);
      });
    });
    if (select) select.addEventListener('change', () => group(Number(select.value), false));
    accordion.forEach((button,index) => button.addEventListener('click', () => {
      if (accordionMode) group(activeGroup === index ? -1 : index, false);
    }));
    // Follow the block container (including ModFarmOS's device preview), not the viewport.
    function responsive() {
      if (!accordion.length) return;
      const next = root.clientWidth <= 700;
      if (accordionMode !== next) {
        const focusedTab = tabs.indexOf(root.ownerDocument.activeElement);
        const focusedAccordion = accordion.indexOf(root.ownerDocument.activeElement);
        accordionMode = next;
        root.classList.toggle('mfse-is-accordion', next);
        nav.hidden = next;
        accordion.forEach(button=>{button.closest('h2').hidden = !next;});
        group(activeGroup < 0 && !next ? lastGroup : activeGroup, false);
        if (next && focusedTab >= 0) accordion[focusedTab].focus();
        if (!next && focusedAccordion >= 0) tabs[lastGroup].focus();
      }
    }
    panels.forEach(panel => {
      const pages = Array.from(panel.querySelectorAll('[data-mfse-page]'));
      const controls = panel.querySelector('[data-mfse-controls]');
      const previous = panel.querySelector('[data-mfse-prev]');
      const next = panel.querySelector('[data-mfse-next]');
      const status = panel.querySelector('[data-mfse-status]');
      const choices = Array.from(panel.querySelectorAll('[data-mfse-choice]'));
      let current = 0;
      function page(index) {
        if (!pages[index]) return;
        current = index;
        pages.forEach((item, i) => {item.hidden = i !== current; item.inert = i !== current;});
        choices.forEach((choice, i) => choice.setAttribute('aria-pressed', String(i === current)));
        if (previous) previous.disabled = current === 0;
        if (next) next.disabled = current === pages.length - 1;
        if (status) status.textContent = (current + 1) + ' / ' + pages.length;
      }
      choices.forEach((choice, i) => choice.addEventListener('click', () => page(i)));
      if (previous) previous.addEventListener('click', () => page(current - 1));
      if (next) next.addEventListener('click', () => page(current + 1));
      if (controls) controls.hidden = false;
      page(0);
    });
    root.classList.add('is-enhanced');
    if (nav) nav.hidden = false;
    if (select) select.closest('label').hidden = false;
    group(0, false);
    if (accordion.length) {
      responsive();
      if (typeof ResizeObserver !== 'undefined') {
        const observer = new ResizeObserver(() => {if (root.isConnected) responsive(); else observer.disconnect();});
        observer.observe(root);
      } else root.ownerDocument.defaultView.addEventListener('resize', responsive);
    }
  }
  function init(scope) {
    if (!scope) return;
    if (scope.matches && scope.matches('[data-series-explorer]')) initRoot(scope);
    scope.querySelectorAll('[data-series-explorer]').forEach(initRoot);
  }
  window.ModFarmSeriesExplorerInit = init;
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => init(document));
  else init(document);
})();

