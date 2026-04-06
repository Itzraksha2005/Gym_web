<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from netizensstore.com/gymfit_theme/html/multipage_2/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 14 Mar 2026 12:47:27 GMT -->
<head>
	<!-- META TAG START HERE -->
	<meta charset="UTF-8">
	<meta name="title" content="Gymfit.com">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="format-detection" content="telephone=no">
	<meta name=theme-color content="#ffd220">
	<meta name="description"
		content="We craft website in a way which improves the web experience. We take pride in treating all customers with the highest degree of care, understanding, services, and support.">
	<!-- Open Graph / Facebook -->
	<meta property="og:type" content="website">
	<meta property="og:url" content="site_url">
	<meta property="og:title" content="Gymfit.com">
	<meta property="og:description"
		content="We craft website in a way which improves the web experience. We take pride in treating all customers with the highest degree of care, understanding, services, and support.">
	<meta property="og:image" content="https://site_url.com/assets/images/thumbnail.webp">
	<!-- Twitter -->
	<meta property="twitter:card" content="summary_large_image">
	<meta property="twitter:url" content="https://site_url.com/">
	<meta property="twitter:title" content="Gymfit.com">
	<meta property="twitter:description"
		content="We craft website in a way which improves the web experience. We take pride in treating all customers with the highest degree of care, understanding, services, and support.">
	<meta property="twitter:image" content="https://site_url.com/assets/images/thumbnail.webp">
	<!-- META TAG END'S HERE -->
	<!-- Page title -->
	<title>Gymfit.com</title>
	<!-- Favicon -->
	<link href="assets/images/favicon.svg" rel="shortcut icon" type="image/x-icon">
	<!-- Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com/">
	<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
	
	<!-- CSS Links -->
	<link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="assets/css/swiper.css">
	<link rel="stylesheet" type="text/css" href="assets/css/app.css">

	<script>
		const hasSupport = 'loading' in HTMLImageElement.prototype;
		document.documentElement.className = hasSupport ? 'pass' : 'fail';
	</script>
</head>

<body>
	<!-- LOADER START HERE -->
	<div class="page_loader">
		<img loading='lazy' src="assets/images/loader.svg" alt="img">
	</div>
	<!-- LOADER END HERE -->
	<!-- Header start -->
	<header class="fixed-top">
		<nav class="navbar navbar-expand-lg">
			<button class="desk_btn toggle-btn" type="button">
				<svg viewBox="0 0 64 48">
					<path d="M19,15 L45,15 C70,15 58,-2 49.0177126,7 L19,37"></path>
					<path d="M19,24 L45,24 C61.2371586,24 57,49 41,33 L32,24"></path>
					<path d="M45,33 L19,33 C-8,33 6,-2 22,14 L45,37"></path>
				</svg>
			</button>
			<div class="logo">
				<a class="navbar-brand" href="index.html"> <img loading='lazy' src="assets/images/logo.svg" alt="logo" width="130" height="28"></a>
			</div>
			<button class="navbar-toggler mob collapsed" type="button" data-bs-toggle="collapse"
				data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false"
				aria-label="Toggle navigation">
				<i id="nav-icon">
					<span></span>
					<span></span>
					<span></span>
				</i>
			</button>
			<div class="collapse navbar-collapse" id="navbarScroll">
				<ul class="navbar-nav tabActive ms-auto navbar-nav-scroll">
					<li class="nav-item">
						<a class="nav-link" href="index.html">Home</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="about-us.html">About us</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="#courses">Courses</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="schedule.html">Schedule</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="blog.html">Blog</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="team.html">Team</a>
					</li>

					@if(session('id'))
    <li class="nav-item">
        <a class="nav-link" href="{{ url('profile') }}">Profile</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ url('userlogout') }}">Logout</a>
    </li>
@endif
					<li class="nav-item me-0">
						<a class="nav-link btn" href="{{ url('register') }}">Register</a>
					</li>
				</ul>
			</div>
		</nav>
	</header>
	<!-- Header End -->	
	<!-- SIDENAV STARTS -->
	<div class="side-nav">
		<div class="close-menu"><img loading='lazy' src="assets/images/icons/close.svg" alt="Close"></div>
		<div class="sidebar_text">
			<div class="textwidget">
				<p>Lorem ipsum dolor sit amet, consectetur<br>
					adipiscing elit. Pellentesque vitae nunc ut<br>
					dolor sagittis euismod eget sit amet erat.<br>
					Mauris porta. Lorem ipsum dolor.</p>
			</div>
			<div class="textwidget mt-4">
				<h2>Working hours</h2>
				<p>Monday – Friday:<br>07:00 – 21:00</p>
				<p>Saturday:<br>07:00 – 16:00</p>
				<p>Sunday Closed</p>
			</div>
		</div>
	</div>
	<!-- SIDENAV End -->



    <!-- 🔥 Breadcrumb Section -->
	<!-- <div class="container mt-3">
    <nav>
        <ol class="breadcrumb bg-transparent p-0">

            @foreach ($breadcrumbs ?? [] as $breadcrumb)

                @if ($loop->last)
                    <li class="breadcrumb-item active text-white">
                        {{ $breadcrumb['name'] }}
                    </li>
                @else
                    <li class="breadcrumb-item">
                        <a href="{{ $breadcrumb['url'] }}" class="text-light text-decoration-none">
                            {{ $breadcrumb['name'] }}
                        </a>
                    </li>
                @endif

            @endforeach

        </ol>
    </nav>
</div> -->


    @yield('content')



    	<!-- Footer start -->
	<footer class="wow fadeIn" data-wow-duration="1.5s">
		<div class="main-footer" id="foot-accordiun">
			<img loading='lazy' src="assets/images/footer-bg.webp" class="footer-bg" alt="Images">
			<div class="container">
				<div class="row justify-content-between">
					<div class="col-lg-3">
						<div class="footer-about">
							<a href="index.html"><img loading='lazy' src="assets/images/footer-logo.svg" alt="Logo"></a>
							<p>ligula sed porta cursus, lectus ligula interdum tortor, vitae tempor leo eros lobortis
								ante.Integer semper, mentus in tincidunt euismod.</p>
							<div class="social-icon">
								<a href="#!" aria-label="Facebook"><img loading='lazy' src="assets/images/icons/facebook.svg" alt="Icon"></a>
								<a href="#!" aria-label="Twitter"><img loading='lazy' src="assets/images/icons/twitter.svg" alt="Icon"></a>
								<a href="#!" aria-label="Instagram"><img loading='lazy' src="assets/images/icons/instagram.svg" alt="Icon"></a>
								<a href="#!" aria-label="Google Plus"><img loading='lazy' src="assets/images/icons/google-plus.svg" alt="Icon"></a>
							</div>
						</div>
					</div>
					<div class="col-md-2 col-lg-2 d-md-flex justify-content-lg-center">
						<div class="footer-links">
							<h2 class="footer-title mob collapsed" data-bs-target="#links" data-bs-toggle="collapse">
								LINKS
								<span class="footer-toggler"><img loading='lazy' src="assets/images/icons/down-arrow.svg" alt="Arrow"></span>
							</h2>
							<ul id="links" class="collapse foot-mob" data-bs-parent="#foot-accordiun">
								<li><a href="index.html">Home</a></li>
								<li><a href="about-us.html">About Us</a></li>
								<li><a href="team.html">Team</a></li>
								<li><a href="schedule.html">Schedule</a></li>
								<li><a href="blog.html">Blog</a></li>
								<li><a href="contact-us.html">Contact Us</a></li>
							</ul>
						</div>
					</div>
					<div class="col-md-5 col-lg-4 d-md-flex justify-content-md-center">
						<div class="footer-links">
							<h2 class="footer-title mob" data-bs-target="#policies" data-bs-toggle="collapse">OPENING
								HOURS
								<span class="footer-toggler"><img loading='lazy' src="assets/images/icons/down-arrow.svg" alt="Arrow"></span>
							</h2>
							<ul id="policies" class="collapse foot-mob" data-bs-parent="#foot-accordiun">
								<li class="d-flex">
									<p>Monday-Friday</p>
									<span>9:00 AM - 9:00 PM</span>
								</li>
								<li class="d-flex">
									<p>Saturday </p>
									<span>9:00 AM - 6:00 PM</span>
								</li>
								<li class="d-flex">
									<p>Sunday </p>
									<span>Closed</span>
								</li>
							</ul>
						</div>
					</div>
					<div class="col-md-5 col-lg-3 d-md-flex justify-content-md-center">
						<div class="footer-contact footer-links">
							<h2 class="footer-title mob" data-bs-target="#contact" data-bs-toggle="collapse">CONTACT US
								<span class="footer-toggler"><img loading='lazy' src="assets/images/icons/down-arrow.svg" alt="Arrow"></span>
							</h2>
							<ul id="contact" class="collapse foot-mob" data-bs-parent="#foot-accordiun">
								<li class="contacts">
									<img loading='lazy' src="assets/images/icons/foot-call.svg" alt="Icon" class="my-icon">
									<div class="call">
										<p class="text"><a href="tel:+123-1234-123">123-1234-123</a></p>
										<p class="text"><a href="tel:+003-1234-123">003-1234-123</a></p>
									</div>
								</li>
								<li class="contacts">
									<img loading='lazy' src="assets/images/icons/foot-mail.svg" alt="Icon" class="my-icon">
									<div class="call">
										<p class="text">
											<a href="mailto:support@Gymfit.com">fitness@yourdomain.com</a>
										</p>
										<p class="text">
											<a href="mailto:support@Gymfit.com">fc@yourdomain.com</a>
										</p>
									</div>
								</li>
								<li class="contacts">
									<img loading='lazy' src="assets/images/icons/foot-map.svg" alt="Icon" class="my-icon">
									<div class="call">
										<p class="text location">
											1011 Santa Moniac boulevard <br> 1025
											Los Angeles <br> </p>
									</div>
								</li>
							</ul>
						</div>
					</div>
					<div class="social-icon">
						<a href="#!" aria-label="Facebook"><img loading='lazy' src="assets/images/icons/facebook.svg" alt="Icon"></a>
						<a href="#!" aria-label="Twitter"><img loading='lazy' src="assets/images/icons/twitter.svg" alt="Icon"></a>
						<a href="#!" aria-label="Instagram"><img loading='lazy' src="assets/images/icons/instagram.svg" alt="Icon"></a>
						<a href="#!" aria-label="Google Plus"><img loading='lazy' src="assets/images/icons/google-plus.svg" alt="Icon"></a>
					</div>
				</div>
			</div>
		</div>
		<div class="sub-footer">
			<div class="container">
				<p>© 2022 <span>GYMFIT</span>. All rights reserved.</p>
			</div>
		</div>
	</footer>
	<!-- Footer end -->

	<script src="assets/js/jquery-3.6.0.min.js"></script>
	<script src="assets/js/bootstrap.min.js"></script>
	<script src="assets/js/swiper.js"></script>
	<script src="assets/js/main.js"></script>
	<script>
		var atlanticlight = document.querySelector(".video-inner video"),
			playpause = document.getElementById("playpause"),
			lefttoplay = document.getElementById("lefttoplay"),
			righttoplay = document.getElementById("righttoplay"),
			lefttopause = document.getElementById("lefttopause"),
			righttopause = document.getElementById("righttopause");
		atlanticlight.removeAttribute("controls");
		playpause.style.display = "block";
		playpause.addEventListener('click', function () {
			if (atlanticlight.paused) {
				atlanticlight.play();
				playpause.classList.add("playing");
				lefttopause.beginElement();
				righttopause.beginElement();

			} else {
				atlanticlight.pause();
				lefttoplay.beginElement();
				righttoplay.beginElement();
				playpause.classList.remove("playing");
			}

		}, false);
	</script>
	<script>
		var swiper = new Swiper(".mySwiper", {
			pagination: {
				el: ".swiper-pagination",
				type: "fraction",
			},
			navigation: {
				nextEl: ".swiper-button-next",
				prevEl: ".swiper-button-prev",
			},
		});
	</script>
	<script>
		var swiper = new Swiper(".mySwiper1", {
			slidesPerView: 3,
			centeredSlides: false,
			spaceBetween: 25,
			breakpoints: {
				320: {
					slidesPerView: 1,
				},
				767: {
					slidesPerView: 2,
				},
				1199: {
					slidesPerView: 3,
				}
			}
		});
		var swiper = new Swiper(".workout_block", {
			slidesPerView: 3,
			centeredSlides: false,
			spaceBetween: 0,
			breakpoints: {
				320: {
					slidesPerView: 2,
				},
				57: {
					slidesPerView: 3,
				},
				767: {
					slidesPerView: 4,
				},
				1199: {
					slidesPerView: 5,
				}
			}
		});
	</script>
	
	
<script>
    @if(Session::has('success'))
        toastr.success("{{ session('success') }}");
    @endif

    @if(Session::has('error'))
        toastr.error("{{ session('error') }}");
    @endif

    @if(Session::has('info'))
        toastr.info("{{ session('info') }}");
    @endif

    @if(Session::has('warning'))
        toastr.warning("{{ session('warning') }}");
    @endif
</script>
</body>

<!-- Mirrored from netizensstore.com/gymfit_theme/html/multipage_2/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 14 Mar 2026 12:48:52 GMT -->
</html>