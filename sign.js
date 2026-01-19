// Configuration constants
const WORD_HISTORY_LENGTH = 10;
const CONFIDENCE_THRESHOLD = 0.8;

// DOM elements
const videoElement = document.getElementsByClassName('input-video')[0];
const canvasElement = document.getElementsByClassName('output-canvas')[0];
const canvasCtx = canvasElement.getContext('2d');
const detectedWordElement = document.getElementById('detected-word');
const wordHistoryElement = document.getElementById('word-history');

// State variables
let wordHistory = [];
let lastDetectedWord = null;
let hands = null;
let motionHistory = [];

// Initialize the application
async function init() {
    try {
        const stream = await navigator.mediaDevices.getUserMedia({ 
            video: { width: 640, height: 480, facingMode: "user" } 
        });
        videoElement.srcObject = stream;

        hands = new Hands({
            locateFile: (file) => `https://cdn.jsdelivr.net/npm/@mediapipe/hands/${file}`
        });

        hands.setOptions({
            maxNumHands: 1,
            modelComplexity: 1,
            minDetectionConfidence: 0.5,
            minTrackingConfidence: 0.5
        });

        hands.onResults(onHandResults);

        const camera = new Camera(videoElement, {
            onFrame: async () => {
                await hands.send({ image: videoElement });
            },
            width: 640,
            height: 480
        });
        camera.start();

    } catch (error) {
        console.error('Error initializing application:', error);
        alert('Failed to initialize camera. Please ensure you have granted camera permissions.');
    }
}

function onHandResults(results) {
    canvasCtx.save();
    canvasCtx.clearRect(0, 0, canvasElement.width, canvasElement.height);
    canvasCtx.drawImage(results.image, 0, 0, canvasElement.width, canvasElement.height);

    if (results.multiHandLandmarks) {
        for (const landmarks of results.multiHandLandmarks) {
            drawConnectors(canvasCtx, landmarks, HAND_CONNECTIONS, { color: '#00FF00', lineWidth: 2 });
            drawLandmarks(canvasCtx, landmarks, { color: '#FF0000', lineWidth: 1 });
            detectSignWord(landmarks);
        }
    }
    canvasCtx.restore();
}

function detectSignWord(landmarks) {
    if (isILoveYouGesture(landmarks)) {
        updateDetectedWord("i love you");
    } else if (isUnderstandGesture(landmarks)) {
        updateDetectedWord("understand");
    } else if (isThankYouGesture(landmarks)) {
        updateDetectedWord("thank you");
    } else if (isSorryGesture(landmarks)) {
        updateDetectedWord("sorry");
    } else if (isThumbsUpGesture(landmarks)) {
        updateDetectedWord("good");
    } else if (isWaveGesture(landmarks)) {
        updateDetectedWord("hello");
    }
}

function calculateDistance(p1, p2) {
    return Math.sqrt(
        Math.pow(p1.x - p2.x, 2) +
        Math.pow(p1.y - p2.y, 2) +
        Math.pow(p1.z - p2.z, 2)
    );
}

function isWaveGesture(landmarks) {
    const wrist = landmarks[0];
    motionHistory.push({ x: wrist.x, y: wrist.y });
    if (motionHistory.length > 30) motionHistory.shift();

    if (motionHistory.length > 10) {
        let directionChanges = 0;
        let prevDirection = null;
        for (let i = 1; i < motionHistory.length; i++) {
            const dx = motionHistory[i].x - motionHistory[i - 1].x;
            const dir = Math.sign(dx);
            if (prevDirection !== null && dir !== prevDirection) directionChanges++;
            prevDirection = dir;
        }

        const fingerTips = [8, 12, 16, 20];
        const extended = fingerTips.every(i => landmarks[i].y < landmarks[i - 2].y);
        const spread = calculateDistance(landmarks[8], landmarks[20]) > 0.25;

        return directionChanges > 3 && extended && spread;
    }
    return false;
}

function isThumbsUpGesture(landmarks) {
    const thumbTip = landmarks[4];
    const thumbIp = landmarks[3];
    const isThumbUp = thumbTip.y < thumbIp.y && Math.abs(thumbTip.x - thumbIp.x) < 0.1;
    const fingersCurled = [8, 12, 16, 20].every(i => landmarks[i].y > landmarks[i - 2].y);
    return isThumbUp && fingersCurled;
}

function isSorryGesture(landmarks) {
    const wrist = landmarks[0];
    const fingerTips = [4, 8, 12, 16, 20];
    const wristY = wrist.y;
    const allFingersAboveWrist = fingerTips.every(i => landmarks[i].y < wristY);
    const nearChest = wristY > 0.45 && wristY < 0.65;
    const handCentered = wrist.x > 0.4 && wrist.x < 0.6;
    return allFingersAboveWrist && nearChest && handCentered;
}

function isILoveYouGesture(landmarks) {
    const thumbUp = landmarks[4].x < landmarks[3].x;
    const indexUp = landmarks[8].y < landmarks[6].y;
    const pinkyUp = landmarks[20].y < landmarks[18].y;
    const middleDown = landmarks[12].y > landmarks[10].y;
    const ringDown = landmarks[16].y > landmarks[14].y;
    return thumbUp && indexUp && pinkyUp && middleDown && ringDown;
}

function isThankYouGesture(landmarks) {
    const handTipY = [4, 8, 12, 16, 20].map(i => landmarks[i].y);
    const wristY = landmarks[0].y;
    const flatHand = handTipY.every(y => y < wristY);
    const wrist = landmarks[0];
    motionHistory.push({ x: wrist.x, y: wrist.y });
    if (motionHistory.length > 30) motionHistory.shift();

    if (flatHand && motionHistory.length > 10) {
        const startX = motionHistory[0].x;
        const endX = motionHistory[motionHistory.length - 1].x;
        const movedForward = Math.abs(endX - startX) > 0.05;
        return movedForward;
    }
    return false;
}

function isUnderstandGesture(landmarks) {
    const indexTip = landmarks[8];
    const indexDip = landmarks[7];
    const middleTip = landmarks[12];
    const indexUp = indexTip.y < indexDip.y;
    const middleDown = middleTip.y > landmarks[10].y;
    return indexUp && middleDown;
}

function updateDetectedWord(word) {
    if (word !== lastDetectedWord) {
        detectedWordElement.textContent = word;
        lastDetectedWord = word;
        wordHistory.unshift(word);
        if (wordHistory.length > WORD_HISTORY_LENGTH) wordHistory.pop();
        wordHistoryElement.innerHTML = wordHistory.map(w => `<li>${w}</li>`).join('');
    }
}

window.onload = init;