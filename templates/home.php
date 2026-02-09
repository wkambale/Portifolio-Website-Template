<!DOCTYPE html>
<html lang="en">

<head>
	<title><?= htmlspecialchars($data['site_title']) ?></title>
	<!-- Meta Tags -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="keywords" content="<?= htmlspecialchars($data['meta_keywords']) ?>" />
	<script type="application/x-javascript">
		addEventListener("load", function () {
			setTimeout(hideURLbar, 0);
		}, false);

		function hideURLbar() {
			window.scrollTo(0, 1);
		}
	</script>
	<!-- //Meta Tags -->
	<!-- Style Sheets -->
	<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
	<link href="css/font-awesome.css" rel="stylesheet">
	<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
	<!-- //Style Sheets -->
	<!--web-fonts-->
	<link href="//fonts.googleapis.com/css?family=Josefin+Sans:100,300,400,600,700" rel="stylesheet">
	<link href="//fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet">
	<!--//web-fonts-->
</head>

<body>
	<!-- banner -->
	<div class="banner" id="home">
		<div class="container">
			<!-- header -->
			<header>

				<div class="header-bottom-agileits">
					<div class="w3-logo">
						<!-- <h1><a href="index">Tumusiime Isaac<span class="sub-logo">Tumusiime Isaac</span></a></h1> -->
					</div>
					<!-- navigation -->
					<nav class="navbar navbar-default shift">
						<!-- Brand and toggle get grouped for better mobile display -->
						<div class="navbar-header">
							<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1"
							    aria-expanded="false">
					<span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				  </button>

						</div>

						<!-- Collect the nav links, forms, and other content for toggling -->
						<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
							<ul class="nav navbar-nav">
								<li><a class="active" href="index.php">Home</a></li>
								<li><a class="scroll" href="#about">About</a></li>
								<li><a class="scroll" href="#skills">Skills</a></li>
								<li><a class="scroll" href="#portfolio">Gallery</a></li>
								<li><a class="scroll" href="#contact">Contact</a></li>
							</ul>

						</div>
						<!-- /.navbar-collapse -->

					</nav>
				</div>
				<div class="clearfix"></div>
				<!-- //navigation -->
			</header>
			<!-- //header -->
			<div class="banner-text-w3-agileits">
				<h5>Hi, I'm</h5>
				<h2><?= htmlspecialchars($data['name']) ?></h2>
				<p><?= htmlspecialchars($data['role']) ?></p>
				<div class="botton">
					<a href="#about" class="scroll">About me<span class="fa fa-caret-right"></span></a>
				</div>
			</div>
		</div>
	</div>
	<!-- //banner -->
	<!--about-->
	<div class="about-w3layouts" id="about">
		<div class="container">
			<div class="tittle-agileinfo">
				<div class="title-wthree">
					<h5 class="title-w3"><span>01</span><?= htmlspecialchars($data['about']['title']) ?></h5>
					<div class="clearfix"></div>
				</div>
				<div class="about-top">
					<h3 class="subheading-agileits-w3layouts"><?= htmlspecialchars($data['about']['subtitle']) ?></h3>
					<p class="para-agileits-w3layouts"><?= htmlspecialchars($data['about']['description']) ?></p>
				</div>
			</div>
			<div class="col-md-4 about-left-agileits">
				<?php foreach ($data['about']['services'] as $service): ?>
				<div class="services-grids social">
					<a class="fa <?= htmlspecialchars($service['icon']) ?>" aria-hidden="true"></a>
					<p class="para-agileits-w3layouts"><?= htmlspecialchars($service['description']) ?></p>
					<div class="clearfix"></div>
					<h6><?= htmlspecialchars($service['title']) ?></h6>
				</div>
				<?php endforeach; ?>
				<div class="clearfix"></div>
			</div>

			<div class="col-md-8 about-right">
				<div class="about-border-w3ls">
				</div>
				<div class="person-info-agileits-w3layouts">
					<p class="para-agileits-w3layouts"><span>Hi, I'm <?= htmlspecialchars($data['about']['details']['name']) ?> </span><?= htmlspecialchars($data['about']['description']) ?></p>
					<ul>
						<li><span>Name</span>: <?= htmlspecialchars($data['about']['details']['name']) ?></li>
						<li><span>Age</span>: <?= htmlspecialchars($data['about']['details']['age']) ?></li>
						<li><span>Experience</span>: <?= htmlspecialchars($data['about']['details']['experience']) ?></li>
						<li><span>Email</span>: <a href="mailto:<?= htmlspecialchars($data['about']['details']['email']) ?>"><?= htmlspecialchars($data['about']['details']['email']) ?></a></li>
						<li><span>Phone</span>:<?= htmlspecialchars($data['about']['details']['phone']) ?></li>
						<li><span>Website</span>: <a href="<?= htmlspecialchars($data['about']['details']['website']) ?>"><?= htmlspecialchars($data['about']['details']['website']) ?></a></li>
						<li><span>Address</span>: <?= htmlspecialchars($data['about']['details']['address']) ?></li>
						<li><a href="<?= htmlspecialchars($data['about']['details']['cv_link']) ?>" class="botton-w3ls">Download CV</a>
						</li>
					</ul>
					<div class="clearfix"></div>

					<div class="pos-w3ls">
						<h4><span class="red-w3ls">Get</span> in touch</h4>
						<div class="button-w3layouts"><a href="#contact" class="scroll">Contact Me</a></div>
					</div>
				</div>
				<div class="clearfix"> </div>
			</div>
		</div>
	</div>
	<!--//about-->
	<!--education-->
	<div class="display-w3lsagile">
		<div class="col-md-7 col-sm-7 edu-img-agileits">
		</div>
		<div class="col-md-5 col-sm-5 display-grid-w3lsagile display-grid-1-w3lsagile">

			<!-- Scrolling-Articles -->
			<div class="activity_box agileits w3layouts">
				<div class="title-wthree">
					<h5 class="title-w3"><span>02</span>Education</h5>
					<div class="clearfix"></div>
				</div>
				<div class="scrollbar agileits w3layouts" id="style-2">
					<?php foreach ($data['education'] as $edu): ?>
					<div class="activity-row agileits w3layouts">
						<div class="activity-img agileits w3layouts">
							<h6><?= htmlspecialchars($edu['years']) ?></h6>
						</div>
						<div class="activity-desc agileits w3layouts">
							<h5><?= htmlspecialchars($edu['institution']) ?></h5>
							<p class="para-agileits-w3layouts"><?= htmlspecialchars($edu['description']) ?></p>
						</div>
						<div class="clearfix"></div>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
			<!-- //Scrolling-Articles -->

		</div>
		<div class="clearfix"></div>
	</div>
	<!--//education-->
	<!--experience-->
	<div class="display-w3lsagile">
		<div class="col-md-7 col-sm-7 exp-img-agileits">
		</div>
		<div class="col-md-5 col-sm-5 display-grid-w3lsagile display-grid-1-w3lsagile">

			<!-- Scrolling-Articles -->
			<div class="activity_box agileits w3layouts">
				<div class="title-wthree work_box">
					<h5 class="title-w3"><span>03</span>Hands on Work Experience</h5>
					<div class="clearfix"></div>
				</div>
				<div class="scrollbar agileits w3layouts" id="style-1">
					<?php foreach ($data['experience'] as $exp): ?>
					<div class="activity-row agileits w3layouts">
						<div class="activity-img agileits w3layouts">
							<h6><?= htmlspecialchars($exp['years']) ?></h6>
						</div>
						<div class="activity-desc agileits w3layouts">
							<h5><?= htmlspecialchars($exp['company']) ?></h5>
							<p class="para-agileits-w3layouts"><?= htmlspecialchars($exp['description']) ?></p>
						</div>
						<div class="clearfix"></div>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
			<!-- //Scrolling-Articles -->

		</div>
		<div class="clearfix"></div>
	</div>
	<!--//experience-->
	<!-- awards and skills -->
	<div class="awards-bg-agile" id="skills">
		<div class="container">
			<div class="col-md-6 awards-agileits-w3layouts">
				<div class="title-wthree">
					<h5 class="title-w3"><span>04</span>My Gallery</h5>
					<div class="clearfix"></div>
				</div>
				<div class="w3_agileits_services_grids">
					<div class="col-md-3 w3_agileits_services_grid">
						<div class="w3_agileits_services_grid_agile">
							<div class="w3_agileits_services_grid_1 i1">
								<a class="fa fa-bookmark-o" aria-hidden="true"></a>
							</div>
							<h3>My photo design Library</h3>
							<p class="para-agileits-w3layouts">Check out my photo and video.</p>
						</div>
					</div>
					<div class="col-md-3 w3_agileits_services_grid">
						<div class="w3_agileits_services_grid_agile">
							<div class="w3_agileits_services_grid_1 i2">
								<a class="fa fa-television" aria-hidden="true"></a>
							</div>
							<h3>My Web Templates</h3>
							<p class="para-agileits-w3layouts">Check out Web Project Templates.</p>
						</div>
					</div>
					<div class="col-md-3 w3_agileits_services_grid hvr-overline-from-center">
						<div class="w3_agileits_services_grid_agile">
							<div class="w3_agileits_services_grid_1 i3">
								<a class="fa fa-magic" aria-hidden="true"></a>
							</div>
							<h3>My Awards    won</h3>
							<p class="para-agileits-w3layouts">Check my different awards and certificates won in Tech competitions.</p>
						</div>
					</div>
					<div class="col-md-3 w3_agileits_services_grid">
						<div class="w3_agileits_services_grid_agile">
							<div class="w3_agileits_services_grid_1 i4">
								<a class="fa fa-trophy" aria-hidden="true"></a>
							</div>
							<h3>Tech Competitions</h3>
							<p class="para-agileits-w3layouts">Be part & contest in the trending world Tech competitions.</p>
						</div>
					</div>
					<div class="clearfix"> </div>
				</div>
			</div>
			<div class="col-md-6 skills-w3layouts">
				<div class="title-wthree">
					<h5 class="title-w3"><span>05</span>Graphic Skills</h5>
					<div class="clearfix"></div>
				</div>
				<?php foreach ($data['skills'] as $skill): ?>
				<div class="skill-main-agileits">
					<p class="p1"><?= htmlspecialchars($skill['percentage']) ?>%</p>
					<h4><?= htmlspecialchars($skill['name']) ?></h4>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
	<!-- //awards and skills -->
	<!-- language -->
	<div class="language-skills">
		<div class="container">
			<div class="col-md-6 lang-left-w3-agile">
				<div class="title-wthree">
					<h5 class="title-w3">Language Skills</h5>
					<div class="clearfix"></div>
				</div>
				<p class="para-agileits-w3layouts">I speak a variety of languages.</p>
			</div>
			<div class="col-md-6 w3l_about_bottom_grid_right bar-grids">
				<?php foreach ($data['languages'] as $lang): ?>
				<h6><?= htmlspecialchars($lang['name']) ?><span> <?= htmlspecialchars($lang['percentage']) ?>% </span></h6>
				<div class="progress">
					<div class="progress-bar progress-bar-striped active" style="width: <?= htmlspecialchars($lang['percentage']) ?>%">
					</div>
				</div>
				<?php endforeach; ?>
			</div>
			<div class="clearfix"> </div>
		</div>
	</div>
	<!-- //language -->
	<!-- gallery -->
	<div class="gallery" id="portfolio">
		<div class="container">
			<div class="title-wthree">
				<h5 class="title-w3"><span>07</span>Gallery</h5>
				<div class="clearfix"></div>
			</div>
			<div class="w3ls_gallery_grids">
				<?php foreach ($data['gallery'] as $item): ?>
				<div class="col-md-4 w3_agile_gallery_grid">
					<div class="agile_gallery_grid">
						<a title="<?= htmlspecialchars($item['title']) ?>" href="<?= htmlspecialchars($item['image']) ?>">
							<div class="agile_gallery_grid1">
								<img src="<?= htmlspecialchars($item['image']) ?>" alt=" " class="img-responsive" />
							</div>
						</a>
					</div>
				</div>
				<?php endforeach; ?>
				<div class="clearfix"></div>
			</div>
		</div>
	</div>
	<!-- //gallery -->

	<!-- footer -->

	<!-- contact -->
	<div class="contact-agileits-w3layouts" id="contact">
		<div class="contact-right-wthree">
			<div class="container">
				<div class="title-wthree">
					<h5 class="title-w3"><span>08</span>Contact Me</h5>
					<div class="clearfix"></div>
				</div>
				<div class="address-w3layouts">
					<p class="para-agileits-w3layouts">You are free to contact me at any time</p>
					<h4><a href="mailto:<?= htmlspecialchars($data['contact']['email']) ?>"><?= htmlspecialchars($data['contact']['email']) ?></a></h4>
					<h6><?= htmlspecialchars($data['contact']['phone']) ?></h6>
					<p class="para-agileits-w3layouts"><?= htmlspecialchars($data['contact']['address']) ?></p>
				</div>
				<div class="botttom-nav-agileits">
					<div class="w3l-social">
						<ul>
							<li><a href="<?= htmlspecialchars($data['social_links']['facebook']) ?>" class="fa fa-facebook"></a></li>
							<li><a href="<?= htmlspecialchars($data['social_links']['twitter']) ?>" class="fa fa-twitter"></a></li>
							<li><a href="<?= htmlspecialchars($data['social_links']['google_plus']) ?>" class="fa fa-google-plus"></a></li>
							<li><a href="<?= htmlspecialchars($data['social_links']['instagram']) ?>" class="fa fa-instagram"></a></li>
							<li><a href="<?= htmlspecialchars($data['social_links']['linkedin']) ?>" class="fa fa-linkedin"></a></li>
						</ul>
					</div>
				</div>
				<div class="clearfix"> </div>

			</div>
		</div>
		<div class="wthree-form">
			<div class="container">
				<div class="col-md-6 contact-form agile_inner_grids">
					<h5 class="title-w3">Talk to Me</h5>
					<?php if (isset($success_message)): ?>
						<div class="alert alert-success"><?= htmlspecialchars($success_message) ?></div>
					<?php endif; ?>
					<form action="index.php" method="post">
						<div class="fields-grid">
							<div class="styled-input">
								<input type="text" name="name" placeholder="Name" required="">
							</div>
							<div class="styled-input">
								<input type="email" name="email" placeholder="Email" required="">
							</div>
							<div class="styled-input">
								<input type="text" name="subject" placeholder="Subject" required="">
							</div>
							<div class="clearfix"> </div>
						</div>
						<div class="styled-input textarea-grid">
							<textarea name="message" placeholder="Message" required=""></textarea>
						</div>
						<input type="submit" value="Send">
					</form>
				</div>
				<div class="col-md-6 map-w3-agileits">
					<iframe src="<?= htmlspecialchars($data['contact']['map_url']) ?>" width="600" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
				</div>
				<div class="clearfix"> </div>
			</div>
		</div>
	</div>
	<!-- //contact -->
	<!-- Footer -->
	<div class="copyright-wthree">
		<div class="container">
			<p>&copy; <?php echo date("Y");?> <?= htmlspecialchars($data['name']) ?>. All Rights Reserved</p>
		</div>
	</div>
	<!-- //Footer -->

	<a href="#home" class="scroll" id="toTop" style="display: block;"> <span id="toTopHover" style="opacity: 1;"> </span></a>
	<!-- //smooth scrolling -->
	<script type='text/javascript' src='js/jquery-2.2.3.min.js'></script>
	<!-- start-smoth-scrolling -->
	<!--gallery -->
	<script src="js/jquery.chocolat.js"></script>
	<link rel="stylesheet" href="css/chocolat.css" type="text/css" media="screen">
	<!--light-box-files -->
	<script type="text/javascript">
		$(function () {
			$('.w3_agile_gallery_grid a').Chocolat();
		});
	</script>
	<!-- //gallery -->
	<script type="text/javascript" src="js/move-top.js"></script>
	<script type="text/javascript" src="js/easing.js"></script>
	<script type="text/javascript">
		jQuery(document).ready(function ($) {
			$(".scroll").click(function (event) {
				event.preventDefault();
				$('html,body').animate({
					scrollTop: $(this.hash).offset().top
				}, 1000);
			});
		});
	</script>
	<!-- start-smoth-scrolling -->
	<!-- here stars scrolling icon -->
	<script type="text/javascript">
		$(document).ready(function () {
			/*
				var defaults = {
				containerID: 'toTop', // fading element id
				containerHoverID: 'toTopHover', // fading element hover id
				scrollSpeed: 1200,
				easingType: 'linear' 
				};
			*/

			$().UItoTop({
				easingType: 'easeOutQuart'
			});

		});
	</script>
	<!-- //here ends scrolling icon -->
	<!--js for bootstrap working-->
	<script src="js/bootstrap.js"></script>
	<!-- //for bootstrap working -->
</body>

</html>