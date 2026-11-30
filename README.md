# pelican-shadcn-theme

Pelican Panel 用のコンパクトなテーマです。ログイン後のサーバー一覧は shadcn/ui で構成し、管理画面やサーバー操作画面の共通部品にも同じ配色と余白を適用します。アイコンには MUI Material Icons を使います。

[Panel への導入](#panel-への導入) · [ローカル開発](#ローカル開発) · [ライセンス](#ライセンス)

[日本語](README.md) · [English](README.en.md) · [한국어](README.ko.md)

## Panel への導入

対象は **Pelican Panel v1.0.0-rc.4** です。Panel のビルド環境に Node.js 24 LTS、pnpm、Yarn を用意してください。リポジトリ直下の `plugin.json`、`package.json`、`pnpm-lock.yaml`、`src/`、`resources/` などを、Panel の `plugins/haru-theme/` に配置します。

```bash
cd /var/www/pelican
pnpm --dir plugins/haru-theme install --ignore-workspace --frozen-lockfile
node plugins/haru-theme/resources/icons/prepare.cjs
php artisan p:plugin:install haru-theme
```

Panel の実際のパスに読み替えてください。管理画面でインポートした場合も、インストールを押す前にテーマの依存関係とアイコンを準備します。Panel のビルドだけではテーマ配下の依存関係が入らず、`react-dom/client` の解決に失敗します。インストール後、ユーザーメニューまたは管理画面のテーマ設定で **Haru Theme** を選びます。インストール済みのテーマを更新する場合は依存関係とアイコンを更新してから、Panel のルートで `yarn build` を実行します。 [Pelican 公式プラグインガイド](https://pelican.dev/docs/panel/advanced/plugins/)

## ローカル開発

Windows x64、Git、Composer、pnpm、Node.js 24 LTS または 22.12 以降の 22 系が必要です。

```powershell
.\setup.ps1
.\dev.ps1 Artisan p:user:make
.\dev.ps1
```

[ローカル Panel](http://127.0.0.1:8080) を開きます。Node.js を直接指定する場合は `.\setup.ps1 -NodePath 'C:\path\to\node.exe'` を使います。Panel、PHP、依存関係、SQLite データは `.local` に置かれます。

- サーバー一覧とナビゲーションは [ServersTop.tsx](resources/frontend/pages/ServersTop.tsx) と [TopNavigation.tsx](resources/frontend/components/servers/TopNavigation.tsx) で編集します。
- 共通の配色と部品は [theme.css](resources/css/theme.css) と [panel.css](resources/styles/panel.css)、アイコンの対応は [material-map.json](resources/icons/material-map.json) で編集します。
- `.\dev.ps1 Build` でファイルの同期、pnpm での依存関係のインストール、アイコンの生成、Vite ビルドを行います。その後 Panel を再読み込みします。
- `plugin.json` を編集する場合は `.local/panel/plugins/haru-theme/plugin.json` に変更を反映し、Pelican が管理する `meta` を保持してください。

変更の提出方法は [CONTRIBUTING.md](CONTRIBUTING.md) を参照してください。

## ライセンス

[Apache License 2.0](LICENSE)。`components/ui` の shadcn/ui 由来のコードには [MIT ライセンス](LICENSE-shadcn-ui) が適用されます。同梱の SVG は Google Material Icons を元にした MUI の配布物から生成しています。 [MUI のライセンス](LICENSE-mui-icons)
