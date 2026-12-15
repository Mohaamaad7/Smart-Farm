# ADR-0007: هوية بصرية مخصصة فوق Filament (صفحات الدخول + الثيم)

- **الحالة:** معتمد
- **التاريخ:** 2026-12-15

## السياق
- صفحة الدخول هي أول انطباع عند العميل، والمستخدم سلّم تصميم مرجعي (صورة على جنب + فورم) بهوية "نظام ريادة لإدارة المزارع".
- المستخدم عنده تجربة سابقة سيئة مع Filament، وفي الغالب بسبب الشكل الافتراضي وصعوبة تخصيصه.
- لازم نحافظ على منطق الأمان الجاهز في Filament (الحد من المحاولات، استعادة كلمة المرور، والتحقق بخطوتين لاحقاً).

## القرار
1. **Layout خاص** في `resources/views/filament/auth/layout.blade.php`، بنفس هيكل `layout.simple` بتاع Filament (Render hooks، Modals، تحقق بخطوتين). وصفحات `Login` و `Register` و `RequestPasswordReset` و `ResetPassword` في `app/Filament/Auth` بتشاور عليه بـ `$layout`.
2. **ممنوع تعديل أو نشر Views الخاصة بـ Filament (vendor).** والإضافات بتتعمل بـ Render Hooks الرسمية (`AUTH_LOGIN_FORM_AFTER` و `AUTH_REGISTER_FORM_AFTER`).
3. **ثيم Vite + Tailwind 4** (`resources/css/filament/app/theme.css`) مشترك بين اللوحتين.
4. **الخط على السيرفر:** IBM Plex Sans Arabic من `@fontsource` (الأوزان 400–700)، مع `LocalFontProvider`. يعني مفيش أي طلب لموقع خطوط خارجي.
5. **أصول الهوية بتتعدّل من الإعدادات:** `config/rfm.php` ← `brand` (اللوجو، صورة الدخول، روابط الدعم والشروط)، ونصوص الهوية في `lang/{ar,en}/brand.php`.

## البدائل المرفوضة
- **نشر Views الخاصة بـ Filament وتعديلها:** بتتكسر بصمت مع كل تحديث للمكتبة.
- **صفحة دخول منفصلة تماماً عن Filament (Blade/Controller):** بتضيّع الحد من المحاولات والتحقق بخطوتين، وبتكرر منطق أمان حساس.

## العواقب
- أي بناء أو نشر لازم يشغّل `npm ci && npm run build`، والـ CI فيه الخطوة دي.
- Filament بيسجّل خط Inter بشكل عام، فملف CSS صغير ليه بيتحمّل لكن ملفات الخط نفسها ما بتتحملش. مقبول.
