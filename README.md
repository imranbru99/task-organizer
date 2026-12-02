# Binboard

Binboard sorts tasks into bins you name, so a messy capture becomes a few piles.

![List of Task Organizer records in Binboard](docs/screenshots/list.svg)

![New Bins form in Binboard](docs/screenshots/form.svg)

![Pocket view of Binboard](docs/screenshots/pocket.svg)

Binboard is the Task Organizer for a person in Lagos. The only working list in the admin is **Bins**. Records live in `binned_tasks`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Binboard when they need task written down before the day moves on. Binboard sorts tasks into bins you name, so a messy capture becomes a few piles. The city on the home page is Lagos because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Bins, and add a row. Each row is one task organizer entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Binboard screens, not a shared mock. The list shows saved rows. The form shows a new bins entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Task, Bin, Pinned, Why this bin.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Task | `task` | string | free value |
| Bin | `bin_name` | string | free value |
| Pinned | `pinned` | bool | free value |
| Why this bin | `bin_note` | text | free value |

- **Task** (`task`) is the string a person fills when they are working in Binboard. On the Bins screen it is not optional decoration. Example: Task 1.
- **Bin** (`bin_name`) is the string a person fills when they are working in Binboard. On the Bins screen it is not optional decoration. Example: Bin 1.
- **Pinned** (`pinned`) is the bool a person fills when they are working in Binboard. On the Bins screen it is not optional decoration. Example: yes.
- **Why this bin** (`bin_note`) is the text a person fills when they are working in Binboard. On the Bins screen it is not optional decoration. Example: Notes for why this bin on record 1..

## Sample entries

| Task | Bin | Pinned | Why this bin |
| --- | --- | --- | --- |
| Task 1 | Bin 1 | yes | Notes for why this bin on record 1. |
| Task 2 | Bin 2 | no | Notes for why this bin on record 2. |
| Task 3 | Bin 3 | yes | Notes for why this bin on record 3. |

Read the first row as a real entry a person in Lagos would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many bins rows exist.
3. Open **Bins**.
4. Create a row. Start with **Task**.
5. Fill Bin, Pinned, Why this bin.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Binboard does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on task organizer.

## Later

- Export the `binned_tasks` table when a person asks for their own copy.
- Remind Lagos users the day before a dated **Bin** falls due.
- Let two people share one Binboard login without overwriting each other's last edit.
- Add a quiet weekly email that lists open bins rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

