# HANDOFF — حالة المشروع الحالية

> بيتحدّث في نهاية كل خطوة. أي حد (أو أي وكيل) يبدأ من هنا، ومن غير ما يحتاج تاريخ المحادثة.

**آخر تحديث:** 2026-12-15
**المرحلة:** المرحلة 0 (التأسيس): **الكود مكتمل**، والتحقق على MySQL المحلي معلّق
**الفرع:** `feature/phase-0-foundation` (مرفوع على GitHub، ولسه ما اتدمجش في `main`)

---

## القرارات المعتمدة (تفاصيلها في القسم 14 في الخطة)
- الاسم: **RFM**.
- السوق: **مصر أولاً**.
- نطاق الإطلاق الأول: العمود الفقري للـ ERP + الأغنام والماعز + الفاكهة.
- الفريق: المستخدم + Claude (Tech Lead)، و Antigravity احتياطي.
- الريبو عام لحد الإطلاق.

## المنجز في المرحلة 0
| البند | التفاصيل | Commit |
|---|---|---|
| Laravel 13.46 في جذر الريبو | ar افتراضي، MySQL، `APP_TIMEZONE=UTC` (منطقة كل مزرعة على مستوى العرض) | `414e66a` |
| أدوات الجودة | Pest 4، Larastan level 6، Pint (strict_types)، GitHub Actions بـ MySQL 8.4 | `35f6d3e` |
| نواة التعدد | `accounts`، `farms`، `farm_user`، و `FarmContext` + `FarmScope` + `BelongsToFarm` (fail-closed) | `3f36379` |
| لوحات Filament 5.12 | `/admin` (للمنصة) و `/app/{farm}` (للمزرعة، Tenancy)، تسجيل ذاتي، إنشاء مزرعة، تبديل لغة ar/en، أدوار عامة (spatie teams = farm) | `4234fb8` |

**الاختبارات:** 23 اختبار / 38 تأكيد ناجحين (على SQLite محلياً). وMySQL بيتحقق في CI.

## الجاري
- التحقق على MySQL المحلي + تشغيل يدوي في المتصفح. **محتاج Laragon يشتغل (Start All)**.

## الخطوة التالية بالظبط
1. تشغيل Laragon (MySQL)، وبعدين:
   ```powershell
   & "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe" -uroot -e "CREATE DATABASE IF NOT EXISTS rfm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; CREATE DATABASE IF NOT EXISTS rfm_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   php artisan migrate:fresh --seed
   composer quality
   php artisan serve
   ```
2. تحقق يدوي: `/app/login` (عربي RTL)، دخول بـ `owner@rfm.test` لحد لوحة المزرعة، وتبديل اللغة، وإنشاء مزرعة تانية، ودخول `/admin` بـ `admin@rfm.test`. (كلمة المرور في `UserFactory`)
3. لو CI نجح والتحقق اليدوي تمام: دمج `feature/phase-0-foundation` في `main` وتحديث CHANGELOG (v0.1.0).
4. **المرحلة 1 (المحرك الديناميكي):**
   - activitylog
   - Filament Shield (صلاحيات)
   - جداول القوائم `lookups` (ترجمة JSON)
   - محرك الحقول المخصصة
   - الأماكن، المواسم والدورات، الشركاء
   - كتالوجات المنصة في `/admin`
   - مدير الترجمات

## مشاكل/مخاطر مفتوحة
| # | الموضوع | الحالة |
|---|---|---|
| 1 | الريبو عام | قرار المستخدم: يفضل عام لحد الإطلاق. ممنوع أي أسرار أو بيانات حقيقية |
| 2 | MySQL المحلي مش شغال | في انتظار المستخدم |
| 3 | مسار المشروع فيه مسافة (Laragon vhost) | حالياً `php artisan serve` على `http://127.0.0.1:8000`. الـ vhost اختياري لاحقاً |
| 4 | القرار 4 (دور صاحب الخبرة و Demo) | مفتوح، ومش معطِّل |
| 5 | ثيم Filament مخصص (Vite/Tailwind) | مؤجل للمرحلة 1. الهوية الحالية من إعدادات اللوحة (خط + ألوان) |

## المعمارية باختصار (للوكيل الجديد)
- **التعدد (Tenancy):** أي Model خاص بمزرعة يستخدم `App\Support\Tenancy\BelongsToFarm`. والمزرعة الحالية في `FarmContext`، وبتتضبط من:
  - `SyncFarmContext` في `/app`
  - `EnterPlatformContext` في `/admin`
  - `runAs()` في الـ Jobs والاختبارات
- **منطق العمل:** في `app/Domain/<Module>/Actions` (ADR-0006).
- **اللغات:** `config/rfm.php` (locales)، و `lang/{ar,en}/*.php`، و `SetLocale`.

## بيئات التشغيل
| البيئة | الرابط | الحالة |
|---|---|---|
| Local | `http://127.0.0.1:8000` (`php artisan serve`) | جاهز، في انتظار MySQL |
| Live | بيتطلب من المستخدم عند الحاجة | مش منشأة |

## أوامر مرجعية
```powershell
composer quality          # pint --test + phpstan + pest
composer lint             # pint (إصلاح)
php artisan test
git log --oneline -10
```
