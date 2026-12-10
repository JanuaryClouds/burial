# Frontend version label

The footer identifies the code version with the single tracked value `app.version` in `config/app.php`. Read it with Laravel configuration. Do not calculate it from the current date at runtime, execute Git on the host, or add a second version source.

The user manages version branches. Before finalizing a system update, inspect the current branch and keep the stored label aligned with the user-designated version branch. Do not rename or create version branches on the user's behalf. If the current branch is a task branch or the intended version is unclear, ask for the version label rather than inventing one. Multiple edits, fixes, formatting passes and test reruns within one update do not each require a new label.

Use `<stage>-<ISO-week-year>w<two-digit-ISO-week><optional-letter>`, for example `beta-2026w50`. Stages include `alpha`, `beta`, and `pre-release`; the user chooses the stage. Use Asia/Manila for dating an update and pair the ISO week with its ISO week-year at year boundaries.

The first update in a week has no suffix. Subsequent updates in the same week use lowercase alphabetical suffixes: `beta-2026w50`, `beta-2026w50a`, `beta-2026w50b`. The first update in the next week resets to `beta-2026w51`. If `z` is exhausted, ask the user for the next naming convention; do not wrap to an existing label. Branch naming remains the user's responsibility and the footer displays the designated version.

The initial label for this change is `beta-2026w50`, as explicitly chosen by the user. Apply this rule to future updates; do not bump once per commit or merely because time passes. Follow the reviewed deployment process for refreshing any cached configuration.
