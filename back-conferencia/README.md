# Back-end Conferencia

Endpoint PHP para recibir registros desde Angular y guardarlos en MySQL.

## Base de datos esperada

- Base de datos: `conferencia_db`
- Tabla: `asistentes`
- Columnas: `id`, `nombre`, `correo`, `mensaje`, `fecha`

## Endpoint

`POST http://localhost/proyectos/abel/otro/taller/back-conferencia/registrar.php`

Body JSON:

```json
{
  "nombre": "Ada Lovelace",
  "correo": "ada@correo.com",
  "mensaje": "Quiero asistir a la conferencia."
}
```

Si tu usuario de MySQL tiene contraseña, actualiza `DB_USER` y `DB_PASS` en `config.php`.
