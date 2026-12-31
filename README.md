# BLAKE2b Secure Login

One demo bank with two login pages: a "before" version that can be broken with SQL injection, and an "after" version that resists it and stores only hashed passwords. Built with PHP and MySQL as a group project for Information Security Analysis and Audit (CSE 3501) at VIT Vellore (Vellore Institute of Technology).

**Live demo:** https://blake2b-secure-login.onrender.com (sleeps when idle, so the first visit can be slow)

> `public/bad-inj.php` is vulnerable on purpose. It connects as a database user that can only read a table of made-up users, so an injection there cannot reach anything else.

![Home page](screenshots/home.jpg)

## The idea

**SQL injection** happens when a site pastes what you type directly into a database query. The vulnerable login builds this:

```sql
SELECT * FROM users WHERE username="<input>" AND password="<input>"
```

Entering `a" or 1 -- ` (with a space at the end) as the username turns it into:

```sql
SELECT * FROM users WHERE username="a" or 1 -- " AND password="..."
```

`or 1` is always true and `--` comments out the password check, so the database returns every user. Passwords there are plain text, so all of them leak.

**The secure site uses two separate defences:**

1. **Escaping** special characters, so input stays data and cannot change the query. This is what stops the injection: the same input becomes `username="a\" or 1 -- "`, and the database just looks for a user with that odd name.
2. **Hashing** passwords with BLAKE2b before storing them. This does not stop injection. It limits the damage if the database leaks some other way, because the table no longer contains the passwords themselves.

**BLAKE2b** is a fast cryptographic hash function: it turns any input into a fixed-size fingerprint that cannot be run backwards. At login, the submitted password is hashed the same way and the two fingerprints are compared. After you register, the site draws a neon rosette from your fingerprint, so you can see that a different password gives a completely different result.

| Before: the injection | Before: what it leaks | After: the same attack fails |
|---|---|---|
| ![Injection filled in](screenshots/injection.jpg) | ![Leaked users](screenshots/leak.jpg) | ![Attack blocked](screenshots/blocked.jpg) |

Both login pages show the query as you type, so you can run the same attack on each and see why only one fails.

## Run it

With PHP and MariaDB installed (`brew install php mariadb` on macOS):

```bash
./run.sh
```

Then open http://localhost:8000.

**With XAMPP:** copy this folder to `htdocs/blake2b`, import `sql/setup.sql` in phpMyAdmin, then open http://localhost/blake2b/public/.

**On Render:** `Dockerfile` and `render.yaml` run PHP, Apache and MariaDB in one container on the free plan. Data is wiped on every restart.

Every route resets the `security` and `baddb` databases.

## Files

| Path | Purpose |
|---|---|
| `public/` | Everything a browser can open |
| `public/home.php` | Home page linking both sites |
| `public/registration.php`, `login.php`, `index.php`, `logout.php` | Secure site |
| `public/bad-inj.php`, `bad-inj-show.php` | Vulnerable site |
| `includes/Blake2b.php` | BLAKE2b in plain PHP |
| `includes/db.php` | Connects each site as its own database user |
| `includes/rosette.php` | Draws the rosette from a fingerprint |
| `includes/header.php`, `footer.php`, `router.php` | Shared page layout, and the local server's routing |
| `sql/setup.sql` | Creates both databases with made-up users |
| `docker/`, `Dockerfile`, `render.yaml` | Hosting on Render |
| `tests/` | Hash and end-to-end tests |

## Tests

```bash
php tests/blake2b_test.php
```

```bash
./tests/e2e.sh
```

The first checks the hash against known answers. The second needs `./run.sh` running in another terminal, and checks registration, login, the injection on both sites, and that the injection cannot reach other data.

## Limitations

This is a course demo, not a template for real password storage:

- The stored value is `md5(blake2b(password))`, as in the original project. The MD5 step adds no security and shortens the hash to 128 bits.
- There is no salt, so two users with the same password get the same stored value.
- BLAKE2b is designed to be fast, which also makes guessing common passwords fast. Real sites should use PHP's `password_hash()` (bcrypt or Argon2).
- Prepared statements are safer than escaping by hand.

## Credits

`includes/Blake2b.php` is based on [deemru/Blake2b](https://github.com/deemru/Blake2b), used under the MIT license ([LICENSE-Blake2b.txt](includes/LICENSE-Blake2b.txt)).
