# 💘 FLAMES — Cupid's Love Calculator

A romantic, animated web app that calculates the relationship between two people using the classic **FLAMES** game.  
Built with **PHP · AngularJS · MySQL · HTML · CSS · JavaScript** — Blue & Pink Cupid theme.

---

## What is FLAMES?

FLAMES is a classic love-compatibility game. Enter two names and the algorithm crosses out common letters, counts what remains, and eliminates letters one by one until only one survives:

| Letter | Meaning |
|--------|---------|
| **F** | Friends |
| **L** | Love |
| **A** | Affection |
| **M** | Marriage |
| **E** | Enemies |
| **S** | Siblings |

---

## Features

- Animated suspense sequence — form slides out, magic screen plays, letters eliminate one by one
- Hide / show name toggle (eye icon) for privacy while typing
- Blue & Pink Cupid theme with floating hearts
- All results saved to MySQL database
- DevTools & inspect protection
- Fully responsive (mobile friendly)

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Frontend | HTML5, CSS3, AngularJS 1.8 |
| Backend | PHP 8+ |
| Database | MySQL / MariaDB |
| Fonts | Google Fonts (Dancing Script, Poppins) |
| Icons | Font Awesome 6 |

---

## Local Setup (XAMPP)

### 1. Clone the repo
```bash
git clone https://github.com/YOUR_USERNAME/flames.git
cd flames
```

### 2. Copy config and fill credentials
```bash
cp config.example.json config.json
```
Edit `config.json`:
```json
{
    "db_host": "localhost",
    "db_name": "flames_db",
    "db_user": "root",
    "db_pass": ""
}
```

### 3. Import the database
```bash
mysql -u root -p < database.sql
```
Or open **phpMyAdmin** → Import → select `database.sql`.

### 4. Place files in XAMPP
Copy the project folder to:
```
C:\xampp\htdocs\flames\
```

### 5. Run
Open your browser at:
```
http://localhost/flames/
```

---

## Free Hosting on InfinityFree (Step by Step)

### Step 1 — Create a free account
- Go to [infinityfree.com](https://infinityfree.com)
- Sign up and create a hosting account
- Choose a free subdomain e.g. `yourname.infinityfreeapp.com`

### Step 2 — Create a MySQL database
- Open **VistaPanel** (InfinityFree control panel)
- Go to **MySQL Databases** → Create a new database
- Note down:
  - MySQL Host (e.g. `sql212.infinityfree.com`)
  - Database Name (e.g. `if0_XXXXX_flames`)
  - Username (e.g. `if0_XXXXX`)
  - Password (you set this)

### Step 3 — Import the schema
- In VistaPanel go to **phpMyAdmin**
- Select your database → **Import** tab
- Upload `database.sql` → click **Go**

### Step 4 — Update config.json
Fill in the credentials from Step 2:
```json
{
    "db_host": "sql212.infinityfree.com",
    "db_name": "if0_XXXXX_flames",
    "db_user": "if0_XXXXX",
    "db_pass": "your_password"
}
```

### Step 5 — Upload via FTP (FileZilla)
- Download [FileZilla](https://filezilla-project.org/) (free)
- In VistaPanel → **FTP Accounts** → note your FTP host, username, password
- Connect in FileZilla and navigate to `/htdocs/`
- Upload these files:

| Upload | Skip |
|--------|------|
| `index.php` | `.git/` |
| `api.php` | `.claude/` |
| `db_config.php` | `setup_db.php` |
| `config.json` | `config.example.json` |
| `.htaccess` | `README.md` |
| `database.sql` (optional) | |

### Step 6 — Go live
Visit your site:
```
https://yourname.infinityfreeapp.com
```

---

## File Structure

```
flames/
├── index.php            # Main app (AngularJS + HTML + CSS)
├── api.php              # REST API (save / history / delete)
├── db_config.php        # Reads credentials from config.json
├── database.sql         # Database schema — run once
├── config.json          # Real credentials (gitignored)
├── config.example.json  # Template — safe to share
├── .htaccess            # Blocks browser access to config files
└── .gitignore           # Keeps config.json out of git
```

---

## Security

- `config.json` is in `.gitignore` — credentials are never committed
- `.htaccess` blocks direct browser access to `config.json` and `db_config.php`
- DevTools keyboard shortcuts (F12, Ctrl+Shift+I, Ctrl+U) are disabled
- Right-click context menu is disabled
- Text selection is disabled site-wide

---

## License

MIT — free to use, modify, and share.
