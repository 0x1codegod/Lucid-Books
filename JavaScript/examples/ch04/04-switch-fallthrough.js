function type(day) {
  switch (day) {
    case "Sat":
    case "Sun":
      return "weekend";
    default:
      return "weekday";
  }
}
console.log(type("Sat"), type("Wed"));

// What happens without break:
switch (1) {
  case 1:
    console.log("one");
  case 2:
    console.log("two (we fell through!)");
    break;
  case 3:
    console.log("three");
}
