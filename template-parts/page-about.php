<?php
/**
 * Template part for About page
 *
 * @package POSS
 * @since 1.0.0
 */

?>

<section class="page-hero about-hero" data-screen-label="01 About Hero">
  <div
    class="photo"
    aria-hidden="true"
    style="background-image: url('<?php echo esc_url( poss_asset_url( 'img/about-hero.jpg' ) ); ?>');"
  ></div>
  <div class="copy">
    <div class="breadcrumb">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a
      ><span class="sep">/</span><span class="cur">About POSS</span>
    </div>
    <div class="en-title">About POSS</div>
    <h1>その人よりも先に、<br />その人の可能性を信じる。</h1>
    <p class="sub">
      Possibility Starts Here.<br />
      可能性は、ここから始まる。
    </p>
  </div>
</section>

<section class="concept" data-screen-label="02 Concept">
  <div class="concept-inner">
    <div>
      <div class="eyebrow">What is POSS</div>
      <div class="en-lead">Possibility Starts Here.</div>
      <h2>可能性は、<br />ここから始まる。</h2>
      <div class="body">
        <p>
          POSSは、就職することだけを<br />
          目的とした場所ではありません。
        </p>
        <p>
          「自分にもできる。」<br />
          そう思える自信を育て、<br />
          一人ひとりの可能性を社会へつなぐ<br />
          就労移行支援事業所です。
        </p>
        <p>
          私たちは、一人ひとりの状況やペースに寄り添いながら、<br />
          その人らしい「働く」を一緒に考えていきます。
        </p>
      </div>
    </div>
    <div class="concept-side">
      <div class="vert">その一歩が、人生を変えていく。</div>
      <div
        class="photo"
        aria-label="窓辺に立つ人物"
        style="background-image: url('<?php echo esc_url( poss_asset_url( 'img/hero-portrait.jpg' ) ); ?>');"
      ></div>
    </div>
  </div>
</section>

<section class="values-band" id="belief" data-screen-label="03 Values">
  <div class="inner">
    <div class="eyebrow">Our Belief</div>
    <h2>
      「できない」から考えるのではなく、<br />
      「できること」から未来を考える。
    </h2>
    <div class="body">
      <p>
        一人ひとり、得意なことも、苦手なことも、<br />
        これまで歩んできた道も違います。
      </p>
      <p>
        だからPOSSでは、誰かと比べるのではなく、<br />
        その人自身の可能性に向き合います。
      </p>
      <p>
        小さな一歩を積み重ね、<br />
        「自分にもできる」という実感を育てていく。<br />
        その積み重ねが、働く自信につながると考えています。
      </p>
    </div>
  </div>
</section>

<section class="photo-split" data-screen-label="04 Photo">
  <div class="p1" aria-label="打ち合わせの写真"></div>
  <div class="p2" aria-label="手元のクローズアップ写真"></div>
</section>

<section class="attitude" data-screen-label="05 Attitude">
  <div class="attitude-head">
    <div class="eyebrow">Our Attitude</div>
    <h2>POSSの支援姿勢</h2>
  </div>
  <div class="attitude-list">
    <div class="att">
      <div class="num">01</div>
      <div class="rule"></div>
      <h4>一人ひとりを見る</h4>
      <p>
        決まった支援を一律に提供するのではなく、<br />
        一人ひとりの状況や目標に合わせて支援します。
      </p>
    </div>
    <div class="att">
      <div class="num">02</div>
      <div class="rule"></div>
      <h4>一緒に考える</h4>
      <p>
        答えを押しつけるのではなく、<br />
        本人と一緒に選択肢を整理し、これからを考えます。
      </p>
    </div>
    <div class="att">
      <div class="num">03</div>
      <div class="rule"></div>
      <h4>小さな一歩を大切にする</h4>
      <p>
        大きな変化だけを求めず、<br />
        一つひとつの「できた」を自信につなげます。
      </p>
    </div>
  </div>
</section>

<section class="company" id="company" data-screen-label="06 Company">
  <div class="company-inner">
    <div>
      <div class="eyebrow">Company</div>
      <h2>会社概要</h2>
      <p class="sub">
        POSSを運営する<br />
        法人情報についてご案内します。
      </p>
    </div>
    <div class="profile">
      <div class="row">
        <div class="k">Company<span class="jp">会社名</span></div>
        <div class="v">POSS</div>
      </div>
      <div class="row">
        <div class="k">Address<span class="jp">所在地</span></div>
        <div class="v">〒060-0002 北海道札幌市中央区北2条西2丁目34 10F</div>
      </div>
      <div class="row">
        <div class="k">Representative<span class="jp">代表者</span></div>
        <div class="v">菅 祥豪</div>
      </div>
      <div class="row">
        <div class="k">Business<span class="jp">事業内容</span></div>
        <div class="v">就労移行支援事業</div>
      </div>
    </div>
  </div>
</section>

<section class="universal-cta" data-screen-label="07 CTA" id="contact">
  <div class="eyebrow">Contact</div>
  <h2>自分らしい一歩を、<br />ここから。</h2>
  <p class="sub">
    POSSについてもっと知りたい方は、<br />
    まずは見学・ご相談からお気軽にお問い合わせください。
  </p>
  <div class="btns">
    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary"
      >見学を予約する <span class="arrow"></span></a
    >
    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-outline"
      >無料で相談する <span class="arrow"></span></a
    >
  </div>
</section>
