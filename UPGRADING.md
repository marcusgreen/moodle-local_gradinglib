# Changes that affect grading methods

List every change here that a grading method has to follow, newest first.

## 0.5.0

- New: an AI assistant that proposes grading forms, see `README.md`. Nothing has to change in a method that doesn't use it.
  It comes from `gradingform_matrix`, where `local\framework\ai\<class>` is now `\local_gradinglib\ai\<class>`:
  - `prompt_builder` takes what a form is and its JSON structure as its first two arguments.
  - `reply_parser` takes a function that checks a proposal, rather than an importer.
  - The result of the web service for applying a proposal has no `criteria` any more.

## 0.4.0

- New: `text_formatter` turns a remark written in Markdown into safe HTML or plain text, and `local_gradinglib/remarkpreview`
  shows a marker how it will look. To use them, save remarks with the format `FORMAT_MARKDOWN`, and show them with
  `text_formatter::remark_html()` rather than `format_text()`, which would drop any HTML that was typed.

## 0.3.0

- New: `local_gradinglib/commentchooser` and the template `local_gradinglib/comment_button`, for inserting frequently used
  comments into remarks. Nothing has to change in a method that doesn't use them.

## 0.2.0

- A method that depends on the library and has a `settings.php` now gets a page under **Site administration > Grades >
  Grading methods**. Remove any settings page of your own. The values stay where they are, under the method's name.
  Link to the page with `\local_gradinglib\method_settings::url()`.

## 0.1.0

First version. The code comes from `gradingform_matrix`:

| Was | Is now |
|---|---|
| `\gradingform_matrix\local\framework\<class>` | `\local_gradinglib\<class>` |
| `gradingform_matrix/local/popout` | `local_gradinglib/popout` |
| `renderTexts()` in `gradingform_matrix/repository` | `renderTexts()` in `local_gradinglib/repository` |
| Web service `gradingform_matrix_render_text` | `local_gradinglib_render_text` |
| CSS classes and regions `gradingform_matrix-popout`, `-maximised`, `-maximise`, `-resizegrip`, `-popoutcontrols`, `-popoutsize` | The same with `local_gradinglib-` |
