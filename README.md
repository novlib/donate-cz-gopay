# Donate CZ – GoPay

Add-on pluginu [Donate CZ](https://github.com/novlib/Donate-cz): platební brána **GoPay**. Do verze 1.0.7 byla brána součástí Donate CZ, od verze 1.0.8 je samostatný plugin.

## Instalace

- **Doporučeno:** v administraci WordPressu otevřete **Donate CZ → Nastavení → Platby → Add-ony** a klikněte na **Nainstalovat a aktivovat**. Donate CZ stáhne nejnovější vydání z tohoto repozitáře a před instalací ověří jeho podpis.
- **Ručně:** stáhněte `donate-cz-gopay-X.Y.Z.zip` z [vydání na GitHubu](https://github.com/novlib/donate-cz-gopay/releases) a nahrajte ho v Pluginy → Instalace pluginů → Nahrát plugin.
- Potřebuje **Donate CZ 1.0.8 nebo novější**, WordPress 6.4+ a PHP 8.1+.
- Klíče a nastavení brány zůstávají v Donate CZ (**Nastavení → Platby**). Při přechodu z Donate CZ 1.0.7 se nic nenastavuje znovu.
- Aktualizace nabízí WordPress v Nástěnka → Aktualizace. Balíček se před instalací ověřuje stejným klíčem jako Donate CZ.

## Nastavení brány

Platba kartou (včetně Apple Pay a Google Pay) a bankovním tlačítkem přes **GoPay REST API**.

## 1. Údaje

1. V obchodním účtu GoPay zjistěte **GoID** (desetimístné číslo e-shopu), **ClientID** a **ClientSecret**. Pro testovací režim použijte údaje ze sandboxu (`gw.sandbox.gopay.com`).
2. Vložte je do **Donate CZ → Nastavení → Platby → GoPay** pro odpovídající režim, nebo je nastavte konstantami `DCZ_GOPAY_TEST_GOID`, `DCZ_GOPAY_TEST_CLIENT_ID`, `DCZ_GOPAY_TEST_CLIENT_SECRET` (a `…_LIVE_…`).
3. V **Nastavení → Platby → Platební metody** přiřaďte bráně GoPay způsoby „Karta“ a „Online bankovní převod“.

Notifikační adresu GoPay není potřeba nikde zadávat: plugin ji posílá s každou platbou.

## 2. Jak to funguje

- GoPay posílá notifikaci jen s ID platby a bez podpisu. Plugin proto na každou notifikaci stav platby ověří dotazem na GoPay a podle odpovědi rozhodne. Platby jiného e-shopu (jiné GoID) odmítne.
- Měsíční dar funguje **jen s kartou**. První platba založí opakování „na vyžádání“ (ON_DEMAND). Další platby strhává plugin sám jednou za hodinu (WP-Cron), vždy v den splatnosti.
- Neúspěšnou platbu plugin zopakuje podle **Nastavení → Platby → Měsíční dary** (výchozí: po 3 dnech, nejvýše 3 pokusy). Pak měsíční dar zruší a v GoPay ukončí opakování. Dárce dostane e-mail po každé neúspěšné platbě.
- Změna částky z odkazu pro správu platí od další platby. GoPay u opakování na vyžádání dovoluje částku měnit u každé platby.
- **Opakované platby musí v ostrém provozu povolit GoPay.** Před spuštěním měsíčních darů napište podpoře GoPay. Dokud nejsou povolené, GoPay další platbu odmítne a plugin dárci i správci pošle e-mail o neúspěšné platbě.
- Refundace (celá i částečná) funguje z detailu daru.

## Vývoj

Testy běží nad testovací podporou Donate CZ bez WordPressu. Vedle tohoto repozitáře musí být klon Donate CZ s nainstalovanými vývojovými závislostmi (`../Donate-cz`, nebo cesta v proměnné `DCZ_CORE_DIR`):

```
php ../Donate-cz/vendor/bin/phpunit
php ../Donate-cz/vendor/bin/phpcs
php bin/i18n.php missing
php bin/i18n.php compile
```

CI (`ci.yml`) testuje add-on proti větvi `main` Donate CZ a nejdřív ověří, že jádro má aspoň verzi 1.0.8 (API pro add-ony bran). Před sloučením nového vydání jádra do `main` jde workflow spustit ručně (Actions → CI → Run workflow) s volbou `core-ref`, například s větví vydání jádra. Vydání (`release.yml`) se testuje a podepisuje vždy proti `main`.

Vydání: zvyšte `Version:` v `donate-cz-gopay.php` a `DCZ_GOPAY_VERSION`, doplňte `CHANGELOG.md` a pushněte tag `vX.Y.Z`. Workflow `release.yml` balíček otestuje, sestaví, podepíše klíčem z prostředí `release` (tajemství `DCZ_SIGNING_SECRET_KEY`, stejné jako u Donate CZ) a vytvoří vydání se soubory `donate-cz-gopay-X.Y.Z.zip`, `.zip.sha256` a `.zip.sig`.

## Licence

GPL-2.0-or-later, viz `LICENSE`.
