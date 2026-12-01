# Hostinger deployment

The GitHub Actions workflow deploys `main` to `rajin.deshmaya.com`. Routine deployments never run
seeders or upload/replace the SQLite database. An explicitly selected one-time workflow dispatch
can back up the production SQLite database and run only the flyer catalog seeder.

## One-time Hostinger setup

1. In hPanel, enable SSH and note the externally reachable SSH host/IP and port. Use the external
   host/IP in GitHub Actions; a local SSH alias only works on the machine where it is configured.
2. Add the public half of the deployment SSH key to this Hostinger account. Keep the private key
   only in GitHub Actions secrets.
3. Configure the GitHub Actions secrets:
   - `SSH_HOST`: the Hostinger SSH host/IP
   - `SSH_USER`: `u211110523`
   - `SSH_PORT`: the SSH port shown in hPanel
   - `SSH_PRIVATE_KEY`: the private key matching the authorized public key
   - `DEPLOY_PATH`: `/home/u211110523/domains/rajin.deshmaya.com/public_html`
4. Create `public_html/.env` on Hostinger. Start from `.env.example`, then set at least:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://rajin.deshmaya.com`
   - `APP_KEY` to a new production key (generate it once; do not reuse a development key)
   - `DB_CONNECTION=sqlite`
   - `DB_DATABASE=/home/u211110523/domains/rajin.deshmaya.com/.private/database.sqlite`
   - `DB_FOREIGN_KEYS=true`
5. From a trusted local machine with SSH access, transfer the current local database once:

   ```powershell
   .\scripts\upload-hostinger-sqlite.ps1 -SshHost <hPanel-SSH-host> -SshPort <hPanel-SSH-port> -SshIdentityFile "$env:USERPROFILE\.ssh\<private-key-file>"
   ```

   The script refuses to overwrite an existing database, stores the file outside `public_html`,
   and verifies the copy by SHA-256. Do not commit `database/database.sqlite` or upload it as a
   recurring workflow artifact.
6. Confirm the domain's document root is `public_html` and enable HTTPS in hPanel.
7. Merge the deployment PR into `main`. Subsequent pushes to `main` run the workflow automatically.

## Data-preservation behavior

- `.env`, `storage/`, `public/storage`, `public/uploads/`, and SQLite files are excluded from the
  code sync. Existing uploads are never deleted; newly versioned upload assets are copied only
  when the destination filename does not already exist.
- The remote script checks that the SQLite database exists outside `public_html`, then runs
  pending migrations. Routine deployments never run `db:seed`, `migrate:fresh`, or a database
  restore.
- Only for the approved flyer catalog rollout, manually dispatch the workflow on `main` with
  `seed_flyer_catalog` enabled. The script first creates a mode-600, integrity-checked SQLite
  backup beside the database, then applies migrations and runs only
  `Database\Seeders\FlyerProductsSeeder`. The input defaults to false; do not enable it for routine
  deployments. The seeder requires the `local-demo-store` vendor account and creates the four
  ghee/honey variants with zero stock.
- If an existing Hostinger database or upload directory is present, inspect and back it up before
  deployment. The one-time SQLite uploader intentionally stops if its destination already exists.

## SSH access status

SSH access from this machine succeeds with an explicitly selected local key. Hostinger PHP 8.5,
`pdo_sqlite`, and Composer are available. The local SQLite snapshot was SHA-256 verified at the
private destination, and `public_html/.env` was created with a fresh production key and mode 600.
The `.env` URL returned HTTP 403 after adding an access-denial rule. The application code is not
deployed until the PR is merged. GitHub Actions secret values cannot be read back; confirm
`SSH_PRIVATE_KEY` matches the locally verified key before merging. Never paste a private key or
password into chat.

The current `.env.example` contains placeholders only. Because earlier credential values were
committed in repository history, rotate/revoke them at the service where they were used; editing
the current file does not erase historical copies.
