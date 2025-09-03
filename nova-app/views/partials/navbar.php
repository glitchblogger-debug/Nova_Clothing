<header>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <div class="top-bar-left">
                    <a href="tel:+1234567890" class="top-link">
                        <i class="fas fa-phone-alt"></i>
                        <span>+1 (234) 567-890</span>
                    </a>
                    <a href="mailto:support@nova.com" class="top-link">
                        <i class="fas fa-envelope"></i>
                        <span>support@nova.com</span>
                    </a>
                </div>
                <div class="top-bar-right">
                    <a href="/nova-app/public/track-order" class="top-link">Track Order</a>
                    <a href="/nova-app/public/help" class="top-link">Help & FAQs</a>
                    <div class="currency-selector">
                        <select>
                            <option value="USD">USD</option>
                            <option value="EUR">EUR</option>
                            <option value="GBP">GBP</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-content">
                <!-- Logo -->
                <a href="/nova-app/public/" class="brand">
                    <i class="fas fa-shopping-bag"></i>
                    NOVA
                </a>

                <!-- Search Bar -->
                <div class="search-bar">
                    <form action="/nova-app/public/shop" method="GET" class="search-form">
                        <div class="search-input">
                            <i class="fas fa-search"></i>
                            <input type="text" name="q" placeholder="Search for products...">
                        </div>
                        <select name="category" class="search-category">
                            <option value="">All Categories</option>
                            <option value="mens">Men's Wear</option>
                            <option value="womens">Women's Wear</option>
                            <option value="kids">Kids</option>
                            <option value="accessories">Accessories</option>
                        </select>
                        <button type="submit" class="search-button">Search</button>
                    </form>
                </div>

                <!-- Nav Icons -->
                <div class="nav-icons">
                    <a href="/nova-app/public/wishlist" class="nav-icon" title="Wishlist">
                        <i class="far fa-heart"></i>
                        <span class="icon-badge">0</span>
                    </a>
                    <a href="/nova-app/public/cart" class="nav-icon" title="Cart">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="icon-badge">0</span>
                    </a>
                    <?php if (isset($_SESSION['user'])): ?>
                        <div class="user-menu">
                            <button class="nav-icon" title="Account">
                                <i class="far fa-user"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a href="/nova-app/public/account">My Account</a>
                                <a href="/nova-app/public/orders">My Orders</a>
                                <a href="/nova-app/public/settings">Settings</a>
                                <a href="/nova-app/public/logout">Logout</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="/nova-app/public/login" class="nav-icon" title="Login">
                            <i class="far fa-user"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Category Navigation -->
    <div class="category-nav">
        <div class="container">
            <ul class="category-menu">
                <li>
                    <a href="/nova-app/public/shop/new-arrivals">New Arrivals</a>
                </li>
                <li class="has-submenu">
                    <a href="/nova-app/public/shop/mens">Men's</a>
                    <div class="submenu">
                        <div class="submenu-column">
                            <h4>Clothing</h4>
                            <a href="/nova-app/public/shop/mens/t-shirts">T-Shirts</a>
                            <a href="/nova-app/public/shop/mens/shirts">Shirts</a>
                            <a href="/nova-app/public/shop/mens/jeans">Jeans</a>
                            <a href="/nova-app/public/shop/mens/jackets">Jackets</a>
                        </div>
                    </div>
                </li>
                <li class="has-submenu">
                    <a href="/nova-app/public/shop/womens">Women's</a>
                    <div class="submenu">
                        <div class="submenu-column">
                            <h4>Clothing</h4>
                            <a href="/nova-app/public/shop/womens/dresses">Dresses</a>
                            <a href="/nova-app/public/shop/womens/tops">Tops</a>
                            <a href="/nova-app/public/shop/womens/jeans">Jeans</a>
                            <a href="/nova-app/public/shop/womens/jackets">Jackets</a>
                        </div>
                    </div>
                </li>
                <li>
                    <a href="/nova-app/public/shop/accessories">Accessories</a>
                </li>
                <li>
                    <a href="/nova-app/public/shop/sale">Sale</a>
                </li>
            </ul>
        </div>
    </div>
</header>