# Bizcash

Bizcash is the cash expected in and out of the business for one week.

![List of Cash Flow Business records in Bizcash](docs/screenshots/list.svg)

![New Cash form in Bizcash](docs/screenshots/form.svg)

![Pocket view of Bizcash](docs/screenshots/pocket.svg)

Bizcash is the Cash Flow Business for a person in Kampala. The only working list in the admin is **Cash**. Records live in `biz_cash_weeks`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Bizcash when they need week written down before the day moves on. Bizcash is the cash expected in and out of the business for one week. The city on the home page is Kampala because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Cash, and add a row. Each row is one cash flow business entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Bizcash screens, not a shared mock. The list shows saved rows. The form shows a new cash entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Week, In, Out, Note.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Week | `week_of` | date | free value |
| In | `in_amount` | decimal | free value |
| Out | `out_amount` | decimal | free value |
| Note | `note` | text | free value |

- **Week** (`week_of`) is the date a person fills when they are working in Bizcash. On the Cash screen it is not optional decoration. Example: 2026-12-02.
- **In** (`in_amount`) is the decimal a person fills when they are working in Bizcash. On the Cash screen it is not optional decoration. Example: 18.50.
- **Out** (`out_amount`) is the decimal a person fills when they are working in Bizcash. On the Cash screen it is not optional decoration. Example: 18.50.
- **Note** (`note`) is the text a person fills when they are working in Bizcash. On the Cash screen it is not optional decoration. Example: Notes for note on record 1..

## Three saved records

| Week | In | Out | Note |
| --- | --- | --- | --- |
| 2026-12-02 | 18.50 | 18.50 | Notes for note on record 1. |
| 2026-12-03 | 36.50 | 36.50 | Notes for note on record 2. |
| 2026-12-04 | 54.50 | 54.50 | Notes for note on record 3. |

Read the first row as a real entry a person in Kampala would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many cash rows exist.
3. Open **Cash**.
4. Create a row. Start with **Week**.
5. Fill In, Out, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Bizcash does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on cash flow business.

## What ships next

- Export the `biz_cash_weeks` table when a person asks for their own copy.
- Remind Kampala users the day before a dated **In** falls due.
- Let two people share one Bizcash login without overwriting each other's last edit.
- Add a quiet weekly email that lists open cash rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

