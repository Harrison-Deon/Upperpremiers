<link rel="stylesheet" href="{{ asset('css/bestsellers.css') }}">

<section class="bestsellers" id="bestsellers">
    <div class="container">
        <div class="section-header">
            <h2><span class="section-icon">⭐</span> Our Bestsellers</h2>
            <p class="section-subtitle">Most popular study materials chosen by successful students</p>
        </div>
        
        <div class="products-grid">
            <!-- Product 1 -->
            <div class="product-card" data-product="1">
                <div class="product-badge hot">🔥 Hot</div>
                <div class="product-image-container">
                    <img src="{{ asset('images/gl.jpg') }}" alt="Study Guide 2024" class="product-image">
                    <div class="product-overlay-btn">Quick View 👀</div>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Live Stream Wifi Camera Button</h3>
                    <p class="product-description">Live-stream WiFi camera in compact button.</p>
                    <div class="product-meta">
                        <div class="product-rating">
                            <span class="stars">⭐⭐⭐⭐⭐</span>
                            <span class="rating-text">(4.9/5)</span>
                        </div>
                        <div class="product-price">$149.99</div>
                    </div>
                    <div class="product-features">
                        <span class="feature">📹 4K Live Streaming</span>
                        <span class="feature">📶 WiFi & App Control</span>
                    </div>
                </div>
            </div>
            
            <!-- Product 2 -->
            <div class="product-card" data-product="2">
                <div class="product-badge new">🆕 New</div>
                <div class="product-image-container">
                    <img src="{{ asset('images/rd.webp') }}" alt="Practice Tests" class="product-image">
                    <div class="product-overlay-btn">Quick View 👀</div>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Mini Wireless Wifi Portable Modem</h3>
                    <p class="product-description">Portable, high-speed WiFi hotspot for everywhere.</p>
                    <div class="product-meta">
                        <div class="product-rating">
                            <span class="stars">⭐⭐⭐⭐⭐</span>
                            <span class="rating-text">(4.8/5)</span>
                        </div>
                        <div class="product-price">$144.99</div>
                    </div>
                    <div class="product-features">
                        <span class="feature">📡 SIM Slot 4G/5G</span>
                        <span class="feature">🌍 Travel Hotspot</span>
                    </div>
                </div>
            </div>
            
            <!-- Product 3 -->
            <div class="product-card" data-product="3">
                <div class="product-badge popular">💫 Popular</div>
                <div class="product-image-container">
                    <img src="{{ asset('images/cl.webp') }}" alt="Video Course" class="product-image">
                    <div class="product-overlay-btn">Quick View 👀</div>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Camera Lens Cap</h3>
                    <p class="product-description">Essential protection for your camera lens.</p>
                    <div class="product-meta">
                        <div class="product-rating">
                            <span class="stars">⭐⭐⭐⭐⭐</span>
                            <span class="rating-text">(4.9/5)</span>
                        </div>
                        <div class="product-price">$14.99</div>
                    </div>
                    <div class="product-features">
                        <span class="feature">🔒 Scratch & Dust Protection</span>
                        <span class="feature">📏 Fits Multiple Sizes</span>
                    </div>
                </div>
            </div>
            
            <!-- Product 4 -->
            <div class="product-card" data-product="4">
                <div class="product-badge value">💎 Value</div>
                <div class="product-image-container">
                    <img src="{{ asset('images/vc.webp') }}" alt="Revision Kit" class="product-image">
                    <div class="product-overlay-btn">Quick View 👀</div>
                </div>
                <div class="product-info">
                    <h3 class="product-title">Mini Concealed Spy Earphone Earpiece</h3>
                    <p class="product-description">Experience seamless discreet communication.</p>
                    <div class="product-meta">
                        <div class="product-rating">
                            <span class="stars">⭐⭐⭐⭐⭐</span>
                            <span class="rating-text">(4.7/5)</span>
                        </div>
                        <div class="product-price">$87.99</div>
                    </div>
                    <div class="product-features">
                        <span class="feature">🎧 Invisible Bluetooth Design</span>
                        <span class="feature">🔋 Long-Lasting Battery</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Product Detail Overlay -->
    <div class="product-detail-overlay">
        <div class="overlay-content">
            <button class="close-overlay">
                <span class="close-icon">✕</span>
            </button>
            
            <div class="overlay-product">
                <div class="overlay-image-container">
                    <img id="overlay-image" src="" alt="Product Image" class="overlay-image">
                </div>
                
                <div class="overlay-details">
                    <div class="overlay-badge" id="overlay-badge"></div>
                    <h2 id="overlay-title" class="overlay-title"></h2>
                    <p id="overlay-description" class="overlay-description"></p>
                    
                    <div class="overlay-rating">
                        <span class="stars">⭐⭐⭐⭐⭐</span>
                        <span class="rating-text" id="overlay-rating"></span>
                    </div>
                    
                    <div class="overlay-features" id="overlay-features"></div>
                    
                    <div class="overlay-price-container">
                        <div id="overlay-price" class="overlay-price"></div>
                        <div class="price-note">+ Free Shipping 🚚</div>
                    </div>
                    
                    <div class="overlay-actions">
                        <a href="https://wa.me/14038797808" class="whatsapp-btn" target="_blank">
                            <span class="btn-icon">💬</span>
                            Purchase on WhatsApp
                            <span class="btn-arrow">→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="overlay-backdrop"></div>
</section>

<script src="{{ asset('js/bestsellers.js') }}"></script>
