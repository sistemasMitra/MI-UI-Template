// Automated WCAG 2 A/AA checks with axe-core.
import { test, expect } from "@playwright/test";
import AxeBuilder from "@axe-core/playwright";

const TAGS = ["wcag2a", "wcag2aa"];
const summary = (violations) => violations.map((v) => `${v.id} (${v.nodes.length}): ${v.nodes[0]?.target}`);

for (const theme of ["light", "dark"]) {
  test(`catalog has no WCAG A/AA violations (${theme})`, async ({ page }) => {
    await page.addInitScript((t) => localStorage.setItem("mi-ui:theme", t), theme);
    await page.goto("/docs/index.html", { waitUntil: "networkidle" });
    await expect(page.locator("html")).toHaveAttribute("data-bs-theme", theme);
    const { violations } = await new AxeBuilder({ page }).withTags(TAGS).analyze();
    expect(summary(violations)).toEqual([]);
  });
}

test("collapsed rail has no WCAG A/AA violations", async ({ page }) => {
  await page.addInitScript(() => localStorage.setItem("mi-ui:sidebar-collapsed", "1"));
  await page.setViewportSize({ width: 1280, height: 720 });
  await page.goto("/tests/fixtures/rail.html");
  await expect(page.locator("body")).toHaveClass(/sidebar-collapsed/);
  const { violations } = await new AxeBuilder({ page }).include(".sidebar").withTags(TAGS).analyze();
  expect(summary(violations)).toEqual([]);
});
