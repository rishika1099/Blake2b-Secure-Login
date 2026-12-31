#!/usr/bin/env bash
# Exercises the running site (start it with ./run.sh first).
set -uo pipefail
URL="${URL:-http://localhost:8000}"
JAR="$(mktemp)"
trap 'rm -f "$JAR"' EXIT
FAILED=0
USER="user$RANDOM$RANDOM"
INJECTION='a" or 1 -- '

post() { local page=$1; shift; curl -s -L -c "$JAR" -b "$JAR" "$URL/$page" "$@"; }
check() { # label, wanted text, page
    if grep -qF -- "$2" <<<"$3"; then echo "PASS $1"; else echo "FAIL $1"; FAILED=1; fi
}

check "register" "A new login has been created" \
    "$(post registration --data-urlencode "username=$USER" --data-urlencode "email=u@example.com" --data-urlencode "password=123456")"
check "duplicate username is refused" "already taken" \
    "$(post registration --data-urlencode "username=$USER" --data-urlencode "email=u@example.com" --data-urlencode "password=x")"
check "overlong username is refused" "too long" \
    "$(post registration --data-urlencode "username=$(printf 'x%.0s' {1..60})" --data-urlencode "email=u@example.com" --data-urlencode "password=x")"
for path in .localdb/ibdata1 sql/setup.sql tests/e2e.sh; do
    check "not served: $path" "40" "$(curl -s -o /dev/null -w '%{http_code}' "$URL/$path" | grep -E '^40[34]$')"
done
check "wrong password is refused" "incorrect" \
    "$(post login --data-urlencode "username=$USER" --data-urlencode "password=nope")"
for payload in "$INJECTION" "a' or 1 -- " "$USER' -- "; do
    check "secure login refuses: $payload" "incorrect" \
        "$(post login --data-urlencode "username=$payload" --data-urlencode "password=x")"
done
ATTEMPT="$(post login --data-urlencode "username=$INJECTION" --data-urlencode "password=123456")"
check "secure login shows the escaped query" 'a\&quot; or 1 -- </mark>' "$ATTEMPT"
check "secure login shows the hash, not the password" '65045b6bec753823053e8e754ce317d0</mark>' "$ATTEMPT"
check "secure login reports no users" "It returned 0 users" "$ATTEMPT"
check "correct password logs in" "You have logged in successfully" \
    "$(post login --data-urlencode "username=$USER" --data-urlencode "password=123456")"
check "logout ends the session" "Registration</h1>" "$(post logout >/dev/null; post index)"

LEAK="$(post bad-inj.php --data-urlencode "username=$INJECTION" --data-urlencode "password=x")"
for row in "alice 789456123" "bob qwerty" "carol asdf" "admin 123456" "tom happy" "john isaa12"; do
    check "injection leaks: $row" "<td>${row% *}</td><td>${row#* }</td>" "$LEAK"
done

# The injection must not reach beyond baddb.
inject() { post bad-inj.php --data-urlencode "username=a\" $1 -- " --data-urlencode "password=x"; }
check "injection cannot read the secure site's users" "denied" "$(inject 'union select id, username, email, password from security.users')"
check "injection cannot read database accounts" "denied" "$(inject 'union select 1, user, 3, password from mysql.user')"
check "injection cannot read server files" "<td>blocked</td>" "$(inject "union select 1, coalesce(load_file('/etc/passwd'), 'blocked'), 3, 4")"
check "injection cannot stall the server" "interrupted" "$(inject 'or sleep(20)')"
check "favicon is served as an SVG image" "200 image/svg+xml" "$(curl -s -o /dev/null -w '%{http_code} %{content_type}' "$URL/favicon.svg")"
check "registration warns against real passwords" "use your real email or password" "$(curl -s "$URL/registration.php")"
HOME_PAGE="$(post '')"
check "home page" "One leaks every password" "$HOME_PAGE"
check "home page explains SQL injection" "What is SQL injection?" "$HOME_PAGE"
check "home page shows the real hash of happy" "6acf06ced65f58f4d386cb2680a173f6b93e6fb7e3ce06c30e90873a91a1b681" "$HOME_PAGE"
check "home page compares both protections" "Escaping keeps attackers out" "$HOME_PAGE"
check "home page explains BLAKE2b" "What is BLAKE2b?" "$HOME_PAGE"
exit $FAILED
