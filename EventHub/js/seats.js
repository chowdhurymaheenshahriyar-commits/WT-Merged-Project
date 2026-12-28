const form = document.getElementById("seatForm");
const seatBoxes = document.querySelectorAll(".seat[data-seat]");
const pricePerSeat = Number(document.getElementById("seatGrid").getAttribute("data-price"));
const maxSeats = 6;
let selected = []; // the seat numbers chosen so far

// Click on a free seat: select it or unselect it
seatBoxes.forEach(function (box) {
 box.addEventListener("click", function () {
 document.getElementById("seatError").innerHTML = "";
 let seat = box.getAttribute("data-seat");
 let position = selected.indexOf(seat);

 if (position >= 0) {
 selected.splice(position, 1); // already selected, so remove it
 box.classList.remove("selected");
 } else if (selected.length >= maxSeats) {
 document.getElementById("seatError").innerHTML = "You can select at most " + maxSeats + " seats.";
 } else {
 selected.push(seat);
 box.classList.add("selected");
 }
 showSummary();
 });
});

// Show the chosen seats and the total price
function showSummary() {
 selected.sort(function (a, b) {
 return a - b;
 });
 document.getElementById("seatInfo").innerHTML = selected.length > 0 ? selected.join(", ") : "None";
 document.getElementById("totalInfo").innerHTML = "Tk " + (selected.length * pricePerSeat).toFixed(2);
 document.getElementById("seatsInput").value = selected.join(",");
}

form.addEventListener("submit", function (event) {
 event.preventDefault(); // stops page reload on submit

 if (selected.length === 0) {
 document.getElementById("seatError").innerHTML = "Please select at least 1 seat.";
 } else {
 form.submit(); // send the form to PHP
 }
});
