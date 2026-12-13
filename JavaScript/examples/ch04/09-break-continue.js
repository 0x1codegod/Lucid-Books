for (let n = 1; n <= 8; n++) {
  if (n === 5) break;
  console.log("break demo:", n);
}
for (let n = 1; n <= 8; n++) {
  if (n % 2 === 0) continue;   // skip even numbers
  console.log("continue demo:", n);
}
