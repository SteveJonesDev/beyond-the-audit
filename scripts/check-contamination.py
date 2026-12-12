#!/usr/bin/env python3
"""Check a Skill test run for reads of the answer key.

usage: check-contamination.py <session.jsonl>

Looks at the session and any subagent transcripts beside it (the subagents' calls only,
when there are any) and lists tool calls that reach the answers: git history, the original
repo's path, the slides, the worked examples, the demo-start tag, or Claude's own session
files. Any hit means the run is not a clean test. It cannot catch every route (an agent can
search the whole disk), so also skim the transcript.
"""
import json, re, sys, pathlib

LEAK = re.compile(
    r"git\s+(log|show|checkout|restore|cat-file|ls-tree|reflog|fetch|remote)\b"
    r"|HEAD:|demo-start|harbor-examples|TESTING\.md|HANDOFF|slides(\.public)?\.md"
    r"|beyond-the-audit(?!-cleanroom)|\.claude/projects/(?![^\"]*cleanroom)|\.claude\.json", re.I)

def calls(path):
    for line in open(path):
        if not line.strip():
            continue
        r = json.loads(line)
        c = (r.get("message") or {}).get("content")
        if not isinstance(c, list):
            continue
        for b in c:
            if b.get("type") == "tool_use" and b.get("name") != "SubagentHandback":
                yield b["name"], json.dumps(b["input"])

def main():
    main_f = pathlib.Path(sys.argv[1])
    subs = sorted((main_f.with_suffix("") / "subagents").glob("*.jsonl"))
    files = subs or [main_f]
    hits = 0
    for f in files:
        for name, inp in calls(f):
            m = LEAK.search(inp)
            if m:
                hits += 1
                i = max(0, m.start() - 60)
                print(f"{f.name[:24]:<24} {name:<10} ...{inp[i:i+200]}")
    print(f"\n{hits} call(s) reaching the answers, in {len(files)} transcript(s).",
          "CLEAN" if hits == 0 else "NOT a clean test: review the hits above.")

main()
