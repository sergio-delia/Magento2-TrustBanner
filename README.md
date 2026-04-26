# Magento 2 Trust Banner

Modulo Magento 2 che aggiunge un **Trust Banner configurabile** nella pagina prodotto.  
Permette di mostrare fino a 3 banner con icona (upload) e testo personalizzabile da backend.

---

## 🚀 Funzionalità

- 3 banner configurabili
- Upload icone da backend Magento
- Testi personalizzabili
- Configurazione da Stores → Configuration
- Supporto multi-store
- Integrazione diretta nella pagina prodotto

---

## 🧩 Struttura configurazione

Il modulo aggiunge una nuova sezione:
Stores → Configuration → Trust Banner

Campi disponibili:

- Icona 1 + Testo 1
- Icona 2 + Testo 2
- Icona 3 + Testo 3

---

## 📦 Installazione

Copia il modulo in:
app/code/

Poi esegui:

```bash
php bin/magento module:enable Sergio_TrustBanner
php bin/magento setup:upgrade
php bin/magento cache:flush
```

Se sei in production:

```bash
php bin/magento setup:di:compile
php bin/magento setup:static-content:deploy -f
```

Il banner viene mostrato nella pagina prodotto e supporta:

## Output media

Le immagini vengono salvate in:
pub/media/trustbanner/

## Frontend

- layout responsive
- icone + testo
- visualizzazione dinamica (solo se configurato da backend)

## 👨‍💻 Autore

Sviluppato da Sergio D'Elia
