// DOM-Based XSS Vulnerability – Langsung ambil hash dan inject ke DOM
function parseHash() {
    let hash = location.hash.substr(1); // hapus #
    
    if (hash) {
        // VULN: innerHTML tanpa sanitasi apapun
        document.getElementById('name').innerHTML = hash;
        document.getElementById('welcome').innerHTML = 
            `<h2>Hai, <span style="color:#d63384">${hash}</span>! 👋</h2>`;
    } else {
        document.getElementById('welcome').innerHTML = 
            '<h2>Hai teman! Ketik namamu di URL ya</h2>';
    }
}

// Jalankan saat load dan saat hash berubah
window.addEventListener('hashchange', parseHash);
window.addEventListener('load', parseHash);