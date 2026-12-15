---
name: wp-a11y-remediation
description: Remediate WordPress accessibility issues from an audit or scan. Trace each issue to its real source (content, theme, plugin), fix it at the right level without editing parent theme or plugin files, and verify the result. Use when asked to fix, remediate or work through accessibility issues on a WordPress site, to decide where a fix belongs, or to turn audit findings into changes. Built around the Accessibility Checker MCP and its skill for scan data; if the MCP is not active it works from any scanner's output, with the operator re-running scans.
argument-hint: "[audit | rule <rule-slug> | page <post-id>]"
metadata:
  version: "0.1.0"
---

# WordPress accessibility remediation

The method is **Understand, Trace, Fix, Verify**. A scanner tells you *what* is wrong on *which page*. It does not tell you *why*, or where to change it. This skill is about that gap.

The framework is the expertise. The tools, including you, just apply it.

For scan tool mechanics (the `accessibility-checker-*` tools, the rescan recipe, rate limits, efficiency), use the `accessibility-checker-mcp` skill. Do not repeat it here.

## If the Accessibility Checker MCP is not active

Check first: are the `accessibility-checker-*` tools available? If they are not, say so at the start. Do not guess at scan data, and do not stop. The framework and the ground rules do not change. Only where the evidence comes from does.

- **Understand.** Ask for the audit or scan results: an export, a pasted report, or the issue list from whichever scanner the site uses. Work from that. Never invent counts.
- **Trace.** You have no `get-issue-details`. Ask for the failing HTML snippet and the page URL, or open the page and inspect the element yourself. The rule is the same: name the file and line, or the setting, before you fix.
- **Verify.** You cannot rescan. Say so. Check what you can yourself (the rendered page, the keyboard checks in step 4), and ask the operator to run the scanner again and report the new count. Until they do, report the fix as unconfirmed by a scan.
- **Dismissing.** Without the tools you cannot dismiss anything, and you still must not ask the operator to dismiss an issue to lower the count.

## Ground rules

These hold in every situation. If a task seems to require breaking one, stop and ask.

1. **Never edit third-party theme or plugin files.** An update overwrites the change, and you will have forked someone else's code. Fix from a child theme, a small plugin of your own, `theme.json`, or the content itself.
2. **Never dismiss or ignore an issue to lower the count.** Dismiss only a confirmed false positive, with a `reason` and `comment`, and say you did it.
3. **Do not invent meaning.** Alt text, link purpose and form labels depend on what the thing is *for*. Look at the surrounding content. If purpose is still unclear, propose text and mark it for human review instead of writing it as settled.
4. **A green scan is not an accessible site.** Scanners cannot judge keyboard behavior, focus order, or what a screen reader announces. Say what you did not check.
5. **One cause per change.** Fix one thing and verify it. Do not run `git commit` (or add, stash, branch or push) unless the user asks you to. Leave the change in the working tree, and put the commit message you would use (the source, the fix and how it was verified) in your report.
6. **Say the plan before you edit, and ask before touching a live or production site.** Local and staging sites you were told to use are fine.
7. **If you cannot trace it, do not fix it.** A guess that happens to silence the scanner is worse than an open issue.

## 1. Understand

Goal: know what you are dealing with before changing anything.

- Run the audit (`get-audit`). Read the rule guidance it returns.
- **Count causes, not instances.** One bad color can be 800 findings. Rules flagged `sitewide`, or present on most pages, point at shared markup: a template, a theme style, a block pattern.
- Work sitewide rules first. They close the most issues per change.
- Write a short table before moving on: rule, count, pages, WCAG criterion, who it affects, and a first guess at the source (content, theme, plugin).

## 2. Trace

Goal: name the exact place that produces the bad markup. Do this for **one representative page per rule**, then check the cause explains the rest.

1. Get the failing element: the issue's HTML snippet (`get-issue-details`) and the rendered page.
2. Decide the source:
   - **Content**: only on one page, inside post content or blocks. Fix in the editor or the post data.
   - **Theme**: on every page, in the header, footer, menu, or a template. Look in templates, `style.css`, `theme.json`, and any scripts the theme enqueues.
   - **Plugin**: tied to a shortcode, block or widget. Look for the plugin that prints it.
3. Find it. Search the theme and plugin source for the class name, id or string from the snippet. For styling problems, find which stylesheet or `theme.json` value sets the property.
4. **Is the active theme a child theme?** If not, say so and propose creating one before any theme fix.
5. **Check you have traced it:** you can name a file and line, or a setting, that produces this markup. If you cannot, you have not traced it yet.

## 3. Fix: the escalation ladder

Start at the lowest rung that works. Skip a rung only with a reason you can state.

Whenever you name a rung, in your plan, task list, progress notes or report, write its number and its name: **Rung 1: Setting**, **Rung 2: Filter, hook or override**, **Rung 3: Replace**, **Rung 4: Report upstream**. Never write "rung 1" or "the rung 1 check" on its own. Say how it went after the name, for example "Rung 1: Setting (checked, nothing fit)".

1. **Setting.** A plugin or theme option, the Customizer, or Global Styles. Cheapest, and survives updates.
2. **Filter, hook or override from your own code.** In a child theme, a small plugin, or an mu-plugin: a filter the plugin exposes, a template override, a `theme.json` override, extra CSS.
3. **Replace.** Swap the plugin, block or component for an accessible one. Costs more and changes behavior; weigh it and ask.
4. **Report upstream.** Do this **in addition** to the setting, filter and replace rungs, every time, so the next site does not hit the same issue. Draft the report: what is wrong, the WCAG criterion, steps to reproduce, and a suggested change.

**Do the settings check (rung 1) before you write any code.** It is not optional, and "I know the plugin has a filter" is not a reason to skip it.

1. Look in the settings of whatever prints the markup: the plugin's settings page, theme options, the Site Editor or Customizer.
2. Look at the scanner's own one-click fixes for this rule. In Accessibility Checker they are under its Fixes settings; for example "Add Labels to Unlabelled Form Fields" and the fixes for empty links and missing alt text.
3. If one fits, **try it on the local site and look at the result**: the rendered page, then a rescan. These fixes infer what to write, and some work in the browser with JavaScript, so check what they actually produced.
4. Then say which of three it was: it solved the issue; it solved part (name what remains); or nothing fit. Only then go up to the filter, hook or override rung (rung 2), for what is left.
5. Settings are site configuration, not code. Say you changed one, and put it back if you decide against it.

More on each rung, with examples: `references/ladder.md`.

Specific cautions:

- **Contrast.** Compute the ratio; do not eyeball it. Targets are 4.5:1 for normal text and 3:1 for large text and UI components. Check every background the color is used on. Stay as close to the brand color as the target allows.
- **Child `theme.json` palettes replace the parent's list. They do not merge.** Copy the full palette and change only the value you mean to.
- **Removing `outline` on focus** (`:focus { outline: none }`) hides keyboard focus. Restore a visible indicator on `:focus-visible`.
- **A clickable `<div>` is not a button.** Replace it with a real `<button>` (or add role, tabindex and key handling, if you must) and expose state such as `aria-expanded`.
- **Do not add ARIA to cover for wrong HTML.** Fix the element first.

## 4. Verify

Goal: show the fix worked **and** broke nothing.

1. **Rescan** the affected pages (rescan recipe in the MCP skill), then run the audit again. The counts for that rule should drop, and no *new* rule should appear.
   - **A sitewide fix touches hundreds of pages, and you cannot rescan them all.** Rescan a sample that covers each kind of page: a post, a page, the home page, and one from the long tail. Then say plainly that every other page still shows **stale** results.
   - You cannot start Accessibility Checker's Full Site Scan from these tools. Ask the operator to run it, and tell them the result to expect (for example, the rule's count falls to 0).
   - Save every scan result you produce, or say why you did not. A scan you ran and did not save leaves the stored results stale.
   - Until a full scan has run, report the sample, not the site total. Do not say "854 issues closed" on the strength of three pages.
2. **Check the behavior a scanner cannot, and do it yourself if you have a browser tool.** Do not list it as "not checked" when you could have run it. With a browser tool:
   - Open a page and press Tab repeatedly. Record, for each stop, what has focus and whether it has a visible outline (read its computed `outline`).
   - For anything you changed that is interactive (a menu button, a form), reach it by Tab, then press Enter and Space and read back its state: `aria-expanded`, whether the panel opened and closed.
   - Test at a narrow width (about 390px) as well as full width.
   - Note any console errors and any layout that broke.
   - Without a browser tool, say so, and list it as not checked.
   - A screen reader pass still belongs to a person.
3. **State what is left to a person.** A screen reader pass, and any judgment call (alt text, link wording). Name them. Do not claim them verified.
4. Run the next rule. Repeat.

## Final report

Name each fix by what it is, for example "Newsletter RSS link, filter". In your plan and your report, use list numbers only for position, never as a label, and put scanner issue IDs in brackets after the name.

End with this, in this order:

- **Before and after:** total issues and the count for each rule you worked.
- **Changes:** each fix, its source, the rung of the ladder by name (setting, filter or override, replace, report upstream), and the file or setting changed.
- **Settings changed:** every site setting you changed, with its name and value, and whether you left it on or reverted it. Settings live in the database, not in code, so nothing else records them and they cannot be re-applied from the repository.
- **Not checked:** screen reader, anything judged rather than measured.
- **Still open:** issues you left, and why.
- **Upstream:** a drafted report for each fix that belongs in someone else's code.

## Examples

`references/ladder.md` has the detail for each rung, including how to write an upstream report.
