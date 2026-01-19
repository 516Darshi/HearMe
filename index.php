<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Online UPI Payment</title>
  <style>
   body {
  margin: 0;
  padding: 0;
  height: 100vh;
  font-family: Arial, sans-serif;
  display: flex;
  justify-content: center;
  align-items: center;
  background: linear-gradient(-45deg, #af11cb, #8e2de2, #a044ff, #af11cb);
  background-size: 400% 400%;
  animation: animateBG 10s ease infinite;
}

@keyframes animateBG {
  0% {background-position: 0% 50%;}
  50% {background-position: 100% 50%;}
  100% {background-position: 0% 50%;}
}

form {
  background: #ffffff;
  padding: 30px 40px;
  border-radius: 15px;
  width: 350px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

h2 {
  text-align: center;
  color: #333;
  margin-bottom: 25px;
}

label {
  color: #333;
  font-size: 14px;
  margin-bottom: 5px;
  display: block;
}

input {
  width: 100%;
  padding: 10px;
  margin-bottom: 15px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 14px;
  outline: none;
}

.upi-options {
  display: flex;
  justify-content: space-around;
  margin: 15px 0;
}

.upi-options label {
  display: flex;
  flex-direction: column;
  align-items: center;
  color: #444;
  cursor: pointer;
  font-size: 12px;
}

.upi-options img {
  width: 40px;
  height: 40px;
  margin-bottom: 5px;
  border-radius: 50%;
  transition: transform 0.2s;
}

.upi-options input {
  display: none;
}

.upi-options input:checked + img {
  transform: scale(1.1);
  border: 2px solid #6a11cb;
}

button {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 8px;
  background-color: #6a11cb;
  color: white;
  font-size: 16px;
  cursor: pointer;
  transition: background 0.3s ease;
}

button:hover {
  background-color: #4a00e0;
}

/* Modal styles */
.modal {
  display: none;
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background-color: rgba(0,0,0,0.6);
  justify-content: center;
  align-items: center;
  z-index: 10;
}

.modal-content {
  background: white;
  padding: 20px 30px;
  border-radius: 10px;
  width: 300px;
  text-align: center;
}

.modal-content img {
  width: 150px;
  height: 150px;
  margin-bottom: 10px;
}

.modal-content input {
  margin-top: 10px;
  width: 100%;
  padding: 10px;
  border-radius: 5px;
  border: 1px solid #ccc;
}

.modal-content button {
  margin-top: 15px;
  background-color: #6a11cb;
  color: white;
}

.close {
  position: absolute;
  top: 20px;
  right: 30px;
  font-size: 28px;
  color: white;
  cursor: pointer;
}

  </style>
</head>
<body>

  <form id="paymentForm">
    <h2>Pay with UPI</h2>
    <label for="name">Full Name</label>
    <input type="text" id="name" required>

    <label for="email">Email</label>
    <input type="email" id="email" required>

    <label for="amount">Amount (₹)</label>
    <input type="number" id="amount" required>

    <div class="upi-options">
      <label>
        <input type="radio" name="upi" value="paytm" required>
        <img src="paytm.png" alt="Paytm">Paytm
      </label>
      <label>
        <input type="radio" name="upi" value="gpay">
        <img src="gpay.png" alt="GPay">GPay
      </label>
      <label>
        <input type="radio" name="upi" value="phonepe">
        <img src="phone.png" alt="PhonePe">PhonePe
      </label>
    </div>

    <button type="submit">Pay Now</button>
  </form>

  <!-- Modal Popup -->
  <div class="modal" id="qrModal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <h3>Scan to Pay</h3>
      <img id="qrImage" src="" alt="QR Code">
      <p>Or enter UPI ID:</p>
      <input type="text" placeholder="yourname@upi" />
      <button onclick="alert('UPI ID verification simulated')">Verify</button>
    </div>
  </div>

  <script>
    const form = document.getElementById("paymentForm");
    const modal = document.getElementById("qrModal");
    const qrImage = document.getElementById("qrImage");

    const qrCodes = {
      paytm: "qr.png",
      gpay: "qr.png",
      phonepe: "qr.png"
    };

    form.addEventListener("submit", function(e) {
      e.preventDefault();
      const selected = document.querySelector('input[name="upi"]:checked');
      if (selected) {
        const service = selected.value;
        qrImage.src = qrCodes[service];
        modal.style.display = "flex";
      }
    });

    function closeModal() {
      modal.style.display = "none";
    }
  </script>

</body>
</html>
