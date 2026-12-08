document.addEventListener("DOMContentLoaded", () => {
    // ---------------------------------------------------------
    // Filter & pencarian pelatihan (hanya di halaman yang punya grid)
    // ---------------------------------------------------------
    const grid = document.getElementById("training-grid");

    if (grid) {
        const cards = Array.from(grid.querySelectorAll(".training-card"));

        const searchForm = document.getElementById("training-search");
        const keywordInput = document.getElementById("training-keyword");

        const category = document.getElementById("filter-category");
        const method = document.getElementById("filter-method");
        const certification = document.getElementById("filter-certification");
        const locationSelect = document.getElementById("filter-location");
        const sort = document.getElementById("filter-sort");

        const resetButton = document.getElementById("reset-filters");
        const emptyMessage = document.getElementById("training-empty");
        const count = document.getElementById("training-count");

        // Halaman detail (related training) punya .training-grid tanpa kontrol filter.
        const hasFilters = keywordInput && category && method && certification &&
            locationSelect && sort && searchForm && resetButton && emptyMessage && count;

        if (hasFilters) {
            const applyFilters = () => {
                const keyword = keywordInput.value.trim().toLowerCase();

                const filteredCards = cards.filter((card) => {
                    const title = card.dataset.title.toLowerCase();
                    const categories = card.dataset.category.split(" ").filter(Boolean);

                    return (
                        (!keyword || title.includes(keyword)) &&
                        (!category.value || categories.includes(category.value)) &&
                        (!method.value || card.dataset.method === method.value) &&
                        (!certification.value || card.dataset.certification === certification.value) &&
                        (!locationSelect.value || card.dataset.location === locationSelect.value)
                    );
                });

                const sortedCards = [...filteredCards];

                if (sort.value === "az") {
                    sortedCards.sort((a, b) => a.dataset.title.localeCompare(b.dataset.title));
                } else if (sort.value === "za") {
                    sortedCards.sort((a, b) => b.dataset.title.localeCompare(a.dataset.title));
                }

                cards.forEach((card) => {
                    card.hidden = !filteredCards.includes(card);
                });

                sortedCards.forEach((card) => grid.appendChild(card));

                emptyMessage.hidden = filteredCards.length > 0;
                count.textContent = `${filteredCards.length} Pelatihan`;
            };

            searchForm.addEventListener("submit", (event) => {
                event.preventDefault();
                applyFilters();
            });

            keywordInput.addEventListener("input", applyFilters);

            [category, method, certification, locationSelect, sort].forEach((control) => {
                control.addEventListener("change", applyFilters);
            });

            resetButton.addEventListener("click", () => {
                keywordInput.value = "";
                category.value = "";
                method.value = "";
                certification.value = "";
                locationSelect.value = "";
                sort.value = "default";

                applyFilters();
            });
        }
    }

    // ---------------------------------------------------------
    // Tab halaman detail pelatihan
    // ---------------------------------------------------------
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

    // ---------------------------------------------------------
    // Form pendaftaran multi-step
    // ---------------------------------------------------------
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