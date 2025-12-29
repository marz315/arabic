<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit();
}

$conn = mysqli_connect('localhost', 'root', '', 'arabic_sentence');

// Get wheel items
$wheel_items = [];
$result = mysqli_query($conn, "SELECT * FROM wheel_items ORDER BY id");
while ($row = mysqli_fetch_assoc($result)) {
    $wheel_items[] = $row;
}

// ============ AMBIL SEMUA KATA DARI DATABASE ============
$all_words = [];
$word_result = mysqli_query($conn, "SELECT * FROM arabic_words ORDER BY category, gender, number_type");
while ($row = mysqli_fetch_assoc($word_result)) {
    $all_words[] = $row;
}

// Group words by category
$words_by_category = [];
foreach ($all_words as $word) {
    $cat = $word['category'];
    if (!isset($words_by_category[$cat])) {
        $words_by_category[$cat] = [];
    }
    $words_by_category[$cat][] = $word;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_answers'])) {
        $wheel_item_id = intval($_POST['wheel_item_id']);
        
        if ($wheel_item_id > 6) {
            $first_answer = isset($_POST['first_correct_words']) ? $_POST['first_correct_words'] : [];
            $second_answer = isset($_POST['second_correct_words']) ? $_POST['second_correct_words'] : [];
            
            $all_answers = [
                'first_set' => $first_answer,
                'second_set' => $second_answer
            ];
            
            $correct_words_json = json_encode($all_answers);
        } else {
            $selected_words = isset($_POST['correct_words']) ? $_POST['correct_words'] : [];
            $correct_words_json = json_encode($selected_words);
        }
        
        $check_sql = "SELECT * FROM wheel_answers WHERE wheel_item_id = $wheel_item_id";
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $update_sql = "UPDATE wheel_answers SET correct_words = '$correct_words_json' WHERE wheel_item_id = $wheel_item_id";
            mysqli_query($conn, $update_sql);
            $message = "Jawapan untuk soalan #$wheel_item_id telah dikemaskini!";
        } else {
            $insert_sql = "INSERT INTO wheel_answers (wheel_item_id, correct_words) VALUES ($wheel_item_id, '$correct_words_json')";
            mysqli_query($conn, $insert_sql);
            $message = "Jawapan untuk soalan #$wheel_item_id telah disimpan!";
        }
        
        $message_type = 'success';
    }
}

// Get existing answers
$existing_answers = [];
$answers_result = mysqli_query($conn, "SELECT * FROM wheel_answers");
while ($row = mysqli_fetch_assoc($answers_result)) {
    $existing_answers[$row['wheel_item_id']] = json_decode($row['correct_words'], true);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Admin - Set Jawapan</title>
    <link href="https://fonts.googleapis.com/css2?family=Amiri&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --nominal-color: #3498db;
            --verbal-color: #e74c3c;
            --set1-color: #27ae60;
            --set2-color: #9b59b6;
            --light-bg: #f8f9fa;
            --card-shadow: 0 5px 15px rgba(0,0,0,0.08);
            --hover-shadow: 0 10px 25px rgba(0,0,0,0.15);
            --border-radius: 12px;
            --transition: all 0.3s ease;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Amiri', serif;
            background: #f5f7fa;
            padding: 15px;
            min-height: 100vh;
            font-size: 14px;
        }

        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        .admin-header {
            background: white;
            padding: 20px 15px;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            border-right: 4px solid var(--nominal-color);
        }

        @media (min-width: 768px) {
            .admin-header {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                padding: 25px;
            }
        }

        .admin-title {
            font-size: 22px;
            color: #2c3e50;
            margin: 0;
            text-align: center;
        }

        @media (min-width: 768px) {
            .admin-title {
                font-size: 28px;
                text-align: right;
            }
        }

        .admin-subtitle {
            color: #7f8c8d;
            margin-top: 5px;
            font-size: 14px;
            text-align: center;
        }

        @media (min-width: 768px) {
            .admin-subtitle {
                font-size: 16px;
                text-align: right;
            }
        }

        .admin-actions {
            display: flex;
            justify-content: center;
        }

        @media (min-width: 768px) {
            .admin-actions {
                justify-content: flex-start;
            }
        }

        .logout-btn {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
            font-size: 14px;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }

        .wheel-items-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        @media (min-width: 768px) {
            .wheel-items-grid {
                grid-template-columns: repeat(auto-fill, minmax(500px, 1fr));
                gap: 25px;
            }
        }

        .wheel-item-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            border: 2px solid transparent;
            width: 100%;
        }

        .wheel-item-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }

        @media (max-width: 767px) {
            .wheel-item-card:hover {
                transform: none;
            }
        }

        .nominal-card {
            border-color: var(--nominal-color);
        }

        .verbal-card {
            border-color: var(--verbal-color);
        }

        .card-header {
            padding: 20px 15px;
            color: white;
            position: relative;
        }

        @media (min-width: 768px) {
            .card-header {
                padding: 20px;
            }
        }

        .nominal-header {
            background: linear-gradient(135deg, var(--nominal-color), #2980b9);
        }

        .verbal-header {
            background: linear-gradient(135deg, var(--verbal-color), #c0392b);
        }

        .question-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(255,255,255,0.2);
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }

        @media (min-width: 768px) {
            .question-badge {
                width: 35px;
                height: 35px;
                font-size: 16px;
                top: 15px;
                left: 15px;
            }
        }

        .sentence-type {
            font-size: 12px;
            background: rgba(255,255,255,0.2);
            padding: 4px 10px;
            border-radius: 15px;
            display: inline-block;
            margin-bottom: 8px;
        }

        @media (min-width: 768px) {
            .sentence-type {
                font-size: 14px;
                padding: 5px 12px;
            }
        }

        .arabic-text {
            font-size: 18px;
            font-weight: bold;
            margin: 10px 0;
            line-height: 1.4;
        }

        @media (min-width: 768px) {
            .arabic-text {
                font-size: 22px;
            }
        }

        .english-text {
            font-size: 13px;
            opacity: 0.9;
        }

        @media (min-width: 768px) {
            .english-text {
                font-size: 14px;
            }
        }

        .requirement {
            font-size: 12px;
            background: rgba(255,255,255,0.3);
            padding: 8px;
            border-radius: 8px;
            margin-top: 15px;
            line-height: 1.5;
        }

        @media (min-width: 768px) {
            .requirement {
                font-size: 13px;
            }
        }

        .card-body {
            padding: 20px 15px;
        }

        @media (min-width: 768px) {
            .card-body {
                padding: 25px;
            }
        }

        .selection-groups {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        @media (min-width: 768px) {
            .selection-groups {
                gap: 25px;
            }
        }

        .selection-group {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            border: 2px solid #e9ecef;
        }

        @media (min-width: 768px) {
            .selection-group {
                padding: 20px;
            }
        }

        .group-title {
            color: #2c3e50;
            font-size: 16px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        @media (min-width: 768px) {
            .group-title {
                font-size: 18px;
                margin-bottom: 20px;
            }
        }

        .nominal-card .group-title {
            border-bottom-color: var(--nominal-color);
        }

        .verbal-card .group-title {
            border-bottom-color: var(--verbal-color);
        }

        .group-title-text {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .group-count {
            font-size: 11px;
            color: white;
            background: #e74c3c;
            padding: 3px 8px;
            border-radius: 12px;
            font-weight: normal;
        }

        @media (min-width: 768px) {
            .group-count {
                font-size: 13px;
                padding: 3px 10px;
            }
        }

        .words-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 10px;
            max-height: 300px;
            overflow-y: auto;
            padding: 10px;
            background: white;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }

        @media (min-width: 480px) {
            .words-grid {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
                gap: 12px;
            }
        }

        @media (min-width: 768px) {
            .words-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 15px;
                max-height: 350px;
                padding: 15px;
            }
        }

        .word-option {
            background: white;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            padding: 12px;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            min-height: 90px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        @media (min-width: 768px) {
            .word-option {
                padding: 15px;
                min-height: 100px;
            }
        }

        .word-option:hover {
            border-color: #adb5bd;
            background: #f8f9fa;
        }

        @media (min-width: 768px) {
            .word-option:hover {
                transform: translateY(-3px);
            }
        }

        .word-option.selected {
            border-color: #28a745;
            background: #d4edda;
        }

        .nominal-card .word-option.selected {
            border-color: var(--nominal-color);
            background: #e3f2fd;
        }

        .arabic-word {
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 6px;
            line-height: 1.4;
        }

        @media (min-width: 768px) {
            .arabic-word {
                font-size: 20px;
                margin-bottom: 8px;
            }
        }

        .word-meaning {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 8px;
        }

        @media (min-width: 768px) {
            .word-meaning {
                font-size: 13px;
                margin-bottom: 10px;
            }
        }

        .word-tags {
            display: flex;
            justify-content: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        @media (min-width: 768px) {
            .word-tags {
                gap: 8px;
            }
        }

        .word-tag {
            background: #f0f0f0;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 10px;
            color: #555;
        }

        @media (min-width: 768px) {
            .word-tag {
                font-size: 12px;
                padding: 4px 10px;
            }
        }

        .verbal-sets {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        @media (min-width: 768px) {
            .verbal-sets {
                gap: 30px;
            }
        }

        .answer-set {
            background: white;
            border-radius: 10px;
            padding: 20px 15px;
            border-left: 5px solid;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        @media (min-width: 768px) {
            .answer-set {
                padding: 25px;
            }
        }

        .set-1 {
            border-left-color: var(--set1-color);
        }

        .set-2 {
            border-left-color: var(--set2-color);
        }

        .set-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid rgba(0,0,0,0.1);
        }

        @media (min-width: 768px) {
            .set-header {
                gap: 15px;
                margin-bottom: 25px;
                padding-bottom: 15px;
            }
        }

        .set-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: white;
            font-weight: bold;
            flex-shrink: 0;
        }

        @media (min-width: 768px) {
            .set-icon {
                width: 45px;
                height: 45px;
                font-size: 20px;
            }
        }

        .set-1 .set-icon {
            background: linear-gradient(135deg, var(--set1-color), #229954);
        }

        .set-2 .set-icon {
            background: linear-gradient(135deg, var(--set2-color), #8e44ad);
        }

        .set-title {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
        }

        @media (min-width: 768px) {
            .set-title {
                font-size: 20px;
            }
        }

        .set-1 .set-title {
            color: var(--set1-color);
        }

        .set-2 .set-title {
            color: var(--set2-color);
        }

        .set-description {
            font-size: 13px;
            color: #6c757d;
            margin-top: 5px;
        }

        @media (min-width: 768px) {
            .set-description {
                font-size: 14px;
            }
        }

        .category-section {
            margin-bottom: 20px;
        }

        @media (min-width: 768px) {
            .category-section {
                margin-bottom: 25px;
            }
        }

        .category-label {
            font-size: 15px;
            font-weight: bold;
            color: #495057;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e9ecef;
        }

        @media (min-width: 768px) {
            .category-label {
                font-size: 16px;
                gap: 10px;
                margin-bottom: 15px;
            }
        }

        .set-1 .category-label {
            border-bottom-color: rgba(39, 174, 96, 0.3);
        }

        .set-2 .category-label {
            border-bottom-color: rgba(155, 89, 182, 0.3);
        }

        .category-label i {
            color: #6c757d;
        }

        .category-words {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 10px;
            max-height: 200px;
            overflow-y: auto;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }

        @media (min-width: 480px) {
            .category-words {
                grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            }
        }

        @media (min-width: 768px) {
            .category-words {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 12px;
                max-height: 250px;
                padding: 15px;
            }
        }

        .verbal-word-option {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
        }

        @media (min-width: 768px) {
            .verbal-word-option {
                padding: 15px;
            }
        }

        .verbal-word-option:hover {
            border-color: #adb5bd;
            background: #f8f9fa;
        }

        @media (min-width: 768px) {
            .verbal-word-option:hover {
                transform: translateY(-2px);
            }
        }

        .verbal-word-option.selected {
            border-color: #28a745;
            background: #d4edda;
        }

        .set-1 .verbal-word-option.selected {
            border-color: var(--set1-color);
            background: #d4f4dd;
        }

        .set-2 .verbal-word-option.selected {
            border-color: var(--set2-color);
            background: #e8daef;
        }

        .verbal-arabic {
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        @media (min-width: 768px) {
            .verbal-arabic {
                font-size: 18px;
            }
        }

        .save-btn-container {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 2px solid #e9ecef;
        }

        @media (min-width: 768px) {
            .save-btn-container {
                margin-top: 30px;
                padding-top: 25px;
            }
        }

        .save-btn {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: var(--transition);
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        @media (min-width: 768px) {
            .save-btn {
                padding: 16px;
                font-size: 16px;
                gap: 12px;
            }
        }

        .save-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(46, 204, 113, 0.3);
        }

        @media (max-width: 767px) {
            .save-btn:hover {
                transform: none;
            }
        }

        .save-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        .message-box {
            padding: 15px;
            border-radius: var(--border-radius);
            margin-bottom: 20px;
            display: none;
            animation: fadeIn 0.5s ease;
            font-size: 14px;
        }

        @media (min-width: 768px) {
            .message-box {
                padding: 20px;
                font-size: inherit;
            }
        }

        .message-box.show {
            display: block;
        }

        .message-success {
            background: #d4edda;
            border: 2px solid #c3e6cb;
            color: #155724;
        }

        .word-count-info {
            background: #e3f2fd;
            border-radius: var(--border-radius);
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #1976d2;
            display: flex;
            align-items: center;
            gap: 12px;
            line-height: 1.5;
        }

        @media (min-width: 768px) {
            .word-count-info {
                padding: 15px;
                font-size: 14px;
                gap: 15px;
            }
        }

        .word-count-info i {
            font-size: 18px;
            flex-shrink: 0;
        }

        @media (min-width: 768px) {
            .word-count-info i {
                font-size: 20px;
            }
        }

        .word-count-info strong {
            color: #0d47a1;
        }

        .selection-summary {
            position: fixed;
            bottom: 15px;
            right: 15px;
            left: 15px;
            background: #2c3e50;
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            font-size: 13px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            text-align: center;
        }

        @media (min-width: 480px) {
            .selection-summary {
                right: 20px;
                left: auto;
                max-width: 300px;
                justify-content: flex-start;
                text-align: right;
            }
        }

        @media (min-width: 768px) {
            .selection-summary {
                font-size: 14px;
                padding: 15px 25px;
            }
        }

        .selection-summary.show {
            display: flex;
            animation: slideInUp 0.3s ease;
        }

        /* Mobile-specific improvements */
        @media (max-width: 767px) {
            body {
                padding: 10px;
            }
            
            .arabic-text {
                font-size: 16px;
                text-align: center;
            }
            
            .words-grid, .category-words {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }
            
            .word-option, .verbal-word-option {
                padding: 10px;
                min-height: 80px;
            }
            
            .verbal-sets {
                gap: 15px;
            }
            
            .answer-set {
                padding: 15px 12px;
            }
            
            .set-header {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .set-icon {
                width: 35px;
                height: 35px;
                font-size: 16px;
            }
            
            .set-title {
                font-size: 16px;
            }
            
            .set-description {
                font-size: 12px;
            }
        }

        /* Extra small devices */
        @media (max-width: 360px) {
            .words-grid, .category-words {
                grid-template-columns: 1fr;
            }
            
            .logout-btn {
                padding: 10px 15px;
                font-size: 13px;
            }
            
            .save-btn {
                padding: 12px;
                font-size: 14px;
            }
        }

        /* Tablet landscape */
        @media (min-width: 768px) and (max-width: 1024px) {
            .wheel-items-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .words-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .category-words {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideInUp {
            from { transform: translateY(100px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <div>
                <h1 class="admin-title">لوحة التحكم - تعيين الإجابات</h1>
                <div class="admin-subtitle">
                    <i class="fas fa-user"></i> مسجل الدخول كـ: <strong><?php echo $_SESSION['admin_username']; ?></strong>
                </div>
            </div>
            <div class="admin-actions">
                <a href="admin-logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                </a>
            </div>
        </div>

        <?php if (isset($message)): ?>
        <div class="message-box message-success show">
            <i class="fas fa-check-circle"></i> <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <div class="word-count-info">
            <i class="fas fa-info-circle"></i>
            <div>
                <strong>عدد الكلمات المتاحة:</strong>
                <?php 
                $subject_count = isset($words_by_category['subject']) ? count($words_by_category['subject']) : 0;
                $predicate_count = isset($words_by_category['predicate']) ? count($words_by_category['predicate']) : 0;
                $verb_count = isset($words_by_category['verb']) ? count($words_by_category['verb']) : 0;
                $object_count = isset($words_by_category['object']) ? count($words_by_category['object']) : 0;
                ?>
                مبتدأ: <?php echo $subject_count; ?> | 
                خبر: <?php echo $predicate_count; ?> | 
                فعل: <?php echo $verb_count; ?> | 
                مفعول به: <?php echo $object_count; ?>
            </div>
        </div>

        <div class="wheel-items-grid">
            <?php foreach ($wheel_items as $item): 
                $is_nominal = $item['id'] <= 6;
                $is_verbal = $item['id'] > 6;
                
                $existing_selected = isset($existing_answers[$item['id']]) ? $existing_answers[$item['id']] : [];
                
                if ($is_verbal) {
                    $first_existing = isset($existing_selected['first_set']) ? $existing_selected['first_set'] : [];
                    $second_existing = isset($existing_selected['second_set']) ? $existing_selected['second_set'] : [];
                }
            ?>
            <div class="wheel-item-card <?php echo $is_nominal ? 'nominal-card' : 'verbal-card'; ?>">
                <div class="card-header <?php echo $is_nominal ? 'nominal-header' : 'verbal-header'; ?>">
                    <div class="question-badge"><?php echo $item['id']; ?></div>
                    <div class="sentence-type">
                        <?php echo $is_nominal ? 'الجملة الاسمية (١-٦)' : 'الجملة الفعلية (٧-١٢)'; ?>
                    </div>
                    <div class="arabic-text"><?php echo $item['arabic_text']; ?></div>
                    <div class="english-text"><?php echo $item['english_description']; ?></div>
                    <div class="requirement">
                        <i class="fas fa-info-circle"></i>
                        <?php if ($is_nominal): ?>
                        اختر <strong>كلمة واحدة</strong> من كل فئة: <strong>مبتدأ + خبر</strong>
                        <?php else: ?>
                        اختر <strong>مجموعتين</strong>: <strong>فعل+فاعل</strong> و <strong>فعل+فاعل+مفعول به</strong>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card-body">
                    <form method="POST" class="answer-form" data-item-id="<?php echo $item['id']; ?>" data-type="<?php echo $is_nominal ? 'nominal' : 'verbal'; ?>">
                        <input type="hidden" name="wheel_item_id" value="<?php echo $item['id']; ?>">
                        
                        <?php if ($is_nominal): ?>
                        <div class="selection-groups">
                            <!-- Mubtada (Subject) -->
                            <div class="selection-group">
                                <div class="group-title">
                                    <div class="group-title-text">
                                        <i class="fas fa-user"></i> المبتدأ
                                    </div>
                                    <span class="group-count">اختر ١</span>
                                </div>
                                <div class="words-grid" id="subject-<?php echo $item['id']; ?>">
                                    <?php if (isset($words_by_category['subject']) && !empty($words_by_category['subject'])): ?>
                                        <?php foreach ($words_by_category['subject'] as $word): 
                                            $is_selected = in_array($word['id'], $existing_selected);
                                            $gender_text = $word['gender'] == 'masculine' ? 'مذكر' : 'مؤنث';
                                            $number_text = $word['number_type'] == 'singular' ? 'مفرد' : 
                                                         ($word['number_type'] == 'dual' ? 'مثنى' : 'جمع');
                                        ?>
                                        <div class="word-option <?php echo $is_selected ? 'selected' : ''; ?>" 
                                             onclick="toggleNominalSelection(this, 'subject', <?php echo $item['id']; ?>)">
                                            <input type="checkbox" name="correct_words[]" 
                                                   value="<?php echo $word['id']; ?>"
                                                   <?php echo $is_selected ? 'checked' : ''; ?>
                                                   style="display: none;"
                                                   data-category="subject">
                                            <div class="arabic-word"><?php echo htmlspecialchars($word['arabic_word']); ?></div>
                                            <div class="word-meaning"><?php echo htmlspecialchars($word['meaning']); ?></div>
                                            <div class="word-tags">
                                                <span class="word-tag"><?php echo $gender_text; ?></span>
                                                <span class="word-tag"><?php echo $number_text; ?></span>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div style="grid-column: 1 / -1; text-align: center; padding: 20px; color: #95a5a6;">
                                            <i class="fas fa-exclamation-circle"></i><br>
                                            لا توجد كلمات في فئة المبتدأ
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Khabar (Predicate) -->
                            <div class="selection-group">
                                <div class="group-title">
                                    <div class="group-title-text">
                                        <i class="fas fa-comment"></i> الخبر
                                    </div>
                                    <span class="group-count">اختر ١</span>
                                </div>
                                <div class="words-grid" id="predicate-<?php echo $item['id']; ?>">
                                    <?php if (isset($words_by_category['predicate']) && !empty($words_by_category['predicate'])): ?>
                                        <?php foreach ($words_by_category['predicate'] as $word): 
                                            $is_selected = in_array($word['id'], $existing_selected);
                                            $gender_text = $word['gender'] == 'masculine' ? 'مذكر' : 'مؤنث';
                                            $number_text = $word['number_type'] == 'singular' ? 'مفرد' : 
                                                         ($word['number_type'] == 'dual' ? 'مثنى' : 'جمع');
                                        ?>
                                        <div class="word-option <?php echo $is_selected ? 'selected' : ''; ?>" 
                                             onclick="toggleNominalSelection(this, 'predicate', <?php echo $item['id']; ?>)">
                                            <input type="checkbox" name="correct_words[]" 
                                                   value="<?php echo $word['id']; ?>"
                                                   <?php echo $is_selected ? 'checked' : ''; ?>
                                                   style="display: none;"
                                                   data-category="predicate">
                                            <div class="arabic-word"><?php echo htmlspecialchars($word['arabic_word']); ?></div>
                                            <div class="word-meaning"><?php echo htmlspecialchars($word['meaning']); ?></div>
                                            <div class="word-tags">
                                                <span class="word-tag"><?php echo $gender_text; ?></span>
                                                <span class="word-tag"><?php echo $number_text; ?></span>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div style="grid-column: 1 / -1; text-align: center; padding: 20px; color: #95a5a6;">
                                            <i class="fas fa-exclamation-circle"></i><br>
                                            لا توجد كلمات في فئة الخبر
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <?php else: ?>
                        <div class="verbal-sets">
                            <div class="answer-set set-1">
                                <div class="set-header">
                                    <div class="set-icon">١</div>
                                    <div>
                                        <h3 class="set-title">فعل + فاعل</h3>
                                        <div class="set-description">اختر فعل واحد وفاعل واحد</div>
                                    </div>
                                </div>

                                <div class="category-section">
                                    <div class="category-label">
                                        <i class="fas fa-bolt"></i> الفعل
                                        <span style="font-size: 12px; color: #6c757d; margin-right: auto;">(اختر ١)</span>
                                    </div>
                                    <div class="category-words">
                                        <?php if (isset($words_by_category['verb']) && !empty($words_by_category['verb'])): ?>
                                            <?php foreach ($words_by_category['verb'] as $word): 
                                                $is_selected = in_array($word['id'], $first_existing);
                                                $gender_text = $word['gender'] == 'masculine' ? 'مذكر' : 'مؤنث';
                                                $number_text = $word['number_type'] == 'singular' ? 'مفرد' : 
                                                             ($word['number_type'] == 'dual' ? 'مثنى' : 'جمع');
                                            ?>
                                            <div class="verbal-word-option <?php echo $is_selected ? 'selected' : ''; ?>" 
                                                 onclick="toggleVerbalSelection(this, 'verb', 'first', <?php echo $item['id']; ?>)">
                                                <input type="checkbox" name="first_correct_words[]" 
                                                       value="<?php echo $word['id']; ?>"
                                                       <?php echo $is_selected ? 'checked' : ''; ?>
                                                       style="display: none;"
                                                       data-category="verb"
                                                       data-set="first">
                                                <div class="verbal-arabic"><?php echo htmlspecialchars($word['arabic_word']); ?></div>
                                                <div class="word-tags">
                                                    <span class="word-tag"><?php echo $gender_text; ?></span>
                                                    <span class="word-tag"><?php echo $number_text; ?></span>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <div style="grid-column: 1 / -1; text-align: center; padding: 15px; color: #95a5a6;">
                                                <i class="fas fa-exclamation-circle"></i><br>
                                                لا توجد كلمات في فئة الفعل
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="category-section">
                                    <div class="category-label">
                                        <i class="fas fa-user"></i> الفاعل
                                        <span style="font-size: 12px; color: #6c757d; margin-right: auto;">(اختر ١)</span>
                                    </div>
                                    <div class="category-words">
                                        <?php if (isset($words_by_category['subject']) && !empty($words_by_category['subject'])): ?>
                                            <?php foreach ($words_by_category['subject'] as $word): 
                                                $is_selected = in_array($word['id'], $first_existing);
                                                $gender_text = $word['gender'] == 'masculine' ? 'مذكر' : 'مؤنث';
                                                $number_text = $word['number_type'] == 'singular' ? 'مفرد' : 
                                                             ($word['number_type'] == 'dual' ? 'مثنى' : 'جمع');
                                            ?>
                                            <div class="verbal-word-option <?php echo $is_selected ? 'selected' : ''; ?>" 
                                                 onclick="toggleVerbalSelection(this, 'subject', 'first', <?php echo $item['id']; ?>)">
                                                <input type="checkbox" name="first_correct_words[]" 
                                                       value="<?php echo $word['id']; ?>"
                                                       <?php echo $is_selected ? 'checked' : ''; ?>
                                                       style="display: none;"
                                                       data-category="subject"
                                                       data-set="first">
                                                <div class="verbal-arabic"><?php echo htmlspecialchars($word['arabic_word']); ?></div>
                                                <div class="word-tags">
                                                    <span class="word-tag"><?php echo $gender_text; ?></span>
                                                    <span class="word-tag"><?php echo $number_text; ?></span>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <div style="grid-column: 1 / -1; text-align: center; padding: 15px; color: #95a5a6;">
                                                <i class="fas fa-exclamation-circle"></i><br>
                                                لا توجد كلمات في فئة الفاعل
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="answer-set set-2">
                                <div class="set-header">
                                    <div class="set-icon">٢</div>
                                    <div>
                                        <h3 class="set-title">فعل + فاعل + مفعول به</h3>
                                        <div class="set-description">اختر فعل واحد، فاعل واحد، ومفعول به واحد</div>
                                    </div>
                                </div>

                                <div class="category-section">
                                    <div class="category-label">
                                        <i class="fas fa-bolt"></i> الفعل
                                        <span style="font-size: 12px; color: #6c757d; margin-right: auto;">(اختر ١)</span>
                                    </div>
                                    <div class="category-words">
                                        <?php if (isset($words_by_category['verb']) && !empty($words_by_category['verb'])): ?>
                                            <?php foreach ($words_by_category['verb'] as $word): 
                                                $is_selected = in_array($word['id'], $second_existing);
                                                $gender_text = $word['gender'] == 'masculine' ? 'مذكر' : 'مؤنث';
                                                $number_text = $word['number_type'] == 'singular' ? 'مفرد' : 
                                                             ($word['number_type'] == 'dual' ? 'مثنى' : 'جمع');
                                            ?>
                                            <div class="verbal-word-option <?php echo $is_selected ? 'selected' : ''; ?>" 
                                                 onclick="toggleVerbalSelection(this, 'verb', 'second', <?php echo $item['id']; ?>)">
                                                <input type="checkbox" name="second_correct_words[]" 
                                                       value="<?php echo $word['id']; ?>"
                                                       <?php echo $is_selected ? 'checked' : ''; ?>
                                                       style="display: none;"
                                                       data-category="verb"
                                                       data-set="second">
                                                <div class="verbal-arabic"><?php echo htmlspecialchars($word['arabic_word']); ?></div>
                                                <div class="word-tags">
                                                    <span class="word-tag"><?php echo $gender_text; ?></span>
                                                    <span class="word-tag"><?php echo $number_text; ?></span>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="category-section">
                                    <div class="category-label">
                                        <i class="fas fa-user"></i> الفاعل
                                        <span style="font-size: 12px; color: #6c757d; margin-right: auto;">(اختر ١)</span>
                                    </div>
                                    <div class="category-words">
                                        <?php if (isset($words_by_category['subject']) && !empty($words_by_category['subject'])): ?>
                                            <?php foreach ($words_by_category['subject'] as $word): 
                                                $is_selected = in_array($word['id'], $second_existing);
                                                $gender_text = $word['gender'] == 'masculine' ? 'مذكر' : 'مؤنث';
                                                $number_text = $word['number_type'] == 'singular' ? 'مفرد' : 
                                                             ($word['number_type'] == 'dual' ? 'مثنى' : 'جمع');
                                            ?>
                                            <div class="verbal-word-option <?php echo $is_selected ? 'selected' : ''; ?>" 
                                                 onclick="toggleVerbalSelection(this, 'subject', 'second', <?php echo $item['id']; ?>)">
                                                <input type="checkbox" name="second_correct_words[]" 
                                                       value="<?php echo $word['id']; ?>"
                                                       <?php echo $is_selected ? 'checked' : ''; ?>
                                                       style="display: none;"
                                                       data-category="subject"
                                                       data-set="second">
                                                <div class="verbal-arabic"><?php echo htmlspecialchars($word['arabic_word']); ?></div>
                                                <div class="word-tags">
                                                    <span class="word-tag"><?php echo $gender_text; ?></span>
                                                    <span class="word-tag"><?php echo $number_text; ?></span>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="category-section">
                                    <div class="category-label">
                                        <i class="fas fa-bullseye"></i> المفعول به
                                        <span style="font-size: 12px; color: #6c757d; margin-right: auto;">(اختر ١)</span>
                                    </div>
                                    <div class="category-words">
                                        <?php if (isset($words_by_category['object']) && !empty($words_by_category['object'])): ?>
                                            <?php foreach ($words_by_category['object'] as $word): 
                                                $is_selected = in_array($word['id'], $second_existing);
                                                $gender_text = $word['gender'] == 'masculine' ? 'مذكر' : 'مؤنث';
                                                $number_text = $word['number_type'] == 'singular' ? 'مفرد' : 
                                                             ($word['number_type'] == 'dual' ? 'مثنى' : 'جمع');
                                            ?>
                                            <div class="verbal-word-option <?php echo $is_selected ? 'selected' : ''; ?>" 
                                                 onclick="toggleVerbalSelection(this, 'object', 'second', <?php echo $item['id']; ?>)">
                                                <input type="checkbox" name="second_correct_words[]" 
                                                       value="<?php echo $word['id']; ?>"
                                                       <?php echo $is_selected ? 'checked' : ''; ?>
                                                       style="display: none;"
                                                       data-category="object"
                                                       data-set="second">
                                                <div class="verbal-arabic"><?php echo htmlspecialchars($word['arabic_word']); ?></div>
                                                <div class="word-tags">
                                                    <span class="word-tag"><?php echo $gender_text; ?></span>
                                                    <span class="word-tag"><?php echo $number_text; ?></span>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <div style="grid-column: 1 / -1; text-align: center; padding: 15px; color: #95a5a6;">
                                                <i class="fas fa-exclamation-circle"></i><br>
                                                لا توجد كلمات في فئة المفعول به
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="save-btn-container">
                            <button type="submit" name="save_answers" class="save-btn" id="save-btn-<?php echo $item['id']; ?>">
                                <i class="fas fa-save"></i> حفظ الإجابة للسؤال #<?php echo $item['id']; ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="selection-summary" id="selection-summary"></div>

    <script>
        function toggleNominalSelection(element, category, itemId) {
            const container = document.getElementById(`${category}-${itemId}`);
            const allOptions = container.querySelectorAll('.word-option');
            const checkbox = element.querySelector('input[type="checkbox"]');
            
            allOptions.forEach(opt => {
                opt.classList.remove('selected');
                opt.querySelector('input[type="checkbox"]').checked = false;
            });
            
            element.classList.add('selected');
            checkbox.checked = true;
            
            updateSaveButtonState(itemId);
            updateSelectionSummary();
        }

        function toggleVerbalSelection(element, category, set, itemId) {
            const form = element.closest('.answer-form');
            const allOptions = form.querySelectorAll('.verbal-word-option');
            
            const categoryOptions = Array.from(allOptions).filter(opt => {
                const optCheckbox = opt.querySelector('input[type="checkbox"]');
                return optCheckbox && optCheckbox.dataset.category === category && optCheckbox.dataset.set === set;
            });
            
            categoryOptions.forEach(opt => {
                opt.classList.remove('selected');
                opt.querySelector('input[type="checkbox"]').checked = false;
            });
            
            element.classList.add('selected');
            element.querySelector('input[type="checkbox"]').checked = true;
            
            updateSaveButtonState(itemId);
            updateSelectionSummary();
        }

        function updateSaveButtonState(itemId) {
            const form = document.querySelector(`[data-item-id="${itemId}"]`);
            const saveBtn = document.getElementById(`save-btn-${itemId}`);
            const isNominal = form.dataset.type === 'nominal';
            
            if (isNominal) {
                const subjectSelected = form.querySelectorAll('input[data-category="subject"]:checked').length;
                const predicateSelected = form.querySelectorAll('input[data-category="predicate"]:checked').length;
                
                if (subjectSelected === 1 && predicateSelected === 1) {
                    saveBtn.disabled = false;
                    saveBtn.style.opacity = '1';
                } else {
                    saveBtn.disabled = true;
                    saveBtn.style.opacity = '0.6';
                }
            } else {
                const firstSet = form.querySelectorAll('input[data-set="first"]:checked');
                const secondSet = form.querySelectorAll('input[data-set="second"]:checked');
                
                const firstSetValid = firstSet.length === 2;
                const secondSetValid = secondSet.length === 3;
                
                if (firstSetValid && secondSetValid) {
                    saveBtn.disabled = false;
                    saveBtn.style.opacity = '1';
                } else {
                    saveBtn.disabled = true;
                    saveBtn.style.opacity = '0.6';
                }
            }
        }

        function updateSelectionSummary() {
            const summary = document.getElementById('selection-summary');
            let totalSelected = 0;
            let completedForms = 0;
            const totalForms = 12;
            
            document.querySelectorAll('.answer-form').forEach(form => {
                const itemId = parseInt(form.dataset.itemId);
                const isNominal = form.dataset.type === 'nominal';
                
                if (isNominal) {
                    const selected = form.querySelectorAll('input[name="correct_words[]"]:checked').length;
                    totalSelected += selected;
                    if (selected === 2) completedForms++;
                } else {
                    const firstSet = form.querySelectorAll('input[name="first_correct_words[]"]:checked').length;
                    const secondSet = form.querySelectorAll('input[name="second_correct_words[]"]:checked').length;
                    totalSelected += (firstSet + secondSet);
                    if (firstSet === 2 && secondSet === 3) completedForms++;
                }
            });
            
            if (totalSelected > 0) {
                summary.innerHTML = `
                    <i class="fas fa-check-circle" style="color: #2ecc71;"></i>
                    <span>تم اختيار <strong>${totalSelected}</strong> كلمة</span>
                    <span style="margin: 0 10px;">•</span>
                    <span>مكتمل: <strong>${completedForms}/${totalForms}</strong></span>
                `;
                summary.classList.add('show');
            } else {
                summary.classList.remove('show');
            }
        }

        document.querySelectorAll('.answer-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const itemId = parseInt(this.dataset.itemId);
                const isNominal = this.dataset.type === 'nominal';
                
                if (isNominal) {
                    const subjectSelected = this.querySelectorAll('input[data-category="subject"]:checked').length;
                    const predicateSelected = this.querySelectorAll('input[data-category="predicate"]:checked').length;
                    
                    if (subjectSelected !== 1 || predicateSelected !== 1) {
                        e.preventDefault();
                        alert(`❌ السؤال #${itemId} (الجملة الاسمية)\n\nيجب اختيار:\n• 1 كلمة من المبتدأ\n• 1 كلمة من الخبر\n\nيرجى التأكد من اختيار كلمة واحدة من كل فئة.`);
                        return false;
                    }
                } else {
                    const firstSet = this.querySelectorAll('input[data-set="first"]:checked');
                    const secondSet = this.querySelectorAll('input[data-set="second"]:checked');
                    
                    let errors = [];
                    
                    if (firstSet.length !== 2) {
                        errors.push("المجموعة الأولى (فعل + فاعل): يجب اختيار فعل واحد وفاعل واحد");
                    }
                    
                    if (secondSet.length !== 3) {
                        errors.push("المجموعة الثانية (فعل + فاعل + مفعول به): يجب اختيار فعل واحد، فاعل واحد، ومفعول به واحد");
                    }
                    
                    if (errors.length > 0) {
                        e.preventDefault();
                        let errorMessage = `❌ السؤال #${itemId} (الجملة الفعلية)\n\n`;
                        errors.forEach((error, index) => {
                            errorMessage += `${index + 1}. ${error}\n`;
                        });
                        alert(errorMessage);
                        return false;
                    }
                }
                
                const saveBtn = document.getElementById(`save-btn-${itemId}`);
                const originalHTML = saveBtn.innerHTML;
                saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...';
                saveBtn.disabled = true;
                
                setTimeout(() => {
                    saveBtn.innerHTML = originalHTML;
                    saveBtn.disabled = false;
                }, 2000);
                
                return true;
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.answer-form').forEach(form => {
                const itemId = parseInt(form.dataset.itemId);
                updateSaveButtonState(itemId);
            });
            updateSelectionSummary();
        });

        const messageBox = document.querySelector('.message-box');
        if (messageBox && messageBox.classList.contains('show')) {
            setTimeout(() => {
                messageBox.style.opacity = '0';
                setTimeout(() => {
                    messageBox.style.display = 'none';
                }, 300);
            }, 5000);
        }

        // Touch improvements for mobile
        document.addEventListener('touchstart', function() {}, {passive: true});
        
        // Prevent zoom on double tap
        let lastTouchEnd = 0;
        document.addEventListener('touchend', function(event) {
            const now = (new Date()).getTime();
            if (now - lastTouchEnd <= 300) {
                event.preventDefault();
            }
            lastTouchEnd = now;
        }, false);
    </script>
</body>
</html>