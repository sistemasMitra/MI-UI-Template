# mi-ui

UI kit para paneles de administración: **Bootstrap 5.3 con el lenguaje visual de Tailwind** (paleta, sombras, radios, anillos de foco). SCSS con CSS vars `--mi-*`, modo oscuro, sidebar colapsable, toasts y complemento de DataTables.

Funciona con **cualquier backend** (Laravel, CodeIgniter, PHP plano, Node…). Ver la [guía de integración](docs/integration.md).

## Inicio rápido

```html
<link rel="stylesheet" href="assets/mi-ui/css/mi-ui.min.css">
...
<script src="assets/mi-ui/js/mi-ui.min.js"></script>
```

Plantillas listas para copiar en [`templates/`](templates): HTML plano, layout Blade (Laravel) y layout de CodeIgniter 4.

Con npm + Vite:

```js
import "@marco/mi-ui/css";
import "@marco/mi-ui";            // expone window.MiUI y window.bootstrap
```

## Desarrollo

```bash
npm install
npm run build      # dist/css + dist/js (IIFE y ESM)
npm run watch      # recompila SCSS al guardar
npm run dev        # build + servidor local → catálogo de componentes en docs/
```

El catálogo (`docs/index.html`) muestra cada componente en vivo con su código.

## Archivos compilados

| Archivo | Uso |
|---|---|
| `dist/css/mi-ui.min.css` | Estilos (incluye Bootstrap) |
| `dist/js/mi-ui.min.js` | `<script>` clásico: Bootstrap JS + plugins |
| `dist/js/mi-ui.esm.js` | Módulo ES para Vite/webpack (Bootstrap como dependencia) |
| `dist/css/mi-ui.datatables.min.css` + `dist/js/mi-ui.datatables.min.js` | Complemento opcional DataTables 3 (sin jQuery) |

## Estructura

```
scss/
  _variables.scss     # TOKENS: colores, tipografía, radios, sombras, sidebar → empieza aquí
  _maps.scss          # colores extra (.btn-purple, .bg-teal…)
  _base.scss          # variables de runtime, .icon, .subheader, colores suaves
  _utilities.scss     # .fw-medium, .shadow-md/xl, .ring-1, .ls-*
  layout/             # page, sidebar, topbar
  components/         # buttons, card, avatar, stat, status, steps, empty, toast, datatables
  themes/_dark.scss   # [data-bs-theme="dark"]
  mi-ui.scss          # entrada principal
  mi-ui.datatables.scss
js/
  index.js            # entrada: Bootstrap + plugins → window.MiUI
  datatables.js       # complemento DataTables
  plugins/            # sidebar, theme, toast
templates/            # layouts para copiar
docs/                 # catálogo + guía de integración
```

## API JavaScript

| Atributo / función | Qué hace |
|---|---|
| `data-mi-toggle="sidebar"` | Colapsa la sidebar (escritorio) o la abre como panel (móvil) |
| `data-mi-toggle="theme"` | Alterna claro/oscuro. `MiUI.setTheme("dark" \| "light" \| "auto")` |
| `MiUI.toast({ title, message, variant })` / `data-mi-toast='{...}'` | Notificación con barra de carga y cierre automático |
| `data-mi-datatable` / `MiUI.dataTable(el, opts)` | Tabla de datos (requiere el complemento) |

## Personalizar por proyecto (sin tocar la librería)

```scss
$primary: #4f46e5;          // tus overrides primero
$sidebar-bg: #111827;
@import "@marco/mi-ui/scss/mi-ui";
```

Detalles y configuración de Vite en la [guía de integración](docs/integration.md#personalizar-colores-sin-tocar-la-librería-sass).

## Publicar

```bash
npm version minor
npm run build
npm publish --access public
# CDN: https://cdn.jsdelivr.net/npm/@marco/mi-ui/dist/css/mi-ui.min.css
```

## Roadmap

- [ ] Flyout de submenús con la sidebar colapsada
- [ ] Componentes: timeline, ribbons, kanban, file upload, accordion, spinners
- [ ] Variantes de layout: horizontal, boxed, RTL
- [ ] Skins para Select2, Flatpickr y SweetAlert2
- [ ] Tests visuales y de accesibilidad (Playwright + axe)
