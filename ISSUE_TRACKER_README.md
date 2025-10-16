# Mini Issue Tracker - مُتتبع المشكلات المصغر

## نظرة عامة
نظام متكامل لتتبع المشكلات والمهام ضمن مشاريع فرق البرمجة، مبني باستخدام Laravel مع تطبيق متقدم لميزات Eloquent.

## الكيانات الأساسية

### 1. Project (المشروع)
- `title`: عنوان المشروع
- `description`: وصف المشروع

### 2. Issue (المشكلة/المهمة)
- `title`: عنوان المشكلة
- `description`: وصف تفصيلي
- `status`: الحالة (open, closed, resolved)
- `priority`: الأولوية (urgent, medium, low)
- `code`: كود فريد للمشكلة (يتم تحويله تلقائياً إلى أحرف كبيرة)
- `due_window`: نافذة الموعد المتوقع (JSON: start_date, end_date)
- `project_id`: معرف المشروع
- `user_id`: معرف المستخدم المُبلغ

### 3. Label (التسمية)
- `title`: عنوان التسمية
- `issue_id`: معرف المشكلة

### 4. Comment (التعليق)
- `content`: محتوى التعليق
- `user_id`: معرف المستخدم
- `issue_id`: معرف المشكلة

## الميزات المتقدمة المُطبقة

### 1. Accessor & Mutator
في نموذج `Issue`:
- **Mutator على `code`**: يحول الكود تلقائياً إلى أحرف كبيرة عند الحفظ
- **Accessor على `formatted_title`**: يعرض العنوان بصيغة `[CODE] Title`

```php
// عند إنشاء issue بكود صغير
Issue::create(['code' => 'iss-002', ...]); 
// يُحفظ كـ ISS-002 تلقائياً

// عند عرض العنوان المنسق
$issue->formatted_title; // [ISS-002] Login Feature Not Working
```

### 2. Custom Cast
**DueWindow Cast**: يحول حقل JSON إلى كائن PHP مع دوال مساعدة:
```php
$issue->due_window->startDate;        // Carbon instance
$issue->due_window->endDate;          // Carbon instance
$issue->due_window->isOverdue();      // bool
$issue->due_window->daysRemaining();  // int
$issue->due_window->duration();       // int
$issue->due_window->toArray();        // array with calculations
```

### 3. Local Scopes
في نموذج `Issue`:
- `open()`: جلب المشكلات المفتوحة
- `urgent()`: جلب المشكلات العاجلة
- `resolved()`: جلب المشكلات المحلولة
- `byProject($projectId)`: جلب المشكلات حسب المشروع
- `byUser($userId)`: جلب المشكلات حسب المستخدم

```php
// أمثلة استخدام
Issue::open()->get();
Issue::urgent()->open()->get();
Issue::byProject(1)->open()->get();
```

### 4. استعلامات متقدمة
#### withCount - عد العلاقات
```php
// عدد التعليقات لكل مشكلة
$issues = Issue::withCount('comments')->get();
foreach ($issues as $issue) {
    echo $issue->comments_count;
}

// عدد المشكلات المكتملة لكل مستخدم
$users = User::withCount(['issues' => function ($query) {
    $query->where('status', 'resolved');
}])->get();
```

#### whereRelation - الاستعلام بناءً على العلاقات
```php
// جلب المشكلات المفتوحة لمشروع معين
$issues = Issue::open()
    ->whereRelation('project', 'id', $projectId)
    ->get();
```

### 5. Database Transactions
تطبيق في `IssueService::createIssueWithDetails()`:
```php
public function createIssueWithDetails(array $issueData, ?string $initialComment, array $labels)
{
    return DB::transaction(function () use ($issueData, $initialComment, $labels) {
        // 1. إنشاء المشكلة
        $issue = Issue::create($issueData);
        
        // 2. إضافة تعليق أولي (اختياري)
        if ($initialComment) {
            Comment::create([...]);
        }
        
        // 3. إضافة التسميات (اختياري)
        foreach ($labels as $label) {
            Label::create([...]);
        }
        
        return $issue;
    });
}
```

## API Endpoints

### Projects
- `GET /api/issue-tracker/projects` - عرض جميع المشاريع
- `POST /api/issue-tracker/projects` - إنشاء مشروع جديد
- `GET /api/issue-tracker/projects/{id}` - عرض مشروع محدد
- `PUT /api/issue-tracker/projects/{id}` - تحديث مشروع
- `DELETE /api/issue-tracker/projects/{id}` - حذف مشروع

### Issues
- `GET /api/issue-tracker/issues` - عرض جميع المشكلات مع التفاصيل
- `POST /api/issue-tracker/issues` - إنشاء مشكلة جديدة (مع Transaction)
- `GET /api/issue-tracker/issues/{id}` - عرض مشكلة محددة
- `PUT /api/issue-tracker/issues/{id}` - تحديث مشكلة
- `DELETE /api/issue-tracker/issues/{id}` - حذف مشكلة
- `GET /api/issue-tracker/issues-open-by-project?project_id=1` - المشكلات المفتوحة لمشروع
- `GET /api/issue-tracker/issues-urgent-open` - المشكلات العاجلة المفتوحة
- `GET /api/issue-tracker/issues-completed-by-user` - إحصائيات المشكلات المكتملة

### Labels
- `GET /api/issue-tracker/labels` - عرض جميع التسميات
- `POST /api/issue-tracker/labels` - إنشاء تسمية جديدة
- `GET /api/issue-tracker/labels/{id}` - عرض تسمية محددة
- `PUT /api/issue-tracker/labels/{id}` - تحديث تسمية
- `DELETE /api/issue-tracker/labels/{id}` - حذف تسمية
- `GET /api/issue-tracker/labels-by-issue?issue_id=1` - التسميات حسب المشكلة

### Comments
- `GET /api/issue-tracker/comments` - عرض جميع التعليقات
- `POST /api/issue-tracker/comments` - إنشاء تعليق جديد
- `GET /api/issue-tracker/comments/{id}` - عرض تعليق محدد
- `PUT /api/issue-tracker/comments/{id}` - تحديث تعليق
- `DELETE /api/issue-tracker/comments/{id}` - حذف تعليق
- `GET /api/issue-tracker/comments-by-issue?issue_id=1` - التعليقات حسب المشكلة
- `GET /api/issue-tracker/comments-by-user?user_id=1` - التعليقات حسب المستخدم

## أمثلة طلبات API

### إنشاء مشكلة جديدة مع Transaction
```json
POST /api/issue-tracker/issues
{
    "title": "Login Feature Not Working",
    "description": "Users cannot login",
    "status": "open",
    "priority": "urgent",
    "code": "iss-006",
    "due_window": {
        "start_date": "2025-10-16",
        "end_date": "2025-10-23"
    },
    "project_id": 1,
    "user_id": 1,
    "initial_comment": "This is a critical bug that needs immediate attention",
    "labels": ["Bug", "Critical", "Authentication"]
}
```

### جلب المشكلات المفتوحة لمشروع معين
```
GET /api/issue-tracker/issues-open-by-project?project_id=1
```

### جلب المشكلات العاجلة المفتوحة
```
GET /api/issue-tracker/issues-urgent-open
```

## البيانات التجريبية

تم تجهيز Seeders متكاملة تعمل بالترتيب:

### 1. UsersSeeder
ينشئ **5 مستخدمين** تجريبيين:
- Ahmed Ali
- Sara Mohamed
- Khaled Hassan
- Fatima Nour
- Omar Youssef

### 2. IssueTrackerSeeder
ينشئ البيانات الكاملة:
- **2 مشاريع**: Mobile App Development و Website Redesign
- **5 مشكلات** بحالات وأولويات مختلفة
- **5 تعليقات** موزعة على المشكلات
- **9 تسميات** (Bug, Feature, Critical, Design, إلخ)

### تشغيل Seeders

#### الطريقة الموصى بها (تشغيل كل شيء):
```bash
php artisan migrate:fresh --seed
```

#### أو تشغيل كل seeder على حدة:
```bash
php artisan db:seed --class=UsersSeeder
php artisan db:seed --class=IssueTrackerSeeder
```

#### أو تشغيل جميع الـ seeders:
```bash
php artisan db:seed
```

📚 **للمزيد من التفاصيل:** راجع ملف `SEEDERS_GUIDE.md`

## العلاقات المُطبقة

### Project
- `hasMany` Issues

### Issue
- `belongsTo` Project
- `belongsTo` User (reporter)
- `hasMany` Comments
- `hasMany` Labels

### Comment
- `belongsTo` User
- `belongsTo` Issue

### Label
- `belongsTo` Issue

### User
- `hasMany` Issues
- `hasMany` Comments

## السيناريو العملي المُطبق

### 1. الإعداد الأولي ✅
- تم إنشاء 2 مشاريع
- تم استخدام مستخدمين موجودين
- تم إنشاء 5 مشكلات بحالات وأولويات مختلفة

### 2. محاكاة سير العمل ✅
- إنشاء مشكلات مع Mutator (تحويل الكود للأحرف الكبيرة)
- إضافة تعليقات توثيقية
- استخدام Transaction عند إنشاء مشكلة جديدة مع تعليق وتسميات

### 3. التقارير والاستعلامات ✅
- استخراج المشكلات المفتوحة والعاجلة (`open()`, `urgent()` scopes)
- استخدام `whereRelation` لجلب مشكلات مشروع محدد
- استخدام `withCount` لعرض عدد التعليقات
- إحصائيات المشكلات المكتملة لكل مستخدم

## التحقق من التطبيق

### اختبار Mutator/Accessor
```php
$issue = Issue::find(2);
echo $issue->code;           // ISS-002 (converted to uppercase)
echo $issue->formatted_title; // [ISS-002] Add Push Notifications
```

### اختبار Custom Cast
```php
$issue = Issue::find(1);
echo $issue->due_window->isOverdue();      // bool
echo $issue->due_window->daysRemaining();  // int
```

### اختبار Scopes
```php
$openIssues = Issue::open()->get();
$urgentIssues = Issue::urgent()->get();
```

### اختبار withCount
```php
$issues = Issue::withCount('comments')->get();
foreach ($issues as $issue) {
    echo "{$issue->title}: {$issue->comments_count} comments\n";
}
```

### اختبار whereRelation
```php
$projectIssues = Issue::open()
    ->whereRelation('project', 'id', 1)
    ->get();
```

## الملفات المُنشأة

### Models
- `app/Models/Project.php`
- `app/Models/Issue.php`
- `app/Models/Label.php`
- `app/Models/Comment.php`

### Enums
- `app/Enums/StatusEnum.php`
- `app/Enums/PriorityEnum.php`

### Casts
- `app/Casts/DueWindow.php`
- `app/Casts/DueWindowValue.php`

### Services
- `app/Services/MainService.php`
- `app/Services/ProjectService.php`
- `app/Services/IssueService.php`
- `app/Services/LabelService.php`
- `app/Services/CommentService.php`

### Controllers
- `app/Http/Controllers/ProjectController.php`
- `app/Http/Controllers/IssueController.php`
- `app/Http/Controllers/LabelController.php`
- `app/Http/Controllers/CommentController.php`

### Requests
- `app/Http/Requests/StoreProjectRequest.php`
- `app/Http/Requests/UpdateProjectRequest.php`
- `app/Http/Requests/StoreIssueRequest.php`
- `app/Http/Requests/UpdateIssueRequest.php`
- `app/Http/Requests/StoreLabelRequest.php`
- `app/Http/Requests/UpdateLabelRequest.php`
- `app/Http/Requests/StoreCommentRequest.php`
- `app/Http/Requests/UpdateCommentRequest.php`

### Resources
- `app/Http/Resources/ProjectResource.php`
- `app/Http/Resources/IssueResource.php`
- `app/Http/Resources/LabelResource.php`
- `app/Http/Resources/CommentResource.php`
- `app/Http/Resources/UserResource.php`

### Migrations
- `database/migrations/2025_10_16_151501_create_projects_table.php`
- `database/migrations/2025_10_16_151854_create_issues_table.php`
- `database/migrations/2025_10_16_151858_create_labels_table.php`
- `database/migrations/2025_10_16_151902_create_comments_table.php`

### Seeders
- `database/seeders/IssueTrackerSeeder.php`

## ملاحظات تقنية

1. **Null Safety**: تم استخدام null safety في جميع الكود
2. **Try-Catch**: تم الاعتماد على ResponseHandler الموجود للتعامل مع الأخطاء
3. **Clean Code**: كود نظيف ومنظم مع تعليقات واضحة
4. **Services Pattern**: فصل منطق العمل في Services منفصلة
5. **API Resources**: تحويل البيانات بشكل احترافي للـ API responses
6. **Validation**: التحقق الكامل من البيانات باستخدام Form Requests

## التطوير المستقبلي (اختياري)

- إضافة صلاحيات (Policies)
- إضافة إشعارات عند تغيير حالة المشكلة
- إضافة مرفقات للمشكلات
- إضافة تتبع الوقت
- إضافة سجل التغييرات (Activity Log)

