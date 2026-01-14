# Polyglot CMS Orchestration – WordPress, Joomla & Drupal Case Study

> Case Study Code: ASCOOS-OS-CASESTUDY-SEC01004

Αυτή η μελέτη περίπτωσης παρουσιάζει πώς το **Ascoos OS** ενοποιεί τρία διαφορετικά CMS — WordPress, Joomla και Drupal — σε ένα κοινό, πολυγλωσσικό runtime.  
Κάθε CMS λειτουργεί ως **αυτόνομος διερμηνευτής**, του οποίου τα hooks, APIs και templates μεταφράζονται και εκτελούνται μέσω του Macro Engine.  
Το αποτέλεσμα είναι μια πραγματική υλοποίηση **Web5 διαλειτουργικότητας**, όπου πολλαπλά CMS συνεργάζονται σαν ένα ενιαίο σύστημα.

---

## Σκοπός
- Ερμηνεία hooks και components από WordPress, Joomla και Drupal  
- Μετάφραση των CMS events σε Macro Containers  
- Ενοποίηση API calls μέσω των Bridge Handlers  
- Προσαρμογή templates σε κοινή μορφή  
- Εκτέλεση conditional macros σε ενιαίο runtime  
- Απόδειξη της αρχιτεκτονικής CiC (Cross‑Interpreter Communication) σε πολυγλωσσικό περιβάλλον

---

## Κύριες Κλάσεις του Ascoos OS

### Interpreters
- **TWordpressInterpreterHandler**  
  Ερμηνεία WordPress hooks σε δομές λογικής  
- **TJoomlaInterpreterHandler**  
  Ερμηνεία Joomla components και events  
- **TDrupalInterpreterHandler**  
  Ερμηνεία Drupal hooks και module functions  

### Translators
- **TWordpressHookTranslatorHandler**  
  Μετατροπή WordPress hooks σε Macro Containers  
- **TJoomlaHookTranslatorHandler**  
  Μετάφραση Joomla components σε macros  
- **TDrupalHookTranslatorHandler**  
  Μετάφραση Drupal hooks σε macros  

### API Bridges
- **TWordpressApiBridgeHandler**  
  Ενοποίηση WordPress API calls  
- **TJoomlaApiBridgeHandler**  
  Εκτέλεση Joomla API μέσω unified interface  
- **TDrupalApiBridgeHandler**  
  Εκτέλεση Drupal API μέσω bridge  

### Template Adapters
- **TWordpressTemplateAdapterHandler**  
  Μετατροπή WP templates σε unified markup  
- **TJoomlaTemplateAdapterHandler**  
  Προσαρμογή Joomla templates  
- **TDrupalTemplateAdapterHandler**  
  Προσαρμογή Drupal templates  

### Macro & Event Engines
- **TMacroHandler**  
  Εγγραφή και εκτέλεση conditional macros  
- **TEventHandler**  
  Διαχείριση γεγονότων και ενεργοποίηση macros

---

## Δομή Αρχείων
Η υλοποίηση βρίσκεται στο αρχείο:

- [`polyglot_cms_orchestration.php`](polyglot_cms_orchestration.php)

Το αρχείο περιλαμβάνει:
- Ερμηνεία hooks από WordPress, Joomla, Drupal  
- Μετάφραση σε Macro Containers  
- Ενοποίηση API calls  
- Ενοποίηση template syntaxes  
- Εκτέλεση όλων των conditional macros

---

## Διάγραμμα Αρχιτεκτονικής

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


## Προαπαιτούμενα
1. PHP ≥ 8.3
2. Εγκατεστημένο το **Ascoos OS** ή το [`AWES 26`](https://awes.ascoos.com)  
3. Διαθέσιμα autoloaders για WordPress, Joomla και Drupal  
4. Ενεργοποιημένες οι βιβλιοθήκες interpreters στο `$AOS_LIBS_PATH`

---

## Ροή Εκτέλεσης

1. **Αρχικοποίηση Macro & Event Engines**  
   Το Ascoos OS προετοιμάζει το περιβάλλον εκτέλεσης.

2. **Φόρτωση των CMS Interpreters**  
   WordPress, Joomla και Drupal φορτώνονται ως αυτόνομοι διερμηνευτές.

3. **Ερμηνεία Hooks / Components**  
   - WordPress: `add_action('wp_head', ...)`  
   - Joomla: `JComponentHelper::getComponent('com_content')`  
   - Drupal: module hook function

4. **Μετάφραση σε Macro Containers**  
   Κάθε interpreted object μετατρέπεται σε macro με συνθήκες.

5. **Εγγραφή Conditional Macros**  
   Τα macros εισάγονται στο `TMacroHandler`.

6. **Ενοποίηση API Calls**  
   - WordPress: `get_post(42)`  
   - Joomla: `JFactory::getUser()`  
   - Drupal: `node_load(123)`

7. **Ενοποίηση Templates**  
   Τα templates μετατρέπονται σε unified markup.

8. **Εκτέλεση όλων των macros**  
   Το Macro Engine εκτελεί κάθε conditional macro σε κοινό runtime.

9. **Παραγωγή συνολικού αποτελέσματος**  
   Εμφανίζονται:
   - macro results  
   - unified API data  
   - unified templates  

---

## Παράδειγμα Κώδικα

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

## Αναμενόμενο Αποτέλεσμα

```
=== Polyglot CMS Orchestration ===

Macro Results:
Array
(
    [0] => (αποτελέσματα εκτέλεσης macros)
)

Unified API Data:
Array
(
    [WordPress Post] => ...
    [Joomla User] => ...
    [Drupal Node] => ...
)

Unified Templates:
WP: (ενιαίο template)
Joomla: (ενιαίο template)
Drupal: (ενιαίο template)
```

---

## Πόροι
- [Τεκμηρίωση Ascoos OS (Υπό κατασκευή)](https://docs.ascoos.com/os)  
- [Επίσημη ιστοσελίδα Ascoos OS](https://os.ascoos.com)  
- [AWES Studio](https://awes.ascoos.com)  
- [GitHub Repository](https://github.com/ascoos/os)

---

## Άδεια Χρήσης
Αυτή η μελέτη καλύπτεται από την Ascoos General License (AGL).  
Δείτε το [LICENSE.md](https://github.com/ascoos/os/blob/main/LICENSE-GR.md).