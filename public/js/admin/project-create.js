/**
 * Admin Multistep Project Upload Wizard JavaScript
 */
function initWizardStepper() {
    let currentStep = 1;
    const totalSteps = 6;

    const btnNext = document.getElementById("btn-next");
    const btnPrev = document.getElementById("btn-prev");
    const btnSubmits = document.querySelectorAll(".btn-submit");
    const stepperProgress = document.querySelector(".stepper-progress");

    if (!btnNext && !btnPrev) return;

    // Stepper click handlers
    document.querySelectorAll(".wizard-stepper .step").forEach((stepEl) => {
        stepEl.onclick = function () {
            const targetStep = parseInt(this.getAttribute("data-step"));
            if (targetStep < currentStep || validateStep(currentStep)) {
                goToStep(targetStep);
            }
        };
    });

    // Next Button Click
    if (btnNext) {
        btnNext.onclick = function (e) {
            e.preventDefault();
            if (validateStep(currentStep)) {
                if (currentStep < totalSteps) {
                    goToStep(currentStep + 1);
                }
            }
        };
    }

    // Previous Button Click
    if (btnPrev) {
        btnPrev.onclick = function (e) {
            e.preventDefault();
            if (currentStep > 1) {
                goToStep(currentStep - 1);
            }
        };
    }

    // Switch Wizard Steps
    function goToStep(step) {
        // Hide all steps
        document.querySelectorAll(".wizard-step").forEach((el) => {
            el.classList.add("d-none");
            el.classList.remove("active");
        });

        // Show target step
        const targetEl = document.getElementById(`step-${step}`);
        if (targetEl) {
            targetEl.classList.remove("d-none");
            targetEl.classList.add("active");
        }

        currentStep = step;
        updateStepperUI();
        if (currentStep === 6) {
            updatePreviewCard();
        }
    }

    // Update Stepper Badges & Progress Bar
    function updateStepperUI() {
        const percentage = ((currentStep - 1) / (totalSteps - 1)) * 100;
        if (stepperProgress) {
            stepperProgress.style.width = `${percentage}%`;
        }

        document.querySelectorAll(".wizard-stepper .step").forEach((stepEl) => {
            const stepNum = parseInt(stepEl.getAttribute("data-step"));
            stepEl.classList.remove("active", "completed");

            if (stepNum === currentStep) {
                stepEl.classList.add("active");
            } else if (stepNum < currentStep) {
                stepEl.classList.add("completed");
            }
        });

        // Toggle Buttons Visibility
        if (btnPrev) {
            btnPrev.classList.toggle("d-none", currentStep === 1);
        }

        if (btnNext) {
            btnNext.classList.toggle("d-none", currentStep === totalSteps);
        }

        btnSubmits.forEach((btn) => {
            btn.classList.toggle("d-none", currentStep !== totalSteps);
        });
    }

    // Step Level Validation
    function validateStep(step) {
        let isValid = true;

        if (step === 1) {
            const fields = ["title", "category_id", "technology", "project_type", "short_description", "description"];
            fields.forEach((id) => {
                const el = document.getElementById(id);
                if (el) {
                    if (!el.value || !el.value.trim()) {
                        isValid = false;
                        el.classList.add("is-invalid");
                    } else {
                        el.classList.remove("is-invalid");
                    }
                }
            });
        }

        if (step === 2) {
            const el = document.getElementById("price");
            if (el) {
                if (!el.value || !el.value.trim()) {
                    isValid = false;
                    el.classList.add("is-invalid");
                } else {
                    el.classList.remove("is-invalid");
                }
            }
        }

        return isValid;
    }

    // Auto-generate Slug from Project Title
    const titleInput = document.getElementById("title");
    const slugInput = document.getElementById("slug");
    if (titleInput && slugInput) {
        titleInput.oninput = function () {
            slugInput.value = this.value
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, "")
                .replace(/[\s_-]+/g, "-")
                .replace(/^-+|-+$/g, "");
        };
    }

    // Dynamic Features Row Addition & Removal
    const addFeatureBtn = document.getElementById("add-feature-btn");
    const featuresContainer = document.getElementById("features-container");

    if (addFeatureBtn && featuresContainer) {
        addFeatureBtn.onclick = function () {
            const newRow = document.createElement("div");
            newRow.className = "feature-row input-group mt-2";
            newRow.innerHTML = `
                <span class="input-group-text bg-body-tertiary border-end-0"><i class="bi bi-check-circle-fill text-success"></i></span>
                <input type="text" name="features[]" class="form-control bg-body text-body-emphasis" placeholder="e.g. High Performance Caching">
                <button class="btn btn-outline-danger remove-feature-btn" type="button"><i class="bi bi-trash"></i></button>
            `;
            featuresContainer.appendChild(newRow);
        };

        featuresContainer.onclick = function (e) {
            if (e.target.closest(".remove-feature-btn")) {
                const row = e.target.closest(".feature-row");
                if (featuresContainer.querySelectorAll(".feature-row").length > 1) {
                    row.remove();
                } else {
                    row.querySelector("input").value = "";
                }
            }
        };
    }

    // File Preview Handlers
    const thumbInput = document.getElementById("thumbnail");
    const thumbPreview = document.getElementById("thumb-preview");
    const thumbMessage = document.getElementById("thumb-message");

    if (thumbInput && thumbPreview) {
        thumbInput.onchange = function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    thumbPreview.src = e.target.result;
                    thumbPreview.classList.remove("d-none");
                    if (thumbMessage) thumbMessage.classList.add("d-none");
                };
                reader.readAsDataURL(this.files[0]);
            }
        };
    }

    const sourceInput = document.getElementById("project_file");
    const sourceFilename = document.getElementById("source-filename");
    const sourcePreview = document.getElementById("source-preview");
    const sourceMessage = document.getElementById("source-message");

    if (sourceInput && sourceFilename && sourcePreview) {
        sourceInput.onchange = function () {
            if (this.files && this.files[0]) {
                sourceFilename.textContent = this.files[0].name;
                sourcePreview.classList.remove("d-none");
                if (sourceMessage) sourceMessage.classList.add("d-none");
            }
        };
    }

    const docInput = document.getElementById("documentation");
    const docFilename = document.getElementById("doc-filename");
    const docPreview = document.getElementById("doc-preview");
    const docMessage = document.getElementById("doc-message");

    if (docInput && docFilename && docPreview) {
        docInput.onchange = function () {
            if (this.files && this.files[0]) {
                docFilename.textContent = this.files[0].name;
                docPreview.classList.remove("d-none");
                if (docMessage) docMessage.classList.add("d-none");
            }
        };
    }

    // Step 6: Render Live Preview Card
    function updatePreviewCard() {
        const prevTitle = document.getElementById("prev-title");
        const prevDesc = document.getElementById("prev-desc");
        const prevCategory = document.getElementById("prev-category");
        const prevTech = document.getElementById("prev-tech");
        const prevPrice = document.getElementById("prev-price");
        const prevThumbnail = document.getElementById("prev-thumbnail");
        const prevFeaturesList = document.getElementById("prev-features-list");

        if (prevTitle) prevTitle.textContent = titleInput?.value || "Project Title";
        if (prevDesc) prevDesc.textContent = document.getElementById("short_description")?.value || "Short summary placeholder...";

        const categorySelect = document.getElementById("category_id");
        if (prevCategory && categorySelect && categorySelect.selectedIndex >= 0) {
            prevCategory.textContent = categorySelect.options[categorySelect.selectedIndex].text;
        }

        const techInput = document.getElementById("technology");
        if (prevTech) prevTech.textContent = techInput?.value || "Technology Stack";

        const priceInput = document.getElementById("price");
        if (prevPrice) prevPrice.textContent = `$${parseFloat(priceInput?.value || 0).toFixed(2)}`;

        const prevThumbPlaceholder = document.getElementById("prev-thumb-placeholder");
        if (prevThumbnail && thumbPreview && !thumbPreview.classList.contains("d-none")) {
            prevThumbnail.src = thumbPreview.src;
            prevThumbnail.classList.remove("d-none");
            if (prevThumbPlaceholder) prevThumbPlaceholder.classList.add("d-none");
        }

        if (prevFeaturesList) {
            prevFeaturesList.innerHTML = "";
            document.querySelectorAll("#features-container input").forEach((input) => {
                if (input.value.trim()) {
                    const li = document.createElement("li");
                    li.className = "mb-1";
                    li.innerHTML = `<i class="bi bi-check2 text-success me-2"></i>${input.value.trim()}`;
                    prevFeaturesList.appendChild(li);
                }
            });
        }
    }

    // Initialize Stepper UI
    updateStepperUI();
}

window.initWizardStepper = initWizardStepper;

document.addEventListener("DOMContentLoaded", initWizardStepper);
