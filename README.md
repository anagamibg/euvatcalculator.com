# euvatcalculator.com

Изходното съдържание на [euvatcalculator.com](https://euvatcalculator.com) — англоезичен сайт с **ДДС калкулатори за Европейския съюз**: ДДС калкулатор за ЕС, изчисляване на ДДС ставка, проверка на ДДС номер във VIES, марж и продажна цена, брой дни между две дати, плюс статии за ДДС ставките, праговете за регистрация и официалните празници в ЕС.

> Сайтът е изграден върху **WordPress**. Репото съдържа собствената ни разработка и съдържание: страниците, шаблоните, child темата, собствените плъгини и code snippets. Не съдържа WordPress core, `wp-config.php`, база данни, медийни файлове и платени или външни плъгини и теми.

## Как работи сайтът

- **WordPress + Avada** (child тема `Avada-Child-Theme`).
- **Собствен плъгин `bnb-exchange-rates-by-pixadoro`:** тегли официалните курсове на БНБ (XML), пази ги локално и ги показва чрез шорткод `[pixadoro_exchange_rates]`; има и конвертор `[pixadoro_currency_converter]`.
- **Code Snippets:** малки PHP добавки (`code-snippets/`).
- Формуляри с Formidable Forms, SEO с Yoast, многоезичност с Polylang.

## Съдържание

| Вид | Брой |
|---|---|
| Страници | 13 |
| Avada секции (хедъри, футъри, 404) | 7 |
| Avada елементи | 6 |
| Статии | 4 |
| Avada layouts | 2 |
| Custom CSS | 1 |
| Code snippets | 5 |

Езици: EN (11 страници и статии)

## Страници

| Страница | Език | Публикувана | Файл |
|---|---|---|---|
| EU VAT Calculators | EN | 2023-10-16 | `content/page/714-home.html` |
| Number of days between two dates | EN | 2023-10-16 | `content/page/717-number-of-days-between-two-dates.html` |
| Privacy Policy | EN | 2023-10-16 | `content/page/746-privacy-policy.html` |
| Margin - selling price | EN | 2023-10-17 | `content/page/752-margin-selling-price.html` |
| Selling price - margin | EN | 2023-10-21 | `content/page/891-selling-price-margin.html` |
| Selling price - cost price | EN | 2023-10-21 | `content/page/898-selling-price-cost-price.html` |
| VIES VAT number validation | EN | 2023-12-01 | `content/page/1226-vies-vat-check.html` |
| Terms and conditions | EN | 2024-09-10 | `content/page/2198-terms-and-conditions.html` |
| Cookie Policy | EN | 2024-09-10 | `content/page/2206-cookie-policy.html` |
| Contact us | EN | 2024-09-25 | `content/page/2326-contact-us.html` |
| VAT Calculator for the European Union | EN | 2024-10-22 | `content/page/2473-eu-vat-calculator.html` |
| How to calculate the VAT rate if we know the tax base and the amount of VAT? | — | 2024-11-12 | `content/page/2582-how-to-calculate-the-vat-rate.html` |
| Blog | — | 2024-11-21 | `content/page/2629-blog.html` |

## Статии

| Година | Брой статии |
|---|---|
| 2024 | 4 |

<details><summary>Всички статии</summary>

| Статия | Език | Публикувана |
|---|---|---|
| VAT rates in the European Union | — | 2024-11-11 |
| Thresholds for VAT registration in the European Union | — | 2024-11-11 |
| Public Holidays in the European Union | — | 2024-11-12 |
| Scaling Your E-Commerce Business in the EU:  VAT and Compliance Best Practices | — | 2024-11-27 |

</details>

## Code Snippets

| Snippet | Активен | Файл |
|---|---|---|
| Make upload filenames lowercase | не | `code-snippets/1-make-upload-filenames-lowercase.php` |
| Disable admin bar | не | `code-snippets/2-disable-admin-bar.php` |
| Allow smilies | не | `code-snippets/3-allow-smilies.php` |
| Current year | не | `code-snippets/4-current-year.php` |
| CookieYEs | да | `code-snippets/5-cookieyes.php` |

## Структура

```
content/custom_css/
content/fusion_element/
content/fusion_tb_layout/
content/fusion_tb_section/
content/page/
content/post/
wp-content/themes/Avada-Child-Theme/
wp-content/plugins/bnb-exchange-rates-by-pixadoro/
code-snippets/
meta.json        ID, тип, език, дати и ревизии на всеки елемент
```

Всеки файл в `content/` е **текущата** версия на съответната страница или шаблон, експортирана от WordPress. Датите в таблиците са реалните дати на публикуване; пълната поредица от ревизии е в `meta.json`.
