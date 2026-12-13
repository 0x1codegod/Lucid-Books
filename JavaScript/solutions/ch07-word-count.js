const text = "the cat and the hat and the bat";
const counts = new Map();
for (const word of text.split(" ")) {
  counts.set(word, (counts.get(word) ?? 0) + 1);
}
console.log([...counts]);
console.log(counts.get("the"));
