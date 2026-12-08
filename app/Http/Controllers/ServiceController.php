<?php

namespace App\Http\Controllers;

use App\Services\SeoService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Authoritative catalog of Nexteck core technology & software services.
     */
    public static function getServicesCatalog(): array
    {
        return [
            'custom-software-development' => [
                'slug' => 'custom-software-development',
                'name' => 'Custom Software Development',
                'badge' => 'Bespoke Engineering • UK, USA & UAE',
                'seo_title' => 'Custom Software Development Company UK | Nexteck',
                'meta_description' => 'Bespoke custom software development for UK, US & UAE enterprises. Client-owned IP, scalable architecture, web portals, and core business platforms.',
                'focus_keyword' => 'Custom Software Development Company UK',
                'secondary_keywords' => 'Bespoke Software Development UK, Custom Business Software, Enterprise Application Development, Custom Software Development Company USA, Custom Software Development Company UAE',
                'h1' => 'Custom Software Development Built Around Your Commercial Model',
                'hero_subtitle' => 'When off-the-shelf tools cap growth or force awkward workarounds, Nexteck engineers bespoke web applications, client portals, and core platforms with 100% client IP ownership.',
                'overview' => 'Nexteck designs and builds bespoke software platforms for growing SMEs and mid-market enterprises across the United Kingdom, United States, and United Arab Emirates. Every architecture starts with a diagnostic audit of your processes, data flows, and commercial bottlenecks—ensuring every module maps to measurable operational return rather than generic features.',
                'problems_solutions' => [
                    [
                        'problem' => 'Off-the-shelf SaaS tools force teams into rigid workflows and manual spreadsheet workarounds.',
                        'solution' => 'Purpose-built internal portals, booking engines, and operational software tailored to your exact approval rules and customer journey.',
                    ],
                    [
                        'problem' => 'Vendor lock-in and escalating per-seat SaaS licensing fees erode operating margins as headcount grows.',
                        'solution' => '100% client-owned source code, documented APIs, and clean handover to your internal or partner engineering team.',
                    ],
                    [
                        'problem' => 'Legacy monoliths slow down product updates and block integration with modern reporting or AI tools.',
                        'solution' => 'Modular, API-first software modernisation using phased strangler-fig migration with zero business disruption.',
                    ],
                ],
                'features' => [
                    ['title' => '100% Client IP Ownership', 'desc' => 'Full repository, architecture diagrams, and deployment ownership from day one with zero licensing hostage-taking.'],
                    ['title' => 'Security & UK GDPR by Design', 'desc' => 'Role-based access control, encrypted data stores, audit trails, and bilateral NDA protection from initial discovery.'],
                    ['title' => 'Modular, Scalable Backends', 'desc' => 'Clean domain architecture engineered to absorb growth across UK, US, and UAE business units.'],
                    ['title' => 'SOP & Team Handover', 'desc' => 'Operational documentation and structured staff training so your team runs the platform confidently.'],
                ],
                'tech_stack' => ['Laravel & PHP 8+', 'Python Services', 'REST & Webhook APIs', 'MySQL & PostgreSQL', 'AWS, Microsoft Azure & Google Cloud', 'Modern Responsive Frontend'],
                'process' => [
                    ['step' => '01', 'title' => 'Architecture & Friction Audit', 'desc' => 'Map existing tools, manual handoffs, compliance requirements, and total cost of ownership.'],
                    ['step' => '02', 'title' => 'Costed Blueprint & Scope', 'desc' => 'Define data models, security controls, and a transparent 30-60-90 day build roadmap before code starts.'],
                    ['step' => '03', 'title' => 'Iterative Sprint Delivery', 'desc' => 'Ship production-ready increments with automated testing, staging validation, and weekly executive reviews.'],
                    ['step' => '04', 'title' => 'Launch, Telemetry & Enablement', 'desc' => 'Deploy to hardened cloud infrastructure with monitoring, KPI dashboards, and full team handover.'],
                ],
                'faqs' => [
                    [
                        'q' => 'How does custom software development compare to off-the-shelf SaaS for UK SMEs?',
                        'a' => 'Off-the-shelf SaaS works well for standard back-office functions like payroll, but custom software eliminates manual spreadsheet bridges, per-user licensing bloat, and workflow compromises where your business model differentiates.',
                    ],
                    [
                        'q' => 'Who owns the source code and intellectual property built by Nexteck?',
                        'a' => 'Clients retain 100% ownership of all custom source code, architectural diagrams, documentation, and cloud assets delivered under the engagement.',
                    ],
                    [
                        'q' => 'Can Nexteck modernise an existing legacy application without downtime?',
                        'a' => 'Yes. We audit the legacy codebase and database first, then replace high-friction modules incrementally behind stable API boundaries so daily operations continue uninterrupted.',
                    ],
                    [
                        'q' => 'Does Nexteck work with clients outside London and the UK?',
                        'a' => 'Yes. While headquartered in London serving the UK market, we actively deliver custom software architecture and engineering for organisations across the United States and the United Arab Emirates.',
                    ],
                ],
                'related_services' => ['ai-development', 'system-integration', 'it-consulting'],
                'related_industries' => ['banking-fintech', 'e-commerce', 'professional-services'],
            ],
            'ai-development' => [
                'slug' => 'ai-development',
                'name' => 'AI Development & Integration',
                'badge' => 'Applied AI & Agents • UK, USA & UAE',
                'seo_title' => 'AI Development & Consulting Company UK | Nexteck',
                'meta_description' => 'Pragmatic AI development, custom AI agents, and secure enterprise AI integration in the UK, USA & UAE. Built around measurable ROI and governance.',
                'focus_keyword' => 'AI Development Company UK',
                'secondary_keywords' => 'AI Consulting Services UK, Custom AI Agent Development, AI Integration Services, AI Integration for SMEs, AI Consulting Services UAE',
                'h1' => 'Pragmatic AI Development & Enterprise Integration',
                'hero_subtitle' => 'Move beyond disconnected AI experiments. Nexteck embeds governed AI workflows, document intelligence, and custom AI agents directly into your ERP, CRM, and operational stack.',
                'overview' => 'Many businesses know AI matters, yet struggle with fragmented pilots, hallucination risks, and unclear ROI. Nexteck approaches AI development from an architecture and governance standpoint: auditing data readiness, scoring high-impact use cases, and integrating reliable AI models into real operational workflows.',
                'problems_solutions' => [
                    [
                        'problem' => 'Teams experiment with ad-hoc public AI tools, creating data privacy exposure without measurable productivity gains.',
                        'solution' => 'Private, permission-aware AI integration with clear UK GDPR data boundaries, audit logging, and human-in-the-loop checkpoints.',
                    ],
                    [
                        'problem' => 'Staff spend hours triaging emails, extracting data from PDFs/claims, or drafting routine operational responses.',
                        'solution' => 'Structured document extraction pipelines and custom AI agent workflows connected directly to your CRM, inbox, or ticketing system.',
                    ],
                    [
                        'problem' => 'Leadership lacks clarity on which AI projects will pay back within 90 days versus hype.',
                        'solution' => 'Scored AI Opportunity Log ranking initiatives by hours saved, risk, data readiness, and implementation cost.',
                    ],
                ],
                'features' => [
                    ['title' => 'Custom AI Agent Workflows', 'desc' => 'Task-specific agents for triage, intake validation, proposal support, and internal knowledge retrieval with strict guardrails.'],
                    ['title' => 'Document & Claims Intelligence', 'desc' => 'Automated extraction and validation for invoices, policy schedules, engineering specs, and compliance paperwork.'],
                    ['title' => 'Enterprise Knowledge Search', 'desc' => 'Controlled retrieval over approved SOPs, technical manuals, and internal documentation with source citations.'],
                    ['title' => 'Privacy & Governance Controls', 'desc' => 'Zero-training API configurations, role-based access, and human approval steps for sensitive decisions.'],
                ],
                'tech_stack' => ['Enterprise LLM APIs', 'Python & FastAPI', 'Laravel Integration Layer', 'Vector & Relational Search', 'Google Cloud Vertex / Azure AI / AWS', 'Workflow Orchestration'],
                'process' => [
                    ['step' => '01', 'title' => 'AI Readiness & Data Audit', 'desc' => 'Assess data quality, system access, privacy constraints, and high-volume manual bottlenecks.'],
                    ['step' => '02', 'title' => 'ROI & Risk Scoring', 'desc' => 'Prioritise practical AI workflows with clear baseline metrics and human oversight rules.'],
                    ['step' => '03', 'title' => 'Controlled Integration Build', 'desc' => 'Connect AI pipelines to your CRM, ERP, or document stores with accuracy evaluation suites.'],
                    ['step' => '04', 'title' => 'Adoption & KPI Monitoring', 'desc' => 'Train internal teams, establish escalation SOPs, and track hours returned and error rates.'],
                ],
                'faqs' => [
                    [
                        'q' => 'What makes Nexteck different from generic AI agencies?',
                        'a' => 'We start with your business operating model, data quality, and software architecture before choosing models. Every AI workflow is scoped with costed ROI and governance controls rather than standalone demos.',
                    ],
                    [
                        'q' => 'How do you protect confidential company and client data in AI integrations?',
                        'a' => 'We use enterprise API endpoints with zero-data-retention / no-model-training terms, role-based permissions, and bilateral NDAs aligned with UK GDPR and enterprise security policies.',
                    ],
                    [
                        'q' => 'Can custom AI agents integrate with Salesforce, SAP, Microsoft 365, or bespoke databases?',
                        'a' => 'Yes. We design controlled API bridges and webhook pipelines so agents read and propose updates safely across existing enterprise platforms.',
                    ],
                ],
                'related_services' => ['business-automation', 'system-integration', 'custom-software-development'],
                'related_industries' => ['insurance', 'banking-fintech', 'professional-services'],
            ],
            'business-automation' => [
                'slug' => 'business-automation',
                'name' => 'Business Process Automation',
                'badge' => 'Workflow Automation • UK, USA & UAE',
                'seo_title' => 'Business Process Automation Services UK | Nexteck',
                'meta_description' => 'Business automation services for UK, US & UAE companies. Eliminate manual re-keying, automate reporting, and reclaim leadership hours in 90 days.',
                'focus_keyword' => 'Business Automation Services UK',
                'secondary_keywords' => 'Workflow Automation Services, Business Process Automation Company, Process Automation Consulting, Automated Reporting UK',
                'h1' => 'Business Process Automation That Eliminates Manual Bottlenecks',
                'hero_subtitle' => 'Stop losing senior and operational hours to copy-pasting across spreadsheets, inboxes, and disconnected tools. Nexteck automates end-to-end workflows with full auditability.',
                'overview' => 'Manual handoffs between sales, onboarding, finance, and operations create clerical errors and slow customer response times. Nexteck maps your end-to-end processes and deploys resilient workflow automation—combining reliable API pipelines, event-driven triggers, and exception-based human approvals.',
                'problems_solutions' => [
                    [
                        'problem' => 'Staff re-enter the same customer, order, or invoice data across three or more separate systems.',
                        'solution' => 'Automated event-driven sync pipelines with validation checks and dead-letter error alerts.',
                    ],
                    [
                        'problem' => 'Weekly board and operational KPI reports require hours of manual CSV exports and spreadsheet formatting.',
                        'solution' => 'Live automated reporting pipelines feeding executive KPI dashboards with zero manual prep.',
                    ],
                    [
                        'problem' => 'Client onboarding and internal approvals stall in crowded email threads.',
                        'solution' => 'Automated intake portals, document generation, e-signature triggers, and SLA escalation rules.',
                    ],
                ],
                'features' => [
                    ['title' => 'Order-to-Ledger Automation', 'desc' => 'Synchronise e-commerce, CRM quotes, invoicing, and accounting ledgers automatically.'],
                    ['title' => 'Client Onboarding Pipelines', 'desc' => 'Automate intake forms, engagement letters, KYC checks, and project workspace provisioning.'],
                    ['title' => 'Exception-Based Governance', 'desc' => 'Automated workflows handle routine records while flagging anomalies directly to managers.'],
                    ['title' => 'Documented SOP Registers', 'desc' => 'Every automated workflow includes clear fallback procedures and team ownership documentation.'],
                ],
                'tech_stack' => ['Custom Event Pipelines', 'REST & GraphQL APIs', 'Webhook Orchestration', 'ERP/CRM Connectors', 'Cloud Queues & Workers', 'BI Dashboards'],
                'process' => [
                    ['step' => '01', 'title' => 'Bottleneck Time-Motion Audit', 'desc' => 'Identify high-frequency manual tasks consuming leadership and admin capacity.'],
                    ['step' => '02', 'title' => 'Impact × Urgency Prioritisation', 'desc' => 'Sequence quick-win automations alongside structural system integrations.'],
                    ['step' => '03', 'title' => 'Resilient Workflow Engineering', 'desc' => 'Build idempotent, monitored pipelines with retries, logging, and clear failure alerts.'],
                    ['step' => '04', 'title' => 'ROI Tracking & Refinement', 'desc' => 'Measure weekly hours returned and error-rate reductions via live governance dashboards.'],
                ],
                'faqs' => [
                    [
                        'q' => 'Which business processes deliver the fastest ROI from automation?',
                        'a' => 'Client onboarding, quote-to-invoice handoffs, multi-channel order and inventory sync, and weekly KPI reporting typically generate measurable time savings within the first 30 to 90 days.',
                    ],
                    [
                        'q' => 'Do you use no-code tools or custom code for workflow automation?',
                        'a' => 'We select the most reliable approach for your volume and compliance needs—combining lightweight orchestration where suitable and custom API workers where auditability, speed, or complex logic is required.',
                    ],
                    [
                        'q' => 'Can we estimate our potential automation savings before booking an audit?',
                        'a' => 'Yes. Use our interactive Automation Savings Calculator on Nexteck to model weekly hours returned based on your team size and manual workflow load.',
                    ],
                ],
                'related_services' => ['system-integration', 'ai-development', 'crm-development'],
                'related_industries' => ['e-commerce', 'logistics-supply-chain', 'professional-services'],
            ],
            'erp-development' => [
                'slug' => 'erp-development',
                'name' => 'ERP Development',
                'badge' => 'Enterprise Operations • UK, USA & UAE',
                'seo_title' => 'Custom ERP Software Development UK | Nexteck',
                'meta_description' => 'Custom ERP software development and ERP integration services in the UK, USA & UAE. Unify inventory, procurement, finance, and production data.',
                'focus_keyword' => 'Custom ERP Software Development',
                'secondary_keywords' => 'ERP Integration Services, Enterprise Resource Planning Software UK, SAP & Oracle Integration, Manufacturing ERP Solutions',
                'h1' => 'Custom ERP Development & Enterprise Platform Integration',
                'hero_subtitle' => 'Unify procurement, inventory, production, and finance into one reliable source of truth—either through bespoke ERP modules or clean integration with SAP, Oracle, and Microsoft ecosystems.',
                'overview' => 'Growing manufacturers, distributors, and multi-site service firms often outgrow fragmented accounting packages yet find rigid tier-1 ERP rollouts slow and costly. Nexteck architects right-sized custom ERP systems and integration layers that mirror how your operations actually run.',
                'problems_solutions' => [
                    [
                        'problem' => 'Operations, warehouse stock, and finance run on separate tools with delayed reconciliation.',
                        'solution' => 'Real-time unified ERP ledger connecting inventory movements, purchase orders, job costing, and financial reporting.',
                    ],
                    [
                        'problem' => 'Shopfloor or field teams rely on paper clipboards and end-of-day spreadsheet entry.',
                        'solution' => 'Tablet-friendly ERP interfaces, barcode/RFID sync, and automated quality signoffs.',
                    ],
                    [
                        'problem' => 'Existing SAP or Oracle deployments lack custom workflows required by specialist supply chains.',
                        'solution' => 'Clean side-by-side custom portals and middleware APIs extending your core ERP without breaking upgrades.',
                    ],
                ],
                'features' => [
                    ['title' => 'Procurement & Supplier Hubs', 'desc' => 'Track RFQs, vendor compliance certificates, lead times, and multi-currency purchase orders.'],
                    ['title' => 'Real-Time Inventory & BOM Control', 'desc' => 'Multi-warehouse stock visibility, batch traceability, reorder alerts, and bill-of-materials tracking.'],
                    ['title' => 'SAP, Oracle & Accounting Sync', 'desc' => 'Reliable bi-directional integration with existing enterprise finance and ERP platforms.'],
                    ['title' => 'Executive Cost & Margin Visibility', 'desc' => 'Live unit economics, WIP tracking, and automated variance alerts for directors.'],
                ],
                'tech_stack' => ['Custom ERP Architecture', 'SAP & Oracle Connectors', 'Snowflake & BI Pipelines', 'Barcode / IoT Telemetry', 'Cloud SQL & Event Queues', 'Role-Based Security'],
                'process' => [
                    ['step' => '01', 'title' => 'Operational & Ledger Mapping', 'desc' => 'Document every inventory, procurement, fulfilment, and finance touchpoint across sites.'],
                    ['step' => '02', 'title' => 'Build vs Extend Architecture', 'desc' => 'Determine whether custom ERP modules, SAP/Oracle extensions, or phased replacement fits best.'],
                    ['step' => '03', 'title' => 'Data Migration & Module Build', 'desc' => 'Cleanse master data and build core workflows with parallel reconciliation testing.'],
                    ['step' => '04', 'title' => 'Site Rollout & Governance', 'desc' => 'Train department leads, enforce data hygiene SOPs, and monitor live operational KPIs.'],
                ],
                'faqs' => [
                    [
                        'q' => 'When should a business build custom ERP modules instead of buying an off-the-shelf ERP?',
                        'a' => 'Custom ERP development makes sense when your quoting, compliance traceability, multi-site supply chain, or manufacturing workflow is a core competitive advantage that off-the-shelf ERPs force into expensive customisations.',
                    ],
                    [
                        'q' => 'Can Nexteck integrate bespoke operational portals with SAP or Oracle?',
                        'a' => 'Yes. Our Enterprise Platform Alliances cover SAP, Oracle, Microsoft, and Snowflake—allowing bespoke web portals and factory telemetry to sync cleanly with your financial system of record.',
                    ],
                    [
                        'q' => 'How do you avoid operational disruption during ERP transitions?',
                        'a' => 'We sequence rollouts by functional module with parallel ledger verification and full staff SOP training before retiring legacy spreadsheets or tools.',
                    ],
                ],
                'related_services' => ['system-integration', 'custom-software-development', 'business-automation'],
                'related_industries' => ['manufacturing', 'logistics-supply-chain', 'oil-gas-petrochemicals'],
            ],
            'crm-development' => [
                'slug' => 'crm-development',
                'name' => 'CRM Development',
                'badge' => 'Revenue & Client Systems • UK, USA & UAE',
                'seo_title' => 'CRM Development Company UK | Custom CRM Solutions | Nexteck',
                'meta_description' => 'Custom CRM development and Salesforce/HubSpot CRM integration services for UK, US & UAE B2B firms. Unify pipeline, onboarding, and client retention.',
                'focus_keyword' => 'CRM Development Company UK',
                'secondary_keywords' => 'CRM Integration Services, Custom CRM Software Development, Salesforce Integration UK, B2B Client Portal Development',
                'h1' => 'CRM Development & Revenue Pipeline Integration',
                'hero_subtitle' => 'Turn fragmented customer records into a unified revenue engine—through custom-built B2B CRMs, client portals, or deep Salesforce and Microsoft integration.',
                'overview' => 'When sales, onboarding, and delivery teams work from disconnected spreadsheets and generic CRMs, high-value leads slip and account managers lack visibility. Nexteck builds tailored CRM systems and integration bridges that reflect your exact B2B sales cycle, SLA rules, and renewal workflows.',
                'problems_solutions' => [
                    [
                        'problem' => 'Sales pipelines live in one tool while project delivery, billing, and support live elsewhere.',
                        'solution' => 'Unified CRM-to-delivery integration connecting deal close directly to onboarding, invoicing, and account health.',
                    ],
                    [
                        'problem' => 'Generic CRMs require excessive per-seat add-ons and still fail to match specialist quoting or compliance steps.',
                        'solution' => 'Custom CRM platforms and client portals engineered around your exact pricing matrices, approvals, and NDA/KYC workflows.',
                    ],
                    [
                        'problem' => 'Duplicate customer records and inconsistent data prevent reliable revenue forecasting.',
                        'solution' => 'Automated data hygiene, lead enrichment, and executive pipeline governance dashboards.',
                    ],
                ],
                'features' => [
                    ['title' => 'Custom B2B Pipelines & Quoting', 'desc' => 'Configure multi-stage enterprise deal tracking, approval thresholds, and automated proposal workflows.'],
                    ['title' => 'Client Self-Service Portals', 'desc' => 'Give clients secure access to documents, project milestones, support tickets, and billing history.'],
                    ['title' => 'Salesforce & ERP Integration', 'desc' => 'Synchronise Salesforce, ServiceNow, and finance platforms without manual double-entry.'],
                    ['title' => 'AI-Assisted Triage & Follow-Up', 'desc' => 'Route priority enquiries instantly and draft structured account updates with partner approval.'],
                ],
                'tech_stack' => ['Custom CRM Web Apps', 'Salesforce Ecosystem', 'ServiceNow Workflows', 'REST / Webhook Sync', 'Automated Email & Document Pipelines', 'KPI Analytics'],
                'process' => [
                    ['step' => '01', 'title' => 'Revenue Journey Audit', 'desc' => 'Trace lead capture, qualification, quoting, onboarding, and renewal handoffs.'],
                    ['step' => '02', 'title' => 'Data Model & Integration Design', 'desc' => 'Define a single canonical customer record across marketing, sales, and finance.'],
                    ['step' => '03', 'title' => 'CRM Build or Extension', 'desc' => 'Deliver custom CRM workflows, portals, or Salesforce/API integrations in weekly sprints.'],
                    ['step' => '04', 'title' => 'Pipeline Governance', 'desc' => 'Launch executive SLA alerts, conversion tracking, and team enablement guides.'],
                ],
                'faqs' => [
                    [
                        'q' => 'Should we build a custom CRM or integrate Salesforce?',
                        'a' => 'If your sales and client delivery follow standard B2B stages, extending and integrating Salesforce with your ERP is often fastest. When per-seat costs, bespoke quoting, or partner portals dominate, a custom CRM delivers stronger long-term economics.',
                    ],
                    [
                        'q' => 'Can Nexteck integrate our website lead forms directly with our CRM and email workflows?',
                        'a' => 'Yes. We design clean validation, enrichment, duplicate prevention, and instant alert routing from web enquiry to CRM record and onboarding.',
                    ],
                    [
                        'q' => 'How does CRM integration reduce admin time for professional services and B2B teams?',
                        'a' => 'By eliminating manual re-keying between enquiry, proposal generation, e-signature, and project invoicing—freeing account leads to focus on client relationships.',
                    ],
                ],
                'related_services' => ['system-integration', 'business-automation', 'custom-software-development'],
                'related_industries' => ['professional-services', 'banking-fintech', 'insurance'],
            ],
            'system-integration' => [
                'slug' => 'system-integration',
                'name' => 'Enterprise System Integration',
                'badge' => 'API & Data Architecture • UK, USA & UAE',
                'seo_title' => 'Enterprise System Integration Services UK | Nexteck',
                'meta_description' => 'Enterprise system integration services for UK, US & UAE businesses. Connect ERP, CRM, cloud warehouses, and legacy software via secure APIs.',
                'focus_keyword' => 'Enterprise System Integration',
                'secondary_keywords' => 'ERP Integration Services, CRM Integration Services, API Integration Architecture, Legacy Software Modernisation, Cloud Data Integration',
                'h1' => 'Enterprise System Integration Without Fragile Workarounds',
                'hero_subtitle' => 'Replace manual CSV exports and brittle point-to-point scripts with resilient API middleware connecting your ERP, CRM, warehouse, and analytics platforms.',
                'overview' => 'Software silos force organisations to pay a hidden tax in manual reconciliation, delayed reporting, and inconsistent customer data. Nexteck architects governed integration layers across SAP, Oracle, Salesforce, Microsoft, AWS, Google Cloud, Snowflake, and bespoke internal applications.',
                'problems_solutions' => [
                    [
                        'problem' => 'Critical platforms do not communicate, leaving teams reliant on overnight CSV uploads and manual checks.',
                        'solution' => 'Event-driven REST/webhook API middleware with real-time synchronisation and conflict resolution.',
                    ],
                    [
                        'problem' => 'Point-to-point scripts fail silently, causing missing orders, billing mismatches, or stale dashboards.',
                        'solution' => 'Monitored integration queues with idempotency keys, retry policies, and instant exception alerts.',
                    ],
                    [
                        'problem' => 'Data sits trapped in incompatible legacy databases and departmental tools.',
                        'solution' => 'Unified data pipelines feeding clean operational warehouses and executive BI dashboards.',
                    ],
                ],
                'features' => [
                    ['title' => 'API Middleware & EDI Pipelines', 'desc' => 'Connect suppliers, 3PL warehouses, banks, and enterprise ERPs through standardised contracts.'],
                    ['title' => 'Cross-Platform Alliance Depth', 'desc' => 'Integration engineering across SAP, Oracle, Salesforce, ServiceNow, Microsoft, AWS, GCP, and Snowflake.'],
                    ['title' => 'Legacy-to-Cloud Bridges', 'desc' => 'Wrap older on-premise databases in secure API gateways to enable modern web and AI capabilities.'],
                    ['title' => 'Full Observability & Audit Logs', 'desc' => 'Every payload transition is logged, traceable, and alertable for regulated industries.'],
                ],
                'tech_stack' => ['REST & GraphQL Gateways', 'Message Queues & Webhooks', 'SAP / Oracle / Salesforce APIs', 'Snowflake & BigQuery', 'EDI & ISO 20022 Flows', 'Zero-Trust Auth'],
                'process' => [
                    ['step' => '01', 'title' => 'Systems & Silo Inventory', 'desc' => 'Catalog every database, SaaS tool, spreadsheet bridge, and manual data handoff.'],
                    ['step' => '02', 'title' => 'Canonical Data Schema', 'desc' => 'Establish single-source-of-truth ownership for customers, orders, stock, and finance records.'],
                    ['step' => '03', 'title' => 'Resilient Middleware Build', 'desc' => 'Implement decoupled integration services with automated retry, logging, and schema validation.'],
                    ['step' => '04', 'title' => 'Monitoring & Retiring Silos', 'desc' => 'Verify end-to-end data parity and decommission manual CSV workflows safely.'],
                ],
                'faqs' => [
                    [
                        'q' => 'What systems can Nexteck integrate together?',
                        'a' => 'We integrate enterprise ERPs (SAP, Oracle), CRMs (Salesforce, ServiceNow, custom CRMs), e-commerce platforms, cloud warehouses (Snowflake, BigQuery), accounting ledgers, and bespoke legacy applications.',
                    ],
                    [
                        'q' => 'How do you ensure integrations do not drop orders or duplicate invoices?',
                        'a' => 'We enforce idempotency keys, transactional queues, schema validation, and dead-letter alerting so transient network or API outages recover cleanly without duplicate records.',
                    ],
                    [
                        'q' => 'Do we have to replace our legacy software to integrate modern tools?',
                        'a' => 'No. We frequently build secure API adapters around legacy systems so you gain automation and real-time reporting while planning gradual modernisation on your own timeline.',
                    ],
                ],
                'related_services' => ['erp-development', 'crm-development', 'business-automation'],
                'related_industries' => ['logistics-supply-chain', 'manufacturing', 'banking-fintech'],
            ],
            'it-consulting' => [
                'slug' => 'it-consulting',
                'name' => 'IT Consulting & Technology Strategy',
                'badge' => 'Boardroom Advisory • UK, USA & UAE',
                'seo_title' => 'IT Consulting & Technology Strategy UK | Nexteck',
                'meta_description' => 'Vendor-neutral IT consulting and technology strategy in the UK, USA & UAE. End-to-end IT audits, 90-day costed roadmaps, and KPI governance.',
                'focus_keyword' => 'IT Consulting Company UK',
                'secondary_keywords' => 'Software Architecture Consulting, Technology Strategy Consultancy, SME IT Audit UK, Legacy Software Modernisation, IT Strategy Consultant London',
                'h1' => 'IT Consulting & Vendor-Neutral Technology Strategy',
                'hero_subtitle' => 'Stop guessing which platforms, AI tools, or software builds deserve capital. Nexteck delivers rigorous IT audits and costed 90-day technology roadmaps led by senior enterprise architects.',
                'overview' => 'Technology spend often grows faster than operational output when tools are purchased reactively. Nexteck provides independent, vendor-neutral IT consulting for founders, MDs, and executive boards across the UK, USA, and UAE—aligning software architecture, cyber readiness, and team capability with commercial targets.',
                'problems_solutions' => [
                    [
                        'problem' => 'Disparate software subscriptions overlap while critical operational reporting remains manual.',
                        'solution' => 'Full stack rationalisation audit identifying redundant licenses, integration gaps, and priority upgrades.',
                    ],
                    [
                        'problem' => 'Technology vendors pitch expensive platforms without understanding your internal margins or team capacity.',
                        'solution' => 'Vendor-neutral advisory under bilateral NDA with transparent cost-benefit scoring before any commitment.',
                    ],
                    [
                        'problem' => 'Growth stalls because operational knowledge sits inside the founder’s head rather than systems.',
                        'solution' => 'SOP & Delegation Register paired with KPI governance by exception in 60-minute weekly reviews.',
                    ],
                ],
                'features' => [
                    ['title' => '4-Stage Nexteck Method', 'desc' => 'Industry Benchmarking, Competitor Analysis, AI & IT Autonomy Planning, and KPI Governance.'],
                    ['title' => 'Costed 30-60-90 Day Roadmaps', 'desc' => 'Every recommendation carries estimated hours, investment, and expected operational return.'],
                    ['title' => 'Vendor-Neutral Architecture Review', 'desc' => 'Independent build-vs-buy guidance free from software reseller commissions.'],
                    ['title' => '25+ Years Enterprise Experience', 'desc' => 'Boardroom-grade governance adapted for agile SME and mid-market execution.'],
                ],
                'tech_stack' => ['Enterprise Architecture', 'Cloud Governance (AWS / Azure / GCP)', 'Build-vs-Buy Evaluation', 'NCSC Security Alignment', 'Data & BI Strategy', 'AI Opportunity Scoring'],
                'process' => [
                    ['step' => '01', 'title' => 'Client Diagnostic & Discovery', 'desc' => 'Audit workflows, tech stack, data quality, and leadership time bottlenecks.'],
                    ['step' => '02', 'title' => 'Benchmark & Competitor Mapping', 'desc' => 'Compare operational maturity against sector leaders and identify commercial whitespace.'],
                    ['step' => '03', 'title' => 'Scored Opportunity Roadmap', 'desc' => 'Prioritise IT, automation, and AI moves into a costed 90-day execution plan.'],
                    ['step' => '04', 'title' => 'Executive Handover & Governance', 'desc' => 'Deliver SOPs, delegation matrices, and live KPI governance dashboards.'],
                ],
                'faqs' => [
                    [
                        'q' => 'What is included in a Nexteck IT & AI Strategy Audit?',
                        'a' => 'A comprehensive review of your business processes, software stack, data flows, and team bottlenecks—producing an Impact × Urgency Opportunity Log, Industry Benchmark Matrix, SOP & Delegation Register, and costed 90-day roadmap.',
                    ],
                    [
                        'q' => 'Does Nexteck sell third-party software licenses?',
                        'a' => 'No. Nexteck is strictly vendor-neutral. We earn zero software commissions, ensuring every build-vs-buy recommendation serves your commercial return alone.',
                    ],
                    [
                        'q' => 'Can we execute the roadmap with our own team after the audit?',
                        'a' => 'Yes. You own 100% of the roadmap, architecture specs, and documentation, and can execute with your in-house team, existing vendors, or Nexteck’s engineering practice.',
                    ],
                ],
                'related_services' => ['custom-software-development', 'ai-development', 'cyber-security'],
                'related_industries' => ['banking-fintech', 'manufacturing', 'professional-services'],
            ],
            'cyber-security' => [
                'slug' => 'cyber-security',
                'name' => 'Cyber Security Consulting',
                'redirect_route' => 'cybersecurity.index',
            ],
        ];
    }

    /**
     * Services hub listing all 8 core services.
     */
    public function index()
    {
        $catalog = self::getServicesCatalog();
        $services = [];
        foreach ($catalog as $slug => $svc) {
            if (!empty($svc['redirect_route'])) {
                $services[] = [
                    'slug' => $slug,
                    'name' => 'Cyber Security Consulting',
                    'badge' => 'NCSC & System Audits • UK, USA & UAE',
                    'url' => route('cybersecurity.index'),
                    'summary' => 'Practical cyber security assessments, vulnerability reviews, Microsoft 365 hardening, and NCSC Cyber Essentials readiness for SMEs.',
                    'focus_keyword' => 'Cyber Security Consulting',
                ];
            } else {
                $services[] = [
                    'slug' => $slug,
                    'name' => $svc['name'],
                    'badge' => $svc['badge'],
                    'url' => route('services.show', $slug),
                    'summary' => $svc['hero_subtitle'],
                    'focus_keyword' => $svc['focus_keyword'],
                ];
            }
        }

        $seo = SeoService::resolve('services.index', [
            'title' => 'Software, AI & IT Consulting Services UK | Nexteck',
            'description' => 'Explore Nexteck services: custom software, AI integration, workflow automation, ERP/CRM development, system integration, IT strategy & cyber security.',
            'focus_keyword' => 'Enterprise Software Solutions',
            'secondary_keywords' => 'Custom Software Development Company UK, AI Development Company UK, IT Consulting Company UK, Business Automation Services UK',
            'canonical' => SeoService::canonicalUrl('/services'),
            'hreflang' => true,
        ]);

        $breadcrumbs = [
            ['name' => 'Home', 'url' => '/'],
            ['name' => 'Services', 'url' => '/services'],
        ];

        $schemas = [
            SeoService::organizationSchema(),
            SeoService::breadcrumbSchema($breadcrumbs),
        ];

        return view('services.index', compact('services', 'seo', 'breadcrumbs', 'schemas'));
    }

    /**
     * Display a dedicated SEO service landing page.
     */
    public function show(string $slug)
    {
        $catalog = self::getServicesCatalog();

        if (!isset($catalog[$slug])) {
            abort(404);
        }

        $service = $catalog[$slug];

        if (!empty($service['redirect_route'])) {
            return redirect()->route($service['redirect_route'], [], 301);
        }

        $seo = SeoService::resolve('service:' . $slug, [
            'title' => $service['seo_title'],
            'description' => $service['meta_description'],
            'focus_keyword' => $service['focus_keyword'],
            'secondary_keywords' => $service['secondary_keywords'],
            'canonical' => SeoService::canonicalUrl('/services/' . $slug),
            'schema_type' => 'Service',
            'hreflang' => true,
        ]);

        $breadcrumbs = [
            ['name' => 'Home', 'url' => '/'],
            ['name' => 'Services', 'url' => '/services'],
            ['name' => $service['name'], 'url' => '/services/' . $slug],
        ];

        $relatedServices = [];
        foreach ($service['related_services'] ?? [] as $relSlug) {
            if (!isset($catalog[$relSlug])) {
                continue;
            }
            $rel = $catalog[$relSlug];
            $relatedServices[] = [
                'name' => $rel['name'],
                'url' => !empty($rel['redirect_route']) ? route($rel['redirect_route']) : route('services.show', $relSlug),
                'desc' => $rel['hero_subtitle'] ?? 'Practical cyber security assessments, NCSC Cyber Essentials readiness, and Microsoft 365 hardening.',
            ];
        }

        $schemas = [
            SeoService::organizationSchema(),
            SeoService::serviceSchema(
                $service['name'],
                $service['focus_keyword'],
                $service['meta_description'],
                '/services/' . $slug
            ),
            SeoService::breadcrumbSchema($breadcrumbs),
        ];

        if (!empty($service['faqs'])) {
            $schemas[] = SeoService::faqSchema($service['faqs']);
        }

        return view('services.show', compact('service', 'seo', 'breadcrumbs', 'schemas', 'relatedServices'));
    }
}
