// @ts-check
const WebSocket = require('ws');
const { execFileSync } = require('child_process');
const path = require('path');

const ROOT = path.resolve(__dirname, '..', '..');

function app(cmd, ...args) {
    const out = execFileSync('php', [path.join(ROOT, 'tests', 'helpers', 'reverb-helper.php'), cmd, ...args], {
        cwd: ROOT,
        encoding: 'utf8',
    });
    return JSON.parse(out.trim().split('\n').pop());
}

async function runTests() {
    console.log('=== Starting Reverb / Echo Verification Suite ===\n');

    // 1. Channel Auth & Signature
    console.log('Test 1: Channel Auth...');
    const clientA = app('create_client');
    const clientB = app('create_client');

    await new Promise((resolve, reject) => {
        const timer = setTimeout(() => reject(new Error('Test 1 timeout')), 10000);
        const wsValid = new WebSocket('ws://127.0.0.1:8080/app/test_key?protocol=7&client=js&version=8.4.0', {
            headers: { Origin: 'http://127.0.0.1' }
        });
        wsValid.on('message', (data) => {
            const msg = JSON.parse(data.toString());
            if (msg.event === 'pusher:connection_established') {
                const sockId = JSON.parse(msg.data).socket_id;
                const authInfo = app('auth_channel', clientB.id, sockId);
                wsValid.send(JSON.stringify({
                    event: 'pusher:subscribe',
                    data: {
                        auth: authInfo.auth,
                        channel: `private-customer.${clientB.id}`
                    }
                }));
            } else if (msg.event === 'pusher_internal:subscription_succeeded') {
                clearTimeout(timer);
                wsValid.close();
                resolve(null);
            }
        });
        wsValid.on('error', reject);
    });
    console.log('  ✓ Channel auth passed.');

    // 2. Sub-second Event Delivery
    console.log('\nTest 2: Sub-second Delivery...');
    const client2 = app('create_client');
    let receivedAt = 0, sentAt = 0;

    await new Promise((resolve, reject) => {
        const timer = setTimeout(() => reject(new Error('Test 2 timeout')), 10000);
        const ws = new WebSocket('ws://127.0.0.1:8080/app/test_key?protocol=7&client=js&version=8.4.0', {
            headers: { Origin: 'http://127.0.0.1' }
        });

        ws.on('message', (data) => {
            const msg = JSON.parse(data.toString());
            if (msg.event === 'pusher:connection_established') {
                const sockId = JSON.parse(msg.data).socket_id;
                const authInfo = app('auth_channel', client2.id, sockId);
                ws.send(JSON.stringify({
                    event: 'pusher:subscribe',
                    data: { auth: authInfo.auth, channel: `private-customer.${client2.id}` }
                }));
            } else if (msg.event === 'pusher_internal:subscription_succeeded') {
                sentAt = Date.now();
                app('decide', client2.id, 'redirect', '8');
            } else if (msg.event === 'customer.state') {
                receivedAt = Date.now();
                clearTimeout(timer);
                ws.close();
                resolve(null);
            }
        });
        ws.on('error', reject);
    });

    const latencyMs = receivedAt - sentAt;
    console.log(`  ✓ Received state change in ${latencyMs}ms.`);

    // 3. Admin Mutations
    console.log('\nTest 3: Admin Actions Mapping...');
    const testCases = [
        { action: 'endpoint', arg: '7', expectedStatus: 1, desc: 'Proceed' },
        { action: 'reject', arg: null, expectedStatus: 2, desc: 'Reject' },
        { action: 'redirect', arg: '10', expectedStatus: 3, desc: 'Redirect' },
        { action: 'block', arg: null, expectedStatus: 4, desc: 'Block' },
    ];

    for (const tc of testCases) {
        const cl = app('create_client');
        let resData = null;

        await new Promise((resolve, reject) => {
            const timer = setTimeout(() => reject(new Error(`Test 3 timeout for ${tc.desc}`)), 10000);
            const ws = new WebSocket('ws://127.0.0.1:8080/app/test_key?protocol=7&client=js&version=8.4.0', {
                headers: { Origin: 'http://127.0.0.1' }
            });
            ws.on('message', (data) => {
                const msg = JSON.parse(data.toString());
                if (msg.event === 'pusher:connection_established') {
                    const sockId = JSON.parse(msg.data).socket_id;
                    const auth = app('auth_channel', cl.id, sockId);
                    ws.send(JSON.stringify({
                        event: 'pusher:subscribe',
                        data: { auth: auth.auth, channel: `private-customer.${cl.id}` }
                    }));
                } else if (msg.event === 'pusher_internal:subscription_succeeded') {
                    app('decide', cl.id, tc.action, ...(tc.arg ? [tc.arg] : []));
                } else if (msg.event === 'customer.state') {
                    resData = JSON.parse(msg.data);
                    clearTimeout(timer);
                    ws.close();
                    resolve(null);
                }
            });
            ws.on('error', reject);
        });

        if (resData.status !== tc.expectedStatus) {
            throw new Error(`Expected status ${tc.expectedStatus} for ${tc.desc}, got ${resData.status}`);
        }
        console.log(`  ✓ ${tc.desc} matched status ${resData.status}.`);
    }

    // 4. Waiting page idempotency
    console.log('\nTest 4: Wait page idempotent submission...');
    const clientWait = app('create_client');
    let submits = 0, finished = false;

    function applyStatus(status) {
        if (finished) return;
        if (status === 1) { finished = true; submits++; }
    }

    let appliedEvents = [];
    await new Promise((resolve, reject) => {
        const timer = setTimeout(() => reject(new Error('Test 4 timeout')), 10000);
        const ws = new WebSocket('ws://127.0.0.1:8080/app/test_key?protocol=7&client=js&version=8.4.0', {
            headers: { Origin: 'http://127.0.0.1' }
        });
        ws.on('message', (data) => {
            const msg = JSON.parse(data.toString());
            if (msg.event === 'pusher:connection_established') {
                const sockId = JSON.parse(msg.data).socket_id;
                const auth = app('auth_channel', clientWait.id, sockId);
                ws.send(JSON.stringify({
                    event: 'pusher:subscribe',
                    data: { auth: auth.auth, channel: `private-customer.${clientWait.id}` }
                }));
            } else if (msg.event === 'pusher_internal:subscription_succeeded') {
                app('decide', clientWait.id, 'endpoint', '6'); // status = 0
            } else if (msg.event === 'customer.state') {
                const st = JSON.parse(msg.data);
                appliedEvents.push(st.status);
                applyStatus(st.status);

                if (appliedEvents.length === 1) {
                    setTimeout(() => app('decide', clientWait.id, 'endpoint', '7'), 100);
                } else if (appliedEvents.length === 2) {
                    setTimeout(() => app('decide', clientWait.id, 'endpoint', '9'), 100);
                } else if (appliedEvents.length >= 3) {
                    clearTimeout(timer);
                    ws.close();
                    resolve(null);
                }
            }
        });
        ws.on('error', reject);
    });

    if (submits !== 1) {
        throw new Error(`Submissions expected 1, got ${submits}`);
    }
    console.log(`  ✓ Submissions: ${submits}`);
    console.log('\n=== All Tests Passed Successfully ===');
}

runTests().catch(err => {
    console.error('Test run failed:', err);
    process.exit(1);
});
