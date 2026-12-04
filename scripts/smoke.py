import json, os, time, urllib.request
base = os.environ['DEPLOY_URL'].rstrip('/')
expected = os.environ.get('EXPECTED_SHA')
last = None
for attempt in range(12):
    try:
        def get(path):
            with urllib.request.urlopen(base + path, timeout=15) as response:
                assert response.status == 200
                return response.read()
        assert b'ABEK Systems' in get('/')
        assert json.loads(get('/health')).get('status') == 'ok'
        release = json.loads(get('/version'))
        assert release['commit'] and release['version']
        if expected:
            assert release['commit'] == expected, 'Deployed commit does not match approved release'
        print(json.dumps({'url': base, 'result': 'passed', **release}, indent=2))
        break
    except Exception as error:
        last = error
        if attempt == 11:
            raise
        time.sleep(5)
