# Project structure

## Current structure

```text
src/
├── assets/       # Bundled visual assets
├── components/   # Shared UI: header, footer, information sub-navigation, widgets
├── context/      # Application-wide React state
├── lib/          # Browser storage, default data, and related helpers
├── pages/        # Route-level screens
├── App.tsx       # Routes and shared application shell
├── index.css     # Global styles and design tokens
└── main.tsx      # React entry point
public/           # Files copied directly to the Vite build output
.github/workflows/# GitHub Pages automation
```

## Placement rules

- Add a route-level screen in `src/pages/` and register it in `src/App.tsx`.
- Add shared visual UI in `src/components/`; keep feature-specific UI next to its page until reused.
- Keep browser persistence and default configuration in `src/lib/`.
- Keep global state providers in `src/context/`.
- Add public, unprocessed static files only to `public/`; import bundled assets from `src/assets/`.

## Naming

React component and page filenames use `PascalCase`. Utility and library filenames use lowercase names. One component file should have one primary responsibility; do not create empty category folders until more than one related file needs them.
