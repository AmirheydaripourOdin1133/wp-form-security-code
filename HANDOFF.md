# WP Form Security Code — دانشنامه پلاگین

> **مرجع اصلی پروژه** · مناسب Git، مدیر وردپرس، توسعه‌دهنده و AI  
> آخرین به‌روزرسانی سند: **2026-07** · نسخهٔ محصول: **1.0.9**

| مشخصه | مقدار |
|--------|--------|
| Slug پلاگین | `wp-form-security-code` |
| Namespace | `FormSecurityCode` |
| Text domain | `wp-form-security-code` |
| Option key | `fsc_settings` |
| نویسنده | Payam Ava - Heydaripour |
| مخزن GitHub | [github.com/AmirheydaripourOdin1133/wp-form-security-code](https://github.com/AmirheydaripourOdin1133/wp-form-security-code) |
| مسیر نصب | `wp-content/plugins/wp-form-security-code/` |
| منبع هسته کپچا | استخراج‌شده از `apple-warranty-inquiry` (`CaptchaService`) |

**ورودی سریع Git:** [README.md](./README.md)

---

## فهرست

### بخش الف — مدیر سایت
1. [هدف و خلاصه](#۱-هدف-و-خلاصه)
2. [نصب و راه‌اندازی](#۲-نصب-و-راه‌اندازی)
3. [تنظیمات](#۳-تنظیمات)
4. [کش و عملکرد](#۴-کش-و-عملکرد)
5. [عیب‌یابی](#۵-عیب‌یابی)

### بخش ب — توسعه‌دهنده / AI
6. [پیش‌نیازها و Constants](#۶-پیش‌نیازها-و-constants)
7. [ساختار فایل‌ها](#۷-ساختار-فایل‌ها)
8. [معماری](#۸-معماری)
9. [هسته کپچا](#۹-هسته-کپچا)
10. [یکپارچه‌سازی فرم‌ها](#۱۰-یکپارچه‌سازی-فرم‌ها)
11. [امنیت](#۱۱-امنیت)
12. [Assets و قالب‌ها](#۱۲-assets-و-قالب‌ها)
13. [Hooks توسعه](#۱۳-hooks-توسعه)
14. [استقرار و تست](#۱۴-استقرار-و-تست)
15. [محدودیت‌ها](#۱۵-محدودیت‌ها)
16. [نقشه جریان داده](#۱۶-نقشه-جریان-داده)

---

# بخش الف — مدیر سایت

## ۱. هدف و خلاصه

این پلاگین یک **کد امنیتی ۵ رقمی تصویری** (بدون وابستگی به Google reCAPTCHA یا سرویس ثالث) به فرم‌های اصلی سایت اضافه می‌کند:

- فرم ورود وردپرس
- فرم دیدگاه نوشته‌ها (بالای دکمه ارسال)
- Contact Form 7 (در صورت نصب)

هسته و رفتار فیلد از کپچای پلاگین استعلام گارانتی اپل الگوبرداری شده است:

- تصویر PNG با نویز خطی
- کلیک روی تصویر = تازه‌سازی کد
- توکن یک‌بارمصرف (پس از هر تلاش باطل می‌شود)
- پشتیبانی از ارقام فارسی/عربی در ورودی کاربر

---

## ۲. نصب و راه‌اندازی

1. پوشه `wp-form-security-code` را در `wp-content/plugins/` قرار دهید.
2. **افزونه‌ها → فعال‌سازی**.
3. **تنظیمات → کد امنیتی فرم‌ها**.
4. فرم‌های مورد نظر را تیک بزنید و ذخیره کنید.

### پیش‌نیاز سرور

| مورد | حداقل |
|------|--------|
| PHP | 8.0 |
| WordPress | 6.0 |
| افزونه PHP **GD** | برای تصویر کپچا |

---

## ۳. تنظیمات

مسیر: **تنظیمات → کد امنیتی فرم‌ها** (لینک «تنظیمات» در لیست افزونه‌ها هم هست).

| گزینه | پیش‌فرض | توضیح |
|--------|---------|--------|
| فرم ورود وردپرس | روشن | فیلد روی `wp-login.php` |
| دیدگاه نوشته‌ها | روشن | بالای دکمه «ارسال دیدگاه» |
| Contact Form 7 | روشن | همه فرم‌های CF7 (اگر نصب باشد) |
| رد شدن برای کاربران واردشده | روشن | فقط دیدگاه‌ها؛ فرم ورود همیشه کپچا دارد |

اگر CF7 نصب نباشد، گزینه مربوطه با برچسب «نصب نیست» نمایش داده می‌شود و هوک‌ها ثبت نمی‌شوند.

---

## ۴. کش و عملکرد

- صفحاتی که فرم دارند را از **Full Page Cache** مستثنی کنید.
- در غیر این صورت تصویر/توکن کپچا ممکن است کهنه شود و اعتبارسنجی همیشه fail شود.
- پس از به‌روزرسانی CSS/JS، کش CDN/هاست را پاک کنید.

---

## ۵. عیب‌یابی

| مشکل | راه‌حل احتمالی |
|------|----------------|
| تصویر کپچا نمایش داده نمی‌شود | فعال بودن PHP GD؛ خطای ۴۰۴ توکن منقضی |
| همیشه «کد امنیتی نادرست» | کش صفحه؛ توکن یک‌بارمصرف مصرف‌شده؛ رفرش تصویر |
| خطای کاذب در اولین ارسال دیدگاه | نسخه ۱.۰.۹+ — کش `frontend.js` را پاک کنید |
| فیلد روی فرم نیست | تنظیمات پلاگین؛ برای دیدگاه‌ها اگر کاربر وارد است و «رد شدن» روشن باشد طبیعی است |
| CF7 بعد از خطای Ajax کد قبول نمی‌کند | JS باید توکن را رفرش کند — کش `frontend.js` را پاک کنید |
| ورود از اپ موبایل / Application Password خراب شد | جریان‌های REST و XML-RPC عمداً از کپچا مستثنی‌اند |

---

# بخش ب — توسعه‌دهنده / AI

## ۶. پیش‌نیازها و Constants

```php
// plugin.php
FSC_VERSION       // '1.0.9' — cache-bust دارایی‌ها
FSC_PLUGIN_FILE
FSC_PLUGIN_DIR
FSC_PLUGIN_URL
FSC_OPTION_KEY    // 'fsc_settings'
```

Autoload: `app/Autoloader.php` (PSR-4 به `app/`) — **بدون Composer**.

Bootstrap: `Plugin::instance()->init()` روی `plugins_loaded`.

Integrations روی `init` اولویت `20` ثبت می‌شوند تا کلاس CF7 در دسترس باشد.

---

## ۷. ساختار فایل‌ها

```
wp-form-security-code/
├── README.md
├── HANDOFF.md
├── readme.txt
├── .gitignore
├── plugin.php
├── index.php
├── app/
│   ├── Autoloader.php
│   ├── Installer.php
│   ├── Plugin.php
│   ├── Admin/
│   │   ├── Menu.php
│   │   └── Settings.php
│   ├── Ajax/
│   │   ├── CaptchaHandler.php
│   │   └── CommentHandler.php   # fsc_comment_check
│   ├── Frontend/
│   │   ├── Assets.php
│   │   └── FieldRenderer.php
│   ├── Helpers/
│   │   └── PersianDigits.php
│   ├── Integrations/
│   │   ├── LoginForm.php
│   │   ├── LoginExclusions.php
│   │   ├── CommentForm.php
│   │   └── ContactForm7.php
│   └── Services/
│       ├── CaptchaService.php   # هسته — مشابه apple-warranty
│       ├── CommentPass.php      # pass یک‌بارمصرف پس از Ajax دیدگاه
│       ├── RateLimiter.php
│       └── Validator.php
├── assets/
│   ├── css/
│   │   ├── frontend.scss
│   │   ├── frontend.css
│   │   ├── frontend.min.css     # enqueue
│   │   └── admin.css
│   └── js/
│       └── frontend.js
└── templates/
    ├── field.php
    └── admin/
        └── settings.php
```

---

## ۸. معماری

```
Controller (thin)     Admin/Menu, Ajax/CaptchaHandler, Integrations/*
        ↓
Service               CaptchaService, Validator, RateLimiter
        ↓
Storage               WordPress transients (کد کپچا + rate limit)
                      options: fsc_settings
```

### قوانین معماری (ثابت)

1. **OOP + Namespace** — یک کلاس، یک مسئولیت تقریبی.
2. **هسته کپچا فقط در `CaptchaService`** — تولید، خواندن تصویر، اعتبارسنجی یک‌بارمصرف.
3. **اعتبارسنجی درخواست فقط از `Validator`** — Integrations نباید منطق کپچا را تکرار کنند.
4. **رندر فیلد فقط از `FieldRenderer` + `templates/field.php`**.
5. **Assets فقط از `Assets::enqueue()`** — هنگام رندر فیلد.
6. پیشوند CSS/JS/Ajax: `fsc-` / `fsc_` تا با پلاگین گارانتی (`awi-` / `apple_warranty_`) تداخل نداشته باشد.
7. ظاهر فیلد: ورودی + تصویر در یک باکس؛ ارتفاع جمع‌وجور برای دیدگاه (~۴۸px)، کمی بلندتر برای لاگین.

---

## ۹. هسته کپچا

### جریان

```
create()  → token (32 char) + code (10000–99999)
          → set_transient( 'fsc_captcha_' . token, code, 600 )

get_code(token) → برای ساخت PNG (بدون مصرف)

verify(token, input)
  → مانند validate ولی transient مصرف نمی‌شود (Ajax pre-check دیدگاه)

validate(token, input)
  → sanitize + فقط ارقام
  → get_transient + delete_transient (یک‌بارمصرف)
  → hash_equals(stored, input)
```

### Ajax

| action | nonce | توضیح |
|--------|-------|--------|
| `fsc_captcha_refresh` | `fsc_frontend` | token + image_url جدید |
| `fsc_captcha_image` | ندارد (token کافی است) | خروجی PNG |
| `fsc_comment_check` | `fsc_frontend` | اعتبارسنجی دیدگاه قبل از submit؛ صدور CommentPass |

Localized object: `fscCaptcha` → `{ ajaxUrl, nonce, i18n }`.

### فیلدهای POST

| name | نقش |
|------|-----|
| `fsc_captcha` | کد واردشده کاربر |
| `fsc_captcha_token` | توکن مخفی |

ارقام فارسی/عربی قبل از validate با `PersianDigits::to_ascii` نرمال می‌شوند.

---

## ۱۰. یکپارچه‌سازی فرم‌ها

### Login (`LoginForm`)

کپچا **فقط** روی `wp-login.php` استاندارد — نه Digits، نه مودال، نه `wp_login_form()` فرانت.

| هوک | نقش |
|-----|-----|
| `login_enqueue_scripts` | enqueue (فقط wp-login.php) |
| `login_form` | رندر فیلد (فقط wp-login.php) |
| `authenticate` (prio 30) | اعتبارسنجی |

مستثنی‌ها (`LoginExclusions`):
- Digits (OTP / مودال / shortcode / `?login=true`)
- REST / XML-RPC
- درخواست‌های بدون فیلد `fsc_captcha` (لاگین افزونه‌های دیگر)

### Comments (`CommentForm`)

سازگار با قالب‌هایی که `comment_form_default_fields`، `comment_form_fields` و `comment_form_field_comment` را کاستوم می‌کنند.

| هوک | اولویت | نقش |
|-----|--------|-----|
| `comment_form_fields` | 99 | فیلد جدا `fsc_captcha` بعد از `comment` (اصلی) |
| `comment_form_field_comment` | 99 | پشتیبان — بعد از textarea |
| `comment_form_submit_field` | 99 | پشتیبان — قبل از دکمه submit |
| `pre_comment_on_post` | 1 | اعتبارسنجی سرور؛ اگر CommentPass معتبر باشد رد می‌شود |

**جریان Ajax دیدگاه (frontend.js):**

1. کاربر Submit می‌زند → JS ارسال را متوقف می‌کند.
2. `fsc_comment_check` با `verify()` (بدون مصرف توکن).
3. در صورت موفقیت → `CommentPass` صادر می‌شود → submit واقعی فرم.
4. در `pre_comment_on_post` → اگر pass معتبر باشد، `validate()` اجرا نمی‌شود؛ در غیر این صورت fallback سرور.
5. خطا → پیام inline زیر فیلد، بدون `wp_die` یا ریدایرکت.

Trackback/Pingback بدون کپچا. اگر `skip_logged_in` روشن باشد، کاربران واردشده کپچا نمی‌بینند.

### Contact Form 7 (`ContactForm7`)

فقط اگر `class_exists( 'WPCF7' )`:

| هوک | نقش |
|-----|-----|
| `wpcf7_form_elements` | افزودن فیلد به انتهای عناصر فرم |
| `wpcf7_validate` | `invalidate( 'fsc_captcha', message )` |

JS رویدادهای `wpcf7invalid` / `wpcf7spam` / `wpcf7mailsent` / `wpcf7mailfailed` را گوش می‌دهد و توکن را رفرش می‌کند (چون یک‌بارمصرف است و فرم Ajax ریلود کامل نمی‌شود).

---

## ۱۱. امنیت

| لایه | پیاده‌سازی |
|------|------------|
| ادمین | `manage_options` + Settings API sanitize |
| Ajax refresh | `check_ajax_referer( 'fsc_frontend' )` |
| Captcha | transient یک‌بارمصرف؛ `hash_equals`؛ محدودیت طول token |
| ورودی | `sanitize_text_field` + `wp_unslash`؛ فقط ارقام در compare |
| خروجی | `esc_*` در template |
| Rate limit | ۲۰ درخواست / ۵ دقیقه per IP+UA برای `refresh` و `validate` |
| تصویر | `Cache-Control: no-store` |
| دایرکتوری | `index.php` در ریشه |

**نکته مهم برای AI/توسعه‌دهنده:** هرگز کد کپچا را در HTML به‌صورت متنی چاپ نکنید؛ فقط از طریق endpoint تصویر با token.

---

## ۱۲. Assets و قالب‌ها

| فایل | نقش |
|------|-----|
| `assets/css/frontend.scss` | منبع توسعه |
| `assets/css/frontend.min.css` | **enqueue** |
| `assets/js/frontend.js` | رفرش کپچا؛ Ajax دیدگاه؛ پشتیبانی چند نمونه؛ CF7 |
| `templates/field.php` | مارکاپ فیلد (ID یکتا با شمارنده) |
| `templates/admin/settings.php` | صفحه تنظیمات |

کلاس‌های کلیدی UI (معادل `awi-captcha-*` در پلاگین گارانتی):

- `.fsc-field`
- `.fsc-label`
- `.fsc-captcha-field`
- `.fsc-captcha-field__input`
- `.fsc-captcha-field__media`
- `.fsc-captcha-field__img`

Attribute ریشه: `data-fsc-captcha` — JS فقط روی این‌ها bind می‌کند.

---

## ۱۳. Hooks توسعه

در نسخه ۱.۰.۰ فیلتر/اکشن عمومی اختصاصی تعریف نشده؛ نقاط توسعه پیشنهادی:

```php
// مثال آینده (هنوز در کد نیست):
// apply_filters( 'fsc/should_render', true, $context );
// apply_filters( 'fsc/validate_result', $result, $context );
```

برای افزودن فرم جدید:

1. کلاس در `app/Integrations/YourForm.php`
2. در رندر: `( new FieldRenderer() )->print( array( 'context' => 'yourform' ) )`
3. در submit: `( new Validator() )->validate_request()`
4. ثبت در `Plugin::register_integrations()`
5. کلید تنظیمات در `Settings::defaults()`

---

## ۱۴. استقرار و تست

### انتشار روی GitHub

```bash
cd wp-form-security-code
git init
git add .
git commit -m "Release 1.0.9"
git branch -M main
git remote add origin https://github.com/AmirheydaripourOdin1133/wp-form-security-code.git
git push -u origin main
```

مخزن: https://github.com/AmirheydaripourOdin1133/wp-form-security-code

### چک‌لیست QA

- [ ] فعال‌سازی → option `fsc_settings` با پیش‌فرض‌ها
- [ ] GD فعال → تصویر PNG لود می‌شود
- [ ] کلیک روی تصویر → کد جدید
- [ ] ورود: کد خالی / نادرست / صحیح
- [ ] ورود: Digits و REST بدون کپچا
- [ ] دیدگاه: Ajax pre-check؛ خطای inline؛ ارسال موفق در اولین تلاش
- [ ] دیدگاه: جایگاه بالای دکمه ارسال؛ مهمان و کاربر واردشده با/بدون skip
- [ ] CF7 Ajax: خطای کپچا سپس رفرش خودکار توکن و ارسال مجدد
- [ ] Rate limit پس از درخواست‌های زیاد
- [ ] هم‌زیستی با `apple-warranty-inquiry` (پیشوند جدا)

---

## ۱۵. محدودیت‌ها

| مورد | وضعیت |
|------|--------|
| ترجمه `.po` / `languages/` | رشته‌ها در کد با text domain؛ فایل ترجمه هنوز نیست |
| فرم ثبت‌نام / بازیابی رمز | عمداً پوشش داده نشده — در صورت نیاز Integration جدا |
| Gravity Forms / ووکامرس | عمداً حذف شده‌اند |
| انتخاب فرم خاص CF7 | همه فرم‌ها؛ فیلتر per-form آینده |
| بلاک Comment (FSE) | وابسته به هوک کلاسیک `comment_form_submit_field` |

---

## ۱۶. نقشه جریان داده

```mermaid
flowchart TB
  subgraph Render
    A[FieldRenderer] --> B[CaptchaService.create]
    B --> C[transient token→code]
    A --> D[templates/field.php]
  end

  subgraph Submit
    E[Integration hook] --> F[Validator / CommentPass]
    F --> G[RateLimiter]
    F --> H[CaptchaService.validate یا verify]
    H --> I{hash_equals?}
    I -->|yes| J[ادامه پردازش فرم]
    I -->|no| K[WP_Error / inline error / invalidate]
  end

  subgraph CommentAjax
    N[frontend.js submit] --> O[fsc_comment_check]
    O --> P[verify بدون مصرف]
    P --> Q[CommentPass]
    Q --> R[native form submit]
  end

  subgraph Refresh
    L[frontend.js click/CF7 event] --> M[Ajax fsc_captcha_refresh]
    M --> B
  end
```

```
[کاربر]
  → فیلد کد + token مخفی
  → Submit فرم میزبان
  → Integration → Validator → CaptchaService
  → موفق: فرم ادامه می‌دهد
  → ناموفق: پیام خطا + نیاز به کد جدید
```

---

### راهنمای سریع برای AI

1. **تغییر ظاهر کپچا** → `assets/css/frontend.scss` سپس `frontend.min.css` را به‌روز کنید؛ کلاس‌ها را از `awi` کپی نکنید.
2. **تغییر الگوریتم کد** → فقط `CaptchaService`؛ TTL، طول کد، نویز تصویر.
3. **فرم جدید** → Integration جدید + Settings key؛ منطق validate را کپی نکنید.
4. **هرگز** کد را در HTML نگذارید؛ **همیشه** `hash_equals` و delete پس از خواندن.
5. با پلاگین گارانتی هم‌زیست است؛ namespace و prefix جداست.

---

*این سند مرجع رسمی پلاگین **WP Form Security Code** است. هسته کپچا از **Apple Warranty Inquiry** الگوبرداری شده و باید از نظر رفتار یکسان بماند.*
