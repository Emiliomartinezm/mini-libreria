# Mini Librería (Docker + PostgreSQL + PHP + Bootstrap 5)

## Requisitos
- Docker Desktop
- Git (opcional para subir a GitHub)
- Visual Studio Code (o tu editor)

## Pasos rápidos
1. Clona o descomprime este proyecto.
2. Abre una terminal en la carpeta del proyecto.
3. Ejecuta: `docker compose up -d`
4. Abre la app en: http://localhost:8080
5. pgAdmin: http://localhost:5050 (admin@demo.com / admin123)

## Dump de BD
```
docker exec -t libreria_db pg_dump -U libreria_user -d libreria_db > dump_libreria.sql
```

Incluye `dump_libreria.sql` en tu ZIP de entrega.
