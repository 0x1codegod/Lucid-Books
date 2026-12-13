if (true) {
  let inside = "I only exist in this block";
  var leaky = "var ignores blocks";
  console.log(inside);
}

console.log(leaky);

try {
  console.log(inside);
} catch (error) {
  console.log(error.name + ": " + error.message);
}
