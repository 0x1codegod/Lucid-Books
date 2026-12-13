const greet = "Hello, world";
console.log(greet.indexOf("world"), greet.indexOf("xyz"));
console.log(greet.includes("ello"), greet.includes("ello", 2));
console.log(greet.startsWith("Hello"), greet.endsWith("!"));
console.log("5".padStart(3, "0"), "7".padEnd(3, "*"));
console.log([..."héllo"].length);
