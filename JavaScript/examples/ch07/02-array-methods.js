const nums = [5, 12, 8, 130, 44];
console.log(nums.includes(8), nums.indexOf(130), nums.indexOf(99));
console.log(nums.slice(1, 3));        // copy of part, original unchanged
console.log(nums.join(" - "));
console.log([...nums].sort());        // text order, surprising!
console.log([...nums].sort((a, b) => a - b));
console.log([...nums].reverse());
const items = ["a", "b", "c", "d"];
items.splice(1, 2, "X");              // at 1, remove 2, insert "X"
console.log(items);
console.log([1, [2, [3]]].flat(Infinity));
