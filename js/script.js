console.log("Script is running");

// Handle dynamic view switching for the dashboard
const sidebarLinks = document.querySelectorAll('.sidebar a[data-section]');
console.log("Number of sidebar links found:", sidebarLinks.length); // Add this line

sidebarLinks.forEach(link => {
    link.addEventListener('click', function (event) {
        console.log("Link clicked!"); // Add this line

        event.preventDefault(); // Stop default link behavior
        event.stopPropagation(); // Ensure no other events interfere

        const section = this.getAttribute('data-section');
        console.log("Data-section attribute:", section); // Add this line

        if (section) {
            loadSection(section);
        }

        loadSection(this.getAttribute('data-section')); // Duplicate - remove
    });
});

function loadSection(section) {
    const mainSection = document.querySelector('.main-section');
    const xhr = new XMLHttpRequest();

    // Show loading feedback while requesting
    mainSection.innerHTML = "Loading...";

    xhr.open('GET', '../' + section + '.php', true);
    xhr.onload = function () {
        if (this.status === 200) {
            mainSection.innerHTML = this.responseText;

            // Reattach form submission event listeners after loading
            const form = mainSection.querySelector('form');
            if (form) {
                form.addEventListener('submit', handleFormSubmission);
            }
        } else {
            mainSection.innerHTML = "Error loading section: " + this.status;
        }
    };

    xhr.onerror = function () {
        mainSection.innerHTML = "Request failed.";
    };

    xhr.send();
}

function handleFormSubmission(event) {
    const form = event.target;

    // If the form action is 'payment.php', allow normal submission
    if (form.action.includes("payment.php")) {
        return; // Do nothing, let the browser submit normally
    }

    event.preventDefault(); // Prevent default form submission for non-payment forms

    const formData = new FormData(form);
    const xhr = new XMLHttpRequest();
    xhr.open('POST', form.action, true);

    xhr.onload = function () {
        try {
            const response = JSON.parse(xhr.responseText);

            // Handle redirection response
            if (response.status === 'redirect') {
                window.location.href = response.url;
                return;
            }

            // Find or create response message container
            let messageContainer = document.querySelector('#responseMessage');
            if (!messageContainer) {
                messageContainer = document.createElement('div');
                messageContainer.id = 'responseMessage';
                document.body.appendChild(messageContainer);
            }

            // Display success or error message
            messageContainer.innerHTML = `<p style="color: ${response.status === 'success' ? 'green' : 'red'};">${response.message}</p>`;

        } catch (error) {
            console.error("Invalid JSON Response:", xhr.responseText);
        }
    };

    xhr.onerror = function () {
        console.error("AJAX Request Failed.");
    };

    xhr.send(formData);
}

console.log("Script loaded and event listeners attached."); // Add this line

