class Car {
  constructor(name, level = 1) {
    this.name = name;
    this.level = level;
  }
  upgrade() {
    this.level++;
    return `${this.name} is level ${this.level}`;
  }
}

const car1 = new Car("Innoson");
const car2 = new Car("Toyota", 3);
console.log(car1.upgrade());
console.log(car2.upgrade());
console.log(car1 instanceof Car);
