# Hostinger deployment

The GitHub Actions workflow deploys `main` to `rajin.deshmaya.com`. It does not run seeders and
never uploads or replaces the SQLite database on routine deployments.

## One-time Hostinger setup

1. In hPanel, enable SSH and note the externally reachable SSH host/IP and port. The shell prompt
   name `sg-nme-web1515` did not resolve from the GitHub/local deployment environment; use the
   SSH host shown in hPanel instead.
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
   .\scripts\upload-hostinger-sqlite.ps1 -SshHost <hPanel-SSH-host> -SshPort <hPanel-SSH-port>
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
  pending migrations. It never runs `db:seed`, `migrate:fresh`, or a database restore.
- If an existing Hostinger database or upload directory is present, inspect and back it up before
  deployment. The one-time SQLite uploader intentionally stops if its destination already exists.

## SSH access status

A read-only SSH attempt to the externally reachable Hostinger endpoint provided for `u211110523`
reached the SSH server, but public-key/password authentication was denied. GitHub Actions secret
values cannot be read back for comparison; verify that the public key matching `SSH_PRIVATE_KEY`
is authorized in hPanel, and keep the secret private. Do not paste a private key or password into
chat.
