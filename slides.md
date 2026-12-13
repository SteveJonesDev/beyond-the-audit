---
title: "Beyond the Audit: Accessibility Remediation in WordPress"
theme: white
highlightTheme: vs
css: custom.css
scripts:
  - step-rail.js
revealOptions:
  transition: 'fade'
  slideNumber: true
  hash: true
  controls: true
  progress: true
---

## Beyond the Audit:<br>Accessibility Remediation in WordPress
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" -->

<p>Steve Jones<br><small>Owner &amp; CTO</small></p>

<img style="margin-bottom:0px;" src="img/Equalize-Digital-color-logo.svg" width="400" alt="Equalize Digital">

<p style="margin-top:0px;"><small><a href="https://equalizedigital.com">EqualizeDigital.com</a> | <a href="https://x.com/SteveJonesDev" aria-label="Steve Jones on X">@SteveJonesDev</a></small></p>

WordPress Accessibility Meetup

Note:
- Aiming for ~40 min across ~38 slides, then Q&A
- Thank the organizers and the captioner
- Drop the repo link in chat now: github.com/SteveJonesDev/beyond-the-audit
- Describe the screen as I go: assume screen reader users are watching

---

## What an audit hands you
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

| WCAG | Where | Finding |
| --- | --- | --- |
| <a target="_blank" rel="noopener" href="https://www.w3.org/WAI/WCAG22/Understanding/non-text-content.html" aria-label="WCAG 1.1.1 Non-text Content, on w3.org, opens in a new window">1.1.1</a> | About | Alt text is a file name (two images) |
| <a target="_blank" rel="noopener" href="https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html" aria-label="WCAG 1.4.3 Contrast (Minimum), on w3.org, opens in a new window">1.4.3</a> | 424 pages | Text contrast below 4.5:1 |
| <a target="_blank" rel="noopener" href="https://www.w3.org/WAI/WCAG22/Understanding/link-purpose-in-context.html" aria-label="WCAG 2.4.4 Link Purpose (In Context), on w3.org, opens in a new window">2.4.4</a> | Newsletter | Link has no text |
| <a target="_blank" rel="noopener" href="https://www.w3.org/WAI/WCAG22/Understanding/labels-or-instructions.html" aria-label="WCAG 3.3.2 Labels or Instructions, on w3.org, opens in a new window">3.3.2</a> | Newsletter | Email field has no label |
| <a target="_blank" rel="noopener" href="https://www.w3.org/WAI/WCAG22/Understanding/focus-visible.html" aria-label="WCAG 2.4.7 Focus Visible, on w3.org, opens in a new window">2.4.7</a> | Every page | No visible keyboard focus |
| <a target="_blank" rel="noopener" href="https://www.w3.org/WAI/WCAG22/Understanding/keyboard.html" aria-label="WCAG 2.1.1 Keyboard, on w3.org, opens in a new window">2.1.1</a> | Every page | Menu button: no keyboard access |

Every row says **what** is wrong. None says **why**, or **where to fix it**.

Note:
- Chat prompt: "Drop in chat the most common issue from your last audit"
- Every row is fixed on stage: alt text in Act 1, contrast, focus and the menu button in Act 3, the form and the link in the escalation ladder
- A scan can't see the last two rows: a manual audit finds them. That is the gap Act 3's keyboard slide is about
- Expect alt text, contrast, forms: that sets up Act 1
- An audit is a list of symptoms, not a diagnosis
- Each WCAG number links to the W3C Understanding page for that criterion: use them to show where the wording comes from

---

## What we'll cover
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

1. Where WordPress accessibility issues actually come from
2. A repeatable method for taking any audit item to a verified fix
3. That method applied four ways: browser extension, plugin, by hand, and AI

Note:
- Audience already knows why accessibility matters: skip the why
- The issues lead, the tools follow

---

## One issue, many causes
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

- One audit item can have **many causes**
- One cause can produce **hundreds of audit items**
- Fixing the symptom page by page can take forever and still miss the cause

Note:
- Example to tease: one theme color = hundreds of contrast failures
- Hold that thought for Act 3

---

## Where WordPress issues start
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

1. **Content:** what editors type and upload
2. **Theme:** templates, `theme.json`, CSS, JS
3. **Plugins:** forms, sliders, popups, page builders
4. **Third-party embeds:** video, maps, booking widgets
5. **Core and the block editor**

Note:
- This is a map, not a model to memorize
- Where it starts decides how you fix it

---

## The framework
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

### <span class="r-fit-text">Understand → Trace → Fix → Verify</span>

- **Understand:** what the barrier is and who it affects
- **Trace:** which layer it comes from
- **Fix:** the fix closest to the source that survives updates
- **Verify:** prove the barrier is gone, not just that the scan went green

Note:
- These are the same four words in the talk description
- The audit already found it: we start at understanding
- "The tools change. The method doesn't." Say it now, repeat at the close

---

## <span class="r-fit-text">Act 1: One page</span>
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

With a browser extension.

Note:
- Free tools: keeps this vendor-neutral
- Zoom browser to 150 to 200 percent before the demo

---

## The tools
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

- axe DevTools
- WAVE
- Accessibility Insights
- ANDI

All free, all in the browser, all scoped to **the page you're looking at**.

Note:
- Pick one for the demo; mention the rest
- They differ in rules and presentation, not in purpose

---

## Example: two images, same flag
<!-- .slide: data-step="understand" data-issue="Alt text" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

<div class="example-row">
  <div class="example-image">
    <div class="browser-frame">
      <div class="browser-frame-bar"><span></span><span></span><span></span></div>
      <img src="img/01-filename-alt.png" alt="The About page with two images outlined in red. Their alt text, shown beneath each, is a file name: IMG_4021-final-v2.png on a photo and divider-wave-2.png on a decorative divider. A third red box marks an icon-only link with no text.">
    </div>
  </div>
  <div class="example-text">
    <p>One alt text is <code>IMG_4021-final-v2.png</code>. The other is <code>divider-wave-2.png</code>.</p>
    <p>The tool flags both the same way. <strong>They need different fixes.</strong></p>
    <p><strong>→ Understand</strong></p>
  </div>
</div>

Note:
- Real audit pattern: say "I see this on most sites we audit"
- Describe what a screen reader user hears: a file name read aloud
- First is a photo that carries meaning. Second is a decorative divider.

---

## Trace it: content or template?
<!-- .slide: data-step="trace" data-issue="Alt text" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

- Inspect the image in DevTools
- `wp-block-image` → a core block, so it lives in **content**
- Theme slug in the path or a plugin prefix → look elsewhere
- **Ask:** is it on one page, or every page?

Note:
- Class names are the fastest trace in WordPress
- One page usually means content; every page usually means template

---

## Fix it: what is each image for?
<!-- .slide: data-step="fix" data-issue="Alt text" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

- **Photo that carries meaning:** describe what it shows
- **Decorative divider:** empty alt, not missing alt
- Block alt text vs. Media Library alt text
- Fix the **process**, not just the page: who uploads, and what do they know?

Note:
- A scanner can't make this call: only a person knows what the image is for
- Media Library alt only fills in when the image is inserted
- Editing it later doesn't update images already placed

---

## Verify it
<!-- .slide: data-step="verify" data-issue="Alt text" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

1. Rerun the extension: the error is gone
2. Listen with a screen reader: does the alt text say what the image is for?

Note:
- A scanner can't judge meaning: "image" passes the check and is still useless
- Transition: an extension only sees this one page. It can't tell you the same issue is on 423 others.

---

## <span class="r-fit-text">Act 2: The whole site</span>
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

With a WordPress plugin.

Note:
- Many here know Accessibility Checker: skip what it is, focus on reading the report

---

## Reading the sitewide report
<!-- .slide: data-step="understand" data-issue="Contrast" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

<div class="example-row stacked">
  <div class="example-image">
    <div class="browser-frame">
      <div class="browser-frame-bar"><span></span><span></span><span></span></div>
      <img src="img/02-sitewide-report.png" alt="Placeholder mockup of a site-wide report sorted by instance count. Insufficient color contrast has 420 instances across 420 pages, far above every other issue, which has one or two.">
    </div>
  </div>
  <div class="example-text">
    <p>Sort by <strong>count</strong>, then by <strong>pages affected</strong>.</p>
    <p>The shape of the report is the first clue.</p>
    <p><strong>→ Understand</strong></p>
  </div>
</div>

Note:
- Describe the numbers out loud

---

## Trace with patterns
<!-- .slide: data-step="trace" data-issue="Contrast" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

- Same issue on **every page** → template or theme
- Same issue on **one page** → content
- Same issue on **pages using one block or form** → plugin

Confirm with Health Check &amp; Troubleshooting mode or a default theme.

Note:
- Troubleshooting mode disables plugins or switches themes for your session only
- Nobody else sees the site change

---

## Same flag, different cause
<!-- .slide: data-step="trace" data-issue="Empty link" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

<div class="example-row stacked">
  <div class="example-image">
    <div class="browser-frame">
      <div class="browser-frame-bar"><span></span><span></span><span></span></div>
      <img src="img/02-empty-link.png" alt="Placeholder mockup comparing two code snippets. On the About page an empty link was added in the page content. On the Newsletter page an empty link is printed by the signup plugin. Both have an icon and no text.">
    </div>
  </div>
  <div class="example-text">
    <p>"Empty link" on <strong>About</strong>: an editor added an icon-only link. <strong>Content.</strong></p>
    <p>"Empty link" on <strong>Newsletter</strong>: the signup form's RSS icon. <strong>Plugin.</strong></p>
    <p>Same rule. Two layers. Two different fixes.</p>
  </div>
</div>

Note:
- This is why Trace comes before Fix
- Content fix: edit the link in the editor. Plugin fix: coming up in the escalation ladder.

---

## <span class="r-fit-text">Remember this number: 854</span>
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

One cause: text contrast. 854 failures on 424 pages.

Note:
- Real number: Pro full site scan of the demo site in its starting state: 854 contrast failures on 424 pages (two per page: the post meta line and the footer)
- The whole scan: 862 issues. The other 8 are the planted ones, one each
- The issue is the footer text color, from one palette value in the parent theme
- Plant it and move on: Act 3 pays it off

---

## One-click fixes
<!-- .slide: data-step="fix" data-issue="Contrast" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

Accessibility Checker can fix some common barriers directly:

- Add skip links
- Add focus outlines

**When is that the right answer, and when is it a bandage?**

Note:
- Right answer: you don't control the theme and need the barrier gone now
- Bandage: the root cause is still in the theme or plugin; report it upstream too
- TODO: confirm the current list of automated fixes before the talk

---

## <span class="r-fit-text">Act 3: The root</span>
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

Fixed by hand.

Note:
- The plugin told us where and how big. Now fix it where it starts.

---

## Trace it to the source
<!-- .slide: data-step="trace" data-issue="Contrast" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

```json
// Parent theme's theme.json
{ "slug": "muted", "color": "#9aa0a6" }
```

- DevTools: the footer text uses `--wp--preset--color--muted`
- On white: **2.6:1**. WCAG AA needs **4.5:1**
- Same color, every page → one cause

Note:
- Read the code aloud for screen reader users
- DevTools on the footer, then search the theme for the slug
- Query Monitor or "Show Current Template" if the trace isn't this easy

---

## Fix it once, at the source
<!-- .slide: data-step="fix" data-issue="Contrast" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

```json
// Child theme.json: one value changed
{ "slug": "muted", "color": "#595f66" }
```

- New contrast: **6.5:1**
- On the ladder: **rung 2**, an override from our own code
- Child theme or `theme.json`, **never** the parent theme
- Parent theme and plugin files are overwritten on update

Note:
- Gotcha: a child palette replaces the parent's list, it does not merge. Copy all four colors, change one. With only `muted`, ink, paper and accent disappeared.
- Ladder callback: rung 2. We'll walk the whole ladder in a minute
- Check other places the muted color appears, not just the flagged one

---

## Verify it
<!-- .slide: data-step="verify" data-issue="Contrast" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

### <span class="r-fit-text">One change. 854 issues closed.</span>

1. Rescan the site
2. Tab through a page with the keyboard

Note:
- THE moment of the talk: pause after the rescan
- Show before and after counts: 862 issues on 425 pages before, 5 issues on 2 pages after (contrast: 854 to 0)
- Then tab through the page: set up the next slide

---

## A green scan. A broken keyboard.
<!-- .slide: data-step="verify" data-issue="Keyboard focus" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

```css
/* Parent theme's reset: no scanner sees this */
:focus { outline: none; }
```

```css
/* Child theme */
:focus-visible {
  outline: 3px solid currentColor;
  outline-offset: 2px;
}
```

Note:
- Tab through the page: nothing shows where focus is
- The scan was green. A person still can't use the page.
- Parent theme resets the outline. The fix lives in the child theme.
- Verify with people, not just scanners

---

## Example: a plugin's form
<!-- .slide: data-step="understand" data-issue="Plugin form" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

<div class="example-row stacked">
  <div class="example-image">
    <div class="browser-frame">
      <div class="browser-frame-bar"><span></span><span></span><span></span></div>
      <img src="img/03-newsletter-form.png" alt="The Newsletter page. An email field outlined in red has only placeholder text and no label. An RSS icon link below the Subscribe button is outlined in red and has no text.">
    </div>
  </div>
  <div class="example-text">
    <p>The email field has <strong>only a placeholder</strong>. The RSS icon has <strong>no text</strong>.</p>
    <p>It's a plugin. We can't edit it, and an update would overwrite us.</p>
    <p><strong>→ Check for a setting, then a filter</strong></p>
  </div>
</div>

Note:
- Set up the ladder: this is a plugin we don't own
- Next slide: the ladder tells us where to look first

---

## The escalation ladder
<!-- .slide: data-step="fix" data-issue="Plugin form" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

<ol class="ladder">
<li class="fragment rung skipped"><strong>Setting:</strong> is there an option?<span class="rung-note">Labels the field, but not the icon link</span></li>
<li class="fragment rung chosen"><strong>Filter or hook:</strong> change its output from your own code<span class="rung-note">It exposes <code>tidewatch_signup_fields</code> and <code>tidewatch_signup_rss_label</code></span></li>
<li class="fragment rung skipped"><strong>Replace it:</strong> if it can't be fixed<span class="rung-note">Not needed</span></li>
<li class="fragment rung chosen"><strong>Report upstream:</strong> always<span class="rung-note">Fixes it for every site using the plugin</span></li>
</ol>

Never edit parent theme or plugin files.

Note:
- Click once per rung: check it, say the result out loud, move down
- Rung 1 is real: Accessibility Checker's one-click fix "Add Labels to Unlabelled Form Fields" labels the email field (tested). It does nothing for the icon-only link, and the vendor plugin has no option for either. So rung 2 does the link.
- We use the filter for both so the code shows the pattern. Say so: in a real project, try the setting for the field first.
- Rungs 1 and 3 dim. Rungs 2 and 4 stay lit: that's the path we took.
- Reporting upstream fixes it for every site using that plugin
- Callback: the contrast fix was also rung 2, an override from our own code

---

## Fix it from your own code
<!-- .slide: data-step="fix" data-issue="Plugin form" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

```php
// Child theme: functions.php
add_filter( 'tidewatch_signup_fields',
  function ( $fields ) {
    $fields[0]['label'] = 'Email address';
    return $fields;
  } );
add_filter( 'tidewatch_signup_rss_label',
  fn() => 'RSS feed' );
```

- The plugin stays untouched, so updates are safe
- Then **report it upstream**

Note:
- Rescan, then screen reader: "Email address, edit text"
- Fictional plugin, real pattern: placeholder is not a label
- Upstream report fixes it for every site, and lets you delete this code later

---

## Verify it
<!-- .slide: data-step="verify" data-issue="Plugin form" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

1. Rescan: **Missing form label** and **Empty link** clear
2. Screen reader: "Email address, edit text" and "RSS feed, link"
3. Report both issues upstream

Note:
- Placeholder is not a label: it vanishes when you type
- Upstream report fixes it for every site, and lets you delete this code later

---

## <span class="r-fit-text">Act 4: At scale</span>
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

With AI and a remediation Skill.

Note:
- Chat prompt: "Who's tried AI for remediation? Did you trust it?"
- Set up: same site, same prompt, run twice, once with the Skill and once without

---

## <span class="r-fit-text">Without the Skill: 858 → 0</span>
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

Same site, same prompt, no Skill. Errors after a full-site scan.

It traced contrast to the parent theme, fixed it in the child theme, and found the invisible focus ring and the `<div>` menu button on its own.

Note:
- Honest result: a capable agent reading the theme source does most of this unaided
- Both runs ended at 0 errors and 2 warnings, parent theme and plugins untouched, nothing dismissed
- One run each, so don't oversell it
- Say plainly that I expected it to patch the symptom, and it did not

---

## With the Skill
<!-- .slide: data-step="all" data-issue="Contrast, with AI" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

**Same result. A different handoff.**

| | No Skill | With Skill |
| --- | --- | --- |
| Errors after scan | 0 | 0 |
| Commits | 0 | 4 |
| Settings checked first | No | Yes |
| Upstream reports | None | 3 drafted |
| Keyboard test | Simulated | Real keys |

<small>One run each, same prompt, same starting site.</small>

Note:
- The Skill does not make the fix possible; it makes the work reviewable
- Framework is what you check any agent against: this is the Understand, Trace, Fix, Verify loop
- Caveat out loud: one run each, same prompt, same starting site, scored from the transcript and repo
- Numbers: with Skill 858 to 0 in 4 commits; without 858 to 0 uncommitted

---

## Verify: rescan through MCP
<!-- .slide: data-step="verify" data-issue="Contrast, with AI" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

- The agent triggers a rescan through the Accessibility Checker MCP
- The count drops again: contrast from 854 to 0
- Then a person checks with a keyboard and screen reader

Note:
- Talk about its role in the loop, not its exact commands; those may change
- Green scan is necessary, not sufficient

---

## How to judge any AI remediation tool
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

Does it **follow a method**, or just **patch symptoms**?

- Does it understand the barrier?
- Does it trace it to the source?
- Does it choose a fix that survives updates?
- Does it verify, and leave room for a person to?

Note:
- Useful whether or not anyone uses my Skill

---

## Choosing the mode
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

| Mode | Best for | Watch out for |
| --- | --- | --- |
| Browser extension | One page, quick diagnosis | Can't see patterns |
| WordPress plugin | Sitewide patterns, monitoring | Auto-fixes can hide the cause |
| By hand | Root-cause and template fixes | Slow; needs dev skill |
| AI + Skill | Scale, repetitive fixes | Needs human review |

Note:
- Read the table aloud row by row

---

## Keeping it fixed
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

- Re-test with keyboard, screen reader and 200%/400% zoom
- Checks in the editor for content authors
- Automated tests in CI
- Rescan after theme and plugin updates

Note:
- Remediation isn't done when the ticket closes

---

## Key takeaways
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

1. Where an issue comes from decides how you fix it
2. **Understand → Trace → Fix → Verify** works with any tool
3. Fix at the source: one change can close hundreds of issues
4. Verify with people, not just scanners

### <span class="r-fit-text">The framework is the expertise. The tools just apply it.</span>

Note:
- Call to action: pick one audit item this week and trace it to its root

---

## Take it with you
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

<p><a href="https://github.com/SteveJonesDev/beyond-the-audit">github.com/SteveJonesDev/beyond-the-audit</a></p>

- The demo site's theme, plugin and content, to run in any WordPress install
- Every fix as its own commit, with how it was verified
- The remediation Skill for your AI agent
- Bonus: the mobile menu toggle fix, as its own commit
- Acts 2 and 4 use Accessibility Checker Pro; the method works with any scanner

Note:
- Drop the link in chat again
- TODO: short URL

---

## Steve Jones
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" -->

<p style="margin:4px 0;"><small>Owner &amp; CTO &middot; <a href="https://x.com/SteveJonesDev" aria-label="Steve Jones on X">@SteveJonesDev</a></small></p>

<p style="margin:4px 0; font-size:0.85em;">Meetup: <a href="https://equalizedigital.com/events" aria-label="WordPress Accessibility Meetup">EqualizeDigital.com/events</a><br>
Facebook Group: <a href="https://www.facebook.com/groups/wordpress.accessibility" aria-label="WordPress Accessibility Facebook Group">facebook.com/groups/wordpress.accessibility</a><br>
Podcast: <a href="https://accessibilitycraft.com" aria-label="Accessibility Craft Podcast">AccessibilityCraft.com</a></p>

<img style="margin:10px 0 4px;" src="img/Equalize-Digital-color-logo.svg" width="260" alt="Equalize Digital">

<p style="margin:4px 0;"><small><a href="https://equalizedigital.com">EqualizeDigital.com</a> | <a href="https://x.com/SteveJonesDev" aria-label="Steve Jones on X">@SteveJonesDev</a></small></p>

Note:
- Thank you
- Hand it off to Q&A
