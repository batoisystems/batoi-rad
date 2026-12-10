import { test, expect } from '@playwright/test';

test('administrator session and mutation boundaries', async ({ page, baseURL }) => {
  const username = process.env.RAD_TEST_ADMIN_USERNAME || 'admin';
  const password = process.env.RAD_TEST_ADMIN_PASSWORD;
  if (!password) throw new Error('RAD_TEST_ADMIN_PASSWORD is required');

  const origin = new URL(baseURL).origin;
  await page.route('**/*', route => new URL(route.request().url()).origin === origin ? route.continue() : route.abort());

  const monacoRequests = [];
  const retiredAssets = [];
  page.on('request', (request) => {
    const path = new URL(request.url()).pathname;
    if (/\/monaco\//i.test(path)) monacoRequests.push(request.url());
    if (/\/(?:bootstrap[^/]*|jquery[^/]*)\//i.test(path)) retiredAssets.push(path);
  });

  await page.goto('/rad-admin');
  await expect(page.getByRole('heading', { name: 'Sign in to RAD Admin' })).toBeVisible();
  await page.getByLabel('Username').fill(username);
  await page.getByLabel('Password').fill(password);
  await page.getByRole('button', { name: 'Sign in' }).click();
  await expect(page).toHaveURL(/\/rad-admin\/home\/view/);
  await expect(page.locator('meta[name="rad-csrf"]')).toHaveCount(1);
  await expect(page.locator('[data-uif-icon="home"] > svg').first()).toBeVisible();
  expect(await page.evaluate(() => typeof window.BatoiUIF?.mountIcons)).toBe('function');

  await expect(page.locator('main#rad-main-content')).toHaveCount(1);
  await expect(page.locator('h1')).toHaveCount(1);

  const finderTrigger = page.getByRole('link', { name: 'Find an Admin page' });
  const finder = page.getByRole('dialog', { name: 'Find an Admin page' });
  await finderTrigger.press('Enter');
  const pageSearch = finder.getByRole('searchbox', { name: 'Search pages' });
  await expect(pageSearch).toBeFocused();
  await expect(finder.getByRole('link', { name: 'Config Parameters' })).toBeVisible();
  await expect(finder.locator('a[href*="/aiassist"], a[href$="/theme"]')).toHaveCount(0);
  await pageSearch.fill('definitely no matching admin page');
  await expect(finder.getByRole('status')).toHaveText('No matching pages.');
  await expect(finder.getByRole('link')).toHaveCount(0);
  await page.keyboard.press('Escape');
  await expect(finder).toBeHidden();
  await expect(finderTrigger).toBeFocused();
  await page.keyboard.press('Control+k');
  await expect(pageSearch).toBeFocused();
  await page.keyboard.press('Escape');

  const navigationToggle = page.getByRole('button', { name: 'Toggle navigation' });
  const sidebar = page.locator('#rad-sidebar');
  await navigationToggle.click();
  await expect(navigationToggle).toHaveAttribute('aria-expanded', 'false');
  await expect(sidebar).toHaveAttribute('inert', '');
  await navigationToggle.click();
  await expect(navigationToggle).toHaveAttribute('aria-expanded', 'true');
  await expect(sidebar).not.toHaveAttribute('inert', '');
  const firstFocusableClass = await page.evaluate(() => {
    const focusable = Array.from(document.querySelectorAll('a[href], button, input, select, textarea, [tabindex]'));
    const first = focusable.find((element) => !element.hasAttribute('disabled') && element.getAttribute('tabindex') !== '-1');
    return first?.className || '';
  });
  expect(firstFocusableClass).toContain('rad-skip-link');
  await page.locator('.rad-skip-link').focus();
  await expect(page.locator('.rad-skip-link')).toBeFocused();
  await page.keyboard.press('Enter');
  await expect(page.locator('#rad-main-content')).toBeFocused();

  const accessibilityErrors = await page.evaluate(() => {
    const errors = [];
    const visible = (element) => {
      const style = window.getComputedStyle(element);
      return style.display !== 'none' && style.visibility !== 'hidden';
    };
    const accessibleName = (element) => {
      const labelledBy = element.getAttribute('aria-labelledby');
      if (labelledBy) {
        return labelledBy.split(/\s+/).map((id) => document.getElementById(id)?.textContent || '').join(' ').trim();
      }
      return (element.getAttribute('aria-label') || element.getAttribute('title') || element.textContent || '').trim();
    };
    document.querySelectorAll('button, a[href]').forEach((element) => {
      if (visible(element) && accessibleName(element) === '') {
        errors.push(`unnamed ${element.tagName.toLowerCase()}: ${element.outerHTML.slice(0, 240)}`);
      }
    });
    document.querySelectorAll('input:not([type="hidden"]), select, textarea').forEach((element) => {
      const label = element.id ? document.querySelector(`label[for="${CSS.escape(element.id)}"]`) : null;
      if (visible(element) && !label && !element.getAttribute('aria-label') && !element.getAttribute('aria-labelledby')) {
        errors.push(`unlabelled control ${element.getAttribute('name') || element.tagName.toLowerCase()}`);
      }
    });
    return errors;
  });
  expect(accessibilityErrors).toEqual([]);

  const navigation = await page.evaluate(() => performance.getEntriesByType('navigation')[0]?.duration || 0);
  expect(navigation).toBeLessThan(4000);
  expect(await page.locator('script[src], link[rel="stylesheet"]').count()).toBeLessThan(50);

  await page.reload();
  await expect(page).toHaveURL(/\/rad-admin\/home\/view/);
  await expect(page.locator('a[href*="/rad-admin/aiassist"]')).toHaveCount(0);

  await page.goto('/rad-admin/errorlog/view');
  const openPurgeDialog = page.locator('[data-rad-target="#purgeLogsModal"]');
  await openPurgeDialog.press('Enter');
  const purgeDialog = page.getByRole('dialog', { name: 'Purge Old Error Logs' });
  await expect(purgeDialog).toBeVisible();
  await expect(purgeDialog.locator('#purge-confirm')).toBeDisabled();
  await page.keyboard.press('Escape');
  await expect(purgeDialog).toBeHidden();
  await expect(openPurgeDialog).toBeFocused();

  await page.goto('/rad-admin/config/add');
  const parameterName = page.getByLabel('Application Parameter Name');
  await expect(parameterName).toHaveAttribute('aria-invalid', 'false');
  await page.getByRole('button', { name: 'Save', exact: true }).click();
  await expect(page.locator('.uif-error-summary')).toBeVisible();
  await expect(parameterName).toBeFocused();
  await expect(parameterName).toHaveAttribute('aria-invalid', 'true');
  await parameterName.fill('browser_validation');
  await expect(parameterName).toHaveAttribute('aria-invalid', 'false');

  await page.goto('/rad-admin/queue/history');
  const runsTab = page.getByRole('tab', { name: 'Runs' });
  await expect(runsTab).toHaveAttribute('aria-selected', 'true');
  await runsTab.press('ArrowRight');
  const analyticsTab = page.getByRole('tab', { name: 'Analytics' });
  await expect(analyticsTab).toBeFocused();
  await expect(analyticsTab).toHaveAttribute('aria-selected', 'true');
  await expect(page.getByRole('tabpanel', { name: 'Analytics' })).toBeVisible();

  const response = await page.goto('/rad-admin/config/archive/not-a-real-id');
  expect(response?.status()).toBe(405);
  await expect(page).toHaveTitle(/Error 405/);

  await page.goto('/rad-admin/home/view');
  await page.getByRole('button', { name: /Open account menu/ }).press('ArrowDown');
  const logout = page.locator('a[href$="/login/logout"]').last();
  await expect(logout).toBeVisible();
  await logout.click();
  await expect(page).toHaveURL(/\/login/);
  await expect(page.getByText(/Sign in/i).first()).toBeVisible();
  expect(monacoRequests).toEqual([]);
  expect(retiredAssets).toEqual([]);
});
