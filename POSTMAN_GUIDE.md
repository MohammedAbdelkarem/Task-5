# دليل Postman Collection - Issue Tracker API

## 📦 الملفات المتوفرة

1. **Issue_Tracker_API.postman_collection.json** - مجموعة كاملة من API endpoints
2. **Issue_Tracker.postman_environment.json** - Environment variables للتطوير المحلي

---

## 🚀 طريقة الاستيراد

### 1. استيراد Collection

#### في Postman Desktop:
1. افتح Postman
2. اضغط على **Import** في الزاوية اليسرى العليا
3. اسحب ملف `Issue_Tracker_API.postman_collection.json` أو اضغط **Choose Files**
4. اضغط **Import**

#### في Postman Web:
- نفس الخطوات أعلاه

### 2. استيراد Environment

1. في Postman، اذهب إلى **Environments** (الأيقونة على اليسار)
2. اضغط **Import**
3. اختر ملف `Issue_Tracker.postman_environment.json`
4. اضغط **Import**
5. فعّل الـ Environment من القائمة العلوية (اختر "Issue Tracker - Local")

---

## 📂 هيكل الـ Collection

### 1️⃣ Projects (5 endpoints)
- ✅ Get All Projects
- ✅ Get Project by ID
- ✅ Create Project
- ✅ Update Project
- ✅ Delete Project

### 2️⃣ Issues (9 endpoints)
- ✅ Get All Issues
- ✅ Get Issue by ID
- ✅ Create Issue (Simple)
- ✅ Create Issue (With Transaction) ⭐
- ✅ Update Issue
- ✅ Delete Issue
- ✅ Get Open Issues by Project (whereRelation) ⭐
- ✅ Get Urgent Open Issues (Local Scopes) ⭐
- ✅ Get Completed Issues by User (withCount) ⭐

### 3️⃣ Labels (6 endpoints)
- ✅ Get All Labels
- ✅ Get Label by ID
- ✅ Create Label
- ✅ Update Label
- ✅ Delete Label
- ✅ Get Labels by Issue

### 4️⃣ Comments (7 endpoints)
- ✅ Get All Comments
- ✅ Get Comment by ID
- ✅ Create Comment
- ✅ Update Comment
- ✅ Delete Comment
- ✅ Get Comments by Issue
- ✅ Get Comments by User

### 5️⃣ Testing Advanced Features (6 endpoints) ⭐
مجموعة مخصصة لاختبار الميزات المتقدمة:
- ✅ Test Mutator (lowercase code)
- ✅ Test Custom Cast (DueWindow)
- ✅ Test Local Scopes
- ✅ Test whereRelation
- ✅ Test withCount
- ✅ Test Transaction (Full)

---

## 🎯 سيناريو اختبار كامل

### المرحلة 1: التحضير
```bash
# تأكد من تشغيل السيرفر
php artisan serve

# تأكد من تشغيل الـ migrations و seeder
php artisan migrate
php artisan db:seed --class=IssueTrackerSeeder
```

### المرحلة 2: الاختبارات الأساسية

#### 1. اختبر Projects
1. **Get All Projects** - يجب أن ترى مشروعين من الـ Seeder
2. **Create Project** - أنشئ مشروع جديد
3. **Get Project by ID** - اجلب المشروع الذي أنشأته
4. **Update Project** - حدّث عنوان المشروع
5. **Get All Projects** - تأكد من التحديث

#### 2. اختبر Issues
1. **Get All Issues** - انتبه لـ `comments_count` في الاستجابة
2. **Create Issue (Simple)** - أنشئ مشكلة بسيطة
3. **Create Issue (With Transaction)** ⭐ - أنشئ مشكلة مع تعليق وتسميات
   - تحقق من الاستجابة: يجب أن ترى comments و labels تم إنشاؤها

#### 3. اختبر Labels
1. **Get Labels by Issue** مع `issue_id=1` - يجب أن ترى "Bug" و "Critical"
2. **Create Label** - أضف تسمية جديدة لمشكلة
3. **Get Labels by Issue** مرة أخرى - تأكد من إضافة التسمية

#### 4. اختبر Comments
1. **Get Comments by Issue** مع `issue_id=1`
2. **Create Comment** - أضف تعليق جديد
3. **Get Comments by User** مع `user_id=1`

### المرحلة 3: اختبار الميزات المتقدمة ⭐

#### Test 1: Mutator (تحويل Code)
1. افتح **Test Mutator (lowercase code)**
2. لاحظ في الـ body: `"code": "test-lowercase-456"`
3. أرسل الطلب
4. في الاستجابة، تحقق من: `"code": "TEST-LOWERCASE-456"` ✅
   - تم تحويله تلقائياً إلى أحرف كبيرة!

#### Test 2: Accessor (formatted_title)
1. افتح **Get Issue by ID** (أي issue)
2. أرسل الطلب
3. في الاستجابة، ابحث عن:
   ```json
   {
     "code": "ISS-001",
     "title": "Login Feature Not Working",
     "formatted_title": "[ISS-001] Login Feature Not Working"
   }
   ```

#### Test 3: Custom Cast (DueWindow)
1. افتح **Test Custom Cast (DueWindow)**
2. أرسل الطلب
3. في الاستجابة، ابحث عن `due_window`:
   ```json
   {
     "due_window": {
       "start_date": "2025-10-16",
       "end_date": "2025-10-20",
       "is_overdue": false,
       "days_remaining": 4,
       "duration": 4
     }
   }
   ```
   - لاحظ الحقول المحسوبة تلقائياً! ✨

#### Test 4: Local Scopes
1. افتح **Test Local Scopes**
2. أرسل الطلب
3. ستحصل على المشكلات التي هي **urgent** و **open** فقط
   - استخدام Scopes: `Issue::open()->urgent()->get()`

#### Test 5: whereRelation
1. افتح **Test whereRelation**
2. غيّر `project_id=1` إلى مشروع موجود
3. أرسل الطلب
4. ستحصل على المشكلات المفتوحة لهذا المشروع فقط

#### Test 6: withCount
1. افتح **Test withCount**
2. أرسل الطلب
3. في كل issue، ابحث عن `comments_count`:
   ```json
   {
     "id": 1,
     "title": "...",
     "comments_count": 2
   }
   ```

#### Test 7: Transaction (الأهم!) 💎
1. افتح **Test Transaction (Full)**
2. لاحظ الـ body يحتوي على:
   - بيانات Issue
   - `initial_comment` - تعليق أولي
   - `labels` - مصفوفة من 5 تسميات
3. أرسل الطلب
4. في الاستجابة، تحقق من:
   ```json
   {
     "data": {
       "id": X,
       "title": "...",
       "comments": [
         {
           "content": "This is extremely urgent!..."
         }
       ],
       "labels": [
         {"title": "Critical"},
         {"title": "Database"},
         {"title": "Production"},
         {"title": "Emergency"},
         {"title": "Backend"}
       ]
     }
   }
   ```
5. **تم إنشاء كل شيء في Transaction واحدة!** ✅

---

## 🔍 نصائح للاختبار

### 1. تتبع الـ IDs
بعد إنشاء أي resource، احفظ الـ `id` من الاستجابة واستخدمه في الطلبات التالية:
```json
{
  "data": {
    "id": 5  ← استخدم هذا في Update/Delete/Get
  }
}
```

### 2. استخدام Environment Variables
يمكنك تحديث المتغيرات:
- `{{base_url}}` - عنوان السيرفر
- `{{project_id}}` - معرف المشروع
- `{{issue_id}}` - معرف المشكلة
- `{{user_id}}` - معرف المستخدم

### 3. فحص الاستجابات
تحقق دائماً من:
- ✅ `status_code`: 200 (success), 201 (created)
- ✅ `message`: رسالة النجاح
- ✅ `data`: البيانات المُرجعة

### 4. التعامل مع الأخطاء
إذا حصلت على خطأ:
- **422**: خطأ في validation - تحقق من البيانات المُرسلة
- **404**: المورد غير موجود - تحقق من الـ ID
- **500**: خطأ في السيرفر - راجع الـ logs

---

## 📊 الترتيب المقترح للاختبار

### ✅ المستوى الأساسي
1. ✅ Projects → Get All
2. ✅ Projects → Create
3. ✅ Issues → Get All (لاحظ withCount)
4. ✅ Issues → Create Simple

### ✅ المستوى المتوسط
5. ✅ Comments → Create
6. ✅ Labels → Create
7. ✅ Issues → Get Open by Project (whereRelation)
8. ✅ Issues → Get Urgent Open (Scopes)

### ✅ المستوى المتقدم (اختبار الميزات)
9. ✅ Test Mutator
10. ✅ Test Custom Cast
11. ✅ Test Transaction (Full)
12. ✅ Issues → Get Completed by User (withCount advanced)

---

## 🎨 أمثلة على Requests

### مثال: إنشاء Issue مع كل شيء
```json
POST /api/issue-tracker/issues
{
    "title": "Critical Security Vulnerability",
    "description": "SQL injection vulnerability found in login form",
    "status": "open",
    "priority": "urgent",
    "code": "sec-vuln-001",
    "due_window": {
        "start_date": "2025-10-17",
        "end_date": "2025-10-19"
    },
    "project_id": 1,
    "user_id": 1,
    "initial_comment": "Immediate action required! This is a critical security issue.",
    "labels": ["Security", "Critical", "Bug", "Vulnerability"]
}
```

### مثال: البحث عن مشكلات مشروع معين
```
GET /api/issue-tracker/issues-open-by-project?project_id=1
```

### مثال: إحصائيات المستخدمين
```
GET /api/issue-tracker/issues-completed-by-user
```

---

## 🐛 استكشاف الأخطاء

### المشكلة: "404 Not Found"
✅ **الحل:** تأكد من:
- السيرفر يعمل على `http://localhost:8000`
- تم تشغيل الـ migrations
- الـ ID موجود في قاعدة البيانات

### المشكلة: "422 Validation Error"
✅ **الحل:** تحقق من:
- جميع الحقول المطلوبة موجودة
- نوع البيانات صحيح (string, integer, array)
- التواريخ بصيغة صحيحة (YYYY-MM-DD)

### المشكلة: "Foreign key constraint fails"
✅ **الحل:**
- تأكد من وجود الـ `project_id` و `user_id` في قاعدة البيانات
- شغّل الـ Seeder أولاً

---

## 📚 موارد إضافية

- **ISSUE_TRACKER_README.md** - الوثائق الكاملة للنظام
- **TESTING_GUIDE.md** - دليل الاختبار عبر Tinker
- **API Response Format:**
  ```json
  {
    "status_code": 200,
    "message": "Success message",
    "data": { ... }
  }
  ```

---

## ✨ الميزات المتقدمة في الـ Collection

### 1. تنظيم منطقي
- مجلدات منفصلة لكل كيان
- مجلد خاص لاختبار الميزات المتقدمة

### 2. وصف تفصيلي
- كل request له وصف يشرح وظيفته
- ملاحظات حول الميزات المستخدمة

### 3. أمثلة واقعية
- بيانات تجريبية منطقية
- سيناريوهات حقيقية

### 4. Environment Variables
- سهولة تغيير الـ base URL
- IDs قابلة للتخصيص

---

## 🎯 الهدف من كل مجلد

### "Projects"
اختبار CRUD الأساسي

### "Issues"
اختبار جميع الميزات:
- CRUD
- Transactions
- Scopes
- whereRelation
- withCount

### "Labels" & "Comments"
اختبار العلاقات والـ CRUD

### "Testing Advanced Features" ⭐
**الأهم!** اختبار منعزل لكل ميزة متقدمة:
- Mutator/Accessor
- Custom Cast
- Local Scopes
- whereRelation
- withCount
- Transactions

---

## 💡 نصيحة أخيرة

ابدأ من مجلد **"Testing Advanced Features"** لترى جميع الميزات المتقدمة في عمل!

كل request فيه يوضح ميزة محددة من Eloquent.

**Happy Testing! 🚀**

