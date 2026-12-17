
const form = document.getElementById("employeeForm");
const message = document.getElementById("message");
const table = document.getElementById("employeeTable");
const refreshButton = document.getElementById("refreshButton");

form.addEventListener("submit", async function(event) {
    event.preventDefault();

    const employee = {
        name: document.getElementById("name").value,
        email: document.getElementById("email").value,
        phone: document.getElementById("phone").value,
        department: document.getElementById("department").value
    };

    try {
        const response = await fetch("/api", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(employee)
        });

        const result = await response.json();
        message.textContent = result.message;

        if (response.ok && result.success) {
            form.reset();
            loadEmployees();
        }
    } catch (error) {
        message.textContent = "Unable to contact the backend.";
    }
});

async function loadEmployees() {
    try {
        const response = await fetch("/api");
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error("Could not load employees");
        }

        table.replaceChildren();

        result.employees.forEach(employee => {
            const row = document.createElement("tr");

            [
                employee.id,
                employee.name,
                employee.email,
                employee.phone,
                employee.department
            ].forEach(value => {
                const cell = document.createElement("td");
                cell.textContent = value ?? "";
                row.appendChild(cell);
            });

            table.appendChild(row);
        });

    } catch (error) {
        table.textContent = "Unable to load employee records.";
    }
}

refreshButton.addEventListener("click", loadEmployees);

loadEmployees();
