# CLAUDE.md — claude-wp-ready-theme
> Istruzioni operative per Claude Code. Leggere prima di qualsiasi intervento.

## Progetto
- **Tema:** claude-wp-ready-theme
- **Descrizione:** 
- **Stack:** WordPress, PHP, CSS vanilla, JS vanilla, ACF PRO

---

## Struttura cartelle
```
claude-wp-ready-theme/
├── style.css          # Solo header tema WP, non aggiungere stili qui
├── functions.php      # Solo require_once, nessuna logica diretta
├── theme.json         # Unica fonte di verità per colori, font, spacing
├── assets/
│   ├── css/main.css   # Stili principali con variabili CSS da theme.json
│   └── js/main.js
├── templates/         # Template pagine (page-*.php)
├── parts/             # Componenti riutilizzabili (header, footer, card...)
├── inc/               # Logica PHP separata per modulo
│   ├── setup.php
│   ├── enqueue.php
│   ├── acf-options.php
│   └── acf-fields-[nome-pagina].php
├── config/
└── acf-json/          # Field group ACF in JSON (versionati)
```

---

## Regole fondamentali

### Valori visivi
- Tutti i valori di colore, font e spacing vanno in `theme.json`
- In CSS usare sempre le variabili `--wp--preset--*` o `var(--color-primary)`
- MAI valori hardcodati nei template o nel CSS
- MAI `!important`
- MAI stili inline nel PHP

### PHP
- `functions.php` contiene solo `require_once`
- Ogni modulo funzionale va in un file separato in `inc/`
- Usare prefisso `claude_wp_ready_theme_` per tutte le funzioni

### Componenti
Ogni componente deve avere questo commento in testa:
```php
// COMPONENT: nome-componente
// PARAMS: param1, param2
// MODIFICABILE: cosa può cambiare il cliente
```

---

## Flusso sviluppo pagine

### Step 1 — Template statico
Costruisci il template con contenuti hardcodati (testi, immagini, colori statici).
Obiettivo: pagina visivamente completa e funzionante.

### Step 2 — Versione ACF (solo su richiesta esplicita)
Quando ricevi la richiesta "versione ACF" o "rendi dinamico":
1. Analizza il template appena creato
2. **Elenca tutti i campi che intendi creare** con nome, tipo e posizione (options/pagina)
3. **Aspetta conferma** prima di procedere
4. Genera il field group in `inc/acf-fields-[nome-pagina].php`
5. Esporta il field group in `acf-json/`
6. Sostituisci i valori statici con `get_field()`

---

## Convenzione commit Git
```
init:     setup iniziale
config:   theme.json, functions.php, CLAUDE.md
template: nuovo template pagina statico
acf:      mappatura e campi ACF
style:    modifiche CSS/UI
fix:      correzione bug
content:  testi o immagini placeholder
```

---

## Don't — Non fare mai
- Non toccare `style.css` (solo header WP)
- Non usare `!important`
- Non creare stili inline
- Non modificare `functions.php` direttamente, aggiungere file in `inc/`
- Non hardcodare valori visivi fuori da `theme.json`
- Non procedere alla versione ACF senza conferma esplicita
