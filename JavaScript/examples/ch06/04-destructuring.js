const person = { name: "Seyi", city: "Lagos", role: "dev" };
const { name, city } = person;
console.log(name, city);

const { role: job, country = "Nigeria" } = person;   // rename, and a default
console.log(job, country);

const colours = ["red", "green", "blue"];
const [first, , third] = colours;
console.log(first, third);

let a = 1, b = 2;
[a, b] = [b, a];                                      // swap
console.log(a, b);
