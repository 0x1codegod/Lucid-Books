// Run one transcript and print it:  node tools/run.mjs examples/ch01/Counter.steps
import { runSteps } from './steps.mjs';
if (!process.argv[2]) { console.log('usage: node tools/run.mjs path/to/file.steps'); process.exit(1); }
console.log(await runSteps(process.argv[2]));
