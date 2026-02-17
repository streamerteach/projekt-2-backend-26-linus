
function startCountdown(unixTime) {
  const targetTime = unixTime * 1000; // convert seconds → milliseconds
  const countdownEl = document.getElementById("countdown");

  function updateCountdown() {
    const now = Date.now();
    const diff = targetTime - now;

    if(diff<0){
        countdownEl.innerText = "Välj en tid i framtiden";
        return;
    }else if (diff == 0) {
        countdownEl.innerText = "Time's up!";
        clearInterval(timer);
        return;
    }

    const seconds = Math.floor((diff / 1000) % 60);
    const minutes = Math.floor((diff / (1000 * 60)) % 60);
    const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
    const days = Math.floor(diff / (1000 * 60 * 60 * 24));

    countdownEl.innerText =
      `${days}d ${hours}h ${minutes}m ${seconds}s`;
  }

  updateCountdown(); // run immediately
  const timer = setInterval(updateCountdown, 1000);
}
console.log("success");