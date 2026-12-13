const user = { name: "Amaka", age: 19, skills: ["HTML", "CSS"], active: true, spouse: null };

const text = JSON.stringify(user);
console.log(text);
console.log(typeof text);
console.log(JSON.stringify(user, null, 2));      // pretty-printed with 2 spaces

const back = JSON.parse(text);
console.log(back.name, back.skills[1]);

console.log(JSON.stringify([1, "two", true, null]));
console.log(JSON.parse('"just a string"'));
