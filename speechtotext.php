<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Speech to Text</title>
  <link rel="stylesheet" href="speechtotext.css">
  <style>
    .container {
      text-align: center;
      margin-top: 50px;
    }
    textarea {
      width: 500px;
      height: 250px;
      resize: none;
      font-size: 16px;
      padding: 10px 15px;
    }
    button {
      margin-top: 10px;
      margin-right: 5px;
    }
    #confd {
      margin-top: 10px;
    }
    #countryLang {
      display: none;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <div class="container">
    <textarea id="output" placeholder="Your speech will appear here..."></textarea><br>
    <button id="start">Start</button>
    <button id="stop">Stop</button>
    <button id="cancel">Cancel</button><br><br>
    <select id="country"></select>
    <select id="countryLang"></select>
    <div id="confd">----</div>
  </div>

  <script>
    var output = document.getElementById("output");
    var start = document.getElementById("start");
    var stop = document.getElementById("stop");
    var cancel = document.getElementById("cancel");
    var country = document.getElementById("country");
    var countryLang = document.getElementById("countryLang");
    var confd = document.getElementById("confd");

    var speechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    var recognizer = new speechRecognition();
    recognizer.continuous = true;
    recognizer.interimResults = false;

    const langList = [ 
      ['English', ['en-US', 'United States'], ['en-GB', 'United Kingdom'], ['en-IN', 'India']],
      ['हिन्दी', ['hi-IN', 'भारत']],
    ];

    // Populate language (country) dropdown
    let countryList = '';
    for (let i = 0; i < langList.length; i++) {
      countryList += `<option value="${i}">${langList[i][0]}</option>`;
    }
    country.innerHTML = countryList;

    // Trigger country change on load to set default
    country.selectedIndex = 0;
    populateCountryLangOptions(0);

    // Populate dialect/region dropdown based on language
    function populateCountryLangOptions(index) {
      let options = '';
      let selectedLangs = langList[index];
      for (let j = 1; j < selectedLangs.length; j++) {
        options += `<option value="${selectedLangs[j][0]}">${selectedLangs[j][1]}</option>`;
      }
      countryLang.innerHTML = options;
      countryLang.style.display = "inline-block";
      recognizer.lang = countryLang.value;
    }

    // Event: Language changed
    country.onchange = function () {
      populateCountryLangOptions(this.value);
    };

    // Event: Dialect changed
    countryLang.onchange = function () {
      recognizer.lang = this.value;
    };

    // Start recognition
    start.onclick = function () {
      output.value = "";
      recognizer.start();
    };

    // Stop recognition
    stop.onclick = function () {
      recognizer.stop();
    };

    // Cancel recognition
    cancel.onclick = function () {
      recognizer.abort();
      output.value = "";
      confd.innerHTML = "Cancelled";
    };

    recognizer.onstart = function () {
      confd.innerHTML = "Listening...";
    };

    recognizer.onspeechend = function () {
      confd.innerHTML = "Processing...";
    };

    recognizer.onresult = function (event) {
      let finalTranscript = '';
      for (let i = event.resultIndex; i < event.results.length; i++) {
        finalTranscript += event.results[i][0].transcript;
      }
      output.value += finalTranscript;
      confd.innerHTML = "Confidence: " + Math.round(event.results[0][0].confidence * 100) + "%";
    };

    recognizer.onerror = function (event) {
      confd.innerHTML = "Error: " + event.error;
    };
  </script>
</body>
</html>
