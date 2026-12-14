// Live search: reload only the results table while the user types
const form = document.getElementById('search-form');

if (form) {
    let timer;
    let latest = 0;

    form.addEventListener('input', () => {
        clearTimeout(timer);

        timer = setTimeout(async () => {
            const request = ++latest;
            const url = `${form.action}?${new URLSearchParams(new FormData(form))}`;
            const response = await fetch(url);
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const results = page.getElementById('results');

            // Ignore old responses that arrive late
            if (results && request === latest) {
                document.getElementById('results').replaceWith(results);
                history.replaceState(null, '', url);
            }
        }, 300);
    });
}
