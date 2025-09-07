# Shared Kernel

Biblioteka PHP do współdzielenia logiki domenowej pomiędzy mikroserwisami.

## Instalacja

Dodaj w `composer.json` swojego mikroserwisu:

```json
"repositories": [
  {
    "type": "vcs",
    "url": "git@github.com:twoja-firma/shared-kernel.git"
  }
],
"require": {
  "twoja-firma/shared-kernel": "dev-main"
}
```

Potem:

```bash
composer update twoja-firma/shared-kernel
```

## Zawartość

- Value Objects (`Uuid`, `Email`)
- Domain Events (interfejs `DomainEvent`)
- Wyjątki domenowe (`DomainException`, `ValidationException`)
- Interfejs `Command` dla warstwy aplikacyjnej
