document.addEventListener('DOMContentLoaded', function () {
    const updateHeaderCartCount = () => {
        try {
            const cart = JSON.parse(localStorage.getItem('pcart') || '{}');
            const count = Object.values(cart).reduce((a, b) => a + b, 0);
            const badge = document.getElementById('count');
            if (badge) {
                badge.textContent = count;
            }
        } catch (e) {
            console.error('Error reading pcart from localStorage', e);
        }
    };

    updateHeaderCartCount();
    window.addEventListener('storage', updateHeaderCartCount);
});

