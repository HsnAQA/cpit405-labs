// CPIT-405 Lab 11
// Name: Hassan Asiri
// Student ID: 2339657
// Step 3: use Ajax to request the PHP script in JSON format and show the result in the console.

const loadBtn = document.getElementById("load-btn");
const statusText = document.getElementById("status");
const table = document.getElementById("result");
const tbody = table.querySelector("tbody");

loadBtn.addEventListener("click", loadTable);

function loadTable() {
  const xhr = new XMLHttpRequest();
  xhr.open("GET", "data.php");
  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4) {
      if (xhr.status === 200) {
        const students = JSON.parse(xhr.responseText);
        console.log(students);
        showTable(students);
        statusText.textContent = "Loaded " + students.length + " rows. Open the console to see the JSON.";
      } else {
        console.log("Request failed: " + xhr.status);
        statusText.textContent = "The request failed (" + xhr.status + ").";
      }
    }
  };
  xhr.send();
}

function showTable(students) {
  tbody.innerHTML = "";
  students.forEach(function (student) {
    const row = document.createElement("tr");
    const nameCell = document.createElement("td");
    nameCell.textContent = student.name;
    const totalCell = document.createElement("td");
    totalCell.textContent = student.total;
    row.appendChild(nameCell);
    row.appendChild(totalCell);
    tbody.appendChild(row);
  });
  table.hidden = false;
}
