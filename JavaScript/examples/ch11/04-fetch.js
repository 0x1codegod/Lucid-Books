const API = "http://localhost:8765";

const response = await fetch(`${API}/data/products.json`);
console.log(response.status, response.ok);
const products = await response.json();
console.log(products.length, "products");
for (const p of products) console.log(`${p.name}: ${p.price}`);

const missing = await fetch(`${API}/api/missing`);
console.log(missing.status, missing.ok);       // fetch does NOT throw on 404
if (!missing.ok) console.log("so check response.ok yourself");

try {
  await fetch("http://localhost:1/nothing");     // nothing listens here
} catch (error) {
  console.log("network failure:", error.name);
}
