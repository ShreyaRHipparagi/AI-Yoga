// Typing animation for home page
document.addEventListener('DOMContentLoaded', function () {
    const phrases = ['AI Yoga Trainer', 'Your Yoga Guide', 'Modern Yoga'];
    let currentPhrase = 0;
    let currentChar = 0;
    let isDeleting = false;
    const typingElement = document.querySelector('.capEffect');

    if (!typingElement) return;

    function type() {
        const phrase = phrases[currentPhrase];

        if (isDeleting) {
            typingElement.textContent = phrase.substring(0, currentChar - 1);
            currentChar--;
        } else {
            typingElement.textContent = phrase.substring(0, currentChar + 1);
            currentChar++;
        }

        let typeSpeed = isDeleting ? 50 : 100;

        if (!isDeleting && currentChar === phrase.length) {
            typeSpeed = 2000;
            isDeleting = true;
        } else if (isDeleting && currentChar === 0) {
            isDeleting = false;
            currentPhrase = (currentPhrase + 1) % phrases.length;
            typeSpeed = 500;
        }

        setTimeout(type, typeSpeed);
    }

    type();
});
