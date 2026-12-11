# Run the Polish Abroad site in Laragon (Windows)

About 15 minutes. You need Laragon with Apache or Nginx, MySQL and PHP 8.1 or later, plus Git.
Tested on a fresh WordPress 7.1.5 with Elcomware Studio 0.5.1-rc.28.

## 1. Make an empty WordPress site

1. Start Laragon and click **Start All**.
2. **Menu → Quick app → WordPress**, name it `polishabroad`. Laragon creates the folder `C:\laragon\www\polishabroad` and a database.
3. Open http://polishabroad.test and finish the WordPress install. Use an admin username that is not `admin`.
4. In WordPress: **Settings → Permalinks → Post name → Save**.

## 2. Install Elcomware Studio rc.28

1. Get the installer ZIP `elcomware-studio-0.5.1-rc.28.zip`, either from the project files or by building it from `wordpress-studio` main with `python tools/build.py --output-dir dist-rc28`.
2. In WordPress: **Plugins → Add New → Upload Plugin**, choose the ZIP, then **Activate**.

## 3. Get the Polish Abroad scripts

Open **Menu → Terminal** in Laragon:

```
cd C:\laragon\www
git clone https://github.com/elcomware/polish-abroad.git polish-abroad-repo
cd polish-abroad-repo
git checkout studio-rebuild
```

(PR 1 is merged, so `main` has everything; you can skip the checkout line.)

## 4. Run the three setup steps

Laragon's terminal usually has WP-CLI. Check with `wp --info`. If it says "not recognized", download it once into the site folder:

```
cd C:\laragon\www\polishabroad
curl -L -o wp-cli.phar https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
```

and use `php wp-cli.phar` wherever the steps below say `wp`.

From the site folder:

```
cd C:\laragon\www\polishabroad
wp eval-file ..\polish-abroad-repo\studio-site\00-apply-harbour.php
wp eval-file ..\polish-abroad-repo\studio-site\01-languages.php
wp eval-file ..\polish-abroad-repo\studio-site\02-content.php
```

Each step prints one line:

- `Harbour: complete, created 17`
- `Languages: en, pl; default en`
- `Pages: 34; posts: 28; media: 44`

Or run `..\polish-abroad-repo\studio-site\setup-laragon.bat` from the site folder, which runs all three.

## Update an existing copy

If you already built the site in Laragon, you don't need to start again.

1. **Get the latest scripts.** In Laragon's terminal:
   ```
   cd C:\laragon\www\polish-abroad-repo
   git checkout main
   git pull
   ```
2. **Update the theme and Site Features to rc.28.** Studio will not overwrite installed packages, so update them directly. Use the two ZIPs from the project files (`elcomware-base-0.5.1-rc.28.zip` and `elcomware-site-features-0.5.1-rc.28.zip`; they are also inside the Studio ZIP under `elcomware-studio/bundles/`).
   - **Plugins → Add New → Upload Plugin**, choose `elcomware-site-features-0.5.1-rc.28.zip`, then click **Replace current with uploaded**.
   - **Appearance → Themes → Add New → Upload Theme**, choose `elcomware-base-0.5.1-rc.28.zip`, then click **Replace current with uploaded**.
3. **Re-apply the content.** Run only step 02. It updates pages, menus, header, footer, styles and media in place, and doesn't duplicate anything:
   ```
   cd C:\laragon\www\polishabroad
   wp eval-file ..\polish-abroad-repo\studio-site\02-content.php
   ```
   It prints `Pages: 34; posts: 28; media: 44`. (The 44 includes the hero film.)
4. Reload http://polishabroad.test with **Ctrl+F5**.

Don't run 00 or 01 again on an existing copy. 00 stops with "ecs_package_conflict" once the theme is newer than the Studio plugin, which is expected.

## 5. Look at it

- English: http://polishabroad.test/en/
- Polish: http://polishabroad.test/pl/
- Settings → Website launch shows the charity details. Analytics is off.

## Updating later

Run `git pull` in `polish-abroad-repo`, then run `02-content.php` again. It updates the pages, posts, media and CSS it created, without duplicating anything. Keep the Studio plugin installed while you use these scripts, because they build pages with Harbour's own helpers. Remove Studio only when the site is handed over.
