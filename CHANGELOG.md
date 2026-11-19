# Changelog

## 9.0 — 2026-11-08

- No longer need to use a deprecated behavior
- Use getter methods rather than widget properties as far as possible
- Cope with new behavior coreContentFilterV2 instead of coreContentFilter
- Enforces some verification before registering module

## 8.0 — 2026-08-03

- Avoid using magic methods for user preferences and blog settings (2.39+)
- Use MetaRecord::strField(), MetaRecord::intField() and MetaRecord::boolField() whenever is possible
- Review icon colors (DC 2.39+)
- Harmonize usage of App::blogWorkspace()::NS_... and App::userWorkspace()::WS_... (and use short version of constant name for types)

## 7.5.1 — 2026-04-02

- Forgot this one

## 7.5 — 2026-02-23

- Use numeric widget setting for average word per minute

## 7.4 — 2026-02-23

- DA -&gt; DC

## 7.3 — 2025-12-09

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 7.2 — 2025-09-22

- Use backend services rather than static calls

## 7.1 — 2025-09-12

- Replace static call to Ctx by context() — thanks JcDenis for advice

## 7.0 — 2025-09-07

- DC 2.36 compliance

## 6.4 — 2025-07-10

- Add class to every counter displayed in widget

## 6.3 — 2025-06-01

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 6.2 — 2025-05-20

- No need to use source contents, only html ones

## 6.1 — 2025-04-03

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 6.0 — 2025-03-18

- Use TemplateHelper for template blocks/values DC 2.34+
- Use Helper\Html\Form helpers

## 5.4 — 2025-02-09

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 5.3 — 2024-08-21

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 5.2 — 2023-10-27

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 5.1 — 2023-10-24

- Use instanced item constants rather than interface ones

## 5.0 — 2023-10-23

- Avoid magic method as far as possible
- 2.28 compliance
- Switch from get to post in order to cope with long content

## 4.0 — 2023-08-26

- Dotclear 2.27 compliance, PHP 8.1+

## 3.4.2 — 2023-07-03

- Fix wrong setting name for timeout of refresh

## 3.4.1 — 2023-06-27

- Add local static $init variable

## 3.4 — 2023-06-20

- Use dcCore::app()-&gt;adminurl-&gt;redirect() rather than Http::redirect()

## 3.3.5 — 2023-06-12

- Don't do things in frontend if plugin disabled

## 3.3.4 — 2023-05-22

- Minify fix

## 3.3.3 — 2023-05-19

- And again :-p

## 3.3.2 — 2023-05-19

- Some more

## 3.3.1 — 2023-05-19

- Fix type

## 3.3 — 2023-05-13

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 3.2 — 2023-05-10

- Add direct actions
- Use My::checkContext() and add Uninstall
- Use My::id() rather than string

## 3.1 — 2023-04-30

- Fix behaviors declaration

## 3.0 — 2023-04-30

- Prepare 2.26
- Minified versions
- Move css in folder

## 2.0 — 2022-11-30

- Dotclear 2.24 compliance
- 2.24+ (json services alias, admin menu constant)
- Use dcCore::app() rather than global $core Minor fixes

## 1.2 — 2022-08-08

- REST service with JSON format does not give deprecated $core as REST method first parameter (use dcCore::app() instead)

## 1.1 — 2022-08-08

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 1.0 — 2022-02-15

- Update dcstore.yml (github action), and README
- Fix dcstore.xml (github action is buggy)

## 0.7 — 2021-12-09

- Update default branch in _define.php for alternative repository
- Add alternative repository

## 0.6.1 — 2020-06-25

- Allow usage for 'simple' users

## 0.6 — 2020-02-28

- Adapt widget code, add support and details URLs
- short notation for array (array() → [])
- Using dcPage::cssLoad, dcPage::jsLoad and dcPage::getPF is a better way to load plugin resources

## 0.5 — 2015-08-11

- Add widget, allow ul/li rather than single text
- Add time reading in counters (with WPM settable per blog) and template tag

## 0.4 — 2013-10-15

- New icons
- new _define.php
- Should load js and css only on post and page forms, add counter on pages too
- Cope with new breadcrumb
- No more $GLOBALS at top level, and various
- various
- Plural forms
- 2.6 simplification
- Autres correctifs et améliorations.

## 0.3 — 2013-03-16

- Version 0.3
- Now uses core message function (dcPage::message)
- Add missing files
- Revert to original name and desc in define.php of plugins. Localized versions are not required here.

## 0.2.1 — 2012-04-27

- Fix characters count if excerpt isn't empty, version 0.2.1

## 0.2 — 2012-04-20

- Add details option

## 0.1.1 — 2012-04-18

- Version 0.1.1
- Some code is not necessary
- Include CSS only if extension activated

## 0.1 — 2012-04-16

- Version 0.1
