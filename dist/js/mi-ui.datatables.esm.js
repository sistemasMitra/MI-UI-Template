// js/datatables.js
import DataTable from "datatables.net-bs5";
import "datatables.net-responsive-bs5";
var languageEs = {
  aria: {
    orderable: ": activar para ordenar",
    orderableRemove: ": activar para quitar el orden",
    orderableReverse: ": activar para invertir el orden",
    paginate: { first: "Primera", last: "\xDAltima", next: "Siguiente", previous: "Anterior" }
  },
  decimal: ".",
  thousands: ",",
  emptyTable: "No hay registros para mostrar",
  entries: { _: "registros", 1: "registro" },
  info: "Mostrando _START_\u2013_END_ de _TOTAL_ _ENTRIES-TOTAL_",
  infoEmpty: "Sin registros",
  infoFiltered: "(filtrado de _MAX_)",
  lengthLabels: { "-1": "Todos" },
  lengthMenu: "_MENU_ por p\xE1gina",
  loadingRecords: "Cargando\u2026",
  processing: "Procesando\u2026",
  search: "",
  searchPlaceholder: "Buscar\u2026",
  zeroRecords: "No se encontraron resultados",
  paginate: { first: "\xAB", last: "\xBB", next: "\u203A", previous: "\u2039" }
};
DataTable.util.object.assignDeep(DataTable.defaults, {
  language: languageEs,
  responsive: true,
  autoWidth: false,
  pageLength: 10,
  lengthMenu: [10, 25, 50, 100]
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
function dataTable(target, options = {}) {
  const el = typeof target === "string" ? document.querySelector(target) : target;
  if (!el) throw new Error(`[mi-ui] dataTable: element not found: ${target}`);
  if (DataTable.isDataTable(el)) return new DataTable.Api(el);
  return new DataTable(el, options);
}
function initDataTables(root = document) {
  root.querySelectorAll("table[data-mi-datatable]").forEach((el) => {
    if (!DataTable.isDataTable(el)) dataTable(el, parseOptions(el));
  });
}
window.DataTable = DataTable;
window.MiUI = Object.assign(window.MiUI || {}, { DataTable, dataTable, initDataTables, languageEs });
var datatables_default = dataTable;
if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", () => initDataTables());
else initDataTables();
export {
  DataTable,
  dataTable,
  datatables_default as default,
  initDataTables,
  languageEs
};
