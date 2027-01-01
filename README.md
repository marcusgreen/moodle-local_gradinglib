# Grading library (local_gradinglib)

Shared code for Moodle's advanced grading methods (`gradingform_*` plugins). It has no screens of its own and does nothing
by itself: install it because a grading method needs it.

- **Requires:** Moodle 5.1 or later
- **Installed in:** `public/local/gradinglib`
- **Maturity:** alpha. Names may still change

## What it has

| Part | What it does |
|---|---|
| `criteria_repository` | Loads, saves and deletes the criteria of a grading form, with or without levels |
| `definition_diff`, `change_summary`, `change_level` | Find what changed in a form, and whether existing grades need regrading |
| `filling_repository` | Loads, saves, copies and deletes markings |
| `grade_calculator` | The interface for calculating a grade |
| `local_gradinglib/popout` | Adds a maximise button and a resize grip to the popped-out grading form in an assignment |
| `local_gradinglib/repository`, `renderTexts()` | Shows Markdown texts as they will look, through the web service `local_gradinglib_render_text` |

The classes are in the namespace `local_gradinglib`. Each grading method keeps its own database tables, and passes their
names in.

## Who uses it

- A fork of core's marking guide, not released yet
- [Matrix](https://github.com/marcusgreen/moodle-gradingform_matrix), `gradingform_matrix`, still has its own copies of this
  code and is to switch next

## Using it in a grading method

In `version.php`:

```php
$plugin->dependencies = ['local_gradinglib' => 2026123100];
```

In the controller, name your tables and fields once:

```php
protected function criteria_repository(): \local_gradinglib\criteria_repository {
    return new \local_gradinglib\criteria_repository(
        'gradingform_example_criteria',
        null, // Or the table with the levels.
        ['sortorder', 'description', 'descriptionformat', 'maxscore'],
        gradefields: ['maxscore'], // Changing one of these asks for regrading.
    );
}
```

Then compare and save, inside a database transaction:

```php
$summary = $this->criteria_repository()->diff()->compare($current, $currentcriteria, $new, $newcriteria, $usermodified);
$this->criteria_repository()->save($definitionid, $newcriteria, $currentcriteria);
return $summary->level()->value;
```

In the JavaScript of the grading form:

```js
import * as Popout from 'local_gradinglib/popout';

Popout.watch(root);
```

## License

GNU GPL v3 or later
