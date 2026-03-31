# Setup - Laravel Ticket + SPA

## Prerequisiti

- PHP >= 8.1
- Composer
- Node.js >= 18
- Un progetto Laravel funzionante con il pacchetto `coderflex/laravel-ticket` installato

---

## 1. Configurazione API (lato Laravel)

### Pubblica la configurazione (se non già fatto)

```bash
php artisan vendor:publish --tag="laravel-ticket-config"
```

### Aggiungi il token API nel file `.env` del progetto Laravel

```env
TICKET_API_TOKEN=un-token-segreto-a-tua-scelta
```

### Verifica le routes

```bash
php artisan route:list --path=api/tickets
```

Dovresti vedere:

| Method | URI                      | Action          |
|--------|--------------------------|-----------------|
| GET    | api/tickets              | index           |
| PATCH  | api/tickets/{id}/close   | close           |

### CORS

Se la SPA gira su un dominio/porta diverso dal backend Laravel, configura CORS in `config/cors.php`:

```php
'paths' => ['api/*'],
'allowed_origins' => ['http://localhost:3000'],
```

---

## 2. Configurazione SPA

```bash
cd spa
cp .env.example .env
```

Modifica `spa/.env`:

```env
VITE_API_BASE_URL=http://localhost:8000/api/tickets
VITE_API_TOKEN=un-token-segreto-a-tua-scelta
```

Il token deve corrispondere a quello impostato nel `.env` di Laravel.

### Installa dipendenze e avvia

```bash
npm install
npm run dev
```

La SPA sarà disponibile su `http://localhost:3000`.

---

## 3. Test rapido delle API

```bash
# Lista ticket
curl -H "Authorization: Bearer un-token-segreto-a-tua-scelta" \
     http://localhost:8000/api/tickets

# Chiudi ticket con ID 1
curl -X PATCH \
     -H "Authorization: Bearer un-token-segreto-a-tua-scelta" \
     -H "Content-Type: application/json" \
     http://localhost:8000/api/tickets/1/close
```
