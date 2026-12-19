# Workflow — college-utilities

Project workflow for the standalone `exactsports/college-utilities` Composer
library. The extractor consumes this package through its Composer lock.

## Review and merge policy

- Every agent PR opens as a draft against `main`. The cockpit marks ready and
  merges after the gates pass.
- CI requires successful `test-unit` and `phpstan` jobs from
  `.github/workflows/tests.yml` on the current PR head. Skipped or cancelled
  jobs do not establish a successful gate.
- `.github/workflows/claude-code-review.yml` is the fleet review workflow.
  Require an actual Claude review ending in
  `REVIEW-VERDICT: PASS head=<full SHA>` for the current head. A successful
  workflow alone does not establish a review verdict.
- Report `SHIP_READY college-utilities#<PR number> <PR URL> <full head SHA>`
  only after the real checks succeed and the exact-head review passes.

The initial workflow bootstrap requires a cockpit-approved exception to the
Claude review gate. The Claude action validates that its workflow already
exists unchanged on the default branch, so it cannot review the PR that
installs itself. The bootstrap must pass the real test and PHPStan jobs before
cockpit promotion. Subsequent PRs use the full exact-head gate above.

## Local verification

Use PHP 8.4 and Composer 2, matching the hosted workflow.

```sh
composer install --no-interaction --prefer-dist
composer test
composer analyse -- --memory-limit=512M --no-progress
```

The package has no application database, frontend build, or production deploy
step. It intentionally resolves development dependencies from `composer.json`
as a library. The consuming extractor pins the tested revision in its own lock.

## Dependency rollout

The NAIA correction introduces a canonical enum value and a deprecated readable
alias. Merge the package compatibility PR first, then repin the extractor to the
merged main revision, verify its independent CI/review, and deploy before the
targeted data correction. Preserve compatibility with old snapshot values
through the consumer rollout.
