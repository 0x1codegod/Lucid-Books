function area(width, height) {
  return width * height;
}

const small = area(3, 4);
console.log(small);
console.log(area(10, 5) + small);

function noReturn() {}
console.log(noReturn());
