# Polyglot CMS Orchestration – WordPress, Joomla & Drupal Case Study

> Case Study Code: ASCOOS-OS-CASESTUDY-SEC01004

This case study demonstrates how **Ascoos OS** unifies three different CMS platforms — WordPress, Joomla, and Drupal — into a single polyglot runtime.  
Each CMS operates as an **independent interpreter**, whose hooks, APIs, and templates are translated and executed through the Macro Engine.  
The result is a real-world implementation of **Web5 interoperability**, where multiple CMS systems collaborate as one cohesive environment.

---

## Purpose
- Interpret hooks and components from WordPress, Joomla, and Drupal  
- Translate CMS events into Macro Containers  
- Unify API calls through Bridge Handlers  
- Normalize templates into a common format  
- Execute conditional macros in a shared runtime  
- Demonstrate CiC (Cross‑Interpreter Communication) in a polyglot environment

---

## Core Ascoos OS Classes

### Interpreters
- **TWordpressInterpreterHandler**  
  Interprets WordPress hooks into logical structures  
- **TJoomlaInterpreterHandler**  
  Interprets Joomla components and events  
- **TDrupalInterpreterHandler**  
  Interprets Drupal hooks and module functions  

### Translators
- **TWordpressHookTranslatorHandler**  
  Converts WordPress hooks into Macro Containers  
- **TJoomlaHookTranslatorHandler**  
  Translates Joomla components into macros  
- **TDrupalHookTranslatorHandler**  
  Translates Drupal hooks into macros  

### API Bridges
- **TWordpressApiBridgeHandler**  
  Unified execution of WordPress API calls  
- **TJoomlaApiBridgeHandler**  
  Executes Joomla API calls through a unified interface  
- **TDrupalApiBridgeHandler**  
  Executes Drupal API calls via bridge  

### Template Adapters
- **TWordpressTemplateAdapterHandler**  
  Converts WordPress templates into unified markup  
- **TJoomlaTemplateAdapterHandler**  
  Adapts Joomla templates  
- **TDrupalTemplateAdapterHandler**  
  Adapts Drupal templates  

### Macro & Event Engines
- **TMacroHandler**  
  Registers and executes conditional macros  
- **TEventHandler**  
  Manages events and triggers macros

---

## File Structure
The implementation is contained in:

- [`polyglot_cms_orchestration.php`](polyglot_cms_orchestration.php)

This file includes:
- Hook interpretation for WordPress, Joomla, and Drupal  
- Translation into Macro Containers  
- Unified API access  
- Unified template adaptation  
- Execution of all conditional macros

---

## Architecture Diagram

```text
┌──────────────────────────────────────────────────────────────────────────────┐
│                              ASCOOS OS KERNEL                                │
│                     (Macro Engine • Event Engine • CiC)                      │
└──────────────────────────────────────────────────────────────────────────────┘
                                      │
                                      │
                                      ▼
                    ┌──────────────────────────────────────┐
                    │      CMS Interpreter Layer           │
                    │ (WordPress • Joomla • Drupal)        │
                    └──────────────────────────────────────┘
                                      │
         ┌────────────────────────────┼────────────────────────────┐
         │                            │                            │
         ▼                            ▼                            ▼
┌───────────────────┐       ┌──────────────────┐        ┌──────────────────┐
│ WordPress         │       │ Joomla           │        │ Drupal           │
│ Interpreter       │       │ Interpreter      │        │ Interpreter      │
│ (Hooks)           │       │ (Components)     │        │ (Hooks)          │
└───────────────────┘       └──────────────────┘        └──────────────────┘
         │                            │                            │
         ▼                            ▼                            ▼
┌───────────────────┐       ┌──────────────────┐        ┌───────────────────┐
│ WP Hook           │       │ Joomla Component │        │ Drupal Hook       │
│ Interpreter       │       │ Interpreter      │        │ Interpreter       │
└───────────────────┘       └──────────────────┘        └───────────────────┘
         │                            │                            │
         ▼                            ▼                            ▼
┌───────────────────┐       ┌──────────────────┐        ┌───────────────────┐
│ WP Hook           │       │ Joomla Component │        │ Drupal Hook       │
│ Translator        │       │ Translator       │        │ Translator        │
└───────────────────┘       └──────────────────┘        └───────────────────┘
         │                            │                            │
         ▼                            ▼                            ▼
┌───────────────────┐       ┌──────────────────┐        ┌──────────────────┐
│ WP Macro          │       │ Joomla Macro     │        │ Drupal Macro     │
│ Container         │       │ Container        │        │ Container        │
└───────────────────┘       └──────────────────┘        └──────────────────┘
         │                            │                            │
         └───────────────┬────────────┴────────────┬───────────────┘
                         ▼                         ▼
            ┌──────────────────────────────────────────────────────────┐
            │                 TMacroHandler (Macro Engine)             │
            │   - Conditional Macros                                   │
            │   - Unified Execution Pipeline                           │
            └──────────────────────────────────────────────────────────┘
                                      │
                                      ▼
                    ┌──────────────────────────────────────┐
                    │        Unified API Bridge Layer      │
                    │ (WP API • Joomla API • Drupal API)   │
                    └──────────────────────────────────────┘
                                      │
                                      ▼
                    ┌──────────────────────────────────────┐
                    │     Unified Template Adapter Layer   │
                    │ (WP TPL • Joomla TPL • Drupal TPL)   │
                    └──────────────────────────────────────┘
                                      │
                                      ▼
┌──────────────────────────────────────────────────────────────────────────────┐
│                           Unified Output Renderer                            │
│      (Macro Results • Unified API Data • Unified Templates)                  │
└──────────────────────────────────────────────────────────────────────────────┘
```

---

## Requirements
1. PHP ≥ 8.3
2. Installed **Ascoos OS** or [`AWES 26`](https://awes.ascoos.com)  
3. Autoloaders for WordPress, Joomla, and Drupal  
4. Interpreter libraries enabled in `$AOS_LIBS_PATH`

---

## Execution Flow

1. **Initialize Macro & Event Engines**  
   Ascoos OS prepares the execution environment.

2. **Load CMS Interpreters**  
   WordPress, Joomla, and Drupal are loaded as independent interpreters.

3. **Interpret Hooks / Components**  
   - WordPress: `add_action('wp_head', ...)`  
   - Joomla: `JComponentHelper::getComponent('com_content')`  
   - Drupal: module hook function

4. **Translate into Macro Containers**  
   Each interpreted object becomes a conditional macro.

5. **Register Conditional Macros**  
   Macros are added to the `TMacroHandler`.

6. **Unified API Calls**  
   - WordPress: `get_post(42)`  
   - Joomla: `JFactory::getUser()`  
   - Drupal: `node_load(123)`

7. **Unified Templates**  
   Templates are normalized into unified markup.

8. **Execute All Macros**  
   The Macro Engine runs all conditional macros in a shared runtime.

9. **Produce Final Output**  
   Displays:
   - macro results  
   - unified API data  
   - unified templates  

---

## Code Example

```php
$wp = new TWordpressInterpreterHandler(['cms' => ['cmsType' => 'wordpress']]);
$wpHook = $wp->interpretHooks("add_action('wp_head', 'my_custom_head', 10)");

$wpTranslator = new TWordpressHookTranslatorHandler();
$wpMacro = $wpTranslator->translate($wpHook, ['hook' => 'wp_head']);

$macroEngine->addConditionalMacro(
    $wpMacro->condition->condition,
    fn() => $wpMacro->executeIfTrue()
);

$joomlaApi = new TJoomlaApiBridgeHandler();
$joomlaUser = $joomlaApi->bridge('JFactory::getUser', []);

$macroEngine->runAllConditional();

echo "Unified User: {$joomlaUser['name']}";
```

---

## Expected Output

```
=== Polyglot CMS Orchestration ===

Macro Results:
Array
(
    [0] => (macro execution results)
)

Unified API Data:
Array
(
    [WordPress Post] => ...
    [Joomla User] => ...
    [Drupal Node] => ...
)

Unified Templates:
WP: (unified template)
Joomla: (unified template)
Drupal: (unified template)
```

---

## Resources
- [Ascoos OS Documentation (Work in Progress)](https://docs.ascoos.com/os)  
- [Ascoos OS Official Website](https://os.ascoos.com)  
- [AWES Studio](https://awes.ascoos.com)  
- [GitHub Repository](https://github.com/ascoos/os)

---

## License
This case study is covered under the Ascoos General License (AGL).  
See [LICENSE.md](https://github.com/ascoos/os/blob/main/LICENSE-GR.md).