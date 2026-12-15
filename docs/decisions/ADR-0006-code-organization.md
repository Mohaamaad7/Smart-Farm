# ADR-0006: تنظيم الكود: Models تقليدية + منطق المجال في `app/Domain`

- **الحالة:** معتمد
- **التاريخ:** 2026-12-15

## السياق
الخطة (القسم 12) فيها تقسيم بالوحدات. وفي نفس الوقت Filament و Larastan و Factories بيشتغلوا أسلس مع مسارات Laravel التقليدية.

## القرار
| النوع | المكان |
|---|---|
| Eloquent Models | `app/Models` (مسطّحة، وأسماؤها فريدة على مستوى النظام) |
| منطق العمل (Actions، Services، Events، Enums، DTOs) | `app/Domain/<Module>/...` (مثلاً `app/Domain/Platform/Actions/CreateFarm.php`) |
| البنية المشتركة (Tenancy، Units، Money، Translations) | `app/Support/...` |
| لوحات Filament | `app/Filament/Admin/...` و `app/Filament/App/...` |
| API | `app/Http/Api/V1/...` |

- **قاعدة صارمة:** Filament Resources/Pages والـ Controllers مفيهاش منطق عمل. بتنادي Action بس.
- كل Action بتشتغل بنفس الطريقة من الويب والـ API والـ Jobs والاختبارات.

## العواقب
- لو عدد الـ Models كبر جداً، ممكن نراجع القرار وننقلها لـ `app/Domain/<Module>/Models` بـ ADR جديد.
