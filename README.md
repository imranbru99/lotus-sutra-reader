# Lotuspage

Lotuspage keeps one chapter of the Lotus Sutra, the translation, and the line your group will discuss.

![List in Lotuspage](docs/screenshots/list.svg)

![Form in Lotuspage](docs/screenshots/form.svg)

![Pocket view of Lotuspage](docs/screenshots/pocket.svg)

Lotuspage is a Buddhism desk for **Lotus Sutra Reader**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Lotus** and **Circle**.

## The practice

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Lotuspage, that week is not a banner. You open **Lotus** and write **Chapter** while the date is still true. Lotuspage keeps one chapter of the Lotus Sutra, the translation, and the line your group will discuss.

## Visuals

The three pictures are this product. The list shows saved lotus rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Chapter | `chapter_name` | string | written by the steward |
| Translation | `translation` | string | written by the steward |
| Read | `read_on` | date | written by the steward |
| Line to discuss | `discuss_line` | string | written by the steward |
| Group | `group_name` | string | written by the steward |
| Discussed | `discussed` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Chapter.** On the Lotus form this is the string a steward fills for Lotuspage. A saved example from the seeder looks like: Chapter 1.

**Translation.** On the Lotus form this is the string a steward fills for Lotuspage. A saved example from the seeder looks like: Translation 1.

**Read.** On the Lotus form this is the date a steward fills for Lotuspage. A saved example from the seeder looks like: 2026-12-02.

**Line to discuss.** On the Lotus form this is the string a steward fills for Lotuspage. A saved example from the seeder looks like: Line to discuss 1.

**Group.** On the Lotus form this is the string a steward fills for Lotuspage. A saved example from the seeder looks like: Group 1.

**Discussed.** On the Lotus form this is the bool a steward fills for Lotuspage. A saved example from the seeder looks like: yes.

**Note.** On the Lotus form this is the text a steward fills for Lotuspage. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Chapter | Translation | Read | Line to discuss | Group | Discussed | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Chapter 1 | Translation 1 | 2026-12-02 | Line to discuss 1 | Group 1 | yes | Notes for note on record 1. |
| Chapter 2 | Translation 2 | 2026-12-03 | Line to discuss 2 | Group 2 | no | Notes for note on record 2. |
| Chapter 3 | Translation 3 | 2026-12-04 | Line to discuss 3 | Group 3 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Lotus can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts lotus rows and circle.
3. Open **Lotus**. Edit a seeded row or create one.
4. Fill Chapter, Translation, Read, Line to discuss, Group, Discussed, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Kept local

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Lotuspage does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `lotus_notes` when a household asks for its own copy.
- Remind stewards the day before a dated **Translation** falls due.
- Let two people edit the same Lotuspage row without overwriting each other’s last note.
- Keep a weekly digest that lists open lotus rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

