---
paths:
  - 'resources/views/filament/**'
---

# Views Filament

## Custom Filament theme compiles Tailwind for panel blade views
The admin panel uses a custom Filament theme at resources/css/filament/admin/theme.css (registered via ->viteTheme() in the panel provider and built with npm run build). Its @source directives scan app/Filament/** and resources/views/filament/** — so Tailwind utility classes in custom Filament blade views compile correctly. Any NEW blade view location for the panel must be added to @source, then run npm run build. Filament color tokens (success-50, danger-600, warning-*, info-*) and fi-* components (x-filament::badge, x-filament::icon) are available.
