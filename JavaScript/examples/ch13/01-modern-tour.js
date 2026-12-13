// Optional chaining and nullish coalescing
const config = { server: { port: 0 } };
console.log(config.server?.port ?? 3000, config.db?.host ?? "localhost");

// Array helpers
const nums = [3, 1, 2];
console.log(nums.at(-1), nums.toSorted(), nums);               // toSorted leaves the original alone
console.log(nums.toReversed(), nums.with(0, 99));

// Objects
const entries = [["a", 1], ["b", 2]];
console.log(Object.fromEntries(entries));
const people = [{ n: "Ada", city: "Abuja" }, { n: "Tunde", city: "Lagos" }, { n: "Ngozi", city: "Abuja" }];
console.log(Object.groupBy(people, (p) => p.city));

// Strings
console.log("a.b.c".replaceAll(".", "/"));

// Numbers
console.log(1_000_000 + 0.5);

// Promises
const { promise, resolve } = Promise.withResolvers();
setTimeout(() => resolve("resolved from outside"), 10);
console.log(await promise);

// Errors with causes
try {
  try { JSON.parse("{"); } catch (cause) { throw new Error("Could not read settings", { cause }); }
} catch (error) {
  console.log(error.message, "<-", error.cause.name);
}
