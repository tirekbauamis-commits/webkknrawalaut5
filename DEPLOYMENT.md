# GitHub Pages + Supabase

GitHub Pages hosts the static website at `https://tirekbauamis-commits.github.io/webkknrawalaut5/`. Supabase provides the shared database, admin sign-in, and photo storage. The `*.github.io` address is a free subdomain; no custom domain purchase is needed.

## One-time Supabase setup

1. Create a Supabase account and a project on the Free plan.
2. In **SQL Editor**, run `supabase/setup.sql` once.
3. In **Authentication → Users**, create the admin user with an email and strong password. Disable public sign-ups in Auth settings so visitors cannot create accounts.
4. In SQL Editor, add that account to the site-admin allowlist (replace the email):

   ```sql
   insert into public.site_admins (user_id)
   select id from auth.users where email = 'admin@example.com'
   on conflict (user_id) do nothing;
   ```

5. In Supabase project settings, copy the **Project URL** and the **publishable/anon key**. Never use or publish the `service_role` key.
6. In the GitHub repository, open **Settings → Secrets and variables → Actions → New repository secret**. Add:
   - `VITE_SUPABASE_URL` = Project URL
   - `VITE_SUPABASE_ANON_KEY` = publishable/anon key
7. Open **Actions**, run **Publish GitHub Pages** with **Run workflow**, or push a commit to `main` to rebuild and publish.
8. Open the Pages URL and use **Kelola jurnal** with the admin email and password from step 3.

The SQL policies allow public reads, while only users listed in `site_admins` may edit members, activities, or upload media. Uploaded files go to the public `site-media` bucket; never place private documents there.

## GitHub files

Commit `.github/`, `src/`, `public/`, `supabase/`, `database/`, `api/`, `uploads/.gitkeep`, `.htaccess`, the HTML/PHP entry files, `package.json`, `package-lock.json`, `vite.config.js`, `.gitignore`, and documentation. The old PHP API is retained for local Laragon work but GitHub Pages does not execute it.

Do not commit `.env`, `api/admin-config.local.php`, Supabase service-role keys, passwords, `node_modules/`, `dist/`, logs, or locally uploaded photos. GitHub Actions builds `dist/` and embeds only the public Supabase URL and publishable key from repository secrets.

## Local development

Copy `.env.example` to `.env.local` and use your Supabase Project URL and publishable/anon key. Keep `.env.local` private. Start the frontend with `npm.cmd run dev`. Local PHP endpoints in `api/` are not used by this Supabase frontend.

## Free plan limits

Supabase Free currently includes 500 MB database, 1 GB file storage, and up to two free projects. Free projects with too little activity can pause after a week; resume them from Supabase Dashboard. Check current quotas before adding many large photos.
