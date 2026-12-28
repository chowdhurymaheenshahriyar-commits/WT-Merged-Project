const form = document.getElementById("paymentForm");
const methodBox = document.getElementById("method");
const accountBox = document.getElementById("account");

// Change the label and hint when a payment method is chosen
methodBox.addEventListener("change", function () {
 if (methodBox.value === "Card") {
 document.getElementById("accountLabel").innerHTML = "Card Number (16 digits)";
 accountBox.placeholder = "1234 5678 9012 3456";
 } else {
 document.getElementById("accountLabel").innerHTML = methodBox.value + " Number";
 accountBox.placeholder = "01XXXXXXXXX";
 }
});

form.addEventListener("submit", function (event) {
 event.preventDefault(); // stops page reload on submit
 clearErrors();

 let valid = true;

 // Payment method (select)
 if (methodBox.value === "") {
 showError(methodBox, "methodError", "Please select a payment method.");
 valid = false;
 } else {
 showSuccess(methodBox);
 }

 // Number: a card number or a mobile number, depending on the method
 let account = accountBox.value.replace(/\s/g, ""); // remove spaces
 if (account === "") {
 showError(accountBox, "accountError", "This field is required.");
 valid = false;
 } else if (methodBox.value === "Card" && !/^[0-9]{16}$/.test(account)) {
 showError(accountBox, "accountError", "Card number must be 16 digits.");
 valid = false;
 } else if ((methodBox.value === "bKash" || methodBox.value === "Nagad") && !/^01[3-9][0-9]{8}$/.test(account)) {
 showError(accountBox, "accountError", "Must be 11 digits starting with 013-019.");
 valid = false;
 } else if (methodBox.value !== "") {
 showSuccess(accountBox);
 }

 // Success: all checks passed, so send the form to PHP
 if (valid) {
 form.submit();
 }
});

// ---------- Functions ----------

// Show error
function showError(input, errorId, message) {
 input.classList.add("errorBorder");
 input.classList.remove("successBorder");
 document.getElementById(errorId).innerHTML = message;
}

// Show success
function showSuccess(input) {
 input.classList.remove("errorBorder");
 input.classList.add("successBorder");
}

// Clear all errors
function clearErrors() {
 let errors = document.querySelectorAll(".error");
 errors.forEach(function (item) {
 item.innerHTML = "";
 });
 let fields = document.querySelectorAll("input, select");
 fields.forEach(function (field) {
 field.classList.remove("errorBorder");
 field.classList.remove("successBorder");
 });
}
