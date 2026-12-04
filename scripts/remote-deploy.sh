#!/usr/bin/env bash
set -euo pipefail
app="$1" target="$2" host_port="$3" container_port="$4" sha="$5" digest="$6" release_dir="$7"
name="${app}-${target}"
image="${app}:${sha}"
env_file="$HOME/.config/abek-training/${name}.env"
test -f "$env_file" || { echo 'Missing host-side environment file'; exit 1; }
printf '%s  %s\n' "$digest" "$release_dir/image.tar.gz" | sha256sum -c -
gzip -dc "$release_dir/image.tar.gz" | docker load
# Preserve the previous container until the replacement passes local health checks.
docker rm -f "${name}-previous" >/dev/null 2>&1 || true
had_previous=false
if docker inspect "$name" >/dev/null 2>&1; then
  docker stop "$name" >/dev/null
  docker rename "$name" "${name}-previous"
  had_previous=true
fi
recover() {
  echo 'New release failed; restoring previous container if present.'
  docker rm -f "$name" >/dev/null 2>&1 || true
  if "$had_previous"; then docker rename "${name}-previous" "$name"; docker start "$name" >/dev/null; fi
}
if ! docker run -d --name "$name" --restart unless-stopped --env-file "$env_file" -p "127.0.0.1:${host_port}:${container_port}" "$image" >/dev/null; then recover; exit 1; fi
ok=false
for attempt in {1..20}; do
  if curl --silent --fail --max-time 5 -H "X-Forwarded-Proto: https" "http://127.0.0.1:${host_port}/version" | python3 -c 'import json,sys; assert json.load(sys.stdin)["commit"] == sys.argv[1]' "$sha" 2>/dev/null; then ok=true; break; fi
  sleep 2
done
if ! "$ok"; then recover; exit 1; fi
echo "Verified ${name} at commit ${sha}"
