# Host integration

A host installs `kumwe/extension-sdk` and consumes canonical SDK objects directly.

## Manifest and binding

1. Parse the signed package manifest once through `ExtensionManifest` and `ManifestContributions`.
2. Apply host-owned semantic and admission rules to that validated canonical graph.
3. Create the restricted extension container and an `ExtensionBindingRegistrar` bound to the package owner.
4. Invoke the package's `ExtensionBindingProvider::bind()` exactly once.
5. Reconcile recorded bindings with `ManifestContributions::executableBindingRequirements()`.
6. Reject undeclared, foreign, wrong-kind, duplicate or missing required bindings.
7. Activate declarative contributions and executable bindings only after admission succeeds.

The host must not reconstruct SDK declaration DTOs from raw arrays. Use typed contribution getters and
lookups where the SDK publishes a type; interpret `declarations()` only for host-semantic surfaces that do
not have an SDK DTO.

## Policy boundary

Package inspection returns neutral findings and evidence. The host decides whether those facts permit
installation, activation or execution. It may enrich its decision record, but it must not rewrite the SDK
report or maintain a parallel scanner.

Execution contexts are host-issued provenance capabilities. Extensions may read neutral request and actor
identity fields, but they never receive raw grants, principals, sessions or an authorization gateway.
Authorization and resource-policy enforcement happen before invoking extension code and again at the
host-owned data/service boundary.

Custom actions and views receive a detached `CustomBusinessContext` in Business Surface Contract
0.2.0. Pass that exact object to `BusinessRecordReadRequest` during the callback. The host retains the
authorized execution context and resolves only the object issued to the current invocation. Matching
coordinates, copies, and expired callbacks grant no access. Keep authorization in host services.

## Declarative authority

Routes, events, jobs, projections, policies, Studio documents and other contributions come only from the
validated manifest. Executable provider code supplies implementations for declared IDs; it cannot create a
second declarative relationship. Per-route renderer capabilities close over the validated owner and view or
template, so extension code cannot select another route surface at render time.

## Studio authoring targets

Manifest schema 7 with contribution SPI 5 accepts `contributions.composition.authoring_targets`.
Each entry carries the canonical JSON string of one Studio declaration in its `canonical` member.
See the [product editor fixture](../resources/fixtures/generations/manifest-7/kumwe.json).
Schema 6 continues to accept only `documents` and `host_bindings` under `composition`.

Retrieve declarations through `$manifest->contributions()->studioAuthoringTargets()` or use
`studioAuthoringTarget($identifier)` for an exact match. Treat a missing target as unavailable.
Each target preserves its signed bytes and returns a fresh `stdClass` from `document()`.
Producer validates the `authoring-target` declaration. The SDK requires the declaring package's
namespace on the target ID, owner ID, surface and every resource type. Its owner version must
match the package version. Core and Studio namespaces are reserved.

With Producer 0.13.0 and Studio 0.1.0-beta.27, set `coreLayout.includeProductionContent` to
`true` to place Studio content beside extension blocks. List extension block types in
`coreLayout.acceptedChildTypes` and require each block definition in `contributionDependencies`.
Studio supplies its own production types. Set `coreLayout.includeProductionPresentation`
to `true` to enable Studio's design controls for the layout. Either option changes layout
revisions, so regenerate the host's layout locks and migrate stored references before
switching an existing target.

For hosted previews, the host supplies the Studio draft binding and renders the draft
with its own presentation pipeline. Validate the target, resource and permissions for
each preview. Extensions keep declaring their blocks through the existing manifest.

The host resolves core and active, trusted extension targets through the same admission path.
Check the current site, resource, eligibility, capabilities, contribution dependencies and save
policy before exposing the editor, then recheck authority on operations. Reject ambiguous targets,
missing dependencies, stale generations and disabled owners. A declaration does not grant access
to a resource, create a capability or register executable code. Keep server-side context, layout
policy and grant decisions under host control.
