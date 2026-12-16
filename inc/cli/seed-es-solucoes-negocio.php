<?php
/**
 * Seed — texto em espanhol das landings de solução: Indústria, departamento e iniciativa.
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
 * Indústria, departamento e iniciativa — texto em espanhol.
 */
trait Cliconnect_Seed_Es_Solucoes_Negocio {

	/**
	 * Serviços Financeiros.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_servicos_financeiros() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_selos_eyebrow'    => 'CUMPLIMIENTO NORMATIVO Y SEGURIDAD',
				'solucao_selos_titulo'     => 'Lideramos el mercado en materia de cumplimiento normativo y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones protegidos por los más altos estándares internacionales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'         => 'Para servicios financieros',
				'solucao_hero_titulo'          => 'De la implementación a la producción en semanas.',
				'solucao_hero_titulo_destaque' => 'Porque los bancos no esperan.',
				'solucao_hero_corpo'           => 'Conecte sistemas bancarios, plataformas digitales y soluciones de seguridad en una única arquitectura de integración preparada para evolucionar continuamente.',
				'solucao_hero_btn2_texto'      => 'Conozca la plataforma',
				'solucao_metrica_1_numero'     => '95%',
				'solucao_metrica_1_rotulo'     => 'más rápida la verificación de identidad',
				'solucao_metrica_2_numero'     => '24.000',
				'solucao_metrica_2_rotulo'     => 'horas de trabajo manual eliminadas',
				'solucao_metrica_3_numero'     => '5%',
				'solucao_metrica_3_rotulo'     => 'de aumento en el NPS',
				'solucao_pilares_titulo'       => 'Integraciones más rápidas, seguras e inteligentes',
				'solucao_pilares_1_titulo'     => 'Cumplimiento normativo desde la arquitectura',
				'solucao_pilares_1_desc'       => 'Control de accesos, trazabilidad y gobernanza para entornos altamente regulados.',
				'solucao_pilares_2_titulo'     => 'Integraciones que evolucionan junto con el negocio',
				'solucao_pilares_2_desc'       => 'Los nuevos flujos, cambios y mejoras forman parte de la operación, sin iniciar un nuevo proyecto con cada modificación.',
				'solucao_pilares_3_titulo'     => 'Datos preparados para la automatización y la IA',
				'solucao_pilares_3_desc'       => 'Transforme información dispersa en procesos conectados, listos para alimentar agentes inteligentes y análisis en tiempo real.',
				'solucao_logos_texto'          => 'Integramos los servicios financieros de grandes empresas',
				'solucao_casos_titulo'         => 'Integraciones más rápidas, seguras e inteligentes',
				'solucao_casos_1_titulo'       => 'Core banking conectado',
				'solucao_casos_1_desc'         => 'Integre sistemas bancarios con ERP, CRM y plataformas digitales.',
				'solucao_casos_2_titulo'       => 'Pagos en tiempo real',
				'solucao_casos_2_desc'         => 'Automatice el intercambio de información entre instituciones financieras y sistemas internos.',
				'solucao_casos_3_titulo'       => 'Prevención del fraude',
				'solucao_casos_3_desc'         => 'Conecte motores antifraude, plataformas analíticas y canales digitales.',
				'solucao_casos_4_titulo'       => 'Crédito automatizado',
				'solucao_casos_4_desc'         => 'Orqueste validaciones, documentos y aprobaciones entre múltiples sistemas.',
				'solucao_casos_5_titulo'       => 'Visión 360° del cliente',
				'solucao_casos_5_desc'         => 'Centralice datos financieros, comerciales y operativos en un único recorrido.',
				'solucao_casos_6_titulo'       => 'Datos para inteligencia artificial',
				'solucao_casos_6_desc'         => 'Ponga información confiable a disposición de agentes inteligentes y análisis avanzados.',
			)
		);
	}

	/**
	 * Manufatura.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_manufatura() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Programe una demostración',
				'solucao_casos_cta_texto'  => 'Programe una demostración',
				'solucao_selos_eyebrow'    => 'CUMPLIMIENTO NORMATIVO Y SEGURIDAD',
				'solucao_selos_titulo'     => 'Lideramos el mercado en materia de cumplimiento normativo y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos conforme a los más altos estándares internacionales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'         => 'PARA LA INDUSTRIA MANUFACTURERA',
				'solucao_hero_titulo'          => 'Conecte su fábrica, desde la planta de producción hasta la nube,',
				'solucao_hero_titulo_destaque' => 'sin interrumpir las operaciones.',
				'solucao_hero_corpo'           => 'Integre SAP S/4HANA, MES, WMS, Salesforce y sistemas industriales para acelerar proyectos, aumentar la visibilidad operativa y modernizar la fabricación de forma segura.',
				'solucao_hero_btn2_texto'      => 'Conozca la plataforma',
				'solucao_metrica_1_numero'     => '4x',
				'solucao_metrica_1_rotulo'     => 'más rápido el registro de proveedores',
				'solucao_metrica_2_numero'     => '50 %',
				'solucao_metrica_2_rotulo'     => 'de mejora en la eficiencia',
				'solucao_metrica_3_numero'     => '30s',
				'solucao_metrica_3_rotulo'     => 'para el procesamiento automatizado de pedidos',
				'solucao_pilares_titulo'       => 'Modernice sus operaciones industriales con integraciones diseñadas para escalar',
				'solucao_pilares_1_titulo'     => 'Visualice toda la operación en tiempo real',
				'solucao_pilares_1_desc'       => 'Conecte producción, inventario y logística para monitorear indicadores actualizados en toda la fábrica.',
				'solucao_pilares_2_titulo'     => 'Conecte la fábrica y la nube de forma segura',
				'solucao_pilares_2_desc'       => 'Integre entornos industriales con la nube mediante una arquitectura de confianza cero (Zero Trust), sin afectar las operaciones.',
				'solucao_pilares_3_titulo'     => 'Alimente continuamente las iniciativas de IA',
				'solucao_pilares_3_desc'       => 'Ponga los datos de producción a disposición de las herramientas de análisis, la IA y las automatizaciones inteligentes en tiempo real.',
				'solucao_logos_texto'          => 'Integramos las operaciones manufactureras de grandes empresas.',
				'solucao_casos_titulo'         => 'Automatice los principales procesos de fabricación',
				'solucao_casos_1_titulo'       => 'Migre a SAP S/4HANA sin tiempo de inactividad',
				'solucao_casos_1_desc'         => 'Conecte los sistemas durante la migración y preserve la continuidad de las operaciones industriales.',
				'solucao_casos_2_titulo'       => 'Automatice el ciclo Order-to-Cash',
				'solucao_casos_2_desc'         => 'Integre pedidos, facturación y logística para reducir retrasos y el retrabajo operativo.',
				'solucao_casos_3_titulo'       => 'Digitalice el proceso Procure-to-Pay',
				'solucao_casos_3_desc'         => 'Conecte SAP Ariba, el ERP y los proveedores para agilizar las compras y aprobaciones.',
				'solucao_casos_4_titulo'       => 'Alimente la IA con datos de producción',
				'solucao_casos_4_desc'         => 'Envíe datos industriales de forma continua a plataformas de análisis y modelos de inteligencia artificial.',
				'solucao_casos_5_titulo'       => 'Conecte OT y la nube de forma segura',
				'solucao_casos_5_desc'         => 'Integre MES, IoT y equipos industriales con plataformas de datos sin abrir puertos en el firewall.',
			)
		);
	}

	/**
	 * Logística (3PL).
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_logistica_3pl() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Programe una demostración',
				'solucao_casos_cta_texto'  => 'Programe una demostración',
				'solucao_selos_eyebrow'    => 'CUMPLIMIENTO NORMATIVO Y SEGURIDAD',
				'solucao_selos_titulo'     => 'Lideramos el mercado en materia de cumplimiento normativo y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos conforme a los más altos estándares internacionales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'         => 'Para logística',
				'solucao_hero_titulo'          => 'Conecte clientes, transportistas y sistemas logísticos',
				'solucao_hero_titulo_destaque' => 'en una sola plataforma',
				'solucao_hero_corpo'           => 'Integre sistemas ERP, WMS, transportistas y marketplaces para agilizar la incorporación de nuevos clientes, automatizar operaciones y ampliar su capacidad logística de manera previsible.',
				'solucao_hero_btn2_texto'      => 'Conozca la plataforma',
				'solucao_metrica_1_numero'     => '80 %',
				'solucao_metrica_1_rotulo'     => 'de aumento en la precisión de los datos en tiempo real',
				'solucao_metrica_2_numero'     => '50 %',
				'solucao_metrica_2_rotulo'     => 'de reducción del tiempo de integración de socios y sistemas',
				'solucao_metrica_3_numero'     => '1',
				'solucao_metrica_3_rotulo'     => 'única plataforma para conectar a todos los clientes',
				'solucao_pilares_titulo'       => 'Amplíe su operación logística sin aumentar la complejidad',
				'solucao_pilares_1_titulo'     => 'Agilice la incorporación de nuevos clientes',
				'solucao_pilares_1_desc'       => 'Reutilice integraciones entre sistemas ERP y WMS para reducir el tiempo de implementación de nuevos contratos.',
				'solucao_pilares_2_titulo'     => 'Sincronice los inventarios automáticamente',
				'solucao_pilares_2_desc'       => 'Mantenga actualizados los niveles de inventario entre clientes, operadores logísticos y sistemas corporativos.',
				'solucao_pilares_3_titulo'     => 'Automatice documentos con IA',
				'solucao_pilares_3_desc'       => 'Extraiga información de archivos PDF y correos electrónicos para iniciar procesos logísticos automáticamente.',
				'solucao_logos_texto'          => 'Integramos la logística de grandes empresas.',
				'solucao_casos_titulo'         => 'Automatice los principales procesos logísticos',
				'solucao_casos_1_titulo'       => 'Sincronice los niveles de inventario',
				'solucao_casos_1_desc'         => 'Actualice automáticamente los saldos de inventario entre WMS, ERP y sistemas de los clientes en tiempo real.',
				'solucao_casos_2_titulo'       => 'Automatice los pedidos multicanal',
				'solucao_casos_2_desc'         => 'Reciba pedidos de marketplaces y diríjalos automáticamente a preparación y despacho.',
				'solucao_casos_3_titulo'       => 'Conecte múltiples transportistas',
				'solucao_casos_3_desc'         => 'Centralice las integraciones con transportistas sin desarrollar conexiones individuales para cada operación.',
				'solucao_casos_4_titulo'       => 'Automatice las devoluciones',
				'solucao_casos_4_desc'         => 'Gestione automáticamente los procesos de autorización de devolución de mercancías (RMA) entre clientes, transportistas y centros de distribución.',
				'solucao_casos_5_titulo'       => 'Anticipe picos de demanda con IA',
				'solucao_casos_5_desc'         => 'Utilice datos operativos para anticipar volúmenes y mejorar la planificación logística.',
			)
		);
	}

	/**
	 * Software (ISV).
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_software_isv() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Programe una demostración',
				'solucao_casos_cta_texto'  => 'Programe una demostración',
				'solucao_selos_eyebrow'    => 'CUMPLIMIENTO NORMATIVO Y SEGURIDAD',
				'solucao_selos_titulo'     => 'Lideramos el mercado en materia de cumplimiento normativo y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos conforme a los estándares internacionales más exigentes.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'         => 'PARA EMPRESAS DE SOFTWARE',
				'solucao_hero_titulo'          => 'Ofrezca integraciones nativas a sus clientes',
				'solucao_hero_titulo_destaque' => 'sin tener que reconstruir conectores en cada proyecto',
				'solucao_hero_corpo'           => 'Conecte su producto con sistemas ERP, CRM y aplicaciones corporativas mediante integraciones reutilizables, API nativas y una plataforma preparada para escalar su software.',
				'solucao_hero_btn2_texto'      => 'Conozca la plataforma',
				'solucao_metrica_1_numero'     => '4x',
				'solucao_metrica_1_rotulo'     => 'más rápido para la entrega de proyectos de integración y desarrollo',
				'solucao_metrica_2_numero'     => '350 %',
				'solucao_metrica_2_rotulo'     => 'de aumento del retorno de la inversión (ROI) en entornos tecnológicos',
				'solucao_metrica_3_numero'     => '5 días',
				'solucao_metrica_3_rotulo'     => 'para la primera integración',
				'solucao_pilares_titulo'       => 'Convierta las integraciones en una ventaja competitiva',
				'solucao_pilares_1_titulo'     => 'Conecte cualquier ERP o CRM',
				'solucao_pilares_1_desc'       => 'Amplíe la compatibilidad de su producto con integraciones listas para usar en diferentes plataformas empresariales.',
				'solucao_pilares_2_titulo'     => 'Implemente integraciones en minutos',
				'solucao_pilares_2_desc'       => 'Implemente rápidamente el primer flujo de integración mediante conectores reutilizables y una arquitectura de bajo código (low-code).',
				'solucao_pilares_3_titulo'     => 'Escale sin aumentar los costos',
				'solucao_pilares_3_desc'       => 'Crezca según el uso de la plataforma sin cobrar ni mantener conectores individuales.',
				'solucao_logos_texto'          => 'Integramos soluciones de software de grandes empresas.',
				'solucao_casos_titulo'         => 'Ofrezca integraciones como parte de su producto',
				'solucao_casos_1_titulo'       => 'Ofrezca integraciones nativas',
				'solucao_casos_1_desc'         => 'Utilice componentes reutilizables para conectar su software con los principales sistemas empresariales.',
				'solucao_casos_2_titulo'       => 'Cree agentes de IA con MCP',
				'solucao_casos_2_desc'         => 'Desarrolle agentes inteligentes disponibles como servidores MCP integrados en su producto.',
				'solucao_casos_3_titulo'       => 'Implemente en el entorno del cliente',
				'solucao_casos_3_desc'         => 'Ejecute integraciones en la infraestructura del cliente sin VPN ni puertos abiertos.',
				'solucao_casos_4_titulo'       => 'Supervise a todos sus clientes',
				'solucao_casos_4_desc'         => 'Centralice métricas, ejecuciones e integraciones en un único panel operativo.',
				'solucao_casos_5_titulo'       => 'Conecte cualquier modelo de IA',
				'solucao_casos_5_desc'         => 'Orqueste distintos proveedores de modelos de lenguaje de gran tamaño (LLM) directamente en los flujos de integración de su producto.',
			)
		);
	}
	/**
	 * Varejo.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_varejo() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Programe una demostración',
				'solucao_selos_eyebrow'    => 'CUMPLIMIENTO NORMATIVO Y SEGURIDAD',
				'solucao_selos_titulo'     => 'Lideramos el mercado en materia de cumplimiento normativo y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos conforme a los más altos estándares internacionales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'         => 'PARA EL COMERCIO MINORISTA',
				'solucao_hero_titulo'          => 'Conecte',
				'solucao_hero_titulo_destaque' => 'todo el recorrido',
				'solucao_hero_titulo_fim'      => 'de compra, desde el carrito hasta la entrega.',
				'solucao_hero_corpo'           => 'Integre comercio electrónico, ERP, logística, CRM y marketplaces para ofrecer experiencias consistentes, agilizar las entregas y desarrollar su operación sin interrupciones.',
				'solucao_hero_btn2_texto'      => 'Conozca la plataforma',
				'solucao_metrica_1_numero'     => '70 %',
				'solucao_metrica_1_rotulo'     => 'Reducción del tiempo de entrega.',
				'solucao_metrica_2_numero'     => '40 %',
				'solucao_metrica_2_rotulo'     => 'Registro de proveedores más rápido',
				'solucao_metrica_3_numero'     => '1600 %',
				'solucao_metrica_3_rotulo'     => 'de retorno de la inversión en 10 meses',
				'solucao_pilares_titulo'       => 'Transforme los datos conectados en mejores experiencias de compra',
				'solucao_pilares_1_titulo'     => 'Unifique la visión del cliente',
				'solucao_pilares_1_desc'       => 'Centralice la información de ventas, atención al cliente y logística para personalizar cada interacción con los consumidores.',
				'solucao_pilares_2_titulo'     => 'Migre plataformas sin interrumpir las ventas',
				'solucao_pilares_2_desc'       => 'Cambie de plataforma de comercio electrónico mientras mantiene en funcionamiento las operaciones, los pedidos y las integraciones.',
				'solucao_pilares_3_titulo'     => 'Automatice las entregas con inteligencia artificial',
				'solucao_pilares_3_desc'       => 'Optimice rutas, decisiones logísticas y procesos de entrega mediante datos en tiempo real.',
				'solucao_logos_texto'          => 'Integramos las operaciones minoristas de grandes empresas.',
				'solucao_casos_titulo'         => 'Automatice toda la operación minorista',
				'solucao_casos_1_titulo'       => 'Conecte las experiencias de compra',
				'solucao_casos_1_desc'         => 'Integre canales físicos y digitales para ofrecer experiencias consistentes en todos los puntos de contacto.',
				'solucao_casos_2_titulo'       => 'Optimice la última milla',
				'solucao_casos_2_desc'         => 'Automatice las entregas utilizando datos operativos para reducir costos y mejorar los plazos.',
				'solucao_casos_3_titulo'       => 'Integre canales de comercio social',
				'solucao_casos_3_desc'         => 'Conecte los pedidos procedentes de redes sociales con los sistemas comerciales y logísticos.',
				'solucao_casos_4_titulo'       => 'Migre su ERP a la nube',
				'solucao_casos_4_desc'         => 'Modernice su arquitectura sin perder las integraciones ni interrumpir las operaciones comerciales.',
				'solucao_casos_5_titulo'       => 'Personalice las recomendaciones con IA',
				'solucao_casos_5_desc'         => 'Utilice datos integrados para recomendar productos según el comportamiento y el historial de compras.',
				'solucao_casos_6_titulo'       => 'Automatice la logística inversa',
				'solucao_casos_6_desc'         => 'Gestione devoluciones, reembolsos y la viabilidad de reventa mediante flujos inteligentes automatizados.',
			)
		);
	}

	/**
	 * Hotelaria e Turismo.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_hotelaria_e_turismo() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'         => 'Para hotelería',
				'solucao_hero_titulo'          => 'Conecte datos, establecimientos y huéspedes',
				'solucao_hero_titulo_destaque' => 'en una experiencia integrada',
				'solucao_hero_corpo'           => 'Integre sistemas PMS, CRM, motores de reservas y sistemas operativos para eliminar las sobreventas de habitaciones, personalizar la atención y acelerar la expansión de su cadena hotelera.',
				'solucao_hero_btn2_texto'      => 'Conozca la plataforma',
				'solucao_metrica_1_numero'     => '17.000+',
				'solucao_metrica_1_rotulo'     => 'huéspedes y residentes gestionados mediante flujos sincronizados',
				'solucao_metrica_2_numero'     => '100%',
				'solucao_metrica_2_rotulo'     => 'de automatización lograda en las tareas manuales de modificación de reservas',
				'solucao_metrica_3_numero'     => '10x',
				'solucao_metrica_3_rotulo'     => 'más rápido el lanzamiento de nuevos servicios',
				'solucao_pilares_titulo'       => 'Conecte toda la operación hotelera en una sola plataforma',
				'solucao_pilares_1_titulo'     => 'Sincronice la disponibilidad de habitaciones en tiempo real',
				'solucao_pilares_1_desc'       => 'Mantenga actualizada la disponibilidad de habitaciones en todos los canales para evitar sobreventas y tareas duplicadas.',
				'solucao_pilares_2_titulo'     => 'Personalice la experiencia del huésped',
				'solucao_pilares_2_desc'       => 'Unifique los perfiles de los huéspedes para ofrecer una atención personalizada mediante inteligencia artificial.',
				'solucao_pilares_3_titulo'     => 'Expanda su red con nuevos establecimientos rápidamente',
				'solucao_pilares_3_desc'       => 'Estandarice las integraciones reutilizando componentes en nuevos establecimientos y franquicias de la cadena.',
				'solucao_logos_texto'          => 'Integramos los sistemas hoteleros de grandes empresas.',
				'solucao_casos_titulo'         => 'Automatice los principales procesos hoteleros',
				'solucao_casos_1_titulo'       => 'Conecte PMS y CRM',
				'solucao_casos_1_desc'         => 'Sincronice automáticamente las reservas, preferencias e historiales de los huéspedes entre sistemas.',
				'solucao_casos_2_titulo'       => 'Automatice los programas de fidelización',
				'solucao_casos_2_desc'         => 'Integre sistemas POS, reservas y programas de fidelización para ofrecer beneficios en todos los canales.',
				'solucao_casos_3_titulo'       => 'Unifique los informes de los establecimientos',
				'solucao_casos_3_desc'         => 'Centralice los indicadores operativos y financieros de todos los establecimientos en un único panel.',
				'solucao_casos_4_titulo'       => 'Actualice los precios de forma dinámica',
				'solucao_casos_4_desc'         => 'Utilice datos de ocupación para automatizar las estrategias de precios en tiempo real.',
				'solucao_casos_5_titulo'       => 'Automatice la gestión de limpieza de habitaciones',
				'solucao_casos_5_desc'         => 'Integre los sistemas de limpieza, reservas y operaciones para agilizar la preparación y habilitación de las habitaciones.',
			)
		);
	}

	/**
	 * Seguros.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_seguros() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'         => 'Para seguros',
				'solucao_hero_titulo'          => 'Conecte sistemas heredados y',
				'solucao_hero_titulo_destaque' => 'acelere el lanzamiento',
				'solucao_hero_titulo_fim'      => 'de nuevos productos de seguros',
				'solucao_hero_corpo'           => 'Integre Guidewire, Duck Creek, Salesforce y otras aplicaciones sin reemplazar su sistema central, modernizando las operaciones de forma segura y ágil.',
				'solucao_hero_btn2_texto'      => 'Conozca la plataforma',
				'solucao_metrica_1_numero'     => '10 min',
				'solucao_metrica_1_rotulo'     => 'de tiempo total en la suscripción de riesgos',
				'solucao_metrica_2_numero'     => '6',
				'solucao_metrica_2_rotulo'     => 'de retorno de la inversión en sistemas heredados de seguros',
				'solucao_metrica_3_numero'     => '100%',
				'solucao_metrica_3_rotulo'     => 'de cumplimiento normativo alcanzado en el intercambio de datos confidenciales',
				'solucao_pilares_titulo'       => 'Su operación aseguradora preparada para el futuro',
				'solucao_pilares_1_titulo'     => 'Sincronice datos en tiempo real',
				'solucao_pilares_1_desc'       => 'Conecte pólizas, siniestros y canales de distribución con información siempre actualizada.',
				'solucao_pilares_2_titulo'     => 'Automatice decisiones con IA',
				'solucao_pilares_2_desc'       => 'Utilice inteligencia artificial para agilizar la suscripción de riesgos y la evaluación inicial de siniestros.',
				'solucao_pilares_3_titulo'     => 'Conecte corredores de seguros en tiempo real',
				'solucao_pilares_3_desc'       => 'Ponga información actualizada a disposición de sus socios comerciales mediante portales integrados.',
				'solucao_logos_texto'          => 'Integramos los sistemas de seguros de grandes empresas.',
				'solucao_casos_titulo'         => 'Automatice los principales procesos del sector asegurador',
				'solucao_casos_1_titulo'       => 'Conecte los sistemas centrales al CRM',
				'solucao_casos_1_desc'         => 'Integre Guidewire, Duck Creek y otras plataformas con los sistemas comerciales de la aseguradora.',
				'solucao_casos_2_titulo'       => 'Automatice la gestión de siniestros',
				'solucao_casos_2_desc'         => 'Integre la apertura, el análisis, la prevención del fraude y el pago de siniestros en un único flujo.',
				'solucao_casos_3_titulo'       => 'Sincronice los portales de corredores de seguros',
				'solucao_casos_3_desc'         => 'Mantenga a los agentes y socios actualizados con información coherente sobre clientes y pólizas.',
				'solucao_casos_4_titulo'       => 'Cumpla los requisitos de Open Insurance',
				'solucao_casos_4_desc'         => 'Integre sistemas de acuerdo con las normas regulatorias y los requisitos establecidos por la SUSEP.',
				'solucao_casos_5_titulo'       => 'Agilice la suscripción de riesgos con IA',
				'solucao_casos_5_desc'         => 'Utilice modelos inteligentes para respaldar el análisis de riesgos y la emisión de nuevas pólizas.',
			)
		);
	}

	/**
	 * Recursos Humanos (RH).
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_recursos_humanos_rh() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'         => 'Para su área de RR. HH.',
				'solucao_hero_titulo'          => 'Conecte todo el ciclo de vida del colaborador en',
				'solucao_hero_titulo_destaque' => 'una sola operación',
				'solucao_hero_corpo'           => 'Integre sistemas HRIS, nómina, ATS y sistemas corporativos para automatizar el ciclo de vida del colaborador y mantener la información siempre sincronizada.',
				'solucao_hero_btn2_texto'      => 'Conozca la plataforma',
				'solucao_metrica_1_numero'     => '70%',
				'solucao_metrica_1_rotulo'     => 'de reducción en el tiempo de procesamiento de la nómina',
				'solucao_metrica_2_numero'     => '90%',
				'solucao_metrica_2_rotulo'     => 'de ahorro previsto en costos recurrentes de mantenimiento',
				'solucao_metrica_3_numero'     => '40%',
				'solucao_metrica_3_rotulo'     => 'de reducción del tiempo dedicado al ingreso manual de datos',
				'solucao_pilares_titulo'       => 'Automatice toda la operación de RR. HH.',
				'solucao_pilares_1_titulo'     => 'Automatice el ciclo de vida del colaborador',
				'solucao_pilares_1_desc'       => 'Sincronice incorporaciones, movimientos internos y desvinculaciones entre todos los sistemas para eliminar tareas manuales y garantizar datos consistentes.',
				'solucao_pilares_2_titulo'     => 'Mantenga la nómina sincronizada',
				'solucao_pilares_2_desc'       => 'Actualice automáticamente los datos entre el HRIS y la nómina para reducir inconsistencias y simplificar el cierre mensual.',
				'solucao_pilares_3_titulo'     => 'Proteja los datos sensibles',
				'solucao_pilares_3_desc'       => 'Aplique el enmascaramiento de información personal durante las integraciones para cumplir con los requisitos de la LGPD y fortalecer la gobernanza.',
				'solucao_casos_titulo'         => 'Automatice los procesos críticos de RR. HH.',
				'solucao_casos_1_titulo'       => 'Orqueste el ciclo de vida del empleado',
				'solucao_casos_1_desc'         => 'Actualice simultáneamente el HRIS, los sistemas de identidad, la nómina y las plataformas de capacitación cada vez que un colaborador ingrese o salga de la empresa.',
				'solucao_casos_2_titulo'       => 'Sincronice el HRIS y la nómina',
				'solucao_casos_2_desc'         => 'Garantice que las actualizaciones de datos y los movimientos internos se reflejen automáticamente en la nómina.',
				'solucao_casos_3_titulo'       => 'Automatice las nuevas contrataciones',
				'solucao_casos_3_desc'         => 'Transfiera automáticamente los candidatos aprobados del ATS al HRIS, eliminando registros duplicados y tareas manuales.',
				'solucao_casos_4_titulo'       => 'Revoque los accesos automáticamente',
				'solucao_casos_4_desc'         => 'Elimine permisos y cuentas pocos minutos después de la desvinculación para reforzar la seguridad y reducir los riesgos operativos.',
				'solucao_casos_5_titulo'       => 'Anticipe los riesgos de desvinculación',
				'solucao_casos_5_desc'         => 'Utilice agentes de IA para identificar señales relacionadas con la retención y respaldar decisiones antes de perder talento.',
				'solucao_casos_6_titulo'       => 'Automatice los movimientos internos',
				'solucao_casos_6_desc'         => 'Actualice cargos, equipos y permisos cada vez que se produzcan cambios.',
				'solucao_dif_titulo'           => 'Privacidad integrada en las automatizaciones',
				'solucao_dif_corpo'            => 'Proteja la información sensible durante todo el intercambio entre sistemas mediante la detección y el enmascaramiento automáticos de datos personales antes de la integración.',
				'solucao_dif_topico_1'         => 'Detecte automáticamente los datos sensibles',
				'solucao_dif_topico_2'         => 'Enmascare la información antes de la integración',
				'solucao_dif_topico_3'         => 'Cumpla con los requisitos de la LGPD mediante la gobernanza',
			)
		);
	}
	/**
	 * Operações de Receita (RevOps).
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_operacoes_de_receita_revops() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'Para sus operaciones de ingresos',
				'solucao_hero_titulo'      => 'Conecte toda la operación de ingresos.',
				'solucao_hero_corpo'       => 'Sincronice el CRM, marketing y éxito del cliente en tiempo real para eliminar cuellos de botella, agilizar los traspasos entre equipos y mantener actualizado todo el embudo de ventas.',
				'solucao_hero_btn2_texto'  => 'Conozca la plataforma',
				'solucao_pilares_titulo'   => 'Una operación de ingresos conectada',
				'solucao_pilares_1_titulo' => 'Unifique los datos de ingresos',
				'solucao_pilares_1_desc'   => 'Conecte marketing, ventas y éxito del cliente para priorizar oportunidades con información coherente durante todo el ciclo comercial.',
				'solucao_pilares_2_titulo' => 'Automatice los traspasos entre equipos',
				'solucao_pilares_2_desc'   => 'Transfiera clientes automáticamente de ventas a éxito del cliente, reduciendo demoras y eliminando procesos manuales.',
				'solucao_pilares_3_titulo' => 'Mantenga limpio el pipeline',
				'solucao_pilares_3_desc'   => 'Actualice los registros continuamente para evitar duplicados, inconsistencias y decisiones basadas en información desactualizada.',
				'solucao_logos_texto'      => 'Integramos las principales plataformas de CRM, marketing, ventas y éxito del cliente utilizadas por grandes empresas.',
				'solucao_casos_titulo'     => 'Automatice todo el flujo de ingresos',
				'solucao_casos_1_titulo'   => 'Priorice clientes potenciales automáticamente',
				'solucao_casos_1_desc'     => 'Combine datos de CRM, automatización de marketing y enriquecimiento de datos para calificar oportunidades con mayor precisión.',
				'solucao_casos_2_titulo'   => 'Unifique múltiples CRM',
				'solucao_casos_2_desc'     => 'Consolide información comercial de distintos CRM para obtener una visión unificada del pipeline.',
				'solucao_casos_3_titulo'   => 'Active la posventa',
				'solucao_casos_3_desc'     => 'Active automáticamente procesos de éxito del cliente cuando se gane una oportunidad y conserve todo el contexto de la venta.',
				'solucao_casos_4_titulo'   => 'Corrija los datos comerciales',
				'solucao_casos_4_desc'     => 'Identifique y actualice registros inconsistentes para mantener oportunidades, contactos y previsiones comerciales confiables.',
				'solucao_casos_5_titulo'   => 'Supervise la salud de los clientes',
				'solucao_casos_5_desc'     => 'Combine datos de producto, soporte y NPS para identificar riesgos y oportunidades de expansión.',
				'solucao_casos_6_titulo'   => 'Automatice los movimientos internos',
				'solucao_casos_6_desc'     => 'Actualice cargos, equipos y permisos cada vez que se produzcan cambios.',
				'solucao_dif_titulo'       => 'Mayor autonomía para RevOps',
				'solucao_dif_corpo'        => 'Permita que el equipo de RevOps cree, ajuste y supervise integraciones mediante un editor visual con IA, sin depender de un equipo de desarrollo dedicado.',
				'solucao_dif_topico_1'     => 'Cree integraciones con un editor visual',
				'solucao_dif_topico_2'     => 'Automatice flujos con ayuda de IA',
				'solucao_dif_topico_3'     => 'Reduzca la dependencia del equipo de TI',
			)
		);
	}

	/**
	 * Marketing.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_marketing() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'Para su equipo de marketing',
				'solucao_hero_titulo'      => 'Conecte marketing, CRM y analítica en tiempo real',
				'solucao_hero_corpo'       => 'Elimine las colas de solicitudes a TI, sincronice la información en tiempo real y lance campañas más relevantes mediante una automatización inteligente entre todas las plataformas de su ecosistema.',
				'solucao_hero_btn2_texto'  => 'Conozca la plataforma',
				'solucao_metrica_1_numero' => '127%',
				'solucao_metrica_1_rotulo' => 'de crecimiento en reconocimiento de marca',
				'solucao_metrica_2_numero' => '50%',
				'solucao_metrica_2_rotulo' => 'de aumento en la generación de oportunidades comerciales',
				'solucao_metrica_3_numero' => '22%',
				'solucao_metrica_3_rotulo' => 'de crecimiento mensual promedio del embudo de ventas',
				'solucao_pilares_titulo'   => 'Marketing conectado de principio a fin',
				'solucao_pilares_1_titulo' => 'Leads siempre sincronizados',
				'solucao_pilares_1_desc'   => 'Mantenga el CRM y la plataforma de automatización alineados en tiempo real para evitar contactos desactualizados y aumentar la eficiencia de las campañas.',
				'solucao_pilares_2_titulo' => 'Escalabilidad bajo demanda',
				'solucao_pilares_2_desc'   => 'Gestione grandes volúmenes de leads durante lanzamientos y campañas estacionales sin comprometer el rendimiento ni requerir intervención manual.',
				'solucao_pilares_3_titulo' => 'Personalización con gobernanza',
				'solucao_pilares_3_desc'   => 'Utilice IA para enriquecer audiencias y segmentaciones, manteniendo el cumplimiento de la LGPD, el RGPD y las políticas corporativas de datos.',
				'solucao_logos_texto'      => 'Grandes empresas integran su marketing con CLI Connect',
				'solucao_casos_titulo'     => 'Automatice todo el ciclo de las campañas',
				'solucao_casos_1_titulo'   => 'Sincronice leads en tiempo real',
				'solucao_casos_1_desc'     => 'Envíe nuevos leads entre las plataformas de automatización y el CRM en segundos, manteniendo siempre alineados a los equipos de marketing y ventas.',
				'solucao_casos_2_titulo'   => 'Centralice la atribución de campañas',
				'solucao_casos_2_desc'     => 'Conecte Google Ads, LinkedIn y plataformas de automatización para consolidar resultados y atribuciones en un único flujo.',
				'solucao_casos_3_titulo'   => 'Enriquezca leads con IA',
				'solucao_casos_3_desc'     => 'Active agentes de IA después del envío de formularios para investigar información y calificar contactos automáticamente.',
				'solucao_casos_4_titulo'   => 'Orqueste audiencias inteligentes',
				'solucao_casos_4_desc'     => 'Actualice segmentos automáticamente mediante IA y datos de múltiples sistemas para crear campañas más relevantes.',
				'solucao_casos_5_titulo'   => 'Cierre el ciclo de atribución',
				'solucao_casos_5_desc'     => 'Conecte marketing, CRM y ERP para medir la contribución de las campañas hasta la generación efectiva de ingresos.',
				'solucao_casos_6_titulo'   => 'Automatice los movimientos internos',
				'solucao_casos_6_desc'     => 'Actualice cargos, equipos y permisos cada vez que se produzcan cambios.',
				'solucao_dif_titulo'       => 'Datos listos para actuar',
				'solucao_dif_corpo'        => 'Sustituya las sincronizaciones por lotes por integraciones en tiempo real para acelerar las campañas, reducir las inconsistencias y garantizar que marketing y ventas trabajen con los mismos datos.',
				'solucao_dif_topico_1'     => 'Sincronice leads en menos de 60 segundos',
				'solucao_dif_topico_2'     => 'Elimine los retrasos entre marketing y CRM',
				'solucao_dif_topico_3'     => 'Supervise las integraciones en tiempo real',
			)
		);
	}

	/**
	 * Financeiro.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_financeiro() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su área financiera',
				'solucao_hero_titulo'      => 'Conecte todo el ecosistema financiero.',
				'solucao_hero_corpo'       => 'Integre sistemas ERP, bancos y plataformas de planificación para acelerar los cierres, automatizar las auditorías y mantener sincronizadas todas las unidades de negocio.',
				'solucao_hero_btn2_texto'  => 'Conozca la plataforma',
				'solucao_metrica_1_numero' => '7 días',
				'solucao_metrica_1_rotulo' => 'de tiempo del cierre contable mensual',
				'solucao_metrica_2_numero' => '5x',
				'solucao_metrica_2_rotulo' => 'de aumento en el procesamiento de pedidos',
				'solucao_metrica_3_numero' => '50%',
				'solucao_metrica_3_rotulo' => 'de reducción del tiempo de cierre mensual',
				'solucao_pilares_titulo'   => 'Mayor control de las operaciones financieras',
				'solucao_pilares_1_titulo' => 'Acelere el cierre contable',
				'solucao_pilares_1_desc'   => 'Sincronice la información entre los sistemas ERP y financieros para reducir las tareas manuales y completar el cierre más rápidamente.',
				'solucao_pilares_2_titulo' => 'Automatice las auditorías',
				'solucao_pilares_2_desc'   => 'Registre todos los movimientos con trazabilidad completa para simplificar las auditorías y aumentar la fiabilidad de los procesos.',
				'solucao_pilares_3_titulo' => 'Unifique sus sistemas ERP',
				'solucao_pilares_3_desc'   => 'Mantenga la coherencia de los datos financieros entre distintas unidades de negocio, sucursales y sistemas corporativos.',
				'solucao_logos_texto'      => 'Integramos los principales sistemas ERP, bancos y plataformas financieras utilizados por grandes empresas.',
				'solucao_casos_titulo'     => 'Automatice los principales procesos financieros',
				'solucao_casos_1_titulo'   => 'Consolide los datos contables',
				'solucao_casos_1_desc'     => 'Sincronice la información entre distintos sistemas ERP para consolidar balanzas de comprobación y obtener una visión financiera unificada.',
				'solucao_casos_2_titulo'   => 'Automatice las conciliaciones bancarias',
				'solucao_casos_2_desc'     => 'Integre los bancos mediante conexiones host-to-host para realizar conciliaciones diarias con mayor agilidad y menos intervención manual.',
				'solucao_casos_3_titulo'   => 'Optimice las cuentas por pagar',
				'solucao_casos_3_desc'     => 'Conecte las plataformas de compras y los sistemas ERP para automatizar la conciliación de tres vías y reducir el retrabajo operativo.',
				'solucao_casos_4_titulo'   => 'Reconozca los ingresos automáticamente',
				'solucao_casos_4_desc'     => 'Envíe las ventas aprobadas al ERP en tiempo real y acelere los procesos de contabilización de ingresos.',
				'solucao_casos_5_titulo'   => 'Alimente la planificación financiera',
				'solucao_casos_5_desc'     => 'Actualice automáticamente las plataformas de FP&A con datos del ERP para mejorar las previsiones y los análisis financieros.',
				'solucao_casos_6_titulo'   => 'Automatice los movimientos internos',
				'solucao_casos_6_desc'     => 'Actualice los cargos, equipos y permisos cada vez que haya cambios.',
				'solucao_dif_titulo'       => 'Integraciones bajo su control',
				'solucao_dif_corpo'        => 'Ejecute integraciones dentro de la infraestructura de su empresa para garantizar la soberanía de los datos, un mayor control operativo y el cumplimiento de las políticas corporativas.',
				'solucao_dif_topico_1'     => 'Ejecute integraciones en su propia nube',
				'solucao_dif_topico_2'     => 'Mantenga los datos bajo gobernanza corporativa',
				'solucao_dif_topico_3'     => 'Reduzca los riesgos de incumplimiento normativo financiero',
			)
		);
	}

	/**
	 * Atualização de Sistemas Legados.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_atualizacao_de_sistemas_legados() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'         => 'sustitución del sistema heredado',
				'solucao_hero_titulo'          => 'Reconstruya su arquitectura.',
				'solucao_hero_titulo_destaque' => 'Preserve su operación.',
				'solucao_hero_corpo'           => 'Sustituya plataformas heredadas como TIBCO e IBM MQ por una arquitectura moderna de integración, conservando sus sistemas existentes y manteniendo la operación en funcionamiento durante toda la transición.',
				'solucao_pilares_titulo'       => 'Reconstruya su capa de integración sin reconstruir sus sistemas',
				'solucao_pilares_1_titulo'     => 'Democratice la integración',
				'solucao_pilares_1_desc'       => 'Reduzca la dependencia de especialistas en tecnologías heredadas con una plataforma visual, más fácil de evolucionar y mantener.',
				'solucao_pilares_2_titulo'     => 'Construya sobre estándares abiertos',
				'solucao_pilares_2_desc'       => 'Desarrolle integraciones mediante estándares modernos y portátiles, evitando crear una nueva dependencia tecnológica.',
				'solucao_pilares_3_titulo'     => 'Evolucione hacia eventos en tiempo real',
				'solucao_pilares_3_desc'       => 'Sustituya los procesos por lotes por una arquitectura orientada a eventos, preparada para aplicaciones modernas e integraciones distribuidas.',
				'solucao_casos_titulo'         => 'Integraciones más rápidas, seguras e inteligentes',
				'solucao_casos_1_titulo'       => 'Reconstruya los flujos de TIBCO BusinessWorks',
				'solucao_casos_1_desc'         => 'Transforme las integraciones existentes en flujos visuales más fáciles de mantener y evolucionar.',
				'solucao_casos_2_titulo'       => 'Conecte mainframes sin VPN',
				'solucao_casos_2_desc'         => 'Integre entornos z/OS y AS/400 mediante Runtime, sin modificar la infraestructura de red.',
				'solucao_casos_3_titulo'       => 'Sustituya IBM MQ por eventos',
				'solucao_casos_3_desc'         => 'Convierta las integraciones basadas en colas en una arquitectura orientada a eventos con Kafka.',
				'solucao_casos_4_titulo'       => 'Exponga los ERP heredados mediante API',
				'solucao_casos_4_desc'         => 'Ponga SAP ECC y Oracle EBS a disposición mediante API modernas sin modificar el núcleo de las aplicaciones.',
				'solucao_casos_5_titulo'       => 'Conecte aplicaciones SaaS desde el primer día',
				'solucao_casos_5_desc'         => 'Integre Salesforce, ServiceNow, Workday y otras plataformas en la nueva arquitectura sin depender del antiguo ESB.',
				'solucao_dif_titulo'           => 'Su próximo proyecto no debería comenzar por los sistemas heredados',
				'solucao_dif_corpo'            => 'Reconstruya la capa de integración con una arquitectura moderna sin necesidad de sustituir los sistemas existentes.',
				'solucao_dif_topico_1'         => 'Evolucione la arquitectura sin exponer sistemas críticos',
				'solucao_dif_topico_2'         => 'Modernice los mainframes sin comprometer la seguridad',
				'solucao_dif_topico_3'         => 'Conecte aplicaciones heredadas manteniendo aislado el núcleo del sistema',
			)
		);
	}
	/**
	 * Pedido ao Recebimento.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_pedido_ao_recebimento() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'         => 'del pedido al cobro (o2c)',
				'solucao_hero_titulo'          => 'Conecte ventas, facturación y cobros en',
				'solucao_hero_titulo_destaque' => 'un único flujo',
				'solucao_hero_corpo'           => 'Acelere todo el ciclo de ingresos conectando CRM, ERP, bancos y sistemas de pago en una operación integrada, trazable y sin pasos manuales.',
				'solucao_metrica_1_numero'     => '7 días',
				'solucao_metrica_1_rotulo'     => 'más rápido en su cierre financiero',
				'solucao_metrica_2_numero'     => '95%',
				'solucao_metrica_2_rotulo'     => 'más de rapidez en la creación de pedidos',
				'solucao_metrica_3_numero'     => '6.000',
				'solucao_metrica_3_rotulo'     => 'horas de trabajo manual ahorradas al año',
				'solucao_pilares_titulo'       => 'Reconstruya su arquitectura, no su negocio.',
				'solucao_pilares_1_titulo'     => 'Elimine el trabajo operativo duplicado',
				'solucao_pilares_1_desc'       => 'Automatice el intercambio de datos entre pedidos, facturación y cobros, eliminando los registros manuales.',
				'solucao_pilares_2_titulo'     => 'Cobre más rápido',
				'solucao_pilares_2_desc'       => 'Reduzca el tiempo entre el cierre de la venta, la emisión del cobro y el reconocimiento del ingreso en caja.',
				'solucao_pilares_3_titulo'     => 'Obtenga visibilidad completa',
				'solucao_pilares_3_desc'       => 'Supervise cada etapa, desde el pedido hasta el cobro, con datos coherentes entre todas las áreas.',
				'solucao_casos_titulo'         => 'Integraciones más rápidas, seguras e inteligentes',
				'solucao_casos_1_titulo'       => 'Facture automáticamente',
				'solucao_casos_1_desc'         => 'Convierta los pedidos cerrados en el CRM en facturación y emisión de facturas fiscales en el ERP.',
				'solucao_casos_2_titulo'       => 'Concilie los cobros',
				'solucao_casos_2_desc'         => 'Compare automáticamente los pagos recibidos con los registros de bancos y adquirentes.',
				'solucao_casos_3_titulo'       => 'Emita alertas de morosidad',
				'solucao_casos_3_desc'         => 'Envíe alertas automáticas al equipo comercial cuando se produzcan retrasos en los pagos.',
				'solucao_casos_4_titulo'       => 'Monitore el DSO',
				'solucao_casos_4_desc'         => 'Consolide los indicadores del período medio de cobro en un único panel de gestión.',
				'solucao_casos_5_titulo'       => 'Sincronice las operaciones',
				'solucao_casos_5_desc'         => 'Comparta el estado de los pedidos entre ventas, finanzas y logística en tiempo real.',
				'solucao_casos_6_titulo'       => 'Actualice los datos continuamente',
				'solucao_casos_6_desc'         => 'Propague los cambios entre el CRM, el ERP y los sistemas financieros sin intervención manual.',
				'solucao_dif_titulo'           => 'Garantice la trazabilidad completa durante todo el ciclo financiero',
				'solucao_dif_corpo'            => 'Proteja la información financiera y supervise cada etapa, desde el pedido hasta el cobro, con total transparencia y gobernanza.',
				'solucao_dif_topico_1'         => 'Auditoría completa de los procesos',
				'solucao_dif_topico_2'         => 'Datos protegidos de extremo a extremo',
				'solucao_dif_topico_3'         => 'Historial detallado de las transacciones',
				'solucao_acel_titulo'          => 'Modelo listo para comenzar',
				'solucao_acel_corpo'           => 'Comience rápidamente con un flujo preconfigurado que conecta pedidos, facturación, cobros y conciliación financiera.',
				'solucao_acel_topico_1'        => 'Genere facturas automáticamente',
				'solucao_acel_topico_2'        => 'Emita solicitudes de cobro integradas',
				'solucao_acel_topico_3'        => 'Concilie los cobros con los bancos',
			)
		);
	}

	/**
	 * IA Corporativa.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_ia_corporativa() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'IA corporativa',
				'solucao_hero_titulo'      => 'Sus datos corporativos listos para agentes de IA',
				'solucao_hero_corpo'       => 'Conecte Salesforce, SAP, TOTVS, Senior, ServiceNow y otros sistemas empresariales a cualquier LLM para crear agentes inteligentes que comprenden los datos y ejecutan acciones.',
				'solucao_pilares_titulo'   => 'Transforme los datos en inteligencia operativa',
				'solucao_pilares_1_titulo' => 'Trabaje con datos en tiempo real',
				'solucao_pilares_1_desc'   => 'Permita que los agentes de IA consulten información actualizada de sus sistemas y sustituyan las decisiones basadas en datos obsoletos.',
				'solucao_pilares_2_titulo' => 'Automatice flujos de trabajo complejos',
				'solucao_pilares_2_desc'   => 'Cree agentes capaces de ejecutar múltiples etapas de los procesos, reducir las tareas manuales y agilizar las operaciones.',
				'solucao_pilares_3_titulo' => 'Implemente la seguridad desde el principio',
				'solucao_pilares_3_desc'   => 'Utilice controles de información de identificación personal (PII) y medidas de protección para garantizar que los agentes actúen conforme a las políticas de la empresa.',
				'solucao_diagrama_titulo'  => 'Una nueva forma de conectar la IA con sus sistemas',
				'solucao_casos_titulo'     => 'Aplique IA a los procesos empresariales',
				'solucao_casos_1_titulo'   => 'Cree agentes en tiempo real',
				'solucao_casos_1_desc'     => 'Genere resúmenes inteligentes para los equipos de ventas con información actualizada sobre clientes, operaciones y sistemas corporativos.',
				'solucao_casos_2_titulo'   => 'Conecte la IA con el conocimiento interno',
				'solucao_casos_2_desc'     => 'Utilice RAG con Confluence y SharePoint para generar respuestas basadas en el conocimiento de su empresa.',
				'solucao_casos_3_titulo'   => 'Exponga herramientas mediante MCP',
				'solucao_casos_3_desc'     => 'Convierta las funciones de Salesforce y SAP en herramientas disponibles para agentes de IA autenticados.',
				'solucao_casos_4_titulo'   => 'Automatice las operaciones con IA',
				'solucao_casos_4_desc'     => 'Automatice tareas como la creación de incidentes en ServiceNow sin depender de procesos manuales.',
				'solucao_casos_5_titulo'   => 'Active la IA mediante eventos',
				'solucao_casos_5_desc'     => 'Ejecute modelos de lenguaje automáticamente cuando ocurran eventos, sin necesidad de consultas constantes.',
				'solucao_dif_titulo'       => 'IA conectada con seguridad empresarial',
				'solucao_dif_corpo'        => 'Acceda a entornos críticos sin depender de VPN complejas',
				'solucao_dif_topico_1'     => 'Entorno de ejecución para conexión directa con mainframes',
				'solucao_dif_topico_2'     => 'Menos aprobaciones de infraestructura',
				'solucao_dif_topico_3'     => 'Migración más rápida de sistemas heredados',
			)
		);
	}

	/**
	 * Compras ao Pagamento.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_compras_ao_pagamento() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'de las compras al pago (s2p)',
				'solucao_hero_titulo'      => 'Del proveedor al pago, sin hojas de cálculo de por medio',
				'solucao_hero_corpo'       => 'Conecte compras, ERP, contratos y bancos en un único flujo para controlar cada etapa del ciclo de abastecimiento con trazabilidad.',
				'solucao_metrica_1_numero' => '26.000',
				'solucao_metrica_1_rotulo' => 'horas dedicadas a compras eliminadas',
				'solucao_metrica_2_numero' => '80x',
				'solucao_metrica_2_rotulo' => 'más rápido en el procesamiento de facturas',
				'solucao_metrica_3_numero' => '70%',
				'solucao_metrica_3_rotulo' => 'más rápido en el registro de proveedores',
				'solucao_pilares_titulo'   => 'Control total del ciclo de compras',
				'solucao_pilares_1_titulo' => 'Conecte todo el flujo de compras',
				'solucao_pilares_1_desc'   => 'Integre cotizaciones, aprobaciones, pedidos y pagos en un único proceso conectado y trazable.',
				'solucao_pilares_2_titulo' => 'Elimine las aprobaciones manuales',
				'solucao_pilares_2_desc'   => 'Reduzca la duración del ciclo de compras eliminando la dependencia de correos electrónicos y procesos manuales.',
				'solucao_pilares_3_titulo' => 'Obtenga visibilidad de los gastos',
				'solucao_pilares_3_desc'   => 'Monitore los gastos en tiempo real para tomar decisiones financieras más precisas.',
				'solucao_casos_titulo'     => 'Automatice cada etapa del abastecimiento',
				'solucao_casos_1_titulo'   => 'Genere órdenes de compra automáticamente',
				'solucao_casos_1_desc'     => 'Convierta las solicitudes aprobadas en órdenes de compra en el ERP sin intervención manual.',
				'solucao_casos_2_titulo'   => 'Automatice la conciliación de tres vías',
				'solucao_casos_2_desc'     => 'Valide automáticamente la orden de compra, la recepción y la factura antes de autorizar los pagos.',
				'solucao_casos_3_titulo'   => 'Ejecute pagos automáticamente',
				'solucao_casos_3_desc'     => 'Ejecute pagos a proveedores tras la aprobación y verificación de los documentos necesarios.',
				'solucao_casos_4_titulo'   => 'Consolide los gastos estratégicos',
				'solucao_casos_4_desc'     => 'Unifique los gastos por categoría y proveedor para mejorar las negociaciones y las decisiones de compra.',
				'solucao_casos_5_titulo'   => 'Realice el seguimiento de todo el ciclo de compras',
				'solucao_casos_5_desc'     => 'Supervise cada etapa, desde la solicitud hasta el pago, con un historial completo y visibilidad operativa.',
				'solucao_dif_titulo'       => 'Gobernanza en cada transacción',
				'solucao_dif_corpo'        => 'Garantice el control de las aprobaciones y los pagos con trazabilidad completa y segregación de funciones críticas.',
				'solucao_dif_topico_1'     => 'Historial completo de aprobaciones',
				'solucao_dif_topico_2'     => 'Separación de funciones entre aprobar y pagar',
				'solucao_dif_topico_3'     => 'Control de todo el flujo financiero',
				'solucao_acel_titulo'      => 'Modelo listo para comenzar',
				'solucao_acel_corpo'       => 'Comience rápidamente con un flujo preconfigurado que conecta pedidos, facturación, cobros y conciliación financiera.',
				'solucao_acel_topico_1'    => 'Solicitud → aprobación → orden de compra',
				'solucao_acel_topico_2'    => 'Conciliación de tres vías automatizada',
				'solucao_acel_topico_3'    => 'Pago después de la verificación',
			)
		);
	}

	/**
	 * Jornada do Colaborador.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_jornada_do_colaborador() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'ciclo de vida del colaborador (h2r)',
				'solucao_hero_titulo'      => 'Desde el primer día hasta la desvinculación, todos los sistemas de RR. HH. actualizados.',
				'solucao_hero_corpo'       => 'Orqueste todo el ciclo de vida del colaborador conectando RR. HH., nómina, accesos y beneficios en un único flujo automatizado.',
				'solucao_metrica_1_numero' => '5x',
				'solucao_metrica_1_rotulo' => 'más rápida la toma de decisión de la contratación',
				'solucao_metrica_2_numero' => '75%',
				'solucao_metrica_2_rotulo' => 'más rápida la integración de la fuerza laboral',
				'solucao_metrica_3_numero' => '95%',
				'solucao_metrica_3_rotulo' => 'menos trabajo manual para los usuarios',
				'solucao_pilares_titulo'   => 'Automatice cada etapa del ciclo de vida del colaborador',
				'solucao_pilares_1_titulo' => 'Sincronice eventos automáticamente',
				'solucao_pilares_1_desc'   => 'Actualice todos los sistemas asociados a partir de eventos como incorporaciones, ascensos y desvinculaciones.',
				'solucao_pilares_2_titulo' => 'Agilice la incorporación',
				'solucao_pilares_2_desc'   => 'Reduzca de días a horas el tiempo de habilitación de nuevos colaboradores mediante procesos conectados.',
				'solucao_pilares_3_titulo' => 'Revoque los accesos al finalizar la relación laboral',
				'solucao_pilares_3_desc'   => 'Elimine los riesgos garantizando la revocación automática de los accesos físicos y digitales.',
				'solucao_casos_titulo'     => 'Automatice el ciclo de vida del colaborador',
				'solucao_casos_1_titulo'   => 'Automatice todo el proceso de incorporación',
				'solucao_casos_1_desc'     => 'Conecte el sistema de información de RR. HH. (HRIS), nómina, correo electrónico, accesos, beneficios y LMS en una sola activación.',
				'solucao_casos_2_titulo'   => 'Actualice los cambios de puesto',
				'solucao_casos_2_desc'     => 'Sincronice automáticamente los niveles de acceso y las bandas salariales durante ascensos y movimientos internos.',
				'solucao_casos_3_titulo'   => 'Ejecute desvinculaciones seguras',
				'solucao_casos_3_desc'     => 'Revoque los accesos físicos y lógicos en minutos, reduciendo los riesgos tras la salida del colaborador.',
				'solucao_casos_4_titulo'   => 'Analice los datos de los colaboradores',
				'solucao_casos_4_desc'     => 'Consolide información del ciclo de vida para analizar la rotación de personal y la antigüedad.',
				'solucao_casos_5_titulo'   => 'Conecte los sistemas asociados de RR. HH.',
				'solucao_casos_5_desc'     => 'Garantice que todos los sistemas relacionados reciban actualizaciones sin depender de listas de verificación manuales.',
				'solucao_dif_titulo'       => 'Seguridad en cada cambio de estado',
				'solucao_dif_corpo'        => 'Proteja los datos sensibles de los colaboradores con controles de seguridad y trazabilidad en cada actualización.',
				'solucao_dif_topico_1'     => 'Enmascaramiento de datos personales identificables (PII) en tránsito',
				'solucao_dif_topico_2'     => 'Auditoría completa de los cambios',
				'solucao_dif_topico_3'     => 'Trazabilidad de cada evento',
				'solucao_acel_titulo'      => 'Modelo listo para comenzar',
				'solucao_acel_corpo'       => 'Comience rápidamente con un flujo preconfigurado que conecta pedidos, facturación, cobros y conciliación financiera.',
				'solucao_acel_topico_1'    => 'Evento de RR. HH. → todos los sistemas',
				'solucao_acel_topico_2'    => 'Incorporación automatizada de principio a fin',
				'solucao_acel_topico_3'    => 'Ascensos y desvinculaciones sincronizados',
			)
		);
	}
	/**
	 * Soberania de Dados.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_soberania_de_dados() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'soberanía de datos',
				'solucao_hero_titulo'      => 'Procese y almacene datos donde su operación lo requiera.',
				'solucao_hero_corpo'       => 'Ejecute CLI Connect powered by Boomi dentro del entorno del propio cliente, garantizando que los datos sensibles permanezcan en la jurisdicción definida por la empresa y la normativa.',
				'solucao_pilares_titulo'   => 'Control total sobre la residencia de los datos',
				'solucao_pilares_1_titulo' => 'Implemente en su propio entorno',
				'solucao_pilares_1_desc'   => 'Ejecute integraciones en la nube o en la infraestructura propia del cliente, utilizando AWS, Azure, GCP o un centro de datos interno.',
				'solucao_pilares_2_titulo' => 'Mantenga los datos bajo su control',
				'solucao_pilares_2_desc'   => 'Garantice que la información sensible no circule ni se almacene en entornos compartidos.',
				'solucao_pilares_3_titulo' => 'Cumpla las normativas de datos',
				'solucao_pilares_3_desc'   => 'Cumpla los requisitos de residencia de datos en sectores como el financiero, el sanitario y el público.',
				'solucao_casos_titulo'     => 'Aplique la soberanía de datos en la práctica',
				'solucao_casos_1_titulo'   => 'Implemente por región regulatoria',
				'solucao_casos_1_desc'     => 'Ejecute flujos de datos en la nube o región exigida por las normativas locales de datos.',
				'solucao_casos_2_titulo'   => 'Proteja los datos sensibles',
				'solucao_casos_2_desc'     => 'Procese información financiera y sanitaria sin trasladar los datos fuera de la jurisdicción establecida.',
				'solucao_casos_3_titulo'   => 'Opere en varios países',
				'solucao_casos_3_desc'     => 'Cree arquitecturas multirregión para cumplir las distintas leyes de datos de cada mercado.',
				'solucao_casos_4_titulo'   => 'Demuestre el cumplimiento normativo',
				'solucao_casos_4_desc'     => 'Audite dónde se procesó cada dato para demostrar el control y cumplir los requisitos regulatorios.',
				'solucao_casos_5_titulo'   => 'Controle los entornos críticos',
				'solucao_casos_5_desc'     => 'Mantenga las integraciones en ejecución dentro de la infraestructura elegida por su organización.',
				'solucao_dif_titulo'       => 'Soberanía garantizada por la arquitectura',
				'solucao_dif_corpo'        => 'A diferencia de los entornos compartidos, la plataforma se ejecuta dentro del entorno del cliente, garantizando el control sobre los datos y su procesamiento.',
				'solucao_dif_topico_1'     => 'Entorno dedicado al cliente',
				'solucao_dif_topico_2'     => 'Control sobre el procesamiento y el almacenamiento',
				'solucao_dif_topico_3'     => 'Arquitectura sin uso compartido de datos',
				'solucao_acel_titulo'      => 'Modelo listo para comenzar',
				'solucao_acel_corpo'       => 'Comience rápidamente con un flujo preconfigurado que conecta pedidos, facturación, cobros y conciliación financiera.',
				'solucao_acel_topico_1'    => 'Selección de la región de implementación',
				'solucao_acel_topico_2'    => 'Modelo listo para entornos regulados',
				'solucao_acel_topico_3'    => 'Ejecución en AWS, Azure o GCP',
			)
		);
	}

	/**
	 * Visão 360° do Cliente.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_visao_360_do_cliente() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'visión 360°',
				'solucao_hero_titulo'      => 'Una visión única del cliente en todos los sistemas',
				'solucao_hero_corpo'       => 'Consolide datos de CRM, ERP, soporte y producto en una visión de 360° actualizada en tiempo real para equipos y agentes de IA.',
				'solucao_pilares_titulo'   => 'Transforme datos dispersos en un contexto completo',
				'solucao_pilares_1_titulo' => 'Unifique la identidad del cliente',
				'solucao_pilares_1_desc'   => 'Consolide información de CRM, ERP, soporte y producto para crear un perfil único y coherente.',
				'solucao_pilares_2_titulo' => 'Actualice la información en tiempo real',
				'solucao_pilares_2_desc'   => 'Mantenga la visión del cliente siempre sincronizada, sin depender de cargas por lotes ni de informes desactualizados.',
				'solucao_pilares_3_titulo' => 'Comparta el mismo contexto',
				'solucao_pilares_3_desc'   => 'Ofrezca una visión unificada a los equipos de ventas, soporte, éxito del cliente y agentes de inteligencia artificial.',
				'solucao_casos_titulo'     => 'Ponga al cliente en el centro de las operaciones',
				'solucao_casos_1_titulo'   => 'Resuelva las identidades duplicadas',
				'solucao_casos_1_desc'     => 'Concilie múltiples identificadores entre CRM, ERP y soporte para crear un perfil único del cliente.',
				'solucao_casos_2_titulo'   => 'Unifique el historial del cliente',
				'solucao_casos_2_desc'     => 'Reúna pedidos, solicitudes de soporte y uso del producto en una sola vista para los equipos de éxito del cliente.',
				'solucao_casos_3_titulo'   => 'Proporcione contexto a los agentes de IA',
				'solucao_casos_3_desc'     => 'Facilite información completa del cliente antes de cada interacción automatizada o asistida.',
				'solucao_casos_4_titulo'   => 'Segmente campañas en tiempo real',
				'solucao_casos_4_desc'     => 'Actualice las audiencias de marketing utilizando datos consolidados de todos los sistemas conectados.',
				'solucao_casos_5_titulo'   => 'Mejore las decisiones de atención',
				'solucao_casos_5_desc'     => 'Permita que los equipos consulten el contexto completo del cliente durante cualquier interacción de atención.',
				'solucao_dif_titulo'       => 'Gobernanza de datos unificados',
				'solucao_dif_corpo'        => 'Controle cómo accede cada sistema al perfil unificado del cliente, garantizando el cumplimiento normativo y la calidad de los datos.',
				'solucao_dif_topico_1'     => 'Gobernanza compatible con la LGPD y el RGPD',
				'solucao_dif_topico_2'     => 'Control de lectura y escritura por sistema',
				'solucao_dif_topico_3'     => 'Gestión centralizada de los atributos del cliente',
				'solucao_acel_titulo'      => 'Modelo listo para comenzar',
				'solucao_acel_corpo'       => 'Comience rápidamente con un flujo preconfigurado que conecta pedidos, facturación, cobros y conciliación financiera.',
				'solucao_acel_topico_1'    => 'Resolución automática de identidades',
				'solucao_acel_topico_2'    => 'Visión de 360° actualizada en tiempo real',
				'solucao_acel_topico_3'    => 'Contexto único para equipos e IA',
			)
		);
	}

	/**
	 * Integração Pós-Fusão.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_integracao_pos_fusao() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'integración posfusión',
				'solucao_hero_titulo'      => 'Integre las empresas adquiridas desde el primer día',
				'solucao_hero_corpo'       => 'Conecte sistemas críticos sin abrir puertos en el firewall y acelere la obtención de sinergias mientras se lleva a cabo la consolidación de TI.',
				'solucao_pilares_titulo'   => 'Acelere los resultados tras una adquisición',
				'solucao_pilares_1_titulo' => 'Active los sistemas antes del cierre',
				'solucao_pilares_1_desc'   => 'Habilite los sistemas de identidad, nómina y ERP antes de que concluya la operación para garantizar la continuidad operativa.',
				'solucao_pilares_2_titulo' => 'Logre las sinergias dentro del plazo previsto',
				'solucao_pilares_2_desc'   => 'Conecte entornos con dos ERP y cumpla los objetivos de integración sin esperar a una consolidación completa.',
				'solucao_pilares_3_titulo' => 'Reutilice integraciones en nuevas adquisiciones',
				'solucao_pilares_3_desc'   => 'Cree componentes reutilizables para acelerar nuevas integraciones y mantener estándares uniformes entre empresas.',
				'solucao_casos_titulo'     => 'Integre las operaciones sin retrasar el negocio',
				'solucao_casos_1_titulo'   => 'Unifique las identidades corporativas',
				'solucao_casos_1_desc'     => 'Conecte Entra ID y Okta para habilitar el inicio de sesión único para los empleados de las empresas integradas.',
				'solucao_casos_2_titulo'   => 'Sincronice múltiples ERP',
				'solucao_casos_2_desc'     => 'Integre SAP y Oracle Fusion durante la transición sin depender de la consolidación definitiva de los sistemas.',
				'solucao_casos_3_titulo'   => 'Consolide los datos de RR. HH.',
				'solucao_casos_3_desc'     => 'Conecte Workday y Oracle HCM para unificar procesos e información después de la fusión.',
				'solucao_casos_4_titulo'   => 'Migre su CRM',
				'solucao_casos_4_desc'     => 'Transfiera información comercial entre plataformas sin interrumpir las relaciones con los clientes.',
				'solucao_casos_5_titulo'   => 'Unifique los datos analíticos',
				'solucao_casos_5_desc'     => 'Conecte Snowflake y BigQuery para crear una visión consolidada de las operaciones combinadas.',
				'solucao_dif_titulo'       => 'Integración segura desde el primer día',
				'solucao_dif_corpo'        => 'Conecte rápidamente los sistemas adquiridos mediante una arquitectura diseñada para entornos corporativos, sin depender de cambios complejos en la infraestructura.',
				'solucao_dif_topico_1'     => 'Entorno de ejecución con conexiones exclusivamente salientes',
				'solucao_dif_topico_2'     => 'Despliegue multinube o Kubernetes administrado',
				'solucao_dif_topico_3'     => 'Más de 300 conectores sin costo adicional',
			)
		);
	}

	/**
	 * Centro de Excelência em Integração.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_centro_de_excelencia_em_integracao() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'centro de excelencia en integración',
				'solucao_hero_titulo'      => 'Convierta las integraciones en un activo reutilizable de su empresa',
				'solucao_hero_corpo'       => 'Cree un Centro de Excelencia en Integración con un catálogo compartido, estándares de desarrollo y gobernanza para acelerar nuevos proyectos.',
				'solucao_pilares_titulo'   => 'Estandarice las integraciones en toda la organización',
				'solucao_pilares_1_titulo' => 'Reutilice las integraciones existentes',
				'solucao_pilares_1_desc'   => 'Centralice pipelines y componentes reutilizables para reducir el retrabajo y acelerar nuevos proyectos.',
				'solucao_pilares_2_titulo' => 'Estandarice el desarrollo',
				'solucao_pilares_2_desc'   => 'Defina estándares uniformes para la nomenclatura, la autenticación y la gestión de errores en todas las integraciones.',
				'solucao_pilares_3_titulo' => 'Fortalezca la gobernanza',
				'solucao_pilares_3_desc'   => 'Controle quién crea, modifica y publica integraciones críticas mediante procesos de aprobación estandarizados.',
				'solucao_casos_titulo'     => 'Escale las integraciones con gobernanza',
				'solucao_casos_1_titulo'   => 'Centralice las integraciones reutilizables',
				'solucao_casos_1_desc'     => 'Ponga a disposición un catálogo interno de integraciones para acelerar cualquier proyecto nuevo.',
				'solucao_casos_2_titulo'   => 'Estandarice los errores y los reintentos',
				'solucao_casos_2_desc'     => 'Garantice que todos los pipelines utilicen las mismas reglas de gestión y recuperación ante fallos.',
				'solucao_casos_3_titulo'   => 'Apruebe las integraciones antes de ponerlas en producción',
				'solucao_casos_3_desc'     => 'Implemente flujos de revisión y aprobación para garantizar la calidad y el cumplimiento antes del despliegue.',
				'solucao_casos_4_titulo'   => 'Supervise los costos y el rendimiento',
				'solucao_casos_4_desc'     => 'Centralice las métricas de uso, rendimiento y consumo para optimizar continuamente sus integraciones.',
				'solucao_casos_5_titulo'   => 'Evite las integraciones duplicadas',
				'solucao_casos_5_desc'     => 'Permita que los equipos reutilicen componentes existentes en lugar de reconstruir flujos ya desarrollados.',
				'solucao_dif_titulo'       => 'Gobernanza para integraciones críticas',
				'solucao_dif_corpo'        => 'Implemente controles que garanticen seguridad, trazabilidad y calidad durante todo el ciclo de desarrollo de las integraciones.',
				'solucao_dif_topico_1'     => 'Control de acceso basado en roles',
				'solucao_dif_topico_2'     => 'Flujo de revisión y aprobación',
				'solucao_dif_topico_3'     => 'Auditoría de cambios en los pipelines',
				'solucao_acel_titulo'      => 'Modelo listo para comenzar',
				'solucao_acel_corpo'       => 'Comience rápidamente con un flujo preconfigurado que conecta pedidos, facturación, cobros y conciliación financiera.',
				'solucao_acel_topico_1'    => 'Catálogo de componentes reutilizables',
				'solucao_acel_topico_2'    => 'Estándares uniformes para nuevos proyectos',
				'solucao_acel_topico_3'    => 'Gobernanza lista para escalar',
			)
		);
	}
}
