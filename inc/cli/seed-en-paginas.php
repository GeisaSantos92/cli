<?php
/**
 * Seed — texto em inglês das páginas.
 *
 * Um método por página, no mesmo desenho de `preencher_*()` do seed em
 * português. Só entram aqui os campos **de texto**: imagens, ícones, números e
 * relações são copiados do original por `traduzir_post()`.
 *
 * O inglês é tradução de trabalho, feita a partir do português aprovado no
 * Figma — precisa de revisão de idioma antes de ir ao ar.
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
 * Conteúdo em inglês das páginas do site.
 */
trait Cliconnect_Seed_En_Paginas {

	/**
	 * Slug em português => slug e título em inglês.
	 *
	 * A ordem é a mesma de `criar_paginas()`, para as duas listas serem
	 * conferidas lado a lado.
	 *
	 * Os slugs precisam ser **diferentes** dos slugs em português: compartilhar
	 * slug entre idiomas é recurso do Polylang Pro; no free o WordPress
	 * acrescenta `-2` em silêncio. Daí `articles`, `cli-connect-platform` e
	 * `cli-signature-service` em vez de repetir o slug do português.
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	protected function paginas_en() {
		return array(
			'home'             => array( 'home-en', 'Home' ),
			'blog'             => array( 'articles', 'Blog' ),
			'contato'          => array( 'contact', 'Contact' ),
			'plataforma'       => array( 'platform', 'Platform' ),
			'cli-connect'      => array( 'cli-connect-platform', 'CLI Connect' ),
			'cli-flow'         => array( 'cli-flow-platform', 'CLI Flow' ),
			'cli-signature'    => array( 'cli-signature-service', 'CLI Signature' ),
			'solucoes'         => array( 'solutions', 'Solutions' ),
			'integracao-sap'   => array( 'sap-integration', 'SAP Integration' ),
			'sistemas'         => array( 'systems', 'Systems' ),
			'trabalhe-conosco' => array( 'careers', 'Careers' ),
			'privacidade'      => array( 'privacy-policy', 'Privacy Policy' ),
			'termos'           => array( 'terms-of-use', 'Terms of Use' ),
			'programa-de-parceiros' => array( 'partner-program', 'Partner Program' ),
		);
	}

	/* =====================================================================
	   HOME
	   ===================================================================== */

	/**
	 * Campos de texto da home em inglês.
	 *
	 * @return array<string,mixed>
	 */
	protected function texto_en_home() {
		return array(
			'hero_eyebrow'          => 'Powered By Boomi',
			'hero_titulo_destaque'  => 'Unlimited integrations.',
			'hero_titulo'           => 'Predictable costs. No surprises.',
			'hero_subtitulo'        => 'Integrate all your systems and deploy custom AI agents across your business processes.',
			'hero_botao'            => $this->link_traduzido( 'Schedule a Demo', '/contato/' ),
			'agentes_legenda'       => '30,000+ ready-to-use integrations',
			'camadas_titulo'        => "Everything you need.\nPredictable costs.",
			'camadas_texto'         => "Pay a fixed fee and use our integration service without any limits.\nThe more your business grows, the more you benefit.",
			'camadas_botao'         => $this->link_traduzido( 'See what\'s included', '/contato/' ),
			'boomi_eyebrow'         => 'Global platform',
			'boomi_titulo'          => 'World-class technology with support for the Brazilian market',
			'boomi_texto'           => '<p>Access the same platform global enterprises use to integrate their systems, with <strong>specialized support for the Brazilian market</strong>, affordable pricing, and managed services included.</p>',
			'metrica_1_numero'      => '200+',
			'metrica_1_rotulo'      => 'integrations per week',
			'metrica_2_numero'      => '5 days',
			'metrica_2_rotulo'      => 'until your integration is live',
			'metrica_3_numero'      => '30,000+',
			'metrica_3_rotulo'      => 'ready-to-use integrations',
			'midia_1_eyebrow'       => 'Enterprise AI',
			'midia_1_titulo'        => 'Build, govern, and scale AI agents',
			'midia_1_texto'         => 'Build specialized agents, connect your systems, and monitor your entire operation in one place.',
			'midia_1_topico_1'      => 'Specialized agents for each department',
			'midia_1_topico_2'      => 'Connected to your company\'s systems',
			'midia_1_topico_3'      => 'Centralized governance and monitoring',
			'midia_2_eyebrow'       => 'In practice',
			'midia_2_titulo'        => "Talk to your data.\nThe agent handles the rest.",
			'midia_2_texto'         => 'Ask questions, run processes, and get answers based on your operational data.',
			'midia_2_topico_1'      => 'Query multiple systems simultaneously',
			'midia_2_topico_2'      => 'Run workflows without manual intervention',
			'midia_2_topico_3'      => 'Preserve the complete operation history.',
			'cases_botao'           => $this->link_traduzido( 'Explore our success stories', '/cases/' ),
			'eventos_eyebrow'       => 'Automated events',
			'eventos_titulo'        => 'Your operations respond to business changes in real time',
			'compliance_eyebrow'    => 'Compliance & security',
			'compliance_titulo'     => 'We lead the market in compliance and security',
			'compliance_texto'      => 'Your data, processes, and integrations are protected by the highest global standards.',
			'integracoes_eyebrow'   => 'Ready-to-use integrations',
			'integracoes_titulo'    => "Your integration may\nalready be ready",
			'integracoes_texto'     => 'We connect SAP, Protheus, VTEX, Mercado Eletrônico, Salesforce, Senior, MV, and dozens of other systems. Many of the integrations you need are already available in our catalog.',
			'integracoes_botao'     => $this->link_traduzido( 'Integrate Now', '/contato/' ),
			'departamento_1'        => 'Procurement',
			'departamento_2'        => 'Customer Service',
			'departamento_3'        => 'Logistics',
			'departamento_4'        => 'Tax',
			'departamento_5'        => 'Finance',
			'departamento_6'        => 'HR',
			'departamentos_titulo'  => "Integrate every department\nin your company",
			'departamentos_texto'   => 'From finance to customer service, build integrated workflows and centralize all your company\'s information on a single screen, without the complexity.',
			'departamentos_botao'   => $this->link_traduzido( 'Request a Demo', '/contato/' ),
			'prova_texto'           => "500+ companies have already chosen\nto automate their processes",
			'frase_texto'           => 'Your systems talk to each other.',
			'frase_texto_b'         => 'You take care of',
			'frase_destaque'        => 'what matters',
			'suporte_eyebrow'       => 'Support when you need it',
			'suporte_titulo'        => 'You\'re never on your own.',
			'suporte_texto'         => '<p>We provide <strong>personalized, human support</strong> when you need it most. Our team monitors, maintains, and continuously improves your integrations. If something goes wrong, we\'re already working on a solution before you even notice.</p>',
			'suporte_botao'         => $this->link_traduzido( 'Go to the Client Portal', 'https://cliconsultoria.my.site.com/cliente', '_blank' ),
			'blog_titulo'           => 'Read the Latest on Our Blog',
			'blog_link'             => $this->link_traduzido( 'View All Posts', '/blog/' ),
			'faq_eyebrow'           => 'FAQ',
			'faq_titulo'            => 'Frequently Asked Questions',
		);
	}

	/* =====================================================================
	   CONTATO
	   ===================================================================== */

	/**
	 * Campos de texto da página Contato em inglês.
	 *
	 * E-mail, telefone e redes sociais não são texto traduzível — ficam de
	 * fora e são copiados do original.
	 *
	 * @return array<string,mixed>
	 */
	protected function texto_en_contato() {
		$campos = array(
			'ct_clientes_subtitulo' => 'Leading companies trust CLI',
			'ct_form_titulo'        => 'Request a Proposal for Your Business',
			'ct_form_texto'         => 'Get answers, explore possibilities, and discover how CLI can support your operations with integrations, automation, and enterprise AI.',
		);

		return $campos;
	}

	/* =====================================================================
	   TRABALHE CONOSCO
	   ===================================================================== */

	/**
	 * Title e meta description das páginas, em inglês.
	 *
	 * Chave = slug da página em português (o mesmo do seed base).
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	protected function seo_en() {
		return array(
			'home'             => array(
				'CLI Connect — unlimited integrations, predictable cost',
				'Connect ERP, CRM, e-commerce and cloud in a single integration layer powered by Boomi. Fixed cost, unlimited integrations, expert team.',
			),
			'blog'             => array(
				'CLI Connect blog — systems integration in practice',
				'Articles on systems integration, ERP, CRM and process automation, written by the people who put projects into production.',
			),
			'contato'          => array(
				'Talk to CLI Connect',
				'Tell our team about your integration. We reply quickly by email, phone or WhatsApp.',
			),
			'plataforma'       => array(
				'Integration platform — CLI Connect',
				'One layer to connect ERP, CRM, e-commerce and cloud, with governance, monitoring and more than 300 ready-made connectors.',
			),
			'cli-connect'      => array(
				'CLI Connect — integration as a continuous service',
				'Fixed cost, unlimited integrations and a dedicated team looking after your integration layer — no new project for every connection.',
			),
			'cli-signature'    => array(
				'CLI Signature — dedicated integration squad',
				'A project manager and an architect dedicated to your integration roadmap, with governance, regular rituals and predictable delivery.',
			),
			'solucoes'         => array(
				'Integration solutions by system and by area',
				'A catalogue of integrations by ERP, CRM, cloud, industry and business area — from SAP to Salesforce, with ready-made connectors.',
			),
			'integracao-sap'   => array(
				'SAP Integration — connect SAP to the rest of your operation',
				'Integrate SAP ECC, S/4HANA and Business One with CRM, e-commerce, tax and data systems, without point-to-point development.',
			),
			'sistemas'         => array(
				'Systems Integrated by CLI Connect',
				'More than 300 ready-made connectors for ERP, CRM, e-commerce, cloud and data tools. Check whether your system is already on the list.',
			),
			'trabalhe-conosco' => array(
				'Work with us — CLI Connect',
				'Openings, culture and benefits at a team that lives on integrating critical systems. See what working at CLI Connect is like.',
			),
			'privacidade'      => array(
				'Privacy Policy — CLI Connect',
				'How CLI Connect collects, uses and protects the personal data of people who visit the site and hire our services.',
			),
			'termos'           => array(
				'Terms of Use — CLI Connect',
				'Conditions for using the CLI Connect website and services.',
			),
		);
	}

	/**
	 * Strings de opção (Customizer e descrição do site) em inglês.
	 *
	 * @return array<string,string>
	 */
	protected function strings_polylang_en() {
		return array(
			'Portal do Cliente'                                       => 'Client Portal',
			'Acessar Plataforma'                                      => 'Access Platform',
			"Planeje a evolução\ndas suas integrações"                 => "Plan the future\nof your integrations",
			'Fale conosco'                                 => 'Talk to us',
			'Usamos cookies para melhorar sua experiência. Ao continuar navegando, você concorda com a nossa' => 'We use cookies to improve your experience. By continuing to browse, you agree to our',
			'política de privacidade'                                  => 'privacy policy',
			'Concordar'                                                => 'Agree',
			'Integrações ilimitadas. Custo previsível. Sem surpresas.' => 'Unlimited integrations. Predictable cost. No surprises.',
		);
	}

	/**
	 * Campos de texto da página Trabalhe Conosco em inglês.
	 *
	 * Os campos `*_icone` são chaves de ícone, não texto: ficam de fora e são
	 * copiados do original.
	 *
	 * @return array<string,mixed>
	 */
	protected function texto_en_trabalhe_conosco() {
		return array(
			'hero_eyebrow'         => 'JOIN OUR TEAM',
			'hero_titulo'          => 'Build solutions that power major enterprises.',
			'hero_texto'           => 'At CLI, you’ll be part of a team that connects technologies, streamlines operations, and helps businesses move forward every day. Work remotely, take on challenging projects, and grow alongside professionals who are passionate about innovation.',
			'hero_botao'           => $this->link_traduzido( 'View Open Positions', 'https://cliconsultoria.inhire.app/vagas' ),
			'sobre_titulo'         => 'We Are CLI',
			'sobre_texto_1'        => 'With 13 years of history, we are a technology and partnership company that connects culture, people, and solutions. Our proposal is to turn technical knowledge into human capacity, creating real impact for clients, partners, and the world.',
			'sobre_texto_2'        => 'We have a solid track record, with more than 75 active clients and more than 500 integrations ready to use. We believe great solutions are built by teams that collaborate, constantly learn, and have the autonomy to make things happen.',
			'tc_metrica_1_numero'  => '13',
			'tc_metrica_1_rotulo'  => 'Years of Experience',
			'tc_metrica_2_numero'  => '80+',
			'tc_metrica_2_rotulo'  => 'Active Clients',
			'tc_metrica_3_numero'  => '30,000',
			'tc_metrica_3_rotulo'  => 'Ready-to-Use Integrations',
			'tc_frase_parte_1'     => 'Technology connects systems.',
			'tc_frase_parte_2'     => 'But people are what transform businesses.',
			'valores_eyebrow'      => 'OUR VALUES',
			'valores_titulo'       => 'We connect more than technology. We connect people.',
			'valores_cta'          => $this->link_traduzido( 'Explore Open Positions', 'https://cliconsultoria.inhire.app/vagas' ),
			'valor_1_titulo'       => 'Trust',
			'valor_1_texto'        => 'We act with transparency, security, and respect. We keep our promises and build lasting relationships of trust with clients and teams.',
			'valor_2_titulo'       => 'Equality',
			'valor_2_texto'        => 'We give opportunities to those who want to grow, valuing each person\'s talent and development regardless of their background.',
			'valor_3_titulo'       => 'Customer Success',
			'valor_3_texto'        => 'The client\'s problem is ours. We solve it with business knowledge and take pride in every successful delivery.',
			'valor_4_titulo'       => 'Innovation',
			'valor_4_texto'        => 'We encourage new ideas and creativity to anticipate trends and create innovative solutions responsibly.',
			'valor_5_titulo'       => 'Collaboration',
			'valor_5_texto'        => 'We are a united team. We share knowledge, achievements, and lessons learned in a spirit of partnership and harmony.',
			'dep_cargo'            => 'Tech Team',
			'dep_texto'            => 'Teamwork at CLI is real, and it happens every day. Having a team that supports one another in solving complex problems and embraces innovative tools makes our daily work more enjoyable and rewarding. Ultimately, the success of what we deliver comes from this collaborative environment, where we receive support from every department across the company.',
			'beneficios_eyebrow'   => 'BENEFITS',
			'beneficios_titulo'    => 'Everything you need to do your best work.',
			'beneficios_subtitulo' => 'We know you need structure to do your best work. That\'s why we offer benefits that make a difference in your daily life.',
			'beneficio_1_titulo'   => 'Health and Wellness',
			'beneficio_1_texto'    => 'Bradesco health plan and Odontomais dental plan, with broad coverage for you and your dependents.',
			'beneficio_2_titulo'   => 'Remote Work',
			'beneficio_2_texto'    => 'Monthly allowance to cover home office costs and keep your remote work routine comfortable.',
			'beneficio_3_titulo'   => 'Meal Benefits',
			'beneficio_3_texto'    => 'Monthly allowance on the Flash benefits card, to use for your meals throughout the month.',
			'beneficio_4_titulo'   => 'Family Support',
			'beneficio_4_texto'    => 'Childcare allowance for children up to 5 years old, because we know family is also part of each person\'s success.',
			'beneficio_5_titulo'   => 'Quality of Life',
			'beneficio_5_texto'    => 'Access to TotalPass: gyms, sports, and wellness activities to keep your physical health in good shape.',
			'beneficio_6_titulo'   => 'Birthday Day Off',
			'beneficio_6_texto'    => 'On your birthday, take the day off. You deserve to celebrate however you like.',
			'jeito_titulo'         => 'The CLI Way',
			'jeito_texto'          => 'More than just rules, these principles guide how we work every day.',
			'jeito_item_1_titulo'  => 'Transparency First',
			'jeito_item_1_texto'   => 'Even when it is difficult, we choose to speak and listen openly.',
			'jeito_item_2_titulo'  => 'Ownership',
			'jeito_item_2_texto'   => 'We take ownership of our customers’ and our company’s challenges.',
			'jeito_item_3_titulo'  => 'Active Listening',
			'jeito_item_3_texto'   => 'We ask for help, welcome feedback, and change course when it makes sense.',
			'jeito_item_4_titulo'  => 'Technical Expertise',
			'jeito_item_4_texto'   => 'We study, document, and keep records. Learning is part of the job.',
			'jeito_item_5_titulo'  => 'Knowledge Sharing',
			'jeito_item_5_texto'   => 'We share knowledge, time, and opportunities.',
			'jeito_botao'          => $this->link_traduzido( 'View Open Positions', 'https://cliconsultoria.inhire.app/vagas' ),
			'tc_blog_titulo'       => 'Learn More About CLI',
		);
	}

	/* =====================================================================
	   CLI SIGNATURE
	   ===================================================================== */

	/**
	 * Campos de texto da página CLI Signature em inglês.
	 *
	 * @return array<string,mixed>
	 */
	protected function texto_en_cli_signature() {
		return array(
			'cs_hero_eyebrow'          => 'CLI SIGNATURE',
			'cs_hero_titulo'           => 'Critical projects demand more than execution. They demand a signature.',
			'cs_hero_texto'            => 'CLI Connect’s premium offering for companies running mission-critical projects, with dedicated specialists, executive governance, and ongoing oversight.',
			'cs_hero_botao'            => $this->link_traduzido( 'Schedule a demo', '/contato/' ),
			'cs_cenarios_eyebrow'      => 'When the challenge demands more',
			'cs_cenarios_titulo'       => 'Who is CLI Signature for?',
			'cs_cenarios_texto'        => 'Ideal for companies operating in highly complex environments that require specialized support.',
			'cs_cenarios_1_titulo'     => 'Digital Transformation',
			'cs_cenarios_1_texto'      => 'Architecture modernization, legacy system replacement, new digital channels, and omnichannel customer journeys.',
			'cs_cenarios_2_titulo'     => 'Mission-Critical Integrations',
			'cs_cenarios_2_texto'      => 'SAP, Salesforce, TOTVS, ERPs, CRMs, e-commerce, tax systems, data, APIs, and business platforms.',
			'cs_cenarios_3_titulo'     => 'Complex Environments',
			'cs_cenarios_3_texto'      => 'Integrations that require stability, traceability, and ongoing support.',
			'cs_cenarios_4_titulo'     => 'Multiple Stakeholders',
			'cs_cenarios_4_texto'      => 'IT, business teams, vendors, consulting firms, internal squads, and executive teams.',
			'cs_cenarios_5_titulo'     => 'Strategic Initiatives',
			'cs_cenarios_5_texto'      => 'Roadmaps, prioritization, risk management, architecture, SLAs, and executive communication.',
			'cs_cenarios_6_titulo'     => 'Mission-Critical Operations',
			'cs_cenarios_6_texto'      => 'Processes that cannot tolerate downtime and require monitoring, governance, and rapid response.',
			'cs_pilares_eyebrow'       => 'enterprise model',
			'cs_pilares_titulo'        => 'The CLI Connect enterprise experience',
			'cs_pilares_texto'         => 'CLI Signature enhances the CLI Connect experience with dedicated governance, executive-level service, and continuous improvement for strategic operations.',
			'cs_pilares_1_titulo'      => 'CLI Technical Excellence',
			'cs_pilares_1_texto'       => 'Specialists in integrations, APIs, data, AI, iPaaS, Salesforce, SAP, ERPs, tax systems, and enterprise platforms.',
			'cs_pilares_2_titulo'      => 'Executive Governance',
			'cs_pilares_2_texto'       => 'Regular governance meetings, performance metrics, strategic oversight, and planned improvements.',
			'cs_pilares_3_titulo'      => 'Dedicated Support',
			'cs_pilares_3_texto'       => 'Dedicated Project/Relationship Manager and Architect to ensure sound technical decisions aligned with business goals.',
			'cs_diferenciais_titulo_1' => 'More than a platform.',
			'cs_diferenciais_titulo_2' => 'An operation with continuous oversight.',
			'cs_diferenciais_texto'    => 'CLI Signature enhances the CLI Connect experience with dedicated governance, executive-level service, and continuous improvement for strategic operations.',
			'cs_diferenciais_1_titulo' => 'Dedicated Specialists',
			'cs_diferenciais_1_texto'  => 'Professionals who work closely with your team to oversee your operations.',
			'cs_diferenciais_2_titulo' => 'Executive Governance',
			'cs_diferenciais_2_texto'  => 'Meetings, performance metrics, and planned improvements.',
			'cs_diferenciais_3_titulo' => 'Priority Support',
			'cs_diferenciais_3_texto'  => 'Dedicated workflows for critical requests.',
			'cs_diferenciais_4_titulo' => 'Continuous Improvement',
			'cs_diferenciais_4_texto'  => 'New integrations and enhancements are included in the service.',
			'cs_diferenciais_5_titulo' => 'Monitoring',
			'cs_diferenciais_5_texto'  => 'Continuous visibility across your entire operation.',
			'cs_diferenciais_6_titulo' => 'Operational Excellence',
			'cs_diferenciais_6_texto'  => 'Best practices from architecture design through ongoing operational support.',
			'cs_operacao_eyebrow'      => 'Managed Operations',
			'cs_operacao_titulo_1'     => 'Ensure continuous operations',
			'cs_operacao_titulo_2'     => 'that are ready to evolve',
			'cs_operacao_texto'        => 'Rely on a structured operation to maintain, monitor, and continuously improve your environment, with agreed-upon SLAs, operational governance, and defined processes for greater predictability and efficiency.',
			'cs_operacao_1_titulo'     => 'Service Catalog',
			'cs_operacao_1_texto'      => 'Benefit from structured support with agreed-upon SLAs, priority based on criticality, and organized request management.',
			'cs_operacao_2_titulo'     => 'Incident Management',
			'cs_operacao_2_texto'      => 'Resolve incidents quickly, with traceability and metrics that provide visibility into support performance.',
			'cs_operacao_3_titulo'     => 'Continuous Enhancements',
			'cs_operacao_3_texto'      => 'Continuously improve your environment through operational monitoring, planned enhancements, and an always up-to-date knowledge base.',
			'cs_operacao_4_titulo'     => 'Documentation',
			'cs_operacao_4_texto'      => 'Maintain comprehensive technical documentation and an organized knowledge base to ensure operational continuity and standardization.',
			'cs_gestor_titulo'         => 'Dedicated Project and Relationship Manager',
			'cs_gestor_texto'          => 'Get a dedicated point of contact to oversee your customer journey. Set priorities, lead governance meetings effectively, and ensure clear, seamless communication across business, technology, and operations.',
			'cs_gestor_botao'          => $this->link_traduzido( 'Schedule a demo', '/contato/' ),
			'cs_gestor_1_titulo'       => 'Roadmap Tracking',
			'cs_gestor_2_titulo'       => 'Backlog Governance',
			'cs_gestor_3_titulo'       => 'Executive and Operational Meetings',
			'cs_gestor_4_titulo'       => 'Priority Management',
			'cs_gestor_5_titulo'       => 'Stakeholder Communication',
			'cs_gestor_6_titulo'       => 'SLA and KPI Tracking',
			'cs_gestor_7_titulo'       => 'Continuous Improvement Plan',
			'cs_arquiteto_titulo'      => 'Dedicated Architect',
			'cs_arquiteto_texto'       => 'A senior specialist responsible for ensuring technical decisions align with your company’s strategy, scalability, security, and long-term growth.',
			'cs_arquiteto_botao'       => $this->link_traduzido( 'Schedule a demo', '/contato/' ),
			'cs_arquiteto_1_titulo'    => 'Architecture Design',
			'cs_arquiteto_2_titulo'    => 'Technical Solution Reviews',
			'cs_arquiteto_3_titulo'    => 'Standards Definition',
			'cs_arquiteto_4_titulo'    => 'Support for Critical Decisions',
			'cs_arquiteto_5_titulo'    => 'API and Integration Strategy',
			'cs_arquiteto_6_titulo'    => 'Technical Risk Assessment',
			'cs_arquiteto_7_titulo'    => 'Modernization Roadmap',
		);
	}

	/* =====================================================================
	   CLI CONNECT
	   ===================================================================== */

	/**
	 * Campos de texto da página CLI Connect em inglês.
	 *
	 * @return array<string,mixed>
	 */
	protected function texto_en_cli_connect() {
		return array(
			'cc_hero_titulo'          => 'Integrations that keep your',
			'cc_hero_titulo_destaque' => 'operations moving',
			'cc_hero_texto'           => 'Connect SAP, ERPs, CRMs, and mission-critical applications on a platform built for real-time operations. Automate business events with security, continuous monitoring, and one fixed monthly fee.',
			'cc_hero_botao'           => $this->link_traduzido( 'Schedule a Demo', '/contato/' ),
			'cc_brands_titulo'        => 'Leading companies trust CLI',
			'cc_solucao_titulo'       => 'Everything you need in one solution',
			'cc_solucao_1_titulo'     => 'Global Platform',
			'cc_solucao_1_texto'      => 'Platform license included to connect systems securely and at scale, using globally recognized technology.',
			'cc_solucao_1_bullet_1'   => 'License included',
			'cc_solucao_1_bullet_2'   => 'Powered by Boomi',
			'cc_solucao_1_bullet_3'   => 'Enterprise scalability',
			'cc_solucao_2_titulo'     => 'Managed Service Included',
			'cc_solucao_2_texto'      => 'Your operations keep evolving after implementation. Request enhancements, new projects, and ongoing support—all under the same monthly fee.',
			'cc_solucao_2_bullet_1'   => 'New projects on demand',
			'cc_solucao_2_bullet_2'   => 'Continuous improvements',
			'cc_solucao_2_bullet_3'   => 'Incident management',
			'cc_solucao_3_titulo'     => 'Integration Library',
			'cc_solucao_3_texto'      => 'Get started faster with ready-to-use integrations and connectors for leading business systems.',
			'cc_solucao_3_bullet_1'   => 'Ready-to-use connectors',
			'cc_solucao_3_bullet_2'   => 'Widely used systems',
			'cc_solucao_3_bullet_3'   => 'Faster implementation',
			'cc_impl_eyebrow'         => 'Fast Implementation',
			'cc_impl_titulo'          => 'Less development time.',
			'cc_impl_titulo_2'        => 'Faster business results.',
			'cc_impl_texto'           => 'Reduce the technical effort required to integrate SAP and deliver new projects faster and with greater quality.',
			'cc_impl_sem_label'       => 'Without CLI Connect',
			'cc_impl_sem_tempo'       => '1 Month',
			'cc_impl_sem_etapa_1'     => 'Submit request',
			'cc_impl_sem_etapa_2'     => 'Define requirements',
			'cc_impl_sem_etapa_3'     => 'Wait for development',
			'cc_impl_sem_etapa_4'     => 'Transfer data',
			'cc_impl_sem_etapa_5'     => 'Data available',
			'cc_impl_sem_etapa_6'     => 'Maintenance',
			'cc_impl_sem_etapa_7'     => 'Testing and QA',
			'cc_impl_com_label'       => 'With CLI Connect',
			'cc_impl_com_tempo'       => '5 Days',
			'cc_impl_com_etapa_1'     => 'Submit request',
			'cc_impl_com_etapa_2'     => 'Define requirements',
			'cc_impl_com_etapa_3'     => 'Data available',
			'cc_boomi_eyebrow'        => 'Global platform',
			'cc_boomi_titulo'         => 'World-class technology with support for the Brazilian market',
			'cc_boomi_texto'          => 'With CLI Connect, you get access to the same platform global enterprises use to integrate their systems, with the added benefits of specialized support for the Brazilian market, affordable pricing, and an included managed service.',
			'cc_boomi_logos_texto'    => 'Companies using Boomi',
			'cc_boomi_logos_clientes' => array_values(
				array_filter(
					array(
						$this->id_do_seed( 'cliente:cargill', 'cli_cliente' ),
						$this->id_do_seed( 'cliente:cisco', 'cli_cliente' ),
						$this->id_do_seed( 'cliente:dell', 'cli_cliente' ),
					)
				)
			),
			'cc_operacoes_eyebrow'    => 'Mission-Critical Operations',
			'cc_operacoes_titulo'     => 'Some integrations',
			'cc_operacoes_titulo_2'   => 'simply cannot fail',
			'cc_operacoes_texto'      => 'Protect mission-critical processes with integrations designed for continuous operation without disrupting your business.',
			'cc_operacoes_bullet_1'   => 'Industrial processes running continuously',
			'cc_operacoes_bullet_2'   => 'Orders, quotes, and invoicing without errors or delays',
			'cc_operacoes_bullet_3'   => 'Transactions and operations without interruptions',
			'cc_dashboard_eyebrow'    => 'Monitor in real time',
			'cc_dashboard_titulo'     => 'Monitor every integration and submit new requests in one place',
			'cc_dashboard_texto'      => 'Track project progress, monitor requests, and submit new requirements whenever needed. Everything is centralized in a portal designed to keep your operations continuously improving.',
			'cc_dashboard_botao'      => $this->link_traduzido( 'Schedule a Demo', '#' ),
			'cc_dep_cargo'            => 'Head of Digital and Technology at Panasonic',
			'cc_dep_texto'            => 'I used to talk about response times in seconds. Today I\'m talking about milliseconds.',
			'cc_dep_botao'            => $this->link_traduzido( 'Read the case study', $this->caminho_do_case( 'panasonic' ) ),
			'cc_dif_eyebrow'          => 'OUR DIFFERENTIATORS',
			'cc_dif_titulo'           => 'Designed to deliver continuous value',
			'cc_dif_texto'            => 'Discover what makes CLI Connect a simpler, more predictable alternative for growing operations.',
			'cc_dif_botao'            => $this->link_traduzido( 'Schedule a Demo', '/contato/' ),
			'cc_dif_row_1'            => 'No additional cost per project',
			'cc_dif_row_2'            => 'No per-execution, workflow, or message fees',
			'cc_dif_row_3'            => 'Expertise in Brazilian business systems',
			'cc_dif_row_4'            => 'A leading platform for security and compliance',
			'cc_dif_row_5'            => 'Operations monitored and managed by CLI',
			'cc_dif_row_6'            => 'Pricing tailored to the Brazilian market',
			'cc_dif_row_7'            => 'Support for complex systems',
			'cc_dif_row_8'            => 'Library of over 30,000 integrations',
			'cc_dif_row_9'            => 'Personalized, expert support',
			'cc_vantag_eyebrow'       => 'BENEFITS',
			'cc_vantag_titulo'        => 'Why choose CLI Connect',
			'cc_vantag_texto'         => 'From finance to customer service, create integrated workflows and bring all your company information together on a single screen, without the complexity.',
			'cc_vantag_1_titulo'      => 'Greater Productivity',
			'cc_vantag_1_texto'       => 'Automate repetitive tasks and free your teams to focus on more strategic, higher-value work.',
			'cc_vantag_2_titulo'      => 'Stronger Governance',
			'cc_vantag_2_texto'       => 'Define exactly what each agent can access, answer, or execute, with human approvals at critical points.',
			'cc_vantag_3_titulo'      => 'Greater Security',
			'cc_vantag_3_texto'       => 'Reduce the risk of exposing sensitive data and maintain full control over AI usage across your organization.',
			'cc_vantag_4_titulo'      => 'Better Integration',
			'cc_vantag_4_texto'       => 'Connect agents to the enterprise systems your company already uses—ERP, CRM, APIs, and internal platforms.',
			'cc_vantag_5_titulo'      => 'Greater Speed',
			'cc_vantag_5_texto'       => 'Build and deploy agents through a simple, scalable visual approach—with less reliance on IT.',
			'cc_vantag_6_titulo'      => 'Cost Control',
			'cc_vantag_6_texto'       => 'Monitor agent consumption, token usage, and operating limits to keep AI spending within budget.',
			'cc_np_eyebrow'           => 'IN PRACTICE',
			'cc_np_titulo'            => 'Talk to your data. The agent handles the rest.',
			'cc_np_texto'             => 'Ask questions, run processes, and get answers based on your operational data.',
			'cc_np_bullet_1'          => 'Query multiple systems simultaneously',
			'cc_np_bullet_2'          => 'Execute workflows without manual intervention',
			'cc_np_bullet_3'          => 'Maintain a complete operational history',
			'cc_parceiro_eyebrow'     => 'TIME SAVINGS',
			'cc_parceiro_titulo'      => 'Integrate your systems with far less time and technical effort',
			'cc_parceiro_texto'       => 'With CLI Connect, you eliminate the complexity and lengthy development cycles of traditional approaches, enabling integrations up to 5 times faster than traditional development-based solutions.',
			'cc_parceiro_esq_titulo'  => 'CLI Connect',
			'cc_parceiro_esq_sub'     => 'Ready-to-use integrations with automated events and no development effort',
			'cc_parceiro_esq_item_1'  => 'Prebuilt, ready-to-use connectors',
			'cc_parceiro_esq_item_2'  => 'Automated, bidirectional events',
			'cc_parceiro_esq_item_3'  => 'Low-code configuration',
			'cc_parceiro_esq_item_4'  => 'Fast, secure implementation',
			'cc_parceiro_dir_titulo'  => 'Development',
			'cc_parceiro_dir_sub'     => 'Traditional approach with more steps, dependencies, and technical effort',
			'cc_parceiro_dir_item_1'  => 'Custom code development in SAP',
			'cc_parceiro_dir_item_2'  => 'Testing and fixes in SAP',
			'cc_parceiro_dir_item_3'  => 'Reliance on specialized resources',
			'cc_parceiro_dir_item_4'  => 'Long development cycles',
			'cc_parceiro_destaque'    => 'Integrations delivered up to <strong>5 times faster</strong>, with greater quality and security.',
		);
	}

	/* =====================================================================
	   INTEGRAÇÃO SAP
	   ===================================================================== */

	/**
	 * Campos de texto da página Integração SAP em inglês.
	 *
	 * @return array<string,mixed>
	 */
	protected function texto_en_integracao_sap() {
		return array(
			'sap_hero_titulo_azul'   => 'Expand SAP Capabilities',
			'sap_hero_titulo_escuro' => 'Without Adding Operational Complexity',
			'sap_hero_texto'         => 'Connect your SAP S/4HANA and other critical systems with an architecture built for complex operations, automated events, and continuous evolution.',
			'sap_hero_botao'         => $this->link_traduzido( 'Schedule a Demo', '/contato/' ),
			'sap_vel_eyebrow'        => 'save time',
			'sap_vel_titulo'         => 'Move Your Business Faster.',
			'sap_vel_texto'          => 'Reduce the technical effort required to integrate SAP and launch new projects much faster.',
			'sap_vel_sem_label'      => 'WITHOUT CLI CONNECT',
			'sap_vel_sem_tempo'      => '1 MONTH',
			'sap_vel_sem_1'          => "Submit\nrequest",
			'sap_vel_sem_2'          => "Define\nrequirements",
			'sap_vel_sem_3'          => "Wait for\ndevelopment",
			'sap_vel_sem_4'          => "Data\ntransfer",
			'sap_vel_sem_5'          => "Data\navailable",
			'sap_vel_sem_6'          => 'Maintenance',
			'sap_vel_sem_7'          => 'Testing and QA',
			'sap_vel_com_label'      => 'WITH CLI CONNECT',
			'sap_vel_com_tempo'      => '5 DAYS',
			'sap_vel_com_1'          => "Submit\nrequest",
			'sap_vel_com_2'          => "Define\nrequirements",
			'sap_vel_com_3'          => "Data\navailable",
			'sap_con_eyebrow'        => 'INTEGRATED SAP',
			'sap_con_titulo'         => "Your SAP Environment,\nReady for What's Next",
			'sap_con_texto'          => 'Integrate modern applications, digital platforms, and AI initiatives without compromising the stability of critical business processes.',
			'sap_sin_eyebrow'        => 'SYNCHRONIZED SAP',
			'sap_sin_titulo'         => "Automatic updates\nwhenever something changes in SAP",
			'sap_sin_texto'          => 'Orders, master data, inventory, and other information are automatically synchronized across connected systems, keeping operations up to date without manual processes.',
			'sap_rec_eyebrow'        => 'FREE UP RESOURCES',
			'sap_rec_titulo'         => 'Reduce Work Hours',
			'sap_rec_texto'          => 'Avoid lengthy development projects when connecting new systems and processes.',
			'sap_rec_metrica_numero' => '65%',
			'sap_rec_metrica_label'  => 'reduction in work hours',
			'sap_dep_cargo'          => 'Head of Digital and Technology at Panasonic',
			'sap_dep_frase'          => '"I used to talk about response times in seconds. Today I\'m talking about milliseconds."',
			'sap_dep_botao'          => $this->link_traduzido( 'View case study', $this->caminho_do_case( 'panasonic' ) ),
			'sap_sis_titulo'         => "Connect SAP to the systems\nthat power your operations",
			'sap_sis_subtitulo'      => 'Integrate and govern your operations, regardless of the technology you use',
			'sap_sis_1'              => 'CRM',
			'sap_sis_2'              => 'E-commerce',
			'sap_sis_3'              => 'Tax',
			'sap_sis_4'              => 'Marketplace',
			'sap_sis_5'              => 'BI',
			'sap_sis_6'              => 'Finance',
			'sap_sis_7'              => 'HR',
			'sap_sis_8'              => 'Websites',
			'sap_sis_9'              => 'Applications',
			'sap_sis_10'             => 'AI Agent',
			'sap_cc_eyebrow'         => 'PRESERVE YOUR CLEAN CORE',
			'sap_cc_titulo'          => 'Make the Most of Your Standard SAP Functionality',
			'sap_cc_texto'           => 'Tailored innovation without compromising your core. Preserve your Clean Core and upgrade SAP with confidence.',
			'sap_cc_1_titulo'        => 'Agile Implementation',
			'sap_cc_1_texto'         => 'Plug-and-play solutions that connect natively to SAP, reducing setup time from months to weeks.',
			'sap_cc_2_titulo'        => 'Hassle-Free Upgrades',
			'sap_cc_2_texto'         => 'Upgrade SAP to the latest versions without breaking customizations or disrupting operations.',
			'sap_cc_3_titulo'        => 'Lower Maintenance Costs',
			'sap_cc_3_texto'         => 'Eliminate excessive maintenance and testing costs for custom ("Z") code with every new SAP release cycle.',
			'sap_int_eyebrow'        => 'INCLUDED INTEGRATIONS',
			'sap_int_titulo'         => "Connect faster with templates\nproven in real-world environments",
			'sap_int_botao'          => $this->link_traduzido( 'Schedule a Demo', '/contato/' ),
			'sap_int_nota'           => 'Over 30,000 ready-to-use integrations',
			'sap_int_1_titulo'       => 'SAP + Salesforce',
			'sap_int_1_desc'         => 'Sales and customer service synchronization.',
			'sap_int_2_titulo'       => 'SAP + VTEX',
			'sap_int_2_desc'         => 'Orders, customers, inventory, and billing.',
			'sap_int_3_titulo'       => 'SAP + RD Station',
			'sap_int_3_desc'         => 'Marketing and sales aligned.',
			'sap_int_4_titulo'       => 'SAP + Senior',
			'sap_int_4_desc'         => 'HR and payroll automatically synchronized.',
			'sap_int_5_titulo'       => 'SAP + Sankhya',
			'sap_int_5_desc'         => 'Cross-ERP processes without rework.',
			'sap_int_6_titulo'       => 'SAP + Thomson Reuters',
			'sap_int_6_desc'         => 'Tax compliance processes always connected.',
			'sap_int_7_titulo'       => 'SAP + MV Saúde',
			'sap_int_7_desc'         => 'Connected clinical and financial data.',
			'sap_int_8_titulo'       => 'SAP + Tasy',
			'sap_int_8_desc'         => 'Synchronized hospital data.',
			'sap_mig_titulo'         => 'Your SAP S/4HANA Migration, with Zero Risk and No Surprises',
			'sap_mig_texto'          => 'Support for SAP ECC ends in 2027. Plan your transition now and work with leading industry specialists.',
			'sap_mig_botao'          => $this->link_traduzido( 'Migrate Now', '/contato/' ),
			'sap_ben_eyebrow'        => 'BENEFITS',
			'sap_ben_titulo'         => 'The Benefits of CLI Connect for Your SAP Environment',
			'sap_ben_botao'          => $this->link_traduzido( 'Contact Us', '/contato/' ),
			'sap_ben_1_rotulo'       => '01 - SAP Expertise',
			'sap_ben_1_desc'         => 'Experience delivering SAP S/4HANA integration projects.',
			'sap_ben_2_rotulo'       => '02 - Managed Service',
			'sap_ben_2_desc'         => 'Continuous monitoring, specialized support, and constant evolution of your integration platform.',
			'sap_ben_3_rotulo'       => '03 - Predictable Monthly Pricing',
			'sap_ben_3_desc'         => 'Subscription-based contracting model with fixed, predictable costs and no budget surprises.',
			'sap_ben_4_rotulo'       => '04 - Ready-to-Use Connectors',
			'sap_ben_4_desc'         => 'More than 30,000 connectors ready for immediate use, accelerating deployment time.',
			'sap_ben_5_rotulo'       => '05 - Operational Governance',
			'sap_ben_5_desc'         => 'Full visibility into integration flows with traceability, alerts, and centralized management.',
			'sap_ben_6_rotulo'       => '06 - Global Leading Platform',
			'sap_ben_6_desc'         => 'Boomi technology — a leader in the Gartner Magic Quadrant for integration platforms.',
			'sap_aut_eyebrow'        => 'AUTOMATED EVENTS',
			'sap_aut_titulo'         => "Turn SAP Events\ninto Automated Actions",
			'sap_aut_texto'          => "Integrate SAP into your operations and turn events into automated actions\nwithout manual intervention.",
			'sap_aut_1_etapa1'       => 'Order Approved in SAP',
			'sap_aut_1_etapa2'       => 'Billing Initiated',
			'sap_aut_1_etapa3'       => 'Customer Notified',
			'sap_aut_2_etapa1'       => 'Product Updated',
			'sap_aut_2_etapa2'       => 'Channels Synchronized',
			'sap_aut_2_etapa3'       => 'Operations Updated',
			'sap_aut_3_etapa1'       => 'Low Inventory',
			'sap_aut_3_etapa2'       => 'Supplier Contacted',
			'sap_aut_3_etapa3'       => 'Replenishment Initiated',
			'sap_aut_4_etapa1'       => 'New Regulation',
			'sap_aut_4_etapa2'       => 'Impacts Identified',
			'sap_aut_4_etapa3'       => 'Teams Notified',
			'sap_aut_5_etapa1'       => 'Metric Below Target',
			'sap_aut_5_etapa2'       => 'Manager Alerted',
			'sap_aut_5_etapa3'       => 'Action Plan Started',
			'sap_faq_eyebrow'        => 'FAQ',
			'sap_faq_titulo'         => 'Frequently Asked Questions',
			'sap_faq_1_pergunta'     => 'Does CLI Connect work with on-premises and cloud SAP S/4HANA environments?',
			'sap_faq_1_resposta'     => 'Yes. The CLI Connect platform works with SAP S/4HANA environments both on-premises and in the cloud (including SAP BTP), giving you flexibility whatever infrastructure your company has chosen.',
			'sap_faq_2_pergunta'     => 'Is ABAP development required to connect SAP S/4HANA?',
			'sap_faq_2_resposta'     => 'No. CLI Connect uses native connectors and standard SAP APIs, removing the need for ABAP development. That preserves your SAP Clean Core and cuts deployment cost and time dramatically.',
			'sap_faq_3_pergunta'     => 'How long does it take to get the first integration up and running?',
			'sap_faq_3_resposta'     => 'With the ready-made CLI Connect templates, the first integration can go live in up to 5 working days, depending on how complex the process is. Our team follows the whole configuration and testing process.',
		);
	}

	/* =====================================================================
	   POLÍTICA DE PRIVACIDADE
	   ===================================================================== */

	/**
	 * Campos de texto da Política de Privacidade em inglês.
	 *
	 * @return array<string,mixed>
	 */
	protected function texto_en_privacidade() {
		return array(
			'pv_titulo'        => 'Privacy Policy',
			'pv_lead'          => 'This policy explains which personal data CLI Connect collects, why we collect it and what rights you have over it.',
			'pv_atualizado_em' => 'Last updated on August 28, 2026',
			'pv_corpo'         => '<p><strong>Draft pending legal review.</strong> The structure below covers the sections required by the Brazilian data protection law (LGPD, Law 13.709/2018) and must be reviewed and approved by CLI legal before final publication. The text is editable in the admin, with no deploy needed.</p>
<h2>1. Who controls your data</h2>
<p>CLI Connect is the controller of the personal data processed on this website and decides how and why it is used. Contact details for privacy matters are in the last section of this policy.</p>
<h2>2. What data we collect</h2>
<p>We collect only what we need in order to answer the people who reach out to us and to understand how the site is used:</p>
<ul>
<li><strong>Data you provide:</strong> name, e-mail, phone number and the content of the message sent through the forms on this site.</li>
<li><strong>Browsing data:</strong> pages visited, traffic source and technical information about your browser, collected through cookies and analytics tools.</li>
</ul>
<h2>3. Why we use it</h2>
<ul>
<li>To answer contact requests, proposals and demo bookings.</li>
<li>To send communications about our services, when you agree to receive them.</li>
<li>To understand how the site is used and improve the browsing experience.</li>
<li>To comply with legal and regulatory obligations.</li>
</ul>
<h2>4. Legal bases</h2>
<p>Processing relies on the data subject\'s consent, on the performance of a contract or preliminary procedures requested by the data subject, on compliance with a legal obligation and on the legitimate interest of CLI Connect, always within the limits of article 7 of the LGPD.</p>
<h2>5. Who we share it with</h2>
<p>We do not sell personal data. We share information only with suppliers that operate on our behalf — hosting, e-mail, CRM and analytics tools — always under contract and limited to what the service requires, or when required by a competent authority.</p>
<h2>6. Cookies</h2>
<p>We use cookies to keep the site working, remember preferences and measure audience. You can block or delete cookies in your browser settings; some features may stop working properly.</p>
<h2>7. How long we keep it</h2>
<p>We keep data for as long as the purposes in this policy require, or for the periods required by law. Once the purpose is fulfilled and the legal periods have expired, data is deleted or anonymised.</p>
<h2>8. Your rights</h2>
<p>The LGPD gives you the right to confirm that processing exists, access your data, correct incomplete or outdated data, request anonymisation, blocking or deletion, request portability, withdraw consent and be informed about who we share your data with. To exercise any of them, use the contact below.</p>
<h2>9. Security</h2>
<p>We apply technical and administrative measures to protect personal data against unauthorised access, loss, alteration or improper disclosure.</p>
<h2>10. Changes to this policy</h2>
<p>This policy may be updated at any time. The date of the latest update is shown at the top of this page.</p>
<h2>11. Talk to us about privacy</h2>
<p>Questions or requests about your personal data can be sent to <a href="mailto:atendimento@cliconsultoria.com.br">atendimento@cliconsultoria.com.br</a>.</p>',
		);
	}

	/* =====================================================================
	   UTILITÁRIOS
	   ===================================================================== */


	/* =====================================================================
	   PROGRAMA DE PARCEIROS
	   ===================================================================== */

	/**
	 * Campos de texto da página Programa de Parceiros em inglês.
	 *
	 * Ícones, imagens, quantidade de logos e a lista de FAQ são copiados do
	 * original (a FAQ já traduzida, ver traduzir_idioma()).
	 *
	 * @return array<string,mixed>
	 */
	protected function texto_en_programa_de_parceiros() {
		$quero_ser_parceiro = $this->link_traduzido( 'Become a partner', '/contato/' );

		return array(
			'pp_hero_eyebrow'            => 'PARTNER PROGRAM',
			'pp_hero_titulo'             => 'Earn 10% in recurring monthly revenue',
			'pp_hero_texto'              => 'Refer integration, automation and data opportunities to CLI Connect, add more value for your clients and *earn 10%* of the net monthly revenue.',
			'pp_hero_botao'              => $quero_ser_parceiro,
			'pp_hero_botao_2'            => $this->link_traduzido( 'How it works', '#como-funciona' ),
			'pp_hero_metrica_1_numero'   => '10%',
			'pp_hero_metrica_1_rotulo'   => 'Monthly revenue',
			'pp_hero_metrica_2_numero'   => '5 days',
			'pp_hero_metrica_2_rotulo'   => 'To the first solution',
			'pp_hero_metrica_3_numero'   => '30k+',
			'pp_hero_metrica_3_rotulo'   => 'Ready-made integrations',
			'pp_parceria_eyebrow'        => 'PARTNERSHIP',
			'pp_parceria_titulo'         => 'Grow your client portfolio with new capabilities',
			'pp_parceria_texto'          => 'Meet complex data, automation and technology demands in the accounts you already have or with new clients.',
			'pp_parceria_1_titulo'       => 'Broaden your offering',
			'pp_parceria_1_texto'        => 'Meet new demands from your portfolio with CLI’s solutions and technical capacity.',
			'pp_parceria_2_titulo'       => 'Focus on what matters',
			'pp_parceria_2_texto'        => 'There is no need to build a new specialised structure for every complementary demand.',
			'pp_parceria_3_titulo'       => 'Create new revenue',
			'pp_parceria_3_texto'        => 'Turn the deals sourced through the partnership into a recurring revenue stream.',
			'pp_como_titulo'             => 'How it works',
			'pp_como_1_titulo'           => 'Identify',
			'pp_como_1_texto'            => 'Find a demand in your portfolio that CLI Connect can meet.',
			'pp_como_2_titulo'           => 'Register',
			'pp_como_2_texto'            => 'Present the opportunity to CLI Connect and register it following the program process.',
			'pp_como_3_titulo'           => 'Develop',
			'pp_como_3_texto'            => 'CLI Connect and the partner work the opportunity together until the client signs.',
			'pp_como_4_titulo'           => 'Get paid',
			'pp_como_4_texto'            => 'Once the client pays, the commission is calculated under the partnership rules.',
			'pp_perfil_eyebrow'          => 'PARTNER PROFILE',
			'pp_perfil_titulo'           => 'For those who want to broaden their offering',
			'pp_perfil_texto'            => 'Add new technology fronts to your projects with CLI Connect’s technical support, adding capacity to your operation.',
			'pp_perfil_1_titulo'         => 'Consultancies',
			'pp_perfil_1_texto'          => 'Expand your reach with complementary technology capabilities.',
			'pp_perfil_2_titulo'         => 'Integrators and software houses',
			'pp_perfil_2_texto'          => 'Take on projects that require connections to external systems and environments.',
			'pp_perfil_3_titulo'         => 'Agencies',
			'pp_perfil_3_texto'          => 'Extend your delivery to the technical demands that arise in your clients’ operations.',
			'pp_perfil_4_titulo'         => 'Resellers and technology companies',
			'pp_perfil_4_texto'          => 'Add new solutions to your portfolio without having to build all the expertise in-house.',
			'pp_estrutura_titulo'        => "You find the opportunity.\nCLI delivers the structure.",
			'pp_estrutura_texto'         => 'Broaden what you offer your clients with a specialised structure to develop, deploy and sustain new solutions.',
			'pp_estrutura_1_titulo'      => 'Technology',
			'pp_estrutura_1_texto'       => 'The Boomi platform and our own capabilities to handle different integration, automation and data scenarios.',
			'pp_estrutura_2_titulo'      => 'Specialists',
			'pp_estrutura_2_texto'       => 'A dedicated technical team to design, build and deploy each solution together with you.',
			'pp_estrutura_3_titulo'      => 'Operations',
			'pp_estrutura_3_texto'       => 'Monitoring, support and ongoing maintenance of the integrations once the project goes live.',
			'pp_estrutura_4_titulo'      => 'Governance',
			'pp_estrutura_4_texto'       => 'Processes, documentation and access control that bring security and compliance to every delivery.',
			'pp_atuacao_eyebrow'         => 'JOINT WORK',
			'pp_atuacao_titulo'          => 'Focus on what you already do best',
			'pp_atuacao_texto'           => 'Spot opportunities in your portfolio, connect CLI Connect to your clients and take part in the commercial process. We bring the capacity needed to make the solution happen.',
			'pp_atuacao_parceiro_rotulo' => 'RESPONSIBILITIES',
			'pp_atuacao_parceiro_titulo' => 'You',
			'pp_atuacao_parceiro_tag'    => 'Partner',
			'pp_atuacao_parceiro_1'      => 'Spot opportunities in your portfolio',
			'pp_atuacao_parceiro_2'      => 'Present the opportunities to CLI Connect',
			'pp_atuacao_parceiro_3'      => 'Take part in the commercial process',
			'pp_atuacao_parceiro_rodape' => 'Full focus on the relationship and on sourcing the deal.',
			'pp_atuacao_cli_selo'        => 'TECHNICAL OPERATIONS',
			'pp_atuacao_cli_rotulo'      => 'RESPONSIBILITIES',
			'pp_atuacao_cli_titulo'      => 'CLI Connect',
			'pp_atuacao_cli_tag'         => 'Hub & Infra',
			'pp_atuacao_cli_1'           => 'Assesses and approves the opportunity',
			'pp_atuacao_cli_2'           => 'Structures the solution',
			'pp_atuacao_cli_3'           => 'Approves the commercial proposal',
			'pp_atuacao_cli_4'           => 'Signs and invoices the end client',
			'pp_atuacao_cli_5'           => 'Runs the CLI Connect services',
			'pp_atuacao_cli_6'           => 'Calculates and pays the commission',
			'pp_atuacao_cli_rodape'      => 'Compliance, invoicing and operational support guaranteed.',
			'pp_faq_eyebrow'             => 'FAQ',
			'pp_faq_titulo'              => 'Frequently Asked Questions',
			'pp_cta_eyebrow'             => 'NEXT STEP',
			'pp_cta_titulo'              => 'Ready to turn your portfolio into recurring revenue?',
			'pp_cta_texto'               => 'Talk to our corporate consultants and get the full partnership documentation.',
			'pp_cta_botao'               => $quero_ser_parceiro,
		);
	}

	/* =====================================================================
	   CLI FLOW
	   ===================================================================== */

	/**
	 * Campos de texto da página CLI Flow em inglês.
	 *
	 * Os dados dos mockups (valores, códigos, nomes de clientes) seguem os do
	 * português, só com a formatação de número do inglês.
	 *
	 * @return array<string,mixed>
	 */
	protected function texto_en_cli_flow() {
		$demo = $this->link_traduzido( 'Book a demo', '/contato/' );

		return array(
			// 1. Hero.
			'cf_hero_eyebrow'           => 'CLI Flow - powered by Boomi',
			'cf_hero_titulo'            => 'Build the screens your flow is missing',
			'cf_hero_titulo_destaque'   => 'already integrated with your systems',
			'cf_hero_texto'             => '<strong>Leave email and spreadsheets behind:</strong> build portals, registrations and approvals with no code. And, if you prefer, CLI designs them with you.',
			'cf_hero_botao_1'           => $demo,
			'cf_hero_botao_2'           => array(
				'title'  => 'See how it works',
				'url'    => '#como-funciona',
				'target' => '',
			),
			'cf_hero_logos_label'       => 'Integrated with your systems',

			// 2. Mockup.
			'cf_mockup_ampliar'         => 'Enlarge screen',
			'cf_mockup_legenda'         => 'Most requested examples',
			'cf_mockup_1_label'         => 'Customer Portal',
			'cf_mockup_2_label'         => 'Supplier Portal',
			'cf_mockup_3_label'         => 'Product Registration',

			// 4. Dores.
			'cf_dores_titulo'           => 'Which of these is holding your team back?',
			'cf_dores_1_citacao'        => 'An order stuck in an approval level nobody can find.',
			'cf_dores_1_departamento'   => 'Procurement',
			'cf_dores_2_citacao'        => 'An invoice that does not match the order, and a late-payment fine.',
			'cf_dores_2_departamento'   => 'Finance',
			'cf_dores_3_citacao'        => 'A sale going cold while it waits for credit approval.',
			'cf_dores_3_departamento'   => 'Sales',
			'cf_dores_4_citacao'        => 'Documents in five places and a new hire who starts without access.',
			'cf_dores_4_departamento'   => 'People',
			'cf_dores_5_citacao'        => 'Supplier onboarding that takes weeks and comes back with errors.',
			'cf_dores_5_departamento'   => 'Supply',
			'cf_dores_6_citacao'        => 'Tax authority rejections fixed one by one, in a spreadsheet.',
			'cf_dores_6_departamento'   => 'Tax',

			// 6. Casos de uso.
			'cf_casos_titulo'           => 'Start with a ready-made process.',
			'cf_casos_titulo_destaque'  => 'Or design your own.',
			'cf_casos_selo_texto'       => 'Integrated with SAP',
			'cf_casos_1_departamento'   => 'Procurement and Finance',
			'cf_casos_1_1_nome'         => 'Purchase requisition',
			'cf_casos_1_2_nome'         => 'Accounts payable',
			'cf_casos_1_3_nome'         => 'Accounts receivable and collections',
			'cf_casos_1_4_nome'         => '',
			'cf_casos_1_5_nome'         => 'Expense reimbursement',
			'cf_casos_1_6_nome'         => 'Corporate travel',
			'cf_casos_2_departamento'   => 'Sales',
			'cf_casos_2_1_nome'         => 'Credit approval',
			'cf_casos_2_2_nome'         => 'Customer onboarding',
			'cf_casos_2_3_nome'         => 'Lead qualification',
			'cf_casos_2_4_nome'         => 'Satisfaction survey (NPS)',
			'cf_casos_3_departamento'   => 'Supply and Tax',
			'cf_casos_3_1_nome'         => 'Supplier qualification',
			'cf_casos_3_2_nome'         => 'Stand-alone invoice issuing',
			'cf_casos_3_3_nome'         => 'Rejected invoice correction',
			'cf_casos_4_departamento'   => 'People',
			'cf_casos_4_1_nome'         => 'Recruiting and hiring',
			'cf_casos_4_2_nome'         => 'HR requests',
			'cf_casos_4_3_nome'         => 'Offboarding',
			'cf_casos_5_departamento'   => 'IT',
			'cf_casos_5_1_nome'         => 'Access and equipment requests',
			'cf_casos_5_2_nome'         => 'Support tickets',
			'cf_casos_6_departamento'   => 'Legal',
			'cf_casos_6_1_nome'         => 'Contract approval',
			'cf_casos_6_2_nome'         => 'Summons and deadlines',

			// 7. CTA "Não achou o seu?".
			'cf_ia_titulo'              => 'Can’t find yours? Bring us the problem.',
			'cf_ia_titulo_destaque'     => 'CLI designs the solution with you.',
			'cf_ia_botao'               => $this->link_traduzido( 'Map my process', '/contato/' ),

			// 8. Cards.
			'cf_cards_1_titulo'         => 'A flow with your rules',
			'cf_cards_1_texto'          => 'Set steps, deadlines and approval levels the way your company decides.',
			'cf_cards_2_titulo'         => 'One screen that brings several systems together',
			'cf_cards_2_texto'          => 'Give your sales rep Protheus prices and contracts and HubSpot deals on the same screen.',
			'cf_cards_3_titulo'         => 'A portal for customers and suppliers',
			'cf_cards_3_texto'          => 'Receive data and certificates straight from the supplier; the record is born in the ERP.',
			'cf_cards_4_titulo'         => 'A dashboard with live data',
			'cf_cards_4_texto'          => 'Track indicators read straight from your systems, with no spreadsheet in between.',

			// 9. SAP.
			'cf_sap_eyebrow'            => 'Making your process easier',
			'cf_sap_titulo'             => 'From request to SAP',
			'cf_sap_titulo_destaque'    => 'with no retyping.',
			'cf_sap_1_titulo'           => 'Request on a screen built for your process',
			'cf_sap_1_texto'            => 'Balances, records and history from your systems are already on screen.',
			'cf_sap_2_titulo'           => 'Approve in one click, by email or in Teams',
			'cf_sap_2_texto'            => 'The AI agent checks first and delivers its opinion. AI recommends; you decide.',
			'cf_sap_3_titulo'           => 'Done: the order is already in SAP',
			'cf_sap_3_texto'            => 'When the last approval level signs off, the purchase order is created in SAP and everything stays in the history for auditing.',
			'cf_sap_botao'              => $this->link_traduzido( 'Request a demo', '/contato/' ),
			'cf_sap_card_titulo'        => 'Purchase requisition',
			'cf_sap_card_subtitulo'     => 'RC-0148 · R$ 18,450.00',
			'cf_sap_card_selo'          => 'Integrated with SAP',
			'cf_sap_card_agente'        => 'Procurement Agent pre-check · 40 s',
			'cf_sap_check_1_selo'       => 'OK',
			'cf_sap_check_1_titulo'     => 'Cost center 4102 balance',
			'cf_sap_check_1_texto'      => 'R$ 62,300 available in SAP; R$ 43,850 left after this purchase.',
			'cf_sap_check_2_selo'       => 'OK',
			'cf_sap_check_2_titulo'     => 'Qualified supplier',
			'cf_sap_check_2_texto'      => 'Rolamentos Brasil Ltda. active in the records, with no tax issues on file.',
			'cf_sap_check_3_selo'       => 'Warning',
			'cf_sap_check_3_titulo'     => 'Seal kit price 6% higher',
			'cf_sap_check_3_texto'      => 'Average of the last 3 purchases: R$ 1,180.00. Total difference: R$ 840.00.',
			'cf_sap_check_4_selo'       => 'Warning',
			'cf_sap_check_4_titulo'     => '2 quotes attached',
			'cf_sap_check_4_texto'      => 'The procurement policy requires 3 quotes above R$ 15k.',
			'cf_sap_check_5_selo'       => 'OK',
			'cf_sap_check_5_titulo'     => 'No duplicate order',
			'cf_sap_check_5_texto'      => 'No identical order for the same cost center in the last 60 days.',
			'cf_sap_card_resumo_titulo' => 'Summary for the approver',
			'cf_sap_card_resumo_texto'  => 'Purchase within budget and from a compliant supplier. I suggest approving while asking for a 3rd quote for the seal kit or a justification for the price.',
			'cf_sap_card_botao_1'       => 'Approve with caveat',
			'cf_sap_card_botao_2'       => 'Ask for a 3rd quote',
			'cf_sap_card_botao_3'       => 'Reject',

			// 10. Integrações.
			'cf_int_titulo'             => 'Your way.',
			'cf_int_titulo_destaque'    => 'Integrated with your core systems.',
			'cf_int_selo_antes'         => 'Up to',
			'cf_int_selo_depois'        => 'fewer licenses',
			'cf_int_janela_titulo'      => 'Service lookup',
			'cf_int_janela_fontes'      => 'Live data from',
			'cf_int_busca_label'        => 'Search service',
			'cf_int_busca_valor'        => 'Support',
			'cf_int_col_1'              => 'Code',
			'cf_int_col_2'              => 'Service',
			'cf_int_col_3'              => 'Price',
			'cf_int_col_4'              => 'Active contracts',
			'cf_int_col_5'              => 'Open deals',
			'cf_int_linha_1'            => 'SV-101 | Monthly technical support | R$ 2,400.00 / month | 38 | 4 deals · R$ 115k',
			'cf_int_linha_2'            => 'SV-205 | System implementation | R$ 18,000.00 | 12 | 2 deals · R$ 36k',
			'cf_int_linha_3'            => 'SV-310 | Preventive maintenance | R$ 950.00 / visit | 54 | 1 deal · R$ 11k',
			'cf_int_linha_4'            => 'SV-412 | In-company training | R$ 3,200.00 / class | 6 | —',
			'cf_int_detalhe_sub'        => 'SV-101 · R$ 2,400.00 / month',
			'cf_int_detalhe_titulo'     => 'Monthly technical support',
			'cf_int_bloco_1_titulo'     => 'Active contracts by branch',
			'cf_int_bloco_1_linhas'     => "Uberlândia | 20 contracts\nBelo Horizonte | 12 contracts\nSão Paulo | 6 contracts",
			'cf_int_bloco_2_titulo'     => 'Deals in HubSpot',
			'cf_int_bloco_2_linhas'     => "Grupo Andrade | 12 months · Proposal\nClínica Vida | 24 months · Negotiation\nEscola Horizonte | 12 months · Qualified",
			'cf_int_botao_1'            => 'Create proposal',
			'cf_int_botao_2'            => 'Open service order',
			'cf_int_legenda'            => 'Sales reps look up Protheus prices and contracts and HubSpot deals on the same screen — <strong>with no Protheus license.</strong>',

			// 11. Benefícios.
			'cf_ben_1_titulo'           => 'Unlimited users',
			'cf_ben_2_titulo'           => 'Unlimited processes',
			'cf_ben_3_titulo'           => 'Fixed monthly cost',

			// 12. Como funciona.
			'cf_dash_eyebrow'           => 'How it works',
			'cf_dash_titulo'            => 'Any screen, dashboard or process.',
			'cf_dash_titulo_destaque'   => 'Fully integrated with your systems.',
			'cf_dash_texto'             => 'People fill in and approve in CLI Flow. CLI Connect takes the data to each system, with no retyping and fewer licenses needed in those systems.',
			'cf_dash_card_titulo'       => 'Purchase requisition',
			'cf_dash_etapa_1_texto'     => 'screens and decisions',
			'cf_dash_etapa_2_texto'     => 'integration run by CLI',
			'cf_dash_etapa_3_destaque'  => 'Your systems',

			// 13. Economia.
			'cf_eco_titulo'             => 'Up to 80% fewer licenses',
			'cf_eco_titulo_destaque'    => 'in your core systems',
			'cf_eco_texto'              => 'People who only request, approve or look things up don’t need a full license in the system. They use CLI Flow, with the information from those systems right on their screen.',
			'cf_eco_card_titulo'        => 'Company with 100 users',
			'cf_eco_sem_label'          => 'Without CLI Flow',
			'cf_eco_sem_valor'          => '100 full licenses',
			'cf_eco_com_label'          => 'With CLI Flow',
			'cf_eco_com_valor'          => '20 full licenses',
			'cf_eco_com_barra'          => '80 users on CLI Flow',

			// 15. Preço.
			'cf_preco_titulo'           => 'Everything included.',
			'cf_preco_titulo_destaque'  => 'At a predictable cost.',
			'cf_preco_texto'            => 'Integration, platform and support in a single contract, with no per-user fees and no process limit.',
			'cf_preco_1_titulo'         => 'Integration included',
			'cf_preco_1_texto'          => 'Every process is born connected to your ERP, CRM and tax systems — 30,000+ ready-made integrations behind it.',
			'cf_preco_2_titulo'         => 'Runs where you need it',
			'cf_preco_2_texto'          => 'Cloud, CLI Connect Hosted with a fixed IP, or inside your network for on-premise systems.',
			'cf_preco_3_titulo'         => 'Secure by default',
			'cf_preco_3_texto'          => 'Corporate login, permissions per step and a record of who decided what.',

			// 15b. Selos.
			'cf_selos_titulo'           => 'We lead the market in compliance and security',

			// 15c. FAQ.
			'cf_faq_titulo'             => 'Frequently Asked Questions',

			// 17. CTA final.
			'cf_cta_eyebrow'            => 'Next step',
			'cf_cta_titulo'             => 'Show us your process.',
			'cf_cta_titulo_destaque'    => 'In 30 minutes it is mapped.',
			'cf_cta_texto'              => 'Bring the process that holds your team back the most, from procurement to hiring. You leave the call with the process mapped, the systems it touches and the next steps.',
			'cf_cta_botao'              => $demo,
		);
	}
}
