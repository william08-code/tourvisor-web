console.log('SCRIPT JS LOADED');


window.addEventListener("scroll", () => {
    const header = document.querySelector(".header");
    if (window.scrollY > 20) {
        header.style.boxShadow = "0 2px 5px rgba(0,0,0,0.1)";
    } else {
        header.style.boxShadow = "none";
    }
});


// Popup Sign In
document.addEventListener("DOMContentLoaded", function () {

    const btnSignin = document.querySelector(".btn-signin");
    const overlay = document.getElementById("signin-overlay");
    const closeBtn = document.getElementById("close-signin");

    if (btnSignin) {
        btnSignin.addEventListener("click", () => {
            overlay.classList.add("show");
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener("click", () => {
            overlay.classList.remove("show");
        });
    }

    overlay.addEventListener("click", (e) => {
        if (e.target === overlay) {
            overlay.classList.remove("show");
        }
    });

});


// Carousel JS
document.addEventListener("DOMContentLoaded", () => {
    console.log("YOU MAY ALSO LIKE SLIDER READY");

    const container = document.getElementById("youMayLikeContainer");
    const nextBtn = document.getElementById("nextBtn");
    const prevBtn = document.getElementById("prevBtn");

    if (!container || !nextBtn || !prevBtn) {
        console.warn("Slider elements not found");
        return;
    }

    const cardWidth = 300 + 24; // 300px card + gap-6 (24px)

    nextBtn.addEventListener("click", () => {
        container.scrollBy({
            left: cardWidth,
            behavior: "smooth",
        });
    });

    prevBtn.addEventListener("click", () => {
        container.scrollBy({
            left: -cardWidth,
            behavior: "smooth",
        });
    });
});

//Popup Review
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('reviewModal');
    const openBtn = document.getElementById('openReviewModal');
    const closeBtn = document.getElementById('closeReviewModal');

    if (!modal) return;

    // OPEN
    openBtn?.addEventListener('click', () => {
        modal.classList.remove('hidden');
    });

    // CLOSE
    closeBtn?.addEventListener('click', () => {
        modal.classList.add('hidden');
    });

    // CLICK OUTSIDE
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.bar-fill').forEach(bar => {
        const width = bar.dataset.width;
        if (width) {
            bar.style.width = width + '%';
        }
    });
});

// Review Photo
function openReviewPhoto(src) {
    const modal = document.getElementById('reviewPhotoModal');
    const img = document.getElementById('reviewPhotoModalImg');

    img.src = src;
    modal.classList.remove('hidden');
}

function closeReviewPhoto() {
    const modal = document.getElementById('reviewPhotoModal');
    modal.classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', function () {

    // CLICK THUMBNAIL
    document.querySelectorAll('.review-photo-thumb').forEach(img => {
        img.addEventListener('click', function () {
            openReviewPhoto(this.dataset.full);
        });
    });

    // CLOSE WHEN CLICK OUTSIDE
    const modal = document.getElementById('reviewPhotoModal');
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === this) {
                closeReviewPhoto();
            }
        });
    }

    // CLOSE WITH ESC
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeReviewPhoto();
        }
    });

});


// Write Review //
document.addEventListener('DOMContentLoaded', () => {
    console.log('WRITE REVIEW JS LOADED');

    const form = document.getElementById('writeReviewForm');
    const ratingInput = document.getElementById('rating-value');
    const textarea = document.getElementById('review-text');
    const submitBtn = document.getElementById('submitReviewBtn');
    const stars = document.querySelectorAll('.rating-input .star');
    const counter = document.getElementById('char-count');
    const isGuest = document.getElementById('isGuest')?.value === '1';
    const ratingEl = document.getElementById('rating-value');
    const ratingValue = ratingEl ? ratingEl.value : 0;

    if (!form || !ratingInput || !textarea || !submitBtn) {
        console.error('Review elements missing');
        return;
    }

    /* ===== RATING ===== */
    stars.forEach(star => {
        if (ratingValue) {
            document.querySelectorAll('.star').forEach(star => {
                if (star.dataset.value <= ratingValue) {
                    star.classList.add('active');
                }
            });
        }

        star.addEventListener('click', () => {
            const clicked = Number(star.dataset.value);
            const current = Number(ratingInput.value || 0);

            const next = clicked === current ? 0 : clicked;

            ratingInput.value = next;

            stars.forEach(s =>
                s.classList.toggle('active', Number(s.dataset.value) <= next)
            );

            updateButtonState();
        });
    });

    /* ===== PREVIEW PHOTO ===== */
    const input = document.getElementById('photoInput');
    const preview = document.getElementById('photoPreview');

    if (input && preview) {
        const MAX_FILES = 5;
        const MAX_SIZE = 3 * 1024 * 1024; // 3MB
        let selectedFiles = [];

        input.addEventListener('change', () => {
            const files = Array.from(input.files);

            files.forEach(file => {
                if (selectedFiles.length >= MAX_FILES) return;

                if (file.size > MAX_SIZE) {
                    alert(`${file.name} lebih dari 3MB`);
                    return;
                }

                selectedFiles.push(file);
            });

            syncInput();
            renderPreview();
        });

        function renderPreview() {
            preview.innerHTML = '';

            selectedFiles.forEach((file, index) => {
                const reader = new FileReader();

                reader.onload = e => {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'photo-preview-item';

                    wrapper.innerHTML = `
                    <img src="${e.target.result}" />
                    <button type="button" class="remove-photo">×</button>
                `;

                    wrapper.querySelector('.remove-photo').onclick = () => {
                        selectedFiles.splice(index, 1);
                        syncInput();
                        renderPreview();
                    };

                    preview.appendChild(wrapper);
                };

                reader.readAsDataURL(file);
            });
        }

        function syncInput() {
            const dt = new DataTransfer();
            selectedFiles.forEach(file => dt.items.add(file));
            input.files = dt.files;
        }
    }

    /* ===== TEXT COUNTER ===== */
    if (counter) {
        counter.textContent = textarea.value.length;
        textarea.addEventListener('input', () => {
            counter.textContent = textarea.value.length;
            updateButtonState();
        });
    }

    /* ===== ENABLE / DISABLE SUBMIT ===== */
    function updateButtonState() {
        const ratingValid = Number(ratingInput.value) >= 1;
        const textValid = textarea.value.trim().length > 0;

        submitBtn.disabled = !(ratingValid && textValid);
    }

    updateButtonState();

    /* ===== SUBMIT HANDLER ===== */
    form.addEventListener('submit', e => {
        if (isGuest) {
            e.preventDefault();
            document.getElementById('openLoginModal')?.click();
            return;
        }

        if (submitBtn.disabled) {
            e.preventDefault();
        }
    });
});

// Delete Preview Photo Mode Edit //
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.remove-photo');
    if (!btn) return;

    const preview = btn.closest('.photo-preview.old');
    const photoId = btn.dataset.id;
    const input = document.getElementById('deletedPhotos');

    if (!preview || !photoId || !input) return;

    // ambil value lama 
    let removed = input.value ? input.value.split(',').filter(Boolean) : [];
    if (!removed.includes(photoId)) removed.push(photoId);

    input.value = removed.join(',');

    // hapus dari UI
    preview.remove();
});




// Button Share //
document.addEventListener('DOMContentLoaded', () => {
    const shareBtn = document.getElementById('shareBtn');
    const sharePopup = document.getElementById('sharePopup');
    const copyBtn = document.getElementById('copyLinkBtn');
    const feedback = document.getElementById('copyFeedback');

    if (!shareBtn || !sharePopup) return;

    shareBtn.addEventListener('click', (e) => {
        e.stopPropagation();

        // RESET feedback setiap buka popup
        if (feedback) {
            feedback.classList.add('hidden');
        }

        sharePopup.classList.toggle('hidden');
    });

    sharePopup.addEventListener('click', (e) => {
        e.stopPropagation();
    });

    if (copyBtn) {
        copyBtn.addEventListener('click', async () => {
            const link = copyBtn.dataset.link || window.location.href;
            await navigator.clipboard.writeText(link);

            if (feedback) {
                feedback.classList.remove('hidden');
                setTimeout(() => {
                    feedback.classList.add('hidden');
                }, 1500);
            }
        });
    }

    document.addEventListener('click', () => {
        sharePopup.classList.add('hidden');
    });
});


// Google Sign In Button //
document.addEventListener("DOMContentLoaded", () => {
    const googleBtn = document.querySelector(".google-btn");
    if (!googleBtn) return;

    googleBtn.addEventListener("click", async () => {
        console.log("Google button clicked");

        try {
            const { auth, provider, signInWithPopup } = window.firebaseAuth;

            const result = await signInWithPopup(auth, provider);
            console.log("Firebase popup success");

            const user = result.user;
            const idToken = await user.getIdToken();

            console.log("ID TOKEN:", idToken);

            const res = await fetch('/auth/google', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ idToken })
            });

            console.log("Request sent to backend");

            const data = await res.json();
            console.log("Backend response:", data);

            if (data.success) {
                window.location.reload();
            } else {
                alert(data.error || 'Login failed');
            }

        } catch (err) {
            console.error("Google login error:", err);
            alert(err.message);
        }
    });
});


// User Dropdown Menu //
document.addEventListener('click', function (e) {
    const avatar = document.getElementById('userAvatar');
    const dropdown = document.getElementById('userDropdown');

    if (!avatar || !dropdown) return;

    if (avatar.contains(e.target)) {
        dropdown.style.display =
            dropdown.style.display === 'block' ? 'none' : 'block';
    } else {
        dropdown.style.display = 'none';
    }
});


// Edit Profile Popup //
const editBtn = document.querySelector('.btn-edit-profile');
const modal = document.getElementById('editProfileModal');
const closeBtn = document.getElementById('closeEditProfile');
const form = document.getElementById('editProfileForm');

if (editBtn && modal) {
    editBtn.onclick = () => modal.style.display = 'flex';
}

if (closeBtn && modal) {
    closeBtn.onclick = () => modal.style.display = 'none';
}

if (form) {
    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const url = form.dataset.action;
        const formData = new FormData(form);

        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        });

        const data = await res.json();

        if (data.success) {
            location.reload();
        } else {
            alert('Update failed');
        }
    });
}

const avatarInput = document.getElementById('avatarInput');
const avatarPreview = document.getElementById('avatarPreview');

if (avatarInput && avatarPreview) {
    avatarInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (e) {
            avatarPreview.src = e.target.result;
        };
        reader.readAsDataURL(file);
    });
}

const tentangInput = document.getElementById('tentang');
const tentangCount = document.getElementById('tentangCount');
const maxLength = 200;

function updateCounter() {
    if (!tentangInput || !tentangCount) return;

    const length = tentangInput.value.length;
    tentangCount.textContent = length;

    const counter = tentangCount.parentElement;
    counter.classList.remove('warning', 'danger');

    if (length > maxLength * 0.8) {
        counter.classList.add('warning');
    }

    if (length >= maxLength) {
        counter.classList.add('danger');
    }
}

if (tentangInput && tentangCount) {
    updateCounter();
    tentangInput.addEventListener('input', updateCounter);
}


// Favorite Toggle //
document.addEventListener('click', async (e) => {
    const btn = e.target.closest('.favorite-btn');
    if (!btn) return;

    console.log('FAVORITE CLICKED', btn.dataset.id);
    e.preventDefault();
    e.stopPropagation();

    if (!window.isAuthenticated) {
        document.getElementById('signin-overlay')?.classList.add('show');
        return;
    }

    const akomodasiId = btn.dataset.id;
    const icon = btn.querySelector('img');

    try {
        const response = await fetch('/favorites/toggle', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content'),
            },
            body: JSON.stringify({
                id_akomodasi: akomodasiId,
            }),
        });

        const data = await response.json();

        if (data.status === 'added') {
            icon.src = '/assets/red-heart.png';
        } else if (data.status === 'removed') {
            icon.src = '/assets/favorite.png';
        }

    } catch (error) {
        console.error('Toggle favorite failed:', error);
    }
});

// ===== REMOVE FAVORITE =====
document.addEventListener('click', async (e) => {
    const btn = e.target.closest('.js-remove-favorite');
    if (!btn) return;

    console.log('REMOVE BUTTON CLICKED', btn.dataset.id);

    e.preventDefault();

    const favoriteId = btn.dataset.id;
    console.log('FAVORITE ID =>', favoriteId);
    if (!favoriteId) return;

    if (!confirm('Remove this accommodation from favorites?')) return;

    try {
        const res = await fetch(`/favorites/${favoriteId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content'),
                'Accept': 'application/json',
            },
        });

        if (!res.ok) throw new Error('Failed to remove');

        // HAPUS CARD DARI DOM
        const card = btn.closest('.favorite-card');
        if (card) {
            card.remove();
        }

        // CEK JIKA SUDAH KOSONG
        const grid = document.getElementById('favorite-grid');
        if (grid && grid.children.length === 0) {
            const empty = document.getElementById('favorite-empty');
            if (empty) {
                empty.style.display = 'block';
            }
        }

    } catch (err) {
        console.error(err);
        alert('Failed to remove favorite');
    }
});

// Favorite on Accommodation Detail Page //
document.addEventListener('click', async (e) => {
    const btn = e.target.closest('.js-toggle-favorite');
    if (!btn) return;

    e.preventDefault();

    const akomodasiId = btn.dataset.id;
    if (!akomodasiId) return;

    const icon = btn.querySelector('.favorite-icon-detail');
    const text = btn.querySelector('.favorite-text');

    try {
        const res = await fetch('/favorites/toggle', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content'),
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id_akomodasi: akomodasiId
            })
        });

        if (!window.isAuthenticated) {
            const overlay = document.getElementById('signin-overlay');
            if (overlay) overlay.classList.add('show');
            return;
        }

        if (!res.ok) throw new Error('Toggle failed');

        const data = await res.json();

        // UPDATE UI
        if (data.status === 'added') {
            if (icon) icon.src = btn.dataset.iconOn;
            if (text) text.textContent = 'Favorited';
        }

        if (data.status === 'removed') {
            if (icon) icon.src = btn.dataset.iconOff;
            if (text) text.textContent = 'Favorite';
        }

    } catch (err) {
        console.error(err);
        alert('Something went wrong. Please try again.');
    }
});
