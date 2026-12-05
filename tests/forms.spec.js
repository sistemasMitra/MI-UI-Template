// Forms add-on (js/forms.js): Tom Select + Flatpickr, as wired in the catalog.
import { test, expect } from "@playwright/test";
import AxeBuilder from "@axe-core/playwright";

test.beforeEach(async ({ page }) => {
  await page.goto("/docs/index.html#selectores", { waitUntil: "networkidle" });
});

const control = (page, id) => page.locator(`#${id}`).locator("xpath=following-sibling::div[contains(@class,'ts-wrapper')][1]");

test("searchable select filters, selects and syncs the original <select>", async ({ page }) => {
  const wrapper = control(page, "s-country");
  await expect(wrapper).toContainText("México");
  await expect(page.locator("#s-country")).toHaveAttribute("aria-hidden", "true");

  await wrapper.click();
  await page.keyboard.type("chi");
  const dropdown = wrapper.locator(".ts-dropdown");
  await expect(dropdown.locator(".option")).toHaveText(["Chile"]);
  await page.keyboard.press("Enter");
  await expect(page.locator("#s-country")).toHaveValue("cl");

  await wrapper.click();
  await page.keyboard.type("zzz");
  await expect(dropdown.locator(".no-results")).toHaveText("No se encontraron resultados");
});

test("multiple select shows chips and can create options", async ({ page }) => {
  const wrapper = control(page, "s-tags");
  await expect(wrapper.locator(".item")).toHaveCount(2);
  await wrapper.click();
  await page.keyboard.type("Proveedor");
  await expect(wrapper.locator(".ts-dropdown .create")).toContainText("Agregar");
  await page.keyboard.press("Enter");
  await expect(wrapper.locator(".item")).toHaveCount(3);
  const values = await page.locator("#s-tags").evaluate((s) => [...s.selectedOptions].map((o) => o.value));
  expect(values).toContain("Proveedor");
});

test("datepicker is in Spanish and submits ISO while showing dd/mm/yyyy", async ({ page }) => {
  const original = page.locator("#d-date");
  const visible = original.locator("xpath=following-sibling::input[1]");
  await visible.click();
  const cal = page.locator(".flatpickr-calendar.open");
  await expect(cal).toBeVisible();
  await expect(cal.locator(".flatpickr-weekday").first()).toHaveText(/lun/i);

  await cal.locator(".flatpickr-day:not(.prevMonthDay):not(.nextMonthDay)", { hasText: /^15$/ }).click();
  await expect(original).toHaveValue(/^\d{4}-\d{2}-15$/);
  await expect(visible).toHaveValue(/^15\/\d{2}\/\d{4}$/);
});

for (const theme of ["light", "dark"]) {
  test(`open dropdown and calendar meet WCAG A/AA (${theme})`, async ({ page }) => {
    await page.evaluate((t) => document.documentElement.setAttribute("data-bs-theme", t), theme);

    await control(page, "s-tags").click();
    await expect(page.locator(".ts-dropdown:visible")).toBeVisible();
    let { violations } = await new AxeBuilder({ page }).include("#selectores").withTags(["wcag2a", "wcag2aa"]).analyze();
    expect(violations.map((v) => `${v.id}: ${v.nodes[0]?.target}`)).toEqual([]);

    await page.keyboard.press("Escape");
    await page.locator("#d-range").locator("xpath=following-sibling::input[1]").click();
    await expect(page.locator(".flatpickr-calendar.open")).toBeVisible();
    ({ violations } = await new AxeBuilder({ page }).include(".flatpickr-calendar.open").withTags(["wcag2a", "wcag2aa"]).analyze());
    expect(violations.map((v) => `${v.id}: ${v.nodes[0]?.target}`)).toEqual([]);
  });
}
