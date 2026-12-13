const name = "Ada";
const age = 21;
const key = "email";

const user = {
  name,                       // same as name: name
  age,
  [key]: "ada@example.com",   // computed property name
  greet() {                   // method shorthand
    return `Hi, I am ${this.name}`;
  },
};
console.log(user);
console.log(user.greet());
