# FCIT Student Hub — دليل رفع كود المدرّسة إلى GitHub

**الفصل: CPIT405 — نسخة تجريبية بحسابات وهمية فقط**

هذا المستودع يحتوي على تصميم الموقع الأساسي + الكود المشترك الذي ستوفره المدرّسة للفرق العشرة: قاعدة الاتصال، تسجيل الدخول والخروج، تغيير كلمة المرور، جلسات PHP، الصلاحيات، لوحة إدارة الحسابات الوهمية، وجداول المستخدمين. الفرق تطوّر الوظائف داخل مجلداتها ولا تعدّل Shared Core.

## 1) أي ملفات ترفعينها؟

ارفعي **محتويات** مجلد `fcit-student-hub` إلى **جذر** المستودع، وليس ملف ZIP نفسه، ولا المجلد الخارجي بوصفه مجلدًا إضافيًا داخل المستودع. يجب أن يظهر في الجذر:

```text
README.md
.gitignore
app/
config/
database/
docs/
public/
scripts/
tests/
dev_router.php
```

يشمل ذلك كود المدرّسة (قابل للاطلاع عليه للتعلّم لكن لا تعدّله الطالبات):

| المكان | وظيفته |
|---|---|
| `app/bootstrap.php` | بدء التطبيق وتهيئة الجلسة وملفات المساعدة |
| `app/db.php` | اتصال MariaDB عبر PDO |
| `app/auth.php` | التحقق من المستخدم وتسجيل الدخول |
| `app/permissions.php` | الأدوار والصلاحيات |
| `app/csrf.php`, `app/http.php` | حماية طلبات الكتابة ووظائف HTTP |
| `public/auth/` | تسجيل الدخول والخروج والملف الشخصي وتغيير كلمة المرور |
| `public/admin/accounts.php` | إنشاء/تعطيل حسابات وهمية وتعديل أدوارها |
| `public/api/auth/me.php` | معلومات الجلسة الحالية للـJavaScript |
| `config/app.example.php` | **نموذج** إعدادات غير سري |
| `database/00_core.sql` | جداول users/roles/user_roles المشتركة |
| `scripts/seed_demo_users.php` | إنشاء الحسابات الوهمية الأولى (يشغّل محليًا فقط) |
| `public/modules/` | هياكل الفرق العشرة لتطويرها |

## 2) الطريقة الأسهل — GitHub Desktop على Windows

1. افتحي GitHub وأنشئي مستودعًا جديدًا باسم `fcit-student-hub` (يفضّل **Private** أثناء التطوير). إن كان لديك مستودع قديم بالاسم نفسه، استخدميه بعد أخذ نسخة احتياطية، ولا تنشئي نسختين متعارضتين من الملفات.
2. ثبّتي GitHub Desktop وسجّلي الدخول بالحساب نفسه.
3. من GitHub Desktop اختاري **File → Clone Repository** ثم اختاري المستودع ومكان حفظه على الجهاز.
4. فكّي ZIP الذي أرسلتُه، وافتحي المجلد الداخلي `fcit-student-hub`.
5. انسخي **كل الملفات والمجلدات داخل هذا المجلد** إلى مجلد المستودع المحلي الذي أنشأه GitHub Desktop. تأكدي من نسخ الملف المخفي `.gitignore` أيضًا. لا تنسخي مجلد `.git` إن وُجد في وجهة الاستنساخ.
6. إذا كنتِ قد رفعتِ تصميم HTML/CSS القديم مسبقًا في جذر المستودع، قارني الملفات أولًا؛ النسخة الجديدة تضع التصميم داخل `public/`. تجنّبي بقاء نسختين متعارضتين من `index.html` و`modules/` في الجذر و`public/`.
7. في GitHub Desktop افتحي تبويب **Changes**، وراجعي الملفات. **يجب ألا يظهر** `config/app.local.php` أو ملفات `.env` أو كلمات المرور أو ملفات تفريغ قاعدة البيانات.
8. اكتبي في Summary: `Add shared authentication core and FCIT modules`، ثم **Commit to main** ثم **Push origin**.
9. افتحي صفحة GitHub، وتحققي أن المسارات `app/`, `public/`, `database/`, `docs/` ظاهرة في جذر المستودع.

> بإمكانك استخدام المتصفح: **Add file → Upload files** بعد فك الضغط، لكن GitHub Desktop أكثر موثوقية مع المجلدات المتداخلة والملفات المخفية. لا ترفعي ZIP كملف واحد داخل المستودع وتتوقعي أن يعمل المشروع.

## 3) إعداد MariaDB وPHP محليًا (من مسؤوليتك)

1. ثبّتي XAMPP، وشغلي **Apache** و**MySQL/MariaDB**.
2. اختاري مجلد العمل المحلي مثل `C:\xampp\htdocs\fcit-student-hub`.
3. افتحي phpMyAdmin واستوردي `database/00_core.sql` لإنشاء قاعدة `fcit_student_hub` والجداول المشتركة.
4. أنشئي حسابًا محدود الصلاحيات لقاعدة البيانات (أو حساب تطوير محلي مُخصَّصًا) كما هو موضح في `docs/instructor/SETUP_CHECKLIST_AR.md`.
5. انسخي `config/app.example.php` إلى `config/app.local.php` **على جهازك فقط**، وعدّلي host/username/password و`base_path`:
   - إذا شغلتِ خادم PHP المضمّن على الجذر: `base_path = ''`.
   - إذا استخدمتِ XAMPP عبر `http://localhost/fcit-student-hub/public/`: `base_path = '/fcit-student-hub/public'`.
6. تأكدي من تفعيل امتداد `pdo_mysql` في بيئة PHP المحلية.
7. من نافذة PowerShell في جذر المشروع شغّلي سكربت الحسابات الوهمية:

   ```powershell
   & "C:\xampp\php\php.exe" scripts\seed_demo_users.php
   ```

   سيطبع كلمات مرور مؤقتة عشوائية **مرة واحدة**. لا تصوّريها ولا تنشريها في GitHub/Blackboard. كل مستخدم يغيّر كلمته عند أول دخول.
8. افتحي `http://localhost/fcit-student-hub/public/auth/login.php` إذا استخدمتِ XAMPP بالمسار أعلاه.

**بديل بدون ضبط XAMPP Document Root** (بعد تثبيت PHP وتمكين PDO MySQL، من جذر المستودع):

```bash
php -S localhost:8000 -t public dev_router.php
```

ثم افتحي `http://localhost:8000/auth/login.php` مع `base_path = ''`.

**هام:** تشغيل المسار `/public` ضمن مجلد `htdocs` مناسب لتجربة محلية فقط. عند الاستضافة الحقيقية يجب إعداد Document Root ليكون `public/` وليس جذر المستودع، وعدم نشر بيانات مستخدمين حقيقية.

## 4) اختبار أساسي قبل إرسال الحسابات إلى الفرق

- دخول Admin التجريبي وتغيير كلمة مروره عند أول استخدام.
- فتح `admin/accounts.php` بحساب Admin وإنشاء مستخدم وهمي جديد.
- دخول Student تجريبي وتأكيد أنه لا يصل إلى إدارة الحسابات.
- تغيير كلمة المرور والخروج ثم الدخول بكلمة المرور الجديدة.
- حماية POST بدون CSRF، ورفض طلب API بلا صلاحية.
- التأكد أن صفحات الوحدات العشر موجودة تحت `public/modules/` وأنها ما زالت قوالب HTML/CSS وليست وظائف CRUD مكتملة.

الاختبارات الآلية المتاحة:

```bash
php tests/test_permissions.php
python tests/check_structure.py
```

## 5) توزيع الشغل على الفرق

احتفظي بالتحكم في `app/`, `config/`, `public/auth/`, `public/admin/accounts.php`, `database/00_core.sql`, `scripts/`. كل فريق يعدّل مجلده فقط داخل `public/modules/` ويضيف SQL/API خاصَّين به بمراجعتك.

نموذج تقسيم GitHub:

- A1 → `public/modules/announcements/`
- A2 → `public/modules/events/`
- A3 → `public/modules/clubs/`
- A4 → `public/modules/opportunities/`
- A5 → `public/modules/resources/`
- B1 → `public/modules/registrations/`
- B2 → `public/modules/questions/`
- B3 → `public/modules/feedback/`
- B4 → `public/modules/achievements/`
- B5 → `public/modules/admin/` (Dashboard فقط وليس الحسابات)

تعمل كل مجموعة على **Branch** باسمها مثل `team-a1-announcements`، وترفع **Pull Request** إلى `main` للمراجعة. قدِّمي حسابات وهمية مختلفة لكل دور، مع كلمات مرور تُرسل على نحو خاص. اطلبي من الطالبات قراءة `docs/students/USING_SHARED_AUTH.md`.

## 6) تنبيهات أساسية

- **GitHub يستضيف الكود وليس PHP/MariaDB**. وGitHub Pages لا يشغّل صفحات PHP.
- لا تستخدمي الأرقام الجامعية الحقيقية أو بيانات الجامعة الحساسة في مرحلة المقرر.
- لا ترفعي `config/app.local.php` أو كلمة مرور قاعدة البيانات، ولو كان المستودع Private.
- لا ترفعي كلمات المرور الناتجة عن الـSeeder، أو ملفات SQL تحتوي على بيانات أشخاص.
- المشروع تجريبي أكاديمي؛ لا يُعتمد كخدمة رسمية للكلية دون مراجعة واعتماد واختبارات أمنية.

## 7) المصدر

هذا الدليل يشير إلى نسخة `FCIT_Student_Hub_Full_Starter_With_Auth.zip` التي أُعدَّت مسبقًا، وتم التحقق من بنية ملفاتها واختبارات الصلاحيات وفحص صياغة PHP. **لم يُجرَ اختبار تكامل مباشر مع MariaDB في بيئة التوليد** (امتداد PDO MySQL غير متوافر)، لذلك يجب إكمال الاختبارات المحلية في الخطوة 4 قبل التوزيع.
