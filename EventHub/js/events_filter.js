const timeButtons = document.querySelectorAll(".time-btn");
const categoryFilter = document.getElementById("categoryFilter");
const cards = document.querySelectorAll(".event-card");
let activeRange = "all"; // all, week or month

// Click on All / This Week / This Month
timeButtons.forEach(function (button) {
 button.addEventListener("click", function () {
 timeButtons.forEach(function (b) {
 b.classList.remove("active");
 });
 button.classList.add("active");
 activeRange = button.getAttribute("data-range");
 applyFilters();
 });
});

// Choose a category
categoryFilter.addEventListener("change", applyFilters);

function applyFilters() {
 let today = new Date();
 today.setHours(0, 0, 0, 0);
 let weekEnd = new Date(today);
 weekEnd.setDate(today.getDate() + 7); // This Week = the next 7 days

 let visible = 0;
 cards.forEach(function (card) {
 let eventDate = new Date(card.getAttribute("data-date") + "T00:00:00");
 let show = true;

 // time filter
 if (activeRange === "week" && (eventDate < today || eventDate > weekEnd)) {
 show = false;
 }
 if (activeRange === "month" &&
 (eventDate.getMonth() !== today.getMonth() || eventDate.getFullYear() !== today.getFullYear())) {
 show = false;
 }

 // category filter
 if (categoryFilter.value !== "all" && card.getAttribute("data-category") !== categoryFilter.value) {
 show = false;
 }

 card.style.display = show ? "block" : "none";
 if (show) {
 visible++;
 }
 });

 // message when nothing matches
 document.getElementById("noResult").style.display = (visible === 0 && cards.length > 0) ? "block" : "none";
}
