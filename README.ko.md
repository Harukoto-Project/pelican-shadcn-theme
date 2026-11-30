# pelican-shadcn-theme

Pelican Panel용 테마입니다. 로그인 후 서버 목록은 shadcn/ui로 구성했으며, 관리자 화면과 서버 조작 화면의 공통 컴포넌트에도 같은 색상과 여백을 적용합니다. 아이콘은 MUI Material Icons를 사용합니다.

[Panel 설치](#panel-설치) · [로컬 개발](#로컬-개발) · [라이선스](#라이선스)

[日本語](README.md) · [English](README.en.md) · [한국어](README.ko.md)

## Panel 설치

대상 버전은 **Pelican Panel v1.0.0-rc.4**입니다. Panel 빌드 환경에 Node.js 24 LTS, pnpm, Yarn이 필요합니다. `plugin.json`, `package.json`, `pnpm-lock.yaml`, `src/`, `resources/` 등 저장소의 내용을 Panel의 `plugins/haru-theme/`에 배치합니다.

```bash
cd /var/www/pelican
pnpm --dir plugins/haru-theme install --ignore-workspace --frozen-lockfile
node plugins/haru-theme/resources/icons/prepare.cjs
php artisan p:plugin:install haru-theme
```

Panel의 설치 경로에 맞게 명령을 조정하세요. 관리자 UI에서 테마를 가져온 경우에도 설치를 누르기 전에 테마 의존성을 설치하고 아이콘을 생성하세요. Panel 빌드에서 `react-dom/client`를 찾으려면 이 의존성이 필요합니다. 설치 후 사용자 메뉴 또는 관리자 테마 설정에서 **Haru Theme**를 선택합니다. 설치된 테마를 업데이트할 때는 의존성과 아이콘을 갱신하고 Panel 루트에서 `yarn build`를 실행하세요. [Pelican 공식 플러그인 가이드](https://pelican.dev/docs/panel/advanced/plugins/)

## 로컬 개발

Windows x64, Git, Composer, pnpm, 그리고 Node.js 24 LTS 또는 22.12 이상의 22.x 버전이 필요합니다.

```powershell
.\setup.ps1
.\dev.ps1 Artisan p:user:make
.\dev.ps1
```

[로컬 Panel](http://127.0.0.1:8080)을 엽니다. Node.js 실행 파일을 직접 지정하려면 `.\setup.ps1 -NodePath 'C:\path\to\node.exe'`를 사용합니다. Panel, PHP, 의존성, SQLite 데이터베이스는 `.local`에 저장됩니다.

- 서버 목록과 탐색 메뉴는 [ServersTop.tsx](resources/frontend/pages/ServersTop.tsx)와 [TopNavigation.tsx](resources/frontend/components/servers/TopNavigation.tsx)에서 수정합니다.
- 공통 색상과 컴포넌트는 [theme.css](resources/css/theme.css)와 [panel.css](resources/styles/panel.css)에서, 아이콘 매핑은 [material-map.json](resources/icons/material-map.json)에서 수정합니다.
- `.\dev.ps1 Build`를 실행하면 파일을 동기화하고, pnpm으로 필요한 의존성을 설치하고, 아이콘을 생성한 뒤 Vite로 빌드합니다. 빌드 후 Panel을 새로고침합니다.
- `plugin.json`을 수정할 때는 변경 사항을 `.local/panel/plugins/haru-theme/plugin.json`에 반영하고 Pelican이 관리하는 `meta` 데이터를 유지하세요.

변경 사항을 제출하는 방법은 [CONTRIBUTING.md](CONTRIBUTING.md)를 참고하세요.

## 라이선스

[Apache License 2.0](LICENSE). `components/ui`에서 shadcn/ui를 기반으로 작성된 코드에는 해당 [MIT 라이선스](LICENSE-shadcn-ui)가 적용됩니다. 번들 SVG는 MUI가 배포하는 Google Material Icons에서 가져왔습니다. [MUI 라이선스](LICENSE-mui-icons)
