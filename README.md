# ABEK Systems — PHP CI/CD lab

A real server application using PHP 8.4 with Apache. Demonstration course calculator, health endpoint `/health`, release metadata `/version`, automated tests and container delivery exercises. No accounts, payments or database are needed.

## Run locally

```sh
php tests/run.php
php -S 127.0.0.1:8081 -t public scripts/router.php
```

Or run `docker compose up --build` for local staging and training production (loopback only). Compose uses development settings for Django; it is not a public deployment configuration.

## Delivery

PR → runtime checks → container build and smoke check → main release artifact → staging (when enabled) → instructor selects a successful staging run → production approval → deploy same container archive → version check. Rollback selects an earlier successful staging run. Release archives expire after **7 days**; proof files after 30 days.

The GitHub-hosted CI pipeline works without a deployment server. Live deployments remain disabled until a company-controlled Linux Docker host, HTTPS proxy and environment secrets are configured. This lab does not provision or purchase hosting. Node.js's static Cloudflare Pages hosting cannot run this backend.

- [Hosting and GitHub setup](docs/SETUP.md)
- [Exercises](docs/EXERCISES.md)
- [Evidence worksheet](evidence/WORKSHEET.md)
- [Verification status](evidence/STATUS.md)

Publish this directory as its own repository. Never upload the parent company website or its credentials.
