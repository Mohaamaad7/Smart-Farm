# دليل البيئات والنشر

## البيئات
| البيئة | الغرض | من يتحكم |
|---|---|---|
| **Local** | التطوير والاختبار. Laragon على `C:\laragon\www\Smart Farm` | Claude + المستخدم |
| **Live** | ما يشوفه العميل | المستخدم بيفتح الوصول عند الطلب |

## سياسة الوصول للـ Live
- Claude **ما يحاولش** يوصل للـ Live إلا لما المستخدم يفتح السيستم ويبعت الرابط/الوصول في نفس الجلسة.
- الأسرار (كلمات المرور، المفاتيح) ما تتكتبش في الريبو ولا في الوثائق.

## قائمة ما قبل النشر (كل البنود إلزامية)
- [ ] كل الاختبارات الآلية ناجحة محلياً (`php artisan test`).
- [ ] Pint و Larastan بدون أخطاء.
- [ ] تحقق يدوي من الميزة على اللوكال.
- [ ] الـ commit مرفوع على GitHub `main`.
- [ ] HANDOFF و worklog متحدّثين، و CHANGELOG لو التغيير ظاهر للعميل.
- [ ] خطة الرجوع مكتوبة في الـ worklog (الـ commit السابق + أمان الـ migrations).

## خطوات النشر
1. نسخة احتياطية من قاعدة البيانات والملفات على Live.
2. `php artisan down` (لو فيه migrations مؤثرة).
3. سحب الـ commit المحدد (`git fetch && git checkout <hash>` أو `git pull`).
4. `composer install --no-dev --optimize-autoloader`.
5. `php artisan migrate --force`.
6. `npm ci && npm run build` (لو الأصول اتغيرت).
7. `php artisan optimize:clear && php artisan optimize` + `php artisan filament:optimize`.
8. إعادة تشغيل الطوابير `php artisan queue:restart`.
9. `php artisan up`.
10. **Smoke Test:** الدخول، والرئيسية، والميزة الجديدة.
11. التسجيل في الـ worklog: الوقت، الـ commit، النتيجة.

## الرجوع (Rollback)
1. `php artisan down`.
2. رجوع للـ commit السابق المتسجل.
3. `php artisan migrate:rollback --step=N` (لو آمن)، أو استعادة النسخة الاحتياطية.
4. `optimize:clear`، ثم `up`، ثم Smoke Test، ثم التوثيق.

> التفاصيل الخاصة بسيرفر الـ Live (نوع الاستضافة، المسارات) بتتضاف هنا أول مرة نفتحه.
