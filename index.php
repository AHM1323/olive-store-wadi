<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجر الأرز الفاخر - أجود أنواع الأرز</title>
    <link rel="stylesheet" href="public/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- خلفية متحركة -->
    <div class="animated-bg"></div>
    
    <!-- أشكال عائمة -->
    <div class="floating-shapes">
        <div class="shape shape1"></div>
        <div class="shape shape2"></div>
        <div class="shape shape3"></div>
        <div class="shape shape4"></div>
        <div class="shape shape5"></div>
    </div>

    <!-- شريط التنقل -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <i class="fas fa-seedling"></i>
                <span>متجر الأرز الفاخر</span>
            </div>
            
            <ul class="nav-menu">
                <li><a href="#home" class="nav-link">الرئيسية</a></li>
                <li><a href="#products" class="nav-link">المنتجات</a></li>
                <li><a href="#about" class="nav-link">من نحن</a></li>
                <li><a href="#contact" class="nav-link">اتصل بنا</a></li>
                <li><a href="#orders" class="nav-link">الطلبات</a></li>
            </ul>
            
            <div class="nav-buttons">
                <button class="cart-btn" onclick="toggleCart()">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count">0</span>
                </button>
                <button class="login-btn" onclick="showAuthModal()">
                    <i class="fas fa-user"></i>
                    تسجيل الدخول
                </button>
            </div>
            
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- القسم الرئيسي -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1 class="hero-title">أجود أنواع الأرز في العالم</h1>
            <p class="hero-subtitle">نقدم لك أفضل أنواع الأرز المستوردة من أجود المزارع العالمية</p>
            <div class="hero-buttons">
                <button class="btn-primary" onclick="scrollToSection('products')">تسوق الآن</button>
                <button class="btn-secondary" onclick="scrollToSection('about')">اعرف المزيد</button>
            </div>
        </div>
        <div class="hero-image">
            <img src="public/images/hero-rice.jpg" alt="أرز فاخر" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTAwIiBoZWlnaHQ9IjMwMCIgdmlld0JveD0iMCAwIDUwMCAzMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI1MDAiIGhlaWdodD0iMzAwIiBmaWxsPSIjZjVmNWY1Ii8+Cjx0ZXh0IHg9IjI1MCIgeT0iMTUwIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSIjOTk5IiBmb250LXNpemU9IjE4Ij7Yt9ix2LIg2YHYp9iu2LE8L3RleHQ+Cjwvc3ZnPg=='">
        </div>
    </section>

    <!-- قسم المميزات -->
    <section class="features">
        <div class="container">
            <h2 class="section-title">لماذا نحن الأفضل؟</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3>جودة عالية</h3>
                    <p>نختار أجود أنواع الأرز من أفضل المزارع العالمية</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3>توصيل سريع</h3>
                    <p>نوصل طلبك في أسرع وقت ممكن لضمان الطازجية</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>ضمان الجودة</h3>
                    <p>نضمن لك جودة المنتج أو استرداد كامل للمبلغ</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3>دعم 24/7</h3>
                    <p>فريق خدمة العملاء متاح على مدار الساعة لمساعدتك</p>
                </div>
            </div>
        </div>
    </section>

    <!-- قسم من نحن -->
    <section id="about" class="about">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2 class="section-title">من نحن</h2>
                    <p>نحن متجر متخصص في بيع أجود أنواع الأرز المستوردة من أفضل المزارع حول العالم. نسعى لتقديم أعلى مستويات الجودة والخدمة لعملائنا الكرام.</p>
                    <p>مع خبرة تزيد عن 20 عاماً في مجال تجارة الأرز، نفخر بكوننا الخيار الأول للعائلات التي تبحث عن الجودة والطعم الأصيل.</p>
                    <div class="about-stats">
                        <div class="stat">
                            <h3>10000+</h3>
                            <p>عميل راضٍ</p>
                        </div>
                        <div class="stat">
                            <h3>50+</h3>
                            <p>نوع من الأرز</p>
                        </div>
                        <div class="stat">
                            <h3>20+</h3>
                            <p>سنة خبرة</p>
                        </div>
                    </div>
                </div>
                <div class="about-image">
                    <img src="public/images/about-us.jpg" alt="من نحن" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTAwIiBoZWlnaHQ9IjQwMCIgdmlld0JveD0iMCAwIDUwMCA0MDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI1MDAiIGhlaWdodD0iNDAwIiBmaWxsPSIjZjVmNWY1Ii8+Cjx0ZXh0IHg9IjI1MCIgeT0iMjAwIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSIjOTk5IiBmb250LXNpemU9IjE4Ij7Zhdit2YYg2YbYrdmGPC90ZXh0Pgo8L3N2Zz4='">
                </div>
            </div>
        </div>
    </section>

    <!-- قسم المنتجات -->
    <section id="products" class="products">
        <div class="container">
            <h2 class="section-title">منتجاتنا</h2>
            
            <!-- فلاتر المنتجات -->
            <div class="product-filters">
                <button class="filter-btn active" data-category="all">جميع المنتجات</button>
                <button class="filter-btn" data-category="basmati">بسمتي</button>
                <button class="filter-btn" data-category="jasmine">ياسمين</button>
                <button class="filter-btn" data-category="egyptian">مصري</button>
                <button class="filter-btn" data-category="indian">هندي</button>
            </div>
            
            <!-- شبكة المنتجات -->
            <div class="products-grid" id="products-grid">
                <!-- سيتم تحميل المنتجات هنا بواسطة JavaScript -->
            </div>
        </div>
    </section>

    <!-- قسم التقييمات -->
    <section class="reviews">
        <div class="container">
            <h2 class="section-title">آراء عملائنا</h2>
            <div class="reviews-grid" id="reviews-grid">
                <!-- سيتم تحميل التقييمات هنا بواسطة JavaScript -->
            </div>
            
            <!-- نموذج إضافة تقييم -->
            <div class="add-review">
                <h3>شاركنا رأيك</h3>
                <form id="review-form">
                    <input type="text" id="reviewer-name" placeholder="اسمك" required>
                    <div class="rating-input">
                        <span>التقييم:</span>
                        <div class="stars">
                            <i class="fas fa-star" data-rating="1"></i>
                            <i class="fas fa-star" data-rating="2"></i>
                            <i class="fas fa-star" data-rating="3"></i>
                            <i class="fas fa-star" data-rating="4"></i>
                            <i class="fas fa-star" data-rating="5"></i>
                        </div>
                    </div>
                    <textarea id="review-comment" placeholder="اكتب تقييمك هنا..." required></textarea>
                    <button type="submit" class="btn-primary">إرسال التقييم</button>
                </form>
            </div>
        </div>
    </section>

    <!-- قسم إدارة الطلبات -->
    <section id="orders" class="orders-section">
        <div class="container">
            <h2 class="section-title">إدارة الطلبات</h2>
            
            <!-- بحث الطلبات -->
            <div class="order-search">
                <div class="search-container">
                    <input type="text" id="order-search" placeholder="ابحث برقم الطلب أو رقم الهاتف أو البريد الإلكتروني">
                    <button onclick="searchOrders()" class="btn-primary">
                        <i class="fas fa-search"></i>
                        بحث
                    </button>
                </div>
            </div>
            
            <!-- قائمة الطلبات -->
            <div class="orders-list" id="orders-list">
                <!-- سيتم تحميل الطلبات هنا بواسطة JavaScript -->
            </div>
        </div>
    </section>

    <!-- قسم اتصل بنا -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">اتصل بنا</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h3>العنوان</h3>
                            <p>شارع الملك فهد، الرياض، المملكة العربية السعودية</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h3>الهاتف</h3>
                            <p>+966 50 123 4567</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h3>البريد الإلكتروني</h3>
                            <p>info@ricestore.com</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h3>ساعات العمل</h3>
                            <p>السبت - الخميس: 9:00 ص - 10:00 م</p>
                        </div>
                    </div>
                </div>
                
                <form class="contact-form">
                    <input type="text" placeholder="الاسم" required>
                    <input type="email" placeholder="البريد الإلكتروني" required>
                    <input type="tel" placeholder="رقم الهاتف" required>
                    <textarea placeholder="الرسالة" rows="5" required></textarea>
                    <button type="submit" class="btn-primary">إرسال الرسالة</button>
                </form>
            </div>
        </div>
    </section>

    <!-- الفوتر -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>متجر الأرز الفاخر</h3>
                    <p>نقدم لك أجود أنواع الأرز من أفضل المزارع العالمية</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>روابط سريعة</h3>
                    <ul>
                        <li><a href="#home">الرئيسية</a></li>
                        <li><a href="#products">المنتجات</a></li>
                        <li><a href="#about">من نحن</a></li>
                        <li><a href="#contact">اتصل بنا</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>خدماتنا</h3>
                    <ul>
                        <li><a href="#">توصيل مجاني</a></li>
                        <li><a href="#">ضمان الجودة</a></li>
                        <li><a href="#">دعم العملاء</a></li>
                        <li><a href="#">استرداد المبلغ</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>معلومات الاتصال</h3>
                    <p><i class="fas fa-phone"></i> +966 50 123 4567</p>
                    <p><i class="fas fa-envelope"></i> info@ricestore.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> الرياض، السعودية</p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 متجر الأرز الفاخر. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

    <!-- سلة التسوق الجانبية -->
    <div class="cart-sidebar" id="cart-sidebar">
        <div class="cart-header">
            <h3>سلة التسوق</h3>
            <button class="close-cart" onclick="toggleCart()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="cart-items" id="cart-items">
            <!-- سيتم تحميل عناصر السلة هنا -->
        </div>
        
        <div class="cart-footer">
            <div class="cart-total">
                <span>المجموع: <span id="cart-total">0</span> ريال</span>
            </div>
            <button class="checkout-btn" onclick="showCheckoutModal()">
                <i class="fas fa-credit-card"></i>
                إتمام الشراء
            </button>
        </div>
    </div>

    <!-- نافذة تسجيل الدخول -->
    <div class="modal" id="auth-modal">
        <div class="modal-content">
            <span class="close" onclick="closeAuthModal()">&times;</span>
            <div class="auth-container">
                <div class="auth-tabs">
                    <button class="auth-tab active" onclick="showLogin()">تسجيل الدخول</button>
                    <button class="auth-tab" onclick="showRegister()">إنشاء حساب</button>
                </div>
                
                <form id="login-form" class="auth-form">
                    <h2>تسجيل الدخول</h2>
                    <input type="email" placeholder="البريد الإلكتروني" required>
                    <input type="password" placeholder="كلمة المرور" required>
                    <button type="submit" class="btn-primary">دخول</button>
                    <a href="#" class="forgot-password">نسيت كلمة المرور؟</a>
                </form>
                
                <form id="register-form" class="auth-form" style="display: none;">
                    <h2>إنشاء حساب جديد</h2>
                    <input type="text" placeholder="الاسم الكامل" required>
                    <input type="email" placeholder="البريد الإلكتروني" required>
                    <input type="tel" placeholder="رقم الهاتف" required>
                    <input type="password" placeholder="كلمة المرور" required>
                    <input type="password" placeholder="تأكيد كلمة المرور" required>
                    <button type="submit" class="btn-primary">إنشاء حساب</button>
                </form>
            </div>
        </div>
    </div>

    <!-- نافذة إتمام الشراء -->
    <div class="modal" id="checkout-modal">
        <div class="modal-content">
            <span class="close" onclick="closeCheckoutModal()">&times;</span>
            <div class="checkout-container">
                <h2>إتمام الشراء</h2>
                <form id="checkout-form" class="checkout-form">
                    <div class="form-group">
                        <label>الاسم الكامل</label>
                        <input type="text" id="customer-name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>البريد الإلكتروني</label>
                        <input type="email" id="customer-email" required>
                    </div>
                    
                    <div class="form-group">
                        <label>رقم الهاتف</label>
                        <input type="tel" id="customer-phone" required>
                    </div>
                    
                    <div class="form-group">
                        <label>العنوان</label>
                        <textarea id="customer-address" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>طريقة الدفع</label>
                        <select id="payment-method">
                            <option value="cash">الدفع عند الاستلام</option>
                            <option value="card">بطاقة ائتمان</option>
                            <option value="bank">تحويل بنكي</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>ملاحظات إضافية</label>
                        <textarea id="order-notes" rows="2"></textarea>
                    </div>
                    
                    <div class="order-summary">
                        <h3>ملخص الطلب</h3>
                        <div id="checkout-items"></div>
                        <div class="total-amount">
                            <strong>المجموع الكلي: <span id="checkout-total">0</span> ريال</strong>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-primary">تأكيد الطلب</button>
                </form>
            </div>
        </div>
    </div>

    <!-- نافذة تفاصيل المنتج -->
    <div class="modal" id="product-modal">
        <div class="modal-content">
            <span class="close" onclick="closeProductModal()">&times;</span>
            <div class="product-details" id="product-details">
                <!-- سيتم تحميل تفاصيل المنتج هنا -->
            </div>
        </div>
    </div>

    <!-- رسائل التنبيه -->
    <div class="alert" id="alert">
        <span class="alert-message"></span>
        <button class="alert-close" onclick="closeAlert()">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <script src="public/script.js"></script>
</body>
</html>