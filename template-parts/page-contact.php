<?php
/**
 * Template part for Contact page
 *
 * Contact Form 7 統合
 *
 * @package POSS
 * @since 1.0.0
 */

?>

<section class="page-hero contact-hero" data-screen-label="01 Contact Hero">
  <div
    class="photo"
    aria-hidden="true"
    style="background-image: url('<?php echo esc_url( poss_asset_url( 'img/contact-hero.jpg' ) ); ?>');"
  ></div>
  <div class="copy">
    <div class="breadcrumb">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a
      ><span class="sep">/</span><span class="cur">Contact</span>
    </div>
    <div class="en-title">Contact</div>
    <h1>最初の一歩は、<br />相談することから。</h1>
    <p class="sub">
      まだ利用するか決めていなくても大丈夫です。<br />
      見学やご相談だけでも、お気軽にお問い合わせください。
    </p>
  </div>
</section>

<section class="options" data-screen-label="02 Options">
  <div class="options-inner">
    <div class="options-head">
      <div class="eyebrow">Two Ways</div>
      <h2>お問い合わせ方法</h2>
    </div>
    <div class="opts">
      <article class="opt">
        <div class="icon" aria-hidden="true">
          <i class="far fa-envelope"></i>
        </div>
        <div class="n">01</div>
        <h3>見学を予約する</h3>
        <div class="rule-thin"></div>
        <p class="desc">
          実際の雰囲気を見てみたい方へ。<br />事業所の見学や、支援内容についてご案内します。
        </p>
        <div class="cta">
          <a href="#form" class="btn btn-primary"
            >見学を予約する <span class="arrow"></span
          ></a>
        </div>
      </article>
      <article class="opt">
        <div class="icon" aria-hidden="true">
          <i class="far fa-comment"></i>
        </div>
        <div class="n">02</div>
        <h3>無料で相談する</h3>
        <div class="rule-thin"></div>
        <p class="desc">
          利用について分からないことや、<br />現在のお悩みについてお気軽にご相談ください。
        </p>
        <div class="cta">
          <a href="#form" class="btn btn-outline"
            >無料で相談する <span class="arrow"></span
          ></a>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="assure" data-screen-label="03 Assurance">
  <div class="eyebrow">Feel Free</div>
  <h3>相談したからといって、<br />利用を決める必要はありません。</h3>
  <div class="body">
    <p>「自分が対象になるのか知りたい」</p>
    <p>「どんな支援なのか聞いてみたい」</p>
    <p>そんなご相談でも大丈夫です。</p>
  </div>
  <div class="quote">
    まずは今のお気持ちや状況を、<br />
    そのままお聞かせください。
  </div>
</section>

<section class="form-section" id="form" data-screen-label="04 Form">
  <div class="form-inner">
    <div class="form-head">
      <div class="eyebrow">Contact Form</div>
      <h2>お問い合わせフォーム</h2>
      <p class="lead">
        以下のフォームにご記入のうえ、送信してください。
      </p>
    </div>

    <?php
    // Contact Form 7 ショートコードの出力
    // [contact-form-7 id="xxxxx" title="お問い合わせフォーム"] に置き換えてください
    // echo do_shortcode( '[contact-form-7 id="' . esc_attr( get_option( 'poss_contact_form_id', 'FORM_ID_HERE' ) ) . '" title="お問い合わせフォーム"]' );

    remove_filter( 'the_content', 'wpautop' );
    the_content();
    add_filter( 'the_content', 'wpautop' );
    ?>
  </div>
</section>
