function parseSettings(text) {
  try {
    const settings = JSON.parse(text);
    return { theme: "light", ...settings };
  } catch {
    return { theme: "light" };
  }
}
console.log(parseSettings('{"theme":"dark","size":16}'));
console.log(parseSettings("oops"));
