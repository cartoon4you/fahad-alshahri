CMS PROJECT – VERCEL DEPLOYMENT PACKAGE

IMPORTANT COMPATIBILITY NOTICE
This project is PHP + MySQL. Vercel does not provide an official PHP runtime.
This package uses the community vercel-php runtime (0.9.0). The community runtime repository was archived on October 29, 2026, so this is a best-effort compatibility route, not a Vercel-supported production setup. Vercel's current guidance recommends deploying PHP with a container runtime for new projects.
The database must be hosted separately; Vercel does not provide MySQL.

WHAT IS INCLUDED
- Original CMS PHP pages, CSS, JavaScript, fonts and images.
- vercel.json and api/dispatch.php to route PHP requests.
- includes/db.php reads database credentials from environment variables.
- database.sql creates the tables used by this code.

DATABASE
Import database.sql into an external MySQL-compatible database that allows connections from your deployment.
Then configure these environment variables in Vercel Project Settings > Environment Variables:
DB_HOST = database hostname
DB_USER = database username
DB_PASS = database password
DB_NAME = database name
Do not put database credentials in source code or commit them.

DEPLOY
1. Extract this ZIP.
2. Import the extracted project into a GitHub repository.
3. In Vercel, choose Add New > Project and import that repository.
4. Framework Preset: Other. Leave Root Directory empty (project root).
5. Deploy.
6. Add DB_HOST, DB_USER, DB_PASS, DB_NAME in Settings > Environment Variables, then redeploy.
7. Visit the deployment URL.

IMPORTANT LIMITATIONS
- This ZIP does not include your database records; database.sql creates an empty schema.
- Vercel serverless functions have an ephemeral/read-only filesystem except temporary storage. Uploading post images to the local images folder will not persist reliably. To retain uploaded images, configure external object storage and update the upload code.
- The community PHP runtime is archived and may stop working with future Vercel platform changes.
- The original CMS does not include administrator authentication. Do not expose /admin publicly with real content until authentication is added.
- Vercel Hobby plans and external database providers may have limits or network restrictions.
- For a dependable PHP/MySQL deployment, use a PHP host such as InfinityFree or a Docker-based PHP host instead.

LOCAL TEST
This project requires PHP with mysqli. Set DB_* environment variables before testing.
