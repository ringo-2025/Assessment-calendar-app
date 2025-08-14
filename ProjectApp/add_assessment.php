<?php
session_start();
if(!isset($_SESSION["username"])){
	header("Location:roleAsking.html");
}
$userRole = $_SESSION["role"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Assessment Calendar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.4.0/fullcalendar.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-alpha.6/css/bootstrap.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.4.0/fullcalendar.min.js"></script>
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
    <script>

        $(document).ready(function(){
            let userRole = "<?php echo $userRole; ?>";

            let calendar = $("#calendar").fullCalendar({

                editable: userRole === "teacher",
                header:{
                    left:"prev,next today",
                    center:"title",
                    right:"month,agendaWeek,agendaDay"
                },
                events:"assessment_load.php",
                selectable:userRole === "teacher",
                selectHelper:userRole === "teacher",
                select:function(start, end, allDay){

                    if(userRole === "teacher"){

                        let title = prompt("Enter Event Title");
                        if(title){

                            let program = prompt("Which programme of students can see this schedule? (e.g. BA, BBA, BSc-Ac, BEng)");
                            if(program === "BA" || program === "BBA" || program === "BSc-Ac" || program === "BEng"){
                                let startFormatted  = moment(start).format("YYYY-MM-DD HH:mm:ss");
                                let endFormatted  = moment(end).format("YYYY-MM-DD HH:mm:ss");
                        
                                $.ajax({
                                    url:"assessment_insert.php",
                                    type:"POST",
                                    data:{title:title, start:startFormatted , end:endFormatted , allowed_program:program },
                            
                                    success:function(response){
                                        console.log("Server response:", response);
                                        calendar.fullCalendar("refetchEvents");

                                        alert("Added Successfully");
                                    }
                                })
                            }else{
                                alert("Invalid programme, please try again.")
                            }
                            
                        }else{
                            alert("invalid event, cannot be added, please try again.")
                        }
                    }else{
                        alert("you do not have permission to add events.");
                    }
                    

                },
                editable:userRole === "teacher",
                eventResize:function(event){

                    if(userRole === "teacher"){
                        let start = moment(event.start).format("YYYY-MM-DD HH:mm:ss");
                        let end = moment(event.end).format("YYYY-MM-DD HH:mm:ss");

                        let title = event.title;
                        let id = event.id;

                        $.ajax({
                                url:"assessment_update.php",
                                type:"POST",
                                data:{title:title, start:start , end:end, id:id },
                            
                                success:function(response){
                                    console.log("Server response:", response);
                                    calendar.fullCalendar("refetchEvents");

                                    alert("Event Update");
                                }
                            })
                    }else{
                        alert("You do not have permission to update events.");
                    }
                    
                },

                eventDrop:function(event){

                    if(userRole === "teacher"){

                        let start = moment(event.start).format("YYYY-MM-DD HH:mm:ss");
                        let end = moment(event.end).format("YYYY-MM-DD HH:mm:ss");

                        let title = event.title;
                        let id = event.id;

                        $.ajax({
                                url:"assessment_update.php",
                                type:"POST",
                                data:{title:title, start:start , end:end, id:id },
                            
                                success:function(response){
                                    console.log("Server response:", response);
                                    calendar.fullCalendar("refetchEvents");

                                    alert("Event Update");
                                }
                            })
                    }else{
                        alert("You do not have permission to update events.");
                    }

                },

                eventClick:function(event){

                    if(userRole === "teacher"){

                        if(confirm("Are you sure you want to remove this schedule?")){

                            let id = event.id;

                            $.ajax({
                                url:"assessment_delete.php",
                                type:"POST",
                                data:{id:id},
    
                                success:function(response){
                                    console.log("Server response:", response);
                                    calendar.fullCalendar("refetchEvents");

                                    alert("Event Removed");
                                }
                            })

                        }

                    }else{
                        alert("You do not have permission to delete events.");
                    }

                }

            });
        });

    </script>
</head>

<body>
    
<input type="checkbox" id="checkbox">
	<header class="header" >
		<h2 class="u-name">SIDE <b>BAR</b>
			<label for="checkbox">
				<i id="navbtn" class="fa fa-bars" aria-hidden="true"></i>
			</label>
		</h2>
		<i class="fa fa-bell" aria-hidden="true"></i>
	</header>
	<div class="body">
		<nav class="side-bar" style="position:fixed">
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
            <?php } ?>
            
			
		</nav>

	</div>

    <h2 align="center"><a href="#">Modules/Events Assessment Calendar</a></h2>
    <br>
    <div class="container">
        <div id="calendar">
            
        </div>
    </div>

    

</body>



</html>