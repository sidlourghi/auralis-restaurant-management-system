<?php
$conn = new mysqli('localhost', 'root', '', 'resturant'); 

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$categoriesQuery = "SELECT DISTINCT category FROM dish WHERE category NOT IN ('Combo','Donuts','new_category') ORDER BY category";
$categoriesResult = $conn->query($categoriesQuery);
$categories = [];
while ($row = $categoriesResult->fetch_assoc()) {
    $categories[] = $row['category'];
}

$stmt = $conn->prepare("SELECT * FROM dish WHERE category NOT IN ('Combo','Donuts','new_category')");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menu - AURALIS</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .category-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .category-filter-btn {
            padding: 8px 16px;
            border-radius: 20px;
            background-color: #f5f5f5;
            border: 1px solid #ddd;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 14px;
        }
        
        .category-filter-btn:hover {
            background-color: #e9e9e9;
        }
        
        .category-filter-btn.active {
            background-color: #f96c00;
            color: white;
            border-color: #f96c00;
        }

        .no-dishes-message {
            text-align: center;
            padding: 30px;
            font-size: 18px;
            color: #777;
        }

        .category-card {
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .category-card.hidden {
            opacity: 0;
            transform: scale(0.9);
            height: 0;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }
        .menu-categories {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .category-card {
            max-height: 450px;
        }

        .category-image {
            height: 200px; 
            min-height: 200px; 
            max-height: 200px; 
            overflow: hidden;
        }

        .category-info {
            max-height: 250px;
            overflow: auto; 
        }

        @media (min-width: 992px) {
           .menu-categories:only-child {
             grid-template-columns: repeat(3, 1fr);
             }
        }
    </style>
</head>
<body>
    <div class="container">
    <div class="sidebar">
            <div class="logo-container">
                <div class="logo"><i class="fas fa-utensils"></i> AURALIS</div>
                <div class="sidebar-toggle"><i class="fas fa-bars"></i></div>
            </div>
            
            <div class="restaurant-info">
                <div class="restaurant-image">
                    <img src="pic/rs.jpg" alt="Restaurant Logo">
                </div>
                <div class="restaurant-details">
                    <h3><i> - AURALIS -</i></h3>
                    <p>Rue Amira Mokhtar -Jijel-</p>
                </div>
                
            </div>
            
            <div class="sidebar-section">
                <h4>MANAGE</h4>
                <ul class="sidebar-menu">
                    <li class="active"><i class="fas fa-utensils"></i> Menu</li>
                    <li class="combo-item" onclick="window.location.href='combo.php'">
                        <span class="orders-text">
                            <i class="fas fa-box"></i> Combo
                        </span>
                    </li>
                    <li class="stock-item" onclick="window.location.href='stock.php'">
                        <span class="orders-text">
                            <i class="fas fa-th-large"></i> Stock
                        </span>
                    </li>
                    <li class="orders-item">
                       <span class="orders-text"><i class="fas fa-tasks"></i> Orders</span>
                    </li>
                </ul>
            </div>
            
            <div class="sidebar-section">
                <h4>APPLICATIONS</h4>
                <ul class="sidebar-menu">
                    <li id="logoutButton" class="logout-button"><i class="fas fa-sign-out-alt"></i> Log out</li>
                </ul>
            </div>
        </div>

        <div class="main-content">
            <div class="header">
                <div class="page-title">
                    <h2 id="pageTitle">Menu</h2>
                </div>
                <div class="header-actions">
                    <a href="notifications.php" class="notifications"><i class="fas fa-bell"></i></a>
                    <div class="user-profile">
                    <div class="avatar" id="userAvatar">GH</div>
                    <div class="user-info">
                    <h4 id="userName">Gheribi Hakim</h4>
                    <button id="editNameButton" class="edit-profile-btn"><i class="fas fa-pencil-alt"></i> Edit</button>
                    </div>
                    </div>

                  <div id="editNameModal" class="profile-edit-modal">
                  <div class="profile-edit-content">
                  <span class="profile-edit-close">&times;</span>
                  <h3>Edit Your Name</h3>
                  <div class="profile-edit-field">
                  <input type="text" id="newFirstName" placeholder="First Name" value="Gheribi">
                  </div>
                  <div class="profile-edit-field">
                  <input type="text" id="newLastName" placeholder="Last Name" value="Hakim">
                  </div>
                  <button id="saveNameButton" class="profile-edit-btn">Save</button>
                  </div>
                  </div>
                </div>
            </div>

            <div class="content">
                <div class="search-bar">
                    <div class="search-input">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Search dish by name...">
                    </div>
                    <div class="sort-dropdown">
                        <button class="sort-button" onclick="window.location.reload();"> Refresh</button>
                    </div>
                </div>

                <div class="category-filters">
                    <button class="category-filter-btn active" data-category="all">All</button>
                    <?php foreach ($categories as $cat): ?>
                        <button class="category-filter-btn" data-category="<?php echo htmlspecialchars($cat); ?>">
                            <?php echo htmlspecialchars($cat); ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="menu-categories">
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <div class="category-card" data-id="<?php echo $row['dishID']; ?>" data-category="<?php echo htmlspecialchars($row['category']); ?>">
                                <div class="category-image">
                                <img src="../<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="category-img" loading="lazy">   
                                </div>
                                <div class="category-info">
                                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                                    <div class="items-list">
                                        <p><?php echo htmlspecialchars($row['description']); ?></p>
                                        <strong><?php echo $row['price']; ?> DA</strong>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="no-dishes-message">No dishes found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div id="dishModal" class="modal">
      <div class="modal-content">
         <div class="modal-header">
              <h3 id="modalDishName">Dish Name</h3>
              <span class="close-btn">&times;</span>
          </div>
          <div class="modal-body">
              <img id="modalDishImage" src="" alt="Dish Image" class="dish-image">
              <div class="edit-field">
                    <label for="editName">Name:</label>
                    <input type="text" id="editName">
              </div>
              <div class="edit-field">
                 <label for="editDescription">Description:</label>
                 <textarea id="editDescription"></textarea>
              </div>
              <div class="edit-field">
                 <label>Price:</label>
                 <p id="modalDishPrice" style="margin: 5px 0 0; padding: 8px; background-color: #f5f5f5; border-radius: 4px;"></p>
              </div>
          </div>
          <div class="modal-footer">
             <button id="saveBtn" class="save-btn" disabled>Save</button>
          </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        const urlParams = new URLSearchParams(window.location.search);
        const categoryParam = urlParams.get('category');
        
        if (categoryParam) {
            
            const categoryButton = $(`.category-filter-btn[data-category="${categoryParam}"]`);
            if (categoryButton.length) {
                $('.category-filter-btn').removeClass('active');
                categoryButton.addClass('active');
                
                $('#pageTitle').text(categoryParam);
                
                filterDishes(categoryParam);
                
            }
        }
        
        const modal = $('#dishModal');
        const closeBtn = $('.close-btn');
        const saveBtn = $('#saveBtn');
        const editName = $('#editName');
        const editDescription = $('#editDescription');
        
        let currentDishId = '';
        let originalName = '';
        let originalDescription = '';
        
        $('.category-card').on('click', function() {
            const card = $(this);
            currentDishId = card.data('id');
            const name = card.find('h3').text();
            const description = card.find('.items-list p').text();
            const price = card.find('.items-list strong').text();
            const image = card.find('img').attr('src');
            
            $('#modalDishName').text(name);
            $('#modalDishImage').attr('src', image);
            $('#modalDishPrice').text(price);
            editName.val(name);
            editDescription.val(description);
            
            originalName = name;
            originalDescription = description;
            
            saveBtn.prop('disabled', true);
            
            modal.css('display', 'block');
        });
        
        closeBtn.on('click', function() {
            modal.css('display', 'none');
        });
        
        $(window).on('click', function(event) {
            if (event.target === modal[0]) {
                modal.css('display', 'none');
            }
        });
        
        editName.on('input', checkChanges);
        editDescription.on('input', checkChanges);
        
        function checkChanges() {
            saveBtn.prop('disabled', 
                editName.val() === originalName && 
                editDescription.val() === originalDescription
            );
        }
        
        saveBtn.on('click', function() {
            const newName = editName.val();
            const newDescription = editDescription.val();
            
            $.ajax({
                url: 'update-dish.php',
                method: 'POST',
                data: {
                    dishID: currentDishId,
                    name: newName,
                    description: newDescription
                },
                success: function(response) {
                    if (response.success) {
                        const card = $(`.category-card[data-id="${currentDishId}"]`);
                        card.find('h3').text(newName);
                        card.find('.items-list p').text(newDescription);
                
                        modal.css('display', 'none');
                        
                        alert('Data updated');
                    } else {
                        alert('Error while updating: ' + response.message);
                    }
                },
                error: function() {
                    alert('Server connection error');
                }
            });
        });

        $('.category-filter-btn').on('click', function() {
            const selectedCategory = $(this).data('category');
            
            $('.category-filter-btn').removeClass('active');
            $(this).addClass('active');
            
            $('#pageTitle').text(selectedCategory === 'all' ? 'All Dishes' : selectedCategory);
            
            filterDishes(selectedCategory);
        });
        
        function filterDishes(category) {
            if (category === 'all') {
                $('.category-card').removeClass('hidden').show();
            } else {
                $('.category-card').each(function() {
                    const cardCategory = $(this).data('category');
                    if (cardCategory === category) {
                        $(this).removeClass('hidden').show();
                    } else {
                        $(this).addClass('hidden').hide();
                    }
                });
            }
            
            const visibleDishes = $('.category-card:visible').length;
            if (visibleDishes === 0) {
                if ($('.no-dishes-message').length === 0) {
                    $('.menu-categories').append('<p class="no-dishes-message">No dishes found for this category.</p>');
                }
            } else {
                $('.no-dishes-message').remove();
            }
        }

        $('#searchInput').on('input', function() {
            const searchTerm = $(this).val().toLowerCase();
            
            $('.category-card').each(function() {
                const dishName = $(this).find('h3').text().toLowerCase();
                const dishDescription = $(this).find('.items-list p').text().toLowerCase();
                
                if (!$(this).hasClass('hidden')) {
                    if (dishName.includes(searchTerm) || dishDescription.includes(searchTerm)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                }
            });
            
            const visibleDishes = $('.category-card:visible').length;
            if (visibleDishes === 0) {
                if ($('.no-dishes-message').length === 0) {
                    $('.menu-categories').append('<p class="no-dishes-message">No dishes match your search.</p>');
                }
            } else {
                $('.no-dishes-message').remove();
            }
        });
    });
    </script>
     
    <script>
        document.querySelector('.orders-item').addEventListener('click', function() {
         window.location.href = 'notifications.php';
       });
    </script>
    <script src="scripts.js"></script>
</body>
</html>