# Full Project Review — Faisal Sir Academy

**Role:** Principal Engineer review · **Repo:** `totanim1999-cmd/faisal_sir_academy` · **Branch:** `arena/6bdd8516-faisal-sir-academy` (1 commit, clean tree)
**Stack:** Laravel 12 · PHP 8.2+ · Blade + Alpine.js + Tailwind 4 (Vite) · SQLite/MySQL · maatwebsite/excel · dompdf · BulkSMS BD

**Scope reviewed:** routes, all 25 controllers, 30 models, 53 migrations, seeders, services/support classes, key Blade views, config, composer/package manifests, git hygiene.

---

## 1. Executive verdict

This is a **solid, well-structured small-to-medium SaaS/LMS build** — clearly written by someone who knows Laravel conventions. Route organization, validation coverage, eager loading, ownership checks on order pages, and the dual-guard admin auth are all above the typical quality bar for a project this size (~7.5k LOC PHP, 5.7k LOC Blade, 60 views).

However, it is **not production-ready as-is**. There are 2 genuine security holes (one data leak, one credential exposure), zero rate limiting on SMS-burning endpoints, a broken default-database migration path, and several correctness bugs in money/enrollment logic that will generate support tickets on day one. I'd estimate **3–5 days of focused work** to reach a shippable state.

**Grade: B− for craft, C for production readiness.**

---

## 2. What's done well ✅

| Area | Evidence |
|---|---|
| **Separate admin auth guard** | `admins` table + `auth:admin` group + `redirectGuestsTo()` correctly splits `/admin/*` (`bootstrap/app.php:12`, `config/auth.php`) — admins are never `users` rows. Correct decision. |
| **Session fixation / CSRF hygiene** | `session()->regenerate()` on both logins, `invalidate()+regenerateToken()` on logouts, `@csrf` on forms, no CSRF exemptions. |
| **XSS discipline** | Only one `{!! !!}` in the whole app — `blog-show.blade.php:34` — and it correctly does `nl2br(e($post->body))`. Everything else is escaped. |
| **Authorization on money pages** | `CheckoutController::success` does `abort_unless($order->user_id === $request->user()->id, 403)`; lesson/exam gating via `isEnrolledBy()`; lesson↔course cross-check `abort_unless($lesson->module->course_id === $course->id, 404)`. |
| **Schema forethought** | `enrollments` and `exam_submissions` both have composite `unique()` constraints; FKs with proper `cascadeOnDelete`/`nullOnDelete`; `orders` snapshot `title`+`price` into `order_items` so price changes don't rewrite history. |
| **Eager loading** | Home page `Course::with(['category','activeCoupon'])`, `withCount('courses')` on mentors, `with('items.course')` — no obvious N+1 in hot paths. |
| **Coupon math re-validated server-side** at checkout (`couponFromSession` + `eligibleSubtotal`), not trusted from the client. |
| **Git hygiene** | `.env` ignored, lockfiles committed, no vendor/node_modules/storage junk, 2 MB `.git`. |
| **DX touches** | `composer setup` one-shot script, `composer dev` with concurrently (server+queue+logs+vite), Pint, Pail. Nice. |

---

## 3. Critical & high-priority issues 🔴

### C-1. Order history data leak (IDOR) — `StudentDashboardController.php:99`
```php
$orders = Order::where('user_id', $user->id)
    ->orWhere('email', $user->email);   // ← if $user->email is null…
```
`users.email` was made **nullable** (`2026_09_19_010000_...`), and Laravel compiles `where('email', null)` into **`email IS NULL`**. So any phone-registered user who left email blank sees **every order in the system with a null email** — other students' names, guardians, phones, institutions, transaction IDs. This is a reportable data breach under Bangladesh's Digital Security Act / global privacy norms.

**Fix:** group the OR and guard null:
```php
Order::where(function ($q) use ($user) {
    $q->where('user_id', $user->id)
      ->when($user->email, fn ($q) => $q->orWhere('email', $user->email));
})
```
Also: this intent (show guest-era orders) is obsolete — checkout now requires auth. **Delete the `orWhere` entirely.**

### C-2. Hardcoded admin credentials in git — `database/seeders/AdminSeeder.php:14`
```php
'email' => 'admin@faisalsiracademy.com',
'password' => Hash::make('FsAdmin@2026'),
```
The password is in repo history forever. Anyone reading the repo owns the admin panel (payment settings, SMS API keys, student PII).

**Fix:** rotate the password **now**, move it to `env('ADMIN_SEED_PASSWORD')` and fail loudly if unset, or drop the seeder password and force a first-run reset flow.

### C-3. SMS API key sent over plaintext HTTP in a query string — `BulkSmsBdService.php:31`
```php
Http::timeout(10)->get('http://bulksmsbd.net/api/smsapi', ['api_key' => $settings->api_key, ...]);
```
Two problems in one line: **no TLS** (key + every OTP readable by any on-path observer) and **GET** (key lands in proxy/CDN/server access logs). Also the OTP text itself travels in the URL.

**Fix:** `Http::timeout(10)->post('https://bulksmsbd.net/api/smsapi', ...)` (verify endpoint supports POST+HTTPS — it does per their docs).

### C-4. Zero rate limiting anywhere 🔒
`grep throttle` across `app/`, `routes/`, `bootstrap/` returns **nothing**. Consequences:
- **SMS bombing:** `POST /register` and `/forgot-password` will happily send an SMS to *any* number, unlimited times, from one IP → you pay for it (real money) and your brand becomes a spam vector.
- **Credential brute force:** `POST /login` and `/admin/login` have no lockout.
- **Contact-form spam:** unlimited `contact_messages` rows.

**Fix (one line each):**
```php
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('/register', [...])->middleware('throttle:5,1');
Route::post('/forgot-password', [...])->middleware('throttle:5,1');
Route::post('/contact', [...])->middleware('throttle:6,1');
Route::post('/admin/login', [...])->middleware('throttle:5,1');
```
The `canResend()` 60-second cooldown is per-phone, not per-IP — it doesn't stop a distributed attacker or protect you from cost.

### C-5. Default database config cannot run migrations
`.env.example` ships `DB_CONNECTION=sqlite`, but `2026_09_17_181016_add_billing_fields_to_orders_table.php` runs:
```php
DB::statement('ALTER TABLE orders MODIFY email VARCHAR(255) NULL');  // MySQL-only syntax
```
On SQLite this throws a syntax error → `composer setup` fails on the documented default path. (It also silently breaks any dev on Postgres.)

**Fix:** use the schema builder — Laravel 11+ supports it natively:
```php
Schema::table('orders', fn (Blueprint $t) => $t->string('email')->nullable()->change());
```

### C-6. Merchant payment methods are dead ends
`PaymentSetting::availableMethods()` advertises `bkash_merchant`, `nagad_merchant`, `sslcommerz` with `'manual' => false` — but **there is no gateway integration anywhere** (grep confirms: zero API calls, zero callbacks/IPN). The checkout view renders *nothing* for non-manual methods (`checkout.blade.php:87` only shows the `@if ($method['manual'])` branch), and `CheckoutController::store` doesn't require a transaction ID for them. Result: a student picks SSLCommerz, clicks pay, gets an order in `pending` with **no payment ever taken**, and no instruction on what to do.

**Fix (pick one):** (a) hide non-integrated methods until the gateway exists; or (b) treat them as manual with instructions. Given your audience (bKash/Nagad Send Money works fine), (a)+(b) is the pragmatic answer this week.

---

## 4. Correctness bugs — will cause real tickets 🟠

### M-1. Profile phone update is unvalidated → 500s and OTP takeover path
`StudentDashboardController::updateProfile` validates `phone` as only `nullable|string|max:30`:
- No `unique:users,phone` → changing to an existing number throws an unhandled `QueryException` → **500 page**.
- No `regex:/^01[3-9]\d{8}$/` → any junk string.
- Phone is the **password-reset channel** (OTP goes to `users.phone`). Changing it with **no re-verification** lets an account holder point resets at a number they don't own — and since `resetPassword` does `User::where('phone', $phone)->first()` with no uniqueness tiebreak after duplicates, results become arbitrary.

**Fix:** `['nullable', 'regex:...', Rule::unique('users','phone')->ignore($user->id)]` + re-run OTP verification on change (or set `phone_verified_at = null` and block sensitive actions until re-verified).

### M-2. Exam time limit is client-side only
`duration_minutes` is enforced solely by Alpine (`take.blade.php:11-25`). `ExamController::submit` never checks elapsed time — a student opens DevTools, disables JS, or POSTs after the bell and still gets graded. Fine for low-stakes quizzes; unacceptable if certificates/results matter.

**Fix:** store `started_at` when `take` is first rendered (or on first submit attempt), reject/force-score when `now() > started_at + duration` (+30s grace).

### M-3. Exam question editing silently corrupts answers — `Admin/ExamController.php:save()`
```php
$options = array_values(array_filter($q['options'], fn ($o) => trim($o) !== ''));
if (empty($options) || $q['correct_option'] >= count($options)) { continue; }  // silently drops
```
Two bugs: (1) filtering empty options **shifts indices** without remapping `correct_option` — if an admin leaves option 2 blank and marks option 3 correct, the *wrong answer* becomes correct; (2) the `continue` **silently deletes** questions (then `whereNotIn(...)->delete()` removes them permanently) with no admin feedback.

**Fix:** validate `correct_option` against `count(options)` *before* filtering (reject with an error message), and never filter — require all options non-empty.

### M-4. Unpublished / already-owned courses can be purchased
`CartController::add` binds the course but never checks `is_published`, and nothing blocks adding a course you're **already enrolled in**. Students can pay twice for the same course (`Enrollment::firstOrCreate` dedupes the enrollment, but the money is gone).

**Fix:** `abort_unless($course->is_published, 404)` in `add`, and flash an error for `isEnrolledBy($request->user())`.

### M-5. Registration OTP page shows even when SMS fails
`AuthController::register` ignores `BulkSmsBdService::send()`'s return value (it returns `false` when unconfigured/failing) and redirects to the OTP screen regardless. The student waits 5 minutes for a code that was never sent. In dev the code is only in the log.

**Fix:** check the return; on failure redirect back with "SMS পাঠানো যায়নি, অনুগ্রহ করে আবার চেষ্টা করুন" (and log the OTP clearly in `local` only).

### M-6. Exam double-submit race
`submit()` checks `submissionFor()` then `create()`s. The unique index saves the data, but the loser gets a raw **500 QueryException** instead of a redirect. Wrap in `try/catch (QueryException)` → redirect to result.

### M-7. Guest-order message is dead code
`OrderController::updateStatus` references guest checkout (`! $order->user_id` branch) but `routes/web.php:113` mandates auth-only checkout. Harmless, but it signals stale logic — decide whether guest checkout ever existed and delete accordingly.

---

## 5. Security hardening checklist 🟡

| # | Issue | Location | Severity |
|---|---|---|---|
| 1 | **Merchant secrets in plaintext DB** — `bkash_merchant_password`, `nagad_merchant_private_key`, `sslcommerz_store_password` are plain columns | `PaymentSetting.php` | High — add `'encrypted'` casts |
| 2 | Password policy `Password::min(6)` for students **and** admin | `AuthController`, `Admin/ProfileController` | Medium — use `Password::min(8)->letters()->numbers()` at minimum; admin ≥12 |
| 3 | OTP compare `!==` instead of `hash_equals()` | `verifyOtp`, `resetPassword` | Low — timing side channel on 6-digit code |
| 4 | No `guest` middleware on `/login`, `/register`, `/admin/login` | `routes/web.php` | Low — logged-in users can re-login (session regenerate covers the risk, but it's untidy) |
| 5 | Lesson PDFs on the **public disk** (`/storage/lesson-materials/...`) — direct URL = access, no enrollment check, shareable forever | `LessonMaterialController` | Medium — serve through an auth-checked route (stream from `local` disk) for paid content |
| 6 | `APP_DEBUG=true`, `LOG_LEVEL=debug` in `.env.example` | fine for example — but **verify production env is `false`** | Ops |
| 7 | No security headers (CSP, X-Frame-Options beyond defaults, HSTS) | `bootstrap/app.php` | Low — add via middleware |
| 8 | `PhoneVerification` / `PasswordResetOtp` rows never purged (delete only on success) + **no scheduler entry** in `routes/console.php` | table growth | Low — daily `purgeExpired()` command |

**Credit where due:** CSRF, session regeneration, mass-assignment (`$fillable` everywhere), parameterized queries, output escaping, and dual-guard auth are all correct — the fundamentals are in place; this list is hardening, not rescue.

---

## 6. Architecture & design notes 🔵

1. **Fat `save()` methods.** `Admin/CourseController::save()` (~140 lines) and `Admin/ExamController::save()` mix validation, slug generation, and multi-entity sync (delete-and-recreate for points/reviews, ID-aware sync for curriculum). This is the #1 place bugs will hide (see M-3). **Extract** `CourseSaver` / `ExamSaver` service classes with their own unit tests. The curriculum sync logic deserves a dedicated test matrix.

2. **`View::composer('*', ...)` fires `SiteSetting::current()` on every single view instance** — every partial, every component, a `SELECT` each time (plus `partials.header/footer` each pull `navCategories`). On a page with 15 partials that's ~15 identical queries/request. **Fix:** memoize in a singleton or `Cache::rememberForever('site_settings', ...)` invalidated on update. Same for `HomeContent::current()`.

3. **SMS is synchronous in the request path** (`Http::timeout(10)` inside `register`) — a slow SMS gateway = 10-second TTFB for every registration, and `QUEUE_CONNECTION=database` is configured but unused. **Queue it** (`SendOtpSms` job); you already ship the queue worker in `composer dev`.

4. **Checkout is "order-now, pay-later" by design** (manual Send Money + admin marks paid → auto-enrollment). That's a legitimate BD-market pattern and `updateStatus` handles enrollment correctly (firstOrCreate, order snapshot, status transition guard). Just be aware: **nothing verifies the transaction ID** — a student can enter any TrxID and get an `Enrollment` the moment an admin rubber-stamps it. Consider a quick "check TrxID in bKash statement" SOP, or at minimum log who approved which order (add `approved_by`/`approved_at` columns).

5. **Money as `unsignedInteger` (poisha)** — correct choice, no floats anywhere. 👏

6. **Route closures for 5 pages** (home, mentor, teachers, contact GET, login GET) — fine at this scale, but they're untestable and un-cacheable-by-name; migrating to controllers later is trivial.

7. **README is still the stock Laravel one.** For a real project: setup steps, admin URL, seeding, deployment (cPanel notes), env var table. Right now a new contributor learns nothing.

8. **`.user.ini` + root `.htaccess` committed** — fine (documents your cPanel deployment), but the root rewrite-to-`public/` pattern deserves a README note about `storage:link` — see P1 below.

---

## 7. Testing & CI 🔴

`tests/Feature` and `tests/Unit` contain **only the two stock `ExampleTest`s**. For an app handling money, enrollment, and exams, that's the biggest long-term risk. Nothing here is protected against regression.

**Minimum viable suite (I'd write these first, ~1 day):**
1. Registration → OTP → account created; wrong/expired OTP rejected; 6th attempt blocked.
2. Login throttle (11th attempt → 429).
3. Checkout: coupon math (percent/fixed/course-scoped), empty cart redirect, guest blocked.
4. Admin marks order paid → enrollment rows created exactly once; `cancelled` → no enrollment.
5. **Authorization matrix:** user A cannot view user B's `/order/{number}`; non-enrolled user gets 403 on lesson/exam routes; student cannot hit any `/admin/*`.
6. Exam submit: scoring correctness, double-submit → redirect not 500, unpublished exam → 404.
7. M-1 regression: phone-registered user's order list never contains another user's order.

Plus: a GitHub Actions workflow (push → `composer install --no-interaction` → `php artisan test` → Pint --test). ~20 lines of YAML.

---

## 8. Performance notes (scale-appropriate)

Nothing here will fall over at your likely scale (hundreds of students), but:
- **Home page** runs ~8 queries with no caching (`Course`, `Category`, `HomeContent`, `HomeStat`, `Testimonial`, `Faq` + settings + nav categories per partial). Wrap in `Cache::remember('home', 600, ...)` — it's a marketing page, stale-by-10-min is fine.
- **`StudentDashboardController::ordersAndCourses`** loads *all* orders + full course curriculum trees unpaged. Paginate orders; the curriculum join is only needed on `dashboard.courses`.
- **Exports** (`->get()` on all submissions/students into Excel/PDF) are unbounded — add a row cap or chunking before an exam with 2k submissions takes down the PHP-FPM worker.
- **dompdf + Bengali:** verify your PDF exports actually render Bengali — dompdf's default DejaVu fonts have no Bengali glyphs (you'll get boxes). You'll likely need to register a font (Nikosh/Noto Sans Bengali) in `config/dompdf.php`. Test before relying on these for results day.

---

## 9. Prioritized action plan

### P0 — before any real student data lands (≈2 days)
1. Fix the **order-history leak** (C-1) — 5-minute fix, do it first.
2. **Rotate admin password**, de-hardcode seeder (C-2).
3. **HTTPS + POST** for SMS API (C-3).
4. Add **throttles** to login/register/forgot-password/admin-login/contact (C-4).
5. Fix the **SQLite-breaking migration** (C-5) so `composer setup` works out of the box.
6. **Hide non-integrated payment methods** (C-6) so nobody "pays" into a void.
7. Encrypted casts for payment gateway secrets (S-1).

### P1 — first week (≈2 days)
8. Profile phone validation + uniqueness + re-verification (M-1).
9. Cart: reject unpublished/already-owned courses (M-4).
10. Exam: server-side time enforcement + submit race handling (M-2, M-6).
11. Exam editor: stop silent question drops / index shift (M-3).
12. Check SMS send result in registration flow (M-5).
13. Add `php artisan storage:link` to `composer setup` — **uploads 404 without it** on a fresh deploy.
14. Cache `SiteSetting`/`HomeContent` (remove the `'*'` composer query storm).
15. Write the 7-test core suite (§7).

### P2 — next sprint
16. Queue SMS sends; purge expired OTP rows on a schedule.
17. Extract `CourseSaver`/`ExamSaver` services; test them.
18. Auth-gated streaming for lesson PDFs.
19. Real README + GitHub Actions CI.
20. Home-page caching; paginate dashboard orders; export row caps; verify Bengali PDF fonts.
21. `approved_by`/`approved_at` audit columns on orders.

---

## 10. Bottom line

The skeleton is genuinely good — clean separation of guards, disciplined validation, correct enrollment/snapshot semantics, careful escaping. You didn't misuse the framework anywhere structural. What separates this from production-grade is **the boring-but-critical layer**: rate limits, one null-vs-IS NULL bug, plaintext secrets, and a test suite to keep the fixes fixed.

Ship P0 this week, P1 before marketing drives traffic, and this is a credible product for the Bangladeshi coaching-market niche it's built for.
