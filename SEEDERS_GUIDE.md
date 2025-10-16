# دليل Seeders - Issue Tracker

## 📋 نظرة عامة

تم إنشاء نظام seeders متكامل لتجهيز البيانات التجريبية للنظام. الـ seeders تعمل بترتيب محدد لضمان سلامة البيانات.

---

## 🗂️ الـ Seeders المتوفرة

### 1️⃣ UsersSeeder
**الملف:** `database/seeders/UsersSeeder.php`

**الوظيفة:** إنشاء 5 مستخدمين تجريبيين للنظام

**المستخدمون المُنشأون:**
1. **Ahmed Ali** - ahmed.ali@issuetracker.test
2. **Sara Mohamed** - sara.mohamed@issuetracker.test
3. **Khaled Hassan** - khaled.hassan@issuetracker.test
4. **Fatima Nour** - fatima.nour@issuetracker.test
5. **Omar Youssef** - omar.youssef@issuetracker.test

**الحقول المُملأة:**
- `name`: اسم المستخدم
- `email`: البريد الإلكتروني
- `phone_number`: رقم الهاتف
- `account_verified_at`: تاريخ التحقق من الحساب
- `language`: اللغة (en أو ar)

**ميزات خاصة:**
- ✅ يتحقق من وجود مستخدمين قبل الإنشاء (يتجنب التكرار)
- ✅ يعرض معلومات تفصيلية عن المستخدمين المُنشأين
- ✅ يمكن تشغيله بشكل منفصل أو ضمن DatabaseSeeder

---

### 2️⃣ IssueTrackerSeeder
**الملف:** `database/seeders/IssueTrackerSeeder.php`

**الوظيفة:** إنشاء بيانات كاملة لنظام Issue Tracker

**البيانات المُنشأة:**
- ✅ **2 مشاريع** (Projects)
  - Mobile App Development
  - Website Redesign

- ✅ **5 مشكلات** (Issues)
  - ISS-001: Login Feature Not Working (urgent, open)
  - ISS-002: Add Push Notifications (medium, open)
  - ISS-003: Optimize Database Queries (low, resolved)
  - ISS-004: Design New Homepage (urgent, open)
  - ISS-005: Fix Responsive Issues (medium, closed)

- ✅ **5 تعليقات** (Comments)
  - موزعة على المشكلات المختلفة

- ✅ **9 تسميات** (Labels)
  - Bug, Critical, Feature, Enhancement, Performance, Design, UI/UX, Mobile

**المتطلبات:**
- ⚠️ يجب تشغيل `UsersSeeder` أولاً
- يحتاج على الأقل 3 مستخدمين في قاعدة البيانات

**ميزات خاصة:**
- ✅ يستخدم المستخدمين الموجودين
- ✅ يعرض أسماء المستخدمين المستخدمة
- ✅ يختبر ميزة Mutator (كود ISS-002 صغير يُحفظ كبير)
- ✅ يحتوي على due_window لاختبار Custom Cast

---

### 3️⃣ DatabaseSeeder
**الملف:** `database/seeders/DatabaseSeeder.php`

**الوظيفة:** تشغيل جميع الـ seeders بالترتيب الصحيح

**الترتيب:**
1. UsersSeeder (أولاً - يُنشئ المستخدمين)
2. IssueTrackerSeeder (ثانياً - يستخدم المستخدمين)

---

## 🚀 طرق التشغيل

### الطريقة 1: تشغيل جميع الـ Seeders (موصى به)
```bash
php artisan db:seed
```

**النتيجة:**
- ✅ إنشاء 5 مستخدمين
- ✅ إنشاء 2 مشاريع
- ✅ إنشاء 5 مشكلات
- ✅ إنشاء 5 تعليقات
- ✅ إنشاء 9 تسميات

**الإخراج المتوقع:**
```
INFO  Seeding database.

Database\Seeders\UsersSeeder ........................................ RUNNING
Created user: Ahmed Ali (ahmed.ali@issuetracker.test)
Created user: Sara Mohamed (sara.mohamed@issuetracker.test)
...
✅ Users seeded successfully!
Total users created: 5

Database\Seeders\UsersSeeder ....................................... DONE

Database\Seeders\IssueTrackerSeeder ................................ RUNNING
Using users:
  - Ahmed Ali (ahmed.ali@issuetracker.test)
  - Sara Mohamed (sara.mohamed@issuetracker.test)
  - Khaled Hassan (khaled.hassan@issuetracker.test)

Issue Tracker seeded successfully!
Projects: 2
Issues: 5
Comments: 5
Labels: 9

Database\Seeders\IssueTrackerSeeder ................................ DONE
```

---

### الطريقة 2: تشغيل Seeder محدد

#### تشغيل UsersSeeder فقط:
```bash
php artisan db:seed --class=UsersSeeder
```

#### تشغيل IssueTrackerSeeder فقط:
```bash
# تأكد من وجود مستخدمين أولاً!
php artisan db:seed --class=IssueTrackerSeeder
```

---

### الطريقة 3: إعادة تعيين + Seeding (Fresh Start)
```bash
# حذف جميع الجداول وإعادة إنشائها مع البيانات
php artisan migrate:fresh --seed
```

**⚠️ تحذير:** هذا الأمر سيحذف **جميع البيانات** الموجودة!

---

## 🔄 سيناريوهات الاستخدام

### السيناريو 1: بداية جديدة كاملة
```bash
php artisan migrate:fresh --seed
```
✅ الأفضل عند بدء مشروع جديد أو بعد تغييرات كبيرة

---

### السيناريو 2: إضافة بيانات لقاعدة بيانات موجودة
```bash
# إذا كان لديك مستخدمين بالفعل
php artisan db:seed --class=IssueTrackerSeeder

# إذا لم يكن لديك مستخدمين
php artisan db:seed --class=UsersSeeder
php artisan db:seed --class=IssueTrackerSeeder
```

---

### السيناريو 3: إعادة البيانات التجريبية فقط
```bash
# حذف البيانات القديمة (optional)
php artisan migrate:fresh

# إضافة بيانات جديدة
php artisan db:seed
```

---

## 📊 البيانات المُنشأة بالتفصيل

### المستخدمون (5)
| الاسم | البريد الإلكتروني | الهاتف | اللغة |
|------|-------------------|---------|-------|
| Ahmed Ali | ahmed.ali@issuetracker.test | +201001234567 | en |
| Sara Mohamed | sara.mohamed@issuetracker.test | +201002345678 | ar |
| Khaled Hassan | khaled.hassan@issuetracker.test | +201003456789 | en |
| Fatima Nour | fatima.nour@issuetracker.test | +201004567890 | ar |
| Omar Youssef | omar.youssef@issuetracker.test | +201005678901 | en |

---

### المشاريع (2)
1. **Mobile App Development**
   - Description: Development of a new mobile application for customer service
   - Issues: 3

2. **Website Redesign**
   - Description: Complete redesign of the company website
   - Issues: 2

---

### المشكلات (5)

#### Issue 1: Login Feature Not Working
- **Code:** ISS-001
- **Status:** Open
- **Priority:** Urgent
- **Project:** Mobile App Development
- **Reporter:** Ahmed Ali
- **Comments:** 2
- **Labels:** Bug, Critical
- **Due Window:** Next 7 days

#### Issue 2: Add Push Notifications
- **Code:** ISS-002 (اختبار Mutator - تم إدخاله كـ iss-002)
- **Status:** Open
- **Priority:** Medium
- **Project:** Mobile App Development
- **Reporter:** Sara Mohamed
- **Comments:** 1
- **Labels:** Feature, Enhancement
- **Due Window:** Next 14 days

#### Issue 3: Optimize Database Queries
- **Code:** ISS-003
- **Status:** Resolved
- **Priority:** Low
- **Project:** Mobile App Development
- **Reporter:** Ahmed Ali
- **Comments:** 1
- **Labels:** Performance
- **Due Window:** (completed - past dates)

#### Issue 4: Design New Homepage
- **Code:** ISS-004
- **Status:** Open
- **Priority:** Urgent
- **Project:** Website Redesign
- **Reporter:** Khaled Hassan
- **Comments:** 1
- **Labels:** Design, UI/UX
- **Due Window:** Next 5 days

#### Issue 5: Fix Responsive Issues
- **Code:** ISS-005
- **Status:** Closed
- **Priority:** Medium
- **Project:** Website Redesign
- **Reporter:** Sara Mohamed
- **Comments:** 0
- **Labels:** Bug, Mobile
- **Due Window:** None

---

## ✨ الميزات المتقدمة المُختبرة

### 1. Mutator Testing
**Issue ISS-002** تم إدخاله بكود صغير `iss-002` لكنه يُحفظ كـ `ISS-002` (uppercase) بفضل Mutator.

### 2. Custom Cast Testing
جميع المشكلات تحتوي على `due_window` بصيغة JSON تُحول تلقائياً إلى كائن `DueWindowValue` مع دوال مساعدة.

### 3. Relationships Testing
- Projects → Issues (hasMany)
- Issues → Comments (hasMany)
- Issues → Labels (hasMany)
- Issues → User (belongsTo)

---

## ⚠️ رسائل الخطأ المحتملة

### خطأ: "Not enough users found!"
```
⚠️  Not enough users found!
Please run UsersSeeder first:
  php artisan db:seed --class=UsersSeeder
```

**الحل:**
```bash
php artisan db:seed --class=UsersSeeder
```

---

### خطأ: "Users already exist"
```
Users already exist. Skipping user creation.
```

**الوضع:** عادي - UsersSeeder يتحقق من عدم تكرار البيانات

**الحل:** لا يحتاج حل، أو يمكنك:
```bash
php artisan migrate:fresh --seed
```

---

## 🔍 التحقق من البيانات

### عبر Tinker
```bash
php artisan tinker
```

```php
// عدد المستخدمين
User::count(); // 5

// عدد المشاريع
Project::count(); // 2

// عدد المشكلات
Issue::count(); // 5

// المشكلات المفتوحة
Issue::open()->count(); // 3

// المشكلات العاجلة
Issue::urgent()->count(); // 2

// اختبار Mutator
$issue = Issue::find(2);
echo $issue->code; // ISS-002 (uppercase)

// اختبار Custom Cast
$issue = Issue::find(1);
echo $issue->due_window->isOverdue(); // true/false
echo $issue->due_window->daysRemaining(); // integer
```

---

### عبر API
```bash
# المشاريع
curl http://localhost:8000/api/issue-tracker/projects

# المشكلات مع عدد التعليقات
curl http://localhost:8000/api/issue-tracker/issues

# المشكلات المفتوحة لمشروع 1
curl "http://localhost:8000/api/issue-tracker/issues-open-by-project?project_id=1"
```

---

## 📝 ملاحظات مهمة

1. **الترتيب مهم:** UsersSeeder يجب أن يعمل قبل IssueTrackerSeeder
2. **منع التكرار:** UsersSeeder لا ينشئ مستخدمين مكررين
3. **التحقق التلقائي:** IssueTrackerSeeder يتحقق من وجود مستخدمين كافيين
4. **بيانات واقعية:** جميع البيانات منطقية وصالحة للاختبار
5. **اختبار شامل:** البيانات تغطي جميع الحالات (open, closed, resolved)

---

## 🎯 الاستخدام الموصى به

### للتطوير اليومي:
```bash
php artisan migrate:fresh --seed
```

### لإضافة بيانات جديدة:
```bash
php artisan db:seed
```

### لإعادة البيانات فقط:
```bash
php artisan migrate:fresh
php artisan db:seed
```

---

## 🔗 ملفات ذات صلة

- **ISSUE_TRACKER_README.md** - الوثائق الكاملة للنظام
- **TESTING_GUIDE.md** - دليل الاختبار عبر Tinker
- **POSTMAN_GUIDE.md** - دليل اختبار API عبر Postman

---

## ✅ التحقق من النجاح

بعد تشغيل `php artisan db:seed`، يجب أن ترى:

```
✅ Users seeded successfully!
Total users created: 5

✅ Issue Tracker seeded successfully!
Projects: 2
Issues: 5
Comments: 5
Labels: 9
```

إذا رأيت هذه الرسائل، فقد تم كل شيء بنجاح! 🎉

