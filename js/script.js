var countDownDate = new Date("sep 28, 2025 14:19:25").getTime();
const win = document.getElementById('winner');
const divWin = document.getElementById('divWin');
//  let confetti = new Confetti('confi');
 const confettiSettings = {
  target: 'confetti-canvas',
  max: 120, // number of confetti
  size: 1.2, // size of confetti
  animate: true,
  props: ['circle', 'square', 'triangle'], // shapes
  colors: [[165,104,246],[230,61,135],[0,199,228],[253,214,126]], // RGB
  clock: 25, // speed
  rotate: true
};
//  const confettiSettings = { target: 'confetti-canvas' };
    const confetti = new ConfettiGenerator(confettiSettings);

// Update the count down every 1 second
var x = setInterval(function() {

  // Get today's date and time
  var now = new Date().getTime();
    
  // Find the distance between now and the count down date
  var distance = countDownDate - now;
    
  // Time calculations for days, hours, minutes and seconds
  var days = Math.floor(distance / (1000 * 60 * 60 * 24));
  var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  var seconds = Math.floor((distance % (1000 * 60)) / 1000);
    
  // Output the result in an element with id="demo"
  document.getElementById("demo").innerHTML = days + " يوم " + hours + " ساعة  "
  + minutes + " دقيقة " + seconds + " ثانية ";
    
  // If the count down is over, write some text 
  if (distance < 0) {
    clearInterval(x);
  //  document.getElementById("demo").innerHTML = "لقد وصلت متاخراً";
     win.style.display = 'block';
  }
}, 1000);


win.addEventListener('click', function() {
    divWin.style.display = 'block';
    confetti.render();
});

// confetti.setCount(175);
// confetti.setSize(1);
// confetti.setPower(25);
// confetti.setFade(true);
// confetti.destroyTarget(true);