<!DOCTYPE html> <!-- Standard HTML header -->
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Deep Space Tourism Pilot Application</title>

<!-- link to the global css file -->
 <link rel="stylesheet" href="main.css">
 
 <!-- link to the JavaScript external .js file -->
  <script src="index.js"></script>

</head>
<body>

<header>
    <?php include "menu.php"; ?> <!-- PHP menu file link -->
<h1>Deep Space Tourism Pilot Application</h1>
  
  
</header>

<main>
  <img src = "Astronaut.png" />
<h2>Please fill out our pilot application to join the pool of potential pilots for our next trip to Deep Space. </h2>
<div class="img-wrap__line"></div>  <!-- white line accent goes here -->

<div id="divMessage" class="error"></div> <!-- Error message line goes here -->

<!-- Link to function in Javascript file for the form -->
<form method="post" id="frmApp" name="frmApp" action="app.php"
onsubmit="return validateForm();">
<div>
  <!-- Label for Full Name Entry -->
<label for="txtFullName">Full Name:</label>
<input type="text" id="txtFullName" name="txtFullName"
placeholder="Your Full Name">
</div>
<!-- Label for First Question -->
<div>
<label for="txtQuestion1">Where are you coming from?</label>
<input type="text" id="txtQuestion1" name="txtQuestion1"
placeholder="Your Answer">
</div>
<!--Label for Second Question -->
<div>
<label for="txtQuestion2">What made you choose this mission?</label>
<input type="text" id="txtQuestion2" name="txtQuestion2"
placeholder="Your Answer">
</div>
<!--Label for Third Question -->
<div>
<label for="txtQuestion3">How do you feel about going to deep space?</label>
<input type="text" id="txtQuestion3" name="txtQuestion3"
placeholder="Your Answer">
</div>
<!--Label for Fourth Question -->
<div>
<label for="txtQuestion4">Please explain your experience.</label>
<input type="text" id="txtQuestion4" name="txtQuestion4"
placeholder="Your Answer">
</div>
<!-- Label for Fifth Question -->
<div>
<label for="txtQuestion5">Deep Space is uncharted territory for most Earth-bound people. What makes you a better fit than someone else?</label>
<input type="text" id="txtQuestion5" name="txtQuestion5"
placeholder="Your Answer">
</div>

<!-- Submit button for website -->
<input type="submit" value="Submit Application">

</form>
</main>




</body>

</html> <!-- End of HTML File -->