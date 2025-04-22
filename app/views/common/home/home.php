<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Park Arena</title>
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/common/home/home.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/banner.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>" />
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/buttons.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/homecard.css?v=<?php echo time(); ?>">

</head>

<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>
    <script>
        localStorage.setItem('userRole', 'guest');
    </script>
    <!-- <div id="banner-section"></div>
    <script src="/GPA-FrontEnd/public/js/components/banner.js"></script>
    <script>
        const sessionBannerItems = [
            { text: "Discover the finest cricket training facilities at GPA!", src: "/GPA-FrontEnd/public/images/sessions1.jpeg", type: "image" },
            { text: "Whether you're looking for personalized coaching or top-notch practice nets, we've got you covered.", src: "/GPA-FrontEnd/public/images/sessions1.jpeg", type: "image" },
            { text: "Experience world-class training", src: "/GPA-FrontEnd/public/images/sessions1.jpeg", type: "image" }
        ];

        const bannerElement = createBanner(sessionBannerItems, false);

        bannerElement.style.height = '100vh';
        bannerElement.style.display = 'flex';
        bannerElement.style.alignItems = 'center';
        bannerElement.style.justifyContent = 'center';

        document.getElementById('banner-section').appendChild(bannerElement);
    </script> -->

    <!-- carousel -->
    <div class="carousel">
        <!-- list item -->
        <div class="list">
            <div class="item">
                <img src="image/img1.png">
                <div class="content">
                    <div class="title">Discover Premier Cricket Training Facilities at GPA</div>
                    <!-- <div class="topic">-GPA-</div> -->
                    <div class="des">
                        Experience world-class cricket training at GPA, featuring top-notch facilities designed to elevate your skills and performance.
                    </div>
                    <!-- <div class="buttons">
                        <button>SEE MORE</button>
                        <button>SUBSCRIBE</button>
                    </div> -->
                </div>
            </div>
            
            <div class="item">
                <img src="image/img2.png">
                <div class="content">
                    <div class="title">Personalized Coaching</div>
                    <!-- <div class="topic">-GPA-</div> -->
                    <div class="des">
                        Experience tailored guidance with personalized coaching designed to unlock your potential, achieve goals, and inspire lasting growth and success.
                    </div>
                    <!-- <div class="buttons">
                        <button>SEE MORE</button>
                        <button>SUBSCRIBE</button>
                    </div> -->
                </div>
            </div>
            <div class="item">
                <img src="image/img3.png">
                <div class="content">
                    <div class="title">Premium Practice Nets</div>
                    <!-- <div class="topic">-GPA-</div> -->
                    <div class="des">
                        Experience top-notch practice nets designed for unmatched performance, catering to cricket enthusiasts of all skill levels and ages!
                    </div>
                    <!-- <div class="buttons">
                        <button>SEE MORE</button>
                        <button>SUBSCRIBE</button>
                    </div> -->
                </div>
            </div>
            <div class="item">
                <img src="image/img4.png">
                <div class="content">
                    <div class="title">Experience World-Class Training</div>
                    <!-- <div class="topic">-GPA-</div> -->
                    <div class="des">
                        Elevate your skills with unparalleled training, designed to inspire growth, boost confidence, and unlock your full potential.
                    </div>
                    <!-- <div class="buttons">
                        <button>SEE MORE</button>
                        <button>SUBSCRIBE</button>
                    </div> -->
                </div>
            </div>
        </div>
        <!-- list thumnail -->
        <div class="thumbnail">
            <div class="item">
                <img src="image/img1.png">
                <div class="content">
                    <div class="title">
                        <!-- Name Slider -->
                    </div>
                    <div class="description">
                        Training Facilities
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="image/img2.png">
                <div class="content">
                    <div class="title">
                        <!-- Name Slider -->
                    </div>
                    <div class="description">
                        Personalized Coaching
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="image/img3.png">
                <div class="content">
                    <div class="title">
                        <!-- Name Slider -->
                    </div>
                    <div class="description">
                        Premium Practice Nets
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="image/img4.png">
                <div class="content">
                    <div class="title">
                        <!-- Name Slider -->
                    </div>
                    <div class="description">
                        World-Class training
                    </div>
                </div>
            </div>
        </div>
        <!-- next prev -->

        <div class="arrows">
            <button id="prev"><</button>
            <button id="next">></button>
        </div>
        <!-- time running -->
        <div class="time"></div>
    </div>

    <script>
        //step 1: get DOM
        let nextDom = document.getElementById('next');
        let prevDom = document.getElementById('prev');

        let carouselDom = document.querySelector('.carousel');
        let SliderDom = carouselDom.querySelector('.carousel .list');
        let thumbnailBorderDom = document.querySelector('.carousel .thumbnail');
        let thumbnailItemsDom = thumbnailBorderDom.querySelectorAll('.item');
        let timeDom = document.querySelector('.carousel .time');

        thumbnailBorderDom.appendChild(thumbnailItemsDom[0]);
        let timeRunning = 3000;
        let timeAutoNext = 7000;

        nextDom.onclick = function(){
            showSlider('next');    
        }

        prevDom.onclick = function(){
            showSlider('prev');    
        }
        let runTimeOut;
        let runNextAuto = setTimeout(() => {
            next.click();
        }, timeAutoNext)
        function showSlider(type){
            let  SliderItemsDom = SliderDom.querySelectorAll('.carousel .list .item');
            let thumbnailItemsDom = document.querySelectorAll('.carousel .thumbnail .item');
            
            if(type === 'next'){
                SliderDom.appendChild(SliderItemsDom[0]);
                thumbnailBorderDom.appendChild(thumbnailItemsDom[0]);
                carouselDom.classList.add('next');
            }else{
                SliderDom.prepend(SliderItemsDom[SliderItemsDom.length - 1]);
                thumbnailBorderDom.prepend(thumbnailItemsDom[thumbnailItemsDom.length - 1]);
                carouselDom.classList.add('prev');
            }
            clearTimeout(runTimeOut);
            runTimeOut = setTimeout(() => {
                carouselDom.classList.remove('next');
                carouselDom.classList.remove('prev');
            }, timeRunning);

            clearTimeout(runNextAuto);
            runNextAuto = setTimeout(() => {
                next.click();
            }, timeAutoNext)
        }
    </script>    
    
    <section class="quote">
        <div class="quote-image-wrapper">
            <img src="/GPA-FrontEnd/public/images/quote.webp" alt="Cricketer">
        </div>
        <div class="quote-text">
            <p>"PRACTICE DOESN'T MAKE PERFECT</p>
            <p>PERFECT PRACTICE MAKES PERFECT"</p>
            <span>- Vince Lombardi</span>
        </div>
    </section>

    <div class="blended-container">
        <img src="image/img2.png" alt="Sample Image">

        <div class="glass-container">
        <div class="image">
            <img id="promo-image-black" src="/GPA-FrontEnd/public/images/privateCoaching.jpg" alt="Private Coaching">
        </div>
            <div class="text">
            <h2>Private Coaching</h2>
            <p>Looking to improve your bowling technique, refine your batting form, or receive professional cricket advice?</p>
            <p>Engage with our elite professional coaches for personalized, one-on-one coaching sessions.</p>
            <div class="button">
                <a href="/Gpa-frontend/coaches">
                    View Coaches
                </a>
            </div>
        </div>
        </div>

        <div class="glass-container-2">
            <div class="text-2">
                <h2>Net Booking</h2>
                <p>Need a place to practice? Our full-length cricket lanes provide everything you need to sharpen your game.</p>
                <p>Book an hour today and you'll be on your way to improve!</p>
                <div class="button">
                    <a href="/Gpa-frontend/users">Book Now</a>
                </div>
            </div>

            <div class="image-2">
                <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/netBooking.jpg" alt="Net Booking">
            </div>
        </div>


        <div class="glass-container-3">
            <div class="image-3">
                <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/academy/home.png" alt="Promo Image">
            </div>
            <div class="text-3">
                <h2>GPA Academy</h2>
                <p>Maintain your training schedule and maximize every development opportunity.</p>
                <p>Check your academy session schedule now to stay ahead and organized!</p>
                <div class="button">
                    <a href="<?php echo URLROOT; ?>/pages/agecategory">
                        View Schedule
                    </a>
            </div>
        </div>
        </div>
    </div>

    <div class="card">
    <div class="card-content">
        <div class="stat">
            <h2>Academy Players</h2>
            <p><?php 
                require_once APPROOT . '/models/M_Pages.php';
                $pagesModel = new M_Pages();
                $playerCounts = $pagesModel->getPlayerCounts();
                echo $playerCounts['academy'];
            ?></p>
        </div>
        <div class="stat">
            <h2>General Players</h2>
            <p><?php echo $playerCounts['general']; ?></p>
        </div>
        <div class="stat">
            <h2>Total Coaches</h2>
            <p><?php 
                $coaches = $pagesModel->getCoaches();
                echo $coaches[0]->total_count ?? 0;
            ?></p>
        </div>
        <div class="stat">
            <h2>Upcoming Tournaments</h2>
            <p><?php 
                $tournaments = $pagesModel->getUpcomingTournaments();
                echo count($tournaments);
            ?></p>
        </div>
    </div>
</div>

        <div class="blended-container-2">
            <img src="image/img4.png" alt="Sample Image">

            <div class="glass-container-4">
            <div class="image-4">
                <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/academy/batball.jpg" alt="Promo Image">
            </div>
                <div class="text-4">
                <h2>Cricket Equipment Store</h2>
                <p>Explore our store now and uncover a world of exciting products waiting just for you.</p>
                <p>Be our academy member to access all our products</p>
                <div class="button">
                    <a href="/Gpa-frontend/users">
                        View Store
                    </a>
                </div>
            </div>
            </div>

            <div class="glass-container-5">
            <div class="text-5">
                <h2>Tournament Registration</h2>
                <p>Register your team for upcoming competitive cricket tournaments and challenge yourself against worthy opponents.</p>
                <div class="button">
                    <a href="/Gpa-frontend/users">View More</a>
                </div>
            </div>

            <div class="image-5">
            <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/tournament/usa.jpg" alt="Promo Image">
            </div>
        </div>


            <div class="glass-container-6">
                <div class="image-6">
                    <img id="promo-image-black" src="/GPA-FrontEnd/public/images/tournament/banuka.jpg" alt="Promo Image">
                </div>
                <div class="text-6">
                    <h2>Past Tournaments & Matches</h2>
                    <p>Explore clicks of some past tournaments held at Grand Park Arena.</p>
                    <div class="button">
                        <a href="/GPA-FrontEnd/pages/pastTournamentsAndMatches">
                            View More
                        </a>
                </div>
            </div>
            </div>

            <div class="glass-container-7">
            <div class="text-7">
                <h2>Spacious Outdoor Area </h2>
                <p>Create Unforgettable Moments! </p>
                <p>Reserve our expansive outdoor facility for cricket matches, corporate events, or special celebrations.</p>
                <div class="button">
                    <a href="/Gpa-frontend/users">Book Now</a>
                </div>
            </div>

            <div class="image-7">
                <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/outdoor.jpg" alt="Promo Image">
            </div>
        </div>
        </div>

        <script>
        // Function to trigger when elements come into view
        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Add the 'visible' class when the element is in view
                    entry.target.classList.add('visible');
                    // Stop observing this element after it becomes visible
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 }); // Threshold of 50% visibility for triggering

        // Target all the glass containers for observation
        document.querySelectorAll('.glass-container, .glass-container-2, .glass-container-3, .glass-container-4, .glass-container-5, .glass-container-6, .glass-container-7')
            .forEach(container => observer.observe(container));

    </script>



    <!-- <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-black" src="/GPA-FrontEnd/public/images/privateCoaching.jpg" alt="Private Coaching">
        </div>
        <div class="text-container">
            <h2>Private Coaching</h2>
            <p>Looking to improve your bowling, fix your back-lift, or get general advice?</p>
            <p>Hire our top professional coaches for private coaching sessions.</p>
            <div class="button-container">
                <a href="/Gpa-frontend/users" style="
                    display: inline-block;
                    padding: 10px 20px;
                    font-size: 16px;
                    color: #fff;
                    text-decoration: none;
                    background-color: #000000; /* Gray background */
                    border-radius: 15px; /* Rounded corners */
                    text-align: center;
                    cursor: pointer;
                    font-family: Arial, sans-serif; /* Matches the text style */
                    transition: background-color 0.3s ease;">
                    Book Now
                </a>
            </div>
        </div>
    </div> -->

    <!-- <div class="promo-container promo-container-black">
        <div class="image-container">
            <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/netBooking.jpg" alt="Net Booking">
        </div>
        <div class="text-container">
            <h2>Net Booking</h2>
            <p>Need a place to practice? Our full-length cricket lanes provide everything you need to sharpen your game.</p>
            <p>Book an hour today and you'll be on your way to improve!</p>
            <div class="button-container">
                <a href="/Gpa-frontend/users" style="
                    display: inline-block;
                    padding: 10px 20px;
                    font-size: 16px;
                    color: #fff;
                    text-decoration: none;
                    background-color: #000000; /* Gray background */
                    border-radius: 15px; /* Rounded corners */
                    text-align: center;
                    cursor: pointer;
                    font-family: Arial, sans-serif; /* Matches the text style */
                    transition: background-color 0.3s ease;">
                    Book Now
                </a>
            </div>
        </div>
    </div> -->

    

    <!-- <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/academy/sema.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <h2>GPA Academy</h2>
            <p>"Keep your plans on track and never miss an important moment."</p>
            <p>Check your session schedule now to stay ahead and organized!</p>
            <a href="<?php echo URLROOT; ?>/pages/academyschedule">   
            <div class="button-container">
                <div class="button-data" data-text="View Schedule" data-variant="secondary"></div>
            </div>
            </a>
        </div>
    </div> -->
    <!-- <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/academy/sema.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <p>Unlock your potential with top-notch coaching and exceptional sessions at </p>
            <h2>GPA Cricket Academy</h2>
            <p>Start your journey to excellence today!</p>
            <div class="button-container">
                <a href="/Gpa-frontend/users" style="
                    display: inline-block;
                    padding: 10px 20px;
                    font-size: 16px;
                    color: #fff;
                    text-decoration: none;
                    background-color: #000000; /* Gray background */
                    border-radius: 15px; /* Rounded corners */
                    text-align: center;
                    cursor: pointer;
                    font-family: Arial, sans-serif; /* Matches the text style */
                    transition: background-color 0.3s ease;">
                    Join Now
                </a>
            </div>
        </div>
    </div>

    <div class="promo-container promo-container-black">
        <div class="image-container">
            <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/academy/batball.jpg" alt="Net Booking">
        </div>
        <div class="text-container">
            <h2>Got that shopping mood kicking in? </h2>
            <p>Explore our store now and uncover a world of exciting products waiting just for you.</p>
            <p>Be our academy member to access all our products</p>
            <a href="<?php echo URLROOT; ?>/pages/academystore">   
            <div class="button-container">
                <a href="/Gpa-frontend/users" style="
                    display: inline-block;
                    padding: 10px 20px;
                    font-size: 16px;
                    color: #fff;
                    text-decoration: none;
                    background-color: #000000; /* Gray background */
                    border-radius: 15px; /* Rounded corners */
                    text-align: center;
                    cursor: pointer;
                    font-family: Arial, sans-serif; /* Matches the text style */
                    transition: background-color 0.3s ease;">
                    View Store
                </a>
            </div>
            </a>
        </div>
    </div>
    
    <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-black" src="/GPA-FrontEnd/public/images/tournament/usa.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <h2>Register Teams for upcoming tournaments</h2>
            <p>Register as a team and be a part of our upcoming exciting cricketing tournaments!</p>
            <div class="button-container">
                <a href="/GPA-FrontEnd/pages/upcomingTournament" style="
                    display: inline-block;
                    padding: 10px 20px;
                    font-size: 16px;
                    color: #fff;
                    text-decoration: none;
                    background-color: #000000; /* Gray background */
                    border-radius: 15px; /* Rounded corners */
                    text-align: center;
                    cursor: pointer;
                    font-family: Arial, sans-serif; /* Matches the text style */
                    transition: background-color 0.3s ease;">
                    View More
                </a>
            </div>

        </div>
    </div>
    <div class="promo-container promo-container-black">
        <div class="image-container">
            <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/tournament/banuka.jpg" alt="Promo Image">
        </div>
        <div class="text-container">
            <h2>Past tournaments & Matches</h2>
            <p>Explore clicks of some past tournaments held at Grand Park Arena.</p>
            <div class="button-container">
                <a href="/GPA-FrontEnd/pages/pastTournamentsAndMatchesGuest" style="
                    display: inline-block;
                    padding: 10px 20px;
                    font-size: 16px;
                    color: #fff;
                    text-decoration: none;
                    background-color: #000000; /* Gray background */
                    border-radius: 15px; /* Rounded corners */
                    text-align: center;
                    cursor: pointer;
                    font-family: Arial, sans-serif; /* Matches the text style */
                    transition: background-color 0.3s ease;">
                    View More
                </a>
            </div>
        </div>
    </div>
    <div class="promo-container promo-container-grey">
        <div class="image-container">
            <img id="promo-image-grey" src="/GPA-FrontEnd/public/images/grand-park-arena.png" alt="Promo Image">
        </div>
        <div class="text-container">
            <p>Create Unforgettable Moments! </p>
            <h2>Book our spacious outdoor venue </h2>
            <p>for thrilling softball matches, vibrant parties, or special celebrations.</p>
            <div class="button-container">
                <a href="/Gpa-frontend/users" style="
                    display: inline-block;
                    padding: 10px 20px;
                    font-size: 16px;
                    color: #fff;
                    text-decoration: none;
                    background-color: #000000; /* Gray background */
                    border-radius: 15px; /* Rounded corners */
                    text-align: center;
                    cursor: pointer;
                    font-family: Arial, sans-serif; /* Matches the text style */
                    transition: background-color 0.3s ease;">
                    Book Now
                </a>
            </div>
        </div>
    </div> -->
    

    <script type="module" src="/GPA-FrontEnd/public/js/components/buttons.js"></script>
    <script src="/GPA-FrontEnd/public/js/components/homecard.js"></script>
</body>
<?php include APPROOT . '/views/components/footer.php'; ?>
</html>
