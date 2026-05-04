# Issue intake

Small Laravel app: log issues, auto-fill a short summary + suggested next step (rules by default, OpenAI optional), run escalation flags, ship a Blade UI and a JSON API.

**What you get:** create/update with title, description, priority, category, status, optional due date. List filters on `status`, `category`, `priority` (AND together; **exact** match; under SQLite **category is case-sensitive** — `Billing` ≠ `billing`). Newest first on the list. After each write, `IssueSummaryService` updates `summary`, `suggested_next_action`, `is_escalated`, `escalation_reason` (same code path as the seeder).

## Stack

| | |
|--|--|
| Laravel | 12 |
| PHP | 8.2+ |
| DB | SQLite file |
| UI | Blade + inline CSS on the issue pages |
| Tests | `php artisan test` |

SQLite keeps the demo self-contained (PHP + Composer + one file). For heavy concurrent writes you’d swap DB; Eloquent/migrations stay the same.

## Where things live

Controllers stay thin: `IssueController` (web), `Api\IssueController`, form requests for validation, then `IssueSummaryService::syncForIssue()`. That picks OpenAI when configured, otherwise `RulesBasedIssueSummarizer`. `OpenAiIssueSummarizer` returns `null` on any failure so saves never depend on the network. `EscalationEvaluator` is plain PHP (no HTTP/DB). `App\Http\Responses\ApiJson` shapes API JSON; `bootstrap/app.php` turns missing `Issue` on API routes into the same 404 envelope.

Handy paths: `app/Models/Issue.php`, `app/Services/*`, `app/Http/Requests/*`, `routes/web.php`, `routes/api.php`, `database/seeders/IssueSeeder.php`, `tests/Feature/*`, `tests/Unit/*`.

## API

Base: `/api` (e.g. `http://127.0.0.1:8000/api/issues`).

| Method | Path | Notes |
|--------|------|--------|
| GET | `/api/issues` | Optional query: `status`, `category`, `priority`. Ordered by `created_at` desc. Whole set, no pagination (fine for a demo). |
| POST | `/api/issues` | 201 on success |
| GET | `/api/issues/{id}` | 404 JSON if missing |
| PATCH | `/api/issues/{id}` | Partial update, 200 |

**Envelope:** success → `{ "success": true, "data": …, "message": "…" }` (`message` sometimes omitted). 422 → `success: false`, `message`, `errors`, `data: null`. Issue 404 → `message: "Issue not found."` etc.

## Quick start

From `issue-intake` (needs PHP 8.2+ and Composer; first `composer install` needs network):

1. `composer install`
2. `cp .env.example .env` — Windows: `copy .env.example .env`
3. `php artisan key:generate`
4. `DB_CONNECTION=sqlite` in `.env` (matches example)
5. Create DB file: `touch database/database.sqlite` or PowerShell `New-Item -ItemType File -Path database/database.sqlite -Force`
6. `php artisan migrate:fresh --seed` (8 sample rows; each runs `syncForIssue` like a real create)
7. `php artisan test` (recommended)
8. `php artisan serve` → http://127.0.0.1:8000 (redirects to the issue list)

Day-to-day: `php artisan migrate`. Reseed only: `php artisan db:seed`.

PHPUnit uses in-memory SQLite; `phpunit.xml` clears AI env so tests stay on the rules path unless you override.

## Curl examples

```bash
curl -s -H "Accept: application/json" "http://127.0.0.1:8000/api/issues?status=open&priority=medium"
```

```bash
curl -s -X POST http://127.0.0.1:8000/api/issues \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d "{\"title\":\"VPN flake\",\"description\":\"Users report disconnects every hour during calls.\",\"priority\":\"high\",\"category\":\"Network\",\"status\":\"open\"}"
```

```bash
curl -s -H "Accept: application/json" http://127.0.0.1:8000/api/issues/1
```

```bash
curl -s -X PATCH http://127.0.0.1:8000/api/issues/1 \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d "{\"status\":\"in_progress\"}"
```

## Validation

**Create:** `title` required max 255; `description` required 10–10000 chars; `priority` one of low/medium/high/urgent; `category` required max 100; `status` optional (defaults to `open` before rules run) — open / in_progress / resolved / closed; `due_at` optional date.

**Update:** same field rules but all `sometimes`; `due_at` can be null.

Web shows session/field errors; API uses the JSON envelope above.

## Rules + optional OpenAI

Rules look at title + description (first keyword hit: login/password/access, payment/invoice/billing, server/down/500/error). Else a line per status. High/urgent prepends an SLA-style nudge.

OpenAI: set `AI_PROVIDER=openai` and `OPENAI_API_KEY` (see `.env.example` / `config/services.php`). Provider empty/none/off, wrong provider, or missing key → rules only. HTTP/parse errors: log + rules; row still saves.

## Escalation

`EscalationEvaluator`: **urgent** always; **high** only while **open**; **open** with **due_at** in the past. Multiple hits join with `"; "`. Matches the usual “flag overdue / hot queue” idea without escalating resolved tickets.

| Case | Escalated? |
|------|------------|
| priority urgent | yes |
| high + open | yes |
| open + past due_at | yes |
| otherwise | no (`escalation_reason` null unless something matched) |

## Later if this grew

Auth/tenancy, queued LLM jobs with retries, better logging/metrics around fallbacks, Dusk for the Blade flows, paginated API contract + OpenAPI.

## License

Assessment/demo code on our side; Laravel is [MIT](https://opensource.org/licenses/MIT).
