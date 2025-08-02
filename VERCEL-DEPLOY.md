# 🚀 نشر الموقع على Vercel - دليل سريع

## 🎯 لماذا Vercel؟
- ✅ **مجاني تماماً**
- ✅ **نشر فوري** في ثوانٍ
- ✅ **دعم PHP** كامل
- ✅ **SSL مجاني**
- ✅ **سرعة عالية**
- ✅ **سهولة في الاستخدام**

---

## 📋 خطوات النشر (5 دقائق)

### الطريقة 1: النشر المباشر (الأسهل)

#### 1. إنشاء حساب Vercel:
- اذهب إلى: https://vercel.com/
- اضغط "Sign Up"
- سجل دخول بـ GitHub أو Google أو Email

#### 2. رفع الموقع:
- اضغط "New Project"
- اختر "Browse All Templates"
- أو اسحب مجلد الموقع مباشرة

#### 3. إعداد المشروع:
- اسم المشروع: `my-store` (أو أي اسم تريده)
- Framework: `Other`
- Root Directory: `./`

#### 4. النشر:
- اضغط "Deploy"
- انتظر 1-2 دقيقة
- ستحصل على رابط مثل: `https://my-store.vercel.app`

---

### الطريقة 2: عبر GitHub (للمطورين)

#### 1. رفع الكود على GitHub:
```bash
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/username/my-store.git
git push -u origin main
```

#### 2. ربط Vercel بـ GitHub:
- في Vercel اختر "Import Git Repository"
- اختر المستودع من GitHub
- اضغط "Deploy"

---

## 🗄️ قاعدة البيانات

### خيارات قاعدة البيانات المجانية:

#### 1. PlanetScale (مُوصى به):
- اذهب إلى: https://planetscale.com/
- أنشئ حساب مجاني
- أنشئ قاعدة بيانات جديدة
- احصل على معلومات الاتصال

#### 2. Railway:
- اذهب إلى: https://railway.app/
- أنشئ مشروع MySQL جديد
- احصل على معلومات الاتصال

#### 3. Aiven:
- اذهب إلى: https://aiven.io/
- أنشئ خدمة MySQL مجانية

---

## ⚙️ إعداد متغيرات البيئة

### في لوحة تحكم Vercel:
1. اذهب إلى مشروعك
2. اضغط "Settings"
3. اضغط "Environment Variables"
4. أضف هذه المتغيرات:

```
DB_HOST=your-database-host
DB_NAME=your-database-name
DB_USER=your-database-user
DB_PASS=your-database-password
DB_PORT=3306
```

---

## 🔧 ملفات مهمة تم إنشاؤها:

### 1. vercel.json
- إعدادات نشر Vercel
- توجيه الطلبات للملفات الصحيحة
- إعداد PHP runtime

### 2. Structure للنشر:
```
📁 api/          → PHP APIs
📁 public/       → Static files (HTML, CSS, JS)
📁 config/       → Database config
📁 setup/        → Database setup
📄 vercel.json   → Vercel config
📄 package.json  → Project info
```

---

## 🎯 بعد النشر

### 1. إعداد قاعدة البيانات:
زر هذا الرابط:
```
https://your-site.vercel.app/setup/create_database.php
```

### 2. اختبار الموقع:
```
https://your-site.vercel.app/
```

### 3. فحص الحالة:
```
https://your-site.vercel.app/check-ready.php
```

---

## 🚨 ملاحظات مهمة

### ✅ ما يعمل على Vercel:
- ✅ PHP APIs
- ✅ Static files (HTML, CSS, JS)
- ✅ Database connections
- ✅ File uploads (محدود)

### ⚠️ قيود Vercel:
- ⚠️ **لا يدعم MySQL محلي** - تحتاج قاعدة بيانات خارجية
- ⚠️ **ملفات مؤقتة فقط** - لا تحفظ الملفات المرفوعة
- ⚠️ **حد زمني للتنفيذ** - 10 ثوانٍ للطلب الواحد

---

## 🔄 تحديث الموقع

### تحديث تلقائي:
- أي تغيير في الكود سيؤدي لنشر تلقائي
- إذا كان مربوط بـ GitHub

### تحديث يدوي:
- ارفع الملفات الجديدة
- Vercel سيعيد النشر تلقائياً

---

## 🎉 مثال على الرابط النهائي:

```
https://my-store-abc123.vercel.app/
```

### الصفحات المتاحة:
- `/` - الصفحة الرئيسية
- `/api/products.php` - API المنتجات
- `/api/cart.php` - API السلة
- `/api/orders.php` - API الطلبات
- `/setup/create_database.php` - إعداد قاعدة البيانات

---

## 🆘 حل المشاكل

### مشكلة: Database connection failed
**الحل:**
1. تأكد من إعداد متغيرات البيئة
2. تأكد من صحة معلومات قاعدة البيانات
3. استخدم قاعدة بيانات خارجية (PlanetScale)

### مشكلة: 404 Not Found
**الحل:**
1. تحقق من ملف `vercel.json`
2. تأكد من هيكل المجلدات
3. تحقق من مسارات الملفات

### مشكلة: PHP errors
**الحل:**
1. تحقق من logs في Vercel dashboard
2. تأكد من إصدار PHP المدعوم
3. راجع syntax الكود

---

## 🚀 نصائح للنجاح

1. **استخدم قاعدة بيانات خارجية** (PlanetScale مُوصى به)
2. **اختبر محلياً أولاً** قبل النشر
3. **راقب logs** في Vercel dashboard
4. **استخدم Environment Variables** للمعلومات الحساسة
5. **احتفظ بنسخة احتياطية** من قاعدة البيانات

---

**🎉 مبروك! موقعك الآن على الإنترنت مع Vercel!**

للدعم: راجع https://vercel.com/docs