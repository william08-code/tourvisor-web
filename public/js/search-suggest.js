console.log('SEARCH JS LOADED');
// Search Bar Suggestion //
document.addEventListener('DOMContentLoaded', () => {
    const input = document.querySelector('.search-bar input');
    const box = document.getElementById('search-suggestions');

    if (!input || !box) return;

    let debounce;

    input.addEventListener('input', () => {
        clearTimeout(debounce);
        const q = input.value.trim();

        if (q.length < 2) {
            box.style.display = 'none';
            return;
        }

        debounce = setTimeout(() => {
            fetch(`/search/suggest?q=${encodeURIComponent(q)}`)
                .then(res => res.json())
                .then(data => {
                    console.log('SUGGEST RESPONSE:', data);
                    if (!data.length) {
                        box.style.display = 'none';
                        return;
                    }

                    box.innerHTML = data.map(item => `
            <div class="suggestion-item" onclick="window.location='${item.url}'">
              <img src="${item.image}">
              <div class="suggestion-text">
                <strong>${item.title}</strong>
                <small>${item.subtitle}</small>
              </div>
            </div>
          `).join('');

                    box.style.display = 'block';
                })
                        .catch(console.error);
                }, 250);
        });
    });