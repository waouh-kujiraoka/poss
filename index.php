<?php
/**
 * The template for displaying the home page
 *
 * This is the template that displays the home page.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package POSS
 * @since 1.0.0
 */

get_header();
?>

<main>
  <section class="hero" data-screen-label="01 Hero">
    <div class="hero-photo" aria-hidden="true"></div>
    <div class="hero-vertical">自分らしい一歩を、ここから始める。</div>
    <div class="hero-copy">
      <div class="hero-en">
        <img
          src="<?php echo esc_url( poss_asset_url( 'img/logo-text.svg' ) ); ?>"
          alt="POSS"
          width="150"
          height="28"
        />
      </div>
      <div class="hero-sub-en">Possibility Starts Here.</div>
      <h1 class="hero-jp">「自分にもできる。」を、<br />ここから。</h1>
      <p class="hero-desc">
        一人ひとりの「働きたい」に寄り添い、<br />自分らしい一歩を一緒に見つける就労移行支援。
      </p>
      <div class="hero-ctas">
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary"
          >見学を予約する <span class="arrow"></span></a
        ><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-outline"
          >無料で相談する <span class="arrow"></span
        ></a>
      </div>
    </div>
    <div class="hero-scroll">
      <div class="line"></div>
      <div class="label">SCROLL</div>
    </div>
  </section>

  <section class="section about" data-screen-label="02 About">
    <div class="about-copy">
      <div class="eyebrow">About POSS</div>
      <h2>可能性は、<br /><span class="accent">ここから始まる。</span></h2>
      <div class="about-body">
        <p>
          POSSは、就職することだけを目的とした<br />場所ではありません。
        </p>
        <p>
          「自分にもできる。」<br />そう思える自信を育て、一人ひとりの可能性を<br />社会へつなぐ就労移行支援事業所です。
        </p>
      </div>
      <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="text-link"
        >POSSについて詳しく見る <span class="arrow"></span
      ></a>
    </div>
    <div
      class="about-photo"
      role="img"
      aria-label="スタッフと利用者の面談風景"
    ></div>
  </section>

  <section class="worries" data-screen-label="03 Worries">
    <div class="worries-inner">
      <div class="eyebrow">Your Worries</div>
      <h2>こんなお悩みはありませんか？</h2>
      <div class="worries-list">
        <div class="worry">
          <div class="num">01</div>
          <div class="txt">働きたいけれど、<br />自信がない。</div>
        </div>
        <div class="worry">
          <div class="num">02</div>
          <div class="txt">何から始めれば<br />いいか分からない。</div>
        </div>
        <div class="worry">
          <div class="num">03</div>
          <div class="txt">自分に合う仕事が<br />分からない。</div>
        </div>
        <div class="worry">
          <div class="num">04</div>
          <div class="txt">
            仕事を長く続けられるか<br class="u-pc-only" />不安。
          </div>
        </div>
      </div>
      <p class="worries-msg">
        一人で答えを出す必要は<br
          class="u-sp-only"
        />ありません。<br /><strong
          >POSSと一緒に、<br
            class="u-sp-only"
          />一つずつ整理していきましょう。</strong
        >
      </p>
    </div>
  </section>

  <section class="band" data-screen-label="04 Band">
    <div class="band-inner">
      <div class="eyebrow">Our Approach</div>
      <h2>一歩ずつ、自分のペースで。</h2>
      <p>
        焦らず、比べず、自分にとっての「できる」を積み重ねる。<br />その歩みに、POSSは静かに伴走します。
      </p>
    </div>
  </section>

  <section class="support" data-screen-label="05 Support">
    <div class="sec-head">
      <div>
        <div class="eyebrow">Our Support</div>
        <h2>POSSの支援</h2>
      </div>
      <p class="lead">
        一人ひとりの状況や目標に合わせて、<br />就職準備から就職後まで、途切れることなくサポートします。
      </p>
    </div>
    <div class="steps">
      <div class="step s1">
        <div class="num">STEP 01</div>
        <div class="rule"></div>
        <h3>自分を知る</h3>
        <p class="desc">
          自己理解を深め、自分に合った働き方を一緒に考えていきます。
        </p>
        <div class="thumb"></div>
      </div>
      <div class="step s2">
        <div class="num">STEP 02</div>
        <div class="rule"></div>
        <h3>働く準備をする</h3>
        <p class="desc">
          生活習慣、PC、ビジネススキル、AI活用まで実践的に学びます。
        </p>
        <div class="thumb"></div>
      </div>
      <div class="step s3">
        <div class="num">STEP 03</div>
        <div class="rule"></div>
        <h3>就職を目指す</h3>
        <p class="desc">
          仕事選び、応募書類、面接対策までスタッフが並走します。
        </p>
        <div class="thumb"></div>
      </div>
      <div class="step s4">
        <div class="num">STEP 04</div>
        <div class="rule"></div>
        <h3>働き続ける</h3>
        <p class="desc">
          就職後も定着支援で、長く安心して働ける環境をつくります。
        </p>
        <div class="thumb"></div>
      </div>
    </div>
    <div class="support-cta">
      <a href="<?php echo esc_url( home_url( '/service/' ) ); ?>" class="btn btn-outline"
        >支援・プログラムを詳しく見る <span class="arrow"></span
      ></a>
    </div>
  </section>

  <section class="features" data-screen-label="06 Features">
    <div class="features-inner">
      <div class="features-head">
        <div class="eyebrow">Our Feature</div>
        <h2>POSSの3つの特徴</h2>
      </div>
      <div class="feats">
        <div class="feat">
          <div class="fnum">01</div>
          <div class="fdot"></div>
          <h3>一人ひとりに<br />合わせた支援</h3>
        </div>
        <div class="feat">
          <div class="fnum">02</div>
          <div class="fdot"></div>
          <h3>これからの仕事に<br />役立つスキル</h3>
        </div>
        <div class="feat">
          <div class="fnum">03</div>
          <div class="fdot"></div>
          <h3>就職後まで<br />続くサポート</h3>
        </div>
      </div>
    </div>
  </section>

  <section class="cta-final" data-screen-label="07 CTA">
    <div class="cta-wrap">
      <div class="cta-copy">
        <div class="eyebrow">Contact</div>
        <h2>最初の一歩は、<br />相談することから。</h2>
        <p class="sub">
          まだ利用するか決めていなくても大丈夫です。<br />見学だけでも、話を聞くだけでも、お気軽にどうぞ。
        </p>
        <div class="cta-btns">
          <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary"
            >見学を予約する <span class="arrow"></span></a
          ><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-outline"
            >無料で相談する <span class="arrow"></span
          ></a>
        </div>
      </div>
      <div class="cta-photo" role="img" aria-label="スタッフの写真"></div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
