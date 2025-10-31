// signup.js

const password = document.getElementById("password");
const confirmPassword = document.getElementById("confirm_password");

// Select password rules
const rules = {
    length: document.getElementById("length"),
    uppercase: document.getElementById("uppercase"),
    lowercase: document.getElementById("lowercase"),
    number: document.getElementById("number"),
    special: document.getElementById("special")
};

// Real-time password validation
password.addEventListener("input", function() {
    const val = password.value;

    rules.length.classList.toggle("valid", val.length >= 8);
    rules.uppercase.classList.toggle("valid", /[A-Z]/.test(val));
    rules.lowercase.classList.toggle("valid", /[a-z]/.test(val));
    rules.number.classList.toggle("valid", /\d/.test(val));
    rules.special.classList.toggle("valid", /[@$!%*?&]/.test(val));
});

// Form validation on submit
function validateForm() {
    const val = password.value;

    if (val !== confirmPassword.value) {
        alert("❌ Passwords do not match!");
        return false;
    }

    if (
        val.length < 8 ||
        !/[A-Z]/.test(val) ||
        !/[a-z]/.test(val) ||
        !/\d/.test(val) ||
        !/[@$!%*?&]/.test(val)
    ) {
        alert("❌ Password does not meet all requirements!");
        return false;
    }

    return true;
}
