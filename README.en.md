# pelican-shadcn-theme

A compact theme for Pelican Panel. The signed-in server list uses shadcn/ui, with the same palette and spacing applied to shared components in the admin and server panels. Icons use MUI Material Icons.

[Panel installation](#panel-installation) · [Local development](#local-development) · [License](#license)

[日本語](README.md) · [English](README.en.md) · [한국어](README.ko.md)

## Panel installation

The target version is **Pelican Panel v1.0.0-rc.4**. The Panel build environment needs Node.js 24 LTS, pnpm, and Yarn. Place the contents of the repository, including `plugin.json`, `package.json`, `pnpm-lock.yaml`, `src/`, and `resources/`, in the Panel's `plugins/haru-theme/` directory.

```bash
cd /var/www/pelican
pnpm --dir plugins/haru-theme install --ignore-workspace --frozen-lockfile
node plugins/haru-theme/resources/icons/prepare.cjs
php artisan p:plugin:install haru-theme
```

Adjust the Panel path for your installation. If you imported the theme through the admin UI, install its dependencies and generate icons before clicking Install. The Panel build requires these dependencies to resolve `react-dom/client`. After installing, select **Haru Theme** in the user menu or the admin theme settings. When updating an installed theme, refresh its dependencies and icons, then run `yarn build` from the Panel root. [Official Pelican plugin guide](https://pelican.dev/docs/panel/advanced/plugins/)

## Local development

You need Windows x64, Git, Composer, pnpm, and Node.js 24 LTS or Node.js 22.12+ on the 22.x line.

```powershell
.\setup.ps1
.\dev.ps1 Artisan p:user:make
.\dev.ps1
```

Open the [local Panel](http://127.0.0.1:8080). Use `.\setup.ps1 -NodePath 'C:\path\to\node.exe'` to specify the Node.js binary. The Panel, PHP, dependencies, and SQLite database are stored in `.local`.

- Edit the server list and navigation in [ServersTop.tsx](resources/frontend/pages/ServersTop.tsx) and [TopNavigation.tsx](resources/frontend/components/servers/TopNavigation.tsx).
- Edit the shared palette and components in [theme.css](resources/css/theme.css) and [panel.css](resources/styles/panel.css), and icon mappings in [material-map.json](resources/icons/material-map.json).
- Run `.\dev.ps1 Build` to sync files, install dependencies with pnpm as needed, generate icons, and run Vite. Reload the Panel afterward.
- When editing `plugin.json`, apply the changes to `.local/panel/plugins/haru-theme/plugin.json` and preserve Pelican's `meta` data.

See [CONTRIBUTING.md](CONTRIBUTING.md) for how to submit changes.

## License

[Apache License 2.0](LICENSE). Code derived from shadcn/ui in `components/ui` is covered by its [MIT license](LICENSE-shadcn-ui). The bundled SVGs come from MUI's distribution of Google Material Icons. [MUI license](LICENSE-mui-icons)
