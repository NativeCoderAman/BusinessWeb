<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Navbar</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            padding-top: 80px;
        }

        .header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.95);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            flex-shrink: 0;
        }

        .logo img {
            height: 50px;
            width: auto;
            border-radius: 8px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .logo img:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .navbar ul {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
        }

        .navbar li {
            position: relative;
        }

        .navbar a {
            text-decoration: none;
            color: #333;
            font-weight: 600;
            font-size: 1rem;
            padding: 0.8rem 1.5rem;
            border-radius: 50px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .menu-toggle {
            display: none;
            flex-direction: column;
            cursor: pointer;
            padding: 0.5rem;
        }

        .menu-toggle span {
            width: 25px;
            height: 3px;
            background: #333;
            margin: 3px 0;
            transition: 0.3s;
            border-radius: 2px;
        }

        .herosection {
            height: 100vh;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #fff;
            padding: 2rem;
            position: relative;
        }

        .heroheader {
            max-width: 800px;
            animation: fadeInUp 1s ease-out;
        }

        .heroheader h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.2;
            color: black;
            font-weight: 600;
        }

        .heroheader p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            color: #666;
        }

        .button a {
            display: inline-block;
            padding: 0.9rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            color: #fff;
            background-color: #141e47ff;
            border-radius: 20px;
            text-decoration: none;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .button a:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
        }

        /* Edit Buttons - Initially Hidden */
        .edit-hero-btn,
        .edit-room-btn,
        .edit-food-btn,
        .edit-testimonial-btn,
        .add-food-btn {
            position: absolute;
            background: rgba(20, 30, 71, 0.9);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: none;
            align-items: center;
            gap: 5px;
            z-index: 10;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        /* Show edit buttons when customize mode is active */
        body.customize-mode .edit-hero-btn,
        body.customize-mode .edit-room-btn,
        body.customize-mode .edit-food-btn,
        body.customize-mode .edit-testimonial-btn,
        body.customize-mode .add-food-btn {
            display: flex;
        }

        .edit-hero-btn {
            top: 347px;
            right: 414px;
        }

        .edit-room-btn {
            top: 15px;
            right: 15px;
        }

        .edit-food-btn {
            top: 10px;
            right: 10px;
            font-size: 0.75rem;
            padding: 6px 12px;
            border-radius: 15px;
            z-index: 5;
        }

        .add-food-btn {
            top: 10px;
            right: 80px;
            font-size: 0.75rem;
            padding: 6px 12px;
            border-radius: 15px;
            z-index: 5;
            background: rgba(40, 167, 69, 0.9);
        }

        .add-food-btn:hover {
            background: rgba(40, 167, 69, 1);
        }

        .edit-testimonial-btn {
            top: 15px;
            right: 15px;
            font-size: 0.85rem;
        }

        .edit-hero-btn:hover,
        .edit-room-btn:hover,
        .edit-food-btn:hover,
        .edit-testimonial-btn:hover {
            background: rgba(20, 30, 71, 1);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            backdrop-filter: blur(5px);
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
        }

        .modal-header h3 {
            margin: 0;
            color: #333;
            font-size: 1.5rem;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #666;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .close-modal:hover {
            background: #f0f0f0;
            color: #333;
        }

        .modal-body {
            padding: 25px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .input-group input,
        .input-group textarea,
        .input-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
            font-family: inherit;
            resize: vertical;
        }

        .input-group input:focus,
        .input-group textarea:focus,
        .input-group select:focus {
            outline: none;
            border-color: #141e47ff;
            box-shadow: 0 0 0 3px rgba(20, 30, 71, 0.1);
        }

        /* Image Picker Styles */
        .image-picker {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 10px 0;
            margin-top: 10px;
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 15px;
            min-height: 120px;
        }

        .image-picker img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .image-picker img:hover {
            transform: scale(1.05);
        }

        .image-picker img.selected {
            border-color: #141e47ff;
            transform: scale(1.1);
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            padding: 20px 25px;
            border-top: 1px solid #eee;
            background: #f8f9fa;
            border-radius: 0 0 15px 15px;
        }

        .btn-cancel,
        .btn-save {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-cancel {
            background: #6c757d;
            color: white;
        }

        .btn-cancel:hover {
            background: #5a6268;
        }

        .btn-save {
            background: #141e47ff;
            color: white;
        }

        .btn-save:hover {
            background: #1a2654;
            transform: translateY(-1px);
        }

        /* Rooms Section with Swiper */
        .rooms-section {
            padding: 80px 5%;
            max-width: 1400px;
            margin: 0 auto;
            background-color: #f8f9fa;
        }

        .rooms-section h2 {
            text-align: center;
            font-size: 3rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 60px;
        }

        /* Swiper Styles */
        .swiper {
            width: 100%;
            height: 400px;
            padding-bottom: 50px;
        }

        .swiper-slide {
            width: 320px !important;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .swiper-slide:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .room-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .room-card:hover img {
            transform: scale(1.05);
        }

        .room-content {
            padding: 25px;
            text-align: center;
        }

        .room-content h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }

        .room-content p {
            color: #666;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        /* Food Menu Styles */
        .foodmenu {
            padding: 80px 5%;
            background-color: #ffffff;
            text-align: center;
            position: relative;
        }

        .foodmenu h1 {
            font-size: 3rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 40px;
        }

        .week-selector {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            gap: 10px;
            align-items: center;
        }

        .week-selector label {
            font-weight: 600;
            color: #333;
        }

        .week-selector select {
            padding: 8px 15px;
            border: 2px solid #141e47ff;
            border-radius: 8px;
            background: white;
            color: #333;
            font-weight: 600;
            cursor: pointer;
        }

        /* Day selector buttons */
        .day-selector {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 50px;
            position: relative;
        }

        .day-btn {
            padding: 12px 25px;
            border: none;
            border-radius: 30px;
            background: #141e47ff;
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .day-btn:hover,
        .day-btn.active {
            background: #1a2654;
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 8px 25px rgba(20, 30, 71, 0.25);
        }

        /* Food Cards Container */
        .food-cards-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 40px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            justify-items: center;
            position: relative;
        }

        .food-card {
            width: 100%;
            max-width: 260px;
            background: linear-gradient(135deg, #2E86C1 0%, #5DADE2 100%);
            border-radius: 15px;
            padding: 0;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
            position: relative;
            overflow: visible;
            margin-top: 60px;
        }

        .food-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .food-image-container {
            width: 100px;
            height: 100px;
            margin: -50px auto 0;
            border-radius: 50%;
            overflow: hidden;
            border: 6px solid #2C3E50;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 2;
            background: #fff;
        }

        .food-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .food-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .food-card:hover img {
            transform: scale(1.1);
        }

        .food-card-content {
            padding: 60px 20px 25px;
            color: white;
            background: linear-gradient(135deg, #2E86C1 0%, #5DADE2 100%);
            border-radius: 0 0 15px 15px;
        }

        .food-card h3 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: #2C3E50;
        }

        .food-card p {
            font-size: 0.8rem;
            color: #2C3E50;
            line-height: 1.4;
            margin-bottom: 0;
            opacity: 0.8;
        }

        .food-type {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(44, 62, 80, 0.9);
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Add Food Card Styles */
        .add-food-card {
            width: 100%;
            max-width: 260px;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border-radius: 15px;
            padding: 0;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
            position: relative;
            overflow: visible;
            margin-top: 60px;
            cursor: pointer;
            border: 2px dashed rgba(255, 255, 255, 0.5);
        }

        .add-food-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            border-color: rgba(255, 255, 255, 0.8);
        }

        .add-food-content {
            padding: 80px 20px;
            color: white;
        }

        .add-food-content .add-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            display: block;
        }

        .add-food-content h3 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: white;
        }

        .add-food-content p {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.4;
        }

        /* Testimonial Section */
        .testimonial-section {
            padding: 80px 5%;
            background-color: #f8f9fa;
            text-align: center;
            position: relative;
        }

        .testimonial-section h2 {
            font-size: 3rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 60px;
        }

        .testimonial-container {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        .testimonial-text {
            font-size: 1.3rem;
            color: #555;
            line-height: 1.7;
            margin-bottom: 40px;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .author-image {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #141e47ff;
            margin-bottom: 20px;
        }

        .author-name {
            font-size: 1.4rem;
            font-weight: 600;
            color: #333;
        }

        /* Footer */
        .footer {
            background-color: #141e47ff;
            color: white;
            padding: 60px 5% 30px;
        }

        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }

        .footer-section h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: #fff;
        }

        .footer-section p,
        .footer-section a {
            color: #ccc;
            line-height: 1.8;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
        }

        .footer-section a:hover {
            color: #fff;
            padding-left: 5px;
            transition: all 0.3s ease;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #333;
            color: #999;
        }

        /* Website Builder Buttons */
        .website-builder-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-publish,
        .btn-customize {
            padding: 8px 16px;
            border: none;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            color: white;
        }

        .btn-publish {
            background: #28a745;
        }

        .btn-customize {
            background: #141e47ff;
        }

        .btn-customize.active {
            background: #dc3545;
        }

        .btn-publish:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-customize:hover {
            background: #1a2654;
            transform: translateY(-2px);
        }

        .btn-customize.active:hover {
            background: #c82333;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .food-cards-container {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 900px) {
            .food-cards-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 1rem 3%;
            }

            .menu-toggle {
                display: flex;
            }

            .navbar ul {
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(20px);
                flex-direction: column;
                gap: 0;
                transform: translateY(-100%);
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
                border-radius: 0 0 20px 20px;
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            }

            .navbar ul.active {
                transform: translateY(0);
                opacity: 1;
                visibility: visible;
            }

            .navbar li {
                width: 100%;
                text-align: center;
                border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            }

            .navbar li:last-child {
                border-bottom: none;
            }

            .navbar a {
                width: 100%;
                padding: 1.2rem;
                border-radius: 0;
                display: block;
            }

            .menu-toggle.active span:nth-child(1) {
                transform: rotate(-45deg) translate(-5px, 6px);
            }

            .menu-toggle.active span:nth-child(2) {
                opacity: 0;
            }

            .menu-toggle.active span:nth-child(3) {
                transform: rotate(45deg) translate(-5px, -6px);
            }

            .heroheader h1 {
                font-size: 2.5rem;
            }

            .rooms-section h2,
            .testimonial-section h2,
            .foodmenu h1 {
                font-size: 2.5rem;
            }

            .food-cards-container {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .testimonial-container {
                padding: 30px;
            }

            .footer-container {
                grid-template-columns: 1fr;
                gap: 30px;
                text-align: center;
            }

            .website-builder-buttons {
                order: 3;
                width: 100%;
                justify-content: center;
                margin-top: 10px;
            }

            .btn-publish,
            .btn-customize {
                flex: 1;
                max-width: 120px;
            }

            .edit-hero-btn {
                top: 10px;
                right: 10px;
                padding: 6px 12px;
                font-size: 0.8rem;
            }

            .modal-content {
                width: 95%;
                margin: 10px;
            }

            .modal-header,
            .modal-body,
            .modal-footer {
                padding: 15px 20px;
            }

            .modal-footer {
                flex-direction: column;
            }

            .btn-cancel,
            .btn-save {
                width: 100%;
            }
        }

        @media (max-width: 600px) {
            .food-cards-container {
                grid-template-columns: 1fr;
                gap: 40px;
                padding: 0 10px 40px;
            }

            .food-card {
                max-width: 280px;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .navbar {
            animation: fadeInUp 0.8s ease-out;
        }

        .navbar li:hover {
            transform: scale(1.02);
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
            pointer-events: none;
        }

        /* Success Message Animation */
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
</head>

<body>
    <section class="header">
        <div class="navbar">
            <div class="logo">
                <img src="https://img.freepik.com/free-vector/colorful-letter-gradient-logo-design_474888-2309.jpg" alt="Logo">
            </div>
            <div class="menu-toggle" onclick="toggleMenu()">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <ul id="navMenu">
                <li><a href="{{ route('add.data') }}">Room</a></li>
                <li><a href="{{ route('add.update') }}">Food</a></li>
                <li><a href="{{ route('edit.data') }}">Review</a></li>
            </ul>

            <div class="website-builder-buttons">
                <button class="btn-publish" onclick="publishWebsite()">
                    Publish
                </button>
                <button class="btn-customize" id="customizeBtn" onclick="toggleCustomizeMode()">
                    Customize
                </button>
            </div>
        </div>
    </section>

    <section class="herosection" id="home">
        <div class="heroheader">
            <h1 id="hero-heading">Welcome To Our <br> Hostel</h1>
            <p id="hero-description">Most Popular Hostel And Good area</p>
            <div class="button">
                <a href="#rooms" id="hero-button">Book Now</a>
            </div>
        </div>
        <!-- Edit Button -->
        <div class="edit-hero-btn" onclick="openHeroEditor()">
            <span>✏️</span>
            Edit
        </div>
    </section>

    <!-- Hero Editor Modal -->
    <div id="hero-editor-modal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Hero Section</h3>
                <button class="close-modal" onclick="closeHeroEditor()">×</button>
            </div>
            <div class="modal-body">
                <div class="input-group">
                    <label for="edit-heading">Heading:</label>
                    <textarea id="edit-heading" rows="2" placeholder="Enter heading"></textarea>
                </div>
                <div class="input-group">
                    <label for="edit-description">Description:</label>
                    <textarea id="edit-description" rows="3" placeholder="Enter description"></textarea>
                </div>
                <div class="input-group">
                    <label for="edit-button-text">Button Text:</label>
                    <input type="text" id="edit-button-text" placeholder="Enter button text">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" onclick="closeHeroEditor()">Cancel</button>
                <button class="btn-save" onclick="saveHeroChanges()">Save Changes</button>
            </div>
        </div>
    </div>

    <!-- Room Edit Modal -->
    <div id="room-editor-modal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Room</h3>
                <button class="close-modal" onclick="closeRoomEditor()">×</button>
            </div>
            <div class="modal-body">
                <div class="input-group">
                    <label for="edit-room-type">Room Type:</label>
                    <select id="edit-room-type">
                        <option value="single">Single</option>
                        <option value="double">Double</option>
                        <option value="attached">Attached</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="edit-room-description">Description:</label>
                    <textarea id="edit-room-description" rows="4" placeholder="Enter room description"></textarea>
                </div>
                <div class="input-group">
                    <label for="room-image-upload">Upload Images:</label>
                    <input type="file" id="room-image-upload" multiple accept="image/*">
                </div>
                <div class="input-group">
                    <label>Select Image:</label>
                    <div class="image-picker" id="room-image-picker">
                        <!-- Images will be displayed here -->
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" onclick="closeRoomEditor()">Cancel</button>
                <button class="btn-save" onclick="saveRoomChanges()">Save Changes</button>
            </div>
        </div>
    </div>

    <!-- Food Edit Modal -->
    <div id="food-editor-modal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="food-modal-title">Edit Food Menu</h3>
                <button class="close-modal" onclick="closeFoodEditor()">×</button>
            </div>
            <div class="modal-body">
                <div class="input-group">
                    <label for="edit-food-week">Week:</label>
                    <select id="edit-food-week">
                        <option value="1">Week 1</option>
                        <option value="2">Week 2</option>
                        <option value="3">Week 3</option>
                        <option value="4">Week 4</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="edit-food-day">Day:</label>
                    <select id="edit-food-day">
                        <option value="sunday">Sunday</option>
                        <option value="monday">Monday</option>
                        <option value="tuesday">Tuesday</option>
                        <option value="wednesday">Wednesday</option>
                        <option value="thursday">Thursday</option>
                        <option value="friday">Friday</option>
                        <option value="saturday">Saturday</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="edit-food-meal-type">Meal Type:</label>
                    <select id="edit-food-meal-type">
                        <option value="">Select Meal Type</option>
                        <option value="Breakfast">Breakfast</option>
                        <option value="Lunch">Lunch</option>
                        <option value="Brunch">Brunch</option>
                        <option value="Dinner">Dinner</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="edit-food-items">Menu Items (comma separated):</label>
                    <textarea id="edit-food-items" rows="3" placeholder="Enter menu items separated by commas"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" onclick="closeFoodEditor()">Cancel</button>
                <button class="btn-save" onclick="saveFoodChanges()">Save Changes</button>
            </div>
        </div>
    </div>

    <!-- Testimonial Edit Modal -->
    <div id="testimonial-editor-modal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Testimonial</h3>
                <button class="close-modal" onclick="closeTestimonialEditor()">×</button>
            </div>
            <div class="modal-body">
                <div class="input-group">
                    <label for="edit-testimonial-text">Testimonial Text:</label>
                    <textarea id="edit-testimonial-text" rows="4" placeholder="Enter testimonial text"></textarea>
                </div>
                <div class="input-group">
                    <label for="edit-author-name">Author Name:</label>
                    <input type="text" id="edit-author-name" placeholder="Enter author name">
                </div>
                <div class="input-group">
                    <label for="edit-author-image">Author Image URL:</label>
                    <input type="url" id="edit-author-image" placeholder="Enter image URL">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" onclick="closeTestimonialEditor()">Cancel</button>
                <button class="btn-save" onclick="saveTestimonialChanges()">Save Changes</button>
            </div>
        </div>
    </div>

    <section class="rooms-section" id="rooms">
        <a href="{{ route('add.data') }}">Add</a>
        <h2>Rooms</h2>

        <!-- Swiper -->
        <div class="swiper mySwiper">
            <div class="swiper-wrapper" id="roomsContainer">
                <!-- Rooms will be loaded here dynamically -->
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>
    </section>

    <section class="foodmenu">
        <h1>Food Menu</h1>

        <!-- Week Selector -->
        <div class="week-selector">
            <label for="weekSelect">Select Week:</label>
            <select id="weekSelect">
                <option value="1">Week 1</option>
                <option value="2">Week 2</option>
                <option value="3">Week 3</option>
                <option value="4">Week 4</option>
            </select>
        </div>

        <!-- Day Selector -->
        <div class="day-selector" id="daySelector">
            <button class="day-btn active" data-day="monday">Monday</button>
            <button class="day-btn" data-day="tuesday">Tuesday</button>
            <button class="day-btn" data-day="wednesday">Wednesday</button>
            <button class="day-btn" data-day="thursday">Thursday</button>
            <button class="day-btn" data-day="friday">Friday</button>
            <button class="day-btn" data-day="saturday">Saturday</button>
            <button class="day-btn" data-day="sunday">Sunday</button>
            <!-- Add Food Button -->
            <div class="add-food-btn" onclick="openAddFoodEditor()">
                <span>➕</span>
                Add Menu
            </div>
        </div>

        <!-- Food Cards Container -->
        <div class="food-cards-container" id="foodCardsContainer">
            <!-- Dynamic food cards will be loaded here -->
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="testimonial-section" id="testimonial">
        <h2>Testimonial</h2>
        <div class="testimonial-container">
            <!-- Edit Button -->
            <div class="edit-testimonial-btn" onclick="openTestimonialEditor()">
                <span>✏️</span>
                Edit
            </div>
            <p class="testimonial-text" id="testimonial-text">
                "Lorem ipsum dolor sit amet, consectetur, adipiscing elit, sed do eiusmod. Ut prouls aduntum consequat est norgoit."
            </p>
            <div class="testimonial-author">
                <img src="https://images.unsplash.com/photo-1494790108755-2616b612b47c?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Jane Doe" class="author-image" id="author-image">
                <div class="author-name" id="author-name">Jane Doe</div>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="footer" id="contact">
        <div class="footer-container">
            <div class="footer-section">
                <h3>Our Hostel</h3>
                <p>Experience comfort and convenience at our modern hostel. We provide quality accommodation in a prime location.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="#home">Food Menu</a>
                <a href="#rooms">Rooms</a>
                <a href="#testimonial">Testimonials</a>
                <a href="#contact">Contact</a>
            </div>
            <div class="footer-section">
                <h3>Contact Info</h3>
                <p>📍 123 Hostel Street, City, State 12345</p>
                <p>📞 +1 (555) 123-4567</p>
                <p>✉️ info@ourhostel.com</p>
            </div>
            <div class="footer-section">
                <h3>Follow Us</h3>
                <a href="#">Facebook</a>
                <a href="#">Instagram</a>
                <a href="#">Twitter</a>
                <a href="#">LinkedIn</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Our Hostel. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // Global Variables
        let rooms = [];
        let roomsCache = new Map(); // Use Map for better performance
        let currentEditingRoom = null;
        let selectedImages = [];
        let selectedImageIndex = -1;
        let swiper = null;
        let allMenuData = [];
        let menuCache = new Map(); // Cache for menu items
        let currentWeek = 1;
        let currentDay = 'Monday';
        let currentEditingFood = null;
        let isCustomizeMode = false;
        let isAddingNewFood = false;

        // Initialize Swiper
        function initSwiper() {
            swiper = new Swiper('.mySwiper', {
                slidesPerView: 'auto',
                spaceBetween: 20,
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                grabCursor: true,
            });
        }

        // Customize Mode Functions
        function toggleCustomizeMode() {
            isCustomizeMode = !isCustomizeMode;
            const body = document.body;
            const customizeBtn = document.getElementById('customizeBtn');
            
            if (isCustomizeMode) {
                body.classList.add('customize-mode');
                customizeBtn.classList.add('active');
                customizeBtn.textContent = 'Exit Customize';
                showSuccessMessage('Customize mode enabled!', 'success');
            } else {
                body.classList.remove('customize-mode');
                customizeBtn.classList.remove('active');
                customizeBtn.textContent = 'Customize';
                showSuccessMessage('Customize mode disabled.', 'success');
            }
        }

        // Common Functions
        function toggleMenu() {
            const navMenu = document.getElementById('navMenu');
            const menuToggle = document.querySelector('.menu-toggle');
            navMenu.classList.toggle('active');
            menuToggle.classList.toggle('active');
        }

        window.addEventListener('scroll', () => {
            const header = document.querySelector('.header');
            if (window.scrollY > 50) {
                header.style.background = 'rgba(255, 255, 255, 0.98)';
                header.style.boxShadow = '0 8px 32px rgba(0, 0, 0, 0.15)';
            } else {
                header.style.background = 'rgba(255, 255, 255, 0.95)';
                header.style.boxShadow = '0 8px 32px rgba(0, 0, 0, 0.1)';
            }
        });

        function showSuccessMessage(message, type = 'success') {
            const successDiv = document.createElement('div');
            successDiv.innerHTML = message;
            successDiv.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'error' ? '#dc3545' : '#28a745'};
                color: white;
                padding: 15px 20px;
                border-radius: 8px;
                z-index: 10001;
                animation: slideInRight 0.3s ease;
                max-width: 300px;
            `;

            document.body.appendChild(successDiv);

            setTimeout(() => {
                successDiv.remove();
            }, 3000);
        }

        // Hero Editor Functions
        function openHeroEditor() {
            if (!isCustomizeMode) {
                showSuccessMessage('Please enable customize mode first!', 'error');
                return;
            }
            
            const modal = document.getElementById('hero-editor-modal');
            const heading = document.getElementById('hero-heading').innerHTML;
            const description = document.getElementById('hero-description').textContent;
            const buttonText = document.getElementById('hero-button').textContent;

            document.getElementById('edit-heading').value = heading.replace('<br>', '\n');
            document.getElementById('edit-description').value = description;
            document.getElementById('edit-button-text').value = buttonText;

            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeHeroEditor() {
            const modal = document.getElementById('hero-editor-modal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        function saveHeroChanges() {
            const heading = document.getElementById('edit-heading').value;
            const description = document.getElementById('edit-description').value;
            const buttonText = document.getElementById('edit-button-text').value;

            document.getElementById('hero-heading').innerHTML = heading.replace(/\n/g, '<br>');
            document.getElementById('hero-description').textContent = description;
            document.getElementById('hero-button').textContent = buttonText;

            closeHeroEditor();
            showSuccessMessage('Hero section updated successfully!');
        }

        // Testimonial Editor Functions
        function openTestimonialEditor() {
            if (!isCustomizeMode) {
                showSuccessMessage('Please enable customize mode first!', 'error');
                return;
            }
            
            const modal = document.getElementById('testimonial-editor-modal');
            const testimonialText = document.getElementById('testimonial-text').textContent;
            const authorName = document.getElementById('author-name').textContent;
            const authorImage = document.getElementById('author-image').src;

            document.getElementById('edit-testimonial-text').value = testimonialText.replace(/"/g, '');
            document.getElementById('edit-author-name').value = authorName;
            document.getElementById('edit-author-image').value = authorImage;

            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeTestimonialEditor() {
            const modal = document.getElementById('testimonial-editor-modal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        function saveTestimonialChanges() {
            const testimonialText = document.getElementById('edit-testimonial-text').value;
            const authorName = document.getElementById('edit-author-name').value;
            const authorImage = document.getElementById('edit-author-image').value;

            document.getElementById('testimonial-text').textContent = `"${testimonialText}"`;
            document.getElementById('author-name').textContent = authorName;
            document.getElementById('author-image').src = authorImage;
            document.getElementById('author-image').alt = authorName;

            closeTestimonialEditor();
            showSuccessMessage('Testimonial updated successfully!');
        }

        // Room Editor Functions
        function editRoom(roomId, roomType, description, images) {
            if (!isCustomizeMode) {
                showSuccessMessage('Please enable customize mode first!', 'error');
                return;
            }
            
            console.log('=== EDIT ROOM CLICKED ===');
            console.log('Room ID:', roomId);

            currentEditingRoom = rooms.find(r => r.id == roomId);
            if (!currentEditingRoom) {
                console.error('Room not found with ID:', roomId);
                showSuccessMessage('Room not found!', 'error');
                return;
            }

            // Use cached data if available, otherwise use current data
            const roomData = roomsCache.get(roomId) || currentEditingRoom;

            document.getElementById('edit-room-type').value = roomData.room_type || 'single';
            document.getElementById('edit-room-description').value = roomData.description || '';

            selectedImages = [...(roomData.images || [])];
            selectedImageIndex = selectedImages.length > 0 ? 0 : -1;

            displayImages(selectedImages);

            document.getElementById('room-editor-modal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeRoomEditor() {
            const modal = document.getElementById('room-editor-modal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';

            currentEditingRoom = null;
            selectedImages = [];
            selectedImageIndex = -1;
            document.getElementById('room-image-upload').value = '';
        }

        function displayImages(images) {
            const picker = document.getElementById('room-image-picker');
            picker.innerHTML = '';

            if (!images || images.length === 0) {
                picker.innerHTML = '<p style="color: #999;">No images available. Please upload images.</p>';
                return;
            }

            images.forEach((imageUrl, index) => {
                const img = document.createElement('img');
                img.src = imageUrl;
                img.onclick = () => selectImage(index);
                if (index === 0) {
                    img.classList.add('selected');
                    selectedImageIndex = 0;
                }
                picker.appendChild(img);
            });
        }

        function selectImage(index) {
            document.querySelectorAll('#room-image-picker img').forEach(img => {
                img.classList.remove('selected');
            });

            const images = document.querySelectorAll('#room-image-picker img');
            if (images[index]) {
                images[index].classList.add('selected');
                selectedImageIndex = index;
            }
        }

        async function saveRoomChanges() {
            if (!currentEditingRoom) {
                showSuccessMessage('No room selected for editing!', 'error');
                return;
            }

            const roomType = document.getElementById('edit-room-type').value;
            const description = document.getElementById('edit-room-description').value;

            // Update cache immediately for instant UI feedback
            const updatedRoomData = {
                ...currentEditingRoom,
                room_type: roomType,
                description: description,
                images: selectedImages
            };
            
            roomsCache.set(currentEditingRoom.id, updatedRoomData);

            // Update the rooms array
            const roomIndex = rooms.findIndex(r => r.id == currentEditingRoom.id);
            if (roomIndex !== -1) {
                rooms[roomIndex] = { ...updatedRoomData };
            }

            // Update display immediately
            refreshRoomsDisplay();

            // Prepare API call
            const formData = new FormData();
            formData.append('roomId', currentEditingRoom.id);
            formData.append('room_type', roomType);
            formData.append('description', description);

            // Handle file uploads
            const fileInput = document.getElementById('room-image-upload');
            if (fileInput.files.length > 0) {
                Array.from(fileInput.files).forEach((file, index) => {
                    formData.append(`images[${index}]`, file);
                });
            }

            try {
                const response = await fetch(`https://cdevops.mysmartpg.com/api/propert/room/update/1`, {
                    method: 'POST',
                    headers: {
                        'X-AUTH-TOKEN': '$2y$10$hRl6DkaAco.SILPrgFwhfehkNXNT4PlHVC6YGE8kk73fDalFEVPhi'
                    },
                    body: formData
                });

                const result = await response.json();

                if (result.status || response.ok) {
                    // Update cache with server response if available
                    if (result.data?.images) {
                        const updatedRoom = { ...updatedRoomData, images: result.data.images };
                        roomsCache.set(currentEditingRoom.id, updatedRoom);
                        rooms[roomIndex] = updatedRoom;
                        refreshRoomsDisplay();
                    }
                    
                    showSuccessMessage('Room updated successfully!');
                    closeRoomEditor();
                } else {
                    throw new Error(result.message || 'Update failed');
                }
            } catch (error) {
                console.error('Error updating room:', error);
                showSuccessMessage('Room updated locally. Server sync may have failed.', 'error');
            }
        }

        function refreshRoomsDisplay() {
            const container = document.getElementById("roomsContainer");
            container.innerHTML = "";

            rooms.forEach((room, index) => {
                const imageUrl = room.images && room.images.length > 0 ?
                    room.images[0] :
                    "https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80";

                const slide = document.createElement("div");
                slide.classList.add("swiper-slide");

                const escapedDescription = (room.description || '').replace(/'/g, '\\\'').replace(/"/g, '&quot;');
                const escapedImages = JSON.stringify(room.images || []).replace(/'/g, '\\\'');

                slide.innerHTML = `
                    <div class="room-card">
                        <button class="edit-room-btn" onclick="editRoom(${room.id}, '${room.room_type || 'single'}', '${escapedDescription}', ${escapedImages})">
                            ✏️ Edit
                        </button>
                        <img src="${imageUrl}" alt="Room Image">
                        <div class="room-content">
                            <h3>${room.room_type ? room.room_type.charAt(0).toUpperCase() + room.room_type.slice(1) : "Room"}</h3>
                            <p>${room.description ? room.description : "No description available"}</p>
                        </div>
                    </div>
                `;

                container.appendChild(slide);
            });

            if (swiper) {
                swiper.update();
            }
        }

        async function loadRooms() {
            try {
                const response = await fetch("https://cdevops.mysmartpg.com/api/property/rooms", {
                    method: "GET",
                    headers: {
                        "X-AUTH-TOKEN": "$2y$10$hRl6DkaAco.SILPrgFwhfehkNXNT4PlHVC6YGE8kk73fDalFEVPhi",
                        "Accept": "application/json"
                    }
                });

                const responseData = await response.json();
                console.log('API Response:', responseData);

                if (responseData.status && Array.isArray(responseData.data)) {
                    rooms = responseData.data;
                    
                    // Initialize cache with fresh data
                    rooms.forEach(room => {
                        roomsCache.set(room.id, { ...room });
                    });
                    
                    refreshRoomsDisplay();
                } else {
                    const container = document.getElementById("roomsContainer");
                    container.innerHTML = '<div class="swiper-slide"><p>No rooms available.</p></div>';
                }
            } catch (error) {
                console.error("Error fetching rooms:", error);
                document.getElementById("roomsContainer").innerHTML = '<div class="swiper-slide"><p>Failed to load rooms. Please try again later.</p></div>';
            }
        }

        // Food Menu Functions
        const weekSelect = document.getElementById('weekSelect');
        const daySelector = document.getElementById('daySelector');
        const foodCardsContainer = document.getElementById('foodCardsContainer');

        async function fetchMenuForWeek(week) {
            try {
                const response = await fetch(`https://cdevops.mysmartpg.com/api/property/menu/byWeek/${week}`, {
                    method: 'GET',
                    headers: {
                        'X-AUTH-TOKEN': '$2y$10$hRl6DkaAco.SILPrgFwhfehkNXNT4PlHVC6YGE8kk73fDalFEVPhi',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                console.log('Food Menu API Response:', data);

                if (data.status && Array.isArray(data.data)) {
                    allMenuData = data.data;
                    
                    // Cache menu data
                    const cacheKey = `week_${week}`;
                    menuCache.set(cacheKey, data.data);
                    
                    renderFoodCardsForDay(currentDay);
                } else {
                    allMenuData = [];
                    renderFoodCardsForDay(currentDay);
                }
            } catch (error) {
                console.error('Error fetching menu:', error);
                renderFoodCardsForDay(currentDay);
            }
        }

        function renderFoodCardsForDay(day) {
            foodCardsContainer.innerHTML = '';

            const dayData = allMenuData.find(item =>
                item.day.toLowerCase() === day.toLowerCase()
            );

            // Always show add food card when in customize mode
            if (isCustomizeMode) {
                const addCard = document.createElement('div');
                addCard.classList.add('add-food-card');
                addCard.onclick = () => openAddFoodEditor();
                
                addCard.innerHTML = `
                    <div class="add-food-content">
                        <span class="add-icon">➕</span>
                        <h3>Add New Menu</h3>
                        <p>Click to add a new meal for ${day}</p>
                    </div>
                `;
                
                foodCardsContainer.appendChild(addCard);
            }

            if (!dayData || !dayData.menu) {
                if (!isCustomizeMode) {
                    foodCardsContainer.innerHTML = `<p>No menu found for ${day}.</p>`;
                }
                return;
            }

            Object.keys(dayData.menu).forEach(mealType => {
                const meal = dayData.menu[mealType];

                const card = document.createElement('div');
                card.classList.add('food-card');

                const defaultImages = {
                    'Breakfast': 'https://static.vecteezy.com/system/resources/previews/056/615/013/non_2x/poha-breakfast-isolate-on-transparent-background-png.png',
                    'Lunch': 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT-FhQk2hN-d64GLUv6_G2QW7xwc8CR3HXsMA&s',
                    'Brunch': 'https://static.vecteezy.com/system/resources/previews/056/615/013/non_2x/poha-breakfast-isolate-on-transparent-background-png.png',
                    'Dinner': 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR5E5maAyGNnim29g-N5uWmBkeKlVwaqf_Fl6IhAuw3bX1Bq5GhuFl3HAd3RmZmR2qrZ78&usqp=CAU'
                };

                const imageUrl = meal.image || defaultImages[mealType] || defaultImages['Lunch'];

                card.innerHTML = `
                    <div class="food-type">${mealType}</div>
                    <button class="edit-food-btn" onclick="editFood('${dayData.id}', '${mealType}', '${day}', ${currentWeek})">
                        ✏️ Edit
                    </button>
                    <div class="food-image-container">
                        <img src="${imageUrl}" alt="${mealType}">
                    </div>
                    <div class="food-card-content">
                        <h3>${day} ${mealType}</h3>
                        <p>${meal.items ? meal.items.join(', ') : 'No items listed'}</p>
                    </div>
                `;

                foodCardsContainer.appendChild(card);
            });
        }

        function openAddFoodEditor() {
            if (!isCustomizeMode) {
                showSuccessMessage('Please enable customize mode first!', 'error');
                return;
            }

            isAddingNewFood = true;
            currentEditingFood = null;

            // Set modal title and clear form
            document.getElementById('food-modal-title').textContent = 'Add New Food Menu';
            document.getElementById('edit-food-week').value = currentWeek;
            document.getElementById('edit-food-day').value = currentDay.toLowerCase();
            document.getElementById('edit-food-meal-type').value = '';
            document.getElementById('edit-food-items').value = '';

            document.getElementById('food-editor-modal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function editFood(menuId, mealType, day, week) {
            if (!isCustomizeMode) {
                showSuccessMessage('Please enable customize mode first!', 'error');
                return;
            }
            
            console.log('=== FOOD EDIT CLICKED ===');
            console.log('Menu ID:', menuId);
            console.log('Meal Type:', mealType);
            console.log('Day:', day);
            console.log('Week:', week);

            isAddingNewFood = false;

            const dayData = allMenuData.find(item => item.id == menuId);
            if (dayData && dayData.menu[mealType]) {
                console.log('Current meal data:', dayData.menu[mealType]);

                currentEditingFood = {
                    menuId: menuId,
                    mealType: mealType,
                    day: day,
                    week: week,
                    currentItems: dayData.menu[mealType].items || []
                };

                // Set modal title
                document.getElementById('food-modal-title').textContent = 'Edit Food Menu';

                document.getElementById('edit-food-week').value = week;
                document.getElementById('edit-food-day').value = day.toLowerCase();
                document.getElementById('edit-food-meal-type').value = mealType;
                document.getElementById('edit-food-items').value = dayData.menu[mealType].items ? dayData.menu[mealType].items.join(', ') : '';

                document.getElementById('food-editor-modal').classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeFoodEditor() {
            const modal = document.getElementById('food-editor-modal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';

            currentEditingFood = null;
            isAddingNewFood = false;
        }

        async function saveFoodChanges() {
            const weekNumber = document.getElementById('edit-food-week').value;
            const day = document.getElementById('edit-food-day').value;
            const mealType = document.getElementById('edit-food-meal-type').value;
            const itemsText = document.getElementById('edit-food-items').value;

            if (!mealType) {
                showSuccessMessage('Please select a meal type!', 'error');
                return;
            }

            const menuItems = itemsText.split(',').map(item => item.trim()).filter(item => item.length > 0);

            if (menuItems.length === 0) {
                showSuccessMessage('Please enter at least one menu item!', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('week_number', weekNumber);
            formData.append('day', day);

            // Format according to your API requirements
            if (mealType.toLowerCase() === 'lunch') {
                menuItems.forEach((item, index) => {
                    formData.append(`menu[lunch][${index}]`, item);
                });
            } else if (mealType.toLowerCase() === 'dinner') {
                menuItems.forEach((item, index) => {
                    formData.append(`menu[dinner][${index}]`, item);
                });
            } else if (mealType.toLowerCase() === 'breakfast') {
                menuItems.forEach((item, index) => {
                    formData.append(`menu[breakfast][${index}]`, item);
                });
            } else if (mealType.toLowerCase() === 'brunch') {
                menuItems.forEach((item, index) => {
                    formData.append(`menu[brunch][${index}]`, item);
                });
            }

            console.log('Submitting food changes:', {
                week_number: weekNumber,
                day: day,
                mealType: mealType,
                items: menuItems
            });

            try {
                const response = await fetch('https://cdevops.mysmartpg.com/api/property/menu/store', {
                    method: 'POST',
                    headers: {
                        'X-AUTH-TOKEN': '$2y$10$hRl6DkaAco.SILPrgFwhfehkNXNT4PlHVC6YGE8kk73fDalFEVPhi'
                    },
                    body: formData
                });

                const result = await response.json();
                console.log('API Response:', result);

                if (result.status || response.ok) {
                    if (isAddingNewFood) {
                        showSuccessMessage('New food menu added successfully!');
                    } else {
                        showSuccessMessage('Food menu updated successfully!');
                    }
                    
                    closeFoodEditor();
                    
                    // Clear cache and refresh
                    menuCache.clear();
                    await fetchMenuForWeek(currentWeek);
                } else {
                    throw new Error(result.message || 'Operation failed');
                }
            } catch (error) {
                console.error('Error saving food menu:', error);
                showSuccessMessage('Error saving menu: ' + error.message, 'error');
            }
        }

        function setupDayButtons() {
            const dayButtons = document.querySelectorAll('.day-btn');

            dayButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    dayButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    currentDay = this.textContent;
                    renderFoodCardsForDay(currentDay);
                });
            });
        }

        // Event Handlers
        if (weekSelect) {
            weekSelect.addEventListener('change', function() {
                currentWeek = parseInt(this.value);
                console.log('Week changed to:', currentWeek);
                fetchMenuForWeek(currentWeek);
            });
        }

        // File Upload Handler
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('room-image-upload');
            if (fileInput) {
                fileInput.addEventListener('change', function(e) {
                    const files = e.target.files;
                    const picker = document.getElementById('room-image-picker');

                    if (files.length > 0) {
                        picker.innerHTML = '';
                        selectedImages = [];

                        Array.from(files).forEach((file, index) => {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const img = document.createElement('img');
                                img.src = e.target.result;
                                img.onclick = () => selectImage(index);

                                if (index === 0) {
                                    img.classList.add('selected');
                                    selectedImageIndex = 0;
                                }

                                picker.appendChild(img);
                                selectedImages.push(file);
                            };
                            reader.readAsDataURL(file);
                        });
                    }
                });
            }
        });

        // Modal click outside to close
        document.addEventListener('click', function(event) {
            const heroModal = document.getElementById('hero-editor-modal');
            const roomModal = document.getElementById('room-editor-modal');
            const foodModal = document.getElementById('food-editor-modal');
            const testimonialModal = document.getElementById('testimonial-editor-modal');

            if (event.target === heroModal) {
                closeHeroEditor();
            }
            if (event.target === roomModal) {
                closeRoomEditor();
            }
            if (event.target === foodModal) {
                closeFoodEditor();
            }
            if (event.target === testimonialModal) {
                closeTestimonialEditor();
            }
        });

        // Escape key to close modals
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeHeroEditor();
                closeRoomEditor();
                closeFoodEditor();
                closeTestimonialEditor();
            }
        });

        // Placeholder Functions
        function publishWebsite() {
            showSuccessMessage('Website published successfully!', 'success');
        }

        // Initialize everything when page loads
        document.addEventListener("DOMContentLoaded", function() {
            initSwiper();
            loadRooms();
            setupDayButtons();
            if (weekSelect && daySelector && foodCardsContainer) {
                fetchMenuForWeek(currentWeek);
            }
        });
    </script>

</body>

</html>
