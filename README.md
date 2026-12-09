# السكن الآمن — نسخة الحسابات (فرع `auth-only`)

نسخة مصغّرة من المشروع فيها الحسابات فقط: إنشاء حساب، تسجيل دخول، خروج، استعادة كلمة المرور، وتعيين كلمة مرور جديدة.

النسخة الكاملة (الوحدات، الحجوزات، المعاينات، العقود، لوحات الأدوار) موجودة كما هي على فرع `main`، ولم يُحذف منها شيء.

## الصفحات

| المسار | الوصف |
| --- | --- |
| `/` | الصفحة الوحيدة بعد الدخول: تعرض اسم الحساب وبريده ونوعه وزر الخروج، وللزائر تعرض زرّي الدخول وإنشاء الحساب |
| `/login` | تسجيل الدخول |
| `/register` | إنشاء حساب (باحث عن سكن أو مالك) |
| `/forgot-password` | طلب رابط إعادة تعيين كلمة المرور |
| `/reset-password/{token}` | نموذج تعيين كلمة مرور جديدة |

لا توجد أي صفحات أخرى: لا لوحات ولا وحدات ولا حجوزات في هذا الفرع.

## التشغيل

```bash
git clone https://github.com/0x15b3f/sakancheck.git
cd sakancheck
git checkout auth-only

composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

ثم افتح `http://127.0.0.1:8000`.

للتشغيل على MySQL: عدّل `DB_CONNECTION=mysql` وبيانات القاعدة في `.env` قبل `php artisan migrate --seed`.

## حسابات التجربة

| الاسم | البريد | كلمة المرور | النوع |
| --- | --- | --- | --- |
| محمود حسن | demo@sakancheck.test | Sakan@2026 | باحث عن سكن |
| أحمد السيد | owner@sakancheck.test | Sakan@2026 | مالك |

## كيف يعمل رابط استعادة كلمة المرور

1. المستخدم يكتب بريده في `/forgot-password`.
2. الخادم ينشئ توكنًا عشوائيًا (٤٨ بايت) ويخزّن **الـ hash** منه في جدول `password_reset_tokens` مع وقت الإنشاء. التوكن نفسه لا يُخزَّن كنص صريح.
3. الرابط مبني على التوكن + البريد: `/reset-password/{token}?email=...`، وصلاحيته ٦٠ دقيقة (من `config/auth.php`).
4. عند فتح الرابط يظهر نموذج كلمة المرور الجديدة، وبعد الحفظ:
   - كلمة المرور تتغير فعليًا في جدول `users` (hash bcrypt في عمود `password_hash`).
   - التوكن يُحذف، فلا يعمل الرابط مرة ثانية.
   - أي توكن آخر معلق لنفس البريد يُحذف أيضًا، فلو طلب المستخدم رابطين يعمل الأحدث فقط.
5. التوكن المنتهي أو الخاطئ أو المستخدم من قبل يعطي رسالة واضحة: «رابط إعادة التعيين غير صالح أو مستخدم من قبل».

### مع SMTP

اضبط في `.env`:

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.your-provider.com
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS=no-reply@your-domain.com
MAIL_FROM_NAME="السكن الآمن"
```

في هذه الحالة يُرسل الرابط في بريد عربي (قالب `resources/views/emails/reset-password.blade.php`) ولا يظهر على الصفحة أبدًا.

### بدون SMTP

`MAIL_MAILER=log` (الافتراضي في المشروع):

- لا يُرسل بريد، ويُكتب الرابط في `storage/logs/laravel.log` مع البريد ووقت الانتهاء.
- على بيئة `local` فقط يظهر الرابط أيضًا على الصفحة نفسها لتسهيل التجربة.
- في أي بيئة أخرى (`production` أو غيرها) **لا يظهر الرابط على الصفحة**، ويقتصر الأمر على السجل.

## الاختبارات

```bash
php artisan test
```

العدد الحالي: ٢١ اختبارًا و٩٠ تأكيدًا، تعمل على SQLite وعلى MySQL 8.

اختبارات استعادة كلمة المرور (`tests/Feature/PasswordResetTest.php`) تغطي: البريد غير المسجل، إنشاء التوكن وتخزينه كـ hash، إرسال البريد عند تهيئة SMTP، تسجيل الرابط عند غياب البريد وعدم ظهوره على الصفحة خارج بيئة local، ظهوره في بيئة local، تغيير كلمة المرور فعليًا والدخول بها، منع إعادة استخدام التوكن، رفض التوكن المنتهي، رفض التوكن الخاطئ، عمل الأحدث فقط عند طلب رابطين، ورفض تأكيد كلمة المرور غير المطابق والكلمة الضعيفة.

## ملاحظات

- جداول قاعدة البيانات كلها باقية كما في النسخة الكاملة (`sakan_properties` وغيرها)، لكن هذا الفرع لا يستخدمها ولا يعرض أي شاشة لها. الحذف كان للشاشات والأكواد فقط.
- `MAIL_MAILER=log` هو الافتراضي، لذلك أي تشغيل بدون إعداد بريد سيعمل ويضع الرابط في السجل بدل إرساله.
- لا يوجد حد أقصى لعدد طلبات الاستعادة (throttle) في هذه النسخة؛ كل طلب جديد يبطل الرابط السابق.
- شكل الصفحات هو نفس تصميم المشروع الأصلي (`base.css` و`responsive.css` و`refinements.css` كما هي)، وكل إضافات الواجهة في `public/assets/css/app-extra.css`.

## قاعدة البيانات داخل الريبو

- `database/sakancheck_auth_db.sql` — نسخة كاملة من قاعدة البيانات (كل الجداول + البيانات الجاهزة)، متاخدة بـ mysqldump من MySQL 8.
- `database/seeded-database.sqlite` — نفس البيانات كملف SQLite جاهز للاستخدام فورًا.

### استيراد على MySQL

```bash
mysql -u root -p -e "CREATE DATABASE sakancheck_auth_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root -p sakancheck_auth_db < database/sakancheck_auth_db.sql
```

بعدها في `.env`: `DB_CONNECTION=mysql` و `DB_DATABASE=sakancheck_auth_db`.

### تشغيل فوري على SQLite

```bash
cp database/seeded-database.sqlite database/database.sqlite
```

وفي `.env`: `DB_CONNECTION=sqlite` و `DB_DATABASE` مساره المطلق.
