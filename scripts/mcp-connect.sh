#!/usr/bin/env bash
# Create an MCP connection on the demo site using Pro's own Connection class.
# Writes pro/mcp-connection.json (git-ignored, mode 600). The password is never printed.
set -euo pipefail
cd "$(dirname "$0")/.."

php_code='use EqualizeDigital\AccessibilityCheckerPro\Mcp\Connection;
$u = Connection::get_or_create_ai_user();
if ( is_wp_error( $u ) ) { echo "ERR:" . $u->get_error_message(); return; }
$c = Connection::create( $u, "Demo (local wp-env)" );
if ( is_wp_error( $c ) ) { echo "ERR:" . $c->get_error_message(); return; }
echo "@@" . json_encode( [ "url" => Connection::server_url(), "user" => $u->user_login, "password" => $c["password"] ] ) . "@@";'

out=$(npx --yes @wordpress/env run cli wp eval "$php_code" 2>&1 || true)
json=$(printf '%s' "$out" | python3 -c "import sys,re;m=re.search(r'@@(\{.*?\})@@',sys.stdin.read());print(m.group(1) if m else '')")
if [ -z "$json" ]; then echo "Could not create a connection:"; printf '%s\n' "$out" | grep -E "ERR:|rror" | head -3; exit 1; fi
printf '%s\n' "$json" > pro/mcp-connection.json
chmod 600 pro/mcp-connection.json
python3 -c "import json;d=json.load(open('pro/mcp-connection.json'));print('Saved pro/mcp-connection.json: user',d['user'],'at',d['url'])"
