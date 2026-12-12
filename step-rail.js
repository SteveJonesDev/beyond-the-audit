// Persistent "where are we" rail: Understand → Trace → Fix → Verify.
// Each slide opts in with:  <!-- .slide: data-step="trace" data-issue="Alt text" -->
// data-step is one of understand | trace | fix | verify | all. No data-step, no rail.
// The rail is aria-hidden: every slide's heading already names its step in text.
(function () {
  var STEPS = [
    ['understand', 'Understand'],
    ['trace', 'Trace'],
    ['fix', 'Fix'],
    ['verify', 'Verify']
  ];

  var rail = document.createElement('div');
  rail.className = 'step-rail';
  rail.setAttribute('aria-hidden', 'true');
  rail.innerHTML =
    '<span class="step-rail__issue"></span>' +
    STEPS.map(function (s, i) {
      return (i ? '<span class="step-rail__link"></span>' : '') +
        '<span class="step-rail__node" data-step="' + s[0] + '"><span class="step-rail__dot"></span>' + s[1] + '</span>';
    }).join('');
  document.body.appendChild(rail);

  var issue = rail.querySelector('.step-rail__issue');
  var nodes = rail.querySelectorAll('.step-rail__node');

  function sync() {
    var slide = Reveal.getCurrentSlide();
    var step = slide && slide.dataset.step;
    rail.classList.toggle('is-hidden', !step);
    if (!step) return;
    issue.textContent = slide.dataset.issue || '';
    var current = STEPS.map(function (s) { return s[0]; }).indexOf(step);
    nodes.forEach(function (node, i) {
      node.classList.toggle('is-current', step === 'all' || i === current);
      node.classList.toggle('is-done', step !== 'all' && i < current);
    });
  }

  Reveal.on('ready', sync);
  Reveal.on('slidechanged', sync);
})();
