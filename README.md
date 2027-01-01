# Grading library (local_gradinglib)

Shared code for Moodle's advanced grading methods (`gradingform_*` plugins). It does nothing by itself: install it
because a grading method needs it.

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
| `method_settings` | Puts the settings of each method that uses the library in Site administration |
| `local_gradinglib/popout` | Adds a maximise button and a resize grip to the popped-out grading form in an assignment |
| `text_formatter` | Turns a remark written in Markdown into safe HTML, or into plain text |
| `local_gradinglib/remarkpreview` | Shows a marker how a remark will look |
| `local_gradinglib/commentchooser` | Lets a marker insert a frequently used comment into a remark |
| `local_gradinglib/repository`, `renderTexts()` | Shows Markdown texts as they will look, through the web service `local_gradinglib_render_text` |

The classes are in the namespace `local_gradinglib`. Each grading method keeps its own database tables, and passes their
names in.

## Who uses it

- A fork of core's marking guide, not released yet
- [Matrix](https://github.com/marcusgreen/moodle-gradingform_matrix), `gradingform_matrix`

## Using it in a grading method

In `version.php`:

```php
$plugin->dependencies = ['local_gradinglib' => 2027010102];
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

### Frequently used comments

Comments have the same shape as criteria without levels, so `criteria_repository` can store them in a table of their own. On
the grading form, give the texts to the form as JSON and put a button beside each remark:

```html
<div id="myform" data-local_gradinglib-comments="{{commentsjson}}">
    <textarea id="remark-1"></textarea>
    {{> local_gradinglib/comment_button }}
</div>
```

`comment_button` needs `target`, the id of the textarea. Then:

```js
import * as CommentChooser from 'local_gradinglib/commentchooser';

CommentChooser.watch(root);
```

Comments are inserted as plain text, exactly as written. Put them on the page only for people who grade: nothing else hides
them from students.

### Markdown in remarks

`text_formatter::remark_html($remark, $context)` shows HTML as it was typed and keeps line breaks.
`remark_plain_text()` gives the same without formatting, for downloads. Save remarks with the format `FORMAT_MARKDOWN`.

For the hint and the **Preview** button, render `local_gradinglib/remark_preview` under each remark with `target`, the id of
the textarea, and `contextid`. Then call `watch(root)` of `local_gradinglib/remarkpreview`.

### Settings

Moodle doesn't load `settings.php` of grading methods
([MDL-65955](https://moodle.atlassian.net/browse/MDL-65955)). The library does it for every method that lists it as a
dependency, and shows the page under **Site administration > Grades > Grading methods**. Write `settings.php` as in any other
plugin, and give each setting the name of your method:

```php
$settings->add(new admin_setting_configcheckbox(
    'gradingform_example/colour',
    new lang_string('colour', 'gradingform_example'),
    new lang_string('colour_desc', 'gradingform_example'),
    1
));
```

Moodle saves the values under that name, so they belong to the method and go when it is uninstalled. To link to the page:

```php
$url = \local_gradinglib\method_settings::url('example');
```

If a later Moodle loads these files itself, the library stops doing it, and the address of the page stays the same.

## License

GNU GPL v3 or later
