const products = [
  { name: "Notebook", price: 800, inStock: true },
  { name: "Pen", price: 150, inStock: true },
  { name: "Lamp", price: 6500, inStock: false },
  { name: "Mouse", price: 7800, inStock: true },
];

const report = products
  .filter((p) => p.inStock)
  .map((p) => `${p.name}: ${p.price}`);
console.log(report);

const stockValue = products
  .filter((p) => p.inStock)
  .reduce((sum, p) => sum + p.price, 0);
console.log(stockValue);
