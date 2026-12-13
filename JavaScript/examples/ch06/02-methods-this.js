const car = {
  plate: "ABC-123XY",
  level: 1,
  upgrade() {
    this.level++;
    return `${this.plate} is now level ${this.level}`;
  },
};

console.log(car.upgrade());
console.log(car.upgrade());
console.log(car.plate.length);   // length works on any string
