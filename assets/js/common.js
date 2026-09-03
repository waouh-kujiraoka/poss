(() => {
	const headerMount = document.querySelector('[data-common-header]');
	const footerMount = document.querySelector('[data-common-footer]');

	if (!headerMount || !footerMount) {
		return;
	}

	const pageType = document.body.dataset.pageType || 'home';
	const rootPath = document.body.dataset.rootPath || './';
	const themePath = document.body.dataset.themePath || rootPath;

	const link = (path) => {
		if (!path) {
			return rootPath;
		}
		return rootPath + path;
	};
	const asset = (path) => themePath + path;

	const templates = {
		home: {
			header: `
	<header class="l-header">
		<div class="l-header__inner">
			<a href="${link('')}" class="l-header__logo"><img class="l-header__logo-mark" src="${asset('assets/img/logo-mark_2.svg')}" alt=""><img class="l-header__logo-text" src="${asset('assets/img/logo-text.svg')}" alt="POSS"></a>

			<nav class="l-header__nav">
				<a href="${link('')}" class="l-header__nav-link active">Home</a>
				<a href="${link('about/')}" class="l-header__nav-link">About</a>
				<a href="${link('service/')}" class="l-header__nav-link">Service</a>
				<a href="${link('about/#company')}" class="l-header__nav-link">Company</a>
				<a href="${link('contact/')}" class="c-btn c-btn--contact">
					<i class="far fa-envelope"></i>Contact
				</a>
			</nav>

			<button class="c-hamburger" aria-label="メニューを開く">
				<span class="c-hamburger__line"></span>
				<span class="c-hamburger__line"></span>
				<span class="c-hamburger__line"></span>
			</button>
		</div>

		<nav class="l-header__mobile-menu">
			<a href="${link('')}" class="l-header__nav-link active">Home</a>
			<a href="${link('about/')}" class="l-header__nav-link">About</a>
			<a href="${link('service/')}" class="l-header__nav-link">Service</a>
			<a href="${link('about/#company')}" class="l-header__nav-link">Company</a>
			<a href="${link('contact/')}" class="c-btn c-btn--contact">
				<i class="far fa-envelope"></i>Contact
			</a>
		</nav>
	</header>
			`,
			footer: `
	<footer class="l-footer">
		<div class="l-footer__inner">
			<div class="l-footer__group l-footer__group--brand">
				<a href="${link('')}" class="l-footer__logo"><img class="l-footer__logo-mark" src="${asset('assets/img/logo-mark_2.svg')}" alt=""><img class="l-footer__logo-text" src="${asset('assets/img/logo-text.svg')}" alt="POSS"></a>
				<p class="l-footer__desc">
					Possibility Starts Here.<br>
					可能性は、ここから始まる。<br>
					一人ひとりの未来のために、<br>
					POSSは歩み続けます。
				</p>
			</div>

			<div class="l-footer__group">
				<p class="l-footer__group-title">ABOUT</p>
				<ul class="l-footer__list">
					<li><a href="${link('about/')}" class="l-footer__nav-link">POSSとは</a></li>
					<li><a href="${link('about/#belief')}" class="l-footer__nav-link">私たちの想い</a></li>
					<li><a href="${link('about/#company')}" class="l-footer__nav-link">会社概要</a></li>
				</ul>
			</div>

			<div class="l-footer__group">
				<p class="l-footer__group-title">SERVICE</p>
				<ul class="l-footer__list">
					<li><a href="${link('service/')}" class="l-footer__nav-link">支援プログラム</a></li>
					<li><a href="${link('service/#flow')}" class="l-footer__nav-link">利用の流れ</a></li>
				</ul>
			</div>

			<div class="l-footer__group">
				<p class="l-footer__group-title">CONTACT</p>
				<ul class="l-footer__list">
					<li><a href="${link('contact/')}" class="l-footer__nav-link">見学を予約する</a></li>
					<li><a href="${link('contact/')}" class="l-footer__nav-link">無料で相談する</a></li>
					<li><a href="${link('contact/')}" class="l-footer__nav-link">資料請求</a></li>
				</ul>
			</div>
		</div>

		<div class="l-footer__bottom">
			<p class="l-footer__copyright">© POSS Inc.</p>
			<div class="l-footer__sns">
				<a href="#" class="l-footer__sns-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
				<a href="#" class="l-footer__sns-icon" aria-label="X"><span class="x-mark" aria-hidden="true">X</span></a>
			</div>
		</div>
	</footer>
			`,
		},
		about: {
			header: `
	<header class="l-header">
		<div class="l-header__inner">
			<a href="${link('')}" class="l-header__logo"><img class="l-header__logo-mark" src="${asset('assets/img/logo-mark_2.svg')}" alt=""><img class="l-header__logo-text" src="${asset('assets/img/logo-text.svg')}" alt="POSS"></a>

			<nav class="l-header__nav">
				<a href="${link('')}" class="l-header__nav-link active">Home</a>
				<a href="${link('about/')}" class="l-header__nav-link">About</a>
				<a href="${link('service/')}" class="l-header__nav-link">Service</a>
				<a href="${link('about/#company')}" class="l-header__nav-link">Company</a>
				<a href="${link('contact/')}" class="c-btn c-btn--contact">
					<i class="far fa-envelope"></i>Contact
				</a>
			</nav>

			<button class="c-hamburger" aria-label="メニューを開く">
				<span class="c-hamburger__line"></span>
				<span class="c-hamburger__line"></span>
				<span class="c-hamburger__line"></span>
			</button>
		</div>

		<nav class="l-header__mobile-menu">
			<a href="${link('')}" class="l-header__nav-link active">Home</a>
			<a href="${link('about/')}" class="l-header__nav-link">About</a>
			<a href="${link('service/')}" class="l-header__nav-link">Service</a>
			<a href="${link('about/#company')}" class="l-header__nav-link">Company</a>
			<a href="${link('contact/')}" class="c-btn c-btn--contact">
				<i class="far fa-envelope"></i>Contact
			</a>
		</nav>
	</header>
			`,
			footer: `
	<footer class="l-footer">
		<div class="l-footer__inner">
			<div class="l-footer__group l-footer__group--brand">
				<a href="${link('')}" class="l-footer__logo"><img class="l-footer__logo-mark" src="${asset('assets/img/logo-mark_2.svg')}" alt=""><img class="l-footer__logo-text" src="${asset('assets/img/logo-text.svg')}" alt="POSS"></a>
				<p class="l-footer__desc">
					Possibility Starts Here.<br>
					可能性は、ここから始まる。<br>
					一人ひとりの未来のために、<br>
					POSSは歩み続けます。
				</p>
			</div>

			<div class="l-footer__group">
				<p class="l-footer__group-title">ABOUT</p>
				<ul class="l-footer__list">
					<li><a href="${link('about/')}" class="l-footer__nav-link">POSSとは</a></li>
					<li><a href="${link('about/#belief')}" class="l-footer__nav-link">私たちの想い</a></li>
					<li><a href="${link('about/#company')}" class="l-footer__nav-link">会社概要</a></li>
				</ul>
			</div>

			<div class="l-footer__group">
				<p class="l-footer__group-title">SERVICE</p>
				<ul class="l-footer__list">
					<li><a href="${link('service/')}" class="l-footer__nav-link">支援プログラム</a></li>
					<li><a href="${link('service/#flow')}" class="l-footer__nav-link">利用の流れ</a></li>
				</ul>
			</div>

			<div class="l-footer__group">
				<p class="l-footer__group-title">CONTACT</p>
				<ul class="l-footer__list">
					<li><a href="${link('contact/')}" class="l-footer__nav-link">見学を予約する</a></li>
					<li><a href="${link('contact/')}" class="l-footer__nav-link">無料で相談する</a></li>
					<li><a href="${link('contact/')}" class="l-footer__nav-link">資料請求</a></li>
				</ul>
			</div>
		</div>

		<div class="l-footer__bottom">
			<p class="l-footer__copyright">© POSS Inc.</p>
			<div class="l-footer__sns">
				<a href="#" class="l-footer__sns-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
				<a href="#" class="l-footer__sns-icon" aria-label="X"><span class="x-mark" aria-hidden="true">X</span></a>
			</div>
		</div>
	</footer>
			`,
		},
	};

	const templateKey = pageType === 'service' || pageType === 'contact' ? 'about' : pageType;
	const selectedTemplate = templates[templateKey] || templates.home;
	const contactHeader = pageType === 'contact'
		? selectedTemplate.header.replaceAll('../index.html#contact', '#form')
		: selectedTemplate.header;
	const contactFooter = pageType === 'contact'
		? selectedTemplate.footer.replaceAll('../contact/', '#form')
		: selectedTemplate.footer;
	headerMount.innerHTML = contactHeader.trim();
	footerMount.innerHTML = contactFooter.trim();
})();
