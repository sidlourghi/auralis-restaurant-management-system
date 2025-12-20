document.addEventListener('DOMContentLoaded', function() {
  
    const submenuItems = document.querySelectorAll('.submenu li');
    
    submenuItems.forEach(item => {
        item.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            window.location.href = `category-dishes.php?category=${category}`;
        });
        
        item.style.cursor = 'pointer';
    });
    
    const currentCategory = new URLSearchParams(window.location.search).get('category');
    if (currentCategory) {
     const activeItem = document.querySelector(`.submenu li[data-category="${currentCategory}"]`);
     if (activeItem) {
         activeItem.classList.add('active');
        }
    }

    if (document.querySelector('.submenu-item')) {
        document.querySelectorAll('.submenu-item').forEach(item => {
            item.addEventListener('click', function() {
                const category = this.getAttribute('data-category');
                window.location.href = `category-dishes.php?category=${encodeURIComponent(category)}`;
            });
        });
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const sortButton = document.getElementById('sortButton');
    const sortOptions = document.getElementById('sortOptions');
    let currentSort = 'asc';

    if (sortButton && sortOptions) {
      
        document.addEventListener('click', function(e) {
            if (!sortButton.contains(e.target) && !sortOptions.contains(e.target)) {
                sortOptions.classList.remove('show');
            }
        });

      
        sortButton.addEventListener('click', function(e) {
            e.stopPropagation();
            sortOptions.classList.toggle('show');
        });
    }
   
    document.querySelectorAll('.dropdown-item').forEach(item => {
        item.addEventListener('click', function(e) {
            e.stopPropagation(); 
            currentSort = this.dataset.sort;
            applySorting();
            updateButtonIcon();
            sortOptions.classList.remove('show');
        });
    });

    function applySorting() {
        const container = document.querySelector('.menu-categories');
        const cards = Array.from(container.children);
        
        cards.sort((a, b) => {
            const textA = a.querySelector('h3').textContent;
            const textB = b.querySelector('h3').textContent;
            return currentSort === 'asc' 
                ? textA.localeCompare(textB) 
                : textB.localeCompare(textA);
        });

        cards.forEach(card => container.appendChild(card));
    }

    function updateButtonIcon() {
        const icon = currentSort === 'asc' 
            ? '<i class="fas fa-sort-alpha-down"></i> A-Z' 
            : '<i class="fas fa-sort-alpha-up"></i> Z-A';
        sortButton.innerHTML = icon;
    }

});

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const categoryCards = document.querySelectorAll('.category-card');
    const menuCategories = document.querySelector('.menu-categories');
    
    function normalizeCardHeights() {
        categoryCards.forEach(card => {
            card.style.height = 'auto';
            if (card.querySelector('.category-info')) {
                card.querySelector('.category-info').style.height = 'auto';
            }
        });
        
        const viewportWidth = window.innerWidth;
        const cardsPerRow = viewportWidth > 1200 ? 4 : viewportWidth > 900 ? 3 : viewportWidth > 600 ? 2 : 1;
        
        if (cardsPerRow === 1) return; 
        
        const visibleCards = Array.from(categoryCards).filter(card => 
            window.getComputedStyle(card).display !== 'none' && 
            !card.classList.contains('hidden')
        );
        
        for (let i = 0; i < visibleCards.length; i += cardsPerRow) {
            const rowCards = visibleCards.slice(i, i + cardsPerRow);
            if (rowCards.length === 0) continue;
            
            let maxCardHeight = 0;
            let maxInfoHeight = 0;
            
            rowCards.forEach(card => {
                maxCardHeight = Math.max(maxCardHeight, card.offsetHeight);
                if (card.querySelector('.category-info')) {
                    maxInfoHeight = Math.max(maxInfoHeight, card.querySelector('.category-info').offsetHeight);
                }
            });
            
            const MAX_CARD_HEIGHT = 450; 
            if (rowCards.length === 1 && maxCardHeight > MAX_CARD_HEIGHT) {
                maxCardHeight = MAX_CARD_HEIGHT;
            }
            
            rowCards.forEach(card => {
                card.style.height = `${maxCardHeight}px`;
                if (card.querySelector('.category-info')) {
                    card.querySelector('.category-info').style.height = `${maxInfoHeight}px`;
                }
            });
        }
    }
    

    function performSearch(searchTerm) {
        searchTerm = searchTerm.toLowerCase().trim();
        
        let foundAny = false;
        let activeCategory = 'all';
        const activeCategoryBtn = document.querySelector('.category-filter-btn.active');
        if (activeCategoryBtn) {
            activeCategory = activeCategoryBtn.dataset.category;
        }
        
        categoryCards.forEach(card => {
            const dishName = card.querySelector('h3').textContent.toLowerCase();
            const dishDescription = card.querySelector('.items-list p').textContent.toLowerCase();
            const cardCategory = card.dataset.category;
            
          
            const matchesSearch = dishName.includes(searchTerm) || dishDescription.includes(searchTerm);
            const matchesCategory = (activeCategory === 'all' || cardCategory === activeCategory);
            
            if (matchesSearch && matchesCategory) {
                card.classList.remove('hidden');
                card.style.display = 'block';
                foundAny = true;
            } else {
                card.classList.add('hidden');
                card.style.display = 'none';
            }
        });
        
        const existingMsg = document.querySelector('.no-dishes-message');
        if (!foundAny) {
            if (!existingMsg) {
                const noResultsMsg = document.createElement('p');
                noResultsMsg.className = 'no-dishes-message';
                noResultsMsg.textContent = searchTerm ? 
                    'No dishes match your search' : 
                    'There is no dishes in this category';
                menuCategories.appendChild(noResultsMsg);
            }
        } else {
            if (existingMsg) existingMsg.remove();
        }
        setTimeout(normalizeCardHeights, 50);
    }
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            performSearch(this.value);
        });
    }
    
    document.querySelectorAll('.category-filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const selectedCategory = this.dataset.category;
            
            document.querySelectorAll('.category-filter-btn').forEach(b => 
                b.classList.remove('active'));
            this.classList.add('active');
            
            const pageTitleElement = document.getElementById('pageTitle');
            if (pageTitleElement) {
                pageTitleElement.textContent = selectedCategory === 'all' ? 'All Dishes' : selectedCategory;
            }
            
            if (searchInput) searchInput.value = '';
            
            categoryCards.forEach(card => {
                if (selectedCategory === 'all' || card.dataset.category === selectedCategory) {
                    card.classList.remove('hidden');
                    card.style.display = 'block';
                } else {
                    card.classList.add('hidden');
                    card.style.display = 'none';
                }
            });
            
            const visibleCards = document.querySelectorAll('.category-card:not(.hidden)');
            const existingMsg = document.querySelector('.no-dishes-message');
            
            if (visibleCards.length === 0) {
                if (!existingMsg) {
                    const noResultsMsg = document.createElement('p');
                    noResultsMsg.className = 'no-dishes-message';
                    noResultsMsg.textContent = 'there is no dishes in this category';
                    menuCategories.appendChild(noResultsMsg);
                }
            } else {
                if (existingMsg) existingMsg.remove();
            }
            
            setTimeout(normalizeCardHeights, 50);
        });
    });
    
    setTimeout(normalizeCardHeights, 100);
    
    window.addEventListener('resize', function() {
        normalizeCardHeights();
    });
    
    const styleElement = document.createElement('style');
    styleElement.textContent = `
        .menu-categories {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .category-card {
            display: flex;
            flex-direction: column;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: #fff;
            height: 100%;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        
        .category-image {
            height: 200px;
            overflow: hidden;
        }
        
        .category-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .category-info {
            padding: 15px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .category-info h3 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 18px;
            color: #333;
        }
        
        .items-list {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .items-list p {
            margin-top: 0;
            margin-bottom: 15px;
            color: #666;
            font-size: 14px;
            line-height: 1.4;
        }
        
        .items-list strong {
            display: block;
            margin-top: auto;
            font-size: 16px;
            color: #f96c00;
        }
        
        .no-dishes-message {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px;
            font-size: 18px;
            color: #777;
            background-color: #f9f9f9;
            border-radius: 10px;
            margin: 20px 0;
        }
        
        @media (max-width: 768px) {
            .menu-categories {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }
        
        @media (max-width: 576px) {
            .menu-categories {
                grid-template-columns: 1fr;
            }
        }

        .menu-categories {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    
    .category-card {
        display: flex;
        flex-direction: column;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background-color: #fff;
        height: 100%;
        max-height: 450px; /* Add this line to limit card height */
    }
    
    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }
    
    .category-image {
        height: 200px;
        overflow: hidden;
    }
    
    .category-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .category-info {
        padding: 15px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    
    .category-info h3 {
        margin-top: 0;
        margin-bottom: 10px;
        font-size: 18px;
        color: #333;
    }
    
    .items-list {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    
    .items-list p {
        margin-top: 0;
        margin-bottom: 15px;
        color: #666;
        font-size: 14px;
        line-height: 1.4;
    }
    
    .items-list strong {
        display: block;
        margin-top: auto;
        font-size: 16px;
        color: #f96c00;
    }
    
    .no-dishes-message {
        grid-column: 1 / -1;
        text-align: center;
        padding: 40px;
        font-size: 18px;
        color: #777;
        background-color: #f9f9f9;
        border-radius: 10px;
        margin: 20px 0;
    }
    
    @media (max-width: 768px) {
        .menu-categories {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }
    }
    
    @media (max-width: 576px) {
        .menu-categories {
            grid-template-columns: 1fr;
        }
    }
    `;
    document.head.appendChild(styleElement);
});


document.addEventListener('DOMContentLoaded', function() {
    
    const modal = document.getElementById('dishModal');
    const closeBtn = document.querySelector('.close-btn');
    const saveBtn = document.getElementById('saveBtn');
    const editName = document.getElementById('editName');
    const editDescription = document.getElementById('editDescription');
    
    let originalName = '';
    let originalDescription = '';
    
    document.querySelectorAll('.category-card').forEach(card => {
        card.addEventListener('click', function() {
            const name = this.querySelector('h3').textContent;
            const description = this.querySelector('.items-list p').textContent;
            const price = this.querySelector('.items-list strong').textContent;
            const image = this.querySelector('img').src;
            
            document.getElementById('modalDishName').textContent = name;
            document.getElementById('modalDishImage').src = image;
            document.getElementById('modalDishPrice').textContent = price;
            editName.value = name;
            editDescription.value = description;
            
            originalName = name;
            originalDescription = description;
            
            saveBtn.disabled = true;
            
            modal.style.display = 'block';
        });
    });
    
    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            if (modal) {
                modal.style.display = 'none';
            }
        });
    } 
    
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
    
    if (editName && editDescription) {
        editName.addEventListener('input', checkChanges);
        editDescription.addEventListener('input', checkChanges);
    }
    
    function checkChanges() {
        saveBtn.disabled = editName.value === originalName && editDescription.value === originalDescription;
    }
    
});


document.addEventListener('DOMContentLoaded', function() {
    const profileEditButton = document.getElementById('editNameButton');
    
    if (profileEditButton) {
        const profileModal = document.getElementById('editNameModal');
        const profileCloseButton = document.querySelector('.profile-edit-close'); 
        const profileSaveButton = document.getElementById('saveNameButton');
        const profileNameElement = document.getElementById('userName');
        const profileAvatarElement = document.getElementById('userAvatar');

        profileEditButton.addEventListener('click', function() {
            if (profileModal) profileModal.style.display = 'block';
        });

        if (profileCloseButton) {
            profileCloseButton.addEventListener('click', function() {
                if (profileModal) profileModal.style.display = 'none';
            });
        }

        if (profileSaveButton) {
            profileSaveButton.addEventListener('click', function() {
                const firstNameInput = document.getElementById('newFirstName');
                const lastNameInput = document.getElementById('newLastName');
                
                const firstName = firstNameInput?.value.trim();
                const lastName = lastNameInput?.value.trim();

                if (firstName && lastName) {
                    const fullName = `${firstName} ${lastName}`;
                    if (profileNameElement) profileNameElement.textContent = fullName;
                    if (profileAvatarElement) {
                        profileAvatarElement.textContent = 
                            firstName.charAt(0).toUpperCase() + lastName.charAt(0).toUpperCase();
                    }
                    if (profileModal) profileModal.style.display = 'none';
                } else {
                    alert('Please enter both first and last name');
                }
            });
        }

        window.addEventListener('click', function(event) {
            if (event.target === profileModal && profileModal) {
                profileModal.style.display = 'none';
            }
        });
    } else {
        console.log('Edit profile button not found - profile editing disabled');
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const logoutButton = document.getElementById('logoutButton');
    
    if (logoutButton) {
        logoutButton.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = '/log in/unified_login.php';
            }
        });
    }
});

