function validateForm(){

    // create a shortcut to the form
    let form = document.frmApp;

    // create a shortcut to the full name text box
    let fullName = form.txtFullName.value.trim(); // remove the leading and trailing spaces


// shortcut to the message div
let message = document.getElementById("divMessage");

    // check to see if the name is empty and display error message if empty 
    if (fullName.length == 0){
    message.textContent = "Please Answer All Fields on the Form.";
    return false;

    }
    
    return true;


}

// COUNTDOWN TIMER FUNCTIONS

//setInterval repeats code at the specified interval; it also returns the current
// id of the interval so we can stop setInterval from running
let intervalId = setInterval(function(){

// this variable will grab the current time
let currentTime = new Date().getTime();

// const - the value of this variable will not change - use UPPERCASE for constant variable names
// the number of milliseconds in a second
const MS_IN_A_SECOND = 1000;
// the number of miliseconds in a minute
const MS_IN_A_MINUTE = MS_IN_A_SECOND * 60;
// the number of miliseconds in a hour
const MS_IN_AN_HOUR = MS_IN_A_MINUTE * 60;
// the number of miliseconds in a day
const MS_IN_A_DAY = MS_IN_AN_HOUR * 24;

// get the difference in miliseconds between current time and launch time
let timeDiff = countdownTimer - currentTime;

// countdown calculations 
// find out how many days are left before countdown
let days = Math.floor(timeDiff / MS_IN_A_DAY);


let hours = Math.floor((timeDiff % MS_IN_A_DAY) / MS_IN_AN_HOUR);

//find out how many minutes are left before launch
let minutes = Math.floor((timeDiff % MS_IN_AN_HOUR) / MS_IN_A_MINUTE);

//find out how many seconds are left before launch
let seconds = Math.floor((timeDiff % MS_IN_A_MINUTE) / MS_IN_A_SECOND);

// shortcut / pointer to the div
let divCountdown = document.getElementById("divCountdown");

// display the time left before launch in the div
divCountdown.textContent = days + " Days : " + hours + " Hours : " + minutes + " Minutes : " + seconds + " Seconds";

// shortcut / pointer to the div
let divCountdownMessage = document.getElementById("divCountdownMessage");


// if/else to present the user with some context as to when the launch is happening
if(timeDiff < 0){
     clearInterval(intervalId);
    // missed the launch!
    divCountdownMessage.textContent =  "";
    divCountdownMessage.textContent = "You missed the launch!";
  
}
else if (days < 7){

    // launch is getting closer
    divCountdownMessage.textContent = "Less than a week until launch! Pack your bags!";
}

else{
    // default message
    divCountdownMessage.textContent = "Launch will be happening soon!";
    
}

}, 1000); // 1000 is the time in miliseconds = 1 second
