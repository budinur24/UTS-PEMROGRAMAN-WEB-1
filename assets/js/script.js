
// BLOOME FLORIST - MAIN JAVASCRIPT

document.addEventListener("DOMContentLoaded", function () {

    console.log("BLOOMÉ FLORIST berhasil dimuat!");

    // Animasi sederhana ketika elemen terlihat
    const cards = document.querySelectorAll(
        ".product-card, .category-card"
    );

    const observer = new IntersectionObserver(
        function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {
                    entry.target.classList.add("show-element");
                    observer.unobserve(entry.target);
                }

            });

        },
        {
            threshold: 0.1
        }
    );

    cards.forEach(function (card) {
        card.classList.add("animate-element");
        observer.observe(card);
    });

});

// =====================================
// LOGIN VALIDATION
// =====================================

const loginForm = document.getElementById("loginForm");

if (loginForm) {

    loginForm.addEventListener("submit", function (event) {

        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value;

        if (email === "" && password === "") {

            event.preventDefault();
            alert("Email dan password wajib diisi.");

        } else if (email === "") {

            event.preventDefault();
            alert("Email wajib diisi.");

        } else if (!email.includes("@") || !email.includes(".")) {

            event.preventDefault();
            alert("Format email tidak valid.");

        } else if (password === "") {

            event.preventDefault();
            alert("Password wajib diisi.");

        }

    });

}


// =====================================
// REGISTRATION VALIDATION
// =====================================

const registerForm = document.getElementById("registerForm");

if (registerForm) {

    registerForm.addEventListener("submit", function (event) {

        const name = document.getElementById("name").value.trim();
        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value;
        const confirmPassword =
            document.getElementById("confirm_password").value;

        if (name === "" || email === "" ||
            password === "" || confirmPassword === "") {

            event.preventDefault();
            alert("Semua kolom wajib diisi.");

        } else if (!email.includes("@") || !email.includes(".")) {

            event.preventDefault();
            alert("Format email tidak valid.");

        } else if (password.length < 8) {

            event.preventDefault();
            alert("Password minimal 8 karakter.");

        } else if (password !== confirmPassword) {

            event.preventDefault();
            alert("Konfirmasi password tidak sesuai.");

        }

    });

}

// =====================================
// ADMIN DASHBOARD SIDEBAR
// =====================================

const sidebarToggle = document.getElementById("sidebarToggle");

const dashboardSidebar = document.getElementById("dashboardSidebar");

if (sidebarToggle && dashboardSidebar) {

    sidebarToggle.addEventListener("click", function () {

        dashboardSidebar.classList.toggle("sidebar-open");

    });

    // Menutup sidebar setelah menu dipilih di perangkat mobile
    const sidebarLinks = dashboardSidebar.querySelectorAll("a");

    sidebarLinks.forEach(function (link) {

        link.addEventListener("click", function () {

            dashboardSidebar.classList.remove("sidebar-open");

        });

    });

}
