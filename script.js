document.addEventListener('DOMContentLoaded', () => {
    const addForms = document.querySelectorAll('.add-form');
    addForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const button = form.querySelector('button');
            const originalText = button.innerText;
            button.innerText = 'Добавлено ✓';
            button.disabled = true;

            const formData = new FormData(form);
            fetch('add_to_cart.php', { method: 'POST', body: formData })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    const cartBadge = document.querySelector('.cart-count');
                    if (cartBadge) cartBadge.innerText = data.cart_count;
                    setTimeout(() => { button.innerText = originalText; button.disabled = false; }, 1500);
                } else {
                    alert(data.message || 'Ошибка');
                    button.innerText = originalText;
                    button.disabled = false;
                }
            })
            .catch(() => { button.innerText = originalText; button.disabled = false; });
        });
    });
});