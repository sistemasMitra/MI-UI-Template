// The catalog loads cleanly and the Tabler webfont is served.
import { test, expect } from "@playwright/test";

test("catalog loads without console errors and icon fonts resolve", async ({ page }) => {
  const errors = [];
  const failed = [];
  page.on("pageerror", (e) => errors.push(e.message));
  page.on("console", (m) => m.type() === "error" && errors.push(m.text()));
  page.on("response", (r) => r.url().includes("localhost") && r.status() >= 400 && failed.push(`${r.status()} ${r.url()}`));

  await page.goto("/docs/index.html", { waitUntil: "networkidle" });
  await expect(page.locator("#mi-sidebar")).toBeVisible();

  const iconFont = await page.evaluate(async () => {
    await document.fonts.ready;
    return [...document.fonts].some((f) => f.family.replace(/"/g, "").startsWith("tabler-icons") && f.status === "loaded");
  });
  expect(iconFont, "a Tabler icon font face should be loaded").toBe(true);
  expect(failed, "no local 4xx/5xx responses").toEqual([]);
  expect(errors.filter((e) => !/rsms\.me|net::ERR/.test(e))).toEqual([]);
});
