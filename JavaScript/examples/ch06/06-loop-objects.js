const prices = { notebook: 800, pen: 150, lamp: 6500 };
console.log(Object.keys(prices));
console.log(Object.values(prices));
console.log(Object.entries(prices));
for (const [item, price] of Object.entries(prices)) {
  console.log(`${item}: ${price}`);
}
for (const key in prices) {
  console.log("for...in key:", key);
}
