const name = "Amaka";
const price = 800;
const qty = 3;

console.log("Hello, " + name + "! You owe " + price * qty + " naira.");   // the old way
console.log(`Hello, ${name}! You owe ${price * qty} naira.`);            // the modern way

const poem = `Backticks can
span several lines.`;
console.log(poem);
