const double = function (n) {
  return n * 2;
};
const arrow = (n) => n * 2;           // same thing, shorter
const hello = (name) => `Hello, ${name}`;
const add = (a, b) => a + b;
const noArgs = () => "no parameters";
const multi = (a, b) => {
  const sum = a + b;
  return sum * 2;
};

console.log(double(4), arrow(4), hello("Ada"), add(2, 3), noArgs(), multi(2, 3));
