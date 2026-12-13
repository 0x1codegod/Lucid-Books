const user = { name: "Tunde", address: null, score: 0 };

console.log(user.score || 100);     // 0 counts as "no value" here
console.log(user.score ?? 100);     // ?? only replaces null or undefined
console.log(user.address?.city);    // ?. stops safely instead of crashing

let nickname;
nickname ??= "friend";
console.log(nickname);

let count = 0;
count ||= 10;
console.log(count);

let ready = true;
ready &&= "yes";
console.log(ready);
