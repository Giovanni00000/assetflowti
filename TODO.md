# TODO - Restricción Sí/No en Laravel

- [ ] Editar `app/Http/Controllers/ReporteTecnicoController.php` para validar `requiere_cambio` como `required|in:Si,No` en `store()` y `update()`.
- [ ] (Opcional/si existe formulario) Asegurar en `resources/views/admin/ReportesTecnicos/*` que el campo `requiere_cambio` sea un `<select>` con opciones `Si` y `No`.
- [ ] Ejecutar revisión rápida: asegurar que el request usa el mismo nombre de campo `requiere_cambio`.

