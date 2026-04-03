<?php
require_once __DIR__ . '/php/config.php';
$isLoggedIn = isLoggedIn();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lalla Halwai – Premium Indian Sweets & Mithai Since 1947</title>
<meta name="description" content="Shop premium Indian sweets, mithai, namkeen & gift hampers from Lalla Halwai. Fresh, traditional recipes. Order online for delivery across India.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="css/file.css">
<script src="script/script.js" defer></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600&family=Noto+Serif+Devanagari:wght@400;600&display=swap" rel="stylesheet">
<style>
  .user-dropdown-btn {
    position: relative;
    background: linear-gradient(135deg, var(--maroon), #8B1A2F);
    color: var(--white);
    padding: 10px 18px;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(107, 18, 38, 0.2);
  }

  .user-dropdown-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(107, 18, 38, 0.35);
    background: linear-gradient(135deg, #8B1A2F, #6B1226);
  }

  .user-dropdown-btn:active {
    transform: translateY(-1px);
  }

  .user-dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: var(--white);
    border: 1.5px solid var(--gold-light);
    border-radius: 12px;
    box-shadow: 0 12px 32px rgba(107, 18, 38, 0.18);
    min-width: 240px;
    margin-top: 10px;
    padding: 0;
    display: none;
    z-index: 1000;
    overflow: hidden;
  }

  .user-dropdown-menu.show {
    display: block;
    animation: slideDown 0.25s ease;
  }

  @keyframes slideDown {
    from {
      opacity: 0;
      transform: translateY(-10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .dropdown-header {
    padding: 16px;
    background: linear-gradient(135deg, rgba(232, 117, 26, 0.08), rgba(201, 146, 10, 0.06));
    border-bottom: 1px solid var(--cream-dark);
    font-size: 13px;
    color: var(--text-light);
  }

  .dropdown-user-name {
    font-weight: 700;
    color: var(--maroon);
    display: block;
    font-size: 15px;
    margin-bottom: 4px;
  }

  .dropdown-user-email {
    font-size: 12px;
    color: var(--text-light);
  }

  .dropdown-item {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    color: var(--text-dark);
    text-decoration: none;
    font-size: 14px;
    transition: all 0.2s ease;
    gap: 10px;
  }

  .dropdown-item:hover {
    background: linear-gradient(90deg, rgba(232, 117, 26, 0.12), transparent);
    color: var(--maroon);
    padding-left: 20px;
  }

  .dropdown-item.danger {
    color: #d32f2f;
    border-top: 1px solid var(--cream-dark);
    margin-top: 4px;
    padding-top: 12px;
  }

  .dropdown-item.danger:hover {
    background: rgba(211, 47, 47, 0.12);
    padding-left: 20px;
  }

  .dropdown-item span {
    font-size: 16px;
  }
</style>
</head>
<body>

<!-- User Login Status Script -->
<script>
  window.isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
  window.loginUrl = 'login.php';
</script>

<!-- OFFER BANNER -->
<div class="offer-banner">
  <span>🎉 Holi Special! Use code <strong>HOLI25</strong> for 25% off</span>
  <span class="tag">LIMITED TIME</span>
  <span>🚚 Free delivery on orders above ₹599</span>
  <span>✨ New: Kesar Pista Laddu – Pre-order now!</span>
</div>

<!-- HEADER -->
<header>
  <div class="header-main">
    <a href="#" class="logo">
      <div class="logo-icon">🪔</div>
      <div class="logo-text">
        <div class="brand">Lalla Halwai</div>
        <div class="sub">Since 1947 · Agra</div>
      </div>
    </a>
    <nav>
      <ul>
        <li class="active"><a href="#categories">Sweets</a></li>
        <li><a href="#festival">Festival Specials</a></li>
        <li><a href="#categories">Namkeen</a></li>
        <li><a href="#hampers">Gift Hampers</a></li>
        <li><a href="#categories">Snacks</a></li>
        <li><a href="#store">Our Stores</a></li>
        <li><a href="#bulk">Bulk Orders</a></li>
      </ul>
    </nav>
    <div class="header-actions">
      <div class="search-bar">
        <span class="icon">🔍</span>
        <input type="text" placeholder="Search sweets, hampers…">
      </div>
      <button class="btn-icon" onclick="openCart()">
        🛒
        <span class="cart-badge" id="cartBadge">0</span>
      </button>
      <button class="btn-icon" onclick="showToast('❤️ Wishlist feature coming soon!')">❤️</button>
      <?php if ($isLoggedIn): ?>
        <div style="position: relative;">
          <button class="user-dropdown-btn" onclick="toggleUserDropdown(event)">
            👤 <?php echo htmlspecialchars($user['name']); ?>
          </button>
          <div class="user-dropdown-menu" id="userDropdown">
            <div class="dropdown-header">
              <span class="dropdown-user-name"><?php echo htmlspecialchars($user['name']); ?></span>
              <span class="dropdown-user-email"><?php echo htmlspecialchars($user['email']); ?></span>
            </div>
            <a href="my-account.php" class="dropdown-item"><span>👤</span> My Account</a>
            <a href="my-account.php?tab=orders" class="dropdown-item"><span>📦</span> My Orders</a>
            <a href="my-account.php?tab=profile" class="dropdown-item"><span>⚙️</span> Settings</a>
            <a href="#" class="dropdown-item danger" onclick="logoutUser(event)"><span>🚪</span> Logout</a>
          </div>
        </div>
      <?php else: ?>
        <a href="login.php" class="btn-login">Login / Sign Up</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<!-- HERO -->
<section class="hero" id="hero">
  <div class="hero-pattern"></div>
  <div class="hero-mandala"></div>
  <div class="hero-content">
    <div class="hero-text">
      <div class="hero-badge">🌟 India's Premium Sweet House</div>
      <h1 class="hero-title">
        Pure Sweetness,<br>
        <span class="highlight">Crafted with Love</span><br>
        Since 1947
      </h1>
      <p class="hero-subtitle">Bringing you the finest handcrafted Indian sweets, namkeen & festive hampers — made fresh every day with traditional recipes and the purest ingredients.</p>
      <div class="hero-actions">
        <button class="btn-primary" onclick="document.getElementById('products').scrollIntoView({behavior:'smooth'})">
          🛍️ Shop Now
        </button>
        <button class="btn-outline-hero" onclick="document.getElementById('hampers').scrollIntoView({behavior:'smooth'})">
          🎁 Gift Hampers
        </button>
      </div>
      <div class="hero-stats">
        <div class="stat">
          <div class="stat-num">75+</div>
          <div class="stat-label">Years of Tradition</div>
        </div>
        <div class="stat">
          <div class="stat-num">200+</div>
          <div class="stat-label">Sweet Varieties</div>
        </div>
        <div class="stat">
          <div class="stat-num">50K+</div>
          <div class="stat-label">Happy Customers</div>
        </div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="sweet-carousel">
        <div class="sweet-card-float sc1">
          <span class="emoji">🥮</span>
          <div class="name">Gujiya</div>
          <div class="price">₹ 480/kg</div>
        </div>
        <div class="sweet-card-float sc2">
          <span class="emoji">🍯</span>
          <div class="name">Kaju Katli</div>
          <div class="price">₹ 880/kg</div>
        </div>
        <div class="sweet-card-float sc3">
          <span class="emoji">🟡</span>
          <div class="name">Laddu</div>
          <div class="price">₹ 560/kg</div>
        </div>
        <div class="sweet-card-float sc4">
          <span class="emoji">🍵</span>
          <div class="name">Thandai</div>
          <div class="price">₹ 320/kg</div>
        </div>
        <div class="sweet-card-float sc5">
          <span class="emoji">🪔</span>
          <div class="name">Holi Special Box</div>
          <div class="price">₹ 1,299</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- DELIVERY CHECKER -->
<div class="delivery-checker">
  <div class="delivery-inner">
    <span class="delivery-label">📍 Check Delivery</span>
    <div class="delivery-input-wrap">
      <input type="text" id="pinInput" placeholder="Enter PIN code (e.g. 282001)" maxlength="6">
      <button onclick="checkDelivery()">Check</button>
    </div>
    <div class="delivery-result" id="deliveryResult"></div>
    <div class="trust-badges">
      <div class="trust-badge">✅ <span>100% Fresh</span></div>
      <div class="trust-badge">🔒 <span>Secure Payment</span></div>
      <div class="trust-badge">🚚 <span>Pan India Delivery</span></div>
      <div class="trust-badge">↩️ <span>Easy Returns</span></div>
    </div>
  </div>
</div>

<!-- CATEGORIES -->
<section class="categories-bg" id="categories">
  <div class="section-inner">
    <div class="section-header">
      <div class="section-tag">Browse by Category</div>
      <h2 class="section-title">Our <span class="ital">Sweet Collections</span></h2>
      <p class="section-desc">From rich kaju sweets to crispy namkeen, explore our handcrafted range of traditional Indian delights.</p>
      <div class="divider-ornament"><div class="divider-line"></div><div class="divider-diamond"></div><div class="divider-line"></div></div>
    </div>
    <div class="categories-grid">
      <div class="cat-card" onclick="filterProducts('burfi')">
        <span class="cat-emoji">🥮</span>
        <div class="cat-name">Burfi</div>
        <div class="cat-count">28 varieties</div>
      </div>
      <div class="cat-card" onclick="filterProducts('laddu')">
        <span class="cat-emoji">🟡</span>
        <div class="cat-name">Laddu</div>
        <div class="cat-count">22 varieties</div>
      </div>
      <div class="cat-card" onclick="filterProducts('kaju')">
        <span class="cat-emoji">🥜</span>
        <div class="cat-name">Kaju Sweets</div>
        <div class="cat-count">18 varieties</div>
      </div>
      <div class="cat-card" onclick="filterProducts('mix')">
        <span class="cat-emoji">🎭</span>
        <div class="cat-name">Mix Sweets</div>
        <div class="cat-count">35 varieties</div>
      </div>
      <div class="cat-card" onclick="filterProducts('namkeen')">
        <span class="cat-emoji">🥨</span>
        <div class="cat-name">Namkeen</div>
        <div class="cat-count">42 varieties</div>
      </div>
      <div class="cat-card" onclick="filterProducts('cookies')">
        <span class="cat-emoji">🍪</span>
        <div class="cat-name">Cookies</div>
        <div class="cat-count">16 varieties</div>
      </div>
      <div class="cat-card" onclick="filterProducts('rte')">
        <span class="cat-emoji">📦</span>
        <div class="cat-name">Ready to Eat</div>
        <div class="cat-count">24 varieties</div>
      </div>
      <div class="cat-card" onclick="filterProducts('snacks')">
        <span class="cat-emoji">🌽</span>
        <div class="cat-name">Snacks</div>
        <div class="cat-count">30 varieties</div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="products-bg" id="products">
  <div class="section-inner">
    <div class="section-header">
      <div class="section-tag">Top Picks</div>
      <h2 class="section-title">Featured <span class="ital">Products</span></h2>
      <p class="section-desc">Our bestsellers — loved by thousands of customers across India.</p>
      <div class="divider-ornament"><div class="divider-line"></div><div class="divider-diamond"></div><div class="divider-line"></div></div>
    </div>
    <div class="filter-bar">
      <span class="filter-label">Filter:</span>
      <button class="filter-btn active" onclick="setFilter(this,'all')">All</button>
      <button class="filter-btn" onclick="setFilter(this,'bestseller')">Bestsellers</button>
      <button class="filter-btn" onclick="setFilter(this,'new')">New Arrivals</button>
      <button class="filter-btn" onclick="setFilter(this,'veg')">Pure Veg</button>
      <button class="filter-btn" onclick="setFilter(this,'premium')">Premium</button>
      <select class="sort-select" onchange="showToast('Sorting by: '+this.value)">
        <option>Sort: Popular</option>
        <option>Price: Low to High</option>
        <option>Price: High to Low</option>
        <option>Rating</option>
        <option>Newest First</option>
      </select>
    </div>
    <div class="products-grid" id="productsGrid">
    </div>

    <div class="bulk-banner" id="bulk">
      <div>
        <h3>🎊 Bulk Orders for Weddings & Events</h3>
        <p>Planning a shaadi, corporate gifting, or festive distribution? We handle bulk orders with special pricing.</p>
        <div class="bulk-features">
          <div class="bulk-feat">✅ Custom packaging</div>
          <div class="bulk-feat">✅ 30%+ discount on bulk</div>
          <div class="bulk-feat">✅ Pan India delivery</div>
          <div class="bulk-feat">✅ Dedicated account manager</div>
        </div>
      </div>
      <button class="btn-bulk" onclick="showToast('📞 Call us: +91 98765 43210 for bulk orders!')">Get Bulk Quote</button>
    </div>
  </div>
</section>

<!-- FESTIVAL SPECIALS -->
<section class="festival-bg" id="festival">
  <div class="section-inner">
    <div class="section-header">
      <div class="section-tag">🎉 Holi Special 2026</div>
      <h2 class="section-title">Festival <span class="ital">Specials</span></h2>
      <p class="section-desc">Celebrate every festival with our specially crafted sweets — made with love, tradition & the finest ingredients.</p>
      <div class="divider-ornament"><div class="divider-line"></div><div class="divider-diamond"></div><div class="divider-line"></div></div>
    </div>
    <div class="festival-grid">
      <div class="festival-card">
        <div class="festival-img"><img src="images/Best-Mawa-Gujiya.webp" alt="Mawa Gujiya" class="festival-img-pic" onerror="this.style.display='none'; this.parentElement.style.background='none'; this.parentElement.textContent='🥮'"></div>
        <div class="festival-info">
          <div class="festival-tag-sm">Holi Special</div>
          <div class="festival-name">Mawa Gujiya</div>
          <div class="festival-price">₹ 520/kg</div>
          <button class="btn-festival" onclick="addToCartFestival('Mawa Gujiya','🥮',520)">Add to Cart</button>
        </div>
      </div>
      <div class="festival-card">
        <div class="festival-img"><img src="images/ThandaiMix.jpeg" alt="Thandai Mix" class="festival-img-pic" onerror="this.style.display='none'; this.parentElement.style.background='none'; this.parentElement.textContent='🥛'"></div>
        <div class="festival-info">
          <div class="festival-tag-sm">Holi Special</div>
          <div class="festival-name">Thandai Mix</div>
          <div class="festival-price">₹ 340/kg</div>
          <button class="btn-festival" onclick="addToCartFestival('Thandai Mix','🥛',340)">Add to Cart</button>
        </div>
      </div>
      <div class="festival-card">
        <div class="festival-img"><img src="images/Kesar-ladu.jpg" alt="Kesar Laddu" class="festival-img-pic" onerror="this.style.display='none'; this.parentElement.style.background='none'; this.parentElement.textContent='🟡'"></div>
        <div class="festival-info">
          <div class="festival-tag-sm">Holi Special</div>
          <div class="festival-name">Kesar Laddu</div>
          <div class="festival-price">₹ 680/kg</div>
          <button class="btn-festival" onclick="addToCartFestival('Kesar Laddu','🟡',680)">Add to Cart</button>
        </div>
      </div>
      <div class="festival-card">
        <div class="festival-img"><img src="images/GulkandModak.jpeg" alt="Gulkand Modak" class="festival-img-pic" onerror="this.style.display='none'; this.parentElement.style.background='none'; this.parentElement.textContent='🧁'"></div>
        <div class="festival-info">
          <div class="festival-tag-sm">Holi Special</div>
          <div class="festival-name">Gulkand Modak</div>
          <div class="festival-price">₹ 460/kg</div>
          <button class="btn-festival" onclick="addToCartFestival('Gulkand Modak','🧁',460)">Add to Cart</button>
        </div>
      </div>
      <div class="festival-card">
        <div class="festival-img"><img src="images/rosepetalbarfi.webp" alt="Rose Petal Barfi" class="festival-img-pic" onerror="this.style.display='none'; this.parentElement.style.background='none'; this.parentElement.textContent='🌸'"></div>
        <div class="festival-info">
          <div class="festival-tag-sm">Navratri</div>
          <div class="festival-name">Rose Petal Barfi</div>
          <div class="festival-price">₹ 780/kg</div>
          <button class="btn-festival" onclick="addToCartFestival('Rose Petal Barfi','🌸',780)">Add to Cart</button>
        </div>
      </div>
      <div class="festival-card">
        <div class="festival-img"><img src="images/SaffronSandesh.jpeg" alt="Saffron Sandesh" class="festival-img-pic" onerror="this.style.display='none'; this.parentElement.style.background='none'; this.parentElement.textContent='✨'"></div>
        <div class="festival-info">
          <div class="festival-tag-sm">Special</div>
          <div class="festival-name">Saffron Sandesh</div>
          <div class="festival-price">₹ 560/kg</div>
          <button class="btn-festival" onclick="addToCartFestival('Saffron Sandesh','✨',560)">Add to Cart</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- GIFT HAMPERS -->
<section class="hampers-bg" id="hampers">
  <div class="section-inner">
    <div class="section-header">
      <div class="section-tag">Premium Gifting</div>
      <h2 class="section-title">Gift <span class="ital">Hampers</span></h2>
      <p class="section-desc">Thoughtfully curated hampers for every occasion — weddings, festivals, corporate gifting & more.</p>
      <div class="divider-ornament"><div class="divider-line"></div><div class="divider-diamond"></div><div class="divider-line"></div></div>
    </div>
    <div class="hampers-grid">
      <div class="hamper-card">
        <div class="hamper-img">
          🎁
          <div class="hamper-ribbon">BESTSELLER</div>
        </div>
        <div class="hamper-info">
          <div class="hamper-name">Royal Mithai Box</div>
          <div class="hamper-desc">A curated selection of our finest sweets in a premium golden gift box — perfect for festivals and celebrations.</div>
          <div class="hamper-includes">
            <span class="hamper-tag">Kaju Katli</span><span class="hamper-tag">Gulab Jamun</span><span class="hamper-tag">Laddu</span><span class="hamper-tag">Barfi Mix</span>
          </div>
          <div class="hamper-footer">
            <div class="hamper-price"><small>₹ 1,800</small>₹ 1,499</div>
            <button class="btn-hamper" onclick="addToCartFestival('Royal Mithai Box','🎁',1499)">Shop Now</button>
          </div>
        </div>
      </div>
      <div class="hamper-card">
        <div class="hamper-img">
          🪴
          <div class="hamper-ribbon">FESTIVAL PICK</div>
        </div>
        <div class="hamper-info">
          <div class="hamper-name">Holi Celebrations Hamper</div>
          <div class="hamper-desc">Spread the colors of joy with gujiya, thandai mix, and festive sweets packed in a vibrant gift box.</div>
          <div class="hamper-includes">
            <span class="hamper-tag">Gujiya 500g</span><span class="hamper-tag">Thandai</span><span class="hamper-tag">Mathri</span><span class="hamper-tag">Chips</span>
          </div>
          <div class="hamper-footer">
            <div class="hamper-price"><small>₹ 1,200</small>₹ 999</div>
            <button class="btn-hamper" onclick="addToCartFestival('Holi Hamper','🪴',999)">Shop Now</button>
          </div>
        </div>
      </div>
      <div class="hamper-card">
        <div class="hamper-img">
          👑
          <div class="hamper-ribbon">PREMIUM</div>
        </div>
        <div class="hamper-info">
          <div class="hamper-name">Maharaja Grand Hamper</div>
          <div class="hamper-desc">The ultimate gifting experience — 12 premium sweets in hand-painted wooden box with saffron & gold accents.</div>
          <div class="hamper-includes">
            <span class="hamper-tag">Kaju Katli</span><span class="hamper-tag">Pista Barfi</span><span class="hamper-tag">Rasgulla</span><span class="hamper-tag">+8 more</span>
          </div>
          <div class="hamper-footer">
            <div class="hamper-price"><small>₹ 3,500</small>₹ 2,799</div>
            <button class="btn-hamper" onclick="addToCartFestival('Maharaja Hamper','👑',2799)">Shop Now</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STORE EXPERIENCE -->
<section class="store-bg" id="store">
  <div class="section-inner">
    <div class="section-header">
      <div class="section-tag">The Lalla Halwai Experience</div>
      <h2 class="section-title">Where <span class="ital">Tradition Meets</span> Craft</h2>
      <p class="section-desc">Step into the world of authentic Indian mithai — made fresh, every single day.</p>
      <div class="divider-ornament"><div class="divider-line"></div><div class="divider-diamond"></div><div class="divider-line"></div></div>
    </div>
    <div class="store-grid">
      <div class="store-images">
        <div class="store-img-card si1">
          <img src="images/Besan-Ki-Barfi.jpg" alt="Open Kitchen" class="store-img-pic" onerror="this.style.display='none'; this.parentElement.textContent='👭'">
          <div class="store-label">Open Kitchen</div>
        </div>
        <div class="store-img-card si2">
          <img src="images/Nankathai.jpeg" alt="Master Halwais" class="store-img-pic" onerror="this.style.display='none'; this.parentElement.textContent='👨‍🍳'">
          <div class="store-label">Master Halwais</div>
        </div>
        <div class="store-img-card si3">
          <img src="images/coconut-ladoo.webp" alt="Pure Ingredients" class="store-img-pic" onerror="this.style.display='none'; this.parentElement.textContent='🌿'">
          <div class="store-label">Pure Ingredients</div>
        </div>
      </div>
      <div>
        <div class="section-tag" style="display:inline-block;margin-bottom:12px;">Our Promise</div>
        <h3 style="font-family:var(--font-display);font-size:1.8rem;color:var(--maroon);margin-bottom:14px;">Fresh Every Day,<br>Just Like 1947</h3>
        <p style="color:var(--text-mid);line-height:1.8;font-size:0.9rem;">Our halwais wake up before sunrise to prepare fresh sweets using century-old recipes. No preservatives, no shortcuts — just pure ghee, fresh milk & handpicked ingredients from trusted farmers.</p>
        <div class="store-features">
          <div class="store-feat">
            <div class="store-feat-icon">🌿</div>
            <div>
              <h4>100% Natural Ingredients</h4>
              <p>Pure desi ghee, fresh chhena, and premium dry fruits sourced directly from farmers.</p>
            </div>
          </div>
          <div class="store-feat">
            <div class="store-feat-icon">👨‍🍳</div>
            <div>
              <h4>Generational Recipes</h4>
              <p>Our recipes have been perfected over 75+ years, passed down through generations of master halwais.</p>
            </div>
          </div>
          <div class="store-feat">
            <div class="store-feat-icon">📍</div>
            <div>
              <h4>15+ Stores Across India</h4>
              <p>Visit us in Agra, Delhi, Jaipur, Mumbai, Lucknow and more cities. Open 7 days a week.</p>
            </div>
          </div>
          <div class="store-feat">
            <div class="store-feat-icon">🚚</div>
            <div>
              <h4>Pan India Delivery</h4>
              <p>Fresh sweets packed in insulated boxes with ice packs — delivered to 25,000+ pincodes.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- LOYALTY -->
<section class="loyalty-bg">
  <div class="section-inner">
    <div class="loyalty-inner">
      <div>
        <div class="section-tag" style="border-color:rgba(201,146,10,0.4);color:var(--gold-light);background:rgba(201,146,10,0.15);display:inline-block;margin-bottom:16px;">Rewards Program</div>
        <h3 class="loyalty-title">Earn Mithai Miles<br>with Every Purchase</h3>
        <p class="loyalty-desc">Join our loyalty program and earn points on every order. Redeem for free sweets, exclusive discounts & early access to festival specials.</p>
        <div class="loyalty-steps">
          <div class="loyalty-step"><div class="step-num">1</div><div class="step-text">Sign up free — get 100 welcome points instantly</div></div>
          <div class="loyalty-step"><div class="step-num">2</div><div class="step-text">Earn 1 Mithai Mile per ₹10 spent</div></div>
          <div class="loyalty-step"><div class="step-num">3</div><div class="step-text">500 miles = ₹50 off your next order</div></div>
          <div class="loyalty-step"><div class="step-num">4</div><div class="step-text">Unlock Gold & Platinum tiers for extra perks</div></div>
        </div>
        <button class="btn-loyalty" onclick="showToast('🎉 Loyalty signup coming soon!')">Join Free – Get 100 Points</button>
      </div>
      <div class="loyalty-card-visual">
        <div class="pts">🪙 250</div>
        <div class="pts-label">Your Mithai Miles</div>
        <div class="loyalty-perks">
          <div class="perk"><span class="perk-icon">🎂</span><div class="perk-label">Birthday Bonus</div></div>
          <div class="perk"><span class="perk-icon">🎉</span><div class="perk-label">Festival Deals</div></div>
          <div class="perk"><span class="perk-icon">🚚</span><div class="perk-label">Free Delivery</div></div>
          <div class="perk"><span class="perk-icon">👑</span><div class="perk-label">VIP Access</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials-bg">
  <div class="section-inner">
    <div class="section-header">
      <div class="section-tag">Customer Love</div>
      <h2 class="section-title">What Our <span class="ital">Patrons Say</span></h2>
      <div class="divider-ornament"><div class="divider-line"></div><div class="divider-diamond"></div><div class="divider-line"></div></div>
    </div>
    <div class="testimonials-grid">
      <div class="testi-card">
        <div class="testi-stars">★★★★★</div>
        <p class="testi-text">The Kaju Katli is absolutely divine — melt-in-mouth texture, perfect sweetness. Ordered for Diwali and everyone loved it. Will definitely order again!</p>
        <div class="testi-author"><div class="testi-avatar">P</div><div><div class="testi-name">Priya Sharma</div><div class="testi-loc">📍 Delhi</div></div></div>
      </div>
      <div class="testi-card">
        <div class="testi-stars">★★★★★</div>
        <p class="testi-text">Ordered the Royal Hamper for my parents' anniversary. The packaging was stunning, sweets were fresh and the delivery was super fast. Highly recommended!</p>
        <div class="testi-author"><div class="testi-avatar">R</div><div><div class="testi-name">Rahul Gupta</div><div class="testi-loc">📍 Mumbai</div></div></div>
      </div>
      <div class="testi-card">
        <div class="testi-stars">★★★★☆</div>
        <p class="testi-text">The Gujiya for Holi was exactly like my naani used to make — crispy outside, perfectly sweet inside. Nostalgia in every bite. Thank you Lalla Halwai!</p>
        <div class="testi-author"><div class="testi-avatar">S</div><div><div class="testi-name">Sunita Agarwal</div><div class="testi-loc">📍 Jaipur</div></div></div>
      </div>
      <div class="testi-card">
        <div class="testi-stars">★★★★★</div>
        <p class="testi-text">Bulk ordered 50 hampers for our office Diwali celebration. Got amazing discount, beautiful packaging and everything arrived on time. Professional service!</p>
        <div class="testi-author"><div class="testi-avatar">A</div><div><div class="testi-name">Amit Verma</div><div class="testi-loc">📍 Bangalore</div></div></div>
      </div>
    </div>
  </div>
</section>

<!-- NEWSLETTER -->
<section class="newsletter-bg">
  <div class="section-inner">
    <div class="newsletter-inner">
      <div class="section-tag">Stay Connected</div>
      <h2 class="section-title">Get <span class="ital">Festive Offers</span> First</h2>
      <p style="color:var(--text-mid);font-size:0.9rem;">Subscribe for exclusive deals, new sweet launches & festive discount coupons — straight to your inbox.</p>
      <div class="newsletter-form">
        <input type="email" id="emailInput" placeholder="Your email address…">
        <button onclick="subscribeNewsletter()">Subscribe 🎉</button>
      </div>
      <p style="font-size:0.72rem;color:var(--text-light);margin-top:12px;">🔒 No spam. Unsubscribe anytime. Get a 10% coupon on sign-up!</p>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-inner">
    <div class="footer-brand">
      <div class="logo" style="margin-bottom:14px;">
        <div class="logo-icon">🪔</div>
        <div class="logo-text">
          <div class="brand">Lalla Halwai</div>
          <div class="sub">Since 1947 · Agra</div>
        </div>
      </div>
      <p class="footer-desc">India's most beloved mithai house — crafting authentic Indian sweets with pure ingredients and traditional recipes for over 75 years.</p>
      <div class="footer-contact">
        <div class="contact-item"><span class="ico">📞</span><span>+91 98765 43210</span></div>
        <div class="contact-item"><span class="ico">✉️</span><span>hello@lallahalwai.com</span></div>
        <div class="contact-item"><span class="ico">📍</span><span>123, Sadar Bazaar, Agra – 282001, Uttar Pradesh</span></div>
        <div class="contact-item"><span class="ico">🕐</span><span>Open daily: 8:00 AM – 10:00 PM</span></div>
      </div>
      <div class="social-links">
        <a class="social-btn" onclick="showToast('Instagram coming soon!')">📸</a>
        <a class="social-btn" onclick="showToast('Facebook coming soon!')">👍</a>
        <a class="social-btn" href="https://wa.me/919876543210" target="_blank">💬</a>
        <a class="social-btn" onclick="showToast('YouTube coming soon!')">▶️</a>
      </div>
    </div>
    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="#">Sweets</a></li>
        <li><a href="#">Namkeen</a></li>
        <li><a href="#">Gift Hampers</a></li>
        <li><a href="#">Festival Specials</a></li>
        <li><a href="#">Snacks</a></li>
        <li><a href="#">Track Order</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Information</h4>
      <ul>
        <li><a href="#">About Us</a></li>
        <li><a href="#">Our Story</a></li>
        <li><a href="#">Careers</a></li>
        <li><a href="#">Franchise</a></li>
        <li><a href="#">Catering Services</a></li>
        <li><a href="#">Media & Press</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Support</h4>
      <ul>
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Shipping Policy</a></li>
        <li><a href="#">Refund Policy</a></li>
        <li><a href="#">Terms & Conditions</a></li>
        <li><a href="#">FAQ</a></li>
        <li><a href="#">Contact Us</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Our Stores</h4>
      <ul>
        <li><a href="#">Agra – Main Store</a></li>
        <li><a href="#">Delhi – CP</a></li>
        <li><a href="#">Delhi – Karol Bagh</a></li>
        <li><a href="#">Jaipur – MI Road</a></li>
        <li><a href="#">Mumbai – Dadar</a></li>
        <li><a href="#">All Locations →</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2026 Lalla Halwai Pvt. Ltd. All rights reserved. | FSSAI: 10220042000123</span>
    <div style="display:flex;gap:16px;align-items:center;">
      <a href="#">Privacy</a> | <a href="#">Terms</a>
      <div class="payment-icons">
        <span class="payment-icon">UPI</span>
        <span class="payment-icon">VISA</span>
        <span class="payment-icon">MC</span>
        <span class="payment-icon">NetBanking</span>
        <span class="payment-icon">COD</span>
      </div>
    </div>
  </div>
</footer>

<!-- WHATSAPP FLOAT -->
<div class="wa-float">
  <div class="wa-tooltip">💬 Chat with us on WhatsApp</div>
  <a href="https://wa.me/919368325633?text=Hello%20Lalla%20Halwai!%20I%20want%20to%20order%20sweets." class="wa-btn" target="_blank">💬</a>
</div>

<!-- CART DRAWER -->
<div class="cart-overlay" id="cartOverlay" onclick="closeCart()"></div>
<div class="cart-drawer" id="cartDrawer">
  <div class="cart-header">
    <h3>🛒 Your Cart</h3>
    <button class="cart-close" onclick="closeCart()">✕</button>
  </div>
  <div class="cart-items" id="cartItems">
    <div style="text-align:center;padding:48px 20px;color:var(--text-light);">
      <div style="font-size:3.5rem;margin-bottom:12px;">🛒</div>
      <p style="font-size:0.9rem;">Your cart is empty.<br>Add some sweets!</p>
    </div>
  </div>
  <div class="cart-footer" id="cartFooter" style="display:none;">
    <div class="coupon-row">
      <input type="text" id="couponInput" placeholder="Coupon code (try HOLI25)" style="text-transform:uppercase;">
      <button onclick="applyCoupon()">Apply</button>
    </div>
    <div class="cart-subtotal"><span>Subtotal</span><span id="subtotalAmt">₹0</span></div>
    <div class="cart-subtotal" id="discountRow" style="display:none;color:#2D7A2D;font-weight:600;">
      <span>Discount</span><span id="discountAmt">-₹0</span>
    </div>
    <div class="cart-subtotal"><span>Delivery</span><span id="deliveryAmt" style="color:#2D7A2D;">FREE 🎉</span></div>
    <div class="cart-total"><span>Total</span><span id="totalAmt">₹0</span></div>
    <button class="btn-checkout" onclick="openCheckout()">Proceed to Checkout →</button>
  </div>
</div>

<!-- CHECKOUT MODAL (injected by script.js — just needs the wrapper) -->
<div id="checkoutModal" style="display:none;align-items:center;justify-content:center;">
  <div id="checkoutBox"></div>
</div>

<!-- QUICK VIEW MODAL -->
<div class="modal-overlay" id="modalOverlay" onclick="closeModal(event)">
  <div class="modal" id="modal">
    <button class="modal-close" onclick="closeModal()">✕</button>
    <div class="modal-grid">
      <div class="modal-img" id="modalImg">🍬</div>
      <div class="modal-info">
        <div class="modal-cat" id="modalCat">Sweets</div>
        <div class="modal-name" id="modalName">Sweet Name</div>
        <div class="testi-stars">★★★★★ <span style="color:var(--text-light);font-size:0.78rem;">(124 reviews)</span></div>
        <div class="modal-price" id="modalPrice">₹ 0</div>
        <p class="modal-desc" id="modalDesc">Fresh, handcrafted with pure ingredients.</p>
        <div style="font-size:0.8rem;color:var(--text-mid);margin-bottom:10px;font-weight:600;">Select Weight:</div>
        <div class="weight-opts">
          <button class="weight-opt active">250g</button>
          <button class="weight-opt">500g</button>
          <button class="weight-opt">1 kg</button>
          <button class="weight-opt">2 kg</button>
        </div>
        <div class="modal-btns">
          <button class="btn-modal-cart" id="modalCartBtn" onclick="addFromModal()">Add to Cart</button>
          <button class="btn-modal-wish" onclick="showToast('❤️ Added to wishlist!')">❤️</button>
        </div>
        <div style="margin-top:14px;font-size:0.75rem;color:var(--text-light);display:flex;gap:14px;">
          <span>✅ Fresh & Pure</span>
          <span>🚚 Ships in 24hr</span>
          <span>↩️ Easy Return</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast"></div>


</body>
</html>
