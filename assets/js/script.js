
// BLOOME FLORIST - MAIN JAVASCRIPT

// Data dummy produk untuk pengembangan dan pengujian frontend.
const dummyProducts = [
    {
        id: 1,
        name: "Rose Bouquet",
        category: "Rose",
        description: "Buket bunga mawar merah yang elegan untuk orang tersayang.",
        price: 150000,
        stock: 15,
        image: "https://images.unsplash.com/photo-1494972308805-463bc619d34e?w=600"
    },
    {
        id: 2,
        name: "Sunflower Bouquet",
        category: "Sunflower",
        description: "Buket bunga matahari yang ceria dan penuh energi positif.",
        price: 125000,
        stock: 12,
        image: "https://images.unsplash.com/photo-1597848212624-e6c3c7b4e0c7?w=600"
    },
    {
        id: 3,
        name: "Lily Arrangement",
        category: "Lily",
        description: "Rangkaian bunga lily yang anggun dan menawan.",
        price: 200000,
        stock: 10,
        image: "https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=600"
    },
    {
        id: 4,
        name: "Baby Breath Bouquet",
        category: "Baby Breath",
        description: "Buket baby breath dengan tampilan minimalis dan romantis.",
        price: 100000,
        stock: 20,
        image: "https://images.unsplash.com/photo-1525310072745-f49212b5ac6d?w=600"
    },
    {
        id: 5,
        name: "Tulip Bouquet",
        category: "Tulip",
        description: "Buket tulip dengan perpaduan warna yang cantik.",
        price: 250000,
        stock: 8,
        image: "https://images.unsplash.com/photo-1520763185298-1b434c919102?w=600"
    },
    {
        id: 6,
        name: "Mixed Flower Bouquet",
        category: "Mixed Flowers",
        description: "Kombinasi berbagai bunga segar untuk momen spesial.",
        price: 175000,
        stock: 14,
        image: "https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=600"
    }
];

window.dummyProducts = dummyProducts;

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
