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
    ========================================= */
    const detailTabs = document.querySelectorAll(".detail-tab");

    detailTabs.forEach((tab) => {
        tab.addEventListener("click", () => {
            const target = tab.dataset.tab;

            detailTabs.forEach((item) => {
                item.classList.remove("active");
                item.setAttribute("aria-selected", "false");
            });

            document.querySelectorAll(".detail-tab-content").forEach((content) => {
                content.hidden = true;
                content.classList.remove("active");
            });

            tab.classList.add("active");
            tab.setAttribute("aria-selected", "true");

            const targetContent = document.getElementById(`tab-${target}`);

            if (targetContent) {
                targetContent.hidden = false;
                targetContent.classList.add("active");
            }
        });
    });


    /* =========================================
       FORM PENDAFTARAN
    ========================================= */
    const registrationForm = document.getElementById("registration-form");

    if (registrationForm) {
        const steps = registrationForm.querySelectorAll(".registration-step");
        const progressSteps = document.querySelectorAll(".progress-step");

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

            progressSteps.forEach((item) => {
                const number = Number(item.dataset.progress);
                item.classList.toggle("active", number === step);
                item.classList.toggle("completed", number < step);
            });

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

            submitButton.disabled = true;
            submitButton.textContent = "Mengirim...";
        });

        showStep(1);
    }
});