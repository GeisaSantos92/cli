<?php
/**
 * Seed — texto em inglês das soluções (taxonomia, landings e menus).
 *
 * A taxonomia `cli_categoria_solucao` é traduzível: cada categoria e cada tipo
 * tem um termo em inglês vinculado ao português, e é ele que os menus e os
 * cards em inglês apontam.
 *
 * Cada landing tem um método `texto_en_solucao_*()` com **apenas os campos de
 * texto**; imagens, ícones, logos e as FAQ vinculadas vêm copiados do original
 * por `traduzir_post()`.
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
 * Conteúdo em inglês das soluções.
 */
trait Cliconnect_Seed_En_Solucoes {

	/**
	 * Termos da taxonomia: chave do seed => [nome em inglês, slug em inglês].
	 *
	 * Mesma ordem de `criar_solucoes()`, para as duas listas serem conferidas
	 * lado a lado.
	 *
	 * Terceiro elemento (opcional): slug do **post** em inglês. Só aparece onde
	 * o nome é igual em português — compartilhar slug entre idiomas é recurso
	 * do Polylang Pro, e sem ele o WordPress acrescenta um `-2` em silêncio.
	 *
	 * @return array<string,array{0:string,1:string,2?:string}>
	 */
	protected function termos_solucao_en() {
		return array(
			// Categorias (nível 1).
			'tecnologia'                         => array( 'Technologies', 'technology' ),
			'industria'                          => array( 'Industry', 'industry' ),
			'departamento'                       => array( 'Department', 'department' ),
			'nuvem'                              => array( 'Cloud', 'cloud' ),
			'por-iniciativa'                     => array( 'By Initiative', 'by-initiative' ),

			// Tecnologia.
			'claude'                             => array( 'Claude', 'claude-en', 'claude-integration' ),
			'chatgpt'                            => array( 'ChatGPT', 'chatgpt-en', 'chatgpt-integration' ),
			'sap'                                => array( 'SAP', 'sap-en', 'sap-integration' ),
			'salesforce'                         => array( 'Salesforce', 'salesforce-en', 'salesforce-integration' ),
			'totvs-protheus'                     => array( 'TOTVS Protheus', 'totvs-protheus-en', 'totvs-protheus-integration' ),
			'sankhya'                            => array( 'Sankhya', 'sankhya-en', 'sankhya-integration' ),
			'senior'                             => array( 'Senior', 'senior-en', 'senior-integration' ),
			'dynamics-365'                       => array( 'Dynamics 365', 'dynamics-365-en', 'dynamics-365-integration' ),

			// Tecnologia — landings das branches de solução por tecnologia.
			'salesforce-sales-cloud'             => array( 'Salesforce Sales Cloud', 'salesforce-sales-cloud-en', 'salesforce-sales-cloud-integration' ),
			'salesforce-service-cloud'           => array( 'Salesforce Service Cloud', 'salesforce-service-cloud-en', 'salesforce-service-cloud-integration' ),
			'salesforce-marketing-cloud'         => array( 'Salesforce Marketing Cloud', 'salesforce-marketing-cloud-en', 'salesforce-marketing-cloud-integration' ),
			'totvs-datasul'                      => array( 'TOTVS Datasul', 'totvs-datasul-en', 'totvs-datasul-integration' ),
			'totvs-winthor'                      => array( 'TOTVS Winthor', 'totvs-winthor-en', 'totvs-winthor-integration' ),
			'totvs-logix'                        => array( 'TOTVS Logix', 'totvs-logix-en', 'totvs-logix-integration' ),
			'rd-station-crm'                     => array( 'RD Station CRM', 'rd-station-crm-en', 'rd-station-crm-integration' ),
			'rd-station-marketing'               => array( 'RD Station Marketing', 'rd-station-marketing-en', 'rd-station-marketing-integration' ),
			'thomson-reuters-tax-one'            => array( 'Thomson Reuters Tax One', 'thomson-reuters-tax-one-en', 'thomson-reuters-tax-one-integration' ),
			'freshservice'                       => array( 'Freshservice', 'freshservice-en', 'freshservice-integration' ),
			'servicenow'                         => array( 'ServiceNow', 'servicenow-en', 'servicenow-integration' ),
			'portal-de-api'                      => array( 'API Portal / MCP Server', 'api-portal-mcp-server' ),
			'zendesk'                            => array( 'Zendesk', 'zendesk-en', 'zendesk-integration' ),
			'bionexo'                            => array( 'Bionexo', 'bionexo-en', 'bionexo-integration' ),
			'tasy'                               => array( 'Tasy', 'tasy-en', 'tasy-integration' ),
			'mv'                                 => array( 'MV', 'mv-en', 'mv-integration' ),
			'vtex'                               => array( 'VTEX', 'vtex-en', 'vtex-integration' ),
			'shopify'                            => array( 'Shopify', 'shopify-en', 'shopify-integration' ),
			'magento'                            => array( 'Magento / Adobe Commerce', 'magento-adobe-commerce-en', 'magento-adobe-commerce-integration' ),
			'onblox'                             => array( 'OnBlox (WMS/TMS)', 'onblox-wms-tms-en', 'onblox-wms-tms-integration' ),
			'narwal'                             => array( 'Narwal (Foreign Trade)', 'narwal-foreign-trade' ),
			'neogrid'                            => array( 'Neogrid', 'neogrid-en', 'neogrid-integration' ),
			'target-sistemas'                    => array( 'Target Sistemas (Distribution ERP)', 'target-sistemas-distribution-erp' ),
			'sap-business-one'                   => array( 'SAP Business One', 'sap-business-one-en', 'sap-business-one-integration' ),
			'sap-ecc'                            => array( 'SAP ECC', 'sap-ecc-en', 'sap-ecc-integration' ),
			'oracle-netsuite'                    => array( 'Oracle NetSuite', 'oracle-netsuite-en', 'oracle-netsuite-integration' ),

			// Tecnologia — catálogo de tecnologias e landings de IA.
			'hubspot-crm'                        => array( 'HubSpot CRM', 'hubspot-crm-en', 'hubspot-crm-integration' ),
			'totvs-consinco'                     => array( 'TOTVS Consinco', 'totvs-consinco-en', 'totvs-consinco-integration' ),
			'totvs-linx'                         => array( 'TOTVS Linx', 'totvs-linx-en', 'totvs-linx-integration' ),
			'totvs-rm'                           => array( 'TOTVS RM', 'totvs-rm-en', 'totvs-rm-integration' ),
			'arius-erp'                          => array( 'Arius ERP', 'arius-erp-en', 'arius-erp-integration' ),
			'ciss-poder-erp'                     => array( 'CISS Poder ERP', 'ciss-poder-erp-en', 'ciss-poder-erp-integration' ),
			'ifs-cloud'                          => array( 'IFS Cloud', 'ifs-cloud-en', 'ifs-cloud-integration' ),
			'qad-redzone'                        => array( 'QAD Redzone', 'qad-redzone-en', 'qad-redzone-integration' ),
			'rp-info'                            => array( 'RP Info', 'rp-info-en', 'rp-info-integration' ),
			'viasoft'                            => array( 'Viasoft', 'viasoft-en', 'viasoft-integration' ),
			'onclick-erp'                        => array( 'Onclick ERP', 'onclick-erp-en', 'onclick-erp-integration' ),
			'propz'                              => array( 'Propz', 'propz-en', 'propz-integration' ),
			'microsoft-teams'                    => array( 'Microsoft Teams', 'microsoft-teams-en', 'microsoft-teams-integration' ),
			'snowflake'                          => array( 'Snowflake', 'snowflake-en', 'snowflake-integration' ),
			'databricks'                         => array( 'Databricks', 'databricks-en', 'databricks-integration' ),
			'microsoft-azure'                    => array( 'Microsoft Azure', 'microsoft-azure-en', 'microsoft-azure-integration' ),
			'gemini'                             => array( 'Gemini', 'gemini-en', 'gemini-integration' ),

			// Indústria.
			'servicos-financeiros'               => array( 'Financial Services', 'financial-services' ),
			'manufatura'                         => array( 'Manufacturing', 'manufacturing' ),
			'logistica-3pl'                      => array( 'Logistics (3PL)', 'logistics-3pl' ),
			'software-isv'                       => array( 'Software (ISV)', 'software-isv-en', 'software-isv-solutions' ),
			'varejo'                             => array( 'Retail', 'retail' ),
			'hotelaria-e-turismo'                => array( 'Hospitality and Travel', 'hospitality-and-travel' ),
			'seguros'                            => array( 'Insurance', 'insurance' ),

			// Departamento.
			'recursos-humanos-rh'                => array( 'Human Resources (HR)', 'human-resources-hr' ),
			'operacoes-de-receita-revops'        => array( 'Revenue Operations (RevOps)', 'revenue-operations-revops' ),
			'marketing'                          => array( 'Marketing', 'marketing-en', 'marketing-integration' ),
			'financeiro'                         => array( 'Finance', 'finance' ),

			// Nuvem.
			'aws'                                => array( 'AWS', 'aws-en', 'aws-integration' ),
			'google-cloud'                       => array( 'Google Cloud', 'google-cloud-en', 'google-cloud-integration' ),
			'azure'                              => array( 'Azure', 'azure-en', 'azure-integration' ),

			// Por Iniciativa.
			'atualizacao-de-sistemas-legados'    => array( 'Legacy System Modernisation', 'legacy-system-modernisation' ),
			'pedido-ao-recebimento'              => array( 'Order to Cash', 'order-to-cash' ),
			'ia-corporativa'                     => array( 'Enterprise AI', 'enterprise-ai' ),
			'compras-ao-pagamento'               => array( 'Source to Pay', 'source-to-pay' ),
			'jornada-do-colaborador'             => array( 'Employee Journey', 'employee-journey' ),
			'soberania-de-dados'                 => array( 'Data Sovereignty', 'data-sovereignty' ),
			'visao-360-do-cliente'               => array( '360° Customer View', '360-customer-view' ),
			'modernizacao-de-erp'                => array( 'ERP Modernisation', 'erp-modernisation' ),
			'integracao-pos-fusao'               => array( 'Post-Merger Integration', 'post-merger-integration' ),
			'centro-de-excelencia-em-integracao' => array( 'Integration Center of Excellence', 'integration-center-of-excellence' ),
		);
	}

	/* =====================================================================
	   MENUS
	   ===================================================================== */

	/**
	 * Monta os três menus em inglês, espelhando `criar_menus()`.
	 *
	 * @param array<string,int> $termos_en chave => term_id em inglês.
	 * @return void
	 */
	protected function criar_menus_en( $termos_en ) {
		$tax           = 'cli_categoria_solucao';
		$solucoes_base = home_url( '/' . $this->lang . '/solucoes/' );
		$cases_url     = home_url( '/' . $this->lang . '/cases/' );
		$blog_url      = $this->url_pagina_traduzida( 'blog' );

		$turl = function ( $chave ) use ( $termos_en, $tax, $solucoes_base ) {
			if ( empty( $termos_en[ $chave ] ) ) {
				return $solucoes_base;
			}

			$link = get_term_link( (int) $termos_en[ $chave ], $tax );

			return is_wp_error( $link ) ? $solucoes_base : $link;
		};

		$solucoes_mega = array(
			array(
				'titulo' => 'Technology',
				'url'    => $turl( 'tecnologia' ),
				'filhos' => array(
					'Claude'         => $turl( 'claude' ),
					'ChatGPT'        => $turl( 'chatgpt' ),
					'SAP'            => $turl( 'sap' ),
					'Salesforce'     => $turl( 'salesforce' ),
					'TOTVS Protheus' => $turl( 'totvs-protheus' ),
					'Sankhya'        => $turl( 'sankhya' ),
					'Senior'         => $turl( 'senior' ),
					'Dynamics 365'   => $turl( 'dynamics-365' ),
				),
			),
			array(
				'titulo' => 'Industry',
				'url'    => $turl( 'industria' ),
				'filhos' => array(
					'Financial Services'     => $turl( 'servicos-financeiros' ),
					'Manufacturing'          => $turl( 'manufatura' ),
					'Logistics (3PL)'        => $turl( 'logistica-3pl' ),
					'Software (ISV)'         => $turl( 'software-isv' ),
					'Retail'                 => $turl( 'varejo' ),
					'Hospitality and Tourism' => $turl( 'hotelaria-e-turismo' ),
					'Insurance'              => $turl( 'seguros' ),
				),
			),
			array(
				'titulo' => 'Department',
				'url'    => $turl( 'departamento' ),
				'filhos' => array(
					'Human Resources (HR)'        => $turl( 'recursos-humanos-rh' ),
					'Revenue Operations (RevOps)' => $turl( 'operacoes-de-receita-revops' ),
					'Marketing'                   => $turl( 'marketing' ),
					'Finance'                     => $turl( 'financeiro' ),
				),
			),
			array(
				'titulo' => 'Cloud',
				'url'    => $turl( 'nuvem' ),
				'filhos' => array(
					'AWS'          => $turl( 'aws' ),
					'Google Cloud' => $turl( 'google-cloud' ),
					'Azure'        => $turl( 'azure' ),
				),
			),
			array(
				'titulo' => 'By Initiative',
				'url'    => $turl( 'por-iniciativa' ),
				'filhos' => array(
					'Legacy System Modernization' => $turl( 'atualizacao-de-sistemas-legados' ),
					'Order-to-Cash (O2C)'               => $turl( 'pedido-ao-recebimento' ),
					'Enterprise AI'               => $turl( 'ia-corporativa' ),
					'Source-to-Pay (S2P)'               => $turl( 'compras-ao-pagamento' ),
					'Hire-to-Retire (H2R)'            => $turl( 'jornada-do-colaborador' ),
					'Data Sovereignty'            => $turl( 'soberania-de-dados' ),
					'360° Customer View'          => $turl( 'visao-360-do-cliente' ),
					'ERP Modernisation'           => $turl( 'modernizacao-de-erp' ),
				),
			),
			array(
				'titulo' => 'View All',
				'url'    => $solucoes_base,
			),
		);

		$descricao_produto    = 'Integrate all your systems and deploy custom AI agents across your business processes.';
		$descricao_flow       = 'Build portals, registrations and approvals already integrated into your systems, no code and no spreadsheets.';
		$descricao_signature  = 'A dedicated experience for companies managing mission-critical projects that require a higher level of oversight, governance, and support.';

		$this->montar_menu_traduzido(
			'principal',
			'CLI — Main Menu (EN)',
			array(
				array(
					'titulo' => 'Platform',
					'url'    => '#', // Sem URL, como no português: só abre o painel de cartões.
					'filhos' => array(
						array(
							'titulo'    => 'CLI Connect',
							'url'       => $this->url_pagina_traduzida( 'cli-connect' ),
							'descricao' => $descricao_produto,
						),
						array(
							'titulo'    => 'CLI Flow',
							'url'       => $this->url_pagina_traduzida( 'cli-flow' ),
							'descricao' => $descricao_flow,
						),
						array(
							'titulo'    => 'CLI Signature',
							'url'       => $this->url_pagina_traduzida( 'cli-signature' ),
							'descricao' => $descricao_signature,
						),
					),
				),
				array(
					'titulo' => 'Solutions',
					'url'    => $solucoes_base,
					'filhos' => $solucoes_mega,
				),
				array(
					'titulo' => 'Resources',
					'url'    => '#', // Sem URL, como no português: só abre o dropdown em lista.
					'filhos' => array(
						'Become a Partner' => $this->url_pagina_traduzida( 'programa-de-parceiros' ),
						'Careers'          => $this->url_pagina_traduzida( 'trabalhe-conosco' ),
						'Blog'             => $blog_url,
						'Contact'          => $this->url_pagina_traduzida( 'contato' ),
					),
				),
				array( 'titulo' => 'SAP Integration', 'url' => $this->url_pagina_traduzida( 'integracao-sap' ) ),
				// array( 'titulo' => 'Case studies', 'url' => $cases_url ), // oculto
			)
		);

		$this->montar_menu_traduzido(
			'rodape',
			'CLI — Footer (EN)',
			array(
				array(
					'titulo' => 'col-platform-resources',
					'url'    => '#',
					'filhos' => array(
						array(
							'titulo' => 'Platform',
							'url'    => '#', // Sem URL: só agrupa CLI Connect, CLI Flow e CLI Signature.
							'filhos' => array(
								'CLI Connect'   => $this->url_pagina_traduzida( 'cli-connect' ),
								'CLI Flow'      => $this->url_pagina_traduzida( 'cli-flow' ),
								'CLI Signature' => $this->url_pagina_traduzida( 'cli-signature' ),
							),
						),
						array(
							'titulo' => 'Resources',
							'url'    => $this->url_pagina_traduzida( 'contato' ),
							'filhos' => array(
								// 'Case studies' => $cases_url, // oculto
								'Become a Partner' => $this->url_pagina_traduzida( 'programa-de-parceiros' ),
								'Blog'             => $blog_url,
								'Careers'          => $this->url_pagina_traduzida( 'trabalhe-conosco' ),
								'Contact'          => $this->url_pagina_traduzida( 'contato' ),
							),
						),
					),
				),
				array(
					'titulo' => 'col-technology',
					'url'    => '#',
					'filhos' => array(
						array(
							'titulo' => 'Systems',
							'url'    => $turl( 'tecnologia' ),
							'filhos' => array(
								'Claude'         => $turl( 'claude' ),
								'ChatGPT'        => $turl( 'chatgpt' ),
								'SAP'            => $turl( 'sap' ),
								'Salesforce'     => $turl( 'salesforce' ),
								'TOTVS Protheus' => $turl( 'totvs-protheus' ),
								'Sankhya'        => $turl( 'sankhya' ),
								'Senior'         => $turl( 'senior' ),
								'Dynamics 365'   => $turl( 'dynamics-365' ),
								array(
									'titulo'  => 'View All',
									'url'     => $turl( 'tecnologia' ),
									'classes' => 'link-ver-todos',
								),
							),
						),
					),
				),
				array(
					'titulo' => 'col-industry',
					'url'    => '#',
					'filhos' => array(
						array(
							'titulo' => 'Industry',
							'url'    => $turl( 'industria' ),
							'filhos' => array(
								'Financial Services'     => $turl( 'servicos-financeiros' ),
								'Manufacturing'          => $turl( 'manufatura' ),
								'Logistics (3PL)'        => $turl( 'logistica-3pl' ),
								'Software (ISV)'         => $turl( 'software-isv' ),
								'Retail'                 => $turl( 'varejo' ),
								'Hospitality and Tourism' => $turl( 'hotelaria-e-turismo' ),
								'Insurance'              => $turl( 'seguros' ),
							),
						),
					),
				),
				array(
					'titulo' => 'col-department-cloud',
					'url'    => '#',
					'filhos' => array(
						array(
							'titulo' => 'Department',
							'url'    => $turl( 'departamento' ),
							'filhos' => array(
								'Human Resources (HR)'        => $turl( 'recursos-humanos-rh' ),
								'Revenue Operations (RevOps)' => $turl( 'operacoes-de-receita-revops' ),
								'Marketing'                   => $turl( 'marketing' ),
								'Finance'                     => $turl( 'financeiro' ),
							),
						),
						array(
							'titulo' => 'Cloud',
							'url'    => $turl( 'nuvem' ),
							'filhos' => array(
								'AWS'          => $turl( 'aws' ),
								'Google Cloud' => $turl( 'google-cloud' ),
								'Azure'        => $turl( 'azure' ),
							),
						),
					),
				),
				array(
					'titulo' => 'col-initiatives',
					'url'    => '#',
					'filhos' => array(
						array(
							'titulo' => 'Initiatives',
							'url'    => $turl( 'por-iniciativa' ),
							'filhos' => array(
								'Legacy System Modernization' => $turl( 'atualizacao-de-sistemas-legados' ),
								'Enterprise AI'               => $turl( 'ia-corporativa' ),
								'Source-to-Pay (S2P)'               => $turl( 'compras-ao-pagamento' ),
								'Order-to-Cash (O2C)'               => $turl( 'pedido-ao-recebimento' ),
								'Hire-to-Retire (H2R)'            => $turl( 'jornada-do-colaborador' ),
								'Data Sovereignty'            => $turl( 'soberania-de-dados' ),
								'360° Customer View'          => $turl( 'visao-360-do-cliente' ),
								'ERP Modernisation'           => $turl( 'modernizacao-de-erp' ),
							),
						),
					),
				),
			)
		);

		$this->montar_menu_traduzido(
			'rodape_legal',
			'CLI — Footer Legal (EN)',
			array(
				'Privacy Policy' => $this->url_pagina_traduzida( 'privacidade' ),
			)
		);
	}

	/* =====================================================================
	   LANDINGS
	   ===================================================================== */

	/**
	 * Rótulos que se repetem em toda landing de solução.
	 *
	 * Entram em todas as soluções por `solucao_en()`. Campo vazio no português
	 * é ignorado por `copiar_campos_acf()`, então trazer o CTA de Casos de Uso
	 * aqui não liga a seção onde ela não existe.
	 *
	 * @return array<string,string>
	 */
	protected function base_solucao_en() {
		return array(
			'solucao_hero_btn1_texto' => 'Schedule a demo',
			'solucao_hero_btn1_url'   => '/en/contact/',
			// O segundo CTA do hero leva ao Contato (antes, WhatsApp). As landings de
			// indústria/departamento sobrescrevem com "Explore the platform".
			'solucao_hero_btn2_texto' => 'Explore our solution',
			'solucao_hero_btn2_url'   => '/en/contact/',
			'solucao_pilares_eyebrow' => 'Pillars',
			'solucao_casos_eyebrow'   => 'Use cases',
			'solucao_casos_cta_texto' => 'Schedule a demo',
			'solucao_casos_cta_url'   => '/en/contact/',
			'solucao_selos_eyebrow'   => 'compliance & security',
			'solucao_selos_titulo'    => 'We lead the market in compliance and security',
			'solucao_selos_corpo'     => 'Your data, processes, and integrations are protected by the highest global standards.',
			'solucao_faq_titulo'      => 'Frequently Asked Questions',
			'solucao_dif_eyebrow'     => 'Technical advantage',
			'solucao_acel_eyebrow'    => 'Integration accelerators',
			'solucao_acel_btn_texto'  => 'Get started',
			'solucao_acel_btn_url'    => '/en/contact/',
		);
	}

	/**
	 * Junta os rótulos comuns aos campos próprios de uma landing.
	 *
	 * @param array<string,string> $campos Campos específicos da solução.
	 * @return array<string,string>
	 */
	protected function solucao_en( $campos ) {
		return array_merge( $this->base_solucao_en(), $campos );
	}

	/* --- Indústria ------------------------------------------------------- */

	/**
	 * Serviços Financeiros.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_servicos_financeiros() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations protected by the highest global standards.',
				'solucao_hero_btn2_texto'      => 'Explore the platform',
				'solucao_hero_eyebrow'         => 'For financial services',
				'solucao_hero_titulo'          => 'From implementation to production in weeks.',
				'solucao_hero_titulo_destaque' => 'Because banks don\'t wait.',
				'solucao_hero_corpo'           => 'Connect banking systems, digital platforms, and security solutions in a single integration architecture built to evolve continuously.',
				'solucao_metrica_1_numero'     => '95%',
				'solucao_metrica_1_rotulo'     => 'faster identity verification',
				'solucao_metrica_2_numero'     => '24,000',
				'solucao_metrica_2_rotulo'     => 'hours of manual work eliminated',
				'solucao_metrica_3_numero'     => '5%',
				'solucao_metrica_3_rotulo'     => 'increase in NPS',
				'solucao_pilares_titulo'       => 'Faster, safer, and smarter integrations',
				'solucao_pilares_1_titulo'     => 'Compliance built into the architecture',
				'solucao_pilares_1_desc'       => 'Access control, traceability, and governance for highly regulated environments.',
				'solucao_pilares_2_titulo'     => 'Integrations that evolve with your business',
				'solucao_pilares_2_desc'       => 'New workflows, changes, and improvements become part of operations without starting a new project for every change.',
				'solucao_pilares_3_titulo'     => 'Data ready for automation and AI',
				'solucao_pilares_3_desc'       => 'Turn scattered information into connected processes ready to power intelligent agents and real-time analytics.',
				'solucao_logos_texto'          => 'We integrate financial services for major companies',
				'solucao_casos_titulo'         => 'Faster, safer, and smarter integrations',
				'solucao_casos_1_titulo'       => 'Connected core banking',
				'solucao_casos_1_desc'         => 'Integrate banking systems with ERPs, CRMs, and digital platforms.',
				'solucao_casos_2_titulo'       => 'Real-time payments',
				'solucao_casos_2_desc'         => 'Automate information exchange between financial institutions and internal systems.',
				'solucao_casos_3_titulo'       => 'Fraud prevention',
				'solucao_casos_3_desc'         => 'Connect fraud prevention engines, analytics platforms, and digital channels.',
				'solucao_casos_4_titulo'       => 'Automated lending',
				'solucao_casos_4_desc'         => 'Orchestrate validations, documents, and approvals across multiple systems.',
				'solucao_casos_5_titulo'       => '360° customer view',
				'solucao_casos_5_desc'         => 'Centralize financial, commercial, and operational data in a single journey.',
				'solucao_casos_6_titulo'       => 'Data for artificial intelligence',
				'solucao_casos_6_desc'         => 'Make reliable information available to intelligent agents and advanced analytics.',
			)
		);
	}

	/**
	 * Manufatura.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_manufatura() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a Demo',
				'solucao_casos_cta_texto'  => 'Schedule a Demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected according to the highest global standards.',
				'solucao_hero_btn2_texto'      => 'Explore the Platform',
				'solucao_hero_eyebrow'         => 'For manufacturing',
				'solucao_hero_titulo'          => 'Connect your factory from the shop floor to the cloud',
				'solucao_hero_titulo_destaque' => 'without disrupting operations.',
				'solucao_hero_corpo'           => 'Integrate SAP S/4HANA, MES, WMS, Salesforce, and industrial systems to accelerate projects, increase operational visibility, and securely modernize manufacturing.',
				'solucao_metrica_1_numero'     => '4x',
				'solucao_metrica_1_rotulo'     => 'faster supplier onboarding',
				'solucao_metrica_2_numero'     => '50%',
				'solucao_metrica_2_rotulo'     => 'efficiency gain',
				'solucao_metrica_3_numero'     => '30s',
				'solucao_metrica_3_rotulo'     => 'for automated order processing',
				'solucao_pilares_titulo'       => 'Modernize your industrial operations with integrations built to scale',
				'solucao_pilares_1_titulo'     => 'Monitor your entire operation in real time',
				'solucao_pilares_1_desc'       => 'Connect production, inventory, and logistics to track up-to-date metrics across the entire factory.',
				'solucao_pilares_2_titulo'     => 'Securely connect the factory and the cloud',
				'solucao_pilares_2_desc'       => 'Integrate industrial environments with the cloud using a zero-trust architecture without disrupting operations.',
				'solucao_pilares_3_titulo'     => 'Continuously feed AI initiatives',
				'solucao_pilares_3_desc'       => 'Make real-time production data available for analytics, AI, and intelligent automation.',
				'solucao_logos_texto'          => 'We integrate manufacturing operations for major companies.',
				'solucao_casos_titulo'         => 'Automate key manufacturing processes',
				'solucao_casos_1_titulo'       => 'Migrate to SAP S/4HANA with no downtime',
				'solucao_casos_1_desc'         => 'Connect systems during migration while maintaining uninterrupted industrial operations.',
				'solucao_casos_2_titulo'       => 'Automate the Order-to-Cash cycle',
				'solucao_casos_2_desc'         => 'Integrate orders, billing, and logistics to reduce delays and operational rework.',
				'solucao_casos_3_titulo'       => 'Digitize Procure-to-Pay',
				'solucao_casos_3_desc'         => 'Connect SAP Ariba, ERP systems, and suppliers to speed up purchasing and approvals.',
				'solucao_casos_4_titulo'       => 'Feed AI with production data',
				'solucao_casos_4_desc'         => 'Continuously send industrial data to analytics platforms and artificial intelligence models.',
				'solucao_casos_5_titulo'       => 'Securely connect OT and the cloud',
				'solucao_casos_5_desc'         => 'Integrate MES, IoT, and industrial equipment with data platforms without opening firewall ports.',
			)
		);
	}

	/**
	 * Logística (3PL).
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_logistica_3pl() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a Demo',
				'solucao_casos_cta_texto'  => 'Schedule a Demo',
				'solucao_selos_titulo'     => 'We Lead the Market in Compliance and Security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_hero_btn2_texto'      => 'Explore the Platform',
				'solucao_hero_eyebrow'         => 'For logistics',
				'solucao_hero_titulo'          => 'Connect customers, carriers, and logistics systems',
				'solucao_hero_titulo_destaque' => 'on a single platform',
				'solucao_hero_corpo'           => 'Integrate ERP systems, WMS, carriers, and marketplaces to accelerate new customer onboarding, automate operations, and scale your logistics with predictability.',
				'solucao_metrica_1_numero'     => '80%',
				'solucao_metrica_1_rotulo'     => 'increase in real-time data accuracy',
				'solucao_metrica_2_numero'     => '50%',
				'solucao_metrica_2_rotulo'     => 'reduction in partner and system integration time',
				'solucao_metrica_3_numero'     => '1',
				'solucao_metrica_3_rotulo'     => 'single platform to connect every customer',
				'solucao_pilares_titulo'       => 'Scale your logistics operations without adding complexity',
				'solucao_pilares_1_titulo'     => 'Accelerate New Customer Onboarding',
				'solucao_pilares_1_desc'       => 'Reuse ERP and WMS integrations to reduce implementation time for new contracts.',
				'solucao_pilares_2_titulo'     => 'Synchronize Inventory Automatically',
				'solucao_pilares_2_desc'       => 'Keep inventory levels up to date across customers, logistics providers, and enterprise systems.',
				'solucao_pilares_3_titulo'     => 'Automate Documents with AI',
				'solucao_pilares_3_desc'       => 'Extract information from PDFs and emails to automatically trigger logistics processes.',
				'solucao_logos_texto'          => 'We integrate logistics operations for major companies.',
				'solucao_casos_titulo'         => 'Automate Key Logistics Processes',
				'solucao_casos_1_titulo'       => 'Synchronize Inventory Levels',
				'solucao_casos_1_desc'         => 'Automatically update inventory balances across WMS, ERP, and customer systems in real time.',
				'solucao_casos_2_titulo'       => 'Automate Multichannel Orders',
				'solucao_casos_2_desc'         => 'Receive marketplace orders and automatically route them for picking and shipping.',
				'solucao_casos_3_titulo'       => 'Connect Multiple Carriers',
				'solucao_casos_3_desc'         => 'Centralize carrier integrations without building separate connections for each operation.',
				'solucao_casos_4_titulo'       => 'Automate Returns',
				'solucao_casos_4_desc'         => 'Automatically manage return merchandise authorization (RMA) processes across customers, carriers, and distribution centers.',
				'solucao_casos_5_titulo'       => 'Forecast Demand Spikes with AI',
				'solucao_casos_5_desc'         => 'Use operational data to anticipate volumes and improve logistics planning.',
			)
		);
	}

	/**
	 * Software (ISV).
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_software_isv() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a Demo',
				'solucao_casos_cta_texto'  => 'Schedule a Demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected according to the highest global standards.',
				'solucao_hero_btn2_texto'      => 'Explore the Platform',
				'solucao_hero_eyebrow'         => 'For software companies',
				'solucao_hero_titulo'          => 'Deliver native integrations to your customers',
				'solucao_hero_titulo_destaque' => 'without rebuilding connectors for every project',
				'solucao_hero_corpo'           => 'Connect your product to ERP systems, CRMs, and enterprise applications using reusable integrations, native APIs, and a platform built to scale your software.',
				'solucao_metrica_1_numero'     => '4x',
				'solucao_metrica_1_rotulo'     => 'faster delivery of integration and development projects',
				'solucao_metrica_2_numero'     => '350%',
				'solucao_metrica_2_rotulo'     => 'increase in ROI in technology environments',
				'solucao_metrica_3_numero'     => '5 days',
				'solucao_metrica_3_rotulo'     => 'to the first integration',
				'solucao_pilares_titulo'       => 'Turn integrations into a competitive advantage',
				'solucao_pilares_1_titulo'     => 'Connect any ERP or CRM',
				'solucao_pilares_1_desc'       => 'Expand your product’s compatibility with ready-to-use integrations for different enterprise platforms.',
				'solucao_pilares_2_titulo'     => 'Deliver integrations in minutes',
				'solucao_pilares_2_desc'       => 'Quickly deploy your first integration pipeline using reusable connectors and a low-code architecture.',
				'solucao_pilares_3_titulo'     => 'Scale without increasing costs',
				'solucao_pilares_3_desc'       => 'Grow based on platform usage without charging for or maintaining individual connectors.',
				'solucao_logos_texto'          => 'We integrate software from leading companies.',
				'solucao_casos_titulo'         => 'Deliver integrations as part of your product',
				'solucao_casos_1_titulo'       => 'Offer native integrations',
				'solucao_casos_1_desc'         => 'Use reusable components to connect your software to leading enterprise systems.',
				'solucao_casos_2_titulo'       => 'Build AI agents with MCP',
				'solucao_casos_2_desc'         => 'Develop intelligent agents exposed as MCP servers integrated into your product.',
				'solucao_casos_3_titulo'       => 'Deploy in the customer’s environment',
				'solucao_casos_3_desc'         => 'Run integrations on the customer’s infrastructure without a VPN or open ports.',
				'solucao_casos_4_titulo'       => 'Monitor all customers',
				'solucao_casos_4_desc'         => 'Centralize metrics, executions, and integrations in a single operations dashboard.',
				'solucao_casos_5_titulo'       => 'Connect any AI model',
				'solucao_casos_5_desc'         => 'Orchestrate different LLM providers directly within your product’s integration workflows.',
			)
		);
	}

	/**
	 * Varejo.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_varejo() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a Demo',
				'solucao_selos_titulo'     => 'We Lead the Market in Compliance and Security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_hero_btn2_texto'      => 'Explore the Platform',
				'solucao_hero_eyebrow'         => 'For retail',
				'solucao_hero_titulo'          => 'Connect',
				'solucao_hero_titulo_destaque' => 'the entire shopping journey,',
				'solucao_hero_titulo_fim'      => 'from cart to delivery.',
				'solucao_hero_corpo'           => 'Integrate e-commerce, ERP, logistics, CRM, and marketplaces to deliver consistent experiences, accelerate deliveries, and evolve your operations without disruption.',
				'solucao_metrica_1_numero'     => '70%',
				'solucao_metrica_1_rotulo'     => 'Reduction in delivery time.',
				'solucao_metrica_2_numero'     => '40%',
				'solucao_metrica_2_rotulo'     => 'Faster supplier onboarding',
				'solucao_metrica_3_numero'     => '1,600%',
				'solucao_metrica_3_rotulo'     => 'ROI in 10 months',
				'solucao_pilares_titulo'       => 'Turn connected data into better shopping experiences',
				'solucao_pilares_1_titulo'     => 'Unify Your Customer View',
				'solucao_pilares_1_desc'       => 'Centralize sales, customer service, and logistics information to personalize every customer interaction.',
				'solucao_pilares_2_titulo'     => 'Migrate Platforms Without Disrupting Sales',
				'solucao_pilares_2_desc'       => 'Switch e-commerce platforms while keeping operations, orders, and integrations running smoothly.',
				'solucao_pilares_3_titulo'     => 'Automate Deliveries with AI',
				'solucao_pilares_3_desc'       => 'Optimize routes, logistics decisions, and delivery processes using real-time data.',
				'solucao_logos_texto'          => 'We integrate retail operations for major companies.',
				'solucao_casos_titulo'         => 'Automate Your Entire Retail Operation',
				'solucao_casos_1_titulo'       => 'Connect Shopping Experiences',
				'solucao_casos_1_desc'         => 'Integrate physical and digital channels to deliver consistent journeys across every touchpoint.',
				'solucao_casos_2_titulo'       => 'Optimize Last-Mile Delivery',
				'solucao_casos_2_desc'         => 'Automate deliveries using operational data to reduce costs and improve delivery times.',
				'solucao_casos_3_titulo'       => 'Integrate Social Commerce Channels',
				'solucao_casos_3_desc'         => 'Connect orders from social media to sales and logistics systems.',
				'solucao_casos_4_titulo'       => 'Migrate Your ERP to the Cloud',
				'solucao_casos_4_desc'         => 'Modernize your architecture while preserving integrations and business continuity.',
				'solucao_casos_5_titulo'       => 'Personalize Recommendations with AI',
				'solucao_casos_5_desc'         => 'Use integrated data to recommend products based on customer behavior and purchase history.',
				'solucao_casos_6_titulo'       => 'Automate Reverse Logistics',
				'solucao_casos_6_desc'         => 'Manage returns, refunds, and resale feasibility with intelligent automated workflows.',
			)
		);
	}

	/**
	 * Hotelaria e Turismo.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_hotelaria_e_turismo() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn2_texto'      => 'Explore the Platform',
				'solucao_hero_eyebrow'         => 'For hospitality',
				'solucao_hero_titulo'          => 'Connect data, properties, and guests',
				'solucao_hero_titulo_destaque' => 'in one integrated experience',
				'solucao_hero_corpo'           => 'Integrate PMS, CRM, booking engines, and operational systems to eliminate overbooking, personalize guest service, and accelerate hotel chain expansion.',
				'solucao_metrica_1_numero'     => '17,000+',
				'solucao_metrica_1_rotulo'     => 'guests and residents managed through synchronized workflows',
				'solucao_metrica_2_numero'     => '100%',
				'solucao_metrica_2_rotulo'     => 'automation achieved for manual reservation changes',
				'solucao_metrica_3_numero'     => '10x',
				'solucao_metrica_3_rotulo'     => 'faster launch of new services',
				'solucao_pilares_titulo'       => 'Connect your entire hotel operation on a single platform',
				'solucao_pilares_1_titulo'     => 'Synchronize room inventory in real time',
				'solucao_pilares_1_desc'       => 'Keep room availability up to date across channels to prevent overbooking and duplicate work.',
				'solucao_pilares_2_titulo'     => 'Personalize the guest experience',
				'solucao_pilares_2_desc'       => 'Unify guest profiles to deliver personalized service using artificial intelligence.',
				'solucao_pilares_3_titulo'     => 'Expand to new properties quickly',
				'solucao_pilares_3_desc'       => 'Standardize integrations by reusing components across new properties and franchises in your network.',
				'solucao_logos_texto'          => 'We integrate systems for major hospitality companies.',
				'solucao_casos_titulo'         => 'Automate key hospitality processes',
				'solucao_casos_1_titulo'       => 'Connect PMS and CRM',
				'solucao_casos_1_desc'         => 'Automatically synchronize reservations, preferences, and guest histories across systems.',
				'solucao_casos_2_titulo'       => 'Automate loyalty programs',
				'solucao_casos_2_desc'         => 'Integrate POS, reservations, and loyalty programs to offer benefits across all channels.',
				'solucao_casos_3_titulo'       => 'Consolidate property reports',
				'solucao_casos_3_desc'         => 'Centralize operational and financial metrics from all properties in a single dashboard.',
				'solucao_casos_4_titulo'       => 'Update pricing dynamically',
				'solucao_casos_4_desc'         => 'Use occupancy data to automate real-time pricing strategies.',
				'solucao_casos_5_titulo'       => 'Automate housekeeping operations',
				'solucao_casos_5_desc'         => 'Integrate housekeeping, reservations, and operations to streamline room cleaning and release.',
			)
		);
	}

	/**
	 * Seguros.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_seguros() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn2_texto'      => 'Explore the Platform',
				'solucao_hero_eyebrow'         => 'For insurance',
				'solucao_hero_titulo'          => 'Connect legacy systems and',
				'solucao_hero_titulo_destaque' => 'accelerate the launch',
				'solucao_hero_titulo_fim'      => 'of new insurance products',
				'solucao_hero_corpo'           => 'Integrate Guidewire, Duck Creek, Salesforce, and other applications without replacing your core system, modernizing operations securely and quickly.',
				'solucao_metrica_1_numero'     => '10 min',
				'solucao_metrica_1_rotulo'     => 'total time for insurance underwriting',
				'solucao_metrica_2_numero'     => '6',
				'solucao_metrica_2_rotulo'     => 'return on investment for legacy insurance systems',
				'solucao_metrica_3_numero'     => '100%',
				'solucao_metrica_3_rotulo'     => 'regulatory compliance achieved when exchanging sensitive data',
				'solucao_pilares_titulo'       => 'Your insurance operations, ready for the future',
				'solucao_pilares_1_titulo'     => 'Synchronize data in real time',
				'solucao_pilares_1_desc'       => 'Connect policies, claims, and distribution channels with continuously updated information.',
				'solucao_pilares_2_titulo'     => 'Automate decisions with AI',
				'solucao_pilares_2_desc'       => 'Use artificial intelligence to streamline underwriting and initial claims triage.',
				'solucao_pilares_3_titulo'     => 'Connect insurance brokers in real time',
				'solucao_pilares_3_desc'       => 'Provide up-to-date information to business partners through integrated portals.',
				'solucao_logos_texto'          => 'We integrate insurance systems for major companies.',
				'solucao_casos_titulo'         => 'Automate key insurance industry processes',
				'solucao_casos_1_titulo'       => 'Connect core systems to your CRM',
				'solucao_casos_1_desc'         => 'Integrate Guidewire, Duck Creek, and other platforms with the insurer’s business systems.',
				'solucao_casos_2_titulo'       => 'Automate claims management',
				'solucao_casos_2_desc'         => 'Integrate claim submission, assessment, fraud prevention, and payment into a single workflow.',
				'solucao_casos_3_titulo'       => 'Synchronize insurance broker portals',
				'solucao_casos_3_desc'         => 'Keep agents and partners up to date with consistent information on customers and policies.',
				'solucao_casos_4_titulo'       => 'Meet Open Insurance requirements',
				'solucao_casos_4_desc'         => 'Integrate systems in accordance with regulatory standards and requirements established by SUSEP.',
				'solucao_casos_5_titulo'       => 'Accelerate underwriting with AI',
				'solucao_casos_5_desc'         => 'Use intelligent models to support risk assessment and the issuance of new policies.',
			)
		);
	}

	/* --- Departamento ----------------------------------------------------- */

	/**
	 * Recursos Humanos (RH).
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_recursos_humanos_rh() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn2_texto'      => 'Explore the platform',
				'solucao_hero_eyebrow'         => 'For your HR team',
				'solucao_hero_titulo'          => 'Connect the entire employee lifecycle in',
				'solucao_hero_titulo_destaque' => 'one seamless operation',
				'solucao_hero_corpo'           => 'Integrate HRIS, payroll, ATS, and enterprise systems to automate the employee journey and keep information synchronized at all times.',
				'solucao_metrica_1_numero'     => '70%',
				'solucao_metrica_1_rotulo'     => 'reduction in payroll processing time',
				'solucao_metrica_2_numero'     => '90%',
				'solucao_metrica_2_rotulo'     => 'projected savings in ongoing maintenance costs',
				'solucao_metrica_3_numero'     => '40%',
				'solucao_metrica_3_rotulo'     => 'less time spent on manual data entry',
				'solucao_pilares_titulo'       => 'Automate your entire HR operation',
				'solucao_pilares_1_titulo'     => 'Automate the employee journey',
				'solucao_pilares_1_desc'       => 'Synchronize hires, employee changes, and terminations across all systems to eliminate manual tasks and ensure consistent data.',
				'solucao_pilares_2_titulo'     => 'Keep payroll synchronized',
				'solucao_pilares_2_desc'       => 'Automatically update data between HRIS and payroll to reduce inconsistencies and simplify monthly closing.',
				'solucao_pilares_3_titulo'     => 'Protect sensitive data',
				'solucao_pilares_3_desc'       => 'Apply personal data masking during integrations to meet LGPD requirements and strengthen governance.',
				'solucao_casos_titulo'         => 'Automate critical HR processes',
				'solucao_casos_1_titulo'       => 'Orchestrate the employee lifecycle',
				'solucao_casos_1_desc'         => 'Update HRIS, identity, payroll, and training platforms simultaneously whenever an employee joins or leaves the company.',
				'solucao_casos_2_titulo'       => 'Synchronize HRIS and payroll',
				'solucao_casos_2_desc'         => 'Ensure that employee record updates and changes are automatically reflected in payroll.',
				'solucao_casos_3_titulo'       => 'Automate new hires',
				'solucao_casos_3_desc'         => 'Automatically transfer approved candidates from the ATS to the HRIS, eliminating duplicate records and manual tasks.',
				'solucao_casos_4_titulo'       => 'Automatically revoke access',
				'solucao_casos_4_desc'         => 'Remove permissions and accounts within minutes of termination to improve security and reduce operational risks.',
				'solucao_casos_5_titulo'       => 'Anticipate employee attrition risks',
				'solucao_casos_5_desc'         => 'Use AI agents to identify retention signals and support decisions before talent is lost.',
				'solucao_casos_6_titulo'       => 'Automate internal employee changes',
				'solucao_casos_6_desc'         => 'Update roles, teams, and permissions whenever changes occur.',
				'solucao_dif_titulo'           => 'Privacy built into automation',
				'solucao_dif_corpo'            => 'Protect sensitive information throughout data transfers between systems with automatic detection and masking of personal data before integration.',
				'solucao_dif_topico_1'         => 'Automatically detect sensitive data',
				'solucao_dif_topico_2'         => 'Mask information before integration',
				'solucao_dif_topico_3'         => 'Meet LGPD requirements through governance',
			)
		);
	}

	/**
	 * Operações de Receita (RevOps).
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_operacoes_de_receita_revops() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn2_texto'  => 'Explore the platform',
				'solucao_hero_eyebrow'     => 'For your revenue operations',
				'solucao_hero_titulo'      => 'Connect your entire revenue operation.',
				'solucao_hero_corpo'       => 'Sync CRM, marketing, and customer success in real time to eliminate bottlenecks, accelerate handoffs, and keep the entire funnel up to date.',
				'solucao_pilares_titulo'   => 'Connected revenue operations',
				'solucao_pilares_1_titulo' => 'Unify revenue data',
				'solucao_pilares_1_desc'   => 'Connect marketing, sales, and customer success to prioritize opportunities using consistent information throughout the sales cycle.',
				'solucao_pilares_2_titulo' => 'Automate handoffs',
				'solucao_pilares_2_desc'   => 'Automatically hand customers from sales to customer success, reducing delays and eliminating manual processes.',
				'solucao_pilares_3_titulo' => 'Keep your pipeline clean',
				'solucao_pilares_3_desc'   => 'Continuously update records to prevent duplicates, inconsistencies, and decisions based on outdated information.',
				'solucao_logos_texto'      => 'We integrate the leading CRM, marketing, sales, and customer success platforms used by large enterprises.',
				'solucao_casos_titulo'     => 'Automate the entire revenue workflow',
				'solucao_casos_1_titulo'   => 'Automatically prioritize leads',
				'solucao_casos_1_desc'     => 'Combine CRM, marketing automation, and enrichment data to qualify opportunities more accurately.',
				'solucao_casos_2_titulo'   => 'Unify multiple CRMs',
				'solucao_casos_2_desc'     => 'Consolidate sales data from multiple CRMs to get a unified view of your pipeline.',
				'solucao_casos_3_titulo'   => 'Activate post-sales processes',
				'solucao_casos_3_desc'     => 'Automatically trigger customer success processes when a deal is won and preserve the full sales context.',
				'solucao_casos_4_titulo'   => 'Correct sales data',
				'solucao_casos_4_desc'     => 'Identify and update inconsistent records to keep opportunities, contacts, and sales forecasts reliable.',
				'solucao_casos_5_titulo'   => 'Monitor customer health',
				'solucao_casos_5_desc'     => 'Combine product, support, and NPS data to identify risks and expansion opportunities.',
				'solucao_casos_6_titulo'   => 'Automate internal changes',
				'solucao_casos_6_desc'     => 'Update roles, teams, and permissions whenever changes occur.',
				'solucao_dif_titulo'       => 'Greater autonomy for RevOps',
				'solucao_dif_corpo'        => 'Enable your RevOps team to create, adjust, and monitor integrations using an AI-powered visual builder, without relying on dedicated developers.',
				'solucao_dif_topico_1'     => 'Build integrations with a visual builder',
				'solucao_dif_topico_2'     => 'Automate workflows with AI assistance',
				'solucao_dif_topico_3'     => 'Reduce reliance on IT',
			)
		);
	}

	/**
	 * Marketing.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_marketing() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn2_texto'  => 'Explore the platform',
				'solucao_hero_eyebrow'     => 'For your marketing team',
				'solucao_hero_titulo'      => 'Connect marketing, CRM, and analytics in real time',
				'solucao_hero_corpo'       => 'Eliminate IT backlogs, synchronize information in real time, and deliver more relevant campaigns through intelligent automation across every platform in your ecosystem.',
				'solucao_metrica_1_numero' => '127%',
				'solucao_metrica_1_rotulo' => 'growth in brand awareness',
				'solucao_metrica_2_numero' => '50%',
				'solucao_metrica_2_rotulo' => 'increase in pipeline generation',
				'solucao_metrica_3_numero' => '22%',
				'solucao_metrica_3_rotulo' => 'average monthly growth in the sales funnel',
				'solucao_pilares_titulo'   => 'End-to-end connected marketing',
				'solucao_pilares_1_titulo' => 'Always-synchronized leads',
				'solucao_pilares_1_desc'   => 'Keep your CRM and automation platform aligned in real time to prevent outdated contacts and improve campaign efficiency.',
				'solucao_pilares_2_titulo' => 'On-demand scalability',
				'solucao_pilares_2_desc'   => 'Handle large lead volumes during launches and seasonal campaigns without compromising performance or requiring manual intervention.',
				'solucao_pilares_3_titulo' => 'Personalization with governance',
				'solucao_pilares_3_desc'   => 'Use AI to enrich audiences and segments while maintaining compliance with LGPD, GDPR, and corporate data policies.',
				'solucao_logos_texto'      => 'Leading companies integrate their marketing with CLI Connect',
				'solucao_casos_titulo'     => 'Automate the entire campaign lifecycle',
				'solucao_casos_1_titulo'   => 'Synchronize leads in real time',
				'solucao_casos_1_desc'     => 'Send new leads between automation platforms and your CRM in seconds, keeping marketing and sales teams aligned.',
				'solucao_casos_2_titulo'   => 'Centralize campaign attribution',
				'solucao_casos_2_desc'     => 'Connect Google Ads, LinkedIn, and automation platforms to consolidate results and attribution into a single workflow.',
				'solucao_casos_3_titulo'   => 'Enrich leads with AI',
				'solucao_casos_3_desc'     => 'Trigger AI agents after form submissions to research information and qualify contacts automatically.',
				'solucao_casos_4_titulo'   => 'Orchestrate intelligent audiences',
				'solucao_casos_4_desc'     => 'Automatically update segments using AI and data from multiple systems for more relevant campaigns.',
				'solucao_casos_5_titulo'   => 'Close the attribution loop',
				'solucao_casos_5_desc'     => 'Connect marketing, CRM, and ERP to measure campaign contributions through to actual revenue generation.',
				'solucao_casos_6_titulo'   => 'Automate internal changes',
				'solucao_casos_6_desc'     => 'Update roles, teams, and permissions whenever changes occur.',
				'solucao_dif_titulo'       => 'Action-ready data',
				'solucao_dif_corpo'        => 'Replace batch synchronization with real-time integrations to accelerate campaigns, reduce inconsistencies, and keep marketing and sales working with the same data.',
				'solucao_dif_topico_1'     => 'Synchronize leads in under 60 seconds',
				'solucao_dif_topico_2'     => 'Eliminate delays between marketing and CRM',
				'solucao_dif_topico_3'     => 'Monitor integrations in real time',
			)
		);
	}

	/**
	 * Financeiro.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_financeiro() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn2_texto'  => 'Explore the platform',
				'solucao_hero_eyebrow'     => 'for your finance team',
				'solucao_hero_titulo'      => 'Connect your entire financial ecosystem.',
				'solucao_hero_corpo'       => 'Integrate ERPs, banks, and planning platforms to accelerate closing processes, automate audits, and keep all business units synchronized.',
				'solucao_metrica_1_numero' => '7 days',
				'solucao_metrica_1_rotulo' => 'to complete the monthly accounting close',
				'solucao_metrica_2_numero' => '5x',
				'solucao_metrica_2_rotulo' => 'increase in order processing',
				'solucao_metrica_3_numero' => '50%',
				'solucao_metrica_3_rotulo' => 'reduction in monthly close time',
				'solucao_pilares_titulo'   => 'Greater control over financial operations',
				'solucao_pilares_1_titulo' => 'Accelerate the accounting close',
				'solucao_pilares_1_desc'   => 'Synchronize information across ERPs and financial systems to reduce manual tasks and close the books faster.',
				'solucao_pilares_2_titulo' => 'Automate audits',
				'solucao_pilares_2_desc'   => 'Record all transactions with full traceability to simplify audits and improve process reliability.',
				'solucao_pilares_3_titulo' => 'Unify your ERPs',
				'solucao_pilares_3_desc'   => 'Keep financial data consistent across business units, branches, and enterprise systems.',
				'solucao_logos_texto'      => 'We integrate the leading ERPs, banks, and financial platforms used by large enterprises.',
				'solucao_casos_titulo'     => 'Automate key financial processes',
				'solucao_casos_1_titulo'   => 'Consolidate accounting data',
				'solucao_casos_1_desc'     => 'Synchronize data across ERPs to consolidate trial balances and gain a unified financial view.',
				'solucao_casos_2_titulo'   => 'Automate bank reconciliations',
				'solucao_casos_2_desc'     => 'Connect banks via host-to-host integrations to perform daily reconciliations faster and with less manual intervention.',
				'solucao_casos_3_titulo'   => 'Optimize accounts payable',
				'solucao_casos_3_desc'     => 'Connect procurement platforms and ERPs to automate three-way matching and reduce operational rework.',
				'solucao_casos_4_titulo'   => 'Automate revenue recognition',
				'solucao_casos_4_desc'     => 'Send approved sales to the ERP in real time and accelerate revenue accounting.',
				'solucao_casos_5_titulo'   => 'Feed financial planning',
				'solucao_casos_5_desc'     => 'Automatically update FP&A platforms with ERP data to improve forecasts and financial analysis.',
				'solucao_casos_6_titulo'   => 'Automate internal changes',
				'solucao_casos_6_desc'     => 'Update roles, teams, and permissions whenever changes occur.',
				'solucao_dif_titulo'       => 'Integrations under your control',
				'solucao_dif_corpo'        => 'Run integrations within your company\'s infrastructure to ensure data sovereignty, greater operational control, and compliance with corporate policies.',
				'solucao_dif_topico_1'     => 'Run integrations in your own cloud',
				'solucao_dif_topico_2'     => 'Keep data under corporate governance',
				'solucao_dif_topico_3'     => 'Reduce financial compliance risks',
			)
		);
	}

	/* --- Por Iniciativa --------------------------------------------------- */

	/**
	 * Atualização de Sistemas Legados.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_atualizacao_de_sistemas_legados() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'         => 'legacy system replacement',
				'solucao_hero_titulo'          => 'Rebuild your architecture.',
				'solucao_hero_titulo_destaque' => 'Preserve your operations.',
				'solucao_hero_corpo'           => 'Replace legacy platforms such as TIBCO and IBM MQ with a modern integration architecture while preserving your existing systems and keeping operations running throughout the transition.',
				'solucao_pilares_titulo'       => 'Rebuild your integration layer without rebuilding your systems',
				'solucao_pilares_1_titulo'     => 'Democratize integration',
				'solucao_pilares_1_desc'       => 'Reduce reliance on legacy technology specialists with a visual platform that is easier to evolve and maintain.',
				'solucao_pilares_2_titulo'     => 'Build on open standards',
				'solucao_pilares_2_desc'       => 'Develop integrations using modern, portable standards without creating new technology dependencies.',
				'solucao_pilares_3_titulo'     => 'Move to real-time events',
				'solucao_pilares_3_desc'       => 'Replace batch processes with an event-driven architecture built for modern applications and distributed integrations.',
				'solucao_casos_titulo'         => 'Faster, more secure, smarter integrations',
				'solucao_casos_1_titulo'       => 'Rebuild TIBCO BusinessWorks routes',
				'solucao_casos_1_desc'         => 'Turn existing integrations into visual workflows that are easier to maintain and evolve.',
				'solucao_casos_2_titulo'       => 'Connect mainframes without a VPN',
				'solucao_casos_2_desc'         => 'Integrate z/OS and AS/400 environments using Runtime without changing network infrastructure.',
				'solucao_casos_3_titulo'       => 'Replace IBM MQ with events',
				'solucao_casos_3_desc'         => 'Convert queue-based integrations into a Kafka-powered event-driven architecture.',
				'solucao_casos_4_titulo'       => 'Expose legacy ERPs through APIs',
				'solucao_casos_4_desc'         => 'Make SAP ECC and Oracle EBS accessible through modern APIs without changing the applications’ core.',
				'solucao_casos_5_titulo'       => 'Connect SaaS applications on day one',
				'solucao_casos_5_desc'         => 'Integrate Salesforce, ServiceNow, Workday, and other platforms into the new architecture without relying on the old ESB.',
				'solucao_dif_titulo'           => 'Your next project should not start with legacy systems',
				'solucao_dif_corpo'            => 'Rebuild the integration layer on a modern architecture without requiring existing systems to be replaced.',
				'solucao_dif_topico_1'         => 'Evolve your architecture without exposing critical systems',
				'solucao_dif_topico_2'         => 'Modernize mainframes without compromising security',
				'solucao_dif_topico_3'         => 'Connect legacy applications while keeping the core isolated',
			)
		);
	}

	/**
	 * Integração Pós-Fusão.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_integracao_pos_fusao() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'post-merger integration',
				'solucao_hero_titulo'      => 'Integrate acquired companies from day one',
				'solucao_hero_corpo'       => 'Connect critical systems without opening firewall ports and accelerate synergy realization while IT consolidation is underway.',
				'solucao_pilares_titulo'   => 'Accelerate results after an acquisition',
				'solucao_pilares_1_titulo' => 'Activate systems before closing',
				'solucao_pilares_1_desc'   => 'Enable identity, payroll, and ERP systems before the deal closes to ensure operational continuity.',
				'solucao_pilares_2_titulo' => 'Deliver synergies on schedule',
				'solucao_pilares_2_desc'   => 'Connect dual-ERP environments and meet integration goals without waiting for full consolidation.',
				'solucao_pilares_3_titulo' => 'Reuse integrations across acquisitions',
				'solucao_pilares_3_desc'   => 'Create reusable integration components to accelerate new integrations while maintaining consistent standards across companies.',
				'solucao_casos_titulo'     => 'Integrate operations without slowing down business',
				'solucao_casos_1_titulo'   => 'Unify corporate identities',
				'solucao_casos_1_desc'     => 'Connect Entra ID and Okta to enable single sign-on for employees across integrated companies.',
				'solucao_casos_2_titulo'   => 'Synchronize multiple ERP systems',
				'solucao_casos_2_desc'     => 'Integrate SAP and Oracle Fusion during the transition without waiting for final system consolidation.',
				'solucao_casos_3_titulo'   => 'Consolidate HR data',
				'solucao_casos_3_desc'     => 'Connect Workday and Oracle HCM to unify processes and information after the merger.',
				'solucao_casos_4_titulo'   => 'Migrate your CRM',
				'solucao_casos_4_desc'     => 'Transfer sales information across platforms while maintaining continuity in customer relationships.',
				'solucao_casos_5_titulo'   => 'Unify analytics data',
				'solucao_casos_5_desc'     => 'Connect Snowflake and BigQuery to create a consolidated view of combined operations.',
				'solucao_dif_titulo'       => 'Secure integration from day one',
				'solucao_dif_corpo'        => 'Quickly connect acquired systems with an architecture designed for enterprise environments, without relying on complex infrastructure changes.',
				'solucao_dif_topico_1'     => 'Runtime with outbound-only connections',
				'solucao_dif_topico_2'     => 'Multi-cloud deployment or managed Kubernetes',
				'solucao_dif_topico_3'     => '300+ connectors at no additional cost',
			)
		);
	}

	/**
	 * IA Corporativa.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_ia_corporativa() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'corporate AI',
				'solucao_hero_titulo'      => 'Your corporate data, ready for AI agents',
				'solucao_hero_corpo'       => 'Connect Salesforce, SAP, TOTVS, Senior, ServiceNow, and other enterprise systems to any LLM to create intelligent agents that understand data and take action.',
				'solucao_pilares_titulo'   => 'Turn data into operational intelligence',
				'solucao_pilares_1_titulo' => 'Work with live data',
				'solucao_pilares_1_desc'   => 'Enable AI agents to access up-to-date information from your systems, replacing decisions based on outdated data.',
				'solucao_pilares_2_titulo' => 'Automate complex workflows',
				'solucao_pilares_2_desc'   => 'Build agents capable of executing multistep processes, reducing manual tasks and speeding up operations.',
				'solucao_pilares_3_titulo' => 'Build in security from the start',
				'solucao_pilares_3_desc'   => 'Use PII controls and guardrails to ensure agents operate within company policies.',
				'solucao_diagrama_titulo'  => 'A new way to connect AI to your systems',
				'solucao_casos_titulo'     => 'Apply AI to business processes',
				'solucao_casos_1_titulo'   => 'Build real-time agents',
				'solucao_casos_1_desc'     => 'Generate intelligent summaries for sales teams using up-to-date customer, operational, and enterprise system data.',
				'solucao_casos_2_titulo'   => 'Connect AI to internal knowledge',
				'solucao_casos_2_desc'     => 'Use RAG with Confluence and SharePoint to generate answers grounded in your company\'s knowledge.',
				'solucao_casos_3_titulo'   => 'Expose tools via MCP',
				'solucao_casos_3_desc'     => 'Turn Salesforce and SAP capabilities into tools available to authenticated AI agents.',
				'solucao_casos_4_titulo'   => 'Automate operations with AI',
				'solucao_casos_4_desc'     => 'Automate tasks such as creating incidents in ServiceNow without relying on manual processes.',
				'solucao_casos_5_titulo'   => 'Trigger AI with events',
				'solucao_casos_5_desc'     => 'Run language models automatically when events occur, without requiring constant polling.',
				'solucao_dif_titulo'       => 'AI connectivity with enterprise-grade security',
				'solucao_dif_corpo'        => 'Access critical environments without relying on complex VPNs',
				'solucao_dif_topico_1'     => 'Runtime for direct mainframe connectivity',
				'solucao_dif_topico_2'     => 'Fewer infrastructure approvals',
				'solucao_dif_topico_3'     => 'Faster legacy system migration',
			)
		);
	}

	/**
	 * Visão 360° do Cliente.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_visao_360_do_cliente() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => '360° customer view',
				'solucao_hero_titulo'      => 'A single customer view across all systems',
				'solucao_hero_corpo'       => 'Consolidate CRM, ERP, support, and product data into a 360° view updated in real time for teams and AI agents.',
				'solucao_pilares_titulo'   => 'Turn fragmented data into complete context',
				'solucao_pilares_1_titulo' => 'Unify customer identity',
				'solucao_pilares_1_desc'   => 'Consolidate CRM, ERP, support, and product information to create a single, consistent customer profile.',
				'solucao_pilares_2_titulo' => 'Update information in real time',
				'solucao_pilares_2_desc'   => 'Keep the customer view synchronized without relying on batch loads or outdated reports.',
				'solucao_pilares_3_titulo' => 'Share the same context',
				'solucao_pilares_3_desc'   => 'Provide a unified view for sales, support, customer success, and AI agents.',
				'solucao_casos_titulo'     => 'Put customers at the center of operations',
				'solucao_casos_1_titulo'   => 'Resolve duplicate identities',
				'solucao_casos_1_desc'     => 'Reconcile multiple identifiers across CRM, ERP, and support to create a single customer profile.',
				'solucao_casos_2_titulo'   => 'Unify customer history',
				'solucao_casos_2_desc'     => 'Bring together orders, support tickets, and product usage in one view for customer success teams.',
				'solucao_casos_3_titulo'   => 'Provide context for AI agents',
				'solucao_casos_3_desc'     => 'Deliver complete customer information before each automated or assisted interaction.',
				'solucao_casos_4_titulo'   => 'Segment campaigns in real time',
				'solucao_casos_4_desc'     => 'Update marketing audiences using consolidated data from all connected systems.',
				'solucao_casos_5_titulo'   => 'Improve customer service decisions',
				'solucao_casos_5_desc'     => 'Enable teams to access the full customer context during every service interaction.',
				'solucao_dif_titulo'       => 'Governance for unified data',
				'solucao_dif_corpo'        => 'Control how each system accesses the unified customer profile, ensuring compliance and data quality.',
				'solucao_dif_topico_1'     => 'Governance aligned with LGPD and GDPR',
				'solucao_dif_topico_2'     => 'Read and write access controls by system',
				'solucao_dif_topico_3'     => 'Centralized management of customer attributes',
				'solucao_acel_titulo'      => 'Ready-to-use template to get started',
				'solucao_acel_corpo'       => 'Get started quickly with a preconfigured workflow connecting orders, invoicing, collections, and financial reconciliation.',
				'solucao_acel_topico_1'    => 'Automated identity resolution',
				'solucao_acel_topico_2'    => 'Real-time 360° customer view',
				'solucao_acel_topico_3'    => 'Unified context for teams and AI',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Compras ao Pagamento (S2P).
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_compras_ao_pagamento() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'from sourcing to payment (s2p)',
				'solucao_hero_titulo'      => 'From supplier to payment, without spreadsheets in between',
				'solucao_hero_corpo'       => 'Connect procurement, ERP, contracts, and banks in a single workflow to manage every stage of the procurement cycle with full traceability.',
				'solucao_metrica_1_numero' => '26,000',
				'solucao_metrica_1_rotulo' => 'procurement hours eliminated',
				'solucao_metrica_2_numero' => '80x',
				'solucao_metrica_2_rotulo' => 'faster invoice processing',
				'solucao_metrica_3_numero' => '70%',
				'solucao_metrica_3_rotulo' => 'faster supplier onboarding',
				'solucao_pilares_titulo'   => 'Full control of the procurement cycle',
				'solucao_pilares_1_titulo' => 'Connect the entire procurement workflow',
				'solucao_pilares_1_desc'   => 'Integrate quotes, approvals, purchase orders, and payments into a single connected, traceable process.',
				'solucao_pilares_2_titulo' => 'Eliminate manual approvals',
				'solucao_pilares_2_desc'   => 'Shorten procurement cycles by eliminating reliance on emails and manual processes.',
				'solucao_pilares_3_titulo' => 'Gain spend visibility',
				'solucao_pilares_3_desc'   => 'Track spending in real time to make more accurate financial decisions.',
				'solucao_casos_titulo'     => 'Automate every stage of procurement',
				'solucao_casos_1_titulo'   => 'Generate purchase orders automatically',
				'solucao_casos_1_desc'     => 'Turn approved requisitions into ERP purchase orders without manual intervention.',
				'solucao_casos_2_titulo'   => 'Automate three-way matching',
				'solucao_casos_2_desc'     => 'Automatically validate purchase orders, receipts, and invoices before releasing payments.',
				'solucao_casos_3_titulo'   => 'Trigger payments automatically',
				'solucao_casos_3_desc'     => 'Execute supplier payments after approval and verification of required documents.',
				'solucao_casos_4_titulo'   => 'Consolidate strategic spending',
				'solucao_casos_4_desc'     => 'Consolidate expenses by category and supplier to improve negotiations and purchasing decisions.',
				'solucao_casos_5_titulo'   => 'Track the entire procurement cycle',
				'solucao_casos_5_desc'     => 'Monitor every stage from requisition to payment with a complete audit trail and operational visibility.',
				'solucao_dif_titulo'       => 'Governance in every transaction',
				'solucao_dif_corpo'        => 'Maintain control over approvals and payments with full traceability and segregation of critical duties.',
				'solucao_dif_topico_1'     => 'Complete approval history',
				'solucao_dif_topico_2'     => 'Segregation of approval and payment duties',
				'solucao_dif_topico_3'     => 'Control over the entire financial workflow',
				'solucao_acel_titulo'      => 'Ready-to-use template',
				'solucao_acel_corpo'       => 'Get started quickly with a preconfigured workflow connecting orders, invoicing, collections, and financial reconciliation.',
				'solucao_acel_topico_1'    => 'Requisition → approval → purchase order',
				'solucao_acel_topico_2'    => 'Automated three-way matching',
				'solucao_acel_topico_3'    => 'Payment after verification',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Soberania de Dados.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_soberania_de_dados() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'data sovereignty',
				'solucao_hero_titulo'      => 'Process and store data wherever your operations require.',
				'solucao_hero_corpo'       => 'Run CLI Connect powered by Boomi within the customer\'s own environment, ensuring sensitive data remains in the jurisdiction required by the business and regulations.',
				'solucao_pilares_titulo'   => 'Full control over data residency',
				'solucao_pilares_1_titulo' => 'Deploy in your own environment',
				'solucao_pilares_1_desc'   => 'Run integrations in the customer\'s cloud or on-premises infrastructure using AWS, Azure, GCP, or an internal data center.',
				'solucao_pilares_2_titulo' => 'Keep data under your control',
				'solucao_pilares_2_desc'   => 'Ensure sensitive information is neither transmitted through nor stored in shared environments.',
				'solucao_pilares_3_titulo' => 'Meet data regulations',
				'solucao_pilares_3_desc'   => 'Meet data residency requirements for industries such as financial services, healthcare, and the public sector.',
				'solucao_casos_titulo'     => 'Put data sovereignty into practice',
				'solucao_casos_1_titulo'   => 'Deploy by regulatory region',
				'solucao_casos_1_desc'     => 'Run data pipelines within the cloud or region required by local data regulations.',
				'solucao_casos_2_titulo'   => 'Protect sensitive data',
				'solucao_casos_2_desc'     => 'Process financial and healthcare information without moving data outside the designated jurisdiction.',
				'solucao_casos_3_titulo'   => 'Operate across multiple countries',
				'solucao_casos_3_desc'     => 'Build multi-region architectures to comply with different data laws in each market.',
				'solucao_casos_4_titulo'   => 'Demonstrate compliance',
				'solucao_casos_4_desc'     => 'Audit where each data item was processed to demonstrate control and meet regulatory requirements.',
				'solucao_casos_5_titulo'   => 'Control critical environments',
				'solucao_casos_5_desc'     => 'Keep integrations running within your organization\'s chosen infrastructure.',
				'solucao_dif_titulo'       => 'Sovereignty built into the architecture',
				'solucao_dif_corpo'        => 'Unlike shared environments, the platform runs within the customer\'s environment, ensuring control over data and processing.',
				'solucao_dif_topico_1'     => 'Dedicated customer environment',
				'solucao_dif_topico_2'     => 'Control over processing and storage',
				'solucao_dif_topico_3'     => 'Architecture without data sharing',
				'solucao_acel_titulo'      => 'Ready-to-use model',
				'solucao_acel_corpo'       => 'Get started quickly with a preconfigured workflow connecting orders, invoicing, collections, and financial reconciliation.',
				'solucao_acel_topico_1'    => 'Choose the deployment region',
				'solucao_acel_topico_2'    => 'Ready-to-use model for regulated environments',
				'solucao_acel_topico_3'    => 'Run on AWS, Azure, or GCP',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Centro de Excelência em Integração.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_centro_de_excelencia_em_integracao() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'integration center of excellence',
				'solucao_hero_titulo'      => 'Turn integrations into a reusable company asset',
				'solucao_hero_corpo'       => 'Build an Integration Center of Excellence with a shared catalog, development standards, and governance to accelerate new projects.',
				'solucao_pilares_titulo'   => 'Standardize integrations across the organization',
				'solucao_pilares_1_titulo' => 'Reuse existing integrations',
				'solucao_pilares_1_desc'   => 'Centralize reusable pipelines and components to reduce rework and accelerate new projects.',
				'solucao_pilares_2_titulo' => 'Standardize development',
				'solucao_pilares_2_desc'   => 'Define consistent standards for naming, authentication, and error handling across all integrations.',
				'solucao_pilares_3_titulo' => 'Strengthen governance',
				'solucao_pilares_3_desc'   => 'Control who creates, modifies, and publishes critical integrations through standardized approval processes.',
				'solucao_casos_titulo'     => 'Scale integrations with governance',
				'solucao_casos_1_titulo'   => 'Centralize reusable integrations',
				'solucao_casos_1_desc'     => 'Provide an internal integration catalog to accelerate any new project.',
				'solucao_casos_2_titulo'   => 'Standardize error handling and retries',
				'solucao_casos_2_desc'     => 'Ensure all pipelines follow the same rules for error handling and failure recovery.',
				'solucao_casos_3_titulo'   => 'Approve integrations before production',
				'solucao_casos_3_desc'     => 'Implement review and approval workflows to ensure quality and compliance before deployment.',
				'solucao_casos_4_titulo'   => 'Monitor cost and performance',
				'solucao_casos_4_desc'     => 'Centralize usage, performance, and consumption metrics to continuously optimize your integrations.',
				'solucao_casos_5_titulo'   => 'Avoid duplicate integrations',
				'solucao_casos_5_desc'     => 'Enable teams to reuse existing components instead of rebuilding workflows that have already been developed.',
				'solucao_dif_titulo'       => 'Governance for critical integrations',
				'solucao_dif_corpo'        => 'Implement controls that ensure security, traceability, and quality throughout the integration development lifecycle.',
				'solucao_dif_topico_1'     => 'Role-based access control',
				'solucao_dif_topico_2'     => 'Review and approval workflow',
				'solucao_dif_topico_3'     => 'Audit trail for pipeline changes',
				'solucao_acel_titulo'      => 'Ready-to-use model',
				'solucao_acel_corpo'       => 'Get started quickly with a preconfigured workflow connecting orders, invoicing, collections, and financial reconciliation.',
				'solucao_acel_topico_1'    => 'Catalog of reusable components',
				'solucao_acel_topico_2'    => 'Consistent standards for new projects',
				'solucao_acel_topico_3'    => 'Governance ready to scale',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Jornada do Colaborador (H2R).
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_jornada_do_colaborador() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'employee lifecycle (h2r)',
				'solucao_hero_titulo'      => 'From day one through offboarding, all HR systems stay up to date.',
				'solucao_hero_corpo'       => 'Orchestrate the entire employee lifecycle by connecting HR, payroll, access, and benefits in a single automated workflow.',
				'solucao_metrica_1_numero' => '5x',
				'solucao_metrica_1_rotulo' => 'faster hiring decisions',
				'solucao_metrica_2_numero' => '75%',
				'solucao_metrica_2_rotulo' => 'faster workforce integration',
				'solucao_metrica_3_numero' => '95%',
				'solucao_metrica_3_rotulo' => 'less manual work for users',
				'solucao_pilares_titulo'   => 'Automate every stage of the employee lifecycle',
				'solucao_pilares_1_titulo' => 'Automatically synchronize events',
				'solucao_pilares_1_desc'   => 'Update all connected systems based on events such as hiring, promotions, and terminations.',
				'solucao_pilares_2_titulo' => 'Accelerate onboarding',
				'solucao_pilares_2_desc'   => 'Reduce new employee setup time from days to hours with connected processes.',
				'solucao_pilares_3_titulo' => 'Revoke access upon termination',
				'solucao_pilares_3_desc'   => 'Eliminate risks by ensuring physical and digital access is automatically revoked.',
				'solucao_casos_titulo'     => 'Automate the employee lifecycle',
				'solucao_casos_1_titulo'   => 'Automate end-to-end onboarding',
				'solucao_casos_1_desc'     => 'Connect HRIS, payroll, email, access, benefits, and LMS in a single provisioning workflow.',
				'solucao_casos_2_titulo'   => 'Update job changes',
				'solucao_casos_2_desc'     => 'Automatically synchronize access levels and salary bands during promotions and internal transfers.',
				'solucao_casos_3_titulo'   => 'Execute secure offboarding',
				'solucao_casos_3_desc'     => 'Revoke physical and logical access within minutes, reducing risks after an employee leaves.',
				'solucao_casos_4_titulo'   => 'Analyze employee data',
				'solucao_casos_4_desc'     => 'Consolidate lifecycle data to analyze turnover and employee tenure.',
				'solucao_casos_5_titulo'   => 'Connect ancillary HR systems',
				'solucao_casos_5_desc'     => 'Ensure all related systems receive updates without relying on manual checklists.',
				'solucao_dif_titulo'       => 'Security at every status change',
				'solucao_dif_corpo'        => 'Protect sensitive employee data with security controls and traceability for every update.',
				'solucao_dif_topico_1'     => 'PII masking in transit',
				'solucao_dif_topico_2'     => 'Complete change audit trail',
				'solucao_dif_topico_3'     => 'Traceability for every event',
				'solucao_acel_titulo'      => 'Ready-to-use template',
				'solucao_acel_corpo'       => 'Get started quickly with a preconfigured workflow connecting orders, invoicing, collections, and financial reconciliation.',
				'solucao_acel_topico_1'    => 'HR event → all systems',
				'solucao_acel_topico_2'    => 'End-to-end automated onboarding',
				'solucao_acel_topico_3'    => 'Synchronized promotions and terminations',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Pedido ao Recebimento (O2C).
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_pedido_ao_recebimento() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'         => 'order to cash (o2c)',
				'solucao_hero_titulo'          => 'Connect sales, invoicing, and collections in',
				'solucao_hero_titulo_destaque' => 'one seamless workflow',
				'solucao_hero_corpo'           => 'Accelerate the entire revenue cycle by connecting CRM, ERP, banks, and payment systems into an integrated, traceable operation with no manual steps.',
				'solucao_metrica_1_numero'     => '7 days',
				'solucao_metrica_1_rotulo'     => 'faster financial close',
				'solucao_metrica_2_numero'     => '95%',
				'solucao_metrica_2_rotulo'     => 'faster order creation',
				'solucao_metrica_3_numero'     => '6,000',
				'solucao_metrica_3_rotulo'     => 'hours of manual work saved annually',
				'solucao_pilares_titulo'       => 'Rebuild your architecture, not your business.',
				'solucao_pilares_1_titulo'     => 'Eliminate operational rework',
				'solucao_pilares_1_desc'       => 'Automate data exchange across orders, invoicing, and collections, eliminating manual entries.',
				'solucao_pilares_2_titulo'     => 'Get paid faster',
				'solucao_pilares_2_desc'       => 'Reduce the time between closing a sale, issuing a payment request, and recognizing cash receipts.',
				'solucao_pilares_3_titulo'     => 'Gain complete visibility',
				'solucao_pilares_3_desc'       => 'Track every stage from order to cash with consistent data across all departments.',
				'solucao_casos_titulo'         => 'Faster, safer, smarter integrations',
				'solucao_casos_1_titulo'       => 'Automate invoicing',
				'solucao_casos_1_desc'         => 'Convert closed CRM orders into invoices and tax document issuance in your ERP.',
				'solucao_casos_2_titulo'       => 'Reconcile incoming payments',
				'solucao_casos_2_desc'         => 'Automatically match received payments against bank and payment processor records.',
				'solucao_casos_3_titulo'       => 'Send overdue payment alerts',
				'solucao_casos_3_desc'         => 'Automatically alert the sales team whenever payments are overdue.',
				'solucao_casos_4_titulo'       => 'Monitor DSO',
				'solucao_casos_4_desc'         => 'Consolidate days sales outstanding metrics in a single management dashboard.',
				'solucao_casos_5_titulo'       => 'Synchronize operations',
				'solucao_casos_5_desc'         => 'Share order status across sales, finance, and logistics in real time.',
				'solucao_casos_6_titulo'       => 'Keep data continuously updated',
				'solucao_casos_6_desc'         => 'Propagate changes across CRM, ERP, and financial systems without manual intervention.',
				'solucao_dif_titulo'           => 'Ensure full traceability throughout the financial cycle',
				'solucao_dif_corpo'            => 'Protect financial information and track every stage from order to cash with full transparency and governance.',
				'solucao_dif_topico_1'         => 'Comprehensive process auditing',
				'solucao_dif_topico_2'         => 'End-to-end data protection',
				'solucao_dif_topico_3'         => 'Detailed transaction history',
				'solucao_acel_titulo'          => 'Ready-to-use template',
				'solucao_acel_corpo'           => 'Get started quickly with a preconfigured workflow connecting orders, invoicing, collections, and financial reconciliation.',
				'solucao_acel_topico_1'        => 'Generate invoices automatically',
				'solucao_acel_topico_2'        => 'Issue integrated payment requests',
				'solucao_acel_topico_3'        => 'Reconcile incoming payments with banks',
				'solucao_acel_topico_4'        => 'And much more...',
			)
		);
	}

	/* --- Tecnologia ------------------------------------------------------- */

	/**
	 * SAP.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_sap() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your SAP',
				'solucao_hero_titulo'      => 'Accelerate your migration to SAP S/4HANA without disrupting operations',
				'solucao_hero_corpo'       => 'Connect SAP to the rest of your ecosystem, maintain a Clean Core environment, and manage your migration with greater security, agility, and predictability.',
				'solucao_pilares_titulo'   => 'Everything you need to integrate your SAP environment',
				'solucao_pilares_1_titulo' => 'Migrate with confidence',
				'solucao_pilares_1_desc'   => 'Migrate to SAP S/4HANA with an architecture designed to reduce risks, rework, and operational disruption.',
				'solucao_pilares_2_titulo' => 'Unify your entire ecosystem',
				'solucao_pilares_2_desc'   => 'Integrate SAP, Salesforce, Workday, ServiceNow, and other applications on a single platform, simplifying integration management.',
				'solucao_pilares_3_titulo' => 'Reduce integration costs',
				'solucao_pilares_3_desc'   => 'Use a certified SAP add-on, connectors (RFC, IDoc, BAPI), and protocols (OData, REST, SOAP)—all at no additional cost.',
				'solucao_casos_titulo'     => 'Automate your most critical SAP processes',
				'solucao_casos_1_titulo'   => 'Integrated order-to-cash',
				'solucao_casos_1_desc'     => 'Automatically synchronize opportunities, orders, and billing between Salesforce and SAP S/4HANA.',
				'solucao_casos_2_titulo'   => 'Migration without disruption',
				'solucao_casos_2_desc'     => 'Manage the coexistence period between SAP ECC and S/4HANA, keeping both systems synchronized throughout the transition.',
				'solucao_casos_3_titulo'   => 'SAP connected to AI',
				'solucao_casos_3_desc'     => 'Enable AI agents to access SAP data to accelerate analysis and operations.',
				'solucao_casos_4_titulo'   => 'Automate corporate procurement',
				'solucao_casos_4_desc'     => 'Integrate SAP with leading procurement systems, such as Ariba and Coupa, eliminating operational rework.',
				'solucao_casos_5_titulo'   => 'Send data to analytics platforms',
				'solucao_casos_5_desc'     => 'Automatically feed platforms such as Snowflake and BigQuery with up-to-date SAP data.',
				'solucao_dif_titulo'       => 'Native, secure integration built for SAP environments',
				'solucao_dif_corpo'        => 'Connect your SAP environment using native platform capabilities, maintaining infrastructure security and reducing the need for middleware components.',
				'solucao_dif_topico_1'     => 'Use native RFC, BAPI, and IDoc connectors.',
				'solucao_dif_topico_2'     => 'Use the native add-on, SOAP, OData, and REST.',
				'solucao_dif_topico_3'     => 'Preserve your Clean Core architecture.',
				'solucao_plat_eyebrow'     => 'Unified platform',
				'solucao_plat_titulo'      => 'Centralize all your SAP integrations',
				'solucao_plat_corpo'       => 'Replace isolated integrations with a single platform that connects SAP, enterprise applications, data, and automations under centralized governance.',
				'solucao_plat_topico_1'    => 'Reuse integrations across projects.',
				'solucao_plat_topico_2'    => 'Standardize your entire integration architecture.',
				'solucao_plat_topico_3'    => 'Reduce ongoing maintenance costs.',
				'solucao_acel_titulo'      => 'Get started with proven integrations',
				'solucao_acel_corpo'       => 'Use ready-made templates to speed up deployment of the most common integrations between SAP and leading enterprise systems.',
				'solucao_acel_topico_1'    => 'Leverage Order-to-Cash templates.',
				'solucao_acel_topico_2'    => 'Reduce deployment time.',
				'solucao_acel_topico_3'    => 'Adapt workflows to your environment.',
				'solucao_acel_topico_4'    => 'And much more...',
				'solucao_hero_btn1_texto'  => 'Schedule a Demo',
				'solucao_hero_btn2_texto'  => 'Explore Our Solution',
				'solucao_casos_cta_texto'  => 'Schedule a Demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_dif_eyebrow'      => 'Technical advantage',
				'solucao_acel_btn_texto'   => 'Get Started',
			)
		);
	}

	/**
	 * Salesforce.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_salesforce() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'      => 'Schedule a Demo',
				'solucao_hero_btn2_texto'      => 'Explore Our Solution',
				'solucao_casos_cta_texto'      => 'Schedule a Demo',
				'solucao_dif_eyebrow'          => 'Technical advantage',
				'solucao_selos_titulo'         => 'We lead the market in compliance and security',
				'solucao_selos_corpo'          => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_acel_btn_texto'       => 'Get Started',
				'solucao_hero_eyebrow'         => 'For your Salesforce',
				'solucao_hero_titulo'          => 'Salesforce Without Barriers.',
				'solucao_hero_titulo_destaque' => 'Integration Without Limits.',
				'solucao_hero_corpo'           => 'Connect Salesforce to any ERP or database with complete flexibility and remove the limitations of your data architecture.',
				'solucao_pilares_titulo'       => "Faster, safer,\nsmarter integrations",
				'solucao_pilares_1_titulo'     => 'Automated Approval Workflows',
				'solucao_pilares_1_desc'       => 'Automatically trigger approval workflows whenever changes occur in Salesforce',
				'solucao_pilares_2_titulo'     => 'Auditable Bulk Operations',
				'solucao_pilares_2_desc'       => 'Run bulk operations with full traceability, centralized auditing, and greater security for large-scale changes.',
				'solucao_pilares_3_titulo'     => 'Secure Integration with Internal Systems',
				'solucao_pilares_3_desc'       => 'Connect Salesforce to internal company systems without opening firewall ports, protecting your corporate infrastructure.',
				'solucao_casos_titulo'         => "Faster, safer,\nsmarter integrations",
				'solucao_casos_1_titulo'       => 'Lead-to-Quote',
				'solucao_casos_1_desc'         => 'Automate the process from lead generation to sales proposal creation by connecting Salesforce to the tools used for qualification, approval, and sales.',
				'solucao_casos_2_titulo'       => 'Order Synchronization',
				'solucao_casos_2_desc'         => 'Keep orders, customers, and products synchronized between Salesforce and ERPs such as SAP or NetSuite through real-time or scheduled integrations.',
				'solucao_casos_3_titulo'       => 'Hub for Multiple Salesforce Organizations',
				'solucao_casos_3_desc'         => 'Centralize integrations across different Salesforce environments in a single architecture, simplifying governance and reducing operational complexity.',
				'solucao_casos_4_titulo'       => 'Marketing Audiences',
				'solucao_casos_4_desc'         => 'Automatically share segments and audiences between Salesforce and marketing platforms to keep campaigns up to date.',
				'solucao_casos_5_titulo'       => 'Data Warehouse Integration',
				'solucao_casos_5_desc'         => 'Send Salesforce data to analytics platforms such as Snowflake and BigQuery to consolidate metrics and support data-driven decisions.',
				'solucao_dif_titulo'           => 'An Architecture Built for Enterprise Environments',
				'solucao_dif_corpo'            => 'Regardless of the technologies your company uses, CLI Connect applies integration best practices to ensure security, governance, and high availability while respecting each system\'s unique requirements.',
				'solucao_dif_topico_1'         => 'Full Support for Salesforce REST APIs',
				'solucao_dif_topico_2'         => 'Automate events with the Subscription API.',
				'solucao_dif_topico_3'         => 'Authenticate integrations with JWT Bearer Flow.',
				'solucao_plat_eyebrow'         => 'unified platform',
				'solucao_plat_titulo'          => 'One Platform to Connect Your Entire Ecosystem',
				'solucao_plat_corpo'           => 'Connect Salesforce to your company\'s other systems on a single platform, eliminating siloed integrations, manual processes, and rework as your ecosystem evolves.',
				'solucao_plat_topico_1'        => 'Centralize Your Entire Ecosystem',
				'solucao_plat_topico_2'        => 'Eliminate Siloed Integrations',
				'solucao_plat_topico_3'        => 'Scale Without Added Complexity',
				'solucao_acel_titulo'          => 'Ready-to-use workflow',
				'solucao_acel_corpo'           => 'Use a ready-made template to synchronize customers, products, orders, or opportunities between Salesforce and your ERP.',
				'solucao_acel_topico_1'        => 'Customer Records',
				'solucao_acel_topico_2'        => 'Order Synchronization',
				'solucao_acel_topico_3'        => 'Product Updates',
				'solucao_acel_topico_4'        => 'And much more...',
			)
		);
	}

	/**
	 * TOTVS Protheus.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_totvs_protheus() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Protheus',
				'solucao_hero_titulo'      => 'Integrate TOTVS Protheus with any system without lengthy projects',
				'solucao_hero_corpo'       => 'Connect Protheus to CRM, e-commerce, banks, and tax platforms using ready-to-use integrations, reducing customization, accelerating deployment, and maintaining the stability of your ERP.',
				'solucao_pilares_titulo'   => 'Simplify Your Protheus Integration',
				'solucao_pilares_1_titulo' => 'Eliminate Custom Integrations',
				'solucao_pilares_1_desc'   => 'Reduce reliance on AdvPL: quickly connect new systems using standard ExecAuto routines and Protheus entry points.',
				'solucao_pilares_2_titulo' => 'Reuse Ready-to-Use Integrations',
				'solucao_pilares_2_desc'   => 'Use accelerators for orders, customers, inventory, and tax processes to reduce implementation time.',
				'solucao_pilares_3_titulo' => 'New Integrations in Days',
				'solucao_pilares_3_desc'   => 'Connect new systems in days, not months, with an architecture built to scale.',
				'solucao_casos_titulo'     => 'Connect Key Protheus Processes',
				'solucao_casos_1_titulo'   => 'Automate E-commerce Orders',
				'solucao_casos_1_desc'     => 'Automatically send orders to Protheus, reducing rework and speeding up invoicing.',
				'solucao_casos_2_titulo'   => 'Keep Customer Data Up to Date',
				'solucao_casos_2_desc'     => 'Synchronize customer records across CRM, e-commerce, and Protheus using REST APIs.',
				'solucao_casos_3_titulo'   => 'Automate Tax Documents',
				'solucao_casos_3_desc'     => 'Integrate tax document issuance and retrieval directly into financial processes.',
				'solucao_casos_4_titulo'   => 'Manage Inventory Across Branches',
				'solucao_casos_4_desc'     => 'Automatically update balances across business units, preventing operational discrepancies.',
				'solucao_casos_5_titulo'   => 'Connect Protheus to Salesforce',
				'solucao_casos_5_desc'     => 'Share information between ERP and CRM to eliminate sales and operational rework.',
				'solucao_dif_titulo'       => 'Secure Connectivity for Protheus Environments',
				'solucao_dif_corpo'        => 'Connect Protheus using Runtime and outbound communication, preserving your company’s infrastructure while natively supporting REST and ExecAuto calls to standard Protheus MATA routines.',
				'solucao_dif_topico_1'     => 'Avoid Opening Firewall Ports.',
				'solucao_dif_topico_2'     => 'Native REST and ExecAuto Calls to Standard Protheus MATA Routines',
				'solucao_dif_topico_3'     => 'Keep Your Internal Environment Secure.',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'One Platform to Integrate Your Entire Ecosystem',
				'solucao_plat_corpo'       => 'Centralize all integrations across Protheus, Salesforce, banks, and e-commerce on a single platform, reusing validated components and reducing operational complexity.',
				'solucao_plat_topico_1'    => 'Reuse Existing Integrations.',
				'solucao_plat_topico_2'    => 'Reduce the Need for New Development Projects.',
				'solucao_plat_topico_3'    => 'Centralize Integration Governance.',
				'solucao_acel_titulo'      => 'Get Started with Ready-to-Use Integrations',
				'solucao_acel_corpo'       => 'Implement common integration scenarios between Protheus and other systems using preconfigured templates that can be quickly adapted to your environment.',
				'solucao_acel_topico_1'    => 'Deploy Order Synchronization Quickly.',
				'solucao_acel_topico_2'    => 'Reuse Templates for Master Data.',
				'solucao_acel_topico_3'    => 'Adapt Workflows to Your Processes.',
				'solucao_acel_topico_4'    => 'And Much More...',
			)
		);
	}

	/**
	 * Sankhya.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_sankhya() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Sankhya',
				'solucao_hero_titulo'      => 'Integrate Sankhya with your entire ecosystem without compromising governance',
				'solucao_hero_corpo'       => 'Connect Sankhya to CRM, e-commerce, banking, and tax systems using the official API Gateway to automate processes, preserve ERP business rules, and eliminate disconnected integrations.',
				'solucao_pilares_titulo'   => 'Connect Sankhya securely and at scale',
				'solucao_pilares_1_titulo' => 'Use the official API Gateway',
				'solucao_pilares_1_desc'   => 'Integrate Sankhya using the platform’s official services, preserving business rules and avoiding direct database access.',
				'solucao_pilares_2_titulo' => 'Maintain ERP governance',
				'solucao_pilares_2_desc'   => 'Ensure all integrations use Sankhya’s native authorization layer, maintaining data control and security.',
				'solucao_pilares_3_titulo' => 'Eliminate disconnected integrations',
				'solucao_pilares_3_desc'   => 'Centralize connections between ERP, CRM, and e-commerce systems to reduce rework, simplify maintenance, and accelerate new projects.',
				'solucao_casos_titulo'     => 'Automate key Sankhya processes',
				'solucao_casos_1_titulo'   => 'Sync e-commerce orders',
				'solucao_casos_1_desc'     => 'Automatically send orders to Sankhya using the official API Gateway, reducing manual rework and speeding up invoicing.',
				'solucao_casos_2_titulo'   => 'Update products and inventory',
				'solucao_casos_2_desc'     => 'Make Sankhya product information and stock levels available to sales channels in real time using official datasets.',
				'solucao_casos_3_titulo'   => 'Automate financial processes',
				'solucao_casos_3_desc'     => 'Integrate accounts receivable, banking, and financial reconciliation using Sankhya’s financial entities.',
				'solucao_casos_4_titulo'   => 'Connect CRM and ERP',
				'solucao_casos_4_desc'     => 'Sync leads, customers, and opportunities between your CRM and Sankhya to eliminate manual data entry and keep information up to date.',
				'solucao_casos_5_titulo'   => 'Make data available to AI',
				'solucao_casos_5_desc'     => 'Expose Sankhya data to AI agents through APIs and MCP servers with proper governance.',
				'solucao_dif_titulo'       => 'Integrations that respect Sankhya’s architecture',
				'solucao_dif_corpo'        => 'All integrations use Sankhya’s native authorization layer through a dedicated integration user and explicit permissions, avoiding direct database access and preserving ERP governance.',
				'solucao_dif_topico_1'     => 'Use the official API Gateway',
				'solucao_dif_topico_2'     => 'Respect entity-level permissions',
				'solucao_dif_topico_3'     => 'Avoid direct database access',
				'solucao_plat_eyebrow'     => 'one platform',
				'solucao_plat_titulo'      => 'Centralize all Sankhya integrations',
				'solucao_plat_corpo'       => 'Growing companies often accumulate integrations between CRM, e-commerce, and sales applications. Use a single platform to centralize governance and reuse integrations without multiplying projects.',
				'solucao_plat_topico_1'    => 'Centralize all governance',
				'solucao_plat_topico_2'    => 'Reuse existing integrations',
				'solucao_plat_topico_3'    => 'Reduce point-to-point integrations',
				'solucao_acel_titulo'      => 'Get started with ready-made integrations',
				'solucao_acel_corpo'       => 'Use a preconfigured template to sync orders and customers across CRM, e-commerce, and Sankhya, reducing implementation time and accelerating new projects.',
				'solucao_acel_topico_1'    => 'Deploy order workflows quickly',
				'solucao_acel_topico_2'    => 'Reuse validated templates',
				'solucao_acel_topico_3'    => 'Adapt workflows to your business',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Senior.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_senior() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Senior',
				'solucao_hero_titulo'      => 'Connect Senior and automate the entire employee journey',
				'solucao_hero_corpo'       => 'Integrate Senior with payroll, time and attendance, benefits, access management, and identity systems to eliminate manual processes, protect sensitive data, and streamline HR operations.',
				'solucao_pilares_titulo'   => 'Turn HR into a connected process',
				'solucao_pilares_1_titulo' => 'Automate the employee lifecycle',
				'solucao_pilares_1_desc'   => 'Orchestrate onboarding, employee changes, and offboarding across Senior and every system involved in the employee journey.',
				'solucao_pilares_2_titulo' => 'Connect Senior securely',
				'solucao_pilares_2_desc'   => 'Integrate using Senior’s official web services, preserving business rules and reducing the need for custom development.',
				'solucao_pilares_3_titulo' => 'Automatically protect sensitive data',
				'solucao_pilares_3_desc'   => 'Mask information such as CPF tax IDs, salaries, and banking details during integration while maintaining compliance and traceability.',
				'solucao_casos_titulo'     => 'Automate key HR processes',
				'solucao_casos_1_titulo'   => 'Orchestrate onboarding and offboarding',
				'solucao_casos_1_desc'     => 'Automate the provisioning and revocation of access, benefits, and corporate system permissions whenever your workforce changes.',
				'solucao_casos_2_titulo'   => 'Integrate payroll and time tracking',
				'solucao_casos_2_desc'     => 'Synchronize electronic time and attendance records with payroll to reduce inconsistencies and operational rework.',
				'solucao_casos_3_titulo'   => 'Automate benefits management',
				'solucao_casos_3_desc'     => 'Connect meal and food allowance providers, health insurance plans, and other benefits directly to Senior.',
				'solucao_casos_4_titulo'   => 'Centralize HR metrics',
				'solucao_casos_4_desc'     => 'Consolidate headcount, hiring, departures, and employee movement data to feed BI platforms in real time.',
				'solucao_casos_5_titulo'   => 'Automatically revoke access',
				'solucao_casos_5_desc'     => 'Ensure physical and digital access is automatically removed when an employee leaves the company.',
				'solucao_dif_titulo'       => 'Security for critical HR data',
				'solucao_dif_corpo'        => 'The platform automatically identifies and masks sensitive Senior data before it moves between systems, maintaining auditability and compliance throughout the integration.',
				'solucao_dif_topico_1'     => 'Automatically mask CPF tax IDs and salaries',
				'solucao_dif_topico_2'     => 'Protect banking data in transit',
				'solucao_dif_topico_3'     => 'Audit every integration performed',
				'solucao_plat_eyebrow'     => 'single platform',
				'solucao_plat_titulo'      => 'Connect your entire HR ecosystem',
				'solucao_plat_corpo'       => 'Eliminate disconnected integrations between Senior, Active Directory, benefits, time and attendance, LMS, and other systems through a single, centrally managed integration platform.',
				'solucao_plat_topico_1'    => 'Centralize HR integrations',
				'solucao_plat_topico_2'    => 'Reduce dependence on the IT team',
				'solucao_plat_topico_3'    => 'Adjust workflows more quickly',
				'solucao_acel_titulo'      => 'Get started with ready-to-use HR workflows',
				'solucao_acel_corpo'       => 'Use a ready-made template to automate onboarding, employee changes, and offboarding, reducing implementation time and accelerating new projects.',
				'solucao_acel_topico_1'    => 'Deploy JML workflows quickly',
				'solucao_acel_topico_2'    => 'Reuse prevalidated templates',
				'solucao_acel_topico_3'    => 'Adapt processes to your HR needs',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Dynamics 365.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_dynamics_365() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Microsoft Dynamics',
				'solucao_hero_titulo'      => 'Integrate Microsoft Dynamics 365 without being limited to Power Platform',
				'solucao_hero_corpo'       => 'Connect Dynamics 365, Business Central, and Finance & Operations to the rest of your operations through a single platform to automate processes, share data, and eliminate isolated integrations.',
				'solucao_pilares_titulo'   => 'Connect the entire Microsoft ecosystem',
				'solucao_pilares_1_titulo' => 'Use native Dynamics APIs',
				'solucao_pilares_1_desc'   => 'Integrate using OData and the Dynamics 365 Web API to preserve Microsoft’s architecture and accelerate new projects.',
				'solucao_pilares_2_titulo' => 'Connect different systems',
				'solucao_pilares_2_desc'   => 'Orchestrate Dynamics, SAP, Salesforce, TOTVS, and other enterprise applications on a single integration platform.',
				'solucao_pilares_3_titulo' => 'Reduce your reliance on Power Platform',
				'solucao_pilares_3_desc'   => 'Use a centralized integration layer for complex enterprise scenarios while maintaining flexibility and scalability.',
				'solucao_casos_titulo'     => 'Automate key Dynamics processes',
				'solucao_casos_1_titulo'   => 'Synchronize CRM and ERP',
				'solucao_casos_1_desc'     => 'Automatically share opportunities, accounts, and customers between Dynamics CRM and enterprise ERP systems.',
				'solucao_casos_2_titulo'   => 'Automate financial processes',
				'solucao_casos_2_desc'     => 'Integrate Dynamics 365 Finance & Operations with banks and financial reconciliation platforms.',
				'solucao_casos_3_titulo'   => 'Connect Business Central to e-commerce',
				'solucao_casos_3_desc'     => 'Synchronize orders, customers, and inventory between Business Central and your sales channels.',
				'solucao_casos_4_titulo'   => 'Centralize master data',
				'solucao_casos_4_desc'     => 'Keep customers, products, and records synchronized across Dynamics and other enterprise systems.',
				'solucao_casos_5_titulo'   => 'Make data available to artificial intelligence',
				'solucao_casos_5_desc'     => 'Expose Dynamics data to AI agents through governed APIs and MCP servers.',
				'solucao_dif_titulo'       => 'Enterprise security integrated with the Microsoft ecosystem',
				'solucao_dif_corpo'        => 'Integrations use Azure AD (Microsoft Entra ID) authentication with OAuth 2.0 and support for multi-tenant environments, preserving Dynamics 365 security standards.',
				'solucao_dif_topico_1'     => 'Use Azure AD authentication',
				'solucao_dif_topico_2'     => 'Support multi-tenant Dynamics environments',
				'solucao_dif_topico_3'     => 'Secure integrations with OAuth 2.0',
				'solucao_plat_eyebrow'     => 'single platform',
				'solucao_plat_titulo'      => 'One platform for your entire Microsoft environment',
				'solucao_plat_corpo'       => 'Companies using Dynamics often also operate other ERP and CRM systems. Centralize all integrations on one platform to simplify projects, acquisitions, and multi-ERP operations.',
				'solucao_plat_topico_1'    => 'Connect Dynamics and other ERP systems',
				'solucao_plat_topico_2'    => 'Eliminate integration silos',
				'solucao_plat_topico_3'    => 'Simplify M&A scenarios',
				'solucao_acel_titulo'      => 'Get started with ready-made integrations',
				'solucao_acel_corpo'       => 'Quickly deploy a preconfigured template to synchronize accounts, opportunities, and orders between Dynamics 365 and external systems using OData and Web API.',
				'solucao_acel_topico_1'    => 'Deploy integrations quickly',
				'solucao_acel_topico_2'    => 'Reuse validated templates',
				'solucao_acel_topico_3'    => 'Adapt workflows to your business',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}


	/* --- Tecnologia ------------------------------------------------------ */
	/**
	 * Salesforce Sales Cloud.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_salesforce_sales_cloud() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a demo',
				'solucao_hero_btn2_texto'  => 'Explore our solution',
				'solucao_casos_cta_texto'  => 'Schedule a demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_dif_eyebrow'      => 'Technical advantage',
				'solucao_acel_btn_texto'   => 'Get started now',
				'solucao_hero_eyebrow'     => 'for your Salesforce Sales Cloud',
				'solucao_hero_titulo'      => 'Connect Salesforce Sales Cloud to your ERP and accelerate the entire sales cycle',
				'solucao_hero_corpo'       => 'Automate the journey from lead to billing by integrating Sales Cloud with your ERP, CPQ, finance, and other business systems, eliminating rework and keeping data synchronized at every stage of the sale.',
				'solucao_pilares_titulo'   => 'Connect your entire sales journey',
				'solucao_pilares_1_titulo' => 'Automate from lead to billing',
				'solucao_pilares_1_desc'   => 'Connect marketing, CRM, CPQ, ERP, and finance to turn opportunities into orders without manual processes.',
				'solucao_pilares_2_titulo' => 'Synchronize sales and ERP',
				'solucao_pilares_2_desc'   => 'Keep opportunities, accounts, customers, and orders up to date across Salesforce and your ERP in both directions.',
				'solucao_pilares_3_titulo' => 'Trigger processes in real time',
				'solucao_pilares_3_desc'   => 'Immediately trigger approvals, notifications, and automations whenever an important record changes in Salesforce.',
				'solucao_casos_titulo'     => 'Automate key Sales Cloud processes',
				'solucao_casos_1_titulo'   => 'Automate the Lead-to-Quote process',
				'solucao_casos_1_desc'     => 'Connect marketing, Sales Cloud, and CPQ to speed up quote generation and reduce manual steps.',
				'solucao_casos_2_titulo'   => 'Sync orders with your ERP',
				'solucao_casos_2_desc'     => 'Automatically update ERP orders in Sales Cloud through scheduled or real-time processes.',
				'solucao_casos_3_titulo'   => 'Generate orders automatically',
				'solucao_casos_3_desc'     => 'Turn won opportunities into ERP orders without reentering data or manual intervention.',
				'solucao_casos_4_titulo'   => 'Connect multiple Salesforce organizations',
				'solucao_casos_4_desc'     => 'Centralize data across different Salesforce instances while keeping sales information synchronized.',
				'solucao_casos_5_titulo'   => 'Receive opportunity alerts',
				'solucao_casos_5_desc'     => 'Trigger notifications and processes whenever opportunities move to a new stage during negotiations.',
				'solucao_dif_titulo'       => 'Salesforce integrations built for production',
				'solucao_dif_corpo'        => 'Use all major REST API operations, real-time events, and secure authentication to build scalable integrations without compromising the Salesforce architecture.',
				'solucao_dif_topico_1'     => 'Use official Salesforce APIs',
				'solucao_dif_topico_2'     => 'Automate real-time events',
				'solucao_dif_topico_3'     => 'Secure connections with JWT Bearer Flow',
				'solucao_plat_eyebrow'     => 'one platform',
				'solucao_plat_titulo'      => 'Centralize your entire sales journey on one platform',
				'solucao_plat_corpo'       => 'Sales Cloud relies on ERP, CPQ, and billing to complete a sale. Centralize all these integrations on one platform to reduce costs, simplify architecture, and accelerate new automations.',
				'solucao_plat_topico_1'    => 'Centralize sales cycle integrations',
				'solucao_plat_topico_2'    => 'Reuse workflows across different projects',
				'solucao_plat_topico_3'    => 'Reduce reliance on custom development',
				'solucao_acel_titulo'      => 'Get started with ready-made automations',
				'solucao_acel_corpo'       => 'Use a ready-made template to automate the entire journey across Sales Cloud, CPQ, and ERP, reducing implementation time and accelerating time to value.',
				'solucao_acel_topico_1'    => 'Deploy integrations in just a few days',
				'solucao_acel_topico_2'    => 'Reuse validated templates',
				'solucao_acel_topico_3'    => 'Adapt workflows to your sales process',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}
	/**
	 * Salesforce Service Cloud.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_salesforce_service_cloud() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a demo',
				'solucao_hero_btn2_texto'  => 'Explore our solution',
				'solucao_casos_cta_texto'  => 'Schedule a demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_dif_eyebrow'      => 'Technical advantage',
				'solucao_acel_btn_texto'   => 'Get started now',
				'solucao_hero_eyebrow'     => 'for your Salesforce Service Cloud',
				'solucao_hero_titulo'      => 'Connect Salesforce Service Cloud and deliver customer support with complete context',
				'solucao_hero_corpo'       => 'Integrate Service Cloud with your ERP, billing, field service, and support channels so your team can resolve cases faster without switching between systems.',
				'solucao_pilares_titulo'   => 'Connect your entire customer support operation',
				'solucao_pilares_1_titulo' => 'Enrich every customer interaction',
				'solucao_pilares_1_desc'   => 'Make order, billing, and customer history data available directly within each case, without having to look it up in other systems.',
				'solucao_pilares_2_titulo' => 'Orchestrate all channels',
				'solucao_pilares_2_desc'   => 'Connect phone, WhatsApp, chat, and other channels to Service Cloud to centralize the entire customer support journey.',
				'solucao_pilares_3_titulo' => 'Automate SLAs and escalations',
				'solucao_pilares_3_desc'   => 'Automatically trigger rules, notifications, and routing based on support events and enterprise integrations.',
				'solucao_casos_titulo'     => 'Automate key customer support processes',
				'solucao_casos_1_titulo'   => 'Enrich cases with ERP data',
				'solucao_casos_1_desc'     => 'Display real-time billing, order, and contract information during customer support interactions.',
				'solucao_casos_2_titulo'   => 'Connect field service teams',
				'solucao_casos_2_desc'     => 'Connect work orders and field service systems to track the entire service delivery process.',
				'solucao_casos_3_titulo'   => 'Automate refunds',
				'solucao_casos_3_desc'     => 'Automatically trigger charge reversal and refund processes after a case is resolved.',
				'solucao_casos_4_titulo'   => 'Synchronize your knowledge base',
				'solucao_casos_4_desc'     => 'Keep content up to date across Service Cloud and self-service portals without manual processes.',
				'solucao_casos_5_titulo'   => 'Receive proactive SLA alerts',
				'solucao_casos_5_desc'     => 'Trigger real-time notifications and escalations whenever an SLA is at risk.',
				'solucao_dif_titulo'       => 'Keep customer support information up to date across all systems',
				'solucao_dif_corpo'        => 'Use real-time events through the Subscription API to keep Service Cloud synchronized with your ERP, billing systems, and other applications, enabling decisions based on up-to-date information.',
				'solucao_dif_topico_1'     => 'Update data in real time',
				'solucao_dif_topico_2'     => 'Prevent outdated information from affecting customer support',
				'solucao_dif_topico_3'     => 'Integrate events across all systems',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'One platform to centralize all customer support operations',
				'solucao_plat_corpo'       => 'A significant amount of customer support time is spent looking up information in other systems. Centralize these integrations to provide complete context directly in Service Cloud and accelerate case resolution.',
				'solucao_plat_topico_1'    => 'Centralize customer data',
				'solucao_plat_topico_2'    => 'Reduce switching between systems',
				'solucao_plat_topico_3'    => 'Speed up case resolution',
				'solucao_acel_titulo'      => 'Get started with ready-to-use customer support integrations',
				'solucao_acel_corpo'       => 'Use a preconfigured template to access billing, order, and ERP information directly in Service Cloud, reducing implementation time.',
				'solucao_acel_topico_1'    => 'Deploy data queries quickly',
				'solucao_acel_topico_2'    => 'Reuse validated templates',
				'solucao_acel_topico_3'    => 'Adapt workflows to your business',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}
	/**
	 * Salesforce Marketing Cloud.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_salesforce_marketing_cloud() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a demo',
				'solucao_hero_btn2_texto'  => 'Explore our solution',
				'solucao_casos_cta_texto'  => 'Schedule a demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_dif_eyebrow'      => 'Technical advantage',
				'solucao_acel_btn_texto'   => 'Get started now',
				'solucao_hero_eyebrow'     => 'for your Salesforce Marketing Cloud',
				'solucao_hero_titulo'      => 'Feed your marketing journeys with live sales and product data',
				'solucao_hero_corpo'       => 'Connect Salesforce Marketing Cloud to your CRM, e-commerce platform, and data warehouse to create campaigns based on real customer behavior, with updated data at every customer interaction.',
				'solucao_pilares_titulo'   => 'Turn data into relevant customer journeys',
				'solucao_pilares_1_titulo' => 'Trigger journeys based on real events',
				'solucao_pilares_1_desc'   => 'Automatically launch campaigns based on purchases, product usage, and support interactions.',
				'solucao_pilares_2_titulo' => 'Synchronize audiences in real time',
				'solucao_pilares_2_desc'   => 'Continuously keep lists and segments up to date across Marketing Cloud, CRM, and ERP.',
				'solucao_pilares_3_titulo' => 'Personalize with complete data',
				'solucao_pilares_3_desc'   => 'Enrich contact profiles with sales, product, and behavioral information.',
				'solucao_casos_titulo'     => 'Automate data-driven customer journeys',
				'solucao_casos_1_titulo'   => 'Trigger journeys automatically',
				'solucao_casos_1_desc'     => 'Trigger Journey Builder journeys using real-time e-commerce and ERP events.',
				'solucao_casos_2_titulo'   => 'Synchronize sales audiences',
				'solucao_casos_2_desc'     => 'Continuously synchronize segments across Marketing Cloud, Sales Cloud, and Service Cloud.',
				'solucao_casos_3_titulo'   => 'Enrich customer profiles',
				'solucao_casos_3_desc'     => 'Add product usage data to create more personalized experiences.',
				'solucao_casos_4_titulo'   => 'Close the loop on campaign attribution',
				'solucao_casos_4_desc'     => 'Connect marketing, CRM, and ERP to track campaign impact through to revenue.',
				'solucao_casos_5_titulo'   => 'Apply opt-outs automatically',
				'solucao_casos_5_desc'     => 'Propagate contact preferences across all connected channels.',
				'solucao_dif_titulo'       => 'Secure integrations for marketing data',
				'solucao_dif_corpo'        => 'Use Marketing Cloud REST and SOAP APIs with consent controls to ensure preferences are carried across all connected systems.',
				'solucao_dif_topico_1'     => 'Use official REST and SOAP APIs',
				'solucao_dif_topico_2'     => 'Propagate consent across systems',
				'solucao_dif_topico_3'     => 'Manage opt-outs across all channels',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Centralize customer journeys with connected data',
				'solucao_plat_corpo'       => 'Connect Marketing Cloud to sales, product, and support on a single platform to create journeys based on real behavior rather than outdated lists.',
				'solucao_plat_topico_1'    => 'Connect real business events',
				'solucao_plat_topico_2'    => 'Eliminate manual list exports',
				'solucao_plat_topico_3'    => 'Unify data across business teams',
				'solucao_acel_titulo'      => 'Get started with prebuilt customer journeys',
				'solucao_acel_corpo'       => 'Use a ready-to-use template to trigger journeys in Journey Builder based on ERP and e-commerce events, accelerating your marketing operations.',
				'solucao_acel_topico_1'    => 'Configure events quickly',
				'solucao_acel_topico_2'    => 'Reuse validated workflows',
				'solucao_acel_topico_3'    => 'Adapt journeys to your business',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}
	/**
	 * TOTVS Datasul.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_totvs_datasul() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Datasul',
				'solucao_hero_titulo'      => 'Connect TOTVS Datasul without disrupting your industrial operations',
				'solucao_hero_corpo'       => 'Integrate Datasul with MES, CRM, B2B portals, and BI platforms through a single platform. Share information across plants, automate processes, and modernize your operations without changing the ERP core.',
				'solucao_pilares_titulo'   => 'Connect Your Entire Industrial Operation',
				'solucao_pilares_1_titulo' => 'Integrate Your Manufacturing Operations Faster',
				'solucao_pilares_1_desc'   => 'Connect Datasul to production, sales, and logistics systems without lengthy projects or complex development.',
				'solucao_pilares_2_titulo' => 'Standardize Information Across Plants',
				'solucao_pilares_2_desc'   => 'Centralize production and inventory data to enable faster, more reliable decisions across your operations.',
				'solucao_pilares_3_titulo' => 'Reduce Dependence on Specialists',
				'solucao_pilares_3_desc'   => 'Simplify new integrations without constantly relying on teams specialized in Progress 4GL.',
				'solucao_casos_titulo'     => 'Automate the Processes That Keep Your Factory Running',
				'solucao_casos_1_titulo'   => 'Synchronize Production Orders',
				'solucao_casos_1_desc'     => 'Connect MES to Datasul to automatically update orders throughout your industrial operations.',
				'solucao_casos_2_titulo'   => 'Consolidate Inventory Across Plants',
				'solucao_casos_2_desc'     => 'Share inventory balances across locations to improve operational visibility.',
				'solucao_casos_3_titulo'   => 'Automate B2B Orders',
				'solucao_casos_3_desc'     => 'Integrate customer portals directly with Datasul to reduce duplicate work and speed up processing.',
				'solucao_casos_4_titulo'   => 'Centralize Financial Close',
				'solucao_casos_4_desc'     => 'Consolidate information across business units to simplify company-wide financial close.',
				'solucao_casos_5_titulo'   => 'Make Data Available to AI',
				'solucao_casos_5_desc'     => 'Enable AI agents to securely access Datasul information through governed integrations.',
				'solucao_dif_titulo'       => 'Connectivity Built for Industrial Environments',
				'solucao_dif_corpo'        => 'Connect Datasul using the Progress/EMS protocol, with processing performed within your company’s infrastructure to preserve security and performance.',
				'solucao_dif_topico_1'     => 'Use Native Progress/EMS Connectivity.',
				'solucao_dif_topico_2'     => 'Keep Your Database Protected Internally.',
				'solucao_dif_topico_3'     => 'Deploy Within Your Own Infrastructure.',
				'solucao_plat_eyebrow'     => 'one platform',
				'solucao_plat_titulo'      => 'Integrate Multiple ERPs on One Platform',
				'solucao_plat_corpo'       => 'Companies that have grown through acquisitions often operate more than one ERP. Centralize Datasul, SAP, Protheus, and other systems in a single integration layer.',
				'solucao_plat_topico_1'    => 'Reuse Existing Integrations.',
				'solucao_plat_topico_2'    => 'Reduce the Need for New Development Projects.',
				'solucao_plat_topico_3'    => 'Centralize Integration Governance.',
				'solucao_acel_titulo'      => 'Deploy Integrations Faster',
				'solucao_acel_corpo'       => 'Use ready-made templates to synchronize production orders and B2B orders, reducing implementation effort and accelerating new projects.',
				'solucao_acel_topico_1'    => 'Leverage Templates for Production Orders.',
				'solucao_acel_topico_2'    => 'Reuse Workflows for B2B Orders.',
				'solucao_acel_topico_3'    => 'Quickly Adapt to Your Environment.',
				'solucao_acel_topico_4'    => 'And Much More...',
			)
		);
	}
	/**
	 * TOTVS Winthor.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_totvs_winthor() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Winthor',
				'solucao_hero_titulo'      => 'Integrate TOTVS Winthor and streamline your entire sales operation',
				'solucao_hero_corpo'       => 'Connect Winthor to your sales force, B2B e-commerce, carriers, and banks to automate processes, reduce duplicate work, and keep orders, prices, and deliveries synchronized.',
				'solucao_pilares_titulo'   => 'Connect your distribution operations',
				'solucao_pilares_1_titulo' => 'Update prices automatically',
				'solucao_pilares_1_desc'   => 'Synchronize price lists and promotions in real time across your entire sales team, reducing inconsistencies and speeding up negotiations.',
				'solucao_pilares_2_titulo' => 'Automate sales orders',
				'solucao_pilares_2_desc'   => 'Connect presales apps and digital channels to Winthor to eliminate manual data entry and accelerate invoicing.',
				'solucao_pilares_3_titulo' => 'Scale integrations with ease',
				'solucao_pilares_3_desc'   => 'Connect new systems using an architecture designed to grow with your operations.',
				'solucao_casos_titulo'     => 'Automate key Winthor processes',
				'solucao_casos_1_titulo'   => 'Synchronize sales force orders',
				'solucao_casos_1_desc'     => 'Automatically send orders from sales applications to Winthor without duplicate work.',
				'solucao_casos_2_titulo'   => 'Update prices in real time',
				'solucao_casos_2_desc'     => 'Immediately distribute price and discount changes to sales representatives and digital channels.',
				'solucao_casos_3_titulo'   => 'Integrate shipping carriers',
				'solucao_casos_3_desc'     => 'Automate label sending, tracking, and delivery status updates.',
				'solucao_casos_4_titulo'   => 'Automatically reconcile payments',
				'solucao_casos_4_desc'     => 'Connect banks and payment processors to simplify financial reconciliation.',
				'solucao_casos_5_titulo'   => 'Consolidate sales across branches',
				'solucao_casos_5_desc'     => 'Centralize sales metrics from different business units in a single view.',
				'solucao_dif_titulo'       => 'Connectivity built for high-volume operations',
				'solucao_dif_corpo'        => 'The platform uses dedicated connectors for Winthor automated routines and web services, supporting the high order volumes typical of distributors and wholesalers.',
				'solucao_dif_topico_1'     => 'Process high volumes of orders',
				'solucao_dif_topico_2'     => 'Use native Winthor connectors',
				'solucao_dif_topico_3'     => 'Maintain operational stability',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Centralize all distribution integrations',
				'solucao_plat_corpo'       => 'Connect Winthor, sales applications, shipping carriers, and banks on a single platform, reusing integrations and reducing the need for new projects.',
				'solucao_plat_topico_1'    => 'Reuse existing integrations',
				'solucao_plat_topico_2'    => 'Centralize integration governance',
				'solucao_plat_topico_3'    => 'Reduce new development work',
				'solucao_acel_titulo'      => 'Get started with ready-to-use integrations',
				'solucao_acel_corpo'       => 'Quickly implement key integration scenarios.',
				'solucao_acel_topico_1'    => 'Deploy order integrations quickly',
				'solucao_acel_topico_2'    => 'Reuse templates for price lists',
				'solucao_acel_topico_3'    => 'Adapt workflows to your processes',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}
	/**
	 * TOTVS Logix.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_totvs_logix() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Logix',
				'solucao_hero_titulo'      => 'Connect TOTVS Logix and keep your inventory synchronized across all channels',
				'solucao_hero_corpo'       => 'Integrate Logix with ERPs, marketplaces, and carriers to automate logistics operations, eliminate inventory discrepancies, and speed up order fulfillment without manual processes.',
				'solucao_pilares_titulo'   => 'Keep your logistics connected in real time',
				'solucao_pilares_1_titulo' => 'Automatically synchronize inventory',
				'solucao_pilares_1_desc'   => 'Update inventory balances across Logix, marketplaces, and sales channels in real time to prevent discrepancies and improve product availability.',
				'solucao_pilares_2_titulo' => 'Automate the entire shipping process',
				'solucao_pilares_2_desc'   => 'Orchestrate picking, packing, and shipping based on incoming orders, reducing rework and increasing warehouse productivity.',
				'solucao_pilares_3_titulo' => 'Prevent losses from overselling',
				'solucao_pilares_3_desc'   => 'Share inventory information across all channels so you only sell what is actually available.',
				'solucao_casos_titulo'     => 'Automate your entire logistics operation',
				'solucao_casos_1_titulo'   => 'Synchronize inventory with marketplaces',
				'solucao_casos_1_desc'     => 'Automatically update inventory across Logix, Amazon, Mercado Livre, Magalu, and other sales channels.',
				'solucao_casos_2_titulo'   => 'Route orders to the right distribution center',
				'solucao_casos_2_desc'     => 'Automatically route each order to the most appropriate distribution center based on your operational rules.',
				'solucao_casos_3_titulo'   => 'Integrate with carriers',
				'solucao_casos_3_desc'     => 'Automate label generation, tracking, and delivery status updates.',
				'solucao_casos_4_titulo'   => 'Update your ERP in real time',
				'solucao_casos_4_desc'     => 'Automatically synchronize order picking, shipping, and invoicing between Logix and the ERP.',
				'solucao_casos_5_titulo'   => 'Automate returns',
				'solucao_casos_5_desc'     => 'Manage returns and inventory restocking without manual processes or operational rework.',
				'solucao_dif_titulo'       => 'Scalability for high-volume logistics operations',
				'solucao_dif_corpo'        => 'The platform handles large transaction volumes with automatic scaling, ensuring stability even during Black Friday and other seasonal peaks in demand.',
				'solucao_dif_topico_1'     => 'Handle operational peaks reliably',
				'solucao_dif_topico_2'     => 'Automatically scale pipelines',
				'solucao_dif_topico_3'     => 'Keep operations running during periods of high demand',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Centralize all your logistics integrations',
				'solucao_plat_corpo'       => 'Connect Logix, marketplaces, carriers, and ERPs on a single platform to keep inventory synchronized in real time and eliminate disconnected integrations that cause delays and overselling.',
				'solucao_plat_topico_1'    => 'Centralize all integrations',
				'solucao_plat_topico_2'    => 'Synchronize inventory in real time',
				'solucao_plat_topico_3'    => 'Reduce isolated integration projects',
				'solucao_acel_titulo'      => 'Get started with ready-made integrations',
				'solucao_acel_corpo'       => 'Quickly deploy synchronization scenarios between Logix and marketplaces using preconfigured templates that reduce implementation time.',
				'solucao_acel_topico_1'    => 'Deploy integrations faster',
				'solucao_acel_topico_2'    => 'Reuse proven templates',
				'solucao_acel_topico_3'    => 'Adapt workflows to your operations',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}
	/**
	 * RD Station CRM.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_rd_station_crm() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a demo',
				'solucao_hero_btn2_texto'  => 'Explore our solution',
				'solucao_casos_cta_texto'  => 'Schedule a demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_dif_eyebrow'      => 'Technical advantage',
				'solucao_acel_btn_texto'   => 'Get started now',
				'solucao_hero_eyebrow'     => 'for your RD Station',
				'solucao_hero_titulo'      => 'Connect RD Station CRM to your ERP and marketing tools without relying on spreadsheets',
				'solucao_hero_corpo'       => 'Automate connections between sales, ERP, e-commerce, and marketing tools to keep data synchronized, eliminate manual rework, and support the growth of your sales operations.',
				'solucao_pilares_titulo'   => 'Scale your connected sales operations',
				'solucao_pilares_1_titulo' => 'Sync sales with your ERP',
				'solucao_pilares_1_desc'   => 'Turn closed deals in RD Station CRM into ERP orders without re-entering data or performing manual tasks.',
				'solucao_pilares_2_titulo' => 'Automatically enrich leads',
				'solucao_pilares_2_desc'   => 'Complete sales information using data from other systems and deliver a more personalized approach.',
				'solucao_pilares_3_titulo' => 'Connect systems as your business grows',
				'solucao_pilares_3_desc'   => 'Build integrations between CRM, ERP, and digital applications as your sales operations evolve.',
				'solucao_casos_titulo'     => 'Automate sales cycle processes',
				'solucao_casos_1_titulo'   => 'Send won deals to your ERP',
				'solucao_casos_1_desc'     => 'Synchronize closed opportunities from RD Station CRM directly to your ERP to create orders.',
				'solucao_casos_2_titulo'   => 'Enrich lead data',
				'solucao_casos_2_desc'     => 'Combine product, support, and other system data to generate better sales opportunities.',
				'solucao_casos_3_titulo'   => 'Connect purchase history',
				'solucao_casos_3_desc'     => 'Integrate e-commerce platforms with your CRM to view the full customer relationship.',
				'solucao_casos_4_titulo'   => 'Consolidate data for BI',
				'solucao_casos_4_desc'     => 'Centralize sales pipeline information in analytics platforms to make faster decisions.',
				'solucao_casos_5_titulo'   => 'Automatically assign leads',
				'solucao_casos_5_desc'     => 'Route opportunities to sales teams according to rules defined by your organization.',
				'solucao_dif_titulo'       => 'Secure integrations using the official API',
				'solucao_dif_corpo'        => 'Connect RD Station CRM using official APIs, individual tokens for each account, and controlled permissions to ensure security and governance.',
				'solucao_dif_topico_1'     => 'Use the official RD Station REST API',
				'solucao_dif_topico_2'     => 'Control access through permissions',
				'solucao_dif_topico_3'     => 'Protect connections with individual tokens',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Centralize your sales integrations on a single platform',
				'solucao_plat_corpo'       => 'Growing companies connect RD Station, local ERP systems, and new applications without a professional integration layer. Centralize processes to reduce manual rework and scale securely.',
				'solucao_plat_topico_1'    => 'Connect CRM and ERP at scale',
				'solucao_plat_topico_2'    => 'Reduce manual processes through automation',
				'solucao_plat_topico_3'    => 'Evolve your systems without replacing tools',
				'solucao_acel_titulo'      => 'Get started with a ready-to-use integration',
				'solucao_acel_corpo'       => 'Use a structured template to synchronize closed deals from RD Station CRM with your ERP and accelerate time to value for your sales operations.',
				'solucao_acel_topico_1'    => 'Deploy proven sales workflows',
				'solucao_acel_topico_2'    => 'Automatically synchronize sales',
				'solucao_acel_topico_3'    => 'Adapt rules to your processes',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}
	/**
	 * RD Station Marketing.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_rd_station_marketing() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a demo',
				'solucao_hero_btn2_texto'  => 'Explore our solution',
				'solucao_casos_cta_texto'  => 'Schedule a demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_dif_eyebrow'      => 'Technical advantage',
				'solucao_acel_btn_texto'   => 'Get started now',
				'solucao_hero_eyebrow'     => 'for your RD Station Marketing',
				'solucao_hero_titulo'      => 'Automate your marketing with real-time sales and product data',
				'solucao_hero_corpo'       => 'Connect RD Station Marketing to your CRM, ERP, and analytics tools to turn leads into opportunities using up-to-date data at every stage of the sales funnel.',
				'solucao_pilares_titulo'   => 'Connect marketing to the sales cycle',
				'solucao_pilares_1_titulo' => 'Sync qualified leads',
				'solucao_pilares_1_desc'   => 'Automatically send MQLs and SQLs to your sales CRM without delays or manual processes.',
				'solucao_pilares_2_titulo' => 'Capture conversion events',
				'solucao_pilares_2_desc'   => 'Use webhooks and the REST API to respond quickly to relevant customer interactions.',
				'solucao_pilares_3_titulo' => 'Unify funnel data',
				'solucao_pilares_3_desc'   => 'Connect marketing, sales, and revenue data to track the entire journey through deal closure.',
				'solucao_casos_titulo'     => 'Automate marketing and sales processes',
				'solucao_casos_1_titulo'   => 'Send MQLs to the CRM',
				'solucao_casos_1_desc'     => 'Sync qualified leads from RD Station Marketing with your CRM in real time.',
				'solucao_casos_2_titulo'   => 'Trigger event-based automations',
				'solucao_casos_2_desc'     => 'Trigger marketing workflows based on product or sales activities.',
				'solucao_casos_3_titulo'   => 'Measure campaign attribution',
				'solucao_casos_3_desc'     => 'Connect campaigns to your CRM and ERP to track their impact through to revenue.',
				'solucao_casos_4_titulo'   => 'Enrich lead data',
				'solucao_casos_4_desc'     => 'Combine external information to build more complete sales profiles.',
				'solucao_casos_5_titulo'   => 'Remove converted customers',
				'solucao_casos_5_desc'     => 'Automatically remove contacts who have become customers from lead nurturing sequences.',
				'solucao_dif_titulo'       => 'Reliable integrations through the official API',
				'solucao_dif_corpo'        => 'Connect RD Station Marketing using webhooks and the REST API, with contact deduplication to keep marketing and sales aligned.',
				'solucao_dif_topico_1'     => 'Use webhooks for fast event notifications',
				'solucao_dif_topico_2'     => 'Connect through the official REST API',
				'solucao_dif_topico_3'     => 'Prevent duplicate contacts',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Connect the entire sales funnel on one platform',
				'solucao_plat_corpo'       => 'Marketing and sales lose efficiency when they work with disconnected data. Centralize integrations to track customers from their first click through to invoiced orders.',
				'solucao_plat_topico_1'    => 'Unify marketing and sales data',
				'solucao_plat_topico_2'    => 'Eliminate manual spreadsheet reconciliation',
				'solucao_plat_topico_3'    => 'Connect the entire sales journey',
				'solucao_acel_titulo'      => 'Start with structured leads',
				'solucao_acel_corpo'       => 'Use a ready-made template to sync qualified leads from RD Station Marketing with any CRM and speed up handoffs between marketing and sales.',
				'solucao_acel_topico_1'    => 'Connect MQLs automatically',
				'solucao_acel_topico_2'    => 'Reuse validated workflows',
				'solucao_acel_topico_3'    => 'Adapt rules to your processes',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}
	/**
	 * Thomson Reuters Tax One.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_thomson_reuters_tax_one() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a demo',
				'solucao_hero_btn2_texto'  => 'Explore our solution',
				'solucao_casos_cta_texto'  => 'Schedule a demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected in accordance with the highest global standards.',
				'solucao_dif_eyebrow'      => 'Technical advantage',
				'solucao_acel_btn_texto'   => 'Get started now',
				'solucao_hero_eyebrow'     => 'for your Tax One',
				'solucao_hero_titulo'      => 'Centralize tax management and eliminate tax risks across your business',
				'solucao_hero_corpo'       => 'Easily connect your company’s ecosystem to Thomson Reuters Tax One. Unify tax calculations, simplify ancillary tax obligations, and ensure tax compliance.',
				'solucao_pilares_titulo'   => 'Centralize tax calculations across your operations',
				'solucao_pilares_1_titulo' => 'Centralize tax rules',
				'solucao_pilares_1_desc'   => 'Apply the same tax calculation engine across all systems that generate documents within your company.',
				'solucao_pilares_2_titulo' => 'Reduce tax discrepancies',
				'solucao_pilares_2_desc'   => 'Keep your ERP, e-commerce, and billing systems aligned with consistent tax calculations.',
				'solucao_pilares_3_titulo' => 'Audit every calculation',
				'solucao_pilares_3_desc'   => 'Maintain full traceability of every request made to the tax engine.',
				'solucao_casos_titulo'     => 'Automate key tax processes',
				'solucao_casos_1_titulo'   => 'Calculate taxes at checkout',
				'solucao_casos_1_desc'     => 'Query the tax engine in real time during e-commerce purchases to apply taxes correctly.',
				'solucao_casos_2_titulo'   => 'Connect multiple ERP systems',
				'solucao_casos_2_desc'     => 'Centralize tax calculations across SAP, TOTVS, Dynamics, and other ERP systems in your organization.',
				'solucao_casos_3_titulo'   => 'Reprocess tax documents',
				'solucao_casos_3_desc'     => 'Run batch calculations to reconcile documents and correct tax inconsistencies.',
				'solucao_casos_4_titulo'   => 'Automatically update tax rules',
				'solucao_casos_4_desc'     => 'Synchronize changes in tax regulations between the tax engine and source systems.',
				'solucao_casos_5_titulo'   => 'Centralize tax audits',
				'solucao_casos_5_desc'     => 'Track all tax engine queries through a single audit trail.',
				'solucao_dif_titulo'       => 'Audit every calculation with confidence in tax compliance',
				'solucao_dif_corpo'        => 'Centralize all requests to the tax engine with source-system access controls and full traceability to support tax compliance.',
				'solucao_dif_topico_1'     => 'Log every tax engine request',
				'solucao_dif_topico_2'     => 'Control access by source system',
				'solucao_dif_topico_3'     => 'Ensure traceability for audits',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Unify tax calculations on a single platform',
				'solucao_plat_corpo'       => 'Companies with multiple ERP systems need to apply the same tax rules at every point where documents are issued. Centralize connections and reduce the risk of inconsistent calculations.',
				'solucao_plat_topico_1'    => 'Centralize rules across different ERP systems',
				'solucao_plat_topico_2'    => 'Standardize calculations across business units',
				'solucao_plat_topico_3'    => 'Reduce the risk of tax penalties',
				'solucao_acel_titulo'      => 'Get started with a ready-to-use tax model',
				'solucao_acel_corpo'       => 'Use a centralized tax calculation template to connect checkout, ERP, and the tax engine faster.',
				'solucao_acel_topico_1'    => 'Connect multiple ERP systems quickly',
				'solucao_acel_topico_2'    => 'Reuse validated tax workflows',
				'solucao_acel_topico_3'    => 'Accelerate new tax integrations',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}
	/**
	 * Freshservice.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_freshservice() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a Demo',
				'solucao_hero_btn2_texto'  => 'Explore Our Solution',
				'solucao_casos_cta_texto'  => 'Schedule a Demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_dif_eyebrow'      => 'Technical advantage',
				'solucao_acel_btn_texto'   => 'Get Started',
				'solucao_hero_eyebrow'     => 'for your Freshservice',
				'solucao_hero_titulo'      => 'Enhance Freshservice by creating end-to-end processes without additional modules',
				'solucao_hero_corpo'       => 'Connect Freshservice to your internal systems to create forms, approvals, and service catalogs that write directly to your ERP, CRM, or databases, reducing licensing costs.',
				'solucao_pilares_titulo'   => 'Turn Freshservice into a process management platform',
				'solucao_pilares_1_titulo' => 'Create processes within Freshservice',
				'solucao_pilares_1_desc'   => 'Build forms, approvals, and catalogs connected to your company’s internal systems.',
				'solucao_pilares_2_titulo' => 'Reduce additional licensing',
				'solucao_pilares_2_desc'   => 'Avoid extra modules when integrating Freshservice processes with other enterprise applications.',
				'solucao_pilares_3_titulo' => 'Reuse existing workflows',
				'solucao_pilares_3_desc'   => 'Turn every process you develop into a reusable workflow for future needs.',
				'solucao_casos_titulo'     => 'Automate critical processes with Freshservice',
				'solucao_casos_1_titulo'   => 'Submit purchase requests through Freshservice',
				'solucao_casos_1_desc'     => 'Create purchase request forms that record orders directly in your ERP without additional modules.',
				'solucao_casos_2_titulo'   => 'Automate internal access provisioning',
				'solucao_casos_2_desc'     => 'Connect your service catalog to Active Directory or Okta to provision access automatically.',
				'solucao_casos_3_titulo'   => 'Automate employee onboarding',
				'solucao_casos_3_desc'     => 'Trigger employee setup across payroll, email, and internal systems simultaneously through Freshservice.',
				'solucao_casos_4_titulo'   => 'Automatically create tickets',
				'solucao_casos_4_desc'     => 'Turn monitoring, HR, and security events into service desk tickets.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make Freshservice tickets and processes available to intelligent support agents.',
				'solucao_dif_titulo'       => 'Secure integrations for critical processes',
				'solucao_dif_corpo'        => 'Use Freshservice REST APIs with secure authentication and access controls to connect processes in accordance with internal policies.',
				'solucao_dif_topico_1'     => 'Use official REST APIs',
				'solucao_dif_topico_2'     => 'Control access by department',
				'solucao_dif_topico_3'     => 'Protect connections with API keys',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Centralize processes without relying on additional modules',
				'solucao_plat_corpo'       => 'Use Freshservice as the interface for your processes while the integration platform connects to and writes data to internal systems.',
				'solucao_plat_topico_1'    => 'Centralize enterprise workflows',
				'solucao_plat_topico_2'    => 'Avoid additional vendor licensing',
				'solucao_plat_topico_3'    => 'Connect systems without add-ons',
				'solucao_acel_titulo'      => 'Get started with prebuilt processes',
				'solucao_acel_corpo'       => 'Use a ready-made template to connect Freshservice forms and catalogs to internal systems faster.',
				'solucao_acel_topico_1'    => 'Connect processes in minutes',
				'solucao_acel_topico_2'    => 'Reuse validated workflows',
				'solucao_acel_topico_3'    => 'Adapt workflows to your business',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}
	/**
	 * ServiceNow.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_servicenow() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a demo',
				'solucao_hero_btn2_texto'  => 'Explore our solution',
				'solucao_casos_cta_texto'  => 'Schedule a demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_dif_eyebrow'      => 'Technical advantage',
				'solucao_acel_btn_texto'   => 'Get started',
				'solucao_hero_eyebrow'     => 'for your ServiceNow',
				'solucao_hero_titulo'      => 'Get more out of ServiceNow without paying for additional modules',
				'solucao_hero_corpo'       => 'Build end-to-end processes in ServiceNow and connect directly to ERP, CRM, and internal systems without relying on additional integration modules.',
				'solucao_pilares_titulo'   => 'Turn ServiceNow into a process hub',
				'solucao_pilares_1_titulo' => 'Create connected processes',
				'solucao_pilares_1_desc'   => 'Use service catalogs, approvals, and workflows connected to internal systems.',
				'solucao_pilares_2_titulo' => 'Reduce licensing costs',
				'solucao_pilares_2_desc'   => 'Avoid paid modules for every new integration.',
				'solucao_pilares_3_titulo' => 'Orchestrate end-to-end processes',
				'solucao_pilares_3_desc'   => 'Capture requests, validate data, and write information to your systems.',
				'solucao_casos_titulo'     => 'Automate processes connected to ServiceNow',
				'solucao_casos_1_titulo'   => 'Automate product registration',
				'solucao_casos_1_desc'     => 'Create approvals in ServiceNow and save data to your ERP.',
				'solucao_casos_2_titulo'   => 'Create incidents automatically',
				'solucao_casos_2_desc'     => 'Receive events from AI and other systems directly in ServiceNow.',
				'solucao_casos_3_titulo'   => 'Synchronize the CMDB',
				'solucao_casos_3_desc'     => 'Connect infrastructure data without additional Spokes.',
				'solucao_casos_4_titulo'   => 'Validate approvals in your ERP',
				'solucao_casos_4_desc'     => 'Check budgets and inventory before approving changes.',
				'solucao_casos_5_titulo'   => 'Automate corporate access',
				'solucao_casos_5_desc'     => 'Trigger access provisioning based on HR events.',
				'solucao_dif_titulo'       => 'ServiceNow integrations with comprehensive governance',
				'solucao_dif_corpo'        => 'Connect ServiceNow through APIs with secure authentication and bidirectional events, maintaining centralized auditing without relying on paid connectors.',
				'solucao_dif_topico_1'     => 'Use official ServiceNow APIs',
				'solucao_dif_topico_2'     => 'Control access through authentication',
				'solucao_dif_topico_3'     => 'Audit every event',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Connect processes without limiting growth',
				'solucao_plat_corpo'       => 'Use ServiceNow to orchestrate experiences while CLI Connect connects internal systems without increasing licensing costs.',
				'solucao_plat_topico_1'    => 'Centralize enterprise integrations',
				'solucao_plat_topico_2'    => 'Reduce reliance on Spokes',
				'solucao_plat_topico_3'    => 'Scale new processes',
				'solucao_acel_titulo'      => 'Start with prebuilt processes',
				'solucao_acel_corpo'       => 'Use a ready-made template to create processes in ServiceNow and write data directly to ERP systems such as TOTVS or SAP.',
				'solucao_acel_topico_1'    => 'Configure processes quickly',
				'solucao_acel_topico_2'    => 'Adapt existing entities',
				'solucao_acel_topico_3'    => 'Accelerate new automations',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}
	/**
	 * Portal de API / MCP Server.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_portal_de_api() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a Demo',
				'solucao_hero_btn2_texto'  => 'Explore Our Solution',
				'solucao_casos_cta_texto'  => 'Schedule a Demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_dif_eyebrow'      => 'Technical advantage',
				'solucao_hero_eyebrow'     => 'api and mcp server',
				'solucao_hero_titulo'      => 'Turn any internal system into an API or AI tool',
				'solucao_hero_corpo'       => 'Expose systems such as ERP, CRM, ITSM, and databases as standardized APIs or MCP servers ready for use by applications, teams, and AI agents.',
				'solucao_pilares_titulo'   => 'Democratize access to internal systems',
				'solucao_pilares_1_titulo' => 'Publish APIs without additional code',
				'solucao_pilares_1_desc'   => 'Turn existing pipelines into documented REST APIs that can be reused across new projects.',
				'solucao_pilares_2_titulo' => 'Connect AI agents to your systems',
				'solucao_pilares_2_desc'   => 'Expose processes as authenticated MCP tools so agents can retrieve information and perform actions.',
				'solucao_pilares_3_titulo' => 'Centralize access governance',
				'solucao_pilares_3_desc'   => 'Manage consumers, permissions, and scopes for each system made available through the portal.',
				'solucao_casos_titulo'     => 'Expand the use of connected systems',
				'solucao_casos_1_titulo'   => 'Create APIs for enterprise systems',
				'solucao_casos_1_desc'     => 'Expose TOTVS, Sankhya, or SAP through unified APIs for reusable queries and operations.',
				'solucao_casos_2_titulo'   => 'Connect AI agents to your ERP',
				'solucao_casos_2_desc'     => 'Enable agents to check inventory and create orders using natural language.',
				'solucao_casos_3_titulo'   => 'Create an internal API catalog',
				'solucao_casos_3_desc'     => 'Help teams discover and reuse existing integrations without duplicating work.',
				'solucao_casos_4_titulo'   => 'Modernize access to legacy systems',
				'solucao_casos_4_desc'     => 'Expose mainframes and ESBs through modern APIs without revealing legacy protocols.',
				'solucao_casos_5_titulo'   => 'Manage API consumers',
				'solucao_casos_5_desc'     => 'Manage access, limits, and audit trails by user, system, or agent.',
				'solucao_dif_titulo'       => 'Secure APIs for people and agents',
				'solucao_dif_corpo'        => 'Every published API or MCP server inherits the platform’s security features, including authentication, scope controls, and sensitive data protection.',
				'solucao_dif_topico_1'     => 'Protect APIs with token-based authentication',
				'solucao_dif_topico_2'     => 'Manage scopes for each consumer',
				'solucao_dif_topico_3'     => 'Protect sensitive data with guardrails',
				'solucao_plat_eyebrow'     => 'one platform',
				'solucao_plat_titulo'      => 'Unify access to all your systems',
				'solucao_plat_corpo'       => 'Connect your internal systems once and reuse their capabilities as APIs or AI tools without rebuilding integrations for every project.',
				'solucao_plat_topico_1'    => 'Centralize access to enterprise systems',
				'solucao_plat_topico_2'    => 'Reuse existing integrations',
				'solucao_plat_topico_3'    => 'Avoid redundant development work',
				'solucao_acel_titulo'      => 'Turn existing integrations into APIs',
				'solucao_acel_corpo'       => 'Publish existing pipelines as documented endpoints or MCP tools without creating new development projects.',
				'solucao_acel_topico_1'    => 'Convert pipelines quickly',
				'solucao_acel_topico_2'    => 'Reuse existing integrations',
				'solucao_acel_topico_3'    => 'Make APIs available in just a few clicks',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}
	/**
	 * Zendesk.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_zendesk() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a Demo',
				'solucao_hero_btn2_texto'  => 'Explore Our Solution',
				'solucao_casos_cta_texto'  => 'Schedule a Demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_dif_eyebrow'      => 'Technical advantage',
				'solucao_hero_eyebrow'     => 'for your Zendesk',
				'solucao_hero_titulo'      => 'Unlock Zendesk’s full potential with end-to-end processes—no additional apps required',
				'solucao_hero_corpo'       => 'Connect Zendesk to your ERP, CRM, and billing systems to create support forms and workflows that retrieve and write information directly to internal systems.',
				'solucao_pilares_titulo'   => 'Turn Zendesk into a connected customer support hub',
				'solucao_pilares_1_titulo' => 'Connect customer support to internal systems',
				'solucao_pilares_1_desc'   => 'Integrate Zendesk tickets, forms, and macros directly with ERP, CRM, and billing systems.',
				'solucao_pilares_2_titulo' => 'Reduce the need for additional apps',
				'solucao_pilares_2_desc'   => 'Avoid relying on paid Marketplace apps for every new integration.',
				'solucao_pilares_3_titulo' => 'Enrich tickets automatically',
				'solucao_pilares_3_desc'   => 'Access order, customer, and invoice data without leaving the support interface.',
				'solucao_casos_titulo'     => 'Automate critical customer support processes',
				'solucao_casos_1_titulo'   => 'Automate refund requests',
				'solucao_casos_1_desc'     => 'Retrieve and record financial information in your ERP directly from a Zendesk ticket.',
				'solucao_casos_2_titulo'   => 'Enrich tickets in real time',
				'solucao_casos_2_desc'     => 'Display ERP order and invoice data during customer support interactions.',
				'solucao_casos_3_titulo'   => 'Create tickets automatically',
				'solucao_casos_3_desc'     => 'Turn ERP, e-commerce, and monitoring events into support tickets.',
				'solucao_casos_4_titulo'   => 'Synchronize support and sales',
				'solucao_casos_4_desc'     => 'Keep ticket statuses synchronized between Zendesk and CRM platforms.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make Zendesk tickets and macros available as tools for AI agents.',
				'solucao_dif_titulo'       => 'Secure integrations for customer support',
				'solucao_dif_corpo'        => 'Connect Zendesk through its official APIs with secure authentication and permission controls for agents and departments.',
				'solucao_dif_topico_1'     => 'Use the Zendesk REST API',
				'solucao_dif_topico_2'     => 'Secure connections with OAuth',
				'solucao_dif_topico_3'     => 'Manage permissions by agent',
				'solucao_plat_eyebrow'     => 'one platform',
				'solucao_plat_titulo'      => 'Centralize integrations beyond Zendesk',
				'solucao_plat_corpo'       => 'Keep Zendesk focused on customer experience while the platform connects and transfers data across internal systems without additional apps.',
				'solucao_plat_topico_1'    => 'Centralize customer support integrations',
				'solucao_plat_topico_2'    => 'Reduce dependence on the Marketplace',
				'solucao_plat_topico_3'    => 'Scale processes predictably',
				'solucao_acel_titulo'      => 'Start with prebuilt processes',
				'solucao_acel_corpo'       => 'Use a ready-made template to connect Zendesk tickets to ERP and CRM systems for data retrieval and updates.',
				'solucao_acel_topico_1'    => 'Connect processes quickly',
				'solucao_acel_topico_2'    => 'Reuse customer support workflows',
				'solucao_acel_topico_3'    => 'Adapt integrations to your business',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}
	/**
	 * Bionexo.
	 *
	 * O caso de uso 5 repete o texto do Zendesk também no português — resíduo
	 * do seed original, mantido aqui para os dois idiomas dizerem o mesmo.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_bionexo() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Bionexo',
				'solucao_hero_titulo'      => 'Connect the leading B2B healthcare marketplace to your ERP',
				'solucao_hero_corpo'       => 'Integrate Bionexo purchasing, contracts, and billing with your organization’s financial ERP and hospital information system (HIS) to eliminate duplicate work and keep data synchronized across hospital operations.',
				'solucao_pilares_titulo'   => 'Connect hospital purchasing to internal systems',
				'solucao_pilares_1_titulo' => 'Automatically synchronize orders',
				'solucao_pilares_1_desc'   => 'Connect Bionexo orders to your financial ERP and inventory system without manual processes.',
				'solucao_pilares_2_titulo' => 'Centralize supplier negotiations',
				'solucao_pilares_2_desc'   => 'Keep contracts, prices, and commercial terms synchronized with internal systems.',
				'solucao_pilares_3_titulo' => 'Reduce operational rework',
				'solucao_pilares_3_desc'   => 'Eliminate manual data entry across the marketplace, ERP, and hospital systems.',
				'solucao_casos_titulo'     => 'Automate hospital purchasing processes',
				'solucao_casos_1_titulo'   => 'Synchronize purchase orders',
				'solucao_casos_1_desc'     => 'Send Bionexo purchase orders directly to the hospital ERP without manual intervention.',
				'solucao_casos_2_titulo'   => 'Automatically reconcile invoices',
				'solucao_casos_2_desc'     => 'Match invoices received through the marketplace with internal financial records.',
				'solucao_casos_3_titulo'   => 'Update contracts and prices',
				'solucao_casos_3_desc'     => 'Synchronize supplier negotiations with the procurement system.',
				'solucao_casos_4_titulo'   => 'Consolidate purchasing data',
				'solucao_casos_4_desc'     => 'Centralize information for hospital cost and efficiency analysis.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make Zendesk tickets and macros available as tools for intelligent agents.',
				'solucao_dif_titulo'       => 'Secure integrations for healthcare',
				'solucao_dif_corpo'        => 'Connect Bionexo using official APIs with secure authentication and data protection in accordance with Brazil’s General Data Protection Law (LGPD).',
				'solucao_dif_topico_1'     => 'Use the Bionexo REST API',
				'solucao_dif_topico_2'     => 'Secure access with tokens',
				'solucao_dif_topico_3'     => 'Protect data in compliance with the LGPD',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Unify purchasing and hospital systems',
				'solucao_plat_corpo'       => 'Connect the marketplace, HIS, and financial ERP on a single platform to eliminate spreadsheets and complete the operational cycle.',
				'solucao_plat_topico_1'    => 'Centralize purchasing workflows',
				'solucao_plat_topico_2'    => 'Connect multiple hospital systems',
				'solucao_plat_topico_3'    => 'Eliminate manual processes',
				'solucao_acel_titulo'      => 'Get started with integrated purchasing',
				'solucao_acel_corpo'       => 'Use a ready-made template to connect Bionexo orders to the hospital ERP and accelerate automation.',
				'solucao_acel_topico_1'    => 'Connect orders quickly',
				'solucao_acel_topico_2'    => 'Reuse hospital workflows',
				'solucao_acel_topico_3'    => 'Adapt internal processes',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}
	/**
	 * Tasy.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_tasy() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Tasy',
				'solucao_hero_titulo'      => 'Connect the core of your hospital operations to the entire ecosystem',
				'solucao_hero_corpo'       => 'Integrate Tasy with laboratories, health insurers, corporate ERP systems, and AI agents to connect clinical and financial data without modifying the core hospital system.',
				'solucao_pilares_titulo'   => 'Unlock the value of Tasy data',
				'solucao_pilares_1_titulo' => 'Leverage Tasy’s standardized APIs',
				'solucao_pilares_1_desc'   => 'Use Tasy Open API to build documented, secure, and scalable integrations.',
				'solucao_pilares_2_titulo' => 'Connect TISS billing',
				'solucao_pilares_2_desc'   => 'Integrate Tasy with health insurers to automate billing processes.',
				'solucao_pilares_3_titulo' => 'Centralize hospital data',
				'solucao_pilares_3_desc'   => 'Unify clinical and financial information for analysis without modifying the main system.',
				'solucao_casos_titulo'     => 'Automate critical hospital processes',
				'solucao_casos_1_titulo'   => 'Automate TISS billing',
				'solucao_casos_1_desc'     => 'Connect Tasy with health insurers to streamline billing processes.',
				'solucao_casos_2_titulo'   => 'Synchronize lab results',
				'solucao_casos_2_desc'     => 'Integrate LIS systems with electronic health records to make results available automatically.',
				'solucao_casos_3_titulo'   => 'Reconcile financial data',
				'solucao_casos_3_desc'     => 'Connect Tasy and the corporate ERP to consolidate financial information.',
				'solucao_casos_4_titulo'   => 'Consolidate hospital networks',
				'solucao_casos_4_desc'     => 'Standardize integrations across multiple hospital facilities and systems.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make clinical data available to administrative agents without exposing the core clinical system.',
				'solucao_dif_titulo'       => 'Secure integrations for hospital data',
				'solucao_dif_corpo'        => 'Use Tasy Open API with authentication, encryption, and access controls to protect sensitive health information.',
				'solucao_dif_topico_1'     => 'Use official Tasy APIs',
				'solucao_dif_topico_2'     => 'Protect sensitive health data',
				'solucao_dif_topico_3'     => 'Control access in compliance with the LGPD',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Unify complex hospital operations',
				'solucao_plat_corpo'       => 'Create a single integration layer to connect multiple Tasy facilities and hospital systems without customizing the core clinical system.',
				'solucao_plat_topico_1'    => 'Standardize integrations across facilities',
				'solucao_plat_topico_2'    => 'Centralize hospital billing',
				'solucao_plat_topico_3'    => 'Simplify financial consolidation',
				'solucao_acel_titulo'      => 'Get started with ready-to-use hospital integrations',
				'solucao_acel_corpo'       => 'Use a structured template to connect Tasy Open API with the financial ERP and health insurers.',
				'solucao_acel_topico_1'    => 'Connect systems quickly',
				'solucao_acel_topico_2'    => 'Reuse hospital workflows',
				'solucao_acel_topico_3'    => 'Accelerate new integrations',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}
	/**
	 * MV.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_mv() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your SOUL MV',
				'solucao_hero_titulo'      => 'Connect SOUL MV to the entire digital hospital ecosystem',
				'solucao_hero_corpo'       => 'Integrate MV with laboratories, diagnostic imaging, corporate ERP, and billing systems to connect clinical, administrative, and financial processes in a single operation.',
				'solucao_pilares_titulo'   => 'Expand SOUL MV Connectivity',
				'solucao_pilares_1_titulo' => 'Integrate Clinical Systems',
				'solucao_pilares_1_desc'   => 'Connect RIS, PACS, LIS, and test portals to MV with real-time data exchange.',
				'solucao_pilares_2_titulo' => 'Reduce Hospital Claim Denials',
				'solucao_pilares_2_desc'   => 'Validate test order information before procedures are performed to prevent discrepancies.',
				'solucao_pilares_3_titulo' => 'Centralize Financial Data',
				'solucao_pilares_3_desc'   => 'Consolidate information across hospital facilities and enterprise systems.',
				'solucao_casos_titulo'     => 'Automate Essential Hospital Processes',
				'solucao_casos_1_titulo'   => 'Integrate RIS and PACS with MV',
				'solucao_casos_1_desc'     => 'Access allergy information and patient medical histories during examinations without switching systems.',
				'solucao_casos_2_titulo'   => 'Automate Hospital Billing',
				'solucao_casos_2_desc'     => 'Synchronize billing and claim denial information with health insurers.',
				'solucao_casos_3_titulo'   => 'Reconcile Finances Across Facilities',
				'solucao_casos_3_desc'     => 'Connect MV and the corporate ERP to consolidate financial results.',
				'solucao_casos_4_titulo'   => 'Automate Internal Access Management',
				'solucao_casos_4_desc'     => 'Provision access to supporting systems based on MV events.',
				'solucao_casos_5_titulo'   => 'Connect AI Agents',
				'solucao_casos_5_desc'     => 'Make clinical data available to administrative agents without exposing the core clinical system.',
				'solucao_dif_titulo'       => 'Secure Integrations for Healthcare',
				'solucao_dif_corpo'        => 'Connect MV using APIs with audit trails and security controls to protect clinical data in compliance with Brazil’s LGPD.',
				'solucao_dif_topico_1'     => 'Use MV System APIs',
				'solucao_dif_topico_2'     => 'Audit Hospital Integrations',
				'solucao_dif_topico_3'     => 'Protect Sensitive Clinical Data',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Unify Systems Across Hospital Networks',
				'solucao_plat_corpo'       => 'Centralize integrations among different HIS, ERP, and clinical systems to avoid duplicating projects at each facility.',
				'solucao_plat_topico_1'    => 'Connect Different Hospital Platforms',
				'solucao_plat_topico_2'    => 'Standardize Integrations Across Facilities',
				'solucao_plat_topico_3'    => 'Reduce Maintenance Effort',
				'solucao_acel_titulo'      => 'Get Started with Ready-to-Use Hospital Integrations',
				'solucao_acel_corpo'       => 'Use a structured template to connect MV, RIS/PACS, LIS, and financial ERP systems faster.',
				'solucao_acel_topico_1'    => 'Connect Systems Quickly',
				'solucao_acel_topico_2'    => 'Reuse Hospital Workflows',
				'solucao_acel_topico_3'    => 'Accelerate New Automations',
				'solucao_acel_topico_4'    => 'And Much More...',
			)
		);
	}
	/**
	 * VTEX.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_vtex() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your VTEX',
				'solucao_hero_titulo'      => 'Connect your e-commerce platform to your ERP in real time',
				'solucao_hero_corpo'       => 'Integrate VTEX with your ERP, WMS, and payment systems to synchronize orders, inventory, and omnichannel operations quickly and securely.',
				'solucao_pilares_titulo'   => 'Scale your connected digital operations',
				'solucao_pilares_1_titulo' => 'Synchronize orders automatically',
				'solucao_pilares_1_desc'   => 'Connect VTEX orders to your ERP in real time without manual processes.',
				'solucao_pilares_2_titulo' => 'Update omnichannel inventory',
				'solucao_pilares_2_desc'   => 'Keep physical stores, marketplaces, and digital channels synchronized.',
				'solucao_pilares_3_titulo' => 'Leverage VTEX native APIs',
				'solucao_pilares_3_desc'   => 'Use an API-first architecture to integrate catalogs, orders, and operations.',
				'solucao_casos_titulo'     => 'Automate e-commerce operations',
				'solucao_casos_1_titulo'   => 'Synchronize orders with your ERP',
				'solucao_casos_1_desc'     => 'Automatically send VTEX orders to your ERP to speed up processing.',
				'solucao_casos_2_titulo'   => 'Update inventory across channels',
				'solucao_casos_2_desc'     => 'Connect physical stores, marketplaces, and e-commerce with synchronized inventory.',
				'solucao_casos_3_titulo'   => 'Integrate payments and finance',
				'solucao_casos_3_desc'     => 'Reconcile digital transactions with internal financial systems.',
				'solucao_casos_4_titulo'   => 'Automate ship-from-store fulfillment',
				'solucao_casos_4_desc'     => 'Turn physical stores into fulfillment locations for online orders.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make e-commerce data available to AI agents to automate customer service and operations.',
				'solucao_dif_titulo'       => 'Integrations built to scale',
				'solucao_dif_corpo'        => 'Connect VTEX using official APIs with secure authentication to support high-volume digital operations.',
				'solucao_dif_topico_1'     => 'Use VTEX IO and REST APIs',
				'solucao_dif_topico_2'     => 'Authenticate with an App Token',
				'solucao_dif_topico_3'     => 'Handle sales spikes',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Unify your commerce ecosystem',
				'solucao_plat_corpo'       => 'Connect VTEX, ERP, WMS, and payment systems on a single platform to keep your operations synchronized throughout the customer journey.',
				'solucao_plat_topico_1'    => 'Centralize commerce integrations',
				'solucao_plat_topico_2'    => 'Handle operational spikes',
				'solucao_plat_topico_3'    => 'Keep systems synchronized',
				'solucao_acel_titulo'      => 'Get started with ready-made e-commerce integrations',
				'solucao_acel_corpo'       => 'Use a ready-made framework to connect VTEX to your ERP with structured order, inventory, and tax processes.',
				'solucao_acel_topico_1'    => 'Connect operations quickly',
				'solucao_acel_topico_2'    => 'Reuse commerce workflows',
				'solucao_acel_topico_3'    => 'Accelerate new integrations',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}
	/**
	 * Shopify.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_shopify() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Shopify',
				'solucao_hero_titulo'      => 'Connect your Shopify store to your ERP without relying on generic plugins',
				'solucao_hero_corpo'       => 'Integrate Shopify, your ERP, Brazilian tax systems, and WMS to automate orders, inventory, and financial operations with rules tailored to your business.',
				'solucao_pilares_titulo'   => 'Scale your connected Shopify operations',
				'solucao_pilares_1_titulo' => 'Comply with Brazilian tax regulations',
				'solucao_pilares_1_desc'   => 'Connect Shopify to Brazilian tax systems to automate electronic invoices (NF-e) and specific tax processes.',
				'solucao_pilares_2_titulo' => 'Sync inventory across multiple channels',
				'solucao_pilares_2_desc'   => 'Keep inventory up to date across Shopify, your ERP, and different sales channels.',
				'solucao_pilares_3_titulo' => 'Integrate Shopify Plus',
				'solucao_pilares_3_desc'   => 'Support advanced operations for major brands using Shopify or Shopify Plus.',
				'solucao_casos_titulo'     => 'Automate online store processes',
				'solucao_casos_1_titulo'   => 'Issue NF-e electronic invoices automatically',
				'solucao_casos_1_desc'     => 'Connect Shopify orders to the tax system to generate electronic documents.',
				'solucao_casos_2_titulo'   => 'Sync inventory across multiple channels',
				'solucao_casos_2_desc'     => 'Automatically update product availability across your ERP, Shopify, and marketplaces.',
				'solucao_casos_3_titulo'   => 'Reconcile digital payments',
				'solucao_casos_3_desc'     => 'Connect payment gateways to financial systems to streamline reconciliation.',
				'solucao_casos_4_titulo'   => 'Automate returns',
				'solucao_casos_4_desc'     => 'Integrate return processes across Shopify, your ERP, and internal operations.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make store data available to AI agents to automate customer service and operations.',
				'solucao_dif_titulo'       => 'Native integrations for Shopify',
				'solucao_dif_corpo'        => 'Connect your operations using the Shopify Admin API, GraphQL, and webhooks to securely synchronize events in real time.',
				'solucao_dif_topico_1'     => 'Use the Shopify Admin API',
				'solucao_dif_topico_2'     => 'Capture events with webhooks',
				'solucao_dif_topico_3'     => 'Connect via GraphQL',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Go beyond the limitations of Shopify apps',
				'solucao_plat_corpo'       => 'Shopify apps address generic use cases. A dedicated integration platform connects tax rules, multiple ERPs, and complex operations.',
				'solucao_plat_topico_1'    => 'Centralize business integrations',
				'solucao_plat_topico_2'    => 'Adapt rules to your business',
				'solucao_plat_topico_3'    => 'Reduce reliance on third parties',
				'solucao_acel_titulo'      => 'Start with an integrated Shopify operation',
				'solucao_acel_corpo'       => 'Use a ready-made template to connect Shopify to your ERP and automate Brazilian electronic invoicing from day one.',
				'solucao_acel_topico_1'    => 'Connect your ERP quickly',
				'solucao_acel_topico_2'    => 'Automate tax processes',
				'solucao_acel_topico_3'    => 'Accelerate new integrations',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}
	/**
	 * Magento / Adobe Commerce.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_magento() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Magento',
				'solucao_hero_titulo'      => 'Connect Magento to your enterprise tech stack without adding more extensions',
				'solucao_hero_corpo'       => 'Integrate Magento and Adobe Commerce with your ERP, PIM, and payment systems to scale your digital operations without overloading the platform\'s core with customizations.',
				'solucao_pilares_titulo'   => 'Scale Your Connected Digital Commerce Operations',
				'solucao_pilares_1_titulo' => 'Integrate Any Magento Architecture',
				'solucao_pilares_1_desc'   => 'Connect on-premises environments and Adobe Commerce Cloud through a centralized integration layer.',
				'solucao_pilares_2_titulo' => 'Synchronize Catalogs and Prices',
				'solucao_pilares_2_desc'   => 'Keep products and commercial information up to date using your PIM.',
				'solucao_pilares_3_titulo' => 'Connect Brazilian Payment Systems',
				'solucao_pilares_3_desc'   => 'Integrate multiple payment gateways into your digital storefront\'s checkout process.',
				'solucao_casos_titulo'     => 'Automate Digital Commerce Operations',
				'solucao_casos_1_titulo'   => 'Synchronize Orders with Your ERP',
				'solucao_casos_1_desc'     => 'Automatically send Magento orders to your ERP to speed up processing.',
				'solucao_casos_2_titulo'   => 'Centralize Your Catalog Through a PIM',
				'solucao_casos_2_desc'     => 'Update Magento products and prices from a single source.',
				'solucao_casos_3_titulo'   => 'Automatically Reconcile Payments',
				'solucao_casos_3_desc'     => 'Integrate payment gateways and fraud prevention systems with your financial systems to reduce discrepancies.',
				'solucao_casos_4_titulo'   => 'Automate Returns',
				'solucao_casos_4_desc'     => 'Connect return and reverse logistics processes to internal systems.',
				'solucao_casos_5_titulo'   => 'Connect AI Agents',
				'solucao_casos_5_desc'     => 'Make e-commerce data available to agents to automate customer service and operations.',
				'solucao_dif_titulo'       => 'Secure Integrations for Magento',
				'solucao_dif_corpo'        => 'Connect Magento using REST and GraphQL APIs with scope-based integration tokens to protect each access point.',
				'solucao_dif_topico_1'     => 'Use REST and GraphQL APIs',
				'solucao_dif_topico_2'     => 'Control Access by Scope',
				'solucao_dif_topico_3'     => 'Protect Enterprise Integrations',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Grow Without Relying on Extensions',
				'solucao_plat_corpo'       => 'An external integration layer reduces Magento customizations, simplifies upgrades, and connects enterprise systems with greater flexibility.',
				'solucao_plat_topico_1'    => 'Centralize External Integrations',
				'solucao_plat_topico_2'    => 'Reduce Changes to the Core',
				'solucao_plat_topico_3'    => 'Simplify Future Upgrades',
				'solucao_acel_titulo'      => 'Get Started with Integrated Commerce',
				'solucao_acel_corpo'       => 'Use a ready-made template to connect Magento or Adobe Commerce to your ERP and PIM through structured workflows.',
				'solucao_acel_topico_1'    => 'Connect Systems Quickly',
				'solucao_acel_topico_2'    => 'Reuse Commerce Integrations',
				'solucao_acel_topico_3'    => 'Accelerate New Projects',
				'solucao_acel_topico_4'    => 'And Much More...',
			)
		);
	}
	/**
	 * OnBlox (WMS/TMS).
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_onblox() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn2_texto'  => 'Discover OnBlox',
				'solucao_hero_btn2_url'    => 'https://onblox.com',
				'solucao_hero_eyebrow'     => 'for your OnBlox',
				'solucao_hero_titulo'      => 'Connect WMS and TMS to your ERP and carriers in real time',
				'solucao_hero_corpo'       => 'Integrate OnBlox with ERPs, e-commerce platforms, and tracking applications to synchronize inventory, logistics operations, and fleet management without manual processes.',
				'solucao_pilares_titulo'   => 'Connect Your Entire Logistics Operation',
				'solucao_pilares_1_titulo' => 'Synchronize Inventory Automatically',
				'solucao_pilares_1_desc'   => 'Keep inventory synchronized across your WMS, ERP, and sales channels in real time.',
				'solucao_pilares_2_titulo' => 'Integrate Fleet Management',
				'solucao_pilares_2_desc'   => 'Connect maintenance records, documents, and licenses to financial systems.',
				'solucao_pilares_3_titulo' => 'Accelerate Logistics Deployments',
				'solucao_pilares_3_desc'   => 'Reduce integration time with ready-to-use workflows designed for logistics operations.',
				'solucao_casos_titulo'     => 'Automate Critical Logistics Processes',
				'solucao_casos_1_titulo'   => 'Synchronize Inventory with Your ERP',
				'solucao_casos_1_desc'     => 'Connect OnBlox to your ERP and marketplaces to automatically update availability.',
				'solucao_casos_2_titulo'   => 'Route Orders Automatically',
				'solucao_casos_2_desc'     => 'Route orders to the most suitable distribution center.',
				'solucao_casos_3_titulo'   => 'Connect Fleet Tracking',
				'solucao_casos_3_desc'     => 'Integrate carriers and tracking applications into your logistics ecosystem.',
				'solucao_casos_4_titulo'   => 'Update Shipments in Real Time',
				'solucao_casos_4_desc'     => 'Send picking and shipping statuses directly to your ERP.',
				'solucao_casos_5_titulo'   => 'Connect AI Agents',
				'solucao_casos_5_desc'     => 'Make logistics data available to agents to automate customer service and operations.',
				'solucao_dif_titulo'       => 'Integrations Built for High-Volume Operations',
				'solucao_dif_corpo'        => 'Connect multiple data collection terminals and mobile devices to handle high data volumes in warehouse and fleet operations.',
				'solucao_dif_topico_1'     => 'Support High Operational Volumes',
				'solucao_dif_topico_2'     => 'Connect Multiple Mobile Devices',
				'solucao_dif_topico_3'     => 'Keep Data Synchronized',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Unify Logistics and Enterprise Systems',
				'solucao_plat_corpo'       => 'Connect warehouses, fleets, ERP, and financial systems on a single platform to eliminate spreadsheets and manual processes.',
				'solucao_plat_topico_1'    => 'Centralize Logistics Data',
				'solucao_plat_topico_2'    => 'Connect Operations to Financial Systems',
				'solucao_plat_topico_3'    => 'Eliminate Manual Exports',
				'solucao_acel_titulo'      => 'Get Started with Integrated Logistics',
				'solucao_acel_corpo'       => 'Use a ready-made template to connect OnBlox to your ERP and accelerate logistics process automation.',
				'solucao_acel_topico_1'    => 'Connect Your WMS Quickly',
				'solucao_acel_topico_2'    => 'Reuse Logistics Workflows',
				'solucao_acel_topico_3'    => 'Accelerate New Integrations',
				'solucao_acel_topico_4'    => 'And Much More...',
			)
		);
	}
	/**
	 * Narwal (Comex).
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_narwal() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Narwal',
				'solucao_hero_titulo'      => 'Connect international trade to your ERP, from purchase order to customs clearance',
				'solucao_hero_corpo'       => 'Integrate Narwal with your financial ERP and official foreign trade agencies to automate imports, exports, and operating costs without manual processes.',
				'solucao_pilares_titulo'   => 'Connect Your Entire International Trade Operation',
				'solucao_pilares_1_titulo' => 'Integrate International Orders',
				'solucao_pilares_1_desc'   => 'Connect international purchases and sales from Narwal directly to your enterprise ERP.',
				'solucao_pilares_2_titulo' => 'Synchronize Official Channels',
				'solucao_pilares_2_desc'   => 'Integrate Siscomex, Siscarga, Mantra, and other foreign trade systems.',
				'solucao_pilares_3_titulo' => 'Automate Import Costs',
				'solucao_pilares_3_desc'   => 'Update freight charges, customs clearance costs, and expenses directly in your financial system.',
				'solucao_casos_titulo'     => 'Automate International Trade Processes',
				'solucao_casos_1_titulo'   => 'Synchronize Import Orders',
				'solucao_casos_1_desc'     => 'Connect Narwal processes to your ERP to eliminate manual entries.',
				'solucao_casos_2_titulo'   => 'Automatically Update Costs',
				'solucao_casos_2_desc'     => 'Send freight charges and customs clearance expenses directly to your financial system.',
				'solucao_casos_3_titulo'   => 'Consolidate International Trade Operations',
				'solucao_casos_3_desc'     => 'Centralize data from different branches for strategic analysis.',
				'solucao_casos_4_titulo'   => 'Automatically Track Shipments',
				'solucao_casos_4_desc'     => 'Trigger ETD and ETA alerts in connected systems.',
				'solucao_casos_5_titulo'   => 'Connect AI Agents',
				'solucao_casos_5_desc'     => 'Make foreign trade data available to agents so they can automate administrative processes.',
				'solucao_dif_titulo'       => 'Secure Integrations for International Trade',
				'solucao_dif_corpo'        => 'Connect Narwal through dedicated APIs with audit trails for import and export stages to improve operational control.',
				'solucao_dif_topico_1'     => 'Integrate Through Dedicated APIs',
				'solucao_dif_topico_2'     => 'Audit Process Stages',
				'solucao_dif_topico_3'     => 'Protect Certified Operations',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Unify International Trade and Financial Operations',
				'solucao_plat_corpo'       => 'Connect shipments, costs, and financial entries to eliminate manual tracking between Narwal and your ERP.',
				'solucao_plat_topico_1'    => 'Centralize International Trade Data',
				'solucao_plat_topico_2'    => 'Automate Financial Entries',
				'solucao_plat_topico_3'    => 'Reduce Spreadsheet-Based Tracking',
				'solucao_acel_titulo'      => 'Get Started with Integrated International Trade',
				'solucao_acel_corpo'       => 'Use a ready-made template to connect Narwal processes to your financial ERP and accelerate your operations.',
				'solucao_acel_topico_1'    => 'Connect Processes Quickly',
				'solucao_acel_topico_2'    => 'Reuse Import Workflows',
				'solucao_acel_topico_3'    => 'Accelerate Financial Integrations',
				'solucao_acel_topico_4'    => 'And Much More...',
			)
		);
	}
	/**
	 * Neogrid.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_neogrid() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Neogrid',
				'solucao_hero_titulo'      => 'Connect your EDI network to your ERP without relying solely on prebuilt connectors',
				'solucao_hero_corpo'       => 'Integrate Neogrid’s EDI and retail visibility ecosystem with ERPs, BI tools, and enterprise systems to extend your operations beyond native connections.',
				'solucao_pilares_titulo'   => 'Get More Value from Your Neogrid Network',
				'solucao_pilares_1_titulo' => 'Connect Any Enterprise ERP',
				'solucao_pilares_1_desc'   => 'Integrate Neogrid with ERPs beyond the native connectors already available on the market.',
				'solucao_pilares_2_titulo' => 'Synchronize Business Data',
				'solucao_pilares_2_desc'   => 'Connect orders, electronic tax invoices, and retail information to your internal ERP.',
				'solucao_pilares_3_titulo' => 'Centralize Network Data',
				'solucao_pilares_3_desc'   => 'Consolidate sales and inventory information from multiple business partners.',
				'solucao_casos_titulo'     => 'Automate Supply Chain Processes',
				'solucao_casos_1_titulo'   => 'Automatically Translate EDI Orders',
				'solucao_casos_1_desc'     => 'Convert orders received through Neogrid into the format required by your internal ERP.',
				'solucao_casos_2_titulo'   => 'Connect Data to Enterprise BI',
				'solucao_casos_2_desc'     => 'Send retail and distribution information for strategic analysis.',
				'solucao_casos_3_titulo'   => 'Integrate Tax Invoices with Finance',
				'solucao_casos_3_desc'     => 'Connect tax documents exchanged through Neogrid to financial systems.',
				'solucao_casos_4_titulo'   => 'Monitor Stockouts and Inventory',
				'solucao_casos_4_desc'     => 'Consolidate business metrics for sales and operations teams.',
				'solucao_casos_5_titulo'   => 'Connect AI Agents',
				'solucao_casos_5_desc'     => 'Make commercial and retail data available to agents to automate customer service and analytics.',
				'solucao_dif_titulo'       => 'Translate EDI Securely',
				'solucao_dif_corpo'        => 'Connect Neogrid APIs and EDI formats with message translation to ensure communication between different systems.',
				'solucao_dif_topico_1'     => 'Integrate Neogrid APIs and EDI',
				'solucao_dif_topico_2'     => 'Automatically Translate Formats',
				'solucao_dif_topico_3'     => 'Connect Different ERP Systems',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Connect Beyond Your Primary ERP',
				'solucao_plat_corpo'       => 'Expand the Neogrid ecosystem by connecting EDI and visibility data to new systems without limiting operations to existing connectors.',
				'solucao_plat_topico_1'    => 'Centralize Supply Chain Data',
				'solucao_plat_topico_2'    => 'Connect Additional Systems',
				'solucao_plat_topico_3'    => 'Expand Existing Integrations',
				'solucao_acel_titulo'      => 'Get Started with Connected Business Data',
				'solucao_acel_corpo'       => 'Use a ready-made template to connect Neogrid to ERP and BI systems through structured business data flows.',
				'solucao_acel_topico_1'    => 'Connect EDI Quickly',
				'solucao_acel_topico_2'    => 'Reuse Business Data Flows',
				'solucao_acel_topico_3'    => 'Accelerate New Integrations',
				'solucao_acel_topico_4'    => 'And Much More...',
			)
		);
	}
	/**
	 * Target Sistemas (ERP de Distribuição).
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_target_sistemas() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Target',
				'solucao_hero_titulo'      => 'Connect your distribution ERP to manufacturers, customers, and finance',
				'solucao_hero_corpo'       => 'Integrate Target ERP with manufacturing partners, sales teams, banks, and logistics systems to automate distribution operations at scale.',
				'solucao_pilares_titulo'   => 'Scale Your Connected Distribution Operations',
				'solucao_pilares_1_titulo' => 'Connect Distribution Workflows',
				'solucao_pilares_1_desc'   => 'Integrate wholesale tax, logistics, and sales processes with your enterprise ecosystem.',
				'solucao_pilares_2_titulo' => 'Automate EDI Integrations',
				'solucao_pilares_2_desc'   => 'Connect manufacturing suppliers to Target through automated data exchange.',
				'solucao_pilares_3_titulo' => 'Synchronize Your Sales Force',
				'solucao_pilares_3_desc'   => 'Keep mobile sales orders updated in the ERP in real time.',
				'solucao_casos_titulo'     => 'Automate Distribution Processes',
				'solucao_casos_1_titulo'   => 'Connect EDI with Manufacturers',
				'solucao_casos_1_desc'     => 'Automate sell-out data exchange with partner suppliers.',
				'solucao_casos_2_titulo'   => 'Synchronize Mobile Orders',
				'solucao_casos_2_desc'     => 'Send orders from the sales force directly to Target ERP.',
				'solucao_casos_3_titulo'   => 'Reconcile Financial Operations',
				'solucao_casos_3_desc'     => 'Integrate banks and financial processes across multiple companies.',
				'solucao_casos_4_titulo'   => 'Connect Logistics to Your ERP',
				'solucao_casos_4_desc'     => 'Integrate WMS and route planning systems to manage delivery operations.',
				'solucao_casos_5_titulo'   => 'Connect AI Agents',
				'solucao_casos_5_desc'     => 'Make distribution data available to agents to automate customer service and analytics.',
				'solucao_dif_titulo'       => 'Integrations Built for Distribution at Scale',
				'solucao_dif_corpo'        => 'Connect high-transaction-volume operations while maintaining performance across multiple branches, SKUs, and simultaneous integrations.',
				'solucao_dif_topico_1'     => 'Support High Data Volumes',
				'solucao_dif_topico_2'     => 'Connect Multiple Branches',
				'solucao_dif_topico_3'     => 'Scale Sales Operations',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Unify Distribution Connections',
				'solucao_plat_corpo'       => 'Centralize EDI integrations, sales force applications, and logistics systems to reduce the effort required to connect with new partners.',
				'solucao_plat_topico_1'    => 'Centralize Manufacturer Integrations',
				'solucao_plat_topico_2'    => 'Accelerate Supplier Onboarding',
				'solucao_plat_topico_3'    => 'Reduce Repetitive Projects',
				'solucao_acel_titulo'      => 'Get Started with Connected Distribution',
				'solucao_acel_corpo'       => 'Use a ready-made template to connect Target ERP with manufacturing partners and sales force applications.',
				'solucao_acel_topico_1'    => 'Connect Suppliers Quickly',
				'solucao_acel_topico_2'    => 'Reuse EDI Workflows',
				'solucao_acel_topico_3'    => 'Accelerate New Partner Onboarding',
				'solucao_acel_topico_4'    => 'And Much More...',
			)
		);
	}
	/**
	 * SAP Business One.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_sap_business_one() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your SAP B1',
				'solucao_hero_titulo'      => 'Connect SAP Business One Without Requiring a Dedicated SAP Team',
				'solucao_hero_corpo'       => 'Integrate SAP B1 with e-commerce, CRM, and tax systems to grow your operation with an integration layer built for growing companies.',
				'solucao_pilares_titulo'   => 'Scale Your Connected SAP Business One',
				'solucao_pilares_1_titulo' => 'Use SAP B1 Native APIs',
				'solucao_pilares_1_desc'   => 'Connect systems through the official Service Layer REST and DI API.',
				'solucao_pilares_2_titulo' => 'Simplify Operations Without a Dedicated SAP Team',
				'solucao_pilares_2_desc'   => 'Automate SAP B1 processes without relying on dedicated specialists.',
				'solucao_pilares_3_titulo' => 'Reuse SAP Integrations',
				'solucao_pilares_3_desc'   => 'Adapt components already used in S/4HANA projects for B1.',
				'solucao_casos_titulo'     => 'Automate SAP Business One Processes',
				'solucao_casos_1_titulo'   => 'Integrate E-Commerce Orders',
				'solucao_casos_1_desc'     => 'Send digital orders to SAP B1 without manual entries.',
				'solucao_casos_2_titulo'   => 'Automate Tax Processes',
				'solucao_casos_2_desc'     => 'Connect Brazilian tax issuance to SAP Business One.',
				'solucao_casos_3_titulo'   => 'Consolidate Multi-Branch Inventory',
				'solucao_casos_3_desc'     => 'Centralize inventory information across different units.',
				'solucao_casos_4_titulo'   => 'Connect CRM to ERP',
				'solucao_casos_4_desc'     => 'Sync sales across Salesforce, HubSpot, and SAP B1.',
				'solucao_casos_5_titulo'   => 'Connect AI Agents',
				'solucao_casos_5_desc'     => 'Make SAP B1 data available to agents so they can automate service and analysis.',
				'solucao_dif_titulo'       => 'Native Integrations for SAP B1',
				'solucao_dif_corpo'        => 'Use the SAP Business One Service Layer REST/OData with secure authentication to connect corporate applications.',
				'solucao_dif_topico_1'     => 'Use the Official Service Layer',
				'solucao_dif_topico_2'     => 'Connect via REST and OData',
				'solucao_dif_topico_3'     => 'Protect Authenticated Sessions',
				'solucao_plat_eyebrow'     => 'Unified platform',
				'solucao_plat_titulo'      => 'Prepare Your SAP to Grow',
				'solucao_plat_corpo'       => 'Keep the same integration layer as you evolve from SAP Business One to S/4HANA or operate different versions simultaneously.',
				'solucao_plat_topico_1'    => 'Reuse SAP Integrations',
				'solucao_plat_topico_2'    => 'Avoid Future Rebuilds',
				'solucao_plat_topico_3'    => 'Standardize Corporate Architectures',
				'solucao_acel_titulo'      => 'Start with Connected SAP Business One',
				'solucao_acel_corpo'       => 'Use a ready-made model to integrate SAP B1 with e-commerce, CRM, and tax systems using structured flows.',
				'solucao_acel_topico_1'    => 'Connect Systems Quickly',
				'solucao_acel_topico_2'    => 'Reuse SAP Integrations',
				'solucao_acel_topico_3'    => 'Accelerate New Projects',
				'solucao_acel_topico_4'    => 'And much more...',
				'solucao_hero_btn1_texto'  => 'Schedule a demo',
				'solucao_hero_btn2_texto'  => 'Explore Our Solution',
				'solucao_casos_cta_texto'  => 'Schedule a demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_dif_eyebrow'      => 'Technical advantage',
				'solucao_acel_btn_texto'   => 'Get Started Now',
			)
		);
	}
	/**
	 * SAP ECC.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_sap_ecc() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your SAP ECC',
				'solucao_hero_titulo'      => 'Connect your SAP ECC to the cloud without waiting for the S/4HANA migration',
				'solucao_hero_corpo'       => 'Modernize SAP ECC 6.0 connectivity by integrating SaaS systems, e-commerce, and enterprise applications without replacing your current ERP.',
				'solucao_pilares_titulo'   => 'Modernize Your SAP ECC in Production',
				'solucao_pilares_1_titulo' => 'Leverage Native SAP Integrations',
				'solucao_pilares_1_desc'   => 'Connect ECC using RFC, BAPI, and IDoc without changing existing processes.',
				'solucao_pilares_2_titulo' => 'Protect Your Legacy Environment',
				'solucao_pilares_2_desc'   => 'Connect external systems without exposing on-premises ECC to the internet.',
				'solucao_pilares_3_titulo' => 'Connect Modern Applications',
				'solucao_pilares_3_desc'   => 'Integrate Salesforce, e-commerce, and SaaS while ECC continues to operate.',
				'solucao_casos_titulo'     => 'Connect SAP ECC Processes',
				'solucao_casos_1_titulo'   => 'Sync Digital Orders',
				'solucao_casos_1_desc'     => 'Integrate e-commerce with ECC to automate order entry.',
				'solucao_casos_2_titulo'   => 'Connect ECC to CRM',
				'solucao_casos_2_desc'     => 'Synchronize sales data across Salesforce, CRM, and ERP.',
				'solucao_casos_3_titulo'   => 'Migrate Without Disrupting Operations',
				'solucao_casos_3_desc'     => 'Run parallel scenarios between ECC and S/4HANA during the transition.',
				'solucao_casos_4_titulo'   => 'Make ECC Data Available',
				'solucao_casos_4_desc'     => 'Expose legacy information as modern APIs for applications.',
				'solucao_casos_5_titulo'   => 'Connect AI Agents',
				'solucao_casos_5_desc'     => 'Make ECC data available to AI agents without exposing the system core.',
				'solucao_dif_titulo'       => 'Secure Connectivity for SAP ECC',
				'solucao_dif_corpo'        => 'Use RFC, BAPI, and IDoc with a secure Runtime to integrate ECC without exposing legacy environments to the internet.',
				'solucao_dif_topico_1'     => 'Use Native SAP Protocols',
				'solucao_dif_topico_2'     => 'Protect On-Premises Connections',
				'solucao_dif_topico_3'     => 'Prevent External Exposure',
				'solucao_plat_eyebrow'     => 'Single platform',
				'solucao_plat_titulo'      => 'Modernize Before S/4HANA',
				'solucao_plat_corpo'       => 'The same platform that connects your future S/4HANA also connects your current ECC, enabling continuous evolution without rebuilding integrations.',
				'solucao_plat_topico_1'    => 'Connect ECC Today',
				'solucao_plat_topico_2'    => 'Prepare for Future Migration',
				'solucao_plat_topico_3'    => 'Reuse Existing Integrations',
				'solucao_acel_titulo'      => 'Get Started with Connected SAP ECC',
				'solucao_acel_corpo'       => 'Use a ready-made model to connect ECC to modern SaaS systems such as Salesforce and e-commerce.',
				'solucao_acel_topico_1'    => 'Connect SaaS Quickly',
				'solucao_acel_topico_2'    => 'Reuse SAP Patterns',
				'solucao_acel_topico_3'    => 'Accelerate Modernization',
				'solucao_acel_topico_4'    => 'And Much More...',
				'solucao_hero_btn1_texto'  => 'Schedule a Demo',
				'solucao_hero_btn2_texto'  => 'Explore Our Solution',
				'solucao_casos_cta_texto'  => 'Schedule a Demo',
				'solucao_selos_titulo'     => 'We Lead the Market in Compliance and Security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_dif_eyebrow'      => 'Technical advantage',
				'solucao_acel_btn_texto'   => 'Get Started',
			)
		);
	}
	/**
	 * Oracle NetSuite.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_oracle_netsuite() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your NetSuite',
				'solucao_hero_titulo'      => 'Connect NetSuite to your stack without relying solely on SuiteScript',
				'solucao_hero_corpo'       => 'Integrate NetSuite with e-commerce, CRM, and financial systems to scale global operations without creating customizations for each integration.',
				'solucao_pilares_titulo'   => 'Scale Your Connected NetSuite',
				'solucao_pilares_1_titulo' => 'Use Native NetSuite APIs',
				'solucao_pilares_1_desc'   => 'Connect systems using official SuiteTalk REST/SOAP APIs and RESTlets.',
				'solucao_pilares_2_titulo' => 'Simplify Global Operations',
				'solucao_pilares_2_desc'   => 'Integrate multi-subsidiary environments using a centralized architecture.',
				'solucao_pilares_3_titulo' => 'Reduce SuiteScript Customizations',
				'solucao_pilares_3_desc'   => 'Avoid developing custom code for every new integration.',
				'solucao_casos_titulo'     => 'Automate NetSuite Processes',
				'solucao_casos_1_titulo'   => 'Sync Digital Orders',
				'solucao_casos_1_desc'     => 'Connect e-commerce to NetSuite to automate order processing.',
				'solucao_casos_2_titulo'   => 'Consolidate Global Finance',
				'solucao_casos_2_desc'     => 'Centralize financial data across subsidiaries in NetSuite OneWorld.',
				'solucao_casos_3_titulo'   => 'Connect CRM to Finance',
				'solucao_casos_3_desc'     => 'Connect Salesforce and HubSpot to NetSuite financial processes.',
				'solucao_casos_4_titulo'   => 'Automate Revenue Recognition',
				'solucao_casos_4_desc'     => 'Automatically integrate commercial events with financial processes.',
				'solucao_casos_5_titulo'   => 'Connect AI Agents',
				'solucao_casos_5_desc'     => 'Make NetSuite data available to AI agents without exposing the core.',
				'solucao_dif_titulo'       => 'Secure Integrations for NetSuite',
				'solucao_dif_corpo'        => 'Connect NetSuite using Token-Based Authentication and OAuth 2.0 to protect corporate access.',
				'solucao_dif_topico_1'     => 'Use TBA and OAuth 2.0',
				'solucao_dif_topico_2'     => 'Protect Corporate Access',
				'solucao_dif_topico_3'     => 'Integrate Official APIs',
				'solucao_plat_eyebrow'     => 'Single platform',
				'solucao_plat_titulo'      => 'Scale Multi-Subsidiary Operations',
				'solucao_plat_corpo'       => 'Centralize NetSuite OneWorld integrations to replicate processes across new subsidiaries without rebuilding customizations.',
				'solucao_plat_topico_1'    => 'Replicate Global Integrations',
				'solucao_plat_topico_2'    => 'Standardize Financial Processes',
				'solucao_plat_topico_3'    => 'Reduce Custom Development',
				'solucao_acel_titulo'      => 'Get Started with Integrated NetSuite',
				'solucao_acel_corpo'       => 'Use a ready-made model to connect NetSuite OneWorld to e-commerce and CRM across multi-subsidiary operations.',
				'solucao_acel_topico_1'    => 'Connect Operations Quickly',
				'solucao_acel_topico_2'    => 'Reuse Global Flows',
				'solucao_acel_topico_3'    => 'Accelerate New Business Units',
				'solucao_acel_topico_4'    => 'And Much More...',
				'solucao_hero_btn1_texto'  => 'Schedule a Demo',
				'solucao_hero_btn2_texto'  => 'Explore Our Solution',
				'solucao_casos_cta_texto'  => 'Schedule a Demo',
				'solucao_selos_titulo'     => 'We Lead the Market in Compliance and Security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_dif_eyebrow'      => 'Technical advantage',
				'solucao_acel_btn_texto'   => 'Get Started',
			)
		);
	}

	/**
	 * Gemini.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_gemini() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a demo',
				'solucao_hero_btn2_texto'  => 'Explore our solution',
				'solucao_casos_1_desc'     => 'Enable natural-language queries about orders, inventory, customers, and other operational data.',
				'solucao_casos_2_desc'     => 'Interpret contracts, reports, proposals, and other documents to accelerate analysis and workflows.',
				'solucao_casos_3_desc'     => 'Combine customer history, orders, and support information to deliver more comprehensive responses.',
				'solucao_casos_4_desc'     => 'Interpret messages and documents to identify requests and automatically route them to the appropriate workflow.',
				'solucao_casos_5_desc'     => 'Combine data from different systems to summarize scenarios and support decisions with up-to-date information.',
				'solucao_casos_cta_texto'  => 'Schedule a demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_dif_eyebrow'      => 'TECHNICAL ADVANTAGE',
				'solucao_acel_btn_texto'   => 'Get started',
				'solucao_faq_titulo'       => 'Frequently asked questions',
				'solucao_hero_eyebrow'     => 'integrate your Gemini',
				'solucao_hero_titulo'      => 'Connect Gemini to your company\'s systems',
				'solucao_hero_corpo'       => 'Integrate Gemini with ERP, CRM, documents, and enterprise applications to retrieve information, analyze data, and turn responses into actions within business processes.',
				'solucao_pilares_titulo'   => 'Make Gemini part of your operations',
				'solucao_pilares_1_titulo' => 'Connect Gemini to your data',
				'solucao_pilares_1_desc'   => 'Feed the model information from enterprise systems and generate responses grounded in real operational context.',
				'solucao_pilares_2_titulo' => 'Orchestrate multiple applications',
				'solucao_pilares_2_desc'   => 'Combine Gemini with ERP, CRM, databases, and other applications in automated workflows.',
				'solucao_pilares_3_titulo' => 'Query systems using natural language',
				'solucao_pilares_3_desc'   => 'Enable teams to find customer, order, and operational information without navigating multiple systems.',
				'solucao_casos_titulo'     => 'Apply Gemini to business processes',
				'solucao_casos_1_titulo'   => 'Query ERP data with AI',
				'solucao_casos_2_titulo'   => 'Analyze documents automatically',
				'solucao_casos_3_titulo'   => 'Automate customer service',
				'solucao_casos_4_titulo'   => 'Classify requests',
				'solucao_casos_5_titulo'   => 'Generate operational analyses',
				'solucao_diagrama_titulo'  => 'A new way to connect AI to your systems',
				'solucao_int_eyebrow'      => 'integrations',
				'solucao_int_titulo'       => 'Integrate all your systems with Gemini',
				'solucao_int_subtitulo'    => 'Thousands of ready-to-use integrations',
				'solucao_dif_titulo'       => 'Integrate AI while maintaining control over your data',
				'solucao_dif_corpo'        => 'Connect Gemini to enterprise systems while controlling data, access, and actions to scale AI without compromising governance.',
				'solucao_dif_topico_1'     => 'Control which data reaches the models',
				'solucao_dif_topico_2'     => 'Protect data in transit and at rest',
				'solucao_dif_topico_3'     => 'Apply rules before executing actions',
				'solucao_plat_eyebrow'     => 'UNIFIED PLATFORM',
				'solucao_plat_titulo'      => 'Centralize AI and integrations on one platform',
				'solucao_plat_corpo'       => 'Avoid creating isolated connections for each use case. Centralize Gemini, systems, and processes to scale new agents using the same architecture.',
				'solucao_plat_topico_1'    => 'Connect Gemini to multiple systems',
				'solucao_plat_topico_2'    => 'Reuse connections across new agents',
				'solucao_plat_topico_3'    => 'Orchestrate AI within workflows',
				'solucao_acel_eyebrow'     => 'MCP server',
				'solucao_acel_titulo'      => 'Give Gemini tools without developing APIs',
				'solucao_acel_corpo'       => 'Turn enterprise processes into tools for Gemini, specifying exactly which information it can access and which actions it can perform.',
				'solucao_acel_topico_1'    => 'Turn processes into AI tools',
				'solucao_acel_topico_2'    => 'Control inputs, outputs, and information',
				'solucao_acel_topico_3'    => 'Make everything available through the MCP Server',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Microsoft Azure.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_microsoft_azure() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a demo',
				'solucao_hero_btn2_texto'  => 'Learn about our solution',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_acel_btn_texto'   => 'Get started',
				'solucao_hero_eyebrow'     => 'for your Azure',
				'solucao_hero_titulo'      => 'Accelerate Azure adoption while keeping your core connected',
				'solucao_hero_corpo'       => 'Integrate Azure services, SAP, Salesforce, and legacy systems on a single platform to evolve your cloud architecture without disrupting existing operations.',
				'solucao_pilares_titulo'   => 'Scale your Microsoft architecture',
				'solucao_pilares_1_titulo' => 'Connect Azure services natively',
				'solucao_pilares_1_desc'   => 'Use ready-made connectors for Azure data and messaging.',
				'solucao_pilares_2_titulo' => 'Accelerate real-time events',
				'solucao_pilares_2_desc'   => 'Adopt event-driven architectures without rebuilding integrations.',
				'solucao_pilares_3_titulo' => 'Integrate the Microsoft ecosystem',
				'solucao_pilares_3_desc'   => 'Connect Azure, Dynamics 365, Teams, and Azure AD.',
				'solucao_casos_titulo'     => 'Automate Azure-connected processes',
				'solucao_casos_1_titulo'   => 'Capture events in real time',
				'solucao_casos_1_desc'     => 'Send business events to analytics using Event Hubs.',
				'solucao_casos_2_titulo'   => 'Decouple systems with queues',
				'solucao_casos_2_desc'     => 'Use Service Bus to connect legacy systems and new services.',
				'solucao_casos_3_titulo'   => 'Store data with low latency',
				'solucao_casos_3_desc'     => 'Use Cosmos DB for high-performance global scenarios.',
				'solucao_casos_4_titulo'   => 'Automate enterprise file processing',
				'solucao_casos_4_desc'     => 'Process documents using Blob Storage and Data Lake.',
				'solucao_casos_5_titulo'   => 'Centralize secrets management',
				'solucao_casos_5_desc'     => 'Protect integration credentials with Azure Key Vault.',
				'solucao_casos_cta_texto'  => 'Talk to a specialist',
				'solucao_dif_titulo'       => 'Azure integrations with native security',
				'solucao_dif_corpo'        => 'Connect Azure services using OAuth 2.0, Azure AD, and Key Vault to control access and protect credentials across all workflows.',
				'solucao_dif_topico_1'     => 'Authenticate with Azure AD',
				'solucao_dif_topico_2'     => 'Protect secrets with Key Vault',
				'solucao_dif_topico_3'     => 'Manage access centrally',
				'solucao_plat_eyebrow'     => 'UNIFIED PLATFORM',
				'solucao_plat_titulo'      => 'Connect the entire Microsoft ecosystem',
				'solucao_plat_corpo'       => 'Centralize integrations across Azure, Microsoft applications, and enterprise systems to accelerate new initiatives without added complexity.',
				'solucao_plat_topico_1'    => 'Integrate data and applications',
				'solucao_plat_topico_2'    => 'Reuse existing pipelines',
				'solucao_plat_topico_3'    => 'Evolve your architecture gradually',
				'solucao_acel_titulo'      => 'Start with structured Azure events',
				'solucao_acel_corpo'       => 'Use a ready-made template to connect business events to Event Hubs and Service Bus, accelerating your event-driven architecture.',
				'solucao_acel_topico_1'    => 'Configure events quickly',
				'solucao_acel_topico_2'    => 'Reduce custom development',
				'solucao_acel_topico_3'    => 'Accelerate cloud adoption',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Databricks.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_databricks() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Databricks',
				'solucao_hero_titulo'      => 'Bring AI-ready operational data into Databricks',
				'solucao_hero_corpo'       => 'Connect ERP, CRM, and business systems to the Databricks Lakehouse to train models with up-to-date data and turn predictions into actions.',
				'solucao_pilares_titulo'   => 'Prepare data for advanced intelligence',
				'solucao_pilares_1_titulo' => 'Continuously ingest data',
				'solucao_pilares_1_desc'   => 'Connect operational systems to Databricks in real time.',
				'solucao_pilares_2_titulo' => 'Power AI models',
				'solucao_pilares_2_desc'   => 'Provide up-to-date data for machine learning and intelligent agents.',
				'solucao_pilares_3_titulo' => 'Turn predictions into actions',
				'solucao_pilares_3_desc'   => 'Automatically send analytical results back to ERP and CRM.',
				'solucao_casos_titulo'     => 'Apply intelligence with connected data',
				'solucao_casos_1_titulo'   => 'Train predictive models',
				'solucao_casos_1_desc'     => 'Use ERP and CRM data to predict churn, demand, and risk.',
				'solucao_casos_2_titulo'   => 'Give AI agents context',
				'solucao_casos_2_desc'     => 'Provide intelligent agents with up-to-date enterprise information.',
				'solucao_casos_3_titulo'   => 'Send scores to systems',
				'solucao_casos_3_desc'     => 'Send model results back to support operational decisions.',
				'solucao_casos_4_titulo'   => 'Consolidate analytical data',
				'solucao_casos_4_desc'     => 'Unify multiple sources for advanced enterprise analytics.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make corporate data available to AI agents without exposing the core of the systems.',
				'solucao_dif_titulo'       => 'Securely prepare data for AI',
				'solucao_dif_corpo'        => 'Connect to Databricks through APIs and Delta Sharing while maintaining secure authentication, governance, and protection of sensitive data used by models.',
				'solucao_dif_topico_1'     => 'Use official Databricks APIs',
				'solucao_dif_topico_2'     => 'Protect sensitive data',
				'solucao_dif_topico_3'     => 'Control access with tokens',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Connect data and decisions on one platform',
				'solucao_plat_corpo'       => 'Centralize connections among operational systems, Databricks, and business applications to close the loop between data and actions.',
				'solucao_plat_topico_1'    => 'Integrate enterprise data',
				'solucao_plat_topico_2'    => 'Reuse existing pipelines',
				'solucao_plat_topico_3'    => 'Apply AI to processes',
				'solucao_acel_titulo'      => 'Start with structured AI workflows',
				'solucao_acel_corpo'       => 'Use a ready-made template to send data to Databricks, generate analytical results, and send actions back to enterprise systems.',
				'solucao_acel_topico_1'    => 'Connect data quickly',
				'solucao_acel_topico_2'    => 'Accelerate model training',
				'solucao_acel_topico_3'    => 'Automate intelligent actions',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Snowflake.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_snowflake() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Snowflake',
				'solucao_hero_titulo'      => 'Feed Snowflake with real-time operational data',
				'solucao_hero_corpo'       => 'Connect ERP, CRM, and e-commerce systems to Snowflake to eliminate reliance on nightly batch loads and accelerate decision-making with up-to-date data.',
				'solucao_pilares_titulo'   => 'Turn data into faster decisions',
				'solucao_pilares_1_titulo' => 'Ingest data in real time',
				'solucao_pilares_1_desc'   => 'Continuously connect operational systems to Snowflake.',
				'solucao_pilares_2_titulo' => 'Move beyond batch limitations',
				'solucao_pilares_2_desc'   => 'Reduce reliance on nightly batch loads for critical data.',
				'solucao_pilares_3_titulo' => 'Unify multiple sources',
				'solucao_pilares_3_desc'   => 'Consolidate ERP, CRM, and e-commerce data in a single environment.',
				'solucao_casos_titulo'     => 'Automate data flows with Snowflake',
				'solucao_casos_1_titulo'   => 'Send transactions to Snowflake',
				'solucao_casos_1_desc'     => 'Ingest orders and business data in real time.',
				'solucao_casos_2_titulo'   => 'Consolidate enterprise systems',
				'solucao_casos_2_desc'     => 'Unify SAP, Salesforce, and e-commerce data in a single data warehouse.',
				'solucao_casos_3_titulo'   => 'Power AI and BI',
				'solucao_casos_3_desc'     => 'Provide up-to-date data for analytical models.',
				'solucao_casos_4_titulo'   => 'Run reverse ETL',
				'solucao_casos_4_desc'     => 'Send Snowflake insights back to operational systems.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make structured Snowflake data available to machine learning models and AI agents that automate operational decisions.',
				'solucao_dif_titulo'       => 'Secure integrations for enterprise data',
				'solucao_dif_corpo'        => 'Connect Snowflake using key-pair authentication or OAuth while maintaining data governance and protecting sensitive information.',
				'solucao_dif_topico_1'     => 'Use secure authentication',
				'solucao_dif_topico_2'     => 'Protect sensitive data',
				'solucao_dif_topico_3'     => 'Apply governance controls',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Connect your entire data architecture',
				'solucao_plat_corpo'       => 'Centralize integrations between operational systems and Snowflake without creating isolated pipelines for each data source.',
				'solucao_plat_topico_1'    => 'Integrate multiple sources',
				'solucao_plat_topico_2'    => 'Reuse existing pipelines',
				'solucao_plat_topico_3'    => 'Simplify your data architecture',
				'solucao_acel_titulo'      => 'Start with connected data',
				'solucao_acel_corpo'       => 'Use a ready-made template to bring ERP, CRM, and e-commerce data into Snowflake in real time.',
				'solucao_acel_topico_1'    => 'Connect sources quickly',
				'solucao_acel_topico_2'    => 'Reduce manual projects',
				'solucao_acel_topico_3'    => 'Accelerate enterprise analytics',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Microsoft Teams.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_microsoft_teams() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Microsoft Teams',
				'solucao_hero_titulo'      => 'Turn Microsoft Teams into an action hub for business processes',
				'solucao_hero_corpo'       => 'Connect approvals, notifications, and AI agents to internal systems to accelerate decisions without relying on email or manual processes.',
				'solucao_pilares_titulo'   => 'Bring processes to where your teams work',
				'solucao_pilares_1_titulo' => 'Approve processes in Teams',
				'solucao_pilares_1_desc'   => 'Execute approvals directly through Adaptive Cards.',
				'solucao_pilares_2_titulo' => 'Interact with internal systems',
				'solucao_pilares_2_desc'   => 'Enable bots to query corporate data from Teams.',
				'solucao_pilares_3_titulo' => 'Reduce manual handoffs',
				'solucao_pilares_3_desc'   => 'Replace emails with automated actions.',
				'solucao_casos_titulo'     => 'Automate processes within Teams',
				'solucao_casos_1_titulo'   => 'Approve requests in Teams',
				'solucao_casos_1_desc'     => 'Send purchase or vacation approvals to the ERP.',
				'solucao_casos_2_titulo'   => 'Automatically alert teams to incidents',
				'solucao_casos_2_desc'     => 'Notify teams about ServiceNow or Freshservice events.',
				'solucao_casos_3_titulo'   => 'Query systems with AI',
				'solucao_casos_3_desc'     => 'Enable bots to query inventory and orders.',
				'solucao_casos_4_titulo'   => 'Monitor critical events',
				'solucao_casos_4_desc'     => 'Trigger SLA alerts and notifications for important operations.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make corporate data available to AI agents via Teams using governed APIs and MCP servers.',
				'solucao_dif_titulo'       => 'Secure integrations with Microsoft Teams',
				'solucao_dif_corpo'        => 'Connect Teams through Microsoft Graph API and Bot Framework using Azure AD authentication with team- and channel-level controls.',
				'solucao_dif_topico_1'     => 'Use Microsoft Graph API',
				'solucao_dif_topico_2'     => 'Authenticate with Azure AD',
				'solucao_dif_topico_3'     => 'Control access by channel',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Connect communication and operations',
				'solucao_plat_corpo'       => 'Centralize business events on a single platform to bring teams closer to corporate systems.',
				'solucao_plat_topico_1'    => 'Integrate internal systems',
				'solucao_plat_topico_2'    => 'Centralize operational notifications',
				'solucao_plat_topico_3'    => 'Automate actions in Teams',
				'solucao_acel_titulo'      => 'Get started with connected processes',
				'solucao_acel_corpo'       => 'Use a ready-made model to turn corporate processes into approvals and notifications within Teams.',
				'solucao_acel_topico_1'    => 'Configure workflows quickly',
				'solucao_acel_topico_2'    => 'Reuse approved templates',
				'solucao_acel_topico_3'    => 'Accelerate operational decisions',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Propz.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_propz() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Propz',
				'solucao_hero_titulo'      => 'Connect Propz intelligence to your company data',
				'solucao_hero_corpo'       => 'Integrate POS, e-commerce, and ERP data to power retail personalization with up-to-date information and activate offers on the right channel.',
				'solucao_pilares_titulo'   => 'Turn data into personalized experiences',
				'solucao_pilares_1_titulo' => 'Feed data in real time',
				'solucao_pilares_1_desc'   => 'Connect POS, e-commerce, and ERP sales data to Propz.',
				'solucao_pilares_2_titulo' => 'Activate offers automatically',
				'solucao_pilares_2_desc'   => 'Send personalized campaigns to digital channels.',
				'solucao_pilares_3_titulo' => 'Centralize purchase history',
				'solucao_pilares_3_desc'   => 'Unify multichannel data to better understand consumers.',
				'solucao_casos_titulo'     => 'Automate personalization processes',
				'solucao_casos_1_titulo'   => 'Send sales data to Propz',
				'solucao_casos_1_desc'     => 'Update consumer intelligence with sales data.',
				'solucao_casos_2_titulo'   => 'Distribute personalized offers',
				'solucao_casos_2_desc'     => 'Activate Propz campaigns across apps, SMS, and email.',
				'solucao_casos_3_titulo'   => 'Consolidate multichannel purchases',
				'solucao_casos_3_desc'     => 'Unify purchase history for customer segmentation.',
				'solucao_casos_4_titulo'   => 'Measure campaign results',
				'solucao_casos_4_desc'     => 'Send campaign data back to the CRM and ERP.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make consumer data available to AI agents using governed APIs and MCP servers.',
				'solucao_dif_titulo'       => 'Secure integrations for customer data',
				'solucao_dif_corpo'        => 'Connect Propz via REST API with data governance and controls aligned with LGPD requirements.',
				'solucao_dif_topico_1'     => 'Protect consumer data',
				'solucao_dif_topico_2'     => 'Control access by integration',
				'solucao_dif_topico_3'     => 'Govern data in compliance with the LGPD',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Connect data and personalization',
				'solucao_plat_corpo'       => 'Centralize data flows between Propz, digital channels, and internal systems without manual processes.',
				'solucao_plat_topico_1'    => 'Integrate activation channels',
				'solucao_plat_topico_2'    => 'Centralize commercial data',
				'solucao_plat_topico_3'    => 'Automate personalized customer journeys',
				'solucao_acel_titulo'      => 'Get started with personalized retail',
				'solucao_acel_corpo'       => 'Use a ready-made model to connect sales, Propz, and activation channels in a complete workflow.',
				'solucao_acel_topico_1'    => 'Connect data quickly',
				'solucao_acel_topico_2'    => 'Reuse campaign workflows',
				'solucao_acel_topico_3'    => 'Accelerate commercial personalization',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Onclick ERP.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_onclick_erp() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Onclick',
				'solucao_hero_titulo'      => 'Connect the Onclick ERP to e-commerce, manufacturing, and distribution',
				'solucao_hero_corpo'       => 'Integrate retail, marketplaces, sales, and tax processes to keep inventory, orders, and operations synchronized across all channels.',
				'solucao_pilares_titulo'   => 'Unlock the full potential of Onclick',
				'solucao_pilares_1_titulo' => 'Connect all modules',
				'solucao_pilares_1_desc'   => 'Integrate retail, e-commerce, manufacturing, distribution, and services.',
				'solucao_pilares_2_titulo' => 'Synchronize omnichannel inventory',
				'solucao_pilares_2_desc'   => 'Keep physical stores and digital channels continuously up to date.',
				'solucao_pilares_3_titulo' => 'Centralize tax processes',
				'solucao_pilares_3_desc'   => 'Automatically integrate tax and accounting information.',
				'solucao_casos_titulo'     => 'Automate processes with Onclick',
				'solucao_casos_1_titulo'   => 'Synchronize digital orders',
				'solucao_casos_1_desc'     => 'Send e-commerce orders directly to the ERP.',
				'solucao_casos_2_titulo'   => 'Integrate marketplaces',
				'solucao_casos_2_desc'     => 'Centralize inventory and sales across multiple channels.',
				'solucao_casos_3_titulo'   => 'Automate your sales force',
				'solucao_casos_3_desc'     => 'Connect mobile sales reps to ERP processes.',
				'solucao_casos_4_titulo'   => 'Consolidate service orders',
				'solucao_casos_4_desc'     => 'Centralize service operations in a single workflow.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make ERP data available to AI agents using governed APIs and MCP servers.',
				'solucao_dif_titulo'       => 'Integrations tailored to Onclick',
				'solucao_dif_corpo'        => 'Connect different Onclick modules with an architecture built for retail, manufacturing, distribution, and services.',
				'solucao_dif_topico_1'     => 'Integrate specialized modules',
				'solucao_dif_topico_2'     => 'Adapt operational workflows',
				'solucao_dif_topico_3'     => 'Connect multiple channels',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Unify your omnichannel operations',
				'solucao_plat_corpo'       => 'Centralize stores, e-commerce, and marketplaces in a single integration layer to prevent outdated inventory data.',
				'solucao_plat_topico_1'    => 'Synchronize sales channels',
				'solucao_plat_topico_2'    => 'Centralize commercial data',
				'solucao_plat_topico_3'    => 'Avoid disconnected processes',
				'solucao_acel_titulo'      => 'Get started with integrated e-commerce',
				'solucao_acel_corpo'       => 'Use a ready-made model to connect Onclick to leading digital channels and marketplaces.',
				'solucao_acel_topico_1'    => 'Connect channels quickly',
				'solucao_acel_topico_2'    => 'Reuse sales workflows',
				'solucao_acel_topico_3'    => 'Accelerate new integrations',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Viasoft.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_viasoft() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Viasoft',
				'solucao_hero_titulo'      => 'Connect Viasoft to the rest of your operation',
				'solucao_hero_corpo'       => 'Integrate specialized ERPs for agribusiness, fuel, and industry with banking, tax, and commercial systems to unify processes.',
				'solucao_pilares_titulo'   => 'Expand Viasoft\'s potential',
				'solucao_pilares_1_titulo' => 'Connect specialized verticals',
				'solucao_pilares_1_desc'   => 'Integrate Agrotitan, Filt IA+, and Viasoft solutions by business segment.',
				'solucao_pilares_2_titulo' => 'Automate tax processes',
				'solucao_pilares_2_desc'   => 'Connect tax obligations according to each business vertical.',
				'solucao_pilares_3_titulo' => 'Integrate financial operations',
				'solucao_pilares_3_desc'   => 'Automatically synchronize banks and financial processes.',
				'solucao_casos_titulo'     => 'Automate Viasoft processes',
				'solucao_casos_1_titulo'   => 'Integrate sales with finance',
				'solucao_casos_1_desc'     => 'Synchronize agricultural sales and commercial operations with finance.',
				'solucao_casos_2_titulo'   => 'Automate tax processes',
				'solucao_casos_2_desc'     => 'Connect NF-e and SPED according to each segment.',
				'solucao_casos_3_titulo'   => 'Reconcile banking operations',
				'solucao_casos_3_desc'     => 'Automate reconciliations for resellers and cooperatives.',
				'solucao_casos_4_titulo'   => 'Consolidate operational data',
				'solucao_casos_4_desc'     => 'Unify multi-branch information for strategic analysis.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make operational data available to intelligent agents without exposing the Viasoft core.',
				'solucao_dif_titulo'       => 'Integrations tailored to your industry',
				'solucao_dif_corpo'        => 'Connect operations with specific tax and regulatory requirements for agribusiness, fuel, and other verticals served by Viasoft.',
				'solucao_dif_topico_1'     => 'Adapt integrations by vertical',
				'solucao_dif_topico_2'     => 'Meet specific regulatory requirements',
				'solucao_dif_topico_3'     => 'Connect specialized operations',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Unify different Viasoft verticals',
				'solucao_plat_corpo'       => 'Centralize financial and tax data from different operations in a single integration layer.',
				'solucao_plat_topico_1'    => 'Integrate multiple businesses',
				'solucao_plat_topico_2'    => 'Centralize corporate information',
				'solucao_plat_topico_3'    => 'Avoid siloed integrations',
				'solucao_acel_titulo'      => 'Start with connected operations',
				'solucao_acel_corpo'       => 'Use a ready-made model to quickly connect Viasoft to financial and tax systems.',
				'solucao_acel_topico_1'    => 'Connect data quickly',
				'solucao_acel_topico_2'    => 'Reuse validated workflows',
				'solucao_acel_topico_3'    => 'Accelerate new integrations',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * RP Info.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_rp_info() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your RP Info',
				'solucao_hero_titulo'      => 'Connect RP Info from checkout to the distribution center',
				'solucao_hero_corpo'       => 'Integrate point of sale, ERP, suppliers, and BI to synchronize sales, inventory, and retail operations in real time.',
				'solucao_pilares_titulo'   => 'Scale your connected retail operations',
				'solucao_pilares_1_titulo' => 'Connect retail operations',
				'solucao_pilares_1_desc'   => 'Integrate Flex ERP, RPDV, Mix, Target, and Task with your commercial ecosystem.',
				'solucao_pilares_2_titulo' => 'Synchronize sales in real time',
				'solucao_pilares_2_desc'   => 'Connect checkout transactions to the ERP without manual processes.',
				'solucao_pilares_3_titulo' => 'Integrate suppliers via EDI',
				'solucao_pilares_3_desc'   => 'Automate data exchange with business partners.',
				'solucao_casos_titulo'     => 'Automate RP Info retail processes',
				'solucao_casos_1_titulo'   => 'Synchronize POS sales',
				'solucao_casos_1_desc'     => 'Update RPDV sales in Flex ERP in real time.',
				'solucao_casos_2_titulo'   => 'Connect suppliers via EDI',
				'solucao_casos_2_desc'     => 'Automate orders and information exchange with business partners.',
				'solucao_casos_3_titulo'   => 'Consolidate multi-store sales',
				'solucao_casos_3_desc'     => 'Centralize results from different locations for analysis.',
				'solucao_casos_4_titulo'   => 'Centralize tax processes',
				'solucao_casos_4_desc'     => 'Integrate SPED and NF-e with enterprise processes.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make operational data available to intelligent agents without exposing the RP Info core.',
				'solucao_dif_titulo'       => 'Retail integrations at scale',
				'solucao_dif_corpo'        => 'Connect operations with thousands of checkouts using an architecture designed for high transaction volumes.',
				'solucao_dif_topico_1'     => 'Process sales at scale',
				'solucao_dif_topico_2'     => 'Synchronize data quickly',
				'solucao_dif_topico_3'     => 'Support multiple checkouts',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Unify retail data',
				'solucao_plat_corpo'       => 'Centralize sales, inventory, and suppliers in a single integration layer without relying on batch processes.',
				'solucao_plat_topico_1'    => 'Consolidate sales in real time',
				'solucao_plat_topico_2'    => 'Centralize operational data',
				'solucao_plat_topico_3'    => 'Reduce manual processes',
				'solucao_acel_titulo'      => 'Start with integrated retail',
				'solucao_acel_corpo'       => 'Use a ready-made model to connect RP Info to supplier EDI and analytics platforms.',
				'solucao_acel_topico_1'    => 'Connect suppliers quickly',
				'solucao_acel_topico_2'    => 'Reuse retail workflows',
				'solucao_acel_topico_3'    => 'Accelerate new integrations',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * QAD Redzone.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_qad_redzone() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your QAD Redzone',
				'solucao_hero_titulo'      => 'Connect QAD Redzone to your ERP and shop floor in real time',
				'solucao_hero_corpo'       => 'Integrate line productivity, manufacturing, and quality with QAD ERP and enterprise BI to turn operational data into faster decisions.',
				'solucao_pilares_titulo'   => 'Turn factory data into value',
				'solucao_pilares_1_titulo' => 'Monitor productivity in real time',
				'solucao_pilares_1_desc'   => 'Automatically synchronize OEE data and line performance.',
				'solucao_pilares_2_titulo' => 'Integrate with QAD ERP',
				'solucao_pilares_2_desc'   => 'Connect industrial execution to enterprise ERP processes.',
				'solucao_pilares_3_titulo' => 'Connect the factory and BI',
				'solucao_pilares_3_desc'   => 'Bring operational data into enterprise strategic analytics.',
				'solucao_casos_titulo'     => 'Automate manufacturing processes',
				'solucao_casos_1_titulo'   => 'Integrate OEE with ERP',
				'solucao_casos_1_desc'     => 'Send Redzone productivity metrics to QAD ERP.',
				'solucao_casos_2_titulo'   => 'Manage quality in an integrated way',
				'solucao_casos_2_desc'     => 'Connect nonconformities to quality processes.',
				'solucao_casos_3_titulo'   => 'Consolidate multi-plant production',
				'solucao_casos_3_desc'     => 'Centralize industrial data from multiple production sites.',
				'solucao_casos_4_titulo'   => 'Trigger line-stop alerts',
				'solucao_casos_4_desc'     => 'Trigger real-time alerts for preventive maintenance.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make operational data available to intelligent agents without exposing the Redzone core.',
				'solucao_dif_titulo'       => 'Real-time manufacturing integrations',
				'solucao_dif_corpo'        => 'Process high volumes of industrial data with connectivity built for sensors and continuous production operations.',
				'solucao_dif_topico_1'     => 'Process high-volume data',
				'solucao_dif_topico_2'     => 'Connect industrial events',
				'solucao_dif_topico_3'     => 'Monitor production in real time',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Connect your entire industrial operation',
				'solucao_plat_corpo'       => 'Centralize shop-floor, ERP, and BI data to eliminate information silos and maximize the value of Redzone.',
				'solucao_plat_topico_1'    => 'Integrate factory and office',
				'solucao_plat_topico_2'    => 'Centralize production data',
				'solucao_plat_topico_3'    => 'Increase operational visibility',
				'solucao_acel_titulo'      => 'Start with connected manufacturing',
				'solucao_acel_corpo'       => 'Use a ready-made model to connect QAD Redzone to QAD ERP and enterprise analytics platforms.',
				'solucao_acel_topico_1'    => 'Connect data quickly',
				'solucao_acel_topico_2'    => 'Reuse industrial standards',
				'solucao_acel_topico_3'    => 'Accelerate plant projects',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * IFS Cloud.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_ifs_cloud() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your IFS Cloud',
				'solucao_hero_titulo'      => 'Connect IFS Cloud to the rest of your industrial operation',
				'solucao_hero_corpo'       => 'Integrate ERP, asset management, and field service with MES, IoT, and enterprise systems to turn operational data into faster decisions.',
				'solucao_pilares_titulo'   => 'Unlock the full potential of IFS Cloud',
				'solucao_pilares_1_titulo' => 'Use native IFS APIs',
				'solucao_pilares_1_desc'   => 'Connect systems using the official IFS Cloud REST API.',
				'solucao_pilares_2_titulo' => 'Connect industrial assets',
				'solucao_pilares_2_desc'   => 'Integrate maintenance, sensors, and operational data in real time.',
				'solucao_pilares_3_titulo' => 'Scale field service',
				'solucao_pilares_3_desc'   => 'Connect field teams, CRM, and service processes.',
				'solucao_casos_titulo'     => 'Automate processes with IFS Cloud',
				'solucao_casos_1_titulo'   => 'Integrate maintenance and IoT',
				'solucao_casos_1_desc'     => 'Connect EAM work orders with sensors and industrial data.',
				'solucao_casos_2_titulo'   => 'Connect field service to CRM',
				'solucao_casos_2_desc'     => 'Synchronize field service activities with sales processes.',
				'solucao_casos_3_titulo'   => 'Consolidate financial data',
				'solucao_casos_3_desc'     => 'Integrate IFS and your enterprise ERP for a unified financial view.',
				'solucao_casos_4_titulo'   => 'Expose data to AI',
				'solucao_casos_4_desc'     => 'Make assets available as tools for intelligent agents.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make operational data available to administrative agents without exposing the IFS core.',
				'solucao_dif_titulo'       => 'Secure integrations for IFS Cloud',
				'solucao_dif_corpo'        => 'Connect enterprise applications using OAuth 2.0 authentication through the IFS Cloud REST API, with security and control.',
				'solucao_dif_topico_1'     => 'Use secure OAuth 2.0',
				'solucao_dif_topico_2'     => 'Connect official APIs',
				'solucao_dif_topico_3'     => 'Protect industrial data',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Centralize industrial asset data',
				'solucao_plat_corpo'       => 'Connect maintenance, ERP, and artificial intelligence in a single layer without changing the IFS Cloud core.',
				'solucao_plat_topico_1'    => 'Integrate enterprise systems',
				'solucao_plat_topico_2'    => 'Avoid customizing IFS',
				'solucao_plat_topico_3'    => 'Scale industrial operations',
				'solucao_acel_titulo'      => 'Start with connected assets',
				'solucao_acel_corpo'       => 'Use a ready-made model to connect IFS EAM/FSM to your enterprise ERP and IoT platforms.',
				'solucao_acel_topico_1'    => 'Connect IoT quickly',
				'solucao_acel_topico_2'    => 'Reuse industrial workflows',
				'solucao_acel_topico_3'    => 'Accelerate new projects',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * CISS Poder ERP.
	 *
	 * O caso de uso 5 fala de dados assistenciais também no português —
	 * resíduo do seed original, mantido aqui para os dois idiomas dizerem
	 * o mesmo.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_ciss_poder_erp() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your CISS',
				'solucao_hero_titulo'      => 'Connect CISSPoder to your entire retail operation',
				'solucao_hero_corpo'       => 'Integrate purchasing, inventory, POS, e-commerce, suppliers, and finance to keep your entire retail operation synchronized in real time.',
				'solucao_pilares_titulo'   => 'Integrate your entire retail operation',
				'solucao_pilares_1_titulo' => 'Synchronize sales and inventory',
				'solucao_pilares_1_desc'   => 'Connect POS, e-commerce, and marketplaces to CISSPoder to keep sales and inventory up to date.',
				'solucao_pilares_2_titulo' => 'Connect suppliers',
				'solucao_pilares_2_desc'   => 'Automate orders, invoices, and supplier information via EDI, reducing manual entries.',
				'solucao_pilares_3_titulo' => 'Integrate purchasing and replenishment',
				'solucao_pilares_3_desc'   => 'Use sales and inventory data to make purchasing and replenishment processes more efficient.',
				'solucao_casos_titulo'     => 'Automate retail processes',
				'solucao_casos_1_titulo'   => 'Synchronize POS sales',
				'solucao_casos_1_desc'     => 'Send store sales to CISSPoder in real time and keep operations up to date.',
				'solucao_casos_2_titulo'   => 'Connect e-commerce',
				'solucao_casos_2_desc'     => 'Integrate orders and inventory between CISSPoder and digital sales channels.',
				'solucao_casos_3_titulo'   => 'Integrate suppliers via EDI',
				'solucao_casos_3_desc'     => 'Automate the receipt of orders and documents sent by suppliers.',
				'solucao_casos_4_titulo'   => 'Automate replenishment',
				'solucao_casos_4_desc'     => 'Connect sales, inventory, and supply operations to accelerate replenishment orders.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make care-related data available to administrative agents without exposing the clinical core.',
				'solucao_dif_titulo'       => 'Integrations for high-volume operations',
				'solucao_dif_corpo'        => 'Connect CISSPoder to the systems that support your operation, keeping sales, inventory, and purchasing data synchronized even across multi-store networks.',
				'solucao_dif_topico_1'     => 'Process high transaction volumes',
				'solucao_dif_topico_2'     => 'Synchronize data in real time',
				'solucao_dif_topico_3'     => 'Connect multiple stores and systems',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'A connected retail operation',
				'solucao_plat_corpo'       => 'CISSPoder already centralizes retail management. CLI Connect extends this capability by connecting the ERP to the systems that are part of your operation.',
				'solucao_plat_topico_1'    => 'Connect POS and e-commerce',
				'solucao_plat_topico_2'    => 'Integrate suppliers and WMS',
				'solucao_plat_topico_3'    => 'Centralize data across stores',
				'solucao_acel_titulo'      => 'Start with a ready-made integration',
				'solucao_acel_corpo'       => 'Use a ready-made model to connect CISSPoder to the main systems in your retail operation and accelerate implementation.',
				'solucao_acel_topico_1'    => 'Connect POS and e-commerce',
				'solucao_acel_topico_2'    => 'Automate supplier integrations',
				'solucao_acel_topico_3'    => 'Reuse workflows across stores',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Arius ERP.
	 *
	 * O hero fala de varejo enquanto o resto da landing fala de indústria —
	 * resíduo do seed original, mantido aqui para os dois idiomas dizerem
	 * o mesmo.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_arius_erp() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Arius',
				'solucao_hero_titulo'      => 'Synchronize Arius ERP with your entire sales ecosystem',
				'solucao_hero_corpo'       => 'Integrate store management, POS, and financial back-office operations to eliminate manual controls and gain complete real-time visibility across your retail business.',
				'solucao_pilares_titulo'   => 'Scale your connected industrial operation',
				'solucao_pilares_1_titulo' => 'Connect industrial systems',
				'solucao_pilares_1_desc'   => 'Integrate Arius ERP with MES and shop-floor applications.',
				'solucao_pilares_2_titulo' => 'Automate production and management',
				'solucao_pilares_2_desc'   => 'Automatically synchronize production orders and operational data.',
				'solucao_pilares_3_titulo' => 'Reduce manual controls',
				'solucao_pilares_3_desc'   => 'Replace spreadsheets with connected cross-functional processes.',
				'solucao_casos_titulo'     => 'Automate industrial processes with Arius',
				'solucao_casos_1_titulo'   => 'Connect production to the ERP',
				'solucao_casos_1_desc'     => 'Synchronize production orders between MES and Arius.',
				'solucao_casos_2_titulo'   => 'Integrate tax processes',
				'solucao_casos_2_desc'     => 'Automate tax document issuance and ERP financial data.',
				'solucao_casos_3_titulo'   => 'Consolidate industrial inventory',
				'solucao_casos_3_desc'     => 'Centralize inventory information across multiple plants.',
				'solucao_casos_4_titulo'   => 'Connect CRM to Arius',
				'solucao_casos_4_desc'     => 'Integrate sales orders with industrial planning.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make industrial data available to administrative agents without exposing the operational core.',
				'solucao_dif_titulo'       => 'Dedicated integrations for Arius ERP',
				'solucao_dif_corpo'        => 'Use connectors tailored to the Arius protocol, deployed within the customer\'s environment for greater operational control.',
				'solucao_dif_topico_1'     => 'Use dedicated connectors',
				'solucao_dif_topico_2'     => 'Deploy within the internal environment',
				'solucao_dif_topico_3'     => 'Control industrial integrations',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Connect your evolving industrial operation',
				'solucao_plat_corpo'       => 'Centralize integrations between Arius, MES, CRM, and new systems without relying on ERP-specialized developers.',
				'solucao_plat_topico_1'    => 'Reduce technical dependency',
				'solucao_plat_topico_2'    => 'Centralize new systems',
				'solucao_plat_topico_3'    => 'Scale industrial processes',
				'solucao_acel_titulo'      => 'Get started with integrated Arius',
				'solucao_acel_corpo'       => 'Use a ready-made model to connect Arius ERP to MES and CRM through structured industrial workflows.',
				'solucao_acel_topico_1'    => 'Connect MES quickly',
				'solucao_acel_topico_2'    => 'Reuse industrial integrations',
				'solucao_acel_topico_3'    => 'Accelerate new projects',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * TOTVS RM.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_totvs_rm() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your TOTVS RM',
				'solucao_hero_titulo'      => 'Connect TOTVS RM to all satellite systems',
				'solucao_hero_corpo'       => 'Integrate HR, education, and back-office operations with payroll, time tracking, portals, and corporate applications to automate end-to-end workflows.',
				'solucao_pilares_titulo'   => 'Unlock the full potential of TOTVS RM',
				'solucao_pilares_1_titulo' => 'Connect RM modules',
				'solucao_pilares_1_desc'   => 'Integrate RM Folha, RM Núcleo, and RM Backoffice with external systems.',
				'solucao_pilares_2_titulo' => 'Automate end-to-end workflows',
				'solucao_pilares_2_desc'   => 'Orchestrate employee and student lifecycles across different platforms.',
				'solucao_pilares_3_titulo' => 'Use native web services',
				'solucao_pilares_3_desc'   => 'Connect applications using official TOTVS RM resources.',
				'solucao_casos_titulo'     => 'Automate TOTVS RM processes',
				'solucao_casos_1_titulo'   => 'Orchestrate employee onboarding and offboarding',
				'solucao_casos_1_desc'     => 'Automatically connect RM to AD, benefits, and LMS platforms.',
				'solucao_casos_2_titulo'   => 'Integrate the academic journey',
				'solucao_casos_2_desc'     => 'Synchronize RM Núcleo with portals and education platforms.',
				'solucao_casos_3_titulo'   => 'Connect finance and banking',
				'solucao_casos_3_desc'     => 'Automate back-office financial processes with banking institutions.',
				'solucao_casos_4_titulo'   => 'Consolidate data for BI',
				'solucao_casos_4_desc'     => 'Unify HR and education data for strategic analysis.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make HR data available to administrative agents without exposing the system core.',
				'solucao_dif_titulo'       => 'Secure integrations for TOTVS RM',
				'solucao_dif_corpo'        => 'Protect employee and student data with in-transit data masking and complete process auditing.',
				'solucao_dif_topico_1'     => 'Protect sensitive personal data',
				'solucao_dif_topico_2'     => 'Audit every transaction',
				'solucao_dif_topico_3'     => 'Control shared information',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Centralize business workflows',
				'solucao_plat_corpo'       => 'Replace point-to-point integrations between RM and satellite systems with a unified layer of reusable processes.',
				'solucao_plat_topico_1'    => 'Reuse existing pipelines',
				'solucao_plat_topico_2'    => 'Connect multiple systems',
				'solucao_plat_topico_3'    => 'Simplify complex architectures',
				'solucao_acel_titulo'      => 'Get started with connected RM',
				'solucao_acel_corpo'       => 'Use a ready-made model to integrate HR and education RM with your organization\'s satellite systems.',
				'solucao_acel_topico_1'    => 'Connect systems quickly',
				'solucao_acel_topico_2'    => 'Reuse ready-made processes',
				'solucao_acel_topico_3'    => 'Accelerate new automations',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * TOTVS Linx.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_totvs_linx() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Linx',
				'solucao_hero_titulo'      => 'Connect Linx from POS to the corporate ERP',
				'solucao_hero_corpo'       => 'Integrate Linx solutions for retail, fashion, gas stations, and pharmacies with ERP, CRM, and loyalty programs to centralize commercial operations.',
				'solucao_pilares_titulo'   => 'Scale your connected Linx operation',
				'solucao_pilares_1_titulo' => 'Connect Linx verticals',
				'solucao_pilares_1_desc'   => 'Integrate fashion, retail, gas station, and pharmacy operations into the corporate ecosystem.',
				'solucao_pilares_2_titulo' => 'Synchronize sales in real time',
				'solucao_pilares_2_desc'   => 'Automatically connect POS transactions to financial systems.',
				'solucao_pilares_3_titulo' => 'Integrate loyalty and CRM',
				'solucao_pilares_3_desc'   => 'Connect customer data to engagement programs.',
				'solucao_casos_titulo'     => 'Automate Linx retail processes',
				'solucao_casos_1_titulo'   => 'Synchronize sales with ERP',
				'solucao_casos_1_desc'     => 'Automatically send Linx POS transactions to corporate finance systems.',
				'solucao_casos_2_titulo'   => 'Connect loyalty programs',
				'solucao_casos_2_desc'     => 'Integrate customer data with CRM and engagement platforms.',
				'solucao_casos_3_titulo'   => 'Consolidate multi-store sales',
				'solucao_casos_3_desc'     => 'Centralize results from different stores and retail brands.',
				'solucao_casos_4_titulo'   => 'Integrate tax documents',
				'solucao_casos_4_desc'     => 'Connect SAT, NF-e, and NFC-e in a centralized operation.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make retail data available to administrative agents without exposing the system core.',
				'solucao_dif_titulo'       => 'Integrations for high sales volumes',
				'solucao_dif_corpo'        => 'Connect POS operations with real-time processing to support high volumes of commercial transactions.',
				'solucao_dif_topico_1'     => 'Process sales in real time',
				'solucao_dif_topico_2'     => 'Support high transaction volumes',
				'solucao_dif_topico_3'     => 'Connect multiple locations',
				'solucao_plat_eyebrow'     => 'single platform',
				'solucao_plat_titulo'      => 'Unify retail operations',
				'solucao_plat_corpo'       => 'Centralize data from different Linx solutions to connect sales, finance, and CRM without customizing existing systems.',
				'solucao_plat_topico_1'    => 'Consolidate multiple brands',
				'solucao_plat_topico_2'    => 'Centralize commercial data',
				'solucao_plat_topico_3'    => 'Avoid complex customizations',
				'solucao_acel_titulo'      => 'Start with integrated retail',
				'solucao_acel_corpo'       => 'Use a ready-made model to connect Linx POS to the financial ERP and loyalty programs.',
				'solucao_acel_topico_1'    => 'Connect POS systems quickly',
				'solucao_acel_topico_2'    => 'Reuse commercial flows',
				'solucao_acel_topico_3'    => 'Accelerate new integrations',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * TOTVS Consinco.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_totvs_consinco() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Consinco',
				'solucao_hero_titulo'      => 'Connect Consinco from the shelf to the distribution center',
				'solucao_hero_corpo'       => 'Integrate your grocery retail ERP with POS, e-commerce, and suppliers to synchronize prices, inventory, and operations across the entire network.',
				'solucao_pilares_titulo'   => 'Integrate your entire grocery retail operation',
				'solucao_pilares_1_titulo' => 'Connect purchasing and operations',
				'solucao_pilares_1_desc'   => 'Integrate retail purchasing, pricing, and promotion processes.',
				'solucao_pilares_2_titulo' => 'Automate EDI connections',
				'solucao_pilares_2_desc'   => 'Synchronize supplier data without manual processes.',
				'solucao_pilares_3_titulo' => 'Unify pricing and channels',
				'solucao_pilares_3_desc'   => 'Keep physical and digital stores aligned.',
				'solucao_casos_titulo'     => 'Automate grocery retail processes',
				'solucao_casos_1_titulo'   => 'Synchronize prices and promotions',
				'solucao_casos_1_desc'     => 'Automatically update values across Consinco, POS, and e-commerce.',
				'solucao_casos_2_titulo'   => 'Integrate suppliers via EDI',
				'solucao_casos_2_desc'     => 'Connect partner manufacturers to the purchasing flow.',
				'solucao_casos_3_titulo'   => 'Consolidate network sales',
				'solucao_casos_3_desc'     => 'Centralize multi-store sales data for BI.',
				'solucao_casos_4_titulo'   => 'Automate inventory replenishment',
				'solucao_casos_4_desc'     => 'Use sales turnover to support automatic replenishment.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make retail data available to AI agents without exposing the system core.',
				'solucao_dif_titulo'       => 'Integrations built for high volume',
				'solucao_dif_corpo'        => 'Connect supermarket operations with thousands of SKUs and multiple stores while maintaining performance, stability, and continuous processing.',
				'solucao_dif_topico_1'     => 'Support high transaction volumes',
				'solucao_dif_topico_2'     => 'Connect multiple stores',
				'solucao_dif_topico_3'     => 'Process data continuously',
				'solucao_plat_eyebrow'     => 'single platform',
				'solucao_plat_titulo'      => 'Centralize connections across the entire network',
				'solucao_plat_corpo'       => 'Unify EDI, POS, and e-commerce integrations on a single platform to reduce operational effort and accelerate new partner onboarding.',
				'solucao_plat_topico_1'    => 'Centralize EDI integrations',
				'solucao_plat_topico_2'    => 'Reduce supplier onboarding time',
				'solucao_plat_topico_3'    => 'Reuse existing connections',
				'solucao_acel_titulo'      => 'Start with structured integrations',
				'solucao_acel_corpo'       => 'Use a ready-made model to connect Consinco, EDI suppliers, POS, and e-commerce faster.',
				'solucao_acel_topico_1'    => 'Connect suppliers quickly',
				'solucao_acel_topico_2'    => 'Adapt existing flows',
				'solucao_acel_topico_3'    => 'Accelerate new integrations',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * HubSpot CRM.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_hubspot_crm() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your HubSpot',
				'solucao_hero_titulo'      => 'Connect HubSpot to your ERP and the rest of your sales funnel',
				'solucao_hero_corpo'       => 'Integrate CRM, marketing, e-commerce, and billing to turn opportunities into connected operations without relying solely on Marketplace apps.',
				'solucao_pilares_titulo'   => 'Unlock the full potential of HubSpot CRM',
				'solucao_pilares_1_titulo' => 'Convert sales automatically',
				'solucao_pilares_1_desc'   => 'Turn closed deals into ERP orders without rework.',
				'solucao_pilares_2_titulo' => 'Enrich sales data',
				'solucao_pilares_2_desc'   => 'Update contacts and companies with information from other systems.',
				'solucao_pilares_3_titulo' => 'Overcome Marketplace limitations',
				'solucao_pilares_3_desc'   => 'Build integrations for your specific business scenarios.',
				'solucao_casos_titulo'     => 'Automate HubSpot CRM processes',
				'solucao_casos_1_titulo'   => 'Send sales to your ERP',
				'solucao_casos_1_desc'     => 'Automatically create orders after deals close.',
				'solucao_casos_2_titulo'   => 'Automatically enrich contacts',
				'solucao_casos_2_desc'     => 'Combine product, support, and customer behavior data.',
				'solucao_casos_3_titulo'   => 'Integrate e-commerce with your CRM',
				'solucao_casos_3_desc'     => 'Make purchase history available to sales teams for customer relationship management.',
				'solucao_casos_4_titulo'   => 'Consolidate marketing data',
				'solucao_casos_4_desc'     => 'Centralize your sales funnel and campaigns for strategic analysis.',
				'solucao_casos_5_titulo'   => 'Connect AI agents',
				'solucao_casos_5_desc'     => 'Make CRM data available to AI agents using governed APIs and MCP servers.',
				'solucao_dif_titulo'       => 'Secure integrations for HubSpot',
				'solucao_dif_corpo'        => 'Use HubSpot\'s official REST API with access control, private tokens, and scope-based permissions.',
				'solucao_dif_topico_1'     => 'Use official APIs',
				'solucao_dif_topico_2'     => 'Control scope-based permissions',
				'solucao_dif_topico_3'     => 'Protect sales data',
				'solucao_plat_eyebrow'     => 'unified platform',
				'solucao_plat_titulo'      => 'Connect your entire sales ecosystem',
				'solucao_plat_corpo'       => 'Centralize CRM, ERP, and operational systems in a single integration layer that scales with your business.',
				'solucao_plat_topico_1'    => 'Integrate multiple systems',
				'solucao_plat_topico_2'    => 'Scale sales processes',
				'solucao_plat_topico_3'    => 'Avoid siloed connections',
				'solucao_acel_titulo'      => 'Start with connected sales',
				'solucao_acel_corpo'       => 'Use a ready-made model to turn closed HubSpot deals into ERP orders.',
				'solucao_acel_topico_1'    => 'Automate sales quickly',
				'solucao_acel_topico_2'    => 'Reuse sales workflows',
				'solucao_acel_topico_3'    => 'Accelerate new integrations',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Azure.
	 *
	 * Mesmo texto da landing Microsoft Azure do catálogo de tecnologias —
	 * as duas páginas repetem o conteúdo também no português.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_azure() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'     => 'for your Azure',
				'solucao_hero_titulo'      => 'Speed up Azure adoption while keeping your core connected',
				'solucao_hero_corpo'       => 'Integrate Azure services, SAP, Salesforce and legacy systems on one platform to evolve your cloud architecture without interrupting the operations you already run.',
				'solucao_pilares_titulo'   => 'Evolve your Microsoft architecture at scale',
				'solucao_pilares_1_titulo' => 'Connect Azure services natively',
				'solucao_pilares_1_desc'   => 'Use ready-made connectors for Azure data and messaging.',
				'solucao_pilares_2_titulo' => 'Speed up real-time events',
				'solucao_pilares_2_desc'   => 'Adopt event-driven architectures without rebuilding integrations.',
				'solucao_pilares_3_titulo' => 'Integrate the Microsoft ecosystem',
				'solucao_pilares_3_desc'   => 'Connect Azure, Dynamics 365, Teams and Azure AD.',
				'solucao_casos_titulo'     => 'Automate processes connected to Azure',
				'solucao_casos_1_titulo'   => 'Capture events in real time',
				'solucao_casos_1_desc'     => 'Send business events to analytics using Event Hubs.',
				'solucao_casos_2_titulo'   => 'Decouple systems with queues',
				'solucao_casos_2_desc'     => 'Use Service Bus to connect legacy systems and new services.',
				'solucao_casos_3_titulo'   => 'Store data with low latency',
				'solucao_casos_3_desc'     => 'Use CosmosDB for high-performance global scenarios.',
				'solucao_casos_4_titulo'   => 'Automate corporate files',
				'solucao_casos_4_desc'     => 'Process documents using Blob Storage and DataLake.',
				'solucao_casos_5_titulo'   => 'Centralise secrets management',
				'solucao_casos_5_desc'     => 'Protect integration credentials with Azure Key Vault.',
				'solucao_casos_cta_texto'  => 'Talk to a specialist',
				'solucao_dif_titulo'       => 'Azure integrations with native security',
				'solucao_dif_corpo'        => 'Connect Azure services using OAuth2, Azure AD and Key Vault to control access and protect credentials across every flow.',
				'solucao_dif_topico_1'     => 'Authenticate through Azure AD',
				'solucao_dif_topico_2'     => 'Protect secrets with Key Vault',
				'solucao_dif_topico_3'     => 'Control access centrally',
				'solucao_plat_eyebrow'     => 'one platform',
				'solucao_plat_titulo'      => 'Connect the whole Microsoft ecosystem',
				'solucao_plat_corpo'       => 'Centralise integrations between Azure, Microsoft applications and enterprise systems to speed up new initiatives with no added complexity.',
				'solucao_plat_topico_1'    => 'Integrate data and applications',
				'solucao_plat_topico_2'    => 'Reuse existing pipelines',
				'solucao_plat_topico_3'    => 'Evolve the architecture gradually',
				'solucao_acel_titulo'      => 'Start with Azure events already structured',
				'solucao_acel_corpo'       => 'Use a ready-made template to connect business events to Event Hubs and Service Bus, speeding up your event-driven architecture.',
				'solucao_acel_topico_1'    => 'Set events up quickly',
				'solucao_acel_topico_2'    => 'Cut back on custom development',
				'solucao_acel_topico_3'    => 'Speed up cloud adoption',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * Google Cloud.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_google_cloud() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a Demo',
				'solucao_hero_btn2_texto'  => 'Explore Our Solution',
				'solucao_selos_titulo'     => 'We Lead the Market in Compliance and Security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected to the highest global standards.',
				'solucao_dif_eyebrow'      => 'TECHNICAL ADVANTAGE',
				'solucao_acel_btn_texto'   => 'Get Started',
				'solucao_hero_eyebrow'     => 'for your Google Cloud',
				'solucao_hero_titulo'      => 'Accelerate Google Cloud adoption by connecting data and AI',
				'solucao_hero_corpo'       => 'Integrate ERP, CRM, and operational systems with BigQuery and Vertex AI to accelerate data and AI initiatives without disconnecting your legacy systems.',
				'solucao_pilares_titulo'   => 'Turn Data into Intelligence on GCP',
				'solucao_pilares_1_titulo' => 'Connect BigQuery and Vertex AI',
				'solucao_pilares_1_desc'   => 'Bring enterprise data to analytics and AI agents.',
				'solucao_pilares_2_titulo' => 'Adopt Event-Driven Integration at Scale',
				'solucao_pilares_2_desc'   => 'Use Pub/Sub to connect systems in real time.',
				'solucao_pilares_3_titulo' => 'Integrate Without Replacing Legacy Systems',
				'solucao_pilares_3_desc'   => 'Connect existing environments as you move to the cloud.',
				'solucao_casos_titulo'     => 'Automate Data Flows on GCP',
				'solucao_casos_1_titulo'   => 'Feed Data into BigQuery',
				'solucao_casos_1_desc'     => 'Send ERP and CRM data for up-to-date analytics.',
				'solucao_casos_2_titulo'   => 'Decouple Systems with Pub/Sub',
				'solucao_casos_2_desc'     => 'Distribute events across applications without direct dependencies.',
				'solucao_casos_3_titulo'   => 'Prepare Data for AI',
				'solucao_casos_3_desc'     => 'Update Vertex AI models with enterprise context.',
				'solucao_casos_4_titulo'   => 'Process Files in the Cloud',
				'solucao_casos_4_desc'     => 'Store and process documents using Cloud Storage.',
				'solucao_casos_5_titulo'   => 'Run Reverse ETL',
				'solucao_casos_5_desc'     => 'Send analytics results back to operational systems.',
				'solucao_casos_cta_texto'  => 'Talk to a specialist',
				'solucao_dif_titulo'       => 'Secure Enterprise-Grade GCP Integrations',
				'solucao_dif_corpo'        => 'Connect Google Cloud services using IAM, Service Accounts, and Cloud KMS to protect access, keys, and data throughout your operations.',
				'solucao_dif_topico_1'     => 'Authenticate with Service Accounts',
				'solucao_dif_topico_2'     => 'Protect Keys with Cloud KMS',
				'solucao_dif_topico_3'     => 'Control Access with IAM',
				'solucao_plat_eyebrow'     => 'UNIFIED PLATFORM',
				'solucao_plat_titulo'      => 'Connect Data, AI, and Operations',
				'solucao_plat_corpo'       => 'Centralize integration between enterprise systems and Google Cloud services to accelerate data initiatives without creating isolated pipelines.',
				'solucao_plat_topico_1'    => 'Integrate Enterprise Systems',
				'solucao_plat_topico_2'    => 'Reuse Existing Flows',
				'solucao_plat_topico_3'    => 'Accelerate AI Initiatives',
				'solucao_acel_titulo'      => 'Start with AI-Ready Data',
				'solucao_acel_corpo'       => 'Use a structured model to connect ERP and CRM systems to BigQuery and Vertex AI with continuously updated data.',
				'solucao_acel_topico_1'    => 'Connect Data Sources Quickly',
				'solucao_acel_topico_2'    => 'Reduce Custom Development',
				'solucao_acel_topico_3'    => 'Accelerate Cloud Adoption',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * AWS.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_aws() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a demo',
				'solucao_hero_btn2_texto'  => 'Learn about our solution',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_acel_btn_texto'   => 'Get started',
				'solucao_hero_eyebrow'     => 'for your AWS',
				'solucao_hero_titulo'      => 'Accelerate AWS adoption without rewriting existing integrations',
				'solucao_hero_corpo'       => 'Connect AWS services, ERPs, CRMs, and legacy systems on a single platform to evolve your cloud architecture without disrupting current operations.',
				'solucao_pilares_titulo'   => 'Evolve your cloud architecture securely',
				'solucao_pilares_1_titulo' => 'Connect AWS services natively',
				'solucao_pilares_1_desc'   => 'Use ready-made connectors to integrate AWS services without custom development.',
				'solucao_pilares_2_titulo' => 'Adopt event-driven architectures at scale',
				'solucao_pilares_2_desc'   => 'Implement event-driven architectures without rebuilding existing integrations.',
				'solucao_pilares_3_titulo' => 'Migrate incrementally',
				'solucao_pilares_3_desc'   => 'Connect legacy systems and AWS workloads as your cloud environment evolves.',
				'solucao_casos_titulo'     => 'Automate AWS-connected processes',
				'solucao_casos_1_titulo'   => 'Trigger workflows with events',
				'solucao_casos_1_desc'     => 'Trigger AWS pipelines from ERP and CRM events.',
				'solucao_casos_2_titulo'   => 'Orchestrate Lambda functions',
				'solucao_casos_2_desc'     => 'Include serverless functions in end-to-end integration workflows.',
				'solucao_casos_3_titulo'   => 'Decouple systems with queues',
				'solucao_casos_3_desc'     => 'Use SNS and SQS to connect applications with greater flexibility.',
				'solucao_casos_4_titulo'   => 'Monitor cloud operations',
				'solucao_casos_4_desc'     => 'Monitor AWS and legacy pipelines from a centralized view.',
				'solucao_casos_5_titulo'   => 'Migrate workloads gradually',
				'solucao_casos_5_desc'     => 'Move to ECS without disrupting existing integrations.',
				'solucao_casos_cta_texto'  => 'Talk to a specialist',
				'solucao_dif_titulo'       => 'AWS integrations with enterprise-grade security',
				'solucao_dif_corpo'        => 'Connect AWS services using IAM/STS authentication, KMS key management, and encryption to protect data throughout your operations.',
				'solucao_dif_topico_1'     => 'Authenticate connections with IAM',
				'solucao_dif_topico_2'     => 'Protect data with KMS',
				'solucao_dif_topico_3'     => 'Encrypt data in transit',
				'solucao_plat_eyebrow'     => 'UNIFIED PLATFORM',
				'solucao_plat_titulo'      => 'Connect legacy and cloud systems in one place',
				'solucao_plat_corpo'       => 'Centralize communication between existing systems and new AWS services to accelerate transformation without creating disposable integrations.',
				'solucao_plat_topico_1'    => 'Integrate legacy systems',
				'solucao_plat_topico_2'    => 'Connect cloud-native services',
				'solucao_plat_topico_3'    => 'Evolve without disruption',
				'solucao_acel_titulo'      => 'Start with structured AWS events',
				'solucao_acel_corpo'       => 'Use a ready-made template to connect business events to EventBridge, Lambda, and SNS, accelerating your event-driven architecture.',
				'solucao_acel_topico_1'    => 'Configure events quickly',
				'solucao_acel_topico_2'    => 'Reuse existing workflows',
				'solucao_acel_topico_3'    => 'Accelerate cloud adoption',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

	/**
	 * ChatGPT.
	 *
	 * A landing em português só tem o diagrama, o bloco de integrações e o
	 * acelerador de MCP Server — as demais seções não têm texto.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_chatgpt() {
		return $this->solucao_en(
			array(
				'solucao_hero_eyebrow'      => 'INTEGRATE YOUR CHATGPT',
				'solucao_hero_titulo'       => 'Connect ChatGPT to your company’s data and systems',
				'solucao_hero_corpo'        => 'Bring AI into real-world processes by connecting OpenAI models to ERPs, CRMs, databases, and enterprise applications to automate tasks and accelerate decision-making.',
				'solucao_hero_btn1_texto'   => 'Schedule a Demo',
				'solucao_hero_btn2_texto'   => 'Explore Our Solution',
				'solucao_pilares_titulo'    => 'Turn AI into Connected Processes',
				'solucao_pilares_1_titulo'  => 'Automate Tasks with AI',
				'solucao_pilares_1_desc'    => 'Use OpenAI models to interpret information, generate responses, and execute steps within enterprise workflows.',
				'solucao_pilares_2_titulo'  => 'Connect AI to Your Systems',
				'solucao_pilares_2_desc'    => 'Integrate AI models with CRMs, ERPs, databases, and applications without creating parallel workflows.',
				'solucao_pilares_3_titulo'  => 'Give Models Context',
				'solucao_pilares_3_desc'    => 'Send relevant enterprise system data to generate responses grounded in real operational context.',
				'solucao_casos_titulo'      => 'Apply AI to the Processes That Drive Your Business',
				'solucao_casos_1_titulo'    => 'Query ERP Data with AI',
				'solucao_casos_1_desc'      => 'Enable users to query order, inventory, and customer information using natural language.',
				'solucao_casos_2_titulo'    => 'Automate Customer Support',
				'solucao_casos_2_desc'      => 'Combine CRM, order, and support data to generate contextual responses and speed up request resolution.',
				'solucao_casos_3_titulo'    => 'Analyze Documents Automatically',
				'solucao_casos_3_desc'      => 'Extract information from contracts, invoices, proposals, and other documents to support enterprise workflows.',
				'solucao_casos_4_titulo'    => 'Classify and Route Requests',
				'solucao_casos_4_desc'      => 'Interpret incoming messages and route each request to the appropriate team or process.',
				'solucao_casos_5_titulo'    => 'Build Connected Agents',
				'solucao_casos_5_desc'      => 'Orchestrate AI models with enterprise tools and systems to perform tasks beyond simply generating responses.',
				'solucao_casos_cta_texto'   => 'Schedule a Demo',
				'solucao_selos_titulo'      => 'We Lead the Market in Compliance and Security',
				'solucao_selos_corpo'       => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_dif_eyebrow'       => 'TECHNICAL ADVANTAGE',
				'solucao_dif_titulo'        => 'Integrate AI While Maintaining Control of Your Data',
				'solucao_dif_corpo'         => 'Connect OpenAI models to enterprise systems while maintaining control over shared data, executed workflows, and access rules.',
				'solucao_dif_topico_1'      => 'Control Which Data Reaches the Models',
				'solucao_dif_topico_2'      => 'Protect Data in Transit and at Rest',
				'solucao_dif_topico_3'      => 'Enforce Rules Before Executing Actions',
				'solucao_plat_eyebrow'      => 'UNIFIED PLATFORM',
				'solucao_plat_titulo'       => 'Centralize AI and Integrations on One Platform',
				'solucao_plat_corpo'        => 'Connecting ChatGPT to one system solves a single use case. Centralizing AI, data, and applications on one platform lets you scale new agents and automations without multiplying integrations.',
				'solucao_plat_topico_1'     => 'Connect AI to Multiple Systems',
				'solucao_plat_topico_2'     => 'Reuse Connections Across New Agents',
				'solucao_plat_topico_3'     => 'Orchestrate Processes Within a Unified Architecture',
				'solucao_acel_btn_texto'    => 'Get Started',
				'solucao_diagrama_titulo' => 'A New Way to Connect AI to Your Systems',
				'solucao_int_eyebrow'     => 'integrations',
				'solucao_int_titulo'      => 'Integrate All Your Systems with ChatGPT',
				'solucao_int_subtitulo'   => 'Thousands of Ready-to-Use Integrations',
				'solucao_acel_eyebrow'    => 'MCP server',
				'solucao_acel_titulo'     => 'Give ChatGPT Tools Without Building APIs',
				'solucao_acel_corpo'      => 'Turn enterprise processes into tools for ChatGPT, defining exactly what information it can access and which actions it can perform.',
				'solucao_acel_topico_1'   => 'Turn Processes into AI Tools',
				'solucao_acel_topico_2'   => 'Control Inputs, Outputs, and Information',
				'solucao_acel_topico_3'   => 'Make Everything Available Through the MCP Server',
				'solucao_acel_topico_4'   => 'And Much More...',
			)
		);
	}

	/**
	 * Claude.
	 *
	 * @return array<string,string>
	 */
	protected function texto_en_solucao_claude() {
		return $this->solucao_en(
			array(
				'solucao_hero_btn1_texto'  => 'Schedule a demo',
				'solucao_hero_btn2_texto'  => 'Explore our solution',
				'solucao_casos_1_desc'     => 'Analyze contracts and highlight clauses, obligations, risks, and issues requiring attention before approval.',
				'solucao_casos_2_desc'     => 'Enable teams to find answers in corporate policies, procedures, and documents without searching manually.',
				'solucao_casos_3_desc'     => 'Interpret messages and interaction histories to identify requests, gather context, and guide next steps.',
				'solucao_casos_4_desc'     => 'Extract and compare terms, prices, deadlines, and requirements across proposals to speed up evaluations.',
				'solucao_casos_5_desc'     => 'Consolidate service records, orders, and interactions to provide a quick overview of each situation.',
				'solucao_casos_cta_texto'  => 'Schedule a demo',
				'solucao_selos_titulo'     => 'We lead the market in compliance and security',
				'solucao_selos_corpo'      => 'Your data, processes, and integrations are protected by the highest global standards.',
				'solucao_dif_eyebrow'      => 'TECHNICAL ADVANTAGE',
				'solucao_acel_btn_texto'   => 'Get started',
				'solucao_hero_eyebrow'     => 'integrate your Claude',
				'solucao_hero_titulo'      => 'Turn enterprise knowledge into action with Claude',
				'solucao_hero_corpo'       => 'Claude connects corporate documents, data, and systems to look up information, interpret context, and execute actions with precision and control.',
				'solucao_pilares_titulo'   => 'Turn knowledge into decisions',
				'solucao_pilares_1_titulo' => 'Analyze large volumes of information',
				'solucao_pilares_1_desc'   => 'Process documents, records, and histories to extract relevant insights without relying on manual searches.',
				'solucao_pilares_2_titulo' => 'Access company knowledge',
				'solucao_pilares_2_desc'   => 'Connect internal sources — wikis, databases, policies — so Claude answers with real business context.',
				'solucao_pilares_3_titulo' => 'Run tools',
				'solucao_pilares_3_desc'   => 'Create a sales order, update a CRM, or open a ticket — Claude acts in your systems with the right permissions.',
				'solucao_casos_titulo'     => 'Use Claude where knowledge matters',
				'solucao_casos_1_titulo'   => 'Review contracts automatically',
				'solucao_casos_2_titulo'   => 'Consult internal policies',
				'solucao_casos_3_titulo'   => 'Analyze customer requests',
				'solucao_casos_4_titulo'   => 'Compare sales proposals',
				'solucao_casos_5_titulo'   => 'Summarize operational histories',
				'solucao_diagrama_titulo'  => 'A new way to connect AI to your systems',
				'solucao_int_eyebrow'      => 'integrations',
				'solucao_int_titulo'       => 'Integrate all your systems with Claude',
				'solucao_int_subtitulo'    => 'Thousands of ready-to-use integrations',
				'solucao_dif_titulo'       => 'Integrate AI while retaining control over your data',
				'solucao_dif_corpo'        => 'Connect Claude to corporate systems while keeping control over data, permissions, and actions — without compromising security or governance.',
				'solucao_dif_topico_1'     => 'Control which data reaches the models',
				'solucao_dif_topico_2'     => 'Protect data in transit and at rest',
				'solucao_dif_topico_3'     => 'Apply rules before executing actions',
				'solucao_plat_eyebrow'     => 'UNIFIED PLATFORM',
				'solucao_plat_titulo'      => 'Centralize knowledge, systems, and processes',
				'solucao_plat_corpo'       => 'Claude delivers more value when it can access the context it needs. The CLI Connect platform connects sources, orchestrates flows, and maintains traceability.',
				'solucao_plat_topico_1'    => 'Connect different information sources',
				'solucao_plat_topico_2'    => 'Reuse data in new processes',
				'solucao_plat_topico_3'    => 'Orchestrate results across systems',
				'solucao_acel_eyebrow'     => 'MCP server',
				'solucao_acel_titulo'      => 'Give Claude tools without developing APIs',
				'solucao_acel_corpo'       => 'Turn business processes into tools for Claude, defining exactly what information it can access and what actions it can perform.',
				'solucao_acel_topico_1'    => 'Turn processes into AI tools',
				'solucao_acel_topico_2'    => 'Control inputs, outputs, and information',
				'solucao_acel_topico_3'    => 'Make everything available through the MCP Server',
				'solucao_acel_topico_4'    => 'And much more...',
			)
		);
	}

}
