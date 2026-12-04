"""Upload a retained container artifact to an explicitly configured training host."""
import hashlib, json, os, pathlib, re, shlex, subprocess

def require(name, pattern=None):
    value = os.environ.get(name, '')
    if not value or (pattern and not re.fullmatch(pattern, value)):
        raise ValueError(f'Missing or invalid {name}')
    return value
host = require('SSH_HOST', r'[A-Za-z0-9.-]+')
user = require('SSH_USER', r'[a-z_][a-z0-9_-]*')
port = require('SSH_PORT', r'[0-9]{1,5}')
app = require('APP_NAME', r'abek-(php|django)')
target = require('TARGET', r'staging|training-production')
host_port = require('HOST_PORT', r'[0-9]{2,5}')
container_port = require('CONTAINER_PORT', r'80|8000')
expected = require('EXPECTED_SHA', r'[a-f0-9]{40}')
release = json.loads(pathlib.Path('release/release.json').read_text())
assert release['commit'] == expected and release['app'] == app
archive = pathlib.Path('release/image.tar.gz')
assert hashlib.file_digest(archive.open('rb'), 'sha256').hexdigest() == release['sha256']
keydir = pathlib.Path(os.environ['RUNNER_TEMP']) / 'abek-ssh'
keydir.mkdir(mode=0o700, exist_ok=True)
key = keydir / 'key'
known = keydir / 'known_hosts'
key.write_text(require('SSH_PRIVATE_KEY') + '\n'); key.chmod(0o600)
known.write_text(require('SSH_KNOWN_HOSTS') + '\n'); known.chmod(0o600)
options = ['-i', str(key), '-o', 'BatchMode=yes', '-o', 'StrictHostKeyChecking=yes', '-o', f'UserKnownHostsFile={known}']
destination = f'{user}@{host}'
ssh = ['ssh', *options, '-p', port, destination]
remote_dir = None
try:
    remote_dir = subprocess.check_output([*ssh, 'mktemp -d /tmp/abek-release.XXXXXXXX'], text=True).strip()
    assert re.fullmatch(r'/tmp/abek-release\.[A-Za-z0-9]+', remote_dir)
    subprocess.run(['scp', *options, '-P', port, str(archive), f'{destination}:{remote_dir}/image.tar.gz'], check=True)
    args = [app, target, host_port, container_port, expected, release['sha256'], remote_dir]
    command = 'bash -s -- ' + ' '.join(shlex.quote(arg) for arg in args)
    subprocess.run([*ssh, command], input=pathlib.Path('scripts/remote-deploy.sh').read_text(), text=True, check=True)
finally:
    if remote_dir:
        subprocess.run([*ssh, 'rm -rf -- ' + shlex.quote(remote_dir)], check=False)
    key.unlink(missing_ok=True)
    known.unlink(missing_ok=True)
