# Uiflow Final deployment checks

Run `python3 tools/build_lrgs.py /path/to/new-release` from the repository root. Use a new destination outside the web root. Only the generated directory is intended for web deployment. Keep the adjacent SQL file and local credentials out of the web directory.

The build uses five separate `tbl_final_*` tables. Check the target database before importing anything. Never reimport the schema over an existing installation. Keep the PT2 and PT3 tables unchanged.

## Checks after deployment

1. Open Final from the portfolio. An anonymous request should reach the staff login page. Direct requests for configuration and files under core should return HTTP 403.
2. Confirm the production Turnstile widget uses the school hostname and the login action. A missing token must be rejected.
3. Check the server's UTC clock against a trusted clock. A wrong date can prevent PHP from validating the HTTPS certificates for both Turnstile and Gemini. Ask the server administrator to synchronize the clock before retesting. Keep TLS verification enabled.
4. Test both demo accounts through the login form. Confirm that only the administrator can open the dashboard. Verify filtered Excel exports and product thumbnails.
5. Compare the monthly totals and product rankings with the order details. Check both Gemini insights separately from the tables. A single month cannot establish a trend.
6. Sign out and check that protected pages redirect to login again.

## Optional Cloudflare Worker

The relay is off unless the production config defines RELAY_URL as the HTTPS Worker origin without a trailing slash. Keep LOCAL_TEST enabled only on loopback. Never upload the worker directory to the PHP site.

Deploy worker/wrangler.jsonc with three encrypted Worker secrets. TURNSTILE_SECRET and GEMINI_API_KEY are the course credentials. RELAY_KEY is the lowercase hexadecimal HMAC-SHA256 of the UTF-8 string uiflow-relay-v1 keyed by the course Turnstile secret. Rotate both related bindings together. Keep the model in the Worker consistent with the PHP config.

The browser sends only a Turnstile token or a signed summary to the Worker. PHP verifies the proof against a session challenge and the submitted token. Only the admin dashboard can sign sales requests. The browser supplies UTC for the short Worker request window. PHP checks the signed analysis against the current data before caching. The school's HTTP connection still exposes sessions and login data to network interception. Use isolated demo accounts only.

Run node worker/test.mjs and php worker/relay-test.php before publishing. Test both roles on the live site after switching the relay on.

## Invoice upgrade

For an existing Final installation, back up the five tables and pause writes. Run only the SQL from the Final upgrade comment to the end of the generated SQL file, once. Check for orphan references before applying the constraints. Compare order counts and invoice totals before resuming traffic with the new PHP release. MySQL DDL commits implicitly. Keep the backup for rollback. Earlier prices cannot be reconstructed, so the upgrade records catalogue prices at migration. A fresh installation uses the whole generated schema.
