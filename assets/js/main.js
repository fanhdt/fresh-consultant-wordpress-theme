document.addEventListener("DOMContentLoaded", () => {

    /* =========================================
       NAVBAR
    ========================================= */
    const header = document.querySelector(".site-header");

    if (header) {
        const mobileQuery = window.matchMedia("(max-width: 1150px)");
        const darkAreas = document.querySelectorAll(
            ".page-hero, .detail-hero, .registration-hero, .site-footer"
        );
        const menuToggle = header.querySelector(".menu-toggle");
        const search = header.querySelector(".header-search");
        let lastScroll = window.scrollY;

        const setMenu = (open) => {
            header.classList.toggle("is-menu-open", open);

            if (menuToggle) {
                menuToggle.setAttribute("aria-expanded", String(open));
            }

            if (open) {
                header.classList.remove("is-hidden");
                if (search) search.open = false;
            }
        };

        const updateHeader = () => {
            const current = Math.max(window.scrollY, 0);
            const keepVisible = mobileQuery.matches
                || header.classList.contains("is-menu-open")
                || search?.open;

            if (current <= header.offsetHeight || keepVisible) {
                header.classList.remove("is-hidden");
            } else if (Math.abs(current - lastScroll) > 5) {
                header.classList.toggle("is-hidden", current > lastScroll);
            }

            lastScroll = current;

            // Cek apakah di belakang navbar area gelap atau terang
            const headerTop = parseFloat(getComputedStyle(header).top) || 0;
            const checkPoint = headerTop + header.offsetHeight / 2;

            // Di paling atas halaman (termasuk saat overscroll) hero selalu ada di belakang navbar
            const hasHero = document.querySelector(".page-hero, .detail-hero, .registration-hero");
            const atTop = window.scrollY <= 10 && hasHero;

            const onDark = atTop || Array.from(darkAreas).some((area) => {
                const rect = area.getBoundingClientRect();
                return rect.top <= checkPoint && rect.bottom >= checkPoint;
            });

            header.classList.toggle("is-on-light", !onDark);
        };

        menuToggle?.addEventListener("click", () => {
            setMenu(!header.classList.contains("is-menu-open"));
        });

        // Tutup menu: klik link, klik di luar, tombol Esc, atau layar melebar
        header.querySelectorAll(".main-navigation a").forEach((link) => {
            link.addEventListener("click", () => setMenu(false));
        });

        document.addEventListener("click", (event) => {
            if (!header.contains(event.target)) setMenu(false);
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && header.classList.contains("is-menu-open")) {
                setMenu(false);
                menuToggle?.focus();
            }
        });

        search?.addEventListener("toggle", () => {
            if (search.open) setMenu(false);
        });

        window.matchMedia("(min-width: 1151px)").addEventListener("change", (event) => {
            if (event.matches) setMenu(false);
        });

        window.addEventListener("scroll", updateHeader, { passive: true });
        window.addEventListener("resize", updateHeader);
        // Navbar tetap muncul saat dinavigasi pakai keyboard
        header.addEventListener("focusin", () => header.classList.remove("is-hidden"));
        updateHeader();
    }


    /* =========================================
       FILTER, PENCARIAN, PAGINATION PELATIHAN
       Satu search + filter untuk semua kelompok [data-group].
       Kelompok tanpa hasil otomatis disembunyikan.
       Pagination dihitung per kelompok.
    ========================================= */
    document.querySelectorAll("[data-training-section]").forEach((section) => {
        const PER_PAGE = 12;

        const role = (name) => section.querySelector(`[data-role="${name}"]`);
        const filter = (name) => section.querySelector(`[data-filter="${name}"]`);

        const searchForm = role("search-form");
        const keywordInput = role("keyword");
        const resetButton = role("reset");
        const emptyMessage = role("empty");

        const category = filter("category");
        const method = filter("method");
        const locationSelect = filter("location");
        const sort = filter("sort");

        const groupElements = Array.from(section.querySelectorAll("[data-group]"));

        // Belum ada pelatihan sama sekali
        if (!groupElements.length || !searchForm || !keywordInput || !resetButton ||
            !emptyMessage || !category || !method || !locationSelect || !sort) {
            return;
        }

        const selects = [category, method, locationSelect, sort];

        const groups = groupElements.map((el) => ({
            el,
            grid: el.querySelector('[data-role="grid"]'),
            count: el.querySelector('[data-role="group-count"]'),
            pagination: el.querySelector('[data-role="pagination"]'),
            cards: Array.from(el.querySelectorAll(".training-card")),
            page: 1,
        }));

        // Kunci tinggi grid setinggi satu halaman penuh agar tidak menyusut saat ganti halaman
        const lockGridHeight = (group, resultCount) => {
            const first = group.cards.find((card) => !card.hidden);

            if (group.cards.length <= PER_PAGE || resultCount === 0 || !first) {
                group.grid.style.minHeight = "";
                return;
            }

            const style = getComputedStyle(group.grid);
            const columns = style.gridTemplateColumns.split(" ").length;
            const rows = Math.ceil(PER_PAGE / columns);
            const gap = parseFloat(style.rowGap) || 0;

            group.grid.style.minHeight = `${rows * first.offsetHeight + (rows - 1) * gap}px`;
        };

        const goToPage = (group, page) => {
            group.page = page;
            render();
            const top = group.el.getBoundingClientRect().top + window.scrollY - 140;
            window.scrollTo({ top, behavior: "smooth" });
        };

        const renderPagination = (group, totalPages) => {
            const nav = group.pagination;
            nav.innerHTML = "";
            nav.hidden = totalPages <= 1;
            if (totalPages <= 1) return;

            const addButton = (label, page, { className = "", disabled = false, ariaLabel = "" } = {}) => {
                const button = document.createElement("button");
                button.type = "button";
                button.className = `page-btn ${className}`.trim();
                button.textContent = label;
                button.disabled = disabled;
                if (ariaLabel) button.setAttribute("aria-label", ariaLabel);
                if (className.includes("is-active")) button.setAttribute("aria-current", "page");
                button.addEventListener("click", () => goToPage(group, page));
                nav.appendChild(button);
            };

            addButton("‹", group.page - 1, {
                className: "is-arrow",
                disabled: group.page === 1,
                ariaLabel: "Halaman sebelumnya",
            });

            let last = 0;
            for (let p = 1; p <= totalPages; p++) {
                const show = totalPages <= 7 || p === 1 || p === totalPages ||
                    Math.abs(p - group.page) <= 1;
                if (!show) continue;

                if (p - last > 1) {
                    const gap = document.createElement("span");
                    gap.className = "page-ellipsis";
                    gap.textContent = "…";
                    nav.appendChild(gap);
                }

                addButton(String(p), p, { className: p === group.page ? "is-active" : "" });
                last = p;
            }

            addButton("›", group.page + 1, {
                className: "is-arrow",
                disabled: group.page === totalPages,
                ariaLabel: "Halaman berikutnya",
            });
        };

        const renderGroup = (group, keyword) => {
            const filtered = group.cards.filter((card) => {
                const title = card.dataset.title.toLowerCase();
                const categories = card.dataset.category.split(" ").filter(Boolean);

                return (
                    (!keyword || title.includes(keyword)) &&
                    (!category.value || categories.includes(category.value)) &&
                    (!method.value || card.dataset.method === method.value) &&
                    (!locationSelect.value || card.dataset.location === locationSelect.value)
                );
            });

            if (sort.value === "az") {
                filtered.sort((a, b) => a.dataset.title.localeCompare(b.dataset.title));
            } else if (sort.value === "za") {
                filtered.sort((a, b) => b.dataset.title.localeCompare(a.dataset.title));
            }

            const totalPages = Math.max(1, Math.ceil(filtered.length / PER_PAGE));
            group.page = Math.min(group.page, totalPages);

            const start = (group.page - 1) * PER_PAGE;
            const visible = filtered.slice(start, start + PER_PAGE);

            group.cards.forEach((card) => { card.hidden = true; });
            visible.forEach((card) => {
                card.hidden = false;
                group.grid.appendChild(card);
            });

            // Kelompok tanpa hasil disembunyikan seluruhnya (judul ikut hilang)
            group.el.hidden = filtered.length === 0;
            group.count.textContent = `${filtered.length} Pelatihan`;
            lockGridHeight(group, filtered.length);
            renderPagination(group, totalPages);

            return filtered.length;
        };

        const render = () => {
            const keyword = keywordInput.value.trim().toLowerCase();

            const total = groups.reduce((sum, group) => sum + renderGroup(group, keyword), 0);
            emptyMessage.hidden = total > 0;

            // Tandai chip yang aktif + tampilkan tombol Reset
            selects.forEach((select) => {
                const active = select.value !== "" && select.value !== "default";
                select.closest(".filter-select")?.classList.toggle("is-active", active);
            });

            resetButton.hidden = !(keyword || selects.some((s) => s.value !== "" && s.value !== "default"));
        };

        const applyFilters = () => {
            groups.forEach((group) => { group.page = 1; });
            render();
        };

        searchForm.addEventListener("submit", (event) => {
            event.preventDefault();
            applyFilters();
        });

        keywordInput.addEventListener("input", applyFilters);
        selects.forEach((select) => select.addEventListener("change", applyFilters));

        resetButton.addEventListener("click", () => {
            keywordInput.value = "";
            selects.forEach((select) => {
                select.value = select === sort ? "default" : "";
            });
            applyFilters();
        });

        window.addEventListener("resize", () => groups.forEach((group) => lockGridHeight(
            group,
            group.cards.filter((card) => !card.hidden).length
        )));

        render();
    });


    /* =========================================
       DETAIL PELATIHAN
       Menu tab menempel di bawah navbar, aktif mengikuti scroll.
    ========================================= */
    const detailNav = document.querySelector("[data-detail-nav]");

    if (detailNav) {
        const siteHeader = document.querySelector(".site-header");
        const navList = detailNav.querySelector(".detail-nav-list");
        const navLinks = Array.from(detailNav.querySelectorAll("a[href^='#']"));
        const sections = navLinks.map((link) => document.getElementById(link.getAttribute("href").slice(1)));
        const root = document.documentElement;
        let activeIndex = -1;
        let lockUntil = 0;
        let ticking = false;

        const adminBarHeight = () => {
            const bar = document.getElementById("wpadminbar");
            return bar && getComputedStyle(bar).position === "fixed" ? bar.offsetHeight : 0;
        };

        // Navbar terlihat: tab menempel di bawahnya. Navbar bersembunyi: tab naik ke atas layar.
        const stickyTop = () => {
            const bar = adminBarHeight();
            if (!siteHeader || siteHeader.classList.contains("is-hidden")) return bar;
            return Math.max(siteHeader.getBoundingClientRect().bottom, bar);
        };

        const setActive = (index) => {
            if (index === activeIndex) return;
            activeIndex = index;

            navLinks.forEach((link, i) => {
                link.classList.toggle("is-active", i === index);
                if (i === index) {
                    link.setAttribute("aria-current", "true");
                } else {
                    link.removeAttribute("aria-current");
                }
            });

            // Di layar sempit, geser menu agar tab aktif tetap terlihat
            const link = navLinks[index];
            if (link && navList.scrollWidth > navList.clientWidth) {
                navList.scrollTo({
                    left: link.offsetLeft - (navList.clientWidth - link.offsetWidth) / 2,
                    behavior: "smooth",
                });
            }
        };

        const update = () => {
            root.style.setProperty("--detail-top", `${stickyTop()}px`);
            root.style.setProperty("--detail-nav-h", `${detailNav.offsetHeight}px`);

            if (Date.now() < lockUntil) return;

            const line = detailNav.getBoundingClientRect().bottom + 24;
            let current = 0;

            sections.forEach((section, i) => {
                if (section && section.getBoundingClientRect().top <= line) current = i;
            });

            setActive(current);
        };

        const onScroll = () => {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(() => {
                ticking = false;
                update();
            });
        };

        navLinks.forEach((link, i) => {
            link.addEventListener("click", (event) => {
                const section = sections[i];
                if (!section) return;

                event.preventDefault();

                const y = section.getBoundingClientRect().top + window.scrollY;
                // Scroll ke atas memunculkan navbar lagi, jadi tingginya ikut dihitung
                const headerSpace = y < window.scrollY && siteHeader ? siteHeader.offsetHeight : 0;
                const offset = adminBarHeight() + headerSpace + detailNav.offsetHeight + 16;

                lockUntil = Date.now() + 900;
                setActive(i);
                window.scrollTo({ top: y - offset, behavior: "smooth" });
            });
        });

        window.addEventListener("scroll", onScroll, { passive: true });
        window.addEventListener("resize", update);
        update();
    }


    /* =========================================
       FORM PENDAFTARAN
    ========================================= */
    const registrationForm = document.getElementById("registration-form");

    if (registrationForm) {
        const steps = registrationForm.querySelectorAll(".registration-step");
        const progressBars = document.querySelectorAll("[data-progress]");
        const stepCount = document.querySelector("[data-step-count]");
        const stepName = document.querySelector("[data-step-name]");

        const backButton = document.getElementById("registration-back");
        const nextButton = document.getElementById("registration-next");
        const submitButton = document.getElementById("registration-submit");

        let currentStep = 1;

        const getField = (id) => document.getElementById(id);

        const updateReview = () => {
            const trainingSelect = getField("training_id");
            const selectedTraining = trainingSelect.options[trainingSelect.selectedIndex];

            const reviewFields = {
                "review-training": selectedTraining?.textContent.trim() || "-",
                "review-count": getField("participant_count").value,
                "review-company": getField("company").value,
                "review-name": getField("contact_name").value,
                "review-email": getField("email").value,
                "review-phone": getField("phone").value,
                "review-position": getField("position").value,
                "review-message": getField("message").value,
            };

            Object.entries(reviewFields).forEach(([id, value]) => {
                getField(id).textContent = value || "-";
            });
        };

        const validateCurrentStep = () => {
            const currentPanel = registrationForm.querySelector(`[data-step="${currentStep}"]`);
            const fields = currentPanel.querySelectorAll("input[required], select[required]");

            for (const field of fields) {
                if (!field.checkValidity()) {
                    field.reportValidity();
                    field.focus();
                    return false;
                }
            }

            return true;
        };

        const showStep = (step) => {
            currentStep = step;

            steps.forEach((panel) => {
                const isActive = Number(panel.dataset.step) === step;
                panel.hidden = !isActive;
                panel.classList.toggle("active", isActive);
            });

            progressBars.forEach((bar) => {
                bar.classList.toggle("is-active", Number(bar.dataset.progress) <= step);
            });

            if (stepCount) stepCount.textContent = `Langkah ${step} dari ${steps.length}`;

            const activePanel = registrationForm.querySelector(`[data-step="${step}"]`);
            if (stepName && activePanel) stepName.textContent = activePanel.dataset.stepName || "";

            backButton.hidden = step === 1;
            nextButton.hidden = step === 3;
            submitButton.hidden = step !== 3;

            if (step === 3) {
                updateReview();
            }
        };

        nextButton.addEventListener("click", () => {
            if (!validateCurrentStep()) return;

            if (currentStep < 3) {
                showStep(currentStep + 1);
            }
        });

        backButton.addEventListener("click", () => {
            if (currentStep > 1) {
                showStep(currentStep - 1);
            }
        });

        registrationForm.addEventListener("submit", (event) => {
            if (currentStep !== 3) {
                event.preventDefault();
                return;
            }

            const requiredFields = registrationForm.querySelectorAll("input[required], select[required]");

            for (const field of requiredFields) {
                if (!field.checkValidity()) {
                    event.preventDefault();

                    const fieldStep = field.closest("[data-step]");
                    showStep(Number(fieldStep.dataset.step));

                    field.reportValidity();
                    field.focus();
                    return;
                }
            }

            // Ditunda agar form terkirim dulu; tombol yang di-disable sebelum kirim bisa membuang datanya
            setTimeout(() => {
                submitButton.disabled = true;
                submitButton.textContent = "Mengirim...";
            }, 0);
        });

        showStep(1);
    }

    /* =========================================
       MUNCUL SAAT SCROLL
       Halus & sekali saja. Hanya elemen yang masih di bawah layar saat halaman
       dibuka yang dianimasikan, jadi bagian atas halaman tidak berkedip.
    ========================================= */
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    if (!reduceMotion && "IntersectionObserver" in window) {
        const targets = document.querySelectorAll(
            ".training-heading, .training-card, .detail-block, .related-training h2"
        );

        const observer = new IntersectionObserver((entries) => {
            let order = 0;

            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                const el = entry.target;
                // Kartu yang muncul bersamaan masuk berurutan (maksimal 3 langkah)
                el.style.animationDelay = `${Math.min(order++, 3) * 70}ms`;
                el.classList.remove("will-reveal");
                el.classList.add("is-revealed");
                observer.unobserve(el);
            });
        }, { threshold: 0.1, rootMargin: "0px 0px -6% 0px" });

        targets.forEach((el) => {
            // Sudah terlihat saat dibuka (atau sedang disembunyikan filter): biarkan apa adanya
            if (el.getBoundingClientRect().top < window.innerHeight * 0.9) return;

            // Bagian detail hanya memudar (tanpa bergeser) agar posisi tab tetap akurat
            if (el.classList.contains("detail-block")) el.dataset.reveal = "fade";

            el.classList.add("will-reveal");
            observer.observe(el);
        });
    }
});