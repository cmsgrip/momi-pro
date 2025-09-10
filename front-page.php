<?php
/**
 * The template for displaying the homepage
 *
 * @package Momi Pro
 */

get_header(); ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Premium Baby Products for Modern Parents</h1>
            <p>Discover our collection of organic, safe, and innovative products designed to make parenting easier and more enjoyable.</p>
            <div class="hero-buttons">
                <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn">Shop Now</a>
                <a href="#" class="btn btn-secondary">New Arrivals</a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Categories -->
<section class="categories">
    <div class="container">
        <div class="section-title">
            <h2>Shop By Category</h2>
        </div>
        
        <div class="category-grid">
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-baby"></i>
                </div>
                <div class="category-content">
                    <h3>Newborn Essentials</h3>
                    <a href="#">Shop Now</a>
                </div>
            </div>
            
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-tshirt"></i>
                </div>
                <div class="category-content">
                    <h3>Baby Clothing</h3>
                    <a href="#">Shop Now</a>
                </div>
            </div>
            
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-cube"></i>
                </div>
                <div class="category-content">
                    <h3>Toys & Games</h3>
                    <a href="#">Shop Now</a>
                </div>
            </div>
            
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-chair"></i>
                </div>
                <div class="category-content">
                    <h3>Nursery Furniture</h3>
                    <a href="#">Shop Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="products">
    <div class="container">
        <div class="section-title">
            <h2>Featured Products</h2>
        </div>
        
        <?php
        // Display featured products
        echo do_shortcode('[featured_products per_page="4" columns="4"]');
        ?>
    </div>
</section>

<!-- Promo Section -->
<section class="promo">
    <div class="container">
        <h2>Summer Sale - Up to 40% Off</h2>
        <p>Enjoy huge discounts on our premium baby products. Limited time offer, don't miss out!</p>
        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn">Shop the Sale</a>
    </div>
</section>

<!-- Testimonials -->
<section class="testimonials">
    <div class="container">
        <div class="section-title">
            <h2>What Parents Say</h2>
        </div>
        
        <div class="testimonial-grid">
            <div class="testimonial-card">
                <div class="testimonial-text">
                    "The quality of Momi Pro products is exceptional. My baby loves the organic cotton clothes, and I love how soft and durable they are!"
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <div class="author-name">Sarah Johnson</div>
                        <div class="author-title">New Mom</div>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <div class="testimonial-text">
                    "The customer service is outstanding. They helped me choose the perfect stroller for our needs, and it has made our daily walks so much easier."
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <div class="author-name">Michael Thompson</div>
                        <div class="author-title">Father of Twins</div>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <div class="testimonial-text">
                    "As a pediatrician, I recommend Momi Pro to all my patients. Their products are safe, well-designed, and made with high-quality materials."
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <div class="author-name">Dr. Emily Rodriguez</div>
                        <div class="author-title">Pediatrician</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="newsletter">
    <div class="container">
        <h2>Join Our Newsletter</h2>
        <p>Subscribe to get exclusive offers, parenting tips, and early access to new products.</p>
        <form class="newsletter-form">
            <input type="email" class="newsletter-input" placeholder="Your email address">
            <button type="submit" class="newsletter-btn">Subscribe</button>
        </form>
    </div>
</section>

<?php get_footer(); ?>
