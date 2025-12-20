

document.addEventListener('DOMContentLoaded', function() {

    const tabButtons = document.querySelectorAll('.tab-btn');
    

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {

            tabButtons.forEach(btn => btn.classList.remove('active'));
            

            this.classList.add('active');
            const category = this.dataset.category;
            document.querySelectorAll('.menu-category').forEach(menu => {
                menu.classList.remove('active');
            });
            document.getElementById(category + '-menu').classList.add('active');
        });
    });
    
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault(); 
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);

            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth' 
                });
            }
        });
    });
});
