<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Desa Manimbahoi')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@glidejs/glide/dist/css/glide.core.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@glidejs/glide/dist/css/glide.theme.min.css" />

    <style>
        /* CSS Tambahan */
        .dropdown-menu { transition: opacity 0.3s ease, transform 0.3s ease; }
        .glide__arrow { background-color: rgba(255, 255, 255, 0.8); border: 1px solid #ddd; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); color: #333; width: 40px; height: 40px; border-radius: 50%; }
        .glide__arrow:hover { background-color: white; }
        .glide__arrow--left { left: -20px; }
        .glide__arrow--right { right: -20px; }
        @media (max-width: 768px) {
            .glide__arrow--left { left: 10px; }
            .glide__arrow--right { right: 10px; }
        }
        .reveal-on-scroll { opacity: 0; transform: translateY(30px); transition: opacity 0.8s ease-out, transform 0.8s ease-out; }
        .reveal-on-scroll.is-visible { opacity: 1; transform: translateY(0); }
        .batas-wilayah-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .batas-wilayah-card:hover { transform: translateY(-10px); box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1); }

         #modal-img {
            cursor: zoom-in;
            transition: transform 0.3s ease;
        }
        #modal-img.is-zoomed {
            transform: scale(1.5);
            cursor: zoom-out;
        }
        .fade-in-up {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease-out forwards;
        }
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <script>
        // Kustomisasi Tailwind
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { poppins: ["Poppins", "sans-serif"], },
                    colors: { primary: "#22c55e", secondary: "#3b82f6", accent: "#f59e0b", dark: "#1f2937", },
                },
            },
        };
    </script>
</head>
<body class="font-poppins bg-gray-50 text-gray-800">

    @include('layouts.partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('layouts.partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/@glidejs/glide"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Mobile Menu Overlay
            const mobileMenuButton = document.getElementById("mobile-menu-button");
            const mobileMenu = document.getElementById("mobile-menu");
            const closeMenuButton = document.getElementById("close-menu-button");
            const mobileMenuLinks = mobileMenu.querySelectorAll("a, button");

            function openMenu() {
                mobileMenu.classList.remove("hidden");
                document.body.classList.add("overflow-hidden");
            }

            function closeMenu() {
                mobileMenu.classList.add("hidden");
                document.body.classList.remove("overflow-hidden");
            }

            mobileMenuButton.addEventListener("click", openMenu);
            closeMenuButton.addEventListener("click", closeMenu);
            mobileMenuLinks.forEach((link) => {
                link.addEventListener("click", (e) => {
                    if (link.tagName.toLowerCase() === "a") {
                        closeMenu();
                    }
                });
            });

            // Desktop Dropdown (CLICK-BASED)
            const dropdowns = document.querySelectorAll(".dropdown");
            dropdowns.forEach((dropdown) => {
                const toggle = dropdown.querySelector(".dropdown-toggle");
                const menu = dropdown.querySelector(".dropdown-menu");

                toggle.addEventListener("click", function (event) {
                    event.stopPropagation();
                    document.querySelectorAll(".dropdown-menu").forEach((otherMenu) => {
                        if (otherMenu !== menu) {
                            otherMenu.classList.add("hidden");
                        }
                    });
                    menu.classList.toggle("hidden");
                });
            });

            window.addEventListener("click", function (e) {
                document.querySelectorAll(".dropdown-menu").forEach((menu) => {
                    if (!menu.classList.contains("hidden")) {
                        menu.classList.add("hidden");
                    }
                });
            });

            // Mobile Accordion
            const mobileDropdownToggles = document.querySelectorAll(".mobile-dropdown-toggle");
            mobileDropdownToggles.forEach((toggle) => {
                toggle.addEventListener("click", () => {
                    const menu = toggle.nextElementSibling;
                    const icon = toggle.querySelector("i");
                    menu.classList.toggle("hidden");
                    icon.classList.toggle("rotate-180");
                });
            });

            // Scroll Animation
            const revealElements = document.querySelectorAll(".reveal-on-scroll");
            const revealObserver = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add("is-visible");
                            revealObserver.unobserve(entry.target);
                        }
                    });
                },
                {
                    threshold: 0.1,
                }
            );

            revealElements.forEach((element) => {
                revealObserver.observe(element);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
