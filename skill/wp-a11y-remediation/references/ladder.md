# The escalation ladder

Climb from the bottom. Each rung up costs more and risks more.

## 1. Setting

Look first for an option that already does this. Plugin and theme settings pages, the Customizer, Site Editor styles and Global Styles. Accessibility Checker has one-click fixes for common patterns.

Use it when: the product already has a switch for the behavior.

One-click fixes are settings, but they are not magic. Many infer what to add (a label from a placeholder, for example) and some run in the browser. Try the fix on a local site, read the rendered result, and rescan. A fix may solve one issue on a page and do nothing for another, so check each. Record whether it solved the issue, solved part, or did not fit.

## 2. Filter, hook or override

Your own code changes the output without touching the source.

- **A filter the plugin exposes.** Search the plugin for `apply_filters(` around the output you are tracing. Add a callback from the child theme's `functions.php` or a small plugin. Example: a plugin that prints a placeholder-only field and exposes a filter for field definitions. Set the field's label there.
- **Template override.** Copy the template into the child theme and change it. Only the copy changes. Note that you now own that file: when the parent updates, review whether the parent's version changed.
- **`theme.json` / styles.** A child `theme.json` overrides the parent's values. Palettes are replaced as a whole list, so copy all entries. Add CSS in the child's stylesheet for the rest.
- **Where the code lives.** A child theme for presentation. A small plugin or mu-plugin if the fix should survive a theme change.

Use it when: the product exposes a seam, or the change is presentation or markup of your own template.

## 3. Replace

Swap the component: a different plugin, a core block instead of a custom one, a theme that gets the basics right.

Use it when: there is no seam, the component is wrong in many ways, or upstream is unmaintained. Ask first. It changes behavior, content and cost.

## 4. Report upstream

Always, even when rungs 1 to 3 solved it for this site. A good report has:

- What is wrong, in one sentence, and for whom (keyboard users, screen reader users, low vision).
- The WCAG criterion and level.
- Steps to reproduce on a clean install, with the version.
- The markup or CSS that causes it, and a suggested change.
- A note that you have a workaround, so they know it is not blocking you.

Keep a copy. The workaround may need removing once upstream fixes it.
