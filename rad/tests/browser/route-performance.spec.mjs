import { randomBytes } from 'node:crypto';
import { readFile, writeFile } from 'node:fs/promises';
import { test, expect } from '@playwright/test';

const reportPath = process.env.RAD_TEST_PERFORMANCE_REPORT;
const sampleCount = 20;
const warmupCount = 3;

test.use({ trace: 'off', screenshot: 'off' });

test('measure four release routes on a repeatable fixture', async ({ browser, baseURL }) => {
  test.skip(!reportPath, 'Set RAD_TEST_PERFORMANCE_REPORT to enable the release benchmark');
  test.setTimeout(180_000);

  const password = process.env.RAD_TEST_ADMIN_PASSWORD;
  const fixturePath = process.env.RAD_TEST_PERFORMANCE_FIXTURE;
  if (!baseURL || !password || !fixturePath) {
    throw new Error('The route benchmark needs a base URL, administrator password, and API fixture');
  }
  const base = new URL(baseURL.replace(/\/?$/, '/'));
  const apiPayload = JSON.parse(await readFile(fixturePath, 'utf8'));
  const markerPrefix = 'BatoiRAD-bench-' + randomBytes(8).toString('hex');
  const routes = {
    public: { url: new URL('', base), method: 'GET' },
    api: { url: new URL('api', base), method: 'POST' },
    dashboard: { url: new URL('rad-admin/home/view', base), method: 'GET' },
    database: { url: new URL('rad-admin/appdata/browse/a_benchmark_records', base), method: 'GET' },
  };
  let active;
  const intercept = async route => {
    const request = route.request();
    const url = new URL(request.url());
    if (url.origin !== base.origin) {
      await route.abort();
    } else if (active && url.href === active.url.href && request.method() === active.method) {
      // Correlate browser measurements to this exact request in the RAD access log.
      await route.continue({ headers: { ...request.headers(), 'user-agent': active.marker } });
    } else {
      await route.continue();
    }
  };

  const anonymous = await browser.newContext({ ignoreHTTPSErrors: base.hostname === 'localhost.exp' });
  const authenticated = await browser.newContext({ ignoreHTTPSErrors: base.hostname === 'localhost.exp' });
  try {
    // Routing excludes external assets and disables Chromium's HTTP cache.
    await anonymous.route('**/*', intercept);
    await authenticated.route('**/*', intercept);
    const publicPage = await anonymous.newPage();
    const adminPage = await authenticated.newPage();

    await adminPage.goto(new URL('rad-admin', base).href);
    await adminPage.getByLabel('Username').fill(process.env.RAD_TEST_ADMIN_USERNAME || 'admin');
    await adminPage.getByLabel('Password').fill(password);
    await adminPage.getByRole('button', { name: 'Sign in' }).click();
    await expect(adminPage).toHaveURL(routes.dashboard.url.href);

    const operations = {
      public: () => measurePage(publicPage, routes.public.url, async () => {
        await expect(publicPage).toHaveTitle('Welcome');
        expect(await publicPage.locator('.rad-home-image').evaluate(image => image.naturalWidth)).toBeGreaterThan(0);
      }),
      api: () => measureApi(publicPage, routes.api.url, apiPayload),
      dashboard: () => measurePage(adminPage, routes.dashboard.url, () =>
        expect(adminPage.getByRole('link', { name: 'Application settings' })).toBeVisible()),
      database: () => measurePage(adminPage, routes.database.url, async () => {
        await expect(adminPage.getByRole('cell', { name: /^Benchmark record [0-9]{4}$/ })).toHaveCount(25);
        await expect(adminPage.getByText('Benchmark record 0001', { exact: true })).toBeVisible();
        await expect(adminPage.getByRole('link', { name: 'Next rows' })).toBeVisible();
      }),
    };

    const results = {};
    for (const [name, measure] of Object.entries(operations)) {
      for (let i = 0; i < warmupCount; i++) await measure();
      results[name] = [];
      for (let i = 0; i < sampleCount; i++) {
        const marker = markerPrefix + '-' + name + '-' + i;
        active = { ...routes[name], marker };
        results[name].push({ marker, ...await measure() });
        active = undefined;
      }
    }
    await writeFile(reportPath, JSON.stringify(results, null, 2) + '\n', { mode: 0o600 });
  } finally {
    await Promise.all([anonymous.close(), authenticated.close()]);
  }
});

async function measurePage(page, url, validate) {
  const response = await page.goto(url.href, { waitUntil: 'load' });
  expect(response?.status()).toBe(200);
  expect(page.url()).toBe(url.href);
  await validate();
  await page.waitForFunction(() => performance.getEntriesByType('navigation')[0]?.loadEventEnd > 0);
  return page.evaluate(() => {
    const [navigation] = performance.getEntriesByType('navigation');
    const resources = performance.getEntriesByType('resource').filter(entry =>
      new URL(entry.name).origin === location.origin && entry.startTime <= navigation.loadEventEnd);
    return {
      ms: navigation.duration,
      bytes: navigation.transferSize + resources.reduce((total, resource) => total + resource.transferSize, 0),
    };
  });
}

async function measureApi(page, url, payload) {
  return page.evaluate(async ({ endpoint, body }) => {
    performance.clearResourceTimings();
    const start = performance.now();
    const response = await fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(body),
    });
    const data = await response.json();
    const ms = performance.now() - start;
    if (!response.ok || !data.success || data.data?.rows?.length !== 1
        || data.data.rows[0].a_label !== 'Benchmark record 0501') {
      throw new Error('Unexpected API performance fixture response (' + response.status + ')');
    }
    // Resource Timing can be delivered after the fetch body has been consumed.
    await new Promise(resolve => requestAnimationFrame(resolve));
    return { ms, bytes: performance.getEntriesByName(endpoint).at(-1)?.transferSize ?? 0 };
  }, { endpoint: url.href, body: payload });
}
