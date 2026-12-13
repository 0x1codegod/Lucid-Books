class Account {
  #balance = 0;
  deposit(n) { this.#balance += n; return this; }
  withdraw(n) {
    if (n > this.#balance) throw new Error("Insufficient funds");
    this.#balance -= n;
    return this;
  }
  get balance() { return this.#balance; }
}
const a = new Account().deposit(1000).withdraw(300);
console.log(a.balance);
try { a.withdraw(5000); } catch (e) { console.log(e.message); }
