<?php
/** Diccionario en español. Las claves se usan con t('clave'). */
return [
    // Navegación
    'nav.equipos' => 'Equipos', 'nav.partidas' => 'Partidas', 'nav.reporte' => 'Reporte JOIN',
    'nav.menu' => 'Abrir menú', 'nav.idioma' => 'Idioma', 'nav.tema' => 'Cambiar tema',
    'nav.tema_oscuro' => 'Activar tema oscuro', 'nav.tema_claro' => 'Activar tema claro',
    'footer.texto' => 'Gestión de torneos de e-sports', 'footer.seguridad' => 'PDO · CSRF · XSS protegidos',

    // Botones
    'btn.nuevo_equipo' => 'Nuevo equipo', 'btn.guardar' => 'Guardar', 'btn.actualizar' => 'Guardar cambios',
    'btn.cancelar' => 'Cancelar', 'btn.eliminar' => 'Eliminar', 'btn.editar' => 'Editar', 'btn.cerrar' => 'Cerrar',
    'btn.filtrar' => 'Buscar y filtrar', 'btn.limpiar' => 'Limpiar filtros', 'btn.ver_partidas' => 'Ver partidas',
    'btn.editar_equipo' => 'Editar equipo', 'btn.ejecutar' => 'Ejecutar',

    // Equipos
    'equipos.titulo' => 'Equipos registrados', 'equipos.subtitulo' => 'Administra los equipos que participan en los torneos.',
    'equipos.nuevo' => 'Registrar equipo', 'equipos.editar' => 'Editar equipo',
    'equipos.resultados' => '%d equipos encontrados', 'equipos.vacio' => 'No hay equipos que coincidan con la búsqueda. Prueba con otros filtros.',

    'equipos.resultado_uno' => '%d equipo encontrado', 'partidas.resultado_uno' => '%d partida encontrada', 'reporte.fila_uno' => '%d equipo en el reporte',

    // Partidas
    'partidas.titulo' => 'Historial de partidas', 'partidas.subtitulo' => 'Cada partida pertenece a un equipo (entidad débil).',
    'partidas.nueva' => 'Registrar partida', 'partidas.editar' => 'Editar partida #%d',
    'partidas.resultados' => '%d partidas encontradas', 'partidas.vacio' => 'No hay partidas que coincidan con los filtros.',
    'partidas.vacio_equipo' => 'Este equipo todavía no tiene partidas registradas.',
    'partidas.etiqueta' => 'Partida #%d de %s contra %s',

    // Reporte
    'reporte.titulo' => 'Reporte de rendimiento', 'reporte.subtitulo' => 'Consulta JOIN entre equipos y partidas con métricas calculadas.',
    'reporte.tipo' => 'Tipo de JOIN', 'reporte.filas' => '%d equipos en el reporte', 'reporte.vacio' => 'La consulta no devolvió resultados.',
    'reporte.sin_partidas' => 'Sin partidas', 'reporte.ver_sql' => 'Ver la consulta SQL ejecutada',
    'reporte.ayuda_inner' => 'INNER JOIN muestra solo los equipos que tienen al menos una partida registrada.',
    'reporte.ayuda_left' => 'LEFT JOIN muestra todos los equipos; los que no han jugado aparecen con 0 partidas.',

    // Estadísticas
    'stat.equipos' => 'Equipos', 'stat.activos' => 'Activos', 'stat.partidas' => 'Partidas', 'stat.elo' => 'ELO promedio',
    'stat.premios' => 'Premios (USD)', 'stat.pct_global' => '% de victorias',

    // Campos
    'campo.equipo' => 'Equipo', 'campo.nombre' => 'Nombre del equipo', 'campo.tag' => 'Tag (abreviatura)',
    'campo.juego' => 'Juego', 'campo.region' => 'Región', 'campo.capitan' => 'Capitán', 'campo.correo' => 'Correo de contacto',
    'campo.fundacion' => 'Fecha de fundación', 'campo.jugadores' => 'Número de jugadores', 'campo.jugadores_corto' => 'Jug.',
    'campo.elo' => 'Ranking ELO', 'campo.presupuesto' => 'Presupuesto', 'campo.estado' => 'Estado',
    'campo.descripcion' => 'Descripción', 'campo.partidas' => 'Partidas', 'campo.acciones' => 'Acciones',
    'campo.torneo' => 'Torneo', 'campo.rival' => 'Rival', 'campo.fecha' => 'Fecha', 'campo.resultado' => 'Resultado',
    'campo.pf' => 'Puntos a favor', 'campo.pc' => 'Puntos en contra', 'campo.marcador' => 'Marcador',
    'campo.duracion' => 'Duración (minutos)', 'campo.duracion_corto' => 'Duración', 'campo.premio' => 'Premio',
    'campo.notas' => 'Notas', 'campo.pj' => 'PJ', 'campo.pct' => '% victorias', 'campo.ultima' => 'Última partida',

    'campo.v' => 'V', 'campo.d' => 'D', 'campo.e' => 'E',

    // Secciones del formulario
    'form.seccion_identidad' => 'Identidad del equipo', 'form.seccion_contacto' => 'Contacto y plantilla',
    'form.seccion_competitivo' => 'Datos competitivos',

    // Placeholders
    'ph.nombre' => 'Ej. Neon Jaguares', 'ph.tag' => 'Ej. NEJA', 'ph.capitan' => "Ej. Ana 'Phoenix' Torres",
    'ph.correo' => 'equipo@ejemplo.com', 'ph.descripcion' => 'Breve descripción del equipo (opcional)',
    'ph.seleccione' => 'Selecciona una opción', 'ph.torneo' => 'Ej. Copa Arena LoL', 'ph.rival' => 'Ej. Storm Titans',
    'ph.notas' => 'Observaciones de la partida (opcional)',

    // Filtros y orden
    'filtro.buscar' => 'Buscar', 'filtro.buscar_ph' => 'Nombre, tag, capitán o correo…',
    'filtro.buscar_partidas_ph' => 'Torneo, rival o equipo…', 'filtro.todos' => 'Todos', 'filtro.todas' => 'Todas',
    'filtro.orden' => 'Ordenar por', 'filtro.desde' => 'Desde', 'filtro.hasta' => 'Hasta',
    'orden.elo' => 'Mayor ELO', 'orden.nombre' => 'Nombre (A-Z)', 'orden.nuevo' => 'Más recientes', 'orden.presu' => 'Mayor presupuesto',

    // Paginación
    'pag.label' => 'Paginación', 'pag.pagina' => 'Página %d de %d',

    // Catálogos
    'enum.activo' => 'Activo', 'enum.inactivo' => 'Inactivo', 'enum.suspendido' => 'Suspendido',
    'enum.victoria' => 'Victoria', 'enum.derrota' => 'Derrota', 'enum.empate' => 'Empate',
    'region.LATAM Norte' => 'LATAM Norte', 'region.LATAM Sur' => 'LATAM Sur', 'region.Norteamérica' => 'Norteamérica',
    'region.Europa' => 'Europa', 'region.Asia' => 'Asia', 'region.Brasil' => 'Brasil',

    // Modal
    'modal.titulo' => 'Confirmar eliminación', 'modal.pregunta' => '¿Seguro que deseas eliminar este registro? Esta acción no se puede deshacer.',
    'modal.cascada' => 'Atención: también se eliminarán sus %d partidas registradas (ON DELETE CASCADE).',

    // Notificaciones
    'toast.exito' => 'Éxito', 'toast.error' => 'Error', 'toast.advertencia' => 'Advertencia', 'toast.info' => 'Información',
    'msg.equipo_creado' => 'El equipo "%s" se registró correctamente.',
    'msg.equipo_actualizado' => 'Los datos de "%s" se actualizaron.',
    'msg.equipo_eliminado' => 'El equipo "%s" y sus partidas se eliminaron.',
    'msg.partida_creada' => 'Partida #%d de %s registrada.',
    'msg.partida_actualizada' => 'Partida #%d de %s actualizada.',
    'msg.partida_eliminada' => 'Partida #%d de %s eliminada.',
    'msg.sin_cambios' => 'No se detectaron cambios que guardar.',
    'msg.no_encontrado' => 'El registro solicitado no existe o ya fue eliminado.',
    'msg.duplicado' => 'Ya existe un equipo con ese nombre o tag.',
    'msg.revisa_form' => 'Hay campos con errores. Revisa el formulario.',
    'msg.csrf' => 'La sesión expiró o la solicitud no es válida (token CSRF). Inténtalo de nuevo.',
    'msg.fatal' => 'Ocurrió un error inesperado. Intenta más tarde.',

    // Validaciones
    'val.nombre' => 'El nombre debe tener entre 3 y 60 caracteres.',
    'val.tag' => 'El tag debe tener de 2 a 5 letras o números.',
    'val.select' => 'Selecciona una opción válida.',
    'val.capitan' => 'El capitán debe tener entre 3 y 60 caracteres.',
    'val.correo' => 'Escribe un correo válido (máx. 120 caracteres).',
    'val.fecha_fund' => 'La fecha debe estar entre el 01/01/2000 y hoy.',
    'val.fecha' => 'Escribe una fecha válida.',
    'val.jugadores' => 'Debe ser un número entero entre 1 y 10.',
    'val.elo' => 'Debe ser un número entero entre 0 y 4000.',
    'val.presupuesto' => 'Escribe un monto válido, mayor o igual a 0, con máximo 2 decimales.',
    'val.descripcion' => 'La descripción admite máximo 1000 caracteres.',
    'val.duplicado' => 'Este valor ya está en uso.',
    'val.torneo' => 'El torneo debe tener entre 3 y 80 caracteres.',
    'val.rival' => 'El rival debe tener entre 2 y 60 caracteres.',
    'val.puntos' => 'Debe ser un número entero entre 0 y 999.',
    'val.duracion' => 'La duración debe estar entre 1 y 300 minutos.',
    'val.notas' => 'Las notas admiten máximo 255 caracteres.',
    'val.marcador' => 'El resultado no coincide con el marcador.',
];
