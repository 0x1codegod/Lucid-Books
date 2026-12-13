const fruits = ["mango", "orange", "pawpaw"];
for (const fruit of fruits) {
  console.log(fruit);
}
for (const letter of "Lucid") {
  console.log(letter);
}
for (const [index, fruit] of fruits.entries()) {
  console.log(index, fruit);
}
