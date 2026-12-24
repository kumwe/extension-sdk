# Dependency and toolchain contract

The SDK consumes canonical package contracts directly. [composer.json](../composer.json) is the
authority for exact runtime and development versions. `resources/source-ci-dependencies.json`
and `resources/source-candidate-dependencies.json` identify the selected source commits; the
dependency-selection gate checks both records, Composer requirements and CI checkouts.

Manifest parsing, inspection, deterministic builds and scaffolding receive a
`Kumwe\CanonicalJson\CanonicalEncoder` explicitly. PHPUnit conformance bridges require an
explicit `canonicalEncoder()` implementation. Producer retains its own Studio canonical profile.
`ManifestIdentifierPolicies` selects Contribution policies for SDK manifest surfaces.

## Studio dependency updates

[Propose Studio updates](../.github/workflows/update-studio.yml) checks daily for a newer Producer.
Run the workflow manually on the default branch to check immediately, or run
`node tools/update-studio.mjs` from a clean checkout with Node 24, PHP 8.5 and curl.

The updater waits until the GitHub tag and Packagist source and dist coordinates agree. It checks
the released Studio pin, refreshes the SDK patch version and scaffold, and opens a review PR.
Both source workflows read the same exact Producer SHA from `resources/source-ci-dependencies.json`.
The dependency check rejects conflicting metadata and the source installer verifies the checkout.
Existing proposals stay untouched. Inspect failures before retrying with a corrected dependency.

Allow Actions to create PRs and approve the generated checks, or supply a repository-scoped
`STUDIO_UPDATE_TOKEN` with Contents and Pull requests write permissions to start CI automatically.
Merge only after source and published dependency checks pass. The existing SDK release workflow
publishes the merge. Kumwe App can then propose the coordinated Studio update.

## Optional native author tooling

The production PHP API and generated production extensions require only the encoder contract.
The CLI and generated development tests use `kumwe/computation` 0.3.4 with the native
`kumwe_engine` 1.0.4 extension. Set `KUMWE_NATIVE_EXPECTED_TUPLE` to the **path of a readable
JSON file**. The CLI reads that file on every invocation. It expects `capabilities`,
`extension_version`, `embedded_engine_commit`, `embedded_source_sha256` and
`binding_build_digest`. The build digest binds PHP, Zend API, platform, compiler flags,
sanitizer mode and ABI metadata.

Use the compatibility file derived from the verified binding source and build metadata.
[Source CI](../.github/workflows/ci.yml) runs `php tools/expected-tuple.php` in the pinned
binding checkout before loading the extension. Never derive expected values by querying
the runtime under test.

From a Composer project with SDK 0.4.6, Computation 0.3.4 and the extension loaded, place the
verified file at `candidate-compatibility.json` and the generated source in `generated-component/`.
Use a fresh output path outside the source tree.

```sh
export KUMWE_NATIVE_EXPECTED_TUPLE="$(pwd -P)/candidate-compatibility.json"
php vendor/bin/kumwe-extension build "$(pwd -P)/generated-component" --output="$(pwd -P)/component.zip"
php vendor/bin/kumwe-extension inspect "$(pwd -P)/component.zip"
```

The [scaffold consumer](../tools/verify-scaffold-consumer.php) runs these commands using
the installed SDK archive and the compatibility file supplied by CI.

## Consumer verification

The complete source gate builds the pinned native toolchain and runs SDK behavior, archive and
generated-project checks. Generated projects install their own dependencies, execute their own
PHPUnit suite, then reinstall production dependencies and load the real generated delivery code.
The separate published-dependency archive consumer runs without the native extension.

Within one CI job, production reinstallation may reuse the verified Composer plan and lock
after checking unchanged SDK inputs, dependency commits, trees and clean contents. Initial
installation verifies remote coordinates; stable tags are rechecked on reinstallation.
Snapshots from another job and changed inputs are refused.

Source tests and dependency installation do not independently attest a release. See
[release qualification](release-qualification.md) for exact archive and complete graph checks,
and [architecture](architecture.md) for construction, authority and lifetime boundaries.
