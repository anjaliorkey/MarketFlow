
@extends('layouts.customer')

@section('title', 'MarketFlow - Your Marketplace, Your Choice')

@section('content')

<!-- MARKETFLOW PREMIUM HERO SLIDER -->
<section class="marketflow-banner">

    <div id="marketflowSlider" class="carousel slide carousel-fade"
         data-bs-ride="carousel" data-bs-interval="5000">

        <!-- SLIDER INDICATORS -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#marketflowSlider" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#marketflowSlider" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#marketflowSlider" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#marketflowSlider" data-bs-slide-to="3"></button>
            <button type="button" data-bs-target="#marketflowSlider" data-bs-slide-to="4"></button>
        </div>

        <div class="carousel-inner">

            <!-- SLIDE 1: MARKETPLACE -->
            <div class="carousel-item active">
                <div class="banner-slide">
                    <div class="banner-content">
                        <span class="banner-tag">WELCOME TO MARKETFLOW</span>

                        <h1>
                            Everything You Love.
                            <span>All in One Place.</span>
                        </h1>

                        <p>
                            Discover an exciting world of products from
                            multiple sellers. Shop your favourites,
                            all in one marketplace.
                        </p>

                        <div class="banner-buttons">
                            <a href="#" class="banner-btn">
                                Explore Marketplace
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                        <div class="banner-features">
                            <span><i class="bi bi-truck"></i> Easy Shopping</span>
                            <span><i class="bi bi-shield-check"></i> Secure Payments</span>
                        </div>
                    </div>

                    <div class="banner-visual">
                        <div class="banner-image-main">
                            <img src="https://images.unsplash.com/photo-1472851294608-062f824d29cc?w=900"
                                 alt="Shopping Marketplace">
                        </div>

                        <div class="banner-image-small banner-image-one">
                            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400"
                                 alt="Shopping products">
                        </div>

                        <div class="banner-image-small banner-image-two">
                            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400"
                                 alt="Watch collection">
                        </div>

                        <div class="banner-gold-circle"></div>
                    </div>
                </div>
            </div>


            <!-- SLIDE 2: FASHION -->
            <div class="carousel-item">
                <div class="banner-slide">
                    <div class="banner-content">
                        <span class="banner-tag">STYLE YOUR WAY</span>

                        <h1>
                            Discover Your
                            <span>Signature Style.</span>
                        </h1>

                        <p>
                            Explore fashion, footwear and accessories
                            from different sellers. Find your style
                            and make every day special.
                        </p>

                        <div class="banner-buttons">
                            <a href="#" class="banner-btn">
                                Explore Fashion
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                        <div class="banner-features">
                            <span><i class="bi bi-stars"></i> Latest Trends</span>
                            <span><i class="bi bi-bag-check"></i> More Choices</span>
                        </div>
                    </div>

                    <div class="banner-visual">
                        <div class="banner-image-main">
                            <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=900"
                                 alt="Fashion collection">
                        </div>

                        <div class="banner-image-small banner-image-one">
                            <img src="https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=400"
                                 alt="Fashion handbag">
                        </div>

                        <div class="banner-image-small banner-image-two">
                            <img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=400"
                                 alt="Fashion footwear">
                        </div>

                        <div class="banner-gold-circle"></div>
                    </div>
                </div>
            </div>


            <!-- SLIDE 3: ELECTRONICS -->
            <div class="carousel-item">
                <div class="banner-slide">
                    <div class="banner-content">
                        <span class="banner-tag">TECH MEETS LIFESTYLE</span>

                        <h1>
                            Upgrade Your
                            <span>Everyday Technology.</span>
                        </h1>

                        <p>
                            Discover smart gadgets, electronics
                            and accessories that make your life
                            more connected.
                        </p>

                        <div class="banner-buttons">
                            <a href="#" class="banner-btn">
                                Explore Electronics
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                        <div class="banner-features">
                            <span><i class="bi bi-lightning-charge"></i> Smart Choices</span>
                            <span><i class="bi bi-headphones"></i> Latest Gadgets</span>
                        </div>
                    </div>

                    <div class="banner-visual">
                        <div class="banner-image-main">
                            <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?w=900"
                                 alt="Electronics collection">
                        </div>

                        <div class="banner-image-small banner-image-one">
                            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400"
                                 alt="Headphones">
                        </div>

                        <div class="banner-image-small banner-image-two">
                            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400"
                                 alt="Smart watch">
                        </div>

                        <div class="banner-gold-circle"></div>
                    </div>
                </div>
            </div>


            <!-- SLIDE 4: HOME & LIVING -->
            <div class="carousel-item">
                <div class="banner-slide">
                    <div class="banner-content">
                        <span class="banner-tag">MAKE YOUR SPACE BEAUTIFUL</span>

                        <h1>
                            Bring Home
                            <span>Something Beautiful.</span>
                        </h1>

                        <p>
                            Explore home decor, furniture and
                            everyday essentials to create a space
                            you truly love.
                        </p>

                        <div class="banner-buttons">
                            <a href="#" class="banner-btn">
                                Explore Home & Living
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                        <div class="banner-features">
                            <span><i class="bi bi-house-heart"></i> Home Essentials</span>
                            <span><i class="bi bi-gem"></i> Beautiful Designs</span>
                        </div>
                    </div>

                    <div class="banner-visual">
                        <div class="banner-image-main">
                            <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=900"
                                 alt="Home decor">
                        </div>

                        <div class="banner-image-small banner-image-one">
                            <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=400"
                                 alt="Home interior">
                        </div>

                        <div class="banner-image-small banner-image-two">
                            <img src="https://images.unsplash.com/photo-1494438639946-1ebd1d20bf85?w=400"
                                 alt="Home accessories">
                        </div>

                        <div class="banner-gold-circle"></div>
                    </div>
                </div>
            </div>


            <!-- SLIDE 5: BEAUTY -->
            <div class="carousel-item">
                <div class="banner-slide">
                    <div class="banner-content">
                        <span class="banner-tag">BEAUTY & PERSONAL CARE</span>

                        <h1>
                            Feel Good.
                            <span>Look Your Best.</span>
                        </h1>

                        <p>
                            Discover beauty, skincare and personal
                            care essentials from your favourite
                            marketplace sellers.
                        </p>

                        <div class="banner-buttons">
                            <a href="#" class="banner-btn">
                                Explore Beauty
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                        <div class="banner-features">
                            <span><i class="bi bi-heart"></i> Self Care</span>
                            <span><i class="bi bi-stars"></i> Beauty Essentials</span>
                        </div>
                    </div>

                    <div class="banner-visual">
                        <div class="banner-image-main">
                            <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=900"
                                 alt="Beauty products">
                        </div>

                        <div class="banner-image-small banner-image-one">
                            <img src="https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=400"
                                 alt="Skincare products">
                        </div>

                        <div class="banner-image-small banner-image-two">
                            <img src="https://images.unsplash.com/photo-1541643600914-78b084683601?w=400"
                                 alt="Perfume">
                        </div>

                        <div class="banner-gold-circle"></div>
                    </div>
                </div>
            </div>

        </div>

        <!-- PREVIOUS -->
        <button class="carousel-control-prev" type="button"
                data-bs-target="#marketflowSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <!-- NEXT -->
        <button class="carousel-control-next" type="button"
                data-bs-target="#marketflowSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>
</section>



<!-- ALL PRODUCTS SECTION -->
<section class="all-products-section">

    <div class="all-products-container">

        <!-- HEADING -->
        <div class="all-products-heading">
            <div>
                <span>DISCOVER MARKETFLOW</span>
                <h2>Explore <strong>All Products</strong></h2>
            </div>
        </div>

        <!-- PRODUCTS -->
        <div class="row g-3">

            <!-- PRODUCT 1 -->
            <div class="col-6 col-md-4 col-lg-2">
                <div class="all-product-card">
                    <div class="all-product-image">
                        <span class="all-product-discount">-40%</span>
                        <button class="all-wishlist" type="button">
                            <i class="bi bi-heart"></i>
                        </button>
                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400" alt="Sports Shoes">
                    </div>
                    <div class="all-product-info">
                        <small>Footwear</small>
                        <h6>Premium Sports Shoes</h6>
                        <div class="all-product-rating">
                            <i class="bi bi-star-fill"></i> 4.5
                        </div>
                        <div class="all-product-price">
                            ₹1,499 <del>₹2,499</del>
                        </div>
                        <button class="all-cart-btn" type="button">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>

            <!-- PRODUCT 2 -->
            <div class="col-6 col-md-4 col-lg-2">
                <div class="all-product-card">
                    <div class="all-product-image">
                        <span class="all-product-discount">-30%</span>
                        <button class="all-wishlist" type="button">
                            <i class="bi bi-heart"></i>
                        </button>
                        <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400" alt="Headphones">
                    </div>
                    <div class="all-product-info">
                        <small>Electronics</small>
                        <h6>Wireless Headphones</h6>
                        <div class="all-product-rating">
                            <i class="bi bi-star-fill"></i> 4.5
                        </div>
                        <div class="all-product-price">
                            ₹1,999 <del>₹2,899</del>
                        </div>
                        <button class="all-cart-btn" type="button">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>

            <!-- PRODUCT 3 -->
            <div class="col-6 col-md-4 col-lg-2">
                <div class="all-product-card">
                    <div class="all-product-image">
                        <span class="all-product-discount">-25%</span>
                        <button class="all-wishlist" type="button">
                            <i class="bi bi-heart"></i>
                        </button>
                        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400" alt="Watch">
                    </div>
                    <div class="all-product-info">
                        <small>Accessories</small>
                        <h6>Classic Wrist Watch</h6>
                        <div class="all-product-rating">
                            <i class="bi bi-star-fill"></i> 4.2
                        </div>
                        <div class="all-product-price">
                            ₹2,299 <del>₹3,099</del>
                        </div>
                        <button class="all-cart-btn" type="button">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>

            <!-- PRODUCT 4 -->
            <div class="col-6 col-md-4 col-lg-2">
                <div class="all-product-card">
                    <div class="all-product-image">
                        <span class="all-product-discount">-35%</span>
                        <button class="all-wishlist" type="button">
                            <i class="bi bi-heart"></i>
                        </button>
                        <img src="https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=400" alt="Handbag">
                    </div>
                    <div class="all-product-info">
                        <small>Fashion</small>
                        <h6>Elegant Handbag</h6>
                        <div class="all-product-rating">
                            <i class="bi bi-star-fill"></i> 4.4
                        </div>
                        <div class="all-product-price">
                            ₹1,799 <del>₹2,799</del>
                        </div>
                        <button class="all-cart-btn" type="button">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>

            <!-- PRODUCT 5 -->
            <div class="col-6 col-md-4 col-lg-2">
                <div class="all-product-card">
                    <div class="all-product-image">
                        <span class="all-product-discount">-20%</span>
                        <button class="all-wishlist" type="button">
                            <i class="bi bi-heart"></i>
                        </button>
                        <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=400" alt="Beauty Products">
                    </div>
                    <div class="all-product-info">
                        <small>Beauty</small>
                        <h6>Beauty Care Kit</h6>
                        <div class="all-product-rating">
                            <i class="bi bi-star-fill"></i> 4.3
                        </div>
                        <div class="all-product-price">
                            ₹899 <del>₹1,199</del>
                        </div>
                        <button class="all-cart-btn" type="button">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>

            <!-- PRODUCT 6 -->
            <div class="col-6 col-md-4 col-lg-2">
                <div class="all-product-card">
                    <div class="all-product-image">
                        <span class="all-product-discount">-15%</span>
                        <button class="all-wishlist" type="button">
                            <i class="bi bi-heart"></i>
                        </button>
                        <img src="https://images.unsplash.com/photo-1494438639946-1ebd1d20bf85?w=400" alt="Home Decor">
                    </div>
                    <div class="all-product-info">
                        <small>Home & Living</small>
                        <h6>Home Decor Item</h6>
                        <div class="all-product-rating">
                            <i class="bi bi-star-fill"></i> 4.1
                        </div>
                        <div class="all-product-price">
                            ₹1,099 <del>₹1,299</del>
                        </div>
                        <button class="all-cart-btn" type="button">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <!-- VIEW ALL BUTTON AT LAST -->
        <div class="all-products-footer">
            <a href="#" class="all-products-view-btn">
                View All Products
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

    </div>

</section>




<!-- SHOP BY CATEGORY SECTION -->
<section class="market-category-section">

    <div class="category-container">

        <!-- SECTION HEADING -->
        <div class="category-heading">
            <div>
                <span class="category-subtitle">EXPLORE OUR COLLECTION</span>
                <h2>Shop By <span>Category</span></h2>
                <p>Discover products across all your favourite categories.</p>
            </div>

            <a href="#" class="category-view-all">
                View All Categories
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <!-- CATEGORY CARDS -->
        <div class="row g-4">

            <!-- FASHION -->
            <div class="col-6 col-md-4 col-lg-2">
                <a href="#" class="category-card">
                    <div class="category-image">
                        <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=500"
                             alt="Fashion">
                    </div>
                    <div class="category-info">
                        <h5>Fashion</h5>
                        <span>Explore Collection <i class="bi bi-arrow-right"></i></span>
                    </div>
                </a>
            </div>

            <!-- ELECTRONICS -->
            <div class="col-6 col-md-4 col-lg-2">
                <a href="#" class="category-card">
                    <div class="category-image">
                        <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?w=500"
                             alt="Electronics">
                    </div>
                    <div class="category-info">
                        <h5>Electronics</h5>
                        <span>Explore Collection <i class="bi bi-arrow-right"></i></span>
                    </div>
                </a>
            </div>

            <!-- HOME & LIVING -->
            <div class="col-6 col-md-4 col-lg-2">
                <a href="#" class="category-card">
                    <div class="category-image">
                        <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=500"
                             alt="Home and Living">
                    </div>
                    <div class="category-info">
                        <h5>Home & Living</h5>
                        <span>Explore Collection <i class="bi bi-arrow-right"></i></span>
                    </div>
                </a>
            </div>

            <!-- BEAUTY -->
            <div class="col-6 col-md-4 col-lg-2">
                <a href="#" class="category-card">
                    <div class="category-image">
                        <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=500"
                             alt="Beauty">
                    </div>
                    <div class="category-info">
                        <h5>Beauty</h5>
                        <span>Explore Collection <i class="bi bi-arrow-right"></i></span>
                    </div>
                </a>
            </div>

            <!-- SPORTS -->
            <div class="col-6 col-md-4 col-lg-2">
                <a href="#" class="category-card">
                    <div class="category-image">
                        <img src="https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=500"
                             alt="Sports and Fitness">
                    </div>
                    <div class="category-info">
                        <h5>Sports</h5>
                        <span>Explore Collection <i class="bi bi-arrow-right"></i></span>
                    </div>
                </a>
            </div>

            <!-- ACCESSORIES -->
            <div class="col-6 col-md-4 col-lg-2">
                <a href="#" class="category-card">
                    <div class="category-image">
                        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500"
                             alt="Accessories">
                    </div>
                    <div class="category-info">
                        <h5>Accessories</h5>
                        <span>Explore Collection <i class="bi bi-arrow-right"></i></span>
                    </div>
                </a>
            </div>

        </div>

    </div>

</section>



<!-- SPECIAL OFFERS SECTION -->
<section class="market-deals-section">

    <div class="deals-container">

        <!-- HEADING -->
        <div class="deals-heading">
            <div>
                <span class="deals-subtitle">DON'T MISS OUT</span>
                <h2>Special <span>Offers & Deals</span></h2>
                <p>Discover exciting offers on your favourite products.</p>
            </div>

            <a href="#" class="deals-view-all">
                View All Deals <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <!-- DEALS GRID -->
        <div class="row g-4">

            <!-- DEAL 1 -->
            <div class="col-lg-6">
                <div class="deal-card deal-fashion">

                    <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1000"
                         alt="Fashion Sale">

                    <div class="deal-overlay"></div>

                    <div class="deal-content">
                        <span class="deal-tag">FASHION COLLECTION</span>
                        <h3>Refresh Your<br>Wardrobe</h3>
                        <p>Explore stylish picks for every occasion.</p>

                        <a href="#" class="deal-btn">
                            Explore Now <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                </div>
            </div>

            <!-- DEAL 2 -->
            <div class="col-lg-6">
                <div class="deal-card deal-electronics">

                    <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?w=1000"
                         alt="Electronics Collection">

                    <div class="deal-overlay"></div>

                    <div class="deal-content">
                        <span class="deal-tag">TECHNOLOGY COLLECTION</span>
                        <h3>Discover Smart<br>Technology</h3>
                        <p>Find gadgets that upgrade your lifestyle.</p>

                        <a href="#" class="deal-btn">
                            Explore Now <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                </div>
            </div>

        </div>

    </div>

</section>



<!-- BEST SELLERS SECTION -->
<section class="market-products-section">

    <div class="products-container">

        <!-- SECTION HEADING -->
        <div class="products-heading">
            <div>
                <span class="products-subtitle">CUSTOMER FAVOURITES</span>
                <h2>Our Best <span>Sellers</span></h2>
                <p>Explore some of the most loved products on MarketFlow.</p>
            </div>

            <a href="#" class="products-view-all">
                View All Products <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <!-- PRODUCT CARDS -->
        <div class="row g-4">

            <!-- PRODUCT 1 -->
            <div class="col-6 col-md-4 col-lg-3">
                <div class="market-product-card">

                    <div class="product-image">
                        <span class="product-badge">Popular</span>

                        <button class="product-wishlist" type="button">
                            <i class="bi bi-heart"></i>
                        </button>

                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600"
                             alt="Red Sports Shoes">
                    </div>

                    <div class="product-details">
                        <span class="product-category">Fashion & Footwear</span>
                        <h5>Premium Sports Shoes</h5>

                        <div class="product-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                            <span>(4.5)</span>
                        </div>

                        <div class="product-price">
                            <strong>₹1,499</strong>
                            <del>₹2,499</del>
                            <span>40% OFF</span>
                        </div>

                        <button class="add-cart-btn" type="button">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </div>

                </div>
            </div>

            <!-- PRODUCT 2 -->
            <div class="col-6 col-md-4 col-lg-3">
                <div class="market-product-card">

                    <div class="product-image">
                        <span class="product-badge">Trending</span>

                        <button class="product-wishlist" type="button">
                            <i class="bi bi-heart"></i>
                        </button>

                        <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600"
                             alt="Wireless Headphones">
                    </div>

                    <div class="product-details">
                        <span class="product-category">Electronics</span>
                        <h5>Wireless Headphones</h5>

                        <div class="product-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                            <span>(4.5)</span>
                        </div>

                        <div class="product-price">
                            <strong>₹1,999</strong>
                            <del>₹3,499</del>
                            <span>43% OFF</span>
                        </div>

                        <button class="add-cart-btn" type="button">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </div>

                </div>
            </div>

            <!-- PRODUCT 3 -->
            <div class="col-6 col-md-4 col-lg-3">
                <div class="market-product-card">

                    <div class="product-image">
                        <span class="product-badge">Best Seller</span>

                        <button class="product-wishlist" type="button">
                            <i class="bi bi-heart"></i>
                        </button>

                        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600"
                             alt="Premium Wrist Watch">
                    </div>

                    <div class="product-details">
                        <span class="product-category">Accessories</span>
                        <h5>Classic Wrist Watch</h5>

                        <div class="product-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star"></i>
                            <span>(4.0)</span>
                        </div>

                        <div class="product-price">
                            <strong>₹2,299</strong>
                            <del>₹3,999</del>
                            <span>42% OFF</span>
                        </div>

                        <button class="add-cart-btn" type="button">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </div>

                </div>
            </div>

            <!-- PRODUCT 4 -->
            <div class="col-6 col-md-4 col-lg-3">
                <div class="market-product-card">

                    <div class="product-image">
                        <span class="product-badge">New Arrival</span>

                        <button class="product-wishlist" type="button">
                            <i class="bi bi-heart"></i>
                        </button>

                        <img src="https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=600"
                             alt="Women's Handbag">
                    </div>

                    <div class="product-details">
                        <span class="product-category">Fashion</span>
                        <h5>Elegant Women's Handbag</h5>

                        <div class="product-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                            <span>(4.5)</span>
                        </div>

                        <div class="product-price">
                            <strong>₹1,799</strong>
                            <del>₹2,999</del>
                            <span>40% OFF</span>
                        </div>

                        <button class="add-cart-btn" type="button">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </div>

                </div>
            </div>

        </div>

    </div>

</section>



@endsection
