<?php
session_start();
require('includes/head.php');
require('includes/nav.php');

$pose = isset($_GET['pose']) ? $_GET['pose'] : 'a';

// Pose configurations
$poses = [
    'a' => ['name' => 'Trikonasana 1', 'image' => 'src/images/Yoga/Trikonasana2.jpg', 'description' => 'Triangle Pose - Stand with legs wide apart, stretch arms and bend to touch foot'],
    'b' => ['name' => 'Trikonasana 2', 'image' => 'src/images/Yoga/Trikonasana1.jpg', 'description' => 'Triangle Pose Variation - Mirror of Trikonasana 1'],
    'm' => ['name' => 'Parvatasana', 'image' => 'src/images/Yoga/mountain.webp', 'description' => 'Mountain Pose - Inverted V shape, hands and feet on ground'],
    't' => ['name' => 'Vrikshasana', 'image' => 'src/images/Yoga/tree.jpg', 'description' => 'Tree Pose - Stand on one leg with other foot on inner thigh'],
    'r' => ['name' => 'Tadasana', 'image' => 'src/images/Yoga/tadasana.webp', 'description' => 'Mountain Pose - Stand straight with arms raised above head']
];

$currentPose = isset($poses[$pose]) ? $poses[$pose] : $poses['a'];
?>

<style>
    #canvas-container {
        position: relative;
        max-width: 640px;
        margin: 0 auto;
    }
    
    #defaultCanvas0 {
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    .pose-info {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 20px;
    }
    
    .pose-reference {
        max-height: 300px;
        object-fit: contain;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .feedback-box {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-top: 20px;
        text-align: center;
    }
    
    .feedback-box h4 {
        color: #28a745;
    }
    
    .accuracy-meter {
        height: 20px;
        background: #e9ecef;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 10px;
    }
    
    .accuracy-fill {
        height: 100%;
        background: linear-gradient(90deg, #28a745, #20c997);
        transition: width 0.3s ease;
        border-radius: 10px;
    }
    
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255,255,255,0.9);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }
    
    .loading-overlay.hidden {
        display: none;
    }
    
    .spinner {
        width: 50px;
        height: 50px;
        border: 5px solid #f3f3f3;
        border-top: 5px solid #667eea;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<main>
<div id="loading" class="loading-overlay">
    <div class="spinner"></div>
    <h4 class="mt-3">Loading AI Model...</h4>
    <p>Please allow camera access when prompted</p>
</div>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="pose-info">
                <h3><?php echo $currentPose['name']; ?></h3>
                <p><?php echo $currentPose['description']; ?></p>
            </div>
            
            <h5 class="mb-3">Reference Pose:</h5>
            <img src="<?php echo $currentPose['image']; ?>" class="img-fluid pose-reference" alt="<?php echo $currentPose['name']; ?>">
            
            <div class="feedback-box">
                <h4>Pose Feedback</h4>
                <p id="feedback-text">Position yourself in front of the camera</p>
                <div class="accuracy-meter">
                    <div id="accuracy-fill" class="accuracy-fill" style="width: 0%"></div>
                </div>
                <p class="mt-2"><strong>Accuracy: <span id="accuracy-value">0</span>%</strong></p>
            </div>
            
            <div class="mt-3">
                <a href="ai.php" class="mbtn" style="text-decoration: none;">← Back to Poses</a>
            </div>
        </div>
        
        <div class="col-md-8">
            <center>
                <h4 class="mb-3">Live Camera Feed</h4>
                <div id="canvas-container"></div>
            </center>
        </div>
    </div>
</div>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/p5.js/1.4.0/p5.min.js"></script>
<script src="https://unpkg.com/ml5@latest/dist/ml5.min.js"></script>

<script>
let video;
let poseNet;
let poses = [];
let skeleton;

const currentPose = '<?php echo $pose; ?>';

function setup() {
    const canvas = createCanvas(640, 480);
    canvas.parent('canvas-container');
    
    video = createCapture(VIDEO, videoReady);
    video.size(640, 480);
    video.hide();
}

function videoReady() {
    poseNet = ml5.poseNet(video, modelReady);
    poseNet.on('pose', gotPoses);
}

function modelReady() {
    document.getElementById('loading').classList.add('hidden');
    console.log('PoseNet model loaded!');
}

function gotPoses(results) {
    poses = results;
    if (poses.length > 0) {
        analyzePose(poses[0].pose);
    }
}

function analyzePose(pose) {
    let accuracy = 0;
    let feedback = '';
    
    // Basic pose analysis based on keypoint positions
    const leftShoulder = pose.leftShoulder;
    const rightShoulder = pose.rightShoulder;
    const leftElbow = pose.leftElbow;
    const rightElbow = pose.rightElbow;
    const leftWrist = pose.leftWrist;
    const rightWrist = pose.rightWrist;
    const leftHip = pose.leftHip;
    const rightHip = pose.rightHip;
    const leftKnee = pose.leftKnee;
    const rightKnee = pose.rightKnee;
    
    // Calculate pose accuracy based on detected keypoints
    let detectedPoints = 0;
    let totalPoints = 10;
    
    if (leftShoulder.confidence > 0.5) detectedPoints++;
    if (rightShoulder.confidence > 0.5) detectedPoints++;
    if (leftElbow.confidence > 0.5) detectedPoints++;
    if (rightElbow.confidence > 0.5) detectedPoints++;
    if (leftWrist.confidence > 0.5) detectedPoints++;
    if (rightWrist.confidence > 0.5) detectedPoints++;
    if (leftHip.confidence > 0.5) detectedPoints++;
    if (rightHip.confidence > 0.5) detectedPoints++;
    if (leftKnee.confidence > 0.5) detectedPoints++;
    if (rightKnee.confidence > 0.5) detectedPoints++;
    
    accuracy = Math.round((detectedPoints / totalPoints) * 100);
    
    // Pose-specific feedback
    switch(currentPose) {
        case 'a': // Trikonasana 1
        case 'b': // Trikonasana 2
            if (accuracy >= 70) {
                feedback = 'Good! Keep your arms extended and legs wide.';
            } else if (accuracy >= 40) {
                feedback = 'Try to extend your arms more horizontally.';
            } else {
                feedback = 'Stand sideways to the camera with legs apart.';
            }
            break;
        case 'm': // Parvatasana
            if (accuracy >= 70) {
                feedback = 'Excellent! Maintain the inverted V shape.';
            } else if (accuracy >= 40) {
                feedback = 'Push your hips up higher.';
            } else {
                feedback = 'Get into downward dog position facing the camera.';
            }
            break;
        case 't': // Vrikshasana
            if (accuracy >= 70) {
                feedback = 'Great balance! Keep your standing leg steady.';
            } else if (accuracy >= 40) {
                feedback = 'Try to bring your foot higher on your thigh.';
            } else {
                feedback = 'Stand on one leg facing the camera.';
            }
            break;
        case 'r': // Tadasana
            if (accuracy >= 70) {
                feedback = 'Perfect! Arms stretched above head.';
            } else if (accuracy >= 40) {
                feedback = 'Stretch your arms higher above your head.';
            } else {
                feedback = 'Stand straight with arms raised.';
            }
            break;
        default:
            feedback = 'Position yourself clearly in frame.';
    }
    
    document.getElementById('feedback-text').textContent = feedback;
    document.getElementById('accuracy-value').textContent = accuracy;
    document.getElementById('accuracy-fill').style.width = accuracy + '%';
}

function draw() {
    // Mirror the video
    push();
    translate(width, 0);
    scale(-1, 1);
    image(video, 0, 0, width, height);
    pop();
    
    // Draw skeleton
    if (poses.length > 0) {
        let pose = poses[0].pose;
        let skeleton = poses[0].skeleton;
        
        // Draw skeleton connections
        stroke(255, 0, 100);
        strokeWeight(4);
        for (let i = 0; i < skeleton.length; i++) {
            let partA = skeleton[i][0];
            let partB = skeleton[i][1];
            line(width - partA.position.x, partA.position.y, 
                 width - partB.position.x, partB.position.y);
        }
        
        // Draw keypoints
        fill(0, 255, 150);
        noStroke();
        for (let i = 0; i < pose.keypoints.length; i++) {
            let keypoint = pose.keypoints[i];
            if (keypoint.score > 0.2) {
                ellipse(width - keypoint.position.x, keypoint.position.y, 15, 15);
            }
        }
    }
}
</script>

<?php
require('includes/footer.php');
?>
