<?php
/**
 * Site configuration — single place to edit brand, navigation, contact details,
 * statistics and reusable content blocks.
 *
 * Every value here is editable content. Replace the placeholders marked
 * "EDIT" with the company's production information.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(

	/* ---------------------------------------------------------------------
	 * Brand
	 * ------------------------------------------------------------------ */
	'brand' => array(
		'name'      => 'PIONER',            // EDIT: wordmark
		'legal'     => 'PIONER Industrial Engineering',
		'descriptor' => 'Power machinery & energy systems',
		'founded'   => '1997',
	),

	/* ---------------------------------------------------------------------
	 * Contact — EDIT with production details
	 * ------------------------------------------------------------------ */
	'contact' => array(
		'phone'        => '+7 800 120-52-50',
		'phone_href'   => '+78001205250',
		'email'        => 'hello@pioner-industrial.com',
		'sales_email'  => 'sales@pioner-industrial.com',
		'address'      => '620014, Yekaterinburg, Boris Yeltsin St. 1',
		'country'      => 'Russia',
		'hours'        => 'Mon–Fri, 08:00–19:00 (GMT+5)',
	),

	/* ---------------------------------------------------------------------
	 * Offices / project hubs
	 * ------------------------------------------------------------------ */
	'offices' => array(
		array(
			'city'    => 'Yekaterinburg',
			'role'    => 'Headquarters & production',
			'address' => '620014, Boris Yeltsin St. 1',
			'phone'   => '+7 800 120-52-50',
			'email'   => 'ekb@pioner-industrial.com',
			'coords'  => '56.8389° N, 60.6057° E',
		),
		array(
			'city'    => 'Moscow',
			'role'    => 'Engineering & sales',
			'address' => 'Presnenskaya Emb. 12',
			'phone'   => '+7 495 120-52-50',
			'email'   => 'moscow@pioner-industrial.com',
			'coords'  => '55.7558° N, 37.6173° E',
		),
		array(
			'city'    => 'Almaty',
			'role'    => 'Regional representation',
			'address' => 'Dostyk Ave. 210',
			'phone'   => '+7 727 350-52-50',
			'email'   => 'almaty@pioner-industrial.com',
			'coords'  => '43.2380° N, 76.8829° E',
		),
		array(
			'city'    => 'Minsk',
			'role'    => 'Service & support',
			'address' => 'Pobediteley Ave. 7A',
			'phone'   => '+375 17 350-52-50',
			'email'   => 'minsk@pioner-industrial.com',
			'coords'  => '53.9006° N, 27.5590° E',
		),
	),

	/* ---------------------------------------------------------------------
	 * Primary navigation. `mega` renders the full-width dropdown panel.
	 * ------------------------------------------------------------------ */
	'nav' => array(
		array(
			'label' => 'Products',
			'slug'  => 'products',
			'mega'  => array(
				'eyebrow' => 'Product lines',
				'columns' => array(
					array(
						'title' => 'Rotating equipment',
						'items' => array(
							array( 'Gas & steam turbines', 'products/?category=gas-steam-turbines' ),
							array( 'Industrial compressors', 'products/?category=industrial-compressors' ),
							array( 'Pumps & fluid systems', 'products/?category=pumps-fluid-systems' ),
						),
					),
					array(
						'title' => 'Systems',
						'items' => array(
							array( 'Power generation equipment', 'products/?category=power-generation' ),
							array( 'Industrial engineering', 'products/?category=industrial-engineering' ),
							array( 'Automation & digital', 'products/?category=automation-digital' ),
						),
					),
				),
				'feature' => array(
					'eyebrow' => 'Flagship',
					'title'   => 'GT-250 gas turbine package',
					'text'    => '25–250 MW packaged generating set, factory-tested and delivered as a single module.',
					'image'   => 'turbine-rotor',
					'url'     => 'product/gt-250-gas-turbine-package',
				),
			),
		),
		array(
			'label' => 'Industries',
			'slug'  => 'industries',
			'mega'  => array(
				'eyebrow' => 'Sectors we serve',
				'columns' => array(
					array(
						'title' => 'Energy',
						'items' => array(
							array( 'Oil & gas', 'industries/#oil-gas' ),
							array( 'Power generation', 'industries/#power-generation' ),
							array( 'Renewable energy', 'industries/#renewable-energy' ),
						),
					),
					array(
						'title' => 'Process & heavy',
						'items' => array(
							array( 'Petrochemical', 'industries/#petrochemical' ),
							array( 'Heavy industry', 'industries/#heavy-industry' ),
							array( 'Water & wastewater', 'industries/#water-wastewater' ),
						),
					),
				),
			),
		),
		array(
			'label' => 'Services',
			'slug'  => 'services',
			'mega'  => array(
				'eyebrow' => 'Lifecycle services',
				'columns' => array(
					array(
						'title' => 'Deliver',
						'items' => array(
							array( 'Engineering & design', 'services/#engineering-design' ),
							array( 'Manufacturing', 'services/#manufacturing-fabrication' ),
							array( 'Installation & commissioning', 'services/#installation-commissioning' ),
						),
					),
					array(
						'title' => 'Operate',
						'items' => array(
							array( 'Maintenance & service', 'services/#maintenance-service' ),
							array( 'Inspection & diagnostics', 'services/#inspection-diagnostics' ),
							array( 'Automation & digital', 'services/#automation-digital' ),
						),
					),
				),
			),
		),
		array( 'label' => 'Projects', 'slug' => 'projects' ),
		array( 'label' => 'Technology', 'slug' => 'technology' ),
		array( 'label' => 'About', 'slug' => 'about' ),
		array( 'label' => 'News', 'slug' => 'news' ),
	),

	/* ---------------------------------------------------------------------
	 * Statistics — demo placeholders, edit to the real figures.
	 * ------------------------------------------------------------------ */
	'stats' => array(
		array( 'value' => 28,     'suffix' => '',   'label' => 'Years of engineering' ),
		array( 'value' => 400,    'suffix' => '+',  'label' => 'Projects delivered' ),
		array( 'value' => 24,     'suffix' => 'k', 'label' => 'm² of production floor' ),
		array( 'value' => 42,     'suffix' => '',   'label' => 'Countries served' ),
		array( 'value' => 310,    'suffix' => '+',  'label' => 'Engineering specialists' ),
	),

	/* ---------------------------------------------------------------------
	 * Engineering capabilities (homepage + about).
	 * ------------------------------------------------------------------ */
	'capabilities' => array(
		array( 'Mechanical Engineering', 'Load analysis, rotordynamics and mechanical design for high-duty machines.', 'gauge' ),
		array( 'Turbine Engineering', 'Aerodynamic and thermal design of gas and steam turbine flow paths.', 'turbine' ),
		array( 'Equipment Manufacturing', 'In-house machining, fabrication, assembly and factory acceptance testing.', 'factory' ),
		array( 'Industrial Maintenance', 'Planned outages, field service and long-term service agreements.', 'wrench' ),
		array( 'Process Engineering', 'Heat and mass balance, piping and system integration for process plants.', 'flow' ),
		array( 'Technical Inspection', 'Non-destructive testing, condition assessment and remaining-life studies.', 'shield' ),
		array( 'Quality Assurance', 'Documented quality gates from incoming material to final dispatch.', 'check' ),
		array( 'Industrial Automation', 'Control systems, instrumentation and plant-wide data acquisition.', 'chip' ),
	),

	/* ---------------------------------------------------------------------
	 * Technology capabilities.
	 * ------------------------------------------------------------------ */
	'technology' => array(
		array(
			'key'   => 'digital-twin',
			'title' => 'Digital Twin',
			'text'  => 'A calibrated model of every delivered machine, fed with operating data so behaviour can be predicted instead of discovered.',
			'image' => 'data-center',
			'metrics' => array( 'Model fidelity ±2.5%', 'Live sensor channels 480', 'Update interval 1 s' ),
		),
		array(
			'key'   => 'simulation',
			'title' => 'Engineering Simulation',
			'text'  => 'CFD and FEA studies validate aerodynamic efficiency, thermal load and mechanical stress before a single part is cut.',
			'image' => 'turbine-rotor',
			'metrics' => array( 'CFD meshes 120 M cells', 'FEA load cases 64', 'Design iterations 9' ),
		),
		array(
			'key'   => 'predictive-maintenance',
			'title' => 'Predictive Maintenance',
			'text'  => 'Vibration, temperature and efficiency trends are scored continuously, turning unplanned stops into scheduled interventions.',
			'image' => 'control-room',
			'metrics' => array( 'Lead time 21 days', 'Downtime avoided 38%', 'Alarm precision 94%' ),
		),
		array(
			'key'   => 'smart-manufacturing',
			'title' => 'Smart Manufacturing',
			'text'  => 'Machine-level production data links every rotor, blade and casing to its material certificate and test record.',
			'image' => 'turbine-hall',
			'metrics' => array( 'Tracked components 100%', 'Traceability digital', 'Rework −22%' ),
		),
		array(
			'key'   => 'industrial-iot',
			'title' => 'Industrial IoT',
			'text'  => 'Secure edge gateways stream plant data to a common platform, on client infrastructure or in a private cloud.',
			'image' => 'substation',
			'metrics' => array( 'Edge gateways 1 200', 'Data retention 10 years', 'Latency < 400 ms' ),
		),
		array(
			'key'   => 'monitoring',
			'title' => 'Advanced Monitoring',
			'text'  => 'A single operations view for fleets spread across sites, with efficiency benchmarking and maintenance forecasting.',
			'image' => 'refinery-night',
			'metrics' => array( 'Assets monitored 1 400', 'Sites 36', 'Reporting automated' ),
		),
	),

	/* ---------------------------------------------------------------------
	 * Quality & sustainability.
	 * ------------------------------------------------------------------ */
	'quality' => array(
		array( 'Quality management', 'ISO 9001:2015 certified processes with documented inspection and test plans for every order.', 'check' ),
		array( 'Engineering standards', 'Equipment designed and verified against IEC, API and ASME reference standards.', 'gauge' ),
		array( 'Safety', 'Occupational safety management aligned with ISO 45001 principles across all sites.', 'shield' ),
		array( 'Environmental responsibility', 'Waste, emissions and material recovery tracked against ISO 14001 practices.', 'leaf' ),
		array( 'Energy efficiency', 'Every retrofit is measured on efficiency gain, not only on restored availability.', 'bolt' ),
		array( 'Sustainable industry', 'Longer equipment life, remanufacturing and lower lifecycle emissions by design.', 'globe' ),
	),

	/* ---------------------------------------------------------------------
	 * Company values.
	 * ------------------------------------------------------------------ */
	'values' => array(
		array( 'Engineering first', 'Decisions are made on data, calculations and test evidence — not on convenience.' ),
		array( 'Long-term reliability', 'A machine is judged over its service life, not at commissioning.' ),
		array( 'Transparent delivery', 'Scope, schedule and risks are stated plainly, and the first time we is a	' ),
		array( 'Responsibility', 'Every commitment is measured against a documented result.' ),
	),

	/* ---------------------------------------------------------------------
	 * Company history.
	 * ------------------------------------------------------------------ */
	'history' => array(
		array( '1997', 'Founded as a machine repair workshop in Yekaterinburg.' ),
		array( '2004', 'First in-house steam turbine overhaul and rotor balancing line.' ),
		array( '2011', 'Production facility expanded to 24,000 m² with CNC machining.' ),
		array( '2016', 'Digital engineering group formed; CFD and FEA in every project.' ),
		array( '2021', 'First digital twin delivered with a 180 MW combined-cycle unit.' ),
		array( '2024', 'Service network reaches 42 countries with four regional hubs.' ),
	),

	/* ---------------------------------------------------------------------
	 * Standards applied in design.
	 * ------------------------------------------------------------------ */
	'standards' => array(
		array( 'ISO 9001:2015', 'Quality management system' ),
		array( 'ISO 14001', 'Environmental management principles' ),
		array( 'ISO 45001', 'Occupational health & safety principles' ),
		array( 'API 617 / 610', 'Rotating equipment design practice' ),
		array( 'ASME VIII', 'Pressure vessel design practice' ),
		array( 'IEC 60034', 'Rotating electrical machines' ),
	),

	/* ---------------------------------------------------------------------
	 * Leadership roles (names and biographies to be added by the company).
	 * ------------------------------------------------------------------ */
	'leadership' => array(
		array( 'Chief Executive Officer', 'Sets the company strategy and answers for delivery across every contract.' ),
		array( 'Chief Engineering Officer', 'Owns technical integrity, design review and engineering standards.' ),
		array( 'Director of Manufacturing', 'Runs the production floor, quality gates and factory acceptance testing.' ),
		array( 'Director of Service', 'Leads field service, long-term agreements and fleet monitoring.' ),
	),
);
