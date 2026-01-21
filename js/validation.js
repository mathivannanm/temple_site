// Validate login form
function validateLoginForm() {
    const user = document.getElementById("user_or_phone").value.trim();
    const pass = document.getElementById("password").value.trim();

    if (user === "" || pass === "") {
        alert("All fields are required.");
        return false;
    }

    if (/^\d+$/.test(user) && user.length !== 10) {
        alert("Phone number must be exactly 10 digits.");
        return false;
    }

    return true;
}

// Validate register form
function validateRegisterForm() {
    const username = document.querySelector("#registerForm input[name='username']").value.trim();
    const email = document.querySelector("#registerForm input[name='email']").value.trim();
    const phone = document.querySelector("#registerForm input[name='phone']").value.trim();
    const password = document.querySelector("#registerForm input[name='password']").value.trim();
    const confirm_password = document.querySelector("#registerForm input[name='confirm_password']").value.trim();

    if (!username || !email || !phone || !password || !confirm_password) {
        alert("All fields are required.");
        return false;
    }

    if (!/^\d{10}$/.test(phone)) {
        alert("Phone number must be exactly 10 digits.");
        return false;
    }

    if (password !== confirm_password) {
        alert("Passwords do not match.");
        return false;
    }

    // Simple email format check
    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!emailPattern.test(email)) {
        alert("Invalid email format.");
        return false;
    }

    return true;
}
