# دليل النشر السريع 🚀

## خطوات النشر في 5 دقائق

### 1. اختر منصة الاستضافة

#### 🆓 **مجاني - 000webhost**
1. اذهب إلى https://www.000webhost.com/
2. أنشئ حساب جديد
3. أنشئ موقع جديد
4. ارفع الملفات عبر File Manager

#### 🆓 **مجاني - InfinityFree**
1. اذهب إلى https://infinityfree.net/
2. أنشئ حساب جديد
3. أنشئ موقع جديد
4. ارفع الملفات عبر File Manager

#### 💰 **مدفوع - cPanel**
1. اشتري استضافة تدعم PHP و MySQL
2. ادخل إلى cPanel
3. ارفع الملفات عبر File Manager

### 2. رفع الملفات

```
📁 ارفع هذه المجلدات والملفات:
├── api/
├── config/
├── public/
├── setup/
├── .htaccess
├── index.php
├── deploy.php
├── server-config.php
└── test-deployment.php
```

### 3. إعداد قاعدة البيانات

1. **أنشئ قاعدة بيانات MySQL جديدة**
2. **اكتب معلومات قاعدة البيانات:**
   - اسم الخادم (Host)
   - اسم قاعدة البيانات
   - اسم المستخدم
   - كلمة المرور

### 4. تشغيل الإعداد التلقائي

زر هذا الرابط في المتصفح:
```
https://yoursite.com/deploy.php
```

سيقوم بـ:
- ✅ التحقق من متطلبات PHP
- ✅ إنشاء ملفات الإعداد
- ✅ إعداد قاعدة البيانات
- ✅ إنشاء الجداول والبيانات التجريبية

### 5. اختبار الموقع

زر هذا الرابط للتأكد من عمل كل شيء:
```
https://yoursite.com/test-deployment.php
```

### 6. الوصول للموقع

```
https://yoursite.com/
```

---

## إعدادات خاصة لكل منصة

### 000webhost
```php
// في ملف .env أو مباشرة في config/database.php
DB_HOST=localhost
DB_NAME=id21234567_store_db
DB_USER=id21234567_user
DB_PASS=your_password
```

### InfinityFree
```php
DB_HOST=sql123.infinityfree.com
DB_NAME=if0_12345678_store_db
DB_USER=if0_12345678
DB_PASS=your_password
```

### Heroku
```bash
# إنشاء تطبيق
heroku create your-app-name

# إضافة قاعدة بيانات
heroku addons:create cleardb:ignite

# رفع الكود
git push heroku main
```

---

## حل المشاكل الشائعة

### ❌ خطأ "Database connection failed"
- تأكد من صحة بيانات قاعدة البيانات
- تأكد من إنشاء قاعدة البيانات
- زر `/test-deployment.php` للتشخيص

### ❌ خطأ "500 Internal Server Error"
- تحقق من أن PHP 7.4+ مدعوم
- تأكد من رفع ملف `.htaccess`
- تحقق من أذونات الملفات

### ❌ الصفحة لا تظهر بشكل صحيح
- تأكد من رفع مجلد `public/`
- تحقق من مسارات CSS و JavaScript
- زر `/server-config.php` لمعرفة نوع الخادم

---

## روابط مفيدة

- **اختبار الموقع:** `yoursite.com/test-deployment.php`
- **معلومات الخادم:** `yoursite.com/server-config.php`
- **إعداد قاعدة البيانات:** `yoursite.com/setup/create_database.php`
- **النشر التلقائي:** `yoursite.com/deploy.php`

---

## الدعم

إذا واجهت مشاكل:
1. زر `/test-deployment.php` أولاً
2. تحقق من سجلات الأخطاء في cPanel
3. تأكد من متطلبات PHP
4. راجع الدليل المفصل في `deployment-guide.md`