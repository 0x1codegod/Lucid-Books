let score = 10;
score = score + 5;          // let can change

const school = "Lucid Academy";
console.log(score, school);

try {
  school = "Another School"; // const cannot be reassigned
} catch (error) {
  console.log(error.name + ": " + error.message);
}
