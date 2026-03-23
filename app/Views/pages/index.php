<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Office of the Solicitor General - Republic of the Philippines</title>

    <style>
        <?php
        include("stylesheet.php");
        ?>
    </style>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- <script src="src/css/tailwind/3.14.17.css"></script> -->
    <script src="public/src/css/tailwind/3.14.17.css"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#1e3a8a",
                        secondary: "#fbbf24"
                    },
                    borderRadius: {
                        none: "0px",
                        sm: "4px",
                        DEFAULT: "8px",
                        md: "12px",
                        lg: "16px",
                        xl: "20px",
                        "2xl": "24px",
                        "3xl": "32px",
                        full: "9999px",
                        button: "8px",
                    },
                },
            },
        };
    </script>




    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e3a8a',
                        secondary: '#fbbf24'
                    },
                    borderRadius: {
                        'none': '0px',
                        'sm': '4px',
                        DEFAULT: '8px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '20px',
                        '2xl': '24px',
                        '3xl': '32px',
                        'full': '9999px',
                        'button': '8px'
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css"> -->
    <link rel="stylesheet" href="public/src/css/remixicon/4.6.0/fonts/remixicon.css">



    <?php
    header("Content-Security-Policy: default-src 'self'");
    header("Content-Security-Policy: frame-src 'self'");
    header("Content-Security-Policy: style-src 'self'");
    header("Content-Security-Policy: font-src 'self' 'fonts.gstatic.com'");
    header("Content-Security-Policy: script-src 'self'");
    header("Content-Security-Policy: media-src 'self'");
    ?>



</head>

<body class="bg-gray-50 font-['Inter']">


    <?php
    include("header.php");
    ?>


    <?php

    if (isset($_GET['page'])) {
        // MISSION AND VISION
        if ($_GET['page'] == "mission-vision") {
            include("mission-vision/breadcrumb.php");
            include("mission-vision/mission.php");
            include("mission-vision/vision.php");
            include("mission-vision/core-values.php");
            include("mission-vision/service-pledge.php");
            include("mission-vision/strategic-objectives.php");
            include("mission-vision/org-principles.php");

            // HISTORY
        } elseif ($_GET['page'] == "history") {
            include("history/breadcrumb.php");
            include("history/sub-header.php");
            include("history/establishment.php");
            include("history/historical-timeline.php");
            include("previous-solgen/past-solgen.php");
            include("previous-solgen/past-ag.php");

            // OFFICE DIRECTORY 
        } elseif ($_GET['page'] == "office-directory") {
            include("office-directory/breadcrumb.php");
            include("office-directory/org-chart.php");
            include("division-heads/directory.php");
            include("office-directory/dept-listing.php");

            // PREVIOUS SOLICITORS GENERAL
        } elseif ($_GET['page'] == "previous-solgen") {
            include("previous-solgen/breadcrumb.php");
            include("previous-solgen/past-solgen.php");
            include("previous-solgen/past-ag.php");

            // LEGAL AND SERVICE HEADS
        } elseif ($_GET['page'] == "division-heads") {
            include("division-heads/breadcrumb.php");
            include("division-heads/directory.php");

            // THE SOLICITOR GENERAL
        } elseif ($_GET['page'] == "solgen") {
            include("solgen-profile/breadcrumb.php");
            include("solgen-profile/profile-section.php");
            include("solgen-profile/narrative.php");
            include("solgen-profile/educational-bg.php");
            include("solgen-profile/experience.php");

            // TEST
        } elseif ($_GET['page'] == "test") {
            include("/xampp/htdocs/website/app/Views/pages/index2.php");

            // CITIZEN'S CHARTER
        } elseif ($_GET['page'] == "citizen-charter") {
            include("citizen-charter/breadcrumb.php");
            include("citizen-charter/main.php");

            // SCN
        } elseif ($_GET['page'] == "scn") {
            include("scn/breadcrumb.php");
            include("scn/main-header.php");

            // GAD
        } elseif ($_GET['page'] == "gad") {
            include("gad/breadcrumb.php");
            include("gad/main-header.php");

            // OPEN DATA
        } elseif ($_GET['page'] == "open-data") {
            include("open-data/breadcrumb.php");
            include("open-data/main-header.php");

            // PROCUREMENT
        } elseif ($_GET['page'] == "procurement") {
            include("procurement/breadcrumb.php");
            include("procurement/main.php");

            // TRANSPARENCY SEAL
        } elseif ($_GET['page'] == "transparency-seal") {
            include("transparency-seal/breadcrumb.php");
            include("transparency-seal/main-header.php");

            // GALLERY
        } elseif ($_GET['page'] == "gallery") {
            include("gallery/breadcrumb.php");
            include("gallery/main.php");

            // CERTIFICATION REQUEST
        } elseif ($_GET['page'] == "certification") {
            include("certification/breadcrumb.php");
            include("certification/index.php");
        }
    } else {
        include("slider.php");
    ?>

        <!-- ############### -->
        <section class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <?php
                    include("home/announcements.php");
                    include("home/latest-updates.php");
                    ?>
                </div>
            </div>
        </section>

    <?php

        include("home/solgen-corner.php");

        include("home/about-osg.php");

        include("home/quick-access.php");

        include("home/certificates-and-recognitions.php");
    }
    ?>


    <?php

    include("footer.php");

    ?>





    <script id="mobile-menu-script">
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const nav = document.getElementById('nav-menu');
            const navItems = document.querySelectorAll('.nav-item');

            mobileMenuButton.addEventListener('click', function() {
                nav.classList.toggle('hidden');
            });
            navItems.forEach(item => {
                const dropdown = item.querySelector('.nav-dropdown');
                if (dropdown) {
                    item.addEventListener('click', function(e) {
                        if (window.innerWidth < 1024) {
                            e.preventDefault();
                            dropdown.classList.toggle('hidden');
                        }
                    });
                }
            });
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 1024) {
                    nav.classList.remove('hidden');
                    nav.classList.add('lg:flex');
                    document.querySelectorAll('.nav-dropdown').forEach(dropdown => {
                        dropdown.classList.add('hidden');
                    });
                } else {
                    nav.classList.add('hidden');
                }
            });
        });
    </script>





    <script id="datetime-script">
        function updateDateTime() {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                timeZone: 'Asia/Manila'
            };
            document.getElementById('live-datetime').textContent = now.toLocaleDateString('en-US', options);
        }
        document.addEventListener('DOMContentLoaded', function() {
            updateDateTime();
            setInterval(updateDateTime, 1000);
        });
    </script>





    <script id="slider-script">
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.slide');
            const dots = document.querySelectorAll('.slider-dot');
            const prevBtn = document.getElementById('prevSlide');
            const nextBtn = document.getElementById('nextSlide');
            let currentSlide = 0;
            let slideInterval;

            function showSlide(index) {
                slides.forEach(slide => slide.classList.remove('active'));
                dots.forEach(dot => dot.classList.remove('active'));
                slides[index].classList.add('active');
                dots[index].classList.add('active');
                currentSlide = index;
            }

            function nextSlide() {
                const next = (currentSlide + 1) % slides.length;
                showSlide(next);
            }

            function prevSlide() {
                const prev = (currentSlide - 1 + slides.length) % slides.length;
                showSlide(prev);
            }

            function startSlideshow() {
                slideInterval = setInterval(nextSlide, 5000);
            }

            function stopSlideshow() {
                clearInterval(slideInterval);
            }
            nextBtn.addEventListener('click', () => {
                nextSlide();
                stopSlideshow();
                startSlideshow();
            });
            prevBtn.addEventListener('click', () => {
                prevSlide();
                stopSlideshow();
                startSlideshow();
            });
            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    showSlide(index);
                    stopSlideshow();
                    startSlideshow();
                });
            });
            document.querySelector('.slider-container').addEventListener('mouseenter', stopSlideshow);
            document.querySelector('.slider-container').addEventListener('mouseleave', startSlideshow);
            dots[0].classList.add('active');
            startSlideshow();
        });
    </script>


    <!-- FOR SCN -->
    <script id="accordion-script">
        document.addEventListener("DOMContentLoaded", function() {
            const accordionButtons = document.querySelectorAll(".accordion-button");
            accordionButtons.forEach((button) => {
                button.addEventListener("click", function() {
                    const target = this.getAttribute("data-target");
                    const content = document.getElementById(target);
                    const icon = this.querySelector("i");
                    if (content.classList.contains("active")) {
                        content.classList.remove("active");
                        icon.style.transform = "rotate(0deg)";
                    } else {
                        document.querySelectorAll(".accordion-content").forEach((item) => {
                            item.classList.remove("active");
                        });
                        document.querySelectorAll(".accordion-button i").forEach((item) => {
                            item.style.transform = "rotate(0deg)";
                        });
                        content.classList.add("active");
                        icon.style.transform = "rotate(180deg)";
                    }
                });
            });
        });
    </script>
    <script id="tab-script">
        document.addEventListener("DOMContentLoaded", function() {
            const tabButtons = document.querySelectorAll(".tab-button");
            const tabContents = document.querySelectorAll(".tab-content");
            tabButtons.forEach((button) => {
                button.addEventListener("click", function() {
                    const tabId = this.getAttribute("data-tab");
                    tabButtons.forEach((btn) => {
                        btn.classList.remove("active", "border-primary", "text-primary");
                        btn.classList.add("text-gray-600");
                    });
                    tabContents.forEach((content) => {
                        content.classList.remove("active");
                    });
                    this.classList.add("active", "border-primary", "text-primary");
                    this.classList.remove("text-gray-600");
                    document.getElementById(tabId).classList.add("active");
                });
            });
        });
    </script>





    <!-- FOR GALLERY -->
    <script id="gallery-functionality">
        document.addEventListener("DOMContentLoaded", function() {
            const filterButtons = document.querySelectorAll(".filter-btn");
            const albumCards = document.querySelectorAll(".album-card");
            const searchInput = document.getElementById("search-albums");
            const sortSelect = document.getElementById("sort-albums");
            const albumModal = document.getElementById("album-modal");
            const zoomOverlay = document.getElementById("zoom-overlay");
            const albumsContainer = document.getElementById("albums-container");
            const albumData = {
                "Oath Taking Ceremony 2024": {
                    photos: [
                        "https://readdy.ai/api/search-image?query=formal%20oath%20ceremony%20with%20Filipino%20officials%20raising%20right%20hands%20in%20government%20office%2C%20solemn%20atmosphere%20with%20Philippine%20flag%20and%20seals&width=400&height=300&seq=oath1&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=new%20government%20appointees%20signing%20official%20documents%20at%20ceremony%20with%20witnesses%20and%20officials%20present&width=400&height=300&seq=oath2&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=group%20photo%20of%20newly%20sworn%20officials%20with%20Solicitor%20General%20in%20formal%20government%20setting&width=400&height=300&seq=oath3&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=ceremonial%20handshake%20between%20Solicitor%20General%20and%20new%20appointee%20after%20oath%20taking&width=400&height=300&seq=oath4&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=close%20up%20of%20official%20signing%20oath%20documents%20with%20government%20seal%20visible&width=400&height=300&seq=oath5&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=wide%20shot%20of%20oath%20taking%20ceremony%20venue%20with%20attendees%20and%20decorative%20elements&width=400&height=300&seq=oath6&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=family%20members%20and%20guests%20watching%20oath%20taking%20ceremony%20in%20formal%20government%20setting&width=400&height=300&seq=oath7&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=official%20photographer%20capturing%20moments%20during%20oath%20taking%20ceremony&width=400&height=300&seq=oath8&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=post%20ceremony%20celebration%20with%20new%20appointees%20and%20their%20families&width=400&height=300&seq=oath9&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=formal%20portrait%20of%20newly%20sworn%20officials%20in%20front%20of%20government%20seal&width=400&height=300&seq=oath10&orientation=landscape",
                    ],
                },
                "Legal Excellence Awards Night": {
                    photos: [
                        "https://readdy.ai/api/search-image?query=elegant%20awards%20ceremony%20stage%20with%20podium%20and%20trophy%20display%20in%20luxury%20hotel%20ballroom&width=400&height=300&seq=awards1&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=Filipino%20lawyer%20receiving%20award%20trophy%20from%20Solicitor%20General%20on%20stage%20with%20applause&width=400&height=300&seq=awards2&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=formal%20dinner%20reception%20with%20legal%20professionals%20in%20evening%20wear%20celebrating%20achievements&width=400&height=300&seq=awards3&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=keynote%20speaker%20at%20podium%20addressing%20audience%20of%20lawyers%20and%20legal%20professionals&width=400&height=300&seq=awards4&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=display%20of%20legal%20excellence%20awards%20trophies%20and%20certificates%20on%20elegant%20table&width=400&height=300&seq=awards5&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=networking%20session%20during%20awards%20night%20with%20legal%20professionals%20in%20formal%20attire&width=400&height=300&seq=awards6&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=entertainment%20performance%20during%20awards%20dinner%20in%20grand%20ballroom&width=400&height=300&seq=awards7&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=group%20photo%20of%20all%20award%20recipients%20on%20stage%20with%20officials&width=400&height=300&seq=awards8&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=candid%20shots%20of%20attendees%20enjoying%20the%20awards%20ceremony%20evening&width=400&height=300&seq=awards9&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=closing%20ceremony%20with%20all%20participants%20gathered%20for%20final%20celebration&width=400&height=300&seq=awards10&orientation=landscape",
                    ],
                },
                "International Legal Summit": {
                    photos: [
                        "https://readdy.ai/api/search-image?query=international%20conference%20hall%20with%20flags%20of%20multiple%20countries%20and%20delegates%20in%20formal%20discussion&width=400&height=300&seq=summit1&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=panel%20discussion%20with%20international%20legal%20experts%20and%20Filipino%20officials%20at%20conference%20table&width=400&height=300&seq=summit2&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=signing%20ceremony%20of%20international%20legal%20cooperation%20agreement%20with%20diplomatic%20representatives&width=400&height=300&seq=summit3&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=breakout%20session%20with%20international%20lawyers%20discussing%20legal%20frameworks&width=400&height=300&seq=summit4&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=welcome%20reception%20for%20international%20delegates%20with%20cultural%20performances&width=400&height=300&seq=summit5&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=exhibition%20area%20showcasing%20legal%20technologies%20and%20innovations&width=400&height=300&seq=summit6&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=bilateral%20meeting%20between%20Philippine%20officials%20and%20international%20counterparts&width=400&height=300&seq=summit7&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=press%20conference%20with%20international%20media%20covering%20the%20summit&width=400&height=300&seq=summit8&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=networking%20coffee%20break%20between%20summit%20sessions&width=400&height=300&seq=summit9&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=closing%20ceremony%20group%20photo%20with%20all%20international%20delegates&width=400&height=300&seq=summit10&orientation=landscape",
                    ],
                },
                "Advanced Legal Training Program": {
                    photos: [
                        "https://readdy.ai/api/search-image?query=modern%20classroom%20setting%20with%20legal%20professionals%20attending%20advanced%20training&width=400&height=300&seq=training1&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=interactive%20workshop%20session%20with%20lawyers%20practicing%20legal%20procedures&width=400&height=300&seq=training2&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=expert%20lecturer%20presenting%20case%20studies%20to%20attentive%20legal%20audience&width=400&height=300&seq=training3&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=group%20discussion%20among%20lawyers%20analyzing%20complex%20legal%20scenarios&width=400&height=300&seq=training4&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=practical%20exercise%20session%20in%20mock%20courtroom%20setting&width=400&height=300&seq=training5&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=legal%20research%20training%20using%20digital%20resources%20and%20databases&width=400&height=300&seq=training6&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=mentoring%20session%20between%20senior%20and%20junior%20lawyers&width=400&height=300&seq=training7&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=presentation%20of%20certificates%20at%20training%20program%20completion&width=400&height=300&seq=training8&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=networking%20session%20during%20training%20program%20break&width=400&height=300&seq=training9&orientation=landscape",
                        "https://readdy.ai/api/search-image?query=final%20group%20project%20presentation%20by%20training%20participants&width=400&height=300&seq=training10&orientation=landscape",
                    ],
                },
            };
            let currentPhotoIndex = 0;
            let currentAlbumPhotos = [];
            filterButtons.forEach((button) => {
                button.addEventListener("click", function() {
                    filterButtons.forEach((btn) => btn.classList.remove("active"));
                    this.classList.add("active");
                    const filter = this.getAttribute("data-filter");
                    filterAlbums(filter);
                });
            });

            function filterAlbums(category) {
                albumCards.forEach((card) => {
                    if (
                        category === "all" ||
                        card.getAttribute("data-category") === category
                    ) {
                        card.style.display = "block";
                    } else {
                        card.style.display = "none";
                    }
                });
            }
            searchInput.addEventListener("input", function() {
                const searchTerm = this.value.toLowerCase();
                albumCards.forEach((card) => {
                    const title = card.getAttribute("data-title").toLowerCase();
                    if (title.includes(searchTerm)) {
                        card.style.display = "block";
                    } else {
                        card.style.display = "none";
                    }
                });
            });
            sortSelect.addEventListener("change", function() {
                const sortBy = this.value;
                const albumArray = Array.from(albumCards);
                albumArray.sort((a, b) => {
                    switch (sortBy) {
                        case "newest":
                            return (
                                new Date(b.getAttribute("data-date")) -
                                new Date(a.getAttribute("data-date"))
                            );
                        case "oldest":
                            return (
                                new Date(a.getAttribute("data-date")) -
                                new Date(b.getAttribute("data-date"))
                            );
                        case "name":
                            return a
                                .getAttribute("data-title")
                                .localeCompare(b.getAttribute("data-title"));
                        case "photos":
                            return (
                                parseInt(b.getAttribute("data-photos")) -
                                parseInt(a.getAttribute("data-photos"))
                            );
                        default:
                            return 0;
                    }
                });
                albumArray.forEach((card) => albumsContainer.appendChild(card));
            });
            albumCards.forEach((card) => {
                card.addEventListener("click", function() {
                    const title = this.getAttribute("data-title");
                    const date = this.getAttribute("data-date");
                    const photoCount = this.getAttribute("data-photos");
                    openAlbumModal(title, date, photoCount);
                });
            });

            function openAlbumModal(title, date, photoCount) {
                document.getElementById("modal-album-title").textContent = title;
                document.getElementById("modal-album-info").textContent =
                    `${new Date(date).toLocaleDateString("en-US", { year: "numeric", month: "long", day: "numeric" })} • ${photoCount} photos`;
                const photosContainer = document.getElementById("modal-photos-container");
                photosContainer.innerHTML = "";
                const photos = albumData[title]?.photos || [];
                currentAlbumPhotos = photos;
                if (photos.length === 0) {
                    for (let i = 1; i <= Math.min(parseInt(photoCount), 12); i++) {
                        const photoDiv = document.createElement("div");
                        photoDiv.className =
                            "photo-item relative overflow-hidden rounded-lg cursor-pointer";
                        photoDiv.innerHTML = `
<img src="https://readdy.ai/api/search-image?query=professional%20government%20office%20scene%20related%20to%20$%7Btitle.toLowerCase%28%29.replace%28%2F%5Cs%20%2Fg%2C%20%20%29%7D%20with%20Filipino%20officials%20and%20formal%20setting&width=300&height=240&seq=photo${i}&orientation=landscape"
alt="Photo ${i}" class="w-full h-32 object-cover hover:scale-110 transition-transform duration-300">
`;
                        photoDiv.addEventListener("click", () =>
                            openZoom(photoDiv.querySelector("img").src, i - 1),
                        );
                        photosContainer.appendChild(photoDiv);
                    }
                    currentAlbumPhotos = Array.from(
                        photosContainer.querySelectorAll("img"),
                    ).map((img) => img.src);
                } else {
                    photos.forEach((photo, index) => {
                        const photoDiv = document.createElement("div");
                        photoDiv.className =
                            "photo-item relative overflow-hidden rounded-lg cursor-pointer";
                        photoDiv.innerHTML = `
<img src="${photo}" alt="Photo ${index + 1}" class="w-full h-32 object-cover hover:scale-110 transition-transform duration-300">
`;
                        photoDiv.addEventListener("click", () => openZoom(photo, index));
                        photosContainer.appendChild(photoDiv);
                    });
                }
                albumModal.classList.add("active");
            }

            function openZoom(imageSrc, photoIndex) {
                currentPhotoIndex = photoIndex;
                document.getElementById("zoom-image").src = imageSrc;
                document.getElementById("photo-counter").textContent =
                    `${photoIndex + 1} / ${currentAlbumPhotos.length}`;
                zoomOverlay.classList.add("active");
            }
            document
                .getElementById("close-album-modal")
                .addEventListener("click", function() {
                    albumModal.classList.remove("active");
                });
            document.getElementById("close-zoom").addEventListener("click", function() {
                zoomOverlay.classList.remove("active");
            });
            document.getElementById("prev-photo").addEventListener("click", function() {
                if (currentPhotoIndex > 0) {
                    currentPhotoIndex--;
                    document.getElementById("zoom-image").src =
                        currentAlbumPhotos[currentPhotoIndex];
                    document.getElementById("photo-counter").textContent =
                        `${currentPhotoIndex + 1} / ${currentAlbumPhotos.length}`;
                }
            });
            document.getElementById("next-photo").addEventListener("click", function() {
                if (currentPhotoIndex < currentAlbumPhotos.length - 1) {
                    currentPhotoIndex++;
                    document.getElementById("zoom-image").src =
                        currentAlbumPhotos[currentPhotoIndex];
                    document.getElementById("photo-counter").textContent =
                        `${currentPhotoIndex + 1} / ${currentAlbumPhotos.length}`;
                }
            });
            albumModal.addEventListener("click", function(e) {
                if (e.target === albumModal) {
                    albumModal.classList.remove("active");
                }
            });
            zoomOverlay.addEventListener("click", function(e) {
                if (e.target === zoomOverlay) {
                    zoomOverlay.classList.remove("active");
                }
            });
            document.addEventListener("keydown", function(e) {
                if (zoomOverlay.classList.contains("active")) {
                    if (e.key === "Escape") {
                        zoomOverlay.classList.remove("active");
                    } else if (e.key === "ArrowLeft" && currentPhotoIndex > 0) {
                        currentPhotoIndex--;
                        document.getElementById("zoom-image").src =
                            currentAlbumPhotos[currentPhotoIndex];
                        document.getElementById("photo-counter").textContent =
                            `${currentPhotoIndex + 1} / ${currentAlbumPhotos.length}`;
                    } else if (
                        e.key === "ArrowRight" &&
                        currentPhotoIndex < currentAlbumPhotos.length - 1
                    ) {
                        currentPhotoIndex++;
                        document.getElementById("zoom-image").src =
                            currentAlbumPhotos[currentPhotoIndex];
                        document.getElementById("photo-counter").textContent =
                            `${currentPhotoIndex + 1} / ${currentAlbumPhotos.length}`;
                    }
                } else if (albumModal.classList.contains("active") && e.key === "Escape") {
                    albumModal.classList.remove("active");
                }
            });
        });
    </script>


</body>

</html>