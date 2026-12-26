# Changelog

## Unreleased

- Standardize package badges and current installation, host and release documentation.
- Replace completed handover/readiness documents with the durable release record and dependency contract.
- Preserve legacy published records in independent verification while digest-binding the current record path.

Notable changes to `kumwe/extension-sdk` are recorded here in
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) format.

## 0.4.7 — 2026-12-27

- Accept the exact detached view or action context from Business Surface Contract 0.2.0 in record read requests. The host checks invocation identity and current disclosure permissions.
- Generate components using Extension SDK 0.4.7.

## 0.4.6 — 2026-12-24

- Select Producer 0.13.0 and Studio 0.1.0-beta.27 for extension targets.
- Generate components using Extension SDK 0.4.6.
- Propose matching SDK upgrades daily after Producer reaches GitHub and Packagist. The build and candidate workflows read one verified Producer commit.

## 0.4.5 — 2026-12-23

- Align extension targets with Producer 0.12.0 and Studio 0.1.0-beta.26 for hosted
  draft previews. The host supplies the renderer and controls access to each draft.
- Generate components with SDK 0.4.5. Manifest schema 7 and contribution SPI 5 stay unchanged.

## 0.4.4 — 2026-12-21

- Use Producer 0.11.0 to validate Studio 0.1.0-beta.25 targets. Extensions can opt into
  Studio's production blocks and design controls alongside their own declared blocks.
- Generate component projects with SDK 0.4.4. Manifest schema 7 and contribution SPI 5 stay unchanged.

## 0.4.3 — 2026-12-21

- Use Producer 0.10.0 for the Studio 0.1.0-beta.22 contract shared with Kumwe App.
  Extension blocks and authoring targets retain manifest schema 7 and contribution SPI 5.
- Generate component projects with SDK 0.4.3 so their Studio dependency matches the host.

## 0.4.2 — 2026-12-12

- Generate component projects with SDK 0.4.2 and Computation 0.3.4 in development. The SDK CLI
  and generated tests now use Engine 1.0.4. The production PHP API stays portable.
- Select Producer 0.9.0 to share Studio 0.1.0-beta.14 with the App. Manifest schema 7,
  contribution SPI 5 and the public SDK contracts remain unchanged.

## 0.4.1 — 2026-12-12

- Pin Producer 0.8.0 so extensions and their host share Studio 0.1.0-beta.13. Manifest schema 7,
  SPI 5 and the public SDK contracts stay unchanged.
- Generate new component projects with SDK 0.4.1.

## 0.4.0 — 2026-12-12

- Add manifest schema 7 and contribution SPI 5 for extension-owned Studio authoring targets.
  Producer validates the signed canonical declaration. The SDK binds it to its package identity
  and version, leaving launch eligibility and authorization to the host.
- Retain schemas 1–6 and the six existing composition document kinds. Include a schema 7 product
  editor fixture with a grid and matching two-column pattern, and pin new projects to SDK 0.4.0.

## 0.3.7 — 2026-12-12

- Select Producer 0.7.0 so hosts and extensions share Studio 0.1.0-beta.11 authoring targets
  with optional core layout settings. Keep the SDK public API and other dependencies unchanged.
- Pin newly generated component projects to SDK 0.3.7.

## 0.3.6 — 2026-09-30

- Select Producer 0.6.0 so host applications can adopt the Studio canvas keyboard-accessibility
  correction with a coherent dependency set. Preserve the SDK public API and all other dependencies.
- Generate extension scaffolds against this exact SDK successor.

## 0.3.5 — 2026-09-29

- Select Producer 0.5.0 so host applications can adopt the Studio outline keyboard-accessibility
  correction with a coherent dependency set. Preserve the SDK public API and all other dependencies.
- Generate extension scaffolds against this exact SDK successor.

## 0.3.4 — 2026-09-29

- Select Producer 0.4.0 as the exact Studio document-schema dependency so host applications can
  adopt Studio beta.7 and its consecutive-save and localized hosted-control fixes without conflicting
  SDK requirements. Preserve the SDK's public API and all other dependency selections.
- Generate extension scaffolds against this exact SDK successor.

## 0.3.3 — 2026-09-23

- Select the published successor releases Administrator Contract 0.2.2, Portal Contract 0.2.2,
  Integration 0.2.4, Idempotency 0.1.3, Record Model 0.1.4, Record Query 0.1.4, Reporting 0.1.5 and
  Business Surface Contract 0.1.4 at their exact tag commits in the runtime requirement, the stable
  source selection, the candidate dependency evidence and both CI checkouts. Their release records now
  carry ledger identifiers the Kumwe App can adopt: Integration CS-027, Record Query MIG/CS-039,
  Record Model MIG/CS-040, Reporting MIG/CS-041, Portal Contract CS-037, Administrator Contract CS-036,
  Business Surface Contract CS-038, and the Idempotency record serialized in the StrictYaml subset.
- Keep the runtime source, the public API and every other selection unchanged; generated scaffolds
  select this exact SDK successor.

## 0.3.2 — 2026-09-10

- Select published Automation 0.2.2 and Integration 0.2.3 together. Their installed examples now use
  the consumer Composer autoloader, while their runtime source and public signatures remain unchanged.
  Keep both source CI lanes and dependency evidence at those exact released commits.
- Select Reporting 0.1.4 at its published tag commit so its exact Integration requirement
  agrees with the SDK's Integration 0.2.3 selection.
- Resolve production dependencies through Packagist without the former access-control and business-policy
  VCS repository overrides; generated scaffolds select this exact SDK successor.

- Align independent native verification with the published Engine and binding 1.0.1 source bundles,
  signed `ci.yml` subjects, complete quality inventories and compressed embedded archive identities.
  Admit later prerequisite receipts only against every immutable source/corpus commitment; require the
  genuine binding receipt when building a scoped fixture. Release qualification remains a separate observed check.

## 0.3.1 — 2026-09-10

- Select the published, independently verified `kumwe/producer` 0.3.0 (tag `v0.3.0`, commit
  `65d0a10ce39954738f091ec4b5e2626768053c8d`) as the Studio document-schema authority in the exact runtime
  requirement, the stable source selection, the candidate dependency evidence and both CI checkouts, so a
  consumer that already pins Producer 0.3.0 resolves this SDK without an alias. The SDK reads the same
  `StudioDocumentSchemaRegistry`, `CanonicalJson` and `CanonicalEncodingException` exports it read from 0.2.2;
  Producer 0.3.0 adds its Deployment layer without changing them.
- Generate scaffolds against this exact successor version.

## 0.3.0 — 2026-09-07

- Ship governed Version 2 API, capability and service manifests, full source-derived API documentation,
  explicit construction examples and the SDK ownership handoff; preserve canonical classification and generation contracts.
- Prove generated projects from the SDK archive, stable published dependencies without native runtime,
  and complete independently verified extraction package sets with a clean offline production replay.

- Require a coherent exact stable PHP dependency selection, select the published extraction dependency train including Producer 0.2.2,
  and reject drift between Composer, dependency records and either CI workflow with regression coverage.
- Correct the public scaffolder API reference and replace obsolete PHP development-dependency claims
  with the actual remaining native, scaffold and ordered-release prerequisites.
- Move portable SDK definitions to their canonical package owners and require explicit canonical encoder injection.
- Exercise the actual native runtime and exact dependency source graph in both SDK test lanes.
- Preserve the verified source graph and Composer lock across production reinstallation when branches are merged mid-job.
- Select published Business Surface Contract 0.1.3, Reporting 0.1.3 and their final exact shared dependency commits.
- Record the canonical API successor as 0.3.0 and generate scaffolds against that exact version;
  publication remains the maintainer-merged release workflow's responsibility.

## 0.2.5 — 2026-09-07

- Unify PR and post-rebase release gates, dynamic release identity, tested publication retries,
  and administrator setup across the package family. Preserve immutable release and dependency evidence requirements.

- Reject empty test suites/cases, own record-query complexity/cursor/projection and zoned-time boundary tests, and enforce package test ownership.
- Require protected main and immutable stable publication, with tested release-heading and integrity refusals.
- App composition, authorization, persistence, lifecycle and delivery tests remain host-owned.

## [0.2.4] - 2026-09-02

### Fixed

- `bin/kumwe-extension` composed its package inspector from constructors the 0.2.0 reset had
  deleted, so every real command — `build`, `inspect`, `evidence` and `conformance` — fatalled
  before reading its target and only `help` worked. The command now composes the same
  `PackageInspector`, `DeterministicPackageBuilder`, `PackageEvidenceInspector` and
  `StaticConformanceRunner` the PHP API exposes, and the suite executes every lane as a subprocess
  against scaffold output, holding each to its exit code and report.
- The complete-component scaffold generated two declaration mirrors, `Integration\IntegrationDefinitions`
  and `Definition\BusinessDefinitions`, importing five `Spi` types that do not exist
  (`EventSchemaDefinition`, `QueueContributionDefinition`, `ScheduleContributionDefinition`,
  `ReportDefinition`, `EntityTypeDefinition`), and the schema-4 generation fixture carried the same
  dead `Definitions` mirror. Those declarations are manifest sections the SDK validates, not values
  any SPI callback receives, so the mirrors are removed rather than the types invented. A new suite
  scaffolds and packages the component and autoloads, import-resolves and reflection-checks every
  generated class in the package and in all six generation fixtures.
- The scaffold's generated handlers called declaration methods the SDK does not define, so an
  installed component crashed on its first event, job and durable delivery: `ItemDomainListener`
  passed the event object to `DomainListenerDefinition::accepts()`, which takes the event type,
  schema version and sensitivity; `DigestJobHandler` called `JobContributionDefinition::type()`,
  which is `identifier()`; `ItemIntegrationConsumer` called a non-existent
  `EventConsumerDefinition::accepts()`, which is an `eventType()` comparison plus
  `acceptsVersion()`. The schema-4 fixture's listener, consumer, webhook transport, job and
  projection builder made the same calls. All are corrected, and the SDK suite now executes the
  generated listener, consumer, job handler and projection builder — and the fixture's handlers —
  against definitions built from the generated manifest and real event, context and writer values,
  asserting the ledger and projection effects and every refusal; the generated PHPUnit suite is
  run as well.

### Removed

- Dead SPI: `Spi\Presentation\{AdministratorRouteRenderer,PortalRouteRenderer,PortalRenderer}`, byte-identical
  duplicates of the `Spi\Binding\Http` renderers that nothing referenced, and
  `Spi\Runtime\{ExtensionEventRegistrar,ExtensionRouteRegistrar}`, the code-side registrars the
  0.2.0 reset had withdrawn but left classified public, documented against host classes that no
  longer exist. The contract records follow, and `docs/migration-map.json` is reconciled against
  kumwe/app `201ef18a`, the commit that completed adoption: the registrars join the `replaced` set,
  every retained type the App has since deleted now records its canonical successor, and the
  remaining retained closures are re-derived from that source.

### Added

- Unit coverage for `Spi\Identity\Domain\Capability`: the accepted grammar, trim and lowercase
  normalisation, value equality, and every bounds and grammar refusal.

## [0.2.3] - 2026-09-01

### Fixed

- Restored an exact-contract acceptance check on the projection declaration:
  `ProjectionDefinition::accepts(string $eventType, int $schemaVersion)` mirrors the listener and
  webhook definitions, so a builder can fail closed on an event outside its declared sources. The
  scaffold's generated `ItemProjectionBuilder` called exactly this check but 0.2.0 shipped the
  declaration without it, which made every scaffolded component crash on its first projected event.

## [0.2.2] - 2026-09-01

### Added

- KIS graphical route coverage at the graph boundary for schema-4 and newer packages: every
  administrator or portal GET route must be declared as an area-matched interface surface whose
  capabilities include the route capability, and every such surface must resolve back to its owned
  graphical GET route. The pre-extraction host enforced exactly this fail-closed rule; 0.2.0 and
  0.2.1 validated declared surfaces structurally but let a graphical package omit its interface
  declaration entirely.

## [0.2.1] - 2026-09-01

### Added

- Graph validation for the declarative content-publication section: `content.translation_groups`
  entries now prove closed shape, bounded unique locales, a fallback drawn from the declared
  locales, and — critically — that no signed package claims a content set outside its own
  namespace. The 0.2.0 validator only counted these declarations, so a manifest could claim a
  foreign vendor's content group.

### Fixed

- Admit executable event bindings — domain listeners, consumers, projection sources and webhook
  event types — to platform events in the host's `core.` namespace, whose schemas the host owns and
  enforces at activation. The 0.2.0 graph validator wrongly required every bound event type to be
  declared and owned by the signed manifest itself, which refused the canonical platform pattern of
  extensions observing `core.business_record.mutated`. Own events keep the full in-manifest schema
  requirement, and foreign vendor events remain inadmissible from a signed manifest.

## [0.2.0] - 2026-08-29

### Added

- Canonical `Kumwe\Extension` manifest, SPI, binding, package-inspection and author-tooling APIs.
- Complete signed-manifest-bound executable bindings for HTTP routes, field presentation, integration,
  automation, reporting, custom business surfaces, conversion providers and Studio previews.
- Typed immutable execution declarations, bounded business-record query values, idempotency identity,
  field-presentation constraints and host-neutral request/context values.
- Neutral immutable package inspection snapshots, archive limits, evidence and attestation reports, and
  domain-separated package signatures with hostile-input coverage.
- The `kumwe-extension` command line entry, installed as a Composer binary, reporting the same
  fact-only `build`, `inspect`, `evidence` and `conformance` lanes as the PHP API.
- Max-level PHPStan, Composer audit, strict autoload validation and production-only autoload smoke gates.

### Changed

- Reset contract, fixture and scaffold ownership to canonical SDK identities. Historical host API pins,
  parity ledgers and migration maps are no longer shipped as runtime or release authority.
- Made the manifest the sole declarative source; providers now bind executable behavior only to validated
  identifiers and hosts retain semantic admission policy.
- Declared canonical library dependencies explicitly instead of copying or translating their types.
- Adopted the released `kumwe/producer ^0.2` line as the Studio document-schema authority. The
  release chain completed in order — Studio's governed `studio-v0.1.0-beta.3` prerelease published
  its verified browser archive and detached checksum, Producer re-pinned from those public
  downloads and released 0.2.0 — so the requirement declares a published release rather than a
  development pin.

### Removed

- Code-side route, event and composition declaration registrars.
- Host-specific namespace records, compatibility bridges, aliases and dual declaration paths.

## [0.1.1] - 2026-08-28

### Added

- Initial release automation and direct canonical-namespace extraction plan.

## [0.1.0] - 2026-08-28

### Added

- Initial manifest artifacts, scaffold, package toolchain and conformance runner.
