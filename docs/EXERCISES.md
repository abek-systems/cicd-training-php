# CI/CD practical exercises

Use only the training repository and environments. Recommended duration: two sessions of 2–3 hours. Instructors configure organization, hosting, secrets and protections before class. Students need PHP 8.4+, Git and individual GitHub accounts.

## 1. Local baseline — 10 marks

Clone the lab; run the local setup commands in README.md. Calculate three seats at ₦5,000. Expected total: ₦15,000. Inspect `/version`. Submit commands, output and calculator screenshot.

## 2. Prove CI blocks a defect — 20 marks

Create `exercise/your-name-calculator`. In `src/Course.php`, deliberately replace `return $seats * $price;` with `return $seats + $price;`. Commit and open a PR. The existing two-seat test must fail. Capture failing test log and blocked merge control. Restore multiplication and push the fix to the **same PR**. Keep both failed and passing run links. Do not delete the test or weaken branch protection.

## 3. Review and staging — 20 marks

Make a small homepage text change on the branch, then have another person review it. Merge after checks pass. Watch automatic staging deployment. Submit PR, review, merge commit, Actions run, staging URL and downloaded smoke proof. The live `/version` commit must equal the main-branch workflow commit (often different from your feature commit).

## 4. Controlled production release — 20 marks

Record production's existing version. Ask the instructor to dispatch promotion using the successful staging run ID. Capture the job waiting for environment approval and show production has not changed. After approval, verify the same commit and build ID as staging. Submit approval/deployment links and smoke proof. Record whether approval was independent or self-approved.

## 5. Rollback — 20 marks

Keep release A's successful staging run ID. Merge a harmless visible text change and release B. Roll back using A's staging run ID with purpose `rollback`. Prove production changes from B back to A. Preserve the run links and before/after metadata. Do this before the 7-day release artifact expiry.

## 6. Handover evidence — 10 marks

Complete the evidence worksheet with stable links and full commit identifiers. Explain CI, continuous delivery, staging, environment secrets and rollback in your own words. Record one failure encountered and how it was resolved. Never submit credentials or recovery codes.

## Instructor acceptance

Award execution marks only for observed evidence, not a copied screenshot or another student's run. Check that a failed test blocks merging, production waits for approval, and rollback restores the earlier artifact. If one of these cannot be observed, mark it pending rather than passed.
