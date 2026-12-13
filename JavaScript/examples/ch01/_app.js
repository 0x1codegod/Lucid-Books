// The page is already built when this runs, because the script tag has "defer".
const title = document.querySelector("#title");
title.textContent = "Hello from app.js";
console.log("The heading now says:", title.textContent);
