/* Enhance the native, localized groups only after both panels can be used. */
(() => {
  'use strict';
  document.querySelectorAll('.alderbridge-hero-home .alderbridge-home-desk').forEach((desk, instance) => {
    const panels = Array.from(desk.querySelectorAll('.alderbridge-desk-audience'));
    const title = desk.querySelector('h2');
    const headings = panels.map(panel => panel.querySelector('h3'));
    if (!title || panels.length !== 2 ||
        headings.some(heading => !heading?.textContent.trim()) || panels.some(panel => !panel.querySelector('a[href]'))) return;
    const id = `alderbridge-desk-${instance + 1}`;
    const tabs = document.createElement('div');
    tabs.className = 'alderbridge-desk-tabs';
    tabs.setAttribute('role', 'tablist');
    title.id ||= `${id}-title`;
    tabs.setAttribute('aria-labelledby', title.id);
    const buttons = panels.map((panel, index) => {
      const button = document.createElement('button');
      button.type = 'button';
      button.textContent = headings[index].textContent.trim();
      button.id = `${id}-tab-${index + 1}`;
      panel.id ||= `${id}-panel-${index + 1}`;
      button.setAttribute('role', 'tab');
      button.setAttribute('aria-controls', panel.id);
      panel.setAttribute('role', 'tabpanel');
      panel.setAttribute('aria-labelledby', button.id);
      panel.tabIndex = 0;
      tabs.append(button);
      return button;
    });
    function select(selected, focus = false) {
      buttons.forEach((button, index) => {
        const active = index === selected;
        button.setAttribute('aria-selected', String(active));
        button.tabIndex = active ? 0 : -1;
        panels[index].hidden = !active;
      });
      if (focus) buttons[selected].focus();
    }
    buttons.forEach((button, index) => {
      button.addEventListener('click', () => select(index));
      button.addEventListener('keydown', event => {
        const rtl = getComputedStyle(tabs).direction === 'rtl';
        const next = event.key === (rtl ? 'ArrowLeft' : 'ArrowRight');
        const previous = event.key === (rtl ? 'ArrowRight' : 'ArrowLeft');
        let destination;
        if (event.key === 'Home') destination = 0;
        else if (event.key === 'End') destination = buttons.length - 1;
        else if (next || previous) destination = (index + (next ? 1 : -1) + buttons.length) % buttons.length;
        else return;
        event.preventDefault();
        select(destination, true);
      });
    });
    headings.forEach(heading => { heading.hidden = true; });
    panels[0].before(tabs);
    select(0);
  });
})();
