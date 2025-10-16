# دليل الاختبار - Issue Tracker

## التحضير الأولي

### الطريقة السريعة (موصى بها):
```bash
# إعادة تعيين قاعدة البيانات وتشغيل جميع الـ seeders
php artisan migrate:fresh --seed
```

### أو خطوة بخطوة:

#### 1. تشغيل الـ Migrations
```bash
php artisan migrate
```

#### 2. تشغيل الـ Seeders (بالترتيب)
```bash
# إنشاء المستخدمين أولاً
php artisan db:seed --class=UsersSeeder

# ثم إنشاء بيانات Issue Tracker
php artisan db:seed --class=IssueTrackerSeeder
```

#### أو تشغيل كل الـ seeders دفعة واحدة:
```bash
php artisan db:seed
```

📚 **للمزيد عن الـ Seeders:** راجع ملف `SEEDERS_GUIDE.md`

## اختبار الميزات المتقدمة

### اختبار Mutator (تحويل code إلى أحرف كبيرة)

**من خلال Tinker:**
```bash
php artisan tinker
```

```php
// إنشاء issue بكود صغير
$issue = Issue::create([
    'title' => 'Test Issue',
    'description' => 'Testing mutator',
    'code' => 'test-123',  // سيتم تحويله تلقائياً
    'project_id' => 1,
    'user_id' => 1
]);

echo $issue->code; // سيطبع: TEST-123
```

### اختبار Accessor (formatted_title)

```php
$issue = Issue::find(1);
echo $issue->formatted_title; // [ISS-001] Login Feature Not Working
```

### اختبار Custom Cast (DueWindow)

```php
$issue = Issue::find(1);

// الوصول للتواريخ
echo $issue->due_window->startDate; // Carbon instance
echo $issue->due_window->endDate;   // Carbon instance

// استخدام الدوال المساعدة
echo $issue->due_window->isOverdue();      // true/false
echo $issue->due_window->daysRemaining();  // عدد الأيام المتبقية
echo $issue->due_window->duration();       // المدة الكلية

// تحويل لمصفوفة
print_r($issue->due_window->toArray());
```

### اختبار Local Scopes

```php
// جلب المشكلات المفتوحة
$openIssues = Issue::open()->get();

// جلب المشكلات العاجلة
$urgentIssues = Issue::urgent()->get();

// جلب المشكلات العاجلة المفتوحة
$urgentOpenIssues = Issue::open()->urgent()->get();

// جلب المشكلات المحلولة
$resolvedIssues = Issue::resolved()->get();

// جلب مشكلات مشروع معين
$projectIssues = Issue::byProject(1)->get();
```

### اختبار withCount

```php
// عدد التعليقات لكل مشكلة
$issues = Issue::withCount('comments')->get();
foreach ($issues as $issue) {
    echo "{$issue->title}: {$issue->comments_count} تعليقات\n";
}

// عدد المشكلات لكل مشروع
$projects = Project::withCount('issues')->get();
foreach ($projects as $project) {
    echo "{$project->title}: {$project->issues_count} مشكلات\n";
}

// عدد المشكلات المكتملة لكل مستخدم
$users = User::withCount(['issues' => function ($query) {
    $query->where('status', 'resolved');
}])->get();
```

### اختبار whereRelation

```php
// جلب المشكلات المفتوحة لمشروع معين
$issues = Issue::open()
    ->whereRelation('project', 'id', 1)
    ->get();

// جلب المشكلات العاجلة لمشروع "Mobile App Development"
$issues = Issue::urgent()
    ->whereRelation('project', 'title', 'Mobile App Development')
    ->get();
```

### اختبار Transaction

```php
use App\Services\IssueService;

$issueService = new IssueService();

// إنشاء مشكلة مع تعليق أولي وتسميات (داخل Transaction واحدة)
$issue = $issueService->createIssueWithDetails(
    [
        'title' => 'New Critical Bug',
        'description' => 'System crash on login',
        'status' => 'open',
        'priority' => 'urgent',
        'project_id' => 1,
        'user_id' => 1,
        'due_window' => [
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
        ]
    ],
    'This needs immediate attention!', // Initial comment
    ['Bug', 'Critical', 'Security']    // Labels
);

// التحقق من إنشاء كل شيء
echo "Issue created: " . $issue->id . "\n";
echo "Comments: " . $issue->comments->count() . "\n";
echo "Labels: " . $issue->labels->count() . "\n";
```

## اختبار API Endpoints

### استخدام curl أو Postman

#### 1. جلب جميع المشاريع
```bash
curl http://localhost:8000/api/issue-tracker/projects
```

#### 2. جلب جميع المشكلات مع التفاصيل
```bash
curl http://localhost:8000/api/issue-tracker/issues
```

#### 3. إنشاء مشكلة جديدة مع Transaction
```bash
curl -X POST http://localhost:8000/api/issue-tracker/issues \
-H "Content-Type: application/json" \
-d '{
    "title": "Payment Gateway Issue",
    "description": "Users cannot complete payments",
    "status": "open",
    "priority": "urgent",
    "code": "pay-001",
    "due_window": {
        "start_date": "2025-10-17",
        "end_date": "2025-10-20"
    },
    "project_id": 1,
    "user_id": 1,
    "initial_comment": "Critical payment issue reported by multiple users",
    "labels": ["Bug", "Payment", "Critical"]
}'
```

#### 4. جلب المشكلات المفتوحة لمشروع معين
```bash
curl "http://localhost:8000/api/issue-tracker/issues-open-by-project?project_id=1"
```

#### 5. جلب المشكلات العاجلة المفتوحة
```bash
curl http://localhost:8000/api/issue-tracker/issues-urgent-open
```

#### 6. جلب إحصائيات المشكلات المكتملة لكل مستخدم
```bash
curl http://localhost:8000/api/issue-tracker/issues-completed-by-user
```

#### 7. جلب تعليقات مشكلة معينة
```bash
curl "http://localhost:8000/api/issue-tracker/comments-by-issue?issue_id=1"
```

#### 8. جلب تسميات مشكلة معينة
```bash
curl "http://localhost:8000/api/issue-tracker/labels-by-issue?issue_id=1"
```

## نتائج متوقعة

### بعد تشغيل الـ Seeder

#### المشاريع (2)
1. Mobile App Development
2. Website Redesign

#### المشكلات (5)
1. ISS-001 - Login Feature Not Working (urgent, open)
2. ISS-002 - Add Push Notifications (medium, open) ← اختبار Mutator
3. ISS-003 - Optimize Database Queries (low, resolved)
4. ISS-004 - Design New Homepage (urgent, open)
5. ISS-005 - Fix Responsive Issues (medium, closed)

#### التعليقات (5)
- موزعة على المشكلات المختلفة

#### التسميات (9)
- Bug, Critical, Feature, Enhancement, Performance, Design, UI/UX, Mobile

## الاستعلامات المطلوبة في السيناريو

### 1. المشكلات المفتوحة والأكثر أهمية لمشروع محدد
```php
$issues = Issue::open()
    ->urgent()
    ->whereRelation('project', 'id', 1)
    ->with(['user', 'project'])
    ->get();
```

### 2. عرض قائمة المشكلات مع عدد التعليقات
```php
$issues = Issue::withCount('comments')
    ->with(['user', 'project'])
    ->get();

foreach ($issues as $issue) {
    echo "{$issue->formatted_title} - {$issue->comments_count} تعليقات\n";
}
```

### 3. عرض إحصائية المشكلات المكتملة لكل مستخدم
```php
$users = User::withCount(['issues' => function ($query) {
    $query->where('status', 'resolved');
}])->get();

foreach ($users as $user) {
    echo "{$user->name}: {$user->issues_count} مشكلات مكتملة\n";
}
```

## التحقق من صحة التطبيق

### ✅ Mutator/Accessor
- تحويل `code` إلى أحرف كبيرة ✓
- عرض `formatted_title` بصيغة `[CODE] Title` ✓

### ✅ Custom Cast
- تخزين `due_window` كـ JSON ✓
- التعامل معه ككائن `DueWindowValue` ✓
- دوال مساعدة: `isOverdue()`, `daysRemaining()`, `duration()` ✓

### ✅ Local Scopes
- `open()` ✓
- `urgent()` ✓
- `resolved()` ✓
- `byProject()` ✓
- `byUser()` ✓

### ✅ withCount
- عدد التعليقات لكل مشكلة ✓
- عدد المشكلات المكتملة لكل مستخدم ✓

### ✅ whereRelation
- جلب مشكلات مشروع محدد ✓
- استعلام مشروط بناءً على العلاقات ✓

### ✅ Transactions
- إنشاء Issue + Comment + Labels في transaction واحدة ✓
- ضمان وحدة وسلامة البيانات ✓

## ملاحظات مهمة

1. **تأكد من وجود مستخدمين في قاعدة البيانات** قبل تشغيل الـ Seeder
2. جميع الاستعلامات تستخدم **Eloquent** بدون SQL خام
3. الكود نظيف ومُنظم حسب **best practices**
4. استخدام **Services** لفصل منطق العمل
5. استخدام **API Resources** للتحويل الاحترافي
6. **Validation** كامل على جميع الطلبات

