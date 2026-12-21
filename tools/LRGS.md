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
