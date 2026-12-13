const STORAGE_KEY = "lucid-tasks";

const form = document.getElementById("add-form");
const input = document.getElementById("new-task");
const list = document.getElementById("task-list");
const summary = document.getElementById("summary");
const clearButton = document.getElementById("clear-done");

let tasks = loadTasks();

function loadTasks() {
  try {
    return JSON.parse(localStorage.getItem(STORAGE_KEY)) ?? [];
  } catch {
    return [];                       // damaged data: start fresh instead of crashing
  }
}

function saveTasks() {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(tasks));
}

function render() {
  list.replaceChildren();
  for (const task of tasks) {
    const item = document.createElement("li");
    item.dataset.id = task.id;
    item.classList.toggle("done", task.done);

    const check = document.createElement("input");
    check.type = "checkbox";
    check.checked = task.done;
    check.setAttribute("aria-label", `Mark "${task.text}" as done`);

    const label = document.createElement("span");
    label.textContent = task.text;   // textContent keeps user input harmless

    const remove = document.createElement("button");
    remove.type = "button";
    remove.className = "delete";
    remove.textContent = "Delete";
    remove.setAttribute("aria-label", `Delete "${task.text}"`);

    item.append(check, label, remove);
    list.append(item);
  }

  const left = tasks.filter((task) => !task.done).length;
  summary.textContent =
    tasks.length === 0 ? "Nothing to do. Add a task above." : `${left} of ${tasks.length} left`;
}

form.addEventListener("submit", (event) => {
  event.preventDefault();
  const text = input.value.trim();
  if (text === "") return;
  tasks.push({ id: Date.now().toString(36) + Math.random().toString(36).slice(2, 6), text, done: false });
  saveTasks();
  render();
  input.value = "";
  input.focus();
});

list.addEventListener("change", (event) => {          // one listener for every checkbox
  const id = event.target.closest("li").dataset.id;
  const task = tasks.find((t) => t.id === id);
  task.done = event.target.checked;
  saveTasks();
  render();
});

list.addEventListener("click", (event) => {           // one listener for every Delete button
  if (!event.target.matches(".delete")) return;
  const id = event.target.closest("li").dataset.id;
  tasks = tasks.filter((t) => t.id !== id);
  saveTasks();
  render();
});

clearButton.addEventListener("click", () => {
  tasks = tasks.filter((task) => !task.done);
  saveTasks();
  render();
});

render();
