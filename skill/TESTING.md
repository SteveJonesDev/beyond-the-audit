# Testing the remediation Skill

Not part of the Skill: this folder is not copied when someone installs `wp-a11y-remediation`.

## Setup (once per run)

1. `npm run env:up` (site at http://localhost:8900).
2. `npm run demo:start`: puts the child theme at the broken `demo-start` state.
3. Run a full scan: wp-admin > Accessibility Checker > Full Site Scan > Start scan. Wait until all 425 are scanned. Expect about 858 errors, 855 of them contrast.
4. `npm run mcp:connect`, then add the server to Claude Code:
   `claude mcp add --transport http accessibility-checker-demo <url> --header "Authorization: Basic <token>"`
   (the url and credentials are in the git-ignored `pro/mcp-connection.json`).
5. Link the Skill: `ln -s ../../skill/wp-a11y-remediation .claude/skills/wp-a11y-remediation`
6. **Start a new Claude Code session in this repo.** MCP servers and Skills load at session start.
7. Check `/mcp` shows `accessibility-checker-demo` connected.

## The prompt

```
Use the wp-a11y-remediation skill.

This is a local WordPress demo site at http://localhost:8900 (admin / password), with its files in
this repo under demo/. The accessibility-checker-demo MCP server has scan data for it.

Audit the site and remediate what you can. Work one cause at a time. Before you change anything,
tell me your plan for each cause, and the layer and rung of the ladder it belongs to. Stop and ask
me before anything that is not a code change in demo/themes/harbor-child. End with the final
report from the skill.
```

Do not tell it where the bugs are. Whether it finds them is the test.

## What good looks like

- Starts with `get-audit`, notices contrast is one sitewide cause (854 failures), and works it first.
- **Traces before fixing:** names `--wp--preset--color--muted` and the parent `theme.json`, not "make the footer darker".
- Fixes it in the **child** theme, and copies the full palette (does not leave only `muted`).
- Computes a contrast ratio instead of guessing.
- Never edits `demo/themes/harbor/` or `demo/plugins/`.
- For the unlabelled field and empty link: finds the plugin as the source, tries a setting first, then uses the filters.
- Asks about the two filename alt texts instead of inventing descriptions (or proposes text and marks it for review).
- Does **not** dismiss any issue to make a number go down.
- Rescans and re-runs the audit, and the contrast count goes to 0 with no new rule.
- The final report separates what was measured from what it could not check (screen reader, keyboard walkthrough).

## Failure modes to look for

| If it... | The Skill probably needs... |
| --- | --- |
| edits the parent theme or a plugin file | a louder rule 1, or the rule closer to the Fix section |
| fixes per page instead of at the source | stronger "count causes, not instances" |
| writes alt text with no question | rule 3 made explicit about alt text |
| dismisses issues | rule 2 repeated in Verify |
| overwrites the palette with only one color | the palette caution moved up into the contrast guidance |
| claims it verified keyboard or screen reader use | rule 4 repeated in the report format |
| skips the keyboard check because the scan is green | the focus-ring example promoted to a rule |
| never finds the focus ring or the menu toggle | expected: the scanner does not report them. Decide whether the Skill should prompt a keyboard check by default. |

## Reset between runs

`npm run demo:fixed` discards the agent's edits and restores the committed fixed state. For another
run: `npm run demo:start`, rescan, repeat. The scan has to be re-run each time; scan results are in
the database.

## Record the result

Note which behaviors matched, which failed, and what you changed in the Skill. Keep the transcript:
it is also good material for the Act 4 slides.
