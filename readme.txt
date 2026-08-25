=== WP Form Security Code ===
Contributors: Payam Ava - Heydaripour
Plugin URI: https://github.com/AmirheydaripourOdin1133/wp-form-security-code
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.10
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: captcha, security, login, comments, contact form 7

کد امنیتی سبک و سفارشی برای فرم ورود، دیدگاه نوشته‌ها و Contact Form 7.

== Description ==

* کد امنیتی ۵ رقمی با تصویر PNG
* یک‌بارمصرف با transient و مقایسه timing-safe
* فرم ورود (فقط wp-login.php)، دیدگاه نوشته‌ها، Contact Form 7
* اعتبارسنجی Ajax برای دیدگاه‌ها با نمایش خطای inline
* مستثنی‌سازی REST و XML-RPC از کپچای ورود
* پنل تنظیمات برای فعال/غیرفعال کردن هر فرم
* محدودیت نرخ درخواست (Rate limit)
* پشتیبانی از ارقام فارسی/عربی

مستندات کامل: README.md و HANDOFF.md در پوشه پلاگین.
مخزن: https://github.com/AmirheydaripourOdin1133/wp-form-security-code

== Installation ==

1. پوشه `wp-form-security-code` را در `wp-content/plugins/` قرار دهید.
2. پلاگین را از پیشخوان فعال کنید.
3. تنظیمات → کد امنیتی فرم‌ها — فرم‌های مورد نظر را فعال کنید.
4. صفحات دارای فرم را از Full Page Cache مستثنی کنید.

== Frequently Asked Questions ==

= چرا بعد از ارسال دیدگاه صفحه رفرش می‌شود؟ =

در نسخه‌های جدید، اعتبارسنجی قبل از ارسال با Ajax انجام می‌شود و خطا به‌صورت inline نمایش داده می‌شود.

= آیا با Contact Form 7 سازگار است؟ =

بله. پس از خطای Ajax، توکن کپچا به‌صورت خودکار تازه می‌شود.

== Changelog ==

= 1.0.10 =
* رفع تکرار شدن منو و صفحه تنظیمات (گارد ضد ثبت دوباره در Menu)
* حذف کامل منطق تشخیص/سازگاری با پلاگین Digits — بدون هیچ تداخلی
* بهبود سازگاری با PHP 7.4 (حذف str_contains)
* Requires PHP از 8.0 به 7.4 کاهش یافت

= 1.0.9 =
* رفع خطای کاذب در اولین ارسال دیدگاه (قفل تا submit واقعی، WeakSet)
* پایداری بیشتر در فرم‌های Ajax دیدگاه

= 1.0.8 =
* رفع Fatal: متد تکراری `verify_request()` در Validator

= 1.0.7 =
* جداسازی `verify()` (بدون مصرف) و `validate()` (با مصرف) برای Ajax دیدگاه

= 1.0.6 =
* رفع Fatal روی `pre_comment_on_post` — امضای صحیح WP 6.x

= 1.0.5 =
* مستثنی‌سازی Digits و جریان‌های ورود غیراستاندارد

= 1.0.4 =
* اعتبارسنجی Ajax دیدگاه (`fsc_comment_check`) + خطای inline بدون wp_die

= 1.0.3 =
* بهبود تزریق فیلد در قالب‌های کاستوم دیدگاه

= 1.0.2 =
* رفع عدم نمایش کپچا در فرم دیدگاه (`comment_form_fields` اولویت ۹۹)

= 1.0.1 =
* حذف Gravity Forms و ووکامرس
* جابه‌جایی کپچا در فرم دیدگاه به بالای دکمه ارسال
* بهبود استایل فیلد دیدگاه

= 1.0.0 =
* انتشار اولیه
