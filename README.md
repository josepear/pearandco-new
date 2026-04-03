# Pear&co

Base de la nueva web corporativa de Pear&co.

## Ruta oficial

```text
/Volumes/RAID/Repos/web/pearandco
```

## Rama de trabajo

```text
dev
```

## Cómo arrancarla en local

```bash
cd "/Volumes/RAID/Repos/web/pearandco"
php -S localhost:8000
```

Después abre `http://localhost:8000`.

## Estructura

- `index.php`: portada principal
- `contact.php`: procesa el formulario y guarda leads
- `includes/site-data.php`: contenidos editables
- `assets/css/styles.css`: estilos
- `assets/js/main.js`: interacciones
- `docs/guia-estrategica.md`: enfoque del proyecto
- `docs/copilot-context.md`: contexto para IA

## Leads

Los formularios se guardan en:

```text
storage/leads/
```

Cada envío se registra en un `.jsonl`.
