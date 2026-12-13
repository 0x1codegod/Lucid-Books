class Vehicle {
  constructor(brand) {
    this.brand = brand;
  }
  describe() {
    return `A ${this.brand}`;
  }
}

class Truck extends Vehicle {
  constructor(brand, load) {
    super(brand);                  // must come before using this
    this.load = load;
  }
  describe() {
    return `${super.describe()} that carries ${this.load} tonnes`;
  }
}

const t = new Truck("Mack", 12);
console.log(t.describe());
console.log(t instanceof Truck, t instanceof Vehicle);
