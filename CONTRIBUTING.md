# コントリビュートについて

IssueとPull Requestを歓迎します。

## 開発環境

- Windows x64
- PHP 8.4、Composer、pnpm、Node.js 24 LTS または Node.js 22.12 以降の 22 系

## 提出前の確認

- `.\dev.ps1 Build` で依存関係の準備、MUI アイコンの生成、CSS と JavaScript のビルドを確認してください。
- UI を変更した場合は、該当ページをライトモードとダークモードで確認してください。

## バグ報告

次の情報があると調査しやすくなります。

- Pelican Panel、テーマ、Node.js のバージョン
- パネル名とページ名、再現手順、表示モード
- ビルドで失敗する場合は `.\dev.ps1 Build` のエラーメッセージ

## セキュリティ上の問題

セキュリティに関わる問題は公開Issueではなく、GitHubのSecurity Advisory(Report a vulnerability)から非公開で報告してください。

## ライセンス

コントリビュートされた内容は、本プロジェクトと同じ Apache License 2.0 で提供されるものとします。
