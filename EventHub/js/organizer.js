const form = document.getElementById("eventForm");

form.addEventListener("submit", function (event) {
 event.preventDefault(); // stops page reload on submit
 clearErrors();

 let title = document.getElementById("title");
 let category = document.getElementById("category");
 let venue = document.getElementById("venue");
 let eventDate = document.getElementById("eventDate");
 let seatType = document.getElementById("seatType");
 let price = document.getElementById("price");
 let seats = document.getElementById("seats");
 let valid = true;

 // Title validation
 if (title.value.trim() === "") {
 showError(title, "titleError", "Event title is required.");
 valid = false;
 } else if (title.value.trim().length < 3) {
 showError(title, "titleError", "Title must be at least 3 characters.");
 valid = false;
 } else if (title.value.trim().length > 100) {
 showError(title, "titleError", "Title must be at most 100 characters.");
 valid = false;
 } else {
 showSuccess(title);
 }

 // Category (select)
 if (category.value === "") {
 showError(category, "categoryError", "Please select a category.");
 valid = false;
 } else {
 showSuccess(category);
 }

 // Venue (select)
 if (venue.value === "") {
 showError(venue, "venueError", "Please select a venue.");
 valid = false;
 } else {
 showSuccess(venue);
 }

 // Date validation (cannot be in the past)
 if (eventDate.value === "") {
 showError(eventDate, "eventDateError", "Please choose the event date.");
 valid = false;
 } else {
 let today = new Date();
 today.setHours(0, 0, 0, 0);
 let chosen = new Date(eventDate.value + "T00:00:00");
 if (chosen < today) {
 showError(eventDate, "eventDateError", "Event date cannot be in the past.");
 valid = false;
 } else {
 showSuccess(eventDate);
 }
 }

 // Seat type (select)
 if (seatType.value === "") {
 showError(seatType, "seatTypeError", "Please select a seat type.");
 valid = false;
 } else {
 showSuccess(seatType);
 }

 // Price validation (number greater than 0)
 let priceValue = Number(price.value);
 if (price.value.trim() === "") {
 showError(price, "priceError", "Price is required.");
 valid = false;
 } else if (isNaN(priceValue) || priceValue <= 0) {
 showError(price, "priceError", "Price must be a number greater than 0.");
 valid = false;
 } else {
 showSuccess(price);
 }

 // Seats validation (whole number 1 to 1000)
 let seatsValue = Number(seats.value);
 if (seats.value.trim() === "") {
 showError(seats, "seatsError", "Total seats is required.");
 valid = false;
 } else if (!Number.isInteger(seatsValue) || seatsValue < 1 || seatsValue > 1000) {
 showError(seats, "seatsError", "Enter a whole number from 1 to 1000.");
 valid = false;
 } else {
 showSuccess(seats);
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
