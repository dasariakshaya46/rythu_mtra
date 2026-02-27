// Counter Animation
let count = 0;
let target = 10000;
let interval = setInterval(() => {
    count += 100;
    document.getElementById("count").innerText = count;
    if (count >= target) clearInterval(interval);
}, 50);

// Buy Alert
function buyAlert() {
    alert("Order placed successfully! Payment sent to farmer.");
}

// Soil Analysis Demo
function soilAnalysis() {
    document.getElementById("soilResult").innerHTML =
        "<h3>Recommended Fertilizers: Nitrogen, Phosphorus</h3>" +
        "<p>Suggested Crops: Groundnut, Cotton</p>" +
        "<p>Crop Rotation: Legumes after cereals</p>";
}