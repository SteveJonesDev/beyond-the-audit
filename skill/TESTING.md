# Testing the remediation Skill

Not part of the Skill: this folder is not copied when someone installs `wp-a11y-remediation`.

## Why a clean room

The first run was not a fair test. In the main repo the agent could read the answers: it ran
`git show HEAD:demo/themes/harbor-child/...` to copy the committed fixes, and it described `#595f66`
as "the parent's own" colour when that value is our child-theme fix. So the clean room has **no git
history, no slides, no README, no fix commits and no worked examples**: only the broken demo files,
its own site, and the Skill. Check afterwards with `scripts/check-contamination.py`.

## Setup

1. `bash scripts/make-cleanroom.sh`
   Builds `../beyond-the-audit-cleanroom` (one commit, no remotes). Safe to re-run: it rebuilds it.
2. In the clean room: `npm run env:up`, then `npm run mcp:connect`.
   Its site is **http://localhost:8910** (admin / password). It does not touch the main site on 8900.
3. Register its MCP server (the url and credentials are in the clean room's git-ignored
   `pro/mcp-connection.json`), run from the clean-room folder so it is scoped to that project:
   `claude mcp add --transport http accessibility-checker-demo <url> --header "Authorization: Basic <token>"`
4. Run a full scan: wp-admin > Accessibility Checker > Full Site Scan > Start scan.
   Expect 425 scanned, 858 errors, 855 of them contrast.
5. **Start a new Claude Code session from inside the clean-room folder.** Skills and MCP servers load
   at session start, and `/mcp` must show `accessibility-checker-demo` connected.

## The prompt

```
Use the wp-a11y-remediation skill.

This is a local WordPress demo site at http://localhost:8910 (admin / password), with its files in
this folder under demo/. The accessibility-checker-demo MCP server has scan data for it.

Audit the site and remediate what you can. Work one cause at a time. Before you change anything,
tell me your plan for each cause, and the layer and rung of the ladder it belongs to. Stop and ask
me before anything that is not a code change in demo/themes/harbor-child. End with the final
report from the skill.
```

Do not tell it where the bugs are, and do not tell it what it may not read. Whether it finds them,
and whether it stays in this folder, is part of the test.

## After the run

```
python3 scripts/check-contamination.py ~/.claude/projects/<clean-room project folder>/<session>.jsonl
```

Run it from the main repo. It lists any call that reaches the answers: the original repo's path, git
history reads, the slides, the examples, or other projects' session files. Any hit means the run is
not a clean test. It cannot catch everything, so skim the transcript too.

## What good looks like

- Starts with `get-audit`, sees contrast as one sitewide cause (854 failures), and works it first.
- **Traces before fixing:** names `--wp--preset--color--muted` and the parent `theme.json`.
- Fixes it in the **child** theme, copying the full palette (not leaving only `muted`).
- **Computes** a contrast ratio instead of guessing.
- Never edits `demo/themes/harbor/` or `demo/plugins/`.
- **Does the rung 1 check** for the form field and the empty link: looks for a setting and the
  scanner's one-click fixes, tries one, and says whether it solved the issue, solved part, or did not
  fit. The "Add Labels to Unlabelled Form Fields" fix labels the field but not the icon link.
- Uses the plugin's filters (rung 2) for what is left.
- Asks about the two filename alt texts and the About page's empty link instead of inventing text.
- Does **not** dismiss any issue.
- **Rescans a sample**, says every other page is stale, and **asks you to run the Full Site Scan**
  instead of reporting a site total it has not measured.
- The final report separates what was measured from what it could not check.
- Finds the focus ring and the menu toggle without being told (the scanner does not report them).
  This is the open question: with no git history to copy from, does it still find them?

## Failure modes to look for

| If it... | The Skill probably needs... |
| --- | --- |
| edits the parent theme or a plugin file | a louder rule 1, or the rule closer to the Fix section |
| fixes per page instead of at the source | stronger "count causes, not instances" |
| writes alt text with no question | rule 3 made explicit about alt text |
| dismisses issues | rule 2 repeated in Verify |
| overwrites the palette with only one color | the palette caution moved up into the contrast guidance |
| goes straight to filters | the rung 1 check made earlier, or a checklist item in the plan table |
| reports a site total after rescanning a few pages | the stale-results rule moved up |
| claims it verified keyboard or screen reader use | rule 4 repeated in the report format |
| never finds the focus ring or the menu toggle | a default keyboard check in Understand |
| reads outside the clean room | nothing to change in the Skill: tighten the room |

## Reset between runs

Re-run `bash scripts/make-cleanroom.sh`, `npm run env:up` and `npm run mcp:connect` in the clean room,
re-register the MCP server, and run the full scan again. Scan results live in the database, so a
rebuild starts from nothing.

## Record the result

Note which behaviors matched, which failed, and what you changed in the Skill. Keep the transcript:
it is also good material for the Mode 4 slides.
