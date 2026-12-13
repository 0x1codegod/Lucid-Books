const stock = new Map();
stock.set("notebook", 120);
stock.set("pen", 400);
stock.set("lamp", 25);
console.log(stock.get("pen"), stock.has("bag"), stock.size);
stock.delete("lamp");
for (const [item, qty] of stock) console.log(item, qty);

const unique = new Set(["Innoson", "Toyota", "Innoson", "BMW"]);
console.log(unique.size, [...unique]);
unique.add("BMW");
console.log(unique.has("Toyota"), unique.size);
console.log([...new Set([3, 1, 3, 2, 1])]);
