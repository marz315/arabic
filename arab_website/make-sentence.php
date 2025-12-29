<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'arabic_sentence');

// Get wheel result
$wheelResult = null;
if (isset($_GET['wheel_result'])) {
    $wheelResult = json_decode($_GET['wheel_result'], true);
    $_SESSION['wheel_result'] = $wheelResult;
} elseif (isset($_SESSION['wheel_result'])) {
    $wheelResult = $_SESSION['wheel_result'];
}

// ============ AMBIL JAWAPAN DARI ADMIN ============
$correctAnswerFromAdmin = null;
$adminCorrectWordIds = [];

if ($wheelResult && isset($wheelResult['id'])) {
    $wheelItemId = $wheelResult['id'];
    
    $answerQuery = "SELECT correct_words FROM wheel_answers WHERE wheel_item_id = $wheelItemId";
    $answerResult = mysqli_query($conn, $answerQuery);
    
    if (mysqli_num_rows($answerResult) > 0) {
        $answerRow = mysqli_fetch_assoc($answerResult);
        $correctAnswerFromAdmin = json_decode($answerRow['correct_words'], true);
        $adminCorrectWordIds = $correctAnswerFromAdmin;
    }
}

// ============ AMBIL KATA-KATA DARI DATABASE ============
// SUBJECT (مبتدأ) - 12 kata
$mubtada_options = [];
$subjectQuery = "SELECT * FROM arabic_words WHERE category = 'subject' ORDER BY id";
$subjectResult = mysqli_query($conn, $subjectQuery);

if (mysqli_num_rows($subjectResult) > 0) {
    while ($row = mysqli_fetch_assoc($subjectResult)) {
        $mubtada_options[] = [
            'id' => $row['id'],
            'arabic_word' => $row['arabic_word'],
            'meaning' => $row['meaning'],
            'gender' => $row['gender'],
            'number_type' => $row['number_type'],
            'category' => 'subject'
        ];
    }
} else {
    // Jika tiada dalam database, gunakan hardcoded dengan ID yang BETUL
    $mubtada_options = [
        ['id' => 1, 'arabic_word' => 'الْمُسْلِمُ', 'meaning' => 'Orang Islam (lelaki)', 'gender' => 'masculine', 'number_type' => 'singular', 'category' => 'subject'],
        ['id' => 2, 'arabic_word' => 'الْمُعَلِّمُ', 'meaning' => 'Guru (lelaki)', 'gender' => 'masculine', 'number_type' => 'singular', 'category' => 'subject'],
        ['id' => 3, 'arabic_word' => 'الْمُسْلِمَةُ', 'meaning' => 'Orang Islam (perempuan)', 'gender' => 'feminine', 'number_type' => 'singular', 'category' => 'subject'],
        ['id' => 4, 'arabic_word' => 'الْمُعَلِّمَةُ', 'meaning' => 'Guru (perempuan)', 'gender' => 'feminine', 'number_type' => 'singular', 'category' => 'subject'],
        ['id' => 5, 'arabic_word' => 'الْمُسْلِمَانِ', 'meaning' => 'Dua orang Islam (lelaki)', 'gender' => 'masculine', 'number_type' => 'dual', 'category' => 'subject'],
        ['id' => 6, 'arabic_word' => 'الْمُعَلِّمَانِ', 'meaning' => 'Dua guru (lelaki)', 'gender' => 'masculine', 'number_type' => 'dual', 'category' => 'subject'],
        ['id' => 7, 'arabic_word' => 'الْمُسْلِمَتَانِ', 'meaning' => 'Dua orang Islam (perempuan)', 'gender' => 'feminine', 'number_type' => 'dual', 'category' => 'subject'],
        ['id' => 8, 'arabic_word' => 'الْمُعَلِّمَتَانِ', 'meaning' => 'Dua guru (perempuan)', 'gender' => 'feminine', 'number_type' => 'dual', 'category' => 'subject'],
        ['id' => 9, 'arabic_word' => 'الْمُسْلِمُونَ', 'meaning' => 'Orang-orang Islam (lelaki)', 'gender' => 'masculine', 'number_type' => 'plural', 'category' => 'subject'],
        ['id' => 10, 'arabic_word' => 'الْمُعَلِّمُونَ', 'meaning' => 'Guru-guru (lelaki)', 'gender' => 'masculine', 'number_type' => 'plural', 'category' => 'subject'],
        ['id' => 11, 'arabic_word' => 'الْمُسْلِمَاتُ', 'meaning' => 'Orang-orang Islam (perempuan)', 'gender' => 'feminine', 'number_type' => 'plural', 'category' => 'subject'],
        ['id' => 12, 'arabic_word' => 'الْمُعَلِّمَاتُ', 'meaning' => 'Guru-guru (perempuan)', 'gender' => 'feminine', 'number_type' => 'plural', 'category' => 'subject']
    ];
}

// PREDICATE (خبر) - 12 kata
$khabar_options = [];
$predicateQuery = "SELECT * FROM arabic_words WHERE category = 'predicate' ORDER BY id";
$predicateResult = mysqli_query($conn, $predicateQuery);

if (mysqli_num_rows($predicateResult) > 0) {
    while ($row = mysqli_fetch_assoc($predicateResult)) {
        $khabar_options[] = [
            'id' => $row['id'],
            'arabic_word' => $row['arabic_word'],
            'meaning' => $row['meaning'],
            'gender' => $row['gender'],
            'number_type' => $row['number_type'],
            'category' => 'predicate'
        ];
    }
} else {
    // Jika tiada dalam database, gunakan hardcoded dengan ID yang BETUL
    $khabar_options = [
        ['id' => 13, 'arabic_word' => 'نَاجِحٌ', 'meaning' => 'Berjaya (lelaki)', 'gender' => 'masculine', 'number_type' => 'singular', 'category' => 'predicate'],
        ['id' => 14, 'arabic_word' => 'مُجْتَهِدٌ', 'meaning' => 'Rajin (lelaki)', 'gender' => 'masculine', 'number_type' => 'singular', 'category' => 'predicate'],
        ['id' => 15, 'arabic_word' => 'نَاجِحَةٌ', 'meaning' => 'Berjaya (perempuan)', 'gender' => 'feminine', 'number_type' => 'singular', 'category' => 'predicate'],
        ['id' => 16, 'arabic_word' => 'مُجْتَهِدَةٌ', 'meaning' => 'Rajin (perempuan)', 'gender' => 'feminine', 'number_type' => 'singular', 'category' => 'predicate'],
        ['id' => 17, 'arabic_word' => 'نَاجِحَانِ', 'meaning' => 'Dua berjaya (lelaki)', 'gender' => 'masculine', 'number_type' => 'dual', 'category' => 'predicate'],
        ['id' => 18, 'arabic_word' => 'مُجْتَهِدَانِ', 'meaning' => 'Dua rajin (lelaki)', 'gender' => 'masculine', 'number_type' => 'dual', 'category' => 'predicate'],
        ['id' => 19, 'arabic_word' => 'نَاجِحَتَانِ', 'meaning' => 'Dua berjaya (perempuan)', 'gender' => 'feminine', 'number_type' => 'dual', 'category' => 'predicate'],
        ['id' => 20, 'arabic_word' => 'مُجْتَهِدَتَانِ', 'meaning' => 'Dua rajin (perempuan)', 'gender' => 'feminine', 'number_type' => 'dual', 'category' => 'predicate'],
        ['id' => 21, 'arabic_word' => 'نَاجِحُونَ', 'meaning' => 'Berjaya (lelaki, plural)', 'gender' => 'masculine', 'number_type' => 'plural', 'category' => 'predicate'],
        ['id' => 22, 'arabic_word' => 'مُجْتَهِدُونَ', 'meaning' => 'Rajin (lelaki, plural)', 'gender' => 'masculine', 'number_type' => 'plural', 'category' => 'predicate'],
        ['id' => 23, 'arabic_word' => 'نَاجِحَاتٌ', 'meaning' => 'Berjaya (perempuan, plural)', 'gender' => 'feminine', 'number_type' => 'plural', 'category' => 'predicate'],
        ['id' => 24, 'arabic_word' => 'مُجْتَهِدَاتٌ', 'meaning' => 'Rajin (perempuan, plural)', 'gender' => 'feminine', 'number_type' => 'plural', 'category' => 'predicate']
    ];
}

// ============ KACAUKAN SUSUNAN KATA-KATA ============
// Fungsi untuk mengacau array
function shuffle_assoc($array) {
    $keys = array_keys($array);
    shuffle($keys);
    $shuffled = array();
    foreach ($keys as $key) {
        $shuffled[$key] = $array[$key];
    }
    return $shuffled;
}

// Kacau susunan kata-kata
shuffle($mubtada_options);
shuffle($khabar_options);

// Determine sentence requirements
$required_gender = '';
$required_number = '';

if ($wheelResult) {
    $text = $wheelResult['arabic_text'];
    
    if (strpos($text, 'مذكر') !== false) {
        $required_gender = 'masculine';
    } elseif (strpos($text, 'مؤنث') !== false) {
        $required_gender = 'feminine';
    }
    
    if (strpos($text, 'مفرد') !== false) {
        $required_number = 'singular';
    } elseif (strpos($text, 'مثنى') !== false) {
        $required_number = 'dual';
    } elseif (strpos($text, 'جمع') !== false) {
        $required_number = 'plural';
    }
}

// Pass to JavaScript
$adminAnswersJson = json_encode($adminCorrectWordIds);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <title>بناء الجملة الاسمية</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --accent-color: #7209b7;
            --success-color: #4cc9f0;
            --warning-color: #f72585;
            --light-bg: #f8f9fa;
            --dark-bg: #212529;
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --hover-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            --border-radius: 16px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            font-family: 'Tajawal', 'Amiri', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: #333;
            margin: 0;
            padding: 15px;
            min-height: 100vh;
            direction: rtl;
            overflow-x: hidden;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 {
            text-align: center;
            color: var(--secondary-color);
            font-size: 1.8rem;
            margin-bottom: 20px;
            padding: 15px;
            background: white;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            position: relative;
            overflow: hidden;
            word-wrap: break-word;
        }

        h1:before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 6px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary-color), var(--accent-color));
        }

        .wheel-result-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: var(--card-shadow);
            animation: pulse 2s infinite;
            position: relative;
            overflow: hidden;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(102, 126, 234, 0); }
            100% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0); }
        }

        .wheel-result-box .arabic-text {
            font-size: 1.6rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
            font-family: 'Amiri', serif;
            line-height: 1.4;
        }

        .wheel-result-box .english-text {
            font-size: 1rem;
            text-align: center;
            opacity: 0.9;
            line-height: 1.4;
        }

        .admin-answer-info {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            text-align: center;
            display: <?php echo $correctAnswerFromAdmin ? 'block' : 'none'; ?>;
            font-size: 0.9rem;
        }

        .admin-answer-info i {
            margin-left: 8px;
        }

        .workspace {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        @media (min-width: 768px) {
            .workspace {
                grid-template-columns: 1fr 1fr;
                gap: 25px;
            }
            
            h1 {
                font-size: 2.2rem;
                padding: 20px;
            }
            
            .wheel-result-box .arabic-text {
                font-size: 2rem;
            }
        }

        @media (min-width: 1024px) {
            .workspace {
                gap: 30px;
            }
            
            h1 {
                font-size: 2.5rem;
            }
        }

        .word-bank {
            background: white;
            border-radius: 12px;
            padding: 20px 15px;
            box-shadow: var(--card-shadow);
            height: fit-content;
        }

        .category-box {
            background: var(--light-bg);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            border-right: 4px solid var(--primary-color);
            transition: var(--transition);
        }

        .category-box:hover {
            transform: translateX(-5px);
            border-right-color: var(--accent-color);
        }

        .category-title {
            color: var(--secondary-color);
            font-size: 1.3rem;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid rgba(67, 97, 238, 0.2);
            text-align: center;
        }

        .category-title i {
            margin-left: 8px;
            color: var(--primary-color);
        }

        .word-items {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        @media (min-width: 480px) {
            .word-items {
                grid-template-columns: repeat(3, 1fr);
                gap: 12px;
            }
        }

        @media (min-width: 768px) {
            .word-items {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .word-items {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .word-item {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px 8px;
            cursor: grab;
            transition: var(--transition);
            font-family: 'Amiri', serif;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
            text-align: center;
            min-height: 70px;
            touch-action: manipulation;
            -webkit-user-select: none;
            user-select: none;
        }

        @media (min-width: 768px) {
            .word-item {
                font-size: 1.5rem;
                padding: 15px;
                min-height: 80px;
            }
        }

        .word-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border-color: var(--primary-color);
            background: linear-gradient(135deg, #f8f9ff, #eef1ff);
        }

        .word-item:active {
            cursor: grabbing;
            transform: scale(0.97);
        }

        .word-item.dragging {
            opacity: 0.7;
            transform: scale(0.95);
        }

        .arabic-word {
            font-weight: bold;
            color: var(--secondary-color);
        }

        .sentence-area {
            background: white;
            border-radius: 12px;
            padding: 20px 15px;
            box-shadow: var(--card-shadow);
        }

        .sentence-container {
            min-height: 150px;
            background: linear-gradient(135deg, #f8f9ff 0%, #eef1ff 100%);
            border: 3px dashed var(--primary-color);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        @media (min-width: 768px) {
            .sentence-container {
                min-height: 200px;
                padding: 25px;
            }
        }

        .sentence-container.active-drop {
            background: linear-gradient(135deg, #eef1ff 0%, #dbe4ff 100%);
            border-color: var(--accent-color);
        }

        .sentence-word {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 1.5rem;
            font-family: 'Amiri', serif;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            cursor: move;
            transition: var(--transition);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
            position: relative;
            min-width: 100px;
            touch-action: manipulation;
            -webkit-user-select: none;
            user-select: none;
        }

        @media (min-width: 768px) {
            .sentence-word {
                font-size: 1.8rem;
                padding: 15px 25px;
                min-width: 120px;
            }
        }

        .sentence-word:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
        }

        .delete-btn {
            background: rgba(255,255,255,0.2);
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .delete-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: scale(1.1);
        }

        .validation-result {
            padding: 15px;
            border-radius: 10px;
            margin: 15px 0;
            display: none;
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
            border-right: 5px solid #28a745;
            color: #155724;
        }

        .validation-result.incorrect {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            border-right: 5px solid #dc3545;
            color: #721c24;
        }

        .validation-result.warning {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            border-right: 5px solid #ffc107;
            color: #856404;
        }

        .sentence-actions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        @media (min-width: 480px) {
            .sentence-actions {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (min-width: 768px) {
            .sentence-actions {
                grid-template-columns: repeat(5, 1fr);
                gap: 15px;
            }
        }

        .btn {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 12px 15px;
            border-radius: 50px;
            font-family: 'Tajawal', sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
            text-align: center;
            touch-action: manipulation;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        @media (min-width: 768px) {
            .btn {
                padding: 14px 20px;
                font-size: 1rem;
            }
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
        }

        .btn:active {
            transform: scale(0.98);
        }

        .hint-btn {
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            color: #333;
        }

        .speak-btn {
            background: linear-gradient(135deg, #a8edea, #fed6e3);
            color: #333;
        }

        .sentence-info {
            background: linear-gradient(135deg, #f8f9ff 0%, #eef1ff 100%);
            padding: 15px;
            border-radius: 12px;
            border-right: 4px solid var(--success-color);
        }

        @media (min-width: 768px) {
            .sentence-info {
                padding: 20px;
            }
        }

        #final-sentence {
            background: white;
            padding: 15px;
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            min-height: 70px;
            font-family: 'Amiri', serif;
            font-size: 1.6rem;
            line-height: 1.6;
            color: var(--secondary-color);
            text-align: center;
            transition: var(--transition);
            margin-bottom: 12px;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        @media (min-width: 768px) {
            #final-sentence {
                font-size: 2rem;
                padding: 20px;
                min-height: 80px;
            }
        }

        #final-sentence:not(:empty) {
            border-color: var(--success-color);
            box-shadow: 0 5px 15px rgba(76, 201, 240, 0.2);
            background: linear-gradient(135deg, #f0f7ff, #e6f0ff);
        }

        .word-count-display {
            text-align: center;
            font-size: 1rem;
            color: #666;
            margin-top: 8px;
        }

        .word-count-display span {
            font-weight: bold;
            color: var(--primary-color);
            font-size: 1.2rem;
        }

        .navigation {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 30px;
        }

        @media (min-width: 480px) {
            .navigation {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (min-width: 768px) {
            .navigation {
                display: flex;
                justify-content: center;
                gap: 20px;
            }
        }

        /* Touch device optimizations */
        @media (hover: none) and (pointer: coarse) {
            .word-item:hover, .sentence-word:hover, .btn:hover {
                transform: none;
            }
            
            .word-item:active, .sentence-word:active, .btn:active {
                transform: scale(0.97);
            }
        }

        /* Landscape mode for mobile */
        @media (max-height: 600px) and (orientation: landscape) {
            .workspace {
                grid-template-columns: 1fr 1fr;
            }
            
            .word-items {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .sentence-actions {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .word-item {
                min-height: 60px;
                font-size: 1.2rem;
                padding: 8px;
            }
            
            #final-sentence {
                font-size: 1.4rem;
                min-height: 60px;
            }
        }

        /* Very small screens */
        @media (max-width: 360px) {
            h1 {
                font-size: 1.5rem;
                padding: 12px;
            }
            
            .wheel-result-box .arabic-text {
                font-size: 1.3rem;
            }
            
            .word-items {
                grid-template-columns: 1fr;
            }
            
            .sentence-actions {
                grid-template-columns: 1fr;
            }
            
            .sentence-word {
                font-size: 1.3rem;
                padding: 10px 15px;
                min-width: 90px;
            }
            
            #final-sentence {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 بناء الجملة الاسمية (مبتدأ + خبر)</h1>
        
        <?php if ($wheelResult): ?>
        <div class="wheel-result-box">
            <div class="arabic-text"><?php echo $wheelResult['arabic_text']; ?></div>
            <div class="english-text"><?php echo $wheelResult['english_description']; ?></div>
            <p style="margin-top: 12px; font-size: 0.9rem; opacity: 0.9; text-align: center;">
                <i class="fas fa-check-circle"></i> اختر كلمة مبتدأ وكلمة خبر فقط من القائمة
            </p>
        </div>
        <?php endif; ?>

        <?php if ($correctAnswerFromAdmin): ?>
        <div class="admin-answer-info">
            <i class="fas fa-user-shield"></i> 
            <strong>معلومة:</strong> يوجد إجابة صحيحة معينة من قبل المشرف
        </div>
        <?php else: ?>
        <div class="admin-answer-info" style="background: linear-gradient(135deg, #f39c12, #e67e22);">
            <i class="fas fa-exclamation-triangle"></i> 
            <strong>ملاحظة:</strong> لم يتم تعيين إجابة صحيحة من قبل المشرف بعد
        </div>
        <?php endif; ?>
        
        <div class="workspace">
            <div class="word-bank">
                <h3 style="text-align: center; color: var(--secondary-color); margin-bottom: 20px; font-size: 1.3rem;">
                    <i class="fas fa-book-open"></i> اختر كلمة من كل فئة:
                </h3>
                
                <div class="category-box">
                    <h4 class="category-title">
                        <i class="fas fa-user"></i> مبتدأ
                    </h4>
                    
                    <div class="word-items">
                        <?php foreach ($mubtada_options as $word): ?>
                            <div class="word-item" draggable="true" 
                                 data-id="<?php echo $word['id']; ?>"
                                 data-word="<?php echo htmlspecialchars($word['arabic_word']); ?>"
                                 data-meaning="<?php echo htmlspecialchars($word['meaning']); ?>"
                                 data-category="<?php echo $word['category']; ?>"
                                 data-gender="<?php echo $word['gender']; ?>"
                                 data-number="<?php echo $word['number_type']; ?>">
                                <span class="arabic-word"><?php echo htmlspecialchars($word['arabic_word']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="category-box">
                    <h4 class="category-title">
                        <i class="fas fa-comment"></i> خبر
                    </h4>
                    
                    <div class="word-items">
                        <?php foreach ($khabar_options as $word): ?>
                            <div class="word-item" draggable="true" 
                                 data-id="<?php echo $word['id']; ?>"
                                 data-word="<?php echo htmlspecialchars($word['arabic_word']); ?>"
                                 data-meaning="<?php echo htmlspecialchars($word['meaning']); ?>"
                                 data-category="<?php echo $word['category']; ?>"
                                 data-gender="<?php echo $word['gender']; ?>"
                                 data-number="<?php echo $word['number_type']; ?>">
                                <span class="arabic-word"><?php echo htmlspecialchars($word['arabic_word']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="sentence-area">
                <h3 style="text-align: center; color: var(--secondary-color); margin-bottom: 20px; font-size: 1.3rem;">
                    <i class="fas fa-magic"></i> منطقة بناء الجملة
                </h3>
                
                <div id="sentence-container" class="sentence-container" 
                     ondragover="allowDrop(event)" 
                     ondragenter="highlightDropArea(event)"
                     ondragleave="unhighlightDropArea(event)"
                     ondrop="dropWord(event)">
                    <p id="empty-message" style="text-align: center; width: 100%; color: #aaa; font-size: 1rem; padding: 30px 15px;">
                        <i class="fas fa-arrow-down fa-lg" style="margin-bottom: 10px; display: block;"></i>
                        اسحب كلمة من كل فئة هنا
                    </p>
                </div>
                
                <div id="validation-result" class="validation-result"></div>
                
                <div class="sentence-actions">
                    <button onclick="checkSentence()" class="btn">
                        <i class="fas fa-check-circle"></i> تحقق
                    </button>
                    <button onclick="showHint()" class="btn hint-btn">
                        <i class="fas fa-lightbulb"></i> تلميح
                    </button>
                    <button onclick="saveSentence()" class="btn">
                        <i class="fas fa-save"></i> حفظ
                    </button>
                    <button onclick="speakSentence()" class="btn speak-btn">
                        <i class="fas fa-volume-up"></i> نطق
                    </button>
                    <button onclick="clearSentence()" class="btn" style="background: linear-gradient(135deg, #6c757d, #495057);">
                        <i class="fas fa-trash-alt"></i> مسح
                    </button>
                </div>
                
                <div class="sentence-info">
                    <div id="final-sentence"></div>
                    <div class="word-count-display">
                        عدد الكلمات: <span id="word-count">0</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="navigation">
            <a href="index.php" class="btn">
                <i class="fas fa-home"></i> الرئيسية
            </a>
            <a href="spin-wheel.php" class="btn">
                <i class="fas fa-sync-alt"></i> العجلة
            </a>
            <button onclick="location.reload()" class="btn" style="background: linear-gradient(135deg, #9b59b6, #8e44ad);">
                <i class="fas fa-random"></i> إعادة ترتيب
            </button>
            <button onclick="clearSentence()" class="btn" style="background: linear-gradient(135deg, #e74c3c, #c0392b);">
                <i class="fas fa-redo"></i> بدء جديد
            </button>
        </div>
    </div>
    
    <script>
        let sentenceWords = [];
        const adminCorrectWordIds = <?php echo $adminAnswersJson ?: '[]'; ?>;
        const hasAdminAnswers = adminCorrectWordIds.length > 0;
        
        // Touch events for mobile
        let touchStartX = 0;
        let touchStartY = 0;
        
        function allowDrop(event) {
            event.preventDefault();
        }
        
        function highlightDropArea(event) {
            event.preventDefault();
            const container = document.getElementById('sentence-container');
            container.classList.add('active-drop');
        }
        
        function unhighlightDropArea(event) {
            const container = document.getElementById('sentence-container');
            container.classList.remove('active-drop');
        }
        
        // Handle drag start for both mouse and touch
        document.addEventListener('dragstart', function(event) {
            if (event.target.classList.contains('word-item')) {
                event.target.classList.add('dragging');
                event.dataTransfer.setData('text/plain', JSON.stringify({
                    id: event.target.dataset.id,
                    word: event.target.dataset.word,
                    meaning: event.target.dataset.meaning,
                    category: event.target.dataset.category,
                    gender: event.target.dataset.gender,
                    number: event.target.dataset.number
                }));
            }
            
            if (event.target.classList.contains('sentence-word')) {
                const data = {
                    word: event.target.dataset.word,
                    id: event.target.dataset.id,
                    category: event.target.dataset.category,
                    gender: event.target.dataset.gender,
                    number: event.target.dataset.number
                };
                event.dataTransfer.setData('text/plain', JSON.stringify(data));
                event.target.style.opacity = '0.7';
            }
        });
        
        document.addEventListener('dragend', function(event) {
            if (event.target.classList.contains('word-item')) {
                event.target.classList.remove('dragging');
            }
            if (event.target.classList.contains('sentence-word')) {
                event.target.style.opacity = '1';
            }
            unhighlightDropArea(event);
        });
        
        // Touch event handlers for mobile
        document.addEventListener('touchstart', function(event) {
            if (event.target.classList.contains('word-item')) {
                touchStartX = event.touches[0].clientX;
                touchStartY = event.touches[0].clientY;
                event.target.classList.add('dragging');
            }
        });
        
        document.addEventListener('touchend', function(event) {
            if (event.target.classList.contains('word-item')) {
                event.target.classList.remove('dragging');
            }
        });
        
        function dropWord(event) {
            event.preventDefault();
            unhighlightDropArea(event);
            
            let data;
            if (event.dataTransfer) {
                data = JSON.parse(event.dataTransfer.getData('text/plain'));
            } else if (event.target.dataset.word) {
                // For touch devices
                data = {
                    id: event.target.dataset.id,
                    word: event.target.dataset.word,
                    meaning: event.target.dataset.meaning,
                    category: event.target.dataset.category,
                    gender: event.target.dataset.gender,
                    number: event.target.dataset.number
                };
            } else {
                return;
            }
            
            const sentenceContainer = document.getElementById('sentence-container');
            const emptyMessage = document.getElementById('empty-message');
            
            if (emptyMessage) {
                emptyMessage.style.display = 'none';
            }
            
            if (sentenceWords.some(w => w.id === data.id)) {
                showAlert('⚠️ هذه الكلمة موجودة بالفعل في الجملة!');
                return;
            }
            
            if (sentenceWords.length >= 2) {
                showAlert('⚠️ الجملة الاسمية تحتاج فقط إلى كلمتين: مبتدأ و خبر');
                return;
            }
            
            const wordId = 'word-' + Date.now() + '-' + Math.random();
            const wordElement = document.createElement('div');
            wordElement.className = 'sentence-word';
            wordElement.id = wordId;
            wordElement.draggable = true;
            
            const arabicWord = document.createElement('span');
            arabicWord.textContent = data.word;
            arabicWord.style.fontFamily = "'Amiri', serif";
            arabicWord.style.fontSize = window.innerWidth < 768 ? "1.5rem" : "1.8rem";
            
            const deleteBtn = document.createElement('span');
            deleteBtn.className = 'delete-btn';
            deleteBtn.innerHTML = '<i class="fas fa-times"></i>';
            deleteBtn.onclick = function(e) {
                e.stopPropagation();
                removeWord(wordId);
            };
            
            wordElement.appendChild(arabicWord);
            wordElement.appendChild(deleteBtn);
            
            wordElement.dataset.id = data.id;
            wordElement.dataset.word = data.word;
            wordElement.dataset.category = data.category;
            wordElement.dataset.gender = data.gender;
            wordElement.dataset.number = data.number;
            
            sentenceContainer.appendChild(wordElement);
            
            sentenceWords.push({
                id: wordId,
                wordData: data,
                ...data
            });
            
            updateSentenceDisplay();
        }
        
        function removeWord(wordId) {
            sentenceWords = sentenceWords.filter(word => word.id !== wordId);
            const element = document.getElementById(wordId);
            if (element) {
                element.remove();
            }
            updateSentenceDisplay();
            
            if (sentenceWords.length === 0) {
                document.getElementById('empty-message').style.display = 'block';
            }
        }
        
        function updateSentenceDisplay() {
            const sentence = sentenceWords.map(w => w.word).join(' ');
            const wordCount = sentenceWords.length;
            
            document.getElementById('word-count').textContent = wordCount;
            document.getElementById('final-sentence').textContent = sentence || '...';
        }
        
        function checkSentence() {
            const validationResult = document.getElementById('validation-result');
            validationResult.style.display = 'block';
            
            if (sentenceWords.length === 0) {
                validationResult.className = 'validation-result incorrect';
                validationResult.innerHTML = '<i class="fas fa-exclamation-triangle"></i> الجملة فارغة! أضف كلمتين (مبتدأ و خبر) أولاً.';
                return;
            }
            
            if (sentenceWords.length !== 2) {
                validationResult.className = 'validation-result incorrect';
                validationResult.innerHTML = '<i class="fas fa-exclamation-triangle"></i> الجملة الاسمية تحتاج بالضبط إلى كلمتين فقط: مبتدأ و خبر.';
                return;
            }
            
            // Check against admin answers
            if (hasAdminAnswers) {
                const userWordIds = sentenceWords.map(w => parseInt(w.wordData.id));
                const correctAnswerIds = adminCorrectWordIds.map(id => parseInt(id));
                
                const allWordsCorrect = userWordIds.every(id => correctAnswerIds.includes(id));
                const correctCount = userWordIds.filter(id => correctAnswerIds.includes(id)).length;
                
                if (allWordsCorrect && userWordIds.length === correctAnswerIds.length) {
                    validationResult.className = 'validation-result correct';
                    validationResult.innerHTML = `
                        <i class="fas fa-trophy"></i> <strong>ممتاز! الإجابة صحيحة تماماً:</strong><br>
                        • الجملة مطابقة للإجابة الصحيحة المعينة من قبل المشرف<br>
                        • الكلمات: ${sentenceWords.map(w => w.word).join(' + ')}<br>
                        <br><i class="fas fa-star"></i> <span style="color: #28a745;">✅ 100% مطابقة للإجابة الرسمية</span>
                    `;
                    showAlert('🎉 الجملة الاسمية صحيحة تماماً ومطابقة لإجابة المشرف!');
                    return;
                } else if (correctCount > 0) {
                    validationResult.className = 'validation-result warning';
                    validationResult.innerHTML = `
                        <i class="fas fa-exclamation-circle"></i> <strong>جيد ولكن يحتاج تحسين:</strong><br>
                        • ${correctCount} من أصل 2 كلمة صحيحة<br>
                        • تحتاج إلى مراجعة الكلمات غير الصحيحة<br>
                        <br><i class="fas fa-info-circle"></i> <span style="color: #f39c12;">⚠️ ${Math.round((correctCount/2)*100)}% مطابقة للإجابة الرسمية</span>
                    `;
                    return;
                }
            }
            
            <?php if ($wheelResult): ?>
            const requiredGender = '<?php echo $required_gender; ?>';
            const requiredNumber = '<?php echo $required_number; ?>';
            
            let errors = [];
            let successMessages = [];
            
            const hasSubject = sentenceWords.some(w => w.category === 'subject');
            const hasPredicate = sentenceWords.some(w => w.category === 'predicate');
            
            if (!hasSubject) {
                errors.push('<i class="fas fa-times-circle"></i> مطلوب كلمة مبتدأ');
            }
            if (!hasPredicate) {
                errors.push('<i class="fas fa-times-circle"></i> مطلوب كلمة خبر');
            }
            
            if (requiredGender) {
                const wrongGenderWords = sentenceWords.filter(w => w.gender !== requiredGender);
                if (wrongGenderWords.length > 0) {
                    errors.push('<i class="fas fa-times-circle"></i> الكلمات غير متناسقة في الجنس');
                } else {
                    successMessages.push('<i class="fas fa-check-circle"></i> الجنس متناسق');
                }
            }
            
            if (requiredNumber) {
                const wrongNumberWords = sentenceWords.filter(w => w.number !== requiredNumber);
                if (wrongNumberWords.length > 0) {
                    errors.push('<i class="fas fa-times-circle"></i> الكلمات غير متناسقة في العدد');
                } else {
                    successMessages.push('<i class="fas fa-check-circle"></i> العدد متناسق');
                }
            }
            
            if (errors.length === 0) {
                validationResult.className = 'validation-result correct';
                let message = '<i class="fas fa-trophy"></i> <strong>ممتاز! الجملة الاسمية صحيحة:</strong>';
                successMessages.forEach(msg => {
                    message += '<br>• ' + msg;
                });
                message += '<br><br><i class="fas fa-star"></i> <strong>تركيب الجملة:</strong>';
                sentenceWords.forEach(word => {
                    const type = word.category === 'subject' ? 'مبتدأ' : 'خبر';
                    message += `<br>• ${word.word} (${type})`;
                });
                
                if (!hasAdminAnswers) {
                    message += '<br><br><i class="fas fa-info-circle"></i> <span style="color: #f39c12;">ملاحظة: لم يتم تعيين إجابة رسمية بعد</span>';
                }
                
                validationResult.innerHTML = message;
                showAlert('✅ الجملة الاسمية صحيحة!');
            } else {
                validationResult.className = 'validation-result incorrect';
                let message = '<i class="fas fa-exclamation-circle"></i> <strong>تحتاج الجملة إلى تحسين:</strong>';
                errors.forEach(error => {
                    message += '<br>• ' + error;
                });
                
                if (successMessages.length > 0) {
                    message += '<br><br><strong>الأشياء الصحيحة:</strong>';
                    successMessages.forEach(success => {
                        message += '<br>• ' + success;
                    });
                }
                
                validationResult.innerHTML = message;
            }
            <?php else: ?>
            const hasSubject = sentenceWords.some(w => w.category === 'subject');
            const hasPredicate = sentenceWords.some(w => w.category === 'predicate');
            
            if (hasSubject && hasPredicate) {
                validationResult.className = 'validation-result correct';
                let message = '<i class="fas fa-check-circle"></i> <strong>ممتاز! جملة اسمية صحيحة:</strong><br>' + 
                    '• يحتوي على مبتدأ<br>' +
                    '• يحتوي على خبر<br>' +
                    '• الجملة جاهزة للحفظ!';
                
                if (!hasAdminAnswers) {
                    message += '<br><br><i class="fas fa-info-circle"></i> <span style="color: #f39c12;">ملاحظة: لم يتم تعيين إجابة رسمية بعد</span>';
                }
                
                validationResult.innerHTML = message;
                showAlert('✅ الجملة الاسمية صحيحة');
            } else {
                validationResult.className = 'validation-result incorrect';
                validationResult.innerHTML = '<i class="fas fa-exclamation-circle"></i> <strong>الجملة غير كاملة:</strong><br>' + 
                    (!hasSubject ? '• مطلوب كلمة مبتدأ<br>' : '') +
                    (!hasPredicate ? '• مطلوب كلمة خبر' : '');
            }
            <?php endif; ?>
        }
        
        function showHint() {
            <?php if ($wheelResult): ?>
            let hint = '💡 تلميح بناء الجملة الاسمية\n';
            hint += '===================\n';
            hint += 'مطلوب:\n';
            hint += '1. كلمة مبتدأ\n';
            hint += '2. كلمة خبر\n\n';
            
            if ('<?php echo $required_gender; ?>') {
                hint += `الجنس: ${'<?php echo $required_gender; ?>' == 'masculine' ? 'مذكر 👨' : 'مؤنث 👩'}\n`;
            }
            
            if ('<?php echo $required_number; ?>') {
                hint += `العدد: ${'<?php echo $required_number; ?>' == 'singular' ? 'مفرد' : 
                       ('<?php echo $required_number; ?>' == 'dual' ? 'مثنى' : 'جمع')}\n`;
            }
            
            if (hasAdminAnswers) {
                hint += '\n✅ هناك إجابة صحيحة معينة من قبل المشرف\n';
                hint += 'حاول مطابقة الكلمات مع الإجابة الرسمية\n';
            }
            
            showAlert(hint);
            <?php else: ?>
            let hint = '💡 تلميح بناء الجملة الاسمية\n\n' +
                  '1. اختر كلمة من فئة "مبتدأ"\n' +
                  '2. اختر كلمة من فئة "خبر"\n\n' +
                  'مثال:\n' +
                  'الْمُسْلِمُ + نَاجِحٌ = الْمُسْلِمُ نَاجِحٌ\n' +
                  'الْمُعَلِّمَةُ + مُجْتَهِدَةٌ = الْمُعَلِّمَةُ مُجْتَهِدَةٌ';
            
            if (hasAdminAnswers) {
                hint += '\n\n✅ هناك إجابة صحيحة معينة من قبل المشرف\n';
                hint += 'حاول مطابقة الكلمات مع الإجابة الرسمية\n';
            }
            
            showAlert(hint);
            <?php endif; ?>
        }
        
        function speakSentence() {
            const sentence = sentenceWords.map(w => w.word).join(' ');
            
            if (sentence.trim() === '') {
                showAlert('🔇 لا توجد جملة لنطقها');
                return;
            }
            
            if ('speechSynthesis' in window) {
                const utterance = new SpeechSynthesisUtterance(sentence);
                utterance.lang = 'ar-SA';
                utterance.rate = 0.8;
                
                speechSynthesis.speak(utterance);
                showAlert('🔊 جاري نطق الجملة...');
            } else {
                showAlert('⚠️ ميزة النطق غير مدعومة');
            }
        }
        
        function saveSentence() {
            const sentence = sentenceWords.map(w => w.word).join(' ');
            
            if (sentence.trim() === '') {
                showAlert('📝 الرجاء بناء جملة أولاً');
                return;
            }
            
            if (sentenceWords.length !== 2) {
                showAlert('⚠️ الجملة الاسمية تحتاج كلمتين فقط');
                return;
            }
            
            let matchMessage = '';
            if (hasAdminAnswers) {
                const userWordIds = sentenceWords.map(w => parseInt(w.wordData.id));
                const correctAnswerIds = adminCorrectWordIds.map(id => parseInt(id));
                const allWordsCorrect = userWordIds.every(id => correctAnswerIds.includes(id));
                
                if (allWordsCorrect) {
                    matchMessage = '\n✅ هذه الجملة مطابقة للإجابة الرسمية!';
                } else {
                    matchMessage = '\n⚠️ هذه الجملة لا تطابق الإجابة الرسمية';
                }
            }
            
            showAlert('💾 حفظ الجملة الاسمية\n\n' + sentence + matchMessage + '\n\nجاري الحفظ...');
            
            fetch('save_sentence.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'sentence=' + encodeURIComponent(sentence) + 
                      '&matches_admin=' + (hasAdminAnswers ? '1' : '0') +
                      '&wheel_item_id=' + encodeURIComponent('<?php echo isset($wheelResult["id"]) ? $wheelResult["id"] : ""; ?>')
            })
            .then(response => response.text())
            .then(data => {
                if (data === 'OK') {
                    showAlert('✅ تم حفظ الجملة بنجاح!' + (matchMessage ? '\n' + matchMessage : ''));
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 1500);
                } else {
                    showAlert('❌ حدث خطأ في حفظ الجملة');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                localStorage.setItem('arabic_sentence', sentence);
                showAlert('⚠️ تم حفظ الجملة محلياً');
            });
        }
        
        function clearSentence() {
            if (sentenceWords.length === 0) return;
            
            showAlert('🗑️ مسح الجملة\nهل تريد مسح الجملة بالكامل؟');
            
            // Use confirm for better mobile experience
            if (confirm('هل تريد مسح الجملة بالكامل؟')) {
                sentenceWords = [];
                const container = document.getElementById('sentence-container');
                container.innerHTML = '<p id="empty-message" style="text-align: center; width: 100%; color: #aaa; font-size: 1rem; padding: 30px 15px; display: block;"><i class="fas fa-arrow-down fa-lg" style="margin-bottom: 10px; display: block;"></i>اسحب كلمة من كل فئة هنا</p>';
                updateSentenceDisplay();
                
                const validationResult = document.getElementById('validation-result');
                validationResult.style.display = 'none';
                
                showAlert('✅ تم مسح الجملة');
            }
        }
        
        function showAlert(message) {
            // For mobile, use alert for simplicity
            alert(message);
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            updateSentenceDisplay();
            
            if (hasAdminAnswers) {
                console.log('✅ هناك إجابات معينة من قبل المشرف:', adminCorrectWordIds);
            }
            
            // Initialize touch events for word items
            document.querySelectorAll('.word-item').forEach(item => {
                item.addEventListener('touchstart', function(e) {
                    this.classList.add('dragging');
                    
                    // Simulate drag data for touch devices
                    const data = {
                        id: this.dataset.id,
                        word: this.dataset.word,
                        meaning: this.dataset.meaning,
                        category: this.dataset.category,
                        gender: this.dataset.gender,
                        number: this.dataset.number
                    };
                    
                    // Create a custom event for drop handling
                    const event = new CustomEvent('customdrop', { detail: data });
                    setTimeout(() => {
                        document.getElementById('sentence-container').dispatchEvent(event);
                    }, 100);
                });
                
                item.addEventListener('touchend', function() {
                    this.classList.remove('dragging');
                });
            });
            
            // Handle custom drop event for touch devices
            document.getElementById('sentence-container').addEventListener('customdrop', function(e) {
                dropWord({ detail: e.detail });
            });
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            // Adjust font sizes if needed
            const sentenceWordsElements = document.querySelectorAll('.sentence-word span');
            sentenceWordsElements.forEach(span => {
                span.style.fontSize = window.innerWidth < 768 ? "1.5rem" : "1.8rem";
            });
        });
    </script>
</body>
</html>