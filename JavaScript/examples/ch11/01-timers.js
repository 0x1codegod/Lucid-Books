setTimeout(() => console.log("after 100ms"), 100);
console.log("this prints first");

let ticks = 0;
const timer = setInterval(() => {
  ticks++;
  console.log("tick", ticks);
  if (ticks === 3) clearInterval(timer);
}, 20);
