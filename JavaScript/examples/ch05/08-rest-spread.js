function total(...numbers) {          // rest: gather the arguments into an array
  let sum = 0;
  for (const n of numbers) sum += n;
  return sum;
}
console.log(total(1, 2, 3));
console.log(total(10, 20, 30, 40));

const scores = [70, 80, 90];
console.log(Math.max(...scores));     // spread: unpack an array into arguments
