# WP Form Security Code

پلاگین اختصاصی وردپرس برای **کد امنیتی سبک و سفارشی** روی فرم‌های اصلی سایت — بدون وابستگی به Google reCAPTCHA.

| | |
|---|---|
| **نسخه** | `1.0.9` |
| **PHP** | 8.0+ |
| **WordPress** | 6.0+ |
| **Text domain** | `wp-form-security-code` |
| **Namespace** | `FormSecurityCode` |
| **پیش‌نیاز** | افزونه PHP **GD** |
| **مخزن** | [github.com/AmirheydaripourOdin1133/wp-form-security-code](https://github.com/AmirheydaripourOdin1133/wp-form-security-code) |

## نصب سریع

### از GitHub

```bash
git clone https://github.com/AmirheydaripourOdin1133/wp-form-security-code.git wp-form-security-code
```

یا [دانلود ZIP](https://github.com/AmirheydaripourOdin1133/wp-form-security-code/archive/refs/heads/main.zip) و استخراج در `wp-content/plugins/`.

### فعال‌سازی

1. از **افزونه‌ها** پلاگین را فعال کنید.
2. **تنظیمات → کد امنیتی فرم‌ها** — فرم‌های مورد نظر را روشن کنید.
3. صفحات دارای فرم را از **Full Page Cache** مستثنی کنید.

## فرم‌های پشتیبانی‌شده

| فرم | توضیح |
|-----|--------|
| ورود وردپرس (`wp-login.php`) | فقط صفحه ورود استاندارد؛ Digits و REST/XML-RPC مستثنی |
| دیدگاه نوشته‌ها | بالای دکمه ارسال؛ اعتبارسنجی Ajax با خطای inline؛ رد شدن برای کاربر واردشده اختیاری |
| Contact Form 7 | تزریق فیلد + اعتبارسنجی Ajax + رفرش خودکار توکن پس از خطا |

## ویژگی‌های کلیدی

- کد ۵ رقمی با تصویر PNG و نویز خطی
- توکن یک‌بارمصرف با transient و `hash_equals`
- پشتیبانی از ارقام فارسی/عربی در ورودی
- محدودیت نرخ درخواست (Rate limit)
- سازگار با قالب‌های کاستوم فرم دیدگاه (مثل ideehbox)

## مستندات

| سند | مخاطب |
|-----|--------|
| **[HANDOFF.md](./HANDOFF.md)** | **مرجع اصلی** — مدیر + معماری توسعه‌دهنده / AI |
| [readme.txt](./readme.txt) | متادیتای وردپرس (مخزن SVN-style) |

## مجوز

GPLv2 or later — جزئیات در [readme.txt](./readme.txt).

---

**Payam Ava - Heydaripour** · [مخزن GitHub](https://github.com/AmirheydaripourOdin1133/wp-form-security-code) · جزئیات فنی → [HANDOFF.md](./HANDOFF.md)
