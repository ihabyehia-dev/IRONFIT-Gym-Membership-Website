"""Check IRONFIT project files and PHP syntax without running MySQL."""
from pathlib import Path
import subprocess
import shutil
import sys

ROOT = Path(__file__).resolve().parents[1]
required = [
    "index.php", "classes.php", "class.php", "plans.php", "trainers.php",
    "register.php", "login.php", "dashboard.php", "booking.php", "membership.php",
    "contact.php", "admin/index.php", "includes/config.php", "includes/functions.php",
    "assets/css/style.css", "assets/css/premium.css", "assets/js/main.js",
    "assets/img/hero-photo.jpg", "database/ironfit.sql",
]
missing = [p for p in required if not (ROOT / p).is_file()]
if missing:
    print("Missing files:", ", ".join(missing))
    sys.exit(1)
print("OK: Required application files are present.")

sql = (ROOT / "database/ironfit.sql").read_text(encoding="utf-8")
for table in ("users", "categories", "trainers", "plans", "classes", "memberships", "bookings", "messages"):
    if "CREATE TABLE " + table not in sql:
        print("Missing SQL table:", table)
        sys.exit(1)
print("OK: All eight SQL table definitions are present.")

php = shutil.which("php")
if php:
    php_files = list(ROOT.rglob("*.php"))
    for file in php_files:
        result = subprocess.run([php, "-l", str(file)], capture_output=True, text=True)
        if result.returncode != 0:
            print("PHP syntax error:", file.relative_to(ROOT))
            print(result.stdout, result.stderr)
            sys.exit(1)
    print("OK:", len(php_files), "PHP files passed syntax checks.")
else:
    print("PHP is not installed on PATH; skipping PHP lint.")
print("Browser, signup and booking checks still require XAMPP and a running database.")
