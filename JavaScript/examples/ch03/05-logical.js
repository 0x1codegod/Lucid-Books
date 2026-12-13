const loggedIn = true;
const isAdmin = false;
console.log(loggedIn && isAdmin);
console.log(loggedIn || isAdmin);
console.log(!loggedIn);

// || and && return one of their operands, not just true or false
const typed = "";
console.log(typed || "Guest");
console.log("Amaka" && "Welcome");
