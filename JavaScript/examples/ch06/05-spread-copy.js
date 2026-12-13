const base = { name: "Kano Store", open: true };
const copy = { ...base };
const updated = { ...base, open: false, city: "Kano" };
console.log(copy, updated);
console.log(base);   // unchanged

const merged = Object.assign({}, base, { open: false });
console.log(merged);

const nested = { list: [1, 2] };
const shallow = { ...nested };
shallow.list.push(3);
console.log(nested.list);   // shallow copies share inner objects
const deep = structuredClone(nested);
deep.list.push(4);
console.log(nested.list, deep.list);
