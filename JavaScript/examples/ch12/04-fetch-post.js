const API = "http://localhost:8765";

const order = { product: "Notebook A5", quantity: 3 };
const response = await fetch(`${API}/api/echo`, {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify(order),
});
const result = await response.json();
console.log(response.status);
console.log(result);

const user = await (await fetch(`${API}/data/user.json`)).json();
for (const [key, value] of Object.entries(user)) console.log(key, "=", value);
