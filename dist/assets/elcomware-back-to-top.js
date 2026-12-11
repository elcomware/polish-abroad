/* Native anchor links still work without scripting; enhance only an actual same-page target. */
(() => {
  'use strict';
  const links = [...document.querySelectorAll('.alderbridge-backtop a[href="#alderbridge-top"], .canopy-back-top a[href="#canopy-top"]')];
  const controls = links.flatMap(link => {
    const target = document.getElementById(link.hash.slice(1));
    if (!target || !link.parentElement) return [];
    link.addEventListener('click', () => requestAnimationFrame(() => target.focus({preventScroll:true})));
    return [link.parentElement];
  });
  if (!controls.length) return;
  const refresh = () => { for (const control of controls) control.hidden = scrollY < 220; };
  addEventListener('scroll',refresh,{passive:true});
  refresh();
})();
