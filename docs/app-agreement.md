# The App agreement

This document records the contract between the extension SDK and Kumwe Core/App, its
consuming host. Every clause is written so a second consumer — another platform admitting Kumwe
extension packages — needs no new agreement. The [charter](../CHARTER.md) states what the SDK is;
this states what a consumer may rely on and what it owes.

## The pin protocol

1. The App pins this package **exactly** — no version ranges while the SDK is `0.x`, and an exact
   pin remains the recommendation after — and records the SDK version it qualified in its own
   release evidence.
2. A change reaches the App only as a **deliberate re-pin**: SDK release first, then one App
   change that bumps the pin, with its own review and its own evidence (the compatibility-fixture
   replay). No stage may be skipped; nothing floats.
3. The contract moves only by **succession**: a published generation is frozen forever, and new
   capability arrives as a new generation beside the old ones. The App never carries a local
   divergence of the contract — a need the pinned contract cannot express is raised as an issue
   in this repository and lands as an SDK release, never as an App-side patch, paraphrase, or
   widened generation.
4. The [SDK contract check](../tools/verify-contract.php) recomputes `surface_digest` for all seven
   manifest and five SPI generations. It also checks each fixture manifest against its record.
   [App RC1's `extension:contract` command](https://github.com/kumwe/app/blob/94c80023cf4f4309ed41e3b8def4517a41b10969/tools/verify-extension-contract.php)
   checks the installed resource inventory and file SHA-256 values against the SDK's
   [resource pin](../resources/PIN.json). It relies on the SDK for generation digest calculation.
   Either check failing blocks acceptance of the pin.

## The canonical-name contract

1. The canonical `Kumwe\Extension\...` names are the only names. The App consumes them directly:
   its adoption change migrates every reference — imports, FQCN strings, docblocks, and its
   classification records — to canonical names and retires every historical `Kumwe\App\...`
   name. No translation layer exists, and none ever will: a historical name does not resolve
   after adoption.
2. The migration map ([`migration-map.json`](migration-map.json)) is **generated from the
   classification**, never hand-maintained, so a public type cannot be missed: every classified
   public type is recorded in exactly one of `moved` — its canonical name here, the rename the
   adoption change performs on every reference — or `retained` — its App retention with the
   closure members that block it.
3. The classification's recorded FQCNs are re-recorded at canonical names **once**, in the
   adoption change, as a deliberate generation action — legitimate because no third-party
   extension was ever published against the historical names. The seven manifest generations retain
   their [canonical fixtures](../resources/contract/generations.json). The host must test lifecycle
   behavior separately. App RC1 exercises [activation for generations 1–5](https://github.com/kumwe/app/blob/94c80023cf4f4309ed41e3b8def4517a41b10969/tests/Integration/Extension/ManifestGenerationLifecycleIntegrationTest.php)
   and [the generated component lifecycle](https://github.com/kumwe/app/blob/94c80023cf4f4309ed41e3b8def4517a41b10969/tests/Integration/Extension/GeneratedExtensionLifecycleIntegrationTest.php)
   in distinct tests.
4. New public types are born canonical: they appear under `Kumwe\Extension\...` only. There is
   no second namespace for any public type, existing or new.

## The shared-inspector invariant

Compare findings for the same archive bytes, SDK version, limits and
[inspection scope](../src/Package/PackageEvidenceScope.php). The SDK's
[`evidence` command](../bin/kumwe-extension) requests `Authoring` scope. The
[App admission policy](https://github.com/kumwe/app/blob/94c80023cf4f4309ed41e3b8def4517a41b10969/src/Extension/Application/Package/PackageAdmissionPolicy.php)
requests `Authoring` in scan mode and `Package` when the authoring scan is off.
Both scopes collect package evidence. Authoring also checks source conventions,
text encoding and the README.

The [App installer](https://github.com/kumwe/app/blob/94c80023cf4f4309ed41e3b8def4517a41b10969/src/Extension/Infrastructure/DoctrineExtensionManager.php)
passes the inspected snapshot to the SDK's `PackageEvidenceInspector` with the policy's
chosen scope. For matching inputs, consumers must preserve the findings, stable reasons
and order. The host then applies its own policy. An authoring report alone cannot
predict whether a host will admit an extension.

## What the consumer keeps

The mirror of the charter's never-clauses, as the consumer's obligations to itself: admission
policy (whether an inspected package may enter), trust registries, trust state and revocation,
lifecycle activation, and capability gating are the App's to decide and enforce. The SDK hands
the App findings, digests, signatures, and reports; the App answers every "may this?" question
with its own authority and its own storage, and does not push those answers back down into this
package.
