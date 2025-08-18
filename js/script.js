

var countDownDate = new Date("Aug 18, 2025 12:30:00").getTime();

var x = setInterval(function() {
    var counter = (document.querySelector("#countdown"));
    var winner = document.querySelector("#winner");

  var now = new Date().getTime();
  var distance = countDownDate - now;
  var days = Math.floor(distance / (1000 * 60 * 60 * 24));
  var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  var seconds = Math.floor((distance % (1000 * 60)) / 1000);
  counter.innerHTML = days + "يوم " + hours + "ساعه "
  + minutes + "دقيقه " + seconds + "ثانيه ";

  if (distance < 0) {
    clearInterval(x);
    counter.innerHTML = "انتهى الحدث";
     winner.style.display = "block";
  }
}, 1000);









