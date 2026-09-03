# POSS WordPress テーマ - セットアップガイド

このドキュメントは、POSS WordPress テーマのセットアップと使用方法について説明します。

## 📋 前提条件

- WordPress 5.0 以上
- PHP 7.4 以上
- Contact Form 7 プラグイン

## 🚀 インストール手順

### ステップ1: テーマのアップロード

1. `wp-content/themes/poss-theme/` フォルダがWordPressのテーマディレクトリにあることを確認します
2. WordPress管理画面にログインします
3. **外観** → **テーマ** にアクセスします
4. 「POSS」テーマを探して **有効化** をクリックします

### ステップ2: Contact Form 7 のインストール

1. **プラグイン** → **新規追加** をクリック
2. 検索ボックスに「Contact Form 7」と入力
3. Contact Form 7 を **インストール** → **有効化**

### ステップ3: Contact Form 7 フォームの作成

1. **Contact** メニュー（左サイドバーに追加）をクリック
2. **コンタクトフォーム** → **新規追加** をクリック
3. 以下のサンプルを参考にフォームを作成：

```
<div class="form-row">
  <div class="label">お名前 <span class="req">*必須</span></div>
  <div class="input">
    [text* name placeholder "例：山田 太郎"]
  </div>
</div>

<div class="form-row">
  <div class="label">電話番号 <span class="req">*必須</span></div>
  <div class="input">
    [tel* tel placeholder "例：090-0000-0000"]
  </div>
</div>

<div class="form-row">
  <div class="label">メールアドレス <span class="req">*必須</span></div>
  <div class="input">
    [email* email placeholder "例：your@example.com"]
  </div>
</div>

<fieldset class="form-row">
  <legend class="label">
    ご希望の内容 <span class="req">*必須</span>
  </legend>
  <div class="input">
    <div class="choices">
      [radio* purpose default:visit "見学を希望" "相談を希望" "その他"]
    </div>
  </div>
</fieldset>

<fieldset class="form-row">
  <legend class="label">
    ご希望の連絡方法 <span class="req">*必須</span>
  </legend>
  <div class="input">
    <div class="choices horizontal">
      [radio* contact-method default:tel "電話" "メール" "どちらでも可"]
    </div>
  </div>
</fieldset>

<div class="form-row">
  <div class="label">お問い合わせ内容 <span class="opt-tag">オプション</span></div>
  <div class="input">
    [textarea message placeholder "ご相談内容や、聞いてみたいことなど、自由にご記入ください。"]
  </div>
</div>

<label class="consent">
  [checkbox* agreement]
  <span class="box"></span>
  <span class="txt"><a href="#">個人情報保護方針</a>に同意のうえ、送信します。</span>
</label>

<div class="submit-row">
  [submit class:btn class:btn-primary "この内容で送信する"]
</div>
```

4. フォームを保存し、表示されるフォーム ID をメモします（例：`123`）

### ステップ4: フォーム ID をテーマに登録

フォーム ID を以下のいずれかの方法で登録します：

**方法A: Database 経由**

WordPress管理画面 → ツール → サイトヘルス（または PhpMyAdmin）で以下を実行：

```sql
UPDATE wp_options SET option_value = 'YOUR_CF7_FORM_ID' WHERE option_name = 'poss_contact_form_id';
```

**方法B: wp-config.php 経由**

`wp-config.php` に以下を追加：

```php
define( 'POSS_CF7_FORM_ID', 'YOUR_CF7_FORM_ID' );
```

`YOUR_CF7_FORM_ID` は、ステップ3 で取得したフォーム ID に置き換えてください。

### ステップ5: ページの作成

WordPress管理画面から以下のページを作成します：

| ページ名 | スラッグ | 説明 |
|---------|---------|------|
| ホーム | （フロントページ） | ホームページ |
| About POSS | `about` | 概要・会社情報 |
| Service & Program | `service` | 支援内容・プログラム |
| お問い合わせ | `contact` | お問い合わせ |

**ページの作成方法：**

1. **ページ** → **新規追加** をクリック
2. タイトルを入力
3. 右側の「スラッグ」フィールドにスラッグを入力
4. **公開** をクリック

**フロントページの設定：**

1. **設定** → **表示設定** をクリック
2. 「ホームページの表示」で「静的なページ」を選択
3. ホームページのドロップダウンから「ホーム」を選択
4. **変更を保存** をクリック

## 🎨 カスタマイズ

### ロゴとサイト情報の設定

1. **外観** → **カスタマイズ** をクリック
2. **サイト基本情報** で以下を設定：
   - サイトのタイトル
   - キャッチフレーズ（サイトディスクリプション）
   - ロゴ

3. **ホームページ設定** でフロントページを設定

### メニューの設定

1. **外観** → **メニュー** をクリック
2. 「新しいメニューを作成」をクリック
3. メニュー名を入力（例：「主要メニュー」）
4. ページをメニューに追加
5. 「メニューを表示する位置」で「主要メニュー」にチェック
6. **メニューを保存** をクリック

### スタイルのカスタマイズ

**CSS のカスタマイズ：**

1. `wp-content/themes/poss-theme/assets/scss/style.scss` を編集
2. ターミナルで以下を実行：
   ```bash
   cd /Users/kujiraoka/work/poss
   npm run build:css
   ```

**JavaScript のカスタマイズ：**

1. `wp-content/themes/poss-theme/assets/js/` ファイルを編集
2. ターミナルで以下を実行：
   ```bash
   cd /Users/kujiraoka/work/poss
   npm run build:js
   ```

## 📧 メール送信設定

Contact Form 7 のメール受信設定をしてください：

1. **Contact** → **コンタクトフォーム** をクリック
2. 作成したフォームを編集
3. **メール** タブをクリック
4. 「送信先」にメールアドレスを入力
5. 「メール送信成功時のメッセージ」を設定
6. **保存** をクリック

**自動返信メール設定：**

1. **メール (2)** タブをクリック
2. 「メール (2) を使用」にチェック
3. 「送信先」に `[email]` と入力（入力者のメールアドレス）
4. 件名と本文を設定
5. **保存** をクリック

## 🔧 トラブルシューティング

### フォームが表示されない

**原因と対策：**

1. Contact Form 7 がインストール・有効化されているか確認
2. フォーム ID が正しく設定されているか確認
   ```php
   // functions.php で確認
   get_option( 'poss_contact_form_id' )
   ```
3. WordPress コンソールでフォームが存在するか確認
4. `page-contact.php` のショートコードが正しいか確認

### スタイルが反映されない

1. CSS ファイルが正しく読み込まれているか確認
   - ブラウザの開発者ツール（F12）で確認
2. ブラウザキャッシュをクリア（Ctrl+Shift+Del）
3. WordPress キャッシュをクリア（キャッシュプラグイン使用時）
4. `wp-content/themes/poss-theme/assets/css/style.css` が存在するか確認

### ページが表示されない

1. ページのスラッグが正しいか確認
   - WordPress管理画面 → ページで確認
2. ページが「公開」状態か確認
3. 権限が適切か確認

## 📚 テンプレート構造

| テンプレート | 説明 |
|------------|------|
| `index.php` | ホームページ |
| `page.php` | 一般ページテンプレート（スラッグに応じて自動選択） |
| `header.php` | ヘッダー（すべてのページで共通） |
| `footer.php` | フッター（すべてのページで共通） |
| `functions.php` | テーマ機能・スクリプト・スタイル読み込み |
| `template-parts/page-about.php` | About ページ |
| `template-parts/page-service.php` | Service ページ |
| `template-parts/page-contact.php` | Contact ページ（CF7統合） |
| `template-parts/page-default.php` | デフォルトページ |
| `template-parts/content-none.php` | コンテンツなし時 |

## 🔒 セキュリティ上の注意

1. Contact Form 7 の設定で、スパム対策（reCAPTCHA など）を有効化することを推奨
2. メールアドレスは保護されたフィールドとして扱う
3. 個人情報保護方針ページを作成し、リンクを設定

## 📞 サポート

問題が発生した場合：

1. WordPress のエラーログを確認：`wp-content/debug.log`
2. サーバーのエラーログを確認
3. Contact Form 7 の公式ドキュメントを参照：https://contactform7.com/

---

セットアップが完了しました。Webサイトをお楽しみください！
