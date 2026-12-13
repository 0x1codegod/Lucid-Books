class Wallet {
  #balance = 0;                       // private: only code inside the class can touch it

  deposit(amount) {
    if (amount <= 0) throw new Error("Deposit must be positive");
    this.#balance += amount;
  }
  get balance() {
    return this.#balance;
  }
  #audit() {
    return "audited";
  }
  check() {
    return this.#audit();
  }
}

const w = new Wallet();
w.deposit(500);
console.log(w.balance, w.check());

try {
  w.balance = 99;                     // a getter with no setter cannot be assigned
} catch (error) {
  console.log(error.name);
}
try {
  w.deposit(-5);
} catch (error) {
  console.log(error.message);
}
console.log(w.balance);
