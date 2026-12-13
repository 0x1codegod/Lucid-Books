const API = "http://localhost:8765";

async function loadAll() {
  const products = await (await fetch(`${API}/data/products.json`)).json();
  const user = await (await fetch(`${API}/data/user.json`)).json();
  return `${user.name} can see ${products.length} products`;
}

loadAll()
  .then(console.log)
  .catch((error) => console.log("failed:", error.message));
