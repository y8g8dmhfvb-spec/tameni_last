// @ts-check
const { defineConfig, devices } = require('@playwright/test');

module.exports = defineConfig({
    testDir: '.',
    testMatch: /.*\.spec\.js$/,
    fullyParallel: true,
    reporter: [['list']],
    use: {
        ...devices['Desktop Chrome'],
        locale: 'ar-SA',
        // يمكن استخدام Chromium مثبّت على النظام عبر PW_CHROMIUM_PATH
        launchOptions: process.env.PW_CHROMIUM_PATH ? { executablePath: process.env.PW_CHROMIUM_PATH } : {},
    },
});
