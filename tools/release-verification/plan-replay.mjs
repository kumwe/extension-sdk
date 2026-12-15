import fs from 'node:fs';
import path from 'node:path';
import { createHash } from 'node:crypto';
import { execFileSync } from 'node:child_process';
import { nativeSelection, validateNativeReceipt } from './materialize-native-evidence.mjs';

const root = path.resolve(import.meta.dirname, '../..');
const retention = 90 * 24 * 60 * 60 * 1000;
const read = file => JSON.parse(fs.readFileSync(path.join(import.meta.dirname, file), 'utf8'));
const github = endpoint => JSON.parse(execFileSync('gh', ['api', endpoint], { timeout: 30000 }));

// Only routine maintenance of an unchanged, historical-only selection can report
// unavailable evidence. A requested replay or a new selection must run in full.
export function replayStatus({ event, changed, portable, pair }, api = github, now = Date.now()) {
  const { engine, extension } = nativeSelection(pair);
  const owners = [engine, extension];
  if (!['pull_request', 'push'].includes(event) || changed !== false || portable.length !== 0
    || owners.some(owner => !owner.evidence.actions_artifact)) return 'required';

  for (const owner of owners) {
    const artifact = owner.evidence.actions_artifact;
    const zip = path.join(root, 'evidence', owner.attestation.zip_uri.split('/evidence/')[1]);
    if (!fs.lstatSync(zip).isFile()
      || createHash('sha256').update(fs.readFileSync(zip)).digest('hex') !== owner.attestation.zip_sha256
      || execFileSync('unzip', ['-Z1', zip], {encoding: 'utf8'}).trimEnd() !== owner.attestation.member) {
      throw new Error(`Invalid preserved attestation ZIP for ${owner.name}.`);
    }
    const receipt = validateNativeReceipt(owner, execFileSync('unzip', ['-p', zip, owner.attestation.member]));
    const endpoint = `repos/${artifact.repository}/actions/runs/${artifact.run_id}`;
    const run = api(endpoint);
    const verified = Date.parse(receipt.verified_at);
    const created = Date.parse(run.created_at);
    if (!receipt.provenance?.endsWith(`https://github.com/${artifact.repository}/actions/runs/${artifact.run_id}/artifacts/${artifact.id}`)
      || run.id !== artifact.run_id || run.repository?.full_name !== artifact.repository
      || run.head_sha !== artifact.verifier_commit || run.status !== 'completed' || run.conclusion !== 'success'
      || !Number.isFinite(created) || !Number.isFinite(verified)) {
      throw new Error(`Unexpected original verifier run for ${owner.name}.`);
    }
    const inventory = api(`${endpoint}/artifacts`);
    if (Math.max(created, verified) + retention >= now || inventory.total_count !== 0
      || !Array.isArray(inventory.artifacts) || inventory.artifacts.length !== 0) return 'required';
  }
  return 'unavailable';
}

if (process.argv[1] && path.resolve(process.argv[1]) === import.meta.filename) {
  const { GITHUB_EVENT_NAME: event, REPLAY_BASE: base } = process.env;
  const pair = read('native-releases.json');
  const portable = read('releases.json');
  const changed = !/^[a-f0-9]{40}$/.test(base ?? '') || /^0+$/.test(base)
    || execFileSync('git', ['diff', '--name-only', base, 'HEAD', '--', 'evidence/releases/native',
      'tools/release-verification/releases.json', 'tools/release-verification/native-releases.json',
      'tools/release-verification/native-php-releases.json'], { cwd: root }).length !== 0;
  const status = replayStatus({ event, changed, pair, portable });
  if (status === 'unavailable') {
    const warning = 'Historical replay unavailable. Both original runs are past retention with zero artifacts. '
      + 'Only the preserved receipts were checked. No release qualified or attestation issued.';
    console.log(`::warning::${warning}`);
    const details = [pair.engine, pair.extension].map(({name, evidence}) => {
      const artifact = evidence.actions_artifact;
      const run = `https://github.com/${artifact.repository}/actions/runs/${artifact.run_id}`;
      return `- ${name} — [run ${artifact.run_id}](${run}), artifact ${artifact.id}, SHA-256 \`${evidence.zip_sha256}\``;
    });
    fs.appendFileSync(process.env.GITHUB_STEP_SUMMARY, `\n**${warning}**\n\n${details.join('\n')}\n`);
  }
  fs.appendFileSync(process.env.GITHUB_OUTPUT, `replay=${status}\n`);
}
