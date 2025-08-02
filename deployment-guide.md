# دليل نشر المتجر الإلكتروني

## خيارات النشر المجانية

### 1. 000webhost (مجاني)
- انتقل إلى: https://www.000webhost.com/
- أنشئ حساب مجاني
- احصل على استضافة PHP مجانية مع قاعدة بيانات MySQL

### 2. InfinityFree (مجاني)
- انتقل إلى: https://infinityfree.net/
- استضافة PHP مجانية مع دعم MySQL
- مساحة تخزين كبيرة

### 3. Heroku (مجاني مع قيود)
- انتقل إلى: https://heroku.com/
- يدعم PHP و MySQL
- سهل النشر عبر Git

### 4. Netlify + PlanetScale (للمطورين)
- Netlify للواجهة الأمامية
- PlanetScale لقاعدة البيانات

## خطوات النشر

### للاستضافة التقليدية (cPanel):

1. **رفع الملفات:**
   ```
   - ارفع جميع الملفات إلى مجلد public_html
   - تأكد من رفع مجلد api/ و config/ و setup/
   ```

2. **إعداد قاعدة البيانات:**
   ```
   - أنشئ قاعدة بيانات MySQL جديدة
   - سجل اسم قاعدة البيانات واسم المستخدم وكلمة المرور
   - عدّل ملف config/database.php
   ```

3. **تحديث إعدادات قاعدة البيانات:**
   ```php
   // في config/database.php
   private $host = "localhost"; // أو عنوان الخادم
   private $db_name = "اسم_قاعدة_البيانات_الجديدة";
   private $username = "اسم_المستخدم";
   private $password = "كلمة_المرور";
   ```

4. **تشغيل سكريبت الإعداد:**
   ```
   - زر yoursite.com/setup/create_database.php
   - سيتم إنشاء الجداول والبيانات التجريبية
   ```

### للنشر على Heroku:

1. **إنشاء ملفات Heroku:**
   ```
   - Procfile
   - composer.json
   - متغيرات البيئة
   ```

2. **رفع المشروع:**
   ```bash
   git init
   git add .
   git commit -m "Initial commit"
   heroku create your-app-name
   git push heroku main
   ```

## ملاحظات مهمة

- تأكد من تحديث مسارات API في script.js
- فعّل HTTPS للأمان
- اضبط إعدادات CORS حسب الحاجة
- احتفظ بنسخة احتياطية من قاعدة البيانات

## الدعم الفني

إذا واجهت مشاكل في النشر، تحقق من:
- إعدادات PHP (يجب أن تكون 7.4 أو أحدث)
- صلاحيات الملفات
- إعدادات قاعدة البيانات
- سجلات الأخطاء في cPanel