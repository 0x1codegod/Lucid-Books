const prices = [800, 150, 6500, 4200];

const withVat = prices.map((p) => p * 1.075);
console.log(withVat);

const cheap = prices.filter((p) => p < 1000);
console.log(cheap);

const total = prices.reduce((sum, p) => sum + p, 0);
console.log(total);

console.log(prices.find((p) => p > 1000));
console.log(prices.findIndex((p) => p > 1000));
console.log(prices.some((p) => p > 6000), prices.every((p) => p > 6000));

const names = ["ada", "tunde", "ngozi"];
console.log(names.map((n) => n[0].toUpperCase() + n.slice(1)));
