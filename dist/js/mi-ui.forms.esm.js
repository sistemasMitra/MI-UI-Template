// js/forms.js
import TomSelect from "tom-select";
import flatpickr from "flatpickr";
import { Spanish } from "flatpickr/dist/l10n/es.js";
var selectDefaults = (el) => ({
  // Multiple selects get a remove "×" on each chip
  plugins: el.multiple ? ["remove_button"] : [],
  maxOptions: null,
  allowEmptyOption: true,
  render: {
    no_results: () => '<div class="no-results">No se encontraron resultados</div>',
    option_create: (data, escape) => `<div class="create">Agregar <strong>${escape(data.input)}</strong>\u2026</div>`,
    loading: () => '<div class="spinner"></div>'
  }
});
function select(target, options = {}) {
  const el = typeof target === "string" ? document.querySelector(target) : target;
  if (!el) throw new Error(`[mi-ui] select: element not found: ${target}`);
  if (el.tomselect) return el.tomselect;
  const ts = new TomSelect(el, { ...selectDefaults(el), ...options });
  el.setAttribute("aria-hidden", "true");
  return ts;
}
flatpickr.localize(Spanish);
var datepickerDefaults = {
  dateFormat: "Y-m-d",
  // value sent to the server
  altInput: true,
  // what the user sees
  altFormat: "d/m/Y",
  allowInput: true,
  disableMobile: false
  // native picker on phones
};
function datepicker(target, options = {}) {
  const el = typeof target === "string" ? document.querySelector(target) : target;
  if (!el) throw new Error(`[mi-ui] datepicker: element not found: ${target}`);
  if (el._flatpickr) return el._flatpickr;
  const opts = { ...datepickerDefaults, ...options };
  if (opts.enableTime && !options.altFormat) opts.altFormat = opts.noCalendar ? "H:i" : "d/m/Y H:i";
  if (opts.enableTime && !options.dateFormat) opts.dateFormat = opts.noCalendar ? "H:i" : "Y-m-d H:i";
  return flatpickr(el, opts);
}
function parseOptions(el, attr) {
  const raw = el.getAttribute(attr);
  if (!raw) return {};
  try {
    return JSON.parse(raw);
  } catch {
    console.warn(`[mi-ui] ${attr} must be valid JSON:`, el);
    return {};
  }
}
function initForms(root = document) {
  root.querySelectorAll("select[data-mi-select], input[data-mi-select]").forEach((el) => {
    if (!el.tomselect) select(el, parseOptions(el, "data-mi-select"));
  });
  root.querySelectorAll("input[data-mi-datepicker]").forEach((el) => {
    if (!el._flatpickr) datepicker(el, parseOptions(el, "data-mi-datepicker"));
  });
}
window.TomSelect = TomSelect;
window.flatpickr = flatpickr;
window.MiUI = Object.assign(window.MiUI || {}, { TomSelect, flatpickr, select, datepicker, initForms });
if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", () => initForms());
else initForms();
export {
  TomSelect,
  datepicker,
  flatpickr,
  initForms,
  select
};
