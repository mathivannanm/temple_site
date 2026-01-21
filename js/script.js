// ===== SLIDER =====
const slides = document.querySelectorAll(".slide");
const dots = document.querySelectorAll(".dot");

let currentIndex = 0;
let sliderTimer;

// Show slide
function showSlide(index) {
    slides.forEach(slide => slide.classList.remove("active"));
    dots.forEach(dot => dot.classList.remove("active"));

    slides[index].classList.add("active");
    dots[index].classList.add("active");

    currentIndex = index;
}

// Auto slide
function startSlider() {
    sliderTimer = setInterval(() => {
        let next = (currentIndex + 1) % slides.length;
        showSlide(next);
    }, 5000);
}

// Stop auto
function stopSlider() {
    clearInterval(sliderTimer);
}

// Dot click
dots.forEach((dot, index) => {
    dot.addEventListener("click", () => {
        stopSlider();
        showSlide(index);
        startSlider();
    });
});

// Init slider
showSlide(0);
startSlider();

// ===== LOGO MODAL =====
const logoBtn = document.getElementById("logoBtn");
const logoModal = document.getElementById("logoModal");

logoBtn.addEventListener("click", () => {
    logoModal.classList.add("active");
});

logoModal.addEventListener("click", () => {
    logoModal.classList.remove("active");
});

/* feedback js */

/* ===============================
   EMAILJS INIT (ONLY ONCE)
================================ */
(function () {
  emailjs.init("RJVdjPq61J02E4ofB");
})();

/* ===============================
   TAMIL MOTIVATION QUOTES
================================ */
const tamilQuotes = [
  "வாழ்க்கை என்பது சவால்கள் அல்ல; அவற்றை கடக்கும் தைரியமே வாழ்க்கை.",
  "நீங்கள் நம்பினால், முடியாதது எதுவும் இல்லை.",
  "ஒவ்வொரு விழுப்பும் ஒரு புதிய தொடக்கத்தின் அறிகுறி.",
  "இன்று செய்த சிறிய முயற்சியே நாளைய பெரிய வெற்றி.",
  "உங்கள் பாதை கடினமாக இருந்தால், உங்கள் இலக்கு உயரமாக உள்ளது.",
  "கஷ்டங்கள் தற்காலிகம்; நம்பிக்கை நிரந்தரம்.",
  "நிறுத்தாத முயற்சியே வெற்றியின் ரகசியம்.",
  "முயற்சி நிறுத்திய நாளே உண்மையான தோல்வி.",
  "முயற்சி என்பது தோல்விக்கு எதிரான மிகப்பெரிய ஆயுதம்.",
  "விழுவது தோல்வி அல்ல; விழுந்தபின் எழாததே தோல்வி.",
  "நீங்கள் இன்று எடுக்கும் முடிவே நாளைய வாழ்க்கையை தீர்மானிக்கும்.",
  "சிறிய முன்னேற்றங்களும் பெரிய மாற்றங்களை உருவாக்கும்.",
  "நேரம் கடினமாக இருந்தால், நீங்கள் பலமாகிறீர்கள்.",
  "உங்கள் கனவுகள் உங்களை அழைத்தால், செல்ல தயங்காதீர்கள்.",
  "வாழ்க்கையில் பொறுமை கொண்டவன் ஒருநாள் வெற்றி காண்பான்.",
  "ஒளி இல்லாத இடத்தில் நீங்களே ஒளியாகுங்கள்.",
  "தோல்விகள் பாடம் கற்றுத் தரும்; வெற்றி சான்று தரும்.",
  "முயற்சி நிறுத்திய நாளே உண்மையான தோல்வி.",
  "இன்றைய வலி நாளைய வலிமை.",
  "நம்பிக்கை உள்ள மனம் எதையும் சாதிக்கும்.",
  "உங்கள் பயணமே உங்கள் கதையாகும்.",
  "வாழ்க்கை மெதுவாக மாறினாலும், நிச்சயம் மாறும்.",
  "தொடர்ந்து நடந்தால், இலக்கு தானாக அருகில் வரும்.",
  "உங்களை நம்புங்கள்; அதுவே முதல் வெற்றி.",
  "சவால்கள் இல்லாத வாழ்க்கை வளர்ச்சி இல்லாத வாழ்க்கை.",
  "உற்சாகம் இருந்தால் வழி தானாக தெரியும்."
];

/* ===============================
   FEEDBACK FORM HANDLER
================================ */
document.addEventListener("DOMContentLoaded", function () {

  const form = document.getElementById("feedbackForm");
  const successBox = document.getElementById("successMsg");

  if (!form || !successBox) return;

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const userName = form.querySelector('input[name="name"]').value.trim();
    const randomQuote =
      tamilQuotes[Math.floor(Math.random() * tamilQuotes.length)];

    const formData = new FormData(form);

    /* ===============================
       1️⃣ SAVE TO MYSQL (PHP)
    ================================ */
    fetch("save_feedback.php", {
      method: "POST",
      body: formData
    })
    .then(res => res.text())
    .then(dbResult => {

      dbResult = dbResult.trim();

      /* 🔒 LIMIT CHECK */
      if (dbResult === "limit_reached") {
        alert("❌ இன்று 3 கருத்துகள் மட்டுமே அனுப்ப முடியும்");
        return;
      }

      if (dbResult !== "success") {
        alert("❌ Feedback DB-ல் save ஆகவில்லை");
        return;
      }

      /* ===============================
         2️⃣ SEND EMAIL (EMAILJS)
      ================================ */
      emailjs.sendForm(
        "service_ek36lfz",
        "template_5ilb4zh",
        form
      ).then(function () {

        /* ===============================
           3️⃣ UI SUCCESS
        ================================ */
        form.style.display = "none";

        successBox.innerHTML = `
          🙏 நன்றி! <b>${userName}</b><br>
          உங்கள் கருத்துகளை பதிவு செய்ததற்கு நன்றி 🌸<br><br>
          <span class="quote-title">✨ உங்களுக்கான இன்றைய சிந்தனை ✨</span><br>
          <span class="quote-text">"${randomQuote}"</span>
        `;

        successBox.style.display = "block";
        alert("✅ Response Submitted Successfully");
        form.reset();

      }, function (error) {
        alert("❌ Mail send ஆகவில்லை (DB save ok)");
        console.error("EmailJS error:", error);
      });

    })
    .catch(err => {
      console.error("Server error:", err);
      alert("❌ Server error. Try again.");
    });

  });

});



function openTempleUserCard() {
    document.getElementById('tuOverlayBox').style.display = 'flex';

    document.getElementById('tuDeviceId').value = btoa(
        navigator.userAgent +
        navigator.language +
        screen.width +
        screen.height +
        navigator.platform
    );
}

function closeTempleUserCard() {
    document.getElementById('tuOverlayBox').style.display = 'none';
}


function toggleTemplePassword() {
    const pwdInput = document.getElementById('tuPasswordInput');

    if (pwdInput.type === 'password') {
        pwdInput.type = 'text';
    } else {
        pwdInput.type = 'password';
    }
}


document.addEventListener("DOMContentLoaded", () => {
    const menuToggle = document.getElementById("menuToggle");
    const menuCard = document.getElementById("menuCard");

    // 🔒 SAFETY CHECK
    if (!menuToggle || !menuCard) return;

    menuToggle.addEventListener("click", (e) => {
        e.stopPropagation();
        menuCard.style.display =
            menuCard.style.display === "block" ? "none" : "block";
    });

    document.addEventListener("click", () => {
        menuCard.style.display = "none";
    });
});

