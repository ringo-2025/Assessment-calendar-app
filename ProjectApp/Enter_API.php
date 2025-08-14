<?php
session_start();
if(!isset($_SESSION["username"])){
	header("Location:roleAsking.html");
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Ask API</title>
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

			</div>

			<!--Teacher Navigation bar-->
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


			
		</nav>
        <section class="section-1" style="background: none;">

            <form action="API.php">
                <h2 style="text-align: centered">please enter the secure token to get the student list</h2>
				<br>
				<div style="text-align: center">
					<input type="text" name="token" style="height: 32px; width: 50%;" required>
					<button type="submit" style="width: 10%; margin: 35px 0 10px; height: 32px; border-radius: 20px; cursor: pointer;">Submit</button>
				</div>

			    

		    </form>

        </section>
	</div>

</body>
</html>