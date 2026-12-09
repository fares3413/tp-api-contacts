# API de contacts Symfony

API JSON réalisée avec Symfony 7.4, Doctrine et PostgreSQL.

## Démarrage avec Docker

```bash
docker compose up --build
```

L’API est disponible sur `http://localhost:8080`. La migration est appliquée automatiquement.
Si ce port est occupé : `APP_PORT=18080 docker compose up --build`.

## Routes

- `POST /contact` : création (`201`)
- `GET /contact/{id}` : lecture (`200`)
- `PATCH /contact/{id}` : mise à jour (`200`)

Payload attendu :
```json
{"email":"alice@example.com","object":"Demande de contact","content":"Bonjour, ceci est mon message."}
```

Le rate limit retourne `429`, la validation `422`, un JSON invalide `400`, et un identifiant inconnu `404`.

## Tests
```bash
php bin/phpunit
```
