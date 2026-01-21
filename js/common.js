/* ======================================================
   LOGO MODAL
====================================================== */
function openLogoModal() {
    const modal = document.getElementById("logoModal");
    if (modal) modal.style.display = "flex";
}

document.getElementById("logoModal")?.addEventListener("click", e => {
    if (e.target.id === "logoModal") e.target.style.display = "none";
});





/* ======================================================
   OTP MODAL
====================================================== */
let otpTimer = null;
let resendTimer = null;
let otpSeconds = 120;
let resendSeconds = 30;

function openOtpModal() {
    document.getElementById("otpModal").style.display = "flex";
    resetOtpUI();
}

document.getElementById("otpModal")?.addEventListener("click", e => {
    if (e.target.id === "otpModal") e.target.style.display = "none";
});

function resetOtpUI() {
    clearInterval(otpTimer);
    clearInterval(resendTimer);

    document.getElementById("otpMsg").textContent = "";
    document.getElementById("otpCode").value = "";
    document.getElementById("otpCode").style.display = "none";
    document.getElementById("verifyBtn").style.display = "none";
    document.getElementById("resendBtn").style.display = "none";
    document.getElementById("otpCode").disabled = false;
    document.getElementById("verifyBtn").disabled = false;
}


/* ======================================================
   SEND OTP
====================================================== */
function sendOtp() {

    const phone = otpPhone.value.trim();
    const email = otpEmail.value.trim();
    const year  = new URLSearchParams(location.search).get("year");
    const msg   = otpMsg;

    msg.textContent = "";

    if (!phone || !email || !year) {
        msg.style.color = "red";
        msg.textContent = "❌ Enter phone and email";
        return;
    }

    sendOtpBtn.disabled = true;
    sendOtpBtn.textContent = "Sending...";

    fetch("send_otp.php", {
        method: "POST",
        headers: {"Content-Type":"application/x-www-form-urlencoded"},
        body: `year=${year}&phone=${phone}&email=${email}`
    })
    .then(r => r.json())
    .then(data => {

        if (data.status !== "success") {
            throw new Error("Invalid phone or email");
        }

        emailjs.send(
            data.service,
            data.template,
            { otp: data.otp }
        );

        msg.style.color = "green";
        msg.textContent = "✅ OTP sent successfully";

        otpCode.style.display = "block";
        verifyBtn.style.display = "block";
        resendBtn.style.display = "block";

        startOtpTimer();
        startResendTimer();
    })
    .catch(err => {
        msg.style.color = "red";
        msg.textContent = "❌ " + err.message;
    })
    .finally(() => {
        sendOtpBtn.disabled = false;
        sendOtpBtn.textContent = "Send OTP";
    });
}


/* ======================================================
   VERIFY OTP (FIXED)
====================================================== */
function verifyOtp() {

    const otp = document.getElementById("otpCode").value.trim();
    const msg = document.getElementById("otpMsg");

    if (!otp) {
        msg.style.color = "red";
        msg.textContent = "❌ Enter OTP";
        return false;
    }

    fetch("verify_otp.php", {
        method: "POST",
        headers: {"Content-Type":"application/x-www-form-urlencoded"},
        body: "otp=" + encodeURIComponent(otp)
    })
    .then(r => r.json())
    .then(data => {

        if (data.status === "success") {

            msg.style.color = "green";
            msg.textContent = "✅ OTP verified";

            setTimeout(() => {
                window.location.href =
                    "manage_dashboard.php?year=" + data.year;
            }, 500);

        } else {
            msg.style.color = "red";
            msg.textContent = data.msg || "Invalid OTP";
        }
    });

    return false;
}


/* ======================================================
   OTP TIMER (EXPIRY)
====================================================== */
function startOtpTimer() {

    clearInterval(otpTimer);
    otpSeconds = 120;

    otpTimer = setInterval(() => {

        otpSeconds--;

        if (otpSeconds <= 0) {
            clearInterval(otpTimer);
            otpMsg.style.color = "red";
            otpMsg.textContent = "❌ OTP expired. Please resend.";
            otpCode.disabled = true;
            verifyBtn.disabled = true;
            return;
        }

        otpMsg.style.color = "#555";
        otpMsg.textContent = `⏳ OTP expires in ${otpSeconds}s`;

    }, 1000);
}


/* ======================================================
   RESEND OTP
====================================================== */
function resendOtp() {
    resetOtpUI();
    sendOtp();
}


/* ======================================================
   RESEND COOLDOWN
====================================================== */
function startResendTimer() {

    clearInterval(resendTimer);
    resendSeconds = 30;
    resendBtn.disabled = true;

    resendTimer = setInterval(() => {
        resendSeconds--;
        resendBtn.textContent = `🔁 Resend OTP (${resendSeconds}s)`;

        if (resendSeconds <= 0) {
            clearInterval(resendTimer);
            resendBtn.disabled = false;
            resendBtn.textContent = "🔁 Resend OTP";
        }
    }, 1000);
}
function validateEmailInput() {
    const email = document.getElementById("otpEmail").value.trim();
    const phone = document.getElementById("otpPhone").value.trim();
    const msg   = document.getElementById("otpMsg");

    if (!phone) {
        msg.style.color = "red";
        msg.textContent = "❌ Enter phone number first";
        return;
    }

    if (!email) {
        msg.textContent = "";
        return;
    }

    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!re.test(email)) {
        msg.style.color = "red";
        msg.textContent = "❌ Invalid email format";
    } else {
        msg.textContent = "";
    }
}
