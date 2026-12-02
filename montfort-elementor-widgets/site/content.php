<?php
/**
 * Demo content for the industrial website.
 *
 * These records are seeded into WordPress as custom posts on first boot so the
 * site is fully navigable. Replace or extend them in WP Admin — the templates
 * read from the database, not from this file.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(

	/* ---------------------------------------------------------------------
	 * Product categories
	 * ------------------------------------------------------------------ */
	'product_categories' => array(
		'gas-steam-turbines'    => 'Gas & Steam Turbines',
		'industrial-compressors'=> 'Industrial Compressors',
		'pumps-fluid-systems'   => 'Pumps & Fluid Systems',
		'power-generation'      => 'Power Generation Equipment',
		'industrial-engineering'=> 'Industrial Engineering',
		'automation-digital'    => 'Automation & Digital Solutions',
	),

	/* ---------------------------------------------------------------------
	 * Products
	 * ------------------------------------------------------------------ */
	'products' => array(
		array(
			'slug'     => 'gt-250-gas-turbine-package',
			'title'    => 'GT-250 Gas Turbine Package',
			'category' => 'gas-steam-turbines',
			'image'    => 'turbine-rotor',
			'summary'  => 'Packaged gas turbine generating set for base-load and peaking duty, delivered as a single tested module.',
			'body'     => 'The GT-250 is a factory-assembled gas turbine package built around an axial compressor and a two-stage power turbine. The complete set — turbine, gearbox, generator, lubrication skid and control cabinet — is aligned, wired and tested on our own floor before dispatch, which shortens site commissioning to a matter of weeks.

Designed for continuous industrial duty, the package accepts a range of gaseous fuels and can be configured for combined heat and power. Every unit is delivered with a calibrated digital twin and a condition-monitoring baseline measured during factory acceptance testing.',
			'specs'    => array(
				'Electrical output' => '25 – 250 MW',
				'Fuel'              => 'Natural gas / associated gas',
				'Electrical efficiency' => 'up to 41% (simple cycle)',
				'Compressor pressure ratio' => '14.5 : 1',
				'Nominal speed'     => '3 000 rpm',
				'Design practice'   => 'API 616 / IEC 60034',
			),
			'features' => array(
				'Single-lift modular package with pre-aligned generator',
				'Dry low-emission combustion option',
				'Redundant lube-oil and control systems',
				'Factory acceptance test with full load bank',
				'Digital twin delivered with the as-built model',
			),
		),
		array(
			'slug'     => 'st-120-steam-turbine',
			'title'    => 'ST-120 Steam Turbine',
			'category' => 'gas-steam-turbines',
			'image'    => 'turbine-hall',
			'summary'  => 'Condensing and extraction steam turbine for industrial CHP and combined-cycle bottoming cycles.',
			'body'     => 'The ST-120 is a multi-stage steam turbine available in condensing, back-pressure and controlled-extraction configurations. Blading is designed per project from the customer heat balance, so part-load efficiency stays predictable across the operating envelope rather than only at the design point.

Rotor assemblies are balanced in-house and the casing is hydro-tested before assembly. Retrofits of existing turbine halls are a routine scope: the machine can be delivered to match an existing foundation and coupling height.',
			'specs'    => array(
				'Electrical output' => '12 – 120 MW',
				'Steam conditions'  => 'up to 140 bar / 540 °C',
				'Configuration'     => 'Condensing / back-pressure / extraction',
				'Blade design'      => 'Project-specific, 3D profiled',
				'Nominal speed'     => '3 000 / 3 600 rpm',
				'Design practice'   => 'IEC 60045 / API 612',
			),
			'features' => array(
				'Thermal design matched to the project heat balance',
				'Controlled extraction for industrial steam demand',
				'In-house rotor balancing and overspeed test',
				'Foundation-compatible retrofit configurations',
				'Hydraulic governor or digital electro-hydraulic control',
			),
		),
		array(
			'slug'     => 'bcp-900-process-compressor',
			'title'    => 'BCP-900 Process Compressor',
			'category' => 'industrial-compressors',
			'image'    => 'compressor',
			'summary'  => 'Barrel-type centrifugal compressor for high-pressure process gas duty in refineries and petrochemical plants.',
			'body'     => 'The BCP-900 is a barrel-type centrifugal compressor built for high-pressure, corrosive and variable-molecular-weight process gas. Impellers are selected per duty from a validated family, and the rotor is assembled on a stiff shaft to keep the first critical speed clear of the operating range.

Sealing options include dry gas seals and tandem oil seals. The compressor is delivered with a lube and seal oil console, instrumentation and a control philosophy document prepared with the plant\'s own operations team.',
			'specs'    => array(
				'Inlet volume flow' => '8 000 – 90 000 m³/h',
				'Discharge pressure'=> 'up to 220 bar',
				'Impeller stages'   => '3 – 8',
				'Gas service'       => 'Hydrogen-rich, sour, hydrocarbon',
				'Shaft sealing'     => 'Dry gas / tandem oil',
				'Design practice'   => 'API 617',
			),
			'features' => array(
				'Barrel casing for high-pressure containment',
				'Rotor dynamics verified against API 617 stability criteria',
				'Dry gas seal system with filtration and heating',
				'Anti-surge control integrated with plant DCS',
				'Performance test per ASME PTC 10',
			),
		),
		array(
			'slug'     => 'hpp-400-process-pump',
			'title'    => 'HPP-400 Process Pump',
			'category' => 'pumps-fluid-systems',
			'image'    => 'pumps',
			'summary'  => 'Between-bearings process pump for continuous hydrocarbon and water service in severe duty.',
			'body'     => 'The HPP-400 is a between-bearings, radially split process pump designed for uninterrupted duty in refinery and chemical service. Hydraulics are selected from a tested family, and the bearing housing is instrumented for vibration and temperature from the first day of operation.

Casings are cast and machined in-house, with material certification traceable to the heat number. Mechanical seal arrangements follow API 682, and the pump can be supplied on a baseplate with motor, coupling guard and seal support system.',
			'specs'    => array(
				'Flow'              => 'up to 1 200 m³/h',
				'Head'              => 'up to 320 m',
				'Temperature'       => '−40 … 400 °C',
				'Casing'            => 'Radially split, between bearings',
				'Sealing'           => 'API 682 arrangements 1, 2, 3',
				'Design practice'   => 'API 610 / ISO 13709',
			),
			'features' => array(
				'Instrumented bearing housing as standard',
				'Material certificates traceable to heat number',
				'Cartridge mechanical seal for fast field replacement',
				'Baseplate-mounted packages with aligned motor',
				'Performance test per ISO 9906 Grade 1B',
			),
		),
		array(
			'slug'     => 'tg-63-turbo-generator',
			'title'    => 'TG-63 Turbo Generator',
			'category' => 'power-generation',
			'image'    => 'power-substation',
			'summary'  => 'Air-cooled synchronous generator for steam and gas turbine drives, with brushless excitation.',
			'body'     => 'The TG-63 is an air-cooled synchronous generator rated for continuous industrial duty. The stator winding, rotor and excitation system are designed together with the turbine so that torsional interaction is analysed rather than assumed.

Units are supplied with brushless excitation, AVR, protection relays and a factory test report covering winding resistance, insulation and no-load characteristics. Site installation and alignment are handled by the same service team that commissions the turbine.',
			'specs'    => array(
				'Rated output'      => '6.3 – 63 MVA',
				'Voltage'           => '6.3 / 10.5 kV',
				'Cooling'           => 'Air, closed circuit',
				'Excitation'        => 'Brushless with AVR',
				'Protection'        => 'Differential, earth fault, over-excitation',
				'Design practice'   => 'IEC 60034',
			),
			'features' => array(
				'Torsional analysis performed with the driven machine',
				'Brushless excitation with digital AVR',
				'Factory routine and type test documentation',
				'Alignment and commissioning by our field team',
				'Spare winding and bearing programme available',
			),
		),
		array(
			'slug'     => 'hex-20-heat-exchanger',
			'title'    => 'HEX-20 Heat Exchanger',
			'category' => 'industrial-engineering',
			'image'    => 'plant-pipes',
			'summary'  => 'Shell-and-tube heat exchanger engineered to project thermal duty and pressure class.',
			'body'     => 'The HEX-20 is a shell-and-tube exchanger configured for the project duty: tube layout, baffle spacing and material selection are calculated for the specified fouling factors and pressure class, not chosen from a catalogue.

Thermal and mechanical design are performed together so that differential expansion, tube-to-tubesheet joints and nozzle loads are resolved before fabrication. Units are hydro-tested and delivered with a full design dossier.',
			'specs'    => array(
				'Heat duty'         => 'up to 45 MW',
				'Pressure class'    => 'up to 100 bar',
				'Materials'         => 'Carbon steel, stainless, duplex',
				'Tube bundle'       => 'Fixed / U-tube / floating head',
				'Design temperature'=> '−40 … 450 °C',
				'Design practice'   => 'ASME VIII Div. 1 / TEMA R',
			),
			'features' => array(
				'Thermal and mechanical design performed together',
				'Fouling factors applied to the real operating case',
				'Hydro test and full material traceability',
				'Corrosion allowance agreed per stream analysis',
				'Retubing service for existing exchangers',
			),
		),
		array(
			'slug'     => 'mtm-fleet-monitoring',
			'title'    => 'MTM Fleet Monitoring',
			'category' => 'automation-digital',
			'image'    => 'data-center',
			'summary'  => 'Condition monitoring platform that turns machine data into a maintenance plan.',
			'body'     => 'MTM collects vibration, temperature, pressure and efficiency data from rotating equipment across a fleet of sites and scores each asset against its own baseline. The output is not a dashboard of raw trends but a ranked list of interventions with a recommended window.

The platform is delivered with the machine, using the baseline recorded during factory acceptance testing. Data stays on the customer\'s infrastructure by default; remote engineering support is optional and revocable.',
			'specs'    => array(
				'Measured channels' => 'Vibration, temperature, pressure, flow',
				'Sampling'          => '1 s – 60 s, configurable',
				'Deployment'        => 'On-premise or private cloud',
				'Integration'       => 'OPC UA, Modbus, CSV import',
				'Retention'         => 'Per customer policy',
				'Design practice'   => 'ISO 13373 / ISO 10816',
			),
			'features' => array(
				'Asset-level baselines from factory test data',
				'Ranked maintenance recommendations, not raw alarms',
				'On-premise data residency by default',
				'Open interfaces to plant DCS and historians',
				'Quarterly engineering review included',
			),
		),
		array(
			'slug'     => 'dcs-control-system',
			'title'    => 'DCS Control System',
			'category' => 'automation-digital',
			'image'    => 'control-room',
			'summary'  => 'Plant control system for turbine and auxiliary equipment, engineered and commissioned as one scope.',
			'body'     => 'We engineer, configure and commission the control system for the machines we supply: turbine governors, anti-surge control, auxiliary sequencing, protection and operator interface. One team owns the logic from the P&ID to the loop check.

Existing plants can be migrated in stages, keeping the old system live while the new controllers are proven section by section. Operator training and as-built documentation are part of the delivery.',
			'specs'    => array(
				'Scope'             => 'Turbine, compressor, auxiliary systems',
				'Controllers'       => 'Redundant PLC / DCS platform',
				'I/O'               => 'Hardwired and fieldbus',
				'Cybersecurity'     => 'Network segmentation, role-based access',
				'Migration'         => 'Staged cut-over, no unplanned outage',
				'Design practice'   => 'IEC 61508 / IEC 62443',
			),
			'features' => array(
				'One engineering team from P&ID to loop check',
				'Staged migration for operating plants',
				'Operator training on the delivered system',
				'As-built documentation and logic backups',
				'Role-based access and network segmentation',
			),
		),
	),

	/* ---------------------------------------------------------------------
	 * Services
	 * ------------------------------------------------------------------ */
	'services' => array(
		array(
			'slug'    => 'engineering-design',
			'title'   => 'Engineering & Design',
			'icon'    => 'gauge',
			'image'   => 'turbine-rotor',
			'summary' => 'Feasibility, basic and detailed design for rotating equipment and process systems.',
			'text'    => 'We start from the duty, not from a catalogue. Thermal, aerodynamic and mechanical calculations are performed together, reviewed against the relevant API, ASME or IEC practice, and documented in a design dossier the customer keeps.',
			'bullets' => array( 'Feasibility and concept studies', 'Rotordynamics and stress analysis', 'CFD and thermal design', 'P&ID and system integration', 'Design review with the customer' ),
		),
		array(
			'slug'    => 'manufacturing-fabrication',
			'title'   => 'Manufacturing',
			'icon'    => 'factory',
			'image'   => 'turbine-hall',
			'summary' => 'Machining, fabrication, assembly and factory acceptance testing under one roof.',
			'text'    => 'Rotors, casings, baseplates and piping modules are produced in our own facility, which keeps schedule and quality under one contract. Every component carries a material certificate and every machine is tested before it leaves the floor.',
			'bullets' => array( 'CNC machining and rotor balancing', 'Pressure-part fabrication and testing', 'Assembly and alignment', 'Factory acceptance testing', 'Preservation and export packing' ),
		),
		array(
			'slug'    => 'installation-commissioning',
			'title'   => 'Installation & Commissioning',
			'icon'    => 'bolt',
			'image'   => 'power-substation',
			'summary' => 'Site installation, alignment, commissioning and performance verification.',
			'text'    => 'Our field team installs what our factory builds. Foundation checks, alignment, piping, electrical connection and commissioning are executed against a documented plan, with performance verification at the end of the scope.',
			'bullets' => array( 'Site survey and installation planning', 'Alignment and grouting supervision', 'Cold and hot commissioning', 'Performance test and handover', 'Operator training' ),
		),
		array(
			'slug'    => 'maintenance-service',
			'title'   => 'Maintenance & Service',
			'icon'    => 'wrench',
			'image'   => 'refinery-night',
			'summary' => 'Planned outages, spare parts and long-term service agreements.',
			'text'    => 'We service the installed base — ours and other manufacturers\' equipment. Outage planning starts months ahead, with spare parts reserved and a scope agreed before the plant stops.',
			'bullets' => array( 'Planned outage execution', 'Rotor and blade refurbishment', 'Spare parts programme', 'Long-term service agreements', 'Emergency field support' ),
		),
		array(
			'slug'    => 'inspection-diagnostics',
			'title'   => 'Inspection & Diagnostics',
			'icon'    => 'shield',
			'image'   => 'control-room',
			'summary' => 'Non-destructive testing, condition assessment and remaining-life studies.',
			'text'    => 'Inspection answers a specific question: can this machine run to the next outage, and under what limits? We combine NDT, vibration analysis and metallurgical assessment into a written recommendation with a defined inspection interval.',
			'bullets' => array( 'Non-destructive testing', 'Vibration and thermal diagnostics', 'Remaining-life assessment', 'Root-cause failure analysis', 'Fitness-for-service reporting' ),
		),
		array(
			'slug'    => 'technical-consulting',
			'title'   => 'Technical Consulting',
			'icon'    => 'doc',
			'image'   => 'plant-pipes',
			'summary' => 'Independent engineering advice for upgrades, retrofits and new capacity.',
			'text'    => 'For operators planning a retrofit or a new unit, we provide an independent technical view: what the existing equipment can still deliver, what a rebuild would cost, and which option carries the least operational risk.',
			'bullets' => array( 'Feasibility and option studies', 'Technical due diligence', 'Retrofit and repowering studies', 'Specification and tender support', 'Owner\'s engineer services' ),
		),
		array(
			'slug'    => 'automation-digital',
			'title'   => 'Automation & Digital',
			'icon'    => 'chip',
			'image'   => 'data-center',
			'summary' => 'Control systems, instrumentation and monitoring for new and existing plants.',
			'text'    => 'Automation is delivered as part of the machine scope, not bolted on afterwards. Controls, instrumentation and monitoring are engineered with the equipment so that data means something from the first start.',
			'bullets' => array( 'Control system engineering', 'Instrumentation and loop checks', 'Condition monitoring rollout', 'Digital twin delivery', 'Cybersecurity assessment' ),
		),
	),

	/* ---------------------------------------------------------------------
	 * Industries
	 * ------------------------------------------------------------------ */
	'industries' => array(
		array(
			'slug'    => 'oil-gas',
			'title'   => 'Oil & Gas',
			'image'   => 'refinery-night',
			'summary' => 'Compression, pumping and power for upstream, midstream and refining.',
			'text'    => 'Refinery and gas processing duty is defined by variability: changing gas composition, frequent starts and a cost of downtime that is measured in hours. Our equipment and service scope is built around that reality.',
			'bullets' => array( 'Process gas compression', 'Crude and product pumping', 'Refinery CHP and power islands', 'Turnaround support and rotor refurbishment' ),
		),
		array(
			'slug'    => 'petrochemical',
			'title'   => 'Petrochemical',
			'image'   => 'plant-pipes',
			'summary' => 'High-pressure rotating equipment and heat transfer for chemical processes.',
			'text'    => 'Chemical plants demand material integrity and predictable behaviour at part load. We design for the real operating envelope, including the upset cases that a datasheet rarely captures.',
			'bullets' => array( 'High-pressure centrifugal compression', 'Heat exchangers and pressure parts', 'Seal and lubrication systems', 'Material traceability and inspection' ),
		),
		array(
			'slug'    => 'power-generation',
			'title'   => 'Power Generation',
			'image'   => 'power-sunset',
			'summary' => 'Gas, steam and combined-cycle equipment for utility and industrial generation.',
			'text'    => 'From a single industrial turbine to a combined-cycle block, we supply the rotating equipment, the controls and the commissioning team. Retrofits and repowering of existing units are a core part of the work.',
			'bullets' => array( 'Gas and steam turbine packages', 'Turbo generator sets', 'Combined-cycle integration', 'Repowering and efficiency upgrades' ),
		),
		array(
			'slug'    => 'renewable-energy',
			'title'   => 'Renewable Energy',
			'image'   => 'solar',
			'summary' => 'Hydro, solar and storage integration with grid-forming requirements in mind.',
			'text'    => 'Renewable assets live with variability and cycling. Our scope covers hydro turbine overhauls, balance-of-plant equipment and the integration studies needed when generation becomes less predictable.',
			'bullets' => array( 'Hydro turbine overhaul and upgrade', 'Balance-of-plant pumping systems', 'Grid integration and stability studies', 'Hybrid plant controls' ),
		),
		array(
			'slug'    => 'manufacturing',
			'title'   => 'Manufacturing',
			'image'   => 'turbine-hall',
			'summary' => 'Process utilities, compressed air and energy systems for production plants.',
			'text'    => 'Industrial production depends on utilities that are rarely visible until they fail. We supply and maintain the compressors, pumps and energy systems that keep a plant running.',
			'bullets' => array( 'Compressed air and process gas', 'Cooling and utility water systems', 'Waste-heat recovery', 'Energy efficiency assessment' ),
		),
		array(
			'slug'    => 'heavy-industry',
			'title'   => 'Heavy Industry',
			'image'   => 'steel-plant',
			'summary' => 'Equipment for metallurgy, mining and large-scale material handling.',
			'text'    => 'Heavy industry runs equipment hard and repairs it under pressure. Our machines are specified with generous margins and our service teams are set up for short-notice mobilisation.',
			'bullets' => array( 'Blast furnace and smelter auxiliaries', 'Heavy-duty pumping', 'Power distribution equipment', 'Emergency repair and replacement' ),
		),
		array(
			'slug'    => 'water-wastewater',
			'title'   => 'Water & Wastewater',
			'image'   => 'pumps',
			'summary' => 'Pumping stations, treatment plant equipment and network reliability.',
			'text'    => 'Water utilities need equipment that runs unattended for years. We supply pumps and controls specified for continuous duty, with monitoring that flags degradation before service is interrupted.',
			'bullets' => array( 'Municipal and industrial pumping stations', 'Treatment plant blowers and mixers', 'Variable-speed drive retrofits', 'Remote monitoring and maintenance' ),
		),
	),

	/* ---------------------------------------------------------------------
	 * Projects
	 * ------------------------------------------------------------------ */
	'projects' => array(
		array(
			'slug'     => 'combined-cycle-repowering-180mw',
			'title'    => 'Combined-Cycle Repowering, 180 MW',
			'sector'   => 'Power Generation',
			'location' => 'Surgut, Russia',
			'year'     => '2021',
			'capacity' => '180 MW',
			'duration' => '26 months',
			'image'    => 'power-sunset',
			'gallery'  => array( 'turbine-hall', 'control-room', 'power-substation' ),
			'summary'  => 'Two ageing steam units replaced with a gas turbine package and a new bottoming cycle, without interrupting district heat supply.',
			'body'     => 'The plant needed additional capacity and a step change in efficiency, but could not interrupt the district heating contract that had been running for two decades. The scope was therefore sequenced around the heating season, with the existing units kept available until the new block passed its performance test.

We supplied the gas turbine package, the steam turbine and the control system, and acted as owner\'s engineer for the balance of plant. Commissioning was completed in two stages so that the plant could return to full heat output before the second stage began.',
			'scope'    => array(
				'Gas turbine package, 120 MW',
				'Condensing steam turbine, 60 MW',
				'Heat recovery steam generator integration',
				'Plant control system and protection',
				'Commissioning and performance testing',
			),
			'outcomes' => array(
				array( '180 MW', 'Installed capacity' ),
				array( '+14%', 'Block electrical efficiency' ),
				array( '0 h', 'District heat interruption' ),
			),
		),
		array(
			'slug'     => 'refinery-compressor-modernization',
			'title'    => 'Refinery Compressor Modernization',
			'sector'   => 'Oil & Gas',
			'location' => 'Nizhny Novgorod, Russia',
			'year'     => '2020',
			'capacity' => '3 compressor trains',
			'duration' => '14 months',
			'image'    => 'refinery-night',
			'gallery'  => array( 'compressor', 'plant-pipes', 'control-room' ),
			'summary'  => 'Three hydrogen-rich process compressor trains rebuilt for a changed feed composition, with a staged cut-over.',
			'body'     => 'A refinery hydroprocessing upgrade changed the molecular weight of the gas handled by three existing compressor trains, pushing them outside their stable operating range. Replacing the trains was not feasible inside the turnaround window, so the rotors and internals were re-staged instead.

Each train was rebuilt in our workshop while the plant continued to operate, then swapped in during a planned outage. Anti-surge control was re-tuned on site against the new operating map.',
			'scope'    => array(
				'Rotordynamic and aerodynamic re-rating',
				'New impellers and diaphragms',
				'Dry gas seal replacement',
				'Anti-surge control re-tuning',
				'Performance test per ASME PTC 10',
			),
			'outcomes' => array(
				array( '3', 'Trains rebuilt' ),
				array( '±2%', 'Guaranteed efficiency' ),
				array( '11 d', 'Outage per train' ),
			),
		),
		array(
			'slug'     => 'hydro-unit-overhaul',
			'title'    => 'Hydro Unit Overhaul',
			'sector'   => 'Renewable Energy',
			'location' => 'Chirkey HPP, Dagestan',
			'year'     => '2019',
			'capacity' => '4 × 75 MW',
			'duration' => '9 months',
			'image'    => 'turbine-hall',
			'gallery'  => array( 'turbine-hall', 'turbine-blade', 'control-room' ),
			'summary'  => 'Runner and guide-vane refurbishment on four hydro units, restoring output lost to cavitation damage.',
			'body'     => 'After three decades of cycling duty, cavitation erosion on the runners had reduced output and increased vibration. The overhaul was planned unit by unit so the station kept three machines available at all times.

Runners were repaired and re-profiled, guide vanes replaced, and the governor systems modernised. Vibration baselines recorded after the overhaul are now used for condition monitoring.',
			'scope'    => array(
				'Runner inspection and weld repair',
				'Guide vane replacement',
				'Governor modernisation',
				'Vibration baseline and monitoring setup',
				'Unit-by-unit commissioning',
			),
			'outcomes' => array(
				array( '4', 'Units overhauled' ),
				array( '+6%', 'Output at rated head' ),
				array( '3', 'Units available throughout' ),
			),
		),
		array(
			'slug'     => 'district-heating-pump-station',
			'title'    => 'District Heating Pump Station',
			'sector'   => 'Water & Wastewater',
			'location' => 'Yekaterinburg, Russia',
			'year'     => '2022',
			'capacity' => '1 800 m³/h',
			'duration' => '11 months',
			'image'    => 'pumps',
			'gallery'  => array( 'pumps', 'plant-pipes', 'control-room' ),
			'summary'  => 'A new variable-speed pumping station for a district heating network, commissioned before the heating season.',
			'body'     => 'The existing station relied on throttling to control network flow, wasting electrical energy and making pressure control unpredictable at the network extremities. The replacement station uses variable-speed pumps with pressure control at the critical point.

The station was built as a prefabricated module, tested at the factory and installed during the low-demand period, with the old station kept as a standby.',
			'scope'    => array(
				'Prefabricated pumping modules',
				'Variable-speed drives and controls',
				'Network pressure control philosophy',
				'Electrical and instrumentation works',
				'Commissioning before heating season',
			),
			'outcomes' => array(
				array( '1 800 m³/h', 'Design flow' ),
				array( '−31%', 'Pumping energy' ),
				array( '4', 'Pumps, 3 duty + 1 standby' ),
			),
		),
		array(
			'slug'     => 'port-terminal-power-distribution',
			'title'    => 'Port Terminal Power Distribution',
			'sector'   => 'Heavy Industry',
			'location' => 'Novorossiysk, Russia',
			'year'     => '2023',
			'capacity' => '24 MVA',
			'duration' => '16 months',
			'image'    => 'port',
			'gallery'  => array( 'port', 'power-substation', 'control-room' ),
			'summary'  => 'Substation and distribution equipment for a container terminal expansion, delivered as a single electrical scope.',
			'body'     => 'The terminal expansion added ship-to-shore cranes with a load profile very different from the original design. The electrical scope covered the new substation, distribution boards, protection coordination and the control interface to the terminal management system.

Commissioning was phased by berth so the terminal kept operating throughout the works.',
			'scope'    => array(
				'24 MVA substation and switchgear',
				'Protection coordination study',
				'Crane power and control interfaces',
				'Earthing and lightning protection',
				'Phased commissioning by berth',
			),
			'outcomes' => array(
				array( '24 MVA', 'New capacity' ),
				array( '2', 'Berths kept in service' ),
				array( '100%', 'Protection tested' ),
			),
		),
		array(
			'slug'     => 'hybrid-plant-integration-study',
			'title'    => 'Hybrid Plant Integration Study',
			'sector'   => 'Renewable Energy',
			'location' => 'Astrakhan, Russia',
			'year'     => '2024',
			'capacity' => '60 MW solar + 20 MWh',
			'duration' => '8 months',
			'image'    => 'solar',
			'gallery'  => array( 'solar', 'power-substation', 'data-center' ),
			'summary'  => 'Technical study for a solar plant with battery storage, covering grid compliance and dispatch strategy.',
			'body'     => 'The developer needed to know whether a solar plant with battery storage could meet grid code requirements at the point of connection, and what control strategy would keep it compliant under real irradiance conditions.

We modelled the plant, the storage and the connection point together, then tested the dispatch strategy against a year of measured irradiance data. The output was a control specification and a set of compliance test cases for the connection agreement.',
			'scope'    => array(
				'Grid code compliance assessment',
				'Plant and storage co-simulation',
				'Dispatch strategy development',
				'Control specification',
				'Compliance test plan',
			),
			'outcomes' => array(
				array( '60 MW', 'Solar capacity modelled' ),
				array( '20 MWh', 'Storage modelled' ),
				array( '1 yr', 'Measured irradiance tested' ),
			),
		),
	),

	/* ---------------------------------------------------------------------
	 * News & insights
	 * ------------------------------------------------------------------ */
	'articles' => array(
		array(
			'slug'    => 'digital-twins-from-pilot-to-production',
			'title'   => 'Digital twins move from pilot to production',
			'topic'   => 'Technology',
			'date'    => '2026-11-18',
			'image'   => 'data-center',
			'excerpt' => 'Three years ago a digital twin was a demonstration. Today it is a delivery item on every turbine contract — and the difference is not the model, it is the data discipline around it.',
			'body'    => array(
				'The first digital twins we delivered were impressive in a workshop and useless in a plant, because the model was calibrated against design data rather than against the machine. The fix was unglamorous: record a proper baseline during factory acceptance testing, then keep the sensor set stable for the first year of operation.',
				'Once the baseline is trustworthy, the twin becomes useful for questions the design office could not answer at the drawing stage — how the machine behaves at 60% load after two years of fouling, for example, or which bearing is likely to reach its limit first.',
				'The remaining constraint is organisational. A twin only pays back if the maintenance plan is allowed to change in response to it. That is a process decision, not a software one.',
			),
		),
		array(
			'slug'    => 'retrofitting-steam-turbines-part-load',
			'title'   => 'Retrofitting steam turbines for part-load efficiency',
			'topic'   => 'Engineering',
			'date'    => '2026-10-30',
			'image'   => 'turbine-hall',
			'excerpt' => 'Most industrial steam turbines were sized for a load profile that no longer exists. Re-staging the flow path can recover a meaningful share of the loss.',
			'body'    => array(
				'When a plant changes its product mix, the steam turbine often keeps running at 50–70% of design load for years. At that point the original blade profiles are operating away from their design incidence and the stage efficiency penalty is permanent.',
				'Re-staging the first stages and re-profiling the last-stage blading is usually cheaper than a new machine, and can be executed during a normal outage. The work requires a fresh heat balance and a rotor dynamics check, but not a new foundation.',
				'We have completed this scope on machines from several manufacturers. The limiting factor is rarely the turbine itself; it is the availability of reliable operating data for the last two years.',
			),
		),
		array(
			'slug'    => 'predictive-maintenance-first-year',
			'title'   => 'Predictive maintenance: what the first year actually delivered',
			'topic'   => 'Service',
			'date'    => '2026-09-22',
			'image'   => 'control-room',
			'excerpt' => 'A fleet of 38 machines, twelve months of monitoring, and a shorter list of surprises than we expected. Here is what the data changed.',
			'body'    => array(
				'The programme covered 38 machines across nine sites. The headline result — a 38% reduction in unplanned downtime — is real, but it came from a small number of interventions rather than from continuous insight.',
				'Most of the value came from two failure modes that develop slowly: seal degradation and misalignment after foundation settlement. Both produce a trend that is visible weeks before the machine trips.',
				'The false-positive rate was the main operational cost. We reduced it by scoring each asset against its own baseline rather than a fleet average, which is why the baseline recorded at commissioning matters so much.',
			),
		),
		array(
			'slug'    => 'hydrogen-ready-compressor-design',
			'title'   => 'Designing compressors for hydrogen-rich gas',
			'topic'   => 'Energy',
			'date'    => '2026-08-14',
			'image'   => 'compressor',
			'excerpt' => 'Hydrogen changes the compression problem in three specific ways. Only one of them is about materials.',
			'body'    => array(
				'The first change is volumetric: hydrogen is light, so the same mass flow requires a very different impeller selection. The second is thermodynamic: the temperature rise per stage is different, and so is the cooling duty.',
				'The third is mechanical. Hydrogen-rich gas can affect seal performance and, at high pressure, the rotor stability margin. Each of these is solvable with existing design tools, but only if the gas composition is known at the proposal stage rather than after the order.',
				'For retrofit projects the practical advice is to design for the widest credible composition range and accept a small efficiency penalty, rather than optimising for a single analysis case.',
			),
		),
		array(
			'slug'    => 'iso-9001-quality-gates',
			'title'   => 'What ISO 9001:2015 changed in our quality gates',
			'topic'   => 'Quality',
			'date'    => '2026-07-09',
			'image'   => 'turbine-rotor',
			'excerpt' => 'The standard did not change what we measure. It changed who is allowed to sign that a measurement is complete.',
			'body'    => array(
				'Our inspection and test plans already covered material certification, dimensional checks and performance testing. The meaningful change under ISO 9001:2015 was the requirement for documented evidence that each gate was actually passed before the next stage began.',
				'In practice this meant moving from paper sign-off to a digital record tied to the component serial number. It slowed the floor down for about two months and then paid for itself the first time a customer audit asked for a specific heat number.',
				'Quality documentation is now delivered as part of the handover package rather than assembled afterwards.',
			),
		),
		array(
			'slug'    => 'commissioning-180mw-repowering',
			'title'   => 'Commissioning a 180 MW repowering without stopping the heat supply',
			'topic'   => 'Projects',
			'date'    => '2026-06-02',
			'image'   => 'power-sunset',
			'excerpt' => 'A district heating contract does not pause for a construction schedule. How the commissioning was sequenced around the heating season.',
			'body'    => array(
				'The plant could not lose heat output, which ruled out a single combined commissioning window. We split the scope into two stages: the gas turbine block was proven on its own first, and the bottoming cycle was connected in the following low-demand period.',
				'That sequencing added engineering work — temporary piping, two control configurations, a second performance test — but removed the commercial risk of an interrupted heating season.',
				'The lesson generalises: on repowering projects the commissioning plan is a commercial document as much as a technical one.',
			),
		),
	),
);
