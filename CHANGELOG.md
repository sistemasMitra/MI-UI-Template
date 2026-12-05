# Changelog

## 0.4.0

### Added
- Collapsed sidebar (icon rail): tooltip with each link label on hover/focus.
- Collapsed sidebar: submenu flyout panel (hover, click or keyboard; Arrow keys, Home/End, Escape, Tab out). Opt out with `data-mi-flyout="false"` on `.sidebar`.
- Collapsed sidebar: a submenu parent shows the active state when one of its children is the current page.

### Fixed
- Collapsed sidebar links kept no accessible name (labels used `display: none`); labels are now visually hidden instead.

## 0.3.0

### Added
- Tabler Icons webfont, light 300 weight (≈1.5px stroke, matching the inline SVG icons) (5900+ MIT icons): `<i class="ti ti-home"></i>`. Shipped in `dist/icons/` (CSS + only the referenced font files) and exported as `@marco/mi-ui/css/icons`.
- `icon-size()` mixin; `.ti` icons are sized like `.icon` inside sidebar links, buttons, stats, empty states and toasts.

### Changed
- Templates and catalog use Tabler webfont icons instead of the hand-made SVG sprite (inline SVG `.icon` remains supported).

## 0.2.0

### Added
- Tailwind visual language on top of Bootstrap 5.3: palette, shadow scale, radius scale, solid focus rings, `ring-1` hairlines.
- `.btn-white`, `.btn-soft-*`, `.sidebar-primary`, `.shadow-md`, `.shadow-xl`, `.ring-1`; `.bg-*-soft` for every theme color.
- Toast notifications: `MiUI.toast()` / `data-mi-toast`, enter/leave animations, bottom loading bar, optional auto-hide, pause on hover.
- DataTables 3 add-on (no jQuery) with Responsive, Spanish defaults and card integration (`.dt-card`).
- Mobile sidebar: visible close button, closes on navigation, scroll lock, focus trap, `aria-expanded`.
- Submenu style with guide line and active marker.
- ESM builds (`dist/js/mi-ui.esm.js`, `dist/js/mi-ui.datatables.esm.js`) and `exports` map for Vite/webpack.
- `templates/` (HTML, Laravel Blade, CodeIgniter 4) and `docs/integration.md`.
- Component catalog in `docs/index.html`.

### Changed
- Colors adjusted to pass WCAG AA with white text (`$min-contrast-ratio: 4.5`).
- `window.MiUI` is created explicitly, so it exists when imported as an ES module.
- DataTables skin moved from the main bundle to the add-on.

### Removed
- Dashboard demo (`index.html` now redirects to the catalog).
