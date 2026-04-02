# Paysafecard Link

**Azuriom Plugin** by [Devilcraft](https://github.com/Devilcraft)  
Version: `1.0.0` · Requires: Azuriom `^1.2.9` · Depends on: `shop ^1.0.0`

**Discord:** https://discord.gg/mkZjhmMvgd

---

<details>
<summary>�🇧 English</summary>

## What does this plugin do?

Paysafecard Link allows users to pay in the Azuriom shop using a Paysafecard by manually submitting their 16-digit PSC code. An administrator manually reviews each payment and either confirms or rejects it.

---

The admin area is accessible in the sidebar under **Paysafecard Link**.

| Section | Description |
|---|---|
| **Config** | Plugin settings (Discord, notifications) |
| **Pending (n)** | Review, accept or reject open payments |
| **Approved (n)** | Confirmed payments with product info |
| **Denied (n)** | Rejected payments with optional admin note |

**Pending actions:**
- **Accept** — Confirms the payment and automatically delivers the order
- **Refuse** — Rejects the payment, optionally with a reason

All tables show: user (clickable → admin profile), product, PSC code, amount and date.

---

## Discord Notifications

A webhook can be configured under **Config → Discord Notifications**.

Selectable events:
- **Incoming payments** — When a user submits a PSC code
- **Payment approved** — When a payment is confirmed
- **Payment denied** — When a payment is rejected

The incoming notification contains:
- Username + avatar
- Package & price
- PSC code (or `****-****-****-****` if "Hide PSC Code" is enabled)
- Card amount

---

## Installation

1. Copy the plugin folder to `plugins/psclink/`
2. Activate it in the Azuriom admin under **Plugins**
3. Migration runs automatically (table `psclink_payments`)
4. Enable and configure `Paysafecard Link` under **Shop → Payment Methods**
5. Enter the Discord webhook under **Paysafecard Link → Config** (optional)

---

</details>

---

<details>
<summary>�🇩🇪 Deutsch</summary>

## Was macht dieses Plugin?

Paysafecard Link ermöglicht es Nutzern, im Azuriom-Shop mit einer Paysafecard zu bezahlen, indem sie ihren 16-stelligen PSC-Code manuell einreichen. Ein Administrator prüft jede Zahlung manuell und bestätigt oder lehnt sie ab.

---

Der Admin-Bereich ist in der Sidebar unter **Paysafecard Link** erreichbar.

| Bereich | Beschreibung |
|---|---|
| **Config** | Plugin-Einstellungen (Discord, Benachrichtigungen) |
| **Pending (n)** | Offene Zahlungen prüfen, annehmen oder ablehnen |
| **Approved (n)** | Bestätigte Zahlungen mit Produktinfos |
| **Denied (n)** | Abgelehnte Zahlungen mit optionaler Admin-Notiz |

**Pending-Aktionen:**
- **Accept** — Bestätigt die Zahlung und liefert die Bestellung automatisch aus
- **Refuse** — Lehnt die Zahlung ab, optional mit Begründung

Alle Tabellen zeigen: Benutzer (klickbar → Admin-Profil), Produkt, PSC-Code, Betrag und Datum.

---

## Discord-Benachrichtigungen

Unter **Config → Discord Notifications** kann ein Webhook konfiguriert werden.

Wählbare Ereignisse:
- **Incoming payments** — Wenn ein Nutzer einen PSC-Code einreicht
- **Payment approved** — Wenn eine Zahlung bestätigt wird
- **Payment denied** — Wenn eine Zahlung abgelehnt wird

Die Incoming-Benachrichtigung enthält:
- Benutzername + Avatar
- Paket & Preis
- PSC-Code (oder `****-****-****-****` wenn „Hide PSC Code" aktiv ist)
- Kartenbetrag

---

## Installation

1. Plugin-Ordner nach `plugins/psclink/` kopieren
2. Im Azuriom-Admin unter **Plugins** aktivieren
3. Migration läuft automatisch (Tabelle `psclink_payments`)
4. Im **Shop → Zahlungsmethoden** `Paysafecard Link` aktivieren und konfigurieren
5. Unter **Paysafecard Link → Config** Discord-Webhook eintragen (optional)

---

</details>
