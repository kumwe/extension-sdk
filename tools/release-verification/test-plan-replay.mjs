import assert from 'node:assert/strict';
import { replayStatus } from './plan-replay.mjs';
import pair from './native-releases.json' with { type: 'json' };

const inputs = { event: 'pull_request', changed: false, portable: [], pair };
const noRequest = () => assert.fail('A required replay must not depend on an availability probe.');
for (const change of [{event: 'workflow_dispatch'}, {event: 'unknown'}, {changed: true}, {portable: [{}]}]) {
  assert.equal(replayStatus({...inputs, ...change}, noRequest), 'required');
}
const restored = structuredClone(pair);
delete restored.engine.evidence.actions_artifact;
restored.engine.evidence.zip_uri = restored.engine.attestation.zip_uri.replace('attestation.zip', 'evidence.zip');
assert.equal(replayStatus({...inputs, pair: restored}, noRequest), 'required');

// Test the historical receipts even after a recovery replaces their Actions references.
const historical = structuredClone(pair);
for (const owner of [historical.engine, historical.extension]) {
  if (!owner.evidence.actions_artifact) {
    const {name, version} = owner;
    const engine = name === 'kumwe/engine';
    owner.evidence.actions_artifact = {
      repository: 'kumwe/extension-sdk', name: `native-release-evidence-${name.slice(6)}-${version}`,
      id: engine ? 10171071655 : 10171695487, run_id: engine ? 34524489571 : 34526160790,
      verifier_commit: engine ? '7a2d7e5e8161dd0b81f91c870b1f42337b0ac40d' : 'baba11a2a7b5dd65827885b561e543d8e7c634b1',
    };
    delete owner.evidence.zip_uri;
  }
}
inputs.pair = historical;
const owners = [historical.engine, historical.extension];
const later = Date.parse('2027-01-01T00:00:00Z');
const empty = {total_count: 0, artifacts: []};
const api = (change = {}, inventory = empty) => endpoint => {
  const artifact = owners.map(owner => owner.evidence.actions_artifact).find(record =>
    endpoint === `repos/${record.repository}/actions/runs/${record.run_id}`
    || endpoint === `repos/${record.repository}/actions/runs/${record.run_id}/artifacts`);
  assert.ok(artifact);
  if (endpoint.endsWith('/artifacts')) return inventory;
  return {id: artifact.run_id, repository: {full_name: artifact.repository}, head_sha: artifact.verifier_commit,
    status: 'completed', conclusion: 'success', created_at: '2026-09-10T20:00:00Z', ...change};
};
for (const event of ['pull_request', 'push']) {
  const calls = [];
  assert.equal(replayStatus({...inputs, event}, endpoint => { calls.push(endpoint); return api()(endpoint); }, later), 'unavailable');
  assert.equal(new Set(calls).size, 4);
}
assert.equal(replayStatus(inputs, api(), Date.parse('2026-10-01T00:00:00Z')), 'required');
for (const inventory of [{total_count: 1, artifacts: [{}]}, {...empty, artifacts: [{}]}, {}]) {
  assert.equal(replayStatus(inputs, api({}, inventory), later), 'required');
}
for (const change of [{id: 0}, {conclusion: 'failure'}, {status: 'queued'}, {head_sha: 'bad'}, {repository: {}}, {created_at: null}]) {
  assert.throws(() => replayStatus(inputs, api(change), later), /Unexpected original verifier run/);
}
assert.throws(() => replayStatus(inputs, () => { throw new Error('HTTP 403'); }, later), /HTTP 403/);
for (const mutate of [owner => { owner.attestation.zip_sha256 = '0'.repeat(64); },
  owner => { owner.attestation.member_sha256 = '0'.repeat(64); }, owner => { owner.evidence.actions_artifact.id++; }]) {
  const bad = structuredClone(inputs);
  mutate(bad.pair.extension);
  assert.throws(() => replayStatus(bad, api(), later), /attestation|verifier run/);
}
console.log('Historical receipt, artifact retention and strict replay scheduling tests passed.');
