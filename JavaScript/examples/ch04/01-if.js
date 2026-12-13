const age = 20;

if (age >= 18) {
  console.log("Adult");
}

if (age < 18) {
  console.log("Minor");   // never runs
}

if (age >= 18) console.log("One-line if, no braces");
