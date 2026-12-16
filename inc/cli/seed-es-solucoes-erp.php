<?php
/**
 * Seed — texto em espanhol das landings de solução: ERPs.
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
 * ERPs — texto em espanhol.
 */
trait Cliconnect_Seed_Es_Solucoes_Erp {

	/**
	 * SAP.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_sap() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su SAP',
				'solucao_hero_titulo'      => 'Acelere su migración a SAP S/4HANA sin comprometer la operación',
				'solucao_hero_corpo'       => 'Conecte SAP al resto de su ecosistema, preserve un entorno Clean Core y lleve a cabo la migración con mayor seguridad, agilidad y previsibilidad.',
				'solucao_pilares_titulo'   => 'Todo lo que necesita para integrar su SAP',
				'solucao_pilares_1_titulo' => 'Migre con confianza',
				'solucao_pilares_1_desc'   => 'Lleve a cabo su migración a SAP S/4HANA con una arquitectura preparada para reducir riesgos, retrabajo e impactos en la operación.',
				'solucao_pilares_2_titulo' => 'Unifique todo el ecosistema',
				'solucao_pilares_2_desc'   => 'Integre SAP, Salesforce, Workday, ServiceNow y otras aplicaciones en una única plataforma, simplificando la gestión de las integraciones.',
				'solucao_pilares_3_titulo' => 'Reduzca los costos de integración',
				'solucao_pilares_3_desc'   => 'Utilice un add-on de SAP homologado, conectores (RFC, IDoc, BAPI) y protocolos (OData, REST, SOAP). Todo ello sin costo adicional.',
				'solucao_casos_titulo'     => 'Automatice los procesos más críticos de SAP',
				'solucao_casos_1_titulo'   => 'Del pedido al cobro de forma integrada',
				'solucao_casos_1_desc'     => 'Sincronice automáticamente oportunidades, pedidos y facturación entre Salesforce y SAP S/4HANA.',
				'solucao_casos_2_titulo'   => 'Migración sin interrupciones',
				'solucao_casos_2_desc'     => 'Gestione el periodo de coexistencia entre SAP ECC y S/4HANA manteniendo ambos sincronizados durante toda la transición.',
				'solucao_casos_3_titulo'   => 'SAP conectado a la IA',
				'solucao_casos_3_desc'     => 'Permita que los agentes de IA consulten información de SAP para agilizar los análisis y las operaciones.',
				'solucao_casos_4_titulo'   => 'Automatice las compras corporativas',
				'solucao_casos_4_desc'     => 'Integre SAP con los principales sistemas de procurement, como Ariba y Coupa, eliminando retrabajo operativo.',
				'solucao_casos_5_titulo'   => 'Envíe datos a Analytics',
				'solucao_casos_5_desc'     => 'Alimente automáticamente plataformas como Snowflake y BigQuery con datos actualizados de SAP.',
				'solucao_dif_titulo'       => 'Integración nativa, segura y preparada para entornos SAP',
				'solucao_dif_corpo'        => 'Conecte su entorno SAP utilizando recursos nativos de la plataforma, preservando la seguridad de la infraestructura y reduciendo la necesidad de componentes intermedios.',
				'solucao_dif_topico_1'     => 'Utilice conectores nativos RFC, BAPI e IDoc.',
				'solucao_dif_topico_2'     => 'Utilice el add-on nativo, SOAP, OData y REST.',
				'solucao_dif_topico_3'     => 'Preserve la arquitectura Clean Core.',
				'solucao_plat_titulo'      => 'Centralice todas las integraciones de su SAP',
				'solucao_plat_corpo'       => 'Sustituya las integraciones aisladas por una plataforma única capaz de conectar SAP, aplicaciones corporativas, datos y automatizaciones con una gobernanza centralizada.',
				'solucao_plat_topico_1'    => 'Reutilice integraciones entre diferentes proyectos.',
				'solucao_plat_topico_2'    => 'Estandarice toda la arquitectura de integración.',
				'solucao_plat_topico_3'    => 'Reduzca los costos de mantenimiento continuo.',
				'solucao_acel_titulo'      => 'Empiece utilizando integraciones ya validadas',
				'solucao_acel_corpo'       => 'Utilice modelos listos para acelerar la implantación de las integraciones más habituales entre SAP y los principales sistemas del mercado.',
				'solucao_acel_topico_1'    => 'Aproveche modelos de Order-to-Cash.',
				'solucao_acel_topico_2'    => 'Reduzca el tiempo de implantación.',
				'solucao_acel_topico_3'    => 'Adapte los flujos a su entorno.',
				'solucao_hero_btn1_texto'  => 'Agende una demostración',
				'solucao_casos_cta_texto'  => 'Agende una demostración',
				'solucao_selos_titulo'     => 'Lideramos el mercado en materia de compliance y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones protegidos por los estándares globales más exigentes.',
				'solucao_acel_btn_texto'   => 'Empezar ahora',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
			)
		);
	}

	/**
	 * SAP Business One.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_sap_business_one() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su SAP B1',
				'solucao_hero_titulo'      => 'Conecte SAP Business One sin exigir un equipo SAP dedicado',
				'solucao_hero_corpo'       => 'Integre SAP B1 con el e-commerce, el CRM y los sistemas fiscales para ampliar su operación con una capa de integración preparada para empresas en crecimiento.',
				'solucao_pilares_titulo'   => 'Escale su SAP Business One conectado',
				'solucao_pilares_1_titulo' => 'Use las API nativas de SAP B1',
				'solucao_pilares_1_desc'   => 'Conecte sistemas a través del Service Layer REST y la DI API oficial.',
				'solucao_pilares_2_titulo' => 'Simplifique las operaciones sin un equipo SAP',
				'solucao_pilares_2_desc'   => 'Automatice los procesos de SAP B1 sin depender de especialistas dedicados.',
				'solucao_pilares_3_titulo' => 'Reutilice las integraciones SAP',
				'solucao_pilares_3_desc'   => 'Adapte componentes ya utilizados en proyectos S/4HANA para B1.',
				'solucao_casos_titulo'     => 'Automatice los procesos de SAP Business One',
				'solucao_casos_1_titulo'   => 'Integre los pedidos del e-commerce',
				'solucao_casos_1_desc'     => 'Envíe los pedidos digitales a SAP B1 sin registros manuales.',
				'solucao_casos_2_titulo'   => 'Automatice los procesos fiscales',
				'solucao_casos_2_desc'     => 'Conecte la emisión fiscal brasileña con SAP Business One.',
				'solucao_casos_3_titulo'   => 'Consolide el inventario de múltiples sucursales',
				'solucao_casos_3_desc'     => 'Centralice la información de inventario entre las diferentes unidades.',
				'solucao_casos_4_titulo'   => 'Conecte el CRM con el ERP',
				'solucao_casos_4_desc'     => 'Sincronice las ventas entre Salesforce, HubSpot y SAP B1.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos de SAP B1 a disposición de los agentes para que automaticen la atención y los análisis.',
				'solucao_dif_titulo'       => 'Integraciones nativas para SAP B1',
				'solucao_dif_corpo'        => 'Utilice el Service Layer REST/OData de SAP Business One con autenticación segura para conectar aplicaciones corporativas.',
				'solucao_dif_topico_1'     => 'Utilice el Service Layer oficial',
				'solucao_dif_topico_2'     => 'Conecte mediante REST y OData',
				'solucao_dif_topico_3'     => 'Proteja las sesiones autenticadas',
				'solucao_plat_titulo'      => 'Prepare su SAP para crecer',
				'solucao_plat_corpo'       => 'Mantenga la misma capa de integración al evolucionar de SAP Business One a S/4HANA o al operar diferentes versiones simultáneamente.',
				'solucao_plat_topico_1'    => 'Reutilice las integraciones SAP',
				'solucao_plat_topico_2'    => 'Evite reconstrucciones futuras',
				'solucao_plat_topico_3'    => 'Estandarice las arquitecturas corporativas',
				'solucao_acel_titulo'      => 'Comience con SAP Business One conectado',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para integrar SAP B1 con el e-commerce, el CRM y los sistemas fiscales con flujos estructurados.',
				'solucao_acel_topico_1'    => 'Conecte los sistemas rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice las integraciones SAP',
				'solucao_acel_topico_3'    => 'Acelere los nuevos proyectos',
				'solucao_hero_btn1_texto'  => 'Programe una demostración',
				'solucao_casos_cta_texto'  => 'Programe una demostración',
				'solucao_selos_titulo'     => 'Lideramos el mercado en compliance y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos por los más altos estándares globales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
			)
		);
	}

	/**
	 * SAP ECC.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_sap_ecc() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su SAP ECC',
				'solucao_hero_titulo'      => 'Conecte su SAP ECC a la nube sin esperar la migración a S/4HANA',
				'solucao_hero_corpo'       => 'Modernice la conectividad de SAP ECC 6.0 integrando sistemas SaaS, e-commerce y aplicaciones corporativas sin sustituir el ERP actual.',
				'solucao_pilares_titulo'   => 'Modernice su SAP ECC en producción',
				'solucao_pilares_1_titulo' => 'Aproveche las integraciones nativas de SAP',
				'solucao_pilares_1_desc'   => 'Conecte ECC mediante RFC, BAPI e IDoc sin modificar los procesos existentes.',
				'solucao_pilares_2_titulo' => 'Proteja su entorno heredado',
				'solucao_pilares_2_desc'   => 'Conecte sistemas externos sin exponer el ECC on-premises a Internet.',
				'solucao_pilares_3_titulo' => 'Conecte aplicaciones modernas',
				'solucao_pilares_3_desc'   => 'Integre Salesforce, e-commerce y SaaS mientras ECC continúa operando.',
				'solucao_casos_titulo'     => 'Conecte procesos de SAP ECC',
				'solucao_casos_1_titulo'   => 'Sincronice pedidos digitales',
				'solucao_casos_1_desc'     => 'Integre el e-commerce con ECC para automatizar la entrada de pedidos.',
				'solucao_casos_2_titulo'   => 'Conecte ECC con el CRM',
				'solucao_casos_2_desc'     => 'Sincronice los datos comerciales entre Salesforce, CRM y ERP.',
				'solucao_casos_3_titulo'   => 'Migre sin interrumpir las operaciones',
				'solucao_casos_3_desc'     => 'Ejecute escenarios en paralelo entre ECC y S/4HANA durante la transición.',
				'solucao_casos_4_titulo'   => 'Ponga a disposición los datos de ECC',
				'solucao_casos_4_desc'     => 'Exponga información de sistemas heredados como APIs modernas para las aplicaciones.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga datos del ECC a disposición de agentes de IA sin exponer el core del sistema.',
				'solucao_dif_titulo'       => 'Conectividad segura para SAP ECC',
				'solucao_dif_corpo'        => 'Utilice RFC, BAPI e IDoc con un Runtime seguro para integrar ECC sin exponer los entornos heredados a Internet.',
				'solucao_dif_topico_1'     => 'Utilice protocolos nativos de SAP',
				'solucao_dif_topico_2'     => 'Proteja las conexiones on-premises',
				'solucao_dif_topico_3'     => 'Evite la exposición externa',
				'solucao_plat_titulo'      => 'Modernice antes de migrar a S/4HANA',
				'solucao_plat_corpo'       => 'La misma plataforma que conecta su futuro S/4HANA conecta su ECC actual, garantizando una evolución continua sin reconstrucciones.',
				'solucao_plat_topico_1'    => 'Conecte ECC hoy',
				'solucao_plat_topico_2'    => 'Prepare la futura migración',
				'solucao_plat_topico_3'    => 'Reutilice las integraciones existentes',
				'solucao_acel_titulo'      => 'Comience con SAP ECC conectado',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar ECC con sistemas SaaS modernos como Salesforce y e-commerce.',
				'solucao_acel_topico_1'    => 'Conecte SaaS rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice patrones de SAP',
				'solucao_acel_topico_3'    => 'Acelere la modernización',
				'solucao_hero_btn1_texto'  => 'Programe una demostración',
				'solucao_casos_cta_texto'  => 'Programe una demostración',
				'solucao_selos_titulo'     => 'Lideramos el mercado en materia de compliance y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones protegidos conforme a los más altos estándares globales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
			)
		);
	}

	/**
	 * Oracle NetSuite.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_oracle_netsuite() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su NetSuite',
				'solucao_hero_titulo'      => 'Conecte NetSuite a su stack sin depender únicamente de SuiteScript',
				'solucao_hero_corpo'       => 'Integre NetSuite con el e-commerce, CRM y sistemas financieros para escalar operaciones globales sin crear personalizaciones específicas para cada integración.',
				'solucao_pilares_titulo'   => 'Escale su NetSuite conectado',
				'solucao_pilares_1_titulo' => 'Utilice las APIs nativas de NetSuite',
				'solucao_pilares_1_desc'   => 'Conecte sistemas mediante SuiteTalk REST/SOAP y RESTlets oficiales.',
				'solucao_pilares_2_titulo' => 'Simplifique las operaciones globales',
				'solucao_pilares_2_desc'   => 'Integre entornos con múltiples subsidiarias mediante una arquitectura centralizada.',
				'solucao_pilares_3_titulo' => 'Reduzca las personalizaciones de SuiteScript',
				'solucao_pilares_3_desc'   => 'Evite desarrollar código específico para cada nueva integración.',
				'solucao_casos_titulo'     => 'Automatice procesos de NetSuite',
				'solucao_casos_1_titulo'   => 'Sincronice pedidos digitales',
				'solucao_casos_1_desc'     => 'Conecte el e-commerce con NetSuite para automatizar el procesamiento de pedidos.',
				'solucao_casos_2_titulo'   => 'Consolide las finanzas globales',
				'solucao_casos_2_desc'     => 'Centralice los datos financieros de las subsidiarias en NetSuite OneWorld.',
				'solucao_casos_3_titulo'   => 'Integre el CRM con el área financiera',
				'solucao_casos_3_desc'     => 'Conecte Salesforce y HubSpot con los procesos financieros de NetSuite.',
				'solucao_casos_4_titulo'   => 'Automatice el reconocimiento de ingresos',
				'solucao_casos_4_desc'     => 'Integre automáticamente los eventos comerciales con los procesos financieros.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga datos de NetSuite a disposición de agentes de IA sin exponer el core.',
				'solucao_dif_titulo'       => 'Integraciones seguras para NetSuite',
				'solucao_dif_corpo'        => 'Conecte NetSuite mediante Token-Based Authentication y OAuth 2.0 para proteger los accesos corporativos.',
				'solucao_dif_topico_1'     => 'Utilice TBA y OAuth 2.0',
				'solucao_dif_topico_2'     => 'Proteja los accesos corporativos',
				'solucao_dif_topico_3'     => 'Integre las APIs oficiales',
				'solucao_plat_titulo'      => 'Escale operaciones con múltiples subsidiarias',
				'solucao_plat_corpo'       => 'Centralice las integraciones de NetSuite OneWorld para replicar procesos en nuevas subsidiarias sin reconstruir personalizaciones.',
				'solucao_plat_topico_1'    => 'Replique integraciones globales',
				'solucao_plat_topico_2'    => 'Estandarice los procesos financieros',
				'solucao_plat_topico_3'    => 'Reduzca el desarrollo específico',
				'solucao_acel_titulo'      => 'Comience con NetSuite integrado',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar NetSuite OneWorld con el e-commerce y el CRM en operaciones con múltiples subsidiarias.',
				'solucao_acel_topico_1'    => 'Conecte operaciones rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice flujos globales',
				'solucao_acel_topico_3'    => 'Acelere la incorporación de nuevas unidades',
				'solucao_hero_btn1_texto'  => 'Programe una demostración',
				'solucao_casos_cta_texto'  => 'Programe una demostración',
				'solucao_selos_titulo'     => 'Lideramos el mercado en materia de compliance y seguridad',
				'solucao_selos_corpo'      => 'Sus datos, procesos e integraciones están protegidos conforme a los más altos estándares globales.',
				'solucao_faq_titulo'       => 'Preguntas frecuentes',
			)
		);
	}

	/**
	 * TOTVS Protheus.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_totvs_protheus() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Protheus',
				'solucao_hero_titulo'      => 'Integre TOTVS Protheus con cualquier sistema sin proyectos prolongados',
				'solucao_hero_corpo'       => 'Conecte Protheus con CRM, e-commerce, bancos y plataformas fiscales utilizando integraciones listas para usar, reduciendo personalizaciones, acelerando implementaciones y preservando la estabilidad de su ERP.',
				'solucao_pilares_titulo'   => 'Simplifique la integración de su Protheus',
				'solucao_pilares_1_titulo' => 'Elimine las integraciones personalizadas',
				'solucao_pilares_1_desc'   => 'Reduzca la dependencia de AdvPL: conecte nuevos sistemas con agilidad utilizando ExecAuto estándar y puntos de entrada de Protheus.',
				'solucao_pilares_2_titulo' => 'Reutilice integraciones listas para usar',
				'solucao_pilares_2_desc'   => 'Utilice aceleradores para pedidos, clientes, inventario y procesos fiscales, reduciendo el tiempo de implementación.',
				'solucao_pilares_3_titulo' => 'Nuevas integraciones en días',
				'solucao_pilares_3_desc'   => 'Conecte nuevos sistemas en días, no en meses, utilizando una arquitectura preparada para crecer.',
				'solucao_casos_titulo'     => 'Conecte los principales procesos de Protheus',
				'solucao_casos_1_titulo'   => 'Automatice los pedidos del e-commerce',
				'solucao_casos_1_desc'     => 'Envíe los pedidos automáticamente a Protheus, reduciendo el retrabajo y agilizando la facturación.',
				'solucao_casos_2_titulo'   => 'Clientes siempre actualizados',
				'solucao_casos_2_desc'     => 'Sincronice los datos de clientes entre CRM, e-commerce y Protheus utilizando APIs REST.',
				'solucao_casos_3_titulo'   => 'Automatice los documentos fiscales',
				'solucao_casos_3_desc'     => 'Integre la emisión y consulta de documentos fiscales directamente con los procesos financieros.',
				'solucao_casos_4_titulo'   => 'Controle el inventario entre sucursales',
				'solucao_casos_4_desc'     => 'Actualice los saldos automáticamente entre unidades, evitando discrepancias operativas.',
				'solucao_casos_5_titulo'   => 'Conecte Protheus con Salesforce',
				'solucao_casos_5_desc'     => 'Comparta información entre ERP y CRM para eliminar el retrabajo comercial y operativo.',
				'solucao_dif_titulo'       => 'Conectividad segura para entornos Protheus',
				'solucao_dif_corpo'        => 'Conecte Protheus utilizando Runtime y comunicación outbound, preservando la infraestructura de la empresa y con soporte nativo para REST y ExecAuto mediante llamadas a las MATA estándar de Protheus.',
				'solucao_dif_topico_1'     => 'Evite abrir puertos en el firewall.',
				'solucao_dif_topico_2'     => 'REST nativo y ExecAuto mediante llamadas a MATA estándar de Protheus',
				'solucao_dif_topico_3'     => 'Preserve la seguridad del entorno interno.',
				'solucao_plat_titulo'      => 'Una plataforma para integrar todo su ecosistema',
				'solucao_plat_corpo'       => 'Centralice todas las integraciones de Protheus, Salesforce, bancos y e-commerce en una única plataforma, reutilizando componentes ya validados y reduciendo la complejidad operativa.',
				'solucao_plat_topico_1'    => 'Reutilice integraciones ya implementadas.',
				'solucao_plat_topico_2'    => 'Reduzca la necesidad de nuevos proyectos de desarrollo.',
				'solucao_plat_topico_3'    => 'Centralice toda la gobernanza de las integraciones.',
				'solucao_acel_titulo'      => 'Comience utilizando integraciones listas para usar',
				'solucao_acel_corpo'       => 'Implemente escenarios recurrentes entre Protheus y otros sistemas utilizando modelos preconfigurados que se adaptan rápidamente a su entorno.',
				'solucao_acel_topico_1'    => 'Implemente rápidamente la sincronización de pedidos.',
				'solucao_acel_topico_2'    => 'Reutilice modelos para datos maestros.',
				'solucao_acel_topico_3'    => 'Adapte los flujos a su proceso.',
			)
		);
	}

	/**
	 * TOTVS Datasul.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_totvs_datasul() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Datasul',
				'solucao_hero_titulo'      => 'Conecte TOTVS Datasul sin interrumpir su operación industrial',
				'solucao_hero_corpo'       => 'Integre Datasul con MES, CRM, portales B2B y plataformas de BI utilizando una única plataforma. Comparta información entre plantas, automatice procesos y modernice su operación sin alterar el núcleo del ERP.',
				'solucao_pilares_titulo'   => 'Conecte toda la operación industrial',
				'solucao_pilares_1_titulo' => 'Integre su manufactura con mayor agilidad',
				'solucao_pilares_1_desc'   => 'Conecte Datasul con sistemas de producción, ventas y logística sin proyectos largos ni desarrollos complejos.',
				'solucao_pilares_2_titulo' => 'Estandarice la información entre plantas',
				'solucao_pilares_2_desc'   => 'Centralice los datos de producción e inventario para garantizar decisiones más rápidas y confiables en toda la operación.',
				'solucao_pilares_3_titulo' => 'Reduzca la dependencia de especialistas',
				'solucao_pilares_3_desc'   => 'Simplifique las nuevas integraciones sin depender continuamente de equipos especializados en Progress 4GL.',
				'solucao_casos_titulo'     => 'Automatice los procesos que mueven su fábrica',
				'solucao_casos_1_titulo'   => 'Sincronice las órdenes de producción',
				'solucao_casos_1_desc'     => 'Conecte el MES con Datasul para actualizar las órdenes automáticamente durante toda la operación industrial.',
				'solucao_casos_2_titulo'   => 'Consolide inventarios entre plantas',
				'solucao_casos_2_desc'     => 'Comparta los saldos de inventario entre unidades para aumentar la visibilidad de la operación.',
				'solucao_casos_3_titulo'   => 'Automatice los pedidos B2B',
				'solucao_casos_3_desc'     => 'Integre los portales de clientes directamente con Datasul para reducir el retrabajo y acelerar el procesamiento.',
				'solucao_casos_4_titulo'   => 'Centralice el cierre financiero',
				'solucao_casos_4_desc'     => 'Consolide la información entre diferentes unidades para simplificar el cierre corporativo.',
				'solucao_casos_5_titulo'   => 'Ponga los datos a disposición de la IA',
				'solucao_casos_5_desc'     => 'Permita que agentes de IA consulten información de Datasul de forma segura mediante integraciones gobernadas.',
				'solucao_dif_titulo'       => 'Conectividad preparada para entornos industriales',
				'solucao_dif_corpo'        => 'Conecte Datasul utilizando el protocolo Progress/EMS, con el procesamiento realizado dentro de la infraestructura de la empresa, preservando la seguridad y el rendimiento.',
				'solucao_dif_topico_1'     => 'Utilice conectividad nativa Progress/EMS.',
				'solucao_dif_topico_2'     => 'Mantenga la base de datos protegida internamente.',
				'solucao_dif_topico_3'     => 'Implemente la solución dentro de la propia infraestructura.',
				'solucao_plat_titulo'      => 'Integre diferentes ERP en la misma plataforma',
				'solucao_plat_corpo'       => 'Las empresas que crecieron mediante adquisiciones suelen operar con más de un ERP. Centralice Datasul, SAP, Protheus y otros sistemas en una única capa de integración.',
				'solucao_plat_topico_1'    => 'Reutilice integraciones ya implementadas.',
				'solucao_plat_topico_2'    => 'Reduzca los nuevos proyectos de desarrollo.',
				'solucao_plat_topico_3'    => 'Centralice toda la gobernanza de las integraciones.',
				'solucao_acel_titulo'      => 'Implemente integraciones en menos tiempo',
				'solucao_acel_corpo'       => 'Utilice modelos listos para sincronizar órdenes de producción y pedidos B2B, reduciendo el esfuerzo de implementación y acelerando nuevos proyectos.',
				'solucao_acel_topico_1'    => 'Aproveche modelos para órdenes de producción.',
				'solucao_acel_topico_2'    => 'Reutilice flujos para pedidos B2B.',
				'solucao_acel_topico_3'    => 'Adapte rápidamente los flujos a su entorno.',
			)
		);
	}

	/**
	 * TOTVS Winthor.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_totvs_winthor() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Winthor',
				'solucao_hero_titulo'      => 'Integre TOTVS Winthor y agilice toda su operación comercial',
				'solucao_hero_corpo'       => 'Conecte Winthor con la fuerza de ventas, el e-commerce B2B, las transportadoras y los bancos para automatizar procesos, reducir el retrabajo y mantener pedidos, precios y entregas siempre sincronizados.',
				'solucao_pilares_titulo'   => 'Conecte su operación de distribución',
				'solucao_pilares_1_titulo' => 'Actualice los precios automáticamente',
				'solucao_pilares_1_desc'   => 'Sincronice listas de precios y promociones en tiempo real para todo el equipo comercial, reduciendo inconsistencias y agilizando las negociaciones.',
				'solucao_pilares_2_titulo' => 'Automatice los pedidos de venta',
				'solucao_pilares_2_desc'   => 'Integre aplicaciones de preventa y canales digitales con Winthor para eliminar la carga manual de datos y agilizar la facturación.',
				'solucao_pilares_3_titulo' => 'Amplíe las integraciones con facilidad',
				'solucao_pilares_3_desc'   => 'Conecte nuevos sistemas utilizando una arquitectura preparada para crecer junto con su operación.',
				'solucao_casos_titulo'     => 'Automatice los principales procesos de Winthor',
				'solucao_casos_1_titulo'   => 'Sincronice los pedidos de la fuerza de ventas',
				'solucao_casos_1_desc'     => 'Envíe automáticamente los pedidos de las aplicaciones comerciales a Winthor sin retrabajo.',
				'solucao_casos_2_titulo'   => 'Actualice los precios en tiempo real',
				'solucao_casos_2_desc'     => 'Distribuya los cambios de precios y descuentos inmediatamente a vendedores y canales digitales.',
				'solucao_casos_3_titulo'   => 'Integre las transportadoras',
				'solucao_casos_3_desc'     => 'Automatice el envío de etiquetas, el seguimiento y la actualización del estado de las entregas.',
				'solucao_casos_4_titulo'   => 'Concilie los cobros automáticamente',
				'solucao_casos_4_desc'     => 'Conecte bancos y adquirentes para simplificar la conciliación financiera.',
				'solucao_casos_5_titulo'   => 'Consolide las ventas entre sucursales',
				'solucao_casos_5_desc'     => 'Centralice los indicadores comerciales de diferentes unidades en una única vista.',
				'solucao_dif_titulo'       => 'Conectividad preparada para operaciones de gran volumen',
				'solucao_dif_corpo'        => 'La plataforma utiliza conectores dedicados para las rutinas automáticas y los servicios web de Winthor, y admite grandes volúmenes de pedidos típicos de distribuidores y mayoristas.',
				'solucao_dif_topico_1'     => 'Procese grandes volúmenes de pedidos',
				'solucao_dif_topico_2'     => 'Utilice conectores nativos de Winthor',
				'solucao_dif_topico_3'     => 'Preserve la estabilidad de la operación',
				'solucao_plat_titulo'      => 'Centralice todas las integraciones de la distribución',
				'solucao_plat_corpo'       => 'Conecte Winthor, aplicaciones comerciales, transportadoras y bancos en una única plataforma, reutilizando integraciones y reduciendo la necesidad de nuevos proyectos.',
				'solucao_plat_topico_1'    => 'Reutilice las integraciones existentes',
				'solucao_plat_topico_2'    => 'Centralice toda la gobernanza',
				'solucao_plat_topico_3'    => 'Reduzca los nuevos desarrollos',
				'solucao_acel_titulo'      => 'Comience utilizando integraciones listas para usar',
				'solucao_acel_corpo'       => 'Implemente rápidamente los principales escenarios de integración.',
				'solucao_acel_topico_1'    => 'Implemente rápidamente la integración de pedidos',
				'solucao_acel_topico_2'    => 'Reutilice modelos para listas de precios',
				'solucao_acel_topico_3'    => 'Adapte los flujos a su proceso',
			)
		);
	}

	/**
	 * TOTVS Logix.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_totvs_logix() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Logix',
				'solucao_hero_titulo'      => 'Conecte TOTVS Logix y mantenga su inventario sincronizado en todos los canales',
				'solucao_hero_corpo'       => 'Integre Logix con ERP, marketplaces y transportistas para automatizar la operación logística, eliminar discrepancias de inventario y agilizar el procesamiento de pedidos sin procesos manuales.',
				'solucao_pilares_titulo'   => 'Mantenga su logística conectada en tiempo real',
				'solucao_pilares_1_titulo' => 'Sincronice el inventario automáticamente',
				'solucao_pilares_1_desc'   => 'Actualice las existencias entre Logix, marketplaces y canales de venta en tiempo real para evitar discrepancias y mejorar la disponibilidad de los productos.',
				'solucao_pilares_2_titulo' => 'Automatice todo el proceso de despacho',
				'solucao_pilares_2_desc'   => 'Orqueste el picking, el packing y el despacho a partir de los pedidos recibidos, reduciendo el retrabajo y aumentando la productividad del almacén.',
				'solucao_pilares_3_titulo' => 'Evite pérdidas por sobreventa',
				'solucao_pilares_3_desc'   => 'Comparta la información de inventario entre todos los canales para vender únicamente lo que realmente está disponible.',
				'solucao_casos_titulo'     => 'Automatice toda la operación logística',
				'solucao_casos_1_titulo'   => 'Sincronice el inventario con marketplaces',
				'solucao_casos_1_desc'     => 'Actualice automáticamente el inventario entre Logix, Amazon, Mercado Libre, Magalu y otros canales de venta.',
				'solucao_casos_2_titulo'   => 'Dirija los pedidos al centro correcto',
				'solucao_casos_2_desc'     => 'Dirija automáticamente cada pedido al centro de distribución más adecuado según las reglas de la operación.',
				'solucao_casos_3_titulo'   => 'Integre transportistas',
				'solucao_casos_3_desc'     => 'Automatice la emisión de etiquetas, el rastreo y la actualización del estado de la entrega.',
				'solucao_casos_4_titulo'   => 'Actualice el ERP en tiempo real',
				'solucao_casos_4_desc'     => 'Sincronice automáticamente la preparación de pedidos, el despacho y la facturación entre Logix y el ERP.',
				'solucao_casos_5_titulo'   => 'Automatice las devoluciones',
				'solucao_casos_5_desc'     => 'Controle las devoluciones y el reingreso al inventario sin procesos manuales ni retrabajo operativo.',
				'solucao_dif_titulo'       => 'Escalabilidad para operaciones logísticas de alto volumen',
				'solucao_dif_corpo'        => 'La plataforma admite grandes volúmenes de transacciones con escalabilidad automática, lo que garantiza la estabilidad incluso durante el Black Friday y otras fechas estacionales de alta demanda.',
				'solucao_dif_topico_1'     => 'Procese picos operativos con estabilidad',
				'solucao_dif_topico_2'     => 'Escale los pipelines automáticamente',
				'solucao_dif_topico_3'     => 'Mantenga la operación disponible durante períodos de alta demanda',
				'solucao_plat_titulo'      => 'Centralice toda la integración de su logística',
				'solucao_plat_corpo'       => 'Conecte Logix, marketplaces, transportistas y ERP en una sola plataforma para mantener el inventario sincronizado en tiempo real y eliminar integraciones aisladas que generan retrasos y sobreventa.',
				'solucao_plat_topico_1'    => 'Centralice todas las integraciones',
				'solucao_plat_topico_2'    => 'Sincronice el inventario en tiempo real',
				'solucao_plat_topico_3'    => 'Reduzca los proyectos de integración aislados',
				'solucao_acel_titulo'      => 'Comience utilizando integraciones listas para usar',
				'solucao_acel_corpo'       => 'Implemente rápidamente escenarios de sincronización entre Logix y marketplaces utilizando modelos preconfigurados que reducen el tiempo de implementación.',
				'solucao_acel_topico_1'    => 'Implemente integraciones más rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice modelos ya validados',
				'solucao_acel_topico_3'    => 'Adapte los flujos a su operación',
			)
		);
	}

	/**
	 * TOTVS Consinco.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_totvs_consinco() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Consinco',
				'solucao_hero_titulo'      => 'Conecte Consinco desde la góndola hasta el centro de distribución',
				'solucao_hero_corpo'       => 'Integre el ERP de retail alimentario con el punto de venta, el e-commerce y los proveedores para sincronizar precios, inventario y operaciones en toda la red.',
				'solucao_pilares_titulo'   => 'Integre toda la operación del retail alimentario',
				'solucao_pilares_1_titulo' => 'Conecte compras y operaciones',
				'solucao_pilares_1_desc'   => 'Integre los procesos de compras, precios y promociones del retail.',
				'solucao_pilares_2_titulo' => 'Automatice las conexiones EDI',
				'solucao_pilares_2_desc'   => 'Sincronice datos con proveedores sin procesos manuales.',
				'solucao_pilares_3_titulo' => 'Unifique precios y canales',
				'solucao_pilares_3_desc'   => 'Mantenga las tiendas físicas y digitales siempre alineadas.',
				'solucao_casos_titulo'     => 'Automatice los procesos del retail alimentario',
				'solucao_casos_1_titulo'   => 'Sincronice precios y promociones',
				'solucao_casos_1_desc'     => 'Actualice automáticamente los valores entre Consinco, el punto de venta y el e-commerce.',
				'solucao_casos_2_titulo'   => 'Integre proveedores mediante EDI',
				'solucao_casos_2_desc'     => 'Conecte industrias asociadas al flujo de compras.',
				'solucao_casos_3_titulo'   => 'Consolide las ventas de la red',
				'solucao_casos_3_desc'     => 'Centralice los datos de ventas de múltiples tiendas para BI.',
				'solucao_casos_4_titulo'   => 'Automatice la reposición de inventario',
				'solucao_casos_4_desc'     => 'Utilice la rotación de ventas para respaldar el reabastecimiento automático.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos del comercio minorista a disposición de los agentes de IA sin exponer el core del sistema.',
				'solucao_dif_titulo'       => 'Integraciones preparadas para grandes volúmenes',
				'solucao_dif_corpo'        => 'Conecte operaciones de supermercados con miles de SKU y múltiples tiendas, manteniendo el rendimiento, la estabilidad y el procesamiento continuo.',
				'solucao_dif_topico_1'     => 'Soporte grandes volúmenes de transacciones',
				'solucao_dif_topico_2'     => 'Conecte múltiples tiendas',
				'solucao_dif_topico_3'     => 'Procese datos de forma continua.',
				'solucao_plat_titulo'      => 'Centralice las conexiones de toda la red',
				'solucao_plat_corpo'       => 'Unifique las integraciones EDI, de punto de venta y e-commerce en una única plataforma para reducir el esfuerzo operativo y acelerar la incorporación de nuevos socios.',
				'solucao_plat_topico_1'    => 'Centralice las integraciones EDI',
				'solucao_plat_topico_2'    => 'Reduzca el tiempo de incorporación de proveedores',
				'solucao_plat_topico_3'    => 'Reutilice las conexiones existentes',
				'solucao_acel_titulo'      => 'Comience con integraciones estructuradas',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar Consinco, proveedores EDI, puntos de venta y e-commerce con mayor rapidez.',
				'solucao_acel_topico_1'    => 'Conecte proveedores rápidamente',
				'solucao_acel_topico_2'    => 'Adapte los flujos existentes',
				'solucao_acel_topico_3'    => 'Acelere nuevas integraciones',
			)
		);
	}

	/**
	 * TOTVS Linx.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_totvs_linx() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Linx',
				'solucao_hero_titulo'      => 'Conecte Linx desde el punto de venta al ERP corporativo',
				'solucao_hero_corpo'       => 'Integre las soluciones Linx de retail, moda, estaciones de servicio y farmacias con el ERP, CRM y programas de fidelización para centralizar las operaciones comerciales.',
				'solucao_pilares_titulo'   => 'Escale su operación Linx conectada',
				'solucao_pilares_1_titulo' => 'Conecte las verticales de Linx',
				'solucao_pilares_1_desc'   => 'Integre las operaciones de moda, retail, estaciones de servicio y farmacias con el ecosistema corporativo.',
				'solucao_pilares_2_titulo' => 'Sincronice las ventas en tiempo real',
				'solucao_pilares_2_desc'   => 'Conecte automáticamente las transacciones del punto de venta con los sistemas financieros.',
				'solucao_pilares_3_titulo' => 'Integre fidelización y CRM',
				'solucao_pilares_3_desc'   => 'Conecte los datos de los clientes con los programas de relacionamiento.',
				'solucao_casos_titulo'     => 'Automatice los procesos de retail de Linx',
				'solucao_casos_1_titulo'   => 'Sincronice las ventas con el ERP',
				'solucao_casos_1_desc'     => 'Envíe automáticamente las transacciones del punto de venta Linx al sistema financiero corporativo.',
				'solucao_casos_2_titulo'   => 'Conecte programas de fidelización',
				'solucao_casos_2_desc'     => 'Integre los datos de los clientes con el CRM y las plataformas de relacionamiento.',
				'solucao_casos_3_titulo'   => 'Consolide las ventas de múltiples tiendas',
				'solucao_casos_3_desc'     => 'Centralice los resultados de diferentes tiendas y marcas comerciales.',
				'solucao_casos_4_titulo'   => 'Integre documentos fiscales',
				'solucao_casos_4_desc'     => 'Conecte SAT, NF-e y NFC-e en una operación centralizada.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos del comercio minorista a disposición de los agentes administrativos sin exponer el core del sistema.',
				'solucao_dif_titulo'       => 'Integraciones para grandes volúmenes de ventas',
				'solucao_dif_corpo'        => 'Conecte operaciones de punto de venta con procesamiento en tiempo real para soportar grandes volúmenes de transacciones comerciales.',
				'solucao_dif_topico_1'     => 'Procese ventas en tiempo real',
				'solucao_dif_topico_2'     => 'Soporte un alto volumen de transacciones',
				'solucao_dif_topico_3'     => 'Conecte múltiples unidades',
				'solucao_plat_titulo'      => 'Unifique las operaciones de retail',
				'solucao_plat_corpo'       => 'Centralice los datos de diferentes soluciones Linx para conectar ventas, finanzas y CRM sin personalizar los sistemas existentes.',
				'solucao_plat_topico_1'    => 'Consolide múltiples marcas',
				'solucao_plat_topico_2'    => 'Centralice los datos comerciales',
				'solucao_plat_topico_3'    => 'Evite personalizaciones complejas',
				'solucao_acel_titulo'      => 'Comience con un retail integrado',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar Linx PDV con el ERP financiero y los programas de fidelización.',
				'solucao_acel_topico_1'    => 'Conecte puntos de venta rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice los flujos comerciales',
				'solucao_acel_topico_3'    => 'Acelere nuevas integraciones',
			)
		);
	}

	/**
	 * TOTVS RM.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_totvs_rm() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su TOTVS RM',
				'solucao_hero_titulo'      => 'Conecte TOTVS RM con todos los sistemas satélite',
				'solucao_hero_corpo'       => 'Integre RR. HH., educación y back office con nómina, control horario, portales y aplicaciones corporativas para automatizar procesos completos.',
				'solucao_pilares_titulo'   => 'Amplíe el potencial de TOTVS RM',
				'solucao_pilares_1_titulo' => 'Conecte módulos de RM',
				'solucao_pilares_1_desc'   => 'Integre RM Folha, RM Núcleo y RM Backoffice con sistemas externos.',
				'solucao_pilares_2_titulo' => 'Automatice procesos completos',
				'solucao_pilares_2_desc'   => 'Orqueste ciclos de colaboradores y alumnos entre diferentes plataformas.',
				'solucao_pilares_3_titulo' => 'Use servicios web nativos',
				'solucao_pilares_3_desc'   => 'Conecte aplicaciones utilizando los recursos oficiales de TOTVS RM.',
				'solucao_casos_titulo'     => 'Automatice procesos de TOTVS RM',
				'solucao_casos_1_titulo'   => 'Orqueste altas y bajas de colaboradores',
				'solucao_casos_1_desc'     => 'Conecte RM con AD, beneficios y LMS automáticamente.',
				'solucao_casos_2_titulo'   => 'Integre la gestión académica',
				'solucao_casos_2_desc'     => 'Sincronice RM Núcleo con portales y plataformas educativas.',
				'solucao_casos_3_titulo'   => 'Conecte finanzas y bancos',
				'solucao_casos_3_desc'     => 'Automatice procesos financieros del back office con instituciones bancarias.',
				'solucao_casos_4_titulo'   => 'Consolide datos para BI',
				'solucao_casos_4_desc'     => 'Unifique información de RR. HH. y educación para análisis estratégicos.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos de RR. HH. a disposición de los agentes administrativos sin exponer el core del sistema.',
				'solucao_dif_titulo'       => 'Integraciones seguras para TOTVS RM',
				'solucao_dif_corpo'        => 'Proteja los datos de colaboradores y alumnos mediante el enmascaramiento de información en tránsito y una auditoría completa de los procesos.',
				'solucao_dif_topico_1'     => 'Proteja datos personales sensibles',
				'solucao_dif_topico_2'     => 'Audite todos los movimientos',
				'solucao_dif_topico_3'     => 'Controle la información compartida',
				'solucao_plat_titulo'      => 'Centralice los procesos de negocio',
				'solucao_plat_corpo'       => 'Sustituya las integraciones puntuales entre RM y sistemas satélite por una capa única de procesos reutilizables.',
				'solucao_plat_topico_1'    => 'Reutilice pipelines existentes',
				'solucao_plat_topico_2'    => 'Conecte múltiples sistemas',
				'solucao_plat_topico_3'    => 'Simplifique arquitecturas complejas',
				'solucao_acel_titulo'      => 'Comience con RM conectado',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para integrar RM de RR. HH. y educación con los sistemas satélite de la organización.',
				'solucao_acel_topico_1'    => 'Conecte sistemas rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice procesos listos para usar',
				'solucao_acel_topico_3'    => 'Acelere nuevas automatizaciones',
			)
		);
	}

	/**
	 * Sankhya.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_sankhya() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Sankhya',
				'solucao_hero_titulo'      => 'Integre Sankhya con todo su ecosistema sin renunciar a la gobernanza',
				'solucao_hero_corpo'       => 'Conecte Sankhya con CRM, comercio electrónico, bancos y sistemas fiscales mediante la API Gateway oficial para automatizar procesos, preservar las reglas del ERP y eliminar integraciones paralelas.',
				'solucao_pilares_titulo'   => 'Conecte Sankhya con seguridad y escalabilidad',
				'solucao_pilares_1_titulo' => 'Utilice la API Gateway oficial',
				'solucao_pilares_1_desc'   => 'Integre Sankhya utilizando los servicios oficiales de la plataforma, preservando las reglas de negocio y evitando el acceso directo a la base de datos.',
				'solucao_pilares_2_titulo' => 'Respete la gobernanza del ERP',
				'solucao_pilares_2_desc'   => 'Asegúrese de que todas las integraciones utilicen la capa de autorización nativa de Sankhya, manteniendo el control y la seguridad de los datos.',
				'solucao_pilares_3_titulo' => 'Elimine las integraciones paralelas',
				'solucao_pilares_3_desc'   => 'Centralice las conexiones entre ERP, CRM y comercio electrónico para reducir el retrabajo, facilitar el mantenimiento y acelerar nuevos proyectos.',
				'solucao_casos_titulo'     => 'Automatice los principales procesos de Sankhya',
				'solucao_casos_1_titulo'   => 'Sincronice los pedidos del comercio electrónico',
				'solucao_casos_1_desc'     => 'Envíe los pedidos automáticamente a Sankhya mediante la API Gateway oficial, reduciendo el retrabajo y agilizando la facturación.',
				'solucao_casos_2_titulo'   => 'Actualice productos e inventarios',
				'solucao_casos_2_desc'     => 'Ponga a disposición de los canales de venta los productos y las existencias de Sankhya en tiempo real mediante los datasets oficiales.',
				'solucao_casos_3_titulo'   => 'Automatice los procesos financieros',
				'solucao_casos_3_desc'     => 'Integre cuentas por cobrar, bancos y conciliación financiera utilizando las entidades financieras de Sankhya.',
				'solucao_casos_4_titulo'   => 'Conecte CRM y ERP',
				'solucao_casos_4_desc'     => 'Sincronice leads, clientes y oportunidades entre el CRM y Sankhya para eliminar la captura manual de datos y mantener la información actualizada.',
				'solucao_casos_5_titulo'   => 'Ponga los datos a disposición de la IA',
				'solucao_casos_5_desc'     => 'Exponga la información de Sankhya a agentes de inteligencia artificial mediante APIs y servidores MCP con gobernanza.',
				'solucao_dif_titulo'       => 'Integraciones que respetan la arquitectura de Sankhya',
				'solucao_dif_corpo'        => 'Todas las integraciones utilizan la capa de autorización nativa de Sankhya mediante el usuario de integración y permisos explícitos, evitando el acceso directo a la base de datos y preservando la gobernanza del ERP.',
				'solucao_dif_topico_1'     => 'Utilice la API Gateway oficial',
				'solucao_dif_topico_2'     => 'Respete los permisos por entidad',
				'solucao_dif_topico_3'     => 'Evite el acceso directo a la base de datos',
				'solucao_plat_titulo'      => 'Centralice todas las integraciones de Sankhya',
				'solucao_plat_corpo'       => 'Las empresas en crecimiento suelen acumular integraciones entre CRM, comercio electrónico y aplicaciones de ventas. Utilice una sola plataforma para centralizar la gobernanza y reutilizar integraciones sin multiplicar proyectos.',
				'solucao_plat_topico_1'    => 'Centralice toda la gobernanza',
				'solucao_plat_topico_2'    => 'Reutilice las integraciones existentes',
				'solucao_plat_topico_3'    => 'Reduzca las integraciones punto a punto',
				'solucao_acel_titulo'      => 'Comience con integraciones listas para usar',
				'solucao_acel_corpo'       => 'Utilice un modelo preconfigurado para sincronizar pedidos y clientes entre CRM, comercio electrónico y Sankhya, reduciendo el tiempo de implementación y acelerando nuevos proyectos.',
				'solucao_acel_topico_1'    => 'Implemente flujos de pedidos rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice modelos validados',
				'solucao_acel_topico_3'    => 'Adapte los flujos a su negocio',
			)
		);
	}

	/**
	 * Senior.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_senior() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Senior',
				'solucao_hero_titulo'      => 'Conecte Senior y automatice todo el ciclo de vida del colaborador',
				'solucao_hero_corpo'       => 'Integre Senior con los sistemas de nómina, control de asistencia, beneficios, accesos e identidad para eliminar procesos manuales, proteger datos sensibles y agilizar toda la operación de RR. HH.',
				'solucao_pilares_titulo'   => 'Transforme RR. HH. en un proceso conectado',
				'solucao_pilares_1_titulo' => 'Automatice el ciclo de vida del colaborador',
				'solucao_pilares_1_desc'   => 'Orqueste las altas, los movimientos y las bajas entre Senior y todos los sistemas que forman parte del ciclo de vida del colaborador.',
				'solucao_pilares_2_titulo' => 'Conecte Senior de forma segura',
				'solucao_pilares_2_desc'   => 'Realice la integración mediante los servicios web oficiales de Senior, preservando las reglas de negocio y reduciendo la necesidad de desarrollos personalizados.',
				'solucao_pilares_3_titulo' => 'Proteja los datos sensibles automáticamente',
				'solucao_pilares_3_desc'   => 'Enmascare información como el CPF, el salario y los datos bancarios durante la integración, manteniendo el cumplimiento normativo y la trazabilidad.',
				'solucao_casos_titulo'     => 'Automatice los principales procesos de RR. HH.',
				'solucao_casos_1_titulo'   => 'Orqueste las altas y bajas',
				'solucao_casos_1_desc'     => 'Automatice la creación y revocación de accesos, beneficios y permisos en sistemas corporativos cada vez que haya cambios en la plantilla.',
				'solucao_casos_2_titulo'   => 'Integre la nómina y el control de asistencia',
				'solucao_casos_2_desc'     => 'Sincronice los registros del control de asistencia electrónico con la nómina para reducir inconsistencias y retrabajo operativo.',
				'solucao_casos_3_titulo'   => 'Automatice la gestión de beneficios',
				'solucao_casos_3_desc'     => 'Integre proveedores de vales de comida y despensa, seguro médico y otros beneficios directamente con Senior.',
				'solucao_casos_4_titulo'   => 'Centralice los indicadores de RR. HH.',
				'solucao_casos_4_desc'     => 'Consolide datos de headcount, altas, bajas y movimientos para alimentar plataformas de BI en tiempo real.',
				'solucao_casos_5_titulo'   => 'Revoque los accesos automáticamente',
				'solucao_casos_5_desc'     => 'Asegúrese de que los accesos físicos y digitales se eliminen automáticamente cuando un colaborador deje la empresa.',
				'solucao_dif_titulo'       => 'Seguridad para datos críticos de RR. HH.',
				'solucao_dif_corpo'        => 'La plataforma identifica y enmascara automáticamente la información sensible de Senior antes de que circule entre los sistemas, manteniendo la auditoría y el cumplimiento normativo durante toda la integración.',
				'solucao_dif_topico_1'     => 'Enmascare el CPF y los salarios automáticamente',
				'solucao_dif_topico_2'     => 'Proteja los datos bancarios en tránsito',
				'solucao_dif_topico_3'     => 'Audite todas las integraciones realizadas',
				'solucao_plat_titulo'      => 'Conecte todo el ecosistema de RR. HH.',
				'solucao_plat_corpo'       => 'Elimine las integraciones aisladas entre Senior, Active Directory, beneficios, control de asistencia, LMS y otros sistemas mediante una única plataforma de integración con gestión centralizada.',
				'solucao_plat_topico_1'    => 'Centralice las integraciones de RR. HH.',
				'solucao_plat_topico_2'    => 'Reduzca la dependencia del equipo de TI',
				'solucao_plat_topico_3'    => 'Ajuste los flujos con mayor agilidad',
				'solucao_acel_titulo'      => 'Comience con flujos de RR. HH. listos para usar',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para automatizar altas, movimientos y bajas, reduciendo el tiempo de implementación y acelerando nuevos proyectos.',
				'solucao_acel_topico_1'    => 'Implemente flujos JML rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice modelos ya validados',
				'solucao_acel_topico_3'    => 'Adapte los procesos a su área de RR. HH.',
			)
		);
	}

	/**
	 * Dynamics 365.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_dynamics_365() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Microsoft Dynamics',
				'solucao_hero_titulo'      => 'Integre Microsoft Dynamics 365 sin quedar limitado a Power Platform',
				'solucao_hero_corpo'       => 'Conecte Dynamics 365, Business Central y Finance & Operations con el resto de su operación utilizando una única plataforma para automatizar procesos, compartir datos y eliminar integraciones aisladas.',
				'solucao_pilares_titulo'   => 'Conecte todo el ecosistema Microsoft',
				'solucao_pilares_1_titulo' => 'Utilice las API nativas de Dynamics',
				'solucao_pilares_1_desc'   => 'Integre mediante OData y Dynamics 365 Web API para preservar la arquitectura de Microsoft y acelerar nuevos proyectos.',
				'solucao_pilares_2_titulo' => 'Conecte diferentes sistemas',
				'solucao_pilares_2_desc'   => 'Orqueste Dynamics, SAP, Salesforce, TOTVS y otras aplicaciones corporativas en una única plataforma de integración.',
				'solucao_pilares_3_titulo' => 'Reduzca la dependencia de Power Platform',
				'solucao_pilares_3_desc'   => 'Utilice una capa central de integración para escenarios corporativos complejos, manteniendo la flexibilidad y la escalabilidad.',
				'solucao_casos_titulo'     => 'Automatice los principales procesos de Dynamics',
				'solucao_casos_1_titulo'   => 'Sincronice CRM y ERP',
				'solucao_casos_1_desc'     => 'Comparta oportunidades, cuentas y clientes entre Dynamics CRM y los ERP corporativos de forma automática.',
				'solucao_casos_2_titulo'   => 'Automatice los procesos financieros',
				'solucao_casos_2_desc'     => 'Integre Dynamics 365 Finance & Operations con bancos y plataformas de conciliación financiera.',
				'solucao_casos_3_titulo'   => 'Conecte Business Central con el e-commerce',
				'solucao_casos_3_desc'     => 'Sincronice pedidos, clientes e inventarios entre Business Central y sus canales de venta.',
				'solucao_casos_4_titulo'   => 'Centralice los datos maestros',
				'solucao_casos_4_desc'     => 'Mantenga clientes, productos y registros sincronizados entre Dynamics y otros sistemas corporativos.',
				'solucao_casos_5_titulo'   => 'Ponga los datos a disposición de la Inteligencia Artificial',
				'solucao_casos_5_desc'     => 'Exponga la información de Dynamics a agentes de IA utilizando API gobernadas y servidores MCP.',
				'solucao_dif_titulo'       => 'Seguridad corporativa integrada al ecosistema Microsoft',
				'solucao_dif_corpo'        => 'Las integraciones utilizan autenticación mediante Azure AD (Microsoft Entra ID) con OAuth2 y compatibilidad con entornos multi-tenant, preservando los estándares de seguridad de Dynamics 365.',
				'solucao_dif_topico_1'     => 'Utilice autenticación mediante Azure AD',
				'solucao_dif_topico_2'     => 'Admita entornos Dynamics multi-tenant',
				'solucao_dif_topico_3'     => 'Proteja las integraciones con OAuth2',
				'solucao_plat_titulo'      => 'Una plataforma para todo su entorno Microsoft',
				'solucao_plat_corpo'       => 'Las empresas que utilizan Dynamics suelen trabajar también con otros ERP y CRM. Centralice todas las integraciones en una única plataforma para simplificar proyectos, adquisiciones y operaciones multi-ERP.',
				'solucao_plat_topico_1'    => 'Conecte Dynamics y otros ERP',
				'solucao_plat_topico_2'    => 'Elimine los silos de integración',
				'solucao_plat_topico_3'    => 'Simplifique los escenarios de M&A',
				'solucao_acel_titulo'      => 'Comience utilizando integraciones listas para usar',
				'solucao_acel_corpo'       => 'Implemente rápidamente un modelo preconfigurado para sincronizar cuentas, oportunidades y pedidos entre Dynamics 365 y sistemas externos mediante OData y Web API.',
				'solucao_acel_topico_1'    => 'Implemente integraciones rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice modelos ya validados',
				'solucao_acel_topico_3'    => 'Adapte los flujos a su negocio',
			)
		);
	}

	/**
	 * Arius ERP.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_arius_erp() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Arius',
				'solucao_hero_titulo'      => 'Sincronice Arius ERP con todo su ecosistema de ventas',
				'solucao_hero_corpo'       => 'Integre la gestión de tiendas, el punto de venta (PDV) y el back office financiero para eliminar controles manuales y garantizar una visibilidad total de su operación de retail en tiempo real.',
				'solucao_pilares_titulo'   => 'Escale su operación industrial conectada',
				'solucao_pilares_1_titulo' => 'Conecte sistemas industriales',
				'solucao_pilares_1_desc'   => 'Integre Arius ERP con MES y aplicaciones de planta.',
				'solucao_pilares_2_titulo' => 'Automatice la producción y la gestión',
				'solucao_pilares_2_desc'   => 'Sincronice automáticamente las órdenes de producción y los datos operativos.',
				'solucao_pilares_3_titulo' => 'Reduzca los controles manuales',
				'solucao_pilares_3_desc'   => 'Sustituya las hojas de cálculo por procesos conectados entre áreas.',
				'solucao_casos_titulo'     => 'Automatice procesos industriales con Arius',
				'solucao_casos_1_titulo'   => 'Conecte la producción con el ERP',
				'solucao_casos_1_desc'     => 'Sincronice las órdenes de producción entre MES y Arius.',
				'solucao_casos_2_titulo'   => 'Integre procesos fiscales',
				'solucao_casos_2_desc'     => 'Automatice la emisión fiscal y los datos financieros del ERP.',
				'solucao_casos_3_titulo'   => 'Consolide inventarios industriales',
				'solucao_casos_3_desc'     => 'Centralice la información de inventario entre múltiples plantas.',
				'solucao_casos_4_titulo'   => 'Conecte el CRM con Arius',
				'solucao_casos_4_desc'     => 'Integre los pedidos comerciales con la planificación industrial.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos industriales a disposición de los agentes administrativos sin exponer el core operativo.',
				'solucao_dif_titulo'       => 'Integraciones dedicadas para Arius ERP',
				'solucao_dif_corpo'        => 'Utilice conectores adaptados al protocolo de Arius, implementados dentro del entorno del cliente para ofrecer un mayor control operativo.',
				'solucao_dif_topico_1'     => 'Use conectores dedicados',
				'solucao_dif_topico_2'     => 'Implemente en el entorno interno',
				'solucao_dif_topico_3'     => 'Controle las integraciones industriales',
				'solucao_plat_titulo'      => 'Conecte su industria en evolución',
				'solucao_plat_corpo'       => 'Centralice las integraciones entre Arius, MES, CRM y nuevos sistemas sin depender de desarrolladores especializados en el ERP.',
				'solucao_plat_topico_1'    => 'Reduzca la dependencia técnica',
				'solucao_plat_topico_2'    => 'Centralice nuevos sistemas',
				'solucao_plat_topico_3'    => 'Escale los procesos industriales',
				'solucao_acel_titulo'      => 'Comience con Arius integrado',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar Arius ERP con MES y CRM mediante flujos industriales estructurados.',
				'solucao_acel_topico_1'    => 'Conecte MES rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice integraciones industriales',
				'solucao_acel_topico_3'    => 'Acelere nuevos proyectos',
			)
		);
	}

	/**
	 * CISS Poder ERP.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_ciss_poder_erp() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su CISS',
				'solucao_hero_titulo'      => 'Conecte CISSPoder con toda su operación de retail',
				'solucao_hero_corpo'       => 'Integre compras, inventario, punto de venta (PDV), e-commerce, proveedores y finanzas para mantener toda su operación de retail sincronizada en tiempo real.',
				'solucao_pilares_titulo'   => 'Integre toda su operación de retail',
				'solucao_pilares_1_titulo' => 'Sincronice ventas e inventario',
				'solucao_pilares_1_desc'   => 'Conecte el PDV, el e-commerce y los marketplaces con CISSPoder para mantener actualizados las ventas y el inventario.',
				'solucao_pilares_2_titulo' => 'Conecte proveedores',
				'solucao_pilares_2_desc'   => 'Automatice pedidos, facturas e información de proveedores mediante EDI, reduciendo los registros manuales.',
				'solucao_pilares_3_titulo' => 'Integre compras y abastecimiento',
				'solucao_pilares_3_desc'   => 'Utilice datos de ventas e inventario para lograr procesos de compra y reposición más eficientes.',
				'solucao_casos_titulo'     => 'Automatice procesos de retail',
				'solucao_casos_1_titulo'   => 'Sincronice las ventas del PDV',
				'solucao_casos_1_desc'     => 'Envíe las ventas de las tiendas a CISSPoder en tiempo real y mantenga la operación actualizada.',
				'solucao_casos_2_titulo'   => 'Conecte el e-commerce',
				'solucao_casos_2_desc'     => 'Integre pedidos e inventario entre CISSPoder y los canales digitales de venta.',
				'solucao_casos_3_titulo'   => 'Integre proveedores mediante EDI',
				'solucao_casos_3_desc'     => 'Automatice la recepción de pedidos y documentos enviados por proveedores.',
				'solucao_casos_4_titulo'   => 'Automatice la reposición',
				'solucao_casos_4_desc'     => 'Conecte ventas, inventario y abastecimiento para agilizar los pedidos de reposición.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga datos asistenciales a disposición de agentes administrativos sin exponer el core clínico.',
				'solucao_dif_titulo'       => 'Integraciones para operaciones de alto volumen',
				'solucao_dif_corpo'        => 'Conecte CISSPoder con los sistemas que respaldan su operación y mantenga sincronizados los datos de ventas, inventario y compras, incluso en redes con múltiples tiendas.',
				'solucao_dif_topico_1'     => 'Procese grandes volúmenes de transacciones',
				'solucao_dif_topico_2'     => 'Sincronice datos en tiempo real',
				'solucao_dif_topico_3'     => 'Conecte múltiples tiendas y sistemas',
				'solucao_plat_titulo'      => 'Una operación de retail conectada',
				'solucao_plat_corpo'       => 'CISSPoder ya centraliza la gestión del retail. CLI Connect amplía esta capacidad al conectar el ERP con los sistemas que forman parte de la operación.',
				'solucao_plat_topico_1'    => 'Conecte el PDV y el e-commerce',
				'solucao_plat_topico_2'    => 'Integre proveedores y WMS',
				'solucao_plat_topico_3'    => 'Centralice los datos entre tiendas',
				'solucao_acel_titulo'      => 'Comience con una integración lista para usar',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar CISSPoder con los principales sistemas de la operación de retail y acelerar la implementación.',
				'solucao_acel_topico_1'    => 'Conecte el PDV y el e-commerce',
				'solucao_acel_topico_2'    => 'Automatice las integraciones con proveedores',
				'solucao_acel_topico_3'    => 'Reutilice flujos entre tiendas',
			)
		);
	}

	/**
	 * IFS Cloud.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_ifs_cloud() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su IFS Cloud',
				'solucao_hero_titulo'      => 'Conecte IFS Cloud con el resto de su operación industrial',
				'solucao_hero_corpo'       => 'Integre ERP, gestión de activos y field service con MES, IoT y sistemas corporativos para transformar los datos operativos en decisiones más rápidas.',
				'solucao_pilares_titulo'   => 'Amplíe el potencial de IFS Cloud',
				'solucao_pilares_1_titulo' => 'Utilice las API nativas de IFS',
				'solucao_pilares_1_desc'   => 'Conecte sistemas mediante la API REST oficial de IFS Cloud.',
				'solucao_pilares_2_titulo' => 'Conecte activos industriales',
				'solucao_pilares_2_desc'   => 'Integre mantenimiento, sensores y datos operativos en tiempo real.',
				'solucao_pilares_3_titulo' => 'Escale el field service',
				'solucao_pilares_3_desc'   => 'Conecte equipos de campo, CRM y procesos de atención.',
				'solucao_casos_titulo'     => 'Automatice procesos con IFS Cloud',
				'solucao_casos_1_titulo'   => 'Integre mantenimiento e IoT',
				'solucao_casos_1_desc'     => 'Conecte órdenes de EAM con sensores y datos industriales.',
				'solucao_casos_2_titulo'   => 'Conecte el field service con el CRM',
				'solucao_casos_2_desc'     => 'Sincronice los servicios de campo con los procesos comerciales.',
				'solucao_casos_3_titulo'   => 'Consolide datos financieros',
				'solucao_casos_3_desc'     => 'Integre IFS y el ERP corporativo para obtener una visión financiera unificada.',
				'solucao_casos_4_titulo'   => 'Exponga datos para IA',
				'solucao_casos_4_desc'     => 'Ponga los activos a disposición como herramientas para agentes inteligentes.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos operativos a disposición de los agentes administrativos sin exponer el core de IFS.',
				'solucao_dif_titulo'       => 'Integraciones seguras para IFS Cloud',
				'solucao_dif_corpo'        => 'Conecte aplicaciones corporativas mediante autenticación OAuth 2.0 a través de la API REST de IFS Cloud, con seguridad y control.',
				'solucao_dif_topico_1'     => 'Utilice OAuth 2.0 de forma segura',
				'solucao_dif_topico_2'     => 'Conecte API oficiales',
				'solucao_dif_topico_3'     => 'Proteja los datos industriales',
				'solucao_plat_titulo'      => 'Centralice los datos de activos industriales',
				'solucao_plat_corpo'       => 'Conecte mantenimiento, ERP e inteligencia artificial en una única capa sin modificar el core de IFS Cloud.',
				'solucao_plat_topico_1'    => 'Integre sistemas corporativos',
				'solucao_plat_topico_2'    => 'Evite personalizar IFS',
				'solucao_plat_topico_3'    => 'Escale las operaciones industriales',
				'solucao_acel_titulo'      => 'Comience con activos conectados',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar IFS EAM/FSM con el ERP corporativo y plataformas IoT.',
				'solucao_acel_topico_1'    => 'Conecte IoT rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice flujos industriales',
				'solucao_acel_topico_3'    => 'Acelere nuevos proyectos',
			)
		);
	}

	/**
	 * QAD Redzone.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_qad_redzone() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su QAD Redzone',
				'solucao_hero_titulo'      => 'Conecte QAD Redzone con el ERP y la planta en tiempo real',
				'solucao_hero_corpo'       => 'Integre la productividad de línea, la manufactura y la calidad con QAD ERP y el BI corporativo para transformar los datos operativos en decisiones rápidas.',
				'solucao_pilares_titulo'   => 'Transforme los datos de la planta en valor',
				'solucao_pilares_1_titulo' => 'Monitoree la productividad en tiempo real',
				'solucao_pilares_1_desc'   => 'Sincronice automáticamente los datos de OEE y el desempeño de las líneas.',
				'solucao_pilares_2_titulo' => 'Integre con QAD ERP',
				'solucao_pilares_2_desc'   => 'Conecte la ejecución industrial con los procesos corporativos del ERP.',
				'solucao_pilares_3_titulo' => 'Conecte la planta y el BI',
				'solucao_pilares_3_desc'   => 'Lleve los datos operativos a análisis estratégicos corporativos.',
				'solucao_casos_titulo'     => 'Automatice procesos de manufactura',
				'solucao_casos_1_titulo'   => 'Integre OEE con el ERP',
				'solucao_casos_1_desc'     => 'Envíe indicadores de productividad de Redzone a QAD ERP.',
				'solucao_casos_2_titulo'   => 'Controle la calidad de forma integrada',
				'solucao_casos_2_desc'     => 'Conecte las no conformidades con los procesos de calidad.',
				'solucao_casos_3_titulo'   => 'Consolide la producción multiplanta',
				'solucao_casos_3_desc'     => 'Centralice los datos industriales de diferentes unidades productivas.',
				'solucao_casos_4_titulo'   => 'Genere alertas de paradas de línea',
				'solucao_casos_4_desc'     => 'Active alertas en tiempo real para el mantenimiento preventivo.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga datos operativos a disposición de agentes inteligentes sin exponer el core de Redzone.',
				'solucao_dif_titulo'       => 'Integraciones para manufactura en tiempo real',
				'solucao_dif_corpo'        => 'Procese grandes volúmenes de datos industriales con conectividad preparada para sensores y operaciones continuas de producción.',
				'solucao_dif_topico_1'     => 'Procese grandes volúmenes de datos',
				'solucao_dif_topico_2'     => 'Conecte eventos industriales',
				'solucao_dif_topico_3'     => 'Monitoree la producción en tiempo real',
				'solucao_plat_titulo'      => 'Conecte toda su operación industrial',
				'solucao_plat_corpo'       => 'Centralice los datos de la planta, el ERP y el BI para eliminar la información aislada y ampliar el valor de Redzone.',
				'solucao_plat_topico_1'    => 'Integre la planta y la oficina',
				'solucao_plat_topico_2'    => 'Centralice los datos productivos',
				'solucao_plat_topico_3'    => 'Amplíe la visibilidad operativa',
				'solucao_acel_titulo'      => 'Comience con una manufactura conectada',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar QAD Redzone con QAD ERP y plataformas analíticas corporativas.',
				'solucao_acel_topico_1'    => 'Conecte datos rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice estándares industriales',
				'solucao_acel_topico_3'    => 'Acelere proyectos de planta',
			)
		);
	}

	/**
	 * RP Info.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_rp_info() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su RP Info',
				'solucao_hero_titulo'      => 'Conecte RP Info desde el checkout hasta el centro de distribución',
				'solucao_hero_corpo'       => 'Integre el punto de venta, ERP, proveedores y BI para sincronizar ventas, inventario y operaciones de retail en tiempo real.',
				'solucao_pilares_titulo'   => 'Escale su retail conectado',
				'solucao_pilares_1_titulo' => 'Conecte las operaciones de retail',
				'solucao_pilares_1_desc'   => 'Integre Flex ERP, RPDV, Mix, Target y Task con el ecosistema comercial.',
				'solucao_pilares_2_titulo' => 'Sincronice las ventas en tiempo real',
				'solucao_pilares_2_desc'   => 'Conecte las transacciones del checkout con el ERP sin procesos manuales.',
				'solucao_pilares_3_titulo' => 'Integre proveedores vía EDI',
				'solucao_pilares_3_desc'   => 'Automatice el intercambio de datos con socios comerciales.',
				'solucao_casos_titulo'     => 'Automatice los procesos de retail de RP Info',
				'solucao_casos_1_titulo'   => 'Sincronice las ventas del PDV',
				'solucao_casos_1_desc'     => 'Actualice las ventas de RPDV en Flex ERP en tiempo real.',
				'solucao_casos_2_titulo'   => 'Conecte proveedores vía EDI',
				'solucao_casos_2_desc'     => 'Automatice pedidos e información con socios comerciales.',
				'solucao_casos_3_titulo'   => 'Consolide las ventas de múltiples tiendas',
				'solucao_casos_3_desc'     => 'Centralice los resultados de diferentes unidades para su análisis.',
				'solucao_casos_4_titulo'   => 'Centralice los procesos fiscales',
				'solucao_casos_4_desc'     => 'Integre SPED y NF-e con los procesos corporativos.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga datos operativos a disposición de agentes inteligentes sin exponer el core de RP Info.',
				'solucao_dif_titulo'       => 'Integraciones para retail a escala',
				'solucao_dif_corpo'        => 'Conecte operaciones con miles de checkouts mediante una arquitectura preparada para un alto volumen transaccional.',
				'solucao_dif_topico_1'     => 'Procese ventas a escala',
				'solucao_dif_topico_2'     => 'Sincronice datos rápidamente',
				'solucao_dif_topico_3'     => 'Soporte múltiples checkouts',
				'solucao_plat_titulo'      => 'Unifique los datos de retail',
				'solucao_plat_corpo'       => 'Centralice ventas, inventario y proveedores en una única capa de integración sin depender de procesos batch.',
				'solucao_plat_topico_1'    => 'Consolide las ventas en tiempo real',
				'solucao_plat_topico_2'    => 'Centralice los datos operativos',
				'solucao_plat_topico_3'    => 'Reduzca los procesos manuales',
				'solucao_acel_titulo'      => 'Comience con un retail integrado',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar RP Info con el EDI de proveedores y plataformas analíticas.',
				'solucao_acel_topico_1'    => 'Conecte proveedores rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice flujos de retail',
				'solucao_acel_topico_3'    => 'Acelere nuevas integraciones',
			)
		);
	}

	/**
	 * Viasoft.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_viasoft() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Viasoft',
				'solucao_hero_titulo'      => 'Conecte Viasoft con el resto de la operación',
				'solucao_hero_corpo'       => 'Integre ERP especializados en agro, combustibles e industria con bancos, sistemas fiscales y comerciales para unificar procesos.',
				'solucao_pilares_titulo'   => 'Amplíe el potencial de Viasoft',
				'solucao_pilares_1_titulo' => 'Conecte verticales especializadas',
				'solucao_pilares_1_desc'   => 'Integre Agrotitan, Filt IA+ y las soluciones de Viasoft por segmento.',
				'solucao_pilares_2_titulo' => 'Automatice los procesos fiscales',
				'solucao_pilares_2_desc'   => 'Conecte las obligaciones fiscales según cada vertical de negocio.',
				'solucao_pilares_3_titulo' => 'Integre las operaciones financieras',
				'solucao_pilares_3_desc'   => 'Sincronice bancos y procesos financieros automáticamente.',
				'solucao_casos_titulo'     => 'Automatice los procesos de Viasoft',
				'solucao_casos_1_titulo'   => 'Integre las ventas con el área financiera',
				'solucao_casos_1_desc'     => 'Sincronice las ventas agrícolas y las operaciones comerciales con el área financiera.',
				'solucao_casos_2_titulo'   => 'Automatice los procesos fiscales',
				'solucao_casos_2_desc'     => 'Conecte NF-e y SPED según cada segmento.',
				'solucao_casos_3_titulo'   => 'Concilie las operaciones bancarias',
				'solucao_casos_3_desc'     => 'Automatice las conciliaciones de revendedores y cooperativas.',
				'solucao_casos_4_titulo'   => 'Consolide los datos operativos',
				'solucao_casos_4_desc'     => 'Unifique la información de múltiples sucursales para realizar análisis estratégicos.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos operativos a disposición de los agentes inteligentes sin exponer el core de Viasoft.',
				'solucao_dif_titulo'       => 'Integraciones adaptadas a su segmento',
				'solucao_dif_corpo'        => 'Conecte operaciones con reglas fiscales y regulatorias específicas para agro, combustibles y las demás verticales atendidas por Viasoft.',
				'solucao_dif_topico_1'     => 'Adapte las integraciones por vertical',
				'solucao_dif_topico_2'     => 'Cumpla reglas regulatorias específicas',
				'solucao_dif_topico_3'     => 'Conecte operaciones especializadas',
				'solucao_plat_titulo'      => 'Unifique las diferentes verticales de Viasoft',
				'solucao_plat_corpo'       => 'Centralice los datos financieros y fiscales de diferentes operaciones en una única capa de integración.',
				'solucao_plat_topico_1'    => 'Integre múltiples negocios',
				'solucao_plat_topico_2'    => 'Centralice la información corporativa',
				'solucao_plat_topico_3'    => 'Evite integraciones aisladas',
				'solucao_acel_titulo'      => 'Comience con operaciones conectadas',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar Viasoft con los sistemas financieros y fiscales de forma rápida.',
				'solucao_acel_topico_1'    => 'Conecte datos rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice flujos validados',
				'solucao_acel_topico_3'    => 'Acelere nuevas integraciones',
			)
		);
	}

	/**
	 * Onclick ERP.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_onclick_erp() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Onclick',
				'solucao_hero_titulo'      => 'Conecte el ERP Onclick con el e-commerce, la industria y la distribución',
				'solucao_hero_corpo'       => 'Integre retail, marketplaces, ventas y procesos fiscales para mantener el inventario, los pedidos y las operaciones sincronizados en todos los canales.',
				'solucao_pilares_titulo'   => 'Amplíe el potencial de Onclick',
				'solucao_pilares_1_titulo' => 'Conecte todos los módulos',
				'solucao_pilares_1_desc'   => 'Integre retail, e-commerce, industria, distribución y servicios.',
				'solucao_pilares_2_titulo' => 'Sincronice inventarios omnicanales',
				'solucao_pilares_2_desc'   => 'Mantenga las tiendas físicas y los canales digitales siempre actualizados.',
				'solucao_pilares_3_titulo' => 'Centralice los procesos fiscales',
				'solucao_pilares_3_desc'   => 'Integre automáticamente la información fiscal y contable.',
				'solucao_casos_titulo'     => 'Automatice procesos con Onclick',
				'solucao_casos_1_titulo'   => 'Sincronice pedidos digitales',
				'solucao_casos_1_desc'     => 'Envíe los pedidos de e-commerce directamente al ERP.',
				'solucao_casos_2_titulo'   => 'Integre marketplaces',
				'solucao_casos_2_desc'     => 'Centralice el inventario y las ventas de múltiples canales.',
				'solucao_casos_3_titulo'   => 'Automatice la fuerza de ventas',
				'solucao_casos_3_desc'     => 'Conecte a los vendedores móviles con los procesos del ERP.',
				'solucao_casos_4_titulo'   => 'Consolide órdenes de servicio',
				'solucao_casos_4_desc'     => 'Centralice las operaciones de servicio en un único flujo.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos del ERP a disposición de los agentes de IA mediante API gobernadas y servidores MCP.',
				'solucao_dif_titulo'       => 'Integraciones adaptadas a Onclick',
				'solucao_dif_corpo'        => 'Conecte diferentes módulos de Onclick con una arquitectura preparada para retail, industria, distribución y servicios.',
				'solucao_dif_topico_1'     => 'Integre módulos especializados',
				'solucao_dif_topico_2'     => 'Adapte flujos operativos',
				'solucao_dif_topico_3'     => 'Conecte múltiples canales',
				'solucao_plat_titulo'      => 'Unifique su operación omnicanal',
				'solucao_plat_corpo'       => 'Centralice tiendas, e-commerce y marketplaces en una única capa de integración para evitar inventarios desactualizados.',
				'solucao_plat_topico_1'    => 'Sincronice canales de venta',
				'solucao_plat_topico_2'    => 'Centralice datos comerciales',
				'solucao_plat_topico_3'    => 'Evite procesos desconectados',
				'solucao_acel_titulo'      => 'Comience con un e-commerce integrado',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar Onclick con los principales canales digitales y marketplaces.',
				'solucao_acel_topico_1'    => 'Conecte canales rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice flujos comerciales',
				'solucao_acel_topico_3'    => 'Acelere nuevas integraciones',
			)
		);
	}

	/**
	 * Target Sistemas.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_target_sistemas() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Target',
				'solucao_hero_titulo'      => 'Conecte su ERP de distribución con la industria, los clientes y el área financiera',
				'solucao_hero_corpo'       => 'Integre Target ERP con socios industriales, la fuerza de ventas, bancos y sistemas logísticos para automatizar las operaciones de distribución a escala.',
				'solucao_pilares_titulo'   => 'Escale su operación de distribución conectada',
				'solucao_pilares_1_titulo' => 'Conecte los flujos de distribución',
				'solucao_pilares_1_desc'   => 'Integre los procesos fiscales, logísticos y comerciales de la distribución mayorista con el ecosistema corporativo.',
				'solucao_pilares_2_titulo' => 'Automatice las integraciones EDI',
				'solucao_pilares_2_desc'   => 'Conecte proveedores industriales con Target mediante el intercambio automático de información.',
				'solucao_pilares_3_titulo' => 'Sincronice la fuerza de ventas',
				'solucao_pilares_3_desc'   => 'Mantenga los pedidos móviles actualizados en el ERP en tiempo real.',
				'solucao_casos_titulo'     => 'Automatice los procesos de distribución',
				'solucao_casos_1_titulo'   => 'Conecte EDI con industrias',
				'solucao_casos_1_desc'     => 'Automatice el intercambio de datos de sell-out con proveedores asociados.',
				'solucao_casos_2_titulo'   => 'Sincronice los pedidos móviles',
				'solucao_casos_2_desc'     => 'Envíe los pedidos de la fuerza de ventas directamente a Target ERP.',
				'solucao_casos_3_titulo'   => 'Concilie las operaciones financieras',
				'solucao_casos_3_desc'     => 'Integre bancos y procesos financieros entre múltiples empresas.',
				'solucao_casos_4_titulo'   => 'Conecte la logística con el ERP',
				'solucao_casos_4_desc'     => 'Integre WMS y sistemas de planificación de rutas para controlar las operaciones de entrega.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos de distribución a disposición de los agentes para automatizar la atención y los análisis.',
				'solucao_dif_titulo'       => 'Integraciones para operaciones de distribución a escala',
				'solucao_dif_corpo'        => 'Conecte operaciones con un alto volumen transaccional, manteniendo el rendimiento en múltiples sucursales, SKU e integraciones simultáneas.',
				'solucao_dif_topico_1'     => 'Gestione grandes volúmenes de datos',
				'solucao_dif_topico_2'     => 'Conecte múltiples sucursales',
				'solucao_dif_topico_3'     => 'Escale las operaciones comerciales',
				'solucao_plat_titulo'      => 'Unifique las conexiones de distribución',
				'solucao_plat_corpo'       => 'Centralice las integraciones EDI, la fuerza de ventas y los sistemas logísticos para reducir el esfuerzo necesario para conectarse con nuevos socios.',
				'solucao_plat_topico_1'    => 'Centralice las integraciones con la industria',
				'solucao_plat_topico_2'    => 'Acelere la incorporación de nuevos proveedores',
				'solucao_plat_topico_3'    => 'Reduzca los proyectos repetitivos',
				'solucao_acel_titulo'      => 'Comience con una distribución conectada',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar Target ERP con socios industriales y aplicaciones de fuerza de ventas.',
				'solucao_acel_topico_1'    => 'Conecte proveedores rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice flujos EDI',
				'solucao_acel_topico_3'    => 'Acelere la incorporación de nuevos socios',
			)
		);
	}

	/**
	 * Neogrid.
	 *
	 * @return array<string,string>
	 */
	protected function texto_es_solucao_neogrid() {
		return $this->solucao_es(
			array(
				'solucao_hero_eyebrow'     => 'para su Neogrid',
				'solucao_hero_titulo'      => 'Conecte su red EDI al ERP sin depender únicamente de conectores prediseñados',
				'solucao_hero_corpo'       => 'Integre el ecosistema EDI y de visibilidad de retail de Neogrid con los ERP, BI y sistemas corporativos para ampliar su operación más allá de las conexiones nativas.',
				'solucao_pilares_titulo'   => 'Amplíe el valor de su red Neogrid',
				'solucao_pilares_1_titulo' => 'Conecte cualquier ERP corporativo',
				'solucao_pilares_1_desc'   => 'Integre Neogrid con otros ERP además de los conectores nativos ya disponibles en el mercado.',
				'solucao_pilares_2_titulo' => 'Sincronice los datos comerciales',
				'solucao_pilares_2_desc'   => 'Conecte pedidos, facturas electrónicas e información de retail con el ERP interno.',
				'solucao_pilares_3_titulo' => 'Centralice los datos de la red',
				'solucao_pilares_3_desc'   => 'Consolide la información de ventas e inventario de múltiples socios comerciales.',
				'solucao_casos_titulo'     => 'Automatice los procesos de la cadena comercial',
				'solucao_casos_1_titulo'   => 'Traduzca automáticamente los pedidos EDI',
				'solucao_casos_1_desc'     => 'Convierta los pedidos recibidos a través de Neogrid al formato del ERP interno.',
				'solucao_casos_2_titulo'   => 'Conecte los datos con el BI corporativo',
				'solucao_casos_2_desc'     => 'Envíe información de retail y distribución para análisis estratégicos.',
				'solucao_casos_3_titulo'   => 'Integre las facturas electrónicas con el área financiera',
				'solucao_casos_3_desc'     => 'Conecte los documentos fiscales procesados a través de Neogrid con los sistemas financieros.',
				'solucao_casos_4_titulo'   => 'Monitore quiebres de stock e inventario',
				'solucao_casos_4_desc'     => 'Consolide indicadores comerciales para los equipos de ventas y operaciones.',
				'solucao_casos_5_titulo'   => 'Conecte agentes de IA',
				'solucao_casos_5_desc'     => 'Ponga los datos comerciales y de retail a disposición de los agentes para automatizar la atención y los análisis.',
				'solucao_dif_titulo'       => 'Traduzca EDI de forma segura',
				'solucao_dif_corpo'        => 'Conecte las API y los formatos EDI de Neogrid mediante la traducción de mensajes para garantizar la comunicación entre diferentes sistemas.',
				'solucao_dif_topico_1'     => 'Integre las API y EDI de Neogrid',
				'solucao_dif_topico_2'     => 'Traduzca formatos automáticamente',
				'solucao_dif_topico_3'     => 'Conecte ERP heterogéneos',
				'solucao_plat_titulo'      => 'Conecte más allá del ERP principal',
				'solucao_plat_corpo'       => 'Amplíe el ecosistema Neogrid conectando datos EDI y de visibilidad con nuevos sistemas, sin limitar la operación a los conectores existentes.',
				'solucao_plat_topico_1'    => 'Centralice los datos de la cadena',
				'solucao_plat_topico_2'    => 'Conecte sistemas adicionales',
				'solucao_plat_topico_3'    => 'Amplíe las integraciones existentes',
				'solucao_acel_titulo'      => 'Comience con los datos comerciales conectados',
				'solucao_acel_corpo'       => 'Utilice un modelo listo para conectar Neogrid con el ERP y el BI mediante flujos estructurados de datos comerciales.',
				'solucao_acel_topico_1'    => 'Conecte EDI rápidamente',
				'solucao_acel_topico_2'    => 'Reutilice los flujos comerciales',
				'solucao_acel_topico_3'    => 'Acelere nuevas integraciones',
			)
		);
	}
}
