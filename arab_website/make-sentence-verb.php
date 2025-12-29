<?php
session_start();
// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'arabic_sentence');

// Get wheel result
$wheelResult = null;
if (isset($_GET['wheel_result'])) {
    $wheelResult = json_decode($_GET['wheel_result'], true);
    $_SESSION['wheel_result'] = $wheelResult;
} elseif (isset($_SESSION['wheel_result'])) {
    $wheelResult = $_SESSION['wheel_result'];
}

// ============ DAPATKAN JAWAPAN DARI ADMIN ============
$correctAnswerFromAdmin = null;
$adminFirstSet = [];
$adminSecondSet = [];

if ($wheelResult && isset($wheelResult['id'])) {
    $wheelItemId = $wheelResult['id'];
    
    // Get the correct answer from wheel_answers table
    $answerQuery = "SELECT correct_words FROM wheel_answers WHERE wheel_item_id = $wheelItemId";
    $answerResult = mysqli_query($conn, $answerQuery);
    
    if (mysqli_num_rows($answerResult) > 0) {
        $answerRow = mysqli_fetch_assoc($answerResult);
        $correctAnswerFromAdmin = json_decode($answerRow['correct_words'], true);
        
        if ($correctAnswerFromAdmin && isset($correctAnswerFromAdmin['first_set'])) {
            $adminFirstSet = $correctAnswerFromAdmin['first_set'];
            $adminSecondSet = $correctAnswerFromAdmin['second_set'];
        }
    }
}

// ============ DAPATKAN KATA-KATA DARI DATABASE ============
// Get verbs from database
$verbWords = [];
$verbQuery = "SELECT * FROM arabic_words WHERE category = 'verb'";
$verbResult = mysqli_query($conn, $verbQuery);
while ($row = mysqli_fetch_assoc($verbResult)) {
    $verbWords[] = [
        'word' => $row['arabic_word'],
        'gender' => $row['gender'],
        'number' => $row['number_type'],
        'id' => $row['id'], // ID dari database - PENTING untuk sync
        'category' => 'verb'
    ];
}

// Get subjects from database
$subjectWords = [];
$subjectQuery = "SELECT * FROM arabic_words WHERE category = 'subject'";
$subjectResult = mysqli_query($conn, $subjectQuery);
while ($row = mysqli_fetch_assoc($subjectResult)) {
    $subjectWords[] = [
        'word' => $row['arabic_word'],
        'gender' => $row['gender'],
        'number' => $row['number_type'],
        'id' => $row['id'], // ID dari database - PENTING untuk sync
        'category' => 'subject'
    ];
}

// Get objects from database
$objectWords = [];
$objectQuery = "SELECT * FROM arabic_words WHERE category = 'object'";
$objectResult = mysqli_query($conn, $objectQuery);
while ($row = mysqli_fetch_assoc($objectResult)) {
    $objectWords[] = [
        'word' => $row['arabic_word'],
        'gender' => $row['gender'],
        'number' => $row['number_type'],
        'id' => $row['id'], // ID dari database - PENTING untuk sync
        'category' => 'object'
    ];
}

// If no objects in database, add some defaults
if (empty($objectWords)) {
    $objectWords = [
        ['word' => 'الدَّرْسَ', 'gender' => 'masculine', 'number' => 'singular', 'id' => 60, 'category' => 'object'],
        ['word' => 'الكِتَابَ', 'gender' => 'masculine', 'number' => 'singular', 'id' => 61, 'category' => 'object'],
        ['word' => 'القَلَمَ', 'gender' => 'masculine', 'number' => 'singular', 'id' => 62, 'category' => 'object'],
        ['word' => 'الطَّعَامَ', 'gender' => 'masculine', 'number' => 'singular', 'id' => 63, 'category' => 'object'],
        ['word' => 'المَاءَ', 'gender' => 'masculine', 'number' => 'singular', 'id' => 64, 'category' => 'object'],
        ['word' => 'الشَّايَ', 'gender' => 'masculine', 'number' => 'singular', 'id' => 65, 'category' => 'object']
    ];
}

// ============ SHUFFLE ALL WORDS ============
// Shuffle all arrays to make them random
shuffle($verbWords);
shuffle($subjectWords);
shuffle($objectWords);

$wordExamples = [
    'verbs' => $verbWords,
    'subjects' => $subjectWords,
    'objects' => $objectWords
];

// Determine requirements from wheel result
$required_gender = '';
$required_number = '';

if ($wheelResult) {
    $text = $wheelResult['arabic_text'];
    
    // Extract gender
    if (strpos($text, 'مذكر') !== false) {
        $required_gender = 'masculine';
    } elseif (strpos($text, 'مؤنث') !== false) {
        $required_gender = 'feminine';
    }
    
    // Extract number
    if (strpos($text, 'مفرد') !== false) {
        $required_number = 'singular';
    } elseif (strpos($text, 'مثنى') !== false) {
        $required_number = 'dual';
    } elseif (strpos($text, 'جمع') !== false) {
        $required_number = 'plural';
    }
}

// ============ PASS VARIABLES TO JAVASCRIPT ============
$adminFirstSetJson = isset($adminFirstSet) ? json_encode($adminFirstSet) : '[]';
$adminSecondSetJson = isset($adminSecondSet) ? json_encode($adminSecondSet) : '[]';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>بناء الجملة الفعلية</title>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --box1-color: #e74c3c;  /* فعل - أحمر */
            --box2-color: #3498db;  /* فاعل - أزرق */
            --box3-color: #2ecc71;  /* مفعول به - أخضر */
            --purple-color: #9b59b6; /* Ungu untuk shuffle */
            --light-bg: #f8f9fa;
            --dark-bg: #212529;
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --hover-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            --border-radius: 16px;
            --mobile-padding: 10px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            font-size: 16px;
            -webkit-text-size-adjust: 100%;
        }

        body {
            font-family: 'Tajawal', 'Amiri', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: #333;
            margin: 0;
            padding: var(--mobile-padding);
            min-height: 100vh;
            direction: rtl;
            overflow-x: hidden;
            -webkit-tap-highlight-color: transparent;
        }

        .container {
            max-width: 1800px;
            margin: 0 auto;
            animation: fadeIn 0.8s ease-out;
            width: 100%;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 {
            text-align: center;
            color: var(--box1-color);
            font-size: clamp(1.5rem, 5vw, 2.8rem);
            margin-bottom: 20px;
            padding: 15px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            position: relative;
            overflow: hidden;
            line-height: 1.4;
            word-break: break-word;
        }

        h1:before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 6px;
            height: 100%;
            background: linear-gradient(to bottom, #e74c3c, #c0392b);
        }

        /* Admin Answer Info */
        .admin-answer-info {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            padding: 12px;
            border-radius: var(--border-radius);
            margin-bottom: 15px;
            text-align: center;
            font-size: 0.95rem;
        }

        /* Shuffle Controls */
        .shuffle-controls {
            background: linear-gradient(135deg, #9b59b6, #8e44ad);
            color: white;
            padding: 15px;
            border-radius: var(--border-radius);
            margin: 15px 0;
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: center;
            box-shadow: var(--card-shadow);
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .shuffle-header {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
            font-weight: bold;
        }

        .shuffle-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
            width: 100%;
        }

        .shuffle-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 12px 20px;
            border-radius: 50px;
            font-family: 'Tajawal', sans-serif;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            backdrop-filter: blur(10px);
            min-height: 50px;
        }

        .shuffle-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .shuffle-btn:active {
            transform: translateY(-1px);
        }

        .shuffle-btn.full-shuffle {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }

        .shuffle-btn.category-shuffle {
            background: linear-gradient(135deg, #3498db, #2980b9);
        }

        .shuffle-info {
            font-size: 0.85rem;
            opacity: 0.9;
            text-align: center;
            padding: 8px;
            background: rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            width: 100%;
        }

        /* Wheel Result Box */
        .wheel-result-box {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            padding: 20px;
            border-radius: var(--border-radius);
            margin-bottom: 20px;
            box-shadow: var(--card-shadow);
            animation: pulse 2s infinite;
            position: relative;
            overflow: hidden;
            transition: var(--transition);
            text-align: center;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(231, 76, 60, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(231, 76, 60, 0); }
            100% { box-shadow: 0 0 0 0 rgba(231, 76, 60, 0); }
        }

        .wheel-result-box:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }

        .wheel-result-box .arabic-text {
            font-size: clamp(1.5rem, 6vw, 2.2rem);
            font-weight: bold;
            margin-bottom: 10px;
            font-family: 'Amiri', serif;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            line-height: 1.5;
        }

        .wheel-result-box .english-text {
            font-size: clamp(0.9rem, 3vw, 1.2rem);
            opacity: 0.9;
            padding: 10px;
            background: rgba(255,255,255,0.15);
            border-radius: 12px;
            backdrop-filter: blur(10px);
            line-height: 1.5;
        }

        /* Workspace - Duo Sentence Builder */
        .workspace {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        @media (min-width: 1024px) {
            .workspace {
                grid-template-columns: 1fr 2fr;
                gap: 30px;
            }
        }

        /* Word Bank */
        .word-bank {
            background: white;
            border-radius: var(--border-radius);
            padding: 20px;
            box-shadow: var(--card-shadow);
            height: fit-content;
            max-height: 600px;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        @media (min-width: 1024px) {
            .word-bank {
                max-height: 800px;
            }
        }

        .category-box {
            background: var(--light-bg);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            border-right: 5px solid;
            transition: var(--transition);
        }

        .category-box.box1-category {
            border-right-color: var(--box1-color);
        }

        .category-box.box2-category {
            border-right-color: var(--box2-color);
        }

        .category-box.box3-category {
            border-right-color: var(--box3-color);
        }

        .category-title {
            font-size: clamp(1.1rem, 4vw, 1.4rem);
            font-weight: bold;
            margin-bottom: 12px;
            color: #2c3e50;
            padding-bottom: 8px;
            border-bottom: 2px solid rgba(0,0,0,0.1);
            text-align: center;
            font-family: 'Amiri', serif;
        }

        .box1-category .category-title {
            color: var(--box1-color);
        }

        .box2-category .category-title {
            color: var(--box2-color);
        }

        .box3-category .category-title {
            color: var(--box3-color);
        }

        .word-items {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 12px;
        }

        @media (max-width: 480px) {
            .word-items {
                grid-template-columns: 1fr;
            }
        }

        @media (min-width: 768px) {
            .word-items {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            }
        }

        .word-item {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px;
            cursor: grab;
            transition: var(--transition);
            font-family: 'Amiri', serif;
            font-size: clamp(1.2rem, 4vw, 1.5rem);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            position: relative;
            overflow: hidden;
            text-align: center;
            user-select: none;
            -webkit-user-drag: element;
            touch-action: manipulation;
            animation: fadeInUp 0.5s ease-out;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .word-item:active {
            cursor: grabbing;
            transform: scale(0.98);
        }

        .word-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .word-item.dragging {
            opacity: 0.7;
            transform: scale(0.95);
            cursor: grabbing;
        }

        .box1-category .word-item:hover {
            border-color: var(--box1-color);
            background: linear-gradient(135deg, #fff5f5 0%, #ffeaea 100%);
        }

        .box2-category .word-item:hover {
            border-color: var(--box2-color);
            background: linear-gradient(135deg, #f0f8ff 0%, #e6f2ff 100%);
        }

        .box3-category .word-item:hover {
            border-color: var(--box3-color);
            background: linear-gradient(135deg, #f8fff8 0%, #e8ffe8 100%);
        }

        .arabic-word {
            font-weight: bold;
            color: #2c3e50;
            font-size: clamp(1.3rem, 4vw, 1.8rem);
            line-height: 1.6;
            margin-bottom: 5px;
            word-break: break-word;
        }

        .word-details {
            display: flex;
            flex-direction: column;
            gap: 5px;
            width: 100%;
            margin-top: 5px;
        }

        .word-tags {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 5px;
        }

        .word-tag {
            background: #f0f0f0;
            padding: 3px 8px;
            border-radius: 15px;
            font-size: 0.75rem;
            color: #555;
        }

        /* Sentence Building Area */
        .sentence-area {
            background: white;
            border-radius: var(--border-radius);
            padding: 20px;
            box-shadow: var(--card-shadow);
        }

        .sentence-duo-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        @media (min-width: 768px) {
            .sentence-duo-container {
                grid-template-columns: 1fr 1fr;
                gap: 30px;
            }
        }

        .sentence-box {
            min-height: 200px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 3px dashed #ccc;
            border-radius: 15px;
            padding: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: flex-start;
            justify-content: flex-start;
            transition: var(--transition);
            touch-action: none;
        }

        @media (min-width: 768px) {
            .sentence-box {
                min-height: 250px;
            }
        }

        .sentence-box.active-drop {
            background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
            border-color: var(--box1-color);
            border-style: solid;
        }

        .sentence-box.box1-drop {
            border-top: 6px solid var(--box1-color);
        }

        .sentence-box.box2-drop {
            border-top: 6px solid var(--box3-color);
        }

        .sentence-box h4 {
            text-align: center;
            color: #495057;
            margin-bottom: 12px;
            width: 100%;
            font-size: 1.1rem;
        }

        .sentence-word {
            background: linear-gradient(135deg, #6c757d, #495057);
            color: white;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: clamp(1.2rem, 4vw, 1.5rem);
            font-family: 'Amiri', serif;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: move;
            transition: var(--transition);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            position: relative;
            user-select: none;
            -webkit-user-drag: element;
            touch-action: none;
            max-width: 100%;
            word-break: break-word;
        }

        @media (min-width: 768px) {
            .sentence-word {
                padding: 12px 20px;
            }
        }

        .sentence-word:active {
            cursor: grabbing;
        }

        .sentence-word:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }

        .sentence-word.box1-word {
            background: linear-gradient(135deg, var(--box1-color), #c0392b);
        }

        .sentence-word.box2-word {
            background: linear-gradient(135deg, var(--box2-color), #2980b9);
        }

        .sentence-word.box3-word {
            background: linear-gradient(135deg, var(--box3-color), #27ae60);
        }

        .delete-btn {
            background: rgba(255,255,255,0.2);
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
            flex-shrink: 0;
        }

        .delete-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: scale(1.1);
        }

        .empty-message {
            text-align: center;
            width: 100%;
            color: #aaa;
            font-size: 1rem;
            padding: 15px;
            margin: auto;
            line-height: 1.5;
        }

        /* Sentence Type Instructions */
        .sentence-instruction {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 15px;
            border-right: 4px solid;
            font-size: 1rem;
            color: #495057;
            text-align: center;
            line-height: 1.5;
        }

        .sentence-instruction.box1-instruction {
            border-right-color: var(--box1-color);
            background: linear-gradient(135deg, #fff5f5 0%, #ffeaea 100%);
        }

        .sentence-instruction.box2-instruction {
            border-right-color: var(--box3-color);
            background: linear-gradient(135deg, #f8fff8 0%, #e8ffe8 100%);
        }

        .sentence-instruction i {
            margin-left: 8px;
            color: inherit;
        }

        /* Final Sentence Display */
        .final-sentence-area {
            background: white;
            border-radius: var(--border-radius);
            padding: 20px;
            margin: 30px 0;
            box-shadow: var(--card-shadow);
            text-align: center;
            border-top: 6px solid #9b59b6;
        }

        @media (min-width: 768px) {
            .final-sentence-area {
                padding: 30px;
            }
        }

        .final-sentence-area h3 {
            color: #9b59b6;
            margin-bottom: 15px;
            font-size: clamp(1.3rem, 4vw, 2rem);
        }

        .sentence-display {
            background: linear-gradient(135deg, #f9f0ff 0%, #e8d4ff 100%);
            padding: 15px;
            border-radius: 12px;
            border: 2px solid #9b59b6;
            min-height: 80px;
            font-family: 'Amiri', serif;
            font-size: clamp(1.3rem, 4vw, 2rem);
            line-height: 1.6;
            color: #2c3e50;
            text-align: center;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 15px;
            word-break: break-word;
        }

        @media (min-width: 768px) {
            .sentence-display {
                padding: 20px;
                min-height: 100px;
            }
        }

        .sentence-display:not(:empty) {
            box-shadow: 0 10px 25px rgba(155, 89, 182, 0.2);
        }

        .sentence-item {
            padding: 12px;
            background: white;
            border-radius: 8px;
            border-left: 4px solid;
            position: relative;
        }

        @media (min-width: 768px) {
            .sentence-item {
                padding: 15px;
            }
        }

        .sentence-item.box1-item {
            border-left-color: var(--box1-color);
            background: linear-gradient(135deg, #fff5f5 0%, #ffeaea 100%);
        }

        .sentence-item.box2-item {
            border-left-color: var(--box3-color);
            background: linear-gradient(135deg, #f8fff8 0%, #e8ffe8 100%);
        }

        .sentence-item.empty {
            color: #aaa;
            font-style: italic;
        }

        .sentence-item-label {
            position: absolute;
            top: -8px;
            right: 10px;
            background: white;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .box1-item .sentence-item-label {
            color: var(--box1-color);
            border: 1px solid var(--box1-color);
        }

        .box2-item .sentence-item-label {
            color: var(--box3-color);
            border: 1px solid var(--box3-color);
        }

        /* Validation Result */
        .validation-result {
            padding: 15px;
            border-radius: 10px;
            margin: 15px 0;
            display: none;
            animation: fadeIn 0.5s ease-out;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        @media (min-width: 768px) {
            .validation-result {
                padding: 20px;
                font-size: 1rem;
            }
        }

        .validation-result.correct {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            border-right: 4px solid #28a745;
            color: #155724;
        }

        .validation-result.incorrect {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            border-right: 4px solid #dc3545;
            color: #721c24;
        }

        .validation-result.warning {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            border-right: 4px solid #ffc107;
            color: #856404;
        }

        /* Actions */
        .sentence-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
            margin: 20px 0;
        }

        @media (min-width: 768px) {
            .sentence-actions {
                grid-template-columns: repeat(4, 1fr);
                gap: 15px;
            }
        }

        .btn {
            background: linear-gradient(135deg, var(--box1-color), #c0392b);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 50px;
            font-family: 'Tajawal', sans-serif;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
            text-align: center;
            text-decoration: none;
            min-height: 50px;
            touch-action: manipulation;
        }

        @media (min-width: 768px) {
            .btn {
                padding: 15px 25px;
                font-size: 1.1rem;
            }
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.4);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        .btn.success {
            background: linear-gradient(135deg, var(--box3-color), #27ae60);
        }

        .btn.warning {
            background: linear-gradient(135deg, #f39c12, #e67e22);
        }

        .btn.secondary {
            background: linear-gradient(135deg, #6c757d, #495057);
        }

        .hint-btn {
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            color: #333;
        }

        .speak-btn {
            background: linear-gradient(135deg, #a1c4fd, #c2e9fb);
            color: #333;
        }

        /* Navigation */
        .navigation {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            margin-top: 30px;
        }

        @media (min-width: 768px) {
            .navigation {
                grid-template-columns: 1fr 1fr;
                gap: 20px;
            }
        }

        .sentence-info {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-top: 12px;
            font-size: 0.85rem;
            color: #666;
            gap: 8px;
        }

        @media (min-width: 768px) {
            .sentence-info {
                font-size: 0.9rem;
            }
        }

        .sentence-info span {
            font-weight: bold;
            color: var(--box1-color);
        }

        /* Popup Styles */
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.85);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            animation: fadeIn 0.3s ease;
            padding: 20px;
        }

        .popup-content {
            background: white;
            border-radius: var(--border-radius);
            padding: 30px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            animation: popIn 0.4s ease;
            position: relative;
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes popIn {
            from { opacity: 0; transform: scale(0.9) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .popup-icon {
            font-size: clamp(2.5rem, 10vw, 4rem);
            margin-bottom: 15px;
        }

        .popup-title {
            font-size: clamp(1.5rem, 5vw, 2.2rem);
            margin-bottom: 12px;
            color: #2c3e50;
            font-family: 'Amiri', serif;
            line-height: 1.4;
        }

        .popup-message {
            font-size: clamp(1rem, 4vw, 1.3rem);
            color: #555;
            margin-bottom: 25px;
            line-height: 1.6;
            font-family: 'Tajawal', sans-serif;
        }

        .popup-buttons {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            margin-top: 20px;
        }

        @media (min-width: 480px) {
            .popup-buttons {
                grid-template-columns: 1fr 1fr;
            }
        }

        .popup-btn {
            padding: 12px 20px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            font-family: 'Tajawal', sans-serif;
            text-decoration: none;
        }

        @media (min-width: 768px) {
            .popup-btn {
                padding: 12px 30px;
                font-size: 1.1rem;
            }
        }

        .popup-btn.play-again {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }

        .popup-btn.home {
            background: linear-gradient(135deg, #9b59b6, #8e44ad);
            color: white;
        }

        .popup-btn.try-again {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
        }

        .popup-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .popup-btn:active {
            transform: translateY(0);
        }

        .success-popup .popup-icon {
            color: #27ae60;
        }

        .success-popup .popup-title {
            color: #27ae60;
        }

        .error-popup .popup-icon {
            color: #e74c3c;
        }

        .error-popup .popup-title {
            color: #e74c3c;
        }

        /* Mobile-specific improvements */
        @media (max-width: 767px) {
            .word-bank {
                padding: 15px;
            }
            
            .category-box {
                padding: 12px;
                margin-bottom: 15px;
            }
            
            .sentence-area {
                padding: 15px;
            }
            
            .sentence-box {
                padding: 15px;
                min-height: 180px;
            }
            
            .arabic-word {
                font-size: 1.4rem;
            }
            
            .sentence-word {
                font-size: 1.3rem;
                padding: 8px 14px;
            }
            
            .delete-btn {
                width: 24px;
                height: 24px;
                font-size: 0.9rem;
            }
            
            .final-sentence-area {
                padding: 15px;
                margin: 20px 0;
            }
            
            .sentence-display {
                padding: 12px;
                font-size: 1.4rem;
                min-height: 70px;
            }
            
            .shuffle-buttons {
                grid-template-columns: 1fr;
            }
        }

        /* Very small screens */
        @media (max-width: 360px) {
            body {
                padding: 5px;
            }
            
            h1 {
                padding: 10px;
                margin-bottom: 10px;
            }
            
            .wheel-result-box {
                padding: 15px;
            }
            
            .word-item {
                padding: 10px;
            }
            
            .sentence-actions {
                grid-template-columns: 1fr;
            }
            
            .btn {
                width: 100%;
            }
        }

        /* Landscape mode adjustments */
        @media (max-height: 600px) and (orientation: landscape) {
            .word-bank {
                max-height: 400px;
            }
            
            .sentence-box {
                min-height: 150px;
            }
            
            .final-sentence-area {
                margin: 15px 0;
            }
        }

        /* High-resolution screens */
        @media (min-width: 1200px) {
            .container {
                padding: 0 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Popup Success -->
    <div id="successPopup" class="popup-overlay success-popup">
        <div class="popup-content">
            <div class="popup-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <h2 class="popup-title">أحسنت! إجابتك صحيحة</h2>
            <p class="popup-message">ممتاز! لقد نجحت في بناء الجملة الفعلية بشكل صحيح.</p>
            <div class="popup-buttons">
                <button class="popup-btn play-again" onclick="playAgain()">
                    <i class="fas fa-redo"></i> العب مرة أخرى
                </button>
                <button class="popup-btn home" onclick="goHome()">
                    <i class="fas fa-home"></i> الصفحة الرئيسية
                </button>
            </div>
        </div>
    </div>

    <!-- Popup Error -->
    <div id="errorPopup" class="popup-overlay error-popup">
        <div class="popup-content">
            <div class="popup-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h2 class="popup-title">إجابتك غير صحيحة</h2>
            <p class="popup-message">ليس صحيحاً، حاول مجدداً لبناء الجملة الفعلية بشكل صحيح.</p>
            <div class="popup-buttons">
                <button class="popup-btn try-again" onclick="closePopup()">
                    <i class="fas fa-redo"></i> حاول مرة أخرى
                </button>
                <button class="popup-btn home" onclick="goHome()">
                    <i class="fas fa-home"></i> الصفحة الرئيسية
                </button>
            </div>
        </div>
    </div>

    <div class="container">
        <h1>⚡ بناء الجملة الفعلية (نوعين من الجمل)</h1>
        
        <?php if ($wheelResult): ?>
        <div class="wheel-result-box">
            <div class="arabic-text"><?php echo $wheelResult['arabic_text']; ?></div>
            <div class="english-text"><?php echo $wheelResult['english_description']; ?></div>
        </div>
        <?php endif; ?>

        <?php if ($correctAnswerFromAdmin): ?>
        <div class="admin-answer-info">
            <i class="fas fa-user-shield"></i> 
            <strong>معلومة:</strong> يوجد إجابات صحيحة معينة من قبل المشرف
        </div>
        <?php else: ?>
        <div class="admin-answer-info" style="background: linear-gradient(135deg, #f39c12, #e67e22);">
            <i class="fas fa-exclamation-triangle"></i> 
            <strong>ملاحظة:</strong> لم يتم تعيين إجابات صحيحة من قبل المشرف بعد
        </div>
        <?php endif; ?>

        <!-- Shuffle Controls -->
        <div class="shuffle-controls">
            <div class="shuffle-header">
                <i class="fas fa-random"></i>
                <span>إعادة ترتيب الخيارات</span>
            </div>
            <div class="shuffle-buttons">
                <button class="shuffle-btn full-shuffle" onclick="shuffleAllWords()">
                    <i class="fas fa-random"></i> إعادة ترتيب جميع الكلمات
                </button>
                <button class="shuffle-btn category-shuffle" onclick="shuffleByCategory()">
                    <i class="fas fa-layer-group"></i> إعادة ترتيب كل فئة
                </button>
            </div>
            <div class="shuffle-info">
                <i class="fas fa-info-circle"></i> الكلمات معروضة بشكل عشوائي (غير مرتبة)
            </div>
        </div>

        <div class="workspace">
            <!-- Word Bank -->
            <div class="word-bank">
                <h3 style="text-align: center; color: var(--box1-color); margin-bottom: 20px;">
                    <i class="fas fa-book-open"></i> بنك الكلمات (خيارات الإجابة)
                </h3>
                
                <!-- Category 1: فعل (Verbs) -->
                <div class="category-box box1-category">
                    <h4 class="category-title">
                        <i class="fas fa-bolt"></i> فعل
                    </h4>
                    
                    <div class="word-items" id="verb-items">
                        <?php foreach ($wordExamples['verbs'] as $index => $verb): ?>
                            <div class="word-item draggable-word" draggable="true" 
                                 data-id="<?php echo $verb['id']; ?>"
                                 data-word="<?php echo htmlspecialchars($verb['word']); ?>"
                                 data-category="verb"
                                 data-gender="<?php echo $verb['gender']; ?>"
                                 data-number="<?php echo $verb['number']; ?>">
                                <span class="arabic-word">
                                    <?php echo htmlspecialchars($verb['word']); ?>
                                </span>
                                <div class="word-details">
                                    <div class="word-tags">
                                        <span class="word-tag">
                                            <?php 
                                                echo $verb['gender'] == 'masculine' ? 'مذكر' : 'مؤنث';
                                                echo ' • ' . ($verb['number'] == 'singular' ? 'مفرد' : 
                                                      ($verb['number'] == 'dual' ? 'مثنى' : 'جمع'));
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Category 2: فاعل (Subjects) -->
                <div class="category-box box2-category">
                    <h4 class="category-title">
                        <i class="fas fa-user"></i> فاعل
                    </h4>
                    
                    <div class="word-items" id="subject-items">
                        <?php foreach ($wordExamples['subjects'] as $index => $subject): ?>
                            <div class="word-item draggable-word" draggable="true" 
                                 data-id="<?php echo $subject['id']; ?>"
                                 data-word="<?php echo htmlspecialchars($subject['word']); ?>"
                                 data-category="subject"
                                 data-gender="<?php echo $subject['gender']; ?>"
                                 data-number="<?php echo $subject['number']; ?>">
                                <span class="arabic-word">
                                    <?php echo htmlspecialchars($subject['word']); ?>
                                </span>
                                <div class="word-details">
                                    <div class="word-tags">
                                        <span class="word-tag">
                                            <?php 
                                                echo $subject['gender'] == 'masculine' ? 'مذكر' : 'مؤنث';
                                                echo ' • ' . ($subject['number'] == 'singular' ? 'مفرد' : 
                                                      ($subject['number'] == 'dual' ? 'مثنى' : 'جمع'));
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Category 3: مفعول به (Objects) -->
                <div class="category-box box3-category">
                    <h4 class="category-title">
                        <i class="fas fa-bullseye"></i> مفعول به
                    </h4>
                    
                    <div class="word-items" id="object-items">
                        <?php foreach ($wordExamples['objects'] as $index => $object): ?>
                            <div class="word-item draggable-word" draggable="true" 
                                 data-id="<?php echo $object['id']; ?>"
                                 data-word="<?php echo htmlspecialchars($object['word']); ?>"
                                 data-category="object"
                                 data-gender="<?php echo $object['gender']; ?>"
                                 data-number="<?php echo $object['number']; ?>">
                                <span class="arabic-word">
                                    <?php echo htmlspecialchars($object['word']); ?>
                                </span>
                                <div class="word-details">
                                    <div class="word-tags">
                                        <span class="word-tag">
                                            <?php 
                                                echo $object['gender'] == 'masculine' ? 'مذكر' : 'مؤنث';
                                                echo ' • ' . ($object['number'] == 'singular' ? 'مفرد' : 
                                                      ($object['number'] == 'dual' ? 'مثنى' : 'جمع'));
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <!-- Sentence Building Area -->
            <div class="sentence-area">
                <h3 style="text-align: center; color: var(--box1-color); margin-bottom: 20px;">
                    <i class="fas fa-magic"></i> منطقة بناء الجمل
                </h3>
                
                <div class="sentence-duo-container">
                    <!-- Sentence 1: فعل + فاعل -->
                    <div class="sentence-container">
                        <div class="sentence-instruction box1-instruction">
                            <i class="fas fa-exclamation-circle"></i>
                            <strong>الجملة الأولى: فعل + فاعل</strong>
                        </div>
                        <div id="sentence-box1" class="sentence-box box1-drop" 
                             ondragover="allowDrop(event)" 
                             ondragenter="highlightDropArea(event, 1)"
                             ondragleave="unhighlightDropArea(event, 1)"
                             ondrop="dropWord(event, 1)">
                            <p id="empty-message1" class="empty-message">
                                <i class="fas fa-arrow-down fa-2x" style="margin-bottom: 10px; display: block;"></i>
                                اسحب فعل ثم فاعل هنا
                            </p>
                        </div>
                        <div class="sentence-info">
                            <span>المطلوب: فعل واحد + فاعل واحد</span>
                            <span id="sentence1-status" style="color: #6c757d;">لم يبدأ</span>
                        </div>
                    </div>
                    
                    <!-- Sentence 2: مفعول به + فعل + فاعل -->
                    <div class="sentence-container">
                        <div class="sentence-instruction box2-instruction">
                            <i class="fas fa-exclamation-circle"></i>
                            <strong>الجملة الثانية: مفعول به + فعل + فاعل</strong>
                        </div>
                        <div id="sentence-box2" class="sentence-box box2-drop" 
                             ondragover="allowDrop(event)" 
                             ondragenter="highlightDropArea(event, 2)"
                             ondragleave="unhighlightDropArea(event, 2)"
                             ondrop="dropWord(event, 2)">
                            <p id="empty-message2" class="empty-message">
                                <i class="fas fa-arrow-down fa-2x" style="margin-bottom: 10px; display: block;"></i>
                                اسحب مفعول به ثم فعل ثم فاعل هنا
                            </p>
                        </div>
                        <div class="sentence-info">
                            <span>المطلوب: مفعول به + فعل + فاعل</span>
                            <span id="sentence2-status" style="color: #6c757d;">لم يبدأ</span>
                        </div>
                    </div>
                </div>
                
                <div id="validation-result" class="validation-result"></div>
                
                <div class="sentence-actions">
                    <button onclick="validateAndShowPopup()" class="btn success">
                        <i class="fas fa-check-double"></i> تحقق من الجملتين
                    </button>
                    <button onclick="showHint()" class="btn hint-btn">
                        <i class="fas fa-lightbulb"></i> الحصول على تلميح
                    </button>
                    <button onclick="speakBothSentences()" class="btn speak-btn">
                        <i class="fas fa-volume-up"></i> نطق الجملتين
                    </button>
                    <button onclick="clearAllSentences()" class="btn secondary">
                        <i class="fas fa-trash-alt"></i> مسح الكل
                    </button>
                </div>
                
                <!-- Final Sentences Display -->
                <div class="final-sentence-area">
                    <h3><i class="fas fa-language"></i> الجملتان النهائيتان</h3>
                    <div id="final-sentences" class="sentence-display">
                        <div id="final-sentence1" class="sentence-item box1-item empty">
                            <span class="sentence-item-label">الجملة الأولى</span>
                            فعل + فاعل: ...
                        </div>
                        <div id="final-sentence2" class="sentence-item box2-item empty">
                            <span class="sentence-item-label">الجملة الثانية</span>
                            مفعول به + فعل + فاعل: ...
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="navigation">
            <a href="index.php" class="btn">
                <i class="fas fa-home"></i> الصفحة الرئيسية
            </a>
            <a href="spin-wheel.php" class="btn">
                <i class="fas fa-sync-alt"></i> العجلة
            </a>
        </div>
    </div>
    
    <script>
        let sentence1Words = []; // Kotak pertama: فعل + فاعل
        let sentence2Words = []; // Kotak kedua: مفعول به + فعل + فاعل
        let draggedWord = null;
        
        // Admin answers
        const adminFirstSet = <?php echo $adminFirstSetJson ?: '[]'; ?>;
        const adminSecondSet = <?php echo $adminSecondSetJson ?: '[]'; ?>;
        const hasAdminAnswers = adminFirstSet.length > 0 && adminSecondSet.length > 0;
        
        // Initialize drag and drop
        document.addEventListener('DOMContentLoaded', function() {
            // Add drag events to word items
            const draggableWords = document.querySelectorAll('.draggable-word');
            draggableWords.forEach(word => {
                word.addEventListener('dragstart', handleDragStart);
                word.addEventListener('dragend', handleDragEnd);
                word.addEventListener('touchstart', handleTouchStart, { passive: false });
            });
            
            // Add drag events to sentence boxes
            const sentenceBoxes = document.querySelectorAll('.sentence-box');
            sentenceBoxes.forEach(box => {
                box.addEventListener('dragover', handleDragOver);
                box.addEventListener('dragenter', handleDragEnter);
                box.addEventListener('dragleave', handleDragLeave);
                box.addEventListener('drop', handleDrop);
                box.addEventListener('touchmove', handleTouchMove, { passive: false });
                box.addEventListener('touchend', handleTouchEnd, { passive: false });
            });
            
            // Initialize speech synthesis
            if ('speechSynthesis' in window) {
                speechSynthesis.getVoices();
            }
            
            updateSentenceDisplay();
            
            // Show info about admin answers
            if (hasAdminAnswers) {
                console.log('✅ هناك إجابات معينة من قبل المشرف:');
                console.log('المجموعة الأولى:', adminFirstSet);
                console.log('المجموعة الثانية:', adminSecondSet);
            }
            
            // Add resize listener for mobile orientation changes
            window.addEventListener('resize', handleResize);
        });
        
        function handleResize() {
            // Force reflow for mobile orientation changes
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                document.body.style.overflow = '';
            }, 100);
        }
        
        // Touch support for mobile devices
        let touchStartX = 0;
        let touchStartY = 0;
        let currentTouchElement = null;
        
        function handleTouchStart(e) {
            e.preventDefault();
            const touch = e.touches[0];
            touchStartX = touch.clientX;
            touchStartY = touch.clientY;
            currentTouchElement = this;
            
            // Add active class for visual feedback
            this.classList.add('dragging');
            
            // Create a data object
            const data = {
                id: this.dataset.id,
                word: this.dataset.word,
                category: this.dataset.category,
                gender: this.dataset.gender,
                number: this.dataset.number
            };
            
            // Store in element for later use
            this.dataset.dragData = JSON.stringify(data);
        }
        
        function handleTouchMove(e) {
            if (!currentTouchElement) return;
            e.preventDefault();
            
            const touch = e.touches[0];
            const deltaX = touch.clientX - touchStartX;
            const deltaY = touch.clientY - touchStartY;
            
            // Check if this is a significant drag (not a tap)
            if (Math.abs(deltaX) > 10 || Math.abs(deltaY) > 10) {
                // Find which sentence box we're over
                const sentenceBoxes = document.querySelectorAll('.sentence-box');
                let targetBox = null;
                
                sentenceBoxes.forEach(box => {
                    const rect = box.getBoundingClientRect();
                    if (touch.clientX >= rect.left && touch.clientX <= rect.right &&
                        touch.clientY >= rect.top && touch.clientY <= rect.bottom) {
                        targetBox = box;
                        box.classList.add('active-drop');
                    } else {
                        box.classList.remove('active-drop');
                    }
                });
            }
        }
        
        function handleTouchEnd(e) {
            e.preventDefault();
            
            if (currentTouchElement) {
                currentTouchElement.classList.remove('dragging');
                
                // Find which sentence box we're over
                const touch = e.changedTouches[0];
                const sentenceBoxes = document.querySelectorAll('.sentence-box');
                let targetBox = null;
                let boxNumber = null;
                
                sentenceBoxes.forEach(box => {
                    const rect = box.getBoundingClientRect();
                    if (touch.clientX >= rect.left && touch.clientX <= rect.right &&
                        touch.clientY >= rect.top && touch.clientY <= rect.bottom) {
                        targetBox = box;
                        boxNumber = box.id.replace('sentence-box', '');
                        box.classList.remove('active-drop');
                    } else {
                        box.classList.remove('active-drop');
                    }
                });
                
                if (targetBox && boxNumber) {
                    const dataStr = currentTouchElement.dataset.dragData;
                    if (dataStr) {
                        const data = JSON.parse(dataStr);
                        addWordToSentence(boxNumber, data);
                    }
                }
                
                currentTouchElement = null;
            }
        }
        
        function handleDragStart(e) {
            draggedWord = this;
            this.classList.add('dragging');
            
            // Set data for transfer
            const data = {
                id: this.dataset.id,
                word: this.dataset.word,
                category: this.dataset.category,
                gender: this.dataset.gender,
                number: this.dataset.number
            };
            e.dataTransfer.setData('application/json', JSON.stringify(data));
            e.dataTransfer.setData('text/plain', this.dataset.word);
            e.dataTransfer.effectAllowed = 'move';
            
            // Set drag image
            setTimeout(() => {
                this.style.opacity = '0.4';
            }, 0);
        }
        
        function handleDragEnd(e) {
            this.classList.remove('dragging');
            this.style.opacity = '1';
            draggedWord = null;
            
            // Remove highlight from all drop areas
            document.querySelectorAll('.sentence-box').forEach(box => {
                box.classList.remove('active-drop');
            });
        }
        
        function handleDragOver(e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
        }
        
        function handleDragEnter(e) {
            e.preventDefault();
            this.classList.add('active-drop');
        }
        
        function handleDragLeave(e) {
            // Only remove highlight if we're leaving the actual element, not going into children
            if (!this.contains(e.relatedTarget)) {
                this.classList.remove('active-drop');
            }
        }
        
        function handleDrop(e) {
            e.preventDefault();
            this.classList.remove('active-drop');
            
            // Get the box number from id
            const boxNumber = this.id.replace('sentence-box', '');
            
            // Get data from drag
            let data;
            try {
                data = JSON.parse(e.dataTransfer.getData('application/json'));
            } catch (error) {
                // Fallback for older browsers
                const wordText = e.dataTransfer.getData('text/plain');
                const originalElement = document.querySelector(`[data-word="${wordText}"]`);
                if (originalElement) {
                    data = {
                        id: originalElement.dataset.id,
                        word: originalElement.dataset.word,
                        category: originalElement.dataset.category,
                        gender: originalElement.dataset.gender,
                        number: originalElement.dataset.number
                    };
                } else {
                    alert('❌ لا يمكن إضافة هذه الكلمة');
                    return;
                }
            }
            
            if (!data) {
                alert('❌ لا توجد بيانات للكلمة');
                return;
            }
            
            addWordToSentence(boxNumber, data);
        }
        
        // Legacy functions for compatibility
        function allowDrop(event) {
            event.preventDefault();
        }
        
        function highlightDropArea(event, boxNumber) {
            event.preventDefault();
            const container = document.getElementById('sentence-box' + boxNumber);
            container.classList.add('active-drop');
        }
        
        function unhighlightDropArea(event, boxNumber) {
            const container = document.getElementById('sentence-box' + boxNumber);
            // Only remove if not entering a child element
            if (!container.contains(event.relatedTarget)) {
                container.classList.remove('active-drop');
            }
        }
        
        function dropWord(event, boxNumber) {
            event.preventDefault();
            const container = document.getElementById('sentence-box' + boxNumber);
            container.classList.remove('active-drop');
            
            // Get data from drag
            let data;
            try {
                data = JSON.parse(event.dataTransfer.getData('application/json'));
            } catch (error) {
                const wordText = event.dataTransfer.getData('text/plain');
                const originalElement = document.querySelector(`[data-word="${wordText}"]`);
                if (originalElement) {
                    data = {
                        id: originalElement.dataset.id,
                        word: originalElement.dataset.word,
                        category: originalElement.dataset.category,
                        gender: originalElement.dataset.gender,
                        number: originalElement.dataset.number
                    };
                }
            }
            
            if (data) {
                addWordToSentence(boxNumber.toString(), data);
            }
        }
        
        function addWordToSentence(boxNumber, data) {
            const emptyMessage = document.getElementById('empty-message' + boxNumber);
            if (emptyMessage) {
                emptyMessage.style.display = 'none';
            }
            
            let currentWords;
            if (boxNumber === '1') {
                currentWords = sentence1Words;
            } else {
                currentWords = sentence2Words;
            }
            
            // Check if word already exists in this sentence
            if (currentWords.some(w => w.id === data.id)) {
                alert('⚠️ هذه الكلمة موجودة بالفعل في هذه الجملة!');
                return;
            }
            
            // Validation based on box type and data category
            if (boxNumber === '1') {
                // Box 1: فعل + فاعل فقط
                // Check category restrictions for box 1
                if (data.category === 'object') {
                    alert('❌ الجملة الأولى تقبل فعل وفاعل فقط، لا يمكن إضافة مفعول به');
                    return;
                }
                
                // Check if we already have a verb
                const hasVerb = currentWords.some(w => w.category === 'verb');
                if (data.category === 'verb' && hasVerb) {
                    alert('⚠️ الجملة الأولى تحتوي بالفعل على فعل');
                    return;
                }
                
                // Check if we already have a subject
                const hasSubject = currentWords.some(w => w.category === 'subject');
                if (data.category === 'subject' && hasSubject) {
                    alert('⚠️ الجملة الأولى تحتوي بالفعل على فاعل');
                    return;
                }
                
                // Check if we already have 2 words
                if (currentWords.length >= 2) {
                    alert('⚠️ الجملة الأولى تحتوي بالفعل على فعل وفاعل');
                    return;
                }
            } else {
                // Box 2: مفعول به + فعل + فاعل
                // Check if we already have 3 words
                if (currentWords.length >= 3) {
                    alert('⚠️ الجملة الثانية تحتوي بالفعل على 3 كلمات');
                    return;
                }
                
                // Check specific category limits
                if (data.category === 'object') {
                    const hasObject = currentWords.some(w => w.category === 'object');
                    if (hasObject) {
                        alert('⚠️ الجملة الثانية تحتوي بالفعل على مفعول به');
                        return;
                    }
                } else if (data.category === 'verb') {
                    const hasVerb = currentWords.some(w => w.category === 'verb');
                    if (hasVerb) {
                        alert('⚠️ الجملة الثانية تحتوي بالفعل على فعل');
                        return;
                    }
                } else if (data.category === 'subject') {
                    const hasSubject = currentWords.some(w => w.category === 'subject');
                    if (hasSubject) {
                        alert('⚠️ الجملة الثانية تحتوي بالفعل على فاعل');
                        return;
                    }
                }
            }
            
            // Check if word already exists in the other sentence
            const otherWords = boxNumber === '1' ? sentence2Words : sentence1Words;
            const existingInOther = otherWords.find(w => w.id === data.id);
            if (existingInOther) {
                if (confirm('⚠️ هذه الكلمة موجودة في الجملة الأخرى. هل تريد نقلها؟')) {
                    // Remove from other sentence
                    removeWordFromSentence(boxNumber === '1' ? '2' : '1', data.id);
                } else {
                    return;
                }
            }
            
            const wordId = 'word-' + boxNumber + '-' + Date.now() + '-' + Math.random();
            const wordElement = document.createElement('div');
            
            // Determine word color based on category
            let wordClass = 'sentence-word ';
            switch(data.category) {
                case 'verb':
                    wordClass += 'box1-word';
                    break;
                case 'subject':
                    wordClass += 'box2-word';
                    break;
                case 'object':
                    wordClass += 'box3-word';
                    break;
                default:
                    wordClass += 'box1-word';
            }
            
            wordElement.className = wordClass;
            wordElement.id = wordId;
            wordElement.draggable = true;
            wordElement.setAttribute('ondragstart', 'handleDragStart.call(this, event)');
            wordElement.setAttribute('ondragend', 'handleDragEnd.call(this, event)');
            
            const arabicWord = document.createElement('span');
            arabicWord.textContent = data.word;
            
            const deleteBtn = document.createElement('span');
            deleteBtn.className = 'delete-btn';
            deleteBtn.innerHTML = '<i class="fas fa-times"></i>';
            deleteBtn.onclick = function(e) {
                e.stopPropagation();
                removeWordFromSentence(boxNumber, wordId);
            };
            
            wordElement.appendChild(arabicWord);
            wordElement.appendChild(deleteBtn);
            
            // Store data
            wordElement.dataset.id = data.id;
            wordElement.dataset.word = data.word;
            wordElement.dataset.category = data.category;
            wordElement.dataset.gender = data.gender;
            wordElement.dataset.number = data.number;
            
            const sentenceContainer = document.getElementById('sentence-box' + boxNumber);
            sentenceContainer.appendChild(wordElement);
            
            const wordData = {
                id: wordId,
                element: wordElement,
                ...data
            };
            
            if (boxNumber === '1') {
                sentence1Words.push(wordData);
            } else {
                sentence2Words.push(wordData);
            }
            
            updateSentenceDisplay();
        }
        
        function removeWordFromSentence(boxNumber, wordId) {
            if (boxNumber === '1') {
                sentence1Words = sentence1Words.filter(word => word.id !== wordId);
            } else {
                sentence2Words = sentence2Words.filter(word => word.id !== wordId);
            }
            
            const element = document.getElementById(wordId);
            if (element) {
                element.remove();
            }
            
            // Show empty message if no words left
            const sentenceContainer = document.getElementById('sentence-box' + boxNumber);
            const emptyMessage = document.getElementById('empty-message' + boxNumber);
            if (sentenceContainer.children.length === 1) { // Only empty message left
                emptyMessage.style.display = 'block';
            } else if (sentenceContainer.children.length === 0) {
                // Add empty message back
                emptyMessage.style.display = 'block';
            }
            
            updateSentenceDisplay();
        }
        
        function updateSentenceDisplay() {
            // Update sentence status
            const sentence1Status = checkSentence1Status();
            const sentence2Status = checkSentence2Status();
            
            document.getElementById('sentence1-status').innerHTML = sentence1Status;
            document.getElementById('sentence2-status').innerHTML = sentence2Status;
            
            // Update final sentences display
            const finalSentence1 = document.getElementById('final-sentence1');
            const finalSentence2 = document.getElementById('final-sentence2');
            
            // Build sentence 1 text
            let sentence1Text = '...';
            if (sentence1Words.length > 0) {
                // Arrange words in order: verb + subject
                const verbs = sentence1Words.filter(w => w.category === 'verb');
                const subjects = sentence1Words.filter(w => w.category === 'subject');
                
                if (verbs.length > 0 && subjects.length > 0) {
                    sentence1Text = verbs[0].word + ' ' + subjects[0].word;
                } else if (verbs.length > 0) {
                    sentence1Text = verbs[0].word + ' + فاعل';
                } else if (subjects.length > 0) {
                    sentence1Text = 'فعل + ' + subjects[0].word;
                }
            }
            
            finalSentence1.innerHTML = '<span class="sentence-item-label">الجملة الأولى</span>' + 
                                      'فعل + فاعل: ' + sentence1Text;
            finalSentence1.className = sentence1Words.length > 0 ? 'sentence-item box1-item' : 'sentence-item box1-item empty';
            
            // Build sentence 2 text
            let sentence2Text = '...';
            if (sentence2Words.length > 0) {
                // Arrange words in order: object + verb + subject
                const objects = sentence2Words.filter(w => w.category === 'object');
                const verbs = sentence2Words.filter(w => w.category === 'verb');
                const subjects = sentence2Words.filter(w => w.category === 'subject');
                
                let parts = [];
                if (objects.length > 0) parts.push(objects[0].word);
                if (verbs.length > 0) parts.push(verbs[0].word);
                if (subjects.length > 0) parts.push(subjects[0].word);
                
                sentence2Text = parts.join(' ');
                if (objects.length === 0) sentence2Text = 'مفعول به + ' + sentence2Text;
                if (verbs.length === 0 && objects.length > 0) sentence2Text = objects[0].word + ' + فعل + ' + (subjects.length > 0 ? subjects[0].word : 'فاعل');
            }
            
            finalSentence2.innerHTML = '<span class="sentence-item-label">الجملة الثانية</span>' + 
                                      'مفعول به + فعل + فاعل: ' + sentence2Text;
            finalSentence2.className = sentence2Words.length > 0 ? 'sentence-item box2-item' : 'sentence-item box2-item empty';
        }
        
        function checkSentence1Status() {
            if (sentence1Words.length === 0) {
                return '<span style="color: #95a5a6;">⚪ لم يبدأ</span>';
            }
            
            const hasVerb = sentence1Words.some(w => w.category === 'verb');
            const hasSubject = sentence1Words.some(w => w.category === 'subject');
            const hasObject = sentence1Words.some(w => w.category === 'object');
            
            if (hasObject) {
                return '<span style="color: #e74c3c;">❌ تحتوي على مفعول به</span>';
            }
            
            if (hasVerb && hasSubject) {
                // Check against admin answer if available
                if (hasAdminAnswers) {
                    const userWordIds = sentence1Words.map(w => parseInt(w.id));
                    const adminWordIds = adminFirstSet.map(id => parseInt(id));
                    
                    const correctCount = userWordIds.filter(id => adminWordIds.includes(id)).length;
                    if (correctCount === 2) {
                        return '<span style="color: #27ae60;">✅ مطابق للإجابة الرسمية</span>';
                    } else if (correctCount > 0) {
                        return `<span style="color: #f39c12;">⚠️ ${correctCount}/2 كلمات صحيحة</span>`;
                    }
                }
                
                return '<span style="color: #27ae60;">✅ مكتمل (فعل + فاعل)</span>';
            } else if (hasVerb && !hasSubject) {
                return '<span style="color: #f39c12;">⚠️ يحتاج فاعل</span>';
            } else if (!hasVerb && hasSubject) {
                return '<span style="color: #f39c12;">⚠️ يحتاج فعل</span>';
            }
            
            return '<span style="color: #95a5a6;">⚪ جاري البناء</span>';
        }
        
        function checkSentence2Status() {
            if (sentence2Words.length === 0) {
                return '<span style="color: #95a5a6;">⚪ لم يبدأ</span>';
            }
            
            const hasVerb = sentence2Words.some(w => w.category === 'verb');
            const hasSubject = sentence2Words.some(w => w.category === 'subject');
            const hasObject = sentence2Words.some(w => w.category === 'object');
            
            if (hasVerb && hasSubject && hasObject) {
                // Check against admin answer if available
                if (hasAdminAnswers) {
                    const userWordIds = sentence2Words.map(w => parseInt(w.id));
                    const adminWordIds = adminSecondSet.map(id => parseInt(id));
                    
                    const correctCount = userWordIds.filter(id => adminWordIds.includes(id)).length;
                    if (correctCount === 3) {
                        return '<span style="color: #27ae60;">✅ مطابق للإجابة الرسمية</span>';
                    } else if (correctCount > 0) {
                        return `<span style="color: #f39c12;">⚠️ ${correctCount}/3 كلمات صحيحة</span>`;
                    }
                }
                
                return '<span style="color: #27ae60;">✅ مكتمل (مفعول به + فعل + فاعل)</span>';
            } else {
                const missing = [];
                if (!hasObject) missing.push('مفعول به');
                if (!hasVerb) missing.push('فعل');
                if (!hasSubject) missing.push('فاعل');
                
                return '<span style="color: #f39c12;">⚠️ يحتاج: ' + missing.join('، ') + '</span>';
            }
        }
        
        // ============ SHUFFLE FUNCTIONS ============
        function shuffleAllWords() {
            // Collect all words
            const allWordItems = document.querySelectorAll('.word-item');
            const allWords = Array.from(allWordItems);
            
            // Shuffle all words randomly
            for (let i = allWords.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [allWords[i], allWords[j]] = [allWords[j], allWords[i]];
            }
            
            // Clear all containers
            document.getElementById('verb-items').innerHTML = '';
            document.getElementById('subject-items').innerHTML = '';
            document.getElementById('object-items').innerHTML = '';
            
            // Redistribute words randomly (not by category)
            allWords.forEach(word => {
                const category = word.dataset.category;
                let container;
                
                // Randomly assign to different containers for extra randomness
                const random = Math.random();
                if (category === 'verb') {
                    container = document.getElementById('verb-items');
                } else if (category === 'subject') {
                    container = document.getElementById('subject-items');
                } else {
                    container = document.getElementById('object-items');
                }
                
                // Add with animation
                word.style.animation = 'none';
                setTimeout(() => {
                    word.style.animation = 'fadeInUp 0.5s ease-out';
                    container.appendChild(word);
                }, 10);
            });
            
            showShuffleNotification('🔀 تم إعادة ترتيب جميع الكلمات بشكل عشوائي!');
        }
        
        function shuffleByCategory() {
            // Shuffle verbs
            const verbContainer = document.getElementById('verb-items');
            const verbItems = Array.from(verbContainer.querySelectorAll('.word-item'));
            shuffleArray(verbItems);
            verbContainer.innerHTML = '';
            verbItems.forEach((item, index) => {
                item.style.animation = 'none';
                setTimeout(() => {
                    item.style.animation = 'fadeInUp 0.5s ease-out';
                    verbContainer.appendChild(item);
                }, index * 50);
            });
            
            // Shuffle subjects
            const subjectContainer = document.getElementById('subject-items');
            const subjectItems = Array.from(subjectContainer.querySelectorAll('.word-item'));
            shuffleArray(subjectItems);
            subjectContainer.innerHTML = '';
            subjectItems.forEach((item, index) => {
                item.style.animation = 'none';
                setTimeout(() => {
                    item.style.animation = 'fadeInUp 0.5s ease-out';
                    subjectContainer.appendChild(item);
                }, index * 50);
            });
            
            // Shuffle objects
            const objectContainer = document.getElementById('object-items');
            const objectItems = Array.from(objectContainer.querySelectorAll('.word-item'));
            shuffleArray(objectItems);
            objectContainer.innerHTML = '';
            objectItems.forEach((item, index) => {
                item.style.animation = 'none';
                setTimeout(() => {
                    item.style.animation = 'fadeInUp 0.5s ease-out';
                    objectContainer.appendChild(item);
                }, index * 50);
            });
            
            showShuffleNotification('🔀 تم إعادة ترتيب كل فئة من الكلمات بشكل عشوائي!');
        }
        
        function shuffleArray(array) {
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
            return array;
        }
        
        function showShuffleNotification(message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                left: 50%;
                transform: translateX(-50%);
                background: linear-gradient(135deg, #9b59b6, #8e44ad);
                color: white;
                padding: 12px 24px;
                border-radius: 50px;
                font-family: 'Tajawal', sans-serif;
                font-weight: 500;
                box-shadow: 0 10px 30px rgba(155, 89, 182, 0.4);
                z-index: 1001;
                animation: slideDown 0.5s ease-out;
                display: flex;
                align-items: center;
                gap: 10px;
                backdrop-filter: blur(10px);
                border: 2px solid rgba(255, 255, 255, 0.2);
            `;
            
            notification.innerHTML = `
                <i class="fas fa-random"></i>
                <span>${message}</span>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideUp 0.5s ease-out forwards';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 500);
            }, 2000);
            
            // Add keyframes for animation
            if (!document.querySelector('#shuffle-animations')) {
                const style = document.createElement('style');
                style.id = 'shuffle-animations';
                style.textContent = `
                    @keyframes slideDown {
                        from { top: -100px; opacity: 0; }
                        to { top: 20px; opacity: 1; }
                    }
                    @keyframes slideUp {
                        from { top: 20px; opacity: 1; }
                        to { top: -100px; opacity: 0; }
                    }
                `;
                document.head.appendChild(style);
            }
        }
        
        // New function to validate and show popup
        function validateAndShowPopup() {
            const validationResult = document.getElementById('validation-result');
            validationResult.style.display = 'block';
            
            let allCorrect = true;
            let errorMessages = [];
            let successMessages = [];
            
            // Check sentence 1
            const sentence1Check = checkSingleSentence(sentence1Words, 1);
            if (!sentence1Check.isComplete) {
                allCorrect = false;
                errorMessages.push('<i class="fas fa-times-circle"></i> الجملة الأولى: ' + sentence1Check.message);
            } else {
                successMessages.push('<i class="fas fa-check-circle"></i> الجملة الأولى: ' + sentence1Check.message);
            }
            
            // Check sentence 2
            const sentence2Check = checkSingleSentence(sentence2Words, 2);
            if (!sentence2Check.isComplete) {
                allCorrect = false;
                errorMessages.push('<i class="fas fa-times-circle"></i> الجملة الثانية: ' + sentence2Check.message);
            } else {
                successMessages.push('<i class="fas fa-check-circle"></i> الجملة الثانية: ' + sentence2Check.message);
            }
            
            if (allCorrect) {
                validationResult.className = 'validation-result correct';
                let message = '<i class="fas fa-trophy"></i> <strong>ممتاز! كلا الجملتين صحيحتان:</strong><br>';
                successMessages.forEach(msg => {
                    message += '• ' + msg + '<br>';
                });
                
                if (hasAdminAnswers) {
                    const sentence1Matches = checkAgainstAdminAnswers(sentence1Words, adminFirstSet);
                    const sentence2Matches = checkAgainstAdminAnswers(sentence2Words, adminSecondSet);
                    
                    if (sentence1Matches && sentence2Matches) {
                        message += '<br><i class="fas fa-star"></i> <span style="color: #28a745;">✅ كلا الجملتين مطابقتان للإجابة الرسمية!</span>';
                        // Show success popup
                        showSuccessPopup();
                    } else if (sentence1Matches || sentence2Matches) {
                        message += '<br><i class="fas fa-info-circle"></i> <span style="color: #f39c12;">⚠️ إحدى الجملتين لا تطابق الإجابة الرسمية</span>';
                        // Show error popup
                        showErrorPopup();
                    } else {
                        message += '<br><i class="fas fa-exclamation-triangle"></i> <span style="color: #e74c3c;">❌ الجملتان لا تطابقان الإجابة الرسمية</span>';
                        // Show error popup
                        showErrorPopup();
                    }
                } else {
                    message += '<br><i class="fas fa-info-circle"></i> <span style="color: #f39c12;">ملاحظة: لم يتم تعيين إجابة رسمية بعد</span>';
                    // Show success popup (even without admin answers)
                    showSuccessPopup();
                }
                
                validationResult.innerHTML = message;
            } else {
                validationResult.className = 'validation-result incorrect';
                let message = '<i class="fas fa-exclamation-circle"></i> <strong>تحتاج الجملتان إلى تحسين:</strong><br>';
                errorMessages.forEach(error => {
                    message += '• ' + error + '<br>';
                });
                
                if (successMessages.length > 0) {
                    message += '<br><strong>الأشياء الصحيحة:</strong><br>';
                    successMessages.forEach(success => {
                        message += '• ' + success + '<br>';
                    });
                }
                
                validationResult.innerHTML = message;
                // Show error popup
                showErrorPopup();
            }
        }
        
        function checkSingleSentence(words, sentenceNumber) {
            const result = {
                isComplete: false,
                message: '',
                genderCorrect: true,
                numberCorrect: true
            };
            
            if (words.length === 0) {
                result.message = 'الجملة فارغة';
                return result;
            }
            
            // Check what categories we have
            const hasVerb = words.some(w => w.category === 'verb');
            const hasSubject = words.some(w => w.category === 'subject');
            const hasObject = words.some(w => w.category === 'object');
            
            // Different validation for each sentence type
            if (sentenceNumber === 1) {
                // Sentence 1: فعل + فاعل فقط
                if (hasObject) {
                    result.message = 'تحتوي على مفعول به (غير مسموح)';
                } else if (hasVerb && hasSubject) {
                    result.isComplete = true;
                    
                    // Check against admin answer
                    if (hasAdminAnswers) {
                        const userWordIds = words.map(w => parseInt(w.id));
                        const adminWordIds = adminFirstSet.map(id => parseInt(id));
                        const matchesAdmin = userWordIds.every(id => adminWordIds.includes(id)) && 
                                            userWordIds.length === adminWordIds.length;
                        
                        result.message = matchesAdmin ? 
                            'فعل + فاعل ✓ (مطابق للإجابة الرسمية)' : 
                            'فعل + فاعل ✓';
                    } else {
                        result.message = 'فعل + فاعل ✓';
                    }
                } else if (hasVerb) {
                    result.message = 'يحتاج فاعل';
                } else if (hasSubject) {
                    result.message = 'يحتاج فعل';
                } else {
                    result.message = 'كلمات غير مناسبة';
                }
            } else {
                // Sentence 2: مفعول به + فعل + فاعل
                if (hasVerb && hasSubject && hasObject) {
                    result.isComplete = true;
                    
                    // Check against admin answer
                    if (hasAdminAnswers) {
                        const userWordIds = words.map(w => parseInt(w.id));
                        const adminWordIds = adminSecondSet.map(id => parseInt(id));
                        const matchesAdmin = userWordIds.every(id => adminWordIds.includes(id)) && 
                                            userWordIds.length === adminWordIds.length;
                        
                        result.message = matchesAdmin ? 
                            'مفعول به + فعل + فاعل ✓ (مطابق للإجابة الرسمية)' : 
                            'مفعول به + فعل + فاعل ✓';
                    } else {
                        result.message = 'مفعول به + فعل + فاعل ✓';
                    }
                } else {
                    const missing = [];
                    if (!hasObject) missing.push('مفعول به');
                    if (!hasVerb) missing.push('فعل');
                    if (!hasSubject) missing.push('فاعل');
                    result.message = 'يحتاج: ' + missing.join('، ');
                }
            }
            
            <?php if ($wheelResult): ?>
            const requiredGender = '<?php echo $required_gender; ?>';
            const requiredNumber = '<?php echo $required_number; ?>';
            
            // Check gender consistency
            if (requiredGender) {
                const inconsistentGender = words.some(word => 
                    word.gender && word.gender !== requiredGender
                );
                result.genderCorrect = !inconsistentGender;
                if (!result.genderCorrect) {
                    result.message += ' (الجنس غير صحيح)';
                }
            }
            
            // Check number consistency
            if (requiredNumber) {
                const inconsistentNumber = words.some(word => 
                    word.number && word.number !== requiredNumber
                );
                result.numberCorrect = !inconsistentNumber;
                if (!result.numberCorrect) {
                    result.message += ' (العدد غير صحيح)';
                }
            }
            <?php endif; ?>
            
            return result;
        }
        
        function checkAgainstAdminAnswers(userWords, adminWordIds) {
            if (!adminWordIds || adminWordIds.length === 0) return false;
            
            const userWordIds = userWords.map(w => parseInt(w.id));
            const adminIds = adminWordIds.map(id => parseInt(id));
            
            return userWordIds.every(id => adminIds.includes(id)) && 
                   userWordIds.length === adminIds.length;
        }
        
        function getNumberArabic(number) {
            switch(number) {
                case 'singular': return 'مفرد';
                case 'dual': return 'مثنى';
                case 'plural': return 'جمع';
                default: return number;
            }
        }
        
        // Popup Functions
        function showSuccessPopup() {
            document.getElementById('successPopup').style.display = 'flex';
        }
        
        function showErrorPopup() {
            document.getElementById('errorPopup').style.display = 'flex';
        }
        
        function closePopup() {
            document.getElementById('successPopup').style.display = 'none';
            document.getElementById('errorPopup').style.display = 'none';
        }
        
        function playAgain() {
            // Redirect to spin wheel
            window.location.href = 'spin-wheel.php';
        }
        
        function goHome() {
            // Redirect to home page
            window.location.href = 'index.php';
        }
        
        function showHint() {
            <?php if ($wheelResult): ?>
            const requiredGender = '<?php echo $required_gender; ?>';
            const requiredNumber = '<?php echo $required_number; ?>';
            
            let hint = '💡 تلميح بناء الجمل الفعلية\n';
            hint += '=======================\n\n';
            
            hint += 'أنت تبني جملتين فعليتين:\n\n';
            
            hint += '1. الجملة الأولى: فعل + فاعل فقط\n';
            hint += '   • اختر فعل واحد وفاعل واحد فقط\n';
            hint += '   • مثال: جَلَسَ التِّلْمِيذُ\n\n';
            
            hint += '2. الجملة الثانية: مفعول به + فعل + فاعل\n';
            hint += '   • اختر مفعول به + فعل + فاعل\n';
            hint += '   • مثال: الدَّرْسَ كَتَبَ الطَّالِبُ\n\n';
            
            if (requiredGender) {
                hint += `الجنس المطلوب: ${requiredGender === 'masculine' ? 'مذكر 👨' : 'مؤنث 👩'}\n`;
            }
            
            if (requiredNumber) {
                hint += `العدد المطلوب: ${getNumberArabic(requiredNumber)}\n`;
            }
            
            // Show admin answer hint if available
            if (hasAdminAnswers) {
                hint += '\n✅ هناك إجابات صحيحة معينة من قبل المشرف\n';
                hint += 'حاول مطابقة الكلمات مع الإجابة الرسمية\n';
            }
            
            alert(hint);
            <?php else: ?>
            let hint = '💡 تلميح بناء الجمل الفعلية\n\n' +
                  'أنت تبني جملتين فعليتين:\n\n' +
                  '1. الجملة الأولى: فعل + فاعل فقط\n' +
                  '   • اختر فعل واحد وفاعل واحد فقط\n' +
                  '   • مثال: جَلَسَ التِّلْمِيذُ\n\n' +
                  '2. الجملة الثانية: مفعول به + فعل + فاعل\n' +
                  '   • اختر مفعول به + فعل + فاعل\n' +
                  '   • مثال: الدَّرْسَ كَتَبَ الطَّالِبُ';
            
            if (hasAdminAnswers) {
                hint += '\n\n✅ هناك إجابات صحيحة معينة من قبل المشرف\n';
                hint += 'حاول مطابقة الكلمات مع الإجابة الرسمية\n';
            }
            
            alert(hint);
            <?php endif; ?>
        }
        
        function speakBothSentences() {
            let sentence1 = '';
            let sentence2 = '';
            
            // Build sentence 1
            if (sentence1Words.length > 0) {
                const verbs = sentence1Words.filter(w => w.category === 'verb');
                const subjects = sentence1Words.filter(w => w.category === 'subject');
                if (verbs.length > 0 && subjects.length > 0) {
                    sentence1 = verbs[0].word + ' ' + subjects[0].word;
                }
            }
            
            // Build sentence 2
            if (sentence2Words.length > 0) {
                const objects = sentence2Words.filter(w => w.category === 'object');
                const verbs = sentence2Words.filter(w => w.category === 'verb');
                const subjects = sentence2Words.filter(w => w.category === 'subject');
                
                if (objects.length > 0 && verbs.length > 0 && subjects.length > 0) {
                    sentence2 = objects[0].word + ' ' + verbs[0].word + ' ' + subjects[0].word;
                }
            }
            
            if (!sentence1.trim() && !sentence2.trim()) {
                alert('🔇 لا توجد جمل لنطقها');
                return;
            }
            
            if ('speechSynthesis' in window) {
                let fullText = '';
                if (sentence1.trim()) {
                    fullText += 'الجملة الأولى: ' + sentence1 + '. ';
                }
                if (sentence2.trim()) {
                    fullText += 'الجملة الثانية: ' + sentence2 + '. ';
                }
                
                const utterance = new SpeechSynthesisUtterance(fullText);
                utterance.lang = 'ar-SA';
                utterance.rate = 0.8;
                utterance.pitch = 1;
                
                speechSynthesis.speak(utterance);
                alert('🔊 جاري نطق الجملتين...');
            } else {
                alert('⚠️ ميزة النطق غير مدعومة في متصفحك');
            }
        }
        
        function clearAllSentences() {
            if (sentence1Words.length === 0 && sentence2Words.length === 0) return;
            
            if (confirm('🗑️ مسح جميع الجمل\nهل تريد مسح جميع الجمل؟')) {
                // Clear sentence 1
                sentence1Words.forEach(word => {
                    if (word.element) {
                        word.element.remove();
                    }
                });
                sentence1Words = [];
                
                // Clear sentence 2
                sentence2Words.forEach(word => {
                    if (word.element) {
                        word.element.remove();
                    }
                });
                sentence2Words = [];
                
                // Show empty messages
                document.getElementById('empty-message1').style.display = 'block';
                document.getElementById('empty-message2').style.display = 'block';
                
                updateSentenceDisplay();
                
                // Hide validation result
                const validationResult = document.getElementById('validation-result');
                validationResult.style.display = 'none';
                
                alert('✅ تم مسح جميع الجمل');
            }
        }
    </script>
</body>
</html>