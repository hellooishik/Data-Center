document.addEventListener('DOMContentLoaded', () => {
    // Accordion Logic
    const accordionItems = document.querySelectorAll('.accordion-item');

    accordionItems.forEach(item => {
        const header = item.querySelector('.accordion-header');
        
        header.addEventListener('click', () => {
            // Check if this item is already active
            const isActive = item.classList.contains('active');
            
            // Find the parent section to scope the auto-close logic
            const parentSection = item.closest('.feature-accordions');
            const allItemsInSection = parentSection.querySelectorAll('.accordion-item');
            
            // Close all items in this section
            allItemsInSection.forEach(otherItem => {
                otherItem.classList.remove('active');
                const content = otherItem.querySelector('.accordion-content');
                if (content) {
                    content.style.maxHeight = null;
                }
            });

            // If it wasn't active before, open it
            if (!isActive) {
                item.classList.add('active');
                const content = item.querySelector('.accordion-content');
                if (content) {
                    // Set max-height to scrollHeight to animate opening
                    content.style.maxHeight = content.scrollHeight + "px";
                }
            }
        });
    });

    // Initialize the open accordions
    document.querySelectorAll('.accordion-item.active .accordion-content').forEach(content => {
        content.style.maxHeight = content.scrollHeight + "px";
    });

    // Header Scroll Effect
    const header = document.getElementById('header');
    
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.style.background = 'rgba(5, 5, 5, 0.9)';
                header.style.boxShadow = '0 4px 30px rgba(0, 0, 0, 0.5)';
            } else {
                header.style.background = 'rgba(5, 5, 5, 0.7)';
                header.style.boxShadow = 'none';
            }
        });
    }
});
