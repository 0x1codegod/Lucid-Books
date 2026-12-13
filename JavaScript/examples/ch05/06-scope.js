const school = "Lucid Academy";     // visible everywhere below

function showStudent() {
  const student = "Amaka";            // visible only inside this function
  console.log(student, "attends", school);
}
showStudent();

try {
  console.log(student);
} catch (error) {
  console.log(error.name + ": " + error.message);
}
