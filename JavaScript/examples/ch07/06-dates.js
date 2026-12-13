const d = new Date(2026, 11, 25, 9, 30);   // months count from 0: 11 is December!
console.log(d.getFullYear(), d.getMonth(), d.getDate());
console.log(d.getDay());                    // day of the WEEK, 0 = Sunday
console.log(d.getHours(), d.getMinutes());
console.log(d.toISOString());
console.log(new Date("2026-01-15T10:00:00Z").getTime());
const diff = new Date("2026-12-31") - new Date("2026-12-01");
console.log(diff / (1000 * 60 * 60 * 24), "days");
console.log(new Intl.DateTimeFormat("en-NG", { dateStyle: "long", timeZone: "UTC" }).format(new Date("2026-12-25")));
