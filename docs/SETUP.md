# Hosting and repository setup

## GitHub

Public repository under `abek-systems`. Protect `main`: require pull request, one approving review, passing **php checks**, resolve conversations, no force push/deletion, include admins. Instructors have Maintain; cohort team has Write on lab repositories only. Each student uses an individual account.

Create `staging` and `training-production` environments, restricted to branch `main`. Production requires an instructor reviewer; disable administrator bypass. For independent approval, enable prevent self-review once at least two instructors are available.

## Backend hosting

Use a company-designated Linux x86_64 training host with Docker Engine, Bash, gzip, sha256sum, curl and Python 3.11+. The deploy user needs Docker access, which is effectively host-administrator access: use a dedicated training machine, not the live company website or LMS server. This repository does not provision a server or incur hosting charges. An existing suitable host may avoid additional hosting cost; any new service requires a separate company decision.

Provide separate HTTPS staging and training-production hostnames through a reverse proxy. Containers bind to **127.0.0.1** only. Suggested ports: PHP 8081/8082; Django 8083/8084. Never expose the development server publicly.

For each environment configure these GitHub Actions values:

| Kind | Name | Value |
|---|---|---|
| Variable | SSH_HOST | Training host DNS name |
| Variable | SSH_USER | Dedicated deployment user |
| Variable | SSH_PORT | SSH port, usually 22 |
| Variable | HOST_PORT | Unique loopback port for app/environment |
| Variable | DEPLOY_URL | Actual HTTPS staging or production URL |
| Secret | SSH_PRIVATE_KEY | Dedicated training deploy key |
| Secret | SSH_KNOWN_HOSTS | Verified host key entry (include [host]:port for custom port) |

Store keys directly in GitHub environment secrets. Verify the host fingerprint via a trusted company channel. The workflow does not trust a fresh `ssh-keyscan` result. No secrets belong in source, artifacts, screenshots or chat.

On the host, create private directory `~/.config/abek-training` (mode 700). For each app/environment create mode-600 file named `abek-php-staging.env` or `abek-php-training-production.env`. PHP can use an empty file. Django requires:

```text
DJANGO_SECRET_KEY=<unique random secret for this environment>
DJANGO_ALLOWED_HOSTS=<actual hostname>,127.0.0.1
DJANGO_DEBUG=false
DJANGO_HTTPS=true
TRUST_PROXY=true
```

For Django, the trusted reverse proxy must overwrite `X-Forwarded-Proto` and preserve Host. Include 127.0.0.1 for host-side health checks; the public probe uses HTTPS. If SSL redirect is enabled, host health requests must carry X-Forwarded-Proto: https from the trusted loopback probe. The app is stateless and intentionally has no database. Do not add real user data to this lab.

Once both environments and host are ready, set repository variable `DEPLOYMENTS_ENABLED=true` and merge a new PR. Before that, CI runs but staging is skipped. The production validator rejects runs without a successful staging job.

## Release and rollback

After main CI and staging pass, Actions → **Promote or roll back training production** → Run workflow on `main` → enter the successful **CI and staging** numeric run ID → choose `release` or `rollback`. Review the selected commit and approve the environment gate.

The workflow downloads the same archive, checks SHA-256, verifies its commit, uploads it through pinned-host-key SSH and loads the container. It preserves the prior container until a local version check passes, restoring it if startup fails. Replacement causes a short interruption; this is a single-host training deployment. Public smoke checks confirm the HTTPS URL and commit after deployment. A proxy/public-smoke failure needs investigation and, if required, an explicit rollback.

Use an earlier successful run for rollback, within seven days while the artifact still exists. The workflow never rebuilds an older release. Save proof artifacts and links before expiry.
