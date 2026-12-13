const colours = ["red", "green", "blue"];
console.log(colours[0], colours[2], colours.length);
console.log(colours[5]);
colours[1] = "yellow";
console.log(colours);
console.log(colours.at(-1));   // last item

colours.push("pink");          // add at the end
colours.unshift("white");      // add at the start
console.log(colours);
console.log(colours.pop());    // remove from the end
console.log(colours.shift());  // remove from the start
console.log(colours);
