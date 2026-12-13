class Counter {
  static #instances = 0;
  #count = 0;
  static {                        // runs once, when the class is defined
    Counter.created = "ready";
  }
  constructor() { Counter.#instances++; }
  increment() { return ++this.#count; }
  static get instances() { return Counter.#instances; }
  static isCounter(obj) { return #count in obj; }
}
const a = new Counter(), b = new Counter();
a.increment(); a.increment();
console.log(a.increment(), b.increment());
console.log(Counter.instances, Counter.created);
console.log(Counter.isCounter(a), Counter.isCounter({}));
