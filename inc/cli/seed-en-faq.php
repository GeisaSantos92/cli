<?php
/**
 * Seed — texto em inglês das FAQ das landings de solução.
 *
 * `solucao_faq_itens` é um relationship com `cli_faq`, e o CPT é traduzível:
 * sem a versão em inglês de cada pergunta, o Polylang filtra a lista por idioma
 * e a seção de FAQ **some** da landing em inglês, em silêncio. Por isso estas
 * traduções rodam antes das landings — é `traduzir_referencia()` que troca os
 * IDs do português pelos do inglês.
 *
 * As FAQ gerais da home ficam em `seed-en-cpts.php`.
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
 * Conteúdo em inglês das FAQ de solução.
 */
trait Cliconnect_Seed_En_Faq {

	/**
	 * FAQ das soluções: slug do seed => [pergunta, resposta].
	 *
	 * Agrupadas por solução, na mesma ordem em que aparecem na landing.
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	protected function faq_solucoes_en() {
		return array_merge(
			$this->faq_en_parceiros(),
			$this->faq_en_cli_flow(),
			$this->faq_en_industria(),
			$this->faq_en_departamento(),
			$this->faq_en_iniciativa(),
			$this->faq_en_tecnologia()
		);
	}

	/**
	 * FAQ das soluções de Tecnologia.
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	protected function faq_en_tecnologia() {
		return array(
			// Salesforce.
			'sf-apis'       => array(
				'Which Salesforce APIs are supported?',
				'<p>CLI Connect supports the main Salesforce REST APIs, including the REST API, Bulk API, Streaming API (Push Topics), and Subscription API (Platform Events). The API is chosen based on each integration\'s data volume and need for real-time events.</p>',
			),
			'sf-firewall'   => array(
				'Can Salesforce be integrated with an on-premises ERP without opening firewall ports?',
				'<p>Yes. CLI Connect uses Boomi Atom, an integration agent installed inside the corporate network that handles outbound communication with the cloud platform. There is no need to open inbound firewall ports, fully preserving the security of the internal infrastructure.</p>',
			),
			'sf-mulesoft'   => array(
				'How does CLI Connect compare with MuleSoft?',
				'<p>CLI Connect uses Boomi as its integration platform, which offers a low-code interface, a more predictable pricing model, and lower operating costs compared to MuleSoft. In addition, CLI Connect\'s managed model includes operation, monitoring, and ongoing support, eliminating the need for a dedicated in-house platform team.</p>',
			),
			'sf-atualizacoes' => array(
				'Do integrations continue to work after Salesforce updates?',
				'<p>Yes. Salesforce maintains backward compatibility in its versioned APIs, and CLI Connect follows each release to ensure integrations remain stable. The monitoring team validates critical flows with every update and triggers preventive support when needed.</p>',
			),
			'sf-produtos'   => array(
				'Which Salesforce products can be integrated?',
				'<p>Sales Cloud, Marketing Cloud, Service Cloud, Revenue Cloud, Data Cloud, and other Salesforce solutions can all be integrated using the same integration architecture.</p>',
			),

			// Oracle NetSuite.
			'oracle-netsuite-suiteScript'              => array(
				'How can you reduce reliance on custom SuiteScript?',
				'<p>CLI Connect uses NetSuite\'s native APIs — SuiteTalk REST/SOAP and RESTlets — to create reusable integrations without project-specific scripts. Instead of developing and maintaining SuiteScript for each integration, the platform centralizes workflows in configurable connectors, reducing the volume of custom code and maintenance effort over time.</p>',
			),
			'oracle-netsuite-subsidiarias'             => array(
				'Can the same integration be replicated for new subsidiaries?',
				'<p>Yes. With NetSuite OneWorld, CLI Connect makes it possible to replicate integrations across subsidiaries without rebuilding them. The platform manages segmentation by subsidiary, applies each entity\'s specific business rules, and standardizes financial and operational data flows globally, ensuring consistency with no additional development for each new subsidiary added.</p>',
			),
			'oracle-netsuite-tba-oauth2'               => array(
				'How does TBA/OAuth 2.0 authentication work?',
				'<p>NetSuite supports Token-Based Authentication (TBA) and OAuth 2.0 as authentication mechanisms for API integrations. CLI Connect uses these credentials to establish secure connections without storing user passwords, following corporate security best practices. Access is controlled by NetSuite roles and permissions, ensuring that each integration operates only within its authorized scope.</p>',
			),

			// SAP ECC.
			'sap-ecc-firewall'                         => array(
				'Can ECC be connected without opening firewall ports?',
				'<p>Yes. CLI Connect uses the Boomi Atom installed inside the on-premises ECC network, which establishes secure outbound connections with no inbound firewall ports. The local Runtime talks to the cloud platform over an encrypted channel, so SAP ECC stays completely isolated from the internet while still exchanging data with external systems.</p>',
			),
			'sap-ecc-cutover-s4hana'                   => array(
				'How does parallel cutover with S/4HANA work?',
				'<p>During the migration to S/4HANA, CLI Connect runs both systems at once on the same integration platform. Data flows can be routed to ECC, to S/4HANA or to both, depending on the phase of the project, so there is no need to rebuild integrations after the cutover. Transaction history and mapping rules are preserved throughout the transition.</p>',
			),
			'sap-ecc-pos-migracao'                     => array(
				'What changes in the integration after migrating to S/4HANA?',
				'<p>With CLI Connect, almost nothing has to be rebuilt. The platform abstracts the differences between the ECC RFC/BAPI and the S/4HANA OData/BAPIs, adapting the connectors automatically. Integrations with external systems such as Salesforce, e-commerce and tax platforms keep working with no change to the business flows already configured.</p>',
			),

			// SAP Business One.
			'sap-business-one-service-layer'           => array(
				'How does integration via the SAP B1 Service Layer work?',
				'<p>CLI Connect uses the official SAP Business One Service Layer REST/OData to connect corporate applications without relying on fragile customizations. Secure session-based authentication ensures that every request is validated before accessing the SAP B1 database, and the integration model abstracts the complexity of the native API, delivering ready-made mappings for orders, customers, products, and tax documents.</p>',
			),
			'sap-business-one-migracao-s4hana'         => array(
				'Is it possible to migrate integrations when the company moves to S/4HANA?',
				'<p>Yes. The CLI Connect integration layer is agnostic to the SAP version. When migrating from Business One to S/4HANA, data flows stay on the platform and only the destination connector is reconfigured, preserving the full history of mappings, business rules, and connections to external systems without rebuilding from scratch.</p>',
			),
			'sap-business-one-multiplas-filiais'       => array(
				'How do you handle multiple branches in SAP B1?',
				'<p>CLI Connect operates with multiple companies in SAP Business One simultaneously, routing transactions to the correct branch based on configurable business rules. You can consolidate orders from different channels into specific branches, synchronize price lists and inventory across units, and generate integrated financial reports without additional customizations in SAP.</p>',
			),

			// Target Sistemas.
			'target-sistemas-edi-onboarding'           => array(
				'How Can You Speed Up EDI Onboarding for a New Supplier?',
				'<p>CLI Connect provides a ready-made EDI integration accelerator that reduces supplier onboarding time in Target ERP. The template includes preconfigured mappings for the main order, electronic invoice, and delivery confirmation formats, eliminating development from scratch and making it possible to connect new partners in days instead of weeks.</p>',
			),
			'target-sistemas-forca-vendas'             => array(
				'Can You Integrate Multiple Sales Force Applications with Target?',
				'<p>Yes. The CLI Connect platform operates as a central hub between Target ERP and different sales force applications simultaneously. Orders captured in the field are transmitted to the ERP in real time, with inventory, price list, and commercial terms synchronized by team or region, with no individual customization required in each application.</p>',
			),
			'target-sistemas-financeiro-multi-empresa' => array(
				'How Does Multi-Company Financial Consolidation Work?',
				'<p>CLI Connect centralizes the flow of financial data between branches and the holding company through governed integrations with Target ERP. Bank reconciliations, intercompany transfers, and consolidated reports are automated, ensuring that each entity\'s financial systems stay synchronized with no manual intervention and full traceability for every transaction.</p>',
			),

			// Neogrid.
			'neogrid-erp-nativo'                       => array(
				'How Can Neogrid Be Integrated with an ERP Without Native Connectors?',
				'<p>CLI Connect acts as an integration layer independent of Neogrid\'s native connectors, making it possible to connect any ERP through the Boomi platform. It does so by translating Neogrid\'s EDI formats and APIs into the target ERP\'s standard, with no custom development required in each system.</p>',
			),
			'neogrid-bi-varejo'                        => array(
				'Can Retail Visibility Data Be Sent to Enterprise BI?',
				'<p>Yes. The integration extracts sell-out, stockout, and inventory data available in Neogrid and sends it to your corporate BI in real time or in scheduled batches. This allows sales and operations teams to make decisions based on up-to-date data, with no manual exports or intermediate spreadsheets.</p>',
			),
			'neogrid-traducao-edi'                     => array(
				'How Does EDI Order Translation Work?',
				'<p>The CLI Connect platform receives orders in the EDI format transmitted by Neogrid and automatically translates them into the internal ERP\'s native format — whether XML, JSON, or proprietary layouts. The process is audited with logs for every transaction, ensuring traceability and making it easier to diagnose any discrepancies.</p>',
			),

			// Narwal (Comex).
			'narwal-custos-importacao'                 => array(
				'How Can You Automatically Synchronize Import Costs with Your ERP?',
				'<p>CLI Connect integrates Narwal with the ERP through a dedicated integration layer, automatically transmitting freight, customs clearance expenses, and customs duties as soon as they are recorded in the system. This eliminates the need for manual entries, reduces reconciliation errors, and ensures that finance reflects the actual costs of each import process.</p>',
			),
			'narwal-multiplas-filiais'                 => array(
				'Can You Integrate Multiple Branches and International Trade Operations?',
				'<p>Yes. The CLI Connect platform supports multi-company environments, allowing you to centralize the foreign trade operations of different branches in a single integration with the ERP. Each branch keeps its individual visibility, while data is consolidated for corporate financial and operational analysis.</p>',
			),
			'narwal-duimp'                             => array(
				'How Does the Transition to DUIMP Work?',
				'<p>The integration is adapted to the new DUIMP (Single Import Declaration) model, connecting Narwal\'s processes to the Receita Federal systems and to the ERP in a way that is compatible with the new system. This ensures the transition happens without interruptions in the data flow between foreign trade and finance.</p>',
			),

			// OnBlox (WMS/TMS).
			'onblox-estoque-erp'                       => array(
				'How Do You Synchronize Inventory Between OnBlox and Your ERP?',
				'<p>CLI Connect creates a real-time integration between OnBlox and the ERP, transmitting inventory movements automatically with every warehouse transaction. This eliminates manual rework, reduces inventory discrepancies, and ensures sales channels always reflect actual stock availability.</p>',
			),
			'onblox-frota-financeiro'                  => array(
				'Can Fleet Data Be Integrated with Financial Systems?',
				'<p>Yes. The integration connects the OnBlox fleet management module to the financial system, automatically sending maintenance, fuel, and fine costs. As a result, accounting entries are generated accurately and operational cost reports stay up to date with no manual intervention.</p>',
			),
			'onblox-multiplos-cds'                     => array(
				'How Does It Work with Multiple Distribution Centers?',
				'<p>The CLI Connect platform supports multiple distribution centers, automatically routing orders to the most suitable DC based on proximity rules, stock availability, and operational capacity. Each DC operates integrated with the ERP and e-commerce, keeping centralized visibility over the entire logistics operation.</p>',
			),

			// Magento / Adobe Commerce.
			'magento-extensoes'                        => array(
				'How Can You Reduce Reliance on Custom Magento Extensions?',
				'<p>CLI Connect creates an external integration layer for Magento, moving business logic — such as order, catalog, and payment synchronization — to the Boomi platform. This reduces the number of installed extensions, simplifies version upgrades, and keeps the Magento core stable and high-performing.</p>',
			),
			'magento-pim'                              => array(
				'Can You Centralize Your Catalog Through a PIM?',
				'<p>Yes. The integration connects the PIM to Magento to synchronize products, descriptions, prices, and attributes automatically. When an update is made in the PIM, it propagates to Magento with no need for manual imports, ensuring catalog consistency across all channels.</p>',
			),
			'magento-pagamentos'                       => array(
				'How Does Payment Reconciliation and Fraud Prevention Work?',
				'<p>The integration connects payment gateways and fraud-prevention systems to the company\'s finance team, automating reconciliation of transactions made in Magento. Discrepancies are identified and handled centrally, reducing manual errors and speeding up the financial close.</p>',
			),

			// Shopify.
			'shopify-nfe'                                => array(
				'How does CLI Connect powered by Boomi handle NF-e issuance from Shopify?',
				'<p>The Boomi platform connects orders received in Shopify to the Brazilian tax system, automatically generating the NF-e with the correct product, tax, and recipient data. The process runs in real time after the order is confirmed, with no manual intervention and in compliance with current tax rules.</p>',
			),
			'shopify-estoque-multicanal'                 => array(
				'Can inventory be synchronized across multiple channels?',
				'<p>Yes. CLI Connect integrates Shopify with ERP, WMS, and marketplaces, keeping inventory updated in real time across all channels. When a sale occurs at any point, the balance is automatically decremented on the others, eliminating overselling and ensuring operational consistency.</p>',
			),
			'shopify-plus'                               => array(
				'Does it work with Shopify Plus?',
				'<p>Yes. The integration supports both Shopify and Shopify Plus, taking advantage of the advanced APIs available in the Plus version for more complex automations, such as custom checkout flows, multiple stores, and B2B operations.</p>',
			),

			// VTEX.
			'vtex-pico-trafego'                          => array(
				'How does CLI Connect powered by Boomi handle traffic spikes such as Black Friday?',
				'<p>The Boomi platform runs on an elastic cloud architecture, scaling automatically to absorb order volumes higher than in normal periods. During Black Friday, the connectors keep processing orders, inventory updates, and payments with the same reliability, with no need for manual intervention or infrastructure adjustments.</p>',
			),
			'vtex-multiplos-marketplaces'                => array(
				'Can inventory be synchronized between VTEX and multiple marketplaces?',
				'<p>Yes. CLI Connect integrates VTEX with the leading marketplaces, keeping inventory updated in real time across all channels. When a sale happens on any channel, inventory is automatically decremented on the others, avoiding overselling and ensuring a consistent shopping experience.</p>',
			),
			'vtex-ship-from-store'                       => array(
				'How does ship-from-store fulfillment work?',
				'<p>The integration connects orders received in VTEX to eligible physical stores for shipping, based on proximity rules, available inventory, and operational capacity. The picking, packing, and dispatch process is managed by the integration between VTEX and the store\'s WMS or point-of-sale system.</p>',
			),

			// MV.
			'mv-reduzir-glosas-ris-pacs'                 => array(
				'How can RIS/PACS ↔ MV integration reduce claim denials?',
				'CLI Connect automatically validates the exam order information before execution, cross-checking data between RIS/PACS and MV to detect inconsistencies that cause denials before they happen.',
			),
			'mv-conectar-mv-tasy-rede-hospitalar'        => array(
				'Can MV and Tasy be connected within the same hospital network?',
				'Yes. The platform acts as a neutral integration layer and can orchestrate flows between MV and Tasy, allowing hospital networks with different HIS to share data in a standardized way.',
			),
			'mv-consolidacao-financeira-multi-unidade'   => array(
				'How does multi-facility financial consolidation work?',
				'CLI Connect collects financial data from each MV unit and centralizes it in the corporate ERP, eliminating manual spreadsheet consolidations and ensuring unified visibility into the network\'s financial results.',
			),

			// Tasy.
			'tasy-cli-connect-tasy-open-api'             => array(
				'How does CLI Connect powered by Boomi use Tasy Open API?',
				'CLI Connect connects to the Tasy Open API with secure authentication and orchestrates the integration flows between Tasy and external systems such as ERP, health insurers, and laboratories — without changing the hospital core.',
			),
			'tasy-faturamento-tiss-multiplas-operadoras' => array(
				'Can TISS billing be integrated across multiple health insurers?',
				'Yes. The platform lets you configure connectors for different health insurers, processing authorization forms and responses centrally and automatically.',
			),
			'tasy-consolidacao-financeira-multi-hospital' => array(
				'How does multi-hospital financial consolidation work?',
				'CLI Connect creates a single integration layer that collects financial data from multiple Tasy units and sends it to the corporate ERP, eliminating manual reconciliation processes.',
			),

			// Bionexo.
			'bionexo-sincronizar-pedidos-erp'            => array(
				'How can I synchronize Bionexo purchase orders directly with the ERP?',
				'CLI Connect connects via the Bionexo API and triggers events for every newly approved order, automatically writing them to the hospital ERP — such as Totvs or SAP — with no manual intervention.',
			),
			'bionexo-conciliar-notas-fiscais'            => array(
				'Can invoices be reconciled automatically?',
				'Yes. The platform captures the invoices issued by Bionexo and reconciles them with the purchase orders recorded in the ERP, flagging discrepancies and eliminating the manual checking process.',
			),
			'bionexo-multiplas-unidades-hospitalares'    => array(
				'How does it work across multiple hospital facilities?',
				'The integration supports multiple units in a single configuration: each unit can have its own credentials and independent workflows, centralized and monitored on the same platform.',
			),

			// Zendesk.
			'zendesk-processo-sem-app-pago'              => array(
				'How can I create a Zendesk process that writes to another system without a paid app?',
				'<p>CLI Connect acts as an external integration layer: Zendesk triggers a webhook event, the platform receives and processes it, and writes the data to the destination system — such as SAP or Totvs — with no paid Marketplace apps required.</p>',
			),
			'zendesk-enriquecer-ticket-erp-crm'          => array(
				'How can I enrich a ticket with ERP and CRM data in real time?',
				'<p>When a ticket is opened, CLI Connect queries the ERP and CRM in parallel using the customer\'s email or ID and returns the data — orders, invoices, contracts — directly in the ticket via the Zendesk API, with no manual intervention from the agent.</p>',
			),
			'zendesk-tickets-macros-agentes-ia'          => array(
				'Can tickets and macros be exposed as tools for AI agents?',
				'<p>Yes. CLI Connect publishes Zendesk endpoints as authenticated MCP tools. AI agents can look up tickets, apply macros, and update fields using natural language, with scope-based permission controls.</p>',
			),
			'zendesk-sincronizacao-status-crm'           => array(
				'How does status synchronization between Zendesk and CRM work?',
				'<p>CLI Connect monitors status changes in Zendesk via webhook and replicates the status in the CRM in real time. The reverse flow is also supported: updates in the CRM are automatically reflected in the Zendesk ticket.</p>',
			),

			// Portal de API / MCP Server.
			'portal-de-api-diferenca-api-mcp'            => array(
				'What is the difference between publishing an API and exposing an MCP server?',
				'<p>The API publishes documented REST endpoints for consumption by systems and applications. The MCP Server exposes authenticated tools for consumption by AI agents, which use natural language to discover and execute the actions available in the Portal.</p>',
			),
			'portal-de-api-agente-descobre-ferramentas'  => array(
				'How does an AI agent discover and use tools published in the Portal?',
				'<p>The agent connects to the Portal\'s MCP server, which automatically lists the available tools with their names, descriptions, and parameters. The agent selects and executes the appropriate tool with authentication and scope control inherited from the platform.</p>',
			),
			'portal-de-api-limitar-acesso-consumidor'    => array(
				'Can access be restricted for each consumer?',
				'<p>Yes. Each consumer — whether a system, user, or agent — receives its own credentials with defined scopes. The Portal controls which APIs and tools each consumer can access and audits all calls.</p>',
			),
			'portal-de-api-pipeline-vira-api'            => array(
				'Can an existing pipeline become an API without rework?',
				'<p>Yes. The API Portal lets you publish existing Boomi pipelines as documented REST endpoints in just a few clicks, without creating new development projects or rewriting integrations.</p>',
			),

			// ServiceNow.
			'servicenow-processo-sem-modulo'             => array(
				'How can you create a ServiceNow process that writes data directly to another system without a native integration module?',
				'<p>CLI Connect acts as an external integration layer: ServiceNow triggers an event via API, the platform receives it, processes it, and writes the data to the destination system — such as SAP or Totvs — without the need for Spokes or additional ServiceNow modules.</p>',
			),
			'servicenow-cadastro-produtos-totvs'         => array(
				'How does the product registration → TOTVS ERP example work?',
				'<p>The user fills out a form in the ServiceNow service catalog. Once approved, CLI Connect receives the payload, validates the data, and calls the Totvs API to create the product. ServiceNow receives the confirmation and closes the ticket automatically.</p>',
			),
			'servicenow-agente-ia-incidente'             => array(
				'How can an AI agent automatically create an incident in ServiceNow?',
				'<p>The AI agent sends a request to CLI Connect with the event data. The platform formats the payload according to the ServiceNow schema and creates the incident via REST API, including category, urgency, and description — with no human intervention.</p>',
			),

			// Freshservice.
			'freshservice-processo-sem-modulo'           => array(
				'Can you create a business process in Freshservice without purchasing an additional module?',
				'<p>Yes. CLI Connect lets you create forms, approvals, and service catalogs that integrate directly with internal systems — such as ERP and CRM — without purchasing additional Freshservice modules.</p>',
			),
			'freshservice-formulario-grava-sistema'      => array(
				'How does a Freshservice form write directly to another internal system?',
				'<p>The integration is done through Freshservice\'s REST APIs. When a user submits a form, CLI Connect triggers the integration workflow, which translates and sends the data to the destination system — such as SAP, Totvs, or Active Directory — in real time.</p>',
			),
			'freshservice-abrir-tickets-automaticamente' => array(
				'How can tickets be created automatically from another system?',
				'<p>Events from external systems — such as monitoring alerts, HR events, or security incidents — trigger API calls to CLI Connect, which creates the corresponding tickets in Freshservice with the correct data and priorities.</p>',
			),

			// Thomson Reuters Tax One.
			'tax-one-divergencia-calculo'                => array(
				'How can you prevent tax calculation discrepancies between ERP and e-commerce systems?',
				'<p>CLI Connect centralizes all calls to the Tax One engine at a single integration point. Both the ERP and e-commerce query the same tax engine, ensuring the tax calculated at checkout is identical to the tax recorded on the invoice issued by the ERP and eliminating calculation discrepancies.</p>',
			),
			'tax-one-multiplos-erps'                     => array(
				'Can the tax engine be centralized across multiple ERP systems?',
				'<p>Yes. CLI Connect makes it possible to connect different ERPs — such as SAP, TOTVS, and Dynamics — to the same Tax One engine. Each system makes its calculation calls independently, but they all go through the same tax rule configuration, ensuring tax consistency across the entire organization.</p>',
			),
			'tax-one-auditoria-chamadas'                 => array(
				'How are requests to the calculation engine audited?',
				'<p>CLI Connect logs every call made to Tax One, including the source system, the parameters sent, the result returned, and the operation timestamp. This audit trail is available for review, making it easier to substantiate calculations during tax audit processes.</p>',
			),

			// RD Station Marketing.
			'rd-station-marketing-nutricao'              => array(
				'How can I prevent a closed lead from continuing to receive nurturing emails?',
				'<p>CLI Connect can automatically remove the lead from RD Station Marketing\'s active lists when it detects a won deal or converted customer in the CRM. That way, contacts who have already closed a sale automatically stop receiving nurturing workflows, with no manual intervention from the marketing team.</p>',
			),
			'rd-station-marketing-atribuicao'            => array(
				'Can campaign attribution be measured through to deal closure in the ERP?',
				'<p>Yes. CLI Connect connects RD Station Marketing campaign data with sales and billing records in the ERP. This makes it possible to track the lead\'s journey from the first campaign click to the invoiced order, providing visibility into the real ROI of each marketing action.</p>',
			),
			'rd-station-marketing-webhooks'              => array(
				'How does real-time webhook integration work?',
				'<p>RD Station Marketing sends webhook events as soon as an action occurs — a form is submitted, a lead is qualified, an automation is completed. CLI Connect receives these events, validates the payload, and triggers the configured workflows immediately, with no polling required. Average latency is seconds, ensuring data reaches the CRM or ERP in near real time.</p>',
			),

			// RD Station CRM.
			'rd-station-crm-erp'                         => array(
				'How can closed deals be synchronized directly with the ERP?',
				'<p>When a deal is closed in RD Station CRM, CLI Connect detects the event via webhook and automatically triggers the configured integration workflow — creating the order, contract, or customer record in the ERP with no manual intervention. Field mapping is defined once and can be adjusted to match your sales process rules.</p>',
			),
			'rd-station-crm-multiplas-contas'            => array(
				'Can multiple RD Station accounts from different business units be connected?',
				'<p>Yes. CLI Connect supports multiple simultaneous connections to different RD Station CRM accounts. Each business unit operates with its own set of credentials and independent workflows, centralized on a single integration platform for easier governance.</p>',
			),
			'rd-station-crm-rate-limit'                  => array(
				'How do you handle RD Station CRM API rate limits?',
				'<p>CLI Connect automatically manages RD Station CRM API rate limits through queues and retry mechanisms with exponential backoff. During volume spikes — such as bulk imports or large-scale campaigns — data is processed in a controlled way, with no errors or lost records.</p>',
			),

			// Salesforce Marketing Cloud.
			'mc-jornada-evento-externo'                  => array(
				'How can I trigger a journey from an event outside Salesforce?',
				'<p>CLI Connect uses the Marketing Cloud Events API combined with native ERP and e-commerce connectors. When an external event occurs — such as a purchase or product update — the integration sends the payload directly to Journey Builder, triggering the corresponding journey with no manual intervention.</p>',
			),
			'mc-optout-todos-canais'                     => array(
				'How can I ensure an opt-out is applied across all channels?',
				'<p>CLI Connect syncs contact preferences across Marketing Cloud, the CRM, and other connected systems. When a contact requests an opt-out on any channel, the integration propagates that information in real time to every communication touchpoint, ensuring compliance and preventing unwanted sends.</p>',
			),
			'mc-segmentos-tempo-real'                    => array(
				'Can audience segments be synchronized with the CRM in real time?',
				'<p>Yes. CLI Connect keeps Marketing Cloud Data Extensions updated from business events in the CRM, ERP, and e-commerce platforms. Segments and lists reflect real purchase, product usage, and support interaction data, with no need for manual exports or scheduled jobs.</p>',
			),

			// Salesforce Service Cloud.
			'svc-erp-tempo-real'                         => array(
				'How does Service Cloud receive ERP information in real time?',
				'<p>CLI Connect uses Salesforce\'s Subscription API combined with webhooks and native ERP connectors to propagate events in real time. When an order is updated in the ERP, the corresponding case in Service Cloud receives the updated data automatically, with no need for manual lookups.</p>',
			),
			'svc-reembolso-automatico'                   => array(
				'Can refund processes be automated from a case?',
				'<p>Yes. CLI Connect lets you build flows that, when a case is closed with a given status, automatically trigger the charge reversal or refund process in the ERP or financial system. The support agent doesn\'t need to access any other system to start the process.</p>',
			),
			'svc-whatsapp-telefonia'                     => array(
				'How does the integration with WhatsApp and phone systems work?',
				'<p>CLI Connect connects telephony platforms and messaging channels such as WhatsApp to Service Cloud via official APIs. Interactions are automatically logged as cases or activities, centralizing the entire support journey in one place with no duplicate data.</p>',
			),

			// Salesforce Sales Cloud.
			'sc-oportunidades-tempo-real'                => array(
				'How does real-time opportunity synchronization work?',
				'<p>CLI Connect uses Salesforce\'s Subscription API (Platform Events / Change Data Capture) to capture changes to opportunities as they happen. As soon as a record is updated in Sales Cloud, the event is processed and the data is propagated to the ERP or target system without manual polling.</p>',
			),
			'sc-multiplas-orgs'                          => array(
				'Can multiple Salesforce organizations be connected through the same integration?',
				'<p>Yes. CLI Connect supports multiple Salesforce orgs in a single integration project. Each organization is configured as an independent connection, allowing data flows to be centralized across different Sales Cloud instances and corporate systems without duplicating architectures.</p>',
			),
			'sc-vs-mulesoft'                             => array(
				'How does CLI Connect compare with MuleSoft for Sales Cloud integration?',
				'<p>CLI Connect is a more affordable and agile alternative for integrating Sales Cloud with ERPs and corporate systems. While MuleSoft requires specialized teams and long implementation cycles, CLI Connect offers ready-made accelerators, faster deployment, and a lower total cost of ownership — while maintaining enterprise governance, security, and scalability.</p>',
			),

			// TOTVS Logix.
			'logix-overselling'                          => array(
				'How can you prevent overselling across multiple sales channels?',
				'<p>CLI Connect syncs Logix inventory balances in real time with all connected channels — marketplaces, e-commerce, and physical stores. Whenever a sale is confirmed, the platform automatically updates the other channels, eliminating the risk of selling a product that is no longer available.</p>',
			),
			'logix-cds'                                  => array(
				'Does CLI Connect support multiple distribution centers?',
				'<p>Yes. The platform lets you map routing rules by region, product type, or inventory capacity, automatically directing each order to the right distribution center. Movements from each DC are reflected in Logix in consolidated form.</p>',
			),
			'logix-transportadoras'                      => array(
				'How does carrier integration work?',
				'<p>CLI Connect automates sending order data to the carrier after dispatch in Logix, receives the tracking code, and updates delivery status in the ERP and sales channels. The process eliminates manual entries and reduces logistics tracking errors.</p>',
			),

			// TOTVS Winthor.
			'winthor-volume'                             => array(
				'Can the platform handle high order volumes?',
				'<p>Yes. CLI Connect uses dedicated connectors for Winthor\'s automated routines and web services, designed to support the high order volume typical of distributors and wholesalers. The platform processes large batches without compromising ERP stability.</p>',
			),
			'winthor-forca-vendas'                       => array(
				'Can multiple sales force applications be integrated?',
				'<p>Yes. CLI Connect simultaneously connects different pre-sales and sales force applications to Winthor, centralizing order intake in a single integration layer. This eliminates manual data entry and ensures all channels feed the ERP in an automated, standardized way.</p>',
			),
			'winthor-transportadoras'                    => array(
				'How does integration with shipping carriers work?',
				'<p>CLI Connect automates the delivery of shipping data to partner carriers, including label generation, manifest transmission, and receipt of tracking events. Delivery status is updated automatically in Winthor, keeping customers and operations informed at all times without manual intervention.</p>',
			),

			// TOTVS Datasul.
			'datasul-banco-direto'                       => array(
				'Does CLI Connect access the Datasul database directly?',
				'<p>No. CLI Connect uses the Progress/EMS protocol to communicate with Datasul natively and securely, with no direct database access. Processing takes place inside the company\'s infrastructure, preserving data integrity and corporate security policies.</p>',
			),
			'datasul-versoes'                            => array(
				'Can different Datasul versions be integrated?',
				'<p>Yes. CLI Connect supports multiple Datasul versions, adapting connectors to the APIs available in each environment. You do not need to upgrade the ERP to start integrating — the platform adjusts to what is available in your current installation.</p>',
			),
			'datasul-sap'                                => array(
				'Can I integrate Datasul and SAP in the same company?',
				'<p>Yes. CLI Connect is a unified platform that lets you integrate different ERPs simultaneously, including Datasul and SAP. Companies that grew through acquisitions and run multiple systems can centralize all integrations in a single governance layer.</p>',
			),
			'datasul-mes'                                => array(
				'How do you integrate Datasul with MES?',
				'<p>CLI Connect offers ready-made connectors and accelerators to synchronize production orders between Datasul and MES systems. The integration automatically updates order status throughout the industrial operation, eliminating manual rework and reducing shop-floor errors.</p>',
			),
			'datasul-bi-ia'                              => array(
				'Can the data be used in BI or artificial intelligence?',
				'<p>Yes. CLI Connect makes Datasul data available to BI platforms such as Power BI and Tableau, and lets AI agents query ERP information securely through governed integrations. This turns operational data into input for analysis and intelligent automation.</p>',
			),

			// SAP.
			'sap-integracao'                             => array(
				'How does CLI Connect integrate with SAP?',
				'<p>CLI Connect uses a native Add-on certified by SAP, along with RFC, BAPI, IDoc, OData, REST, and SOAP connectors. This approach ensures compatibility with the main SAP ECC and S/4HANA versions, preserving the Clean Core architecture and eliminating the need for unsupported modifications to the system.</p>',
			),
			'sap-versoes'                                => array(
				'Which SAP versions are supported?',
				'<p>The platform supports SAP ECC (including versions 6.0 and later) and SAP S/4HANA (Cloud and On-Premises). The choice of the right connector — RFC/BAPI for legacy processes or OData/REST APIs for S/4HANA — is defined during the integration architecture stage.</p>',
			),
			'sap-implantacao'                            => array(
				'How long does an implementation take?',
				'<p>Timing varies depending on the complexity of the scenario, but projects with ready-made accelerators can go live in a few weeks. CLI Connect provides prebuilt templates for the most common scenarios — such as Order-to-Cash, Procure-to-Pay, and ECC → S/4HANA migration — significantly reducing implementation time.</p>',
			),
			'sap-atualizacoes'                           => array(
				'Do SAP updates impact integrations?',
				'<p>Integrations built with a native Add-on and SAP-supported APIs follow the update cycle without breaking. CLI Connect monitors each release and proactively validates critical flows, engaging support whenever an adjustment is needed after an update.</p>',
			),
			'sap-cleancore'                              => array(
				'How can you preserve Clean Core during the migration?',
				'<p>The main way to ensure Clean Core is to avoid direct modifications to the SAP core. CLI Connect uses APIs and extensions supported by SAP itself — certified Add-on, OData, RFC, and BAPI — keeping all integration logic in the iPaaS platform, outside the ERP core. This makes future updates easier and reduces operational risk during the migration to S/4HANA.</p>',
			),

			// TOTVS Protheus.
			'totvs-sem-vpn'                              => array(
				'How does CLI Connect integrate Protheus without a VPN?',
				'<p>CLI Connect uses an agent (Boomi Atom) installed inside the corporate network that handles outbound communication with the cloud platform. There is no need to open firewall ports or set up a VPN — Protheus stays protected while integrations run normally.</p>',
			),
			'totvs-advpl'                                => array(
				'Do you need to develop AdvPL routines for each integration?',
				'<p>No. CLI Connect uses ExecAuto calling the standard Protheus MATA routines and native REST APIs, eliminating the need for custom AdvPL development in most scenarios. This reduces dependence on the Protheus environment and makes integrations more stable and easier to maintain.</p>',
			),
			'totvs-legados'                              => array(
				'Does the solution work in legacy Protheus environments?',
				'<p>Yes. CLI Connect supports legacy Protheus versions, using connectors compatible with the APIs available in each environment. The integration architecture adapts to what is available in your environment, without requiring an immediate ERP upgrade.</p>',
			),
			'totvs-filiais'                              => array(
				'How does integration across multiple branches work?',
				'<p>CLI Connect centralizes integrations for all branches on a single platform, automatically synchronizing inventory, orders, and records across units. This eliminates operational discrepancies and ensures every branch works with the same real-time information.</p>',
			),
			'totvs-prazo'                                => array(
				'How long does it take to put an integration into production?',
				'<p>With CLI Connect\'s ready-made accelerators, most integrations between Protheus and other systems go live in a few days. More complex scenarios go through a quick assessment before implementation, but using preconfigured templates significantly reduces timelines compared with custom projects.</p>',
			),

			// Sankhya.
			'sankhya-banco-direto'                       => array(
				'Does CLI Connect access the Sankhya database directly?',
				'<p>No. CLI Connect uses Sankhya\'s official API Gateway exclusively for all operations. There is no direct database access, preserving the integrity of business rules and platform governance.</p>',
			),
			'sankhya-autenticacao'                       => array(
				'How does authentication work for Sankhya integrations?',
				'<p>Authentication is done through Sankhya\'s native integration user, with credentials configured in the CLI Connect platform. Each integration operates with the permissions explicitly assigned to that user, maintaining traceability and access control.</p>',
			),
			'sankhya-permissoes'                         => array(
				'Can you limit which data each integration can access?',
				'<p>Yes. Permissions are defined in Sankhya itself, by entity and operation (read, write, delete). CLI Connect respects these settings, ensuring each integration accesses only the data authorized by the ERP administrator.</p>',
			),

			// Senior.
			'senior-dados-sensiveis'                     => array(
				'How does CLI Connect protect sensitive Senior data?',
				'<p>The platform automatically masks sensitive fields — such as CPF tax IDs, salaries, and banking details — before information moves between systems. The entire process is recorded in an audit log, ensuring traceability and LGPD compliance.</p>',
			),
			'senior-multiplas-filiais'                   => array(
				'Can multiple branches using different Senior databases be integrated?',
				'<p>Yes. CLI Connect supports multi-company and multi-database scenarios, letting you integrate branches running different Senior instances on the same platform. Routing and data-mapping rules are configured per company, ensuring isolation and centralized governance.</p>',
			),
			'senior-tempo-implantacao'                   => array(
				'How long does it take to automate onboarding and offboarding?',
				'<p>With CLI Connect\'s JML (Joiner, Mover, Leaver) accelerators, onboarding and offboarding projects can be deployed in weeks. The preconfigured templates reduce development effort and allow quick adaptation to each company\'s specific rules.</p>',
			),

			// Dynamics 365.
			'dynamics365-business-central'               => array(
				'Does CLI Connect work with Dynamics 365 Business Central and Finance & Operations at the same time?',
				'<p>Yes. CLI Connect supports multiple Dynamics 365 family products in parallel. Each product is configured as an independent connection on the platform, allowing data to be orchestrated across Business Central, Finance & Operations, and other corporate systems in a single integration project.</p>',
			),
			'dynamics365-autenticacao'                   => array(
				'How does CLI Connect authenticate with Microsoft Dynamics?',
				'<p>Authentication is performed via Azure AD (Microsoft Entra ID) using OAuth2 with registered application credentials. This model ensures no user password is stored and that access can be audited and revoked centrally by the tenant administrator.</p>',
			),
			'dynamics365-power-automate'                 => array(
				'Can integrations built in Power Automate be replaced?',
				'<p>Yes. CLI Connect provides an enterprise integration layer that replaces Power Automate flows in high-volume scenarios, complex logic, or where centralized governance is required. Migration is done gradually, without interrupting operations.</p>',
			),

			// Home.
			'home-o-que-faz'                                 => array(
				'What exactly does CLI Connect do?',
				'<p>CLI Connect is an enterprise integration platform that connects ERPs, CRMs, e-commerce platforms, and other corporate systems. We use Boomi technology to create, monitor, and maintain secure, scalable, and auditable data flows between your company\'s systems.</p>',
			),
			'home-quanto-tempo'                              => array(
				'How long does the service take?',
				'<p>Timing varies depending on the complexity of the integrations. Simple projects can go live in a few weeks; more complex scenarios, with multiple systems and business rules, can take a few months. During the initial assessment, we present a realistic timeline for your case.</p>',
			),
			'home-algo-parar'                                => array(
				'What if something stops working?',
				'<p>Our team continuously monitors the integrations. If a failure occurs, we automatically open a ticket and alert the support team before you even notice the problem. You can also contact support at any time through our service channels.</p>',
			),
			'home-dependencia'                               => array(
				'Will I depend on CLI for everything?',
				'<p>No. The integrations are built on the Boomi platform, which is yours. CLI Connect handles operation, evolution, and support — but you have access to the environment and can work with other Boomi partners if you wish. Our model is partnership, not lock-in.</p>',
			),
			'home-contratacao'                               => array(
				'How does the pricing model work?',
				'<p>We work with implementation projects (fixed scope) and managed service contracts (monthly fee per monitored environment). The most suitable model depends on your stage: new clients usually start with implementation and move to managed service after go-live.</p>',
			),
			'home-criar-integracoes'                         => array(
				'Can I build my own integrations in CLI Connect?',
				'<p>Yes. The Boomi platform allows internal teams to create and edit integrations. CLI Connect can train your team, review code, and take over operations when needed. Many clients choose a hybrid model, developing internally while relying on CLI for support and monitoring.</p>',
			),

			// HubSpot CRM.
			'hubspot-crm-erp'                                => array(
				'How do you sync closed HubSpot deals directly with the ERP?',
				'<p>When a deal closes in HubSpot CRM, CLI Connect detects the event via webhook and automatically triggers the configured integration flow — creating the order, contract, or customer record in the ERP with no manual intervention. Field mapping is defined once and can be adjusted to match the rules of your sales process.</p>',
			),
			'hubspot-crm-multiplos-portais'                  => array(
				'Can multiple HubSpot portals from different business units be connected?',
				'<p>Yes. CLI Connect supports multiple simultaneous connections to different HubSpot CRM portals. Each business unit operates with its own set of credentials and independent flows, centralized on a single integration platform for easier governance.</p>',
			),
			'hubspot-crm-rate-limit'                         => array(
				'How do you handle API rate limits?',
				'<p>CLI Connect automatically manages HubSpot API rate limits through queues and retry mechanisms with exponential backoff. During volume peaks — such as bulk imports or large-scale campaigns — data is processed in a controlled way, with no errors or lost records.</p>',
			),

			// TOTVS Consinco.
			'totvs-consinco-precos'                          => array(
				'How do you synchronize prices between physical and digital stores?',
				'<p>CLI Connect creates a centralized flow that captures price and promotion changes directly in Consinco and automatically distributes them to the POS and the e-commerce platform. Any change to the price list, promotional campaign, or discount is propagated in real time to every channel, eliminating price discrepancies and manual rework for sales teams.</p>',
			),
			'totvs-consinco-edi'                             => array(
				'Can multiple suppliers be integrated quickly via EDI?',
				'<p>Yes. CLI Connect provides EDI integration accelerators that standardize new supplier onboarding. Instead of building a specific mapping for each partner, the platform reuses configurable EDI connectors that support the industry\'s main formats. This cuts integration time from weeks to days and makes it easier to add new suppliers as the operation grows.</p>',
			),
			'totvs-consinco-reposicao'                       => array(
				'How does automatic inventory replenishment work?',
				'<p>CLI Connect connects Consinco sales turnover data with the purchasing system and suppliers, creating an automated replenishment cycle. When a product\'s stock reaches the defined reorder point, the platform automatically triggers the purchasing process with the corresponding supplier, with no manual intervention required. This reduces shelf stockouts and excess inventory across the entire network.</p>',
			),

			// TOTVS Linx.
			'totvs-linx-bandeiras'                           => array(
				'How do you consolidate sales across multiple Linx brands?',
				'<p>CLI Connect creates a central hub that aggregates transactions from different Linx verticals — fashion, pharmacies, gas stations, convenience stores — and consolidates the data into a single financial repository. Each brand keeps its POS operation independent, but results are automatically consolidated in the corporate ERP. This eliminates manual reconciliations and ensures real-time visibility into performance across the entire network.</p>',
			),
			'totvs-linx-fidelidade'                          => array(
				'Can you integrate with third-party loyalty programs?',
				'<p>Yes. CLI Connect connects Linx to any CRM or loyalty platform via API, whether proprietary or third-party solutions. Purchase data recorded at the POS is automatically sent to the loyalty program, which processes points and benefits and returns the information to the checkout in real time. The integration is configurable and reusable for each new loyalty partner.</p>',
			),
			'totvs-linx-fiscal'                              => array(
				'How does centralized tax integration (SAT/NFC-e) work?',
				'<p>CLI Connect centralizes the issuance and storage of tax documents generated by Linx POS — SAT, NF-e, and NFC-e — in a single repository integrated with the ERP. Any document issued by the stores is automatically transmitted, validated, and stored in a structured way, making ancillary obligations, audits, and tax reconciliation easier without relying on manual processes at each store.</p>',
			),

			// TOTVS RM.
			'totvs-rm-admissao'                              => array(
				'How can onboarding and offboarding be orchestrated between RM and other systems?',
				'<p>CLI Connect creates a centralized process that triggers automatically when a hire or termination is recorded in RM Folha. The flow provisions or deactivates the employee in Active Directory, notifies the benefits platform, and syncs the profile in the LMS — all with no manual intervention. Every step is audited and can be monitored in real time from the platform dashboard.</p>',
			),
			'totvs-rm-nucleo'                                => array(
				'Can RM Núcleo be connected to a third-party student portal?',
				'<p>Yes. CLI Connect uses RM Núcleo\'s native web services to securely expose academic data to third-party portals. Enrollment, grades, attendance, and records are synced automatically, with no manual exports or custom integrations required. The external portal always receives up-to-date data directly from the source system.</p>',
			),
			'totvs-rm-dados-rh'                              => array(
				'How does RM protect sensitive HR data?',
				'<p>CLI Connect applies data masking in transit to sensitive information such as CPF, salary, and employees\' medical data. Every transaction is recorded in an audit log with user identification, timestamp, and the data transferred. Access is controlled by permission profiles, ensuring each satellite system receives only the information it needs for its operation.</p>',
			),

			// Arius ERP.
			'arius-erp-mes'                                  => array(
				'How can Arius be connected to the shop floor (MES)?',
				'CLI Connect provides native connectors to integrate Arius ERP with MES systems, syncing production orders, material consumption, and line status in real time, with no customizations in the ERP.',
			),
			'arius-erp-crm-pedidos'                          => array(
				'Can it be integrated with a CRM to automate sales orders?',
				'Yes. The integration between CRM and Arius ERP allows orders generated in the CRM to be automatically created in the ERP, eliminating rekeying and reducing sales cycle time.',
			),
			'arius-erp-estoque-multiplanta'                  => array(
				'How does multi-plant inventory consolidation work?',
				'CLI Connect centralizes inventory data from multiple Arius ERP plants into a single view, with automatic syncing of movements and real-time availability.',
			),

			// CISS Poder ERP.
			'ciss-poder-erp-pdv'                             => array(
				'How can POS sales be synchronized with CISSPoder?',
				'CLI Connect integrates points of sale with CISSPoder in real time, automatically sending store transactions to the ERP. This eliminates manual exports and keeps inventory and financials always up to date.',
			),
			'ciss-poder-erp-ecommerce'                       => array(
				'Can CISSPoder be integrated with e-commerce and marketplaces?',
				'Yes. The integration connects CISSPoder to e-commerce platforms and marketplaces, automatically syncing orders, inventory, and product information, with centralized visibility into the digital operation.',
			),
			'ciss-poder-erp-edi'                             => array(
				'How can CISSPoder be integrated with suppliers via EDI?',
				'CLI Connect implements electronic document exchange via EDI between CISSPoder and suppliers, automating the receipt of orders, electronic invoices, and confirmations with no manual data entry required.',
			),

			// IFS Cloud.
			'ifs-cloud-ia-preditiva'                         => array(
				'How can IFS maintenance data be connected to a predictive AI agent?',
				'CLI Connect exposes IFS Cloud EAM data as tools that AI agents can consume, allowing predictive models to access order history, asset status, and IoT sensor alerts without coupling directly to the system core.',
			),
			'ifs-cloud-fsm-crm'                              => array(
				'Can field service (FSM) be integrated with CRM?',
				'Yes. The integration connects the IFS Cloud FSM module to the operation\'s CRM, syncing tickets, schedules, and service history. This ensures sales and support teams have a unified view of the customer without duplicating records.',
			),
			'ifs-cloud-consolidacao-financeira'              => array(
				'How does financial consolidation between IFS and an enterprise ERP work?',
				'CLI Connect collects entries, cost centers, and accounting data from IFS Cloud and automatically sends them to the corporate ERP, eliminating manual exports. The process is audited and configurable by closing period, ensuring consistency in consolidated financial reports.',
			),

			// QAD Redzone.
			'qad-redzone-oee'                                => array(
				'How can Redzone OEE data be sent to QAD ERP?',
				'CLI Connect captures the OEE indicators generated by QAD Redzone in real time and sends them automatically to QAD ERP, allowing managers to track line performance directly in corporate reports, with no manual exports.',
			),
			'qad-redzone-alertas'                            => array(
				'Can line-stop alerts be generated in real time?',
				'Yes. The integration monitors downtime events recorded in Redzone and automatically triggers notifications for maintenance, quality, or operations teams. Alerts can be sent by email or message, or integrated with maintenance management systems.',
			),
			'qad-redzone-multiplanta'                        => array(
				'How does multi-plant consolidation work?',
				'CLI Connect aggregates productivity and quality data from multiple plants that use QAD Redzone into a centralized repository connected to the ERP and corporate BI. This ensures unified visibility of industrial operations without relying on manual consolidation by plant.',
			),

			// RP Info.
			'rp-info-pdv'                                    => array(
				'How can point-of-sale transactions be synchronized in real time?',
				'CLI Connect integrates RP Info\'s RPDV with Flex ERP, automatically sending every checkout transaction in real time. This eliminates manual closings and ensures inventory and billing are always up to date without relying on periodic syncs.',
			),
			'rp-info-edi'                                    => array(
				'Can you integrate with multiple suppliers via EDI?',
				'Yes. CLI Connect implements the EDI protocol to exchange orders, invoices, and delivery confirmations between RP Info and suppliers using different formats and standards. The integration can be configured per partner and lets you onboard new suppliers without changing the system core.',
			),
			'rp-info-multiloja'                              => array(
				'How does multi-store sales consolidation work?',
				'CLI Connect aggregates sales data from multiple stores that use RP Info and consolidates it into a single repository connected to corporate BI. Managers get unified visibility into performance by store, region, and period, without relying on manual exports from each location.',
			),

			// Viasoft.
			'viasoft-consolidacao-financeira'                => array(
				'How can financial data be consolidated across different Viasoft verticals?',
				'CLI Connect centralizes financial and tax data from multiple Viasoft verticals — agriculture, fuels, industry — in a single integration layer connected to corporate BI. This enables consolidated analysis by business without relying on manual exports per system.',
			),
			'viasoft-defensivos-agricolas'                   => array(
				'Can pesticide expiration control be integrated with the ERP?',
				'Yes. CLI Connect integrates Agrotitan\'s agricultural pesticide control data with the Viasoft ERP, automatically synchronizing expiration dates, inventory movements, and regulatory alerts. This ensures compliance with sector requirements without manual processes.',
			),
			'viasoft-integracao-fiscal'                      => array(
				'How does tax integration work by vertical?',
				'CLI Connect adapts tax integration flows to the specific rules of each Viasoft vertical. For agriculture, fuels, and industry, NF-e, SPED, and ancillary obligation processes are automatically connected to the ERP, respecting the tax particularities of each segment.',
			),

			// Onclick ERP.
			'onclick-erp-estoque-omnichannel'                => array(
				'How can I synchronize inventory between a physical store and e-commerce in Onclick?',
				'<p>CLI Connect monitors inventory movement events in the Onclick ERP and replicates updates in real time to the configured digital channels — its own e-commerce, marketplaces, and POS. The flow is bidirectional: digital sales also deduct ERP inventory automatically, eliminating discrepancies and stockouts.</p>',
			),
			'onclick-erp-marketplaces'                       => array(
				'Can multiple marketplaces be integrated simultaneously?',
				'<p>Yes. CLI Connect supports simultaneous connections with multiple marketplaces — such as Mercado Livre, Amazon, Shopee, and others — all integrated with the Onclick ERP in a single project. Each channel operates with its own mapping of categories, prices, and shipping rules, with centralized monitoring on the platform.</p>',
			),
			'onclick-erp-forca-de-vendas'                    => array(
				'How does sales force automation work?',
				'<p>CLI Connect connects the sales force app to the Onclick ERP, synchronizing orders, price lists, credit limits, and inventory availability in real time. Field salespeople work with up-to-date information and orders are transmitted to the ERP automatically, with no need for retyping or manual reconciliation.</p>',
			),

			// Propz.
			'propz-dados-venda'                              => array(
				'How can Propz be fed real-time sales data?',
				'<p>CLI Connect monitors sales events in the POS, e-commerce, and ERP and sends them automatically to Propz in real time. Each transaction updates the consumer\'s purchase history, allowing the platform to recalculate offers and segments without delay — with no manual exports or periodic batches.</p>',
			),
			'propz-ofertas-canais'                           => array(
				'Can offers generated by Propz be automatically sent back to the app/SMS?',
				'<p>Yes. CLI Connect receives the campaigns published by Propz and distributes them automatically to the configured channels — app, SMS, email, and push. The flow is bidirectional: sales data goes into Propz and personalized offers go out to digital channels without manual intervention.</p>',
			),
			'propz-atribuicao-resultados'                    => array(
				'How does campaign results attribution work in the CRM/ERP?',
				'<p>CLI Connect captures the conversion events recorded by Propz — purchases made after an offer is activated — and returns them to the CRM and ERP with the campaign attributes. This allows managers to see ROI, conversion rate, and incremental revenue directly in their management tools, without manual data cross-checks.</p>',
			),

			// Microsoft Teams.
			'microsoft-teams-aprovacao-card'                 => array(
				'How can I create a process approval directly in a Teams card?',
				'<p>CLI Connect connects your corporate systems — ERP, CRM, or ITSM — to Microsoft Teams via Bot Framework and Microsoft Graph API. When an approval event is triggered (purchase, vacation, proposal), the platform automatically sends an Adaptive Card to the configured channel. The approver clicks “Approve” or “Reject” directly in Teams and the response is recorded in the source system with no email exchange.</p>',
			),
			'microsoft-teams-bot-erp'                        => array(
				'Can an AI bot in Teams query the ERP?',
				'<p>Yes. CLI Connect exposes ERP data such as inventory, orders, and customer status as secure endpoints that Teams bots can consume. With Azure AD authentication, team members consult corporate information by chatting with the bot in Teams — without needing to access the legacy system directly. The bot can also trigger actions, such as opening service orders or updating records.</p>',
			),
			'microsoft-teams-azure-ad'                       => array(
				'How does authentication through Azure AD work?',
				'<p>CLI Connect uses the Azure Active Directory OAuth 2.0 flow to authenticate calls between Teams and integrated systems. Each integration is registered as an application in Azure AD with permission scopes specific to each team and channel. This ensures that only authorized users can trigger actions or consult data, respecting corporate security policies without exposing credentials in the flows.</p>',
			),

			// Snowflake.
			'snowflake-etl-batch'                             => array(
				'How can I reduce reliance on nightly batch ETL for Snowflake?',
				'<p>CLI Connect, via Boomi, lets you replace nightly loads with continuous or event-based integration flows. Instead of waiting for batch processing, data is transferred to Snowflake as it is generated in operational systems — orders, transactions, inventory updates — ensuring dashboards and analytical models reflect the real state of the business in near real time.</p>',
			),
			'snowflake-pii'                            => array(
				'How is PII governance handled for ingested data?',
				'<p>CLI Connect applies governance controls across the entire pipeline: data travels encrypted in transit and at rest, and you can configure masking or anonymization of sensitive fields before loading them into Snowflake. Flows record traceable audit logs, making it easier to demonstrate LGPD and GDPR compliance during audits.</p>',
			),
			'snowflake-reverse-etl'                       => array(
				'Is reverse ETL possible (Snowflake → operational systems)?',
				'<p>Yes. The bidirectional integration allows insights generated in Snowflake — such as customer scores, demand forecasts, or inventory alerts — to be sent back to the CRM, ERP, or other operational platforms. Flows are configured visually in Boomi, with support for transformations and schema mapping to ensure compatibility between systems.</p>',
			),

			// Databricks.
			'databricks-ingestao'                            => array(
				'How can I bring operational data into Databricks in real time?',
				'<p>CLI Connect uses Boomi\'s certified connector for Databricks, transferring data from ERP, CRM, and legacy systems continuously and traceably. Flows are configured visually, with no custom ETL scripts, and support batch and streaming ingestion to keep data always up to date for machine learning models.</p>',
			),
			'databricks-writeback'                           => array(
				'Can an AI model\'s results be sent back to the ERP automatically?',
				'<p>Yes. After Databricks generates scores, forecasts, or recommendations, the integration writes the results back to the source systems — ERP, CRM, or operational platforms — automatically. This closes the loop between data and action without manual intervention, speeding up decisions in sales, supply chain, and finance.</p>',
			),
			'databricks-governanca'                          => array(
				'How is sensitive data governed throughout this flow?',
				'<p>CLI Connect uses the official Databricks APIs with token authentication and Delta Sharing to precisely control which data reaches the models. Sensitive fields can be masked or excluded before ingestion, ensuring LGPD and GDPR compliance and maintaining a complete audit of every access to the analytics environment.</p>',
			),

			// AWS.
			'aws:1'                                          => array(
				'Which AWS services have native connectors in CLI Connect powered by Boomi?',
				'The platform offers native connectors for the main AWS services, including S3, Lambda, SQS, SNS, EventBridge, DynamoDB, RDS, API Gateway, and more. These connectors eliminate the need for custom development to integrate your AWS ecosystem.',
			),
			'aws:2'                                          => array(
				'How does CLI Connect powered by Boomi support incremental migration to AWS?',
				'The platform lets you connect legacy systems and AWS workloads simultaneously, enabling a gradual migration without disrupting operations. You can evolve your architecture in stages, keeping existing integrations running while new cloud services are adopted.',
			),
			'aws:3'                                          => array(
				'How does IAM/STS authentication work?',
				'The integration uses IAM roles and policies to authenticate connections to AWS services, with STS support for temporary credentials. This ensures controlled, auditable access, following AWS security best practices without storing fixed credentials.',
			),

			// Microsoft Azure.
			'microsoft-azure:1'                              => array(
				'Which Azure services have native connectors in CLI Connect powered by Boomi?',
				'The platform offers native connectors for the main Azure services, including Event Hubs, Service Bus, Cosmos DB, Blob Storage, Azure AD, Key Vault, Functions, and API Management. These connectors eliminate the need for custom development to integrate your Microsoft ecosystem.',
			),
			'microsoft-azure:2'                              => array(
				'How does secrets management work with Key Vault?',
				'CLI Connect powered by Boomi integrates natively with Azure Key Vault to store and retrieve the secrets, keys, and certificates used in connections. This eliminates hardcoded credentials in pipelines and ensures all access is auditable and rotated in line with corporate security policies.',
			),
			'microsoft-azure:3'                              => array(
				'Can Azure, Dynamics 365, and Teams be combined in the same pipeline?',
				'Yes. The platform lets you orchestrate workflows spanning multiple Microsoft ecosystem services in a single pipeline — for example, capturing an event in Azure Event Hubs, updating a record in Dynamics 365, and notifying a team via Teams, all integrated and without custom code.',
			),

			// Google Cloud.
			'google-cloud:1'                                 => array(
				'How Does CLI Connect Powered by Boomi Accelerate BigQuery and Vertex AI Adoption?',
				'The platform offers native connectors for BigQuery and Vertex AI, making it possible to send data from ERP, CRM, and operational systems directly to analytics and AI models. This eliminates custom integrations and reduces delivery time for data and artificial intelligence initiatives.',
			),
			'google-cloud:2'                                 => array(
				'Can You Run Reverse ETL from BigQuery to Operational Systems?',
				'Yes. CLI Connect powered by Boomi supports bidirectional flows, making it possible to send BigQuery analytical results back to operational systems such as ERP and CRM. This ensures that data-driven decisions are automatically reflected in business processes.',
			),
			'google-cloud:3'                                 => array(
				'How Does Event-Driven Architecture Work with Pub/Sub?',
				'The platform integrates natively with Google Cloud Pub/Sub to distribute events across applications asynchronously and in a decoupled way. You can configure triggers that publish or consume Pub/Sub messages within complete integration flows, with no custom code.',
			),

			// Gemini.
			'gemini-conectar-sistemas'                       => array(
				'How do you connect Gemini to enterprise systems?',
				'<p>The connection is made through CLI Connect\'s integration layer: Gemini accesses corporate systems, databases, and processes via MCP Server, which exposes resources as tools. There is no need to develop APIs or modify the source systems — the platform manages authentication, permissions, and end-to-end traceability.</p>',
			),
			'gemini-dados-internos'                          => array(
				'Can internal data be used to provide context to Gemini?',
				'<p>Yes. CLI Connect connects Gemini to internal sources — ERP, CRM, databases, documents, and wikis — sending the relevant context with each query. Data flows only during execution and is not used to retrain the model, ensuring privacy and compliance.</p>',
			),
			'gemini-executar-acoes'                          => array(
				'Can Gemini perform actions in connected systems?',
				'<p>Yes. Beyond querying information, Gemini can execute actions — such as creating orders, updating records, or triggering processes — provided the corresponding tool is published in MCP Server and the user\'s profile has permission. Every execution is recorded on the platform for auditing.</p>',
			),

			// Claude.
			'claude-conectar-documentos'                     => array(
				'How can Claude be connected to company documents and data?',
				'<p>The connection is made through CLI Connect\'s integration layer: Claude accesses documents, databases, and systems via MCP Server, which exposes corporate resources as tools. There is no need to develop APIs or modify the source systems — the platform creates the secure channel and manages authentication, permissions, and traceability.</p>',
			),
			'claude-analisar-contratos'                      => array(
				'Can Claude be used to analyze contracts and other documents?',
				'<p>Yes. Claude is especially effective at reading and interpreting long documents — contracts, reports, policies, and records. The CLI Connect platform sends the relevant context to the model and returns insights in a structured form, without storing the documents\' content after execution.</p>',
			),
			'claude-executar-acoes'                          => array(
				'Can Claude perform actions in connected systems?',
				'<p>Yes. Beyond querying and analyzing information, Claude can execute actions — such as creating an order in the ERP, updating a record in the CRM, or opening a ticket — provided the corresponding tool is published in MCP Server and the user\'s profile has permission. Every execution is recorded on the platform for auditing.</p>',
			),

			// ChatGPT.
			'chatgpt-conectar-sistemas'                      => array(
				'How Can I Connect ChatGPT to My Company’s Systems?',
				'<p>The connection is made through CLI Connect\'s integration layer: ChatGPT accesses systems via MCP Server, which exposes corporate processes as tools. There is no need to develop APIs or modify the source systems — the platform creates the secure channel and manages authentication, permissions, and end-to-end traceability.</p>',
			),
			'chatgpt-dados-treinamento'                      => array(
				'Is Company Data Used to Train the Models?',
				'<p>No. Data flows only while a query is running and is not retained by OpenAI for training when the API is used in a corporate environment. CLI Connect also controls which information reaches the model, allowing sensitive data to be anonymized and masked before any call.</p>',
			),
			'chatgpt-executar-acoes'                         => array(
				'Can ChatGPT Perform Actions in Connected Systems?',
				'<p>Yes. Beyond querying information, ChatGPT can execute actions — such as creating an order in the ERP, updating a record in the CRM, or opening a ticket in ServiceNow — provided the corresponding tool is published in MCP Server and the user\'s profile has permission for that action. Every execution is recorded on the platform for auditing.</p>',
			),
		);
	}

	/**
	 * FAQ das soluções Por Iniciativa.
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	protected function faq_en_iniciativa() {
		return array(
			// Atualização de Sistemas Legados.
			'legado-mainframe-rede'      => array(
				'Can mainframes be connected without changing network infrastructure?',
				'<p>Yes. The Runtime is installed inside your own environment, on the same side of the firewall where the mainframe already lives, and it is the Runtime that opens the connection outward — not the other way around. z/OS and AS/400 environments stay where they are, with the same network rules, no dedicated VPN and no new port exposed to the internet. The only thing that changes is who talks to those systems: the integration layer, instead of each application on its own.</p>',
			),
			'legado-esb-transicao'       => array(
				'Do integrations keep running during ESB replacement?',
				'<p>They keep working. The transition is done route by route: the new architecture runs in parallel with the current ESB, and each flow is only redirected after running in production with the same result as the old one. While a route is being rebuilt, the legacy version stays active, which makes it possible to roll back without stopping operations. The ESB is only switched off when no flow still depends on it.</p>',
			),
			'legado-esb-vs-ipaas'        => array(
				'What is the difference between replacing an ESB and adopting a modern integration platform?',
				'<p>A traditional ESB concentrates rules in proprietary code, requires specialists in that specific technology, and treats every change as a new project. A modern platform puts the same flows in a visual environment, on open and portable standards, with execution history, error handling, and access governance in one place. In practice, the gain is not just technological: it is reducing dependence on a small group of people to keep integration running.</p>',
			),
			'legado-prazo-reconstrucao'  => array(
				'How long does it take to rebuild existing integrations?',
				'<p>It depends far more on the number of business rules embedded in the old route than on the source technology. Straightforward flows — one read, one transformation, one delivery — are usually rebuilt and certified within weeks. What stretches the timeline is the archaeology: undocumented routes, transformations written in code inside the ESB, and rules nobody knows anymore have to be mapped before they can be rewritten. That is why replacement is done in waves, starting with the highest-volume, lowest-complexity routes.</p>',
			),
			'legado-pos-desativacao'     => array(
				'What happens once the ESB is fully decommissioned?',
				'<p>Operations move onto the new layer, and the old platform\'s license and maintenance costs come off the bill. From then on, integration stops being a project and becomes routine: new connections, rule changes, and flow adjustments go through the same environment, with centralized monitoring and no need for a legacy-technology specialist. It is also the moment when the event-driven architecture starts paying off — new applications connect to what already exists instead of opening yet another point-to-point integration.</p>',
			),

			// Integração Pós-Fusão.
			'ipf-runtime-firewall'       => array(
				'How does Runtime solve the day-one firewall challenge?',
				'<p>The runtime runs inside the acquired company\'s environment and opens the connection from the inside out — it reaches out to the platform, never the other way around. Because there is no inbound port to publish, there are no new edge rules, no fixed IP to negotiate, and no exceptions for the other company\'s security team to approve. That is precisely the point that usually stalls the first weeks of an acquisition, when the two networks are still independent and nobody wants to loosen the perimeter.</p>',
			),
			'ipf-antes-consolidacao-ti'  => array(
				'Can systems be connected before IT consolidation?',
				'<p>Yes, and it is the most common scenario. Integration happens at the data and process layer, on top of the systems as they are today — two ERPs, two identity directories, two payrolls. Identity, HR, and ERP can be connected even before the deal closes, so operations stay up on day one. The final consolidation follows its own schedule, without blocking synergy capture.</p>',
			),
			'ipf-velocidade-deploy'      => array(
				'How quickly can deployment make operations ready on day one?',
				'<p>The runtime spins up in multi-cloud or managed Kubernetes, so provisioning the environment is a matter of hours, not a project. What sets the timeline is access: credential release in source and target systems, and sign-off on the design by the areas involved. With more than 300 ready-made connectors at no extra cost, the critical Day 1 flows — access, payroll, orders — usually go live within weeks, not months.</p>',
			),
			'ipf-pipelines-pos-projeto'  => array(
				'Do pipelines continue delivering value after the integration project?',
				'<p>They keep delivering value. Each integration is built as a reusable capsule, with the mapping pattern, error handling, and governance already defined. Once the incorporation is complete, those capsules become the company\'s playbook for the next acquisition: what was built to connect an ERP or an identity directory gets reused instead of starting from scratch. They also keep supporting current operations — record synchronization, analytics data, and processes across the combined units.</p>',
			),
			'ipf-substituir-middleware-legado' => array(
				'How can the acquired company\'s legacy middleware be replaced?',
				'<p>The switch is made flow by flow, with no big bang. The first step is to inventory what the old middleware actually runs and how often; then the flows are rebuilt on the platform and run in parallel with the legacy system, with results compared before cutover. Each migrated flow is switched off on the old side only after it is stable, which keeps operations running throughout the transition and avoids concentrating risk on a single date.</p>',
			),

			// IA Corporativa.
			'ia-provedores-llm'          => array(
				'Which LLM providers are natively supported?',
				'<p>Connecting to the model is just one more endpoint in the integration, so it works for any provider that exposes an API — including the major cloud vendors and open models hosted on your own infrastructure. In practice, that means the agent talks to the model through the same path it uses to talk to the ERP: credentials stored in one place, calls logged, and cost limits applied before the request goes out.</p>',
			),
			'ia-pipelines-mcp'           => array(
				'How do integration pipelines become MCP tools?',
				'<p>An existing flow — checking an order in SAP, opening a ticket in ServiceNow, looking up a customer record in Salesforce — is published as a tool, with a description of what it does, the parameters it accepts, and the result it returns. The agent then sees that tool in the catalog and calls it when needed, with no direct access to the source system: authentication, profile-based permission control, and execution logging stay in the integration layer.</p>',
			),
			'ia-vs-data-factory-glue'    => array(
				'How does this approach differ from Azure Data Factory or AWS Glue?',
				'<p>Data Factory and Glue are data pipeline tools: they move volume from one point to another in batches, to feed a data warehouse. What enterprise AI requires is different — a live answer to a specific question at the moment the agent asks it, and the ability to execute an action back in the source system. That is why the layer here is application integration rather than ETL, and why it exposes tools and events in addition to tables.</p>',
			),
			'ia-tempo-rag'               => array(
				'How long does it take to deploy RAG to production?',
				'<p>With the Confluence and SharePoint connectors already ready, the timeline depends less on development and more on access and curation: releasing credentials, deciding which spaces go into the knowledge base, and defining who can see what. A well-scoped first phase usually goes live within weeks. What stretches the timeline is a disorganized document base and inconsistently inherited permissions at the source — in those cases, the cleanup work is bigger than the integration work.</p>',
			),
			'ia-troca-de-provedor'       => array(
				'Will my architecture remain flexible if I switch AI providers?',
				'<p>Yes, because the model sits behind the integration layer, not in the middle of it. The business rules, published tools, guardrails, and execution history belong to the platform; switching providers means swapping the credentials and endpoint on one side, keeping everything else in place. It also makes it possible to run more than one model in parallel — one for simple tasks, another for the expensive ones — without duplicating the integration.</p>',
			),

			// Pedido ao Recebimento (O2C).
			'o2c-tempo-venda-recebimento' => array(
				'How can you reduce the time between closing a sale and receiving payment?',
				'<p>What usually stretches the cycle is not the sale or the collection itself, but the wait in between: the order closed in the CRM that only becomes billing when someone retypes it, the invoice issued that only generates a collection the next day. By connecting CRM, ERP, and the billing system in a single flow, each step triggers the next as soon as the previous one ends — no overnight batch, no retyping. The gain shows up first in data consistency — order, invoice, and receivable with the same values — and only then in the average collection period.</p>',
			),
			'o2c-multiplos-erps-crms'    => array(
				'Can multiple ERPs and CRMs be connected in the same Order-to-Cash workflow?',
				'<p>Yes, and it is the most common scenario in companies with multiple business units or that have gone through acquisitions. Transformation rules live in the integration layer, not inside each system, so one more ERP joins as a new endpoint in the existing flow, reusing the order, billing, and reconciliation design. The real work is reconciling master data — customer, product, payment terms — which usually differs across systems.</p>',
			),
			'o2c-conciliacao-bancos'     => array(
				'How does automated reconciliation with banks and payment processors work?',
				'<p>The integration receives return files and statements from the institutions, matches each payment to the corresponding receivable in the ERP, and settles what closed. What doesn\'t match — a different amount, a partial payment, an acquirer fee deducted — goes into an exception queue with the reason, for finance to handle case by case instead of checking everything by hand. The history of each attempt is recorded, which supports auditing and allows reprocessing without duplicating settlements.</p>',
			),
			'o2c-status-do-pedido'       => array(
				'How can you track an order from start to finish?',
				'<p>Because the flow passes through a single layer, each order carries an identifier that travels across CRM, ERP, billing, and collections. That makes it possible to build an end-to-end view — which stage the order is in, when it entered that stage, what failed, and what was reprocessed — without checking system by system. Sales, finance, and logistics all look at the same status, which resolves most cross-team discrepancies before they turn into rework.</p>',
			),
			'o2c-sistemas-do-fluxo'      => array(
				'Which systems can be part of the Order-to-Cash workflow?',
				'<p>Typically the CRM where the order is closed, the ERP that bills and issues the invoice, the billing platform or payment method, the banks and acquirers that confirm receipt, and the management tools that consume average collection period metrics. Logistics systems also join the flow when delivery determines billing, and credit and collections platforms when there is limit analysis or delinquency rules. The choice depends less on the connector catalog and more on where the manual steps are today.</p>',
			),

			// Compras ao Pagamento (S2P).
			's2p-matching-3-vias'        => array(
				'How can three-way matching between purchase orders, receipts, and invoices be automated?',
				'<p>The integration reads all three documents where they originate — the purchase order in the ERP, the receiving record in the warehouse or WMS, and the invoice sent by the supplier — and compares quantity, price, and commercial terms line by line. When all three match within the company\'s defined tolerances, the invoice goes straight to payment; when there is a discrepancy, the flow stops and alerts the responsible person with the exact reason for the difference. The finance team stops checking spreadsheet after spreadsheet and deals only with exceptions.</p>',
			),
			's2p-visibilidade-gastos'    => array(
				'Can the finance team gain real-time spend visibility?',
				'<p>Yes. Because every stage of the cycle runs through the integration, the financial commitment is recorded the moment it happens: the approved requisition, the issued order, the confirmed receipt, and the released invoice. This data is consolidated by category, cost center, and supplier and sent to the company\'s ERP or BI tool, so you can track committed spend before it becomes a booked expense — and negotiate based on real volume per supplier.</p>',
			),
			's2p-segregacao-funcoes'     => array(
				'How does segregation of duties work between approval and payment?',
				'<p>Approving and paying are separate steps in the flow, with separate permissions: whoever authorizes the purchase is not the one who releases the payment, and the integration respects the roles already defined in the ERP and approval system. Every transition records who acted, when, and on which document, creating a complete approval history available for audit. No payment is triggered until the previous step has been completed by the authorized role.</p>',
			),

			// Jornada do Colaborador (H2R).
			'h2r-desligamento-acessos'   => array(
				'How can you ensure offboarding automatically revokes all access?',
				'<p>The termination recorded in the HR system becomes a single event that the integration distributes to every system tied to that employee — the identity directory, email, VPN, ERP, benefits, physical access control, and the business tools they used. Each revocation returns a confirmation, and anything unconfirmed shows up as a pending item instead of going unnoticed. The window between departure and access cutoff is measured in minutes, not in days of manual checklists.</p>',
			),
			'h2r-admissao-multiplos-sistemas' => array(
				'Can onboarding be orchestrated across multiple systems simultaneously?',
				'<p>Yes. The onboarding approved in the HRIS triggers a single activation that creates the employee on payroll, opens the email account, provisions access based on the role, enrolls them in benefits, and registers them in LMS learning paths. Steps that don\'t depend on each other run in parallel, and dependent steps respect the order — the badge, for example, is only requested after the identity exists. HR tracks progress in one place, and the new employee arrives on day one with everything ready.</p>',
			),
			'h2r-auditoria-ciclo-de-vida' => array(
				'How does change auditing work throughout the employee lifecycle?',
				'<p>Every status change — hiring, promotion, transfer, salary-band change, and termination — is recorded with the event that triggered it, the systems updated, the time of each update, and the result returned by each one. Sensitive personal data travels masked, so the history remains auditable without exposing PII. This record is available for internal and external audits and is the same basis used for turnover and tenure analysis.</p>',
			),

			// Soberania de Dados.
			'soberania-jurisdicao'       => array(
				'How does CLI Connect powered by Boomi ensure data stays within the required jurisdiction?',
				'<p>The execution engine runs inside the environment you specify — your AWS, Azure, or GCP account, or the company\'s internal data center. That\'s where data is read, transformed, and written; the platform\'s control plane handles configuration, versioning, and monitoring, not the content in transit. In practice, a record born in one region only leaves it if a flow you designed yourself tells it to.</p>',
			),
			'soberania-multi-regiao'     => array(
				'Is multi-region deployment possible for operations across multiple countries?',
				'<p>Yes, and it\'s the most common design in international operations: one execution environment per country or regulatory block, each with its own data boundary, all managed from a single place. Flows are built once and distributed to each region, which avoids maintaining parallel teams looking after nearly identical integrations — and allows a local rule, when one exists, to appear as an explicit exception rather than a full copy of the project.</p>',
			),
			'soberania-auditoria'        => array(
				'How does auditing where data was processed work?',
				'<p>Every execution leaves a record of which environment processed it, when, with which flow version, and with what result. That history is what supports the answer to an auditor: instead of a policy statement, you show the execution trail by region. Records can be kept in your own environment and exported to the observability or compliance tool the company already uses.</p>',
			),

			// Centro de Excelência em Integração.
			'cei-catalogo-reutilizavel'  => array(
				'How can you structure an internal catalog of reusable integrations?',
				'<p>The catalog starts with an inventory of what already exists: each pipeline in production becomes an entry with an owner, connected systems, input and output contract, and criticality level. From there, the parts that repeat across projects — authentication, error handling, transformation of the same business object — are extracted into versioned capsules, published to the whole organization. The benefit shows up in the second project: instead of rebuilding the connection from scratch, the team assembles the integration from already-approved pieces.</p>',
			),
			'cei-governanca-aprovacao'   => array(
				'How does governance work for approving new integrations?',
				'<p>Every integration goes through a review flow before reaching production: whoever builds it is not whoever approves it, and promotion between environments requires sign-off from a technical lead at the Center of Excellence. What is checked at this stage is always the same set — adherence to the naming standard, credentials stored in the vault, error handling and retry configured, and no duplication of items already in the catalog. Access is controlled by role, so that creating, changing, and publishing are separate permissions.</p>',
			),
			'cei-custo-e-performance'    => array(
				'Can the cost and performance of each integration be measured centrally?',
				'<p>Yes. Because all integrations run on the same platform and follow the same instrumentation standard, processed volume, execution time, error rate, and resource consumption are available in a single dashboard, broken down by integration, by connected system, and by responsible area. That data is what supports the Center of Excellence\'s next decisions: which flows to optimize, which to consolidate, and which to retire due to low use.</p>',
			),

			// Visão 360° do Cliente.
			'v360-resolucao-identidade'  => array(
				'How can you resolve a customer’s identity across different systems?',
				'<p>Each system stores the customer under its own key — code in the ERP, ID in the CRM, email in support — which is why the same company shows up three times with different data. Identity resolution matches those identifiers using matching rules (document, email domain, legal name) and keeps a mapping table between them. The unified profile becomes the reference, and each system keeps working with the key it already uses, with no record migration.</p>',
			),
			'v360-tempo-real-ou-batch'   => array(
				'Is the 360° view updated in real time or in batches?',
				'<p>In real time: every relevant change in a connected system — an invoiced order, a closed ticket, a corrected registration detail — triggers an update to the unified profile the moment it happens, without waiting for the overnight window. Batch loads remain available for what makes sense to process in bulk, such as the initial history load or legacy databases, but day-to-day operations don\'t depend on them.</p>',
			),
			'v360-contexto-agente-ia'    => array(
				'How does an AI agent use this unified view?',
				'<p>The agent consults the unified profile before responding or acting, and receives at once what would be scattered across CRM, ERP, support, and product: active contracts, open orders, recent tickets, and product usage. With that context, the answer stops being generic and the actions taken — opening a ticket, updating a record, escalating a case — happen on current data. The same per-system read and write controls apply to the agent, so it only sees and changes what was authorized.</p>',
			),
		);
	}

	/**
	 * FAQ das soluções de Departamento.
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	protected function faq_en_departamento() {
		return array(
			// Recursos Humanos (RH).
			'rh-hris-folha-prazo'        => array(
				'How long does it take to integrate HRIS with payroll?',
				'<p>The timeline depends far less on development than on access to the systems and the quality of the records. When HRIS and payroll expose documented APIs and credentials are already approved, the flow for hires, moves, and terminations usually goes live in weeks. What stretches the schedule is reconciling divergent records between the two systems and certification with the vendor. Because components are reusable, the first integration is the slowest and the following ones build on what was already created.</p>',
			),
			'rh-autonomia-do-time'       => array(
				'Can HR manage integrations without relying on the development team?',
				'<p>Day to day, yes. The HR team tracks executions, sees where a record stopped, and reprocesses what failed from its own dashboard, without opening a ticket. Structural changes — adding a new system to the flow or changing a field\'s rules — still go through whoever maintains the integration, but they start from ready-made components, so they are configuration adjustments, not projects.</p>',
			),
			'rh-criterios-plataforma'    => array(
				'What criteria should I consider when choosing an HR integration platform?',
				'<p>Three points matter more than the connector list. The first is personal data handling: the platform must detect and mask sensitive information before moving it, not after. The second is traceability — every hire, move, and termination must leave a record of when it passed through, where it went, and what happened if it failed. The third is reuse: flows built as components lower the cost of each new integration, while point-to-point integrations grow in maintenance with every system added.</p>',
			),
			'rh-dados-sensiveis'         => array(
				'How is sensitive employee data protected during integrations?',
				'<p>Protection happens inside the flow itself. Fields such as CPF, banking data, and health information are identified automatically and masked before moving on to the destination system, so only those who need the complete data receive it. Traffic is encrypted end to end, access is granted by profile, and every movement is recorded in an audit trail — which is what supports compliance with LGPD requirements without relying on manual discipline.</p>',
			),
			'rh-mudanca-de-api'          => array(
				'How do changes to HRIS vendors’ APIs affect integrations?',
				'<p>The impact stays contained in the translation layer. Each system speaks a common internal format, so a new version of the HRIS API only requires adjusting the part that talks to it — the rest of the flow, including payroll, identity, and training, stays unchanged. New versions are certified in a separate environment before going into production, and monitoring alerts when an endpoint changes behavior, instead of the failure showing up at payroll close.</p>',
			),

			// Operações de Receita (RevOps).
			'revops-crm-automacao-prazo' => array(
				'How long does it take to connect a CRM and a marketing automation platform?',
				'<p>Development is usually the short part: CRM and marketing automation tools have well-documented APIs and ready-made connectors, so a lead and opportunity flow goes live in a few weeks. What stretches the timeline is the business decision — defining which system owns each field, what characterizes a qualified lead, and how to handle the existing duplicate records. It\'s worth starting with a single flow, putting it into production, and expanding from there.</p>',
			),
			'revops-sem-desenvolvedor'   => array(
				'Can the RevOps team build integrations without dedicated developers?',
				'<p>Yes, for most of the day-to-day work. The visual builder assembles the flow by dragging and connecting steps, with AI support when mapping fields and suggesting data-handling rules, and whoever knows the sales process can create, adjust, and monitor automations without writing code. IT still steps in where it makes sense — credential release, review of critical flows, and cases requiring more elaborate logic — but stops being the bottleneck for every small adjustment.</p>',
			),
			'revops-ponto-a-ponto-ipaas' => array(
				'What is the difference between point-to-point integration and an iPaaS?',
				'<p>A point-to-point integration connects two systems directly and works well while there are two. The problem appears at scale: each new tool multiplies connections, each with its own logic and its own error handling, and nobody sees the whole picture. An iPaaS puts a layer in the middle — systems talk to it, not to each other. That centralizes monitoring, reuses mappings, and means swapping a tool means redoing one stretch, not the whole web.</p>',
			),
			'revops-mudanca-api'         => array(
				'How do changes to system APIs affect integrations?',
				'<p>Version changes are expected and handled in the integration layer, not in each flow. Because the mapping between each system\'s format and the internal format is isolated, an API change usually requires an adjustment in a single place, without touching the flows that depend on it. Monitoring flags the failure as soon as it happens, affected messages are held in a queue and reprocessed after the fix, with no lost records.</p>',
			),
			'revops-protecao-dados'      => array(
				'How is sales data protected during integrations?',
				'<p>Traffic is encrypted end to end and each system\'s credentials stay in a vault, never inside the flow. Access is granted by profile, so whoever operates the automations doesn\'t need to see the sensitive content passing through them, and every movement is recorded in an audit trail — who changed what, when, and with what result. The operation follows the compliance and security standards listed on this page.</p>',
			),

			// Marketing.
			'mkt-velocidade-sincronizacao' => array(
				'How fast is synchronization between the marketing platform and the CRM?',
				'<p>Flows work by event, not by batch: as soon as a lead is created or updated, the message enters the queue and reaches the other system within seconds — the project benchmark is to keep the cycle under a minute. What usually weighs on that time is not the integration platform but the destination system\'s API limits, which are respected automatically to avoid blocks from too many calls.</p>',
			),
			'mkt-marketing-operations'   => array(
				'Can the Marketing Operations team manage integrations without relying on IT?',
				'<p>For the most part, yes. Flow design is low-code and the monitoring dashboards show volume, errors, and reprocessing without requiring technical log reading, so mapping, field, and segmentation-rule adjustments stay with the marketing team itself. IT stays in the loop for what is its responsibility — releasing credentials, approving access to internal systems, and setting data policies — but stops being the queue for every campaign change.</p>',
			),
			'mkt-ipaas-vs-nativas'       => array(
				'What is the difference between an iPaaS and native marketing automation platform integrations?',
				'<p>Native integrations handle the pair of systems they were built for well, with the mapping the vendor chose to offer. An iPaaS acts as an intermediate layer: it connects marketing, CRM, ERP, paid media, and analytics with the same logic, lets you transform and enrich data in transit, applies its own deduplication rules, and keeps all history auditable in one place. In practice, the native integration is enough while the ecosystem is small; the iPaaS is what sustains growth without multiplying point-to-point connections.</p>',
			),
			'mkt-criterios-plataforma'   => array(
				'What criteria should I consider when choosing a marketing integration platform?',
				'<p>It\'s worth looking at five points: connector coverage for the tools already in use; the ability to process launch peaks and seasonal campaigns without losing messages; the autonomy the marketing team gains to operate without opening tickets; visibility into errors and reprocessing; and personal data handling, including where data travels and where it is stored. Total cost counts too — beyond the license, consider who will operate and monitor the platform day to day.</p>',
			),
			'mkt-lgpd-gdpr'              => array(
				'How does the platform ensure LGPD and GDPR compliance during data transfer?',
				'<p>Data travels encrypted end to end, and the connection to internal systems is made through an agent that communicates from the inside out, without exposing inbound firewall ports. Each flow records who accessed what and when, which supports audit and deletion requests under both laws. Sensitive fields can be masked or simply not transmitted, and consent and opt-out rules are applied in the flow itself, so a contact who revoked permission stops being distributed to the other platforms.</p>',
			),

			// Financeiro.
			'fin-tempo-erp'              => array(
				'How long does it take to integrate SAP, Oracle, or NetSuite?',
				'<p>All three already have ready-made connectors, so the timeline depends less on development and more on access to the environment. Common finance flows — trial balance, accounting entries, accounts payable — usually go live in weeks, counted from credential release and design sign-off by the accounting team. What stretches the timeline is heavy ERP customization and chart-of-accounts divergence between units, not the connection itself.</p>',
			),
			'fin-autonomia-financeiro'   => array(
				'Can the finance team monitor integrations without relying on IT?',
				'<p>Yes. Day-to-day monitoring — whether the overnight batch ran, how many entries came in, which record failed and why — lives in an operations dashboard the finance area accesses directly, with reprocessing of what failed without opening a ticket. What stays with IT is structural change: creating a new flow, changing a credential, or touching a business rule.</p>',
			),
			'fin-nativa-vs-ipaas'        => array(
				'What is the difference between native ERP integrations and an iPaaS?',
				'<p>The native integration handles the pair of systems it was built for well, but each new endpoint becomes an isolated project, with its own rule, its own log, and its own maintenance. The iPaaS places a single layer between all systems: transformation rules, execution history, error handling, and access governance live in one place, and a new business unit reuses what was already built instead of starting over.</p>',
			),
			'fin-criterios-plataforma'   => array(
				'What criteria should I consider when choosing an integration platform for Finance?',
				'<p>Start with traceability: every movement needs a complete record of what came in, what went out, and who changed it, because that is what supports the audit. Then check the connector catalog for the ERPs and banks you already use, failure behavior (reprocessing without duplicating entries), access control by profile, and where execution happens — inside your infrastructure, when corporate policy requires it. Finally, evaluate the evolution model: financial integration changes all the time, and depending on a new project for every adjustment gets expensive.</p>',
			),
			'fin-atualizacao-apis'       => array(
				'How do ERP API updates affect integrations?',
				'<p>The impact stays contained in the connection layer. When the vendor publishes a new version, it is the connector that is updated — flows, rules, and destinations stay as they are. Changes announced in advance are validated in a separate environment before going into production; when something breaks without warning, messages are held and reprocessed after the fix, with no lost entries or duplication.</p>',
			),
		);
	}

	/**
	 * FAQ das soluções de Indústria.
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	protected function faq_en_industria() {
		return array(
			// Serviços Financeiros.
			'sf-fin-core-banking'        => array(
				'How long does it take to integrate a core banking system?',
				'<p>The first flows usually go live in weeks, not months. The timeline depends on the core system used, data volume, and required security validations, but implementation is phased: critical integrations go live first and the rest follow in subsequent waves, without halting operations.</p>',
			),
			'sf-fin-legados'             => array(
				'Does CLI work with legacy systems?',
				'<p>Yes. In addition to REST and SOAP APIs, the platform connects to databases, files, messaging queues, and internal services that expose no API. For on-premises environments, communication goes through an agent installed inside the corporate network, without opening inbound firewall ports.</p>',
			),
			'sf-fin-open-finance'        => array(
				'How do integrations support Open Finance initiatives?',
				'<p>Integrations are built on a governed API layer, with versioning, access control, and end-to-end traceability. This makes it possible to expose and consume partner services at the pace regulation and the Open Finance phases advance, without rewriting the architecture with every change.</p>',
			),
			'sf-fin-dados-ia'            => array(
				'Can legacy data be used in AI projects?',
				'<p>Yes. Integrations normalize and connect information that is currently scattered across systems, leaving it in a reliable, traceable format. It is this curated dataset that feeds intelligent agents, decision engines, and advanced analytics.</p>',
			),
			'sf-fin-dados-sensiveis'     => array(
				'How does CLI protect sensitive data during integrations?',
				'<p>Data travels encrypted, credentials are kept in a vault, and every access is logged for auditing. Operations follow the platform\'s compliance standards — SOC 2, ISO 27001, PCI DSS, and LGPD/GDPR, among others — and flows are designed to expose only the information each system needs.</p>',
			),

			// Manufatura.
			'mf-ipaas-vs-sap'            => array(
				'What is the difference between an iPaaS and SAP Integration Suite or SAP MII?',
				'<p>SAP Integration Suite and SAP MII handle very well anything that starts and ends inside the SAP world. An iPaaS treats integration as an independent layer: the same environment connects SAP S/4HANA, MES, WMS, Salesforce, industrial systems, and cloud services, with unified governance and monitoring. In practice, the two coexist — the iPaaS takes on the flows that cross system boundaries and keeps each new project from becoming a point-to-point integration.</p>',
			),
			'mf-ot-nuvem-seguranca'      => array(
				'Can industrial equipment be securely connected to the cloud?',
				'<p>Yes. Communication with the industrial environment goes through an agent installed inside the network itself, which opens the connection from the inside out — there is no need to expose inbound firewall ports. On top of that runs a zero-trust architecture: data encrypted in transit, credentials in a vault, and every access logged, with each flow seeing only the information it needs.</p>',
			),
			'mf-mulesoft'                => array(
				'Can CLI Connect replace platforms such as MuleSoft?',
				'<p>Yes, this kind of replacement is a common project scenario. The assessment involves mapping existing integrations, processed volume, and governance needs, and migration is done in waves: critical flows go first and the rest follow in stages, keeping both environments running in parallel until cutover. The gain is usually in maintenance cost and in the speed of creating new flows.</p>',
			),
			'mf-compliance-industrial'   => array(
				'Does the platform meet industrial compliance requirements?',
				'<p>The platform operates under the security and privacy standards listed on this page — SOC 2, ISO 27001, ISO 27701, ISO 27018, PCI DSS, and GDPR/LGPD, among others. For industry, what usually matters most is traceability: every flow execution is recorded, with version history and an audit trail, which supports quality and process-validation requirements.</p>',
			),
			'mf-iot-volume'              => array(
				'How does the platform handle large volumes of IoT sensor data?',
				'<p>Processing is elastic and runs as a continuous stream, with queues that absorb collection spikes without losing messages. Instead of dumping raw data at the destination, flows filter, aggregate, and normalize it along the way — so only data with analytical use reaches data platforms and AI models, reducing storage cost and response time.</p>',
			),

			// Logística (3PL).
			'lg-onboarding-cliente'      => array(
				'How long does it take to onboard a new customer?',
				'<p>The timeline depends on how many systems are in the flow, but the gain comes from reuse: connectors for ERPs and WMS already exist and are reused from one contract to the next. In practice, what used to be a from-scratch integration project becomes the configuration of an already validated flow — which is what supports the 50% reduction in partner and system integration time cited on this page.</p>',
			),
			'lg-avaliar-plataforma-3pl'  => array(
				'What should you look for in a platform for 3PL providers?',
				'<p>Three points usually decide the choice: whether the platform reuses integrations across clients or forces a fresh start with each contract; whether it governs cloud systems and those installed on the client\'s infrastructure in the same environment; and whether the model handles seasonal peaks without requiring year-round contracted capacity. It is also worth checking the audit trail, since the operator is accountable for third-party data.</p>',
			),
			'lg-erp-on-premises'         => array(
				'Does the platform connect to on-premises ERP systems?',
				'<p>Yes. Connections to ERPs and WMS installed on the client\'s network go through an agent inside the client\'s own infrastructure, which opens communication from the inside out — without exposing inbound firewall ports. Cloud and on-premises flows stay under the same governance and monitoring environment.</p>',
			),
			'lg-custo-alto-volume'       => array(
				'How does pricing work for high-volume operations?',
				'<p>Sizing is based on processed volume and the number of active integrations, not the number of users. Because flows filter and aggregate data along the way, the cost of large operations tends to grow less than proportionally to the number of orders and events, and seasonal peaks are absorbed by elastic processing.</p>',
			),
			'lg-multiplas-transportadoras' => array(
				'Can you integrate multiple carriers without building a separate integration for each one?',
				'<p>Yes — it is one of the use cases on this page. Instead of a dedicated connection per carrier, integration is centralized: pickup, tracking, and delivery run through a common flow, and each carrier joins as one more configuration. Adding a new one stops being a development project.</p>',
			),

			// Software (ISV).
			'isv-tempo-primeira-integracao' => array(
				'How long does it take to build a native integration with Salesforce or SAP?',
				'<p>The first integration usually goes live in about five days. The advantage is that you don\'t start from scratch: the connectors for Salesforce, SAP, and other enterprise systems already exist, and the work focuses on mapping fields and business rules in a low-code environment. Later integrations are even faster, because they reuse the components built in the first one.</p>',
			),
			'isv-mudanca-api-parceiro'   => array(
				'What happens when a partner changes its API?',
				'<p>The update happens in the integration layer, not inside your product. Because the connector is maintained on the platform and shared by all customers who use it, the change is applied once and covers the entire customer base — instead of becoming a fix per customer. Centralized monitoring shows which flows were affected before that reaches the end user.</p>',
			),
			'isv-isolamento-multi-tenant' => array(
				'How does data isolation work in multi-tenant environments?',
				'<p>Each customer operates with its own credentials and runtime environment, and a flow can only see the data of the tenant it belongs to. When the scenario requires it, execution happens inside the customer\'s own infrastructure, with no VPN or open ports — sensitive data never leaves their perimeter, and the central dashboard receives only execution records.</p>',
			),
			'isv-custo-conectores-internos' => array(
				'What is the true cost of maintaining in-house connectors?',
				'<p>The visible cost is building it; the real burden is maintenance. Each in-house connector becomes proprietary code that has to keep up with API, authentication, and volume changes, and that effort grows with the customer base. With reusable integrations, the product team stops maintaining individual connectors and operations scale with platform usage.</p>',
			),
			'isv-cargas-elevadas'        => array(
				'Can the platform handle very high processing loads?',
				'<p>Yes. Processing is elastic and uses queues that absorb spikes without losing messages, which makes it possible to serve anything from a small customer to operations with millions of executions per month in the same environment. The operations dashboard tracks volume, latency, and failures per customer, and capacity grows with usage without requiring flows to be rewritten.</p>',
			),

			// Varejo.
			'vj-composable-commerce'     => array(
				'Why is integration essential to a composable commerce strategy?',
				'<p>Composable commerce replaces the single platform with hand-picked pieces — storefront, cart, search, payment, OMS — and that is exactly what shifts the weight to the integration layer. Without it, each new piece becomes a point-to-point connection with all the others. With an integration layer in the middle, each system talks to that layer just once, and swapping a component no longer means rebuilding the entire architecture.</p>',
			),
			'vj-experiencia-cliente'     => array(
				'How does integration improve the customer experience?',
				'<p>Most of the friction consumers perceive comes from mismatched data: inventory that doesn\'t match between store and website, an order customer service can\'t see, a promotion that only works in one channel. When sales, customer service, inventory, and logistics share the same up-to-date information, the journey stays consistent at every touchpoint — and customer service can respond with the full history in hand.</p>',
			),
			'vj-cadeia-suprimentos'      => array(
				'How can you reduce the impact of supply chain uncertainty?',
				'<p>By shrinking the time between what happens in the supply chain and what operations can see. With suppliers, ERP, WMS, and carriers integrated, stockouts, supply delays, and deadline changes surface while there is still time to react — move inventory between stores, call on an alternative supplier, or reschedule replenishment — instead of becoming a surprise at month-end close.</p>',
			),
			'vj-ultima-milha'            => array(
				'Does CLI Connect help optimize last-mile delivery?',
				'<p>Yes. The platform connects the order to logistics systems, carriers, and routing tools, so the delivery origin decision, carrier choice, and route all take real inventory, promised delivery time, and cost into account. Tracking comes back along the same path and feeds customer follow-up and operations metrics, with no spreadsheets in between.</p>',
			),
			// Seguros.
			'sg-prazo-guidewire-duck-creek' => array(
				'How long does it take to integrate Guidewire or Duck Creek?',
				'<p>The timeline depends on how many processes go in the first wave, not on the size of the core. Because the connection is made through an integration layer over existing APIs, a well-scoped flow — issuing a policy or opening a claim, for example — usually ships in weeks, not months. The usual path is to start with a high-volume process, put it in production, and keep expanding from there.</p>',
			),
			'sg-plataforma-vs-conectores' => array(
				'What are the advantages of using a platform instead of native connectors?',
				'<p>Native connectors handle one pair of systems at a time well, but each new endpoint becomes a project of its own, with its own monitoring and maintenance. A platform treats integration as a single layer: the same environment connects the insurance core, the CRM, broker portals, and cloud services, with centralized governance, versioning, and audit trails. The benefit shows when the number of integrations grows.</p>',
			),
			'sg-criterios-escolha'       => array(
				'What should insurers consider when choosing an integration platform?',
				'<p>Four points usually decide it: whether the platform talks to the market\'s core systems without custom development; whether it meets regulatory requirements for handling sensitive data; whether it records every execution in an auditable way; and whether the internal team can create new flows without depending on third parties. The fifth point, less often mentioned, is the cost of keeping integrations alive over the years.</p>',
			),
			'sg-modernizar-sem-trocar-core' => array(
				'Can operations be modernized without replacing the core system?',
				'<p>Yes — that is precisely the point of this approach. The core remains the source of truth for policies and claims, and the integration layer exposes that data to digital channels, the CRM, and partners. In practice, the insurer launches new products and experiences on top of the system it already has, without taking on the risk and timeline of a full replacement.</p>',
			),
			'sg-open-insurance'          => array(
				'How does the platform meet Brazil’s Open Insurance requirements?',
				'<p>Open Insurance requires exposing and consuming data through standardized APIs, with customer consent and traceability for every exchange. The platform covers this design: it publishes APIs following the standards set by SUSEP, controls authentication and the scope of each consent, and keeps a record of every call. That way, regulatory compliance rests on the same layer that already connects internal systems.</p>',
			),

			// Hotelaria e Turismo.
			'ht-pms-legado'              => array(
				'Can legacy on-premises PMS systems be integrated?',
				'<p>Yes. Legacy PMS systems running on the property\'s own server remain the most common case in hospitality, and they don\'t need to be replaced to integrate. The connection is made by an agent installed inside the hotel\'s own network, which talks to the system through whatever resource it already offers — database, file, web service, or queue — and opens communication from the inside out, without exposing inbound ports on the firewall. The PMS stays as it is and starts feeding the other systems.</p>',
			),
			'ht-pos-fidelidade'          => array(
				'How can POS systems be integrated with a loyalty program in real time?',
				'<p>Every charge recorded at the POS — restaurant, bar, spa, minibar — becomes an event the platform sends to the loyalty program in real time, already linked to the guest\'s profile through the active reservation. The return path is automatic too: balance, tier, and benefits flow back to the POS and PMS, so the discount or complimentary item appears during the same service interaction, without the operator checking another system.</p>',
			),
			'ht-tempo-producao'          => array(
				'How long does it take to deploy an integration to production?',
				'<p>It depends far less on development time than on access to the systems. Flows that use ready-made connectors and a documented API usually go live within weeks; what stretches the timeline is credential release, certification with the PMS vendor, and cleaning up records. Because the components are reusable, the first integration takes the longest and the following ones build on what was already created.</p>',
			),
			'ht-alta-demanda'            => array(
				'Can the platform handle high reservation volumes during peak demand?',
				'<p>Yes — and peak demand is exactly what the architecture was designed for. Processing is elastic and queue-based, so a holiday, high season, or flash sale grows the queue without bringing the flow down or losing messages. If a destination system slows down or becomes unavailable, messages are held and automatically reprocessed when it returns, preserving the order of events for each reservation.</p>',
			),
			'ht-franquias-padronizacao'  => array(
				'How can integrations be standardized across franchises using different systems?',
				'<p>Standardization happens in the middle of the journey, not at the endpoints. A single format is defined for reservation, guest, and consumption, and each property only adds the translation segment from its own system to that format — the rest of the flow is the same across the whole network. A new property joins by reusing the model, and whoever operates the network starts seeing all properties through the same metrics, even with different PMS systems in each one.</p>',
			),

			'vj-visao-360'               => array(
				'What are the benefits of building a 360-degree customer view?',
				'<p>Bringing purchases, support interactions, returns, and marketing interactions together in a single profile changes what operations can do: recommendations based on real history, campaigns that don\'t repeat offers for products already purchased, customer service that doesn\'t ask for the same information twice, and a reliable read on repeat purchases and lifetime value.</p>',
			),
		);
	}

	/**
	 * FAQ do Programa de Parceiros (respostas em rascunho, como no português).
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	protected function faq_en_parceiros() {
		return array(
			'parceiros-remuneracao'    => array(
				'How does the Partner Program pay partners?',
				'<p>Partners receive 10% of the net monthly revenue from the contracts that come from their referral, under the program rules.</p>',
			),
			'parceiros-recorrencia'    => array(
				'Is the commission recurring or a one-off payment?',
				'<p>It is recurring: the commission is calculated every month for as long as the referred client keeps an active contract with CLI Connect.</p>',
			),
			'parceiros-equipe-tecnica' => array(
				'Do I need a technical team to become a partner?',
				'<p>No. CLI Connect designs, deploys and runs the solution. The partner focuses on the client relationship and on sourcing the opportunity.</p>',
			),
			'parceiros-negociacao'     => array(
				'Who negotiates the commercial terms with the client?',
				'<p>The partner takes part in the commercial process together with CLI Connect, which structures and approves the proposal sent to the client.</p>',
			),
			'parceiros-contrato'       => array(
				'Who signs the contract and invoices the client?',
				'<p>CLI Connect signs and invoices the end client directly, and is responsible for compliance and ongoing operations.</p>',
			),
			'parceiros-pagamento'      => array(
				'When is the commission paid?',
				'<p>The commission is calculated once the client payment is received and paid according to the schedule set in the partnership agreement.</p>',
			),
		);
	}

	/**
	 * FAQ da página CLI Flow (a pergunta sobre Fluig segue o rascunho do português).
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	protected function faq_en_cli_flow() {
		return array(
			'cli-flow-prazo' => array(
				'How long until the first process goes live?',
				'<p>5 days after mapping.</p>',
			),
			'cli-flow-licenca' => array(
				'Do users need an ERP license?',
				'<p>It depends on the contract with each vendor. In some cases, people who only look things up or approve no longer need a full license; in others, such as SAP Digital Access, the vendor charges for the documents created by the integration. Ask for an assessment before changing any license: we show you what applies to your contract.</p>',
			),
			'cli-flow-criar-processos' => array(
				'Can I create and change my own processes?',
				'<p>Yes. Create and change steps, deadlines, approval levels and screens in the visual editor, with no coding. If you prefer, leave it to CLI.</p>',
			),
			'cli-flow-on-premise' => array(
				'Does it work with on-premise SAP or Protheus?',
				'<p>Yes. CLI Connect reaches your system through the cloud, a VPN or a runtime inside your network.</p>',
			),
			'cli-flow-fluig' => array(
				'I already use Fluig or Power Automate. Why CLI Flow?',
				'<p>The contract is signed directly between CLI and the end customer. The customer also pays CLI directly; the partner does not need to invoice the CLI solution to the customer.</p>',
			),
			'cli-flow-dados' => array(
				'Where does the process data come from?',
				'<p>From the systems themselves — ERP, CRM, payroll, banks and the tax authority — through CLI Connect integrations. Nobody retypes data or updates statuses by hand.</p>',
			),
		);
	}
}
