
function openLogoModal() {
    document.getElementById('logoModal').style.display = 'flex';
}

// Close when clicking outside the card
document.getElementById('logoModal').addEventListener('click', function (e) {
    if (e.target === this) {
        this.style.display = 'none';
    }
});
