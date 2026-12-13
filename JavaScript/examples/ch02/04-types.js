console.log(typeof 42);
console.log(typeof 8.062);
console.log(typeof "text");
console.log(typeof true);
console.log(typeof undefined);
console.log(typeof null);        // a famous old mistake: null says "object"
console.log(typeof 12345678901234567890n);
console.log(typeof { a: 1 });
console.log(typeof [1, 2, 3]);   // arrays are objects too
console.log(Array.isArray([1, 2, 3]));
console.log(typeof function () {});
