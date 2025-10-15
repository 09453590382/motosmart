document.addEventListener("DOMContentLoaded", function () {
    const loader = document.getElementById("loaderOverlay");
    if (!loader) return; 

    function showLoader() {
        loader.classList.remove("d-none");
    }

    function hideLoader() {
        loader.classList.add("d-none");
    }

    document.querySelectorAll("a").forEach(link => {
        link.addEventListener("click", function (e) {
            const href = this.getAttribute("href");
            if (!href || href === "#" || href.startsWith("javascript:") || this.hasAttribute("data-bs-toggle")) return;
            showLoader(); 
        });
    });

    document.querySelectorAll("form").forEach(form => {
        form.addEventListener("submit", showLoader); 
    });

    window.addEventListener("beforeunload", showLoader);

    window.addEventListener("pageshow", hideLoader);

    const originalFetch = window.fetch;
    window.fetch = function (...args) {
        showLoader();
        return originalFetch(...args).finally(hideLoader);
    };

    if (window.axios) {
        axios.interceptors.request.use(config => {
            showLoader();
            return config;
        });
        axios.interceptors.response.use(
            response => { hideLoader(); return response; },
            error => { hideLoader(); return Promise.reject(error); }
        );
    }

    const images = document.querySelectorAll('img');
    if (images.length > 0) {
        showLoader();
        let loadedCount = 0;
        images.forEach(img => {
            if (img.complete) loadedCount++;
            else img.onload = img.onerror = () => {
                loadedCount++;
                if (loadedCount === images.length) hideLoader();
            };
        });
        if (loadedCount === images.length) hideLoader();
    }
});
