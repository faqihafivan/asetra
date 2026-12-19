import { defineConfig } from '@playwright/test';

export default defineConfig({
    testDir: './e2e',
    timeout: 600_000,
    expect: {
        timeout: 30_000,
    },
    fullyParallel: false,
    workers: 1,
    retries: 0,
    reporter: [['list']],
    outputDir: 'test-results/demo-video',
    use: {
        baseURL: 'http://127.0.0.1:8089',
        viewport: { width: 1920, height: 1080 },
        video: {
            mode: 'on',
            size: { width: 1920, height: 1080 },
        },
        screenshot: 'off',
        trace: 'off',
        actionTimeout: 45_000,
        navigationTimeout: 60_000,
    },
    projects: [
        {
            name: 'demo-chromium-1080p',
            use: {
                browserName: 'chromium',
                launchOptions: {
                    executablePath: 'C:\\Users\\faqih\\AppData\\Local\\ms-playwright\\chromium-1248\\chrome-win64\\chrome.exe',
                },
            },
        },
    ],
});
