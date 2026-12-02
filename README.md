# Wisdomline

Wisdomline keeps one quoted line, the teacher or text it comes from, and whether you verified the wording.

![List in Wisdomline](docs/screenshots/list.svg)

![Form in Wisdomline](docs/screenshots/form.svg)

![Pocket view of Wisdomline](docs/screenshots/pocket.svg)

Wisdomline is a Buddhism desk for **Wisdom Quotes Daily**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Quotes** and **Circle**.

## Why it exists now

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Wisdomline, that week is not a banner. You open **Quotes** and write **Line** while the date is still true. Wisdomline keeps one quoted line, the teacher or text it comes from, and whether you verified the wording.

## Pictures

The three pictures are this product. The list shows saved quotes rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Line | `quote_line` | string | written by the steward |
| Source | `source_name` | string | written by the steward |
| Shown | `shown_on` | date | written by the steward |
| Wording verified | `verified` | bool | written by the steward |
| Tradition | `tradition` | select | theravada, mahayana, modern |
| Share | `share` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Line.** On the Quotes form this is the string a steward fills for Wisdomline. A saved example from the seeder looks like: Line 1.

**Source.** On the Quotes form this is the string a steward fills for Wisdomline. A saved example from the seeder looks like: Source 1.

**Shown.** On the Quotes form this is the date a steward fills for Wisdomline. A saved example from the seeder looks like: 2026-12-02.

**Wording verified.** On the Quotes form this is the bool a steward fills for Wisdomline. A saved example from the seeder looks like: yes.

**Tradition.** On the Quotes form this is the select a steward fills for Wisdomline. A saved example from the seeder looks like: theravada.

**Share.** On the Quotes form this is the bool a steward fills for Wisdomline. A saved example from the seeder looks like: yes.

**Note.** On the Quotes form this is the text a steward fills for Wisdomline. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Line | Source | Shown | Wording verified | Tradition | Share | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Line 1 | Source 1 | 2026-12-02 | yes | theravada | yes | Notes for note on record 1. |
| Line 2 | Source 2 | 2026-12-03 | no | mahayana | no | Notes for note on record 2. |
| Line 3 | Source 3 | 2026-12-04 | yes | modern | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Quotes can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts quotes rows and circle.
3. Open **Quotes**. Edit a seeded row or create one.
4. Fill Line, Source, Shown, Wording verified, Tradition, Share, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## What it will not decide

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Wisdomline does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `quote_cards` when a household asks for its own copy.
- Remind stewards the day before a dated **Source** falls due.
- Let two people edit the same Wisdomline row without overwriting each other’s last note.
- Keep a weekly digest that lists open quotes rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

