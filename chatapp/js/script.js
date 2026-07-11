let msgdiv = document.querySelector(".msg");
let input_msg = document.querySelector("#input_msg");

// Fetch messages continuously
setInterval(() => {
  fetch("readMsg.php")
    .then(res => res.ok && res.text())
    .then(data => {
      msgdiv.innerHTML = data;
      msgdiv.scrollTop = msgdiv.scrollHeight;
    });
}, 500);

// Send on Enter key
window.onkeydown = (e) => {
  if (e.key === "Enter") update();
};

function update() {
  let msg = input_msg.value.trim();
  if (!msg) return;
  input_msg.value = "";

  // Call addmsg.php which handles ML + DB
  fetch(`addmsg.php?msg=${encodeURIComponent(msg)}`)
    .then(res => res.text())
    .then(result => {
      if (result === "BLOCKED") {
        alert("❌ Hate speech detected. Message blocked.");
      } else if (result === "OFFENSIVE") {
        alert("⚠️ Offensive message! Please be careful.");
      }
    });
}
