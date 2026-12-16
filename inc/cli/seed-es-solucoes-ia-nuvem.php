<?php
/**
 * Seed — texto em espanhol das landings de solução: IA, dados e nuvem.
 *
 * O texto das landings em espanhol é grande demais para um arquivo só, então
 * está dividido por família de solução — o despacho continua sendo por nome de
 * método (`texto_es_solucao_*`), como em `seed-i18n.php`.
 *
 * Cada método traz **apenas os campos de texto**; imagens, ícones, logos e as
 * FAQ vinculadas vêm copiados do original por `traduzir_post()`. Os rótulos
 * repetidos ficam em `base_solucao_es()` (inc/cli/seed-es-solucoes.php).
 *
 * @package Cliconnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	return;
}

/**
 * IA, dados e nuvem — texto em espanhol.
 */
trait Cliconnect_Seed_Es_Solucoes_Ia_Nuvem {

	/**
	 * Claude.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_claude() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_casos_1_desc'     => 'Analice contratos y destaque cláusulas, obligaciones, riesgos y aspectos que requieren atención antes de su aprobación.',
				'solucao_casos_2_desc'     => 'Permita que los equipos encuentren respuestas en políticas, procedimientos y documentos corporativos sin tener que buscarlas manualmente.',
				'solucao_casos_3_desc'     => 'Interprete mensajes e historiales para identificar la solicitud, reunir contexto y orientar el siguiente paso.',
				'solucao_casos_4_desc'     => 'Extraiga y compare condiciones, precios, plazos y requisitos de diferentes propuestas para agilizar las evaluaciones.',
				'solucao_casos_5_desc'     => 'Consolide registros de atención, pedidos e interacciones para ofrecer una visión rápida de cada situación.',
				'solucao_casos_cta_texto'  => 'Agende una demostración',
				'solucao_selos_eyebrow'    => 'CUMPLIMIENTO NORMATIVO Y SEGURIDAD',
				'solucao_selos_titulo'     => 'Lideramos el mercado en materia de cumplimiento normativo y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos conforme a los más altos estándares internacionales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'     => 'integre su claude',
				'solucao_hero_titulo'      => 'Transforme el conocimiento empresarial en acciones con Claude',
				'solucao_hero_corpo'       => 'Claude conecta documentos, datos y sistemas corporativos para consultar información, interpretar el contexto y ejecutar acciones con precisión y control.',
				'solucao_pilares_titulo'   => 'Convierta el conocimiento en decisiones',
				'solucao_pilares_1_titulo' => 'Analice grandes volúmenes de información',
				'solucao_pilares_1_desc'   => 'Procese documentos, historiales y registros para extraer información relevante sin depender de búsquedas manuales.',
				'solucao_pilares_2_titulo' => 'Consulte el conocimiento de la empresa',
				'solucao_pilares_2_desc'   => 'Conecte fuentes internas —wikis, bases de datos, políticas— para que Claude responda con el contexto real del negocio.',
				'solucao_pilares_3_titulo' => 'Ejecute herramientas',
				'solucao_pilares_3_desc'   => 'Cree un pedido de venta, actualice un CRM o abra un ticket: Claude actúa en los sistemas con los permisos adecuados.',
				'solucao_casos_titulo'     => 'Aplique Claude donde el conocimiento es importante',
				'solucao_casos_1_titulo'   => 'Revise contratos automáticamente',
				'solucao_casos_2_titulo'   => 'Consulte políticas internas',
				'solucao_casos_3_titulo'   => 'Analice solicitudes de clientes',
				'solucao_casos_4_titulo'   => 'Compare propuestas comerciales',
				'solucao_casos_5_titulo'   => 'Resuma historiales operativos',
				'solucao_diagrama_titulo'  => 'Una nueva forma de conectar la IA con sus sistemas',
				'solucao_int_eyebrow'      => 'integraciones',
				'solucao_int_titulo'       => 'Integre todos sus sistemas con Claude',
				'solucao_int_subtitulo'    => 'Miles de integraciones listas para usar',
				'solucao_dif_titulo'       => 'Integre la IA manteniendo el control de sus datos',
				'solucao_dif_corpo'        => 'Conecte Claude a los sistemas corporativos y mantenga el control de los datos, permisos y acciones, sin comprometer la seguridad ni la gobernanza.',
				'solucao_dif_topico_1'     => 'Controle qué datos llegan a los modelos',
				'solucao_dif_topico_2'     => 'Proteja los datos en tránsito y en reposo',
				'solucao_dif_topico_3'     => 'Aplique reglas antes de ejecutar acciones',
				'solucao_plat_titulo'      => 'Centralice el conocimiento, los sistemas y los procesos',
				'solucao_plat_corpo'       => 'Claude aporta más valor cuando puede acceder al contexto necesario. La plataforma CLI Connect conecta fuentes, orquesta flujos y mantiene la trazabilidad.',
				'solucao_plat_topico_1'    => 'Conecte diferentes fuentes de información',
				'solucao_plat_topico_2'    => 'Reutilice datos en nuevos procesos',
				'solucao_plat_topico_3'    => 'Orqueste resultados entre sistemas',
				'solucao_acel_eyebrow'     => 'SERVIDOR MCP',
				'solucao_acel_titulo'      => 'Proporcione herramientas a Claude sin necesidad de desarrollar API',
				'solucao_acel_corpo'       => 'Convierta procesos corporativos en herramientas para Claude y defina exactamente qué información puede consultar y qué acciones puede ejecutar.',
				'solucao_acel_topico_1'    => 'Convierta procesos en herramientas de IA',
				'solucao_acel_topico_2'    => 'Controle las entradas, salidas y la información',
				'solucao_acel_topico_3'    => 'Ponga todo a disposición mediante el servidor MCP',
			)
		);
	}

	/**
	 * ChatGPT.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_chatgpt() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'      => 'INTEGRE SU CHATGPT',
				'solucao_hero_titulo'       => 'Conecte ChatGPT con los datos y sistemas de su empresa',
				'solucao_hero_corpo'        => 'Lleve la IA a procesos reales conectando modelos de OpenAI con ERP, CRM, bases de datos y aplicaciones corporativas para automatizar tareas y agilizar la toma de decisiones.',
				'solucao_hero_btn1_texto'   => 'Programe una demostración',
				'solucao_pilares_titulo'    => 'Transforme la IA en procesos conectados',
				'solucao_pilares_1_titulo'  => 'Automatice tareas con IA',
				'solucao_pilares_1_desc'    => 'Utilice modelos de OpenAI para interpretar información, generar respuestas y ejecutar etapas dentro de los procesos corporativos.',
				'solucao_pilares_2_titulo'  => 'Conecte la IA con sus sistemas',
				'solucao_pilares_2_desc'    => 'Integre modelos de IA con CRM, ERP, bases de datos y aplicaciones sin crear procesos paralelos.',
				'solucao_pilares_3_titulo'  => 'Proporcione contexto a los modelos',
				'solucao_pilares_3_desc'    => 'Envíe datos relevantes de los sistemas corporativos para generar respuestas basadas en el contexto real de la operación.',
				'solucao_casos_titulo'      => 'Aplique IA a los procesos que impulsan el negocio',
				'solucao_casos_1_titulo'    => 'Consulte datos del ERP con IA',
				'solucao_casos_1_desc'      => 'Permita que los usuarios consulten información sobre pedidos, inventario y clientes mediante lenguaje natural.',
				'solucao_casos_2_titulo'    => 'Automatice la atención al cliente',
				'solucao_casos_2_desc'      => 'Combine datos de CRM, pedidos y soporte para generar respuestas contextualizadas y agilizar la resolución de solicitudes.',
				'solucao_casos_3_titulo'    => 'Analice documentos automáticamente',
				'solucao_casos_3_desc'      => 'Extraiga información de contratos, facturas, propuestas y otros documentos para alimentar procesos corporativos.',
				'solucao_casos_4_titulo'    => 'Clasifique y derive solicitudes',
				'solucao_casos_4_desc'      => 'Interprete los mensajes recibidos y dirija cada solicitud al equipo o proceso correspondiente.',
				'solucao_casos_5_titulo'    => 'Cree agentes conectados',
				'solucao_casos_5_desc'      => 'Orqueste modelos de IA con herramientas y sistemas corporativos para ejecutar tareas, más allá de generar respuestas.',
				'solucao_casos_cta_texto'   => 'Programe una demostración',
				'solucao_selos_eyebrow'     => 'CUMPLIMIENTO Y SEGURIDAD',
				'solucao_selos_titulo'      => 'Lideramos el mercado en materia de cumplimiento normativo y seguridad',
				'solucao_selos_corpo'       => 'Sus datos, procesos e integraciones están protegidos conforme a los estándares internacionales más exigentes.',
				'solucao_dif_titulo'        => 'Integre IA manteniendo el control de sus datos',
				'solucao_dif_corpo'         => 'Conecte los modelos de OpenAI con los sistemas corporativos y mantenga el control sobre los datos enviados, los flujos ejecutados y las reglas de acceso.',
				'solucao_dif_topico_1'      => 'Controle qué datos reciben los modelos',
				'solucao_dif_topico_2'      => 'Proteja los datos en tránsito y en reposo',
				'solucao_dif_topico_3'      => 'Aplique reglas antes de ejecutar acciones',
				'solucao_plat_titulo'       => 'Centralice la IA y las integraciones en una única plataforma',
				'solucao_plat_corpo'        => 'Conectar ChatGPT con un sistema resuelve un caso específico. Centralizar la IA, los datos y las aplicaciones en una plataforma permite ampliar el uso de nuevos agentes y automatizaciones sin multiplicar las integraciones.',
				'solucao_plat_topico_1'     => 'Conecte la IA con múltiples sistemas',
				'solucao_plat_topico_2'     => 'Reutilice conexiones en nuevos agentes',
				'solucao_plat_topico_3'     => 'Orqueste procesos en una arquitectura unificada',
				'solucao_faq_titulo'        => 'Preguntas frecuentes',
				'solucao_diagrama_titulo' => 'Una nueva forma de conectar la IA con sus sistemas',
				'solucao_int_eyebrow'     => 'integraciones',
				'solucao_int_titulo'      => 'Integre todos sus sistemas con ChatGPT',
				'solucao_int_subtitulo'   => 'Miles de integraciones listas para usar',
				'solucao_acel_eyebrow'    => 'SERVIDOR MCP',
				'solucao_acel_titulo'     => 'Proporcione herramientas a ChatGPT sin necesidad de desarrollar API',
				'solucao_acel_corpo'      => 'Transforme los procesos corporativos en herramientas para ChatGPT y defina exactamente qué información puede consultar y qué acciones puede ejecutar.',
				'solucao_acel_topico_1'   => 'Transforme procesos en herramientas de IA',
				'solucao_acel_topico_2'   => 'Controle entradas, salidas e información',
				'solucao_acel_topico_3'   => 'Ponga todo a disposición a través del servidor MCP',
			)
		);
	}

	/**
	 * Gemini.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_gemini() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_casos_1_desc'     => 'Permita consultas en lenguaje natural sobre pedidos, inventario, clientes y otros datos operativos.',
				'solucao_casos_2_desc'     => 'Interprete contratos, informes, propuestas y otros documentos para agilizar los análisis y procesos.',
				'solucao_casos_3_desc'     => 'Combine el historial del cliente, los pedidos y la información de soporte para generar respuestas más completas.',
				'solucao_casos_4_desc'     => 'Interprete mensajes y documentos para identificar necesidades y dirigirlas automáticamente al proceso adecuado.',
				'solucao_casos_5_desc'     => 'Combine datos de diferentes sistemas para resumir situaciones y respaldar decisiones con información actualizada.',
				'solucao_casos_cta_texto'  => 'Agende una demostración',
				'solucao_selos_eyebrow'    => 'CUMPLIMIENTO NORMATIVO Y SEGURIDAD',
				'solucao_selos_titulo'     => 'Lideramos el mercado en materia de cumplimiento normativo y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones protegidos conforme a los estándares internacionales más exigentes.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'     => 'integre su gemini',
				'solucao_hero_titulo'      => 'Conecte Gemini a los sistemas de su empresa',
				'solucao_hero_corpo'       => 'Integre Gemini con sistemas ERP, CRM, documentos y aplicaciones corporativas para consultar información, analizar datos y convertir respuestas en acciones dentro de los procesos.',
				'solucao_pilares_titulo'   => 'Haga que Gemini forme parte de sus operaciones',
				'solucao_pilares_1_titulo' => 'Conecte Gemini con sus datos',
				'solucao_pilares_1_desc'   => 'Proporcione al modelo información de los sistemas corporativos y genere respuestas basadas en el contexto real de las operaciones.',
				'solucao_pilares_2_titulo' => 'Orqueste múltiples aplicaciones',
				'solucao_pilares_2_desc'   => 'Combine Gemini con sistemas ERP, CRM, bases de datos y otras aplicaciones en flujos automatizados.',
				'solucao_pilares_3_titulo' => 'Consulte sistemas mediante lenguaje natural',
				'solucao_pilares_3_desc'   => 'Permita que los equipos encuentren información sobre clientes, pedidos y operaciones sin navegar por distintos sistemas.',
				'solucao_casos_titulo'     => 'Incorpore Gemini a los procesos empresariales',
				'solucao_casos_1_titulo'   => 'Consulte datos del ERP con IA',
				'solucao_casos_2_titulo'   => 'Analice documentos automáticamente',
				'solucao_casos_3_titulo'   => 'Automatice la atención al cliente',
				'solucao_casos_4_titulo'   => 'Clasifique solicitudes',
				'solucao_casos_5_titulo'   => 'Genere análisis operativos',
				'solucao_diagrama_titulo'  => 'Una nueva forma de conectar la IA con sus sistemas',
				'solucao_int_eyebrow'      => 'integraciones',
				'solucao_int_titulo'       => 'Integre todos sus sistemas con Gemini',
				'solucao_int_subtitulo'    => 'Miles de integraciones listas para usar',
				'solucao_dif_titulo'       => 'Integre IA manteniendo el control de sus datos',
				'solucao_dif_corpo'        => 'Conecte Gemini con los sistemas de su empresa y mantenga el control sobre los datos, los accesos y las acciones para ampliar el uso de la inteligencia artificial sin perder la gobernanza.',
				'solucao_dif_topico_1'     => 'Controle qué datos llegan a los modelos',
				'solucao_dif_topico_2'     => 'Proteja los datos en tránsito y en reposo',
				'solucao_dif_topico_3'     => 'Aplique reglas antes de ejecutar acciones',
				'solucao_plat_titulo'      => 'Centralice la IA y las integraciones en una sola plataforma',
				'solucao_plat_corpo'       => 'Evite crear conexiones aisladas para cada caso de uso. Centralice Gemini, los sistemas y los procesos para ampliar el uso de nuevos agentes con una misma arquitectura.',
				'solucao_plat_topico_1'    => 'Conecte Gemini con múltiples sistemas',
				'solucao_plat_topico_2'    => 'Reutilice conexiones en nuevos agentes',
				'solucao_plat_topico_3'    => 'Orqueste la IA dentro de los procesos',
				'solucao_acel_eyebrow'     => 'SERVIDOR MCP',
				'solucao_acel_titulo'      => 'Proporcione herramientas a Gemini sin necesidad de desarrollar API',
				'solucao_acel_corpo'       => 'Convierta los procesos corporativos en herramientas para Gemini y defina exactamente qué información puede consultar y qué acciones puede ejecutar.',
				'solucao_acel_topico_1'    => 'Convierta procesos en herramientas de IA',
				'solucao_acel_topico_2'    => 'Controle entradas, salidas e información',
				'solucao_acel_topico_3'    => 'Ponga todo a disposición mediante el servidor MCP',
			)
		);
	}

	/**
	 * Snowflake.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_snowflake() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Snowflake',
				'solucao_hero_titulo'      => 'Alimente Snowflake con datos operativos en tiempo real',
				'solucao_hero_corpo'       => 'Conecte ERP, CRM y e-commerce con Snowflake para eliminar la dependencia de cargas nocturnas y acelerar la toma de decisiones con datos actualizados.',
				'solucao_pilares_titulo'   => 'Transforme datos en decisiones rápidas',
				'solucao_pilares_1_titulo' => 'Ingesta de datos en tiempo real',
				'solucao_pilares_1_desc'   => 'Conecte continuamente los sistemas operativos con Snowflake.',
				'solucao_pilares_2_titulo' => 'Supere las limitaciones del procesamiento por lotes',
				'solucao_pilares_2_desc'   => 'Reduzca la dependencia de cargas nocturnas para datos críticos.',
				'solucao_pilares_3_titulo' => 'Unifique múltiples fuentes',
				'solucao_pilares_3_desc'   => 'Consolide ERP, CRM y e-commerce en un único entorno.',
				'solucao_casos_titulo'     => 'Automatice flujos de datos con Snowflake',
				'solucao_casos_1_titulo'   => 'Envíe transacciones a Snowflake',
				'solucao_casos_1_desc'     => 'Ingesta pedidos y datos comerciales en tiempo real.',
				'solucao_casos_2_titulo'   => 'Consolide sistemas corporativos',
				'solucao_casos_2_desc'     => 'Unifique SAP, Salesforce y e-commerce en un único data warehouse.',
				'solucao_casos_3_titulo'   => 'Alimente la IA y el BI',
				'solucao_casos_3_desc'     => 'Proporcione datos actualizados para modelos analíticos.',
				'solucao_casos_4_titulo'   => 'Ejecute reverse ETL',
				'solucao_casos_4_desc'     => 'Devuelva insights de Snowflake a los sistemas operativos.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga datos estructurados de Snowflake a disposición de modelos de machine learning y agentes de IA que automatizan decisiones operativas.',
				'solucao_dif_titulo'       => 'Integraciones seguras para datos corporativos',
				'solucao_dif_corpo'        => 'Conecte Snowflake mediante autenticación con par de claves (key pair) u OAuth, manteniendo el gobierno de datos y la protección de la información sensible.',
				'solucao_dif_topico_1'     => 'Utilice autenticación segura',
				'solucao_dif_topico_2'     => 'Proteja los datos sensibles',
				'solucao_dif_topico_3'     => 'Aplique controles de gobierno',
				'solucao_plat_titulo'      => 'Conecte toda su arquitectura de datos',
				'solucao_plat_corpo'       => 'Centralice las integraciones entre los sistemas operativos y Snowflake sin crear pipelines aislados para cada fuente de información.',
				'solucao_plat_topico_1'    => 'Integre múltiples fuentes',
				'solucao_plat_topico_2'    => 'Reutilice pipelines existentes',
				'solucao_plat_topico_3'    => 'Simplifique la arquitectura de datos',
				'solucao_acel_titulo'      => 'Comience con datos conectados',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para llevar datos de ERP, CRM y e-commerce a Snowflake en tiempo real.',
				'solucao_acel_topico_1'    => 'Conecte fuentes rápidamente',
				'solucao_acel_topico_2'    => 'Reduzca los proyectos manuales',
				'solucao_acel_topico_3'    => 'Acelere los análisis corporativos',
			)
		);
	}

	/**
	 * Databricks.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_databricks() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Databricks',
				'solucao_hero_titulo'      => 'Lleve datos operativos a Databricks listos para IA',
				'solucao_hero_corpo'       => 'Conecte ERP, CRM y sistemas empresariales con Databricks Lakehouse para entrenar modelos con datos actualizados y convertir predicciones en acciones.',
				'solucao_pilares_titulo'   => 'Prepare los datos para inteligencia avanzada',
				'solucao_pilares_1_titulo' => 'Ingesta continua de datos',
				'solucao_pilares_1_desc'   => 'Conecte los sistemas operativos con Databricks en tiempo real.',
				'solucao_pilares_2_titulo' => 'Alimente modelos de IA',
				'solucao_pilares_2_desc'   => 'Proporcione datos actualizados para machine learning y agentes inteligentes.',
				'solucao_pilares_3_titulo' => 'Convierta predicciones en acciones',
				'solucao_pilares_3_desc'   => 'Devuelva automáticamente resultados analíticos a ERP y CRM.',
				'solucao_casos_titulo'     => 'Aplique inteligencia con datos conectados',
				'solucao_casos_1_titulo'   => 'Entrene modelos predictivos',
				'solucao_casos_1_desc'     => 'Utilice datos de ERP y CRM para predecir churn, demanda y riesgos.',
				'solucao_casos_2_titulo'   => 'Dé contexto a los agentes de IA',
				'solucao_casos_2_desc'     => 'Alimente agentes inteligentes con información corporativa actualizada.',
				'solucao_casos_3_titulo'   => 'Envíe scores a los sistemas',
				'solucao_casos_3_desc'     => 'Devuelva los resultados de los modelos para respaldar decisiones operativas.',
				'solucao_casos_4_titulo'   => 'Consolide datos analíticos',
				'solucao_casos_4_desc'     => 'Unifique múltiples fuentes para realizar análisis corporativos avanzados.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos corporativos a disposición de los agentes de IA sin exponer el core de los sistemas.',
				'solucao_dif_titulo'       => 'Datos preparados para IA de forma segura',
				'solucao_dif_corpo'        => 'Conecte Databricks mediante APIs y Delta Sharing, manteniendo una autenticación segura, el gobierno y la protección de los datos sensibles utilizados por los modelos.',
				'solucao_dif_topico_1'     => 'Utilice las APIs oficiales de Databricks',
				'solucao_dif_topico_2'     => 'Proteja los datos sensibles',
				'solucao_dif_topico_3'     => 'Controle el acceso mediante tokens',
				'solucao_plat_titulo'      => 'Conecte datos y decisiones en una sola plataforma',
				'solucao_plat_corpo'       => 'Centralice la conexión entre sistemas operativos, Databricks y aplicaciones empresariales para cerrar el ciclo entre datos y acciones.',
				'solucao_plat_topico_1'    => 'Integre datos corporativos',
				'solucao_plat_topico_2'    => 'Reutilice pipelines existentes',
				'solucao_plat_topico_3'    => 'Aplique IA a los procesos',
				'solucao_acel_titulo'      => 'Comience con flujos de IA estructurados',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para llevar datos a Databricks, generar resultados analíticos y devolver acciones a los sistemas corporativos.',
				'solucao_acel_topico_1'    => 'Conecte datos rápidamente',
				'solucao_acel_topico_2'    => 'Acelere el entrenamiento de modelos',
				'solucao_acel_topico_3'    => 'Automatice acciones inteligentes',
			)
		);
	}

	/**
	 * AWS.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_aws() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_selos_titulo'     => 'Lideramos el mercado en compliance y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos por los más altos estándares globales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'     => 'para su AWS',
				'solucao_hero_titulo'      => 'Acelere la adopción de AWS sin reescribir las integraciones existentes',
				'solucao_hero_corpo'       => 'Conecte servicios de AWS, ERP, CRM y sistemas legacy en una misma plataforma para evolucionar su arquitectura cloud sin interrumpir las operaciones actuales.',
				'solucao_pilares_titulo'   => 'Evolucione su arquitectura cloud de forma segura',
				'solucao_pilares_1_titulo' => 'Conecte servicios de AWS de forma nativa',
				'solucao_pilares_1_desc'   => 'Utilice conectores listos para integrar servicios de AWS sin desarrollo específico.',
				'solucao_pilares_2_titulo' => 'Adopte eventos a escala',
				'solucao_pilares_2_desc'   => 'Implemente arquitecturas orientadas a eventos sin reconstruir las integraciones existentes.',
				'solucao_pilares_3_titulo' => 'Migre de forma incremental',
				'solucao_pilares_3_desc'   => 'Conecte sistemas legacy y workloads de AWS durante la evolución de su entorno cloud.',
				'solucao_casos_titulo'     => 'Automatice procesos conectados a AWS',
				'solucao_casos_1_titulo'   => 'Active flujos mediante eventos',
				'solucao_casos_1_desc'     => 'Active pipelines de AWS a partir de eventos de ERP y CRM.',
				'solucao_casos_2_titulo'   => 'Orqueste funciones Lambda',
				'solucao_casos_2_desc'     => 'Incorpore funciones serverless en flujos completos de integración.',
				'solucao_casos_3_titulo'   => 'Desacople sistemas mediante colas',
				'solucao_casos_3_desc'     => 'Utilice SNS y SQS para conectar aplicaciones con mayor flexibilidad.',
				'solucao_casos_4_titulo'   => 'Monitoree las operaciones cloud',
				'solucao_casos_4_desc'     => 'Supervise pipelines de AWS y sistemas legacy desde una vista centralizada.',
				'solucao_casos_5_titulo'   => 'Migre workloads de forma gradual',
				'solucao_casos_5_desc'     => 'Evolucione hacia ECS sin interrumpir las integraciones existentes.',
				'solucao_casos_cta_texto'  => 'Hable con un especialista',
				'solucao_dif_titulo'       => 'Integraciones de AWS con seguridad corporativa',
				'solucao_dif_corpo'        => 'Conecte servicios de AWS mediante autenticación IAM/STS, gestión de claves con KMS y cifrado para proteger los datos durante toda la operación.',
				'solucao_dif_topico_1'     => 'Autentique conexiones mediante IAM',
				'solucao_dif_topico_2'     => 'Proteja los datos con KMS',
				'solucao_dif_topico_3'     => 'Cifre los datos en tránsito',
				'solucao_plat_titulo'      => 'Conecte sistemas legacy y cloud en un solo lugar',
				'solucao_plat_corpo'       => 'Centralice la comunicación entre los sistemas existentes y los nuevos servicios de AWS para acelerar la transformación sin crear integraciones desechables.',
				'solucao_plat_topico_1'    => 'Integre sistemas legacy',
				'solucao_plat_topico_2'    => 'Conecte servicios cloud-native',
				'solucao_plat_topico_3'    => 'Evolucione sin interrupciones',
				'solucao_acel_titulo'      => 'Comience con eventos de AWS estructurados',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar eventos de negocio con EventBridge, Lambda y SNS, acelerando su arquitectura orientada a eventos.',
				'solucao_acel_topico_1'    => 'Configure eventos rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice flujos existentes',
				'solucao_acel_topico_3'    => 'Acelere la adopción del cloud',
			)
		);
	}

	/**
	 * Microsoft Azure.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_microsoft_azure() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_selos_titulo'     => 'Lideramos el mercado en compliance y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos por los más altos estándares globales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'     => 'para su Azure',
				'solucao_hero_titulo'      => 'Acelere la adopción de Azure manteniendo su core conectado',
				'solucao_hero_corpo'       => 'Integre servicios de Azure, SAP, Salesforce y sistemas legacy en una única plataforma para evolucionar su arquitectura cloud sin interrumpir las operaciones existentes.',
				'solucao_pilares_titulo'   => 'Evolucione su arquitectura Microsoft a escala',
				'solucao_pilares_1_titulo' => 'Conecte servicios de Azure de forma nativa',
				'solucao_pilares_1_desc'   => 'Utilice conectores listos para datos y mensajería de Azure.',
				'solucao_pilares_2_titulo' => 'Acelere los eventos en tiempo real',
				'solucao_pilares_2_desc'   => 'Adopte arquitecturas orientadas a eventos sin reconstruir las integraciones.',
				'solucao_pilares_3_titulo' => 'Integre el ecosistema Microsoft',
				'solucao_pilares_3_desc'   => 'Conecte Azure, Dynamics 365, Teams y Azure AD.',
				'solucao_casos_titulo'     => 'Automatice procesos conectados a Azure',
				'solucao_casos_1_titulo'   => 'Capture eventos en tiempo real',
				'solucao_casos_1_desc'     => 'Envíe eventos de negocio a analytics mediante Event Hubs.',
				'solucao_casos_2_titulo'   => 'Desacople sistemas mediante colas',
				'solucao_casos_2_desc'     => 'Utilice Service Bus para conectar sistemas legacy y nuevos servicios.',
				'solucao_casos_3_titulo'   => 'Almacene datos con baja latencia',
				'solucao_casos_3_desc'     => 'Utilice Cosmos DB para escenarios globales de alto rendimiento.',
				'solucao_casos_4_titulo'   => 'Automatice archivos corporativos',
				'solucao_casos_4_desc'     => 'Procese documentos mediante Blob Storage y Data Lake.',
				'solucao_casos_5_titulo'   => 'Centralice la gestión de secretos',
				'solucao_casos_5_desc'     => 'Proteja las credenciales de integración con Azure Key Vault.',
				'solucao_casos_cta_texto'  => 'Hable con un especialista',
				'solucao_dif_titulo'       => 'Integraciones de Azure con seguridad nativa',
				'solucao_dif_corpo'        => 'Conecte servicios de Azure mediante OAuth 2.0, Azure AD y Key Vault para controlar los accesos y proteger las credenciales en todos los flujos.',
				'solucao_dif_topico_1'     => 'Autentique mediante Azure AD',
				'solucao_dif_topico_2'     => 'Proteja los secretos con Key Vault',
				'solucao_dif_topico_3'     => 'Controle los accesos de forma centralizada',
				'solucao_plat_titulo'      => 'Conecte todo el ecosistema Microsoft',
				'solucao_plat_corpo'       => 'Centralice las integraciones entre Azure, aplicaciones de Microsoft y sistemas corporativos para acelerar nuevas iniciativas sin complejidad adicional.',
				'solucao_plat_topico_1'    => 'Integre datos y aplicaciones',
				'solucao_plat_topico_2'    => 'Reutilice pipelines existentes',
				'solucao_plat_topico_3'    => 'Evolucione su arquitectura gradualmente',
				'solucao_acel_titulo'      => 'Comience con eventos de Azure estructurados',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar eventos de negocio con Event Hubs y Service Bus, acelerando su arquitectura orientada a eventos.',
				'solucao_acel_topico_1'    => 'Configure eventos rápidamente',
				'solucao_acel_topico_2'    => 'Reduzca el desarrollo personalizado',
				'solucao_acel_topico_3'    => 'Acelere la adopción del cloud',
			)
		);
	}

	/**
	 * Google Cloud.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_google_cloud() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_selos_eyebrow'    => 'CUMPLIMIENTO NORMATIVO Y SEGURIDAD',
				'solucao_selos_titulo'     => 'Lideramos el mercado en materia de cumplimiento normativo y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos conforme a los estándares internacionales más exigentes.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'     => 'para su Google Cloud',
				'solucao_hero_titulo'      => 'Acelere la adopción de Google Cloud conectando datos e IA',
				'solucao_hero_corpo'       => 'Integre sistemas ERP, CRM y operativos con BigQuery y Vertex AI para acelerar iniciativas de datos e inteligencia artificial sin desconectar sus sistemas heredados.',
				'solucao_pilares_titulo'   => 'Transforme datos en inteligencia en GCP',
				'solucao_pilares_1_titulo' => 'Conecte BigQuery y Vertex AI',
				'solucao_pilares_1_desc'   => 'Lleve datos corporativos a soluciones de analítica y agentes de IA.',
				'solucao_pilares_2_titulo' => 'Adopte eventos a escala',
				'solucao_pilares_2_desc'   => 'Utilice Pub/Sub para conectar sistemas en tiempo real.',
				'solucao_pilares_3_titulo' => 'Integre sin reemplazar los sistemas heredados',
				'solucao_pilares_3_desc'   => 'Conecte los entornos existentes durante su transición a la nube.',
				'solucao_casos_titulo'     => 'Automatice flujos de datos en GCP',
				'solucao_casos_1_titulo'   => 'Alimente BigQuery con datos',
				'solucao_casos_1_desc'     => 'Envíe datos de ERP y CRM para realizar análisis con información actualizada.',
				'solucao_casos_2_titulo'   => 'Desacople sistemas con Pub/Sub',
				'solucao_casos_2_desc'     => 'Distribuya eventos entre aplicaciones sin dependencias directas.',
				'solucao_casos_3_titulo'   => 'Prepare datos para IA',
				'solucao_casos_3_desc'     => 'Actualice modelos de Vertex AI con contexto empresarial.',
				'solucao_casos_4_titulo'   => 'Procese archivos en la nube',
				'solucao_casos_4_desc'     => 'Almacene y procese documentos mediante Cloud Storage.',
				'solucao_casos_5_titulo'   => 'Ejecute ETL inverso',
				'solucao_casos_5_desc'     => 'Envíe resultados analíticos a los sistemas operativos.',
				'solucao_casos_cta_texto'  => 'Hable con un especialista',
				'solucao_dif_titulo'       => 'Integraciones con GCP y seguridad empresarial',
				'solucao_dif_corpo'        => 'Conecte servicios de Google Cloud mediante IAM, cuentas de servicio (Service Accounts) y Cloud KMS para proteger accesos, claves y datos durante toda la operación.',
				'solucao_dif_topico_1'     => 'Autentique mediante cuentas de servicio (Service Accounts)',
				'solucao_dif_topico_2'     => 'Proteja las claves con Cloud KMS',
				'solucao_dif_topico_3'     => 'Controle el acceso mediante IAM',
				'solucao_plat_titulo'      => 'Conecte datos, IA y operaciones',
				'solucao_plat_corpo'       => 'Centralice la integración entre sistemas empresariales y servicios de Google Cloud para acelerar las iniciativas de datos sin crear pipelines aislados.',
				'solucao_plat_topico_1'    => 'Integre sistemas empresariales',
				'solucao_plat_topico_2'    => 'Reutilice los flujos existentes',
				'solucao_plat_topico_3'    => 'Acelere las iniciativas de IA',
				'solucao_acel_titulo'      => 'Comience con datos listos para IA',
				'solucao_acel_corpo'       => 'Utilice un modelo estructurado para conectar ERP y CRM con BigQuery y Vertex AI, manteniendo los datos siempre actualizados.',
				'solucao_acel_topico_1'    => 'Conecte fuentes de datos rápidamente',
				'solucao_acel_topico_2'    => 'Reduzca los desarrollos personalizados',
				'solucao_acel_topico_3'    => 'Acelere la adopción de la nube',
			)
		);
	}

	/**
	 * Azure.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_azure() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Azure',
				'solucao_hero_titulo'      => 'Acelere la adopción de Azure manteniendo su core conectado',
				'solucao_hero_corpo'       => 'Integre servicios Azure, SAP, Salesforce y sistemas heredados en una única plataforma para evolucionar su arquitectura cloud sin interrumpir las operaciones existentes.',
				'solucao_pilares_titulo'   => 'Evolucione su arquitectura Microsoft con escala',
				'solucao_pilares_1_titulo' => 'Conecte servicios Azure de forma nativa',
				'solucao_pilares_1_desc'   => 'Utilice conectores listos para datos y mensajería Azure.',
				'solucao_pilares_2_titulo' => 'Acelere eventos en tiempo real',
				'solucao_pilares_2_desc'   => 'Adopte arquitecturas orientadas a eventos sin reconstruir integraciones.',
				'solucao_pilares_3_titulo' => 'Integre el ecosistema Microsoft',
				'solucao_pilares_3_desc'   => 'Conecte Azure, Dynamics 365, Teams y Azure AD.',
				'solucao_casos_titulo'     => 'Automatice procesos conectados a Azure',
				'solucao_casos_1_titulo'   => 'Capture eventos en tiempo real',
				'solucao_casos_1_desc'     => 'Envíe eventos de negocio a analytics usando Event Hubs.',
				'solucao_casos_2_titulo'   => 'Desacople sistemas con colas',
				'solucao_casos_2_desc'     => 'Use Service Bus para conectar sistemas heredados y nuevos servicios.',
				'solucao_casos_3_titulo'   => 'Almacene datos con baja latencia',
				'solucao_casos_3_desc'     => 'Utilice CosmosDB para escenarios globales de alto rendimiento.',
				'solucao_casos_4_titulo'   => 'Automatice archivos corporativos',
				'solucao_casos_4_desc'     => 'Procese documentos usando Blob Storage y DataLake.',
				'solucao_casos_5_titulo'   => 'Centralice la gestión de secretos',
				'solucao_casos_5_desc'     => 'Proteja las credenciales de integración con Azure Key Vault.',
				'solucao_casos_cta_texto'  => 'Hable con un especialista',
				'solucao_dif_titulo'       => 'Integraciones Azure con seguridad nativa',
				'solucao_dif_corpo'        => 'Conecte servicios Azure usando OAuth2, Azure AD y Key Vault para controlar los accesos y proteger las credenciales en todos los flujos.',
				'solucao_dif_topico_1'     => 'Autentique vía Azure AD',
				'solucao_dif_topico_2'     => 'Proteja los secretos con Key Vault',
				'solucao_dif_topico_3'     => 'Controle los accesos de forma centralizada',
				'solucao_plat_titulo'      => 'Conecte todo el ecosistema Microsoft',
				'solucao_plat_corpo'       => 'Centralice las integraciones entre Azure, las aplicaciones Microsoft y los sistemas corporativos para acelerar nuevas iniciativas sin complejidad adicional.',
				'solucao_plat_topico_1'    => 'Integre datos y aplicaciones',
				'solucao_plat_topico_2'    => 'Reutilice pipelines existentes',
				'solucao_plat_topico_3'    => 'Evolucione la arquitectura gradualmente',
				'solucao_acel_titulo'      => 'Empiece con eventos Azure estructurados',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar eventos de negocio a Event Hubs y Service Bus acelerando su arquitectura orientada a eventos.',
				'solucao_acel_topico_1'    => 'Configure eventos rápidamente',
				'solucao_acel_topico_2'    => 'Reduzca el desarrollo personalizado',
				'solucao_acel_topico_3'    => 'Acelere la adopción cloud',
			)
		);
	}
}
