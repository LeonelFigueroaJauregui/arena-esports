<?php
/** English dictionary. Keys are used with t('key'). */
return [
    // Navigation
    'nav.equipos' => 'Teams', 'nav.partidas' => 'Matches', 'nav.reporte' => 'JOIN report',
    'nav.menu' => 'Open menu', 'nav.idioma' => 'Language', 'nav.tema' => 'Toggle theme',
    'nav.tema_oscuro' => 'Switch to dark theme', 'nav.tema_claro' => 'Switch to light theme',
    'footer.texto' => 'E-sports tournament management', 'footer.seguridad' => 'PDO · CSRF · XSS protected',

    // Buttons
    'btn.nuevo_equipo' => 'New team', 'btn.guardar' => 'Save', 'btn.actualizar' => 'Save changes',
    'btn.cancelar' => 'Cancel', 'btn.eliminar' => 'Delete', 'btn.editar' => 'Edit', 'btn.cerrar' => 'Close',
    'btn.filtrar' => 'Search & filter', 'btn.limpiar' => 'Clear filters', 'btn.ver_partidas' => 'View matches',
    'btn.editar_equipo' => 'Edit team', 'btn.ejecutar' => 'Run',

    // Teams
    'equipos.titulo' => 'Registered teams', 'equipos.subtitulo' => 'Manage the teams that compete in the tournaments.',
    'equipos.nuevo' => 'Register team', 'equipos.editar' => 'Edit team',
    'equipos.resultados' => '%d teams found', 'equipos.vacio' => 'No teams match your search. Try different filters.',

    'equipos.resultado_uno' => '%d team found', 'partidas.resultado_uno' => '%d match found', 'reporte.fila_uno' => '%d team in the report',

    // Matches
    'partidas.titulo' => 'Match history', 'partidas.subtitulo' => 'Every match belongs to a team (weak entity).',
    'partidas.nueva' => 'Register match', 'partidas.editar' => 'Edit match #%d',
    'partidas.resultados' => '%d matches found', 'partidas.vacio' => 'No matches match your filters.',
    'partidas.vacio_equipo' => 'This team has no registered matches yet.',
    'partidas.etiqueta' => 'Match #%d of %s against %s',

    // Report
    'reporte.titulo' => 'Performance report', 'reporte.subtitulo' => 'JOIN query between teams and matches with calculated metrics.',
    'reporte.tipo' => 'JOIN type', 'reporte.filas' => '%d teams in the report', 'reporte.vacio' => 'The query returned no results.',
    'reporte.sin_partidas' => 'No matches', 'reporte.ver_sql' => 'Show the executed SQL query',
    'reporte.ayuda_inner' => 'INNER JOIN shows only teams with at least one registered match.',
    'reporte.ayuda_left' => 'LEFT JOIN shows every team; teams that have not played appear with 0 matches.',

    // Stats
    'stat.equipos' => 'Teams', 'stat.activos' => 'Active', 'stat.partidas' => 'Matches', 'stat.elo' => 'Average ELO',
    'stat.premios' => 'Prizes (USD)', 'stat.pct_global' => 'Win rate',

    // Fields
    'campo.equipo' => 'Team', 'campo.nombre' => 'Team name', 'campo.tag' => 'Tag (short name)',
    'campo.juego' => 'Game', 'campo.region' => 'Region', 'campo.capitan' => 'Captain', 'campo.correo' => 'Contact email',
    'campo.fundacion' => 'Founded on', 'campo.jugadores' => 'Number of players', 'campo.jugadores_corto' => 'Plyr.',
    'campo.elo' => 'ELO ranking', 'campo.presupuesto' => 'Budget', 'campo.estado' => 'Status',
    'campo.descripcion' => 'Description', 'campo.partidas' => 'Matches', 'campo.acciones' => 'Actions',
    'campo.torneo' => 'Tournament', 'campo.rival' => 'Opponent', 'campo.fecha' => 'Date', 'campo.resultado' => 'Result',
    'campo.pf' => 'Points for', 'campo.pc' => 'Points against', 'campo.marcador' => 'Score',
    'campo.duracion' => 'Duration (minutes)', 'campo.duracion_corto' => 'Duration', 'campo.premio' => 'Prize',
    'campo.notas' => 'Notes', 'campo.pj' => 'GP', 'campo.pct' => 'Win rate', 'campo.ultima' => 'Last match',

    'campo.v' => 'W', 'campo.d' => 'L', 'campo.e' => 'D',

    // Form sections
    'form.seccion_identidad' => 'Team identity', 'form.seccion_contacto' => 'Contact and roster',
    'form.seccion_competitivo' => 'Competitive data',

    // Placeholders
    'ph.nombre' => 'e.g. Neon Jaguares', 'ph.tag' => 'e.g. NEJA', 'ph.capitan' => "e.g. Ana 'Phoenix' Torres",
    'ph.correo' => 'team@example.com', 'ph.descripcion' => 'Short team description (optional)',
    'ph.seleccione' => 'Choose an option', 'ph.torneo' => 'e.g. Copa Arena LoL', 'ph.rival' => 'e.g. Storm Titans',
    'ph.notas' => 'Match remarks (optional)',

    // Filters and sorting
    'filtro.buscar' => 'Search', 'filtro.buscar_ph' => 'Name, tag, captain or email…',
    'filtro.buscar_partidas_ph' => 'Tournament, opponent or team…', 'filtro.todos' => 'All', 'filtro.todas' => 'All',
    'filtro.orden' => 'Sort by', 'filtro.desde' => 'From', 'filtro.hasta' => 'To',
    'orden.elo' => 'Highest ELO', 'orden.nombre' => 'Name (A-Z)', 'orden.nuevo' => 'Newest', 'orden.presu' => 'Highest budget',

    // Pagination
    'pag.label' => 'Pagination', 'pag.pagina' => 'Page %d of %d',

    // Catalogs
    'enum.activo' => 'Active', 'enum.inactivo' => 'Inactive', 'enum.suspendido' => 'Suspended',
    'enum.victoria' => 'Win', 'enum.derrota' => 'Loss', 'enum.empate' => 'Draw',
    'region.LATAM Norte' => 'North LATAM', 'region.LATAM Sur' => 'South LATAM', 'region.Norteamérica' => 'North America',
    'region.Europa' => 'Europe', 'region.Asia' => 'Asia', 'region.Brasil' => 'Brazil',

    // Modal
    'modal.titulo' => 'Confirm deletion', 'modal.pregunta' => 'Are you sure you want to delete this record? This cannot be undone.',
    'modal.cascada' => 'Warning: its %d registered matches will also be deleted (ON DELETE CASCADE).',

    // Notifications
    'toast.exito' => 'Success', 'toast.error' => 'Error', 'toast.advertencia' => 'Warning', 'toast.info' => 'Information',
    'msg.equipo_creado' => 'Team "%s" was registered successfully.',
    'msg.equipo_actualizado' => 'Team "%s" was updated.',
    'msg.equipo_eliminado' => 'Team "%s" and its matches were deleted.',
    'msg.partida_creada' => 'Match #%d of %s registered.',
    'msg.partida_actualizada' => 'Match #%d of %s updated.',
    'msg.partida_eliminada' => 'Match #%d of %s deleted.',
    'msg.sin_cambios' => 'No changes were detected.',
    'msg.no_encontrado' => 'The requested record does not exist or was already deleted.',
    'msg.duplicado' => 'A team with that name or tag already exists.',
    'msg.revisa_form' => 'Some fields have errors. Please check the form.',
    'msg.csrf' => 'Your session expired or the request is not valid (CSRF token). Please try again.',
    'msg.fatal' => 'An unexpected error occurred. Please try again later.',

    // Validation
    'val.nombre' => 'The name must be 3 to 60 characters long.',
    'val.tag' => 'The tag must be 2 to 5 letters or digits.',
    'val.select' => 'Choose a valid option.',
    'val.capitan' => 'The captain must be 3 to 60 characters long.',
    'val.correo' => 'Enter a valid email (max. 120 characters).',
    'val.fecha_fund' => 'The date must be between 01/01/2000 and today.',
    'val.fecha' => 'Enter a valid date.',
    'val.jugadores' => 'Must be a whole number from 1 to 10.',
    'val.elo' => 'Must be a whole number from 0 to 4000.',
    'val.presupuesto' => 'Enter a valid amount, 0 or more, with up to 2 decimals.',
    'val.descripcion' => 'The description allows up to 1000 characters.',
    'val.duplicado' => 'This value is already in use.',
    'val.torneo' => 'The tournament must be 3 to 80 characters long.',
    'val.rival' => 'The opponent must be 2 to 60 characters long.',
    'val.puntos' => 'Must be a whole number from 0 to 999.',
    'val.duracion' => 'Duration must be between 1 and 300 minutes.',
    'val.notas' => 'Notes allow up to 255 characters.',
    'val.marcador' => 'The result does not match the score.',
];
