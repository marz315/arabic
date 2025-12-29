<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <title>منشئ الجمل العربية</title>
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
            --border-radius: 24px;
            --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --gradient-accent: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --gradient-dark: linear-gradient(135deg, #141e30 0%, #243b55 100%);
            --gradient-sunset: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
            --gradient-ocean: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-tap-highlight-color: transparent;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Tajawal', 'Amiri', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: #333;
            margin: 0;
            min-height: 100vh;
            direction: rtl;
            position: relative;
            overflow-x: hidden;
            padding: 10px;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(67, 97, 238, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(247, 37, 133, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(76, 201, 240, 0.1) 0%, transparent 50%);
            z-index: -1;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 15px;
            animation: fadeIn 0.8s ease-out;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(40px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 5px 20px rgba(67, 97, 238, 0.3); }
            50% { transform: scale(1.05); box-shadow: 0 10px 30px rgba(67, 97, 238, 0.5); }
            100% { transform: scale(1); box-shadow: 0 5px 20px rgba(67, 97, 238, 0.3); }
        }

        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Header Styles */
        .header-container {
            position: relative;
            margin-bottom: 30px;
        }

        h1 {
            text-align: center;
            color: white;
            font-size: clamp(2rem, 5vw, 4rem);
            margin-bottom: 30px;
            padding: 30px 20px;
            background: var(--gradient-primary);
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            position: relative;
            overflow: hidden;
            animation: slideIn 0.6s ease-out;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.3);
            letter-spacing: 1px;
            font-weight: 800;
            background-size: 200% 200%;
            animation: slideIn 0.6s ease-out, gradientShift 8s ease infinite;
            word-wrap: break-word;
            line-height: 1.3;
        }

        h1::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 12px;
            height: 100%;
            background: linear-gradient(to bottom, var(--secondary-color), var(--accent-color));
            z-index: 2;
        }

        h1::after {
            content: '✨';
            position: absolute;
            top: 20px;
            left: 30px;
            font-size: clamp(1.5rem, 3vw, 2.5rem);
            animation: float 3s ease-in-out infinite;
            filter: drop-shadow(0 0 8px rgba(255, 255, 255, 0.8));
        }

        .title-decoration {
            position: absolute;
            top: -10px;
            right: -10px;
            width: 50px;
            height: 50px;
            background: var(--gradient-secondary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            animation: bounce 2s ease-in-out infinite;
            z-index: 3;
        }

        h3 {
            color: var(--secondary-color);
            font-size: clamp(1.5rem, 3vw, 2rem);
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 3px solid rgba(67, 97, 238, 0.2);
            position: relative;
            display: inline-block;
            font-weight: 700;
        }

        h3::before {
            content: '';
            position: absolute;
            bottom: -3px;
            right: 0;
            width: 100px;
            height: 4px;
            background: linear-gradient(to left, var(--primary-color), var(--accent-color));
            border-radius: 4px;
        }

        /* Main Menu */
        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 320px), 1fr));
            gap: 25px;
            margin-bottom: 40px;
            animation: fadeIn 0.8s ease-out 0.2s both;
        }

        .menu a {
            text-decoration: none;
            color: white;
            transition: var(--transition);
            position: relative;
            display: block;
        }

        .menu a:hover {
            transform: translateY(-10px) scale(1.03);
        }

        .spin-btn, .sentence-btn {
            padding: 30px 25px;
            border-radius: var(--border-radius);
            text-align: center;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 220px;
            border: 4px solid rgba(255, 255, 255, 0.3);
        }

        .spin-btn {
            background: var(--gradient-primary);
            background-size: 200% 200%;
            animation: gradientShift 6s ease infinite;
        }

        .sentence-btn {
            background: var(--gradient-secondary);
            background-size: 200% 200%;
            animation: gradientShift 6s ease infinite reverse;
        }

        .spin-btn:hover, .sentence-btn:hover {
            box-shadow: var(--hover-shadow);
            animation: pulse 1s, gradientShift 3s ease infinite;
            border-color: rgba(255, 255, 255, 0.6);
        }

        .spin-btn::before, .sentence-btn::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transform: translateX(-100%);
            animation: shimmer 2s infinite;
        }

        .spin-btn i, .sentence-btn i {
            font-size: clamp(3rem, 6vw, 5rem);
            margin-bottom: 20px;
            filter: drop-shadow(3px 3px 6px rgba(0,0,0,0.3));
            position: relative;
            z-index: 2;
        }

        .spin-btn i {
            animation: rotate 8s linear infinite;
        }

        .spin-btn span, .sentence-btn span {
            font-size: clamp(1.5rem, 3vw, 2.2rem);
            font-weight: 800;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.4);
            position: relative;
            z-index: 2;
            letter-spacing: 0.5px;
            word-wrap: break-word;
            text-align: center;
        }

        .btn-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(255, 255, 255, 0.9);
            color: var(--primary-color);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
            z-index: 3;
            animation: bounce 1.5s infinite;
        }

        /* Current Sentence Section */
        .current-sentence {
            background: white;
            padding: 25px;
            border-radius: var(--border-radius);
            margin-bottom: 35px;
            box-shadow: var(--card-shadow);
            animation: fadeIn 0.8s ease-out 0.4s both;
            transition: var(--transition);
            border-right: 8px solid var(--success-color);
            position: relative;
            overflow: hidden;
        }

        .current-sentence:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
            border-right-color: var(--accent-color);
        }

        .current-sentence::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 80px;
            height: 100%;
            background: linear-gradient(to left, rgba(76, 201, 240, 0.1), transparent);
        }

        .sentence-box {
            background: linear-gradient(135deg, #f8f9ff 0%, #eef1ff 100%);
            padding: 25px;
            border-radius: 18px;
            border: 3px dashed var(--primary-color);
            min-height: 140px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        .sentence-box:hover {
            border-color: var(--accent-color);
            background: linear-gradient(135deg, #eef1ff 0%, #dbe4ff 100%);
            transform: scale(1.01);
        }

        .sentence-box::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to bottom right,
                transparent 30%,
                rgba(255, 255, 255, 0.1) 50%,
                transparent 70%
            );
            transform: rotate(30deg);
            animation: shimmer 3s infinite linear;
        }

        .arabic-sentence {
            font-family: 'Amiri', serif;
            font-size: clamp(1.8rem, 4vw, 3.2rem);
            color: var(--secondary-color);
            text-align: center;
            line-height: 1.6;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
            animation: fadeIn 0.8s ease-out;
            padding: 15px;
            position: relative;
            z-index: 2;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .no-sentence {
            font-size: clamp(1.2rem, 2.5vw, 1.6rem);
            color: #95a5a6;
            text-align: center;
            font-style: italic;
            padding: 20px;
            line-height: 1.5;
        }

        .no-sentence i {
            margin-left: 10px;
            color: var(--warning-color);
            font-size: clamp(1.5rem, 3vw, 2rem);
        }

        /* Instructions Section */
        .instructions {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            animation: fadeIn 0.8s ease-out 0.6s both;
            transition: var(--transition);
            border: 3px solid rgba(255,255,255,0.5);
            position: relative;
            overflow: hidden;
            margin-bottom: 35px;
        }

        .instructions:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
            border-color: rgba(255,255,255,0.8);
        }

        .instructions::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, rgba(255,255,255,0.3) 0%, transparent 50%);
            border-radius: 0 0 0 100%;
        }

        .instructions::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 80px;
            height: 80px;
            background: radial-gradient(circle at center, rgba(247, 37, 133, 0.2) 0%, transparent 70%);
        }

        ol {
            padding-right: 30px;
            margin-top: 20px;
            position: relative;
            z-index: 2;
        }

        li {
            font-size: clamp(1rem, 2vw, 1.3rem);
            margin-bottom: 20px;
            padding: 18px;
            background: rgba(255,255,255,0.85);
            border-radius: 15px;
            transition: var(--transition);
            position: relative;
            padding-right: 60px;
            border-right: 4px solid transparent;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            line-height: 1.5;
            word-wrap: break-word;
        }

        li:hover {
            transform: translateX(-10px);
            background: rgba(255,255,255,0.95);
            border-right-color: var(--primary-color);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            padding-right: 70px;
        }

        li::before {
            content: attr(data-number);
            position: absolute;
            right: -30px;
            top: 50%;
            transform: translateY(-50%);
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.1rem;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
            z-index: 2;
        }

        li:nth-child(1)::before { background: linear-gradient(135deg, #4361ee, #3a0ca3); }
        li:nth-child(2)::before { background: linear-gradient(135deg, #3a0ca3, #7209b7); }
        li:nth-child(3)::before { background: linear-gradient(135deg, #7209b7, #f72585); }
        li:nth-child(4)::before { background: linear-gradient(135deg, #f72585, #4cc9f0); }
        li:nth-child(5)::before { background: linear-gradient(135deg, #4cc9f0, #4895ef); }
        li:nth-child(6)::before { background: linear-gradient(135deg, #4895ef, #4361ee); }

        /* Stats Counter */
        .stats {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 15px;
            margin: 30px 0;
            animation: fadeIn 0.8s ease-out 0.8s both;
        }

        .stat-item {
            background: white;
            padding: 20px;
            border-radius: 18px;
            box-shadow: var(--card-shadow);
            text-align: center;
            flex: 1 1 calc(33.333% - 30px);
            min-width: 180px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-item:hover {
            transform: translateY(-8px);
            box-shadow: var(--hover-shadow);
        }

        .stat-item::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(to left, var(--primary-color), var(--accent-color));
        }

        .stat-number {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 8px;
            font-family: 'Tajawal', sans-serif;
        }

        .stat-label {
            font-size: clamp(1rem, 1.8vw, 1.2rem);
            color: #666;
        }

        /* Footer/Decoration */
        .decoration {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            animation: fadeIn 1s ease-out;
            position: relative;
        }

        .decoration::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            height: 2px;
            background: linear-gradient(to right, transparent, var(--primary-color), transparent);
        }

        .decoration i {
            font-size: clamp(1.5rem, 3vw, 2.5rem);
            margin: 0 10px;
            animation: float 3s ease-in-out infinite;
            animation-delay: calc(var(--i) * 0.2s);
            filter: drop-shadow(0 0 5px rgba(0,0,0,0.2));
            position: relative;
        }

        .decoration i:nth-child(1) { color: #ff9a9e; }
        .decoration i:nth-child(2) { color: #fad0c4; }
        .decoration i:nth-child(3) { color: #a1c4fd; }
        .decoration i:nth-child(4) { color: #c2e9fb; }
        .decoration i:nth-child(5) { color: #667eea; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: linear-gradient(to bottom, #f1f1f1, #e0e0e0);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, var(--primary-color), var(--accent-color));
            border-radius: 10px;
            transition: var(--transition);
            border: 2px solid #f1f1f1;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to bottom, var(--accent-color), var(--warning-color));
        }

        /* Selection Color */
        ::selection {
            background: var(--primary-color);
            color: white;
            text-shadow: none;
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            position: relative;
            width: 60px;
            height: 60px;
        }

        .loading div {
            position: absolute;
            border: 3px solid var(--primary-color);
            opacity: 1;
            border-radius: 50%;
            animation: loading 1s cubic-bezier(0, 0.2, 0.8, 1) infinite;
        }

        .loading div:nth-child(2) {
            animation-delay: -0.5s;
        }

        @keyframes loading {
            0% {
                top: 27px;
                left: 27px;
                width: 0;
                height: 0;
                opacity: 1;
            }
            100% {
                top: 0px;
                left: 0px;
                width: 54px;
                height: 54px;
                opacity: 0;
            }
        }

        /* Print Styles */
        @media print {
            .menu a:hover, 
            .current-sentence:hover, 
            .instructions:hover,
            .stat-item:hover {
                transform: none;
                box-shadow: none;
            }
            
            body {
                background: white;
                padding: 0;
            }
            
            .decoration,
            .btn-badge,
            .title-decoration {
                display: none;
            }
            
            .container {
                padding: 10px;
            }
        }

        /* Responsive Design Improvements */
        @media (max-width: 1024px) {
            .container {
                padding: 20px;
            }
            
            .menu {
                gap: 25px;
            }
            
            .spin-btn, .sentence-btn {
                min-height: 200px;
            }
            
            .stat-item {
                flex: 1 1 calc(50% - 20px);
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            h1 {
                padding: 25px 15px;
                margin-bottom: 25px;
            }
            
            .menu {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .spin-btn, .sentence-btn {
                padding: 25px 20px;
                min-height: 180px;
            }
            
            .current-sentence, .instructions {
                padding: 20px;
            }
            
            .sentence-box {
                padding: 20px;
            }
            
            li {
                padding: 15px;
                padding-right: 50px;
                margin-bottom: 15px;
            }
            
            li::before {
                right: -25px;
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }
            
            .stat-item {
                flex: 1 1 100%;
                min-width: 150px;
            }
            
            .decoration i {
                margin: 0 8px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 5px;
            }
            
            .container {
                padding: 10px;
            }
            
            h1 {
                font-size: 1.8rem;
                padding: 20px 15px;
                margin-bottom: 20px;
            }
            
            h1::after {
                top: 15px;
                left: 15px;
                font-size: 1.5rem;
            }
            
            .title-decoration {
                width: 40px;
                height: 40px;
                font-size: 1rem;
                top: -8px;
                right: -8px;
            }
            
            .spin-btn, .sentence-btn {
                padding: 20px 15px;
                min-height: 160px;
            }
            
            .btn-badge {
                top: 10px;
                left: 10px;
                padding: 4px 10px;
                font-size: 0.75rem;
            }
            
            .current-sentence, .instructions {
                padding: 15px;
                margin-bottom: 25px;
            }
            
            .sentence-box {
                padding: 15px;
                min-height: 120px;
            }
            
            .arabic-sentence {
                padding: 10px;
                line-height: 1.4;
            }
            
            ol {
                padding-right: 25px;
            }
            
            li {
                padding: 12px;
                padding-right: 45px;
                margin-bottom: 12px;
                font-size: 0.95rem;
            }
            
            li::before {
                right: -22px;
                width: 35px;
                height: 35px;
                font-size: 0.9rem;
            }
            
            .stats {
                gap: 10px;
                margin: 20px 0;
            }
            
            .stat-item {
                padding: 15px;
                border-radius: 15px;
            }
            
            .stat-number {
                font-size: 1.8rem;
            }
            
            .stat-label {
                font-size: 0.9rem;
            }
            
            .decoration i {
                font-size: 1.5rem;
                margin: 0 5px;
            }
        }

        @media (max-width: 360px) {
            h1 {
                font-size: 1.6rem;
                padding: 15px 10px;
            }
            
            .spin-btn span, .sentence-btn span {
                font-size: 1.3rem;
            }
            
            .arabic-sentence {
                font-size: 1.5rem;
            }
            
            li {
                padding-right: 40px;
            }
            
            li::before {
                right: -20px;
                width: 32px;
                height: 32px;
                font-size: 0.85rem;
            }
        }

        /* Landscape mode for phones */
        @media (max-height: 500px) and (orientation: landscape) {
            body {
                padding: 5px;
            }
            
            h1 {
                font-size: 2rem;
                padding: 15px 20px;
                margin-bottom: 15px;
            }
            
            .menu {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
                margin-bottom: 20px;
            }
            
            .spin-btn, .sentence-btn {
                min-height: 140px;
                padding: 15px;
            }
            
            .current-sentence {
                margin-bottom: 20px;
                padding: 15px;
            }
            
            .instructions {
                padding: 15px;
                margin-bottom: 20px;
            }
        }

        /* Fix untuk iOS Safari */
        @supports (-webkit-touch-callout: none) {
            body {
                min-height: -webkit-fill-available;
            }
        }

        /* Touch-friendly sizes for mobile */
        @media (hover: none) and (pointer: coarse) {
            .menu a:hover {
                transform: none;
            }
            
            .spin-btn, .sentence-btn {
                min-height: 200px;
            }
            
            .btn-badge {
                animation: none;
            }
            
            /* Larger touch targets */
            a, button, .stat-item, li {
                cursor: pointer;
            }
            
            /* Remove hover effects on touch devices */
            .current-sentence:hover,
            .instructions:hover,
            .stat-item:hover,
            li:hover {
                transform: none;
            }
        }

        /* Accessibility improvements */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-container">
            <div class="title-decoration">
                <i class="fas fa-language"></i>
            </div>
            <h1>
                <i class="fas fa-rocket"></i> 
                منشئ الجمل العربية
            </h1>
        </div>
        
        <div class="menu">
            <a href="spin-wheel.php" class="btn spin-btn">
                <div class="btn-badge">جديد!</div>
                <i class="fas fa-sync-alt"></i>
                <span>عجلة الدوران</span>
            </a>
            <a href="make-sentence.php" class="btn sentence-btn">
                <div class="btn-badge">ممتع!</div>
                <i class="fas fa-pen-nib"></i>
                <span>بناء الجملة</span>
            </a>
        </div>
        
        <div class="stats">
            <div class="stat-item">
                <div class="stat-number" id="sentences-count">0</div>
                <div class="stat-label">جمل تم إنشاؤها</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" id="words-count">0</div>
                <div class="stat-label">كلمة متاحة</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" id="users-count">0</div>
                <div class="stat-label">مستخدم نشط</div>
            </div>
        </div>
        
        <div class="current-sentence">
            <h3><i class="fas fa-scroll"></i> الجملة الأخيرة:</h3>
            <div class="sentence-box">
                <?php 
                if (isset($_SESSION['current_arabic_sentence']) && !empty($_SESSION['current_arabic_sentence'])) {
                    echo '<div class="arabic-sentence">' . htmlspecialchars($_SESSION['current_arabic_sentence']) . '</div>';
                } else {
                    echo '<p class="no-sentence"><i class="fas fa-info-circle"></i> لا توجد جملة محفوظة بعد. ابدأ بإنشاء جملتك الأولى!</p>';
                }
                ?>
            </div>
        </div>
        
        <div class="instructions">
            <h3><i class="fas fa-graduation-cap"></i> طريقة الاستخدام:</h3>
            <ol>
                <li data-number="1">اضغط على "عجلة الدوران" لاختيار نوع الجملة</li>
                <li data-number="2">اضغط على زر الإدار لتشغيل العجلة</li>
                <li data-number="3">اختر الكلمات المناسبة من بين جميع الكلمات المعروضة</li>
                <li data-number="4">اسحب الكلمات إلى منطقة بناء الجملة</li>
                <li data-number="5">استخدم زر "تحقق من الجملة" للتأكد من صحتها</li>
                <li data-number="6">احفظ جملتك عندما تنتهي</li>
            </ol>
        </div>
        
        <div class="decoration">
            <i class="fas fa-star" style="--i: 0"></i>
            <i class="fas fa-heart" style="--i: 1"></i>
            <i class="fas fa-circle" style="--i: 2"></i>
            <i class="fas fa-square" style="--i: 3"></i>
            <i class="fas fa-moon" style="--i: 4"></i>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Detect touch device
            const isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0;
            
            if (isTouchDevice) {
                document.body.classList.add('touch-device');
                // Disable some animations on touch devices for better performance
                const animatedElements = document.querySelectorAll('[style*="animation"]');
                animatedElements.forEach(el => {
                    if (el.style.animation.includes('float') || el.style.animation.includes('bounce')) {
                        el.style.animation = 'none';
                    }
                });
            }

            // Animate list items sequentially
            const listItems = document.querySelectorAll('li');
            listItems.forEach((item, index) => {
                item.style.animation = `fadeIn 0.6s ease-out ${0.7 + (index * 0.1)}s both`;
            });

            // Add touch feedback for menu items
            const menuItems = document.querySelectorAll('.menu a');
            menuItems.forEach(item => {
                item.addEventListener('touchstart', function() {
                    this.style.transform = 'scale(0.95)';
                }, { passive: true });
                
                item.addEventListener('touchend', function() {
                    this.style.transform = '';
                }, { passive: true });
                
                if (!isTouchDevice) {
                    item.addEventListener('mouseenter', function() {
                        const icon = this.querySelector('i');
                        if (icon.classList.contains('fa-sync-alt')) {
                            icon.style.animation = 'rotate 1s linear infinite, float 3s ease-in-out infinite';
                        }
                    });
                    
                    item.addEventListener('mouseleave', function() {
                        const icon = this.querySelector('i');
                        if (icon.classList.contains('fa-sync-alt')) {
                            icon.style.animation = 'rotate 8s linear infinite';
                        }
                    });
                }
            });

            // Prevent zoom on double tap for mobile
            let lastTouchEnd = 0;
            document.addEventListener('touchend', function(event) {
                const now = Date.now();
                if (now - lastTouchEnd <= 300) {
                    event.preventDefault();
                }
                lastTouchEnd = now;
            }, false);

            // Add smooth scroll behavior
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Animate statistics counters
            function animateCounter(element, target, duration = 2000) {
                const start = 0;
                const increment = target / (duration / 16);
                let current = start;
                
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        element.textContent = target;
                        clearInterval(timer);
                    } else {
                        element.textContent = Math.floor(current);
                    }
                }, 16);
            }

            // Initialize counters with random values for demo
            setTimeout(() => {
                animateCounter(document.getElementById('sentences-count'), 157);
                animateCounter(document.getElementById('words-count'), 842);
                animateCounter(document.getElementById('users-count'), 1);
            }, 1000);

            // Secret combination: Ctrl+Shift+A for admin access
            let keysPressed = {};
            
            document.addEventListener('keydown', function(event) {
                keysPressed[event.key] = true;
                
                // Check for Ctrl+Shift+A
                if ((keysPressed['Control'] || keysPressed['Meta']) && keysPressed['Shift'] && keysPressed['a']) {
                    // Show notification
                    showNotification('تم فتح لوحة الإدارة', 'success');
                    
                    // Redirect to admin login after delay
                    setTimeout(() => {
                        window.location.href = 'admin-login.php?secret=true';
                    }, 1000);
                    
                    // Prevent default behavior
                    event.preventDefault();
                }
            });
            
            document.addEventListener('keyup', function(event) {
                delete keysPressed[event.key];
            });

            // Add notification system
            function showNotification(message, type = 'info') {
                const notification = document.createElement('div');
                notification.className = `notification notification-${type}`;
                notification.innerHTML = `
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
                    ${message}
                `;
                
                notification.style.cssText = `
                    position: fixed;
                    top: 30px;
                    left: 50%;
                    transform: translateX(-50%) translateY(-100px);
                    background: ${type === 'success' ? 'linear-gradient(135deg, #4CAF50, #2E7D32)' : 'linear-gradient(135deg, var(--primary-color), var(--secondary-color))'};
                    color: white;
                    padding: 15px 25px;
                    border-radius: 12px;
                    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
                    z-index: 10000;
                    font-size: 1rem;
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    opacity: 0;
                    transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
                    max-width: 90%;
                    text-align: center;
                `;
                
                document.body.appendChild(notification);
                
                // Animate in
                setTimeout(() => {
                    notification.style.transform = 'translateX(-50%) translateY(0)';
                    notification.style.opacity = '1';
                }, 10);
                
                // Animate out after 3 seconds
                setTimeout(() => {
                    notification.style.transform = 'translateX(-50%) translateY(-100px)';
                    notification.style.opacity = '0';
                    
                    // Remove from DOM after animation
                    setTimeout(() => {
                        notification.remove();
                    }, 500);
                }, 3000);
            }

            // Add page load animation
            const container = document.querySelector('.container');
            container.style.opacity = '0';
            container.style.transform = 'translateY(30px)';
            
            setTimeout(() => {
                container.style.transition = 'all 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            }, 100);

            // Add ripple effect to buttons
            const buttons = document.querySelectorAll('.menu a, .stat-item');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (isTouchDevice) return; // Skip ripple on touch devices
                    
                    const rect = this.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    const ripple = document.createElement('span');
                    ripple.style.cssText = `
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.7);
                        transform: scale(0);
                        animation: ripple 0.6s linear;
                        pointer-events: none;
                    `;
                    
                    const size = Math.max(rect.width, rect.height);
                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = x - size / 2 + 'px';
                    ripple.style.top = y - size / 2 + 'px';
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => ripple.remove(), 600);
                });
            });

            // Add CSS for ripple animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);

            // Add typing effect for empty sentence
            const noSentence = document.querySelector('.no-sentence');
            if (noSentence) {
                const text = noSentence.textContent;
                noSentence.textContent = '';
                
                let i = 0;
                function typeWriter() {
                    if (i < text.length) {
                        noSentence.textContent += text.charAt(i);
                        i++;
                        setTimeout(typeWriter, 50);
                    }
                }
                
                setTimeout(typeWriter, 500);
            }

            // Handle orientation change
            window.addEventListener('orientationchange', function() {
                // Add a delay to allow orientation to complete
                setTimeout(function() {
                    window.scrollTo(0, 0);
                }, 300);
            });

            // Prevent pull-to-refresh on mobile
            let touchStartY = 0;
            document.addEventListener('touchstart', function(e) {
                touchStartY = e.touches[0].clientY;
            }, { passive: true });

            document.addEventListener('touchmove', function(e) {
                const touchY = e.touches[0].clientY;
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                
                // If at the top and pulling down, prevent default
                if (scrollTop === 0 && touchY > touchStartY) {
                    e.preventDefault();
                }
            }, { passive: false });
        });

        // Handle resize for better mobile experience
        window.addEventListener('resize', function() {
            // Force reflow for some elements on resize
            document.querySelectorAll('.arabic-sentence').forEach(el => {
                el.style.display = 'none';
                setTimeout(() => {
                    el.style.display = '';
                }, 10);
            });
        });
    </script>
</body>
</html>