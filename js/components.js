async function loadComponent(id, file) {
    const element = document.getElementById(id);

    if (!element) return;

    try {
        const response = await fetch(file);

        if (!response.ok) {
            throw new Error(`${response.status} ${response.statusText}`);
        }

        element.innerHTML = await response.text();
    } catch (err) {
        console.error(`Gagal memuat ${file}:`, err);
    }
}

document.addEventListener("DOMContentLoaded", () => {
    loadComponent("navbar", "/layouts/navbar.html");
    loadComponent("footer", "/layouts/footer.html");
});