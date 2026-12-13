@php
    use Illuminate\Support\Facades\Storage;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>King Vincent | Portfolio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg: #070b16;
            --panel: #101a2d;
            --blue: #38bdf8;
            --purple: #818cf8;
            --green: #2ecc71;
            --white: #f8fafc;
            --muted: #94a3b8;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--white);
            overflow: hidden;
        }

        /* BACKGROUND */

        .background-glow {
            position: fixed;
            width: 500px;
            height: 500px;
            background: #2563eb;
            filter: blur(180px);
            opacity: 0.16;
            border-radius: 50%;
            top: -180px;
            right: -100px;
            pointer-events: none;
        }

        .background-glow.second {
            background: #7c3aed;
            top: auto;
            right: auto;
            bottom: -250px;
            left: -150px;
        }

        /* NAVIGATION */

        nav {
            position: fixed;
            top: 25px;
            left: 50%;
            transform: translateX(-50%);

            width: max-content;
            max-width: 95%;
            height: auto;
            padding: 0;

            display: flex;
            justify-content: center;
            align-items: center;

            z-index: 100;

            background: transparent;
            border: none;
            backdrop-filter: none;
        }

        .logo {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -1px;
            color: white;
        }

        .logo span {
            color: var(--blue);
        }

        
        .nav-links {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 32px;
            list-style: none;
            margin: 0;
            padding: 0;
        }


        .nav-links button {
            background: none;
            border: none;
            color: var(--muted);
            font: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            position: relative;
        }

        .nav-links button:hover,
        .nav-links button.active {
            color: var(--blue);
        }

        .nav-links button.active::after {   
            content: "";
            position: absolute;
            width: 18px;
            height: 2px;
            background: var(--blue);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        /* SLIDE SYSTEM */

        .presentation {
            width: 100%;
            height: 100vh;
            position: relative;
            overflow: hidden;
        }

        .slide {
            position: absolute;
            inset: 0;
            min-height: 100vh;
            padding: 120px 10% 70px;
            display: flex;
            align-items: center;
            opacity: 0;
            visibility: hidden;
            transform: translateX(100px) scale(0.97);
            transition:
                transform 0.8s cubic-bezier(.22,1,.36,1),
                opacity 0.65s ease,
                visibility 0.8s;
            pointer-events: none;
        }

        .slide.active {
            opacity: 1;
            visibility: visible;
            transform: translateX(0) scale(1);
            pointer-events: auto;
            z-index: 2;
        }

        .slide.exit-left {
            transform: translateX(-100px) scale(0.97);
        }

        .container {
            width: 100%;
            max-width: 1250px;
            margin: auto;
        }

        .eyebrow {
            color: var(--blue);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 22px;
        }

        .section-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(38px, 5vw, 65px);
            letter-spacing: -2px;
            margin-bottom: 20px;
        }

        .section-title span {
            color: var(--blue);
        }

        .description {
            color: var(--muted);
            line-height: 1.9;
            font-size: 15px;
        }

        /* HOME */

        .hero {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            align-items: center;
            gap: 50px;
        }

        .hero h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(45px, 6vw, 78px);
            line-height: 1.08;
            letter-spacing: -4px;
            margin-bottom: 20px;
        }

        .hero h1 span {
            background: linear-gradient(90deg, #38bdf8, #818cf8);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero .description {
            max-width: 560px;
            margin-bottom: 32px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(90deg, #0ea5e9, #6366f1);
            color: white;
            border: none;
            box-shadow: 0 8px 30px rgba(56,189,248,0.18);
        }

        .btn-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 35px rgba(56,189,248,0.3);
        }

        .btn-outline {
            border: 1px solid rgba(255,255,255,0.18);
            color: white;
            background: transparent;
        }

        .btn-outline:hover {
            border-color: var(--blue);
            color: var(--blue);
        }

        .hero-image {
            width: 340px;
            height: 400px;
            margin: auto;
            border-radius: 25px;
            border: 1px solid rgba(56,189,248,0.4);
            background: linear-gradient(145deg, #172b49, #101827);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            box-shadow: 0 0 80px rgba(56,189,248,0.12);
            overflow: hidden;
        }

        .hero-image::before {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            background: var(--blue);
            filter: blur(100px);
            opacity: 0.2;
        }

        .hero-image span {
            font-size: 90px;
            color: rgba(255,255,255,0.8);
            font-family: 'Space Grotesk', sans-serif;
            z-index: 1;
        }

        /* ABOUT */

        .about-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 60px;
            align-items: center;
        }

        .about-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .info-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            padding: 25px;
            border-radius: 14px;
            transition: 0.35s;
        }

        .info-card:hover {
            transform: translateY(-6px);
            border-color: var(--blue);
            background: rgba(56,189,248,0.07);
        }

        .info-card .icon {
            font-size: 25px;
            margin-bottom: 18px;
        }

        .info-card h3 {
            font-size: 15px;
            margin-bottom: 9px;
        }

        .info-card p {
            font-size: 12px;
            line-height: 1.7;
            color: var(--muted);
        }

        /* SKILLS */

        .skills-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .skill-card {
            padding: 18px;
        }

        .skill-icon {
            font-size: 45px;
        }

        .skill-card:hover {
            transform: translateY(-7px);
            border-color: var(--blue);
        }

        .skill-card h3 {
            color: var(--blue);
            font-size: 18px;
            margin-bottom: 12px;
        }

        .skill-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /* PROJECTS */

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 30px;
        }

        .project-card {
            background: rgba(67, 49, 165, 0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 15px;
            overflow: hidden;
            transition: 0.35s;
        }

        .project-card:hover {
            transform: translateY(-8px);
            border-color: var(--blue);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .project-cover {
            height: 145px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #12304a, #25204a);
            font-size: 42px;
        }

        .project-info {
            padding: 22px;
        }

        .project-info h3 {
            font-size: 17px;
            margin-bottom: 10px;
        }

        .project-info p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .tech {
            color: var(--blue);
            font-size: 11px;
            font-weight: 700;
        }

        /* CERTIFICATES */

        .certificate-card {
        text-decoration: none;
        color: var(--white);
        overflow: hidden;
        }

        .certificate-image {
            width: 100%;
            max-height: 220px;
            object-fit: contain;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .certificate-empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 45px 20px;
            border: 1px dashed rgba(56,189,248,0.4);
            border-radius: 15px;
            background: rgba(255,255,255,0.035);
        }

        .certificate-empty span {
            font-size: 35px;
        }

        .certificate-empty h3 {
            margin: 12px 0;
        }

        .certificate-empty p {
            color: var(--muted);
            font-size: 13px;
        }

        /* =====================================
           PREMIUM RESUME SLIDE
        ===================================== */

        .resume-slide {
            overflow-y: auto;
            align-items: center;
            justify-content: center;
            padding: 105px 25px 85px;
            background:
                radial-gradient(
                    ellipse at 15% 25%,
                    rgba(56,189,248,0.10),
                    transparent 38%
                ),
                radial-gradient(
                    ellipse at 85% 75%,
                    rgba(129,140,248,0.13),
                    transparent 38%
                );
        }

        .resume-showcase {
            position: relative;
            width: 100%;
            max-width: 1050px;
            margin: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 22px;
            animation: resumeEntrance 0.9s ease both;
        }

        @keyframes resumeEntrance {
            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .resume-heading {
            position: relative;
            z-index: 2;
        }

        .resume-subtitle {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--blue);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 5px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .resume-subtitle::before,
        .resume-subtitle::after {
            content: "";
            width: 22px;
            height: 1px;
            background: linear-gradient(
                90deg,
                transparent,
                var(--blue)
            );
        }

        .resume-subtitle::after {
            transform: rotate(180deg);
        }

        .resume-heading h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(32px, 4.5vw, 52px);
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: 2px;
            color: white;
            text-shadow: 0 0 30px rgba(56,189,248,0.18);
        }

        .resume-heading h1 span {
            background: linear-gradient(
                90deg,
                #38bdf8,
                #818cf8,
                #c084fc
            );
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .resume-heading p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 10px;
            letter-spacing: 0.5px;
        }

        /* RESUME FRAME */

        
        
        .resume-image-frame {
            width: 100%;
            max-width: 850px;
            margin: 15px auto;
            padding: 10px;
            background: #ffffff;
            border: 2px solid rgba(56, 189, 248, 0.65);
            border-radius: 12px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.35);
        }

        .resume-image-inner {
            width: 100%;
            height: auto;
            display: block;
            background: #ffffff;
            overflow: visible;
        }

        #resumeCanvas {
            display: block;
            width: 100%;
            height: auto;
            max-width: 100%;
        }

        .resume-direct-image {
            display: block;
            width: 100%;
            height: auto;
            max-height: none;
            object-fit: contain;
        }

        .resume-document-message {
            padding: 65px 25px;
            text-align: center;
            color: var(--white);
        }

        .resume-document-message h2 {
            color: var(--blue);
            margin-bottom: 12px;
        }

        .resume-document-message p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 8px;
        }

        .resume-download-btn {
            margin-top: 5px;
        }

        /* DECORATIVE DETAILS */

        .resume-decoration {
            position: absolute;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            filter: blur(75px);
            opacity: 0.22;
            pointer-events: none;
        }

        .resume-decoration.one {
            background: #38bdf8;
            top: 28%;
            left: 5%;
        }

        .resume-decoration.two {
            background: #8b5cf6;
            bottom: 15%;
            right: 5%;
        }

        .resume-footer {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: rgba(255,255,255,0.48);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .resume-footer span {
            color: var(--blue);
            font-size: 16px;
        }

        .resume-loading {
            color: var(--muted);
            font-size: 13px;
            padding: 30px;
        }

        .resume-empty {
            width: 100%;
            max-width: 600px;
            padding: 60px 30px;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.045);
            backdrop-filter: blur(18px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        .resume-empty h2 {
            font-family: 'Space Grotesk', sans-serif;
            color: var(--blue);
            font-size: 22px;
            margin-bottom: 12px;
        }

        .resume-empty p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .resume-error {
            color: #fca5a5;
            font-size: 13px;
            margin-top: 12px;
        }

        /* SLIDE CONTROLS */

        .slide-controls {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 110;
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 10px 18px;
            background: rgba(16,26,45,0.8);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 50px;
        }

        .arrow {
            width: 35px;
            height: 35px;
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 50%;
            background: transparent;
            color: white;
            cursor: pointer;
            transition: 0.3s;
            font-size: 17px;
        }

        .arrow:hover {
            background: var(--blue);
            color: #07111f;
        }

        .slide-count {
            font-size: 12px;
            color: var(--muted);
            min-width: 48px;
            text-align: center;
        }

        .progress {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: rgba(255,255,255,0.06);
            z-index: 120;
        }

        .progress-bar {
            height: 100%;
            width: 16.666%;
            background: linear-gradient(90deg, var(--blue), var(--purple));
            transition: width 0.7s ease;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            nav {
                padding: 0 5%;
            }

            .nav-links {
                gap: 15px;
            }

            .nav-links button {
                font-size: 11px;
            }

            .slide {
                padding: 110px 7% 90px;
                overflow-y: auto;
            }

            .hero,
            .about-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .hero-image {
                width: 220px;
                height: 220px;
            }

            .hero-image span {
                font-size: 65px;
            }

            .skills-grid,
            .projects-grid,
            .certificate-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            
            .resume-slide {
                overflow-y: auto;
                overflow-x: hidden;
                justify-content: flex-start;
                padding-top: 30px;
                padding-bottom: 50px;
                height: 100%;
                box-sizing: border-box;
            }

        }

        @media (max-width: 600px) {
            nav {
                height: 75px;
                flex-direction: column;
                justify-content: center;
                gap: 10px;
            }

            .logo {
                font-size: 20px;
            }

            .nav-links {
                gap: 13px;
            }

            .nav-links button {
                font-size: 10px;
            }

            .slide {
                padding: 115px 6% 100px;
                align-items: flex-start;
            }

            .hero h1 {
                font-size: 43px;
                letter-spacing: -2px;
            }

            .section-title {
                font-size: 38px;
            }

            .about-cards,
            .skills-grid,
            .projects-grid,
            .certificate-grid {
                grid-template-columns: 1fr;
            }

            .hero-image {
                display: none;
            }

            .slide-controls {
                bottom: 15px;
            }

            .resume-slide {
                padding: 105px 12px 90px;
                align-items: center;
            }

            .resume-showcase {
                gap: 17px;
            }

            .resume-heading h1 {
                font-size: 34px;
            }

            .resume-heading p {
                font-size: 11px;
            }

            .resume-subtitle {
                font-size: 9px;
                letter-spacing: 3px;
            }

            .resume-image-inner {
                padding: 6px;
            }

            .resume-footer {
                font-size: 8px;
                letter-spacing: 1px;
            }
        }

        @media (max-height: 750px) and (min-width: 601px) {
            .resume-slide {
                padding-top: 95px;
                padding-bottom: 75px;
            }

            .resume-showcase {
                gap: 12px;
            }

            .resume-heading h1 {
                font-size: 35px;
            }

            .resume-heading p {
                margin-top: 5px;
            }
        }


        /* STUDENT ID CARD */
        .student-id-wrap {
            position: relative;
            width: 380px;
            margin: 10px auto;
            padding-top: 180px;
            display: flex;
            justify-content: center;
            perspective: 1000px;
            animation: idFloat 3s ease-in-out infinite;
        }

        /* LANYARD */
        .id-lace {
            position: absolute;
            top: -80px;
            left: 60%;
            transform: translateX(-50%);
            width: 130px;
            height: 230px;
            border-left: 18px solid #38bdf8;
            border-right: 18px solid #818cf8;
            border-radius: 0 0 45px 45px;
            z-index: 0;
            margin-top: -45px;
        }

        .lace-clip {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 35px;
            height: 28px;
            background: #94a3b8;
            border-radius: 5px;
        }

        /* ID CARD */
        .student-id-card {
            position: relative;
            left: 10%;
            z-index: 1;
            width: 350px;
            padding: 20px;
            border-radius: 22px;
            background: linear-gradient(145deg, #101a2d, #172b46);
            border: 2px solid #38bdf8;
            box-shadow: 0 15px 40px rgba(0,0,0,.45),
                        0 0 25px rgba(56,189,248,.25);
            text-align: center;
            transform-origin: top center;
            animation: idSwing 3s ease-in-out infinite;
            margin-top: -50px;
        }

        .id-header {
            background: linear-gradient(90deg, #38bdf8, #818cf8);
            color: #070b16;
            padding: 9px 5px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .id-photo {
            width: 190px;
            height: 210px;
            margin: 0 auto 18px;
            overflow: hidden;
            border: 4px solid #38bdf8;
            border-radius: 14px;
            background: #070b16;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .id-photo img {
            width: 98%;
            height: 98%;
            object-fit: cover;
        }

        .id-photo span {
            font-size: 50px;
            font-weight: 800;
            color: #38bdf8;
        }

        .id-details h3 {
            color: #fff;
            font-size: 16px;
            margin-bottom: 9px;
        }

        .id-details p {
            color: #cbd5e1;
            font-size: 12px;
            margin: 6px 0;
        }

        .id-footer {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid rgba(56,189,248,.4);
            color: #38bdf8;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        @keyframes idSwing {
            0%, 100% { transform: rotate(-3deg); }
            50% { transform: rotate(3deg); }
        }

        @keyframes idFloat {
            0%, 100% { translate: 0 0; }
            50% { translate: 0 -8px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .student-id-wrap,
            .student-id-card {
                animation: none;
            }
        }

        
        /* ===== SUBTLE LIVE WALLPAPER EFFECT ===== */

        body {
            position: relative;
            isolation: isolate;
        }

        /* Keep the original background unchanged */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;

            background:
                radial-gradient(
                    circle at 15% 25%,
                    rgba(56, 189, 248, 0.10),
                    transparent 28%
                ),
                radial-gradient(
                    circle at 85% 70%,
                    rgba(129, 140, 248, 0.10),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 50% 100%,
                    rgba(56, 189, 248, 0.06),
                    transparent 35%
                );

            background-size: 160% 160%;
            animation: wallpaperMove 20s ease-in-out infinite alternate;
        }

        /* Soft moving light */
        body::after {
            content: "";
            position: fixed;
            width: 450px;
            height: 450px;
            top: 20%;
            left: 35%;
            z-index: -1;
            pointer-events: none;
            border-radius: 50%;

            background: radial-gradient(
                circle,
                rgba(56, 189, 248, 0.07),
                rgba(129, 140, 248, 0.035) 40%,
                transparent 70%
            );

            filter: blur(35px);
            animation: wallpaperOrb 16s ease-in-out infinite alternate;
        }

        @keyframes wallpaperMove {
            0% {
                background-position: 0% 0%;
                opacity: 0.65;
            }
            50% {
                background-position: 100% 50%;
                opacity: 1;
            }
            100% {
                background-position: 50% 100%;
                opacity: 0.75;
            }
        }

        @keyframes wallpaperOrb {
            0% {
                transform: translate(-100px, -50px) scale(0.9);
            }
            50% {
                transform: translate(100px, 70px) scale(1.15);
            }
            100% {
                transform: translate(-40px, 120px) scale(1);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            body::before,
            body::after {
                animation: none;
            }
        }



        /* SKILLS TECHNOLOGY LOGOS */

        .skill-icon {
            font-size: 55px;
            display: block;
            margin: 0 auto 15px;
            transition: transform 0.3s ease, filter 0.3s ease;
        }

        .skill-card:hover .skill-icon {
            transform: translateY(-7px) scale(1.12);
            filter: drop-shadow(0 0 12px rgba(56, 189, 248, 0.5));
        }

        .skill-icons {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 18px;
            min-height: 65px;
            margin-bottom: 15px;
        }

        .skill-icons .skill-icon {
            margin: 0;
        }

        .skill-card {
            text-align: center;
        }

        .skill-card p {
            min-height: 47px;
        }


        
        /* BALANCED DYNAMIC ISLAND NAVIGATION */

        nav {
            top: 22px;
            left: 50%;
            transform: translateX(-50%);

            width: max-content;
            max-width: 96%;
            height: auto;
            padding: 9px 14px;

            background: rgba(16, 26, 45, 0.88);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);

            border: 1px solid rgba(255, 255, 255, 0.13);
            border-radius: 50px;

            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin: 0;
            padding: 0;
        }

        .nav-links button {
            font-size: 12px;
            padding: 9px 14px;
            border-radius: 30px;
            white-space: nowrap;
        }

        .nav-links button.active {
            color: #070b16;
            background: linear-gradient(135deg, #38bdf8, #818cf8);
        }

        .nav-links button.active::after {
            display: none;
        }

        @media (max-width: 700px) {
            nav {
                width: 96%;
                overflow-x: auto;
                justify-content: flex-start;
            }

            .nav-links {
                gap: 5px;
            }

            .nav-links button {
                font-size: 11px;
                padding: 9px 11px;
            }
        }

        /* MOVE HOME CONTENT SLIGHTLY UP */
        .slide:first-child .hero {
            transform: translateY(-25px);
        }

        

        /* ===== PROFILE INTRO SLIDE ===== */

        .profile-slide {
            justify-content: center;
            align-items: center;
            text-align: center;
            overflow: hidden;
            padding: 100px 5% 60px;
            background:
                radial-gradient(
                    circle at center,
                    rgba(56, 189, 248, 0.10),
                    transparent 45%
                );
        }

        .profile-intro {
            position: relative;
            width: 100%;
            max-width: 1300px;
            height: 560px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: auto;
        }

        .profile-name {
            position: absolute;
            z-index: 1;
            width: 100vw;
            left: 50%;
            transform: translateX(-50%);
            overflow: hidden;
            white-space: nowrap;
            pointer-events: none;
        }

        .profile-name-track {
            display: flex;
            width: max-content;
            animation: infiniteNameScroll 18s linear infinite;
        }

        .profile-name-track span {
            flex-shrink: 0;
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(120px, 19vw, 250px);
            font-weight: 800;
            letter-spacing: -10px;
            color: transparent;
            -webkit-text-stroke: 2px rgba(56, 189, 248, 0.85);
            text-shadow: 0 0 35px rgba(56, 189, 248, 0.25);
            padding-right: 30px;
        }

        @keyframes infiniteNameScroll {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }
        
        .profile-picture-frame {
            position: relative;
            z-index: 2;
            width: 540px;
            height: 590px;
            padding: 0;
            background: transparent;
            border: none;
            border-radius: 0;
            box-shadow: none;
            overflow: visible;
            animation: profileFloat 4s ease-in-out infinite;
        }

        .profile-picture-frame img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: contain;
            border-radius: 0;
            background: transparent;
            mix-blend-mode: normal;
        }

        .profile-picture-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 20px;
            background: #101a2d;
            color: #38bdf8;
            font-size: 65px;
            font-weight: 800;
        }

        .profile-caption {
            position: relative;
            z-index: 3;
            margin-top: 15px;
            color: #94a3b8;
            font-size: 12px;
            letter-spacing: 5px;
            font-weight: 700;
        }

        @keyframes profileNameMove {
            from {
                transform: translateX(-35px);
            }
            to {
                transform: translateX(35px);
            }
        }

        @keyframes profileFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-12px);
            }
        }

        @media (max-width: 600px) {
            .profile-intro {
                height: 420px;
            }

            .profile-name {
                font-size: 65px;
                letter-spacing: -4px;
            }

            .profile-picture-frame {
                width: 350px;
                height: 450px;
            }
            .profile-name-track span {
                font-size: 85px;
                letter-spacing: -5px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .profile-name,
            .profile-picture-frame {
                animation: none;
            }
        }


        /* THEME TOGGLE BUTTON */

        .theme-toggle {
            margin-left: 10px;
            padding: 9px 15px;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 30px;
            background: rgba(255,255,255,0.08);
            color: #f8fafc;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: 0.3s ease;
        }

        .theme-toggle:hover {
            background: #38bdf8;
            color: #070b16;
        }

        /* =====================================
        PREMIUM LIGHT THEME
        ===================================== */

        body.light-theme {
            --bg: #eef2f7;
            --panel: #ffffff;
            --blue: #0284c7;
            --purple: #6366f1;
            --green: #16a34a;
            --white: #172033;
            --muted: #64748b;

            background: #eef2f7;
            color: #172033;
        }

        /* MAIN BACKGROUND */

        body.light-theme::before {
            opacity: 0.35;
        }

        body.light-theme::after {
            opacity: 0.2;
        }

        body.light-theme .background-glow {
            opacity: 0.08;
        }

        /* NAVIGATION */

        body.light-theme nav {
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #dbe3ee;
            box-shadow: 0 8px 30px rgba(15, 23, 42, 0.10);
        }

        body.light-theme .nav-links button {
            color: #475569;
        }

        body.light-theme .nav-links button:hover {
            color: #0284c7;
        }

        body.light-theme .nav-links button.active {
            color: #ffffff;
            background: linear-gradient(135deg, #0284c7, #6366f1);
        }

        /* THEME BUTTON */

        body.light-theme .theme-toggle {
            background: #e2e8f0;
            color: #172033;
            border: 1px solid #cbd5e1;
        }

        body.light-theme .theme-toggle:hover {
            background: #0284c7;
            color: #ffffff;
        }

        /* ALL SLIDES */

        body.light-theme .slide {
            background-color: #eef2f7;
            color: #172033;
        }

        body.light-theme .description,
        body.light-theme .info-card p,
        body.light-theme .skill-card p,
        body.light-theme .project-info p,
        body.light-theme .certificate-empty p {
            color: #64748b;
        }

        /* SECTION HEADINGS */

        body.light-theme .section-title {
            color: #172033;
        }

        body.light-theme .section-title span,
        body.light-theme .eyebrow {
            color: #0284c7;
        }

        /* HOME */

        body.light-theme .hero h1 {
            color: #172033;
        }

        body.light-theme .hero h3 {
            color: #334155;
        }

        body.light-theme .btn-outline {
            color: #172033;
            border: 1px solid #94a3b8;
            background: #ffffff;
        }

        body.light-theme .btn-outline:hover {
            color: #0284c7;
            border-color: #0284c7;
            background: #f0f9ff;
        }

        /* STUDENT ID CARD */

        body.light-theme .student-id-card {
            background: linear-gradient(145deg, #ffffff, #eaf2fb);
            border-color: #0284c7;
            box-shadow:
                0 15px 40px rgba(15, 23, 42, 0.15),
                0 0 25px rgba(2, 132, 199, 0.12);
        }

        body.light-theme .id-details h3 {
            color: #172033;
        }

        body.light-theme .id-details p {
            color: #475569;
        }

        body.light-theme .id-photo {
            background: #e2e8f0;
            border-color: #0284c7;
        }

        body.light-theme .id-lace {
            border-left-color: #0284c7;
            border-right-color: #6366f1;
        }

        /* ABOUT CARDS */

        body.light-theme .info-card {
            background: #ffffff;
            border: 1px solid #dbe3ee;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.05);
        }

        body.light-theme .info-card h3 {
            color: #172033;
        }

        body.light-theme .info-card:hover {
            background: #f0f9ff;
            border-color: #38bdf8;
            box-shadow: 0 12px 30px rgba(2, 132, 199, 0.10);
        }

        /* SKILLS */

        body.light-theme .skill-card {
            background: #ffffff;
            border: 1px solid #dbe3ee;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.05);
            transition: 0.35s;
        }

        body.light-theme .skill-card h3 {
            color: #0284c7;
        }

        body.light-theme .skill-card:hover {
            background: #f0f9ff;
            border-color: #38bdf8;
            box-shadow: 0 12px 30px rgba(2, 132, 199, 0.10);
        }

        /* PROJECTS */

        body.light-theme .project-card {
            background: #ffffff;
            border: 1px solid #dbe3ee;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.05);
        }

        body.light-theme .project-card:hover {
            border-color: #38bdf8;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.12);
        }

        body.light-theme .project-info h3 {
            color: #172033;
        }

        body.light-theme .tech {
            color: #0284c7;
        }

        /* CERTIFICATES */

        body.light-theme .certificate-card {
            display: block;
            padding: 18px;
            border-radius: 15px;
            background: #ffffff;
            border: 1px solid #dbe3ee;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.05);
            color: #172033;
            transition: 0.3s;
        }

        body.light-theme .certificate-card:hover {
            transform: translateY(-6px);
            border-color: #38bdf8;
            box-shadow: 0 12px 30px rgba(2, 132, 199, 0.12);
        }

        body.light-theme .certificate-card h3 {
            color: #172033;
        }

        body.light-theme .certificate-card p {
            color: #0284c7;
        }

        body.light-theme .certificate-empty {
            background: #ffffff;
            border-color: #94a3b8;
        }

        body.light-theme .certificate-empty h3 {
            color: #172033;
        }

        /* PROFILE */

        body.light-theme .profile-slide {
            background:
                radial-gradient(
                    ellipse at center,
                    #ffffff 0%,
                    #e8f1fb 60%,
                    #dbeafe 100%
                );
        }

        body.light-theme .profile-name-track span {
            -webkit-text-stroke: 2px rgba(2, 132, 199, 0.65);
            text-shadow: 0 0 30px rgba(2, 132, 199, 0.12);
        }

        body.light-theme .profile-caption {
            color: #475569;
        }

        body.light-theme .profile-picture-placeholder {
            background: #ffffff;
            color: #0284c7;
        }

        /* RESUME */

        body.light-theme .resume-slide {
            background:
                radial-gradient(
                    ellipse at 15% 25%,
                    rgba(56, 189, 248, 0.12),
                    transparent 38%
                ),
                radial-gradient(
                    ellipse at 85% 75%,
                    rgba(129, 140, 248, 0.10),
                    transparent 38%
                );
        }

        body.light-theme .resume-heading h1 {
            color: #172033;
            text-shadow: none;
        }

        body.light-theme .resume-heading p {
            color: #64748b;
        }

        body.light-theme .resume-subtitle {
            color: #0284c7;
        }

        body.light-theme .resume-image-frame {
            background: #ffffff;
            border-color: rgba(2, 132, 199, 0.45);
            box-shadow: 0 15px 45px rgba(15, 23, 42, 0.15);
        }

        body.light-theme .resume-document-message {
            color: #172033;
        }

        body.light-theme .resume-document-message h2 {
            color: #0284c7;
        }

        body.light-theme .resume-document-message p {
            color: #64748b;
        }

        body.light-theme .resume-empty {
            background: #ffffff;
            border: 1px solid #dbe3ee;
            box-shadow: 0 15px 40px rgba(15, 23, 42, 0.08);
        }

        body.light-theme .resume-empty h2 {
            color: #0284c7;
        }

        body.light-theme .resume-empty p {
            color: #64748b;
        }

        body.light-theme .resume-footer {
            color: #64748b;
        }

        /* SLIDE CONTROLS */

        body.light-theme .slide-controls {
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #dbe3ee;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.10);
        }

        body.light-theme .arrow {
            color: #172033;
            border-color: #cbd5e1;
        }

        body.light-theme .arrow:hover {
            background: #0284c7;
            color: #ffffff;
        }

        body.light-theme .slide-count {
            color: #475569;
        }

        body.light-theme .progress {
            background: #dbe3ee;
        }

        /* MOBILE NAVIGATION */

        @media (max-width: 700px) {
            body.light-theme nav {
                background: rgba(255, 255, 255, 0.96);
            }

            body.light-theme .theme-toggle {
                font-size: 10px;
                padding: 7px 10px;
            }
        }
        

        /* ===== LOADING SCREEN ===== */

#loader {
    position: fixed;
    inset: 0;
    z-index: 9999;

    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;

    background: #070b16;

    transition:
        opacity 0.6s ease,
        visibility 0.6s ease;
}

#loader.hide {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
}

.loader-logo {
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(90px, 15vw, 180px);
    font-weight: 800;
    letter-spacing: -8px;

    background: linear-gradient(90deg, #38bdf8, #818cf8);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;

    animation: loaderPulse 1.5s ease-in-out infinite;
}

.loader-text {
    margin-top: 25px;

    color: #cbd5e1;
    font-size: clamp(14px, 2vw, 22px);
    font-weight: 700;
    letter-spacing: 8px;

    animation: loaderFade 1.5s ease-in-out infinite;
}

.loader-bar {
    width: 280px;
    height: 8px;
    margin-top: 30px;
    padding: 2px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(56, 189, 248, 0.25);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 0 20px rgba(56, 189, 248, 0.08);
}

.loader-progress {
    width: 40%;
    height: 100%;
    border-radius: 20px;
    background: linear-gradient(
        90deg,
        #38bdf8,
        #818cf8,
        #c084fc
    );
    box-shadow:
        0 0 10px rgba(56, 189, 248, 0.7),
        0 0 20px rgba(129, 140, 248, 0.4);
    animation: loaderProgress 1.8s ease-in-out infinite;
}

@keyframes loaderProgress {
    0% {
        transform: translateX(-110%);
    }
    100% {
        transform: translateX(350%);
    }
}


@keyframes loaderPulse {
    0%, 100% {
        transform: scale(1);
        opacity: 0.8;
    }

    50% {
        transform: scale(1.08);
        opacity: 1;
    }
}

@keyframes loaderFade {
    0%, 100% {
        opacity: 0.5;
    }

    50% {
        opacity: 1;
    }
}

@keyframes loaderProgress {
    0% {
        transform: translateX(-120%);
    }

    100% {
        transform: translateX(450%);
    }
}




/* =====================================
   NAVIGATION WITH K LOGO
===================================== */

nav {
    position: fixed;
    top: 22px;
    left: 50%;
    transform: translateX(-50%);

    width: 94%;
    max-width: 1400px;

    display: grid;
    grid-template-columns: 1fr auto 1fr;
    align-items: center;

    padding: 10px 18px;

    background: rgba(16, 26, 45, 0.88);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    border: 1px solid rgba(255, 255, 255, 0.13);
    border-radius: 50px;

    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);

    z-index: 100;
}


/* LEFT SIDE */

.brand {
    display: flex;
    align-items: center;
    gap: 10px;
    justify-self: start;
}

.k-logo {
    width: 38px;
    height: 38px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: linear-gradient(
        135deg,
        #38bdf8,
        #818cf8
    );

    color: #07111f;

    font-family: 'Space Grotesk', sans-serif;
    font-size: 21px;
    font-weight: 800;

    box-shadow: 0 0 18px rgba(56, 189, 248, 0.25);
}

.brand-name {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 18px;
    font-weight: 700;
    color: #f8fafc;
}


/* CENTER NAVIGATION */

.nav-links {
    display: flex;
    align-items: center;
    justify-content: center;

    gap: 5px;

    margin: 0;
    padding: 0;

    list-style: none;
}


/* RIGHT SIDE */

.theme-toggle {
    justify-self: end;

    width: 42px;
    height: 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 0;

    border-radius: 50%;

    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.18);

    color: #f8fafc;

    font-size: 18px;

    cursor: pointer;

    transition: 0.3s ease;
}

.theme-toggle:hover {
    background: #38bdf8;
    color: #07111f;
    transform: rotate(20deg);
}


/* LIGHT MODE */

body.light-theme .brand-name {
    color: #172033;
}

body.light-theme .theme-toggle {
    background: #e2e8f0;
    color: #172033;
    border-color: #cbd5e1;
}

body.light-theme .theme-toggle:hover {
    background: #0284c7;
    color: white;
}


/* MOBILE */

@media (max-width: 900px) {

    nav {
        width: 96%;
        grid-template-columns: auto 1fr auto;
    }

    .brand-name {
        display: none;
    }

    .k-logo {
        width: 35px;
        height: 35px;
        font-size: 19px;
    }

    .nav-links {
        overflow-x: auto;
        justify-content: flex-start;
    }

    .theme-toggle {
        width: 38px;
        height: 38px;
    }
}

.brand {
    cursor: pointer;
}

.brand:hover .brand-name {
    color: var(--blue);
}


/* =========================================
   SEPARATED NAVIGATION LAYOUT
========================================= */

nav {
    position: fixed;
    top: 22px;
    left: 50%;
    transform: translateX(-50%);

    width: 94%;
    max-width: 1400px;

    height: 58px;

    display: grid;
    grid-template-columns: 1fr auto 1fr;
    align-items: center;

    padding: 0;

    /* IMPORTANT: transparent ang buong nav */
    background: transparent;
    border: none;
    box-shadow: none;
    backdrop-filter: none;

    z-index: 100;
}


/* =========================================
   LEFT SIDE — K LOGO + KING
========================================= */

.brand {
    justify-self: start;

    display: flex;
    align-items: center;
    gap: 12px;

    cursor: pointer;
}


/* PREMIUM K LOGO */

.k-logo {
    position: relative;

    width: 46px;
    height: 46px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 14px;

    background:
        linear-gradient(
            135deg,
            rgba(56, 189, 248, 0.22),
            rgba(129, 140, 248, 0.25)
        );

    border: 1px solid rgba(56, 189, 248, 0.55);

    box-shadow:
        0 8px 25px rgba(56, 189, 248, 0.18),
        inset 0 1px 0 rgba(255,255,255,0.12);

    overflow: hidden;

    transition: 0.35s ease;
}


/* Glow sa loob */

.k-logo::before {
    content: "";

    position: absolute;

    width: 35px;
    height: 35px;

    border-radius: 50%;

    background: rgba(56, 189, 248, 0.25);

    filter: blur(15px);

    top: -10px;
    right: -10px;
}


/* MAIN K */

.k-main {
    position: relative;
    z-index: 2;

    font-family: 'Space Grotesk', sans-serif;

    font-size: 28px;
    font-weight: 800;

    color: white;

    letter-spacing: -3px;
}


/* SMALL DESIGN ACCENT */

.k-accent {
    position: absolute;

    width: 8px;
    height: 8px;

    right: 7px;
    bottom: 7px;

    border-radius: 50%;

    background: #38bdf8;

    box-shadow:
        0 0 12px #38bdf8;
}


/* HOVER EFFECT */

.brand:hover .k-logo {
    transform: translateY(-3px) rotate(-4deg);

    box-shadow:
        0 12px 30px rgba(56, 189, 248, 0.3),
        0 0 25px rgba(129, 140, 248, 0.15);
}


/* =========================================
   KING TEXT
========================================= */

.brand-name {
    font-family: 'Space Grotesk', sans-serif;

    font-size: 23px;
    font-weight: 700;

    letter-spacing: -1px;

    color: #f8fafc;

    position: relative;

    transition: 0.3s ease;
}


/* Gradient ang letter K */

.brand-name span {
    background: linear-gradient(
        135deg,
        #38bdf8,
        #818cf8
    );

    -webkit-background-clip: text;
    background-clip: text;

    color: transparent;

    font-weight: 800;
}


.brand:hover .brand-name {
    letter-spacing: 0px;
}


/* =========================================
   CENTER — DYNAMIC ISLAND ONLY
========================================= */

.nav-island {

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 10px 16px;

    background: rgba(16, 26, 45, 0.88);

    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    border: 1px solid rgba(255, 255, 255, 0.13);

    border-radius: 50px;

    box-shadow:
        0 8px 25px rgba(0, 0, 0, 0.30);
}


.nav-links {
    display: flex;
    align-items: center;
    justify-content: center;

    gap: 7px;

    margin: 0;
    padding: 0;

    list-style: none;
}


.nav-links button {
    background: transparent;
    border: none;

    color: #94a3b8;

    font-family: 'Inter', sans-serif;

    font-size: 13px;
    font-weight: 600;

    padding: 9px 14px;

    border-radius: 30px;

    cursor: pointer;

    white-space: nowrap;

    transition: 0.3s ease;
}


.nav-links button:hover {
    color: #38bdf8;

    background: rgba(56, 189, 248, 0.08);
}


.nav-links button.active {

    color: #07111f;

    background:
        linear-gradient(
            135deg,
            #38bdf8,
            #818cf8
        );

    box-shadow:
        0 5px 15px rgba(56, 189, 248, 0.18);
}


/* REMOVE OLD ACTIVE LINE */

.nav-links button.active::after {
    display: none;
}


/* =========================================
   RIGHT SIDE — THEME ICON ONLY
========================================= */

.theme-toggle {

    justify-self: end;

    width: 46px;
    height: 46px;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 0;

    border-radius: 50%;

    background:
        rgba(16, 26, 45, 0.88);

    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    border:
        1px solid rgba(255, 255, 255, 0.13);

    color: #f8fafc;

    font-size: 20px;

    cursor: pointer;

    box-shadow:
        0 8px 25px rgba(0, 0, 0, 0.30);

    transition: 0.35s ease;
}


.theme-toggle:hover {

    transform: translateY(-3px) rotate(15deg);

    background:
        linear-gradient(
            135deg,
            #38bdf8,
            #818cf8
        );

    color: #07111f;

    border-color: transparent;

    box-shadow:
        0 12px 28px rgba(56, 189, 248, 0.25);
}


/* =========================================
   LIGHT MODE
========================================= */

body.light-theme .brand-name {
    color: #172033;
}


body.light-theme .k-logo {

    background:
        linear-gradient(
            135deg,
            #ffffff,
            #e8f1fb
        );

    border-color:
        rgba(2, 132, 199, 0.45);

    box-shadow:
        0 8px 25px rgba(2, 132, 199, 0.12);
}


body.light-theme .k-main {
    color: #172033;
}


body.light-theme .nav-island {

    background:
        rgba(255, 255, 255, 0.92);

    border-color:
        #dbe3ee;

    box-shadow:
        0 8px 25px rgba(15, 23, 42, 0.10);
}


body.light-theme .nav-links button {
    color: #475569;
}


body.light-theme .nav-links button:hover {
    color: #0284c7;
    background: #f0f9ff;
}


body.light-theme .nav-links button.active {

    color: white;

    background:
        linear-gradient(
            135deg,
            #0284c7,
            #6366f1
        );
}


body.light-theme .theme-toggle {

    background:
        rgba(255, 255, 255, 0.92);

    color: #172033;

    border-color: #dbe3ee;

    box-shadow:
        0 8px 25px rgba(15, 23, 42, 0.10);
}


/* =========================================
   MOBILE
========================================= */

@media (max-width: 950px) {

    nav {
        width: 96%;
        grid-template-columns: auto 1fr auto;
    }

    .brand-name {
        display: none;
    }

    .k-logo {
        width: 40px;
        height: 40px;
    }

    .nav-island {
        max-width: 100%;
        overflow-x: auto;
    }

    .nav-links {
        justify-content: flex-start;
    }

    .nav-links button {
        font-size: 10px;
        padding: 8px 10px;
    }

    .theme-toggle {
        width: 40px;
        height: 40px;
    }
}



/* REMOVE LONG OBLONG NAVIGATION BACKGROUND */

/* Dark mode */
body nav {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
}

/* Light mode */
body.light-theme nav {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
}




/* =========================================
   CERTIFICATES GALLERY
========================================= */

.certificate-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 25px;
    width: 100%;
    margin-top: 25px;
}

/* CERTIFICATE CARD */

.certificate-card {
    display: flex;
    flex-direction: column;
    min-width: 0;

    padding: 15px;

    background: rgba(16, 26, 45, 0.75);
    border: 1px solid rgba(56, 189, 248, 0.22);
    border-radius: 18px;

    text-decoration: none;
    color: #f8fafc;

    overflow: hidden;

    transition: all 0.35s ease;
}

.certificate-card:hover {
    transform: translateY(-7px);

    border-color: #38bdf8;

    box-shadow:
        0 15px 35px rgba(0, 0, 0, 0.3),
        0 0 20px rgba(56, 189, 248, 0.10);
}

/* IMAGE PREVIEW */

.certificate-preview {
    width: 100%;
    height: 230px;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 10px;

    background: rgba(0, 0, 0, 0.25);
    border-radius: 12px;

    overflow: hidden;
}

.certificate-preview img {
    width: 100%;
    height: 100%;

    object-fit: contain;

    transition: transform 0.4s ease;
}

.certificate-card:hover .certificate-preview img {
    transform: scale(1.04);
}

/* CERTIFICATE DETAILS */

.certificate-info {
    display: flex;
    flex-direction: column;
    gap: 15px;

    padding: 18px 5px 5px;
}

.certificate-info h3 {
    font-size: 15px;
    font-weight: 700;
    line-height: 1.5;

    color: #f8fafc;

    overflow-wrap: anywhere;
}

/* VIEW BUTTON */

.certificate-view {
    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 11px 15px;

    border-radius: 9px;

    background: rgba(56, 189, 248, 0.10);
    border: 1px solid rgba(56, 189, 248, 0.25);

    color: #38bdf8;

    font-size: 13px;
    font-weight: 700;

    transition: 0.3s ease;
}

.certificate-card:hover .certificate-view {
    background: linear-gradient(135deg, #38bdf8, #818cf8);
    color: #07111f;
}

/* EMPTY STATE */

.certificate-empty {
    grid-column: 1 / -1;

    min-height: 230px;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    text-align: center;

    padding: 30px;

    background: rgba(16, 26, 45, 0.65);
    border: 1px dashed rgba(56, 189, 248, 0.35);
    border-radius: 18px;
}

.certificate-empty .empty-icon {
    font-size: 38px;
    margin-bottom: 15px;
}

.certificate-empty h3 {
    color: #f8fafc;
    font-size: 20px;
    margin-bottom: 8px;
}

.certificate-empty p {
    color: #94a3b8;
    font-size: 14px;
}

/* LIGHT MODE */

body.light-theme .certificate-card {
    background: #ffffff;
    border-color: #dbe3ee;
    box-shadow: 0 5px 20px rgba(15, 23, 42, 0.05);
}

body.light-theme .certificate-info h3 {
    color: #172033;
}

body.light-theme .certificate-preview {
    background: #f1f5f9;
}

body.light-theme .certificate-empty {
    background: #ffffff;
    border-color: #cbd5e1;
}

body.light-theme .certificate-empty h3 {
    color: #172033;
}

/* RESPONSIVE */

@media (max-width: 1000px) {
    .certificate-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .certificate-grid {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .certificate-preview {
        height: 220px;
    }
}


/* CERTIFICATES SLIDE SCROLL */

.certificates-slide {
    height: 100vh;
    min-height: 100vh;

    overflow-y: auto !important;
    overflow-x: hidden !important;

    align-items: stretch;
    justify-content: flex-start;

    padding-top: 130px;
    padding-bottom: 60px;

    scroll-behavior: smooth;
}

/* Keep certificate content visible */

.certificates-slide .container {
    width: 100%;
    max-width: 1500px;

    margin: 0 auto;
    padding-bottom: 40px;
}

/* Custom scrollbar */

.certificates-slide::-webkit-scrollbar {
    width: 7px;
}

.certificates-slide::-webkit-scrollbar-track {
    background: transparent;
}

.certificates-slide::-webkit-scrollbar-thumb {
    background: linear-gradient(
        180deg,
        #38bdf8,
        #818cf8
    );

    border-radius: 10px;
}

.certificates-slide::-webkit-scrollbar-thumb:hover {
    background: #38bdf8;
}



/* =====================================
   RESUME & CERTIFICATES SCROLLING
===================================== */

.resume-slide,
.certificates-slide {
    height: 100vh;
    min-height: 100vh;

    overflow-y: auto !important;
    overflow-x: hidden !important;

    align-items: stretch;
    justify-content: flex-start;

    padding-top: 130px;
    padding-bottom: 60px;

    scroll-behavior: smooth;
}

/* SAME CONTENT WIDTH */

.resume-slide .container,
.certificates-slide .container {
    width: 100%;
    max-width: 1500px;

    margin: 0 auto;
    padding-bottom: 40px;
}

/* SAME SCROLLBAR */

.resume-slide::-webkit-scrollbar,
.certificates-slide::-webkit-scrollbar {
    width: 7px;
}

.resume-slide::-webkit-scrollbar-track,
.certificates-slide::-webkit-scrollbar-track {
    background: transparent;
}

.resume-slide::-webkit-scrollbar-thumb,
.certificates-slide::-webkit-scrollbar-thumb {
    background: linear-gradient(
        180deg,
        #38bdf8,
        #818cf8
    );

    border-radius: 10px;
}

.resume-slide::-webkit-scrollbar-thumb:hover,
.certificates-slide::-webkit-scrollbar-thumb:hover {
    background: #38bdf8;
}



/* ===== SPIDER-MAN CURSOR REVEAL ===== */

.profile-picture-frame {
    position: relative;
    overflow: hidden;
    cursor: crosshair;
}

/* ORIGINAL PROFILE PICTURE */
.profile-picture-frame .profile-original {
    position: relative;
    z-index: 1;
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;

    opacity: 1;
    transition: opacity 0.8s ease-in-out;
}

/* SPIDERMAN IMAGE */
.spider-reveal-image {
    position: absolute;
    inset: 0;
    z-index: 2;
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    transform: scale(1) translateY(-3px);
    transform-origin: center;
    display: block;
    pointer-events: none;

    opacity: 0;
    transition: opacity 0.8s ease-in-out;

    -webkit-mask-image: radial-gradient(
        circle 0px at var(--cursor-x, 50%) var(--cursor-y, 50%),
        black 0%,
        transparent 100%
    );

    mask-image: radial-gradient(
        circle 0px at var(--cursor-x, 50%) var(--cursor-y, 50%),
        black 0%,
        transparent 100%
    );
}

/* CURSOR REVEAL */
.profile-picture-frame.revealing .spider-reveal-image {
    opacity: 1;

    -webkit-mask-image: radial-gradient(
        circle 145px at var(--cursor-x, 50%) var(--cursor-y, 50%),
        black 0%,
        black 55%,
        transparent 100%
    );

    mask-image: radial-gradient(
        circle 145px at var(--cursor-x, 50%) var(--cursor-y, 50%),
        black 0%,
        black 55%,
        transparent 100%
    );
}

/* SHOW SPIDERMAN */
.profile-picture-frame.intro-show .profile-original {
    opacity: 0;
}

.profile-picture-frame.intro-show .spider-reveal-image {
    opacity: 1;
    display: block;
    -webkit-mask-image: none !important;
    mask-image: none !important;
}

/* CROSSFADE BACK TO ORIGINAL PROFILE */
.profile-picture-frame.intro-fade-out .profile-original {
    opacity: 1;
}

.profile-picture-frame.intro-fade-out .spider-reveal-image {
    opacity: 0;
    -webkit-mask-image: none !important;
    mask-image: none !important;
}

@media (hover: none) {
    .profile-picture-frame {
        cursor: default;
    }
}

    .spider-reveal-image {
        display: none;
    }
}


/* ===== AUTOMATIC SPIDER-MAN INTRO ===== */

.profile-picture-frame.intro-show .spider-reveal-image {
    display: block !important;

    opacity: 1 !important;

    -webkit-mask-image: none !important;
    mask-image: none !important;

    animation: spiderIntroFade 1.2s ease forwards;
}

@keyframes spiderIntroFade {
    0%, 75% {
        opacity: 1;
    }

    100% {
        opacity: 0;
    }
}



.project-cover {
    height: 180px;
    width: 100%;
    overflow: hidden;
    background: linear-gradient(135deg, #12304a, #25204a);
}

.project-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
}

.project-card:hover .project-cover img {
    transform: scale(1.06);
}




/* =================================
   PROJECT DETAILS BUTTON
================================= */

.details-btn {
    margin-top: 18px;
    padding: 11px 22px;
    border: 1px solid var(--blue);
    border-radius: 30px;
    background: transparent;
    color: var(--blue);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1px;
    cursor: pointer;
    transition: 0.3s ease;
}

.details-btn:hover {
    background: var(--blue);
    color: white;
    transform: translateY(-3px);
}

/* =================================
   PROJECT DETAILS POPUP
================================= */

.details-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 999999;
    background: rgba(0, 0, 0, 0.85);
    backdrop-filter: blur(12px);
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.details-overlay.active {
    display: flex;
}

.details-content {
    position: relative;
    width: 100%;
    max-width: 850px;
    max-height: 85vh;
    overflow-y: auto;
    padding: 35px;
    border-radius: 20px;
    background: var(--panel);
    color: var(--white);
    border: 1px solid rgba(255,255,255,0.12);
    animation: detailsAppear 0.3s ease;
}

/* SAME SCROLL STYLE AS RESUME & CERTIFICATES */

.details-content {
    scroll-behavior: smooth;
}

/* SAME SCROLLBAR */

.details-content::-webkit-scrollbar {
    width: 7px;
}

.details-content::-webkit-scrollbar-track {
    background: transparent;
}

.details-content::-webkit-scrollbar-thumb {
    background: linear-gradient(
        180deg,
        #38bdf8,
        #818cf8
    );

    border-radius: 10px;
}

.details-content::-webkit-scrollbar-thumb:hover {
    background: #38bdf8;
}

@keyframes detailsAppear {
    from {
        opacity: 0;
        transform: translateY(25px) scale(0.97);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.details-close {
    position: sticky;
    top: 0;
    float: right;
    width: 38px;
    height: 38px;
    border: none;
    border-radius: 50%;
    background: rgba(128,128,128,0.15);
    color: var(--white);
    font-size: 28px;
    cursor: pointer;
    z-index: 5;
}

.details-close:hover {
    background: #ef4444;
    color: white;
}

.details-content h2 {
    font-size: 32px;
    margin-bottom: 15px;
}

.details-content h3 {
    color: var(--blue);
    margin: 25px 0 10px;
}

.details-content p,
.details-content li {
    color: var(--muted);
    line-height: 1.8;
}

.details-content ul {
    padding-left: 22px;
}

/* PROJECT GALLERY */

.details-gallery {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin-top: 15px;
}

.details-gallery img {
    width: 100%;
    height: 230px;
    object-fit: cover;
    border-radius: 12px;
    border: 1px solid rgba(128,128,128,0.2);
    transition: transform 0.3s ease;
}

.details-gallery img:hover {
    transform: scale(1.03);
}

@media (max-width: 600px) {
    .details-content {
        padding: 22px;
    }

    .details-gallery {
        grid-template-columns: 1fr;
    }

    .details-gallery img {
        height: 200px;
    }

    .details-content h2 {
        font-size: 25px;
    }
}




/* =================================
   PREMIUM FULL-SCREEN PROJECT DETAILS
================================= */

.details-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 999999;

    justify-content: center;
    align-items: center;

    padding: 15px;

    background: rgba(2, 6, 18, 0.92);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
}

.details-overlay.active {
    display: flex;
}

.details-content {
    position: relative;

    width: 100%;
    max-width: 1300px;
    height: 96vh;
    max-height: 96vh;

    overflow-y: auto;
    overflow-x: hidden;

    padding: 55px 7% 65px;

    border-radius: 20px;

    background: var(--panel);
    color: var(--white);

    border: 1px solid rgba(56, 189, 248, 0.22);

    box-shadow:
        0 25px 80px rgba(0, 0, 0, 0.45),
        0 0 35px rgba(56, 189, 248, 0.08);

    animation: detailsAppear 0.4s cubic-bezier(.22,1,.36,1);
    scroll-behavior: smooth;
}

/* CUSTOM SCROLLBAR */

.details-content::-webkit-scrollbar {
    width: 7px;
}

.details-content::-webkit-scrollbar-track {
    background: transparent;
}

.details-content::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #38bdf8, #818cf8);
    border-radius: 10px;
}

/* ENTRANCE ANIMATION */

@keyframes detailsAppear {
    from {
        opacity: 0;
        transform: translateY(30px) scale(0.98);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* CLOSE BUTTON */

.details-close {
    position: sticky;
    top: 0;
    float: right;

    width: 46px;
    height: 46px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin-top: -35px;
    margin-right: -5%;

    border: 1px solid rgba(128,128,128,0.25);
    border-radius: 50%;

    background: rgba(128,128,128,0.16);
    color: var(--white);

    font-size: 30px;
    cursor: pointer;

    z-index: 10;
    transition: 0.3s ease;
}

.details-close:hover {
    background: #ef4444;
    color: white;
    transform: rotate(90deg);
}

/* PROJECT TEXT */

.details-content h2 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: clamp(32px, 4vw, 48px);
    font-weight: 800;
    letter-spacing: -1px;

    margin-bottom: 20px;
    color: var(--white);
}

.details-content h3 {
    font-size: 21px;
    font-weight: 700;

    color: var(--blue);
    margin: 35px 0 12px;
}

.details-content p,
.details-content li {
    color: var(--muted);
    font-size: 15px;
    line-height: 1.9;
}

.details-content ul {
    padding-left: 25px;
    margin-top: 10px;
}

.details-content li {
    padding-left: 5px;
    margin-bottom: 7px;
}

/* PROJECT GALLERY */

.details-gallery {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: 22px;
    margin-top: 22px;
}

.details-gallery img {
    width: 100%;
    height: 380px;

    display: block;

    object-fit: contain;

    padding: 8px;

    background: rgba(0, 0, 0, 0.22);

    border: 1px solid rgba(128,128,128,0.22);
    border-radius: 15px;

    transition:
        transform 0.35s ease,
        border-color 0.35s ease,
        box-shadow 0.35s ease;
}

.details-gallery img:hover {
    transform: translateY(-5px);
    border-color: var(--blue);

    box-shadow:
        0 12px 30px rgba(56, 189, 248, 0.12);
}

/* LIGHT THEME */

body.light-theme .details-overlay {
    background: rgba(15, 23, 42, 0.65);
}

body.light-theme .details-content {
    background: #ffffff;
    color: #172033;

    border-color: #dbe3ee;

    box-shadow: 0 25px 80px rgba(15, 23, 42, 0.22);
}

body.light-theme .details-content h2 {
    color: #172033;
}

body.light-theme .details-content h3 {
    color: #0284c7;
}

body.light-theme .details-content p,
body.light-theme .details-content li {
    color: #64748b;
}

body.light-theme .details-gallery img {
    background: #f1f5f9;
    border-color: #dbe3ee;
}

body.light-theme .details-close {
    background: #e2e8f0;
    color: #172033;
    border-color: #cbd5e1;
}

/* TABLET */

@media (max-width: 900px) {
    .details-content {
        padding: 50px 5% 55px;
    }

    .details-gallery img {
        height: 300px;
    }
}

/* MOBILE */

@media (max-width: 600px) {
    .details-overlay {
        padding: 7px;
    }

    .details-content {
        width: 100%;
        height: 98vh;
        max-height: 98vh;

        padding: 45px 20px 35px;
        border-radius: 14px;
    }

    .details-close {
        width: 40px;
        height: 40px;
        font-size: 25px;
        margin-top: -28px;
        margin-right: -8px;
    }

    .details-content h2 {
        font-size: 29px;
    }

    .details-content h3 {
        font-size: 18px;
        margin-top: 28px;
    }

    .details-content p,
    .details-content li {
        font-size: 13px;
    }

    .details-gallery {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .details-gallery img {
        height: auto;
        min-height: 200px;
        max-height: 350px;
    }
}




        /* THEME BUTTON ONLY: keep the Dynamic Island centered */
        .nav-island {
            position: relative;
        }

        .nav-island > .theme-toggle {
            position: absolute;
            left: calc(100% + 12px);
            top: 50%;
            transform: translateY(-50%);
            margin: 0;
            flex: 0 0 46px;
            z-index: 101;
        }

        @media (max-width: 950px) {
            .nav-island {
                overflow: visible;
            }

            .nav-island > .theme-toggle {
                left: calc(100% + 7px);
                width: 38px;
                height: 38px;
            }
        }

    

/* ===== HIRE ME FEATURE: RIGHT END OF NAV, ISLAND STAYS CENTERED ===== */
#hireMeBtn {
    grid-column: 3;
    justify-self: end;
    align-self: center;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 42px;
    padding: 0 18px;
    border: 1px solid rgba(56, 189, 248, 0.45);
    border-radius: 999px;
    background: linear-gradient(135deg, #38bdf8, #818cf8);
    color: #07111f;
    font: 700 13px 'Inter', sans-serif;
    white-space: nowrap;
    cursor: pointer;
    box-shadow: 0 8px 22px rgba(56, 189, 248, 0.18);
    transition: transform .25s ease, box-shadow .25s ease;
    z-index: 102;
}
#hireMeBtn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 26px rgba(56, 189, 248, 0.30);
}
#hireMeBtn span { font-size: 16px; }

.hire-me-overlay {
    position: fixed;
    inset: 0;
    z-index: 1000000;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(3, 8, 18, .78);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
}
.hire-me-overlay.active { display: flex; }
.hire-me-card {
    position: relative;
    width: min(100%, 520px);
    max-height: 90vh;
    overflow-y: auto;
    padding: 38px;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 26px;
    background: #101a2d;
    color: #f8fafc;
    box-shadow: 0 25px 80px rgba(0,0,0,.45);
    animation: hireMePop .28s ease both;
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: rgba(56, 189, 248, .55) transparent;
    scroll-behavior: smooth;
    overscroll-behavior: contain;
}
@keyframes hireMePop {
    from { opacity: 0; transform: translateY(12px) scale(.97); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
.hire-me-close {
    position: absolute;
    top: 17px;
    right: 18px;
    width: 38px;
    height: 38px;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 50%;
    background: rgba(255,255,255,.07);
    color: #f8fafc;
    font-size: 25px;
    cursor: pointer;
}
.hire-me-eyebrow {
    color: #38bdf8;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}

.hire-me-card h2 {
    margin: 10px 0 12px;
    font: 700 38px 'Space Grotesk', sans-serif;
}
.hire-me-card h2 span {
    background: linear-gradient(135deg, #38bdf8, #818cf8);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}
.hire-me-intro {
    margin: 0 0 24px;
    color: #94a3b8;
    font-size: 14px;
    line-height: 1.7;
}
.hire-me-contact-list { display: grid; gap: 10px; }
.hire-me-contact {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
    padding: 14px;
    border: 1px solid rgba(255,255,255,.09);
    border-radius: 15px;
    background: rgba(255,255,255,.035);
    color: inherit;
    text-decoration: none;
    transition: border-color .2s ease, background .2s ease, transform .2s ease;
}
.hire-me-contact:hover {
    border-color: rgba(56,189,248,.5);
    background: rgba(56,189,248,.07);
    transform: translateX(2px);
}
.hire-me-contact-icon {
    display: flex;
    flex: 0 0 38px;
    width: 38px;
    height: 38px;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: rgba(56,189,248,.12);
    color: #38bdf8;
    font-size: 18px;
    font-weight: 800;
}
.hire-me-contact > span:nth-child(2) { display: grid; gap: 4px; min-width: 0; }
.hire-me-contact small { color: #94a3b8; font-size: 11px; }
.hire-me-contact strong {
    overflow-wrap: anywhere;
    color: #f8fafc;
    font-size: 13px;
    font-weight: 600;
}
.hire-me-arrow { margin-left: auto; color: #38bdf8; }
.hire-me-note { margin: 18px 0 0; color: #64748b; font-size: 11px; line-height: 1.6; }

body.light-theme .hire-me-card { background: #fff; color: #172033; border-color: #dbe3ee; }
body.light-theme .hire-me-close { background: #e2e8f0; color: #172033; border-color: #cbd5e1; }
body.light-theme .hire-me-intro { color: #64748b; }
body.light-theme .hire-me-contact { background: #f8fafc; border-color: #e2e8f0; }
body.light-theme .hire-me-contact strong { color: #172033; }
body.light-theme .hire-me-contact small { color: #64748b; }
body.light-theme .hire-me-note { color: #64748b; }

@media (max-width: 950px) {
    #hireMeBtn { min-height: 38px; padding: 0 12px; font-size: 12px; }
    .hire-me-card { padding: 32px 24px; }
}
@media (max-width: 600px) {
    nav { grid-template-columns: 38px minmax(0, 1fr) auto !important; }
    .nav-island { max-width: calc(100vw - 150px); min-width: 0; }
    .nav-links { max-width: 100%; overflow-x: auto; scrollbar-width: none; }
    .nav-links::-webkit-scrollbar { display: none; }
    #hireMeBtn { padding: 0 9px; gap: 4px; font-size: 11px; }
    #hireMeBtn span { font-size: 13px; }
    .hire-me-overlay { padding: 10px; }
    .hire-me-card { width: 100%; max-height: 94vh; padding: 32px 18px 22px; border-radius: 20px; }
    .hire-me-card h2 { font-size: 32px; }
    .hire-me-contact { padding: 11px; gap: 10px; }
    .hire-me-contact strong { font-size: 12px; }
}


/* ===== HIRE ME MESSAGE FORM ===== */

.hire-me-form {
    display: grid;
    gap: 17px;
    margin-top: 25px;
}

.hire-me-field {
    display: grid;
    gap: 8px;
}

.hire-me-field label {
    color: #e2e8f0;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .3px;
}

.hire-me-field input,
.hire-me-field textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 13px 15px;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 12px;
    outline: none;
    background: rgba(255,255,255,.045);
    color: #f8fafc;
    font: 500 13px 'Inter', sans-serif;
    transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
}

.hire-me-field input {
    min-height: 46px;
}

.hire-me-field textarea {
    min-height: 125px;
    resize: vertical;
    line-height: 1.6;
}

.hire-me-field input::placeholder,
.hire-me-field textarea::placeholder {
    color: #64748b;
}

.hire-me-field input:focus,
.hire-me-field textarea:focus {
    border-color: #38bdf8;
    background: rgba(56,189,248,.055);
    box-shadow: 0 0 0 3px rgba(56,189,248,.10);
}

.hire-me-submit {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    min-height: 49px;
    margin-top: 3px;
    border: none;
    border-radius: 13px;
    background: linear-gradient(135deg, #38bdf8, #818cf8);
    color: #07111f;
    font: 800 13px 'Inter', sans-serif;
    cursor: pointer;
    box-shadow: 0 8px 22px rgba(56,189,248,.18);
    transition: transform .2s ease, box-shadow .2s ease;
}

.hire-me-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 11px 27px rgba(56,189,248,.28);
}

.hire-me-submit span {
    font-size: 15px;
}

.hire-me-success,
.hire-me-error {
    padding: 13px 15px;
    margin-top: 18px;
    border-radius: 11px;
    font-size: 12px;
    line-height: 1.5;
}

.hire-me-success {
    border: 1px solid rgba(34,197,94,.25);
    background: rgba(34,197,94,.09);
    color: #4ade80;
}

.hire-me-error {
    border: 1px solid rgba(248,113,113,.25);
    background: rgba(248,113,113,.09);
    color: #f87171;
}

.field-error {
    color: #f87171;
    font-size: 11px;
}

body.light-theme .hire-me-field label {
    color: #334155;
}

body.light-theme .hire-me-field input,
body.light-theme .hire-me-field textarea {
    background: #f8fafc;
    border-color: #dbe3ee;
    color: #172033;
}

body.light-theme .hire-me-field input::placeholder,
body.light-theme .hire-me-field textarea::placeholder {
    color: #94a3b8;
}

body.light-theme .hire-me-field input:focus,
body.light-theme .hire-me-field textarea:focus {
    border-color: #38bdf8;
    background: #fff;
}

@media (max-width: 600px) {
    .hire-me-form {
        gap: 14px;
        margin-top: 20px;
    }

    .hire-me-field input {
        min-height: 44px;
    }

    .hire-me-field textarea {
        min-height: 110px;
    }

    .hire-me-submit {
        min-height: 46px;
    }
}


/* =========================================
   PREMIUM BLUE & WHITE LIGHT THEME
   Modern Ice Blue / Sky Blue Aesthetic
========================================= */

body.light-theme {
    --bg: #eaf4ff;
    --panel: #fafdff;
    --blue: #0284c7;
    --purple: #6366f1;
    --green: #16a34a;
    --white: #172b45;
    --muted: #60758e;

    background: #eaf4ff;
    color: #172b45;
}

/* ===== MAIN BACKGROUND ===== */

body.light-theme .slide {
    background-color: #eaf4ff;
}

body.light-theme::before {
    opacity: 0.85;
    background:
        radial-gradient(
            circle at 10% 15%,
            rgba(56, 189, 248, 0.22),
            transparent 32%
        ),
        radial-gradient(
            circle at 90% 75%,
            rgba(99, 102, 241, 0.13),
            transparent 35%
        ),
        radial-gradient(
            circle at 50% 100%,
            rgba(14, 165, 233, 0.15),
            transparent 40%
        );
}

body.light-theme::after {
    opacity: 0.5;
    background: radial-gradient(
        circle,
        rgba(56, 189, 248, 0.16),
        rgba(99, 102, 241, 0.07) 45%,
        transparent 70%
    );
}

/* ===== BACKGROUND GLOW ===== */

body.light-theme .background-glow {
    background: #38bdf8;
    opacity: 0.17;
}

body.light-theme .background-glow.second {
    background: #818cf8;
    opacity: 0.12;
}

/* ===== NAVIGATION ===== */

body.light-theme .nav-island {
    background: rgba(239, 248, 255, 0.88);
    border: 1px solid rgba(56, 189, 248, 0.35);
    box-shadow:
        0 10px 35px rgba(2, 132, 199, 0.12),
        inset 0 1px 0 rgba(255,255,255,0.9);
}

body.light-theme .nav-links button {
    color: #526b85;
}

body.light-theme .nav-links button:hover {
    color: #0284c7;
    background: #dff2ff;
}

body.light-theme .nav-links button.active {
    background: linear-gradient(
        135deg,
        #38bdf8,
        #6366f1
    );
    color: white;
    box-shadow: 0 5px 18px rgba(2, 132, 199, 0.22);
}

/* ===== LOGO ===== */

body.light-theme .k-logo {
    background: linear-gradient(
        145deg,
        #dff4ff,
        #b9e5ff
    );
    border: 1px solid #7dd3fc;
    box-shadow: 0 8px 25px rgba(2, 132, 199, 0.18);
}

body.light-theme .k-main {
    color: #075985;
}

body.light-theme .brand-name {
    color: #173b60;
}

/* ===== THEME BUTTON ===== */

body.light-theme .theme-toggle {
    background: linear-gradient(
        145deg,
        #e0f2fe,
        #bfdbfe
    );
    color: #075985;
    border: 1px solid #93c5fd;
    box-shadow: 0 5px 18px rgba(2, 132, 199, 0.12);
}

/* ===== HEADINGS ===== */

body.light-theme .section-title {
    color: #173b60;
}

body.light-theme .section-title span,
body.light-theme .eyebrow {
    color: #0284c7;
}

body.light-theme .description {
    color: #60758e;
}

/* ===== HOME ===== */

body.light-theme .hero h1 {
    color: #173b60;
}

body.light-theme .hero h3 {
    color: #456582;
}

body.light-theme .hero-image {
    background: linear-gradient(
        145deg,
        #dff4ff,
        #b9dcfa,
        #dce8ff
    );
    border: 1px solid rgba(2, 132, 199, 0.4);
    box-shadow: 0 15px 50px rgba(2, 132, 199, 0.15);
}

body.light-theme .hero-image span {
    color: #075985;
}

body.light-theme .btn-outline {
    background: #f0f9ff;
    border: 1px solid #93c5fd;
    color: #075985;
}

/* ===== ABOUT CARDS ===== */

body.light-theme .info-card {
    background: linear-gradient(
        145deg,
        #ffffff,
        #edf7ff
    );
    border: 1px solid #c7e5fa;
    box-shadow: 0 8px 25px rgba(2, 132, 199, 0.07);
}

body.light-theme .info-card h3 {
    color: #173b60;
}

body.light-theme .info-card p {
    color: #60758e;
}

body.light-theme .info-card:hover {
    background: linear-gradient(
        145deg,
        #e0f2fe,
        #f0f9ff
    );
    border-color: #38bdf8;
    box-shadow: 0 12px 30px rgba(2, 132, 199, 0.14);
}

/* ===== SKILLS ===== */

body.light-theme .skill-card {
    background: linear-gradient(
        145deg,
        #ffffff,
        #edf7ff
    );
    border: 1px solid #c7e5fa;
    box-shadow: 0 8px 25px rgba(2, 132, 199, 0.07);
}

body.light-theme .skill-card h3 {
    color: #0284c7;
}

body.light-theme .skill-card p {
    color: #60758e;
}

body.light-theme .skill-card:hover {
    background: #e0f2fe;
    border-color: #38bdf8;
}

/* ===== PROJECTS ===== */

body.light-theme .project-card {
    background: linear-gradient(
        145deg,
        #ffffff,
        #edf7ff
    );
    border: 1px solid #c7e5fa;
    box-shadow: 0 8px 25px rgba(2, 132, 199, 0.07);
}

body.light-theme .project-card:hover {
    border-color: #38bdf8;
    box-shadow: 0 15px 35px rgba(2, 132, 199, 0.15);
}

body.light-theme .project-info h3 {
    color: #173b60;
}

body.light-theme .project-info p {
    color: #60758e;
}

body.light-theme .project-cover {
    background: linear-gradient(
        135deg,
        #075985,
        #2563eb,
        #6366f1
    );
}

/* ===== CERTIFICATES ===== */

body.light-theme .certificate-card {
    background: linear-gradient(
        145deg,
        #ffffff,
        #edf7ff
    );
    border: 1px solid #c7e5fa;
    box-shadow: 0 8px 25px rgba(2, 132, 199, 0.08);
}

body.light-theme .certificate-card:hover {
    background: #eaf6ff;
    border-color: #38bdf8;
}

body.light-theme .certificate-info h3 {
    color: #173b60;
}

body.light-theme .certificate-preview {
    background: linear-gradient(
        145deg,
        #dbeeff,
        #eff8ff
    );
    border: 1px solid #c7e5fa;
}

body.light-theme .certificate-view {
    background: #e0f2fe;
    border: 1px solid #bae6fd;
    color: #0369a1;
}

body.light-theme .certificate-empty {
    background: linear-gradient(
        145deg,
        #e0f2fe,
        #ffffff
    );
    border: 1px dashed #7dd3fc;
}

/* ===== PROFILE ===== */

body.light-theme .profile-slide {
    background:
        radial-gradient(
            ellipse at 15% 20%,
            #d1efff 0%,
            transparent 45%
        ),
        radial-gradient(
            ellipse at 85% 80%,
            #dce6ff 0%,
            transparent 45%
        ),
        linear-gradient(
            135deg,
            #eaf6ff,
            #dceeff
        );
}

body.light-theme .profile-name-track span {
    -webkit-text-stroke: 2px rgba(2, 132, 199, 0.7);
    text-shadow: 0 0 35px rgba(2, 132, 199, 0.2);
}

body.light-theme .profile-caption {
    color: #426582;
}

/* ===== STUDENT ID ===== */

body.light-theme .student-id-card {
    background: linear-gradient(
        145deg,
        #ffffff,
        #dff2ff,
        #e9eaff
    );
    border-color: #38bdf8;
    box-shadow:
        0 15px 40px rgba(2, 132, 199, 0.15),
        0 0 25px rgba(56, 189, 248, 0.15);
}

body.light-theme .id-header {
    background: linear-gradient(
        90deg,
        #38bdf8,
        #818cf8
    );
    color: #ffffff;
}

body.light-theme .id-details h3 {
    color: #173b60;
}

body.light-theme .id-details p {
    color: #526b85;
}

/* ===== RESUME ===== */

body.light-theme .resume-slide {
    background:
        radial-gradient(
            ellipse at 15% 25%,
            rgba(56, 189, 248, 0.22),
            transparent 38%
        ),
        radial-gradient(
            ellipse at 85% 75%,
            rgba(99, 102, 241, 0.15),
            transparent 38%
        ),
        linear-gradient(
            135deg,
            #eaf6ff,
            #e2edff
        );
}

body.light-theme .resume-heading h1 {
    color: #173b60;
}

body.light-theme .resume-heading p {
    color: #60758e;
}

body.light-theme .resume-image-frame {
    background: linear-gradient(
        145deg,
        #ffffff,
        #e0f2fe
    );
    border: 2px solid #7dd3fc;
    box-shadow:
        0 15px 45px rgba(2, 132, 199, 0.17),
        0 0 25px rgba(56, 189, 248, 0.10);
}

body.light-theme .resume-empty {
    background: linear-gradient(
        145deg,
        #ffffff,
        #e0f2fe
    );
    border-color: #bae6fd;
}

/* ===== SLIDE CONTROLS ===== */

body.light-theme .slide-controls {
    background: rgba(239, 248, 255, 0.93);
    border: 1px solid #bae6fd;
    box-shadow: 0 8px 28px rgba(2, 132, 199, 0.14);
}

body.light-theme .arrow {
    background: #e0f2fe;
    color: #075985;
    border-color: #bae6fd;
}

body.light-theme .arrow:hover {
    background: linear-gradient(
        135deg,
        #38bdf8,
        #6366f1
    );
    color: white;
}

body.light-theme .slide-count {
    color: #456582;
}

body.light-theme .progress {
    background: #c7e5fa;
}

/* ===== PROJECT DETAILS ===== */

body.light-theme .details-content {
    background: linear-gradient(
        145deg,
        #ffffff,
        #edf7ff
    );
    border-color: #bae6fd;
}

body.light-theme .details-content h2 {
    color: #173b60;
}

body.light-theme .details-content h3 {
    color: #0284c7;
}

body.light-theme .details-gallery img {
    background: #e0f2fe;
    border-color: #bae6fd;
}

/* ===== HIRE ME ===== */

body.light-theme .hire-me-card {
    background: linear-gradient(
        145deg,
        #ffffff,
        #eaf6ff,
        #eef0ff
    );
    border-color: #bae6fd;
    box-shadow: 0 25px 80px rgba(2, 132, 199, 0.18);
}

body.light-theme .hire-me-contact {
    background: linear-gradient(
        145deg,
        #ffffff,
        #edf7ff
    );
    border-color: #c7e5fa;
}

body.light-theme .hire-me-contact:hover {
    background: #e0f2fe;
    border-color: #38bdf8;
}

body.light-theme .hire-me-contact-icon {
    background: #dbefff;
    color: #0284c7;
}

/* ===== HIRE ME FORM ===== */

body.light-theme .hire-me-field label {
    color: #173b60;
}

body.light-theme .hire-me-field input,
body.light-theme .hire-me-field textarea {
    background: #f0f8ff;
    border: 1px solid #c7e5fa;
    color: #173b60;
}

body.light-theme .hire-me-field input:focus,
body.light-theme .hire-me-field textarea:focus {
    background: #ffffff;
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.13);
}

/* ===== BUTTONS ===== */

body.light-theme .details-btn {
    background: #e0f2fe;
    color: #0369a1;
    border-color: #7dd3fc;
}

body.light-theme .details-btn:hover {
    background: linear-gradient(
        135deg,
        #38bdf8,
        #6366f1
    );
    color: white;
}

/* ===== CUSTOM SCROLLBARS ===== */

body.light-theme .resume-slide::-webkit-scrollbar-thumb,
body.light-theme .certificates-slide::-webkit-scrollbar-thumb,
body.light-theme .details-content::-webkit-scrollbar-thumb {
    background: linear-gradient(
        180deg,
        #38bdf8,
        #6366f1
    );
}

/* ===== LOADING SCREEN ===== */

body.light-theme #loader {
    background: linear-gradient(
        135deg,
        #eaf6ff,
        #dbeafe,
        #eef2ff
    );
}

body.light-theme .loader-text {
    color: #075985;
}

body.light-theme .loader-bar {
    background: rgba(2, 132, 199, 0.08);
    border-color: rgba(2, 132, 199, 0.25);
}

/* ===== RESPONSIVE ===== */

@media (max-width: 700px) {
    body.light-theme .nav-island {
        background: rgba(239, 248, 255, 0.96);
    }
}


</style>
</head>

<body>

    <div class="background-glow"></div>
    <div class="background-glow second"></div>

    <nav>

    <!-- LEFT: LOGO + KING -->
    <div class="brand" onclick="goToSlide(0)">

        <div class="k-logo">
            <span class="k-main">K</span>
            <span class="k-accent"></span>
        </div>

        <div class="brand-name">
            <span>K</span>ing
        </div>

    </div>


    <!-- CENTER: DYNAMIC ISLAND -->
    <div class="nav-island">

        <ul class="nav-links">

            <li><button data-slide="1">Home</button></li>
            <li><button data-slide="2">About</button></li>
            <li><button data-slide="3">Skills</button></li>
            <li><button data-slide="4">Projects</button></li>
            <li><button data-slide="5">Resume</button></li>
            <li><button data-slide="6">Certificates</button></li>

        </ul>

        <!-- THEME BUTTON: VISUALLY OUTSIDE, NEXT TO CERTIFICATES -->
        <button
            type="button"
            id="themeToggle"
            class="theme-toggle"
            title="Change Theme"
        >
            ☀
        </button>

    </div>

    <!-- RIGHT END: HIRE ME BUTTON -->
    <button type="button" id="hireMeBtn" class="hire-me-button" aria-haspopup="dialog" aria-controls="hireMeOverlay">
        Hire Me <span aria-hidden="true">↗</span>
    </button>

</nav>


<!-- HIRE ME MESSAGE PANEL -->
<div class="hire-me-overlay" id="hireMeOverlay" aria-hidden="true">
    <section class="hire-me-card" role="dialog" aria-modal="true" aria-labelledby="hireMeTitle">

        <button type="button" class="hire-me-close" id="hireMeClose" aria-label="Close contact panel">×</button>

        <div class="hire-me-eyebrow">LET'S WORK TOGETHER</div>

        <h2 id="hireMeTitle">Send Me a <span>Message.</span></h2>

        <p class="hire-me-intro">
            Have a project or opportunity in mind? Feel free to send me a message. I'd love to hear from you!
        </p>

        <!-- SUCCESS MESSAGE -->
        @if(session('message_success'))
            <div class="hire-me-success">
                {{ session('message_success') }}
            </div>
        @endif

        <!-- VALIDATION ERRORS -->
        @if($errors->any())
            <div class="hire-me-error">
                Please check your information and try again.
            </div>
        @endif

        <!-- MESSAGE FORM -->
        <form action="{{ route('messages.store') }}" method="POST" class="hire-me-form">

            @csrf

            <div class="hire-me-field">
                <label for="visitorName">Your Name</label>
                <input
                    type="text"
                    id="visitorName"
                    name="name"
                    placeholder="Enter your name"
                    value="{{ old('name') }}"
                    maxlength="255"
                    required
                >
                @error('name')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="hire-me-field">
                <label for="visitorEmail">Email Address</label>
                <input
                    type="email"
                    id="visitorEmail"
                    name="email"
                    placeholder="you@example.com"
                    value="{{ old('email') }}"
                    maxlength="255"
                    required
                >
                @error('email')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="hire-me-field">
                <label for="visitorSubject">Subject</label>
                <input
                    type="text"
                    id="visitorSubject"
                    name="subject"
                    placeholder="What is your message about?"
                    value="{{ old('subject') }}"
                    maxlength="255"
                    required
                >
                @error('subject')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="hire-me-field">
                <label for="visitorMessage">Your Message</label>
                <textarea
                    id="visitorMessage"
                    name="message"
                    rows="5"
                    maxlength="5000"
                    placeholder="Write your message here..."
                    required
                >{{ old('message') }}</textarea>
                @error('message')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="hire-me-submit">
                Send Message <span aria-hidden="true">➤</span>
            </button>

        </form>

        <p class="hire-me-note">
            Your message will be sent directly to my portfolio inbox.
        </p>

    </section>
</div>

<main class="presentation">



<!-- PROFILE INTRO SLIDE -->

<section class="slide active profile-slide">

    <div class="container">

        <div class="profile-intro">

            <div class="profile-name">
                <div class="profile-name-track">
                    <span>KING VINCENT BALANQUIT  </span>
                    <span>KING VINCENT BALANQUIT  </span>
                </div>
            </div>

            
<div class="profile-picture-frame" id="profileReveal">

    @if($siteSetting && $siteSetting->profile_image_path)

        <img
            class="profile-original"
            src="{{ Storage::disk('s3')->url($siteSetting->profile_image_path) }}"
            alt="King Vincent Profile Picture"
        >

        <img
            class="spider-reveal-image"
            src="{{ asset('images/Animatedd.png') }}"
            alt=""
            aria-hidden="true"
        >

    @else

        <div class="profile-picture-placeholder">
            KV
        </div>

    @endif

</div>


        </div>

        <div class="profile-caption">
            COMPUTER ENGINEERING STUDENT
        </div>

    </div>

</section>


        <!-- HOME SLIDE -->

        <section class="slide">
            <div class="container hero">

                <div>
                    <div class="eyebrow">WELCOME TO MY PORTFOLIO</div>

                    <h1>
                        Hello, I'm<br>
                        <span>King Vincent</span>
                    </h1>

                    <h3 style="font-size:17px; margin-bottom:18px;">
                        Bachelor of Science in Computer Engineering 
                    </h3>

                    <p class="description">
                        Interested about technology, programming, and
                        creating innovative solutions through software
                        development. Welcome to my personal portfolio.
                    </p>

                    <div class="hero-buttons">
                        <button class="btn btn-primary" onclick="goToSlide(4)">
                            Explore My Projects →
                        </button>

                        <button class="btn btn-outline" onclick="goToSlide(2)">
                            About Me
                        </button>
                    </div>
                </div>

                
<div class="student-id-wrap">
    <div class="id-lace">
        <div class="lace-clip"></div>
    </div>

    <div class="student-id-card">
        <div class="id-header">
            <span>STUDENT IDENTIFICATION</span>
        </div>

        <div class="id-photo">
            @if($siteSetting && $siteSetting->profile_image_path)
                <img src="{{ Storage::disk('s3')->url($siteSetting->profile_image_path) }}"
                     alt="Student Picture">
            @else
                <span>KV</span>
            @endif
        </div>

        <div class="id-details">
            <h3>King Vincent P. Balanquit</h3>
            <p>BS Computer Engineering</p>
            <p>STI College Sta. Cruz, Laguna</p>
        </div>

        <div class="id-footer">
            STUDENT ID CARD
        </div>
    </div>
</div>


            </div>
        </section>

        <!-- ABOUT SLIDE -->

        <section class="slide">
            <div class="container about-grid">

                <div>
                    <div class="eyebrow">GET TO KNOW ME</div>

                    <h2 class="section-title">
                        About <span>Me.</span>
                    </h2>

                    <p class="description">
                        I am a fourth-year Bachelor of Science in Computer
                        Engineering student at STI College Sta. Cruz, Laguna.
                        I have an interest in software development,
                        programming, and database management.
                        <br><br>
                        I enjoy learning new technologies and developing
                        projects that improve my technical knowledge and
                        problem-solving skills.
                    </p>
                </div>

                <div class="about-cards">

                    <div class="info-card">
                        <div class="icon">🎓</div>
                        <h3>Education</h3>
                        <p>BS Computer Engineering<br>STI College Sta. Cruz</p>
                    </div>

                    <div class="info-card">
                        <div class="icon">💻</div>
                        <h3>Programming</h3>
                        <p>Java and Python programming</p>
                    </div>

                    <div class="info-card">
                        <div class="icon">🌐</div>
                        <h3>Web Development</h3>
                        <p>HTML, CSS and PHP</p>
                    </div>

                    <div class="info-card">
                        <div class="icon">🗄️</div>
                        <h3>Database</h3>
                        <p>MySQL database management</p>
                    </div>

                </div>

            </div>
        </section>

        
<!-- SKILLS SLIDE -->

<section class="slide">
    <div class="container">

        <div class="eyebrow">WHAT I CAN DO</div>

        <h2 class="section-title">
            My <span>Skills.</span>
        </h2>

        <p class="description">
            Technologies and tools I have experience working with.
        </p>

        <div class="skills-grid">

            <!-- JAVA -->
            <div class="skill-card">
                <div class="skill-icons">
                    <i class="devicon-java-plain colored skill-icon"></i>
                </div>
                <h3>Java</h3>
                <p>Fundamentals of object-oriented programming and application development.</p>
            </div>

            <!-- PYTHON -->
            <div class="skill-card">
                <div class="skill-icons">
                    <i class="devicon-python-plain colored skill-icon"></i>
                </div>
                <h3>Python</h3>
                <p>Programming, automation, and basic computer vision projects.</p>
            </div>

            <!-- HTML & CSS -->
            <div class="skill-card">
                <div class="skill-icons">
                    <i class="devicon-html5-plain colored skill-icon"></i>
                    <i class="devicon-css3-plain colored skill-icon"></i>
                </div>
                <h3>HTML & CSS</h3>
                <p>Creating structured and visually appealing web pages.</p>
            </div>

            <!-- JAVASCRIPT -->
            <div class="skill-card">
                <div class="skill-icons">
                    <i class="devicon-javascript-plain colored skill-icon"></i>
                </div>
                <h3>JavaScript</h3>
                <p>Basic interactive features and dynamic web experiences.</p>
            </div>

            <!-- PHP -->
            <div class="skill-card">
                <div class="skill-icons">
                    <i class="devicon-php-plain colored skill-icon"></i>
                </div>
                <h3>PHP</h3>
                <p>Server-side web development and backend fundamentals.</p>
            </div>

            <!-- MYSQL -->
            <div class="skill-card">
                <div class="skill-icons">
                    <i class="devicon-mysql-plain colored skill-icon"></i>
                </div>
                <h3>MySQL</h3>
                <p>Database creation, queries, and information management.</p>
            </div>

        </div>
    </div>
</section>

        
<!-- PROJECTS SLIDE -->

<section class="slide">
    <div class="container">

        <div class="eyebrow">MY RECENT WORK</div>

        <h2 class="section-title">
            Featured <span>Projects.</span>
        </h2>

        <div class="projects-grid">

            <!-- BOTEWIFI -->
            <div class="project-card">
                <div class="project-cover">
                    <img src="{{ asset('images/botewifi.png') }}" alt="BOTEWiFi Project">
                </div>

                <div class="project-info">
                    <h3>BOTEWiFi</h3>

                    <p>
                        A Raspberry Pi Based PET Bottles and
                        Tin Cans Collection System
                    </p>

                    <div class="tech">PYTHON · FLASK · YOLO · ROBOFLOW</div>

                    <button class="details-btn" onclick="showProjectDetails('botewifi')">
                        VIEW DETAILS <span>→</span>
                    </button>
                </div>
            </div>

            <!-- WEB DEVELOPMENT -->
            <div class="project-card">
                <div class="project-cover">
                    <img src="{{ asset('images/garfailed.png') }}" alt="Web Development Project">
                </div>

                <div class="project-info">
                    <h3>Web Development</h3>

                    <p>
                        An interactive Java-based virtual pet simulation game inspired by Garfield.
                    </p>

                    <div class="tech">JAVA</div>

                    <button class="details-btn" onclick="showProjectDetails('web')">
                        VIEW DETAILS <span>→</span>
                    </button>
                </div>
            </div>

            <!-- DATABASE SYSTEM -->
            <div class="project-card">
                <div class="project-cover">
                    <img src="{{ asset('images/database-project.png ') }}" alt="Database System Project">
                </div>

                <div class="project-info">
                    <h3>Point of Sale System</h3>

                    <p>
                        A Java-based POS application for managing orders, calculating prices, and generating receipts.
                    </p>

                    <div class="tech">JAVA</div>

                    <button class="details-btn" onclick="showProjectDetails('database')">
                        VIEW DETAILS <span>→</span>
                    </button>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- PROJECT DETAILS POPUP -->
<div class="details-overlay" id="projectDetailsOverlay">
    <div class="details-content">

        <button class="details-close" onclick="closeProjectDetails()">
            &times;
        </button>

        <div id="projectDetailsContent"></div>

    </div>
</div>

            <!-- RESUME SLIDE -->

<section class="slide resume-slide">

    <div class="resume-decoration one"></div>
    <div class="resume-decoration two"></div>

    <div class="resume-showcase">

        <div class="resume-heading">
            <div class="resume-subtitle">
                PROFESSIONAL PROFILE
            </div>

            <h1>
                MY <span>RESUME</span>
            </h1>

            <p>
                A closer look at my professional journey
            </p>
        </div>

        @if($resume)

            @php
                $resumeExtension = strtolower(
                    pathinfo($resume->file_path, PATHINFO_EXTENSION)
                );
            @endphp

            <div class="resume-image-frame">

                <div class="resume-image-inner">

                    @if($resumeExtension === 'pdf')

                        <canvas id="resumeCanvas"></canvas>

                        <div id="resumeLoading" class="resume-loading">
                            Loading resume...
                        </div>

                    @elseif(in_array($resumeExtension, ['png', 'jpg', 'jpeg', 'webp']))

                        <img
                            src="{{ Storage::disk('s3')->url($resume->file_path) }}"
                            alt="Resume of King Vincent"
                            class="resume-direct-image"
                        >

                    @else

                        <div class="resume-document-message">
                            <div style="font-size: 45px; margin-bottom: 15px;">
                                📄
                            </div>

                            <h2>RESUME DOCUMENT</h2>

                            <p>{{ $resume->original_name }}</p>

                            <p>
                                Download the file to view your resume.
                            </p>
                        </div>

                    @endif

                </div>

            </div>

            <a href="{{ route('resume.download') }}"
               class="btn btn-primary resume-download-btn">
                ↓ Download Resume
            </a>

            <div class="resume-footer">
                KING VINCENT P. BALANQUIT
                <span>✦</span>
                CURRICULUM VITAE
            </div>

            @if($resumeExtension === 'pdf')
                <div id="resumeError" class="resume-error" hidden>
                    Unable to display resume. Please use the Download Resume button.
                </div>
            @endif

        @else

            <div class="resume-empty">
                <h2>RESUME NOT AVAILABLE</h2>

                <p>
                    Please upload your resume through the
                    Admin Dashboard.
                </p>
            </div>

        @endif

    </div>

</section>

        <!-- CERTIFICATES SLIDE -->

<section class="slide certificates-slide">
    <div class="container">

        <div class="eyebrow">MY ACHIEVEMENTS</div>

        <h2 class="section-title">
            My <span>Certificates.</span>
        </h2>

        <p class="description">
            Training, seminars, and certifications I have completed.
        </p>
            


<div class="certificate-grid">

    @forelse($certificates as $certificate)

        <a
            href="{{ Storage::disk('s3')->url($certificate->file_path) }}"
            target="_blank"
            rel="noopener noreferrer"
            class="certificate-card"
        >

            <div class="certificate-preview">
                <img
                    src="{{ Storage::disk('s3')->url($certificate->file_path) }}"
                    alt="{{ $certificate->original_name }}"
                    loading="lazy"
                >
            </div>

            <div class="certificate-info">

                <h3>
                    {{ str_replace(
                        ['-', '_'],
                        ' ',
                        pathinfo($certificate->original_name, PATHINFO_FILENAME)
                    ) }}
                </h3>

                <span class="certificate-view">
                    View Certificate
                    <span>↗</span>
                </span>

            </div>

        </a>

    @empty

        <div class="certificate-empty">
            <div class="empty-icon">📜</div>
            <h3>No Certificates Yet</h3>
            <p>
                Certificates uploaded through the Admin Dashboard
                will appear here.
            </p>
        </div>


</div>


            @endforelse

        </div>

    </div>
</section>

    </main>

    <div class="progress">
    <div class="progress-bar" id="progressBar"></div>
    </div>


    <!-- SLIDE JAVASCRIPT -->

    <script>
        
        const slides = document.querySelectorAll('.slide');
        const navButtons = document.querySelectorAll('[data-slide]');
        const progressBar = document.getElementById('progressBar');

        let currentSlide = 0;
        let isAnimating = false;

        function goToSlide(index) {
            if (
                index < 0 ||
                index >= slides.length ||
                index === currentSlide ||
                isAnimating
            ) {
                return;
            }

            isAnimating = true;

            const previousSlide = currentSlide;
            const direction = index > previousSlide ? 1 : -1;

            slides[previousSlide].classList.remove('active');
            slides[previousSlide].classList.toggle(
                'exit-left',
                direction === 1
            );

            currentSlide = index;

            slides[currentSlide].classList.remove('exit-left');

            slides[currentSlide].style.transform =
                direction === 1
                    ? 'translateX(100px) scale(0.97)'
                    : 'translateX(-100px) scale(0.97)';

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    slides[currentSlide].classList.add('active');
                    slides[currentSlide].style.transform = '';
                });
            });

            navButtons.forEach(button => {
                button.classList.toggle(
                    'active',
                    Number(button.dataset.slide) === currentSlide
                );
            });

            if (progressBar) {
                progressBar.style.width =
                    ((currentSlide + 1) / slides.length * 100) + '%';
            }

            setTimeout(() => {
                slides[previousSlide].classList.remove('exit-left');
                isAnimating = false;
            }, 850);
        }

        navButtons.forEach(button => {
            button.addEventListener('click', () => {
                goToSlide(Number(button.dataset.slide));
            });
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'ArrowRight') {
                goToSlide(currentSlide + 1);
            }

            if (event.key === 'ArrowLeft') {
                goToSlide(currentSlide - 1);
            }
        });

    </script>

    <!-- PDF.JS: DISPLAY RESUME AS AN IMAGE -->

@if($resume && strtolower(pathinfo($resume->file_path, PATHINFO_EXTENSION)) === 'pdf')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', async function () {

            const canvas = document.getElementById('resumeCanvas');
            const loading = document.getElementById('resumeLoading');
            const errorMessage = document.getElementById('resumeError');

            if (!canvas || typeof pdfjsLib === 'undefined') {
                if (loading) {
                    loading.textContent = 'PDF viewer library could not be loaded.';
                }
                return;
            }

            pdfjsLib.GlobalWorkerOptions.workerSrc =
                'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

            const pdfUrl = @json(Storage::disk('s3')->url($resume->file_path));

            try {

                const pdf = await pdfjsLib.getDocument(pdfUrl).promise;

                const page = await pdf.getPage(1);

                const frame = canvas.parentElement;
                const availableWidth = frame.clientWidth - 20;
                const availableHeight = Math.max(400, window.innerHeight - 250);

                const originalViewport = page.getViewport({
                    scale: 1
                });

                const scale = Math.min(
                    availableWidth / originalViewport.width,
                    availableHeight / originalViewport.height
                );

                const viewport = page.getViewport({
                    scale: scale
                });

                const pixelRatio = Math.min(
                    window.devicePixelRatio || 1,
                    3
                );

                const context = canvas.getContext('2d');

                canvas.width = Math.floor(viewport.width * pixelRatio);
                canvas.height = Math.floor(viewport.height * pixelRatio);

                canvas.style.width = viewport.width + 'px';
                canvas.style.height = viewport.height + 'px';

                context.setTransform(
                    pixelRatio,
                    0,
                    0,
                    pixelRatio,
                    0,
                    0
                );

                await page.render({
                    canvasContext: context,
                    viewport: viewport
                }).promise;

                if (loading) {
                    loading.style.display = 'none';
                }

            } catch (error) {

                console.error('Resume rendering error:', error);

                if (loading) {
                    loading.style.display = 'none';
                }

                if (errorMessage) {
                    errorMessage.hidden = false;
                }
            }

        });
    </script>

@endif

<script>

// THEME TOGGLE
const themeToggle = document.getElementById('themeToggle');

// Load saved theme
if (localStorage.getItem('portfolioTheme') === 'light') {
    document.body.classList.add('light-theme');
    themeToggle.textContent = '☾';
}

themeToggle.addEventListener('click', function () {

    document.body.classList.toggle('light-theme');

    if (document.body.classList.contains('light-theme')) {

        themeToggle.textContent = '☾';
        localStorage.setItem('portfolioTheme', 'light');

    } else {

        themeToggle.textContent = '☀';
        localStorage.setItem('portfolioTheme', 'dark');
    }

});

</script>

<!-- LOADING SCREEN -->

<div id="loader">

    <div class="loader-logo">
        MY PORTFOLIO
    </div>

    <div class="loader-text">
        LOADING 
    </div>

    <div class="loader-bar">
        <div class="loader-progress"></div>
    </div>

</div>

<script>
   
window.addEventListener('load', function () {
    const loader = document.getElementById('loader');
    const profile = document.getElementById('profileReveal');

    setTimeout(function () {
        loader.classList.add('hide');

        setTimeout(function () {
            if (!profile) return;

            // Ipakita muna ang Spider-Man
            profile.classList.add('intro-show');

            // Maghintay ng 1.5 seconds bago magsimula ang crossfade
            setTimeout(function () {

                // Palitan ang Spider-Man ng original profile
                // gamit ang smooth crossfade
                profile.classList.replace('intro-show', 'intro-fade-out');

                // Tapusin ang transition pagkatapos ng 1.5 seconds
                setTimeout(function () {
                    profile.classList.remove('intro-fade-out');
                }, 800);

            }, 2000);

        }, 600);

    }, 3000);
});

</script>



/!* ===== SPIDER-MAN CURSOR REVEAL ===== */!

<script>
const profileReveal = document.getElementById('profileReveal');

if (profileReveal) {
    const spiderImage = profileReveal.querySelector(
        '.spider-reveal-image'
    );

    if (spiderImage) {

        profileReveal.addEventListener('pointermove', function(event) {
            const rect = profileReveal.getBoundingClientRect();

            const x = event.clientX - rect.left;
            const y = event.clientY - rect.top;

            profileReveal.style.setProperty(
                '--cursor-x',
                `${x}px`
            );

            profileReveal.style.setProperty(
                '--cursor-y',
                `${y}px`
            );

            profileReveal.classList.add('revealing');
        });

        profileReveal.addEventListener('pointerleave', function() {
            profileReveal.classList.remove('revealing');
        });

    }
}

</script>

<script>

const projectDetails = {

    botewifi: `
        <h2>BOTEWiFi</h2>

        <p>
            A Raspberry Pi-based PET Bottles and Tin Cans Collection
            System, Users can earn internet access by using PET Bottles
            or Tin Cans as an input.
        </p>

        <h3>Project Overview</h3>
        <p>
            BOTEWiFi combines object detection, weight measurement,
            and an automated sorting mechanism to identify and
            process recyclable materials. Users receive internet
            minutes as a reward for every accepted recyclable item.
        </p>

        <h3>Key Features</h3>
        <ul>
            <li>QR Code-based User Portal</li>
            <li>Plastic Bottle and Tin Can Detection</li>
            <li>Weight Verification</li>
            <li>Automated Sorting Mechanism</li>
            <li>Internet Minutes Reward System</li>
        </ul>

        <h3>Technologies Used</h3>
        <p>Python · Flask · Raspberry Pi · YOLO · Roboflow</p>

        <h3>Project Gallery</h3>
        <div class="details-gallery">
            <img src="{{ asset('images/botewifi-1.png') }}" alt="BOTEWiFi 1">
            <img src="{{ asset('images/botewifi-2.jpg') }}" alt="BOTEWiFi 2">
            <img src="{{ asset('images/botewifi-3.png') }}" alt="BOTEWiFi 3">
            <img src="{{ asset('images/botewifi-4.jpg') }}" alt="BOTEWiFi 4">
        </div>
    `,

    web: `
        <h2>GARFAILED</h2>

        <p>
            
        </p>

        <h3>Project Overview</h3>
        <p>
            Garfailed is a Java-based virtual pet simulation game inspired by Garfield.
            It allows users to interact with a virtual pet through activities such as sleeping,
            eating, bathing, and playing while monitoring its Happiness, Energy, and Hygiene levels. 
            The game features multiple environments, animated graphics, interactive buttons, and sound effects.
        </p>

        <h3>Key Features</h3>
        <ul>
            <li>Interactive Gameplay</li>
            <li>Status Monitoring System</li>
            <li>Multiple Environments</li>
            <li>Animated Graphics</li>
            <li>Sound Effects</li>
            <li>Storyline Introduction</li>
            <li>Activity-Based System</li>
        </ul>

        <h3>Technologies Used</h3>
        <p>Java</p>

        <h3>Project Gallery</h3>
        <div class="details-gallery">
            <img src="{{ asset('images/web-1.png') }}" alt="Website 1">
            <img src="{{ asset('images/web-2.png') }}" alt="Website 2">
            <img src="{{ asset('images/web-3.png') }}" alt="Website 3">
            <img src="{{ asset('images/web-4.png') }}" alt="Website 4">
        </div>
    `,

    database: `
        <h2>Point of Sale System</h2>

        <p>
            A database application focused on organizing
            and managing information.
        </p>

        <h3>Project Overview</h3>
        <p>
           A Java-based desktop application designed for a bakery shop to manage 
           product orders and calculate purchase totals. It features a graphical 
           user interface that allows users to select products, adjust quantities, 
           and generate receipts with automatically calculated prices.
        </p>

        <h3>Key Features</h3>
        <ul>
            <li>User Registration</li>
            <li>Product Ordering</li>
            <li>Quantity Management</li>
            <li>Automatic Price Calculation</li>
            <li>Receipt Generation</li>
            <li>New Order Function</li>
        </ul>

        <h3>Technologies Used</h3>
        <p>Java</p>

        <h3>Project Gallery</h3>
        <div class="details-gallery">
            <img src="{{ asset('images/database-1.png') }}" alt="Database 1">
            <img src="{{ asset('images/database-2.png') }}" alt="Database 2">
            <img src="{{ asset('images/database-3.png') }}" alt="Database 3">
            <img src="{{ asset('images/database-4.png') }}" alt="Database 4">
        </div>
    `
};

function showProjectDetails(project) {
    document.getElementById('projectDetailsContent').innerHTML =
        projectDetails[project];

    document.getElementById('projectDetailsOverlay')
        .classList.add('active');

    document.body.style.overflow = 'hidden';
}

function closeProjectDetails() {
    document.getElementById('projectDetailsOverlay')
        .classList.remove('active');

    document.body.style.overflow = '';
}

// Close when clicking outside the popup
document.getElementById('projectDetailsOverlay')
.addEventListener('click', function(event) {
    if (event.target === this) {
        closeProjectDetails();
    }
});

// Close using ESC key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeProjectDetails();
    }
});

</script>



<script>
// HIRE ME CONTACT PANEL
(function () {
    const openButton = document.getElementById('hireMeBtn');
    const overlay = document.getElementById('hireMeOverlay');
    const closeButton = document.getElementById('hireMeClose');
    if (!openButton || !overlay || !closeButton) return;

    function openHireMe() {
        overlay.classList.add('active');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        closeButton.focus();
    }

    function closeHireMe() {
        overlay.classList.remove('active');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        openButton.focus();
    }

    openButton.addEventListener('click', openHireMe);
    closeButton.addEventListener('click', closeHireMe);
    overlay.addEventListener('click', function (event) {
        if (event.target === overlay) closeHireMe();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && overlay.classList.contains('active')) {
            closeHireMe();
        }
    });
})();
</script>
</body>
</html>