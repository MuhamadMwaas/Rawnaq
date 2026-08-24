---
paths:
  - 'app/Filament/**/*.php'
  - 'app/Filament/**'
---

# Filament

## Filament v5 closures resolve parameters BY NAME only
Filament evaluates closures via container using parameter names, not types. searchable(query: fn ...) injects ['query', 'search', 'searchQuery']; sortable(query: fn ...) injects ['query', 'direction']. Wrong names break in two ways: an untyped unknown name (e.g. $s) throws BindingResolutionException at runtime (only when search/sort actually runs — invisible to page-render tests), while a class-typed wrong name (e.g. Builder $q) silently receives app()->make(Builder) — a fresh discarded builder — so the constraint never applies. Always use fn (Builder $query, string $search) / fn (Builder $query, string $direction). Covered by AdminPanelTest::products_table_search_resolves_searchable_query.

## Modal infolist layouts: use one Blade view, not schema Grid/columnSpan
Inside action modals (ViewAction etc.) the rendered schema is nested under Filament-owned wrapper components, and Schema::getAllColumns() delegates to getParentComponent() — so ->columns() set on the resource infolist schema is shadowed (renders 1 column), and Grid::make() embedded HTML does not apply its own columns to the layout root either. Native Grid/columnSpan stacking inside such modals is unreliable. For custom modal layouts (e.g. ProductInfolist), put the whole layout in one Blade View component (filament/products/product-details.blade.php) using plain Tailwind grid classes, and keep the schema components list to that single View. The custom theme (resources/css/filament/admin/theme.css) compiles those classes via @source; run npm run build after adding new classes.

## Sidebar navigation groups: 5 groups with per-group accent colors
Sidebar navigation is grouped into 5 groups (labels in lang/*/navigation.php, registered with icons via ->navigationGroups() in AdminPanelProvider). Resources/pages assign their group by overriding getNavigationGroup() (method, not property, so labels stay translatable). Per-group accent colors live in resources/css/filament/admin/theme.css keyed on the built-in data-group-label attribute of .fi-sidebar-group (Arabic + English selectors) driving a --group-color CSS var used for the group icon, label dot, and item icons. When adding a resource: set its group + navigationSort within the group, and add a color rule only for NEW groups.
