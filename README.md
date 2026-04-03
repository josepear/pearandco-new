# Pear&co

Primera base de una web corporativa orientada a captacion.

## Como arrancarla en local

```bash
php -S localhost:8000
```

Despues abre `http://localhost:8000`.

## Estructura

- `index.php`: portada principal.
- `contact.php`: procesa el formulario y guarda leads.
- `includes/site-data.php`: contenidos faciles de editar.
- `assets/css/styles.css`: estilos.
- `assets/js/main.js`: interacciones.
- `docs/guia-estrategica.md`: guia para entender el enfoque.
- `docs/copilot-context.md`: contexto de producto y decisiones para Copilot.

## Donde se guardan los leads

Los formularios se guardan en:

```text
storage/leads/
```

Cada envio se registra en un archivo `.jsonl`.
