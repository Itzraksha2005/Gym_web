@extends('frontend.Frontlayout')
@section('content')


	<div class="main-wrapper">
		<!-- Banner start -->
		<section class="section-wrapper scroll banner">
			<div class="container custom-container">
				<div class="row">
					<div class="col-12 col-md-12 col-lg-6"></div>
					<div class="col-12 col-md-12 col-lg-6">
						<div class="swiper mySwiper">
							<div class="swiper-wrapper">
								<div class="swiper-slide">
									<div class="banner-content">
										<label>STEP UP YOUR</label>
										<h1>Personal Training and Fitness at <span>GYMFIT</span></h1>
										<div class="banner-button">
											<a class="my-button" href="#">Read More</a>
										</div>
									</div>
								</div>
								<div class="swiper-slide">
									<div class="banner-content">
										<label>STEP UP YOUR</label>
										<h1>Yoga Training and Diet Plan at <span>GYMFIT</span></h1>
										<div class="banner-button">
											<a class="my-button" href="#">Read More</a>
										</div>
									</div>
								</div>
								<div class="swiper-slide">
									<div class="banner-content">
										<label>STEP UP YOUR</label>
										<h1>Zumba Training and Crossfit at <span>GYMFIT</span></h1>
										<div class="banner-button">
											<a class="my-button" href="#">Read More</a>
										</div>
									</div>
								</div>
							</div>
							<div>
								<div class="swiper-button-next"></div>
								<div class="swiper-pagination"></div>
								<div class="swiper-button-prev"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- Banner End -->
		<!-- About Section start -->
		<section class="section-wrapper about_section">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-lg-6 order-2 order-lg-1">
						<div class="text-center lh-0 img-block">
							<img loading='lazy' src="assets/images/about_img.webp" alt="img" width="489" height="486">
						</div>
					</div>
					<div class="col-lg-6 order-1 order-lg-2">
						<div class="about_right">
							<div class="heading">
								<h2>ABOUT <span>GYMFIT</span></h2>
								<p class="mb-3">Morbi commodo sapien at risus aliquam dapibus. Quisque ullamcorper ex
									non leo blandit porta. Duis purus sapien, blandit non sem quis, mollis vehicula
									sapien. Fusce mollis mauris vitae enim varius scelerisque id id ex. Maecenas vel
									iaculis purus, a ornare quam.</p>
								<p>Morbi commodo sapien at risus aliquam dapibus. Quisque ullamcorper ex non leo blandit
									porta. Duis purus sapien, blandit non sem quis, mollis vehicula sapien. </p>
								<a href="contact-us.html" class="my-button w-15">Get Started </a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- About Section End -->
		<!-- Feature start -->
		<section class="features section-wrapper" id="courses">
			<div class="container">
				<div class="heading text-center">
					<h3>Our <span>Courses</span></h3>
				</div>
				<!-- <div class="row justify-content-center">
					
				</div> -->
				<div class="row justify-content-start">
					<div class="col-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
						<div class="feature-list">
							<img loading='lazy' src="assets/images/courses/1.svg" alt="icon" width="60" height="60" >
							<span>GYM</span>
							<h2>Kettlebells Course</h2>
							<p>Morbi commodo sapien at risus aliquam dapibus. Quisque ullamcorper ex non leo blandit
								porta. </p>
							<div class="button-sec">
								<a href="#!">Read More</a>
								<div class="btn-arrow">
									<a href="index.html"><img loading='lazy' src="assets/images/icons/right-arrow.svg" aria-label="More DEtails" alt="icon" width="25" height="14" ></a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
						<div class="feature-list">
							<img loading='lazy' src="assets/images/courses/2.svg" alt="icon" width="60" height="60" >

							<span>GYM</span>
							<h2>Weight Lifting</h2>
							<p>Morbi commodo sapien at risus aliquam dapibus. Quisque ullamcorper ex non leo blandit porta. </p>
							<div class="button-sec">
								<a href="#!">Read More</a>
								<div class="btn-arrow">
									<a href="index.html"><img loading='lazy' src="assets/images/icons/right-arrow.svg" aria-label="More DEtails" alt="icon" width="25" height="14" ></a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
						<div class="feature-list">
							<img loading='lazy' src="assets/images/courses/3.svg" alt="icon" width="60" height="60" >
							<span>GYM</span>
							<h2>Running</h2>
							<p>Morbi commodo sapien at risus aliquam dapibus. Quisque ullamcorper ex non leo blandit porta. </p>
							<div class="button-sec">
								<a href="#!">Read More</a>
								<div class="btn-arrow">
									<a href="index.html"><img loading='lazy' src="assets/images/icons/right-arrow.svg" aria-label="More DEtails" alt="icon" width="25" height="14" ></a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
						<div class="feature-list">
							<img loading='lazy' src="assets/images/courses/1.svg" alt="icon" width="60" height="60" >
							<span>GYM</span>
							<h2>Meditation</h2>
							<p>Morbi commodo sapien at risus aliquam dapibus. Quisque ullamcorper ex non leo blandit
								porta. </p>
							<div class="button-sec">
								<a href="#!">Read More</a>
								<div class="btn-arrow">
									<a href="index.html"><img loading='lazy' src="assets/images/icons/right-arrow.svg" aria-label="More DEtails" alt="icon" width="25" height="14" ></a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
						<div class="feature-list">
							<img loading='lazy' src="assets/images/courses/5.svg" alt="icon" width="60" height="60" >
							<span>GYM</span>
							<h2>Body Building</h2>
							<p>Morbi commodo sapien at risus aliquam dapibus. Quisque ullamcorper ex non leo blandit
								porta. </p>
							<div class="button-sec">
								<a href="#!">Read More</a>
								<div class="btn-arrow">
									<a href="index.html"><img loading='lazy' src="assets/images/icons/right-arrow.svg" aria-label="More DEtails" alt="icon" width="25" height="14" ></a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
						<div class="feature-list">
							<img loading='lazy' src="assets/images/courses/6.svg" alt="icon" width="60" height="60" >
							<span>GYM</span>
							<h2>Cardio Exercises</h2>
							<p>Morbi commodo sapien at risus aliquam dapibus. Quisque ullamcorper ex non leo blandit
								porta. </p>
							<div class="button-sec">
								<a href="#!">Read More</a>
								<div class="btn-arrow">
									<a href="index.html"><img loading='lazy' src="assets/images/icons/right-arrow.svg" aria-label="More DEtails" alt="icon" width="25" height="14" ></a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
						<div class="feature-list">
							<img loading='lazy' src="assets/images/courses/7.svg" alt="icon" width="60" height="60" >
							<span>GYM</span>
							<h2>Boxing</h2>
							<p>Morbi commodo sapien at risus aliquam dapibus. Quisque ullamcorper ex non leo blandit
								porta. </p>
							<div class="button-sec">
								<a href="#!">Read More</a>
								<div class="btn-arrow">
									<a href="index.html"><img loading='lazy' src="assets/images/icons/right-arrow.svg" aria-label="More DEtails" alt="icon" width="25" height="14" ></a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-12 col-md-6 col-lg-4 col-xl-4 col-xxl-3">
						<div class="feature-list">

							<img loading='lazy' src="assets/images/courses/8.svg" alt="icon" width="60" height="60" >
							<span>GYM</span>
							<h2>Cycling Gym</h2>
							<p>Morbi commodo sapien at risus aliquam dapibus. Quisque ullamcorper ex non leo blandit
								porta. </p>
							<div class="button-sec">
								<a href="#!">Read More</a>
								<div class="btn-arrow">
									<a href="index.html"><img loading='lazy' src="assets/images/icons/right-arrow.svg" aria-label="More DEtails" alt="icon" width="25" height="14" ></a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- Feature End -->
		<!-- EXPERT start -->
		<section class="section-wrapper expert">
			<div class="container">
				<div class="heading text-center">
					<h3>Team of expert <span>Coaches</span></h3>
				</div>
				<div class="row justify-content-center">
					<div class="col-12 col-md-6 col-lg-3">
						<div class="expert-details">
							<img loading='lazy' src="assets/images/expert/expert_1.webp" class="exp_img" alt="" width="166" height="290">
							<div class="content">
								<span>gym coach</span>
								<h2>David Michel</h2> 
							</div>
						</div>
					</div>
					<div class="col-12 col-md-6 col-lg-3">
						<div class="expert-details">
							<img loading='lazy' src="assets/images/expert/expert_2.webp" class="exp_img" alt="" width="195" height="290">
							<div class="content">
								<span>cardio coach</span>
								<h2>David Michel</h2>
							</div>
						</div>
					</div>
					<div class="col-12 col-md-6 col-lg-3">
						<div class="expert-details">
							<img loading='lazy' src="assets/images/expert/expert_3.webp" class="exp_img" alt="" width="184" height="290">
							<div class="content">
								<span>crossfit coach</span>
								<h2>David Michel</h2>
							</div>
						</div>
					</div>
					<div class="col-12 col-md-6 col-lg-3">
						<div class="expert-details">
							<img loading='lazy' src="assets/images/expert/expert_4.webp" class="exp_img" alt="" width="144" height="290">
							<div class="content">
								<span>zumba coach</span>
								<h2>David Michel</h2>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- EXPERT End -->
		<!-- VIDEO START HERE -->
		<div class="video">
			<div class="video-inner">
				<video controls>
					<source src="assets/images/video.mp4" type="video/mp4">
				</video>
				<button class="video-play" id="playpause">
					<i class="gym-video" style="cursor: pointer;">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 50 50" xmlns:xlink="http://www.w3.org/1999/xlink">
							<polygon points="12,0 25,11.5 25,39 12,50" id="leftbar" />
							<polygon points="25,11.5 39.7,24.5 41.5,26 39.7,27.4 25,39" id="rightbar" />
							<animate to="7,3 19,3 19,47 7,47" id="lefttopause" xlink:href="#leftbar"
								attributeName="points" dur=".3s" begin="indefinite" fill="freeze" />
							<animate to="12,0 25,11.5 25,39 12,50" id="lefttoplay" xlink:href="#leftbar"
								attributeName="points" dur=".3s" begin="indefinite" fill="freeze" />
							<animate to="31,3 43,3 43,26 43,47 31,47" id="righttopause" xlink:href="#rightbar"
								attributeName="points" dur=".3s" begin="indefinite" fill="freeze" />
							<animate to="25,11.5 39.7,24.5 41.5,26 39.7,27.4 25,39" id="righttoplay"
								xlink:href="#rightbar" attributeName="points" dur=".3s" begin="indefinite"
								fill="freeze" />
						</svg>
					</i>
					<div class="video_text">
						<div class="text">
							<h5>EXPLORE FITNESS COMPLEX</h5>
							<span class="watch">Watch Now !</span>
						</div>
					</div>
				</button>
			</div>
		</div>
		<!-- VIDEO END'S HERE -->
		<!-- TEAM START HERE -->
		<section class="section-wrapper time-table" id="schedule">
			<div class="container">
				<div class="heading text-center">
					<h3>OUR <span>TIMETABLE</span></h3>
				</div>
				<div class="row">
					<div class="table-content nav" id="myTab" role="tablist">
						<button class="nav-link active" id="nav-Monday-tab" data-bs-toggle="tab" data-bs-target="#nav-Monday"
							type="button" role="tab" aria-controls="nav-Monday" aria-selected="true">Monday</button>
						<button class="nav-link" id="nav-Tuesday-tab" data-bs-toggle="tab" data-bs-target="#nav-Tuesday"
							type="button" role="tab" aria-controls="nav-Tuesday" aria-selected="false">Tuesday</button>
						<button class="nav-link" id="nav-Wednesday-tab" data-bs-toggle="tab" data-bs-target="#nav-Wednesday"
							type="button" role="tab" aria-controls="nav-Wednesday" aria-selected="false">Wednesday</button>
						<button class="nav-link" id="nav-Thursday-tab" data-bs-toggle="tab" data-bs-target="#nav-Thursday"
							type="button" role="tab" aria-controls="nav-Thursday" aria-selected="false">Thursday</button>
						<button class="nav-link" id="nav-Friday-tab" data-bs-toggle="tab" data-bs-target="#nav-Friday"
							type="button" role="tab" aria-controls="nav-Friday" aria-selected="false">Friday</button>
						<button class="nav-link" id="nav-Saturday-tab" data-bs-toggle="tab" data-bs-target="#nav-Saturday"
							type="button" role="tab" aria-controls="nav-Saturday" aria-selected="false">Saturday</button>
						<button class="nav-link" id="nav-Sunday-tab" data-bs-toggle="tab" data-bs-target="#nav-Sunday"
							type="button" role="tab" aria-controls="nav-Sunday" aria-selected="false">Sunday</button>
					</div>
				</div>
				<div class="tab-content" id="nav-tabContent">
					<div class="schedule-table tab-pane fade show active" id="nav-Monday" role="tabpanel"
						aria-labelledby="nav-Monday-tab">
						<div class="row gy-4 ">
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cycling</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Body Building</div>
									<div class="col">Josh Jameson</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Running</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Kundanil Yoga</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Body Bulding</div>
									<div class="col">Josh Jameson</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cycling</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cardio</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Running</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Kundanil Yoga</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cardio</div>
									<div class="col">Karolina</div>
								</div>
							</div>
						</div>
					</div>
					<div class="schedule-table tab-pane fade" id="nav-Tuesday" role="tabpanel"
						aria-labelledby="nav-Tuesday-tab">
						<div class="row gy-4 ">
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cycling</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Body Building</div>
									<div class="col">Josh Jameson</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Running</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Kundanil Yoga</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Body Bulding</div>
									<div class="col">Josh Jameson</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cycling</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cardio</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Running</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Kundanil Yoga</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cardio</div>
									<div class="col">Karolina</div>
								</div>
							</div>
						</div>
					</div>
					<div class="schedule-table tab-pane fade" id="nav-Wednesday" role="tabpanel"
						aria-labelledby="nav-Wednesday-tab">
						<div class="row gy-4 ">
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cycling</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Body Building</div>
									<div class="col">Josh Jameson</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Running</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Kundanil Yoga</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Body Bulding</div>
									<div class="col">Josh Jameson</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cycling</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cardio</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Running</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Kundanil Yoga</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cardio</div>
									<div class="col">Karolina</div>
								</div>
							</div>
						</div>
					</div>
					<div class="schedule-table tab-pane fade" id="nav-Thursday" role="tabpanel"
						aria-labelledby="nav-Thursday-tab">
						<div class="row gy-4 ">
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cycling</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Body Building</div>
									<div class="col">Josh Jameson</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Running</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Kundanil Yoga</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Body Bulding</div>
									<div class="col">Josh Jameson</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cycling</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cardio</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Running</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Kundanil Yoga</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cardio</div>
									<div class="col">Karolina</div>
								</div>
							</div>
						</div>
					</div>
					<div class="schedule-table tab-pane fade" id="nav-Friday" role="tabpanel"
						aria-labelledby="nav-Friday-tab">
						<div class="row gy-4 ">
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cycling</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Body Building</div>
									<div class="col">Josh Jameson</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Running</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Kundanil Yoga</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Body Bulding</div>
									<div class="col">Josh Jameson</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cycling</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cardio</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Running</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Kundanil Yoga</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cardio</div>
									<div class="col">Karolina</div>
								</div>
							</div>
						</div>
					</div>
					<div class="schedule-table tab-pane fade" id="nav-Saturday" role="tabpanel"
						aria-labelledby="nav-Saturday-tab">
						<div class="row gy-4 ">
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cycling</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Body Building</div>
									<div class="col">Josh Jameson</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Running</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Kundanil Yoga</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Body Bulding</div>
									<div class="col">Josh Jameson</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cycling</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cardio</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Running</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Kundanil Yoga</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cardio</div>
									<div class="col">Karolina</div>
								</div>
							</div>
						</div>
					</div>
					<div class="schedule-table tab-pane fade" id="nav-Sunday" role="tabpanel"
						aria-labelledby="nav-Sunday-tab">
						<div class="row gy-4 ">
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cycling</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Body Building</div>
									<div class="col">Josh Jameson</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Running</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Kundanil Yoga</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Body Bulding</div>
									<div class="col">Josh Jameson</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cycling</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cardio</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Running</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Kundanil Yoga</div>
									<div class="col">Karolina</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="schedule-list">
									<div class="col">9:00 AM - 10:00 AM</div>
									<div class="col">Cardio</div>
									<div class="col">Karolina</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- TEAM END'S HERE -->
		<!-- WORKOUT START HERE -->
		<div class="workout_wrapper">
			<div class="workout_block">
				<div class="swiper-wrapper">
					<div class="swiper-slide">
						<div class="images_block">
							<img loading='lazy' src="assets/images/workout/workout_1.webp" alt="workout">
							<a href="#"><img loading='lazy' src="assets/images/icons/link_btn.svg" class="link_btn" alt="link"></a>
							<div class="overlay"></div>
						</div>
					</div>
					<div class="swiper-slide">
						<div class="images_block">
							<img loading='lazy' src="assets/images/workout/workout_2.webp" alt="workout">
							<a href="#"><img loading='lazy' src="assets/images/icons/link_btn.svg" class="link_btn" alt="link"></a>
							<div class="overlay"></div>
						</div>
					</div>
					<div class="swiper-slide">
						<div class="images_block">
							<img loading='lazy' src="assets/images/workout/workout_3.webp" alt="workout">
							<a href="#"><img loading='lazy' src="assets/images/icons/link_btn.svg" class="link_btn" alt="link"></a>
							<div class="overlay"></div>
						</div>
					</div>
					<div class="swiper-slide">
						<div class="images_block">
							<img loading='lazy' src="assets/images/workout/workout_4.webp" alt="workout">
							<a href="#"><img loading='lazy' src="assets/images/icons/link_btn.svg" class="link_btn" alt="link"></a>
							<div class="overlay"></div>
						</div>
					</div>
					<div class="swiper-slide">
						<div class="images_block">
							<img loading='lazy' src="assets/images/workout/workout_5.webp" alt="workout">
							<a href="#"><img loading='lazy' src="assets/images/icons/link_btn.svg" class="link_btn" alt="link"></a>
							<div class="overlay"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- OUR BLOG START HERE -->
		<section class="section-wrapper blog">
			<div class="container">
				<div class="heading text-center">
					<h3> OUR <span>Blog</span></h3>
				</div>
				<div class="swiper mySwiper1">
					<div class="swiper-wrapper">
						<div class="swiper-slide">
							<div class="" style="box-sizing: border-box;">
								<div class="card">
									<div class="card-img">
										<a href="blog-details.html" aria-label="Blog Detail">
											<img loading='lazy' src="assets/images/blog/blog-1.webp" alt="">
										</a>
									</div>

									<div class="card-body">
										<label>05 Aug, 2018</label>
										<h5 class="card-title">Vestibulum sodales, nisi et gravida cidunt, felis est
											auctor</h5>
										<p class="card-text">Mauris tincidunt felis ipsum, sed dictum augue blandit
											ut. Lorem ipsum dolor amet, consectetur adipiscing elit.</p>
										<div class="button-sec">
											<a href="#!">More Details
												<div class="btn-arrow">
													<img loading='lazy' src="assets/images/icons/right-arrow.svg" aria-label="More DEtails" alt="icon" width="25" height="14" >
												</div>
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="swiper-slide">
							<div class="" style="box-sizing: border-box;">
								<div class="card">
									<div class="card-img">
										<a href="blog-details.html" aria-label="Blog Detail">
											<img loading='lazy' src="assets/images/blog/blog-2.webp" alt="">
										</a>
									</div>

									<div class="card-body">
										<label>05 Aug, 2018</label>
										<h5 class="card-title">Vestibulum sodales, nisi et gravida cidunt, felis
											est auctor</h5>
										<p class="card-text">Mauris tincidunt felis ipsum, sed dictum augue
											blandit ut. Lorem ipsum dolor amet, consectetur adipiscing elit.</p>
										<div class="button-sec">
											<a href="blog-details.html" aria-label="Blog Detail">More Details
												<div class="btn-arrow">
													<img loading='lazy' src="assets/images/icons/right-arrow.svg" aria-label="More DEtails" alt="icon" width="25" height="14" >
												</div>
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="swiper-slide">
							<div class="" style="box-sizing: border-box;">
								<div class="card">
									<div class="card-img">
										<a href="blog-details.html" aria-label="Blog Detail">
											<img loading='lazy' src="assets/images/blog/blog-3.webp" alt="">
										</a>
									</div>
									<div class="card-body">
										<label>05 Aug, 2018</label>
										<h5 class="card-title">Vestibulum sodales, nisi et gravida cidunt, felis
											est auctor</h5>
										<p class="card-text">Mauris tincidunt felis ipsum, sed dictum augue
											blandit ut. Lorem ipsum dolor amet, consectetur adipiscing elit.</p>
										<div class="button-sec">
											<a href="blog-details.html" aria-label="Blog Detail">More Details
												<div class="btn-arrow">
													<img loading='lazy' src="assets/images/icons/right-arrow.svg" aria-label="More DEtails" alt="icon" width="25" height="14" >
												</div>
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="swiper-slide">
							<div class="" style="box-sizing: border-box;">
								<div class="card">
									<div class="card-img">
										<a href="blog-details.html" aria-label="Blog Detail">
											<img loading='lazy' src="assets/images/blog/blog-1.webp" alt="">
										</a>
									</div>
									<div class="card-body">
										<label>05 Aug, 2018</label>
										<h5 class="card-title">Vestibulum sodales, nisi et gravida cidunt, felis
											est auctor</h5>
										<p class="card-text">Mauris tincidunt felis ipsum, sed dictum augue
											blandit ut. Lorem ipsum dolor amet, consectetur adipiscing elit.</p>
										<div class="button-sec">
											<a href="blog-details.html" aria-label="Blog Detail">More Details
												<div class="btn-arrow">
													<img loading='lazy' src="assets/images/icons/right-arrow.svg" aria-label="More DEtails" alt="icon" width="25" height="14" >
												</div>
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- OUR BLOG END'S HERE -->
		<!-- GET IN TOUCH start -->
		<section class="message section-wrapper">
			<div class="container">
				<div class="heading text-center">
					<h3>GET IN <span>TOUCH</span> </h3>
				</div>
				<div class="row justify-content-center">
					<div class=" col-sm-12 col-md-12 col-lg-6">
						<div class="default-form">
							<div class="form-header">
								<h2>SEND US A MESSAGE</h2>
							</div>
							<form class="form">
								<div class="row">
									<div class="col-12">
										<div class="form-group">
											<input type="text" name="firstname" class="user-input" placeholder="Name*"
												required="">
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-12 col-sm-12 col-md-12 col-lg-12">
										<div class="form-group">
											<input type="number" name="phone" class="user-input"
												placeholder="Phone No.*" required="">
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-12">
										<div class="form-group">
											<input type="email" name="email" class="user-input" placeholder="Email*"
												required="">
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-12 col-sm-12 col-md-12 col-lg-12">
										<div class="form-group">
											<textarea name="message" placeholder="Message*" required=""></textarea>
										</div>
									</div>
								</div>
								<button type="submit" class="my-button btn_form">Send message</button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- GET IN TOUCH End -->
	</div>
	<!-- WORKOUT ENDS HERE -->

	@endsection