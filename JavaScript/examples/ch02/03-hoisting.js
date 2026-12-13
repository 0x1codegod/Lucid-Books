console.log(early);   // undefined, not an error
var early = 5;

try {
  console.log(late);
} catch (error) {
  console.log(error.name + ": " + error.message);
}
let late = 5;
