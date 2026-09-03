# POSS WordPress Theme

POSSの就労移行支援事業所Webサイト用WordPressテーマです。

## テーマ情報

- **テーマ名**: POSS
- **バージョン**: 1.0.0
- **対応WordPress**: 5.0以上
- **対応PHP**: 7.4以上

## インストール

1. 本テーマフォルダを `wp-content/themes/poss-theme/` にアップロードします
2. WordPress管理画面 → 外観 → テーマ から「POSS」を有効化します

## セットアップ

### 必須プラグイン

- **Contact Form 7**: お問い合わせフォーム用
  - インストール後、コンタクトフォームを作成してください
  - 作成後、テーマの functions.php で CF7 フォーム ID を登録する必要があります

### ページ作成

以下のページを WordPress 管理画面 → ページ → 新規追加 で作成してください。

| ページ名 | スラッグ | 説明 |
|---------|---------|------|
| ホーム | (フロントページとして設定) | ホームページ |
| About POSS | about | 概要・会社情報ページ |
| Service & Program | service | 支援内容・プログラムページ |
| Contact | contact | お問い合わせページ |

### Contact Form 7 の設定

1. プラグイン → 新規追加 で「Contact Form 7」を検索・インストール
2. Contact → コンタクトフォーム → 新規追加
3. フォームを作成・保存
4. フォームのIDを確認（例: `[contact-form-7 id="123"]` の `123` の部分）
5. WordPress 管理画面 → 設定 → 一般 で、以下を追加：

```php
// functions.php に以下を追加
update_option( 'poss_contact_form_id', 'YOUR_CF7_FORM_ID' );
```

または、wp-config.php に以下を定義：

```php
define( 'POSS_CF7_FORM_ID', 'YOUR_CF7_FORM_ID' );
```

## フォルダ構成

```
poss-theme/
├── assets/
│   ├── css/          # スタイルシート
│   ├── js/           # JavaScript ファイル
│   ├── img/          # 画像ファイル
│   └── scss/         # SCSS ソースファイル
├── template-parts/   # テンプレートパーツ
│   ├── page-about.php
│   ├── page-service.php
│   ├── page-contact.php
│   ├── page-default.php
│   └── content-none.php
├── header.php        # ヘッダーテンプレート
├── footer.php        # フッターテンプレート
├── index.php         # ホームページテンプレート
├── page.php          # ページテンプレート
├── functions.php     # テーマ設定・機能
├── style.css         # テーマ情報
└── README.md         # このファイル
```

## カスタマイズ

### CSS のカスタマイズ

1. `assets/scss/style.scss` をカスタマイズ
2. ターミナルで以下を実行してコンパイル：

```bash
npm run build:css
```

### JavaScript のカスタマイズ

1. `assets/js/` ファイルをカスタマイズ
2. ターミナルで以下を実行してビルド：

```bash
npm run build:js
```

### テーマオプション

functions.php で以下をカスタマイズ可能：

- ナビゲーションメニュー（primary, footer）
- ロゴ画像
- サイトのデスクリプション

## ページ固有のテンプレート

各ページはスラッグに基づいて自動的に適切なテンプレートを読み込みます：

- `about` → `template-parts/page-about.php`
- `service` → `template-parts/page-service.php`
- `contact` → `template-parts/page-contact.php`
- その他 → `template-parts/page-default.php`

## 注意事項

### 元々のHTMLファイルについて

- 元のHTMLファイル（`/index.html`, `/about/index.html` など）は削除しても問題ありません
- WordPress に移行した場合は、WordPress のページ機能でコンテンツを管理してください

### Contact Form 7 移行

- 既存のHTMLフォームは削除されました
- すべての問い合わせは Contact Form 7 経由になります
- CF7 でカスタマイズ可能な項目：
  - フォームフィールド
  - バリデーションルール
  - 送信通知
  - 自動返信メール

## トラブルシューティング

### フォームが表示されない

- Contact Form 7 プラグインがインストール・有効化されているか確認
- フォーム ID が正しく設定されているか確認
- WordPress コンソール（`wp-admin`）でフォームが存在するか確認

### スタイルが反映されない

- CSS ファイルが正しく読み込まれているか確認
- ブラウザキャッシュをクリア
- WordPress キャッシュをクリア（キャッシュプラグイン使用時）

### ページが表示されない

- ページのスラッグが正しいか確認
- ページが公開状態か確認
- フロントページがホームとして設定されているか確認

## サポート

問題が発生した場合は、WordPress 管理画面のコンソール、またはサーバーのエラーログを確認してください。

## ライセンス

GPL v2 or later
