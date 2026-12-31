# Changes that affect grading methods

List every change here that a grading method has to follow, newest first.

## 0.1.0

First version. The code comes from `gradingform_matrix`:

| Was | Is now |
|---|---|
| `\gradingform_matrix\local\framework\<class>` | `\local_gradinglib\<class>` |
| `gradingform_matrix/local/popout` | `local_gradinglib/popout` |
| `renderTexts()` in `gradingform_matrix/repository` | `renderTexts()` in `local_gradinglib/repository` |
| Web service `gradingform_matrix_render_text` | `local_gradinglib_render_text` |
| CSS classes and regions `gradingform_matrix-popout`, `-maximised`, `-maximise`, `-resizegrip`, `-popoutcontrols`, `-popoutsize` | The same with `local_gradinglib-` |
