<?php
session_start();
// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'arabic_sentence');

// Get wheel items
$wheel_items = [];
$result = mysqli_query($conn, "SELECT * FROM wheel_items ORDER BY id");
while ($row = mysqli_fetch_assoc($result)) {
    $wheel_items[] = $row;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no">
    <meta name="handheldFriendly" content="true">
    <meta name="mobile-web-app-capable" content="yes">
    <title>عجلة الدوران</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Amiri&display=swap" rel="stylesheet">
    <style>
        /* Reset for mobile */
        * {
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }
        
        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        
        body {
            font-family: 'Amiri', serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 10px;
        }
        
        .container {
            max-width: 100%;
            width: 100%;
            margin: 0 auto;
            padding: 10px;
        }
        
        /* Additional styles for beautiful wheel */
        .wheel-section {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 10px;
            width: 100%;
        }
        
        .wheel-title {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
            font-size: clamp(24px, 6vw, 36px);
            font-family: 'Amiri', serif;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
            line-height: 1.3;
            padding: 0 10px;
            word-wrap: break-word;
        }
        
        .wheel-title span {
            color: #667eea;
            display: inline-block;
        }
        
        .wheel-wrapper {
            position: relative;
            width: min(95vw, 95vh, 600px);
            height: min(95vw, 95vh, 600px);
            margin: 0 auto 20px;
            max-width: 600px;
            max-height: 600px;
        }
        
        #wheelCanvas {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            box-shadow: 
                0 10px 20px rgba(0,0,0,0.15),
                inset 0 0 40px rgba(255,255,255,0.3);
            transition: transform 4s cubic-bezier(0.17, 0.67, 0.83, 0.67);
            touch-action: none;
        }
        
        .wheel-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: clamp(50px, 15vw, 80px);
            height: clamp(50px, 15vw, 80px);
            background: radial-gradient(circle, #fff, #f1f1f1);
            border-radius: 50%;
            z-index: 2;
            box-shadow: 
                0 0 15px rgba(0,0,0,0.2),
                inset 0 0 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: center;
            align-items: center;
            border: clamp(2px, 1vw, 4px) solid #2c3e50;
        }
        
        .wheel-center-text {
            font-family: 'Amiri', serif;
            font-weight: bold;
            color: #2c3e50;
            font-size: clamp(10px, 3vw, 14px);
        }
        
        .pointer-container {
            position: absolute;
            top: -5%;
            left: 50%;
            transform: translateX(-50%);
            z-index: 3;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: clamp(30px, 10vw, 40px);
        }
        
        .pointer {
            width: 0;
            height: 0;
            border-left: clamp(10px, 3vw, 15px) solid transparent;
            border-right: clamp(10px, 3vw, 15px) solid transparent;
            border-top: clamp(20px, 6vw, 30px) solid #e74c3c;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
        }
        
        .pointer-base {
            width: clamp(20px, 8vw, 30px);
            height: clamp(10px, 3vw, 15px);
            background: #e74c3c;
            border-radius: 8px 8px 0 0;
            margin-top: -3px;
        }
        
        .spin-button-container {
            text-align: center;
            margin: 20px 0;
            width: 100%;
            padding: 0 10px;
        }
        
        #spin-btn {
            padding: clamp(12px, 4vw, 20px) clamp(30px, 10vw, 60px);
            font-size: clamp(18px, 5vw, 24px);
            border-radius: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            cursor: pointer;
            font-family: 'Amiri', serif;
            font-weight: bold;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            position: relative;
            overflow: hidden;
            width: 100%;
            max-width: 400px;
            min-height: 60px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
        }
        
        #spin-btn:hover, #spin-btn:active {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.6);
        }
        
        #spin-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none !important;
        }
        
        #spin-btn::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: rgba(255,255,255,0.1);
            transform: rotate(45deg);
            transition: all 0.3s ease;
        }
        
        #spin-btn:hover::after, #spin-btn:active::after {
            transform: rotate(45deg) translate(30%, 30%);
        }
        
        /* Result Modal */
        .result-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s ease;
            padding: 20px;
            overflow-y: auto;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal-content {
            background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
            padding: clamp(20px, 5vw, 40px);
            border-radius: 20px;
            text-align: center;
            width: 100%;
            max-width: 800px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            position: relative;
            overflow: hidden;
            animation: modalSlideUp 0.5s ease;
            margin: auto;
        }
        
        @keyframes modalSlideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .modal-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: linear-gradient(90deg, #667eea, #764ba2, #e74c3c, #f1c40f, #2ecc71);
        }
        
        .modal-header {
            margin-bottom: 20px;
        }
        
        .modal-title {
            font-size: clamp(24px, 6vw, 32px);
            color: #2c3e50;
            font-family: 'Amiri', serif;
            margin-bottom: 8px;
            line-height: 1.3;
        }
        
        .modal-subtitle {
            color: #7f8c8d;
            font-size: clamp(14px, 4vw, 18px);
        }
        
        .result-display {
            background: white;
            padding: clamp(15px, 4vw, 30px);
            border-radius: 15px;
            margin: 20px 0;
            border: 2px dashed #667eea;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .arabic-result {
            font-size: clamp(22px, 6vw, 36px);
            color: #2c3e50;
            font-family: 'Amiri', serif;
            line-height: 1.6;
            margin-bottom: 15px;
            text-align: center;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        .english-result {
            font-size: clamp(16px, 4vw, 22px);
            color: #7f8c8d;
            font-style: italic;
            margin-bottom: 10px;
            line-height: 1.4;
        }
        
        .result-explanation {
            font-size: clamp(14px, 4vw, 16px);
            color: #34495e;
            background: #f8f9fa;
            padding: clamp(10px, 3vw, 15px);
            border-radius: 8px;
            margin-top: 15px;
            border-left: 4px solid #667eea;
            text-align: right;
            line-height: 1.5;
        }
        
        .modal-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .modal-btn {
            padding: clamp(12px, 3vw, 15px) clamp(20px, 5vw, 40px);
            font-size: clamp(16px, 4vw, 18px);
            border-radius: 25px;
            border: none;
            cursor: pointer;
            font-family: 'Amiri', serif;
            font-weight: bold;
            transition: all 0.3s ease;
            min-width: min(45vw, 200px);
            min-height: 50px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            flex: 1;
            max-width: 100%;
        }
        
        .next-btn {
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.4);
        }
        
        .next-btn:hover, .next-btn:active {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 204, 113, 0.6);
        }
        
        .spin-again-btn {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
        }
        
        .spin-again-btn:hover, .spin-again-btn:active {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.6);
        }
        
        /* Instructions */
        .instructions {
            background: linear-gradient(135deg, #fffde7 0%, #fff9c4 100%);
            padding: 20px;
            border-radius: 15px;
            margin: 25px auto;
            max-width: 800px;
            border: 2px solid #ffd54f;
            text-align: center;
            width: 100%;
        }
        
        .instructions h3 {
            color: #5d4037;
            margin-bottom: 15px;
            font-family: 'Amiri', serif;
            font-size: clamp(20px, 5vw, 24px);
        }
        
        .instructions p {
            color: #6d4c41;
            line-height: 1.6;
            margin-bottom: 10px;
            font-size: clamp(14px, 4vw, 16px);
        }
        
        /* Wheel legend */
        .wheel-legend {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
            padding: 0 10px;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            background: white;
            padding: 8px 15px;
            border-radius: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            flex: 1;
            min-width: 120px;
            max-width: 200px;
        }
        
        .legend-color {
            width: clamp(15px, 4vw, 20px);
            height: clamp(15px, 4vw, 20px);
            border-radius: 50%;
            margin-left: 8px;
        }
        
        .legend-text {
            font-family: 'Amiri', serif;
            font-size: clamp(12px, 3vw, 14px);
            color: #2c3e50;
        }
        
        /* Navigation */
        .navigation {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            padding: 0 10px;
            flex-wrap: wrap;
        }
        
        .navigation a.btn {
            padding: 12px 25px;
            font-size: 16px;
            text-decoration: none;
            border-radius: 25px;
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: white;
            text-align: center;
            flex: 1;
            min-width: 150px;
            max-width: 300px;
            transition: all 0.3s ease;
        }
        
        .navigation a.btn:hover, .navigation a.btn:active {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        /* Landscape orientation */
        @media (orientation: landscape) and (max-height: 600px) {
            .wheel-section {
                padding: 10px;
            }
            
            .wheel-wrapper {
                width: min(70vh, 400px);
                height: min(70vh, 400px);
                margin-bottom: 10px;
            }
            
            .spin-button-container {
                margin: 10px 0;
            }
            
            .instructions {
                margin: 15px auto;
                padding: 15px;
            }
        }
        
        /* Very small screens */
        @media (max-width: 360px) {
            .wheel-title {
                font-size: 20px;
            }
            
            .modal-btn {
                min-width: 100%;
                margin-bottom: 10px;
            }
            
            .modal-actions {
                flex-direction: column;
            }
            
            .navigation a.btn {
                min-width: 100%;
            }
        }
        
        /* Prevent text size adjustment on iOS */
        @media screen and (max-device-width: 480px) {
            html {
                -webkit-text-size-adjust: 100%;
                text-size-adjust: 100%;
            }
        }
        
        /* Fix for iOS Safari 100vh issue */
        @supports (-webkit-touch-callout: none) {
            .result-modal {
                height: -webkit-fill-available;
            }
        }
        
        /* Loading state */
        .loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            font-size: 24px;
            font-family: 'Amiri', serif;
            color: #2c3e50;
        }
        
        /* Touch device optimizations */
        @media (hover: none) and (pointer: coarse) {
            #spin-btn, .modal-btn, .navigation a.btn {
                min-height: 44px; /* Minimum touch target size for iOS */
            }
            
            .pointer-container {
                top: -8%;
            }
        }
    </style>
</head>
<body>
    <!-- Loading indicator -->
    <div class="loading" style="display: none;" id="loading">
        جاري التحميل...
    </div>
    
    <div class="container">
        <div class="wheel-section">
            <h1 class="wheel-title">🎡 <span>عجلة بناء الجمل العربية</span></h1>
            
            <div class="wheel-wrapper">
                <canvas id="wheelCanvas" width="600" height="600"></canvas>
                <div class="pointer-container">
                    <div class="pointer"></div>
                    <div class="pointer-base"></div>
                </div>
                <div class="wheel-center">
                    <div class="wheel-center-text"></div>
                </div>
            </div>
            
            <div class="spin-button-container">
                <button id="spin-btn" class="btn">🌀 إدار العجلة</button>
            </div>
            
            <div class="instructions">
                <h3>📝 كيفية اللعب</h3>
                <p>1. اضغط على زر "إدار العجلة" لبدء الدوران</p>
                <p>2. ستتوقف العجلة على نوع معين من الجمل</p>
                <p>3. اختر الكلمات المناسبة من القائمة لبناء الجملة</p>
                <p>4. اسحب وأفلت الكلمات في منطقة بناء الجملة</p>
            </div>
        </div>
        
        <!-- Result Modal -->
        <div id="resultModal" class="result-modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">🎊 نتيجة الدوران</h2>
                    <p class="modal-subtitle">تم تحديد نوع الجملة المطلوبة</p>
                </div>
                
                <div class="result-display">
                    <div id="modalArabic" class="arabic-result"></div>
                    <div id="modalEnglish" class="english-result"></div>
                    <div id="modalExplanation" class="result-explanation">
                        يجب بناء جملة تناسب هذا النوع باستخدام الكلمات المناسبة
                    </div>
                </div>
                
                <div class="modal-actions">
                    <button id="nextBtn" class="modal-btn next-btn">➡️ الذهاب إلى بناء الجملة</button>
                    <button id="spinAgainBtn" class="modal-btn spin-again-btn">🔄 إدار مرة أخرى</button>
                </div>
            </div>
        </div>
        
        <div class="navigation">
            <a href="index.php" class="btn">🏠 الصفحة الرئيسية</a>
            <a href="make-sentence.php" class="btn">📝 بناء الجملة مباشرة</a>
        </div>
    </div>
    
    <script>
        const wheelItems = <?php echo json_encode($wheel_items); ?>;
        const colors = [
            '#e74c3c', '#e67e22', '#f1c40f', '#2ecc71',
            '#1abc9c', '#3498db', '#9b59b6', '#34495e',
            '#9b59b6', '#e74c3c', '#2ecc71', '#f1c40f'
        ];
        
        let currentRotation = 0;
        let isSpinning = false;
        let selectedItem = null;
        
        // Show loading
        function showLoading() {
            document.getElementById('loading').style.display = 'flex';
        }
        
        // Hide loading
        function hideLoading() {
            document.getElementById('loading').style.display = 'none';
        }
        
        // Initialize canvas
        const canvas = document.getElementById('wheelCanvas');
        const ctx = canvas.getContext('2d');
        const centerX = canvas.width / 2;
        const centerY = canvas.height / 2;
        const radius = Math.min(centerX, centerY) - 20;
        
        // Function to resize canvas for mobile
        function resizeCanvas() {
            const wheelWrapper = document.querySelector('.wheel-wrapper');
            const containerWidth = wheelWrapper.clientWidth;
            const containerHeight = wheelWrapper.clientHeight;
            
            canvas.width = containerWidth;
            canvas.height = containerHeight;
            
            drawWheel();
        }
        
        // Draw the wheel with beautiful design
        function drawWheel() {
            const currentCenterX = canvas.width / 2;
            const currentCenterY = canvas.height / 2;
            const currentRadius = Math.min(currentCenterX, currentCenterY) - 15;
            
            // Clear canvas
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            // Draw segments
            const segmentAngle = (2 * Math.PI) / wheelItems.length;
            
            for (let i = 0; i < wheelItems.length; i++) {
                const startAngle = i * segmentAngle + currentRotation;
                const endAngle = (i + 1) * segmentAngle + currentRotation;
                
                // Draw segment with gradient
                ctx.beginPath();
                ctx.moveTo(currentCenterX, currentCenterY);
                ctx.arc(currentCenterX, currentCenterY, currentRadius, startAngle, endAngle);
                ctx.closePath();
                
                // Create gradient for segment
                const gradient = ctx.createLinearGradient(
                    currentCenterX + Math.cos(startAngle + segmentAngle/2) * currentRadius/2,
                    currentCenterY + Math.sin(startAngle + segmentAngle/2) * currentRadius/2,
                    currentCenterX + Math.cos(startAngle + segmentAngle/2) * currentRadius,
                    currentCenterY + Math.sin(startAngle + segmentAngle/2) * currentRadius
                );
                gradient.addColorStop(0, colors[i] + 'FF');
                gradient.addColorStop(1, colors[i] + 'AA');
                
                ctx.fillStyle = gradient;
                ctx.fill();
                
                // Add border to segment
                ctx.strokeStyle = '#fff';
                ctx.lineWidth = 1.5;
                ctx.stroke();
                
                // Draw text
                ctx.save();
                ctx.translate(currentCenterX, currentCenterY);
                ctx.rotate(startAngle + segmentAngle / 2);
                ctx.textAlign = 'right';
                ctx.fillStyle = '#fff';
                ctx.font = `bold ${Math.max(12, currentRadius/15)}px "Amiri", serif`;
                ctx.shadowColor = 'rgba(0,0,0,0.5)';
                ctx.shadowBlur = 2;
                ctx.shadowOffsetX = 1;
                ctx.shadowOffsetY = 1;
                
                // Split Arabic text into lines
                const arabicText = wheelItems[i].arabic_text.replace(/<br>/g, '\n');
                const lines = arabicText.split('\n');
                
                // Calculate total text height
                const lineHeight = Math.max(14, currentRadius/12);
                const totalHeight = lines.length * lineHeight;
                
                // Draw each line
                lines.forEach((line, lineIndex) => {
                    ctx.fillText(
                        line.trim(),
                        currentRadius - 25,
                        lineIndex * lineHeight - totalHeight / 2 + lineHeight / 2
                    );
                });
                
                ctx.restore();
            }
            
            // Draw center circle with gradient
            const centerGradient = ctx.createRadialGradient(
                currentCenterX, currentCenterY, 5,
                currentCenterX, currentCenterY, Math.max(20, currentRadius/10)
            );
            centerGradient.addColorStop(0, '#ffffff');
            centerGradient.addColorStop(1, '#f1f1f1');
            
            ctx.beginPath();
            ctx.arc(currentCenterX, currentCenterY, Math.max(20, currentRadius/10), 0, 2 * Math.PI);
            ctx.fillStyle = centerGradient;
            ctx.fill();
            
            ctx.strokeStyle = '#2c3e50';
            ctx.lineWidth = 2;
            ctx.stroke();
            
            // Draw decorative circles in center
            ctx.beginPath();
            ctx.arc(currentCenterX, currentCenterY, Math.max(15, currentRadius/15), 0, 2 * Math.PI);
            ctx.strokeStyle = '#667eea';
            ctx.lineWidth = 1.5;
            ctx.stroke();
            
            ctx.beginPath();
            ctx.arc(currentCenterX, currentCenterY, Math.max(10, currentRadius/20), 0, 2 * Math.PI);
            ctx.strokeStyle = '#e74c3c';
            ctx.lineWidth = 1.5;
            ctx.stroke();
        }
        
        // Spin the wheel
        function spinWheel() {
            if (isSpinning) return;
            
            isSpinning = true;
            const spinBtn = document.getElementById('spin-btn');
            spinBtn.disabled = true;
            spinBtn.textContent = '🌀 جاري الدوران...';
            spinBtn.style.background = 'linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%)';
            
            // Random spin parameters
            const spins = 5 + Math.random() * 3; // 5-8 full spins
            const randomAngle = Math.random() * (2 * Math.PI / wheelItems.length);
            const totalRotation = spins * 2 * Math.PI + randomAngle;
            
            // Animate with easing
            const duration = 4000; // 4 seconds
            const startTime = Date.now();
            const startRotation = currentRotation;
            
            function animate() {
                const now = Date.now();
                const elapsed = now - startTime;
                const progress = Math.min(elapsed / duration, 1);
                
                // Custom easing function for realistic spin
                const easeOutQuart = t => 1 - Math.pow(1 - t, 4);
                currentRotation = startRotation + totalRotation * easeOutQuart(progress);
                
                drawWheel();
                
                if (progress < 1) {
                    requestAnimationFrame(animate);
                } else {
                    // Animation complete
                    isSpinning = false;
                    spinBtn.disabled = false;
                    spinBtn.textContent = '🌀 إدار العجلة';
                    spinBtn.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
                    
                    // Calculate winning segment
                    const normalizedRotation = ((currentRotation % (2 * Math.PI)) + 2 * Math.PI) % (2 * Math.PI);
                    const segmentAngle = (2 * Math.PI) / wheelItems.length;
                    let winningIndex = Math.floor((2 * Math.PI - normalizedRotation) / segmentAngle);
                    winningIndex = (winningIndex + wheelItems.length) % wheelItems.length;
                    
                    selectedItem = wheelItems[winningIndex];
                    
                    // Show result modal after delay
                    setTimeout(() => {
                        showResult(selectedItem);
                    }, 500);
                }
            }
            
            animate();
        }
        
        // Show result in beautiful modal
        function showResult(item) {
            const modal = document.getElementById('resultModal');
            const modalArabic = document.getElementById('modalArabic');
            const modalEnglish = document.getElementById('modalEnglish');
            
            // Set result content
            modalArabic.innerHTML = item.arabic_text.replace(/<br>/g, '<br>');
            modalEnglish.textContent = item.english_description;
            
            // Add explanation based on item type
            const explanation = document.getElementById('modalExplanation');
            if (item.arabic_text.includes('م + خ')) {
                explanation.textContent = 'يجب بناء جملة اسمية (مبتدأ + خبر) مع مراعاة الجنس والعدد المطلوب';
            } else if (item.arabic_text.includes('ف + فا')) {
                if (item.arabic_text.includes('م به')) {
                    explanation.textContent = 'يجب بناء جملة فعلية (فعل + فاعل + مفعول به) مع مراعاة الجنس والعدد المطلوب';
                } else {
                    explanation.textContent = 'يجب بناء جملة فعلية (فعل + فاعل) مع مراعاة الجنس والعدد المطلوب';
                }
            }
            
            // Save to localStorage for next page
            localStorage.setItem('selectedWheelItem', JSON.stringify(item));
            
            // Show modal with animation
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        
        // Go to make sentence page - MODIFIED VERSION
        function goToMakeSentence() {
            const modal = document.getElementById('resultModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
            
            if (selectedItem) {
                // Get item ID
                const itemId = parseInt(selectedItem.id);
                
                // Show loading
                showLoading();
                
                // Redirect based on item ID range
                if (itemId >= 1 && itemId <= 6) {
                    // Items 1-6: Go to existing make-sentence.php (subject-based)
                    setTimeout(() => {
                        window.location.href = 'make-sentence.php?wheel_result=' + encodeURIComponent(JSON.stringify(selectedItem));
                    }, 100);
                } else if (itemId >= 7 && itemId <= 12) {
                    // Items 7-12: Go to new make-sentence-verb.php (verb-based)
                    setTimeout(() => {
                        window.location.href = 'make-sentence-verb.php?wheel_result=' + encodeURIComponent(JSON.stringify(selectedItem));
                    }, 100);
                } else {
                    // Fallback to original page
                    setTimeout(() => {
                        window.location.href = 'make-sentence.php?wheel_result=' + encodeURIComponent(JSON.stringify(selectedItem));
                    }, 100);
                }
            }
        }
        
        // Spin again
        function spinAgain() {
            const modal = document.getElementById('resultModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
            
            // Reset slightly
            currentRotation += 0.1;
            drawWheel();
        }
        
        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Initial resize
            resizeCanvas();
            
            // Draw initial wheel
            drawWheel();
            
            // Spin button
            document.getElementById('spin-btn').addEventListener('click', spinWheel);
            
            // Next button
            document.getElementById('nextBtn').addEventListener('click', goToMakeSentence);
            
            // Spin again button
            document.getElementById('spinAgainBtn').addEventListener('click', spinAgain);
            
            // Close modal when clicking outside
            document.getElementById('resultModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
            });
            
            // Resize canvas on window resize
            window.addEventListener('resize', function() {
                resizeCanvas();
            });
            
            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !isSpinning) {
                    spinWheel();
                }
                if (e.key === 'Escape') {
                    const modal = document.getElementById('resultModal');
                    if (modal.style.display === 'flex') {
                        modal.style.display = 'none';
                        document.body.style.overflow = 'auto';
                    }
                }
            });
            
            // Touch device optimizations
            canvas.addEventListener('touchstart', function(e) {
                e.preventDefault(); // Prevent scrolling when touching canvas
            });
            
            // Hide loading after page load
            setTimeout(hideLoading, 500);
        });
        
        // Handle page visibility change
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                drawWheel();
            }
        });
    </script>
</body>
</html>