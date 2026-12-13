function repeat(times, action) {
  for (let i = 1; i <= times; i++) action(i);
}

repeat(3, (n) => console.log(`Run number ${n}`));

setTimeout(() => console.log("This runs last, after 100ms"), 100);
console.log("This runs first");
