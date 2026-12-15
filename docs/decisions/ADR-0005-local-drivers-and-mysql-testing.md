# ADR-0005: تشغيل محلي بـ Database drivers، واختبارات على MySQL

- **الحالة:** معتمد
- **التاريخ:** 2026-12-15

## السياق
- Redis المتاح على Laragon نسخته قديمة (Windows port 5.0.14)، وامتداد `phpredis` مش متثبت.
- الإنتاج هيستخدم MySQL 8 وفيه أعمدة JSON وقيود Foreign Keys، و SQLite بيتصرف بشكل مختلف في حاجات كتير.

## القرار
1. **Local:** `CACHE_STORE`، `QUEUE_CONNECTION`، `SESSION_DRIVER` = `database`. أما **Redis** فللإنتاج بس (Phase 8)، بالتبديل من `.env` من غير أي تغيير في الكود.
2. **الاختبارات بتستهدف MySQL** (`rfm_testing`) في `phpunit.xml` وفي CI (خدمة `mysql:8.4`).
3. **SQLite in-memory** مسموح بيه **مؤقتاً على الجهاز المحلي بس** للتحقق السريع، بتمرير `DB_CONNECTION=sqlite` كمتغير بيئة. ومش بيعتبر بديل عن تحقق MySQL.

## العواقب
- أي ميزة بتعتمد على سلوك خاص بـ MySQL بتتختبر في CI قبل الدمج.
- الدمج في `main` شرطه نجاح CI.
