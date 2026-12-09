document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.main-nav');
    let csrfToken = '';

    if (menuButton && navigation) {
        menuButton.addEventListener('click', () => {
            const expanded = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!expanded));
            navigation.classList.toggle('is-open', !expanded);
        });
    }

    function showMessage(element, message, isError) {
        if (!element) return;
        element.textContent = message;
        element.classList.remove('is-hidden', 'notice-error');
        if (isError) element.classList.add('notice-error');
    }

    function createElement(tag, className, text) {
        const element = document.createElement(tag);
        if (className) element.className = className;
        if (text) element.textContent = text;
        return element;
    }

    function renderRooms(rooms) {
        const container = document.getElementById('room-list');
        if (!container) return;
        container.replaceChildren();

        if (!rooms.length) {
            const empty = createElement('div', 'empty-state');
            empty.append(
                createElement('span', 'empty-symbol', '⌂'),
                createElement('h3', '', 'Belum ada kamar tersedia'),
                createElement('p', '', 'Silakan hubungi kami untuk informasi pilihan kos.')
            );
            container.append(empty);
            return;
        }

        rooms.forEach((room) => {
            const card = createElement('article', 'room-card');
            const picture = createElement('div', 'room-picture');
            picture.append(
                createElement('span', 'room-icon', '⌂'),
                createElement('span', 'room-label', 'Kamar tersedia')
            );

            const content = createElement('div', 'room-content');
            content.append(
                createElement('h3', '', room.name),
                createElement('p', 'room-location', `⌖ ${room.location}`),
                createElement('p', 'room-facilities', room.facilities)
            );
            const price = createElement('p', 'room-price');
            price.append(
                document.createTextNode(`Rp ${Number(room.price_per_month).toLocaleString('id-ID')}`),
                createElement('span', '', ' / bulan')
            );
            content.append(price);
            card.append(picture, content);
            container.append(card);
        });
    }

    function updateAuthArea(user) {
        const area = document.getElementById('auth-area');
        if (!area) return;
        area.replaceChildren();

        if (!user) {
            const login = createElement('a', 'nav-login', 'Login');
            login.href = 'login.html';
            area.append(login);
            return;
        }

        const greeting = createElement('span', 'nav-greeting', `Hai, ${user.name}`);
        const logout = createElement('button', 'nav-login', 'Keluar');
        logout.type = 'button';
        logout.addEventListener('click', async () => {
            try {
                const response = await fetch('api/logout.php', {
                    method: 'POST',
                    headers: { 'X-CSRF-Token': csrfToken },
                });
                if (!response.ok) throw new Error('Sesi belum dapat diakhiri. Coba lagi.');
                window.location.href = 'index.html';
            } catch (error) {
                window.alert(error.message);
            }
        });
        area.append(greeting, logout);
    }

    async function initialize() {
        try {
            const response = await fetch('api/session.php');
            if (!response.ok) throw new Error('Sesi tidak dapat dimuat.');
            const session = await response.json();
            csrfToken = session.csrf_token;
            updateAuthArea(session.user);
        } catch (error) {
            const message = document.querySelector('.form-message');
            if (message) showMessage(message, 'Pastikan website dibuka melalui Apache XAMPP, bukan langsung dari file.', true);
        }

        const form = document.querySelector('[data-api]');
        if (form) {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const message = document.querySelector('.form-message');
                const submit = form.querySelector('[type="submit"]');
                const values = Object.fromEntries(new FormData(form).entries());
                submit.disabled = true;
                submit.textContent = 'Memproses...';

                try {
                    const response = await fetch(`api/${form.dataset.api}.php`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-Token': csrfToken,
                        },
                        body: JSON.stringify(values),
                    });
                    const result = await response.json();
                    if (!response.ok) throw new Error(result.error || 'Permintaan belum berhasil.');
                    window.location.href = 'index.html';
                } catch (error) {
                    showMessage(message, error.message, true);
                } finally {
                    submit.disabled = false;
                    submit.textContent = form.dataset.api === 'login' ? 'Masuk ke akun' : 'Daftar akun';
                }
            });
        }

        const roomList = document.getElementById('room-list');
        if (roomList) {
            try {
                const response = await fetch('api/rooms.php');
                const responseText = await response.text();
                if (responseText.trimStart().startsWith('<?php')) {
                    throw new Error('PHP belum dijalankan oleh server. Aktifkan Apache XAMPP dan buka website melalui http://localhost, bukan Live Server atau file HTML langsung.');
                }
                const result = JSON.parse(responseText);
                if (!response.ok) throw new Error(result.error || 'Daftar kamar belum dapat dimuat.');
                renderRooms(result.rooms);
            } catch (error) {
                roomList.replaceChildren();
                const notice = document.getElementById('room-message');
                showMessage(notice, error.message, true);
            }
        }
    }

    initialize();
});
