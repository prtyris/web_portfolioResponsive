<?php
// Start session for form handling
session_start();

// Determine the page to display (default to 'home')
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// List of valid pages to prevent invalid includes
$valid_pages = ['home', 'hobbies', 'gallery', 'about', 'skills', 'contact'];

// Validate the page request
if (!in_array($page, $valid_pages)) {
    $page = 'home';
}

// Data for projects (updated to remove specified categories from family)
$projects = [
    "family-church" => [
        "category" => "family",
        "title" => "Sunday Family Time",
        "info" => "Tradition Since: Childhood | Location: Church",
        "descriptionShort" => "Spending Sundays at church together as a family, strengthening our faith and bond through shared worship and reflection.",
        "descriptionFull" => "Church has always been an important part of our family life. Sundays spent attending mass, joining church activities, and praying together not only deepen our faith but also bring us closer as a family. These moments of reflection and worship remind us of the values we share and the love that guides us through every season of life.",
        "image" => "church.jpg",
        "tags" => ["Faith", "Family", "Tradition"]
    ],
    "family-mall" => [
        "category" => "family",
        "title" => "Mall Bonding with Ate & Mama",
        "info" => "Since: 2018 | Location: Various Malls",
        "descriptionShort" => "A fun mall day spent with my two ates and my mother, enjoying food, shopping, and bonding moments together.",
        "descriptionFull" => "Our mall outings have always been a simple yet meaningful way to connect. This particular time, it was just me, my two ates, and Mama. We enjoyed strolling through shops, grabbing food, and sharing laughter along the way. Moments like these remind me that even the simplest family trips can create some of the warmest memories.",
        "image" => "mall.jpg",
        "tags" => ["Bonding", "Family Time", "Simple Joys"]
    ],
    "family-celebration" => [
        "category" => "family",
        "title" => "2nd Ate's Graduation",
        "info" => "Event: Graduation Day | Location: Venue Celebration",
        "descriptionShort" => "A proud milestone for my 2nd ate, celebrated with Papa and my 1st ate's daughter.",
        "descriptionFull" => "Although I wasn't there in person because I was out with friends, this graduation still stands as a very meaningful family memory. The picture captured my 2nd ate with Papa and my 1st ate's daughter, symbolizing the pride and love surrounding her achievement. Even from afar, I felt the happiness of the moment and the strength of our family's support for one another.",
        "image" => "dinner.jpg",
        "tags" => ["Graduation", "Milestone", "Family Pride"]
    ],
    "introduction-profile" => [
        "category" => "introduction",
        "title" => "My Journey Begins",
        "info" => "Name: Mariz Tejada Esparago | Age: 20 | Born: October 25, 2004",
        "descriptionShort" => "A glimpse into my personal journey, capturing who I am and what drives me.",
        "descriptionFull" => "This is where my story begins, a collection of moments that define my passions, dreams, and aspirations. From exploring new hobbies to cherishing family time, this introduction showcases the essence of who I am.",
        "image" => "intro.jpg",
        "tags" => ["Personal", "Journey", "Introduction"]
    ],
    "status-update" => [
        "category" => "status",
        "title" => "Relationship Status",
        "info" => "Taken | Since: April 27, 2024 | Still counting...",
        "descriptionShort" => "Happily taken and building memories together since April 27, 2024.",
        "descriptionFull" => "We have been together for 490 days and still counting. Each day has added laughter, lessons, and love to our story, and I'm excited for all the days still to come.",
        "image" => "status.jpg",
        "tags" => ["Reflection", "Goals", "Progress"]
    ],
    "drama-performance" => [
        "category" => "drama",
        "title" => "Drama Enthusiast",
        "info" => "Started: 2017 | Favorite: C-dramas",
        "descriptionShort" => "I love immersing myself in the world of dramas from C-dramas, K-dramas, to Thai dramas. Watching them has become one of my favorite ways to relax, feel inspired, and experience different stories and cultures.",
        "descriptionFull" => "Stepping onto the stage is where I feel alive. This performance was a highlight of my year, allowing me to connect with audiences through storytelling and emotion.",
        "image" => "drama.jpg",
        "tags" => ["Acting", "Theater", "Performance"]
    ],
    "him-moment" => [
        "category" => "him",
        "title" => "Special Moment with Him",
        "info" => "Event: Date Night | Location: Coastal Road",
        "descriptionShort" => "A cherished moment captured with my boyfriend by the sunset.",
        "descriptionFull" => "This moment by the coastal road, with the sunset painting the sky, captures the joy and connection we share. It's a reminder of the little moments that make our relationship special.",
        "image" => "him.png",
        "tags" => ["Romance", "Sunset", "Memories"]
    ],
    "music-guitar" => [
        "category" => "music",
        "title" => "His Guitar Melody",
        "info" => "Taken: A Special Moment",
        "descriptionShort" => "A treasured video of my boyfriend playing the electric guitar, a memory filled with music and love.",
        "descriptionFull" => "This video captures my boyfriend playing the electric guitar, a moment that means so much to me. It's not just about the music, but also about the way it reflects his passion and talent. Watching this reminds me of the joy and comfort his presence brings, making this simple performance a cherished memory in our love story.",
        "image" => "him.png",
        "tags" => ["Music", "Guitar", "Creativity"]
    ],
    "food-adventure" => [
        "category" => "food",
        "title" => "My Cooking Journey",
        "info" => "Started: 2020 | Passion: Cooking & Baking",
        "descriptionShort" => "Cooking is one of my greatest passions. Whether it's baking sweets, trying out new recipes, or simply making comfort food, I love exploring the art of food and flavors.",
        "descriptionFull" => "My journey in the kitchen began as simple curiosity but quickly grew into one of my deepest passions. I love experimenting with cooking and baking, discovering new recipes, and creating dishes that bring joy to myself and the people I love. From sweet treats fresh out of the oven to hearty meals that warm the soul, every dish feels like a new adventure. Exploring food is not just about taste—it's about creativity, love, and the memories made while sharing meals with others.",
        "image" => "cook.jpg",
        "tags" => ["Food", "Café", "Tasting"]
    ]
];

// Current project ID (default)
$currentProjectId = 'family-mall';

// Handle form submission for contact page
if ($page === 'contact' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_STRING);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

    if ($name && $email && $subject && $message) {
        $_SESSION['form_message'] = "Thank you for reaching out! I'll get back to you soon.";
        header("Location: index.php?page=contact");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PORTFOLIO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #b70c0c;
            --primary-hover: #e20b0b;
            --primary-active: #9a0a0a;
            --bg-color: #10060f;
            --text-color: #FFF;
            --gray-light: #d1d5db;
            --gray-dark: #4b5563;
        }
        
        body {
            background: var(--bg-color);
            color: var(--text-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            user-select: none;
            overflow-x: hidden;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        /* Navigation */
        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            position: relative;
        }
        
        .nav-logo {
            color: var(--primary-color);
            font-weight: 800;
            font-size: 1.25rem;
            cursor: pointer;
            z-index: 20;
        }
        
        .nav-menu {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }
        
        .nav-link {
            cursor: pointer;
            transition: color 0.3s;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .nav-link:hover,
        .nav-link.active {
            color: var(--primary-hover);
        }
        
        .mobile-menu-btn {
            display: none;
            flex-direction: column;
            justify-content: space-around;
            width: 2rem;
            height: 2rem;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 0;
            z-index: 20;
        }
        
        .mobile-menu-btn span {
            width: 2rem;
            height: 0.25rem;
            background: var(--primary-color);
            border-radius: 10px;
            transition: all 0.3s linear;
            position: relative;
            transform-origin: 1px;
        }
        
        /* Typography */
        h1, h2, h3 {
            font-weight: 700;
            text-transform: uppercase;
        }
        
        /* Buttons */
        .btn-red {
            background-color: var(--primary-color);
            padding: 0.5rem 1.5rem;
            border-radius: 9999px;
            font-weight: 600;
            transition: background-color 0.3s;
            user-select: none;
            cursor: pointer;
            border: none;
            color: white;
            text-transform: uppercase;
            font-size: 0.875rem;
            letter-spacing: 0.05em;
        }
        
        .btn-red:hover {
            background-color: var(--primary-hover);
        }
        
        .btn-red:active {
            background-color: var(--primary-active);
        }
        
        .category-btn {
            cursor: pointer;
            padding: 0.5rem 1rem;
            transition: all 0.3s;
            font-weight: 600;
            border-radius: 9999px;
            font-size: 0.75rem;
            background: transparent;
            color: var(--text-color);
            border: 1px solid transparent;
            margin: 0.25rem;
        }
        
        .category-btn.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .category-btn:hover {
            border-color: var(--primary-color);
        }
        
        /* Project Cards */
        .project-card {
            border: 2px solid transparent;
            border-radius: 0.5rem;
            overflow: hidden;
            cursor: pointer;
            transition: border-color 0.3s;
            flex: 0 0 auto;
            width: 12rem;
        }
        
        .project-card.active {
            border-color: var(--primary-hover);
        }
        
        .project-card img {
            width: 100%;
            height: 8rem;
            object-fit: cover;
        }
        
        /* Controls */
        .controls {
            user-select: none;
            cursor: pointer;
            font-size: 2rem;
            color: var(--primary-color);
            font-weight: 900;
            transition: color 0.3s;
        }
        
        .controls:hover {
            color: var(--primary-hover);
        }
        
        /* Toggle Switch */
        .toggle-switch {
            display: inline-flex;
            align-items: center;
            cursor: pointer;
            user-select: none;
        }
        
        .toggle-switch input {
            display: none;
        }
        
        .toggle-slider {
            width: 35px;
            height: 16px;
            background: var(--primary-color);
            border-radius: 9999px;
            position: relative;
            margin-right: 0.5rem;
            transition: background-color 0.3s;
            flex-shrink: 0;
        }
        
        .toggle-slider::before {
            content: "";
            position: absolute;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: var(--bg-color);
            top: 1px;
            left: 1px;
            transition: transform 0.3s;
        }
        
        .toggle-switch input:checked + .toggle-slider {
            background: var(--primary-hover);
        }
        
        .toggle-switch input:checked + .toggle-slider::before {
            transform: translateX(19px);
        }
        
        /* Sliders */
        .project-slider::-webkit-scrollbar {
            display: none;
        }
        
        .project-slider {
            -ms-overflow-style: none;
            scrollbar-width: none;
            scroll-behavior: smooth;
            overflow-x: auto;
            display: flex;
            gap: 1rem;
            padding: 0.5rem 0;
        }
        
        /* Effects */
        .fade-text-shadow {
            text-shadow: 0 0 5px #600000, 0 0 10px #600000, 0 0 20px var(--primary-color);
        }
        
        /* Pages */
        .page {
            display: none;
        }
        
        .page.active {
            display: block;
        }
        
        /* Cards */
        .profile-card {
            background: linear-gradient(135deg, #1a0a19 0%, #2d0a2d 100%);
            border: 1px solid var(--primary-color);
            border-radius: 1rem;
            padding: 1.5rem;
            margin: 1rem 0;
        }
        
        .trending-item, .portfolio-item {
            background: linear-gradient(135deg, rgba(183, 12, 12, 0.1) 0%, rgba(16, 6, 15, 0.8) 100%);
            border: 1px solid rgba(183, 12, 12, 0.3);
            border-radius: 0.5rem;
            padding: 1rem;
            margin: 0.5rem 0;
            transition: all 0.3s ease;
        }
        
        .trending-item:hover, .portfolio-item:hover {
            border-color: var(--primary-hover);
            background: linear-gradient(135deg, rgba(226, 11, 11, 0.2) 0%, rgba(16, 6, 15, 0.9) 100%);
        }
        
        .stats-card {
            background: linear-gradient(135deg, #2d0a2d 0%, #1a0a19 100%);
            border: 1px solid var(--primary-color);
            border-radius: 0.5rem;
            padding: 1.5rem;
            text-align: center;
        }
        
        /* Forms */
        .contact-form {
            background: linear-gradient(135deg, #1a0a19 0%, #2d0a2d 100%);
            border: 2px solid var(--primary-color);
            border-radius: 1rem;
            padding: 1.5rem;
            max-width: 100%;
            margin: 1rem auto;
        }
        
        .form-input {
            background: #2d0a2d;
            border: 1px solid var(--primary-color);
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            color: white;
            width: 100%;
            margin: 0.5rem 0;
            font-size: 1rem;
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--primary-hover);
            box-shadow: 0 0 10px rgba(226, 11, 11, 0.3);
        }
        
        /* Skill Bars */
        .skill-bar {
            background: #2d0a2d;
            height: 8px;
            border-radius: 4px;
            overflow: hidden;
            margin: 0.5rem 0;
        }
        
        .skill-progress {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-color), var(--primary-hover));
            border-radius: 4px;
            transition: width 2s ease;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }
            
            .mobile-menu-btn {
                display: flex;
            }
            
            .nav-menu {
                position: fixed;
                top: 0;
                right: -100%;
                height: 100vh;
                width: 70%;
                background: var(--bg-color);
                flex-direction: column;
                justify-content: center;
                align-items: center;
                transition: right 0.3s ease-in-out;
                z-index: 10;
                box-shadow: -5px 0 15px rgba(0, 0, 0, 0.5);
            }
            
            .nav-menu.active {
                right: 0;
            }
            
            .nav-link {
                font-size: 1.2rem;
                margin: 1rem 0;
            }
            
            .project-card {
                width: 10rem;
            }
            
            .project-card img {
                height: 7rem;
            }
            
            .category-buttons {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 0.5rem;
            }
            
            .category-btn {
                font-size: 0.7rem;
                padding: 0.4rem 0.8rem;
            }
            
            .flex-row-on-mobile {
                flex-direction: column;
            }
            
            .text-center-on-mobile {
                text-align: center;
            }
            
            .video-controls {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .video-controls .controls {
                font-size: 1.5rem;
                margin: 0 0.5rem;
            }
            
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
            
            .contact-form-container {
                flex-direction: column;
            }
            
            .contact-info, .contact-form-right {
                width: 100%;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .project-card {
                width: 8rem;
            }
            
            .project-card img {
                height: 6rem;
            }
            
            .category-btn {
                font-size: 0.6rem;
                padding: 0.3rem 0.6rem;
            }
            
            .btn-red {
                padding: 0.5rem 1rem;
                font-size: 0.75rem;
            }
            
            .gallery-grid {
                grid-template-columns: 1fr;
            }
            
            .profile-card {
                padding: 1rem;
            }
            
            .skill-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Mobile menu animation */
        .mobile-menu-btn.active span:nth-child(1) {
            transform: rotate(45deg);
        }
        
        .mobile-menu-btn.active span:nth-child(2) {
            opacity: 0;
            transform: translateX(20px);
        }
        
        .mobile-menu-btn.active span:nth-child(3) {
            transform: rotate(-45deg);
        }
        
        /* Overlay for mobile menu */
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 5;
        }
        
        .overlay.active {
            display: block;
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Overlay -->
    <div class="overlay" id="overlay"></div>

    <!-- Header -->
    <header class="bg-gradient-to-b from-black/70 to-black/90 py-4 mb-6">
        <div class="container nav-container">
            <div class="nav-logo" onclick="showPage('home')">PORTFOLIO</div>
            
            <button class="mobile-menu-btn" id="mobile-menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <ul class="nav-menu" id="nav-menu">
                <li><span id="nav-home" class="nav-link <?php echo $page === 'home' ? 'active' : ''; ?>" onclick="showPage('home')">Home</span></li>
                <li><span id="nav-hobbies" class="nav-link <?php echo $page === 'hobbies' ? 'active' : ''; ?>" onclick="showPage('hobbies')">Hobbies</span></li>
                <li><span id="nav-gallery" class="nav-link <?php echo $page === 'gallery' ? 'active' : ''; ?>" onclick="showPage('gallery')">Gallery</span></li>
                <li><span id="nav-about" class="nav-link <?php echo $page === 'about' ? 'active' : ''; ?>" onclick="showPage('about')">About</span></li>
                <li><span id="nav-skills" class="nav-link <?php echo $page === 'skills' ? 'active' : ''; ?>" onclick="showPage('skills')">Skills</span></li>
                <li><button class="btn-red px-5 py-1 uppercase font-bold" onclick="showPage('contact')">Contact</button></li>
            </ul>
        </div>
    </header>

    <!-- Home Page -->
    <?php if ($page === 'home'): ?>
        <div id="page-home" class="page active">
            <main class="container">
            <section aria-label="Personal introduction" class="mb-10 max-w-4xl mx-auto text-center-on-mobile">
                <div class="flex flex-col md:flex-row items-center md:items-start gap-6 mb-6">
                    <div class="w-32 h-32 md:w-40 md:h-40 bg-gradient-to-br from-red-700 to-red-900 rounded-full flex items-center justify-center overflow-hidden flex-shrink-0">
                    <img src="pfp.jpg" alt="Mariz Esparago" class="w-full h-full object-cover">
                </div>
                <div class="text-center md:text-left">
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-2 fade-text-shadow">MARIZ ESPARAGO <span class="text-white">(Dream Chaser)</span></h2>
                    <p class="text-gray-300 leading-relaxed text-base md:text-lg">
                        Welcome to my personal world! I'm someone who finds joy in drama, music, 
                        and the simple yet meaningful moments shared with family. 
                        I also love discovering new and exciting food experiences that make life even more flavorful. 
                        Join me as I journey through life's beautiful moments-capturing memories, embracing passions, 
                        and celebrating the little things that make each day special.
                    </p>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4 justify-center">
                <button class="btn-red" onclick="showPage('gallery')">View Gallery</button>
                <button class="btn-red" id="btn-readmore-intro">Learn More</button>
            </div>
        </section>

            <section id="categories" aria-label="Life categories" class="category-buttons flex flex-wrap justify-center mb-10 uppercase tracking-wide font-semibold select-none">
                <?php
                $categories = ['introduction', 'status', 'drama', 'music', 'family', 'food'];
                foreach ($categories as $cat) {
                    $active = $cat === 'family' ? 'active' : '';
                    echo "<button class=\"category-btn $active\" data-category=\"$cat\">" . ucfirst($cat) . "</button>";
                }
                ?>
            </section>

            <section class="flex flex-col sm:flex-row justify-between items-center border-t border-b border-red-800 py-2 mb-6 max-w-4xl mx-auto">
                <label class="toggle-switch text-red-600 font-bold uppercase text-sm tracking-wide select-none mb-2 sm:mb-0">
                    <input type="checkbox" id="featured-toggle" checked />
                    <span class="toggle-slider"></span>
                    FEATURED | FAMILY MOMENTS
                </label>
                <button class="text-sm text-red-600 font-semibold uppercase select-none mb-2 sm:mb-0" id="btn-select-all">Select All</button>
                <button aria-label="More options" class="text-red-600 font-semibold text-lg px-3 select-none" title="More options">⋮</button>
            </section>

            <section class="project-slider mb-14 max-w-5xl mx-auto" aria-label="Life moments slider">
                <?php
                $filteredProjects = array_filter($projects, fn($p) => $p['category'] === 'family');
                foreach ($filteredProjects as $projectId => $project) {
                    $active = $projectId === $currentProjectId ? 'active' : '';
                    $borderClass = $projectId === $currentProjectId ? 'border-red-700' : 'border-transparent';
                    echo "
                    <article class=\"project-card $active\" tabindex=\"0\" data-project=\"$projectId\" aria-label=\"{$project['title']} moment\">
                        <img src=\"{$project['image']}\" alt=\"{$project['title']} moment\" class=\"rounded-md shadow-lg border-2 $borderClass\" />
                    </article>";
                }
                ?>
            </section>

            <section aria-label="Life moment detailed info" class="bg-gradient-to-t from-black/80 via-black/70 to-transparent p-4 md:p-6 rounded-md max-w-5xl mx-auto mb-16">
                <div class="flex flex-col md:flex-row justify-between items-start gap-6">
                    <div class="max-w-xl flex-grow space-y-3">
                        <p class="uppercase tracking-wider text-sm text-red-700 font-semibold" id="detail-category"><?php echo strtoupper($projects[$currentProjectId]['category']); ?> MOMENT</p>
                        <h3 class="text-2xl md:text-3xl font-extrabold tracking-wider uppercase" id="detail-title"><?php echo $projects[$currentProjectId]['title']; ?></h3>
                        <p class="text-gray-400 font-semibold text-sm md:text-base" id="detail-info"><?php echo $projects[$currentProjectId]['info']; ?></p>
                        <h4 class="uppercase tracking-wide font-semibold text-red-700">Experience Overview</h4>
                        <p id="detail-description" class="text-gray-300 leading-relaxed text-sm md:text-base"><?php echo $projects[$currentProjectId]['descriptionShort']; ?></p>
                        <div class="flex flex-wrap gap-2 mt-4">
                            <?php foreach ($projects[$currentProjectId]['tags'] as $tag) {
                                echo "<span class=\"bg-red-700/20 text-red-300 px-2 py-1 rounded text-xs\">$tag</span>";
                            } ?>
                        </div>
                        <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4 mt-4">
                            <button class="btn-red" id="btn-view-project">View More</button>
                            <button class="text-gray-400 uppercase underline text-sm" id="btn-see-more">See More Moments</button>
                        </div>
                    </div>
                    <aside class="max-w-xs w-full flex flex-col items-center space-y-4 select-none mt-6 md:mt-0">
                        <span class="uppercase tracking-tight font-bold text-red-700 text-sm">MEMORY GALLERY</span>
                        <div class="relative w-full overflow-hidden rounded-md border-2 border-red-700 shadow-lg" aria-label="Memory gallery">
                            <video id="demoVideo" class="w-full h-40 md:h-48 object-cover bg-gradient-to-br from-red-900 to-black" controls autoplay muted playsinline>
                                <source src="guitar.mp4" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                            <div class="absolute inset-0 flex flex-wrap justify-center items-center gap-2 md:gap-4 bg-black/60 opacity-0 hover:opacity-100 transition-opacity video-controls" id="videoControls">
                                <button class="controls text-white text-xl md:text-2xl font-bold" aria-label="Previous" onclick="previousVideo()">‹</button>
                                <button class="controls text-white text-xl md:text-2xl font-bold" aria-label="Rewind" onclick="rewindVideo()">⏮</button>
                                <button class="controls text-white text-xl md:text-2xl font-bold" aria-label="Play/Pause" onclick="toggleVideo()" id="playPauseBtn">▶</button>
                                <button class="controls text-white text-xl md:text-2xl font-bold" aria-label="Forward" onclick="forwardVideo()">⏭</button>
                                <button class="controls text-white text-xl md:text-2xl font-bold" aria-label="Next" onclick="nextVideo()">›</button>
                                <button class="controls text-white text-xl md:text-2xl font-bold" aria-label="Fullscreen" onclick="toggleFullscreen()">⛶</button>
                            </div>
                        </div>
                        <label class="toggle-switch flex items-center gap-2 cursor-pointer text-sm">
                            <input type="checkbox" id="toggle-demo-sound" onchange="toggleSound()" />
                            <span class="toggle-slider"></span>
                            Sound
                        </label>
                    </aside>
                </div>
            </section>
        </main>
    </div>
    <?php endif; ?>

    <!-- Hobbies Page -->
    <?php if ($page === 'hobbies'): ?>
    <div id="page-hobbies" class="page active">
        <main class="container">
            <section class="mb-10">
                <h2 class="text-3xl md:text-4xl font-extrabold mb-6 fade-text-shadow text-center">MY HOBBIES & INTERESTS</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 max-w-6xl mx-auto">
                    <?php
                    $hobbies = [
                        [
                            'image' => 'movie.jpg',
                            'title' => 'DRAMA & MOVIES',
                            'description' => 'Passionate about watching dramas, exploring stories, and experiencing the magic of heartfelt performances.',
                            'button' => 'View Watch History'
                        ],
                        [
                            'image' => 'music.jpg',
                            'title' => 'MUSIC',
                            'description' => 'Music lover with a passion for acoustic melodies and soulful tunes.',
                            'button' => 'Music History'
                        ],
                        [
                            'image' => 'cook.jpg',
                            'title' => 'COOKING ADVENTURE',
                            'description' => 'I Love cooking and baking, exploring flavors, and creating delightful homemade experiences.',
                            'button' => 'Recipe Collection'
                        ],
                        [
                            'image' => 'fam.jpg',
                            'title' => 'FAMILY TIME',
                            'description' => 'Creating lasting memories through shared experiences and adventures.',
                            'button' => 'Family Album'
                        ],
                        [
                            'image' => 'photo.jpg',
                            'title' => 'TRAVEL & ADVENTURE',
                            'description' => 'Exploring new places and discovering beauty in every journey.',
                            'button' => 'Travel Stories'
                        ],
                        [
                            'image' => 'books.jpg',
                            'title' => 'READING & WRITING',
                            'description' => 'Book lover and aspiring writer with a passion for storytelling',
                            'button' => 'Pages & Stories'
                        ]
                    ];
                    foreach ($hobbies as $hobby) {
                        echo "
                        <div class=\"portfolio-item\">
                            <img src=\"{$hobby['image']}\" alt=\"{$hobby['title']}\" class=\"w-full h-48 md:h-64 object-cover rounded-md mb-4\">
                            <h3 class=\"text-lg md:text-xl font-bold text-red-700 mb-2\">{$hobby['title']}</h3>
                            <p class=\"text-gray-300 text-sm md:text-base\">{$hobby['description']}</p>
                            <button class=\"btn-red mt-4 text-sm md:text-base\">{$hobby['button']}</button>
                        </div>";
                    }
                    ?>
                </div>
            </section>
        </main>
    </div>
    <?php endif; ?>

    <!-- Gallery Page -->
    <?php if ($page === 'gallery'): ?>
    <div id="page-gallery" class="page active">
        <main class="container">
            <section class="mb-10">
                <h2 class="text-3xl md:text-4xl font-extrabold mb-6 fade-text-shadow text-center">PHOTOGRAPHY GALLERY</h2>
                <div class="gallery-container">
                    <div id="gallery-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 max-w-6xl mx-auto gallery-grid">
                        <?php
                        $gallery_items = [
                            [
                                'image' => 'art.jpg',
                                'title' => 'CAFE VIBES',
                                'description' => 'Captured inside a cozy café, showcasing the charm and warmth of the place.',
                                'button' => 'View Collection'
                            ],
                            [
                                'image' => 'museo.jpg',
                                'title' => 'MUSEUM PIECES',
                                'description' => 'A photo of a small statue and a painting of a house beside the sea taken inside the museo.',
                                'button' => 'Explore Museum'
                            ],
                            [
                                'image' => 'bat.jpg',
                                'title' => 'INSIDE THE MUSEUM',
                                'description' => 'Another shot taken in the museo, capturing artistic details up close.',
                                'button' => 'Museum Gallery'
                            ],
                            [
                                'image' => 'cloud.jpg',
                                'title' => 'CITY VIEWS',
                                'description' => 'A moment captured in the city, highlighting the scenery and urban skies.',
                                'button' => 'City Shots'
                            ],
                            [
                                'image' => 'pretty.jpg',
                                'title' => 'SUNSET AT THE COASTAL',
                                'description' => 'A beautiful sunset captured from the bridge, also known as the coastal road.',
                                'button' => 'Sunset Gallery'
                            ],
                            [
                                'image' => 'sky.jpg',
                                'title' => 'CITY SKY',
                                'description' => 'A photo of the city skyline with the calming hues of the sky.',
                                'button' => 'Sky Collection'
                            ],
                            [
                                'image' => 'set.jpg',
                                'title' => 'COASTAL SUNSET',
                                'description' => 'Another stunning sunset taken along the coastal road.',
                                'button' => 'Sunset Shots'
                            ],
                            [
                                'image' => 'moon.jpg',
                                'title' => 'SUNSET & HALF MOON',
                                'description' => 'Captured in the city: a breathtaking sunset with a half moon beside it.',
                                'button' => 'Moonlit Gallery'
                            ],
                            [
                                'image' => 'dark.jpg',
                                'title' => 'MOONLIT SKY',
                                'description' => 'A sky filled with deep blue tones, highlighted by a glowing moon.',
                                'button' => 'Night Sky'
                            ],
                            [
                                'image' => 'nat.jpg',
                                'title' => 'CAFE NATURE',
                                'description' => 'A peaceful spot in a café surrounded by lots of trees.',
                                'button' => 'Nature Cafe'
                            ],
                            [
                                'image' => 'nature.jpg',
                                'title' => 'LAKESIDE CAFE',
                                'description' => 'A serene café view with trees reflecting in the lake.',
                                'button' => 'Lake View'
                            ],
                            [
                                'image' => 'his.jpg',
                                'title' => 'ROAD TO CHURCH',
                                'description' => 'A tree-lined road near the church, taken during a family visit with my boyfriend.',
                                'button' => 'Church Journey'
                            ],
                            [
                                'image' => 'gala.jpg',
                                'title' => 'FAMILY PORTRAIT',
                                'description' => 'A picture of me with my mom and my two older sisters.',
                                'button' => 'Family Moments'
                            ],
                            [
                                'image' => 'his fam.jpg',
                                'title' => 'RESTAURANT MEMORIES',
                                'description' => 'Dinner with my boyfriend, his siblings, his kuya\'s wife, and their son.',
                                'button' => 'Family Dinner'
                            ],
                            [
                                'image' => 'podra.jpg',
                                'title' => 'WITH FAMILY',
                                'description' => 'A picture of me with my two older sisters and my father.',
                                'button' => 'Resto Shots'
                            ],
                            [
                                'image' => 'idol.jpg',
                                'title' => 'SUNSET ISLAND',
                                'description' => 'A portrait of my boyfriend with a bridge behind him, near a "Sunset Island" sign.',
                                'button' => 'Island Shot'
                            ],
                            [
                                'image' => 'flower.jpg',
                                'title' => 'FLOWER BEAUTY',
                                'description' => 'A flower I captured at the same place where I photographed him.',
                                'button' => 'Flower Collection'
                            ],
                            [
                                'image' => 'ngi.jpg',
                                'title' => 'BY HIS EYES',
                                'description' => 'A picture of me smiling by the lake, captured by my boyfriend near a wooden door.',
                                'button' => 'Captured Moments'
                            ],
                            [
                                'image' => 'cat.jpg',
                                'title' => 'TRIPLE CATS',
                                'description' => 'Three cats in different frames, captured at a cozy café.',
                                'button' => 'Cat Gallery'
                            ],
                            [
                                'image' => 'kyut.jpg',
                                'title' => 'FLOWER IN HAND',
                                'description' => 'A delicate flower I captured while holding it in my hand.',
                                'button' => 'Handheld Shot'
                            ],
                            [
                                'image' => 'tulip.jpg',
                                'title' => 'TULIP DESIGN',
                                'description' => 'A tulip-inspired design spotted inside a café.',
                                'button' => 'Tulip Shots'
                            ],
                            [
                                'image' => 'foods.jpg',
                                'title' => 'FOOD TIME',
                                'description' => 'Delicious dishes we shared with my sister and my boyfriend.',
                                'button' => 'Food Shots'
                            ],
                            [
                                'image' => 'cake.jpg',
                                'title' => 'OREO TIRAMISU',
                                'description' => 'A tiramisu cake with Oreo flavor and cute biscuit eyes design, captured at a café.',
                                'button' => 'Cake Gallery'
                            ],
                            [
                                'image' => 'foodie.jpg',
                                'title' => '8TH MONTH CELEBRATION',
                                'description' => 'Food from our samgyup dinner celebrating our 8th monthsary.',
                                'button' => 'Celebration Shots'
                            ],
                            [
                                'image' => 'nana.jpg',
                                'title' => 'CAFE DELIGHTS',
                                'description' => 'Food and drinks we enjoyed at a café.',
                                'button' => 'Cafe Treats'
                            ],
                            [
                                'image' => 'yummy.jpg',
                                'title' => 'BROWNIE BLISS',
                                'description' => 'A brownie topped with ice cream and a refreshing drink beside it.',
                                'button' => 'Dessert Shots'
                            ],
                            [
                                'image' => 'fav.jpg',
                                'title' => 'PASTA & SHRIMP',
                                'description' => 'A plate of pasta with shrimp and a quesadilla, captured in a café.',
                                'button' => 'Food Favorites'
                            ]
                        ];
                        foreach ($gallery_items as $item) {
                            echo "
                            <div class=\"portfolio-item\">
                                <img src=\"{$item['image']}\" alt=\"{$item['title']}\" class=\"w-full h-48 md:h-64 object-cover rounded-md mb-4\">
                                <h3 class=\"text-lg md:text-xl font-bold text-red-700 mb-2\">{$item['title']}</h3>
                                <p class=\"text-gray-300 text-sm md:text-base\">{$item['description']}</p>
                                <button class=\"btn-red mt-4 text-sm md:text-base\">{$item['button']}</button>
                            </div>";
                        }
                        ?>
                    </div>
                </div>
            </section>
        </main>
    </div>
    <?php endif; ?>

    <!-- About Page -->
    <?php if ($page === 'about'): ?>
    <div id="page-about" class="page active">
        <main class="container">
            <section class="mb-10">
                <h2 class="text-3xl md:text-4xl font-extrabold mb-6 fade-text-shadow text-center">ABOUT ME</h2>
                <div class="max-w-4xl mx-auto">
                    <div class="profile-card">
                        <div class="flex flex-col md:flex-row items-center gap-6">
                            <div class="w-24 h-24 md:w-32 md:h-32 bg-gradient-to-br from-red-700 to-red-900 rounded-full flex items-center justify-center overflow-hidden">
                                <img src="pfp.jpg" alt="Profile Picture" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 text-center md:text-left mt-4 md:mt-0">
                                <h3 class="text-xl md:text-2xl font-bold text-red-700 mb-2">MARIZ ESPARAGO</h3>
                                <p class="text-gray-300 mb-4 text-sm md:text-base">
                                    Dream chaser who finds joy in music, exploring new places, and capturing life's moments.
                                </p>
                                <button class="btn-red" onclick="showPage('contact')">Connect With Me</button>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 mt-8 stats-grid">
                        <div class="stats-card">
                            <h4 class="text-lg font-bold text-red-700 mb-2">PERFORMANCES</h4>
                            <p class="text-2xl md:text-3xl font-extrabold">25+</p>
                        </div>
                        <div class="stats-card">
                            <h4 class="text-lg font-bold text-red-700 mb-2">JOURNEYS</h4>
                            <p class="text-2xl md:text-3xl font-extrabold">30+</p>
                        </div>
                        <div class="stats-card">
                            <h4 class="text-lg font-bold text-red-700 mb-2">RECIPES MASTERED</h4>
                            <p class="text-2xl md:text-3xl font-extrabold">100+</p>
                        </div>
                    </div>
                    <div class="profile-card mt-8">
                        <h4 class="text-xl font-bold text-red-700 mb-4">BACKGROUND & EDUCATION</h4>
                        <div class="space-y-4 text-gray-300 text-sm md:text-base">
                            <div>
                                <h5 class="font-semibold text-white">3rd Year College Student</h5>
                                <p>Bachelor of Science in Computer Science</p>
                            </div>
                            <div>
                                <h5 class="font-semibold text-white">Dancer of the Year</h5>
                                <p>Elementary Recognition • 2015</p>
                            </div>
                            <div>
                                <h5 class="font-semibold text-white">4th Placer Journal Writer</h5>
                                <p>Division Journalism School Representative • 2015</p>
                            </div>
                        </div>
                    </div>
                    <div class="profile-card mt-8">
                        <h4 class="text-xl font-bold text-red-700 mb-4">PERSONAL PHILOSOPHY</h4>
                        <div class="text-gray-300 text-sm md:text-base">
                            <p>Life is about simple joys, meaningful connections, and capturing moments that turn into lasting memories.</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
    <?php endif; ?>

    <!-- Skills Page -->
    <?php if ($page === 'skills'): ?>
    <div id="page-skills" class="page active">
        <main class="container">
            <section class="mb-10">
                <h2 class="text-3xl md:text-4xl font-extrabold mb-6 fade-text-shadow text-center">PERSONAL SKILLS</h2>
                <div class="max-w-6xl mx-auto">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 skill-grid">
                        <div class="profile-card">
                            <h3 class="text-xl font-bold text-red-700 mb-6">PERFORMING ARTS</h3>
                            <div class="space-y-4">
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-white font-semibold text-sm md:text-base">Acting</span>
                                        <span class="text-red-300 text-sm md:text-base">95%</span>
                                    </div>
                                    <div class="skill-bar">
                                        <div class="skill-progress" style="width: 95%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-white font-semibold text-sm md:text-base">Broadcasting</span>
                                        <span class="text-red-300 text-sm md:text-base">80%</span>
                                    </div>
                                    <div class="skill-bar">
                                        <div class="skill-progress" style="width: 80%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="profile-card">
                            <h3 class="text-xl font-bold text-red-700 mb-6">MUSICAL ABILITIES</h3>
                            <div class="space-y-4">
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-white font-semibold text-sm md:text-base">Acoustic Guitar</span>
                                        <span class="text-red-300 text-sm md:text-base">75%</span>
                                    </div>
                                    <div class="skill-bar">
                                        <div class="skill-progress" style="width: 85%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-white font-semibold text-sm md:text-base">Songwriting</span>
                                        <span class="text-red-300 text-sm md:text-base">85%</span>
                                    </div>
                                    <div class="skill-bar">
                                        <div class="skill-progress" style="width: 75%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-white font-semibold text-sm md:text-base">Vocal Performance</span>
                                        <span class="text-red-300 text-sm md:text-base">70%</span>
                                    </div>
                                    <div class="skill-bar">
                                        <div class="skill-progress" style="width: 80%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-white font-semibold text-sm md:text-base">Music Theory</span>
                                        <span class="text-red-300 text-sm md:text-base">70%</span>
                                    </div>
                                    <div class="skill-bar">
                                        <div class="skill-progress" style="width: 70%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="profile-card">
                            <h3 class="text-xl font-bold text-red-700 mb-6">CULINARY SKILLS</h3>
                            <div class="space-y-4">
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-white font-semibold text-sm md:text-base">International Cuisine</span>
                                        <span class="text-red-300 text-sm md:text-base">85%</span>
                                    </div>
                                    <div class="skill-bar">
                                        <div class="skill-progress" style="width: 85%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-white font-semibold text-sm md:text-base">Baking & Pastries</span>
                                        <span class="text-red-300 text-sm md:text-base">85%</span>
                                    </div>
                                    <div class="skill-bar">
                                        <div class="skill-progress" style="width: 75%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-white font-semibold text-sm md:text-base">Recipe Development</span>
                                        <span class="text-red-300 text-sm md:text-base">90%</span>
                                    </div>
                                    <div class="skill-bar">
                                        <div class="skill-progress" style="width: 90%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-white font-semibold text-sm md:text-base">Food Presentation</span>
                                        <span class="text-red-300 text-sm md:text-base">80%</span>
                                    </div>
                                    <div class="skill-bar">
                                        <div class="skill-progress" style="width: 80%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="profile-card">
                            <h3 class="text-xl font-bold text-red-700 mb-6">CREATIVE & PERSONAL</h3>
                            <div class="space-y-4">
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-white font-semibold text-sm md:text-base">Photography</span>
                                        <span class="text-red-300 text-sm md:text-base">90%</span>
                                    </div>
                                    <div class="skill-bar">
                                        <div class="skill-progress" style="width: 75%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-white font-semibold text-sm md:text-base">Creative Writing</span>
                                        <span class="text-red-300 text-sm md:text-base">90%</span>
                                    </div>
                                    <div class="skill-bar">
                                        <div class="skill-progress" style="width: 85%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-white font-semibold text-sm md:text-base">Designing</span>
                                        <span class="text-red-300 text-sm md:text-base">95%</span>
                                    </div>
                                    <div class="skill-bar">
                                        <div class="skill-progress" style="width: 90%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-white font-semibold text-sm md:text-base">Storytelling</span>
                                        <span class="text-red-300 text-sm md:text-base">95%</span>
                                    </div>
                                    <div class="skill-bar">
                                        <div class="skill-progress" style="width: 95%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="profile-card mt-8">
                        <h3 class="text-xl font-bold text-red-700 mb-6 text-center">LANGUAGES</h3>
                        <div class="flex flex-wrap justify-center gap-3">
                            <span class="bg-red-700/20 text-red-300 px-3 py-2 rounded-full text-sm">English</span>
                            <span class="bg-red-700/20 text-red-300 px-3 py-2 rounded-full text-sm">Tagalog</span>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
    <?php endif; ?>

    <!-- Contact Page -->
    <?php
    // Add this to the top of your existing PHP code, after session_start()
    $contact_success_message = $contact_error_message = '';

    // Handle contact form submission
    if ($page === 'contact' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        // Sanitize input data
        $contact_name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
        $contact_company = filter_input(INPUT_POST, 'company', FILTER_SANITIZE_STRING);
        $contact_phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
        $contact_email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $contact_subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_STRING);
        $contact_message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

        // Basic validation
        if (empty($contact_name) || empty($contact_email) || empty($contact_subject) || empty($contact_message)) {
            $contact_error_message = "Please fill in all required fields.";
        } elseif (!filter_var($contact_email, FILTER_VALIDATE_EMAIL)) {
            $contact_error_message = "Invalid email format.";
        } else {
            // Here you can add code to handle form submission, e.g., send an email or save to a database
            // For this example, we'll just display a success message
            $contact_success_message = "Thank you, $contact_name! Your message has been sent successfully.";
            // Reset form fields after successful submission
            $contact_name = $contact_company = $contact_phone = $contact_email = $contact_subject = $contact_message = '';
        }
    }
    ?>

    <!-- Replace the existing Contact Page section with this updated version -->
    <?php if ($page === 'contact'): ?>
    <div id="page-contact" class="page active">
        <main class="container">
            <section class="mb-10">
                <h2 class="text-3xl md:text-4xl font-extrabold mb-6 fade-text-shadow text-center">GET IN TOUCH</h2>
                
                <!-- Contact Form and Info Container -->
                <div class="max-w-6xl mx-auto">
                    <div class="bg-gradient-to-b from-black/70 to-black/90 rounded-lg shadow-2xl border-2 border-red-800 flex flex-col lg:flex-row overflow-hidden contact-form-container">
                        
                        <!-- Left side: Contact Information -->
                        <div class="lg:w-2/5 bg-gradient-to-br from-red-900/20 to-black/80 p-6 md:p-8 lg:p-10 contact-info">
                            <h3 class="text-xl md:text-2xl font-bold text-red-700 mb-4 uppercase tracking-wide">
                                Let's Connect
                            </h3>
                            <p class="text-gray-300 mb-6 md:mb-8 leading-relaxed text-sm md:text-base">
                                Whether it's about projects, performances, music, or just to chat about life's beautiful moments—I'd love to hear from you!
                            </p>
                        
                            <div class="space-y-4 md:space-y-6">
                                <!-- Contact Info Items -->
                                <div class="flex items-start space-x-3 md:space-x-4">
                                    <div class="flex-shrink-0 w-10 h-10 md:w-12 md:h-12 rounded-full bg-red-700 text-white flex items-center justify-center">
                                        <i class="fas fa-map-marker-alt text-sm md:text-base"></i>
                                    </div>
                                    <div class="text-gray-300">
                                        <p class="font-bold text-white mb-1 text-sm md:text-base">Location</p>
                                        <p class="text-xs md:text-sm">Ecoland, Davao City</p>
                                        <p class="text-xs md:text-sm">Philippines</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start space-x-3 md:space-x-4">
                                    <div class="flex-shrink-0 w-10 h-10 md:w-12 md:h-12 rounded-full bg-red-700 text-white flex items-center justify-center">
                                        <i class="fas fa-envelope text-sm md:text-base"></i>
                                    </div>
                                    <div class="text-gray-300">
                                        <p class="font-bold text-white mb-1 text-sm md:text-base">Email Me</p>
                                        <p class="text-xs md:text-sm">marizworkjob@gmail.com</p>
                                        <p class="text-xs md:text-sm">For projects & inquiries</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start space-x-3 md:space-x-4">
                                    <div class="flex-shrink-0 w-10 h-10 md:w-12 md:h-12 rounded-full bg-red-700 text-white flex items-center justify-center">
                                        <i class="fas fa-phone-alt text-sm md:text-base"></i>
                                    </div>
                                    <div class="text-gray-300">
                                        <p class="font-bold text-white mb-1 text-sm md:text-base">Call Me</p>
                                        <p class="text-xs md:text-sm">+639 205 934 200</p>
                                        <p class="text-xs md:text-sm">Available: 10 AM - 6 PM</p>
                                    </div>
                                </div>
                            </div>
                            
                            <hr class="border-red-800 my-6 md:my-8"/>
                            
                            <div>
                                <p class="text-sm font-bold text-red-700 mb-3 md:mb-4 uppercase tracking-wide">
                                    Follow My Journey
                                </p>
                                <div class="flex space-x-2 md:space-x-3">
                                    <a aria-label="Instagram" class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-red-700 text-white flex items-center justify-center hover:bg-red-600 transition-colors" href="#">
                                        <i class="fab fa-instagram text-sm md:text-base"></i>
                                    </a>
                                    <a aria-label="YouTube" class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-red-700 text-white flex items-center justify-center hover:bg-red-600 transition-colors" href="#">
                                        <i class="fab fa-youtube text-sm md:text-base"></i>
                                    </a>
                                    <a aria-label="TikTok" class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-red-700 text-white flex items-center justify-center hover:bg-red-600 transition-colors" href="#">
                                        <i class="fab fa-tiktok text-sm md:text-base"></i>
                                    </a>
                                    <a aria-label="Facebook" class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-red-700 text-white flex items-center justify-center hover:bg-red-600 transition-colors" href="#">
                                        <i class="fab fa-facebook-f text-sm md:text-base"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Right side: Contact Form -->
                        <div class="lg:w-3/5 p-6 md:p-8 lg:p-10 contact-form-right">
                            <h3 class="text-xl md:text-2xl font-bold text-red-700 mb-4 md:mb-6 uppercase tracking-wide">
                                Send Me a Message
                            </h3>
                            
                            <!-- Success/Error Messages -->
                            <?php if ($contact_success_message): ?>
                                <div class="bg-green-900/20 border border-green-700 text-green-300 p-3 md:p-4 rounded-md mb-4 md:mb-6 text-sm md:text-base">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <?php echo htmlspecialchars($contact_success_message); ?>
                                </div>
                            <?php elseif ($contact_error_message): ?>
                                <div class="bg-red-900/20 border border-red-700 text-red-300 p-3 md:p-4 rounded-md mb-4 md:mb-6 text-sm md:text-base">
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    <?php echo htmlspecialchars($contact_error_message); ?>
                                </div>
                            <?php endif; ?>
                            
                            <form class="space-y-4 md:space-y-6" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>?page=contact">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-red-700 mb-2 uppercase tracking-wide" for="name">
                                            Name *
                                        </label>
                                        <input 
                                            class="w-full bg-black/50 border-2 border-red-800 rounded-md px-3 md:px-4 py-2 md:py-3 text-white placeholder-gray-400 focus:outline-none focus:border-red-600 focus:ring-2 focus:ring-red-600/20 transition-all text-sm md:text-base"
                                            id="name" 
                                            name="name" 
                                            placeholder="Your Name" 
                                            type="text" 
                                            value="<?php echo isset($contact_name) ? htmlspecialchars($contact_name) : ''; ?>"
                                            required
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-red-700 mb-2 uppercase tracking-wide" for="company">
                                            Organization
                                        </label>
                                        <input 
                                            class="w-full bg-black/50 border-2 border-red-800 rounded-md px-3 md:px-4 py-2 md:py-3 text-white placeholder-gray-400 focus:outline-none focus:border-red-600 focus:ring-2 focus:ring-red-600/20 transition-all text-sm md:text-base"
                                            id="company" 
                                            name="company" 
                                            placeholder="Company/Organization" 
                                            type="text" 
                                            value="<?php echo isset($contact_company) ? htmlspecialchars($contact_company) : ''; ?>"
                                        />
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-red-700 mb-2 uppercase tracking-wide" for="phone">
                                            Phone
                                        </label>
                                        <input 
                                            class="w-full bg-black/50 border-2 border-red-800 rounded-md px-3 md:px-4 py-2 md:py-3 text-white placeholder-gray-400 focus:outline-none focus:border-red-600 focus:ring-2 focus:ring-red-600/20 transition-all text-sm md:text-base"
                                            id="phone" 
                                            name="phone" 
                                            placeholder="Your Phone Number" 
                                            type="tel" 
                                            value="<?php echo isset($contact_phone) ? htmlspecialchars($contact_phone) : ''; ?>"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-red-700 mb-2 uppercase tracking-wide" for="email">
                                            Email *
                                        </label>
                                        <input 
                                            class="w-full bg-black/50 border-2 border-red-800 rounded-md px-3 md:px-4 py-2 md:py-3 text-white placeholder-gray-400 focus:outline-none focus:border-red-600 focus:ring-2 focus:ring-red-600/20 transition-all text-sm md:text-base"
                                            id="email" 
                                            name="email" 
                                            placeholder="your.email@example.com" 
                                            type="email" 
                                            value="<?php echo isset($contact_email) ? htmlspecialchars($contact_email) : ''; ?>"
                                            required
                                        />
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-bold text-red-700 mb-2 uppercase tracking-wide" for="subject">
                                        Subject *
                                    </label>
                                    <input 
                                        class="w-full bg-black/50 border-2 border-red-800 rounded-md px-3 md:px-4 py-2 md:py-3 text-white placeholder-gray-400 focus:outline-none focus:border-red-600 focus:ring-2 focus:ring-red-600/20 transition-all text-sm md:text-base"
                                        id="subject" 
                                        name="subject" 
                                        placeholder="Performance inquiry, collaboration, etc." 
                                        type="text" 
                                        value="<?php echo isset($contact_subject) ? htmlspecialchars($contact_subject) : ''; ?>"
                                        required
                                    />
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-bold text-red-700 mb-2 uppercase tracking-wide" for="message">
                                        Message *
                                    </label>
                                    <textarea 
                                        class="w-full bg-black/50 border-2 border-red-800 rounded-md px-3 md:px-4 py-2 md:py-3 text-white placeholder-gray-400 resize-none focus:outline-none focus:border-red-600 focus:ring-2 focus:ring-red-600/20 transition-all h-32 text-sm md:text-base"
                                        id="message" 
                                        name="message" 
                                        placeholder="Tell me what's on your mind..." 
                                        rows="5"
                                        required
                                    ><?php echo isset($contact_message) ? htmlspecialchars($contact_message) : ''; ?></textarea>
                                </div>
                                
                                <button 
                                    class="w-full btn-red py-3 md:py-4 text-base md:text-lg font-bold uppercase tracking-wide hover:bg-red-600 transition-all transform hover:scale-[1.02]"
                                    type="submit"
                                >
                                    <i class="fas fa-paper-plane mr-2"></i>
                                    Send Message
                                </button>
                            </form>
                            
                            <div class="mt-6 md:mt-8 pt-4 md:pt-6 border-t border-red-800">
                                <p class="text-center text-gray-400 text-xs md:text-sm">
                                    I typically respond within 24 hours. Looking forward to connecting with you!
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Stats/Contact Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 mt-8 md:mt-12 stats-grid">
                        <div class="stats-card hover:border-red-600 transition-all">
                            <div class="text-red-700 text-3xl md:text-4xl mb-3">📧</div>
                            <h4 class="text-base md:text-lg font-bold text-red-700 mb-2 uppercase">Email Response</h4>
                            <p class="text-gray-300 text-xs md:text-sm">Within 24 hours</p>
                        </div>
                        <div class="stats-card hover:border-red-600 transition-all">
                            <div class="text-red-700 text-3xl md:text-4xl mb-3">🎭</div>
                            <h4 class="text-base md:text-lg font-bold text-red-700 mb-2 uppercase">Collaboration</h4>
                            <p class="text-gray-300 text-xs md:text-sm">Open to new projects</p>
                        </div>
                        <div class="stats-card hover:border-red-600 transition-all">
                            <div class="text-red-700 text-3xl md:text-4xl mb-3">🤝</div>
                            <h4 class="text-base md:text-lg font-bold text-red-700 mb-2 uppercase">Availability</h4>
                            <p class="text-gray-300 text-xs md:text-sm">Currently open for project inquiries</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="border-t border-red-800 py-6 md:py-8 mt-10 md:mt-16">
        <div class="container">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 md:gap-6 text-sm text-gray-400">
                <div class="flex items-center space-x-2 md:space-x-3">
                    <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-red-800 flex items-center justify-center">
                        <span class="text-white font-bold text-xs md:text-sm">ME</span>
                    </div>
                    <span class="font-semibold text-sm md:text-base">LIFE ENTHUSIAST PORTFOLIO</span>
                </div>
                <div class="text-center text-xs md:text-sm">
                    <span>&copy; 2025 Mariz Esparago | All Rights Reserved</span>
                </div>
                <div class="flex items-center space-x-2 md:space-x-4 flex-wrap justify-center">
                    <a href="#" onclick="showPage('home')" class="text-gray-400 hover:text-red-700 transition-colors text-xs md:text-sm">Home</a>
                    <a href="#" onclick="showPage('hobbies')" class="text-gray-400 hover:text-red-700 transition-colors text-xs md:text-sm">Hobbies</a>
                    <a href="#" onclick="showPage('gallery')" class="text-gray-400 hover:text-red-700 transition-colors text-xs md:text-sm">Gallery</a>
                    <a href="#" onclick="showPage('about')" class="text-gray-400 hover:text-red-700 transition-colors text-xs md:text-sm">About</a>
                    <a href="#" onclick="showPage('contact')" class="text-gray-400 hover:text-red-700 transition-colors text-xs md:text-sm">Contact</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu functionality
        const mobileMenuBtn = document.getElementById('mobile-menu-toggle');
        const navMenu = document.getElementById('nav-menu');
        const overlay = document.getElementById('overlay');
        
        function toggleMobileMenu() {
            mobileMenuBtn.classList.toggle('active');
            navMenu.classList.toggle('active');
            overlay.classList.toggle('active');
            document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
        }
        
        mobileMenuBtn.addEventListener('click', toggleMobileMenu);
        overlay.addEventListener('click', toggleMobileMenu);
        
        // Close mobile menu when clicking on nav links
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (navMenu.classList.contains('active')) {
                    toggleMobileMenu();
                }
            });
        });

        // Pass PHP projects data to JavaScript
        const projects = <?php echo json_encode($projects); ?>;

        // Page navigation functionality
        let currentPage = '<?php echo $page; ?>';

        window.showPage = function(pageId) {
            window.location.href = `index.php?page=${pageId}`;
        };

        // Project functionality
        const categoryButtons = document.querySelectorAll('.category-btn');
        const detailCategory = document.getElementById('detail-category');
        const detailTitle = document.getElementById('detail-title');
        const detailInfo = document.getElementById('detail-info');
        const detailDescription = document.getElementById('detail-description');
        const btnReadMoreIntro = document.getElementById('btn-readmore-intro');
        const btnViewProject = document.getElementById('btn-view-project');
        const btnSeeMore = document.getElementById('btn-see-more');
        const featuredToggle = document.getElementById('featured-toggle');
        const btnSelectAll = document.getElementById('btn-select-all');

        let currentProjectId = '<?php echo $currentProjectId; ?>';

        // Get all project IDs by category
        function getProjectsByCategory(category) {
            return Object.keys(projects).filter(projectId => projects[projectId].category === category);
        }

        // Update project slider based on selected category
        function updateProjectSlider(selectedCategory) {
            const projectSlider = document.querySelector('.project-slider');
            if (!projectSlider) return;

            let projectsToShow = getProjectsByCategory(selectedCategory);

            projectSlider.innerHTML = '';
            projectsToShow.forEach((projectId, index) => {
                const project = projects[projectId];
                const isActive = projectId === currentProjectId ? 'active' : '';
                const borderClass = projectId === currentProjectId ? 'border-red-700' : 'border-transparent';
                
                const projectCard = document.createElement('article');
                projectCard.className = `project-card ${isActive}`;
                projectCard.tabIndex = 0;
                projectCard.dataset.project = projectId;
                projectCard.setAttribute('aria-label', `${project.title} moment`);
                
                projectCard.innerHTML = `
                    <img src="${project.image}" 
                         alt="${project.title} moment" 
                         class="rounded-md shadow-lg border-2 ${borderClass}" />
                `;
                
                projectCard.addEventListener('click', () => displayProjectInfo(projectId));
                projectCard.addEventListener('keydown', e => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        displayProjectInfo(projectId);
                    }
                });
                
                projectSlider.appendChild(projectCard);
            });

            if (projectsToShow.length > 0) {
                displayProjectInfo(projectsToShow[0]);
            }

            const toggleLabel = featuredToggle?.parentElement;
            if (toggleLabel) {
                const textNodes = Array.from(toggleLabel.childNodes).filter(node => node.nodeType === 3);
                if (textNodes.length > 0) {
                    textNodes[textNodes.length - 1].textContent = ` FEATURED | ${selectedCategory.toUpperCase()} MOMENTS`;
                }
            }
        }

        // Display function for project detail info
        function displayProjectInfo(projectId) {
            const project = projects[projectId];
            if (!project) return;
            
            let categoryDisplay = project.category.toUpperCase();
            
            detailCategory.textContent = `${categoryDisplay} MOMENT`;
            detailTitle.textContent = project.title;
            detailInfo.textContent = project.info;
            detailDescription.textContent = project.descriptionShort;
            
            const techContainer = detailDescription.parentElement.querySelector('.flex.space-x-2');
            if (techContainer && project.tags) {
                techContainer.innerHTML = '';
                project.tags.forEach(tag => {
                    const tagElement = document.createElement('span');
                    tagElement.className = 'bg-red-700/20 text-red-300 px-2 py-1 rounded text-xs';
                    tagElement.textContent = tag;
                    techContainer.appendChild(tagElement);
                });
            }
            
            currentProjectId = projectId;

            const projectCards = document.querySelectorAll('.project-card');
            projectCards.forEach(card => {
                if (card.dataset.project === projectId) {
                    card.classList.add('active');
                    card.querySelector('img').classList.add('border-red-700');
                    card.querySelector('img').classList.remove('border-transparent');
                } else {
                    card.classList.remove('active');
                    card.querySelector('img').classList.remove('border-red-700');
                    card.querySelector('img').classList.add('border-transparent');
                }
            });
        }

        // Category button functionality
        if (categoryButtons.length > 0) {
            categoryButtons.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    categoryButtons.forEach(b => b.classList.remove('active'));
                    e.currentTarget.classList.add('active');
                    const selectedCategory = e.currentTarget.dataset.category;
                    updateProjectSlider(selectedCategory);
                });
            });
        }

        // Button event listeners
        if (btnReadMoreIntro) {
            btnReadMoreIntro.addEventListener('click', () => {
                alert("Welcome to my world! I'm Mariz, a passionate individual who believes life is meant to be lived fully. Whether I'm exploring dramas, playing music, cooking up a storm in the kitchen, or simply enjoying quality time with family, I find joy in every moment. My journey has taught me that the most beautiful experiences come from authentic connections, creative expression, and the courage to pursue what makes your heart sing.");
            });
        }

        if (btnViewProject) {
            btnViewProject.addEventListener('click', () => {
                const project = projects[currentProjectId];
                if (!project) return;
                alert(`View More: "${project.title}"\n\n${project.descriptionFull}\n\nTags: ${project.tags.join(', ')}`);
            });
        }

        if (btnSeeMore) {
            btnSeeMore.addEventListener('click', () => {
                showPage('hobbies');
            });
        }

        if (featuredToggle) {
            featuredToggle.addEventListener('change', e => {
                const isChecked = e.target.checked;
                const projectCards = document.querySelectorAll('.project-card');
                projectCards.forEach(card => {
                    if (isChecked) {
                        card.classList.add('active');
                        card.querySelector('img').classList.add('border-red-700');
                        card.querySelector('img').classList.remove('border-transparent');
                    } else {
                        if (card.dataset.project !== currentProjectId) {
                            card.classList.remove('active');
                            card.querySelector('img').classList.remove('border-red-700');
                            card.querySelector('img').classList.add('border-transparent');
                        }
                    }
                });
            });
        }

        if (btnSelectAll) {
            btnSelectAll.addEventListener('click', () => {
                const projectCards = document.querySelectorAll('.project-card');
                const anyInactive = Array.from(projectCards).some(card => !card.classList.contains('active'));
                projectCards.forEach(card => {
                    if (anyInactive) {
                        card.classList.add('active');
                        card.querySelector('img').classList.add('border-red-700');
                        card.querySelector('img').classList.remove('border-transparent');
                    } else {
                        if (card.dataset.project !== currentProjectId) {
                            card.classList.remove('active');
                            card.querySelector('img').classList.remove('border-red-700');
                            card.querySelector('img').classList.add('border-transparent');
                        }
                    }
                });
            });
        }

        // Videos
        const memoryVideos = ["guitar.mp4", "more.mp4", "hiddenlove.MP4"];
        let currentVideoIndex = 0;

        function loadVideoByIndex(index) {
            if (index >= 0 && index < memoryVideos.length) {
                const video = document.getElementById("demoVideo");
                const source = video.querySelector("source");
                source.src = memoryVideos[index];
                video.load();
                video.play();
            }
        }

        window.toggleVideo = function () {
            const video = document.getElementById('demoVideo');
            const playBtn = document.getElementById('playPauseBtn');
            if (video.paused) {
                video.play();
                playBtn.textContent = '⏸';
            } else {
                video.pause();
                playBtn.textContent = '▶';
            }
        };

        window.toggleSound = function () {
            const video = document.getElementById('demoVideo');
            const soundToggle = document.getElementById('toggle-demo-sound');
            video.muted = !soundToggle.checked;
        };

        window.previousVideo = function () {
            currentVideoIndex = (currentVideoIndex - 1 + memoryVideos.length) % memoryVideos.length;
            loadVideoByIndex(currentVideoIndex);
        };

        window.nextVideo = function () {
            currentVideoIndex = (currentVideoIndex + 1) % memoryVideos.length;
            loadVideoByIndex(currentVideoIndex);
        };

        window.rewindVideo = function () {
            const video = document.getElementById("demoVideo");
            video.currentTime = Math.max(0, video.currentTime - 10);
        };

        window.forwardVideo = function () {
            const video = document.getElementById("demoVideo");
            video.currentTime = Math.min(video.duration, video.currentTime + 10);
        };

        window.toggleFullscreen = function () {
            const video = document.getElementById("demoVideo");
            if (!document.fullscreenElement) {
                video.requestFullscreen().catch(err => console.log(err));
            } else {
                document.exitFullscreen();
            }
        };

        // Animate skill bars when skills page is shown
        function animateSkillBars() {
            const skillBars = document.querySelectorAll('.skill-progress');
            skillBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
            });
        }

        // Initialize the page
        function initializePage() {
            loadVideoByIndex(0);
            if (detailCategory && currentPage === 'home') {
                updateProjectSlider('family');
            }
            if (currentPage === 'skills') {
                setTimeout(animateSkillBars, 300);
            }
        }

        initializePage();
    </script>
</body>
</html>