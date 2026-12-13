const student = { name: "Ngozi", scores: [70, 82, 91] };
const average = student.scores.reduce((a, b) => a + b, 0) / student.scores.length;
const { name } = student;
console.log(`${name}: average ${average.toFixed(1)}`);
