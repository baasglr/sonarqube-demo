# ⚠️ SonarQube for IDE demo shop — INTENTIONALLY INSECURE

This project is **deliberately bad**. It exists only to show what SonarQube for IDE finds when it scans a
PHP / SQL / HTML / CSS / JavaScript project.

- **Never deploy it**, never expose it to a network, never reuse its code.
- All "secrets" are fake placeholder values.
- The dependencies in `package.json` and `composer.json` are **declared only**. Do **not** run
  `npm install` or `composer install`; nothing is needed for the demo to run.
- As a safety net, `src/config.php` refuses every request that does not come from `localhost`.

## Running it from PhpStorm

Requirements: PHP 8.x with the `pdo_sqlite` extension (included in most PHP builds, including Homebrew's `php`).

1. Open the `sonarqube-for-ide` folder in PhpStorm.
2. Choose the run configuration **Demo shop (PHP built-in server)** in the toolbar and press Run
   (it lives in `.run/`, PhpStorm picks it up automatically). Set a PHP interpreter if PhpStorm asks.
3. Open <http://localhost:8000>.

No PhpStorm? From a terminal in the project folder: `php -S localhost:8000`.

The SQLite database (`data/demo.sqlite`) is created automatically from `sql/schema.sql` on the first
request. Delete that file to reset the data. Demo login: `admin` / `admin`.

## What is planted where

### Vulnerabilities and security hotspots

| File | Issue |
|---|---|
| `src/config.php` | Hardcoded passwords, API key, AWS-style secret, JWT secret; `display_errors` on |
| `src/db.php` | SQL injection (string concatenation in `find_user`, `find_products`, `delete_order`), error message leak, `@` suppression |
| `src/login.php` | Weak hashing (`md5`, `sha1`), predictable token (`rand`), cookies without `Secure`/`HttpOnly`/`SameSite`, no session regeneration, open redirect, reflected XSS |
| `src/search.php` | Reflected XSS (`$_GET['q']`), stored XSS (product description), `PHP_SELF` XSS |
| `src/admin.php` | OS command injection (`shell_exec`), code injection (`eval`), path traversal, unrestricted file upload, `unserialize` of a cookie, `phpinfo()`, XXE, access control via query string |
| `public/js/app.js` | `eval`, string `setTimeout`, DOM XSS (`innerHTML`, `document.write`, jQuery `.html`), `postMessage` to `*`, message listener without origin check, `Math.random` token, token in `localStorage`, cookie without flags, hardcoded secrets |
| `public/js/cart.js` | Untrusted JSON merged with lodash `_.merge` (prototype pollution pattern) |
| `public/index.html` | Scripts and iframe over plain `http`, `target="_blank"` without `rel="noopener"`, password field with autocomplete on |
| `sql/schema.sql` | Plaintext credit card numbers, weak md5 password hashes, hardcoded admin account |

### Overcomplicated code (cognitive complexity, nesting, duplication)

| File | Issue |
|---|---|
| `src/OrderProcessor.php` | `Calc_Total`: huge cognitive complexity, 7+ levels of nesting, 8 parameters, copy-pasted branches, duplicate `if` condition, unreachable code, `return` in `finally`, unclosed file handle, `if (x) return true; else return false;` |
| `public/js/app.js` | `calculateShipping` with deep nesting, callback pyramid in `loadUser`, identical branches in `isAdmin` |
| `public/js/cart.js` | `addToCart` and `AddItemToCart` are near-identical copies |
| `src/search.php` | The same render loop is pasted twice |

### Convention / code-smell violations

| File | Issue |
|---|---|
| PHP files | Class name `order_processor`, method `Calc_Total`, `GetConfig`, mixed naming, unused variables/fields/parameters, magic numbers, `==` instead of `===`, empty `catch`, `TODO`/`FIXME`, commented-out code |
| `public/js/*.js` | `var`, `==`/`!=`, implicit global, `with`, assignment in condition, `NaN == NaN`, redeclared variable, `for...in` on array, `new Array()`, `console.log`, `debugger`, unreachable code |
| `public/index.html` | No doctype, no `lang`, no `<title>`, images without `alt`, layout table without headers, `<center>`/`<font>`/`<marquee>`, duplicate `id`, inputs without labels, inline handlers and styles |
| `public/css/style.css` | Duplicate selectors and properties, empty rules, `!important`, unknown property, invalid unit, invalid hex color, unknown pseudo-class, shorthand overriding longhand, misplaced `@import` |
| `sql/*.sql` | `SELECT *`, implicit joins, `= NULL`, `UPDATE`/`DELETE` without `WHERE`, `ORDER BY` ordinal, leading-wildcard `LIKE`, missing primary keys, reserved word as column, `REAL` for money |

### Vulnerable dependencies (declared only)

| Manifest | Package | Why |
|---|---|---|
| `package.json` | lodash 4.17.15 | Prototype pollution / command injection CVEs (e.g. CVE-2020-8203, CVE-2021-23337) |
| | jquery 3.4.1 | XSS in `htmlPrefilter` (CVE-2020-11022, CVE-2020-11023) |
| | minimist 1.2.0 | Prototype pollution (CVE-2020-7598, CVE-2021-44906) |
| | handlebars 4.5.1 | Prototype pollution / RCE in templates (CVE-2021-23369) |
| | axios 0.21.0 | SSRF (CVE-2020-28168), ReDoS (CVE-2021-3749) |
| | moment 2.29.1 | Path traversal (CVE-2022-24785), ReDoS (CVE-2022-31129) |
| | marked 0.3.6 | XSS / ReDoS in markdown parsing (several CVEs) |
| | node-fetch 2.6.0 | Header leak on redirect (CVE-2022-0235) |
| `composer.json` | phpmailer/phpmailer 5.2.18 | Remote code execution (CVE-2016-10033 and related) |
| | guzzlehttp/guzzle 6.5.0 | Cookie / header leak CVEs (CVE-2022-29248, CVE-2022-31042) |
| | twig/twig 1.38.0 | Sandbox bypass CVEs |
| | monolog/monolog 1.24.0 | Old, unsupported major version |

All of these are ordinary, well-known libraries that are simply outdated. None of them has an install script
or malicious behaviour, and they are never installed by this project anyway.

> **Note on dependency findings:** SonarQube for IDE on its own analyses your source code. Flagging
> vulnerable dependencies ("dependency risks") in the IDE requires connected mode to SonarQube Server or
> SonarQube Cloud with Advanced Security (SCA). Without that, you can show the same CVEs with
> `npm install --package-lock-only --ignore-scripts && npm audit` (writes only a lock file, installs and runs nothing).
