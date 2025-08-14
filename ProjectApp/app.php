<?php
session_start();
if(!isset($_SESSION["username"])){
	header("Location:roleAsking.html");
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Dashboard</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
</head>
<body>
	<input type="checkbox" id="checkbox">
	<header class="header">
		<h2 class="u-name">SIDE <b>BAR</b>
			<label for="checkbox">
				<i id="navbtn" class="fa fa-bars" aria-hidden="true"></i>
			</label>
		</h2>
		<i class="fa fa-bell" aria-hidden="true"></i>
	</header>
	<div class="body">
		<nav class="side-bar">
			<div class="user-p">
				<img src="img/user.jpg">
				<h4>@<?php echo $_SESSION["username"]; ?></h4>
				<h5 style="color: white">Role:<?php echo $_SESSION["role"]; ?></h5>
				<?php if($_SESSION['role'] === 'student') { ?>
					<h5 style="color: white">Programme:<?php echo $_SESSION["programme"]; ?></h5>
				<?php }?>
			</div>

			<!--Teacher Navigation bar-->
			<?php if ($_SESSION['role'] === 'teacher') { ?>
				<ul>
					<li>
						<a href="app.php">
							<i class="fa fa-desktop" aria-hidden="true"></i>
							<span>Dashboard</span>
						</a>
					</li>
					<li>
						<a href="add_assessment.php">
							<i class="fa fa-tasks" aria-hidden="true"></i>
							<span>Add Assessment</span>
						</a>
					</li>

					<li>
						<a href="Enter_API.php">
							<i class="fa fa-users" aria-hidden="true"></i>
							<span>View Students</span>
						</a>
					</li>
					<li>
						<a href="Logout.php">
							<i class="fa fa-power-off" aria-hidden="true"></i>
							<span>Logout</span>
						</a>
					</li>
				</ul>

            <?php } elseif ($_SESSION['role'] === 'student') { ?>
				<ul>
					<li>
						<a href="app.php">
							<i class="fa fa-desktop" aria-hidden="true"></i>
							<span>Dashboard</span>
						</a>
					</li>
					<li>
						<a href="add_assessment.php">
							<i class="fa fa-tasks" aria-hidden="true"></i>
							<span>View Assessment</span>
						</a>
					</li>
					<li>
						<a href="Logout.php">
							<i class="fa fa-power-off" aria-hidden="true"></i>
							<span>Logout</span>
						</a>
					</li>
				</ul>
            <?php } elseif($_SESSION['role'] === 'visitor') { ?>
				<ul>
					<li>
						<a href="app.php">
							<i class="fa fa-desktop" aria-hidden="true"></i>
							<span>Dashboard</span>
						</a>
					</li>

					<li>
						<a href="Logout.php">
							<i class="fa fa-power-off" aria-hidden="true"></i>
							<span>Logout</span>
						</a>
					</li>
				</ul>
			<?php }?>
			
		</nav>
		<section class="section-1">
			<h1 style="color: black">WELCOME <?php echo $_SESSION["username"]?> !</h1>

		</section>
	</div>

</body>
</html>