// Tiny practice server: serves this repo's folders and has one POST endpoint, /api/echo.
// Run:  node tools/devserver.js        then open  http://localhost:8765/examples/
// Zero dependencies. For practice only: do not put this on the internet.
import http from "node:http";
import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const types = { ".html": "text/html; charset=utf-8", ".js": "text/javascript; charset=utf-8", ".css": "text/css", ".json": "application/json", ".svg": "image/svg+xml", ".txt": "text/plain" };
const port = Number(process.env.PORT || 8765);

export function start() {
  const server = http.createServer((req, res) => {
    const url = new URL(req.url, "http://localhost");
    if (url.pathname === "/api/echo" && req.method === "POST") {
      let body = "";
      req.on("data", (c) => (body += c));
      req.on("end", () => {
        res.writeHead(200, { "Content-Type": "application/json" });
        res.end(JSON.stringify({ received: JSON.parse(body || "null"), method: "POST" }));
      });
      return;
    }
    if (url.pathname === "/api/missing") { res.writeHead(404, { "Content-Type": "application/json" }); res.end('{"error":"not found"}'); return; }
    if (url.pathname === "/api/slow") { setTimeout(() => { res.writeHead(200, { "Content-Type": "application/json" }); res.end('{"slow":true}'); }, 300); return; }
    let file = path.join(root, decodeURIComponent(url.pathname));
    if (!file.startsWith(root)) { res.writeHead(403); res.end(); return; }
    if (fs.existsSync(file) && fs.statSync(file).isDirectory()) file = path.join(file, "index.html");
    if (!fs.existsSync(file)) { res.writeHead(404); res.end("not found"); return; }
    res.writeHead(200, { "Content-Type": types[path.extname(file)] || "application/octet-stream" });
    fs.createReadStream(file).pipe(res);
  });
  return new Promise((resolve) => server.listen(port, "127.0.0.1", () => resolve(server)));
}

if (process.argv[1] === fileURLToPath(import.meta.url)) {
  await start();
  console.log(`Lucid practice server: http://localhost:${port}/`);
}
