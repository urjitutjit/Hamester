<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Age Verification</title>
  <style>
    body {
      margin: 0;
      font-family: 'Courier New', Courier, monospace;
      background-color: #f0f0f0;
    }

    .age-verification-modal {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background-color: rgba(0, 0, 0, 0.75);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    .age-verification-content {
      background-color: #9c1c1c;
      color: white;
      text-align: center;
      padding: 40px 30px;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.4);
      max-width: 500px;
      width: 90%;
    }

    .age-verification-content h1 {
      font-size: 32px;
      margin-bottom: 20px;
      font-weight: bold;
      animation: floatText 2s ease-in-out infinite;
      color: #eee;
    }

    @keyframes floatText {
      0%, 100% {
        transform: translateY(0);
      }
      50% {
        transform: translateY(-10px);
      }
    }

    .age-verification-content h2 {
      font-size: 18px;
      font-weight: bold;
      margin-bottom: 25px;
      color: #eee;
    }

    .dob-selects {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-bottom: 20px;
    }

    .dob-selects select {
      padding: 10px;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      width: 130px;
      color: #000;
    }

    .age-verification-content button {
      background-color: #00cc44;
      color: white;
      border: none;
      padding: 12px 25px;
      font-size: 18px;
      font-weight: bold;
      border-radius: 10px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      width: 100%;
      max-width: 300px;
    }

    .age-verification-content button:hover {
      background-color: #00a338;
    }

    .warning-message {
      text-align: left;         
      background-color: #fff;
      color: #c40030;
      border-radius: 20px;
      padding: 15px;
      margin-top: 20px;
      font-size: 15px;
      font-family: monospace;
    }

    .legal-text {
      font-size: 12px;
      color: #fff;
      margin-top: 25px;
      line-height: 1.5;
    }

    .legal-text a {
      color: #fff;
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="age-verification-modal" id="ageModal">
  <div class="age-verification-content">
    <h1><img src="assets/images/logo.png" alt="Hamster Logo" style="height: 50px;"></h1>
    <h2>PLEASE ENTER YOUR DATE OF BIRTH</h2>
    <div class="dob-selects">
      <select id="month">
        <option value="">Month</option>
        <option value="0">January</option>
        <option value="1">February</option>
        <option value="2">March</option>
        <option value="3">April</option>
        <option value="4">May</option>
        <option value="5">June</option>
        <option value="6">July</option>
        <option value="7">August</option>
        <option value="8">September</option>
        <option value="9">October</option>
        <option value="10">November</option>
        <option value="11">December</option>
      </select>
      <select id="year">
        <option value="">Year</option>
      </select>
    </div>
    <button id="submitBtn">SUBMIT</button>
    <div class="warning-message" id="warningMessage" style="display:none;">
      Unfortunately, we cannot grant you access to our site at this time because you are under 21 years of age.
    </div>
    <div class="legal-text">
      YOU MUST BE OF LEGAL DRINKING AGE IN YOUR RESPECTIVE COUNTRY FOR ENTRY. BY ENTERING YOU ACCEPT OUR
      <a href="#">TERMS OF USE</a> AND
      <a href="#">PRIVACY AND COOKIE POLICY</a>.
      <br><br>
      WE ENCOURAGE DRINKING RESPONSIBLY.
    </div>
  </div>
</div>

<script>
  // Wait until DOM is ready
  window.addEventListener("DOMContentLoaded", function () {
    const yearSelect = document.getElementById("year");
    const currentYear = new Date().getFullYear();
    for (let y = currentYear; y >= 1900; y--) {
      const opt = document.createElement("option");
      opt.value = y;
      opt.text = y;
      yearSelect.appendChild(opt);
    }

    // Check if already verified in cookie
    if (document.cookie.includes("ageVerified=true")) {
      document.getElementById("ageModal").style.display = "none";
    }

    document.getElementById("submitBtn").addEventListener("click", function () {
      const month = document.getElementById("month").value;
      const year = document.getElementById("year").value;

      if (month === "" || year === "") {
        alert("Please select both month and year.");
        return;
      }

      const dob = new Date(year, month);
      const today = new Date();
      const ageDate = new Date(today - dob);
      const age = ageDate.getUTCFullYear() - 1970;

      const warning = document.getElementById("warningMessage");

      if (age >= 21) {
        document.getElementById("ageModal").style.display = "none";
        document.cookie = "ageVerified=true; path=/"; // Set cookie
      } else {
        warning.style.display = "block";
      }
    });
  });
</script>

</body>
</html>
