# DBdumper
Database dumper - Single‑file PHP script – no dependencies, just upload and run.


# MySQL Database Dumper (PHP)

A simple, self-contained PHP tool to dump any MySQL/MariaDB database to a downloadable `.txt` (SQL) file.  
No external dependencies – just upload and run.

## ⚠️ Disclaimer

**Author:** Aymen Lahmer  
**I am not responsible for any unauthorized, illegal, or malicious use of this code.**  
This tool is provided for educational purposes and for legitimate database administration (backups, migrations, debugging) on servers you own or have explicit permission to access. The user assumes all liability for how this script is deployed and used.

## ✨ Features

- Web‑based form – enter database credentials and generate a dump with one click.
- Produces standard SQL `CREATE TABLE` + `INSERT` statements.
- Output is a plain text file (rename to `.sql` for imports).
- Works with MySQL, MariaDB, and compatible databases.
- Can be deployed on shared hosting, VPS, Cloudways, or any PHP environment.

## 🛠️ Installation

### Method 1: Direct upload

1. Copy the code from `dump_database.php` (see the script file in this repo).
2. Upload the file to your web server (e.g., `public_html/`).
3. Access it via browser: `https://yourdomain.com/dump_database.php`

### Method 2: Linux terminal (base64 one-liner)

SSH into your server and run:

```bash
echo 'base64 encoded php file' | base64 -d > dump_database.php
