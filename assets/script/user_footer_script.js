document.addEventListener('DOMContentLoaded', function() {
    const viberLink = document.getElementById('viber-copy-link');
    
    // Check if the element exists before adding the event listener
    if (viberLink) {
        viberLink.addEventListener('click', function(event) {
            // Prevent the default link behavior
            event.preventDefault(); 
            
            // Get the number from the data attribute
            const phoneNumber = viberLink.getAttribute('data-number');
            
            // Use the modern Clipboard API to copy the text
            navigator.clipboard.writeText(phoneNumber).then(() => {
                // Success feedback
                console.log('Phone number copied to clipboard:', phoneNumber);
                
                // Optional: Show a brief visual confirmation (e.g., flash the icon)
                const viberIcon = viberLink.querySelector('.fa-brands.fa-viber');
                if (viberIcon) {
                    viberIcon.classList.add('copied-success');
                    setTimeout(() => {
                        viberIcon.classList.remove('copied-success');
                    }, 500); // Remove the class after 0.5 seconds
                }
            }).catch(err => {
                // Error feedback
                console.error('Could not copy text: ', err);
                alert('Could not copy number. Please try again or copy manually.');
            });
        });
    }
});