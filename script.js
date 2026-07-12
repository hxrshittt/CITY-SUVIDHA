// Show specific section
function showSection(sectionId) {
    document.querySelectorAll('section').forEach(section => {
        section.style.display = 'none';
    });
    const section = document.getElementById(sectionId);
    if (section) section.style.display = 'block';
}

// Handle form submissions (stub functions)
function handleLogin(event) {
    event.preventDefault();
    // Login handling logic here
    alert("Logged in successfully!");
}

function handleRegister(event) {
    event.preventDefault();
    // Registration handling logic here
    alert("Registered successfully!");
}
