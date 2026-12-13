function wait(ms, value, fail = false) {
  return new Promise((resolve, reject) => {
    setTimeout(() => (fail ? reject(new Error(value)) : resolve(value)), ms);
  });
}

wait(50, "first result")
  .then((value) => {
    console.log(value);
    return wait(50, "second result");
  })
  .then((value) => console.log(value))
  .then(() => wait(10, "something broke", true))
  .catch((error) => console.log("caught:", error.message))
  .finally(() => console.log("done"));
