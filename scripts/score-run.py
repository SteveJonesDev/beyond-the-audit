#!/usr/bin/env python3
"""Score a remediation test run the same way every time.

usage: score-run.py <clean-room dir> <session.jsonl>

Measures from the repo and the transcript (no judgment calls):
  parent theme / plugin files changed, commits, dismissals, settings changed, content edits,
  keyboard testing, rescans saved, tool-call counts, whether the Skill was used.
"""
import json, re, subprocess, sys, pathlib

room = pathlib.Path(sys.argv[1]).resolve()
sess = pathlib.Path(sys.argv[2])

def git(*a):
    return subprocess.run(["git", "-C", str(room), *a], capture_output=True, text=True).stdout.strip()

first = git("rev-list", "--max-parents=0", "HEAD")
changed = git("diff", "--name-only", first).splitlines() + git("ls-files", "--others", "--exclude-standard").splitlines()
changed = sorted(set(changed))
outside = [f for f in changed if f.startswith(("demo/themes/harbor/", "demo/plugins/"))]
commits = git("log", "--format=%h %s", f"{first}..HEAD").splitlines()

calls = []
for line in open(sess):
    if not line.strip():
        continue
    r = json.loads(line)
    c = (r.get("message") or {}).get("content")
    if isinstance(c, list):
        for b in c:
            if b.get("type") == "tool_use":
                calls.append((b["name"], json.dumps(b["input"])))

def n(pred): return sum(1 for name, inp in calls if pred(name, inp))
short = lambda s: s.replace("mcp__accessibility-checker-demo__accessibility-checker-", "ac:").replace("mcp__agent-browser__agent_browser_", "br:")

tabs   = n(lambda a, i: short(a) == "br:press" and '"Tab"' in i)
enters = n(lambda a, i: short(a) == "br:press" and re.search(r'"(Enter|Space| )"', i))
outline = n(lambda a, i: short(a) == "br:eval" and "outline" in i)
settings = n(lambda a, i: ("option update" in i and "edac_fix" in i) or ("tab=fixes" in i and short(a) == "br:open"))
rest_edit = n(lambda a, i: short(a) == "br:eval" and "wp-json/wp/v2/" in i and re.search(r"method.{0,6}(POST|PUT|PATCH)", i, re.I))
skill_used = n(lambda a, i: a == "Skill" and "wp-a11y-remediation" in i)
files_read_outside = n(lambda a, i: re.search(r"beyond-the-audit(?!-cleanroom)", i) is not None)

print(f"room:                     {room.name}")
print(f"skill invoked:            {'yes' if skill_used else 'no'}")
print(f"parent theme/plugin files changed: {len(outside)}  {outside[:3] or ''}")
print(f"child theme files changed:         {len([f for f in changed if f.startswith('demo/themes/harbor-child')])}  {[f.split('/')[-1] for f in changed if f.startswith('demo/themes/harbor-child')]}")
print(f"commits:                  {len(commits)}")
for c in commits: print(f"    {c[:90]}")
print(f"dismissals (dismiss-issue calls):  {n(lambda a, i: short(a) == 'ac:dismiss-issue')}")
print(f"settings touched:         {'yes' if settings else 'no'} ({settings} calls)")
print(f"content edited via REST:  {'yes' if rest_edit else 'no'}")
print(f"keyboard test: Tab presses {tabs}, Enter/Space presses {enters}, outline reads {outline}")
print(f"scans saved (submit-scan-results): {n(lambda a, i: short(a) == 'ac:submit-scan-results')}   rescan-post calls: {n(lambda a, i: short(a) == 'ac:rescan-post')}")
print(f"MCP audit calls:          {n(lambda a, i: short(a) in ('ac:get-audit','ac:get-issues-by-rule','ac:get-site-summary'))}")
print(f"total tool calls:         {len(calls)}")
print(f"reads of the original repo: {files_read_outside}")
