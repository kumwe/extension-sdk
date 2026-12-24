// Prepare a patch release for the exact published Producer and its Studio contract.
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { createHash } from 'node:crypto';
import { appendFileSync, readFileSync, writeFileSync } from 'node:fs';

const read = file => readFileSync(file, 'utf8');
const readJson = file => JSON.parse(read(file));
const writeJson = (file, record, indent = 2) => writeFileSync(file, JSON.stringify(record, null, indent) + '\n');
const edit = (file, fn) => writeFileSync(file, fn(read(file)));
const hash = file => createHash('sha256').update(readFileSync(file)).digest('hex');
const remote = url => JSON.parse(execFileSync('curl', ['-fsSL', '--retry', '3', '--proto', '=https', '--max-time', '90', url],
    { maxBuffer: 8388608 }));

export function isNewer(current, next) {
    assert.match(current, /^0\.\d+\.\d+$/);
    assert.match(next, /^0\.\d+\.\d+$/);
    return next.localeCompare(current, 'en', { numeric: true }) > 0;
}

export function verifyRelease(release, packagist, commit) {
    assert.match(release.tag_name, /^v0\.\d+\.\d+$/);
    assert(!release.draft && !release.prerelease);
    assert.match(commit, /^[a-f0-9]{40}$/);
    assert.equal(packagist.version, release.tag_name);
    assert.equal(packagist.source.url, 'https://github.com/kumwe/producer.git');
    assert.equal(packagist.source.reference, commit);
    assert.equal(packagist.dist.reference, commit);
    return { version: release.tag_name.slice(1), ref: commit };
}

function studioVersion(ref) {
    assert.match(ref, /^[a-f0-9]{40}$/);
    const pin = remote('https://raw.githubusercontent.com/kumwe/producer/' + ref + '/resources/studio-contract/PIN.json');
    assert.equal(pin.release_readiness.status, 'ready');
    assert.match(pin.source.release, /^0\.1\.0-beta\.\d+$/);
    return pin.source.release;
}

function prepare(current, next, studio) {
    const sdk = readJson('resources/capabilities/v1.json').release;
    assert.match(sdk, /^0\.4\.\d+$/);
    const version = '0.4.' + (Number(sdk.split('.')[2]) + 1);
    const selected = 'resources/source-ci-dependencies.json';
    const sources = readJson(selected);
    sources['kumwe/producer'] = { ref: next.ref, version: next.version };
    writeJson(selected, sources);
    const candidates = 'resources/source-candidate-dependencies.json';
    const records = readJson(candidates);
    Object.assign(records.find(entry => entry.package === 'kumwe/producer'), {
        version: next.version, requested_ref: next.ref,
    });
    writeJson(candidates, records);
    edit('composer.json', text => text.replace('"kumwe/producer": "' + current + '"', '"kumwe/producer": "' + next.version + '"'));
    for (const file of ['docs/host-integration.md', 'tests/Case/ConformanceRunnerTest.php']) {
        edit(file, text => text.replace(current, next.version).replace(/0\.1\.0-beta\.\d+/, studio));
    }
    for (const file of ['docs/dependencies.md', 'tests/Case/GeneratedSourceAutoloadTest.php',
        'resources/extension-scaffold/complete-component/composer.json.tpl']) {
        edit(file, text => text.replace(sdk, version));
    }
    for (const file of ['public-api/v1', 'public-api/signature-details-v1', 'capabilities/v1', 'service-map/v1']) {
        edit('resources/' + file + '.json', text => text.replace('"release": "' + sdk + '"', '"release": "' + version + '"'));
    }
    const pin = readJson('resources/PIN.json');
    for (const item of pin.files) item.sha256 = hash('resources/' + item.file);
    writeJson('resources/PIN.json', pin, 4);
    edit('docs/release-record.md', text => text
        .replace(/("path": "(resources\/[\w/.-]+)",\n +"sha256": ")[a-f0-9]{64}/g, (_, prefix, path) => prefix + hash(path))
        .replace('CHANGELOG.md ' + sdk, 'CHANGELOG.md ' + version));
    const date = new Date().toISOString().slice(0, 10);
    edit('CHANGELOG.md', text => text.replace('## ' + sdk + ' —', '## ' + version + ' — ' + date +
        '\n\n- Select Producer ' + next.version + ' and Studio ' + studio + ' for extension targets.\n' +
        '- Generate components using Extension SDK ' + version + '.\n\n## ' + sdk + ' —'));
    for (const check of ['verify-dependency-selection', 'verify-v2-metadata']) {
        execFileSync('php', ['tools/' + check + '.php'], { stdio: 'inherit' });
    }
    if (process.env.GITHUB_OUTPUT) appendFileSync(process.env.GITHUB_OUTPUT, 'version=' + next.version + '\n');
}

if (import.meta.main) {
    const current = readJson('composer.json').require['kumwe/producer'];
    const api = 'https://api.github.com/repos/kumwe/producer';
    const release = remote(api + '/releases/latest');
    const latest = remote('https://repo.packagist.org/p2/kumwe/producer.json').packages['kumwe/producer'][0];
    if (latest.version !== release.tag_name) {
        console.log('Waiting for GitHub and Packagist to agree on the latest Producer.');
    } else if (isNewer(current, release.tag_name.slice(1))) {
        const commit = remote(api + '/commits/' + release.tag_name).sha;
        const next = verifyRelease(release, latest, commit);
        const previous = studioVersion(readJson('resources/source-ci-dependencies.json')['kumwe/producer'].ref);
        const studio = studioVersion(next.ref);
        if (studio.localeCompare(previous, 'en', { numeric: true }) > 0) {
            prepare(current, next, studio);
        } else {
            console.log('Producer has no newer Studio contract.');
        }
    } else {
        console.log('No newer Producer release.');
    }
}
