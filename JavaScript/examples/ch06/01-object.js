const student = {
  name: "Amaka",
  age: 19,
  courses: ["HTML", "CSS"],
  address: { city: "Abuja", country: "Nigeria" },
};

console.log(student.name);
console.log(student["age"]);
console.log(student.address.city);
console.log(student.courses[1]);

student.age = 20;           // change a value
student.level = 200;        // add a property
delete student.courses;     // remove one
console.log(student);
