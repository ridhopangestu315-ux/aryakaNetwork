# GitHub Pages deployment

**Status:** deployed through GitHub Actions from `main`.

This project is configured for the verified repository `ridhopangestu315-ux/aryakaNetwork`.
The production base path is `/aryakaNetwork/`, so the expected site URL is:

`https://ridhopangestu315-ux.github.io/aryakaNetwork/`

Routing uses `HashRouter`, making direct page URLs and refreshes safe on static hosting. For example, the admin route is `#/admin`.

## Activation

1. Push these changes to `main`.
2. In the GitHub repository, open **Settings → Pages**.
3. Set **Source** to **GitHub Actions**.
4. Open the **Actions** tab and wait for “Deploy to GitHub Pages” to succeed.

Every later push to `main` redeploys automatically. The workflow can also be started manually from the Actions tab. Check its status in the repository's **Actions** tab by opening **Deploy to GitHub Pages**.

The workflow builds with `npm ci` and `npm run build`, uploads only `dist/`, then publishes the generated artifact. `public/.nojekyll` is included in the build output to keep Jekyll from processing static files.

## Custom domain or user Pages site

Set the repository Actions variable `VITE_BASE_PATH` to `/` before deployment. Do not use this setting for the repository Pages URL above.

## Static-hosting limitation

The registration, admin data, and CS chat are browser-local because they use `localStorage`; they do not synchronize between devices. The bundled admin credentials are not secure authentication and must not be treated as protection for production data. A backend and server-side authentication are required for shared registrations or a secure admin area.
