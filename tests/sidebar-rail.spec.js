// Collapsed sidebar ("rail"): label tooltips and submenu flyouts. See js/plugins/sidebar-rail.js
import { test, expect } from "@playwright/test";

const FIXTURE = "/tests/fixtures/rail.html";
const PARENT = '.sidebar [href="#menu-config"]';

async function openRail(page) {
  await page.addInitScript(() => {
    localStorage.setItem("mi-ui:sidebar-collapsed", "1");
    localStorage.setItem("mi-ui:theme", "light");
  });
  await page.setViewportSize({ width: 1280, height: 720 });
  await page.goto(FIXTURE);
  await expect(page.locator("body")).toHaveClass(/sidebar-collapsed/);
}

test.describe("collapsed rail (desktop)", () => {
  test.beforeEach(async ({ page }) => openRail(page));

  test("links keep their accessible name", async ({ page }) => {
    await expect(page.getByRole("link", { name: "Usuarios" })).toBeVisible();
    await expect(page.getByRole("link", { name: "Configuración" })).toBeVisible();
  });

  test("shows a tooltip with the label on hover and on focus", async ({ page }) => {
    const tip = page.locator(".sidebar-tooltip");
    await page.locator('.sidebar-link[href="/usuarios"]').hover();
    await expect(tip).toHaveText("Usuarios");
    await expect(tip).toHaveClass(/show/);

    await page.mouse.move(900, 500);
    await expect(tip).not.toHaveClass(/show/);

    await page.locator('.sidebar-link[href="/"]').focus();
    await expect(tip).toHaveText("Inicio");
    await expect(tip).toHaveClass(/show/);
  });

  test("hover opens the submenu flyout and leaving closes it", async ({ page }) => {
    await page.locator(PARENT).hover();
    const flyout = page.locator(".sidebar-flyout");
    await expect(flyout.locator(".sidebar-flyout-link")).toHaveText(["General", "Permisos"]);
    await expect(flyout.locator(".sidebar-flyout-header")).toHaveText("Configuración");

    await page.mouse.move(900, 500);
    await expect(flyout).toHaveCount(0);
  });

  test("click keeps the flyout open, never toggles the inline submenu, and restores ARIA on close", async ({ page }) => {
    const parent = page.locator(PARENT);
    await parent.click();
    const flyout = page.locator(".sidebar-flyout");
    await expect(flyout).toBeVisible();
    await expect(page.locator("#menu-config")).not.toHaveClass(/show|collapsing/);
    await expect(parent).toHaveAttribute("aria-expanded", "true");
    await expect(parent).toHaveAttribute("aria-controls", (await flyout.getAttribute("id")) ?? "");

    await page.mouse.move(900, 500);
    await page.waitForTimeout(300);
    await expect(flyout).toBeVisible();

    await page.mouse.click(900, 500);
    await expect(flyout).toHaveCount(0);
    await expect(parent).toHaveAttribute("aria-expanded", "false");
    await expect(parent).toHaveAttribute("aria-controls", "menu-config");
  });

  test("keyboard: Enter, arrows, Escape and Tab out", async ({ page }) => {
    const parent = page.locator(PARENT);
    await page.mouse.move(900, 500);
    await parent.focus();
    await page.keyboard.press("Enter");
    await expect(page.locator(".sidebar-flyout-link").first()).toBeFocused();

    await page.keyboard.press("ArrowDown");
    await expect(page.getByRole("link", { name: "Permisos" })).toBeFocused();
    await page.keyboard.press("ArrowDown"); // wraps
    await expect(page.getByRole("link", { name: "General" })).toBeFocused();

    await page.keyboard.press("Escape");
    await expect(page.locator(".sidebar-flyout")).toHaveCount(0);
    await expect(parent).toBeFocused();

    await page.keyboard.press("Enter");
    await page.keyboard.press("End");
    await page.keyboard.press("Tab");
    await expect(page.locator(".sidebar-flyout")).toHaveCount(0);
    await expect(page.locator('[data-mi-toggle="sidebar"]')).toBeFocused();
  });

  test("a parent of the active page shows the active state", async ({ page }) => {
    await page.locator('#menu-config a[href]').first().evaluate((a) => a.classList.add("active"));
    // background has a .15s transition: poll until it settles
    await expect
      .poll(() => page.locator(PARENT).evaluate((el) => getComputedStyle(el).backgroundColor))
      .not.toBe("rgba(0, 0, 0, 0)");
  });
});

test("expanded sidebar keeps the inline submenu and has no flyout", async ({ page }) => {
  await page.addInitScript(() => localStorage.setItem("mi-ui:sidebar-collapsed", "0"));
  await page.setViewportSize({ width: 1280, height: 720 });
  await page.goto(FIXTURE);
  await page.locator(PARENT).click();
  await expect(page.locator("#menu-config")).toHaveClass(/show/);
  await expect(page.locator(".sidebar-flyout")).toHaveCount(0);
});

test("mobile drawer: no tooltip or flyout, opens and closes", async ({ page }) => {
  await page.addInitScript(() => localStorage.setItem("mi-ui:sidebar-collapsed", "1"));
  await page.setViewportSize({ width: 390, height: 760 });
  await page.goto(FIXTURE);

  await page.locator('.topbar [data-mi-toggle="sidebar"]').click();
  await expect(page.locator("body")).toHaveClass(/sidebar-open/);
  await page.locator('.sidebar-link[href="/usuarios"]').hover();
  await expect(page.locator(".sidebar-tooltip.show")).toHaveCount(0);
  await page.locator(PARENT).click();
  await expect(page.locator(".sidebar-flyout")).toHaveCount(0);

  await page.keyboard.press("Escape");
  await expect(page.locator("body")).not.toHaveClass(/sidebar-open/);
});
