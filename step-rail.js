// Persistent "where are we" rail: Understand → Trace → Fix → Verify.
// Each slide opts in with:  <!-- .slide: data-step="trace" data-issue="Alt text" -->
// data-step is one of understand | trace | fix | verify | all. No data-step, no rail.
// The rail is aria-hidden: every slide's heading already names its step in text.
// The audit strip (top left) repeats the issue's audit-report row on every slide of the fix.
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

  // The audit-report row(s) for each issue, repeated on every slide of that fix.
  var AUDIT = {
    'Alt text': ['WCAG 1.1.1 \u00b7 About \u00b7 Alt text is a file name'],
    'Contrast': ['WCAG 1.4.3 \u00b7 425 pages \u00b7 Text contrast below 4.5:1'],
    'No visible focus': ['WCAG 2.4.7 \u00b7 All pages \u00b7 No visible keyboard focus', 'WCAG 2.1.1 \u00b7 All pages \u00b7 Menu button: no keyboard access'],
    'Missing label': ['WCAG 3.3.2 \u00b7 Newsletter \u00b7 Email field has no label'],
    'Empty link, with AI': ['WCAG 2.4.4 \u00b7 2 pages \u00b7 Link has no text']
  };
  var strip = document.createElement('div');
  strip.className = 'audit-strip';
  strip.setAttribute('aria-hidden', 'true');
  document.body.appendChild(strip);

  var issue = rail.querySelector('.step-rail__issue');
  var nodes = rail.querySelectorAll('.step-rail__node');

  function sync() {
    var slide = Reveal.getCurrentSlide();
    var step = slide && slide.dataset.step;
    rail.classList.toggle('is-hidden', !step);
    var rows = (step && AUDIT[slide.dataset.issue]) || [];
    if (rows.length) strip.textContent = rows.join('   |   ');
    strip.classList.toggle('is-hidden', !rows.length);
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
