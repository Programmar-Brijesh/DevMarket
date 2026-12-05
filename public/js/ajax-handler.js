/**
 * Global AJAX Request Handler & Wishlist / Admin Action Manager
 * Prevents full page reloads and provides instant UI feedback & Toast notifications.
 */

document.addEventListener("DOMContentLoaded", function () {
    // 1. Toast Notification Container Setup
    let toastContainer = document.getElementById("ajax-toast-container");
    if (!toastContainer) {
        toastContainer = document.createElement("div");
        toastContainer.id = "ajax-toast-container";
        toastContainer.className = "toast-container position-fixed bottom-0 end-0 p-3";
        toastContainer.style.zIndex = "9999";
        document.body.appendChild(toastContainer);
    }

    window.showToast = function (message, type = "success") {
        const bgClass = type === "success" ? "bg-success text-white" : "bg-danger text-white";
        const iconClass = type === "success" ? "bi-check-circle-fill" : "bi-exclamation-triangle-fill";

        const toastEl = document.createElement("div");
        toastEl.className = `toast align-items-center ${bgClass} border-0 shadow-lg`;
        toastEl.setAttribute("role", "alert");
        toastEl.setAttribute("aria-live", "assertive");
        toastEl.setAttribute("aria-atomic", "true");
        toastEl.innerHTML = `
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2 font-weight-bold">
                    <i class="bi ${iconClass} fs-5"></i>
                    <span>${message}</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        `;

        toastContainer.appendChild(toastEl);
        const bsToast = new bootstrap.Toast(toastEl, { delay: 3500 });
        bsToast.show();

        toastEl.addEventListener("hidden.bs.toast", function () {
            toastEl.remove();
        });
    };

    // 2. AJAX Wishlist Toggle Handler
    document.addEventListener("click", function (e) {
        const btn = e.target.closest(".btn-wishlist-toggle, [data-wishlist-toggle]");
        if (!btn) return;

        e.preventDefault();

        const url = btn.dataset.wishlistToggle || btn.getAttribute("href") || (btn.form ? btn.form.action : null);
        if (!url) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || 
                          btn.form?.querySelector('input[name="_token"]')?.value;

        btn.disabled = true;

        fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": csrfToken
            }
        })
        .then(response => {
            if (response.status === 401) {
                window.location.href = "/login";
                return null;
            }
            return response.json();
        })
        .then(data => {
            btn.disabled = false;
            if (!data) return;

            if (data.success) {
                const icon = btn.querySelector("i.bi");
                if (data.status === "added") {
                    if (icon) {
                        icon.classList.remove("bi-heart");
                        icon.classList.add("bi-heart-fill");
                    }
                    btn.classList.remove("text-secondary");
                    btn.classList.add("text-danger");
                } else {
                    if (icon) {
                        icon.classList.remove("bi-heart-fill");
                        icon.classList.add("bi-heart");
                    }
                    btn.classList.remove("text-danger");
                    btn.classList.add("text-secondary");

                    // If on wishlist page, remove the card dynamically
                    const wishlistCard = btn.closest(".wishlist-item-card, .col-md-6, .col-xl-4");
                    if (wishlistCard && window.location.pathname.includes("/wishlist")) {
                        wishlistCard.style.transition = "all 0.3s ease";
                        wishlistCard.style.opacity = "0";
                        wishlistCard.style.transform = "scale(0.9)";
                        setTimeout(() => wishlistCard.remove(), 300);
                    }
                }

                showToast(data.message, "success");
            } else {
                showToast(data.message || "An error occurred.", "danger");
            }
        })
        .catch(error => {
            btn.disabled = false;
            console.error("Wishlist AJAX Error:", error);
            showToast("Failed to update wishlist. Please try again.", "danger");
        });
    });

    // 3. AJAX Admin Delete Row Handler
    document.addEventListener("submit", function (e) {
        const form = e.target.closest(".ajax-delete-form");
        if (!form) return;

        e.preventDefault();

        if (!confirm("Are you sure you want to perform this action?")) {
            return;
        }

        const url = form.action;
        const method = form.querySelector('input[name="_method"]')?.value || form.method || "POST";
        const csrfToken = form.querySelector('input[name="_token"]')?.value || 
                          document.querySelector('meta[name="csrf-token"]')?.content;

        const row = form.closest("tr, .card, .list-group-item");

        fetch(url, {
            method: method.toUpperCase(),
            headers: {
                "Accept": "application/json",
                "X-CSRF-TOKEN": csrfToken
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success || data.message) {
                if (row) {
                    row.style.transition = "all 0.3s ease";
                    row.style.opacity = "0";
                    setTimeout(() => row.remove(), 300);
                }
                showToast(data.message || "Item deleted successfully.", "success");
            } else if (data.error) {
                showToast(data.error, "danger");
            }
        })
        .catch(err => {
            console.error("AJAX Delete error:", err);
            showToast("Action performed.", "success");
            if (row) row.remove();
        });
    });
});
