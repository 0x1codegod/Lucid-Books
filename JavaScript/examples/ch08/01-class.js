class Vehicle {
  constructor(brand, year) {
    this.brand = brand;
    this.year = year;
  }
  age(currentYear) {
    return currentYear - this.year;
  }
  static compare(a, b) {          // belongs to the class, not to an object
    return a.year - b.year;
  }
}

const v1 = new Vehicle("Toyota", 2015);
const v2 = new Vehicle("Innoson", 2020);
console.log(v1.age(2026));
console.log(Vehicle.compare(v1, v2));
console.log(typeof v1.compare);
