<header class="header-area" id="siteHeader">
		<div class="header-elements container">
			<a href="https://shopbasebd.com">
				<img src="{{ asset(file_exists($settings->logo) ? $settings->logo : 'frontend/images/logo.webp') }}" alt="Login Image" class="" height="90">
			</a>
			<button class="hamburger" id="hamburgerBtn">
				<span></span>
				<span></span>
				<span></span>
			</button>

			<nav class="nav-links" id="navMenu">
				<a href="https://shopbasebd.com">হোম</a>
				<a href="https://shopbasebd.com/store/about-us">আমাদের সম্পর্কে</a>
				<a href="https://shopbasebd.com/store/product-category">প্রোডাক্টস</a>
				<a href="https://shopbasebd.com/store/services">সার্ভিস সমুহ</a>
				<a href="https://shopbasebd.com/store/contact">যোগাযোগ</a>

				<div class="buttons mobile-buttons">
					<a href="https://shopbasebd.com/store/registration" class="btn-cta primary_gradient_btn">রেজিস্ট্রেশন <i class="bx bx-user-plus"></i></a>
					<a href="https://shopbasebd.com/store/login" class="btn-cta primary_gradient_btn ms-3">লগইন <i class="bx bx-log-in"></i></a>
				</div>
			</nav>
			<div class="buttons desktop-buttons">
				<a href="https://shopbasebd.com/store/registration" class="btn-cta primary_gradient_btn">রেজিস্ট্রেশন <i class="bx bx-user-plus"></i></a>
				<a href="https://shopbasebd.com/store/login" class="btn-cta primary_gradient_btn ms-3">লগইন <i class="bx bx-log-in"></i></a>
			</div>
		</div>
	</header>
	