const data = {
  name: "Tunde",
  born: new Date("2000-05-17T00:00:00Z"),
  greet() { return "hi"; },
  nothing: undefined,
  nan: NaN,
  big: 12345,
};
console.log(JSON.stringify(data));        // function and undefined vanish, date becomes text, NaN becomes null
const back = JSON.parse(JSON.stringify(data));
console.log(typeof back.born, back.born);

// A "reviver" turns the date text back into a real Date
const fixed = JSON.parse(JSON.stringify(data), (key, value) => (key === "born" ? new Date(value) : value));
console.log(fixed.born instanceof Date, fixed.born.getUTCFullYear());

// A "replacer" chooses what to keep
console.log(JSON.stringify({ name: "Ada", password: "secret" }, ["name"]));
