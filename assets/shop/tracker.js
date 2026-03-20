const isProductPage = window.location.pathname.includes('/products/');
if (isProductPage) {
    const sessionKey = 'tracked_' + window.location.pathname;
    if (!sessionStorage.getItem(sessionKey)) {
        sessionStorage.setItem(sessionKey, '1');
        fetch('/click-tracker', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                path: window.location.pathname,
                element: 'PAGELOAD'
            })
        });
    }
}