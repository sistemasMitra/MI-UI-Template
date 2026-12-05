// Dark mode: light | dark | auto (sigue al sistema). Botón: <button data-mi-toggle="theme">
const KEY = "mi-ui:theme";
const media = window.matchMedia("(prefers-color-scheme: dark)");

function stored() {
  try { return localStorage.getItem(KEY) || "auto"; } catch { return "auto"; }
}

function apply(mode) {
  const resolved = mode === "auto" ? (media.matches ? "dark" : "light") : mode;
  document.documentElement.setAttribute("data-bs-theme", resolved);
}

export function setTheme(mode) {
  try { localStorage.setItem(KEY, mode); } catch {}
  apply(mode);
}

export function toggleTheme() {
  const current = document.documentElement.getAttribute("data-bs-theme");
  setTheme(current === "dark" ? "light" : "dark");
}

let bound = false;
export function initTheme() {
  apply(stored());
  if (bound) return;
  bound = true;

  media.addEventListener("change", () => stored() === "auto" && apply("auto"));

  document.addEventListener("click", (e) => {
    const btn = e.target.closest('[data-mi-toggle="theme"]');
    if (!btn) return;
    e.preventDefault();
    btn.dataset.miTheme ? setTheme(btn.dataset.miTheme) : toggleTheme(); // data-mi-theme="auto" opcional
  });
}
