# Merch Template Part Block

Plugin de WordPress que agrega un bloque de Gutenberg llamado **Merch Template Part**.

## Qué hace

Renderiza en frontend (y previsualiza en editor) el archivo del tema activo:

1. `template-parts/merch.php`
2. `template-part/merch.php` (fallback)

Si no existe ninguno, en el editor muestra un mensaje y en frontend no imprime nada.

---

## Cómo descargar y probar (rápido)

### Opción A: copiar carpeta en local

1. Copia la carpeta `wp-merch-template-part-block` a:
   - `wp-content/plugins/wp-merch-template-part-block`
2. Ve a **WP Admin → Plugins**.
3. Activa **Merch Template Part Block**.
4. Edita una página/entrada y agrega el bloque **Merch Template Part**.
5. Publica y revisa el resultado en frontend.

### Opción B: instalar como ZIP desde WordPress (recomendado)

1. Desde terminal, en la raíz del repo, genera el ZIP:

```bash
./wp-merch-template-part-block/package.sh
```

2. Se creará: `wp-merch-template-part-block/wp-merch-template-part-block.zip`.
3. En WordPress: **Plugins → Add New → Upload Plugin**.
4. Sube ese `.zip`, instala y activa.

---

## Verificación de instalación (checklist)

- Plugin activo en WP Admin.
- El bloque **Merch Template Part** aparece en el buscador de bloques.
- Tu tema contiene `template-parts/merch.php` (o `template-part/merch.php`).
- El contenido se ve en frontend.

---

## Si no se ve nada

1. Confirma la ruta exacta del template en el tema activo.
2. Limpia caché (plugin de caché/CDN).
3. Cambia temporalmente al tema hijo/padre correcto.
4. Revisa `debug.log` de WordPress si tienes `WP_DEBUG` activo.

## Nota

Es un bloque dinámico (server-side render), por lo que el contenido final siempre se toma del template del tema activo.
