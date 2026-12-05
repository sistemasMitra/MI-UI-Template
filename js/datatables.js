// Optional add-on: DataTables 3 (no jQuery) + Responsive, styled for mi-ui.
// Load AFTER mi-ui.min.js:
//   <link rel="stylesheet" href="dist/css/mi-ui.datatables.min.css">   (after mi-ui.min.css)
//   <script src="dist/js/mi-ui.datatables.min.js"></script>
//
// Declarative:  <table class="table" data-mi-datatable>
// With options: <table class="table" data-mi-datatable='{"pageLength": 25, "order": [[1, "desc"]]}'>
// Programmatic: MiUI.dataTable("#users", { ajax: "/api/users", columns: [...] })
import DataTable from "datatables.net-bs5";
import "datatables.net-responsive-bs5";

// Spanish UI strings (override per table with { language: {...} })
export const languageEs = {
  aria: {
    orderable: ": activar para ordenar",
    orderableRemove: ": activar para quitar el orden",
    orderableReverse: ": activar para invertir el orden",
    paginate: { first: "Primera", last: "Última", next: "Siguiente", previous: "Anterior" },
  },
  decimal: ".",
  thousands: ",",
  emptyTable: "No hay registros para mostrar",
  entries: { _: "registros", 1: "registro" },
  info: "Mostrando _START_–_END_ de _TOTAL_ _ENTRIES-TOTAL_",
  infoEmpty: "Sin registros",
  infoFiltered: "(filtrado de _MAX_)",
  lengthLabels: { "-1": "Todos" },
  lengthMenu: "_MENU_ por página",
  loadingRecords: "Cargando…",
  processing: "Procesando…",
  search: "",
  searchPlaceholder: "Buscar…",
  zeroRecords: "No se encontraron resultados",
  paginate: { first: "«", last: "»", next: "›", previous: "‹" },
};

// Library defaults: responsive on, Spanish copy, sensible page sizes
DataTable.util.object.assignDeep(DataTable.defaults, {
  language: languageEs,
  responsive: true,
  autoWidth: false,
  pageLength: 10,
  lengthMenu: [10, 25, 50, 100],
});

function parseOptions(el) {
  const raw = el.getAttribute("data-mi-datatable");
  if (!raw) return {};
  try {
    return JSON.parse(raw);
  } catch {
    console.warn("[mi-ui] data-mi-datatable must be valid JSON:", el);
    return {};
  }
}

// Create (or return the existing) DataTable for a selector or element
export function dataTable(target, options = {}) {
  const el = typeof target === "string" ? document.querySelector(target) : target;
  if (!el) throw new Error(`[mi-ui] dataTable: element not found: ${target}`);
  if (DataTable.isDataTable(el)) return new DataTable.Api(el);
  return new DataTable(el, options);
}

// Auto-init every <table data-mi-datatable> present on load
export function initDataTables(root = document) {
  root.querySelectorAll("table[data-mi-datatable]").forEach((el) => {
    if (!DataTable.isDataTable(el)) dataTable(el, parseOptions(el));
  });
}

window.DataTable = DataTable;
window.MiUI = Object.assign(window.MiUI || {}, { DataTable, dataTable, initDataTables, languageEs });

export { DataTable };
export default dataTable;

if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", () => initDataTables());
else initDataTables();
