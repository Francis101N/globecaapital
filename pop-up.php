<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Live Withdraw Notifications | Trust Vault Global</title>

<style>
  body {
    font-family: "Poppins", sans-serif;
    background: #f9f9f9;
    min-height: 100vh;
    margin: 0;
    overflow-x: hidden;
  }

  .popup {
    position: fixed;
    bottom: 120px;
    padding: 14px 20px;
    background: #004aad;
    color: #fff;
    border-radius: 10px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    font-size: 14px;
    font-weight: 500;
    animation: fadeInSlide 0.5s ease forwards;
    display: flex;
    align-items: center;
    gap: 10px;
    z-index: 1000;
    opacity: 0;
  }

  .popup.left {
    left: -350px;
  }

  .popup.right {
    right: -350px;
  }

  .popup.show.left {
    animation: slideInLeft 0.6s ease forwards;
  }

  .popup.show.right {
    animation: slideInRight 0.6s ease forwards;
  }

  .popup.hide.left {
    animation: slideOutLeft 0.6s ease forwards;
  }

  .popup.hide.right {
    animation: slideOutRight 0.6s ease forwards;
  }

  @keyframes slideInLeft {
    from { left: -350px; opacity: 0; }
    to { left: 20px; opacity: 1; }
  }
  @keyframes slideOutLeft {
    from { left: 20px; opacity: 1; }
    to { left: -350px; opacity: 0; }
  }

  @keyframes slideInRight {
    from { right: -350px; opacity: 0; }
    to { right: 20px; opacity: 1; }
  }
  @keyframes slideOutRight {
    from { right: 20px; opacity: 1; }
    to { right: -350px; opacity: 0; }
  }

  .popup .icon {
    font-size: 18px;
  }
</style>
</head>
<body>

<script>
// Sample data
const names = ["Alex", "Maria", "James", "Sofia", "Daniel", "Chloe", "David", "Amir", "Isabella", "Liam" , "Kendrick" , "Kylie" ];
const countries = ["Turkey", "Nigeria", "United States", "Canada", "Germany", "France", "Brazil", "India", "Kenya", "UAE" , "Vietnam" , "United kingdom" , "Dubai" , "Egypt"];
const actions = ["withdrew", "deposited", "transferred"];
const icons = ["💰", "💸", "🏦", "💳", "🔐"];

// Generate random popup
function createPopup() {
  const popup = document.createElement("div");
  popup.classList.add("popup");

  // Random side
  const side = Math.random() > 0.5 ? "left" : "right";
  popup.classList.add(side);

  // Random values
  const name = names[Math.floor(Math.random() * names.length)];
  const country = countries[Math.floor(Math.random() * countries.length)];
  const action = actions[Math.floor(Math.random() * actions.length)];
  const icon = icons[Math.floor(Math.random() * icons.length)];
  const amount = (Math.floor(Math.random() * 9000) + 1000).toLocaleString();

  popup.innerHTML = `<span class="icon">${icon}</span> ${name} from ${country} just ${action} $${amount}`;

  document.body.appendChild(popup);

  // Show animation
  setTimeout(() => popup.classList.add("show"), 100);

  // Hide after 5 seconds
  setTimeout(() => {
    popup.classList.add("hide");
    setTimeout(() => popup.remove(), 1000);
  }, 5000);
}

// Show popups randomly every 6–9 seconds
setInterval(createPopup, Math.floor(Math.random() * 3000) + 6000);
</script>

</body>
</html>
