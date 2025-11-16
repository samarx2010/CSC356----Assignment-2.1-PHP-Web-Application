<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Deep Space Countdown </title>

    <!-- link to the global css file -->
 <link rel="stylesheet" href="main.css">
 
 <!-- link to the JavaScript external .js file -->
  <script src="index.js"></script>

</head>
<body>
<header>
    <?php include "menu.php"; ?> <!-- PHP menu navigator linked here -->
<h1>Deep Space Countdown</h1>  <!-- Header Name -->
</header>


<main>
<!--Title of Countdown -->
<p><strong>Countdown to Going to Deep Space:</strong></p>

<!--Countdown Timer -->
<div id="divCountdown">Countdown</div>
<!--Countdown Message (From JavaScript function) -->
<div id="divCountdownMessage"></div>
<!-- Image displayed showing liftoff -->
<img src = "Rocket Ship.gif" />
</main>

<?php 

// php variable to hold the time I have determined for our next launch
    $launchDateTime = strtotime(datetime: "November 16, 2025 12:00:00");

    // format the date we just made in a more JavaScript friendly way
    $jsDateTime = date(format: "F d, Y H:i:s", timestamp: $launchDateTime);
    
?>

<!--Must stay in file because it has PHP elements AND JavaScript -->
<script>
// this JavaScript variable is going to use the time that we set in our PHP code
// and then convert it to seconds so it is easier to do the time comparison
let countdownTimer = new Date("<?php echo "$jsDateTime"; ?>").getTime();

</script>



</body>
</html>