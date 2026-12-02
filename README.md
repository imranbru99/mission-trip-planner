# Sendmap

Sendmap tracks a team, the city they are sent to, the departure day, and the support money that is still open.

![List in Sendmap](docs/screenshots/list.svg)

![Form in Sendmap](docs/screenshots/form.svg)

![Pocket view of Sendmap](docs/screenshots/pocket.svg)

Sendmap is a Christianity desk for **Mission Trip Planner**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Trips** and **Households**.

## The practice

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Sendmap, that week is not a banner. You open **Trips** and write **Team** while the date is still true. Sendmap tracks a team, the city they are sent to, the departure day, and the support money that is still open.

## Visuals

The three pictures are this product. The list shows saved trips rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Team | `team_name` | string | written by the steward |
| City | `city_sent` | string | written by the steward |
| Departs | `departs_on` | date | written by the steward |
| Funds still open | `funds_open` | decimal | written by the steward |
| Team size | `team_size` | int | written by the steward |
| Travel cleared | `cleared` | bool | written by the steward |
| Briefing | `briefing` | text | written by the steward |

**Team.** On the Trips form this is the string a steward fills for Sendmap. A saved example from the seeder looks like: Team 1.

**City.** On the Trips form this is the string a steward fills for Sendmap. A saved example from the seeder looks like: City 1.

**Departs.** On the Trips form this is the date a steward fills for Sendmap. A saved example from the seeder looks like: 2026-12-02.

**Funds still open.** On the Trips form this is the decimal a steward fills for Sendmap. A saved example from the seeder looks like: 18.50.

**Team size.** On the Trips form this is the int a steward fills for Sendmap. A saved example from the seeder looks like: 3.

**Travel cleared.** On the Trips form this is the bool a steward fills for Sendmap. A saved example from the seeder looks like: yes.

**Briefing.** On the Trips form this is the text a steward fills for Sendmap. A saved example from the seeder looks like: Notes for briefing on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Team | City | Departs | Funds still open | Team size | Travel cleared | Briefing |
| --- | --- | --- | --- | --- | --- | --- |
| Team 1 | City 1 | 2026-12-02 | 18.50 | 3 | yes | Notes for briefing on record 1. |
| Team 2 | City 2 | 2026-12-03 | 36.50 | 7 | no | Notes for briefing on record 2. |
| Team 3 | City 3 | 2026-12-04 | 54.50 | 11 | yes | Notes for briefing on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Trips can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts trips rows and households.
3. Open **Trips**. Edit a seeded row or create one.
4. Fill Team, City, Departs, Funds still open, Team size, Travel cleared, Briefing.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Sendmap does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `mission_trips` when a household asks for its own copy.
- Remind stewards the day before a dated **City** falls due.
- Let two people edit the same Sendmap row without overwriting each other’s last note.
- Keep a weekly digest that lists open trips rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

