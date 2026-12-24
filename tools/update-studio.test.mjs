import assert from 'node:assert/strict';
import test from 'node:test';
import { isNewer, verifyRelease } from './update-studio.mjs';

test('only strictly newer stable Producer versions may advance the SDK', () => {
    assert(isNewer('0.9.1', '0.10.0'));
    assert(!isNewer('0.12.0', '0.11.0'));
    assert(!isNewer('0.12.0', '0.12.0'));
    assert.throws(() => isNewer('0.12.0', 'dev-main'));
    assert.throws(() => isNewer('0.12.0', '1.0.0'));
});

test('GitHub, Packagist source and the published dist must agree', () => {
    const commit = '1'.repeat(40);
    const release = { tag_name: 'v0.10.0', draft: false, prerelease: false };
    const record = {
        version: release.tag_name,
        source: { url: 'https://github.com/kumwe/producer.git', reference: commit },
        dist: { reference: commit },
    };
    assert.deepEqual(verifyRelease(release, record, commit), { version: '0.10.0', ref: commit });
    assert.throws(() => verifyRelease({ ...release, draft: true }, record, commit));
    assert.throws(() => verifyRelease(release, record, '2'.repeat(40)));
    record.dist.reference = '3'.repeat(40);
    assert.throws(() => verifyRelease(release, record, commit));
});
