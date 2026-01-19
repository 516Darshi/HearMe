<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Language Recognition</title>
    <link rel="stylesheet" href="sign.css">
</head>
<body>
    <div class="container">
        <h1>Sign Language Recognition</h1>
        
        <div class="main-content">
            <div class="camera-section">
                <video class="input-video" autoplay playsinline></video>
                <canvas class="output-canvas"></canvas>
            </div>
            
            <div class="results-section">
                <div class="current-word">
                    <h2>Detected Word:</h2>
                    <p id="detected-word">-</p>
                </div>
                
                <div class="history">
                    <h2>History:</h2>
                    <ul id="word-history"></ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/control_utils/control_utils.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/drawing_utils/drawing_utils.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/hands/hands.js"></script>
    <script src="sign.js"></script>
</body>
</html>
