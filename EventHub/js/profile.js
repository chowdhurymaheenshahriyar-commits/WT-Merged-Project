const form = document.getElementById("profileForm");

form.addEventListener("submit", function (event) {
 event.preventDefault(); // stops page reload on submit
 clearErrors();

 let picture = document.getElementById("picture");
 let name = document.getElementById("name");
 let mobile = document.getElementById("mobile");
 let bio = document.getElementById("bio");
 let valid = true;

 // Picture validation (optional, but checked if chosen)
 if (picture.files.length > 0) {
 let file = picture.files[0];
 if (file.type !== "image/jpeg" && file.type !== "image/png") {
 showError(picture, "pictureError", "Only JPG or PNG images are allowed.");
 valid = false;
 } else if (file.size > 2 * 1024 * 1024) {
 showError(picture, "pictureError", "Image must be 2 MB or smaller.");
 valid = false;
 } else {
 showSuccess(picture);
 }
 }

 // Name validation
 if (name.value.trim() === "") {
 showError(name, "nameError", "Name is required.");
 valid = false;
 } else if (!/^[A-Za-z ]+$/.test(name.value.trim())) {
 showError(name, "nameError", "Only letters and spaces are allowed.");
 valid = false;
 } else if (name.value.trim().length < 3) {
 showError(name, "nameError", "Name must be at least 3 characters.");
 valid = false;
 } else {
 showSuccess(name);
 }

 // Mobile validation (013 to 019)
 if (mobile.value.trim() === "") {
 showError(mobile, "mobileError", "Mobile number is required.");
 valid = false;
 } else if (!/^01[3-9][0-9]{8}$/.test(mobile.value.trim())) {
 showError(mobile, "mobileError", "Must be 11 digits starting with 013-019.");
 valid = false;
 } else {
 showSuccess(mobile);
 }

 // Bio validation (maximum 100 characters)
 if (bio.value.trim().length > 100) {
 showError(bio, "bioError", "Bio must be at most 100 characters.");
 valid = false;
 } else {
 showSuccess(bio);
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
 let fields = document.querySelectorAll("input, select, textarea");
 fields.forEach(function (field) {
 field.classList.remove("errorBorder");
 field.classList.remove("successBorder");
 });
}
