# aryaka network

Website frontend PT ARYAKA LINTAS MEDIA untuk informasi layanan internet, pemeriksaan layanan, pendaftaran, dan dashboard administrasi browser.

## Stack

- React 19 + TypeScript
- Vite
- Tailwind CSS 4
- React Router
- Lucide icons

## Requirements

Node.js 22 LTS and npm are recommended.

```bash
npm ci
npm run dev
```

## Scripts

| Command | Purpose |
| --- | --- |
| `npm run dev` | Start the Vite development server. |
| `npm run build` | Run TypeScript checking and create `dist/`. |
| `npm run preview` | Preview the production build locally. |
| `npm run lint` | Run ESLint. |

## Project map

- `src/pages/` contains route-level pages.
- `src/components/` contains shared interface components.
- `src/context/` provides global application state.
- `src/lib/storage.ts` contains browser storage, application data, and helper logic.
- `src/index.css` contains global styling and design tokens.

See [PROJECT-STRUCTURE.md](PROJECT-STRUCTURE.md) for placement rules and [DEPLOYMENT.md](DEPLOYMENT.md) for GitHub Pages deployment.

## Browser storage

This is a static frontend. Registration, chat, and administrative data use browser `localStorage`; it is not shared across devices or users.
