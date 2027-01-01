# Working on local_gradinglib

Guidance for AI coding assistants, and for people new to the code. Keep it short, and correct it when the code changes.

`README.md` says what the library has and how a grading method uses it.

## Rules

- **The library knows no grading method.** Methods depend on it, never the other way round. Pass in table names, fields and
  options. `tests/independence_test.php` fails if the code names a method. Tests may use the tables of core's methods.
- **Other plugins depend on the names and arguments of the public classes, JavaScript modules, CSS classes and web service.**
  Prefer adding an optional argument to changing one. Write every change that a method has to follow in `UPGRADING.md`, and
  raise the version.
- **Add something only when two grading methods use it.** Until then it belongs in the method.
  `method_settings` is an exception: it makes up for something missing in core, which every method with settings runs into.
- **Settings belong to the method,** under its own name. Save one under `local_gradinglib` only if it applies to all methods.
- **Not every method has levels.** Code must work when a criterion has none.
- **Never edit Moodle core.**
- **Validate on the server.** Ids come from the browser: `criteria_repository::save()` refuses those of another form.
- Table and field names must be constants in the calling plugin, never user input, as they go into SQL.

## Words

| Word | Meaning |
|---|---|
| definition | A grading form: its name, options and criteria. Core stores it in `grading_definitions` |
| criterion, level | A row of the form, and one of the choices in it, with a score |
| instance | One marking of one item with the form. Core stores it in `grading_instances` |
| filling | What was chosen and written for one criterion in an instance |
| `NEWID1` | Key of a criterion or level in the editor that isn't saved yet |

## Traps

- **The AI web services take the grading method from the namespace of the class that extends them,** and look for its
  `local\ai_form`. The tests of the methods cover them.
- **Text in `ai\form` that the AI or the browser sends is not safe.** Each method's `validate()` checks it, and `preview()`
  has to escape or format it, because the panel shows the result as HTML.
- **A field that isn't in the lists given to `criteria_repository` is not loaded, compared or saved,** and there is no error.
- **A changed field counts as a text change** unless it is named in `gradefields`.
- **The numbers in `change_level` are fixed.** Editors and regrade messages of the grading methods use them.
- **`method_settings` must do nothing once core loads the settings of grading methods** (MDL-65955), or pages appear twice.
- `save()` doesn't start a transaction. The caller does, as it saves the definition too.
- `filling_repository::save()` clears a field submitted as null, and keeps one that isn't submitted.

## Checks

From the Moodle root, the folder that contains `public/`:

```bash
P=public/local/gradinglib
vendor/bin/phpunit $P/tests --test-suffix _test.php
phpcs --standard=moodle --extensions=php $P
npx grunt amd stylelint --root=$P --max-lint-warnings=0
```

- The popout has no test here, as it needs a grading method. Run the Behat tests of the methods that use the library after a
  change to JavaScript or styles.
- Commit `amd/build/` with changes to `amd/src/`. Never edit the built files.
- CI runs on the oldest and newest supported Moodle, with PostgreSQL and MariaDB. Write SQL that works on both.
