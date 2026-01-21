document.addEventListener("DOMContentLoaded", () => {

    const loginBox = document.getElementById("loginBox");
    const registerBox = document.getElementById("registerBox");
    const forgotBox = document.getElementById("forgotBox");

    const showRegister = document.getElementById("showRegister");
    const backToLogin = document.getElementById("backToLogin");
    const showForgot = document.getElementById("showForgot");
    const backToLoginFromForgot = document.getElementById("backToLoginFromForgot");

    const verifyForm = document.getElementById("verifyForm");
    const resetForm = document.getElementById("resetForm");

    const fp_phone = document.getElementById("fp_phone");
    const fp_email = document.getElementById("fp_email");
    const fpMsg = document.getElementById("fpMsg");

    const newPassword = document.getElementById("newPassword");
    const confirmPassword = document.getElementById("confirmPassword");
    const resetMsg = document.getElementById("resetMsg");

    let failedAttempts = 0;

    // 🔐 SAFE EVENT BINDINGS
    if (showRegister) {
        showRegister.onclick = (e) => {
            e.preventDefault();
            loginBox.style.display = "none";
            registerBox.style.display = "block";
        };
    }

    if (backToLogin) {
        backToLogin.onclick = (e) => {
            e.preventDefault();
            registerBox.style.display = "none";
            loginBox.style.display = "block";
        };
    }

    if (showForgot) {
        showForgot.onclick = (e) => {
            e.preventDefault();
            loginBox.style.display = "none";
            forgotBox.style.display = "block";
        };
    }

    if (backToLoginFromForgot) {
        backToLoginFromForgot.onclick = (e) => {
            e.preventDefault();
            forgotBox.style.display = "none";
            loginBox.style.display = "block";
        };
    }

    // ✅ VERIFY FORM
    if (verifyForm) {
        verifyForm.onsubmit = (e) => {
            e.preventDefault();

            fetch("php/forgot_verify.php", {
                method: "POST",
                headers: {"Content-Type":"application/json"},
                body: JSON.stringify({
                    phone: fp_phone.value,
                    email: fp_email.value
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    verifyForm.style.display = "none";
                    resetForm.style.display = "block";
                    fpMsg.textContent = "";
                } else {
                    failedAttempts++;
                    fpMsg.textContent = data.message;

                    if (failedAttempts >= 3) {
                        alert("3 times wrong. Contact Admin.");
                        location.reload();
                    }
                }
            });
        };
    }

    // ✅ RESET FORM
    if (resetForm) {
        resetForm.onsubmit = (e) => {
            e.preventDefault();

            if (newPassword.value !== confirmPassword.value) {
                resetMsg.textContent = "Passwords do not match";
                return;
            }

            fetch("php/forgot_update.php", {
                method: "POST",
                headers: {"Content-Type":"application/json"},
                body: JSON.stringify({
                    phone: fp_phone.value,
                    password: newPassword.value
                })
            })
            .then(res => res.json())
            .then(data => {
                resetMsg.textContent = data.message;
                resetMsg.style.color = "green";
                setTimeout(() => location.reload(), 2000);
            });
        };
    }

});

// 👁️ PASSWORD TOGGLE
function togglePassword(inputId, icon) {
    const input = document.getElementById(inputId);
    if (!input) return;

    input.type = input.type === "password" ? "text" : "password";
    icon.textContent = input.type === "password" ? "👁️" : "🙈";
}
