const http = require('http');
const fs = require('fs');
const path = require('path');
const url = require('url');

// محاكي بسيط لـ PHP - يقوم بإرجاع محتوى HTML بدلاً من تنفيذ PHP
const server = http.createServer((req, res) => {
    const parsedUrl = url.parse(req.url, true);
    let pathname = parsedUrl.pathname;
    
    // إعداد CORS headers
    res.setHeader('Access-Control-Allow-Origin', '*');
    res.setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
    res.setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization');
    
    if (req.method === 'OPTIONS') {
        res.writeHead(200);
        res.end();
        return;
    }
    
    // التعامل مع الصفحة الرئيسية
    if (pathname === '/') {
        pathname = '/index.php';
    }
    
    // التعامل مع API calls - إرجاع بيانات تجريبية
    if (pathname.startsWith('/api/')) {
        res.setHeader('Content-Type', 'application/json');
        
        if (pathname === '/api/products.php') {
            const products = [
                // خضروات طازجة
                {
                    id: 1,
                    name: "بصل مصري",
                    price: 700.00,
                    image: "https://via.placeholder.com/300x200/8B5A2B/white?text=بصل+مصري",
                    category: "خضروات",
                    description: "بصل مصري طازج عالي الجودة",
                    origin: "مصر",
                    grade: "طازج",
                    weight: "1 كيلو"
                },
                {
                    id: 2,
                    name: "بوليف عادي",
                    price: 300.00,
                    image: "https://via.placeholder.com/300x200/F8F8FF/black?text=بوليف+عادي",
                    category: "خضروات",
                    description: "بوليف عادي طازج",
                    origin: "مصر",
                    grade: "طازج",
                    weight: "1 كيلو"
                },
                {
                    id: 3,
                    name: "بوليف فاخر",
                    price: 400.00,
                    image: "https://via.placeholder.com/300x200/F0F8FF/black?text=بوليف+فاخر",
                    category: "خضروات",
                    description: "بوليف فاخر عالي الجودة",
                    origin: "مصر",
                    grade: "فاخر",
                    weight: "1 كيلو"
                },
                {
                    id: 4,
                    name: "حيار قشه مصري",
                    price: 715.00,
                    image: "https://via.placeholder.com/300x200/228B22/white?text=خيار+قشة",
                    category: "خضروات",
                    description: "خيار قشة مصري طازج",
                    origin: "مصر",
                    grade: "طازج",
                    weight: "1 كيلو"
                },
                {
                    id: 5,
                    name: "خيار فكوك سليم",
                    price: 500.00,
                    image: "https://via.placeholder.com/300x200/32CD32/white?text=خيار+فكوك",
                    category: "خضروات",
                    description: "خيار فكوك سليم طازج",
                    origin: "مصر",
                    grade: "طازج",
                    weight: "1 كيلو"
                },
                {
                    id: 6,
                    name: "خيار قشه مستورد",
                    price: 2400.00,
                    image: "https://via.placeholder.com/300x200/006400/white?text=خيار+مستورد",
                    category: "خضروات",
                    description: "خيار قشة مستورد عالي الجودة",
                    origin: "مستورد",
                    grade: "ممتاز",
                    weight: "1 كيلو"
                },
                {
                    id: 7,
                    name: "فلفل بلدي طنطاوي",
                    price: 250.00,
                    image: "https://via.placeholder.com/300x200/FF6347/white?text=فلفل+بلدي",
                    category: "خضروات",
                    description: "فلفل بلدي من طنطا",
                    origin: "مصر",
                    grade: "بلدي",
                    weight: "1 كيلو"
                },
                {
                    id: 8,
                    name: "فلفل مكسيكي",
                    price: 250.00,
                    image: "https://via.placeholder.com/300x200/DC143C/white?text=فلفل+مكسيكي",
                    category: "خضروات",
                    description: "فلفل مكسيكي حار",
                    origin: "المكسيك",
                    grade: "حار",
                    weight: "1 كيلو"
                },
                {
                    id: 9,
                    name: "فلفل هالبينو احمر واخضر",
                    price: 400.00,
                    image: "https://via.placeholder.com/300x200/FF4500/white?text=هالبينو",
                    category: "خضروات",
                    description: "فلفل هالبينو متنوع الألوان",
                    origin: "المكسيك",
                    grade: "حار",
                    weight: "1 كيلو"
                },
                // زيتون ومخللات
                {
                    id: 10,
                    name: "زيتون اخضر سليم",
                    price: 1300.00,
                    image: "https://via.placeholder.com/300x200/9ACD32/white?text=زيتون+أخضر",
                    category: "مخللات",
                    description: "زيتون أخضر سليم عالي الجودة",
                    origin: "مصر",
                    grade: "ممتاز",
                    weight: "1 كيلو"
                },
                {
                    id: 11,
                    name: "زيتون اخضر شرائح",
                    price: 1500.00,
                    image: "https://via.placeholder.com/300x200/8FBC8F/white?text=زيتون+شرائح",
                    category: "مخللات",
                    description: "زيتون أخضر مقطع شرائح",
                    origin: "مصر",
                    grade: "ممتاز",
                    weight: "1 كيلو"
                },
                {
                    id: 12,
                    name: "زيتون اخضر محشي جزر",
                    price: 1600.00,
                    image: "https://via.placeholder.com/300x200/90EE90/white?text=زيتون+محشي",
                    category: "مخللات",
                    description: "زيتون أخضر محشي بالجزر",
                    origin: "مصر",
                    grade: "ممتاز",
                    weight: "1 كيلو"
                },
                {
                    id: 13,
                    name: "زيتون اسباني جامبو",
                    price: 1700.00,
                    image: "https://via.placeholder.com/300x200/7CFC00/white?text=زيتون+جامبو",
                    category: "مخللات",
                    description: "زيتون إسباني حجم جامبو",
                    origin: "إسبانيا",
                    grade: "جامبو",
                    weight: "1 كيلو"
                },
                {
                    id: 14,
                    name: "زيتون اسباني سوبر",
                    price: 1800.00,
                    image: "https://via.placeholder.com/300x200/ADFF2F/white?text=زيتون+سوبر",
                    category: "مخللات",
                    description: "زيتون إسباني سوبر عالي الجودة",
                    origin: "إسبانيا",
                    grade: "سوبر",
                    weight: "1 كيلو"
                },
                {
                    id: 15,
                    name: "زيتون اسود شرائح",
                    price: 1400.00,
                    image: "https://via.placeholder.com/300x200/2F4F4F/white?text=زيتون+أسود",
                    category: "مخللات",
                    description: "زيتون أسود مقطع شرائح",
                    origin: "مصر",
                    grade: "ممتاز",
                    weight: "1 كيلو"
                },
                {
                    id: 16,
                    name: "زيتون اسود شرائح طبيعي",
                    price: 1800.00,
                    image: "https://via.placeholder.com/300x200/1C1C1C/white?text=زيتون+طبيعي",
                    category: "مخللات",
                    description: "زيتون أسود شرائح طبيعي",
                    origin: "مصر",
                    grade: "طبيعي",
                    weight: "1 كيلو"
                },
                {
                    id: 17,
                    name: "زيتون دولسي",
                    price: 1400.00,
                    image: "https://via.placeholder.com/300x200/556B2F/white?text=زيتون+دولسي",
                    category: "مخللات",
                    description: "زيتون دولسي مميز",
                    origin: "إيطاليا",
                    grade: "مميز",
                    weight: "1 كيلو"
                },
                {
                    id: 18,
                    name: "زيتون كالاماتا جامبو",
                    price: 2000.00,
                    image: "https://via.placeholder.com/300x200/800080/white?text=كالاماتا+جامبو",
                    category: "مخللات",
                    description: "زيتون كالاماتا حجم جامبو",
                    origin: "اليونان",
                    grade: "جامبو",
                    weight: "1 كيلو"
                },
                {
                    id: 19,
                    name: "زيتون كالاماتا سوبر",
                    price: 2300.00,
                    image: "https://via.placeholder.com/300x200/4B0082/white?text=كالاماتا+سوبر",
                    category: "مخللات",
                    description: "زيتون كالاماتا سوبر فاخر",
                    origin: "اليونان",
                    grade: "سوبر",
                    weight: "1 كيلو"
                },
                {
                    id: 20,
                    name: "زيتون كالاماتا مشرح زيت",
                    price: 2500.00,
                    image: "https://via.placeholder.com/300x200/483D8B/white?text=كالاماتا+زيت",
                    category: "مخللات",
                    description: "زيتون كالاماتا مشرح بالزيت",
                    origin: "اليونان",
                    grade: "فاخر",
                    weight: "1 كيلو"
                },
                {
                    id: 21,
                    name: "زيتون مشوي",
                    price: 2000.00,
                    image: "https://via.placeholder.com/300x200/8B4513/white?text=زيتون+مشوي",
                    category: "مخللات",
                    description: "زيتون مشوي بالأعشاب",
                    origin: "إيطاليا",
                    grade: "مشوي",
                    weight: "1 كيلو"
                },
                {
                    id: 22,
                    name: "زيتون مفدغ زيت",
                    price: 1900.00,
                    image: "https://via.placeholder.com/300x200/6B8E23/white?text=زيتون+مفدغ",
                    category: "مخللات",
                    description: "زيتون مفدغ بالزيت",
                    origin: "مصر",
                    grade: "ممتاز",
                    weight: "1 كيلو"
                },
                // منتجات أخرى
                {
                    id: 23,
                    name: "لوكس ساده وخلطه",
                    price: 250.00,
                    image: "https://via.placeholder.com/300x200/D2691E/white?text=لوكس+مخلوط",
                    category: "مكسرات",
                    description: "لوكس سادة وخلطة متنوعة",
                    origin: "مصر",
                    grade: "مخلوط",
                    weight: "1 كيلو"
                },
                {
                    id: 24,
                    name: "ليمون مزبد",
                    price: 250.00,
                    image: "https://via.placeholder.com/300x200/FFD700/black?text=ليمون+مزبد",
                    category: "خضروات",
                    description: "ليمون مزبد طازج",
                    origin: "مصر",
                    grade: "طازج",
                    weight: "1 كيلو"
                }
            ];
            res.writeHead(200);
            res.end(JSON.stringify(products)); // إرجاع المصفوفة مباشرة
            return;
        }
        
        if (pathname === '/api/cart.php') {
            if (req.method === 'GET') {
                // إرجاع سلة تسوق تجريبية
                const cart = [
                    {
                        id: 1,
                        name: "هاتف ذكي متطور",
                        price: 2500,
                        quantity: 1,
                        image: "https://via.placeholder.com/300x200/4F46E5/white?text=هاتف+ذكي"
                    }
                ];
                res.writeHead(200);
                res.end(JSON.stringify(cart)); // إرجاع المصفوفة مباشرة
            } else if (req.method === 'POST') {
                res.writeHead(200);
                res.end(JSON.stringify({ success: true, message: 'تم إضافة المنتج إلى السلة' }));
            } else if (req.method === 'PUT') {
                res.writeHead(200);
                res.end(JSON.stringify({ success: true, message: 'تم تحديث الكمية' }));
            } else if (req.method === 'DELETE') {
                res.writeHead(200);
                res.end(JSON.stringify({ success: true, message: 'تم حذف المنتج من السلة' }));
            }
            return;
        }
        
        if (pathname === '/api/reviews.php') {
            if (req.method === 'GET') {
                const reviews = [
                    {
                        id: 1,
                        product_name: "هاتف ذكي متطور",
                        customer_name: "أحمد محمد",
                        rating: 5,
                        comment: "منتج ممتاز وجودة عالية",
                        created_at: "2024-01-15"
                    },
                    {
                        id: 2,
                        product_name: "لابتوب عالي الأداء",
                        customer_name: "فاطمة علي",
                        rating: 4,
                        comment: "أداء رائع ومناسب للعمل",
                        created_at: "2024-01-14"
                    },
                    {
                        id: 3,
                        product_name: "ساعة ذكية أنيقة",
                        customer_name: "محمد أحمد",
                        rating: 5,
                        comment: "ساعة رائعة وتصميم جميل",
                        created_at: "2024-01-13"
                    }
                ];
                res.writeHead(200);
                res.end(JSON.stringify(reviews)); // إرجاع المصفوفة مباشرة
            } else if (req.method === 'POST') {
                res.writeHead(200);
                res.end(JSON.stringify({ success: true, message: 'تم إضافة التقييم بنجاح' }));
            }
            return;
        }
        
        // API غير موجود
        res.writeHead(404);
        res.end(JSON.stringify({ success: false, message: 'API not found' }));
        return;
    }
    
    // التعامل مع الملفات العادية
    let filePath;
    
    // إذا كان ملف PHP، قم بإرجاع index.html بدلاً منه
    if (path.extname(pathname) === '.php') {
        if (pathname === '/index.php') {
            filePath = path.join(__dirname, 'public', 'index.html');
        } else {
            res.writeHead(404);
            res.end('PHP file not supported in demo mode');
            return;
        }
    } else if (pathname.startsWith('/public/')) {
        // الملفات في مجلد public
        filePath = path.join(__dirname, pathname);
    } else if (pathname === '/styles.css' || pathname === '/script.js') {
        // ملفات CSS و JS في مجلد public
        filePath = path.join(__dirname, 'public', pathname);
    } else {
        // الملفات الأخرى
        filePath = path.join(__dirname, pathname);
    }
    
    const ext = path.extname(filePath);
    const mimeTypes = {
        '.html': 'text/html',
        '.js': 'text/javascript',
        '.css': 'text/css',
        '.json': 'application/json',
        '.png': 'image/png',
        '.jpg': 'image/jpg',
        '.gif': 'image/gif',
        '.svg': 'image/svg+xml',
        '.ico': 'image/x-icon'
    };
    
    const contentType = mimeTypes[ext] || 'text/plain';
    
    if (fs.existsSync(filePath)) {
        fs.readFile(filePath, (err, content) => {
            if (err) {
                res.writeHead(500);
                res.end('Server Error');
            } else {
                res.writeHead(200, { 'Content-Type': contentType });
                res.end(content, 'utf-8');
            }
        });
    } else {
        res.writeHead(404);
        res.end('File not found');
    }
});

server.listen(8080, () => {
    console.log('Server running at http://localhost:8080/');
    console.log('PHP simulation mode - APIs return demo data');
});