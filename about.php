<?php
session_start();
$isAdminAbout = ($_SESSION["logged_in"] ?? false) === true &&
	($_SESSION["type"] ?? null) === "admin" && isset($_SESSION["email"]);
?>
<!DOCTYPE html>
<html lang = "en">
	<head >
		<link
			rel = "icon"
			href = "img/logo/logo.ico"
			sizes = "any"
		>
		<link
			rel = "icon"
			type = "image/png"
			href = "img/logo/logo.png"
		>

		<meta charset = "utf-8">
		<meta
			name = "viewport"
			content = "width=device-width, initial-scale=1"
		>
		<title >About Us | Boardgame Hub</title >

		<link
			href = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
			rel = "stylesheet"
			integrity = "sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
			crossorigin = "anonymous"
		>

		<link
			rel = "stylesheet"
			href = "https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
		>

		<?php if ( $isAdminAbout ): ?>
			<link
				rel = "stylesheet"
				href = "style/admin_theme.css?v=<?php echo filemtime(__DIR__."/style/admin_theme.css"); ?>"
			>
		<?php else: ?>
			<link
				rel = "stylesheet"
				href = "style/navbar.css"
			>
		<?php endif; ?>

		<link
			rel = "stylesheet"
			href = "style/about.css?v=<?php echo filemtime(__DIR__."/style/about.css"); ?>"
		>
	</head >

	<body<?php echo $isAdminAbout ? ' class="admin-about"' : ''; ?>>
	<?php include $isAdminAbout ? "admin_nav.php" : "navbar.php"; ?>

	<main class = "about-page">

		<!-- Hero Section -->
		<section class = "about-hero">
			<div class = "container about-hero-content">
				<span class = "about-eyebrow">ABOUT BOARDGAME HUB</span >
				<h1 >More than just a place to play.</h1 >
				<p >
					Discover board games, find activities, share your favourites,
					and connect with fellow players through Boardgame Hub.
				</p >
			</div >
		</section >

		<div class = "container about-content">

			<!-- Project Overview -->
			<section
				class = "row g-4"
				aria-label = "Project overview"
			>
				<div class = "col-lg-7">
					<article class = "about-card h-100">
						<div class = "about-card-icon">
							<i class = "bi bi-people-fill"></i >
						</div >

						<span class = "about-card-label">
							PROJECT OVERVIEW
						</span >

						<h2 >
							Making board gaming easier and more accessible.
						</h2 >

						<p >
							Boardgame Hub was created to help board game players
							discover games, organise activities and connect with
							other members of the board game community.
							Players can explore a catalogue, register for
							activities, manage their accounts and share board
							game information.
						</p >

						<p class = "mb-0">
							For Assignment 2, the project has been expanded
							from the original Assignment 1 implementation.
							The system now uses a database-driven approach
							and includes additional interactive features
							and administrative functionality to improve
							the overall experience.
						</p >
					</article >
				</div >

				<div class = "col-lg-5">
					<article class = "about-card h-100">
						<div class = "about-card-icon">
							<i class = "bi bi-code-slash"></i >
						</div >

						<span class = "about-card-label">
							TECHNOLOGY USED
						</span >

						<h2 >
							Technologies behind the project.
						</h2 >

						<ul class = "about-tech-list">
							<li >
								<i class = "bi bi-check-circle-fill"></i >
								PHP <?php echo htmlspecialchars(phpversion(), ENT_QUOTES, "UTF-8"); ?>
							</li >

							<li >
								<i class = "bi bi-check-circle-fill"></i >
								MySQL Database
							</li >

							<li >
								<i class = "bi bi-check-circle-fill"></i >
								PDO
							</li >

							<li >
								<i class = "bi bi-check-circle-fill"></i >
								HTML5, CSS and JavaScript
							</li >

							<li >
								<i class = "bi bi-check-circle-fill"></i >
								Bootstrap 5.3.8
							</li >

							<li >
								<i class = "bi bi-check-circle-fill"></i >
								Bootstrap Icons 1.11.3
							</li >
						</ul >
					</article >
				</div >
			</section >

			<!-- Assignment 2 Reflection -->
			<section
				class = "about-section"
				aria-labelledby = "reflection-heading"
			>
				<div class = "about-section-heading">
					<span class = "about-eyebrow">
						ASSIGNMENT 2 REFLECTION
					</span >

					<h2 id = "reflection-heading">
						Development reflection
					</h2 >

					<p >
						Reflecting on the challenges, improvements
						and additional features developed during
						Assignment 2.
					</p >
				</div >

				<div class = "row g-4">

					<!-- Incomplete Tasks -->
					<div class = "col-lg-6">
						<article class = "about-card h-100">
							<h3 >
								<i class = "bi bi-list-check"></i >
								Tasks Not Attempted or Not Completed
							</h3 >

							<ul class = "about-progress-list">
								<li >
									Some advanced improvements, such as
									more sophisticated recommendation
									algorithms, have not been implemented.
								</li >

								<li >
									Further testing and refinement are
									still needed to ensure consistent
									behaviour across different scenarios
									and user interactions.
								</li >

								<li >
									Some usability and accessibility
									improvements could be extended
									beyond the current implementation.
								</li >
							</ul >
						</article >
					</div >

					<!-- Challenges -->
					<div class = "col-lg-6">
						<article class = "about-card h-100">
							<h3 >
								<i class = "bi bi-tools"></i >
								Most Challenging Parts
							</h3 >

							<ul class = "about-progress-list">
								<li >
									Migrating the original file-based
									data storage approach to a MySQL
									database while maintaining the
									existing functionality.
								</li >

								<li >
									Implementing session-based access
									control for normal users and
									administrators.
								</li >

								<li >
									Handling data validation, file
									uploads and database operations
									reliably.
								</li >

								<li >
									Managing administrative workflows,
									including reviewing and handling
									user-submitted content.
								</li >
							</ul >
						</article >
					</div >

					<!-- Improvements -->
					<div class = "col-lg-6">
						<article class = "about-card h-100">
							<h3 >
								<i class = "bi bi-arrow-repeat"></i >
								What Could Be Improved Next Time
							</h3 >

							<ul class = "about-progress-list">
								<li >
									Plan the database structure and
									application architecture more
									carefully before implementation.
								</li >

								<li >
									Test each feature earlier and
									more frequently, including
									invalid inputs and edge cases.
								</li >

								<li >
									Improve code reuse by organising
									common operations into more
									reusable functions.
								</li >

								<li >
									Continue improving accessibility,
									responsive design and feedback
									for users.
								</li >

								<li >
									Make error handling and debugging
									more consistent across the system.
								</li >
							</ul >
						</article >
					</div >

					<!-- Extension Features -->
					<div class = "col-lg-6">
						<article class = "about-card h-100">
							<h3 >
								<i class = "bi bi-stars"></i >
								Extension Features and Extra Challenges
							</h3 >

							<ul class = "about-progress-list">
								<li >
									A board game recommendation
									feature based on playing time
									and category preferences.
								</li >

								<li >
									A board game search and
									identification feature with
									game information and PDF
									description downloads.
								</li >

								<li >
									A board game contribution
									feature allowing users to
									submit game information.
								</li >

								<li >
									Administrative management
									interfaces for accounts,
									activities and community content.
								</li >

								<li >
									Review and approval workflows
									for submitted content and
									administrative actions.
								</li >

								<li >
									Database integration using
									MySQL and PDO, alongside
									session-based access control.
								</li >
							</ul >
						</article >
					</div >

				</div >
			</section >

			<!-- Video Presentation -->
			<section
				class = "about-video-section"
				aria-labelledby = "video-heading"
			>
				<div class = "about-section-heading text-center">
					<span class = "about-eyebrow">
						VIDEO PRESENTATION
					</span >

					<h2 id = "video-heading">
						See Boardgame Hub in action
					</h2 >

					<p >
						Watch the project demonstration videos.
					</p >
				</div >

				<!-- Video 1 -->
				<div class = "about-video-card">
					<div class = "ratio ratio-16x9">
						<iframe
							src = "https://www.youtube.com/embed/eAg9tXyo378"
							title = "Boardgame Hub video presentation 1"
							allow = "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
							referrerpolicy = "strict-origin-when-cross-origin"
							allowfullscreen
						></iframe >
					</div >

					<a
						href = "https://www.youtube.com/watch?v=eAg9tXyo378"
						class = "btn about-video-link"
						target = "_blank"
						rel = "noopener noreferrer"
					>
						<i class = "bi bi-youtube"></i >
						Watch on YouTube
					</a >
				</div >

				<!-- Video 2 -->
				<div class = "about-video-card">
					<div class = "ratio ratio-16x9">
						<iframe
							src = "https://www.youtube.com/embed/H5BRm-NFj3c"
							title = "Boardgame Hub video presentation 2"
							allow = "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
							referrerpolicy = "strict-origin-when-cross-origin"
							allowfullscreen
						></iframe >
					</div >

					<a
						href = "https://www.youtube.com/watch?v=H5BRm-NFj3c"
						class = "btn about-video-link"
						target = "_blank"
						rel = "noopener noreferrer"
					>
						<i class = "bi bi-youtube"></i >
						Watch on YouTube
					</a >
				</div >
			</section >

			<!-- Home Button -->
			<div class = "about-home-link text-center">
				<a
					href = "index.php"
					class = "btn about-home-button"
				>
					<i class = "bi bi-house-door-fill"></i >
					Back to Home
				</a >
			</div >

		</div >
	</main >

	<script
		src = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
		integrity = "sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
		crossorigin = "anonymous"
	></script >

	</body >
</html >
