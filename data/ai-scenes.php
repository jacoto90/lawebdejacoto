<?php
// Each frame has a window title, action, visual, two checks and a plain-language caption.
return [
    'es' => [
        ['Ticket IT', [
            ['Soporte · #1842', '«No veo mi informe de ventas»', 'message', 'El informe diario no aparece en mi panel. ¿Podéis revisarlo?', 'Usuario identificado', 'Acceso al informe verificado', 'El ticket llega a la cola de IT. Antes de consultar nada, verificamos quién pregunta y qué puede ver.'],
            ['OpenCode · Terminal', '/mcp', 'console', 'reportes_ro   ·   conectado\nbuscar_informe(id)   ·   lectura', 'Conector MCP disponible', 'Escritura deshabilitada en la BD', 'OpenCode es un asistente de programación. Con /mcp reviso las conexiones. Este conector solo permite leer informes autorizados.'],
            ['OpenCode · reportes_ro', 'buscar_informe(1842)', 'query', 'SELECT estado, carpeta\nFROM informes WHERE id = 1842;', '1 registro · listo · Archivo / Ventas', '0 registros modificados', 'El conector consulta dos campos de un único registro. El informe está listo, pero se guardó en otra carpeta.'],
            ['Soporte · #1842', 'Resuelto en 12 s', 'reply', 'Tu informe ya está disponible en Archivo → Ventas → Informe diario.', 'Respuesta enviada por la suite', 'El usuario confirma el acceso', 'Tiempo simulado. La suite responde por un canal autorizado. La base de datos se mantiene en modo de solo lectura.'],
        ]],
        ['Nueva función', [
            ['Producto · #58', '«Necesito exportar los tickets»', 'message', 'Quiero descargar en Excel solo los tickets abiertos de mi equipo.', 'Alcance definido', 'Datos ficticios preparados', 'Convierto una petición en criterios concretos: qué exportar, quién puede hacerlo y cómo comprobar el resultado.'],
            ['OpenCode · Local', 'Añadir «Exportar CSV»', 'diff', '+ Filtrar por equipo y estado\n+ Comprobar permiso de exportación\n+ Descargar CSV compatible con Excel', 'Rama Git · feature/exportar', 'Prompt y código · v1', 'OpenCode propone los cambios. Reviso las diferencias y guardo la instrucción y el código juntos en Git.'],
            ['GitHub Actions · Test', 'Un fallo antes de publicar', 'retry', 'v1  ×  Incluye tickets cerrados\nv2  ✓  Solo abiertos de mi equipo', 'Pruebas de permisos superadas', 'Docker desplegado en test', 'El primer intento falla. Ajusto la instrucción, reviso el código y repito las pruebas. GitHub Actions publica en test cuando pasan.'],
            ['Portainer · Producción', 'La función ya está disponible', 'feature', 'Exportar CSV  ↓', 'Aprobación del equipo registrada', 'Versión anterior disponible', 'Con tu aprobación despliego la imagen Docker validada. Ahora el equipo descarga el informe sin pedírselo a IT.'],
        ]],
        ['Correo + n8n', [
            ['Correo · soporte@empresa.example', '«¿Cómo configuro la VPN?»', 'message', 'Tengo un portátil nuevo. ¿Dónde está la guía de instalación?', 'Correo recibido por n8n', 'Remitente interno verificado', 'n8n recoge el correo y crea un ticket en la suite de soporte. El equipo conserva el hilo de la conversación.'],
            ['n8n · Flujo de soporte', 'Del correo a la suite', 'flow', 'Correo|n8n|Ticket #72', 'Categoría · acceso remoto', 'Guía vigente encontrada', 'La IA clasifica la petición y busca la guía aprobada. Solo consulta documentos que este usuario puede abrir.'],
            ['Suite IT · Ticket #72', '¿Se puede responder solo?', 'flow', 'Guía|IA|Validación', 'Respuesta contrastada con la guía', 'Envío automático permitido', 'La regla permite enviar instrucciones verificadas. Si se piden permisos o falta una fuente, n8n deriva el caso a IT.'],
            ['Suite IT · Enviados', 'Respuesta en el mismo hilo', 'reply', 'Abre la intranet → Ayuda → VPN. Sigue la guía para tu sistema. Si falla, responde aquí y lo revisamos.', 'Respuesta registrada en la suite', 'Seguimiento de reaperturas activo', 'El usuario obtiene la guía sin esperar. Si vuelve a escribir, IT recibe el historial y los pasos que ya ha probado.'],
        ]],
    ],
    'en' => [
        ['IT ticket', [
            ['Support · #1842', '“I can’t find my sales report”', 'message', 'The daily report is missing from my dashboard. Could you check?', 'User identified', 'Report access verified', 'The ticket arrives in the IT queue. First we verify who is asking and what they can access.'],
            ['OpenCode · Terminal', '/mcp', 'console', 'reports_ro   ·   connected\nfind_report(id)   ·   read only', 'MCP connector available', 'Database writes disabled', 'OpenCode is a coding assistant. I use /mcp to inspect connections. This connector can only read authorised reports.'],
            ['OpenCode · reports_ro', 'find_report(1842)', 'query', 'SELECT status, folder\nFROM reports WHERE id = 1842;', '1 row · ready · Archive / Sales', '0 rows modified', 'The connector retrieves two fields from one record. The report is ready in a different folder.'],
            ['Support · #1842', 'Resolved in 12 s', 'reply', 'Your report is ready in Archive → Sales → Daily report.', 'Reply sent by the support suite', 'User confirms access', 'Simulated time. The suite replies through an authorised channel. The database stays read-only.'],
        ]],
        ['New feature', [
            ['Product · #58', '“I need to export tickets”', 'message', 'I want an Excel download of my team’s open tickets only.', 'Scope defined', 'Sample data ready', 'I turn a request into clear criteria: what to export, who can do it and how to verify the result.'],
            ['OpenCode · Local', 'Add “Export CSV”', 'diff', '+ Filter by team and status\n+ Check export permissions\n+ Download an Excel-compatible CSV', 'Git branch · feature/export', 'Prompt and code · v1', 'OpenCode suggests changes. I review the diff and save the prompt alongside the code in Git.'],
            ['GitHub Actions · Test', 'A failure before release', 'retry', 'v1  ×  Includes closed tickets\nv2  ✓  My team’s open tickets only', 'Permission tests passed', 'Docker deployed to test', 'The first attempt fails. I refine the prompt, review the code and rerun tests. GitHub Actions deploys to test once they pass.'],
            ['Portainer · Production', 'Ready to use', 'feature', 'Export CSV  ↓', 'Team approval recorded', 'Previous version available', 'With your approval I deploy the validated Docker image. The team can now download the report without asking IT.'],
        ]],
        ['Email + n8n', [
            ['Email · support@company.example', '“How do I set up the VPN?”', 'message', 'I have a new laptop. Where can I find the setup guide?', 'Email received by n8n', 'Internal sender verified', 'n8n picks up the email and creates a ticket in the support suite. The team keeps the full thread.'],
            ['n8n · Support workflow', 'From email to help desk', 'flow', 'Email|n8n|Ticket #72', 'Category · remote access', 'Current guide found', 'AI classifies the request and finds the approved guide. It only searches documents this user can access.'],
            ['IT suite · Ticket #72', 'Can we reply automatically?', 'flow', 'Guide|AI|Validation', 'Answer checked against the guide', 'Automatic reply allowed', 'The rule allows verified instructions. If someone requests privileges or the source is missing, n8n routes the case to IT.'],
            ['IT suite · Sent', 'Reply in the same thread', 'reply', 'Open Intranet → Help → VPN. Follow the guide for your system. If it fails, reply here and we’ll investigate.', 'Reply logged in the suite', 'Tracking reopened tickets', 'The user gets the guide right away. If they reply, IT gets the history and the steps already tried.'],
        ]],
    ],
];
