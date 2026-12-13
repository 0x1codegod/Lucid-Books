const bad = [
  "{name: 'Ada'}",          // keys need double quotes
  '{"name": "Ada",}',       // trailing comma
  "{'name': 'Ada'}",        // single quotes
  "",                       // empty
  "undefined",
];
for (const text of bad) {
  try {
    JSON.parse(text);
    console.log("parsed:", text);
  } catch (error) {
    console.log(error.name, "for", JSON.stringify(text));
  }
}

function safeParse(text, fallback = null) {
  try {
    return JSON.parse(text);
  } catch {
    return fallback;
  }
}
console.log(safeParse("not json", { empty: true }));
