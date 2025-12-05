<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Reviews - BookVault</title>

    <style>
        :root {
            --primary: #d81b60;
            --bg-dark: #121212;
            --bg-light: #1f1f1f;
            --text: #ffffff;
            --text-light: #cccccc;
            --star-color: #ffc107;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--bg-dark);
            color: var(--text);
        }

        /* HEADER */
        header {
            background: var(--bg-light);
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-content {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-links a {
            color: var(--text);
            text-decoration: none;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .logout-btn {
            padding: 8px 20px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #e91e63;
            transform: scale(1.05);
        }

        /* CONTAINER */
        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* BOOK INFO SECTION */
        .book-info {
            display: flex;
            gap: 30px;
            background: var(--bg-light);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .book-cover {
            min-width: 220px;
            height: 320px;
            border-radius: 10px;
            object-fit: cover;
        }

        .book-details h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .book-author {
            color: var(--text-light);
            font-size: 18px;
            margin-bottom: 15px;
        }

        .rating-summary {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 20px 0;
        }

        .rating-number {
            font-size: 48px;
            font-weight: bold;
            color: var(--star-color);
        }

        .rating-details {
            display: flex;
            flex-direction: column;
        }

        .stars {
            color: var(--star-color);
            font-size: 24px;
        }

        .review-count {
            color: var(--text-light);
            margin-top: 5px;
        }

        .book-description {
            margin-top: 20px;
            line-height: 1.6;
            color: var(--text-light);
        }

        /* REVIEWS SECTION */
        .reviews-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .reviews-header h2 {
            font-size: 26px;
        }

        .write-review-btn {
            padding: 12px 25px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }

        .write-review-btn:hover {
            background: #e91e63;
            transform: translateY(-2px);
        }

        /* FILTER & SORT */
        .filter-section {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 10px 20px;
            background: var(--bg-light);
            color: var(--text);
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: 0.3s;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: var(--primary);
        }

        /* REVIEW CARD */
        .review-card {
            background: var(--bg-light);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }

        .reviewer-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .reviewer-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
        }

        .reviewer-details h4 {
            margin-bottom: 5px;
        }

        .review-date {
            color: var(--text-light);
            font-size: 14px;
        }

        .review-rating {
            color: var(--star-color);
            font-size: 18px;
        }

        .review-text {
            line-height: 1.7;
            margin-bottom: 15px;
            color: var(--text-light);
        }

        .review-actions {
            display: flex;
            gap: 20px;
        }

        .action-btn {
            background: none;
            border: none;
            color: var(--text-light);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: 0.3s;
        }

        .action-btn:hover {
            color: var(--primary);
        }

        /* WRITE REVIEW MODAL */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: var(--bg-light);
            padding: 35px;
            border-radius: 15px;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .modal-header h3 {
            font-size: 24px;
        }

        .close-btn {
            background: none;
            border: none;
            color: var(--text);
            font-size: 28px;
            cursor: pointer;
            transition: 0.3s;
        }

        .close-btn:hover {
            color: var(--primary);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .star-rating {
            display: flex;
            gap: 10px;
            font-size: 32px;
            margin: 10px 0;
        }

        .star-rating span {
            cursor: pointer;
            color: #444;
            transition: 0.2s;
        }

        .star-rating span:hover,
        .star-rating span.active {
            color: var(--star-color);
        }

        textarea {
            width: 100%;
            padding: 15px;
            background: var(--bg-dark);
            border: 1px solid #333;
            border-radius: 8px;
            color: var(--text);
            font-family: inherit;
            font-size: 15px;
            resize: vertical;
            min-height: 150px;
        }

        textarea:focus {
            outline: none;
            border-color: var(--primary);
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #e91e63;
        }

        @media (max-width: 768px) {
            .book-info {
                flex-direction: column;
            }

            .book-cover {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <header>
        <div class="header-content">
            <div class="logo">📚 BookVault</div>
            <nav class="nav-links">
                <a href="#">Home</a>
                <a href="../booklist.php">Library</a>
                <a href="#">My Books</a>
                <a href="#">Favorites</a>
                <button class="logout-btn" onclick="handleLogout()">Logout</button>
            </nav>
        </div>
    </header>

    <div class="container">

        <!-- BOOK INFO -->
        <div class="book-info">
            <img src="https://images.unsplash.com/photo-1528207776546-365bb710ee93?q=80&w=600" class="book-cover" alt="The Silent Observer">
            <div class="book-details">
                <h1>The Silent Observer</h1>
                <div class="book-author">by John Marcus</div>
                
                <div class="rating-summary">
                    <div class="rating-number">4.5</div>
                    <div class="rating-details">
                        <div class="stars">★★★★☆</div>
                        <div class="review-count">1,247 reviews</div>
                    </div>
                </div>

                <div class="book-description">
                    A gripping psychological thriller that keeps you on the edge of your seat. When a quiet librarian witnesses a crime that never officially happened, she must decide whether to speak up or remain silent. This masterfully crafted novel explores themes of truth, perception, and the courage it takes to stand up for what's right.
                </div>
            </div>
        </div>

        <!-- REVIEWS SECTION -->
        <div class="reviews-header">
            <h2>Reader Reviews</h2>
            <button class="write-review-btn" onclick="openReviewModal()">Write a Review</button>
        </div>

        <!-- FILTERS -->
        <div class="filter-section">
            <button class="filter-btn active" data-filter="all">All Reviews</button>
            <button class="filter-btn" data-filter="5">5 Stars</button>
            <button class="filter-btn" data-filter="4">4 Stars</button>
            <button class="filter-btn" data-filter="3">3 Stars</button>
            <button class="filter-btn" data-filter="2">2 Stars</button>
            <button class="filter-btn" data-filter="1">1 Star</button>
        </div>

        <!-- REVIEWS LIST -->
        <div id="reviewsList">
            <div class="review-card" data-rating="5">
                <div class="review-header">
                    <div class="reviewer-info">
                        <div class="reviewer-avatar">SM</div>
                        <div class="reviewer-details">
                            <h4>Sarah Mitchell</h4>
                            <div class="review-date">November 28, 2024</div>
                        </div>
                    </div>
                    <div class="review-rating">★★★★★</div>
                </div>
                <div class="review-text">
                    Absolutely phenomenal! This book kept me up all night. The character development is incredible, and the plot twists are perfectly timed. John Marcus has outdone himself with this one. Highly recommend to anyone who loves psychological thrillers.
                </div>
                <div class="review-actions">
                    <button class="action-btn" onclick="likeReview(this)">
                        <span>👍</span> <span class="like-count">24</span>
                    </button>
                    <button class="action-btn">
                        <span>💬</span> Reply
                    </button>
                </div>
            </div>

            <div class="review-card" data-rating="4">
                <div class="review-header">
                    <div class="reviewer-info">
                        <div class="reviewer-avatar">DJ</div>
                        <div class="reviewer-details">
                            <h4>David Johnson</h4>
                            <div class="review-date">November 25, 2024</div>
                        </div>
                    </div>
                    <div class="review-rating">★★★★☆</div>
                </div>
                <div class="review-text">
                    Great read overall. The mystery is well-crafted and the pacing is excellent. I found the ending a bit predictable, but the journey getting there was thoroughly enjoyable. Would definitely recommend to thriller fans.
                </div>
                <div class="review-actions">
                    <button class="action-btn" onclick="likeReview(this)">
                        <span>👍</span> <span class="like-count">12</span>
                    </button>
                    <button class="action-btn">
                        <span>💬</span> Reply
                    </button>
                </div>
            </div>

            <div class="review-card" data-rating="5">
                <div class="review-header">
                    <div class="reviewer-info">
                        <div class="reviewer-avatar">ER</div>
                        <div class="reviewer-details">
                            <h4>Emily Rodriguez</h4>
                            <div class="review-date">November 22, 2024</div>
                        </div>
                    </div>
                    <div class="review-rating">★★★★★</div>
                </div>
                <div class="review-text">
                    One of the best books I've read this year! The protagonist is so relatable, and the moral dilemmas presented really made me think. The writing is crisp and engaging. Can't wait to read more from this author!
                </div>
                <div class="review-actions">
                    <button class="action-btn" onclick="likeReview(this)">
                        <span>👍</span> <span class="like-count">45</span>
                    </button>
                    <button class="action-btn">
                        <span>💬</span> Reply
                    </button>
                </div>
            </div>

            <div class="review-card" data-rating="3">
                <div class="review-header">
                    <div class="reviewer-info">
                        <div class="reviewer-avatar">MT</div>
                        <div class="reviewer-details">
                            <h4>Michael Thompson</h4>
                            <div class="review-date">November 20, 2024</div>
                        </div>
                    </div>
                    <div class="review-rating">★★★☆☆</div>
                </div>
                <div class="review-text">
                    Decent thriller with an interesting premise. Some parts dragged a bit for me, and I felt like certain plot points could have been developed more. Still worth a read if you're into the genre.
                </div>
                <div class="review-actions">
                    <button class="action-btn" onclick="likeReview(this)">
                        <span>👍</span> <span class="like-count">8</span>
                    </button>
                    <button class="action-btn">
                        <span>💬</span> Reply
                    </button>
                </div>
            </div>
        </div>

    </div>

    <!-- WRITE REVIEW MODAL -->
    <div class="modal" id="reviewModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Write Your Review</h3>
                <button class="close-btn" onclick="closeReviewModal()">&times;</button>
            </div>

            <form onsubmit="submitReview(event)">
                <div class="form-group">
                    <label>Your Rating</label>
                    <div class="star-rating" id="starRating">
                        <span data-rating="1">★</span>
                        <span data-rating="2">★</span>
                        <span data-rating="3">★</span>
                        <span data-rating="4">★</span>
                        <span data-rating="5">★</span>
                    </div>
                </div>

                <div class="form-group">
                    <label>Your Review</label>
                    <textarea id="reviewText" placeholder="Share your thoughts about this book..." required></textarea>
                </div>

                <button type="submit" class="submit-btn">Submit Review</button>
            </form>
        </div>
    </div>

    <script>
        let selectedRating = 0;

        // Star rating functionality
        const stars = document.querySelectorAll('#starRating span');
        stars.forEach(star => {
            star.addEventListener('click', function() {
                selectedRating = parseInt(this.dataset.rating);
                updateStars();
            });

            star.addEventListener('mouseenter', function() {
                const rating = parseInt(this.dataset.rating);
                highlightStars(rating);
            });
        });

        document.getElementById('starRating').addEventListener('mouseleave', function() {
            updateStars();
        });

        function highlightStars(rating) {
            stars.forEach((star, index) => {
                if (index < rating) {
                    star.classList.add('active');
                } else {
                    star.classList.remove('active');
                }
            });
        }

        function updateStars() {
            highlightStars(selectedRating);
        }

        // Filter reviews
        const filterBtns = document.querySelectorAll('.filter-btn');
        const reviewCards = document.querySelectorAll('.review-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const filter = this.dataset.filter;

                reviewCards.forEach(card => {
                    if (filter === 'all' || card.dataset.rating === filter) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // Modal functions
        function openReviewModal() {
            document.getElementById('reviewModal').classList.add('show');
        }

        function closeReviewModal() {
            document.getElementById('reviewModal').classList.remove('show');
            document.getElementById('reviewText').value = '';
            selectedRating = 0;
            updateStars();
        }

        // Submit review
        function submitReview(event) {
            event.preventDefault();

            if (selectedRating === 0) {
                alert('Please select a rating');
                return;
            }

            const reviewText = document.getElementById('reviewText').value;
            
            // Here you would normally send the review to your backend
            alert('Thank you for your review!');
            closeReviewModal();
        }

        // Like review
        function likeReview(button) {
            const likeCount = button.querySelector('.like-count');
            let count = parseInt(likeCount.textContent);
            likeCount.textContent = count + 1;
            button.style.color = 'var(--primary)';
        }

        // Logout
        function handleLogout() {
            if (confirm('Are you sure you want to logout?')) {
                alert('Logging out...');
                // window.location.href = '/logout';
            }
        }

        // Close modal when clicking outside
        document.getElementById('reviewModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeReviewModal();
            }
        });
    </script>

</body>
</html>