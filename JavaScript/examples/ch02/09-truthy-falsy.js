const values = [
  ["0", 0], ['""', ""], ['"0"', "0"], ["null", null], ["undefined", undefined],
  ["NaN", NaN], ["[]", []], ["{}", {}], ['"false"', "false"], ["-1", -1],
];
for (const [label, value] of values) {
  console.log(label, "->", Boolean(value));
}
