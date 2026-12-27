# Bug log

## GNEWS-BUG-001 - Saving a key sent the whole key back - 2026-12-26
- Symptom: the answer to a save carried the full GNews key, and the page put it into its masked field.
- Impact: security. The key could be read from the browser of the administrator who had just saved it. The page itself, when opened, held only the mask.
- Root cause: the save answered with the value it was sent.
- Fix: 2.0.9. The answer and the page hold only the last four characters.
- Guard: `SettingsKeyTest::test_a_saved_key_never_comes_back` and `test_no_page_contains_the_whole_key`.
- Since 2.1.0: Core's key field saves the key and answers with its mask, so the key no longer passes through this package and the code with this bug is gone. The same tests hold it for the new page.
