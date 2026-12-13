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

Needs Docker. This uses [wp-env](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-env/).

```
npm install
npm run env:up      # site at http://localhost:8900  (admin / password)
npm run env:stop
npm run env:reset   # rebuild from scratch
npm run demo:start  # reset to the starting point: broken child theme, About page with file-name alt text
npm run demo:fixed  # the finished state (child theme fixes)
```

`demo:start` refuses to run if the child theme has uncommitted changes. Run `npm run demo:fixed && npm run demo:start`. It resets the About page too (`npm run demo:reset-content` does only that). Run a Full Site Scan afterwards so the stored scan results match the site.

It installs the free Accessibility Checker, activates the `harbor-child` theme and both plugins, and seeds the content. The free plugin scans one post at a time in the editor.

The contrast and AI sections of the talk (the sitewide report and the AI demo through the MCP) use Accessibility Checker Pro. The method applies to the results of any scanner.

**Presenter only:** put the Pro zip in `pro/` and, if wanted, a `license-key.txt`. See `pro/README.md`. Those files are git-ignored. `env:up` picks them up automatically.

## The Skill

`skill/wp-a11y-remediation/` is an agent Skill for the method: Understand, Trace, Fix, Verify, and the escalation ladder. It teaches an agent to trace an issue to its source and fix it without editing parent theme or plugin files. It works from any scanner's output. For the Accessibility Checker MCP tools themselves, pair it with the `accessibility-checker-mcp` Skill.

Copy the `wp-a11y-remediation` folder into your agent's skills folder (for Claude Code, `.claude/skills/`).

## The slides

```
npm install
npm run dev     # live preview
npm run build   # static copy in docs/, speaker notes stripped
```

## License

The code, the demo site, the Skill and the slides are licensed under the [GNU General Public License, version 2 or later](LICENSE) (GPL-2.0-or-later).

The Equalize Digital logo and brand images in `img/` are not covered by that license and are not licensed for reuse.
