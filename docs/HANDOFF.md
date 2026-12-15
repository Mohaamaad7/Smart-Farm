# HANDOFF — حالة المشروع الحالية

> بيتحدّث في نهاية كل خطوة. أي حد (أو أي وكيل) يبدأ من هنا، ومن غير ما يحتاج تاريخ المحادثة.

**آخر تحديث:** 2026-12-15
**المرحلة:** المرحلة 0 (التأسيس): **مكتملة ومدموجة في `main`**، والوسم `v0.1.0`
**الفرع:** `main` (آخر دمج `a1cb529`). وفرع `feature/phase-0-foundation` خلص شغله

---

## القرارات المعتمدة (تفاصيلها في القسم 14 في الخطة)
- الاسم: **RFM**.
- السوق: **مصر أولاً**.
- نطاق الإطلاق الأول: العمود الفقري للـ ERP + الأغنام والماعز + الفاكهة.
- الفريق: المستخدم + Claude (Tech Lead)، و Antigravity احتياطي.
- الريبو عام لحد الإطلاق.

## المنجز في المرحلة 0
| البند | Commit |
|---|---|
| Laravel 13.46 (ar افتراضي، MySQL، UTC) | `414e66a` |
| أدوات الجودة: Pest 4، Larastan 6، Pint strict، CI (MySQL 8.4) | `35f6d3e` |
| نواة التعدد: accounts، farms، farm_user، و FarmContext/FarmScope/BelongsToFarm (fail-closed) | `3f36379` |
| لوحات Filament 5.12 (`/admin` و `/app/{farm}`)، i18n ar/en، أدوار عامة (teams = farm)، CreateFarm | `4234fb8` |
| إصلاح ترتيب migration الـ fixture على MySQL + `APP_URL=http://rfm.test` | `cb2c014` |

**التحقق:**
- 23 اختبار / 38 تأكيد ✅ على **MySQL 8.4.3** المحلي، و Larastan ✅ و Pint ✅.
- تحقق يدوي كامل في المتصفح (worklog [12]) ✅.

## الجاري: صفحات الدخول بالهوية (`feature/branded-auth`، ADR-0007)
- التصميم المقسوم (صورة + فورم) شغال على `/app/login` و `/app/register` واستعادة كلمة المرور و `/admin/login`، بالعربي والإنجليزي والموبايل.
- **الدخول:** اسم المستخدم أو البريد أو الموبايل (ADR-0008).
- **الخطوط:** Cairo + Changa (ADR-0007).
- **الصور:** الأصلية من `resources/brand/` بتتبني بـ `php scripts/brand/build-brand-assets.php`.
- **ملاحظة متاحة للتحسين:** الكروت التلاتة جوه صورة المشهد مكتوبة بالعربي، فبتفضل عربي في الواجهة الإنجليزي. الحل الكامل: نسخة من المشهد من غير الكروت، وتتعمل HTML مترجم.
- **في انتظار:** موافقة المستخدم على الشكل، وبعدها الدمج في `main`.
- CI نجح على `cb2c014` و `8902e85` (MySQL 8.4، checkout@v7، cache@v6).
- `http://rfm.test` شغال ومتحقق منه (worklog [15]).
- **قاعدة جديدة:** أي حوار مع المستخدم بيكون بالعربي المصري بس (CLAUDE.md، القسم 1).

## الخطوة التالية بالظبط: المرحلة 1 (المحرك الديناميكي)
1. `spatie/laravel-activitylog`: سجل نشاط لكل Model.
2. Filament Shield: صلاحيات تفصيلية للأدوار، وشاشة إدارتها في `/app` (صلاحيات المزرعة).
3. `lookups`: القوائم المرنة (مجموعة + قيمة مترجمة JSON + ترتيب + تعطيل)، وقوالب المنصة اللي بتتنسخ للمزرعة الجديدة.
4. محرك الحقول المخصصة: `custom_field_definitions` + عمود `custom_fields` + مكوّن Filament ديناميكي.
5. الأماكن (شجرية)، والمواسم، ودورات الإنتاج، والدورات المحاسبية، والشركاء.
6. كتالوجات المنصة في `/admin`: الأنواع، السلالات، المحاصيل والأصناف.
7. مدير الترجمات، وثيم Filament مخصص (Vite + Tailwind 4): استضافة IBM Plex Sans Arabic على السيرفر بدل `fonts.bunny.net`، وإلغاء تحميل خط Inter اللي مش مستخدم.

## مشاكل/مخاطر مفتوحة
| # | الموضوع | الحالة |
|---|---|---|
| 1 | الريبو عام | قرار المستخدم: يفضل عام لحد الإطلاق. ممنوع أي أسرار أو بيانات حقيقية |
| 3 | القرار 4 (دور صاحب الخبرة و Demo) | مفتوح، ومش معطِّل |

## المعمارية باختصار (للوكيل الجديد)
- **التعدد:** أي Model خاص بمزرعة يستخدم `App\Support\Tenancy\BelongsToFarm`. والمزرعة الحالية في `FarmContext`، وبتتضبط من:
  - `SyncFarmContext` في `/app`
  - `EnterPlatformContext` في `/admin`
  - `runAs()` في الـ Jobs والاختبارات
- **منطق العمل:** في `app/Domain/<Module>/Actions` (ADR-0006).
- **اللغات:** `config/rfm.php` و `lang/{ar,en}` و `SetLocale`.
- **الـ migrations الخاصة بالاختبار:** في `tests/Fixtures/migrations`، وبتاريخ `2999_...` عشان تتنفذ في الآخر.
- **تحذير:** ممنوع كتابة ملفات الكود بـ PowerShell `Set-Content`/`Out-File`، لأنه بيضيف BOM.

## بيئات التشغيل
| البيئة | الرابط | الحالة |
|---|---|---|
| Local | `http://rfm.test` (Laragon Apache، عن طريق Junction `C:\laragon\www\rfm`) | شغال ✅ |
| Live | بيتطلب من المستخدم عند الحاجة | مش منشأة |

**حسابات التطوير المحلي:** معرّفة في `database/seeders/DatabaseSeeder.php` (بيئة local بس).

## أوامر مرجعية
```powershell
php artisan migrate:fresh --seed
composer quality          # pint --test + phpstan + pest
php artisan test
git log --oneline -10
```
