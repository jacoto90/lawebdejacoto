<?php
return [
    'es' => [
        'method' => [
            ['OpenCode + MCP', 'Conecto solo lo necesario.', 'Con OpenCode preparo el código y reviso los cambios. MCP es el protocolo que permite consultar herramientas y datos. Limito las consultas a los campos acordados y uso credenciales de solo lectura en el sistema de origen.'],
            ['n8n + IA', 'La IA propone. Tu equipo decide.', 'n8n coordina el flujo: recibe una solicitud, consulta datos y prepara un borrador. Si falta información, un bucle de IA revisa la respuesta con las reglas del negocio. Limito los intentos y el tiempo. Si la duda persiste, interviene una persona.'],
            ['Git + prompts', 'Cada instrucción tiene historial.', 'Un prompt es la instrucción que recibe la IA. Guardo cada versión en Git junto con el código, la configuración del modelo y las pruebas. Así podemos comparar respuestas, saber quién cambió qué y recuperar una versión anterior.'],
            ['Local → Test', 'Pruebo también lo que puede fallar.', 'Empiezo en local con datos ficticios. Al integrar un cambio, GitHub Actions ejecuta pruebas de permisos, datos incompletos y respuestas esperadas. Si pasan, despliega automáticamente la imagen Docker en un entorno de pruebas aislado. Tu equipo la valida allí.'],
            ['Docker + Portainer', 'Tú autorizas el paso a producción.', 'Tras la aprobación, despliego con Portainer la misma imagen Docker que se probó. Reviso el estado del servicio, los errores y los costes. Si algo falla, puedo detener el flujo y recuperar la versión anterior del servicio y sus prompts.'],
        ],
    ],
    'en' => [
        'method' => [
            ['OpenCode + MCP', 'Connect only what’s needed.', 'I use OpenCode to develop and review changes. MCP is a protocol for connecting tools and data. I limit queries to agreed fields and use read-only credentials at the source.'],
            ['n8n + AI', 'AI suggests. Your team decides.', 'n8n coordinates the workflow: receive a request, look up data and draft a reply. An AI loop checks the draft against business rules. I cap retries and time. Unresolved cases go to a person.'],
            ['Git + prompts', 'Every instruction has a history.', 'A prompt is an instruction for the AI. I track each version in Git alongside the code, model settings and tests. We can compare outputs, see who changed what and recover a previous version.'],
            ['Local → Test', 'Test what could go wrong.', 'I start locally with fictional data. When a change is merged, GitHub Actions tests permissions, missing data and expected results. Passing builds deploy automatically to an isolated test environment where your team validates the Docker image.'],
            ['Docker + Portainer', 'You approve the release.', 'Once approved, I deploy the tested Docker image through Portainer. I monitor service health, errors and costs. If something goes wrong, I can stop the workflow and restore the previous service and prompt versions.'],
        ],
    ],
];
