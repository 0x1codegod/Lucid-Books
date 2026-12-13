function price(amount, vatRate = 0.075) {
  return amount + amount * vatRate;
}
console.log(price(1000));
console.log(price(1000, 0));
