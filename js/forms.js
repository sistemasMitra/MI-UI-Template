// Optional add-on: Tom Select (searchable / multiple select) + Flatpickr (date & time), styled for mi-ui.
// Load AFTER mi-ui.min.js:
//   <link rel="stylesheet" href="dist/css/mi-ui.forms.min.css">   (after mi-ui.min.css)
//   <script src="dist/js/mi-ui.forms.min.js"></script>
//
// Declarative:  <select class="form-select" data-mi-select>            <input class="form-control" data-mi-datepicker>
// With options: <select data-mi-select='{"maxItems": 3}'>              <input data-mi-datepicker='{"mode": "range"}'>
// Programmatic: MiUI.select("#tags", { create: true })                 MiUI.datepicker("#due", { enableTime: true })
import TomSelect from "tom-select";
import flatpickr from "flatpickr";
import { Spanish } from "flatpickr/dist/l10n/es.js";

// ---------- Tom Select ----------
const selectDefaults = (el) => ({
  // Multiple selects get a remove "×" on each chip
  plugins: el.multiple ? ["remove_button"] : [],
  maxOptions: null,
  allowEmptyOption: true,
  render: {
    no_results: () => '<div class="no-results">No se encontraron resultados</div>',
    option_create: (data, escape) => `<div class="create">Agregar <strong>${escape(data.input)}</strong>…</div>`,
    loading: () => '<div class="spinner"></div>',
  },
});

// Create (or return the existing) Tom Select for a selector or element
export function select(target, options = {}) {
  const el = typeof target === "string" ? document.querySelector(target) : target;
  if (!el) throw new Error(`[mi-ui] select: element not found: ${target}`);
  if (el.tomselect) return el.tomselect;
  const ts = new TomSelect(el, { ...selectDefaults(el), ...options });
  // The original <select> stays in the DOM (visually hidden, tabindex -1) only to submit the value;
  // Tom Select moves the <label> to its own control, so hide the original from assistive tech.
  el.setAttribute("aria-hidden", "true");
  return ts;
}

// ---------- Flatpickr ----------
flatpickr.localize(Spanish);

const datepickerDefaults = {
  dateFormat: "Y-m-d", // value sent to the server
  altInput: true, // what the user sees
  altFormat: "d/m/Y",
  allowInput: true,
  disableMobile: false, // native picker on phones
};

// Create (or return the existing) Flatpickr instance for a selector or element
export function datepicker(target, options = {}) {
  const el = typeof target === "string" ? document.querySelector(target) : target;
  if (!el) throw new Error(`[mi-ui] datepicker: element not found: ${target}`);
  if (el._flatpickr) return el._flatpickr;
  const opts = { ...datepickerDefaults, ...options };
  if (opts.enableTime && !options.altFormat) opts.altFormat = opts.noCalendar ? "H:i" : "d/m/Y H:i";
  if (opts.enableTime && !options.dateFormat) opts.dateFormat = opts.noCalendar ? "H:i" : "Y-m-d H:i";
  return flatpickr(el, opts);
}

// ---------- Declarative init ----------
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

export function initForms(root = document) {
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

export { TomSelect, flatpickr };

if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", () => initForms());
else initForms();
