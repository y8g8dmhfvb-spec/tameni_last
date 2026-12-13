const { execSync } = require('child_process');

const steps = [
    { name: 'Controller Compatibility', cmd: 'npm run test:controller' },
    { name: 'Frontend Assets Network (jQuery & Swal Deduplication)', cmd: 'npm run test:assets' },
    { name: 'Step 6 Waiting A11y & Mobile', cmd: 'npm run test:a11y' },
    { name: 'Serial Modal Multi-Viewport A11y (Chromium & WebKit)', cmd: 'npm run test:modal-a11y' },
    { name: 'BCare Form Interactive E2E', cmd: 'npm run test:bcare-interactive' },
    { name: 'Waiting Page Multi-Viewport & Pixel Diff (Chromium & WebKit)', cmd: 'npm run test:waiting-visual' }
];

console.log('🚀 Running Full E2E & Accessibility Test Suite sequentially...\n');

for (const step of steps) {
    console.log(`▶️  Starting: ${step.name}...`);
    try {
        execSync(step.cmd, { stdio: 'inherit', env: { ...process.env, E2E_BROWSERS: process.env.E2E_BROWSERS || 'chromium,webkit' } });
        console.log(`✅ Passed: ${step.name}\n`);
    } catch (e) {
        console.error(`❌ Failed at step: ${step.name}`);
        process.exit(1);
    }
}

console.log('🎉 ALL SUITES PASSED CLEANLY WITH ZERO REGRESSIONS!');
