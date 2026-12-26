document.addEventListener("DOMContentLoaded", function () {

        // 1. Mobile Menu
    const menuBtn = document.querySelector(".menu-btn, .hamburger, #menuBtn");
    const navLinks = document.querySelector(".nav-links, .navbar ul, #navLinks");
    if (menuBtn && navLinks) {
        menuBtn.addEventListener("click", function () {
            navLinks.classList.toggle("active");
            navLinks.classList.toggle("show");
            menuBtn.textContent = navLinks.classList.contains("active") ? "✕" : "☰";
        });
    }

    // 2. Course Search Filter
    const searchInput = document.querySelector("#courseSearch, .search-input, input[type='search']");
    const courseCards = document.querySelectorAll(".course-card, .prof-course");
    if (searchInput && courseCards.length) {
        searchInput.addEventListener("keyup", function () {
            const value = this.value.toLowerCase().trim();
            courseCards.forEach(function (card) {
                card.style.display = card.innerText.toLowerCase().includes(value) ? "" : "none";
            });
        });
    }

    // 3. Category Filter Buttons
    const filterBtns = document.querySelectorAll(".filter-btn, .category-btn");
    filterBtns.forEach(function (btn) {
        btn.addEventListener("click", function () {
            filterBtns.forEach(b => b.classList.remove("active"));
            this.classList.add("active");
            const filter = this.innerText.toLowerCase().trim();
            courseCards.forEach(function (card) {
                const show = filter === "all" || card.innerText.toLowerCase().includes(filter);
                card.style.display = show ? "" : "none";
            });
        });
    });

    // 4. FAQ Accordion
    document.querySelectorAll(".faq-question, .faq-item h3, .accordion-btn").forEach(function (item) {
        item.addEventListener("click", function () {
            const answer = this.nextElementSibling;
            if (answer) {
                answer.style.display = answer.style.display === "block" ? "none" : "block";
            }
        });
    });

    // 5. Counter Animation (50,000+ Students)
    const counters = document.querySelectorAll(".counter, .stat-number, [data-count]");
    counters.forEach(function (counter) {
        const target = parseInt(counter.getAttribute("data-count") || counter.innerText.replace(/[^0-9]/g, ""));
        if (!target) return;
        let count = 0;
        const step = Math.ceil(target / 60);
        const timer = setInterval(function () {
            count += step;
            if (count >= target) {
                count = target;
                clearInterval(timer);
            }
            counter.innerText = count.toLocaleString() + "+";
        }, 30);
    });

    // 6. Form Validation (Login / Signup / Contact)
    document.querySelectorAll("form").forEach(function (form) {
        form.addEventListener("submit", function (e) {
            const email = form.querySelector("input[type='email']");
            const password = form.querySelector("input[type='password']");
            if (email && !email.value.includes("@")) {
                e.preventDefault();
                alert("Please enter a valid email address.");
                email.focus();
                return;
            }
            if (password && password.value.length < 6) {
                e.preventDefault();
                alert("Password must be at least 6 characters.");
                password.focus();
            }
        });
    });

    // 7. Show / Hide Password
    document.querySelectorAll(".toggle-password").forEach(function (btn) {
        btn.addEventListener("click", function () {
            const input = this.previousElementSibling;
            if (input) input.type = input.type === "password" ? "text" : "password";
        });
    });

    // 8. Newsletter Subscribe
    const newsletter = document.querySelector(".newsletter-form, #newsletterForm");
    if (newsletter) {
        newsletter.addEventListener("submit", function (e) {
            e.preventDefault();
            alert("Thank you for subscribing to EduNova!");
            this.reset();
        });
    }

    // 9. Confirm Before Delete / Enroll
    document.querySelectorAll(".delete-btn").forEach(function (btn) {
        btn.addEventListener("click", function (e) {
            if (!confirm("Are you sure you want to delete this?")) e.preventDefault();
        });
    });

    // 10. Back To Top Button
    const topBtn = document.createElement("button");
    topBtn.innerHTML = "↑";
    topBtn.id = "backToTop";
    topBtn.style.cssText = "position:fixed;bottom:25px;right:25px;width:45px;height:45px;border:none;border-radius:50%;background:#6c3ce9;color:#fff;font-size:20px;cursor:pointer;display:none;z-index:999;box-shadow:0 5px 15px rgba(0,0,0,.3)";
    document.body.appendChild(topBtn);
    window.addEventListener("scroll", function () {
        topBtn.style.display = window.scrollY > 300 ? "block" : "none";
    });
    topBtn.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
    });

    // 11. Quiz Timer (Quiz page ke liye)
    const quizTimer = document.querySelector("#quizTimer");
    if (quizTimer) {
        let time = parseInt(quizTimer.getAttribute("data-time") || "600");
        const quizForm = document.querySelector("#quizForm");
        const interval = setInterval(function () {
            const m = Math.floor(time / 60);
            const s = time % 60;
            quizTimer.innerText = m + ":" + (s < 10 ? "0" : "") + s;
            if (time <= 0) {
                clearInterval(interval);
                alert("Time is over! Your quiz is being submitted.");
                if (quizForm) quizForm.submit();
            }
            time--;
        }, 1000);
    }

    // 12. Active Nav Link
    const currentPage = window.location.pathname.split("/").pop();
    document.querySelectorAll(".nav-links a, .navbar a").forEach(function (link) {
        if (link.getAttribute("href") === currentPage) link.classList.add("active");
    });

});