<?php
/**
 * Seed — texto em espanhol das landings de solução: CRM, atendimento e comércio.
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
 * CRM, atendimento e comércio — texto em espanhol.
 */
trait Cliconnect_Seed_Es_Solucoes_Plataformas {


	/**
	 * Salesforce.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_salesforce() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'      => 'Agende una demostración',
				'solucao_casos_cta_texto'      => 'Agende una demostración',
				'solucao_selos_corpo'          => 'Sus datos, procesos e integraciones, protegidos por los más altos estándares globales.',
				'solucao_acel_btn_texto'       => 'Empezar ahora',
				'solucao_faq_titulo'           => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'         => 'Para su Salesforce',
				'solucao_hero_titulo'          => 'Salesforce sin barreras.',
				'solucao_hero_titulo_destaque' => 'Integración sin límites.',
				'solucao_hero_corpo'           => 'Conecte Salesforce a cualquier ERP o base de datos con total flexibilidad y elimine los límites de su arquitectura de datos.',
				'solucao_pilares_titulo'       => "Integraciones más rápidas,\nseguras e inteligentes",
				'solucao_pilares_1_titulo'     => 'Flujos de aprobación automatizados',
				'solucao_pilares_1_desc'       => 'Active flujos de aprobación automáticamente siempre que haya cambios en Salesforce.',
				'solucao_pilares_2_titulo'     => 'Operaciones masivas auditables',
				'solucao_pilares_2_desc'       => 'Ejecute operaciones masivas con trazabilidad completa, auditoría centralizada y mayor seguridad para cambios a gran escala.',
				'solucao_pilares_3_titulo'     => 'Integración segura con entornos internos',
				'solucao_pilares_3_desc'       => 'Conecte Salesforce a los sistemas internos de la empresa sin abrir puertos en el firewall, preservando la seguridad de la infraestructura corporativa.',
				'solucao_casos_titulo'         => "Integraciones más rápidas,\nseguras e inteligentes",
				'solucao_casos_1_titulo'       => 'Lead-to-Quote',
				'solucao_casos_1_desc'         => 'Automatice el proceso desde la generación del lead hasta la creación de la propuesta comercial, conectando Salesforce con las herramientas responsables de la cualificación, aprobación y ventas.',
				'solucao_casos_2_titulo'       => 'Sincronización de pedidos',
				'solucao_casos_2_desc'         => 'Mantenga pedidos, clientes y productos sincronizados entre Salesforce y ERPs como SAP o NetSuite mediante integraciones en tiempo real o programadas.',
				'solucao_casos_3_titulo'       => 'Hub para múltiples organizaciones de Salesforce',
				'solucao_casos_3_desc'         => 'Centralice las integraciones de diferentes entornos de Salesforce en una única arquitectura, simplificando la gobernanza y reduciendo la complejidad operativa.',
				'solucao_casos_4_titulo'       => 'Audiencias para Marketing',
				'solucao_casos_4_desc'         => 'Comparta segmentos y audiencias automáticamente entre Salesforce y las plataformas de marketing, manteniendo las campañas siempre actualizadas.',
				'solucao_casos_5_titulo'       => 'Integración con Data Warehouse',
				'solucao_casos_5_desc'         => 'Envíe información de Salesforce a plataformas analíticas como Snowflake y BigQuery para consolidar indicadores y respaldar decisiones basadas en datos.',
				'solucao_dif_titulo'           => 'Una arquitectura preparada para entornos corporativos',
				'solucao_dif_corpo'            => 'Independientemente de la tecnología utilizada por su empresa, CLI Connect aplica las mejores prácticas de integración para garantizar seguridad, gobernanza y alta disponibilidad, respetando las particularidades de cada sistema.',
				'solucao_dif_topico_1'         => 'Soporte completo para las API REST de Salesforce',
				'solucao_dif_topico_2'         => 'Automatice eventos con la Subscription API.',
				'solucao_dif_topico_3'         => 'Autentique integraciones con JWT Bearer Flow.',
				'solucao_plat_titulo'          => 'Un único entorno para conectar todo el ecosistema',
				'solucao_plat_corpo'           => 'Conecte Salesforce con los demás sistemas de la empresa en una única plataforma y elimine integraciones aisladas, procesos manuales y retrabajo a medida que evoluciona su ecosistema.',
				'solucao_plat_topico_1'        => 'Centralice todo su ecosistema',
				'solucao_plat_topico_2'        => 'Elimine las integraciones aisladas',
				'solucao_plat_topico_3'        => 'Evolucione sin aumentar la complejidad',
				'solucao_acel_titulo'          => 'Modelo listo para empezar',
				'solucao_acel_corpo'           => 'Utilice un modelo listo para sincronizar clientes, productos, pedidos u oportunidades entre Salesforce y el ERP.',
				'solucao_acel_topico_1'        => 'Registro de clientes',
				'solucao_acel_topico_2'        => 'Sincronización de pedidos',
				'solucao_acel_topico_3'        => 'Actualización de productos',
			)
		);
	}

	/**
	 * Salesforce Sales Cloud.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_salesforce_sales_cloud() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_casos_cta_texto'  => 'Agende una demostración',
				'solucao_selos_titulo'     => 'Lideramos el mercado en materia de cumplimiento y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos por los más altos estándares globales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'     => 'para su Salesforce Sales Cloud',
				'solucao_hero_titulo'      => 'Conecte Salesforce Sales Cloud con el ERP y acelere todo el ciclo de ventas',
				'solucao_hero_corpo'       => 'Automatice el recorrido del lead hasta la facturación integrando Sales Cloud con el ERP, CPQ, el sistema financiero y los demás sistemas de la empresa, eliminando el retrabajo y garantizando datos sincronizados en cada etapa de la venta.',
				'solucao_pilares_titulo'   => 'Conecte todo el recorrido comercial',
				'solucao_pilares_1_titulo' => 'Automatice desde el lead hasta la facturación',
				'solucao_pilares_1_desc'   => 'Conecte marketing, CRM, CPQ, ERP y el sistema financiero para transformar oportunidades en pedidos sin procesos manuales.',
				'solucao_pilares_2_titulo' => 'Sincronice ventas y ERP',
				'solucao_pilares_2_desc'   => 'Mantenga oportunidades, cuentas, clientes y pedidos actualizados entre Salesforce y el ERP de forma bidireccional.',
				'solucao_pilares_3_titulo' => 'Active procesos en tiempo real',
				'solucao_pilares_3_desc'   => 'Active aprobaciones, notificaciones y automatizaciones inmediatamente cada vez que se modifique un registro importante en Salesforce.',
				'solucao_casos_titulo'     => 'Automatice los principales procesos de Sales Cloud',
				'solucao_casos_1_titulo'   => 'Automatice el proceso Lead-to-Quote',
				'solucao_casos_1_desc'     => 'Conecte marketing, Sales Cloud y CPQ para acelerar la generación de propuestas y reducir las etapas manuales.',
				'solucao_casos_2_titulo'   => 'Sincronice pedidos con el ERP',
				'solucao_casos_2_desc'     => 'Actualice automáticamente los pedidos del ERP en Sales Cloud mediante procesos programados o en tiempo real.',
				'solucao_casos_3_titulo'   => 'Genere pedidos automáticamente',
				'solucao_casos_3_desc'     => 'Transforme las oportunidades ganadas en pedidos en el ERP sin volver a capturar datos ni requerir intervención operativa.',
				'solucao_casos_4_titulo'   => 'Conecte múltiples organizaciones de Salesforce',
				'solucao_casos_4_desc'     => 'Centralice los datos entre diferentes instancias de Salesforce y mantenga sincronizada la información comercial.',
				'solucao_casos_5_titulo'   => 'Reciba alertas de oportunidades',
				'solucao_casos_5_desc'     => 'Active notificaciones y procesos cada vez que las oportunidades cambien de etapa durante la negociación.',
				'solucao_dif_titulo'       => 'Integraciones de Salesforce listas para producción',
				'solucao_dif_corpo'        => 'Utilice las principales operaciones de la REST API, eventos en tiempo real y autenticación segura para crear integraciones escalables sin comprometer la arquitectura de Salesforce.',
				'solucao_dif_topico_1'     => 'Utilice las API oficiales de Salesforce',
				'solucao_dif_topico_2'     => 'Automatice eventos en tiempo real',
				'solucao_dif_topico_3'     => 'Proteja las conexiones con JWT Bearer Flow',
				'solucao_plat_titulo'      => 'Centralice todo el recorrido comercial en una sola plataforma',
				'solucao_plat_corpo'       => 'Sales Cloud depende del ERP, CPQ y la facturación para completar una venta. Centralice todas estas integraciones en una sola plataforma para reducir costos, simplificar la arquitectura y acelerar nuevas automatizaciones.',
				'solucao_plat_topico_1'    => 'Centralice las integraciones del ciclo comercial',
				'solucao_plat_topico_2'    => 'Reutilice flujos entre diferentes proyectos',
				'solucao_plat_topico_3'    => 'Reduzca la dependencia de desarrollos específicos',
				'solucao_acel_titulo'      => 'Comience con automatizaciones ya estructuradas',
				'solucao_acel_corpo'       => 'Utilice un modelo preconfigurado para automatizar todo el recorrido entre Sales Cloud, CPQ y ERP, reduciendo el tiempo de implementación y acelerando la generación de valor.',
				'solucao_acel_topico_1'    => 'Implemente integraciones en pocos días',
				'solucao_acel_topico_2'    => 'Reutilice modelos ya validados',
				'solucao_acel_topico_3'    => 'Adapte los flujos a su proceso comercial',
			)
		);
	}

	/**
	 * Salesforce Service Cloud.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_salesforce_service_cloud() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_casos_cta_texto'  => 'Agende una demostración',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'     => 'para su Salesforce Service Cloud',
				'solucao_hero_titulo'      => 'Conecte Salesforce Service Cloud y brinde una atención con contexto completo',
				'solucao_hero_corpo'       => 'Integre Service Cloud con el ERP, facturación, field service y canales de atención para que su equipo resuelva casos más rápidamente, sin tener que alternar entre sistemas.',
				'solucao_pilares_titulo'   => 'Conecte toda la operación de atención',
				'solucao_pilares_1_titulo' => 'Enriquezca cada atención',
				'solucao_pilares_1_desc'   => 'Ponga a disposición datos de pedidos, facturación e historial del cliente directamente en el caso, sin depender de consultas en otros sistemas.',
				'solucao_pilares_2_titulo' => 'Orqueste todos los canales',
				'solucao_pilares_2_desc'   => 'Conecte telefonía, WhatsApp, chat y los demás canales con Service Cloud para centralizar todo el recorrido de atención.',
				'solucao_pilares_3_titulo' => 'Automatice los SLA y los escalonamientos',
				'solucao_pilares_3_desc'   => 'Active reglas, notificaciones y derivaciones automáticamente según los eventos de atención y las integraciones corporativas.',
				'solucao_casos_titulo'     => 'Automatice los principales procesos de atención',
				'solucao_casos_1_titulo'   => 'Enriquezca los casos con datos del ERP',
				'solucao_casos_1_desc'     => 'Muestre información de facturación, pedidos y contratos en tiempo real durante la atención al cliente.',
				'solucao_casos_2_titulo'   => 'Integre los equipos de campo',
				'solucao_casos_2_desc'     => 'Conecte órdenes de servicio y sistemas de field service para dar seguimiento a toda la ejecución de la atención.',
				'solucao_casos_3_titulo'   => 'Automatice los reembolsos',
				'solucao_casos_3_desc'     => 'Active procesos de reversión y reembolso automáticamente después de la resolución de un caso.',
				'solucao_casos_4_titulo'   => 'Sincronice la base de conocimiento',
				'solucao_casos_4_desc'     => 'Mantenga los contenidos actualizados entre Service Cloud y los portales de autoservicio sin procesos manuales.',
				'solucao_casos_5_titulo'   => 'Reciba alertas proactivas de SLA',
				'solucao_casos_5_desc'     => 'Active notificaciones y escalonamientos en tiempo real siempre que un SLA esté en riesgo.',
				'solucao_dif_titulo'       => 'Atención siempre actualizada entre todos los sistemas',
				'solucao_dif_corpo'        => 'Utilice eventos en tiempo real mediante Subscription API para mantener Service Cloud sincronizado con el ERP, facturación y otras aplicaciones, garantizando decisiones basadas en información actualizada.',
				'solucao_dif_topico_1'     => 'Actualice los datos en tiempo real',
				'solucao_dif_topico_2'     => 'Evite información desactualizada durante la atención',
				'solucao_dif_topico_3'     => 'Integre eventos entre todos los sistemas',
				'solucao_plat_titulo'      => 'Una plataforma para centralizar toda la atención',
				'solucao_plat_corpo'       => 'Gran parte del tiempo de atención se pierde consultando otros sistemas. Centralice estas integraciones para ofrecer todo el contexto directamente en Service Cloud y acelerar la resolución de los casos.',
				'solucao_plat_topico_1'    => 'Centralice los datos del cliente',
				'solucao_plat_topico_2'    => 'Reduzca los cambios entre sistemas',
				'solucao_plat_topico_3'    => 'Acelere el tiempo de resolución',
				'solucao_acel_titulo'      => 'Comience con integraciones listas para atención',
				'solucao_acel_corpo'       => 'Utilice un modelo preconfigurado para consultar facturación, pedidos e información del ERP directamente en Service Cloud, reduciendo el tiempo de implementación.',
				'solucao_acel_topico_1'    => 'Implemente consultas rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice modelos validados',
				'solucao_acel_topico_3'    => 'Adapte los flujos a su negocio',
			)
		);
	}

	/**
	 * Salesforce Marketing Cloud.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_salesforce_marketing_cloud() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_casos_cta_texto'  => 'Agende una demostración',
				'solucao_selos_titulo'     => 'Lideramos el mercado en materia de compliance y seguridad',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'     => 'para su Salesforce Marketing Cloud',
				'solucao_hero_titulo'      => 'Alimente sus recorridos de marketing con datos en tiempo real de ventas y producto',
				'solucao_hero_corpo'       => 'Conecte Salesforce Marketing Cloud con el CRM, el e-commerce y el data warehouse para crear campañas basadas en comportamientos reales, con datos actualizados en cada interacción con el cliente.',
				'solucao_pilares_titulo'   => 'Transforme datos en recorridos relevantes',
				'solucao_pilares_1_titulo' => 'Active recorridos a partir de eventos reales',
				'solucao_pilares_1_desc'   => 'Active campañas automáticamente a partir de compras, uso de producto e interacciones de soporte.',
				'solucao_pilares_2_titulo' => 'Sincronice audiencias en tiempo real',
				'solucao_pilares_2_desc'   => 'Mantenga listas y segmentos actualizados continuamente entre Marketing Cloud, CRM y ERP.',
				'solucao_pilares_3_titulo' => 'Personalice con datos completos',
				'solucao_pilares_3_desc'   => 'Enriquezca los perfiles de contacto con información de ventas, producto y comportamiento.',
				'solucao_casos_titulo'     => 'Automatice recorridos basados en datos',
				'solucao_casos_1_titulo'   => 'Active recorridos automáticamente',
				'solucao_casos_1_desc'     => 'Active Journey Builder a partir de eventos de e-commerce y ERP en tiempo real.',
				'solucao_casos_2_titulo'   => 'Sincronice audiencias comerciales',
				'solucao_casos_2_desc'     => 'Conecte segmentos continuamente entre Marketing Cloud, Sales Cloud y Service Cloud.',
				'solucao_casos_3_titulo'   => 'Enriquezca los perfiles de clientes',
				'solucao_casos_3_desc'     => 'Añada datos de uso del producto para crear experiencias más personalizadas.',
				'solucao_casos_4_titulo'   => 'Complete la atribución de campañas',
				'solucao_casos_4_desc'     => 'Conecte marketing, CRM y ERP para medir el impacto hasta los ingresos.',
				'solucao_casos_5_titulo'   => 'Aplique el opt-out automáticamente',
				'solucao_casos_5_desc'     => 'Propague las preferencias de contacto entre todos los canales conectados.',
				'solucao_dif_titulo'       => 'Integraciones seguras para datos de marketing',
				'solucao_dif_corpo'        => 'Utilice las API REST y SOAP de Marketing Cloud con controles de consentimiento para garantizar que las preferencias se mantengan sincronizadas en todos los sistemas conectados.',
				'solucao_dif_topico_1'     => 'Utilice las API oficiales REST y SOAP',
				'solucao_dif_topico_2'     => 'Propague los consentimientos entre sistemas',
				'solucao_dif_topico_3'     => 'Controle los opt-outs en todos los canales',
				'solucao_plat_titulo'      => 'Centralice los recorridos con datos conectados',
				'solucao_plat_corpo'       => 'Conecte Marketing Cloud con ventas, producto y soporte en una única plataforma para crear recorridos basados en comportamientos reales, no en listas desactualizadas.',
				'solucao_plat_topico_1'    => 'Conecte eventos reales del negocio',
				'solucao_plat_topico_2'    => 'Elimine las exportaciones manuales de listas',
				'solucao_plat_topico_3'    => 'Unifique los datos entre las áreas comerciales',
				'solucao_acel_titulo'      => 'Comience con recorridos ya estructurados',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para activar recorridos en Journey Builder a partir de eventos del ERP y del e-commerce, acelerando su operación de marketing.',
				'solucao_acel_topico_1'    => 'Configure eventos rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice flujos validados',
				'solucao_acel_topico_3'    => 'Adapte los recorridos al negocio',
			)
		);
	}

	/**
	 * RD Station CRM.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_rd_station_crm() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_casos_cta_texto'  => 'Agende una demostración',
				'solucao_selos_eyebrow'    => 'cumplimiento y seguridad',
				'solucao_selos_titulo'     => 'Lideramos el mercado cuando se trata de cumplimiento y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos por los más altos estándares globales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'     => 'para su RD Station',
				'solucao_hero_titulo'      => 'Conecte RD Station CRM con el ERP y el marketing sin depender de hojas de cálculo',
				'solucao_hero_corpo'       => 'Automatice la conexión entre ventas, ERP, e-commerce y herramientas de marketing para mantener los datos sincronizados, eliminar el retrabajo manual y acompañar el crecimiento de la operación comercial.',
				'solucao_pilares_titulo'   => 'Escale su operación comercial conectada',
				'solucao_pilares_1_titulo' => 'Sincronice las ventas con el ERP',
				'solucao_pilares_1_desc'   => 'Convierta los negocios cerrados en RD Station CRM en pedidos en el ERP sin volver a ingresar datos ni realizar procesos manuales.',
				'solucao_pilares_2_titulo' => 'Enriquezca los leads automáticamente',
				'solucao_pilares_2_desc'   => 'Complete la información comercial utilizando datos de otros sistemas y ofrezca un enfoque más personalizado.',
				'solucao_pilares_3_titulo' => 'Conecte sistemas en crecimiento',
				'solucao_pilares_3_desc'   => 'Estructure integraciones entre CRM, ERP y aplicaciones digitales a medida que evoluciona su operación comercial.',
				'solucao_casos_titulo'     => 'Automatice procesos del ciclo comercial',
				'solucao_casos_1_titulo'   => 'Envíe los negocios ganados al ERP',
				'solucao_casos_1_desc'     => 'Sincronice las oportunidades cerradas de RD Station CRM directamente para crear pedidos en el ERP.',
				'solucao_casos_2_titulo'   => 'Enriquezca los datos de los leads',
				'solucao_casos_2_desc'     => 'Combine información de producto, soporte y otros sistemas para generar mejores oportunidades comerciales.',
				'solucao_casos_3_titulo'   => 'Conecte el historial de compras',
				'solucao_casos_3_desc'     => 'Integre plataformas de e-commerce con el CRM para visualizar toda la relación con el cliente.',
				'solucao_casos_4_titulo'   => 'Consolide los datos para BI',
				'solucao_casos_4_desc'     => 'Centralice la información del embudo comercial en plataformas analíticas para tomar decisiones más rápidas.',
				'solucao_casos_5_titulo'   => 'Distribuya los leads automáticamente',
				'solucao_casos_5_desc'     => 'Asigne las oportunidades entre los equipos comerciales según las reglas definidas por la operación.',
				'solucao_dif_titulo'       => 'Integraciones seguras con la API oficial',
				'solucao_dif_corpo'        => 'Conecte RD Station CRM utilizando las API oficiales, tokens individuales por cuenta y permisos controlados para garantizar seguridad y gobernanza.',
				'solucao_dif_topico_1'     => 'Utilice la API REST oficial de RD Station',
				'solucao_dif_topico_2'     => 'Controle los accesos mediante permisos',
				'solucao_dif_topico_3'     => 'Proteja las conexiones con tokens individuales',
				'solucao_plat_titulo'      => 'Centralice sus conexiones comerciales en una única plataforma',
				'solucao_plat_corpo'       => 'Las empresas en crecimiento conectan RD Station, ERP locales y nuevos sistemas sin una capa profesional de integración. Centralice los procesos para reducir el retrabajo y evolucionar de forma segura.',
				'solucao_plat_topico_1'    => 'Conecte CRM y ERP a escala',
				'solucao_plat_topico_2'    => 'Reduzca los procesos manuales con automatizaciones',
				'solucao_plat_topico_3'    => 'Haga evolucionar sus sistemas sin cambiar de herramientas',
				'solucao_acel_titulo'      => 'Comience con una integración lista para usar',
				'solucao_acel_corpo'       => 'Utilice un modelo estructurado para sincronizar los negocios cerrados de RD Station CRM con el ERP y acelere la generación de valor comercial.',
				'solucao_acel_topico_1'    => 'Implemente flujos comerciales validados',
				'solucao_acel_topico_2'    => 'Sincronice las ventas automáticamente',
				'solucao_acel_topico_3'    => 'Adapte las reglas a su proceso',
			)
		);
	}

	/**
	 * RD Station Marketing.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_rd_station_marketing() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_casos_cta_texto'  => 'Agende una demostración',
				'solucao_selos_eyebrow'    => 'cumplimiento y seguridad',
				'solucao_selos_titulo'     => 'Lideramos el mercado en cumplimiento y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos conforme a los más altos estándares globales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'     => 'para su RD Station Marketing',
				'solucao_hero_titulo'      => 'Automatice su marketing con datos de ventas y productos en tiempo real',
				'solucao_hero_corpo'       => 'Conecte RD Station Marketing con su CRM, ERP y herramientas de analítica para convertir leads en oportunidades con datos actualizados en cada etapa del embudo comercial.',
				'solucao_pilares_titulo'   => 'Conecte marketing con el ciclo comercial',
				'solucao_pilares_1_titulo' => 'Sincronice leads calificados',
				'solucao_pilares_1_desc'   => 'Envíe MQL y SQL automáticamente al CRM de ventas, sin retrasos ni procesos manuales.',
				'solucao_pilares_2_titulo' => 'Capture eventos de conversión',
				'solucao_pilares_2_desc'   => 'Utilice webhooks y la API REST para reaccionar rápidamente ante interacciones relevantes de los clientes.',
				'solucao_pilares_3_titulo' => 'Unifique los datos del embudo',
				'solucao_pilares_3_desc'   => 'Conecte marketing, ventas e ingresos para dar seguimiento a todo el recorrido hasta el cierre.',
				'solucao_casos_titulo'     => 'Automatice procesos de marketing y ventas',
				'solucao_casos_1_titulo'   => 'Envíe MQL al CRM',
				'solucao_casos_1_desc'     => 'Sincronice leads calificados de RD Station Marketing con el CRM en tiempo real.',
				'solucao_casos_2_titulo'   => 'Active automatizaciones mediante eventos',
				'solucao_casos_2_desc'     => 'Active flujos de marketing a partir de acciones de producto o ventas.',
				'solucao_casos_3_titulo'   => 'Mida la atribución de campañas',
				'solucao_casos_3_desc'     => 'Conecte las campañas con el CRM y el ERP para dar seguimiento a su impacto hasta los ingresos.',
				'solucao_casos_4_titulo'   => 'Enriquezca los datos de los leads',
				'solucao_casos_4_desc'     => 'Combine información externa para crear perfiles comerciales más completos.',
				'solucao_casos_5_titulo'   => 'Elimine los clientes convertidos',
				'solucao_casos_5_desc'     => 'Retire automáticamente de los flujos de nutrición los contactos que ya se convirtieron en clientes.',
				'solucao_dif_titulo'       => 'Integraciones confiables mediante la API oficial',
				'solucao_dif_corpo'        => 'Conecte RD Station Marketing mediante webhooks y la API REST, con deduplicación de contactos para mantener alineados marketing y ventas.',
				'solucao_dif_topico_1'     => 'Utilice webhooks para eventos en tiempo real',
				'solucao_dif_topico_2'     => 'Conéctese mediante la API REST oficial',
				'solucao_dif_topico_3'     => 'Evite contactos duplicados',
				'solucao_plat_titulo'      => 'Conecte todo el embudo comercial en una sola plataforma',
				'solucao_plat_corpo'       => 'Marketing y ventas pierden eficiencia cuando trabajan con datos desconectados. Centralice las integraciones para dar seguimiento al cliente desde el primer clic hasta la facturación del pedido.',
				'solucao_plat_topico_1'    => 'Unifique los datos de marketing y ventas',
				'solucao_plat_topico_2'    => 'Elimine los cruces manuales de hojas de cálculo',
				'solucao_plat_topico_3'    => 'Conecte todo el recorrido comercial',
				'solucao_acel_titulo'      => 'Comience con leads ya estructurados',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para sincronizar leads calificados de RD Station Marketing con cualquier CRM y agilice el traspaso entre marketing y ventas.',
				'solucao_acel_topico_1'    => 'Conecte MQL automáticamente',
				'solucao_acel_topico_2'    => 'Reutilice flujos ya validados',
				'solucao_acel_topico_3'    => 'Adapte las reglas a su proceso',
			)
		);
	}

	/**
	 * HubSpot CRM.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_hubspot_crm() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su HubSpot',
				'solucao_hero_titulo'      => 'Conecte HubSpot con el ERP y con el resto del embudo comercial',
				'solucao_hero_corpo'       => 'Integre CRM, marketing, e-commerce y facturación para transformar oportunidades en operaciones conectadas sin depender únicamente de las aplicaciones del Marketplace.',
				'solucao_pilares_titulo'   => 'Amplíe el potencial de HubSpot CRM',
				'solucao_pilares_1_titulo' => 'Convierta ventas automáticamente',
				'solucao_pilares_1_desc'   => 'Transforme negocios cerrados en pedidos en el ERP sin reprocesos.',
				'solucao_pilares_2_titulo' => 'Enriquezca los datos comerciales',
				'solucao_pilares_2_desc'   => 'Actualice contactos y empresas con información de otros sistemas.',
				'solucao_pilares_3_titulo' => 'Supere las limitaciones del Marketplace',
				'solucao_pilares_3_desc'   => 'Cree integraciones para escenarios específicos de su negocio.',
				'solucao_casos_titulo'     => 'Automatice procesos de HubSpot CRM',
				'solucao_casos_1_titulo'   => 'Envíe ventas al ERP',
				'solucao_casos_1_desc'     => 'Cree pedidos automáticamente tras el cierre de negocios.',
				'solucao_casos_2_titulo'   => 'Enriquezca contactos automáticamente',
				'solucao_casos_2_desc'     => 'Combine datos de producto, soporte y comportamiento del cliente.',
				'solucao_casos_3_titulo'   => 'Integre el e-commerce con el CRM',
				'solucao_casos_3_desc'     => 'Ponga a disposición el historial de compras para la gestión de la relación comercial.',
				'solucao_casos_4_titulo'   => 'Consolide datos de marketing',
				'solucao_casos_4_desc'     => 'Centralice el embudo comercial y las campañas para el análisis estratégico.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos del CRM a disposición de agentes de IA mediante API gobernadas y servidores MCP.',
				'solucao_dif_titulo'       => 'Integraciones seguras para HubSpot',
				'solucao_dif_corpo'        => 'Utilice la API REST oficial de HubSpot con control de acceso, tokens privados y permisos definidos por alcance.',
				'solucao_dif_topico_1'     => 'Utilice APIs oficiales',
				'solucao_dif_topico_2'     => 'Controle los permisos por alcance',
				'solucao_dif_topico_3'     => 'Proteja los datos comerciales',
				'solucao_plat_titulo'      => 'Conecte todo su ecosistema comercial',
				'solucao_plat_corpo'       => 'Centralice CRM, ERP y sistemas operativos en una única capa de integración para acompañar el crecimiento de la empresa.',
				'solucao_plat_topico_1'    => 'Integre múltiples sistemas',
				'solucao_plat_topico_2'    => 'Escale los procesos comerciales',
				'solucao_plat_topico_3'    => 'Evite conexiones aisladas',
				'solucao_acel_titulo'      => 'Comience con ventas conectadas',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para transformar negocios cerrados en HubSpot en pedidos en el ERP.',
				'solucao_acel_topico_1'    => 'Automatice las ventas rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice flujos comerciales',
				'solucao_acel_topico_3'    => 'Acelere nuevas integraciones',
			)
		);
	}

	/**
	 * Propz.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_propz() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Propz',
				'solucao_hero_titulo'      => 'Conecte la inteligencia de Propz con los datos de su empresa',
				'solucao_hero_corpo'       => 'Integre POS, e-commerce y ERP para potenciar la personalización del retail con datos actualizados y activar ofertas en el canal adecuado.',
				'solucao_pilares_titulo'   => 'Transforme datos en experiencias personalizadas',
				'solucao_pilares_1_titulo' => 'Alimente datos en tiempo real',
				'solucao_pilares_1_desc'   => 'Conecte las ventas del POS, e-commerce y ERP con Propz.',
				'solucao_pilares_2_titulo' => 'Active ofertas automáticamente',
				'solucao_pilares_2_desc'   => 'Envíe campañas personalizadas a canales digitales.',
				'solucao_pilares_3_titulo' => 'Centralice el historial de compras',
				'solucao_pilares_3_desc'   => 'Unifique datos multicanal para comprender a los consumidores.',
				'solucao_casos_titulo'     => 'Automatice procesos de personalización',
				'solucao_casos_1_titulo'   => 'Envíe las ventas a Propz',
				'solucao_casos_1_desc'     => 'Actualice la inteligencia de consumo con datos de ventas.',
				'solucao_casos_2_titulo'   => 'Distribuya ofertas personalizadas',
				'solucao_casos_2_desc'     => 'Active campañas de Propz en aplicaciones, SMS y e-mail.',
				'solucao_casos_3_titulo'   => 'Consolide compras multicanal',
				'solucao_casos_3_desc'     => 'Unifique el historial para segmentar clientes.',
				'solucao_casos_4_titulo'   => 'Mida los resultados de las campañas',
				'solucao_casos_4_desc'     => 'Devuelva los datos de las campañas al CRM y al ERP.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos de los consumidores a disposición de los agentes de IA mediante API gobernadas y servidores MCP.',
				'solucao_dif_titulo'       => 'Integraciones seguras para datos de clientes',
				'solucao_dif_corpo'        => 'Conecte Propz mediante API REST con gobernanza de datos y controles alineados con los requisitos de la LGPD.',
				'solucao_dif_topico_1'     => 'Proteja los datos de los consumidores',
				'solucao_dif_topico_2'     => 'Controle los accesos por integración',
				'solucao_dif_topico_3'     => 'Gestione los datos conforme a la LGPD',
				'solucao_plat_titulo'      => 'Conecte datos y personalización',
				'solucao_plat_corpo'       => 'Centralice la entrada y salida de datos entre Propz, canales digitales y sistemas internos sin procesos manuales.',
				'solucao_plat_topico_1'    => 'Integre canales de activación',
				'solucao_plat_topico_2'    => 'Centralice datos comerciales',
				'solucao_plat_topico_3'    => 'Automatice recorridos personalizados',
				'solucao_acel_titulo'      => 'Comience con un retail personalizado',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar ventas, Propz y canales de activación en un flujo completo.',
				'solucao_acel_topico_1'    => 'Conecte datos rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice flujos de campaña',
				'solucao_acel_topico_3'    => 'Acelere la personalización comercial',
			)
		);
	}

	/**
	 * Zendesk.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_zendesk() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_casos_cta_texto'  => 'Agende una demostración',
				'solucao_selos_titulo'     => 'Lideramos el mercado en materia de compliance y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos por los más altos estándares globales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'     => 'para su Zendesk',
				'solucao_hero_titulo'      => 'Potencie Zendesk creando procesos completos sin aplicaciones adicionales',
				'solucao_hero_corpo'       => 'Conecte Zendesk al ERP, CRM y sistemas de facturación para crear formularios y flujos de atención que consulten y registren información directamente en los sistemas internos.',
				'solucao_pilares_titulo'   => 'Transforme Zendesk en un centro de atención conectado',
				'solucao_pilares_1_titulo' => 'Conecte la atención al cliente con los sistemas internos',
				'solucao_pilares_1_desc'   => 'Integre tickets, formularios y macros de Zendesk directamente con el ERP, CRM y los sistemas de facturación.',
				'solucao_pilares_2_titulo' => 'Reduzca las aplicaciones adicionales',
				'solucao_pilares_2_desc'   => 'Evite depender de aplicaciones de pago del Marketplace para cada nueva integración.',
				'solucao_pilares_3_titulo' => 'Enriquezca los tickets automáticamente',
				'solucao_pilares_3_desc'   => 'Consulte datos de pedidos, clientes y facturas sin salir de la pantalla de atención.',
				'solucao_casos_titulo'     => 'Automatice procesos críticos de atención',
				'solucao_casos_1_titulo'   => 'Automatice las solicitudes de reembolso',
				'solucao_casos_1_desc'     => 'Consulte y registre información financiera en el ERP directamente desde el ticket de Zendesk.',
				'solucao_casos_2_titulo'   => 'Enriquezca los tickets en tiempo real',
				'solucao_casos_2_desc'     => 'Muestre datos de pedidos y facturas del ERP durante la atención al cliente.',
				'solucao_casos_3_titulo'   => 'Cree tickets automáticamente',
				'solucao_casos_3_desc'     => 'Transforme eventos del ERP, e-commerce y monitoreo en tickets de soporte.',
				'solucao_casos_4_titulo'   => 'Sincronice atención y ventas',
				'solucao_casos_4_desc'     => 'Mantenga actualizados los estados de los tickets entre Zendesk y las plataformas CRM.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los tickets y las macros de Zendesk a disposición como herramientas para agentes inteligentes.',
				'solucao_dif_titulo'       => 'Integraciones seguras para la atención al cliente',
				'solucao_dif_corpo'        => 'Conecte Zendesk mediante APIs oficiales con autenticación segura y control de permisos según agentes y departamentos.',
				'solucao_dif_topico_1'     => 'Utilice la API REST de Zendesk',
				'solucao_dif_topico_2'     => 'Proteja las conexiones con OAuth',
				'solucao_dif_topico_3'     => 'Controle los permisos por agente',
				'solucao_plat_titulo'      => 'Centralice las integraciones más allá de Zendesk',
				'solucao_plat_corpo'       => 'Mantenga Zendesk enfocado en la experiencia del cliente mientras la plataforma conecta y transfiere datos entre los sistemas internos sin aplicaciones adicionales.',
				'solucao_plat_topico_1'    => 'Centralice las integraciones de atención al cliente',
				'solucao_plat_topico_2'    => 'Reduzca la dependencia del Marketplace',
				'solucao_plat_topico_3'    => 'Escale los procesos de forma predecible',
				'solucao_acel_titulo'      => 'Comience con procesos ya estructurados',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar tickets de Zendesk al ERP y CRM en procesos de consulta y registro.',
				'solucao_acel_topico_1'    => 'Conecte procesos rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice flujos de atención',
				'solucao_acel_topico_3'    => 'Adapte las integraciones al negocio',
			)
		);
	}

	/**
	 * ServiceNow.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_servicenow() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_casos_cta_texto'  => 'Agende una demostración',
				'solucao_selos_titulo'     => 'Lideramos el mercado en materia de compliance y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos conforme a los más altos estándares globales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'     => 'para su ServiceNow',
				'solucao_hero_titulo'      => 'Potencie ServiceNow sin pagar por más módulos',
				'solucao_hero_corpo'       => 'Cree procesos completos en ServiceNow y conéctelo directamente con su ERP, CRM y sistemas internos sin depender de módulos adicionales de integración.',
				'solucao_pilares_titulo'   => 'Transforme ServiceNow en una central de procesos',
				'solucao_pilares_1_titulo' => 'Cree procesos conectados',
				'solucao_pilares_1_desc'   => 'Utilice catálogos, aprobaciones y flujos conectados con los sistemas internos.',
				'solucao_pilares_2_titulo' => 'Reduzca los costos de licenciamiento',
				'solucao_pilares_2_desc'   => 'Evite módulos de pago para cada nueva integración necesaria.',
				'solucao_pilares_3_titulo' => 'Orqueste procesos de principio a fin',
				'solucao_pilares_3_desc'   => 'Capture solicitudes, valide datos y regístrelos en los sistemas.',
				'solucao_casos_titulo'     => 'Automatice procesos conectados con ServiceNow',
				'solucao_casos_1_titulo'   => 'Automatice el registro de productos',
				'solucao_casos_1_desc'     => 'Cree aprobaciones en ServiceNow y registre los datos en el ERP.',
				'solucao_casos_2_titulo'   => 'Abra incidentes automáticamente',
				'solucao_casos_2_desc'     => 'Reciba eventos de IA y de otros sistemas directamente en ServiceNow.',
				'solucao_casos_3_titulo'   => 'Sincronice la CMDB',
				'solucao_casos_3_desc'     => 'Conecte datos de infraestructura sin Spokes adicionales.',
				'solucao_casos_4_titulo'   => 'Valide aprobaciones en el ERP',
				'solucao_casos_4_desc'     => 'Consulte el presupuesto y el inventario antes de aprobar cambios.',
				'solucao_casos_5_titulo'   => 'Automatice accesos corporativos',
				'solucao_casos_5_desc'     => 'Active el aprovisionamiento a partir de eventos de Recursos Humanos.',
				'solucao_dif_titulo'       => 'Integraciones de ServiceNow con gobernanza completa',
				'solucao_dif_corpo'        => 'Conecte ServiceNow mediante API con autenticación segura y eventos bidireccionales, manteniendo una auditoría centralizada sin depender de conectores de pago.',
				'solucao_dif_topico_1'     => 'Utilice las API oficiales de ServiceNow',
				'solucao_dif_topico_2'     => 'Controle el acceso mediante autenticación',
				'solucao_dif_topico_3'     => 'Audite todos los eventos',
				'solucao_plat_titulo'      => 'Conecte procesos sin limitar el crecimiento',
				'solucao_plat_corpo'       => 'Utilice ServiceNow para orquestar experiencias mientras CLI Connect conecta los sistemas internos sin aumentar los costos de licenciamiento.',
				'solucao_plat_topico_1'    => 'Centralice las integraciones corporativas',
				'solucao_plat_topico_2'    => 'Reduzca la dependencia de Spokes',
				'solucao_plat_topico_3'    => 'Escale nuevos procesos',
				'solucao_acel_titulo'      => 'Comience con procesos ya estructurados',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para crear procesos en ServiceNow y registrar datos directamente en un ERP como TOTVS o SAP.',
				'solucao_acel_topico_1'    => 'Configure procesos rápidamente',
				'solucao_acel_topico_2'    => 'Adapte entidades existentes',
				'solucao_acel_topico_3'    => 'Acelere nuevas automatizaciones',
			)
		);
	}

	/**
	 * Freshservice.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_freshservice() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_casos_cta_texto'  => 'Agende una demostración',
				'solucao_selos_eyebrow'    => 'cumplimiento y seguridad',
				'solucao_selos_titulo'     => 'Lideramos el mercado en cumplimiento y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos conforme a los más altos estándares globales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'     => 'para su Freshservice',
				'solucao_hero_titulo'      => 'Potencie Freshservice creando procesos completos sin nuevos módulos',
				'solucao_hero_corpo'       => 'Conecte Freshservice con sus sistemas internos para crear formularios, aprobaciones y catálogos de servicios que registren la información directamente en el ERP, CRM o bases de datos, reduciendo los costos de licenciamiento.',
				'solucao_pilares_titulo'   => 'Transforme Freshservice en una plataforma de procesos',
				'solucao_pilares_1_titulo' => 'Cree procesos dentro de Freshservice',
				'solucao_pilares_1_desc'   => 'Cree formularios, aprobaciones y catálogos conectados con los sistemas internos de su empresa.',
				'solucao_pilares_2_titulo' => 'Reduzca las licencias adicionales',
				'solucao_pilares_2_desc'   => 'Evite módulos adicionales para integrar los procesos de Freshservice con otras aplicaciones corporativas.',
				'solucao_pilares_3_titulo' => 'Reutilice los workflows creados',
				'solucao_pilares_3_desc'   => 'Convierta cada proceso desarrollado en un flujo reutilizable para nuevas necesidades.',
				'solucao_casos_titulo'     => 'Automatice procesos críticos mediante Freshservice',
				'solucao_casos_1_titulo'   => 'Solicite compras mediante Freshservice',
				'solucao_casos_1_desc'     => 'Cree formularios de compra que registren los pedidos directamente en el ERP, sin módulos adicionales.',
				'solucao_casos_2_titulo'   => 'Automatice los accesos internos',
				'solucao_casos_2_desc'     => 'Conecte el catálogo de servicios con Active Directory u Okta para aprovisionar accesos automáticamente.',
				'solucao_casos_3_titulo'   => 'Automatice el onboarding de colaboradores',
				'solucao_casos_3_desc'     => 'Active simultáneamente las altas en nómina, correo electrónico y sistemas internos mediante Freshservice.',
				'solucao_casos_4_titulo'   => 'Abra tickets automáticamente',
				'solucao_casos_4_desc'     => 'Convierta eventos de monitoreo, RR. HH. y seguridad en tickets del Service Desk.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los tickets y procesos de Freshservice a disposición de agentes inteligentes de soporte.',
				'solucao_dif_titulo'       => 'Integraciones seguras para procesos críticos',
				'solucao_dif_corpo'        => 'Utilice las API REST de Freshservice con autenticación segura y control de acceso para conectar procesos de acuerdo con las políticas internas.',
				'solucao_dif_topico_1'     => 'Utilice las API REST oficiales',
				'solucao_dif_topico_2'     => 'Controle los accesos por departamento',
				'solucao_dif_topico_3'     => 'Proteja las conexiones con API Key',
				'solucao_plat_titulo'      => 'Centralice los procesos sin depender de módulos',
				'solucao_plat_corpo'       => 'Convierta Freshservice en la interfaz de sus procesos, mientras la plataforma de integración conecta y registra los datos en los sistemas internos.',
				'solucao_plat_topico_1'    => 'Centralice los workflows corporativos',
				'solucao_plat_topico_2'    => 'Evite nuevas licencias del proveedor',
				'solucao_plat_topico_3'    => 'Conecte sistemas sin add-ons',
				'solucao_acel_titulo'      => 'Comience con procesos ya estructurados',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar formularios y catálogos de Freshservice con los sistemas internos de forma más rápida.',
				'solucao_acel_topico_1'    => 'Conecte procesos en pocos minutos',
				'solucao_acel_topico_2'    => 'Reutilice workflows ya validados',
				'solucao_acel_topico_3'    => 'Adapte los flujos a su negocio',
			)
		);
	}

	/**
	 * VTEX.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_vtex() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su VTEX',
				'solucao_hero_titulo'      => 'Conecte su e-commerce al ERP en tiempo real',
				'solucao_hero_corpo'       => 'Integre VTEX con el ERP, WMS y sistemas de pago para sincronizar pedidos, inventario y operaciones omnicanal con rapidez y seguridad.',
				'solucao_pilares_titulo'   => 'Escale su operación digital conectada',
				'solucao_pilares_1_titulo' => 'Sincronice los pedidos automáticamente',
				'solucao_pilares_1_desc'   => 'Conecte los pedidos de VTEX con el ERP en tiempo real, sin procesos manuales.',
				'solucao_pilares_2_titulo' => 'Actualice el inventario omnicanal',
				'solucao_pilares_2_desc'   => 'Mantenga sincronizadas las tiendas físicas, los marketplaces y los canales digitales.',
				'solucao_pilares_3_titulo' => 'Aproveche las API nativas de VTEX',
				'solucao_pilares_3_desc'   => 'Utilice una arquitectura API-first para integrar el catálogo, los pedidos y las operaciones.',
				'solucao_casos_titulo'     => 'Automatice las operaciones de e-commerce',
				'solucao_casos_1_titulo'   => 'Sincronice los pedidos con el ERP',
				'solucao_casos_1_desc'     => 'Envíe los pedidos de VTEX al ERP automáticamente para agilizar el procesamiento.',
				'solucao_casos_2_titulo'   => 'Actualice el inventario entre canales',
				'solucao_casos_2_desc'     => 'Conecte la tienda física, el marketplace y el e-commerce con el inventario sincronizado.',
				'solucao_casos_3_titulo'   => 'Integre pagos y finanzas',
				'solucao_casos_3_desc'     => 'Concilie las transacciones digitales con los sistemas financieros internos.',
				'solucao_casos_4_titulo'   => 'Automatice el ship-from-store',
				'solucao_casos_4_desc'     => 'Convierta las tiendas físicas en puntos de fulfillment para pedidos digitales.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos de e-commerce a disposición de los agentes de IA para automatizar la atención y las operaciones.',
				'solucao_dif_titulo'       => 'Integraciones preparadas para escalar',
				'solucao_dif_corpo'        => 'Conecte VTEX mediante API oficiales con autenticación segura para soportar operaciones digitales de gran volumen.',
				'solucao_dif_topico_1'     => 'Utilice VTEX IO y REST API',
				'solucao_dif_topico_2'     => 'Autentique con App Token',
				'solucao_dif_topico_3'     => 'Soporte picos de ventas',
				'solucao_plat_titulo'      => 'Unifique su ecosistema de comercio',
				'solucao_plat_corpo'       => 'Conecte VTEX, ERP, WMS y pagos en una única plataforma para mantener su operación sincronizada durante todo el recorrido de compra.',
				'solucao_plat_topico_1'    => 'Centralice las integraciones comerciales',
				'solucao_plat_topico_2'    => 'Absorba los picos operativos',
				'solucao_plat_topico_3'    => 'Mantenga los sistemas sincronizados',
				'solucao_acel_titulo'      => 'Comience con integraciones de e-commerce',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar VTEX con el ERP mediante pedidos, inventario y procesos fiscales estructurados.',
				'solucao_acel_topico_1'    => 'Conecte las operaciones rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice los flujos comerciales',
				'solucao_acel_topico_3'    => 'Acelere nuevas integraciones',
			)
		);
	}

	/**
	 * Shopify.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_shopify() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Shopify',
				'solucao_hero_titulo'      => 'Conecte su tienda Shopify al ERP sin depender de plugins genéricos',
				'solucao_hero_corpo'       => 'Integre Shopify, el ERP, los sistemas fiscales brasileños y el WMS para automatizar pedidos, inventario y operaciones financieras con reglas adaptadas a su negocio.',
				'solucao_pilares_titulo'   => 'Escale su operación Shopify conectada',
				'solucao_pilares_1_titulo' => 'Cumpla con las normas fiscales brasileñas',
				'solucao_pilares_1_desc'   => 'Conecte Shopify con el sistema fiscal brasileño para automatizar la NF-e y los procesos tributarios específicos.',
				'solucao_pilares_2_titulo' => 'Sincronice el inventario multicanal',
				'solucao_pilares_2_desc'   => 'Mantenga actualizado el inventario entre Shopify, el ERP y los diferentes canales de venta.',
				'solucao_pilares_3_titulo' => 'Integre Shopify Plus',
				'solucao_pilares_3_desc'   => 'Soporte operaciones avanzadas de grandes marcas mediante Shopify o Shopify Plus.',
				'solucao_casos_titulo'     => 'Automatice los procesos de la tienda digital',
				'solucao_casos_1_titulo'   => 'Emita la NF-e automáticamente',
				'solucao_casos_1_desc'     => 'Conecte los pedidos de Shopify con el sistema fiscal para generar documentos electrónicos.',
				'solucao_casos_2_titulo'   => 'Sincronice el inventario multicanal',
				'solucao_casos_2_desc'     => 'Actualice automáticamente la disponibilidad entre el ERP, Shopify y los marketplaces.',
				'solucao_casos_3_titulo'   => 'Concilie los pagos digitales',
				'solucao_casos_3_desc'     => 'Conecte las pasarelas de pago con el área financiera para facilitar las conciliaciones.',
				'solucao_casos_4_titulo'   => 'Automatice las devoluciones',
				'solucao_casos_4_desc'     => 'Integre los procesos de devolución entre Shopify, el ERP y las operaciones internas.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos de la tienda a disposición de los agentes de IA para automatizar la atención y las operaciones.',
				'solucao_dif_titulo'       => 'Integraciones nativas para Shopify',
				'solucao_dif_corpo'        => 'Conecte su operación mediante Shopify Admin API, GraphQL y Webhooks para sincronizar eventos en tiempo real de forma segura.',
				'solucao_dif_topico_1'     => 'Utilice Shopify Admin API',
				'solucao_dif_topico_2'     => 'Capture eventos con Webhooks',
				'solucao_dif_topico_3'     => 'Conecte mediante GraphQL',
				'solucao_plat_titulo'      => 'Supere las limitaciones de las aplicaciones de Shopify',
				'solucao_plat_corpo'       => 'Las aplicaciones de Shopify resuelven escenarios genéricos. Una plataforma de integración dedicada conecta reglas fiscales, múltiples ERP y operaciones complejas.',
				'solucao_plat_topico_1'    => 'Centralice las integraciones comerciales',
				'solucao_plat_topico_2'    => 'Adapte las reglas al negocio',
				'solucao_plat_topico_3'    => 'Reduzca la dependencia de terceros',
				'solucao_acel_titulo'      => 'Comience con una operación Shopify integrada',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar Shopify con el ERP y automatizar la emisión fiscal brasileña desde el inicio.',
				'solucao_acel_topico_1'    => 'Conecte el ERP rápidamente',
				'solucao_acel_topico_2'    => 'Automatice los procesos fiscales',
				'solucao_acel_topico_3'    => 'Acelere nuevas integraciones',
			)
		);
	}

	/**
	 * Magento / Adobe Commerce.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_magento() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Magento',
				'solucao_hero_titulo'      => 'Conecte Magento a su stack corporativo sin multiplicar extensiones',
				'solucao_hero_corpo'       => 'Integre Magento y Adobe Commerce con el ERP, PIM y sistemas de pago para escalar su operación digital sin sobrecargar el núcleo de la plataforma con personalizaciones.',
				'solucao_pilares_titulo'   => 'Escale su comercio digital conectado',
				'solucao_pilares_1_titulo' => 'Integre cualquier arquitectura de Magento',
				'solucao_pilares_1_desc'   => 'Conecte entornos on-premises y Adobe Commerce Cloud mediante una capa centralizada.',
				'solucao_pilares_2_titulo' => 'Sincronice el catálogo y los precios',
				'solucao_pilares_2_desc'   => 'Mantenga actualizados los productos y la información comercial desde el PIM.',
				'solucao_pilares_3_titulo' => 'Conecte los sistemas de pago brasileños',
				'solucao_pilares_3_desc'   => 'Integre múltiples pasarelas de pago con el checkout de la operación digital.',
				'solucao_casos_titulo'     => 'Automatice las operaciones de comercio digital',
				'solucao_casos_1_titulo'   => 'Sincronice los pedidos con el ERP',
				'solucao_casos_1_desc'     => 'Envíe automáticamente los pedidos de Magento al ERP para agilizar el procesamiento.',
				'solucao_casos_2_titulo'   => 'Centralice el catálogo mediante PIM',
				'solucao_casos_2_desc'     => 'Actualice los productos y precios en Magento desde una única fuente.',
				'solucao_casos_3_titulo'   => 'Concilie los pagos automáticamente',
				'solucao_casos_3_desc'     => 'Integre las pasarelas de pago y los sistemas antifraude con el área financiera para reducir discrepancias.',
				'solucao_casos_4_titulo'   => 'Automatice las devoluciones',
				'solucao_casos_4_desc'     => 'Conecte los procesos de devolución y logística inversa con los sistemas internos.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos del e-commerce a disposición de los agentes para automatizar la atención y las operaciones.',
				'solucao_dif_titulo'       => 'Integraciones seguras para Magento',
				'solucao_dif_corpo'        => 'Conecte Magento mediante las API REST y GraphQL, con tokens de integración por alcance para proteger cada acceso.',
				'solucao_dif_topico_1'     => 'Utilice las API REST y GraphQL',
				'solucao_dif_topico_2'     => 'Controle los accesos por alcance',
				'solucao_dif_topico_3'     => 'Proteja las integraciones corporativas',
				'solucao_plat_titulo'      => 'Evolucione sin depender de extensiones',
				'solucao_plat_corpo'       => 'Una capa externa de integración reduce las personalizaciones en Magento, facilita las actualizaciones y conecta los sistemas corporativos con mayor flexibilidad.',
				'solucao_plat_topico_1'    => 'Centralice las integraciones externas',
				'solucao_plat_topico_2'    => 'Reduzca los cambios en el núcleo',
				'solucao_plat_topico_3'    => 'Simplifique futuras actualizaciones',
				'solucao_acel_titulo'      => 'Comience con un comercio integrado',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar Magento o Adobe Commerce con el ERP y el PIM mediante flujos estructurados.',
				'solucao_acel_topico_1'    => 'Conecte los sistemas rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice las integraciones comerciales',
				'solucao_acel_topico_3'    => 'Acelere nuevos proyectos',
			)
		);
	}

	/**
	 * OnBlox (WMS/TMS).
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_onblox() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn2_texto'  => 'Conozca OnBlox',
				'solucao_hero_btn2_url'    => 'https://onblox.com',
				'solucao_hero_eyebrow'     => 'para su onblox',
				'solucao_hero_titulo'      => 'Conecte WMS y TMS con el ERP y las empresas de transporte en tiempo real',
				'solucao_hero_corpo'       => 'Integre OnBlox con los ERP, el e-commerce y las aplicaciones de seguimiento para sincronizar el inventario, las operaciones logísticas y la gestión de flotas sin procesos manuales.',
				'solucao_pilares_titulo'   => 'Conecte toda su operación logística',
				'solucao_pilares_1_titulo' => 'Sincronice el inventario automáticamente',
				'solucao_pilares_1_desc'   => 'Mantenga el inventario sincronizado entre el WMS, el ERP y los canales de venta en tiempo real.',
				'solucao_pilares_2_titulo' => 'Integre la gestión de flotas',
				'solucao_pilares_2_desc'   => 'Conecte el mantenimiento, los documentos y las licencias con los sistemas financieros.',
				'solucao_pilares_3_titulo' => 'Acelere las implementaciones logísticas',
				'solucao_pilares_3_desc'   => 'Reduzca el tiempo de integración con flujos preparados para operaciones logísticas.',
				'solucao_casos_titulo'     => 'Automatice procesos logísticos críticos',
				'solucao_casos_1_titulo'   => 'Sincronice el inventario con el ERP',
				'solucao_casos_1_desc'     => 'Conecte OnBlox con el ERP y los marketplaces para actualizar automáticamente la disponibilidad.',
				'solucao_casos_2_titulo'   => 'Dirija los pedidos automáticamente',
				'solucao_casos_2_desc'     => 'Dirija los pedidos al centro de distribución más adecuado.',
				'solucao_casos_3_titulo'   => 'Conecte el seguimiento de flotas',
				'solucao_casos_3_desc'     => 'Integre las empresas de transporte y las aplicaciones de seguimiento con el ecosistema logístico.',
				'solucao_casos_4_titulo'   => 'Actualice los envíos en tiempo real',
				'solucao_casos_4_desc'     => 'Envíe el estado de preparación y envío directamente al ERP.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos logísticos a disposición de los agentes para automatizar la atención y las operaciones.',
				'solucao_dif_titulo'       => 'Integraciones preparadas para operaciones de alto volumen',
				'solucao_dif_corpo'        => 'Conecte múltiples terminales de captura de datos y dispositivos móviles con un alto volumen de datos para operaciones de almacén y flota.',
				'solucao_dif_topico_1'     => 'Soporte para un alto volumen operativo',
				'solucao_dif_topico_2'     => 'Conecte múltiples dispositivos móviles',
				'solucao_dif_topico_3'     => 'Mantenga los datos sincronizados',
				'solucao_plat_titulo'      => 'Unifique la logística y los sistemas corporativos',
				'solucao_plat_corpo'       => 'Conecte el almacén, la flota, el ERP y el área financiera en una única plataforma para eliminar hojas de cálculo y procesos manuales.',
				'solucao_plat_topico_1'    => 'Centralice los datos logísticos',
				'solucao_plat_topico_2'    => 'Conecte las operaciones con el área financiera',
				'solucao_plat_topico_3'    => 'Elimine las exportaciones manuales',
				'solucao_acel_titulo'      => 'Comience con una logística integrada',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar OnBlox con el ERP y acelerar la automatización de los procesos logísticos.',
				'solucao_acel_topico_1'    => 'Conecte el WMS rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice los flujos logísticos',
				'solucao_acel_topico_3'    => 'Acelere nuevas integraciones',
			)
		);
	}

	/**
	 * Narwal (Comex).
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_narwal() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Narwal',
				'solucao_hero_titulo'      => 'Conecte el comercio exterior al ERP, desde el pedido hasta el despacho aduanero',
				'solucao_hero_corpo'       => 'Integre Narwal con el ERP financiero y los organismos oficiales de comercio exterior para automatizar importaciones, exportaciones y costos operativos sin procesos manuales.',
				'solucao_pilares_titulo'   => 'Conecte toda la operación de comercio exterior',
				'solucao_pilares_1_titulo' => 'Integre pedidos internacionales',
				'solucao_pilares_1_desc'   => 'Conecte las compras y ventas internacionales de Narwal directamente con el ERP corporativo.',
				'solucao_pilares_2_titulo' => 'Sincronice los canales oficiales',
				'solucao_pilares_2_desc'   => 'Integre Siscomex, Siscarga, Mantra y otros entornos de comercio exterior.',
				'solucao_pilares_3_titulo' => 'Automatice los costos de importación',
				'solucao_pilares_3_desc'   => 'Actualice fletes, despachos aduaneros y gastos directamente en el área financiera.',
				'solucao_casos_titulo'     => 'Automatice los procesos de comercio exterior',
				'solucao_casos_1_titulo'   => 'Sincronice los pedidos de importación',
				'solucao_casos_1_desc'     => 'Conecte los procesos de Narwal con el ERP para eliminar registros manuales.',
				'solucao_casos_2_titulo'   => 'Actualice los costos automáticamente',
				'solucao_casos_2_desc'     => 'Envíe los fletes y gastos de despacho aduanero directamente al área financiera.',
				'solucao_casos_3_titulo'   => 'Consolide las operaciones de comercio exterior',
				'solucao_casos_3_desc'     => 'Centralice los datos de diferentes filiales para realizar análisis estratégicos.',
				'solucao_casos_4_titulo'   => 'Realice el seguimiento de los embarques automáticamente',
				'solucao_casos_4_desc'     => 'Genere alertas de ETD y ETA para los sistemas conectados.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos de comercio exterior a disposición de los agentes para que automaticen los procesos administrativos.',
				'solucao_dif_titulo'       => 'Integraciones seguras para comercio exterior',
				'solucao_dif_corpo'        => 'Conecte Narwal mediante API dedicadas con auditoría de las etapas de importación y exportación para un mayor control operativo.',
				'solucao_dif_topico_1'     => 'Integre mediante API dedicadas',
				'solucao_dif_topico_2'     => 'Audite las etapas del proceso',
				'solucao_dif_topico_3'     => 'Proteja las operaciones certificadas',
				'solucao_plat_titulo'      => 'Unifique el comercio exterior y la operación financiera',
				'solucao_plat_corpo'       => 'Conecte embarques, costos y registros financieros para eliminar los controles manuales entre Narwal y el ERP.',
				'solucao_plat_topico_1'    => 'Centralice los datos de comercio exterior',
				'solucao_plat_topico_2'    => 'Automatice los registros financieros',
				'solucao_plat_topico_3'    => 'Reduzca los controles en hojas de cálculo',
				'solucao_acel_titulo'      => 'Comience con el comercio exterior integrado',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar los procesos de Narwal con el ERP financiero y acelerar su operación.',
				'solucao_acel_topico_1'    => 'Conecte los procesos rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice los flujos de importación',
				'solucao_acel_topico_3'    => 'Acelere las integraciones financieras',
			)
		);
	}

	/**
	 * Portal de API / MCP Server.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_portal_de_api() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_casos_cta_texto'  => 'Agende una demostración',
				'solucao_selos_titulo'     => 'Lideramos el mercado en materia de compliance y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos por los más altos estándares globales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'     => 'API y servidor MCP',
				'solucao_hero_titulo'      => 'Transforme cualquier sistema interno en una API o herramienta de IA',
				'solucao_hero_corpo'       => 'Exponga sistemas como ERP, CRM, ITSM y bases de datos como APIs estandarizadas o servidores MCP listos para ser utilizados por aplicaciones, equipos y agentes de IA.',
				'solucao_pilares_titulo'   => 'Democratice el acceso a los sistemas internos',
				'solucao_pilares_1_titulo' => 'Publique APIs sin código adicional',
				'solucao_pilares_1_desc'   => 'Transforme pipelines existentes en APIs REST documentadas y reutilizables en nuevos proyectos.',
				'solucao_pilares_2_titulo' => 'Conecte agentes de IA a los sistemas',
				'solucao_pilares_2_desc'   => 'Exponga procesos como herramientas MCP autenticadas para que los agentes realicen consultas y ejecuten acciones.',
				'solucao_pilares_3_titulo' => 'Centralice la gobernanza de acceso',
				'solucao_pilares_3_desc'   => 'Controle los consumidores, permisos y alcances de cada sistema disponible en el portal.',
				'solucao_casos_titulo'     => 'Amplíe el uso de los sistemas conectados',
				'solucao_casos_1_titulo'   => 'Cree APIs de sistemas corporativos',
				'solucao_casos_1_desc'     => 'Exponga TOTVS, Sankhya o SAP como APIs únicas para consultas y operaciones reutilizables.',
				'solucao_casos_2_titulo'   => 'Conecte agentes de IA al ERP',
				'solucao_casos_2_desc'     => 'Permita que los agentes consulten el inventario y creen pedidos utilizando lenguaje natural.',
				'solucao_casos_3_titulo'   => 'Cree un catálogo interno de APIs',
				'solucao_casos_3_desc'     => 'Ayude a los equipos a descubrir y reutilizar integraciones existentes sin retrabajo.',
				'solucao_casos_4_titulo'   => 'Modernice los accesos a sistemas heredados',
				'solucao_casos_4_desc'     => 'Exponga mainframes y ESB como APIs modernas sin revelar protocolos antiguos.',
				'solucao_casos_5_titulo'   => 'Controle los consumidores de APIs',
				'solucao_casos_5_desc'     => 'Gestione accesos, límites y auditorías por usuario, sistema o agente.',
				'solucao_dif_titulo'       => 'APIs seguras para humanos y agentes',
				'solucao_dif_corpo'        => 'Cada API o servidor MCP publicado hereda la seguridad de la plataforma, con autenticación, control de alcance y protección de datos sensibles.',
				'solucao_dif_topico_1'     => 'Proteja las APIs con autenticación mediante token',
				'solucao_dif_topico_2'     => 'Controle los alcances por consumidor',
				'solucao_dif_topico_3'     => 'Proteja los datos sensibles con guardrails',
				'solucao_plat_titulo'      => 'Unifique el acceso a todos los sistemas',
				'solucao_plat_corpo'       => 'Conecte sus sistemas internos una sola vez y reutilice esas capacidades como APIs o herramientas de IA sin reconstruir integraciones para cada proyecto.',
				'solucao_plat_topico_1'    => 'Centralice el acceso a los sistemas corporativos',
				'solucao_plat_topico_2'    => 'Reutilice las integraciones ya creadas',
				'solucao_plat_topico_3'    => 'Evite nuevos desarrollos redundantes',
				'solucao_acel_titulo'      => 'Transforme integraciones existentes en APIs',
				'solucao_acel_corpo'       => 'Publique pipelines ya creados como endpoints documentados o herramientas MCP sin crear nuevos proyectos de desarrollo.',
				'solucao_acel_topico_1'    => 'Convierta pipelines rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice integraciones existentes',
				'solucao_acel_topico_3'    => 'Ponga APIs a disposición en pocos clics',
			)
		);
	}

	/**
	 * Microsoft Teams.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_microsoft_teams() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Microsoft Teams',
				'solucao_hero_titulo'      => 'Transforme Microsoft Teams en un canal de acción para sus procesos',
				'solucao_hero_corpo'       => 'Conecte aprobaciones, notificaciones y agentes de IA con los sistemas internos para agilizar las decisiones sin depender del correo electrónico ni de procesos manuales.',
				'solucao_pilares_titulo'   => 'Lleve los procesos al lugar donde trabajan los equipos',
				'solucao_pilares_1_titulo' => 'Apruebe procesos en Teams',
				'solucao_pilares_1_desc'   => 'Ejecute aprobaciones directamente mediante tarjetas adaptativas.',
				'solucao_pilares_2_titulo' => 'Interactúe con los sistemas internos',
				'solucao_pilares_2_desc'   => 'Permita que los bots consulten datos corporativos desde Teams.',
				'solucao_pilares_3_titulo' => 'Reduzca los intercambios manuales',
				'solucao_pilares_3_desc'   => 'Sustituya los correos electrónicos por acciones automatizadas.',
				'solucao_casos_titulo'     => 'Automatice procesos dentro de Teams',
				'solucao_casos_1_titulo'   => 'Apruebe solicitudes en Teams',
				'solucao_casos_1_desc'     => 'Envíe al ERP aprobaciones de compras o vacaciones.',
				'solucao_casos_2_titulo'   => 'Genere alertas de incidentes automáticamente',
				'solucao_casos_2_desc'     => 'Notifique a los equipos sobre eventos de ServiceNow o Freshservice.',
				'solucao_casos_3_titulo'   => 'Consulte sistemas con IA',
				'solucao_casos_3_desc'     => 'Permita que los bots consulten inventario y pedidos.',
				'solucao_casos_4_titulo'   => 'Monitoree eventos críticos',
				'solucao_casos_4_desc'     => 'Active alertas de SLA y de operaciones importantes.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos corporativos a disposición de los agentes de IA a través de Teams mediante API gobernadas y servidores MCP.',
				'solucao_dif_titulo'       => 'Integraciones seguras con Microsoft Teams',
				'solucao_dif_corpo'        => 'Conecte Teams mediante Microsoft Graph API y Bot Framework utilizando autenticación de Azure AD, con control por equipo y canal.',
				'solucao_dif_topico_1'     => 'Utilice Microsoft Graph API',
				'solucao_dif_topico_2'     => 'Autentique mediante Azure AD',
				'solucao_dif_topico_3'     => 'Controle el acceso por canal',
				'solucao_plat_titulo'      => 'Conecte comunicación y operaciones',
				'solucao_plat_corpo'       => 'Centralice los eventos de negocio en una única plataforma para acercar los equipos a los sistemas corporativos.',
				'solucao_plat_topico_1'    => 'Integre sistemas internos',
				'solucao_plat_topico_2'    => 'Centralice las notificaciones operativas',
				'solucao_plat_topico_3'    => 'Automatice acciones en Teams',
				'solucao_acel_titulo'      => 'Comience con procesos conectados',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para transformar procesos corporativos en aprobaciones y notificaciones dentro de Teams.',
				'solucao_acel_topico_1'    => 'Configure flujos rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice modelos aprobados',
				'solucao_acel_topico_3'    => 'Acelere las decisiones operativas',
			)
		);
	}

	/**
	 * Thomson Reuters Tax One.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_thomson_reuters_tax_one() {
		return $this->solucao_es(
			array(
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_casos_cta_texto'  => 'Agende una demostración',
				'solucao_selos_eyebrow'    => 'cumplimiento y seguridad',
				'solucao_selos_titulo'     => 'Lideramos el mercado en cumplimiento y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos conforme a los más altos estándares globales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
				'solucao_hero_eyebrow'     => 'para su Tax One',
				'solucao_hero_titulo'      => 'Centralice la gestión tributaria y elimine riesgos fiscales en su empresa',
				'solucao_hero_corpo'       => 'Conecte fácilmente el ecosistema de su empresa con Thomson Reuters Tax One. Unifique el cálculo de impuestos, simplifique las obligaciones fiscales accesorias y garantice la seguridad fiscal.',
				'solucao_pilares_titulo'   => 'Centralice el cálculo fiscal de su operación',
				'solucao_pilares_1_titulo' => 'Centralice las reglas tributarias',
				'solucao_pilares_1_desc'   => 'Aplique el mismo motor de cálculo fiscal en todos los sistemas que generan documentos en su empresa.',
				'solucao_pilares_2_titulo' => 'Reduzca las discrepancias fiscales',
				'solucao_pilares_2_desc'   => 'Mantenga alineados el ERP, el e-commerce y la facturación mediante cálculos tributarios consistentes.',
				'solucao_pilares_3_titulo' => 'Audite cada cálculo realizado',
				'solucao_pilares_3_desc'   => 'Obtenga trazabilidad completa de todas las llamadas realizadas al motor fiscal.',
				'solucao_casos_titulo'     => 'Automatice los principales procesos fiscales',
				'solucao_casos_1_titulo'   => 'Calcule impuestos en el checkout',
				'solucao_casos_1_desc'     => 'Consulte el motor fiscal en tiempo real durante las compras en el e-commerce para aplicar correctamente los impuestos.',
				'solucao_casos_2_titulo'   => 'Conecte múltiples ERP',
				'solucao_casos_2_desc'     => 'Centralice el cálculo fiscal entre SAP, TOTVS, Dynamics y otros ERP de la organización.',
				'solucao_casos_3_titulo'   => 'Reprocese documentos fiscales',
				'solucao_casos_3_desc'     => 'Ejecute cálculos por lotes para conciliar documentos y corregir inconsistencias tributarias.',
				'solucao_casos_4_titulo'   => 'Actualice las reglas fiscales automáticamente',
				'solucao_casos_4_desc'     => 'Sincronice los cambios tributarios entre el motor fiscal y los sistemas de origen.',
				'solucao_casos_5_titulo'   => 'Centralice las auditorías fiscales',
				'solucao_casos_5_desc'     => 'Dé seguimiento a todas las consultas al motor fiscal mediante una única pista de auditoría.',
				'solucao_dif_titulo'       => 'Audite cada cálculo con seguridad fiscal',
				'solucao_dif_corpo'        => 'Centralice todas las llamadas al motor fiscal con control de acceso por sistema de origen y trazabilidad completa para garantizar el cumplimiento tributario.',
				'solucao_dif_topico_1'     => 'Registre todas las llamadas fiscales',
				'solucao_dif_topico_2'     => 'Controle los accesos por sistema de origen',
				'solucao_dif_topico_3'     => 'Garantice la trazabilidad para auditorías',
				'solucao_plat_titulo'      => 'Unifique los cálculos fiscales en una sola plataforma',
				'solucao_plat_corpo'       => 'Las empresas con múltiples ERP necesitan garantizar la aplicación de las mismas reglas tributarias en todos los puntos de emisión. Centralice las conexiones y reduzca el riesgo de cálculos inconsistentes.',
				'solucao_plat_topico_1'    => 'Centralice las reglas entre diferentes ERP',
				'solucao_plat_topico_2'    => 'Estandarice los cálculos entre unidades',
				'solucao_plat_topico_3'    => 'Reduzca el riesgo de sanciones fiscales',
				'solucao_acel_titulo'      => 'Comience con un modelo fiscal listo para usar',
				'solucao_acel_corpo'       => 'Utilice una plantilla de cálculo tributario centralizado para conectar el checkout, el ERP y el motor fiscal con mayor rapidez.',
				'solucao_acel_topico_1'    => 'Conecte múltiples ERP rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice flujos fiscales validados',
				'solucao_acel_topico_3'    => 'Acelere nuevas integraciones tributarias',
			)
		);
	}

	/**
	 * Bionexo.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_bionexo() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Bionexo',
				'solucao_hero_titulo'      => 'Conecte el mayor marketplace B2B de salud a su ERP',
				'solucao_hero_corpo'       => 'Integre compras, contratos y facturación de Bionexo con el ERP financiero y el HIS de la institución para eliminar el retrabajo y garantizar datos sincronizados en toda la operación hospitalaria.',
				'solucao_pilares_titulo'   => 'Conecte las compras hospitalarias con los sistemas internos',
				'solucao_pilares_1_titulo' => 'Sincronice los pedidos automáticamente',
				'solucao_pilares_1_desc'   => 'Conecte los pedidos de Bionexo con el ERP financiero y el inventario sin procesos manuales.',
				'solucao_pilares_2_titulo' => 'Centralice las negociaciones con proveedores',
				'solucao_pilares_2_desc'   => 'Mantenga contratos, precios y condiciones comerciales sincronizados con los sistemas internos.',
				'solucao_pilares_3_titulo' => 'Reduzca el retrabajo operativo',
				'solucao_pilares_3_desc'   => 'Elimine la introducción manual de datos entre el marketplace, el ERP y los sistemas hospitalarios.',
				'solucao_casos_titulo'     => 'Automatice los procesos de compras hospitalarias',
				'solucao_casos_1_titulo'   => 'Sincronice las órdenes de compra',
				'solucao_casos_1_desc'     => 'Envíe los pedidos de Bionexo directamente al ERP hospitalario sin intervención manual.',
				'solucao_casos_2_titulo'   => 'Concilie las facturas automáticamente',
				'solucao_casos_2_desc'     => 'Relacione las facturas recibidas a través del marketplace con los registros financieros internos.',
				'solucao_casos_3_titulo'   => 'Actualice contratos y precios',
				'solucao_casos_3_desc'     => 'Sincronice las negociaciones realizadas con proveedores en el sistema de suministros.',
				'solucao_casos_4_titulo'   => 'Consolide los datos de compras',
				'solucao_casos_4_desc'     => 'Centralice la información para análisis de costos y eficiencia hospitalaria.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga a disposición tickets y macros de Zendesk como herramientas para agentes inteligentes.',
				'solucao_dif_titulo'       => 'Integraciones seguras para el sector salud',
				'solucao_dif_corpo'        => 'Conecte Bionexo mediante APIs oficiales con autenticación segura y protección de datos conforme a los requisitos de la LGPD.',
				'solucao_dif_topico_1'     => 'Utilice la API REST de Bionexo',
				'solucao_dif_topico_2'     => 'Proteja los accesos con tokens',
				'solucao_dif_topico_3'     => 'Proteja los datos conforme a la LGPD',
				'solucao_plat_titulo'      => 'Unifique las compras y los sistemas hospitalarios',
				'solucao_plat_corpo'       => 'Conecte el marketplace, el HIS y el ERP financiero en una única plataforma para eliminar hojas de cálculo y cerrar el ciclo operativo.',
				'solucao_plat_topico_1'    => 'Centralice los flujos de compras',
				'solucao_plat_topico_2'    => 'Conecte múltiples sistemas hospitalarios',
				'solucao_plat_topico_3'    => 'Elimine los procesos manuales',
				'solucao_acel_titulo'      => 'Comience con compras integradas',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar los pedidos de Bionexo con el ERP hospitalario y acelerar la automatización.',
				'solucao_acel_topico_1'    => 'Conecte los pedidos rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice los flujos hospitalarios',
				'solucao_acel_topico_3'    => 'Adapte los procesos internos',
			)
		);
	}

	/**
	 * Tasy.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_tasy() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Tasy',
				'solucao_hero_titulo'      => 'Conecte el núcleo de la operación hospitalaria con todo el ecosistema',
				'solucao_hero_corpo'       => 'Integre Tasy con laboratorios, aseguradoras de salud, el ERP corporativo y agentes de IA para conectar datos asistenciales y financieros sin alterar el core hospitalario.',
				'solucao_pilares_titulo'   => 'Amplíe el valor de los datos de Tasy',
				'solucao_pilares_1_titulo' => 'Aproveche las API estandarizadas de Tasy',
				'solucao_pilares_1_desc'   => 'Utilice Tasy Open API para crear integraciones documentadas, seguras y escalables.',
				'solucao_pilares_2_titulo' => 'Conecte la facturación TISS',
				'solucao_pilares_2_desc'   => 'Integre Tasy con las aseguradoras de salud para automatizar los procesos de facturación.',
				'solucao_pilares_3_titulo' => 'Centralice los datos hospitalarios',
				'solucao_pilares_3_desc'   => 'Unifique la información clínica y financiera para realizar análisis sin alterar el sistema principal.',
				'solucao_casos_titulo'     => 'Automatice procesos hospitalarios críticos',
				'solucao_casos_1_titulo'   => 'Automatice la facturación TISS',
				'solucao_casos_1_desc'     => 'Conecte Tasy con las aseguradoras de salud para agilizar los procesos de facturación.',
				'solucao_casos_2_titulo'   => 'Sincronice los resultados de laboratorio',
				'solucao_casos_2_desc'     => 'Integre los sistemas LIS con la historia clínica para poner los resultados a disposición automáticamente.',
				'solucao_casos_3_titulo'   => 'Concilie los datos financieros',
				'solucao_casos_3_desc'     => 'Conecte Tasy y el ERP corporativo para consolidar la información financiera.',
				'solucao_casos_4_titulo'   => 'Consolide redes hospitalarias',
				'solucao_casos_4_desc'     => 'Estandarice las integraciones entre múltiples unidades y sistemas hospitalarios.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga a disposición datos asistenciales para agentes administrativos sin exponer el core clínico.',
				'solucao_dif_titulo'       => 'Integraciones seguras para datos hospitalarios',
				'solucao_dif_corpo'        => 'Utilice Tasy Open API con autenticación, cifrado y control de acceso para proteger información sensible de salud.',
				'solucao_dif_topico_1'     => 'Utilice las API oficiales de Tasy',
				'solucao_dif_topico_2'     => 'Proteja los datos sensibles de salud',
				'solucao_dif_topico_3'     => 'Controle los accesos conforme a la LGPD',
				'solucao_plat_titulo'      => 'Unifique operaciones hospitalarias complejas',
				'solucao_plat_corpo'       => 'Cree una única capa de integración para conectar múltiples unidades Tasy y sistemas hospitalarios sin personalizar el core asistencial.',
				'solucao_plat_topico_1'    => 'Estandarice las integraciones entre unidades',
				'solucao_plat_topico_2'    => 'Centralice la facturación hospitalaria',
				'solucao_plat_topico_3'    => 'Simplifique la consolidación financiera',
				'solucao_acel_titulo'      => 'Comience con integraciones hospitalarias listas',
				'solucao_acel_corpo'       => 'Utilice un modelo estructurado para conectar Tasy Open API con el ERP financiero y las aseguradoras de salud.',
				'solucao_acel_topico_1'    => 'Conecte sistemas rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice los flujos hospitalarios',
				'solucao_acel_topico_3'    => 'Acelere nuevas integraciones',
			)
		);
	}

	/**
	 * MV.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_mv() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su SOUL MV',
				'solucao_hero_titulo'      => 'Conecte SOUL MV con el ecosistema completo del hospital digital',
				'solucao_hero_corpo'       => 'Integre MV con laboratorios, diagnóstico por imágenes, ERP corporativo y facturación para conectar procesos asistenciales, administrativos y financieros en una única operación.',
				'solucao_pilares_titulo'   => 'Amplíe la conectividad de SOUL MV',
				'solucao_pilares_1_titulo' => 'Integre sistemas asistenciales',
				'solucao_pilares_1_desc'   => 'Conecte RIS, PACS, LIS y portales de exámenes con MV mediante el intercambio de datos en tiempo real.',
				'solucao_pilares_2_titulo' => 'Reduzca las glosas hospitalarias',
				'solucao_pilares_2_desc'   => 'Valide la información de las solicitudes de exámenes antes de su realización y evite inconsistencias.',
				'solucao_pilares_3_titulo' => 'Centralice los datos financieros',
				'solucao_pilares_3_desc'   => 'Consolide la información entre unidades hospitalarias y sistemas corporativos.',
				'solucao_casos_titulo'     => 'Automatice procesos hospitalarios esenciales',
				'solucao_casos_1_titulo'   => 'Integre RIS y PACS con MV',
				'solucao_casos_1_desc'     => 'Consulte alergias e historial clínico durante los exámenes sin cambiar de sistema.',
				'solucao_casos_2_titulo'   => 'Automatice la facturación hospitalaria',
				'solucao_casos_2_desc'     => 'Sincronice la información de facturación y glosas con las aseguradoras de salud.',
				'solucao_casos_3_titulo'   => 'Concilie las finanzas entre unidades',
				'solucao_casos_3_desc'     => 'Conecte MV y el ERP corporativo para consolidar los resultados financieros.',
				'solucao_casos_4_titulo'   => 'Automatice los accesos internos',
				'solucao_casos_4_desc'     => 'Aprovisione accesos en sistemas de apoyo a partir de eventos de MV.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga a disposición datos asistenciales para agentes administrativos sin exponer el core clínico.',
				'solucao_dif_titulo'       => 'Integraciones seguras para el sector salud',
				'solucao_dif_corpo'        => 'Conecte MV mediante API con trazabilidad de auditoría y controles de seguridad para proteger los datos clínicos conforme a la LGPD.',
				'solucao_dif_topico_1'     => 'Utilice las API del sistema MV',
				'solucao_dif_topico_2'     => 'Audite las integraciones hospitalarias',
				'solucao_dif_topico_3'     => 'Proteja los datos clínicos sensibles',
				'solucao_plat_titulo'      => 'Unifique los sistemas de las redes hospitalarias',
				'solucao_plat_corpo'       => 'Centralice las integraciones entre diferentes HIS, ERP y sistemas asistenciales para evitar proyectos duplicados en cada unidad.',
				'solucao_plat_topico_1'    => 'Conecte diferentes plataformas hospitalarias',
				'solucao_plat_topico_2'    => 'Estandarice las integraciones entre unidades',
				'solucao_plat_topico_3'    => 'Reduzca los esfuerzos de mantenimiento',
				'solucao_acel_titulo'      => 'Comience con integraciones hospitalarias listas',
				'solucao_acel_corpo'       => 'Utilice un modelo estructurado para conectar MV, RIS/PACS, LIS y el ERP financiero con mayor rapidez.',
				'solucao_acel_topico_1'    => 'Conecte sistemas rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice los flujos hospitalarios',
				'solucao_acel_topico_3'    => 'Acelere nuevas automatizaciones',
			)
		);
	}
}
