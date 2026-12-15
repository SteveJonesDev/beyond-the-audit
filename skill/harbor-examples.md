# Four fixes, worked through

From the demo site in this repository. Each is one commit on the `fixed` branch. The parent theme and plugin are never edited.

## 1. Low contrast on the muted text

**Understand.** The audit shows 854 contrast failures on 424 pages, two per page. Sitewide, so a shared cause.

**Trace.** The failing text is the post meta line and the footer. Both use the same CSS custom property, `--wp--preset--color--muted`. The value comes from the parent theme's `theme.json`: `#9aa0a6`, which is 2.64:1 against white. Source: theme. One value, one source.

**Fix.** Rung 2, override from your own code. A child `theme.json` sets `muted` to `#595f66`, which is 6.45:1. **Gotcha:** the first attempt contained only `muted`, and the ink, paper and accent colors disappeared. A child palette replaces the parent's list. The fix copies all four colors and changes one.

**Verify.** The CSS variable now reads `#595f66`. The scan drops from 854 contrast failures to 0, and no new rule appears. Upstream: report the parent theme's default muted color.

## 2. No visible keyboard focus

**Understand.** The scanner does not flag this. A scan can be green while the site is unusable by keyboard. This one is found by tabbing, not by the audit.

**Trace.** The parent's `style.css` contains `:focus { outline: none }`. Source: theme.

**Fix.** Rung 2, override from your own code. The child stylesheet adds a visible `:focus-visible` outline. The parent file is untouched.

**Verify.** In a browser, tab to the first link: a solid 3px outline appears. A screen reader and a full keyboard pass are still a person's job.

## 3. A form field with no label, and an icon-only link

**Understand.** The audit lists a missing form label and an empty link on the Newsletter page.

**Trace.** Both come from a vendor plugin's shortcode. The plugin prints a placeholder-only input and an RSS link that is only an icon. Source: plugin. Searching its source finds two filters around exactly that output.

**Fix.** Start at rung 1, settings. Accessibility Checker's one-click fix "Add Labels to Unlabelled Form Fields" labels the email field. It works when the field's purpose can be determined, here from its placeholder and type, and the label is added by JavaScript. It does **nothing** for the icon-only link, and the vendor plugin has no option for either. So the link needs rung 2: the plugin exposes a filter for the link text. The demo's child theme uses filters for both, so the code shows the pattern. On a real project, weigh the setting for the field against a label printed in the markup. No plugin file is edited. Rung 4: report both to the vendor.

**Verify.** With the filters, the markup contains `<label for="tw-email">` and the link has the text "RSS feed", and the scan on that page reads 0 problems. With the setting alone, the field is labelled but the empty link remains, so check both.

## 4. The menu toggle that is a `<div>`

**Understand.** Not reported by the scanner on its own. Found by keyboard: Tab never reaches the control.

**Trace.** The parent's `header.php` prints `<div class="menu-toggle">`, and its script toggles a class. Source: theme template.

**Fix.** Rung 2, override from your own code. The child overrides `header.php` with a real `<button type="button">` carrying `aria-expanded` and `aria-controls`, and a small script keeps `aria-expanded` in step with the open state.

**Verify.** At a narrow width, keyboard only: Tab reaches the button, Enter opens the menu with `aria-expanded="true"`, Space closes it. Whether a screen reader announces it well is not checked.
