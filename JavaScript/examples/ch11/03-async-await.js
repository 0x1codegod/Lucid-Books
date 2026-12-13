const wait = (ms, value) => new Promise((resolve) => setTimeout(() => resolve(value), ms));
const fail = (ms, message) => new Promise((_, reject) => setTimeout(() => reject(new Error(message)), ms));

async function main() {
  const a = await wait(50, "A");
  console.log("got", a);

  try {
    await fail(10, "network down");
  } catch (error) {
    console.log("caught:", error.message);
  }

  const results = await Promise.all([wait(60, "x"), wait(20, "y"), wait(40, "z")]);
  console.log("all:", results);

  const settled = await Promise.allSettled([wait(10, "ok"), fail(10, "no")]);
  console.log(settled.map((r) => r.status));

  console.log("race:", await Promise.race([wait(80, "slow"), wait(10, "fast")]));
  console.log("any:", await Promise.any([fail(10, "no"), wait(30, "yes")]));
}

main();
