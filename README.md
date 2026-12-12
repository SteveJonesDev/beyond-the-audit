# Beyond the Audit: Accessibility Remediation in WordPress

Slides and demo files for the WordPress Accessibility Meetup talk.

The framework: **Understand, Trace, Fix, Verify.** The escalation ladder: setting, filter or hook, replace, report upstream.

## The demo site

A fictional site, "Harbor", with accessibility issues planted on purpose.

- `demo/themes/harbor/`: the parent theme, with the bugs. Never edit it.
- `demo/themes/harbor-child/`: where every fix lives.
- `demo/plugins/tidewatch-signup/`: a fictional vendor plugin with a placeholder-only field and an icon-only link.
- `demo/plugins/demo-content/`: seeds pages and 420 posts when activated.

### Read the fixes as a walkthrough

The git history is the walkthrough. The `demo-start` tag is the broken site. Each commit after it is one fix: where the issue comes from, the fix, and how it was verified (including what was not checked).

```
git log --oneline demo-start..main
```

### Run it

Copy the four folders above into `wp-content/themes` and `wp-content/plugins` of any WordPress install, then activate the `harbor-child` theme and both plugins. Install the free Accessibility Checker plugin to scan a page in the editor.

Acts 2 and 4 of the talk (the sitewide report and the AI demo through the MCP) use Accessibility Checker Pro. The free plugin scans one post at a time. The method applies to the results of any scanner.

## The slides

```
npm install
npm run dev     # live preview
npm run build   # static copy in docs/, speaker notes stripped
```
