<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookVault - Your Digital Library</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* (Same CSS as before, for brevity. Ensure it's all included in your file) */
        :root {
            --primary-color: #6a0572;
            --secondary-color: #9c27b0;
            --accent-color: #d81b60;
            --text-color: #f5f5f5;
            --text-light-color: #bdbdbd;
            --background-dark: #121212;
            --background-light: #1e1e1e;
            --card-background: rgba(30, 30, 30, 0.7);
            --card-border: rgba(255, 255, 255, 0.1);
            --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            --border-radius: 12px;
            --font-family: 'Poppins', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--background-dark);
            color: var(--text-color);
            line-height: 1.6;
            min-height: 100vh;
        }

        .header {
            background: var(--background-dark);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--accent-color);
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2.5rem;
        }

        .nav-links a {
            color: var(--text-color);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease-in-out;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--accent-color);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent-color);
            transition: width 0.3s ease-in-out;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .search-bar {
            display: flex;
            align-items: center;
            background: var(--background-light);
            border-radius: 50px;
            padding: 0.5rem 1rem;
        }

        .search-bar input {
            background: transparent;
            border: none;
            color: var(--text-color);
            outline: none;
            width: 200px;
            padding: 0.5rem;
        }

        .search-bar input::placeholder {
            color: var(--text-light-color);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: 3fr 1fr;
            gap: 3rem;
        }

        .hero {
            background: linear-gradient(135deg, var(--background-light), var(--background-dark));
            border-radius: var(--border-radius);
            padding: 4rem;
            box-shadow: var(--box-shadow);
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            color: var(--text-color);
            margin-bottom: 1rem;
        }

        .hero p {
            color: var(--text-light-color);
            font-size: 1.1rem;
            margin-bottom: 2rem;
            max-width: 700px;
        }

        .hero .hero-media {
            margin-top: 2rem;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            max-width: 100%;
            height: auto;
        }

        .hero video {
            display: block;
            width: 100%;
            height: auto;
        }

        .cta-button {
            background: linear-gradient(45deg, var(--accent-color), var(--secondary-color));
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
        }

        .cta-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.6);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .feature-card {
            background: var(--card-background);
            border-radius: var(--border-radius);
            padding: 2rem;
            text-align: center;
            border: 1px solid var(--card-border);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--box-shadow);
        }

        .feature-icon {
            font-size: 2.5rem;
            color: var(--accent-color);
            margin-bottom: 1rem;
        }

        .feature-card h3 {
            color: var(--text-color);
            margin-bottom: 0.5rem;
            font-size: 1.2rem;
        }

        .feature-card p {
            color: var(--text-light-color);
        }

        .books-section {
            margin-top: 3rem;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 2rem;
            border-left: 4px solid var(--accent-color);
            padding-left: 1rem;
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .book-card {
            background: var(--card-background);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            border: 1px solid var(--card-border);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            text-align: center;
        }

        .book-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--box-shadow);
        }

        .book-cover {
            width: 100%;
            height: 250px;
            background: var(--background-light) center/cover no-repeat;
            border-radius: var(--border-radius);
            margin-bottom: 1rem;
            position: relative;
        }

        .book-cover::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.1); /* Subtle overlay */
            border-radius: inherit;
        }

        .book-info h4 {
            color: var(--text-color);
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }

        .book-price {
            color: var(--accent-color);
            font-weight: 600;
            font-size: 1rem;
        }

        .collections-section {
            margin-top: 3rem;
        }

        .collections-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }

        .collection-item {
            position: relative;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .collection-item:hover {
            transform: scale(1.05);
        }

        .collection-item img {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 2/3;
            object-fit: cover;
        }

        .collection-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .collection-item:hover .collection-overlay {
            opacity: 1;
        }

        .collection-title {
            color: var(--text-color);
            font-size: 1rem;
            font-weight: 600;
            text-align: center;
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .sidebar-card {
            background: var(--card-background);
            border-radius: var(--border-radius);
            padding: 2rem;
            border: 1px solid var(--card-border);
            box-shadow: var(--box-shadow);
        }

        .sidebar-title {
            color: var(--text-color);
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 3px solid var(--accent-color);
            padding-left: 0.5rem;
        }

        .new-book-item {
            display: flex;
            gap: 1rem;
            align-items: center;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            transition: background 0.3s ease, transform 0.3s ease;
            cursor: pointer;
        }

        .new-book-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        .new-book-cover {
            width: 60px;
            height: 90px;
            background: var(--background-light) center/cover no-repeat;
            border-radius: 5px;
            flex-shrink: 0;
            border: 1px solid var(--card-border);
        }

        .new-book-info h5 {
            color: var(--text-color);
            font-size: 1rem;
            font-weight: 500;
        }

        .new-book-info .stars {
            color: gold;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }

        .newsletter {
            text-align: center;
        }

        .newsletter-title {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: var(--text-color);
        }

        .newsletter-input {
            width: 100%;
            padding: 0.8rem;
            border: none;
            border-radius: 50px;
            background: var(--background-light);
            color: var(--text-color);
            margin-bottom: 1rem;
            outline: none;
        }

        .newsletter-input::placeholder {
            color: var(--text-light-color);
        }

        .subscribe-btn {
            background: var(--accent-color);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s ease;
        }

        .subscribe-btn:hover {
            background: var(--secondary-color);
        }

        .review-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            transition: background 0.3s ease;
        }

        .review-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .reviewer-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 0.5rem;
        }

        .reviewer-avatar {
            width: 40px;
            height: 40px;
            background-color: var(--accent-color);
            border-radius: 50%;
            background-image: url('path/to/default-avatar.png'); /* Placeholder avatar */
            background-size: cover;
            background-position: center;
        }

        .reviewer-name {
            color: var(--text-color);
            font-weight: 600;
        }

        .review-stars {
            color: gold;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .review-text {
            color: var(--text-light-color);
            font-size: 0.9rem;
        }

        .footer {
            background-color: var(--background-dark);
            padding: 2rem;
            text-align: center;
            color: var(--text-light-color);
            border-top: 1px solid var(--card-border);
            margin-top: 2rem;
        }

        @media (max-width: 1024px) {
            .container {
                grid-template-columns: 1fr;
            }

            .hero {
                align-items: center;
                text-align: center;
            }

            .hero-media {
                max-width: 80%;
            }
        }

        @media (max-width: 768px) {
            .nav {
                flex-wrap: wrap;
                justify-content: center;
            }

            .nav-links {
                display: none;
            }

            .search-bar {
                margin-top: 1rem;
                width: 100%;
                justify-content: center;
            }

            .search-bar input {
                width: 100%;
            }

            .hero {
                padding: 2rem;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero-media {
                max-width: 100%;
            }
        }

    </style>
</head>
<body>
   <?php include 'components/header.php'; ?>
 
    
    <div class="container">
        <main>
            <section class="hero" id="home">
                <h1>Dive Into Endless Stories</h1>
                <p>Explore a vast library of e-books and discover new worlds, gain knowledge, and fuel your imagination.</p>
                <div class="hero-media">
    <video 
        src="assets/video/1.mp4" 
        autoplay 
        muted 
        loop 
        playsinline 
        poster="path/to/video-poster.jpg">
    </video>
</div>
<a href="pages/login/login.php" class="cta-button">Our E-Books</a>






            </section>

            <section class="books-section" id="featured">
                <h2 class="section-title">Featured Titles</h2>
                <div class="books-grid">
                    <div class="book-card">
                        <div class="book-cover" style="background-image: url('assets/img/home-book-1.png')"></div>
                        <div class="book-info">
                            <h4>The Silent Patient</h4>
                            <div class="book-price">$12.99</div>
                        </div>
                    </div>
                    <div class="book-card">
                        <div class="book-cover" style="background-image: url('assets/img/home-book-2.png')"></div>
                        <div class="book-info">
                            <h4>Project Hail Mary</h4>
                            <div class="book-price">$15.50</div>
                        </div>
                    </div>
                    <div class="book-card">
                        <div class="book-cover" style="background-image: url('assets/img/home-book-3.png')"></div>
                        <div class="book-info">
                            <h4>Atomic Habits</h4>
                            <div class="book-price">$10.75</div>
                        </div>
                    </div>
                    <div class="book-card">
                        <div class="book-cover" style="background-image: url('assets/img/home-book-4.png')"></div>
                        <div class="book-info">
                            <h4>Where the Crawdads Sing</h4>
                            <div class="book-price">$11.20</div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="collections-section" id="collections">
                <h2 class="section-title">Explore Our Collections</h2>
                <div class="collections-grid">
                    <div class="collection-item">
                        <img src="assets/img/book-1.png" alt="Mystery & Thriller">
                        <div class="collection-overlay">
                            <div class="collection-title">Mystery & Thriller</div>
                        </div>
                    </div>
                    <div class="collection-item">
                        <img src="assets/img/book-2.png" alt="Science Fiction">
                        <div class="collection-overlay">
                            <div class="collection-title">Science Fiction</div>
                        </div>
                    </div>
                    <div class="collection-item">
                        <img src="assets/img/book-3.png" alt="Fantasy">
                        <div class="collection-overlay">
                            <div class="collection-title">Fantasy</div>
                        </div>
                    </div>
                    <div class="collection-item">
                        <img src="assets/img/book-4.png" alt="Biography & Memoir">
                        <div class="collection-overlay">
                            <div class="collection-title">Biography & Memoir</div>
                        </div>
                    </div>
                    <div class="collection-item">
                        <img src="assets/img/book-5.png" alt="Business & Finance">
                        <div class="collection-overlay">
                            <div class="collection-title">Business & Finance</div>
                        </div>
                    </div>
                    <div class="collection-item">
                        <img src="assets/img/book-6.png" alt="History">
                        <div class="collection-overlay">
                            <div class="collection-title">History</div>
                        </div>
                    </div>
                </div>
            </section>

         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ996+XjBqP5M92qS5a2L/A8p0S5i3J5p5F5p5R5f5p5v5O5f5v5g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<section class="features">
    <div class="feature-card">
        <div class="feature-icon"><i class="fas fa-rocket"></i></div>
        <h3>Instant Digital Delivery</h3>
        <p>Your e-books are delivered instantly, so you can start reading on any device without delay.</p>
    </div>
    <div class="feature-card">
        <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
        <h3>Secure & Protected Checkout</h3>
        <p>Our secure checkout process ensures your information is always safe, with multiple trusted payment options.</p>
    </div>
    <div class="feature-card">
        <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
        <h3>Read On Any Device</h3>
        <p>Access your complete library from anywhere, whether you're using a phone, tablet, or e-reader.</p>
    </div>
</section>
        </main>

        <aside class="sidebar">
            <div class="sidebar-card">
                <h3 class="sidebar-title">Trending Now</h3>
                <div class="new-books-list">
                    <div class="new-book-item">
                        <div class="new-book-cover" style="background-image: url('assets/img/discount-book-1.png')"></div>
                        <div class="new-book-info">
                            <h5>The Midnight Library</h5>
                            <div class="stars">⭐⭐⭐⭐⭐</div>
                            <div class="book-price">$13.25</div>
                        </div>
                    </div>
                    <div class="new-book-item">
                        <div class="new-book-cover" style="background-image: url('assets/img/discount-book-2.png')"></div>
                        <div class="new-book-info">
                            <h5>Sapiens: A Brief History of Humankind</h5>
                            <div class="stars">⭐⭐⭐⭐⭐</div>
                            <div class="book-price">$18.99</div>
                        </div>
                    </div>
                    <div class="new-book-item">
                        <div class="new-book-cover" style="background-image: url('assets/img/book-10.png')"></div>
                        <div class="new-book-info">
                            <h5>Educated: A Memoir</h5>
                            <div class="stars">⭐⭐⭐⭐⭐</div>
                            <div class="book-price">$16.50</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sidebar-card newsletter">
                <h3 class="newsletter-title">Subscribe for Exclusive Updates</h3>
                <input type="email" placeholder="Enter your email" class="newsletter-input" id="newsletterEmail">
                <button class="subscribe-btn">Subscribe</button>
            </div>

            <div class="sidebar-card" id="reviews">
                <h3 class="sidebar-title">What Our Readers Say</h3>
                <div class="reviews">
                    <div class="review-item">
                        <div class="reviewer-info">
                            <div class="reviewer-avatar"></div>
                            <div class="reviewer-name">Sarah J.</div>
                        </div>
                        <div class="review-stars">⭐⭐⭐⭐⭐</div>
                        <div class="review-text">"The selection is fantastic and the website is a joy to use!"</div>
                    </div>
                    <div class="review-item">
                        <div class="reviewer-info">
                            <div class="reviewer-avatar" style="background-image: url('path/to/reviewer-avatar-2.png')"></div>
                            <div class="reviewer-name">Mike C.</div>
                        </div>
                        <div class="review-stars">⭐⭐⭐⭐⭐</div>
                        <div class="review-text">"Instant downloads and great customer service. Highly recommend BookVault."</div>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <div id="footer"></div>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
        loadComponent("header","header.html");
        loadComponent("footer","footer.html");
    });


       async function loadComponent(id, file) {
    const element = document.getElementById(id);
    try {
        const response = await fetch(file);
        if (!response.ok) throw new Error("HTTP error " + response.status);
        const content = await response.text();
        element.innerHTML = content;
    } catch (err) {
        console.error("Failed to load", file, err);
    }
}


    </script>
    <?php include 'components/footer.php'; ?>

</body>
</html>