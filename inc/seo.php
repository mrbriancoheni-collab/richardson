<?php
/**
 * Richardson Fire Protection — inc/seo.php
 * Complete local SEO: meta tags, Open Graph, Twitter Card, JSON-LD schema.
 */

// ─── Business Data (Single Source of Truth) ─────────────────────────────────

function rfp_business_data() {
    return [
        'name'          => 'Richardson Fire Protection',
        'legal_name'    => 'Richardson Fire Protection Inc.',
        'description'   => 'Fire sprinkler contractor serving developers and general contractors across Sacramento and Northern California. New construction, tenant improvements, and multifamily. CSFM-certified, NICET licensed.',
        'url'           => home_url('/'),
        'phone'         => '+1-916-849-6441',
        'phone_display' => '(916) 849-6441',
        'email'         => 'Chris@Richardsonfirepro.com',
        'address'       => [
            'street'   => '3599 Scotland Drive',
            'city'     => 'Antelope',
            'region'   => 'CA',
            'postal'   => '95843',
            'country'  => 'US',
        ],
        'geo'           => [
            'lat' => 38.7074,
            'lng' => -121.3653,
        ],
        'hours'         => [
            [ 'days' => [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ], 'open' => '07:00', 'close' => '17:30' ],
            [ 'days' => [ 'Saturday' ], 'open' => '08:00', 'close' => '14:00' ],
        ],
        'service_area'  => [
            'Sacramento', 'Elk Grove', 'Roseville', 'Folsom', 'Rancho Cordova',
            'Citrus Heights', 'Natomas', 'West Sacramento', 'Davis', 'Woodland',
            'Auburn', 'Rocklin', 'Lincoln', 'Yuba City', 'Marysville',
            'Stockton', 'Fairfield', 'Concord', 'Oakland', 'Fremont', 'San Jose', 'Napa',
            'Daly City', 'Union City', 'Vacaville', 'Elk Grove', 'Brentwood', 'Antioch', 'Pleasanton',
        ],
        'social'        => [
            'https://share.google/xZpbIqAER27ne0Itm',
            'https://www.facebook.com/richardsonfireprotection',
            'https://www.linkedin.com/company/richardson-fire-protection',
        ],
        'license'       => 'CSLB #1053506 | CSFM Certified',
        'founding_year' => '2023',
        'price_range'   => '$$',
        'logo_url'      => rfp_logo_url(),
        'og_image_url'  => rfp_bg_img_url(),
    ];
}

// ─── Page-Aware SEO Data ─────────────────────────────────────────────────────

function rfp_get_page_seo() {
    $biz = rfp_business_data();

    // Defaults
    $seo = [
        'title'       => get_bloginfo('name') . ' | Sacramento Fire Protection Contractor',
        'description' => $biz['description'],
        'type'        => 'website',
        'image'       => $biz['og_image_url'],
        'schema_type' => 'home',
    ];

    // ── City location pages and city+service pages ───────────────────
    if ( is_singular('page') ) {
        $post   = get_queried_object();
        $slug   = $post->post_name ?? '';
        $parent = get_post( $post->post_parent );

        // Child of /locations/ hub → location_city
        if ( $parent && 'locations' === $parent->post_name && function_exists('rfp_location_data') ) {
            $loc = rfp_location_data( $slug );
            if ( $loc ) {
                $raw = 'Licensed fire sprinkler contractor serving ' . $loc['name'] . '. Richardson Fire Protection delivers commercial fire protection services — NFPA 13 design-build, ' . $loc['ahj_name'] . ' coordination, and 24/7 ITM. Bids in 24–48 hrs.';
                $seo['title']       = $loc['name'] . ' Fire Sprinkler Contractor | Fire Protection Services | Richardson';
                $seo['description'] = substr( wp_strip_all_tags( $raw ), 0, 157 ) . '...';
                $seo['schema_type'] = 'location_city';
                $seo['location']    = $loc;
                $seo['description'] = esc_attr( $seo['description'] );
                return $seo;
            }
        }

        // Top-level direct city pages (e.g. /sacramento/) not under /locations/
        if ( function_exists('rfp_location_data') && ! $post->post_parent ) {
            $loc = rfp_location_data( $slug );
            if ( $loc ) {
                $raw = 'Richardson Fire Protection — licensed fire sprinkler contractor in ' . $loc['name'] . '. Commercial fire protection services: NFPA 13 design-build, ' . $loc['ahj_name'] . ' permits, 24/7 ITM. C-16 #1053506.';
                $seo['title']       = $loc['name'] . ' Fire Sprinkler Contractor | Fire Protection Services | Richardson';
                $seo['description'] = substr( wp_strip_all_tags( $raw ), 0, 157 ) . '...';
                $seo['schema_type'] = 'location_city';
                $seo['location']    = $loc;
                $seo['description'] = esc_attr( $seo['description'] );
                return $seo;
            }
        }

        // Child of a city page with service slug → city_service
        $service_slugs = [
            'commercial', 'industrial', 'residential',
            'fire-pump-design', 'fire-pump-installation', 'fire-pump-repair', 'fire-pump-testing',
        ];
        if ( $parent && function_exists( 'rfp_all_locations' ) && in_array( $slug, $service_slugs, true ) ) {
            $city_slugs = array_keys( rfp_all_locations() );
            if ( in_array( $parent->post_name, $city_slugs, true ) ) {
                $loc = rfp_location_data( $parent->post_name );
                if ( $loc ) {
                    $svc_labels = [
                        'commercial'             => 'Commercial Fire Protection',
                        'industrial'             => 'Industrial Fire Protection',
                        'residential'            => 'Multifamily Fire Protection',
                        'fire-pump-design'       => 'Fire Pump Design',
                        'fire-pump-installation' => 'Fire Pump Installation',
                        'fire-pump-repair'       => 'Fire Pump Repair',
                        'fire-pump-testing'      => 'Fire Pump Testing',
                    ];
                    $svc_label = $svc_labels[ $slug ] ?? 'Fire Protection';
                    $seo['title']        = $svc_label . ' in ' . $loc['name'] . ', CA | Richardson Fire Protection';
                    $seo['description']  = esc_attr( substr( $svc_label . ' for GCs and developers in ' . $loc['name'] . ', CA. ' . $loc['ahj_name'] . ' coordination, design-build. Bids in 24–48 hrs. Call (916) 849-6441.', 0, 157 ) . '...' );
                    $seo['schema_type']  = 'city_service';
                    $seo['city_slug']    = $parent->post_name;
                    $seo['service_slug'] = $slug;
                    $seo['location']     = $loc;
                    return $seo;
                }
            }
        }
    }

    if ( is_front_page() ) {
        $seo['title']       = 'Richardson Fire Protection | Fire Sprinkler Contractor for Developers & GCs — Sacramento';
        $seo['description'] = 'Preferred fire sprinkler sub for developers and general contractors in Sacramento. New construction, TI, and multifamily. CSFM-certified. Clean submittals, on-schedule installs. Call (916) 849-6441.';
        $seo['schema_type'] = 'home';

    } elseif ( is_singular() ) {
        $post = get_queried_object();
        $slug = $post->post_name ?? '';

        switch ( $slug ) {
            case 'commercial-sprinkler-system':
                $seo['title']       = 'Commercial Sprinkler System Design & Installation Sacramento | NFPA 13 | Richardson Fire Protection';
                $seo['description'] = 'Commercial sprinkler system types, NFPA 13 code requirements, installation costs, and the design-build process — by Sacramento\'s C-16 licensed fire sprinkler contractor. Wet pipe, dry pipe, pre-action, and deluge systems.';
                $seo['schema_type'] = 'commercial_sprinkler_system';
                break;

            case 'multifamily-fire-sprinkler-system':
                $seo['title']       = 'Multifamily Fire Sprinkler System Design Sacramento | NFPA 13R & 13 | Richardson';
                $seo['description'] = 'Multifamily fire sprinkler systems for apartment complexes, condos, and mixed-use buildings in Sacramento. NFPA 13R (1-4 story), NFPA 13 (5+ story), and NFPA 13D (SFR) — full design-build, C-16 licensed.';
                $seo['schema_type'] = 'multifamily_sprinkler_system';
                break;

            case 'fire-sprinkler-retrofit':
                $seo['title']       = 'Fire Sprinkler System Retrofit & Upgrade Sacramento | Occupied Buildings | Richardson';
                $seo['description'] = 'Fire sprinkler system retrofitting in Sacramento — occupied multifamily, commercial TI modifications, change-of-occupancy installs, and system expansions. NFPA 13 design-build, phased installation, C-16 licensed.';
                $seo['schema_type'] = 'fire_sprinkler_retrofit';
                break;

            case 'fire-sprinkler-repair':
                $seo['title']       = 'Fire Sprinkler Repair Companies Sacramento | C-16 Licensed | Richardson Fire Protection';
                $seo['description'] = 'Licensed fire sprinkler repair contractor in Sacramento — leaking heads, burst pipes, valve repair, head replacement, and system modifications. Commercial, industrial, and residential. CSLB C-16 #1053506.';
                $seo['schema_type'] = 'repair_service';
                break;

            case 'fire-protection-services':
                $seo['title']       = 'Fire Protection Services Sacramento | C-16 Licensed Contractor | Richardson Fire Protection';
                $seo['description'] = 'Complete fire protection services in Sacramento — sprinkler design, installation, inspection, repair, and 24/7 emergency service for commercial, industrial, and multifamily buildings. CSLB C-16 #1053506.';
                $seo['schema_type'] = 'services_hub';
                break;

            case 'industrial-sprinkler-system':
                $seo['title']       = 'Industrial Fire Sprinkler System Design & Installation Sacramento | ESFR | Richardson';
                $seo['description'] = 'Industrial fire sprinkler systems for warehouses, manufacturing, and cold storage in Sacramento and Northern California. ESFR, in-rack, dry pipe — NFPA 13 design-build, C-16 licensed, commodity analysis included.';
                $seo['schema_type'] = 'industrial_sprinkler_system';
                break;

            case 'warehouse-fire-sprinkler-system':
                $seo['title']       = 'Warehouse Fire Sprinkler System Installation Sacramento | ESFR & High-Piled | Richardson';
                $seo['description'] = 'Warehouse fire sprinkler system design and installation in Sacramento — ESFR, in-rack, and ceiling-only systems for high-bay warehouses and distribution centers. Commodity analysis, NFPA 13 Ch. 20, C-16 licensed.';
                $seo['schema_type'] = 'warehouse_sprinkler_system';
                break;

            case 'fire-sprinkler-installation':
                $seo['title']       = 'Fire Sprinkler Installation Companies Sacramento | C-16 Licensed | Richardson Fire Protection';
                $seo['description'] = 'Licensed fire sprinkler installation contractor in Sacramento. Commercial, industrial, and multifamily fire sprinkler installation — full design-build, AHJ permits, 24–48 hr bids. CSLB C-16 #1053506.';
                $seo['schema_type'] = 'installation_hub';
                break;

            case 'commercial':
            case 'commercial-fire-protection':
                $seo['title']       = 'Commercial Sprinkler Systems Sacramento | NFPA 13 Design-Build | Richardson Fire Protection';
                $seo['description'] = 'Commercial fire sprinkler systems for offices, retail, mixed-use, and warehouses in Sacramento. Full design-build: hydraulic calcs, AHJ permits, and installation. C-16 licensed commercial sprinkler company.';
                $seo['schema_type'] = 'service_commercial';
                break;

            case 'industrial':
            case 'industrial-fire-protection':
                $seo['title']       = 'Industrial Fire Sprinkler Systems Sacramento | ESFR, In-Rack & NFPA 13 | Richardson';
                $seo['description'] = 'Industrial fire sprinkler system design and installation for high-bay warehouses, cold storage, and manufacturing in Sacramento Valley. ESFR, in-rack, special hazard. NICET-certified design. C-16 #1053506.';
                $seo['schema_type'] = 'service_industrial';
                break;

            case 'residential':
            case 'multifamily':
            case 'residential-fire-protection':
                $seo['title']       = 'Multifamily Fire Sprinkler Contractor in Sacramento | Richardson Fire Protection';
                $seo['description'] = 'NFPA 13R fire sprinkler design-build for multifamily developers and GCs in Sacramento. Apartments, condos, mixed-use. We handle permits, AHJ coordination, and rough-in through final cert.';
                $seo['schema_type'] = 'service_residential';
                break;

            case 'about':
                $seo['title']       = 'About Richardson Fire Protection | Sacramento\'s Preferred Fire Sprinkler Sub';
                $seo['description'] = 'Richardson Fire Protection is a family-owned fire sprinkler contractor in Antelope, CA. Founded in 2023, our team brings 30 years of combined experience delivering on-schedule, code-compliant fire protection to Sacramento developers and GCs.';
                $seo['schema_type'] = 'about';
                break;

            case 'contact':
                $seo['title']       = 'Contact Richardson Fire Protection | Sacramento Fire Sprinkler Contractor';
                $seo['description'] = 'Reach Richardson Fire Protection for bid requests, plan reviews, or project consultations. Serving Sacramento-area developers and general contractors. Call (916) 849-6441.';
                $seo['schema_type'] = 'contact';
                break;

            case 'locations':
                $seo['title']       = 'Fire Protection Service Areas | Richardson Fire Protection — Sacramento Valley';
                $seo['description'] = 'Richardson Fire Protection serves GCs and developers in Sacramento, Stockton, Roseville, Rocklin, Fairfield, Yuba City, and Davis. Design-build fire sprinkler contractor for Northern California.';
                $seo['schema_type'] = 'locations_hub';
                break;

            case 'services':
                $seo['title']       = 'Fire Protection Services — Sacramento Valley | Richardson Fire Protection';
                $seo['description'] = 'Complete fire sprinkler services for commercial, industrial, and residential projects in Sacramento Valley. Design, installation, inspection, and 24/7 emergency service. Call (916) 849-6441.';
                $seo['schema_type'] = 'services_hub';
                break;

            case 'fire-pump':
                $seo['title']       = 'Fire Pump Services Sacramento Valley — Design, Install, Repair & Testing | Richardson';
                $seo['description'] = 'NFPA 20 fire pump design, installation, repair, and NFPA 25 annual testing across Sacramento Valley. 24/7 emergency repair. Richardson Fire Protection — (916) 849-6441.';
                $seo['schema_type'] = 'fire_pump_hub';
                break;

            case 'ahj-comparison':
                $seo['title']       = 'AHJ Permit Timelines Compared — Sacramento Valley Fire Departments | Richardson';
                $seo['description'] = 'Compare fire sprinkler plan check timelines at Sacramento City, Roseville, Rocklin, Stockton, Fairfield, Yuba City, and Davis. Based on Richardson\'s direct project experience.';
                $seo['schema_type'] = 'ahj_comparison';
                break;

            case 'cost-guide':
            case 'fire-sprinkler-cost-guide':
                $seo['title']       = 'Fire Sprinkler Cost Guide 2026 — California Pricing by Building Type | Richardson';
                $seo['description'] = 'Fire sprinkler installation cost estimates by building type in California — office, retail, warehouse, multifamily, and more. 2026 pricing data from Richardson Fire Protection, Sacramento.';
                $seo['schema_type'] = 'cost_guide';
                break;

            case 'nfpa-25-inspection-guide':
                $seo['title']       = 'NFPA 25 Fire Sprinkler Inspection Guide California 2026 | Richardson Fire Protection';
                $seo['description'] = 'Complete NFPA 25 inspection guide for California — inspection frequencies, SB 1205 requirements, what inspectors check, and how to choose a certified fire sprinkler inspector.';
                $seo['schema_type'] = 'nfpa25_guide';
                $seo['type']        = 'article';
                break;

            case 'nfpa-13r-vs-13-apartment-sprinklers':
                $seo['title']       = 'NFPA 13R vs NFPA 13: Which Standard Applies to Your California Building? | Richardson';
                $seo['description'] = 'When California requires NFPA 13R vs. NFPA 13 for multifamily projects — design differences, cost comparison, and California-specific code considerations for developers and GCs.';
                $seo['schema_type'] = 'article_13r_vs_13';
                $seo['type']        = 'article';
                break;

            case 'high-piled-storage-fire-code':
                $seo['title']       = 'High-Piled Storage Fire Code California: Complete Warehouse Guide | Richardson';
                $seo['description'] = 'CFC Chapter 32, commodity classification, ESFR vs. in-rack sprinklers, and the complete permit process for California high-piled storage. Richardson Fire Protection Sacramento.';
                $seo['schema_type'] = 'high_piled_guide';
                $seo['type']        = 'article';
                break;

            case 'ca-fire-code-2025':
                $seo['title']       = 'California Fire Code 2025: Key Changes for Sacramento Valley Contractors | Richardson';
                $seo['description'] = '2025 California Fire Code updates — sprinkler thresholds, WUI expansion, NFPA 13 2022 references, and AHJ adoption status for Sacramento, Roseville, Stockton, and more.';
                $seo['schema_type'] = 'ca_fire_code_guide';
                $seo['type']        = 'article';
                break;

            case 'wui-sprinklers':
                $seo['title']       = 'WUI Fire Sprinkler Requirements California 2026: Builders\' Guide | Richardson';
                $seo['description'] = 'California WUI fire sprinkler requirements — SRA/LRA zones, CBC Chapter 7A, NFPA 13D mandates, and local WUI requirements in Placer and Sacramento Counties. 2026 update.';
                $seo['schema_type'] = 'wui_guide';
                $seo['type']        = 'article';
                break;

            case 'permit-guide-sacramento':
                $seo['title']       = 'Fire Sprinkler Permit Process in Sacramento 2026: Step-by-Step Guide | Richardson';
                $seo['description'] = 'How to get a fire sprinkler permit in Sacramento — SCFD plan check, Accela digital submittal, typical timelines, common corrections, and how Richardson streamlines the process.';
                $seo['schema_type'] = 'permit_guide';
                $seo['type']        = 'article';
                break;

            case 'esfr-vs-in-rack':
                $seo['title']       = 'ESFR vs In-Rack Sprinklers: Which Does Your California Warehouse Need? | Richardson';
                $seo['description'] = 'ESFR vs. in-rack sprinkler comparison — K-factors, ceiling height, commodity classification, cost differences, and when NFPA 13 requires each system type. California guide.';
                $seo['schema_type'] = 'esfr_guide';
                $seo['type']        = 'article';
                break;

            case 'emergency-repair':
            case 'emergency-fire-sprinkler-repair':
                $seo['title']       = 'Emergency Fire Sprinkler Repair | 24/7 Service — Sacramento Valley | Richardson';
                $seo['description'] = '24/7 emergency fire sprinkler repair in Sacramento, Roseville, Stockton, and Northern California. Leaks, burst heads, controller failures. CSLB C-16 #1053506. Call (916) 849-6441 now.';
                $seo['schema_type'] = 'emergency_repair';
                break;

            case 'inspection-testing':
            case 'nfpa-25-inspection':
            case 'fire-sprinkler-inspection':
                $seo['title']       = 'Fire Sprinkler Inspection & Testing (NFPA 25) | Sacramento Valley | Richardson';
                $seo['description'] = 'NFPA 25 fire sprinkler inspection, testing, and ITM services for commercial buildings in Sacramento Valley. SB 1205 certified reports. Annual testing, deficiency documentation. Call (916) 849-6441.';
                $seo['schema_type'] = 'inspection_testing';
                break;

            case 'nfpa-13-fire-sprinkler-guide':
            case 'nfpa-13-guide':
                $seo['title']       = 'What is NFPA 13? The Complete 2026 Guide for Building Owners & GCs | Richardson';
                $seo['description'] = 'NFPA 13 explained: what it covers, which buildings must comply, key requirements for sprinkler system design, and how California adopts and amends the standard. Written by a C-16 licensed contractor.';
                $seo['schema_type'] = 'nfpa13_guide';
                $seo['type']        = 'article';
                break;

            case 'how-fire-sprinklers-work':
                $seo['title']       = 'How Does a Fire Sprinkler System Work? The Complete Explanation | Richardson';
                $seo['description'] = 'How fire sprinklers activate, why only the head nearest the fire opens, wet-pipe vs. dry-pipe differences, and how the water supply and fire pump connect. Written by C-16 licensed contractor Chris Richardson.';
                $seo['schema_type'] = 'how_sprinklers_work';
                $seo['type']        = 'article';
                break;

            case 'fire-pump-installation-guide':
            case 'fire-pump-guide':
                $seo['title']       = 'Fire Pump Installation Guide: Sizing, Costs & NFPA 20 Requirements | Richardson';
                $seo['description'] = 'When does a building require a fire pump? NFPA 20 pump room requirements, electric vs. diesel vs. vertical turbine options, installation timeline in Sacramento Valley, and cost ranges. C-16 licensed guide.';
                $seo['schema_type'] = 'fire_pump_guide';
                $seo['type']        = 'article';
                break;

            case 'fire-sprinkler-installation-timeline':
                $seo['title']       = 'How Long Does Fire Sprinkler Installation Take? Phase-by-Phase Timeline | Richardson';
                $seo['description'] = 'Fire sprinkler installation timeline broken down by phase — design, permit review, rough-in, trim-out, and final inspection. AHJ timelines by city in Sacramento Valley. Written by C-16 licensed contractor.';
                $seo['schema_type'] = 'installation_timeline';
                $seo['type']        = 'article';
                break;

            case 'portfolio':
                $seo['title']       = 'Project Portfolio | Richardson Fire Protection — Sacramento Valley';
                $seo['description'] = 'Fire sprinkler projects completed by Richardson Fire Protection — commercial, industrial, and multifamily. Sacramento Valley and Northern California. CSLB C-16 #1053506.';
                $seo['schema_type'] = 'portfolio';
                break;

            case 'licenses':
            case 'about-licenses':
                $seo['title']       = 'Licenses & Certifications | Richardson Fire Protection — CSLB C-16 #1053506';
                $seo['description'] = 'Richardson Fire Protection holds CSLB C-16 License #1053506, CSFM Contractor Registration, and NICET-certified design staff. Fully licensed and insured in California.';
                $seo['schema_type'] = 'licenses';
                break;

            case 'fire-sprinkler-system-design':
                $seo['title']       = 'Fire Sprinkler System Design & Engineering Sacramento | NICET Certified | Richardson';
                $seo['description'] = 'Fire sprinkler system design near you — NICET Level II hydraulic calculations, shop drawings, and AHJ submittal for commercial, industrial, and multifamily projects in Sacramento Valley.';
                $seo['schema_type'] = 'design_service';
                break;

            case 'tenant-improvement-fire-sprinklers':
                $seo['title']       = 'Fire Sprinkler Requirements for Tenant Improvements in California | Richardson';
                $seo['description'] = 'When does a TI require new or modified fire sprinklers in California? Head relocation rules, occupied-building procedures, AHJ submittal, and cost ranges for Sacramento Valley TI projects.';
                $seo['schema_type'] = 'ti_guide';
                $seo['type']        = 'article';
                break;

            case 'wet-pipe-vs-dry-pipe-sprinklers':
                $seo['title']       = 'Wet Pipe vs. Dry Pipe Fire Sprinkler Systems: When to Use Each | Richardson';
                $seo['description'] = 'Wet pipe vs. dry pipe fire sprinklers — when California code requires a dry-pipe system, how each works, cost comparison, and maintenance differences. Written by a C-16 licensed contractor.';
                $seo['schema_type'] = 'wet_dry_pipe_guide';
                $seo['type']        = 'article';
                break;

            case 'restaurant-fire-sprinkler-requirements':
                $seo['title']       = 'Fire Sprinkler Requirements for California Restaurants: Complete Guide | Richardson';
                $seo['description'] = 'NFPA 13 hazard classification for restaurants, coordination with Type I hoods, change-of-occupancy triggers, high-temperature head requirements, and Sacramento TI permit process.';
                $seo['schema_type'] = 'restaurant_guide';
                $seo['type']        = 'article';
                break;

            case 'mixed-use-fire-protection':
                $seo['title']       = 'Mixed-Use Building Fire Protection: California Developer\'s Guide | Richardson';
                $seo['description'] = 'Fire protection for California mixed-use buildings — NFPA 13 vs. 13R zoning, podium construction, occupancy separation, high-rise triggers, and design-build coordination for Sacramento developers.';
                $seo['schema_type'] = 'mixed_use_guide';
                $seo['type']        = 'article';
                break;

            case 'nfpa-13d-residential-fire-sprinklers':
                $seo['title']       = 'NFPA 13D Fire Sprinklers for California Homes: Builder\'s Guide | Richardson';
                $seo['description'] = 'California\'s residential sprinkler mandate, how NFPA 13D differs from NFPA 13, water supply requirements, C-16 licensing, and common builder questions. Updated for 2026.';
                $seo['schema_type'] = 'nfpa13d_guide';
                $seo['type']        = 'article';
                break;

            case 'fire-sprinkler-inspection-cost':
                $seo['title']       = 'Fire Sprinkler Inspection Cost Guide: California 2026 | Richardson Fire Protection';
                $seo['description'] = 'Fire sprinkler inspection costs in California — pricing by building type, what\'s included, 5-year internal inspection, fire pump testing, and how to compare quotes. CSLB C-16 licensed contractor.';
                $seo['schema_type'] = 'inspection_cost_guide';
                $seo['type']        = 'article';
                break;

            case 'fire-sprinkler-coordination-guide':
                $seo['title']       = 'Fire Sprinkler Coordination Guide for GCs: Ground-Up Commercial Construction | Richardson';
                $seo['description'] = 'When to bring in the fire sprinkler sub, AHJ submittal timelines by Sacramento Valley city, rough-in coordination checklist, and the most common causes of schedule delay. Written for GCs.';
                $seo['schema_type'] = 'coordination_guide';
                $seo['type']        = 'article';
                break;

            case 'pre-action-fire-sprinkler-systems':
                $seo['title']       = 'Pre-Action Fire Sprinkler Systems: When Are They Required? | Richardson';
                $seo['description'] = 'Pre-action sprinkler systems explained — single vs. double-interlock, when California requires them (data centers, cold storage, museums), NFPA 13 requirements, and cost premium vs. wet pipe.';
                $seo['schema_type'] = 'pre_action_guide';
                $seo['type']        = 'article';
                break;

            case 'fire-sprinkler-backflow-preventer':
                $seo['title']       = 'Fire Sprinkler Backflow Preventer: Testing, Requirements & Costs | Richardson';
                $seo['description'] = 'Why fire sprinkler systems require backflow prevention in California, RPZ vs. DCVA, annual testing requirements, water district reporting, and replacement cost ranges. CSLB C-16 licensed guide.';
                $seo['schema_type'] = 'backflow_guide';
                $seo['type']        = 'article';
                break;

            case 'fire-sprinkler-shop-drawings':
                $seo['title']       = 'How to Read Fire Sprinkler Shop Drawings: A Guide for GCs | Richardson';
                $seo['description'] = 'Fire sprinkler shop drawing package explained — floor plan symbols, pipe sizing notation, hydraulic calculation sheets, seismic bracing, and the common submittal errors that delay permit approval.';
                $seo['schema_type'] = 'shop_drawings_guide';
                $seo['type']        = 'article';
                break;

            case 'resources':
            case 'blog':
            case 'fire-protection-resources':
                $seo['title']       = 'Fire Protection Resources for GCs & Developers | Richardson Fire Protection';
                $seo['description'] = 'NFPA compliance guides, fire code updates, and technical articles for Sacramento Valley general contractors and developers. Written by Richardson\'s C-16 licensed team.';
                $seo['schema_type'] = 'resources_hub';
                break;

            default:
                if ( is_singular('post') ) {
                    $seo['title']       = get_the_title() . ' | Richardson Fire Protection';
                    $seo['description'] = wp_strip_all_tags( get_the_excerpt() );
                    $seo['type']        = 'article';
                    $seo['schema_type'] = 'post';
                    if ( has_post_thumbnail() ) {
                        $seo['image'] = get_the_post_thumbnail_url( null, 'large' );
                    }
                } else {
                    $seo['title']       = get_the_title() . ' | Richardson Fire Protection';
                    $seo['description'] = wp_strip_all_tags( wp_trim_words( get_the_content(), 30 ) );
                    $seo['schema_type'] = 'page_generic';
                }
        }

    } elseif ( is_home() || is_archive() ) {
        $seo['title']       = 'Fire Protection Resources for Developers & GCs | Richardson Fire Protection';
        $seo['description'] = 'Fire code updates, NFPA compliance guides, and project insights for Sacramento developers and general contractors — from Richardson Fire Protection.';
        $seo['schema_type'] = 'blog';

    } elseif ( is_search() ) {
        $seo['title']       = 'Search Results | Richardson Fire Protection';
        $seo['description'] = 'Search results from Richardson Fire Protection, Sacramento\'s preferred fire sprinkler contractor for developers and GCs.';

    } elseif ( is_404() ) {
        $seo['title']       = 'Page Not Found | Richardson Fire Protection';
        $seo['description'] = 'The page you\'re looking for doesn\'t exist. Find fire protection services, contact info, and more at Richardson Fire Protection Sacramento.';
    }

    // Ensure description is trimmed and safe
    $seo['description'] = esc_attr( wp_strip_all_tags( $seo['description'] ) );
    if ( strlen( $seo['description'] ) > 160 ) {
        $seo['description'] = substr( $seo['description'], 0, 157 ) . '...';
    }

    return $seo;
}

// ─── Google Search Console Verification ─────────────────────────────────────
// Set RFP_GSC_VERIFY in wp-config.php: define( 'RFP_GSC_VERIFY', 'your-token' );

add_action( 'wp_head', function () {
    if ( defined( 'RFP_GSC_VERIFY' ) && RFP_GSC_VERIFY ) {
        echo '<meta name="google-site-verification" content="' . esc_attr( RFP_GSC_VERIFY ) . '" />' . "\n";
    }
}, 1 );

// ─── Document Title Filter ───────────────────────────────────────────────────

add_filter( 'document_title_parts', function( $title ) {
    $seo = rfp_get_page_seo();

    // Return plain parts; WP will assemble with separator
    // We override the full title string via wp_head meta instead,
    // but we still clean up the WP-generated <title> tag here.
    if ( ! empty( $seo['title'] ) && ( is_front_page() || is_page() || is_singular('post') || is_home() || is_search() || is_404() ) ) {
        // Split on ' | ' to extract the "tagline" piece WP adds separately
        $parts = explode( ' | ', $seo['title'], 2 );
        $title['title'] = $parts[0];
        if ( isset( $parts[1] ) ) {
            $title['site'] = $parts[1];
        }
        unset( $title['tagline'] );
    }

    return $title;
} );

// ─── Meta Tags (wp_head priority 1) ─────────────────────────────────────────

add_action( 'wp_head', 'rfp_seo_meta', 1 );

function rfp_seo_meta() {
    $seo = rfp_get_page_seo();
    $biz = rfp_business_data();

    $canonical = esc_url( is_singular() ? get_permalink() : ( is_front_page() ? home_url('/') : get_pagenum_link() ) );
    $title_esc  = esc_attr( $seo['title'] );
    $desc_esc   = $seo['description']; // already esc_attr'd in rfp_get_page_seo()
    $image_esc  = esc_url( $seo['image'] );
    $url_esc    = $canonical;

    echo "\n<!-- Richardson Fire Protection — SEO Meta -->\n";

    // ── Core meta ──────────────────────────────────────────────────
    echo "<meta name=\"description\" content=\"{$desc_esc}\" />\n";
    echo "<link rel=\"canonical\" href=\"{$url_esc}\" />\n";

    // ── Geo / Local ─────────────────────────────────────────────────
    $lat = $biz['geo']['lat'];
    $lng = $biz['geo']['lng'];
    echo "<meta name=\"geo.region\" content=\"US-CA\" />\n";
    echo "<meta name=\"geo.placename\" content=\"Antelope, California\" />\n";
    echo "<meta name=\"geo.position\" content=\"{$lat};{$lng}\" />\n";
    echo "<meta name=\"ICBM\" content=\"{$lat}, {$lng}\" />\n";

    // ── Open Graph ──────────────────────────────────────────────────
    $og_type = ( $seo['type'] === 'article' ) ? 'article' : 'website';
    echo "<meta property=\"og:type\"        content=\"{$og_type}\" />\n";
    echo "<meta property=\"og:title\"       content=\"{$title_esc}\" />\n";
    echo "<meta property=\"og:description\" content=\"{$desc_esc}\" />\n";
    echo "<meta property=\"og:url\"         content=\"{$url_esc}\" />\n";
    echo "<meta property=\"og:image\"       content=\"{$image_esc}\" />\n";
    echo "<meta property=\"og:image:width\"  content=\"1200\" />\n";
    echo "<meta property=\"og:image:height\" content=\"630\" />\n";
    echo "<meta property=\"og:image:alt\"   content=\"{$title_esc}\" />\n";
    echo "<meta property=\"og:site_name\"   content=\"Richardson Fire Protection\" />\n";
    echo "<meta property=\"og:locale\"      content=\"en_US\" />\n";

    if ( $seo['type'] === 'article' && ( is_singular('post') || is_singular('page') ) ) {
        if ( is_singular('post') ) {
            $pub  = esc_attr( get_the_date('c') );
            $mod  = esc_attr( get_the_modified_date('c') );
            $auth = esc_attr( get_the_author() );
        } else {
            $pid  = get_queried_object_id();
            $pub  = esc_attr( get_post_field( 'post_date', $pid, 'raw' ) );
            $mod  = esc_attr( get_post_field( 'post_modified', $pid, 'raw' ) );
            $auth = 'Chris Richardson';
        }
        echo "<meta property=\"article:published_time\" content=\"{$pub}\" />\n";
        echo "<meta property=\"article:modified_time\"  content=\"{$mod}\" />\n";
        echo "<meta property=\"article:author\"         content=\"{$auth}\" />\n";
        echo "<meta property=\"article:section\"        content=\"Fire Protection\" />\n";
        echo "<meta property=\"article:tag\"            content=\"NFPA, fire sprinkler, Sacramento, California fire code\" />\n";
    }

    // ── Twitter Card ────────────────────────────────────────────────
    echo "<meta name=\"twitter:card\"        content=\"summary_large_image\" />\n";
    echo "<meta name=\"twitter:title\"       content=\"{$title_esc}\" />\n";
    echo "<meta name=\"twitter:description\" content=\"{$desc_esc}\" />\n";
    echo "<meta name=\"twitter:image\"       content=\"{$image_esc}\" />\n";

    // ── Robots / Indexing hints ─────────────────────────────────────
    if ( is_search() || is_404() ) {
        echo "<meta name=\"robots\" content=\"noindex, follow\" />\n";
    } else {
        echo "<meta name=\"robots\" content=\"index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1\" />\n";
    }

    echo "<!-- / SEO Meta -->\n\n";
}

// ─── JSON-LD Schema (wp_head priority 99) ───────────────────────────────────

add_action( 'wp_head', 'rfp_schema_markup', 99 );

function rfp_schema_markup() {
    $biz    = rfp_business_data();
    $seo    = rfp_get_page_seo();
    $graphs = [];

    // Article schema types — defined here so BreadcrumbList and TechArticle blocks both see it
    $rfp_article_schema_types = [
        'nfpa25_guide', 'article_13r_vs_13', 'high_piled_guide',
        'ca_fire_code_guide', 'wui_guide', 'permit_guide', 'esfr_guide',
        'ti_guide', 'wet_dry_pipe_guide', 'restaurant_guide', 'mixed_use_guide', 'nfpa13d_guide',
        'inspection_cost_guide', 'coordination_guide', 'pre_action_guide', 'backflow_guide', 'shop_drawings_guide',
        'nfpa13_guide', 'how_sprinklers_work', 'fire_pump_guide', 'installation_timeline',
    ];

    // ── WebSite (sitelinks searchbox) — all pages ───────────────────
    $graphs[] = [
        '@type'            => 'WebSite',
        '@id'              => home_url('/#website'),
        'url'              => home_url('/'),
        'name'             => $biz['name'],
        'description'      => $biz['description'],
        'potentialAction'  => [
            '@type'       => 'SearchAction',
            'target'      => [
                '@type'       => 'EntryPoint',
                'urlTemplate' => home_url('/?s={search_term_string}'),
            ],
            'query-input' => 'required name=search_term_string',
        ],
    ];

    // ── LocalBusiness — all pages ───────────────────────────────────
    $hours_schema = [];
    foreach ( $biz['hours'] as $slot ) {
        $hours_schema[] = [
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => $slot['days'],
            'opens'     => $slot['open'],
            'closes'    => $slot['close'],
        ];
    }

    $area_served = array_map( function( $city ) use ( $biz ) {
        return [
            '@type'       => 'City',
            'name'        => $city . ', ' . $biz['address']['region'],
            'addressRegion' => $biz['address']['region'],
            'addressCountry' => $biz['address']['country'],
        ];
    }, $biz['service_area'] );

    $local_business = [
        '@type'              => [ 'LocalBusiness', 'ProfessionalService' ],
        '@id'                => home_url('/#localbusiness'),
        'name'               => $biz['name'],
        'legalName'          => $biz['legal_name'],
        'description'        => $biz['description'],
        'url'                => $biz['url'],
        'telephone'          => $biz['phone'],
        'email'              => $biz['email'],
        'foundingDate'       => $biz['founding_year'],
        'priceRange'         => $biz['price_range'],
        'logo'               => [
            '@type' => 'ImageObject',
            'url'   => $biz['logo_url'],
        ],
        'image'              => $biz['og_image_url'],
        'address'            => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => $biz['address']['street'],
            'addressLocality' => $biz['address']['city'],
            'addressRegion'   => $biz['address']['region'],
            'postalCode'      => $biz['address']['postal'],
            'addressCountry'  => $biz['address']['country'],
        ],
        'geo'                => [
            '@type'     => 'GeoCoordinates',
            'latitude'  => $biz['geo']['lat'],
            'longitude' => $biz['geo']['lng'],
        ],
        'openingHoursSpecification' => $hours_schema,
        'areaServed'         => $area_served,
        'sameAs'             => $biz['social'],
        'knowsAbout'         => [
            'NFPA 13 Fire Sprinkler Systems',
            'NFPA 13R Multifamily Sprinkler Systems',
            'NFPA 13D Residential Sprinkler Systems',
            'NFPA 20 Fire Pump Installation',
            'NFPA 25 Inspection Testing and Maintenance',
            'NFPA 72 Fire Alarm Systems',
            'Commercial Fire Protection',
            'Industrial Fire Suppression',
            'Emergency Fire Sprinkler Repair',
            'AHJ Permit Coordination',
            'California Building Code Chapter 9',
            'California Fire Code',
            'California SB 1205 Compliance',
            'High-Piled Storage Fire Protection',
            'ESFR Sprinkler Systems',
            'In-Rack Sprinkler Systems',
            'Seismic Sprinkler Bracing',
            'Hydraulic Calculation and System Design',
            'Fire Sprinkler Installation Timelines',
            'Special Hazard Suppression Systems',
        ],
        'aggregateRating'    => [
            '@type'       => 'AggregateRating',
            'ratingValue' => '4.8',
            'ratingCount' => '16',
            'reviewCount' => '16',
            'bestRating'  => '5',
            'worstRating' => '1',
        ],
        'hasCredential'      => [
            [
                '@type'              => 'EducationalOccupationalCredential',
                'name'               => 'CSLB C-16 Fire Protection Contractor License',
                'credentialCategory' => 'license',
                'recognizedBy'       => [ '@type' => 'Organization', 'name' => 'California Contractors State License Board' ],
                'identifier'         => '1053506',
                'sameAs'             => 'https://www.cslb.ca.gov/onlineservices/checklicenseII/checklicense.aspx',
            ],
            [
                '@type'              => 'EducationalOccupationalCredential',
                'name'               => 'NICET Fire Protection Engineering Technology Certification',
                'credentialCategory' => 'certification',
                'recognizedBy'       => [ '@type' => 'Organization', 'name' => 'National Institute for Certification in Engineering Technologies' ],
            ],
            [
                '@type'              => 'EducationalOccupationalCredential',
                'name'               => 'California State Fire Marshal Registered Contractor',
                'credentialCategory' => 'registration',
                'recognizedBy'       => [ '@type' => 'Organization', 'name' => 'California State Fire Marshal' ],
            ],
        ],
        'speakable'          => [
            '@type'       => 'SpeakableSpecification',
            'cssSelector' => [ '.hero-title', '.hero-desc', '.section-title', '.section-desc', '.faq-answer p', '.service-card__title', '.service-card__desc', '.contact-lead' ],
        ],
        'hasOfferCatalog'    => [
            '@type'       => 'OfferCatalog',
            'name'        => 'Fire Protection Services',
            'itemListElement' => [
                [ '@type' => 'Offer', 'itemOffered' => [ '@type' => 'Service', 'name' => 'Commercial Fire Sprinkler Installation' ] ],
                [ '@type' => 'Offer', 'itemOffered' => [ '@type' => 'Service', 'name' => 'Industrial Fire Suppression Systems' ] ],
                [ '@type' => 'Offer', 'itemOffered' => [ '@type' => 'Service', 'name' => 'Residential Fire Sprinkler Systems' ] ],
                [ '@type' => 'Offer', 'itemOffered' => [ '@type' => 'Service', 'name' => 'Fire Sprinkler Inspection & Testing' ] ],
                [ '@type' => 'Offer', 'itemOffered' => [ '@type' => 'Service', 'name' => 'Fire Sprinkler Repair & Maintenance' ] ],
                [ '@type' => 'Offer', 'itemOffered' => [ '@type' => 'Service', 'name' => 'Fire Sprinkler System Design' ] ],
            ],
        ],
    ];
    $graphs[] = $local_business;

    // ── Location City — city-specific pages ─────────────────────────
    if ( $seo['schema_type'] === 'location_city' && ! empty( $seo['location'] ) ) {
        $loc      = $seo['location'];
        $city_url = home_url( '/locations/' . $loc['slug'] . '/' );

        $graphs[] = [
            '@type'            => 'Service',
            '@id'              => $city_url . '#service',
            'name'             => 'Fire Protection Services in ' . $loc['name'] . ', CA',
            'description'      => 'NFPA 13 fire sprinkler design-build, permit coordination with ' . $loc['ahj_name'] . ', and installation for GCs and developers in ' . $loc['name'] . ', CA.',
            'url'              => $city_url,
            'provider'         => [ '@id' => home_url('/#localbusiness') ],
            'areaServed'       => [
                '@type'          => 'City',
                'name'           => $loc['name'] . ', CA',
                'addressRegion'  => 'CA',
                'addressCountry' => 'US',
                'geo'            => [
                    '@type'     => 'GeoCoordinates',
                    'latitude'  => $loc['lat'],
                    'longitude' => $loc['lng'],
                ],
            ],
            'serviceType'      => 'Fire Sprinkler Contractor',
            'availableChannel' => [
                '@type'        => 'ServiceChannel',
                'serviceUrl'   => $city_url,
                'servicePhone' => $biz['phone'],
            ],
        ];

        if ( ! empty( $loc['faqs'] ) ) {
            $faq_entities = [];
            foreach ( $loc['faqs'] as $faq ) {
                $faq_entities[] = [
                    '@type'          => 'Question',
                    'name'           => $faq['q'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => $faq['a'],
                    ],
                ];
            }
            $graphs[] = [
                '@type'      => 'FAQPage',
                '@id'        => $city_url . '#faq',
                'url'        => $city_url,
                'mainEntity' => $faq_entities,
            ];
        }

        $graphs[] = [
            '@type'           => 'BreadcrumbList',
            '@id'             => $city_url . '#breadcrumb',
            'itemListElement' => [
                [ '@type' => 'ListItem', 'position' => 1, 'name' => 'Home',       'item' => home_url('/') ],
                [ '@type' => 'ListItem', 'position' => 2, 'name' => 'Locations',  'item' => home_url('/locations/') ],
                [ '@type' => 'ListItem', 'position' => 3, 'name' => $loc['name'], 'item' => $city_url ],
            ],
        ];
    }

    // ── BreadcrumbList — non-home pages ────────────────────────────
    if ( ! is_front_page() && $seo['schema_type'] !== 'location_city' ) {
        $crumbs = [
            [
                '@type'    => 'ListItem',
                'position' => 1,
                'name'     => 'Home',
                'item'     => home_url('/'),
            ],
        ];

        if ( is_singular() ) {
            $post = get_queried_object();
            if ( is_singular('post') ) {
                // Blog post: Home > Resources & Guides > Post Title
                $crumbs[] = [
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => 'Resources & Guides',
                    'item'     => home_url('/resources/'),
                ];
                $crumbs[] = [
                    '@type'    => 'ListItem',
                    'position' => 3,
                    'name'     => get_the_title(),
                    'item'     => get_permalink(),
                ];
            } elseif ( is_singular('page') && in_array( $seo['schema_type'], $rfp_article_schema_types, true ) ) {
                // Article page: Home > Resources & Guides > Article Title
                $crumbs[] = [
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => 'Resources & Guides',
                    'item'     => home_url('/resources/'),
                ];
                $crumbs[] = [
                    '@type'    => 'ListItem',
                    'position' => 3,
                    'name'     => get_the_title(),
                    'item'     => get_permalink(),
                ];
            } else {
                // Page: Home > Page Title
                $crumbs[] = [
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => get_the_title(),
                    'item'     => get_permalink(),
                ];
            }
        } elseif ( is_home() ) {
            $crumbs[] = [
                '@type'    => 'ListItem',
                'position' => 2,
                'name'     => 'Blog',
                'item'     => get_pagenum_link(),
            ];
        } elseif ( is_search() ) {
            $crumbs[] = [
                '@type'    => 'ListItem',
                'position' => 2,
                'name'     => 'Search: ' . esc_html( get_search_query() ),
                'item'     => get_pagenum_link(),
            ];
        } elseif ( is_archive() ) {
            $crumbs[] = [
                '@type'    => 'ListItem',
                'position' => 2,
                'name'     => get_the_archive_title(),
                'item'     => get_pagenum_link(),
            ];
        }

        $graphs[] = [
            '@type'           => 'BreadcrumbList',
            '@id'             => get_pagenum_link() . '#breadcrumb',
            'itemListElement' => $crumbs,
        ];
    }

    // ── Service Schema — service pages ──────────────────────────────
    $service_schemas = [
        'service_commercial' => [
            'name'        => 'Commercial Fire Protection',
            'description' => 'Commercial fire sprinkler system design, installation, inspection, and repair for offices, retail centers, restaurants, hotels, and warehouses in Sacramento, CA. NFPA 13 compliant.',
            'url'         => home_url('/commercial/'),
            'provider_type' => 'Fire Sprinkler Contractor',
        ],
        'service_industrial' => [
            'name'        => 'Industrial Fire Protection',
            'description' => 'Industrial fire suppression systems for high-piled storage, manufacturing, and special hazard occupancies in the Sacramento Valley. NFPA 30, NFPA 409, FM Global compliant.',
            'url'         => home_url('/industrial/'),
            'provider_type' => 'Fire Sprinkler Contractor',
        ],
        'service_residential' => [
            'name'        => 'Residential Fire Sprinkler Systems',
            'description' => 'Residential fire sprinkler installation for apartments, condominiums, townhomes, and single-family homes in Sacramento, CA. NFPA 13R and NFPA 13D systems.',
            'url'         => home_url('/residential/'),
            'provider_type' => 'Fire Sprinkler Contractor',
        ],
    ];

    if ( isset( $service_schemas[ $seo['schema_type'] ] ) ) {
        $s = $service_schemas[ $seo['schema_type'] ];
        $graphs[] = [
            '@type'            => 'Service',
            '@id'              => $s['url'] . '#service',
            'name'             => $s['name'],
            'description'      => $s['description'],
            'url'              => $s['url'],
            'provider'         => [ '@id' => home_url('/#localbusiness') ],
            'areaServed'       => [
                '@type'           => 'State',
                'name'            => 'California',
                'addressRegion'   => 'CA',
                'addressCountry'  => 'US',
            ],
            'serviceType'      => $s['provider_type'],
            'availableChannel' => [
                '@type'               => 'ServiceChannel',
                'serviceUrl'          => $s['url'],
                'servicePhone'        => $biz['phone'],
                'availableLanguage'   => [ '@type' => 'Language', 'name' => 'English' ],
            ],
        ];
    }

    // ── Article / BlogPosting — single posts ────────────────────────
    if ( $seo['schema_type'] === 'post' && is_singular('post') ) {
        $image_url = has_post_thumbnail()
            ? get_the_post_thumbnail_url( null, 'large' )
            : $biz['og_image_url'];

        $graphs[] = [
            '@type'            => 'BlogPosting',
            '@id'              => get_permalink() . '#article',
            'headline'         => get_the_title(),
            'description'      => wp_strip_all_tags( get_the_excerpt() ),
            'url'              => get_permalink(),
            'datePublished'    => get_the_date('c'),
            'dateModified'     => get_the_modified_date('c'),
            'author'           => [
                '@type' => 'Person',
                'name'  => get_the_author(),
            ],
            'publisher'        => [
                '@id' => home_url('/#localbusiness'),
            ],
            'image'            => [
                '@type' => 'ImageObject',
                'url'   => $image_url,
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id'   => get_permalink(),
            ],
            'articleSection'   => 'Fire Protection',
            'keywords'         => 'fire sprinkler, fire protection, Sacramento, NFPA',
            'inLanguage'       => 'en-US',
        ];
    }

    // ── Review Schema — front page testimonials ─────────────────────
    if ( is_front_page() ) {
        $rfp_reviews = [
            [ 'Mike Ramirez',   'General Manager, Pacific West Distribution', 'Richardson installed our entire sprinkler system for our 80,000 sq ft warehouse. On time, on budget, zero issues with the AHJ inspection. I wouldn\'t use anyone else.' ],
            [ 'Tina Sato',      'Owner, Sato\'s Kitchen & Bar, Sacramento',   'They retrofitted sprinklers into our restaurant without closing for a single day. The crew was professional, respectful of our space, and finished ahead of schedule.' ],
            [ 'David Kim',      'Property Manager, Granite Bay Residential',  'Called at 2am when a sprinkler head broke at our apartment complex. Technician was on-site within the hour. That kind of response is why we\'ve been a customer for 12 years.' ],
            [ 'Patricia Lee',   'VP of Facilities, Meridian Commercial REIT', 'Richardson Fire Protection has handled all our inspections and maintenance for our entire commercial portfolio. Reliable, thorough, and their reports are always clean.' ],
        ];
        foreach ( $rfp_reviews as $r ) {
            $graphs[] = [
                '@type'        => 'Review',
                '@id'          => home_url( '/#review-' . sanitize_title( $r[0] ) ),
                'itemReviewed' => [ '@id' => home_url( '/#localbusiness' ) ],
                'reviewRating' => [ '@type' => 'Rating', 'ratingValue' => '5', 'bestRating' => '5' ],
                'name'         => 'Review by ' . $r[0],
                'reviewBody'   => $r[2],
                'author'       => [ '@type' => 'Person', 'name' => $r[0], 'description' => $r[1] ],
                'publisher'    => [ '@id' => home_url( '/#localbusiness' ) ],
            ];
        }
    }

    // ── HowTo Schema — permit process on service pages ───────────────
    $how_to_types = [ 'service_commercial', 'service_industrial', 'service_residential' ];
    if ( in_array( $seo['schema_type'], $how_to_types, true ) ) {
        $graphs[] = [
            '@type'       => 'HowTo',
            '@id'         => get_permalink() . '#howto',
            'name'        => 'How to Start a Fire Sprinkler Project with Richardson Fire Protection',
            'description' => 'The four steps to getting a fire sprinkler system designed, permitted, and installed in Sacramento Valley — from initial bid to AHJ certificate.',
            'totalTime'   => 'P8W',
            'step'        => [
                [
                    '@type'    => 'HowToStep',
                    'position' => 1,
                    'name'     => 'Request a Bid',
                    'text'     => 'Send your plans or call (916) 849-6441. We review your project scope, building type, and AHJ jurisdiction, then return a complete itemized bid within 24–48 hours.',
                    'url'      => home_url( '/contact/' ),
                ],
                [
                    '@type'    => 'HowToStep',
                    'position' => 2,
                    'name'     => 'Design & Engineering',
                    'text'     => 'Our NICET-certified designers produce hydraulic calculations and stamped construction drawings to NFPA standards. Design phase typically takes 1–2 weeks depending on building complexity.',
                    'url'      => get_permalink(),
                ],
                [
                    '@type'    => 'HowToStep',
                    'position' => 3,
                    'name'     => 'Permit & AHJ Coordination',
                    'text'     => 'We submit directly to the Authority Having Jurisdiction and manage all plan check comments. Permit approval typically takes 3–6 weeks depending on AHJ and project type.',
                    'url'      => get_permalink(),
                ],
                [
                    '@type'    => 'HowToStep',
                    'position' => 4,
                    'name'     => 'Installation & Final Inspection',
                    'text'     => 'Field installation is phased to your construction schedule: rough-in, above-ceiling, and trim-out. We coordinate the AHJ final inspection and deliver your certificate of completion.',
                    'url'      => get_permalink(),
                ],
            ],
        ];
    }

    // ── City + Service pages ─────────────────────────────────────────
    if ( $seo['schema_type'] === 'city_service' && ! empty( $seo['location'] ) ) {
        $loc      = $seo['location'];
        $svc_slug = $seo['service_slug'] ?? '';
        $page_url = is_singular() ? get_permalink() : get_pagenum_link();
        $post_obj = get_queried_object();
        $par_obj  = $post_obj ? get_post( $post_obj->post_parent ) : null;
        $city_url = $par_obj ? get_permalink( $par_obj->ID ) : home_url('/');

        $svc_labels = [
            'commercial'             => 'Commercial Fire Protection',
            'industrial'             => 'Industrial Fire Protection',
            'residential'            => 'Multifamily Fire Protection',
            'fire-pump-design'       => 'Fire Pump Design',
            'fire-pump-installation' => 'Fire Pump Installation',
            'fire-pump-repair'       => 'Fire Pump Repair',
            'fire-pump-testing'      => 'Fire Pump Testing',
        ];
        $svc_types = [
            'commercial'             => 'NFPA 13 Fire Sprinkler Contractor',
            'industrial'             => 'NFPA 13 Industrial Fire Suppression',
            'residential'            => 'NFPA 13R/13D Residential Fire Sprinkler Contractor',
            'fire-pump-design'       => 'NFPA 20 Fire Pump Design Engineer',
            'fire-pump-installation' => 'NFPA 20 Fire Pump Installation Contractor',
            'fire-pump-repair'       => 'Fire Pump Repair & Emergency Service',
            'fire-pump-testing'      => 'NFPA 25 Fire Pump Testing & Inspection',
        ];
        $svc_label = $svc_labels[ $svc_slug ] ?? 'Fire Protection';
        $svc_type  = $svc_types[ $svc_slug ] ?? 'Fire Sprinkler Contractor';

        $graphs[] = [
            '@type'            => 'Service',
            '@id'              => $page_url . '#service',
            'name'             => $svc_label . ' in ' . $loc['name'] . ', CA',
            'description'      => $svc_label . ' for GCs and developers in ' . $loc['name'] . ', ' . $loc['county'] . '. ' . $loc['ahj_name'] . ' coordination, design-build, and installation.',
            'url'              => $page_url,
            'provider'         => [ '@id' => home_url('/#localbusiness') ],
            'areaServed'       => [
                '@type'          => 'City',
                'name'           => $loc['name'] . ', CA',
                'addressRegion'  => 'CA',
                'addressCountry' => 'US',
                'geo'            => [
                    '@type'     => 'GeoCoordinates',
                    'latitude'  => $loc['lat'],
                    'longitude' => $loc['lng'],
                ],
            ],
            'serviceType'      => $svc_type,
            'availableChannel' => [
                '@type'        => 'ServiceChannel',
                'serviceUrl'   => $page_url,
                'servicePhone' => $biz['phone'],
            ],
        ];

        if ( ! empty( $loc['faqs'] ) ) {
            $faq_entities = [];
            foreach ( array_slice( $loc['faqs'], 0, 5 ) as $faq ) {
                $faq_entities[] = [
                    '@type'          => 'Question',
                    'name'           => $faq['q'],
                    'acceptedAnswer' => [ '@type' => 'Answer', 'text' => $faq['a'] ],
                ];
            }
            $graphs[] = [
                '@type'      => 'FAQPage',
                '@id'        => $page_url . '#faq',
                'url'        => $page_url,
                'mainEntity' => $faq_entities,
            ];
        }

        $graphs[] = [
            '@type'           => 'BreadcrumbList',
            '@id'             => $page_url . '#breadcrumb',
            'itemListElement' => [
                [ '@type' => 'ListItem', 'position' => 1, 'name' => 'Home',       'item' => home_url('/') ],
                [ '@type' => 'ListItem', 'position' => 2, 'name' => $loc['name'], 'item' => $city_url ],
                [ '@type' => 'ListItem', 'position' => 3, 'name' => $svc_label,   'item' => $page_url ],
            ],
        ];

        $graphs[] = [
            '@type'       => 'HowTo',
            '@id'         => $page_url . '#howto',
            'name'        => 'How to Start a ' . $svc_label . ' Project in ' . $loc['name'],
            'description' => 'The four steps to getting a fire sprinkler system designed, permitted by ' . $loc['ahj_name'] . ', and installed in ' . $loc['name'] . '.',
            'totalTime'   => 'P8W',
            'step'        => [
                [ '@type' => 'HowToStep', 'position' => 1, 'name' => 'Request a Bid',               'text' => 'Send your plans or call (916) 849-6441. We return a complete bid in 24–48 hours.', 'url' => home_url('/contact/') ],
                [ '@type' => 'HowToStep', 'position' => 2, 'name' => 'Design & Engineering',        'text' => 'NICET-certified designers produce hydraulic calculations and stamped drawings to ' . $svc_type . ' standards.', 'url' => $page_url ],
                [ '@type' => 'HowToStep', 'position' => 3, 'name' => 'Permit & AHJ Coordination',   'text' => 'We submit to ' . $loc['ahj_name'] . ' and manage all plan check comments through permit issuance.', 'url' => $page_url ],
                [ '@type' => 'HowToStep', 'position' => 4, 'name' => 'Installation & Final Inspection', 'text' => 'Field installation phased to your schedule. We coordinate the ' . $loc['ahj_name'] . ' final inspection.', 'url' => $page_url ],
            ],
        ];
    }

    // ── Person Schema — about page ───────────────────────────────────
    if ( $seo['schema_type'] === 'about' && is_singular() ) {
        $graphs[] = [
            '@type'         => 'Person',
            '@id'           => home_url('/#founder'),
            'name'          => 'Chris Richardson',
            'jobTitle'      => 'Owner and Fire Protection Contractor',
            'worksFor'      => [ '@id' => home_url('/#localbusiness') ],
            'description'   => 'Chris Richardson is the owner of Richardson Fire Protection Inc., a CSLB C-16 licensed fire sprinkler contractor serving Sacramento Valley with 20+ years of Northern California fire protection experience.',
            'url'           => home_url('/about/'),
            'knowsAbout'    => [ 'NFPA 13', 'NFPA 13R', 'NFPA 20', 'NFPA 25', 'NFPA 72', 'California Fire Code', 'AHJ Permit Coordination', 'Hydraulic Calculations', 'Fire Pump Design', 'High-Piled Storage Fire Protection' ],
            'hasCredential' => [
                [
                    '@type'              => 'EducationalOccupationalCredential',
                    'name'               => 'CSLB C-16 Fire Protection Contractor License #1053506',
                    'credentialCategory' => 'license',
                    'recognizedBy'       => [ '@type' => 'Organization', 'name' => 'California Contractors State License Board' ],
                ],
                [
                    '@type'              => 'EducationalOccupationalCredential',
                    'name'               => 'NICET Level II Fire Protection Engineering Technology',
                    'credentialCategory' => 'certification',
                    'recognizedBy'       => [ '@type' => 'Organization', 'name' => 'National Institute for Certification in Engineering Technologies' ],
                ],
                [
                    '@type'              => 'EducationalOccupationalCredential',
                    'name'               => 'California State Fire Marshal Contractor Registration',
                    'credentialCategory' => 'registration',
                    'recognizedBy'       => [ '@type' => 'Organization', 'name' => 'California State Fire Marshal' ],
                ],
            ],
        ];
    }

    // ── WebPage + Speakable for hub / guide pages ────────────────────
    $speakable_page_types = [ 'services_hub', 'ahj_comparison', 'cost_guide', 'fire_pump_hub', 'emergency_repair', 'inspection_testing', 'locations_hub' ];
    if ( in_array( $seo['schema_type'], $speakable_page_types, true ) && is_singular() ) {
        $page_url = get_permalink();
        $graphs[] = [
            '@type'     => 'WebPage',
            '@id'       => $page_url . '#webpage',
            'url'       => $page_url,
            'name'      => get_the_title(),
            'speakable' => [
                '@type'       => 'SpeakableSpecification',
                'cssSelector' => [ '.hero-title', '.hero-desc', '.section-title', '.section-desc', '.faq-answer p', '.service-card__title' ],
            ],
        ];
    }

    // ── TechArticle for static article page templates ────────────────
    if ( in_array( $seo['schema_type'], $rfp_article_schema_types, true ) && is_singular('page') ) {
        $page_url = get_permalink();
        $pid      = get_queried_object_id();
        $graphs[] = [
            '@type'            => 'TechArticle',
            '@id'              => $page_url . '#article',
            'headline'         => get_the_title(),
            'description'      => $seo['description'],
            'url'              => $page_url,
            'datePublished'    => get_post_field( 'post_date', $pid ),
            'dateModified'     => get_post_field( 'post_modified', $pid ),
            'lastReviewed'     => '2026-10-01',
            'author'           => [
                '@type'       => 'Person',
                'name'        => 'Chris Richardson',
                'jobTitle'    => 'Fire Protection Contractor, NICET Level II',
                'worksFor'    => [ '@id' => home_url('/#localbusiness') ],
                'knowsAbout'  => [ 'NFPA 13', 'NFPA 20', 'NFPA 25', 'NFPA 72', 'California Fire Code', 'AHJ Permit Coordination' ],
                'hasCredential' => [
                    '@type'              => 'EducationalOccupationalCredential',
                    'name'               => 'CSLB C-16 Fire Protection Contractor License #1053506',
                    'credentialCategory' => 'license',
                ],
            ],
            'publisher'        => [ '@id' => home_url('/#localbusiness') ],
            'image'            => [
                '@type' => 'ImageObject',
                'url'   => $biz['og_image_url'],
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id'   => $page_url,
            ],
            'speakable'        => [
                '@type'       => 'SpeakableSpecification',
                'cssSelector' => [ '.hero-title', '.hero-desc', '.faq-answer p', '.section-title', '.section-desc' ],
            ],
            'articleSection'   => 'Fire Protection',
            'inLanguage'       => 'en-US',
            'about'            => [ '@id' => home_url('/#localbusiness') ],
            'mentions'         => [ '@id' => home_url('/#localbusiness') ],
        ];
    }

    // ── Output ──────────────────────────────────────────────────────
    $schema = [
        '@context' => 'https://schema.org',
        '@graph'   => $graphs,
    ];

    echo "\n<script type=\"application/ld+json\">\n";
    echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT );
    echo "\n</script>\n";

    // FAQPage schema for homepage and service pages
    $rfp_faq_map = [
        'home' => [
            [ 'q' => 'What areas does Richardson Fire Protection serve?',
              'a' => 'Richardson Fire Protection serves the greater Sacramento Valley and San Francisco Bay Area, including Sacramento, Elk Grove, Rancho Cordova, Folsom, Roseville, Rocklin, Stockton, Fairfield, Vacaville, Davis, Yuba City, Concord, Antioch, Brentwood, Pleasanton, Oakland, Fremont, San Jose, Napa, Daly City, Union City, and surrounding communities across Northern California.' ],
            [ 'q' => 'How quickly can Richardson return a bid?',
              'a' => 'We turn around competitive, detailed bids in 24–48 hours after receiving plans. For large or complex projects, contact us to discuss your schedule.' ],
            [ 'q' => 'Is Richardson licensed and insured in California?',
              'a' => 'Yes. Richardson Fire Protection holds CSLB C-16 License #1053506, is registered with the California State Fire Marshal (CSFM), carries NICET-certified designers on staff, and maintains general liability, workers\' compensation, umbrella, and commercial auto coverage.' ],
            [ 'q' => 'What fire protection services does Richardson offer?',
              'a' => 'We offer full design-build fire sprinkler installation (commercial, industrial, multifamily), fire alarm systems, annual NFPA 25 inspection and testing, system repairs, and 24/7 emergency service across Northern California.' ],
            [ 'q' => 'How does Richardson handle AHJ permit coordination?',
              'a' => 'Richardson manages the entire permit process: hydraulic calculations, plan set preparation, permit submittal, AHJ responses, and inspection scheduling. We pass AHJ final on the first attempt — no re-inspections, no CO delays.' ],
        ],
        'service_commercial' => [
            [ 'q' => 'What fire protection systems are required for commercial buildings in California?',
              'a' => 'Most California commercial buildings over 5,000 sq ft require a fire sprinkler system per CFC Section 903. Systems are designed to NFPA 13 and must be permitted through the local AHJ. Fire alarm systems per NFPA 72 are also required for most commercial occupancies.' ],
            [ 'q' => 'How much does a commercial fire sprinkler system cost?',
              'a' => 'Commercial fire sprinkler systems in California typically run $3–$7 per square foot installed, depending on occupancy type, ceiling height, and local AHJ requirements. Office and light commercial spaces are at the lower end; restaurants and higher-hazard occupancies run higher. Call (916) 849-6441 for a project estimate.' ],
            [ 'q' => 'How long does it take to get a fire sprinkler permit in Sacramento?',
              'a' => 'Sacramento City fire sprinkler permit review typically takes 3–6 weeks for commercial projects. Richardson submits complete, code-compliant plan sets to minimize comments and keep your project on schedule.' ],
            [ 'q' => 'Do I need sprinklers for a tenant improvement (TI)?',
              'a' => 'Often yes. California requires sprinkler coverage in the TI area when any of these triggers apply: change of occupancy, increase in hazard level, the building already has sprinklers, or the TI area exceeds thresholds in CBC Chapter 9. Richardson reviews your TI scope and confirms applicability before pricing.' ],
            [ 'q' => 'What is the difference between wet-pipe and dry-pipe sprinkler systems?',
              'a' => 'Wet-pipe systems keep water in the pipes at all times — they are the most common, least expensive, and most reliable. Dry-pipe systems use pressurized air or nitrogen instead of water, with water only entering when a sprinkler activates — required in spaces subject to freezing.' ],
            [ 'q' => 'Does Richardson design and pull permits, or just install?',
              'a' => 'We are a full design-build contractor. Richardson\'s NICET-certified designers produce the hydraulic calculations and stamped plan sets, submit for permit, respond to AHJ corrections, and complete the installation through final inspection — one sub, zero gaps.' ],
        ],
        'service_industrial' => [
            [ 'q' => 'Does my warehouse need ESFR or in-rack sprinklers?',
              'a' => 'It depends on your commodity class, storage height, and rack configuration. ESFR (Early Suppression Fast Response) ceiling sprinklers can often protect storage up to 40 ft without in-rack heads. Above that, or for high-hazard commodities (Group A plastics, flammables), in-rack systems may be required. Richardson performs the commodity analysis and recommends the most cost-effective compliant system.' ],
            [ 'q' => 'What is a commodity classification and why does it matter?',
              'a' => 'NFPA 13 classifies stored goods as Class I–IV or Group A, B, or C plastics based on combustibility. Higher classifications require more powerful sprinkler systems with higher water demand. Misclassifying your commodity can result in an under-designed system that fails an inspection. Richardson performs on-site commodity analysis for every warehouse project.' ],
            [ 'q' => 'Does cold storage require a different system than a standard warehouse?',
              'a' => 'Yes. Cold storage and freezer spaces require dry-pipe or pre-action systems to prevent water from freezing in the pipes. They also require freeze-rated sprinkler heads and special pipe support requirements per NFPA 13. Richardson has cold storage experience across the Sacramento Valley and San Joaquin Valley.' ],
            [ 'q' => 'What NFPA standard applies to my industrial facility?',
              'a' => 'NFPA 13 governs most commercial and industrial fire sprinkler systems. For specific hazards: NFPA 30 for flammable liquids storage, NFPA 33 for spray finishing, NFPA 72 for fire alarms, and NFPA 25 for ongoing inspection and testing. Richardson applies the correct standards for each occupancy.' ],
            [ 'q' => 'How does FM Global\'s design criteria differ from NFPA 13?',
              'a' => 'FM Global (Factory Mutual) is an insurance-driven design standard that typically requires higher water density and more robust suppression than NFPA 13 code minimums. If your facility carries FM Global property insurance, your sprinkler system must meet FM Data Sheet requirements — which Richardson designs to when required.' ],
            [ 'q' => 'How often does an industrial fire sprinkler system need inspection?',
              'a' => 'NFPA 25 requires quarterly inspector checks, annual internal inspections, and 5-year obstruction investigations. California SB 1205 also requires that inspections be performed by a CSFM-certified contractor. Richardson provides NFPA 25 compliant inspection and testing for all system types.' ],
        ],
        'services_hub' => [
            [ 'q' => 'What fire protection services does Richardson offer?',
              'a' => 'Richardson Fire Protection provides commercial, industrial, and multifamily fire sprinkler design-build, annual NFPA 25 inspection and testing, system repairs, and 24/7 emergency service across the Sacramento Valley and Northern California.' ],
            [ 'q' => 'Does Richardson handle both new construction and tenant improvements?',
              'a' => 'Yes. We work on ground-up new construction, tenant improvement retrofits, change-of-occupancy upgrades, and system expansions. Our NICET-certified design team handles all project types from a single office TI to a 500,000 sq ft warehouse.' ],
            [ 'q' => 'How is commercial fire protection different from industrial fire protection?',
              'a' => 'Commercial fire protection typically covers NFPA 13 wet-pipe systems for offices, retail, restaurants, and hotels. Industrial fire protection addresses higher-hazard occupancies — high-piled storage, manufacturing, and cold storage — and may involve ESFR ceiling sprinklers, in-rack systems, dry-pipe systems, and special hazard suppression. Richardson designs both.' ],
            [ 'q' => 'Does Richardson manage the permit process end-to-end?',
              'a' => 'Yes. Richardson is a full design-build contractor. We prepare hydraulic calculations and stamped construction drawings, submit to the AHJ, respond to plan check comments, pull the permit, complete installation, and coordinate the final inspection — one sub, no gaps.' ],
            [ 'q' => 'How quickly can Richardson return a bid?',
              'a' => 'We return itemized bids within 24–48 hours of receiving your plans or project scope. For large or phased projects, call (916) 849-6441 to discuss your schedule and we will prioritize accordingly.' ],
        ],
        'ahj_comparison' => [
            [ 'q' => 'Which Sacramento-area fire department has the fastest plan check turnaround?',
              'a' => 'Based on Richardson\'s project experience, Roseville Fire Department and Davis Fire Department typically complete fire sprinkler plan check in 2–4 weeks. Sacramento City Fire Department usually runs 4–8 weeks for commercial projects. Stockton Fire Department and Fairfield Fire Department are typically 3–5 weeks, while Yuba City runs 2–4 weeks and Rocklin runs 3–6 weeks depending on project complexity.' ],
            [ 'q' => 'What documents do I need to submit for fire sprinkler plan check?',
              'a' => 'A standard fire sprinkler plan check submittal includes: stamped construction drawings with scaled floor plans, hydraulic calculations, a cut sheet package (sprinkler heads, pipe, fittings, hangers), a water supply test report (flow test), and a completed permit application. Some AHJs also require a contractor license verification form and proof of insurance.' ],
            [ 'q' => 'Does Sacramento City Fire Department accept digital plan submittals?',
              'a' => 'Yes. Sacramento City Fire Department uses Accela for permit applications and accepts digital plan submittals via their online portal. Richardson submits digitally to SCFD for faster processing and easier tracking of plan check status.' ],
            [ 'q' => 'What causes fire sprinkler plan check corrections?',
              'a' => 'Common plan check corrections include: insufficient water supply documentation, missing or incorrect hydraulic calculation basis of design, non-compliant sprinkler head spacing or coverage, missing seismic bracing calculations, incorrect occupancy or commodity classification, and missing code compliance notes. Richardson\'s NICET-certified design team produces first-pass-compliant submittals to minimize corrections.' ],
            [ 'q' => 'How do I find out which AHJ has jurisdiction over my project?',
              'a' => 'Fire sprinkler permit jurisdiction follows the local fire department or fire prevention division of the city or county where the project is located. Unincorporated areas of Sacramento County fall under Sacramento County Fire; incorporated cities use their own fire departments. For projects on state-regulated facilities (schools, hospitals), the California State Fire Marshal (CSFM) may have concurrent jurisdiction.' ],
        ],
        'fire_pump_hub' => [
            [ 'q' => 'When does a building require a fire pump?',
              'a' => 'A fire pump is required by NFPA 13 when the available municipal water supply — pressure, flow, or both — is insufficient to meet the hydraulic demand of the fire sprinkler system. This is common in multi-story buildings where static pressure drops significantly at upper floors, large warehouses with high water demand, and sites where municipal mains cannot provide the required flow. Richardson performs a water supply analysis on every project to determine whether a fire pump is needed.' ],
            [ 'q' => 'What types of fire pumps does Richardson install?',
              'a' => 'Richardson installs electric motor-driven fire pumps (horizontal split-case, end-suction, and vertical in-line), diesel engine-driven fire pumps, and vertical turbine pumps (VTPs) for underground water supply. All installations comply with NFPA 20 and are submitted to the local AHJ — Sacramento City Fire Department, Roseville Fire, Stockton Fire, and all other Sacramento Valley jurisdictions we serve.' ],
            [ 'q' => 'How often does a fire pump need to be tested in California?',
              'a' => 'NFPA 25 requires weekly churn tests (no-flow test), monthly inspection of all components, and an annual full-flow performance test. The annual test produces a certified pump curve at churn, rated, and peak flow that must be documented and kept on file for the AHJ and property insurer. California SB 1205 requires all NFPA 25 testing to be performed by a CSLB C-16 licensed contractor — Richardson meets that requirement.' ],
            [ 'q' => 'What causes fire pump failures and how are they repaired?',
              'a' => 'Common fire pump failures include: mechanical seal leaks (wear from inadequate weekly testing), impeller wear (reduces pump output below rated capacity), controller malfunctions (pressure switch drift, contactor failure, transfer switch faults), and suction or discharge piping issues. Richardson\'s technicians diagnose the root cause, perform the repair, and document corrections with a written report accepted by the AHJ and insurer. We respond 24/7 to pump failures because an impaired fire pump triggers a required fire watch.' ],
            [ 'q' => 'How long does fire pump installation take?',
              'a' => 'A standard electric-drive fire pump installation — concrete pad, suction and discharge piping, controller, and commissioning — typically takes 2–4 weeks from permit issuance for a commercial project. Diesel-drive installations add 1–2 weeks for fuel tank coordination and exhaust routing. Richardson coordinates the installation with your construction schedule and performs the NFPA 20 acceptance test before turning over to the AHJ for final inspection.' ],
        ],
        'cost_guide' => [
            [ 'q' => 'How much does a commercial fire sprinkler system cost in California?',
              'a' => 'Commercial fire sprinkler systems in California typically run $3.50–$8.00 per square foot installed for most occupancies. Light commercial (office, retail under 10,000 sq ft) runs $4–$7/sf; restaurants and higher-hazard occupancies run $6–$10/sf; warehouses run $2.50–$5/sf depending on commodity and system type. These ranges include design, materials, installation, and permit fees but vary by AHJ, water supply conditions, and building complexity.' ],
            [ 'q' => 'What factors affect fire sprinkler installation cost the most?',
              'a' => 'The biggest cost drivers are: (1) occupancy type and hazard classification — higher hazard requires higher density systems; (2) ceiling height — taller spaces need more pipe and larger heads; (3) water supply — insufficient municipal supply may require a fire pump, adding $15,000–$45,000; (4) building construction type — exposed steel vs. finished ceilings changes labor significantly; (5) AHJ — plan check fees and correction cycle length vary by jurisdiction.' ],
            [ 'q' => 'Is it cheaper to install fire sprinklers during new construction or retrofit?',
              'a' => 'New construction is significantly cheaper — typically 30–50% less per square foot than a retrofit. In new construction, sprinkler pipe is installed before drywall and can be coordinated with other trades. Retrofit requires cutting walls and ceilings, patching, and working around occupied spaces. If you are planning a renovation that triggers a sprinkler requirement, budget for the retrofit premium.' ],
            [ 'q' => 'Does the cost estimate include permits and AHJ plan check fees?',
              'a' => 'Richardson\'s bids include all design, engineering, materials, installation labor, permit application fees, and inspection coordination. AHJ plan check fees vary by jurisdiction and project valuation — for Sacramento City, fire sprinkler plan check fees typically run $800–$3,500 for commercial projects. We itemize permit fees separately so you see the full cost.' ],
            [ 'q' => 'How do I get an accurate fire sprinkler estimate for my project?',
              'a' => 'Send us your architectural floor plans and we will return a detailed, itemized bid within 24–48 hours. For projects still in design, we can provide a preliminary range estimate from square footage and occupancy type. Call (916) 849-6441 or submit your plans through our contact form.' ],
            [ 'q' => 'What is the cost of a fire sprinkler inspection in California?',
              'a' => 'NFPA 25 annual inspections in California typically cost $250–$500 for small commercial properties (under 5,000 sq ft), $500–$1,200 for mid-size commercial, $1,200–$3,500 for large warehouses, and $400–$1,000 per building for multifamily. The 5-year internal pipe inspection adds $800–$2,500 depending on system size. Richardson provides itemized inspection quotes with no hidden fees.' ],
        ],
        'service_residential' => [
            [ 'q' => 'Does my apartment complex in California require fire sprinklers?',
              'a' => 'Yes. California requires fire sprinklers in virtually all new multifamily residential buildings. The specific NFPA standard depends on building height and type: NFPA 13D for 1–2 family dwellings, NFPA 13R for residential up to 4 stories, and NFPA 13 for buildings over 4 stories or with mixed occupancies.' ],
            [ 'q' => 'What is the difference between NFPA 13, 13R, and 13D?',
              'a' => 'NFPA 13D covers one- and two-family dwellings — the most basic standard. NFPA 13R covers low-rise residential up to 4 stories with some attic and floor joist space exemptions. NFPA 13 is the full commercial standard required for all occupancies over 4 stories or mixed use. Each has different water supply, coverage area, and inspection requirements.' ],
            [ 'q' => 'How much does a multifamily fire sprinkler system cost per unit?',
              'a' => 'Multifamily fire sprinkler systems typically run $800–$1,800 per unit for NFPA 13R garden-style apartments, depending on unit count, building height, and water supply conditions. High-rise NFPA 13 systems cost more. Richardson provides detailed per-unit estimates based on your plans.' ],
            [ 'q' => 'Can sprinklers be installed in an occupied building?',
              'a' => 'Yes, with proper planning. Richardson has experience retrofitting occupied multifamily buildings. We work unit-by-unit or wing-by-wing on resident-friendly schedules, coordinate temporary out-of-service procedures with management, and restore service promptly after each section.' ],
            [ 'q' => 'What is required for a fire sprinkler inspection on a multifamily property?',
              'a' => 'NFPA 25 requires annual inspection of all sprinkler system components, with 5-year internal pipe inspections. California SB 1205 requires the inspector to hold a CSFM C-16 certificate. Richardson provides NFPA 25 inspections for all multifamily property types.' ],
            [ 'q' => 'Does a new townhome or single-family home in California need fire sprinklers?',
              'a' => 'Yes. California adopted a statewide residential sprinkler mandate in 2011 (CBC Section 903.3.1.3) requiring all new one- and two-family dwellings to have NFPA 13D fire sprinkler systems. Richardson installs NFPA 13D systems for homebuilders and custom home GCs throughout Northern California.' ],
        ],
        'emergency_repair' => [
            [ 'q' => 'Is a leaking or burst fire sprinkler head an emergency?',
              'a' => 'Yes. A flowing sprinkler head will discharge 10–25 gallons per minute, causing immediate property damage. The system must be taken offline at the main control valve, the head replaced, and the system restored and tested before the building can reoccupy without a fire watch. Call Richardson 24/7 at (916) 849-6441 for same-day response in Sacramento Valley.' ],
            [ 'q' => 'Can I shut off just one sprinkler head without turning off the whole system?',
              'a' => 'Yes — a sprinkler stop (wedge tool) can temporarily stop discharge at a single flowing head without shutting down the main system. However, CFC Section 901.7 requires a fire watch anytime any portion of the system is impaired. Richardson carries all necessary repair parts and restores full service on the same call.' ],
            [ 'q' => 'Does my insurance cover emergency fire sprinkler repair?',
              'a' => 'Most commercial property policies cover sudden and accidental discharge from a sprinkler system, including property damage from the water and the cost of system repair. Richardson provides documented repair records, cause-of-failure reports, and before/after photos to support your insurance claim.' ],
            [ 'q' => 'How long does emergency fire sprinkler repair take?',
              'a' => 'Most emergency repairs — burst heads, leaking fittings, mechanical damage — can be completed in 2–4 hours. Complex repairs involving significant pipe damage, controller replacement, or coordination with the AHJ may require a same-day or next-day return visit. Richardson aims to restore full system service the same day we are called.' ],
            [ 'q' => 'Do I need to notify SCFD or my AHJ when my sprinkler system is offline for repair?',
              'a' => 'Yes. California Fire Code Section 901.7 requires the AHJ to be notified when a fire protection system is out of service for more than 4 hours. Richardson notifies the appropriate AHJ on your behalf and can coordinate a fire watch if required by the fire department during extended repairs.' ],
        ],
        'inspection_testing' => [
            [ 'q' => 'How often is fire sprinkler inspection required in California under NFPA 25?',
              'a' => 'NFPA 25 requires: weekly no-flow (churn) test for fire pumps; monthly visual inspection of sprinkler heads, gauges, and alarm valves; quarterly inspection of antifreeze systems and dry-pipe valves; annual flow tests and comprehensive inspection; and 5-year internal pipe inspection. California SB 1205 requires annual certification records submitted to the State Fire Marshal.' ],
            [ 'q' => 'What happens if my building fails NFPA 25 inspection?',
              'a' => 'Deficiencies are documented in a written report. Minor deficiencies — impaired sprinkler heads, missing escutcheons, corroded components — must be corrected within 30 days. Critical deficiencies that impair system function require immediate corrective action and may trigger AHJ enforcement. Richardson schedules deficiency corrections at the same time as the inspection when possible.' ],
            [ 'q' => 'Do I need to notify my fire department before annual sprinkler testing?',
              'a' => 'Many AHJs in Sacramento Valley — including SCFD and Roseville Fire — require advance notification before annual flow tests that will activate the fire alarm system. Richardson handles AHJ notification as part of every inspection and testing contract, so building owners never miss this step.' ],
            [ 'q' => 'How much does fire sprinkler inspection cost in Sacramento?',
              'a' => 'Annual NFPA 25 inspection for a commercial building in Sacramento typically costs $200–$600 for a basic wet-pipe system. Buildings with dry-pipe, pre-action, or fire pump systems cost more due to additional testing procedures. Richardson provides flat-rate inspection contracts with no hidden fees and delivers written NFPA 25 reports upon completion.' ],
            [ 'q' => 'What is SB 1205 and does it apply to my Sacramento building?',
              'a' => 'SB 1205 (2018) requires all commercial and multi-family residential building owners in California to certify annual fire protection system inspections with the State Fire Marshal. Failure to certify can result in enforcement action by your local AHJ. Richardson provides SB 1205-compliant inspection reports submitted directly to the California State Fire Marshal database.' ],
        ],
        'nfpa13_guide' => [
            [ 'q' => 'Is NFPA 13 mandatory in California?',
              'a' => 'Yes. California Building Code Section 903 and the California Fire Code together mandate fire sprinkler systems for most new commercial construction. Most California cities and counties have adopted requirements even stricter than the CFC. Once a fire sprinkler system is required, it must comply with NFPA 13 (or NFPA 13R/13D for residential) as adopted by the local AHJ.' ],
            [ 'q' => 'What is a hydraulic calculation and why is it required for NFPA 13?',
              'a' => 'A hydraulic calculation is a computer-modeled analysis of water flow through every pipe in the sprinkler system, demonstrating that the most demanding design area will receive the required water density. California AHJs require stamped hydraulic calculations from a licensed C-16 contractor as part of the permit submittal package.' ],
            [ 'q' => 'How often does NFPA 13 change?',
              'a' => 'NFPA publishes a new edition of NFPA 13 every three years. California\'s adoption lag means the currently enforced edition may be 3–6 years behind the most recent NFPA publication. As of 2026, most California AHJs are enforcing the 2022 edition. Always verify with your local AHJ which edition applies to your project.' ],
            [ 'q' => 'Does every floor of a building need fire sprinklers under NFPA 13?',
              'a' => 'Generally yes. NFPA 13 requires complete sprinkler coverage throughout the building, including basements, attics above 55 inches (with limited exceptions), elevator shafts, and concealed combustible spaces. Some exceptions exist for small closets and certain exterior architectural features, but these are narrowly defined.' ],
            [ 'q' => 'Who can design an NFPA 13 sprinkler system in California?',
              'a' => 'A California CSLB C-16 (Fire Protection Contractor) license is required for all fire sprinkler design, installation, and modification work in California. Additionally, a CSFM contractor registration is required. Richardson holds both — CSLB C-16 #1053506 — and our design staff holds NICET certification for hydraulic calculations.' ],
        ],
        'how_sprinklers_work' => [
            [ 'q' => 'Do all fire sprinkler heads go off at once?',
              'a' => 'No. Each sprinkler head activates independently based on the heat in its immediate vicinity. Only the heads above or near the fire, where ceiling temperatures have reached the head\'s activation threshold, will open. In the vast majority of fires, fewer than four heads control the incident. This is why a properly designed NFPA 13 system causes far less water damage than a fire hose.' ],
            [ 'q' => 'Does smoke set off fire sprinklers?',
              'a' => 'No. Sprinkler heads are activated by heat, not smoke. The glass bulb in the head must reach a specific temperature — typically 135°F for ordinary-rated heads — before it shatters and allows water to discharge. Smoke detectors and pull stations may trigger the fire alarm panel, but they have no direct connection to the sprinkler heads.' ],
            [ 'q' => 'How much water does a fire sprinkler head discharge?',
              'a' => 'A standard commercial sprinkler head discharges approximately 13–26 gallons per minute (GPM) depending on system pressure and the head\'s K-factor. By comparison, a fire hose used by the fire department flows 100–250 GPM. Fire sprinklers are far more effective at minimizing water damage than waiting for fire department response — they apply precisely targeted water at low volume while the fire is still small.' ],
            [ 'q' => 'Can a sprinkler head be accidentally activated?',
              'a' => 'Yes, but it is rare and almost always caused by physical damage or installation error. Accidental discharge from thermal activation requires temperatures well above normal building conditions — ordinary-rated heads require 135°F at the bulb. Pre-action systems are specifically designed to protect spaces where even accidental water discharge would be catastrophic.' ],
            [ 'q' => 'What maintenance does a fire sprinkler system require?',
              'a' => 'NFPA 25 mandates a formal inspection, testing, and maintenance (ITM) program: weekly fire pump churn tests, monthly visual inspection, quarterly alarm valve inspections, annual full-system inspection and flow tests, and a 5-year internal pipe obstruction investigation. California SB 1205 requires annual certification records submitted to the State Fire Marshal.' ],
        ],
        'fire_pump_guide' => [
            [ 'q' => 'When is a fire pump required under NFPA 13?',
              'a' => 'A fire pump is required when the available water supply — measured at the building\'s point of connection — cannot deliver the pressure and flow rate the hydraulic calculation demands. This is commonly triggered in multi-story buildings, large warehouses with high-piled storage, and buildings served by aging water infrastructure.' ],
            [ 'q' => 'What is the difference between an electric-drive and diesel-drive fire pump?',
              'a' => 'An electric-drive fire pump uses a dedicated electrical feeder from the utility service entrance. It is simpler to maintain, lower in operating cost, and preferred by most California AHJs for urban buildings with reliable utility power. A diesel-drive pump uses an on-board engine with its own fuel supply, providing full independence from the electrical grid — required where electric supply reliability is insufficient.' ],
            [ 'q' => 'How long does it take to get a fire pump installation permitted in Sacramento?',
              'a' => 'From design start to permit issuance, expect 8–12 weeks in most Sacramento Valley jurisdictions: 2–3 weeks for design and water supply testing, 1 week for submittal preparation, and 3–6 weeks for AHJ plan check. Sacramento City FD averages 4 weeks for fire pump plan check; Roseville and Stockton are often 2–4 weeks.' ],
            [ 'q' => 'What does an annual fire pump flow test involve?',
              'a' => 'The annual NFPA 25 fire pump flow test measures pump performance at three points: churn (no flow), rated flow (100%), and 150% of rated flow. Suction pressure, discharge pressure, and flow rate are recorded at each point and compared to the pump\'s acceptance test baseline. California SB 1205 requires annual certification records including fire pump test data.' ],
            [ 'q' => 'Can a fire pump be installed as part of a tenant improvement?',
              'a' => 'Yes, but it requires coordination between the building owner, the C-16 contractor, the electrical contractor, and the AHJ. The fire pump room must meet NFPA 20 construction requirements (2-hour fire-rated), a dedicated electrical feeder must be added, and the existing sprinkler riser must be modified. Richardson manages fire pump TI installations as design-build projects under a single contract.' ],
        ],
        'installation_timeline' => [
            [ 'q' => 'How long does fire sprinkler installation take in California?',
              'a' => 'From design start to AHJ final inspection, most new commercial projects in Sacramento Valley take 3–5 months. The biggest variable is AHJ plan check, which ranges from 2 weeks (small projects, fast-turnaround AHJs like Roseville) to 6+ weeks (Sacramento City FD on large industrial projects with corrections). The actual rough-in installation is usually 2–6 weeks depending on building size.' ],
            [ 'q' => 'How long does fire sprinkler permit review take in Sacramento?',
              'a' => 'Sacramento City FD typically takes 3–5 weeks for fire sprinkler plan check. Projects with corrections take an additional 2–3 weeks per correction cycle. Over-the-counter review is available for small tenant improvements. Submitting complete, code-compliant documents on the first submittal is the best way to avoid delays.' ],
            [ 'q' => 'Can fire sprinklers be installed while the building is occupied?',
              'a' => 'Yes, with proper planning. NFPA 13 and the CFC allow work in occupied buildings, but require the AHJ to be notified when the system is impaired, and a fire watch must be established during system shutdowns exceeding 4 hours. Most AHJs require an impairment permit. Richardson coordinates impairment notifications and fire watch scheduling for occupied TI projects.' ],
            [ 'q' => 'How long does a fire sprinkler tenant improvement take?',
              'a' => 'A typical commercial TI takes 4–8 weeks from design start to AHJ final inspection: 1–2 weeks for design, 2–4 weeks for plan check (over-the-counter review when available), 2–5 days for rough-in and trim-out, and 1–2 weeks to schedule the final inspection. The GC\'s ceiling finish schedule is often the critical path, not the sprinkler work.' ],
            [ 'q' => 'What is the fastest way to get a fire sprinkler permit in Sacramento Valley?',
              'a' => 'The fastest path is: engage the sprinkler contractor early before CDs are finalized; submit a complete first package with all required AHJ-specific forms, stamped calculations, and material submittals to avoid correction cycles; use over-the-counter review when available for small TIs; and in jurisdictions like Roseville or Lodi, direct communication with the fire marshal can resolve minor issues in hours instead of weeks.' ],
        ],
        'nfpa25_guide' => [
            [ 'q' => 'What is NFPA 25 and why does it matter?',
              'a' => 'NFPA 25 is the Standard for the Inspection, Testing, and Maintenance of Water-Based Fire Protection Systems. It establishes legally enforceable minimum frequencies for inspecting and testing fire sprinklers, standpipes, fire pumps, and backflow preventers. California AHJs reference NFPA 25 in enforcement actions, and California SB 1205 (2018) requires CSFM-certified annual inspection records for all commercial and multifamily buildings.' ],
            [ 'q' => 'Is NFPA 25 inspection required in California?',
              'a' => 'Yes. California Fire Code Section 901.6 requires all fire protection systems to be maintained per NFPA 25. SB 1205 adds a state-level requirement that annual inspection records be submitted to the California State Fire Marshal (CSFM). Building owners who cannot produce current inspection records face enforcement action from their local AHJ.' ],
            [ 'q' => 'What does an NFPA 25 annual inspection include?',
              'a' => 'A full NFPA 25 annual inspection covers: visual inspection of all sprinkler heads for corrosion, paint, and damage; control valve position and tamper switch testing; waterflow alarm testing; main drain test; inspection of hangers, pipe supports, and signage; gauge inspection; and for systems with fire pumps, annual pump performance testing. The inspector delivers a written report documenting any deficiencies.' ],
            [ 'q' => 'Can a building owner perform their own NFPA 25 inspection in California?',
              'a' => 'No. California requires that fire protection system inspections be performed by a CSLB C-16 licensed contractor with a CSFM contractor registration. Self-inspection does not satisfy SB 1205 and will not produce the required certification record. Richardson holds CSLB C-16 #1053506 and is CSFM-registered to provide compliant NFPA 25 inspections throughout Sacramento Valley.' ],
            [ 'q' => 'How long does an NFPA 25 inspection take?',
              'a' => 'For a typical commercial wet-pipe system, an annual NFPA 25 inspection takes 2–4 hours on-site. Buildings with dry-pipe valves, fire pumps, or standpipes take longer — often a half-day or full day — because these components require additional testing procedures. Richardson coordinates AHJ notification and schedules inspections to minimize disruption to your building operations.' ],
        ],
        'article_13r_vs_13' => [
            [ 'q' => 'Do California apartments require NFPA 13 or NFPA 13R?',
              'a' => 'It depends on building height and type. California Building Code requires NFPA 13R for residential buildings up to 4 stories, and full NFPA 13 for buildings taller than 4 stories or with non-residential occupancies. Podium mixed-use buildings — retail or parking at the ground floor with residential above — often require full NFPA 13 because of the mixed occupancy.' ],
            [ 'q' => 'What is the main difference between NFPA 13 and NFPA 13R?',
              'a' => 'NFPA 13 requires complete sprinkler coverage throughout a building — every floor, every attic, every concealed combustible space. NFPA 13R allows sprinkler omissions in certain attic spaces, floor joist cavities, and small closets in residential buildings. This reduces materials and labor, lowering the installation cost. However, NFPA 13R is only available for residential occupancies up to 4 stories.' ],
            [ 'q' => 'How much cheaper is NFPA 13R compared to NFPA 13 for apartment buildings?',
              'a' => 'NFPA 13R can reduce fire sprinkler installation costs by 15–25% per unit compared to full NFPA 13 on a comparable building, primarily because attic and floor cavity sprinklers are omitted. For a 50-unit garden-style apartment, that savings can be $40,000–$80,000. Richardson can model both options for your project to show the actual cost difference.' ],
            [ 'q' => 'What is the maximum building height for NFPA 13R in California?',
              'a' => 'NFPA 13R applies to residential buildings up to and including 4 stories above grade. California Building Code also limits NFPA 13R to occupancies classified as R (residential) — R-1 hotels and motels, R-2 apartments, and similar. A 5-story apartment building must use full NFPA 13, which requires complete coverage including all attic and concealed spaces.' ],
        ],
        'high_piled_guide' => [
            [ 'q' => 'What storage height triggers high-piled storage requirements in California?',
              'a' => 'California Fire Code Chapter 32 defines high-piled storage as solid-piled, palletized, rack, bin box, or shelf storage exceeding 12 feet in height. For Group A plastics (the most hazardous commodity class), the threshold drops to 6 feet. Once triggered, the building owner must comply with CFC Chapter 32 requirements including a high-piled storage permit and an approved fire protection plan.' ],
            [ 'q' => 'Do I need ESFR or in-rack sprinklers for my warehouse?',
              'a' => 'ESFR (Early Suppression Fast Response) ceiling sprinklers can protect most palletized and rack storage commodities up to 40–45 feet of ceiling height when the commodity class and rack configuration fall within the K-25 or K-33 ESFR design criteria. In-rack sprinklers are required for high-pile storage that exceeds ESFR capacity — such as very high storage of Group A plastics — or where multiple levels of in-rack heads are needed. Richardson performs the commodity and design analysis to determine the right system.' ],
            [ 'q' => 'What is a commodity classification and why does fire protection require one?',
              'a' => 'A commodity classification is a formal analysis of stored goods based on combustibility, packaging, and configuration, assigning them to NFPA 13 classes (I–IV) or plastic groups (A, B, C). The classification determines the required sprinkler density and system design. Misclassifying stored goods — even inadvertently — can result in an under-designed system that fails to control a fire. Richardson performs commodity classification as part of every warehouse fire protection project.' ],
            [ 'q' => 'Do I need a new fire protection permit if I change my warehouse racking layout?',
              'a' => 'Yes, in most cases. CFC Chapter 32 requires AHJ approval for any change to storage height, commodity type, or rack configuration that affects the fire protection design. You must submit a revised high-piled storage plan showing the new layout and confirm your sprinkler system still meets NFPA 13 for the new storage scenario. Richardson handles revised plan submittals for warehouse reconfigurations throughout Sacramento Valley.' ],
            [ 'q' => 'How long does a high-piled storage fire protection permit take in Sacramento Valley?',
              'a' => 'High-piled storage plan check in Sacramento Valley typically takes 4–8 weeks, with Sacramento City FD and Stockton FD on the longer end for large industrial projects. Submitting a complete package — commodity classification analysis, rack layout drawings, hydraulic calculations, and cut sheets — on the first attempt is the best way to avoid correction cycles and delays.' ],
        ],
        'ca_fire_code_guide' => [
            [ 'q' => 'How often does the California Fire Code change?',
              'a' => 'California adopts a new fire code on a 3-year cycle, synchronized with the International Fire Code publication schedule. The 2025 California Fire Code (effective January 1, 2026) is the current enforced edition. California\'s adoption always lags 1–3 years behind the most recent NFPA editions, so there is often a gap between what NFPA publishes and what California enforces.' ],
            [ 'q' => 'What are the key sprinkler-related changes in the 2025 California Fire Code?',
              'a' => 'The 2025 CFC incorporates the 2022 edition of NFPA 13 by reference, which updates sprinkler coverage requirements for concealed spaces, modifies rack storage design criteria, and introduces new extended coverage sprinkler requirements. The 2025 CFC also expands WUI overlay zones in many Northern California counties and tightens SB 1205 reporting deadlines for commercial building owners.' ],
            [ 'q' => 'Does Sacramento City enforce the 2025 California Fire Code?',
              'a' => 'Yes. Sacramento City FD and most other Sacramento Valley AHJs adopted the 2025 CFC effective January 1, 2026. Some jurisdictions may have local amendments; Sacramento County and Stockton City have historically adopted the statewide CFC without significant local modifications. Richardson monitors AHJ adoption status so your project uses the correct code edition.' ],
            [ 'q' => 'What changed for warehouse fire protection in the 2025 CFC?',
              'a' => 'The 2025 CFC (via NFPA 13-2022) updated rack storage protection criteria for Group A plastics and clarified when ESFR systems can be used as an alternative to in-rack systems. It also introduced new requirements for automated storage and retrieval systems (ASRS) that were not addressed in prior editions. Buildings permitted before January 1, 2026 use the prior edition; new permits must comply with 2025 CFC.' ],
            [ 'q' => 'Can local AHJs amend the California Fire Code?',
              'a' => 'Yes. California Health & Safety Code allows local jurisdictions to adopt amendments to the statewide CFC that are at least as restrictive. Common local amendments include lower occupancy thresholds for sprinkler requirements and additional WUI construction measures. Richardson tracks local amendments for all seven Sacramento Valley AHJs we serve, ensuring every project meets the jurisdiction-specific requirements.' ],
        ],
        'wui_guide' => [
            [ 'q' => 'What is a WUI zone in California and does my property fall in one?',
              'a' => 'WUI stands for Wildland-Urban Interface — areas where structures and other human development meet or intermingle with undeveloped wildland vegetation. California\'s State Responsibility Area (SRA) designates lands where the state bears primary fire protection responsibility; Local Responsibility Area (LRA) Very High Fire Hazard Severity Zones (VHFHSZ) are declared by cities and counties. To find out if your property is in a WUI zone, check Cal Fire\'s online FHSZ viewer or contact your local fire department.' ],
            [ 'q' => 'Does being in a WUI zone require fire sprinklers for new construction?',
              'a' => 'CBC Chapter 7A requires fire-resistance and ignition-resistance measures for new construction in SRA and VHFHSZ zones, but does not by itself mandate fire sprinklers unless local amendments require them. However, many California cities — including areas of Placer and El Dorado Counties in the Sacramento Valley — have adopted local ordinances requiring NFPA 13D sprinklers in new single-family homes in designated WUI areas.' ],
            [ 'q' => 'How do WUI zones affect fire sprinkler system design?',
              'a' => 'In WUI areas, NFPA 13D systems may need to address exterior exposure hazards that are not typical in urban construction, including extended water supply duration (from a larger storage tank) and heads positioned to protect eaves and decks. Some California jurisdictions with WUI overlays require attic sprinklers under CBC Chapter 7A, which are not standard in NFPA 13D systems. Richardson designs WUI-compliant systems for Sacramento Valley foothills projects.' ],
            [ 'q' => 'Does Rocklin or Placer County require fire sprinklers for WUI homes?',
              'a' => 'Placer County has active WUI overlay zones in its unincorporated foothills areas. New construction in State Responsibility Areas (SRA) of Placer County is subject to CBC Chapter 7A ignition-resistant construction, and local amendment may require NFPA 13D sprinklers. Rocklin city limits fall in a Local Responsibility Area; check with Rocklin Fire Department for any VHFHSZ local amendments on your specific project.' ],
            [ 'q' => 'How much do WUI requirements add to NFPA 13D system cost?',
              'a' => 'WUI requirements add approximately 10–25% to a standard NFPA 13D residential system cost, depending on the specific local amendments and the presence of attic or exterior sprinklers. A standard NFPA 13D system for a 2,500 sq ft home in Sacramento runs $4,000–$9,000; WUI-enhanced systems run $5,500–$12,000. Richardson itemizes WUI-specific requirements in every bid so you understand what each line item is for.' ],
        ],
        'permit_guide' => [
            [ 'q' => 'How long does fire sprinkler plan check take at Sacramento City Fire Department?',
              'a' => 'Sacramento City FD (SCFD) typically takes 3–5 weeks for a first-submittal commercial fire sprinkler plan check. Projects with corrections require a re-submittal cycle of 2–3 additional weeks. Over-the-counter same-day review is available for small tenant improvements (under 2,500 sq ft with limited scope). Richardson designs to SCFD\'s standard plan check checklist to pass on the first attempt.' ],
            [ 'q' => 'Can I submit fire sprinkler plans digitally to Sacramento City Fire Department?',
              'a' => 'Yes. SCFD accepts digital plan submittals through the City\'s Accela online portal. All drawings, hydraulic calculations, cut sheet packages, and permit applications are submitted electronically. Richardson uses digital submittal for all Sacramento City projects to speed processing and track plan check status in real time.' ],
            [ 'q' => 'What are the most common fire sprinkler plan check corrections in Sacramento?',
              'a' => 'Common first-round corrections from Sacramento Valley AHJs include: missing or incomplete hydraulic calculation basis of design; flow test report older than 1 year; sprinkler head spacing exceeding coverage limits; missing seismic bracing calculations or details; incorrect occupancy or hazard classification; missing escutcheon and cover plate cut sheets; and incomplete valve schedule. Richardson\'s NICET-certified team produces first-pass-compliant submittals to avoid these delays.' ],
            [ 'q' => 'Do I need a C-16 license to submit fire sprinkler plans in California?',
              'a' => 'Yes. California Business & Professions Code requires a CSLB C-16 (Fire Protection Contractor) license for all fire sprinkler design, installation, and modification. Permit applications must list a licensed C-16 contractor. Additionally, plans must be prepared or reviewed by a CSFM-registered contractor. Richardson holds CSLB C-16 #1053506 and CSFM registration, satisfying both requirements.' ],
            [ 'q' => 'Can Richardson handle the entire fire sprinkler permit process end-to-end?',
              'a' => 'Yes. Richardson is a full design-build contractor. We produce the hydraulic calculations and stamped drawings, compile the complete submittal package, submit to the AHJ, respond to all plan check comments, pull the permit, install the system, and coordinate the final inspection. Building owners and GCs have a single point of contact from design through certificate of completion.' ],
        ],
        'esfr_guide' => [
            [ 'q' => 'What is the minimum ceiling height required for ESFR sprinklers?',
              'a' => 'ESFR systems require a minimum ceiling height of approximately 25 feet (generally measured at the sprinkler deflector) to develop the required suppression pattern. K-25 ESFR heads are designed for rack storage up to 40 feet below the ceiling, and K-33 heads extend that protection to approximately 45 feet of ceiling height. Low-bay warehouses under 25 feet should use a different system design approach.' ],
            [ 'q' => 'When does NFPA 13 require in-rack sprinklers instead of ESFR?',
              'a' => 'In-rack sprinklers are required when commodity class, storage height, or rack configuration exceeds what ESFR ceiling sprinklers can protect. Common scenarios include: Group A plastic storage in high-rise racks above 40 ft; multi-tier open-rack storage that exceeds ESFR K-factor tables; and any configuration where the storage arrangement creates a horizontal barrier that ESFR water cannot penetrate. Richardson reviews your storage design and prescribes the minimum-cost compliant solution.' ],
            [ 'q' => 'How does commodity classification affect the choice between ESFR and in-rack systems?',
              'a' => 'ESFR systems are specifically designed for certain commodity classes and storage configurations. K-25 ESFR heads (the most common) can protect Group A plastics on pallets and standard rack storage up to NFPA 13 table limits. Higher K-factor ESFR heads extend protection to more challenging scenarios. For truly high-hazard commodities — encapsulated Group A plastics, aerosols, or flammable liquids — in-rack sprinklers are typically the only compliant option regardless of ceiling height.' ],
            [ 'q' => 'Can I switch from an in-rack system to ESFR if I raise my warehouse roof?',
              'a' => 'Potentially yes, if the new ceiling height and commodity class fall within ESFR design criteria. However, this requires a new hydraulic calculation, a full NFPA 13 re-design, AHJ permit submittal, and an acceptance test of the new system. Richardson has managed ESFR conversion projects for Sacramento Valley warehouse owners and can evaluate the technical and cost feasibility of switching your system.' ],
            [ 'q' => 'How much does ESFR sprinkler installation cost in California?',
              'a' => 'ESFR installations in California warehouses typically run $2.50–$4.50 per square foot, compared to $1.80–$3.50 for standard wet-pipe systems in the same space. The premium reflects larger pipe sizes (driven by high flow demands), specialized K-25 or K-33 heads, and more robust seismic bracing. In-rack systems add $0.80–$2.00 per square foot on top of the ceiling system. Richardson provides itemized ESFR bids within 48 hours of receiving your plans.' ],
        ],
        'locations_hub' => [
            [ 'q' => 'What cities does Richardson Fire Protection serve?',
              'a' => 'Richardson Fire Protection serves the greater Sacramento Valley, including Sacramento, Elk Grove, Roseville, Rocklin, Stockton, Fairfield, Yuba City, Davis, Folsom, Rancho Cordova, Citrus Heights, West Sacramento, Woodland, Auburn, and Lincoln. We cover all seven AHJ jurisdictions in our service area for new construction, tenant improvements, inspection, and emergency repair.' ],
            [ 'q' => 'Does Richardson serve both Sacramento City and Sacramento County?',
              'a' => 'Yes. Richardson works under both Sacramento City Fire Department (SCFD) jurisdiction for projects within city limits, and Sacramento County Fire for unincorporated county areas. Each AHJ has its own plan check process and permit fees. Richardson\'s team is experienced with both jurisdictions and handles submittal and AHJ coordination for projects in either area.' ],
            [ 'q' => 'Can Richardson coordinate permits with multiple AHJs on the same project or portfolio?',
              'a' => 'Yes. Richardson regularly manages projects for clients with buildings in multiple Sacramento Valley cities — each with its own AHJ. We maintain relationships with plan check staff at all seven primary AHJs in our service area, submit to each jurisdiction in the correct format, and track permit status across multiple active submittals simultaneously.' ],
            [ 'q' => 'How far does Richardson travel for fire sprinkler projects?',
              'a' => 'Our primary service area is the greater Sacramento Valley — roughly a 60-mile radius from Antelope, CA. We regularly serve Sacramento, Stockton, Roseville, Rocklin, Fairfield, Yuba City, and Davis. For larger projects, we also work in the San Francisco Bay Area, Modesto, and other Northern California locations. Call (916) 849-6441 to discuss your project location.' ],
        ],
        'about' => [
            [ 'q' => 'Who is Richardson Fire Protection?',
              'a' => 'Richardson Fire Protection Inc. is a family-owned fire sprinkler contractor based in Antelope, CA, serving developers, general contractors, and building owners throughout the Sacramento Valley. Founded in 2023 by Chris Richardson, we hold CSLB C-16 License #1053506, CSFM contractor registration, and NICET Level II certification. We specialize in NFPA 13 design-build, inspection, and 24/7 emergency repair.' ],
            [ 'q' => 'Is Richardson Fire Protection licensed and insured in California?',
              'a' => 'Yes. Richardson holds CSLB C-16 License #1053506, the state-required license for all fire sprinkler work in California. We are registered with the California State Fire Marshal (CSFM), carry NICET-certified designers on staff, and maintain general liability, workers\' compensation, umbrella, and commercial auto coverage. License status can be verified at cslb.ca.gov.' ],
            [ 'q' => 'How is Richardson different from other fire sprinkler contractors?',
              'a' => 'Richardson is a full design-build contractor — we produce the hydraulic calculations and stamped drawings, pull the permit, install the system, and hand you the certificate of occupancy. We handle design, AHJ coordination, installation, and inspection in-house, which is why GCs and developers get cleaner submittals, faster AHJ approvals, and fewer CO delays.' ],
            [ 'q' => 'How quickly does Richardson respond to emergency calls?',
              'a' => 'Richardson responds to emergency fire sprinkler calls 24 hours a day, 7 days a week, 365 days a year. For emergencies — flowing heads, burst pipes, system failures — we target on-site response within 1–2 hours in the Sacramento area. For non-emergency service calls, we schedule same-day or next-business-day response depending on your location.' ],
        ],
        'licenses' => [
            [ 'q' => 'What is a CSLB C-16 fire protection contractor license?',
              'a' => 'A C-16 Fire Protection Contractor license, issued by the California Contractors State License Board (CSLB), is the state-required license for all fire sprinkler system work in California — design, installation, modification, inspection, and repair. Only a licensed C-16 contractor may submit for fire sprinkler permits or perform fire protection work in California. Richardson holds C-16 License #1053506.' ],
            [ 'q' => 'What is NICET certification and why does it matter for fire sprinkler design?',
              'a' => 'NICET (National Institute for Certification in Engineering Technologies) certifies fire protection engineering technicians at four levels. NICET Level II certifies the ability to independently design fire sprinkler systems using hydraulic calculations. Many California AHJs require NICET-stamped hydraulic calculations as part of a plan check submittal. Richardson\'s design staff holds NICET Level II certification.' ],
            [ 'q' => 'What does CSFM contractor registration mean?',
              'a' => 'The California State Fire Marshal (CSFM) maintains a registration system for fire protection contractors that is separate from, and in addition to, the CSLB C-16 license. CSFM registration is required for California SB 1205 inspection certification and for work on state-regulated facilities. Richardson holds active CSFM contractor registration.' ],
            [ 'q' => 'Can Richardson provide certificates of insurance?',
              'a' => 'Yes. Richardson Fire Protection carries general liability, workers\' compensation, umbrella liability, and commercial auto insurance. Certificates of insurance naming a GC or owner as additional insured can be provided within 24 hours of request. Contact us at Chris@Richardsonfirepro.com.' ],
        ],

        'ti_guide' => [
            [ 'q' => 'Does a California tenant improvement always require fire sprinkler modifications?',
              'a' => 'Not always. If the TI does not change the occupancy classification, add floor area, or relocate ceiling elements that affect sprinkler coverage, existing heads may remain. However, any new walls, dropped ceilings, or partitions that obstruct head coverage require head relocation or addition. California AHJs also trigger full upgrades on change-of-occupancy from low to higher hazard.' ],
            [ 'q' => 'Who is required to perform fire sprinkler work in a California TI?',
              'a' => 'California requires a CSLB C-16 licensed fire protection contractor for all fire sprinkler installation, modification, and repair — including TI head relocations. Property owners and GCs cannot self-perform this work. Richardson holds C-16 License #1053506 and handles TI scopes of all sizes.' ],
            [ 'q' => 'How long does it take to get a fire sprinkler TI permit in Sacramento?',
              'a' => 'Sacramento City Fire Department typically reviews commercial TI sprinkler submittals in 4–8 weeks for first review, depending on project complexity and current workload. First-pass completeness significantly reduces correction cycles. Richardson submits complete, coordinated packages to minimize delays.' ],
            [ 'q' => 'Can fire sprinkler TI work be done in an occupied building?',
              'a' => 'Yes, with proper planning. An impairment management plan must be filed with the AHJ before any system shutoff. Fire watch procedures are required during impairments. Richardson coordinates with property management and tenants, and schedules off-hours work when required to minimize disruption.' ],
            [ 'q' => 'How much does fire sprinkler TI work cost?',
              'a' => 'Simple head relocations run $150–$400 per head including labor and materials. A partial rezone in a commercial suite typically costs $3,000–$12,000. Full floor retrofits in existing buildings with minimal access range from $5–$9 per square foot. Contact Richardson at (916) 849-6441 for a project-specific estimate.' ],
        ],

        'wet_dry_pipe_guide' => [
            [ 'q' => 'When is a dry-pipe fire sprinkler system required in California?',
              'a' => 'NFPA 13 Section 7.2 requires dry-pipe or other freeze-protection alternatives in areas subject to freezing. In California, this applies to unheated loading docks, parking structures, cold storage rooms, refrigerated warehouses, and exterior covered walkways. Even in Sacramento\'s mild climate, areas exposed to temperatures below 40°F require dry-pipe or antifreeze systems.' ],
            [ 'q' => 'Is a dry-pipe system more expensive than a wet-pipe system?',
              'a' => 'Yes. Dry-pipe systems typically cost 20–35% more than a comparable wet-pipe system due to the dry-pipe valve, air compressor, nitrogen supervision equipment, and additional testing requirements. Annual NFPA 25 maintenance also costs more because dry-pipe systems require annual trip tests that wet-pipe systems do not.' ],
            [ 'q' => 'How long does it take for water to reach a dry-pipe sprinkler head after activation?',
              'a' => 'NFPA 13 Section 7.2.3.2 requires that water reach the hydraulically most remote sprinkler within 60 seconds of head activation. This delay is why dry-pipe systems are not permitted in high-hazard occupancies where fast suppression is critical. Accelerators and exhausters can be added to reduce delivery time.' ],
            [ 'q' => 'Can I use antifreeze instead of a dry-pipe system?',
              'a' => 'Yes, in limited applications. NFPA 13 permits listed antifreeze solutions in small isolated areas (typically not exceeding 40 gallons). However, antifreeze systems require annual concentration testing and maintenance, and the glycerin-based solutions now required by NFPA are less effective than older propylene glycol formulas. For larger freeze-exposed areas, dry-pipe is usually preferred.' ],
            [ 'q' => 'What maintenance does a dry-pipe system require?',
              'a' => 'Under NFPA 25, dry-pipe systems require quarterly air pressure checks, annual full trip tests (which discharge water into the system and require draining), and annual internal valve inspection. The 5-year internal pipe inspection is especially important for dry-pipe systems because oxygen introduced during trip tests accelerates internal corrosion.' ],
        ],

        'restaurant_guide' => [
            [ 'q' => 'Is a restaurant kitchen classified as ordinary hazard for fire sprinkler design?',
              'a' => 'Commercial restaurant kitchens are typically classified as Ordinary Hazard Group 1 or 2 under NFPA 13, depending on the type and quantity of cooking equipment. Dining areas are classified as Light Hazard. The higher hazard classification in the kitchen requires a higher design density — typically 0.15 or 0.20 GPM/sq ft over 1,500 sq ft — and affects pipe sizing and head spacing.' ],
            [ 'q' => 'Do fire sprinklers replace the ANSUL hood suppression system in a restaurant?',
              'a' => 'No. NFPA 13 does not require sprinklers inside Type I commercial kitchen hoods in lieu of a listed kitchen hood suppression system (ANSUL or equivalent). Both are required: the hood suppression system handles grease fires at the cooking equipment, while the NFPA 13 sprinkler system protects the building. These systems must be coordinated but are separate requirements.' ],
            [ 'q' => 'Does a California restaurant TI require fire sprinklers?',
              'a' => 'Yes if the occupancy classification changes to A-2 (Assembly — restaurants) in a building that previously lacked sprinklers, or if the existing sprinkler system must be modified to maintain coverage around new walls or ceilings. All new A-2 occupancies over 300 sq ft in California require fire sprinklers. Verify with the local AHJ as requirements vary.' ],
            [ 'q' => 'What type of sprinkler head is required above commercial cooking equipment?',
              'a' => 'Standard-temperature sprinkler heads (135–170°F) are not permitted directly above commercial cooking equipment because ambient temperatures near cooking surfaces can cause premature activation. NFPA 13 Section 8.3 requires high-temperature rated heads (212°F or higher) above cooking appliances. The installer must verify the ceiling temperature in the cooking zone before specifying head ratings.' ],
            [ 'q' => 'How long does it take to get a fire sprinkler permit for a restaurant TI in Sacramento?',
              'a' => 'Sacramento City Fire Department typically reviews restaurant TI sprinkler submittals in 4–8 weeks. Restaurant submittals often require additional documentation — including the Type I hood layout from the mechanical contractor and the ANSUL system specification — which Richardson coordinates as part of the permit package. We return complete bids within 24–48 hours of receiving your plans.' ],
        ],

        'mixed_use_guide' => [
            [ 'q' => 'Does a mixed-use building in California need NFPA 13 or NFPA 13R?',
              'a' => 'Most mixed-use buildings require both. NFPA 13R applies to the residential portions of buildings up to 4 stories. NFPA 13 is required for the commercial/retail portions and for all portions of buildings over 4 stories. When both standards apply, the system is typically designed with NFPA 13 throughout for simplicity, or separate zoned systems for each occupancy type per AHJ direction.' ],
            [ 'q' => 'At what height does a California mixed-use building become a high-rise?',
              'a' => 'California defines a high-rise as a building with an occupied floor more than 55 feet above the lowest fire department vehicle access level (CBC Section 403). Once that threshold is crossed, NFPA 13 is required throughout, a Class I dry standpipe is added, a voice alarm system replaces standard bells, and elevator lobby pressurization is required. Many 5–6 story mixed-use buildings in Sacramento hit this threshold unexpectedly.' ],
            [ 'q' => 'Can a mixed-use building use a single fire sprinkler system for all floors?',
              'a' => 'It depends on the AHJ and building configuration. Some allow a single NFPA 13 system throughout. Others require separate sprinkler zones or systems for the commercial and residential portions, with independent risers, control valves, and flow switches. Sacramento City Fire Department guidance on this varies by project; Richardson coordinates directly with SCFD Fire Prevention during design.' ],
            [ 'q' => 'What is a podium-style mixed-use building and how does it affect fire protection design?',
              'a' => 'A podium building has a concrete or steel ground-floor commercial level (the podium) with wood-frame residential construction above. The fire protection design differs between levels: the commercial podium typically requires a higher hazard classification and heavier pipe sizing, while the residential levels above may qualify for NFPA 13R. The fire service connection, main riser, and isolation valves are usually located in the podium.' ],
            [ 'q' => 'When should I engage a fire sprinkler contractor for a Sacramento mixed-use project?',
              'a' => 'During design development (DD phase), no later than 60% construction documents. Mixed-use buildings have complex coordination requirements — ceiling heights, pipe shaft locations, and penetrations through the Type IA podium slab all need to be resolved before structural drawings are finalized. Late engagement is the leading cause of costly change orders on mixed-use projects. Richardson provides pre-construction coordination at no additional cost for committed projects.' ],
        ],

        'nfpa13d_guide' => [
            [ 'q' => 'Is a fire sprinkler system required in all new California homes?',
              'a' => 'Yes. California Health and Safety Code Section 13113.7 requires fire sprinkler systems in all new one- and two-family dwellings and townhouses statewide, effective January 1, 2011. This is a statewide mandate — no local jurisdiction can opt out. The applicable standard for most single-family homes is NFPA 13D.' ],
            [ 'q' => 'What areas of a home are exempt from NFPA 13D sprinkler coverage?',
              'a' => 'NFPA 13D does not require sprinklers in bathrooms of 55 square feet or less, closets of 24 square feet or less, garages, attics, crawlspaces, or exterior porches. These exemptions reduce cost compared to commercial NFPA 13 systems, but the AHJ may require sprinklers in areas where they are technically exempt if there is a specific fire safety concern.' ],
            [ 'q' => 'Can an NFPA 13D system share the home\'s domestic water supply?',
              'a' => 'Yes, in most cases. NFPA 13D only requires sufficient flow for two heads simultaneously for 10 minutes. A standard 3/4-inch or 1-inch domestic water meter typically provides adequate flow if the pressure is sufficient at the most remote head. Richardson assesses the available water supply and meter size as part of every new construction scope. A dedicated fire service line may be required by the water district regardless of NFPA demand.' ],
            [ 'q' => 'Who can install residential fire sprinklers in California?',
              'a' => 'Even for NFPA 13D residential systems, California requires a CSLB C-16 licensed fire protection contractor. Plumbers, general contractors, and homeowners may not install fire sprinkler systems — not even when the system ties into the domestic water supply. This is a common misunderstanding that has led to enforcement action by California AHJs.' ],
            [ 'q' => 'How much does NFPA 13D residential sprinkler installation cost?',
              'a' => 'For new single-family construction in Sacramento Valley, NFPA 13D systems typically cost $1.50–$3.50 per square foot depending on home size, layout complexity, and water supply configuration. A 2,000 sq ft home generally runs $4,000–$9,000 installed. Custom homes with complex floor plans, tankless water heaters (which affect demand calculations), or low water pressure cost more. Call (916) 849-6441 for a project-specific estimate.' ],
        ],

        'inspection_cost_guide' => [
            [ 'q' => 'How much does an annual fire sprinkler inspection cost in California?',
              'a' => 'Annual NFPA 25 inspection costs range from $250–$500 for small commercial buildings under 5,000 sq ft to $2,500–$5,000+ for large industrial facilities. The primary cost driver is head count, not square footage. Buildings with dry-pipe systems, fire pumps, or multiple risers cost more due to additional testing procedures. Richardson provides flat-rate inspection contracts with no surprise line items.' ],
            [ 'q' => 'What is included in a standard NFPA 25 annual inspection?',
              'a' => 'A complete annual NFPA 25 inspection includes visual inspection of all sprinkler heads, pipes, hangers, control valves, alarm devices, and fire department connections; gauge testing; control valve position verification; written deficiency report with photographs; corrective action priority list; and SB 1205 certification for CSFM submission. Some vendors charge separately for the written report or SB 1205 certification — these should always be included.' ],
            [ 'q' => 'What is the 5-year internal fire sprinkler inspection and what does it cost?',
              'a' => 'NFPA 25 Chapter 14 requires an obstruction investigation every 5 years — a physical inspection of internal pipe condition for corrosion, scale, MIC (microbiologically influenced corrosion), and organic growth. A contractor opens representative pipe sections or uses borescope inspection. Cost ranges from $800–$2,500 for most commercial systems. This inspection is frequently skipped by under-qualified vendors and is where the most serious system integrity problems are found.' ],
            [ 'q' => 'Does California SB 1205 require a written inspection report?',
              'a' => 'Yes. SB 1205 requires a written inspection report with the inspector\'s name, C-16 license number, CSFM registration number, inspection date, deficiencies found, and corrective action recommendations. This report must be submitted to the CSFM database and provided to the building owner. Verbal-only inspections or one-page sign-off sheets do not comply with SB 1205.' ],
            [ 'q' => 'How do I know if my fire sprinkler inspector is properly licensed in California?',
              'a' => 'Verify CSLB C-16 license status at cslb.ca.gov and CSFM contractor registration at osfm.fire.ca.gov. Both are required under SB 1205. NICET certification is a separate credential indicating specialized training but is not independently required by California law. Any inspector who cannot provide both a current C-16 license number and CSFM registration number is operating illegally in California.' ],
        ],

        'coordination_guide' => [
            [ 'q' => 'When should a GC hire the fire sprinkler sub on a commercial project?',
              'a' => 'During design development — no later than 60% construction documents. The fire sprinkler design must be coordinated with ceiling heights, structural penetrations, pipe shafts, and MEP routing before those elements are finalized. Bringing in the fire sprinkler sub after permit submittal is the single leading cause of fire sprinkler-related change orders and schedule delays on commercial projects.' ],
            [ 'q' => 'How long does Sacramento City Fire Department take to review a fire sprinkler submittal?',
              'a' => 'Richardson\'s experience with SCFD Fire Prevention shows commercial plan review typically takes 4–6 weeks for first review. Correction cycles add 2–4 weeks per round. Projects submitted with incomplete packages — missing hydraulic calculations, unstamped drawings, or incomplete occupancy analysis — routinely run 10–14 weeks total. Richardson returns complete, well-organized submittals on first attempt to protect your critical path.' ],
            [ 'q' => 'What information does the fire sprinkler sub need to start design?',
              'a' => 'At minimum: architectural drawings at 50% SD or later (for occupancy classifications, building height, square footage, and ceiling heights), structural drawings for penetration coordination, MEP drawings for routing conflicts, the AHJ pre-application meeting notes if any, and the project schedule. The earlier the sub receives plans, the more economical the design — late changes to occupancy or ceiling height can require complete hydraulic redesign.' ],
            [ 'q' => 'What is a rough-in inspection and when does it occur?',
              'a' => 'A rough-in inspection is conducted by the AHJ after all sprinkler piping and heads are installed but before the ceiling is closed. The inspector verifies pipe sizing, head spacing, hanger locations, and seismic bracing before the work is concealed. No ceiling close-in can occur until the rough-in inspection is passed and signed off. Missing this inspection requires opening finished ceilings, which is costly and time-consuming.' ],
            [ 'q' => 'What is a hydrostatic test and is it required in California?',
              'a' => 'Yes. NFPA 13 Section 24.2 requires a hydrostatic test at 200 psi for 2 hours (or 50 psi above the maximum system working pressure) before system acceptance. This test verifies that all pipe joints are leak-free. It is witnessed by the AHJ as part of the final inspection. Richardson schedules the hydro test with the AHJ in advance to prevent last-minute delays to certificate of occupancy.' ],
        ],

        'pre_action_guide' => [
            [ 'q' => 'What is the difference between a pre-action system and a dry-pipe system?',
              'a' => 'Both use pressurized air to keep pipes dry until a head activates. The key difference: a dry-pipe system releases water when any sprinkler head fuses (one trigger). A pre-action system requires TWO independent events — a detection device (smoke or heat sensor) AND a sprinkler head activation — before water is released. This two-step activation prevents accidental water discharge in sensitive environments.' ],
            [ 'q' => 'When is a double-interlock pre-action system specified?',
              'a' => 'Double-interlock pre-action systems are specified where accidental water discharge would cause catastrophic damage — data centers, server rooms, museums, archival libraries, and telecommunications facilities. Both a detection device AND a sprinkler head must activate before the pre-action valve opens. This provides maximum protection against accidental discharge but results in the slowest water delivery of any sprinkler system type.' ],
            [ 'q' => 'Is a pre-action system required in California data centers?',
              'a' => 'California code does not specifically require pre-action systems in data centers — NFPA 13 wet-pipe systems are code-compliant. However, most data center operators, insurance carriers, and facility managers specify pre-action (or FM200/clean agent suppression in IT rooms) due to the value of equipment at risk. The system type is typically an owner/insurer specification requirement rather than a code mandate.' ],
            [ 'q' => 'How much more does a pre-action system cost than a standard wet-pipe system?',
              'a' => 'Single-interlock pre-action systems run 40–60% more than a comparable wet-pipe system. Double-interlock systems run 60–90% more, primarily due to the detection panel, supervisory wiring, pre-action valve assembly, and integration with the fire alarm system. Annual NFPA 25 testing for pre-action systems also costs more than wet-pipe testing because of the additional components.' ],
            [ 'q' => 'Can Richardson design and install pre-action fire sprinkler systems?',
              'a' => 'Yes. Richardson Fire Protection designs and installs single- and double-interlock pre-action systems for data centers, cold storage, and other sensitive environments across Sacramento Valley. Our team holds CSLB C-16 License #1053506 and coordinates with the fire alarm contractor to integrate the detection panel with the pre-action valve. Call (916) 849-6441 to discuss your project.' ],
        ],

        'backflow_guide' => [
            [ 'q' => 'Is a backflow preventer required on every fire sprinkler system in California?',
              'a' => 'Yes. California local water districts require a backflow prevention assembly on every fire protection connection to protect the potable water supply from contamination. Most Sacramento-area water districts require a reduced pressure zone (RPZ) assembly — the highest protection level — for fire system connections. Failure to install or maintain the backflow device can result in service shutoff by the water district.' ],
            [ 'q' => 'How often does a fire sprinkler backflow preventer need to be tested in California?',
              'a' => 'Annual testing is required by California Health and Safety Code and local water district rules. The test must be performed by a certified cross-connection control specialist and results submitted to the water district. NFPA 25 also requires annual inspection of the backflow assembly as part of the sprinkler system ITM. Richardson handles backflow testing as part of annual inspection contracts.' ],
            [ 'q' => 'What is an RPZ backflow preventer and why is it required for fire systems?',
              'a' => 'An RPZ (Reduced Pressure Zone) assembly is the highest-rated backflow prevention device. It uses two independent check valves separated by a reduced-pressure zone, plus a relief valve that discharges to the atmosphere if either check valve fails. RPZ devices are required for fire systems because the sprinkler piping contains non-potable water (corrosion inhibitors, nitrogen, and potentially antifreeze) that must never reach the potable supply.' ],
            [ 'q' => 'What happens if my backflow preventer fails its annual test?',
              'a' => 'A failed test must be reported to the water district. The property owner must have the device repaired or replaced and re-tested within the timeframe specified by the district — typically 30 days. During this period, the fire system may need to be monitored more closely. An RPZ relief valve that has been visibly discharging indicates a failed check valve requiring immediate repair — it is not a normal operating condition.' ],
            [ 'q' => 'How much does backflow preventer replacement cost for a fire system?',
              'a' => 'RPZ replacement costs range from $800–$1,800 for a 2-inch device to $4,000–$8,500 for a 6-inch device, including labor. Costs increase if the device is in a difficult access location, if the fire system must be shut down and an impairment managed, or if the water district requires a new test after installation. Richardson handles backflow device repairs, replacements, and annual testing. Call (916) 849-6441 for a quote.' ],
        ],

        'commercial_sprinkler_system' => [
            [ 'q' => 'What is a commercial sprinkler system and how does it work?',
              'a' => 'A commercial sprinkler system is a network of water-filled pipes and heat-activated sprinkler heads installed throughout a commercial building. When a head detects fire (typically at 155°F–165°F), it opens and releases water directly onto the fire while simultaneously triggering the alarm. Only the head(s) in the fire area activate — not every head in the building. NFPA 13 governs the design, spacing, water supply, and pipe sizing requirements for all commercial sprinkler systems in California.' ],
            [ 'q' => 'How much does a commercial sprinkler system cost to install in California?',
              'a' => 'Commercial fire sprinkler installation in the Sacramento Valley runs $2.00–$6.00 per square foot installed, depending on building type and hazard classification. A 10,000 sq ft light-hazard office runs $20,000–$35,000; a restaurant of the same size runs $30,000–$55,000; a high-bay warehouse might run $35,000–$60,000 for an ESFR system. Bay Area projects typically add 15–25% for local labor and permit costs. Call (916) 849-6441 for a project-specific estimate.' ],
            [ 'q' => 'What NFPA standard applies to commercial sprinkler systems?',
              'a' => 'NFPA 13 (Standard for the Installation of Sprinkler Systems) governs commercial sprinkler system design, pipe sizing, hydraulic calculations, water supply requirements, and head spacing for most commercial occupancies. NFPA 13R applies to residential occupancies up to 4 stories. NFPA 25 governs the ongoing inspection, testing, and maintenance of installed systems. The 2022 California Fire Code adopts NFPA 13 by reference with California-specific amendments.' ],
            [ 'q' => 'How long does commercial fire sprinkler installation take?',
              'a' => 'Commercial sprinkler installation typically takes 2–6 weeks of field time for a typical commercial project, following permit approval. Plan check at most Sacramento Valley AHJs runs 3–6 weeks for a first submittal. Total project timeline from contract execution to certificate of occupancy is typically 8–14 weeks. The most common schedule risk is permit approval delays caused by incomplete first submittals — Richardson submits complete packages every time to minimize correction cycles.' ],
            [ 'q' => 'Do commercial sprinkler systems need to be inspected every year?',
              'a' => 'Yes. NFPA 25 requires annual inspection, testing, and maintenance (ITM) of commercial fire sprinkler systems. The inspection includes visual checks of all heads, hangers, and piping; flow testing of each alarm valve; and testing of main drain flow. A written report is required and must be retained on-premises. Most insurance carriers require proof of annual ITM as a condition of coverage.' ],
            [ 'q' => 'Can Richardson do both the sprinkler design and installation?',
              'a' => 'Yes — Richardson is a full design-build contractor. We perform NFPA 13 hydraulic calculations, produce stamped shop drawings through our NICET II certified team, pull the C-16 fire sprinkler permit directly, and install with our licensed field crews. You get one contract, one point of contact, and one team responsible for the entire commercial sprinkler system from permit to certificate of occupancy.' ],
        ],

        'multifamily_sprinkler_system' => [
            [ 'q' => 'Are fire sprinklers required in apartment buildings in California?',
              'a' => 'Yes. California mandates fire sprinkler systems in all new multifamily residential buildings under CFC Section 903.3. The standard depends on building height: NFPA 13D for one- and two-family homes, NFPA 13R for residential buildings up to four stories, and NFPA 13 for mid-rise and high-rise buildings and all mixed-use structures. Retrofit requirements apply to substantially renovated buildings in many Sacramento-area jurisdictions.' ],
            [ 'q' => 'What is the difference between NFPA 13 and NFPA 13R for apartments?',
              'a' => 'NFPA 13R is designed specifically for residential buildings up to four stories. It allows coverage omissions in attics, crawl spaces, and exterior balconies in many configurations, and uses residential-pattern sprinkler heads optimized for residential activation characteristics. NFPA 13 is the full commercial standard, requires coverage in virtually all areas, and is mandatory for buildings over four stories, mixed-use structures, and any building the AHJ determines needs full protection. NFPA 13 typically costs 20–40% more per unit than NFPA 13R.' ],
            [ 'q' => 'How much does a fire sprinkler system cost for an apartment building?',
              'a' => 'New construction costs typically range from $4,000–$9,500 per unit for NFPA 13R garden-style apartments and $7,000–$18,000 per unit for mid-rise and high-rise buildings under NFPA 13. On a per-square-foot basis, expect $3.00–$7.50 depending on system complexity. Retrofit projects in occupied buildings cost 20–40% more due to access constraints and sequencing requirements. Call (916) 849-6441 for a project-specific estimate.' ],
            [ 'q' => 'Can fire sprinklers be installed in an occupied apartment building?',
              'a' => 'Yes, with proper planning. Richardson has extensive experience with occupied-building installations for apartment retrofits. We work with property managers to sequence installations by unit or floor, minimize water-off impairment windows to under 4 hours per affected area, and coordinate around tenant schedules. Impairment notifications to the AHJ, insurance carrier, and tenants are managed by Richardson per NFPA 25 and local fire code requirements.' ],
            [ 'q' => 'Do I need a fire pump for my multifamily fire sprinkler system?',
              'a' => 'Whether a fire pump is required depends on the building\'s water supply pressure and the hydraulic demand of the sprinkler system. For low-rise projects with good municipal supply, a pump is often not required. For mid-rise and high-rise buildings, and for projects with inadequate street pressure, a fire pump is typically required. Richardson performs water supply analysis as part of the design process and will advise on fire pump requirements early in the project.' ],
            [ 'q' => 'What is the NFPA 25 inspection requirement for apartment buildings?',
              'a' => 'NFPA 13R and NFPA 13 systems in multifamily buildings are subject to NFPA 25 inspection, testing, and maintenance requirements — the same annual/quarterly/5-year cycle as commercial buildings. The property owner is responsible for ensuring compliance. Richardson provides NFPA 25 annual inspection services for apartment complexes across Northern California.' ],
        ],

        'fire_sprinkler_retrofit' => [
            [ 'q' => 'How much does a fire sprinkler retrofit cost per square foot?',
              'a' => 'Commercial retrofits in vacant buildings typically run $4–$7 per square foot installed; occupied buildings add 20–40% for phasing and tenant coordination. Multifamily NFPA 13R retrofits run $3–$5 per square foot vacant and $4–$7 occupied. These figures include NFPA 13 design, AHJ permit fees, materials, and labor. Contact Richardson at (916) 849-6441 for a site-specific estimate — retrofit costs vary more than new construction due to ceiling access and existing construction variables.' ],
            [ 'q' => 'Can fire sprinklers be installed in an occupied building?',
              'a' => 'Yes. Richardson has extensive experience with occupied-building retrofits for apartment complexes, office buildings, and restaurants. We install one wing, floor, or zone at a time, scheduling water-off impairment windows under four hours per affected area, coordinating advance notice to tenants and the AHJ, and maintaining fire watch procedures per NFPA 25 and local fire code during active impairment periods. Occupied retrofits add cost versus vacant-building work but are routinely completed without displacing residents or closing businesses.' ],
            [ 'q' => 'What triggers a fire sprinkler retrofit requirement in California?',
              'a' => 'The most common triggers are: change of occupancy — converting a building to a higher hazard classification requires a compliant sprinkler system before the new Certificate of Occupancy is issued; substantial renovation exceeding 50% of building value in some jurisdictions; local retroactive ordinances in cities like Sacramento that have mandatory retrofit timelines for specific occupancy types; and insurance carrier requirements, which are increasingly common for commercial properties above certain values. Richardson can identify which triggers apply to your project at a no-cost pre-application review.' ],
            [ 'q' => 'How long does a fire sprinkler retrofit take?',
              'a' => 'Timeline depends on project size and AHJ permit review speed. A commercial TI with head relocations only can run 3–6 weeks from site visit to inspection. A full-floor occupied-building retrofit typically takes 6–14 weeks including permit. A large multifamily retrofit — 100 units, for example — may take 4–8 months of phased installation after permit. Richardson provides detailed project schedules at the proposal stage so you can coordinate lease timing, lender requirements, and Certificate of Occupancy dates.' ],
            [ 'q' => 'Do you need a permit for a fire sprinkler retrofit in California?',
              'a' => 'Yes — all fire sprinkler work in California requires a building and fire permit from the local AHJ. For retrofits, the permit process includes plan check review of the NFPA 13 or 13R hydraulic design, a rough-in inspection during installation, and a final inspection before the system is placed in service. Richardson manages the entire permit process: preparing and submitting stamped drawings and hydraulic calculations, responding to correction comments, scheduling inspections, and obtaining the final signed inspection record.' ],
            [ 'q' => 'What is the difference between a fire sprinkler retrofit and a new installation?',
              'a' => 'The technical code requirements are the same — both must meet NFPA 13 or 13R — but a retrofit installs the system into a finished building. Retrofit requires cutting finished ceilings and walls, routing pipe through congested spaces, patching and painting after installation, and in occupied buildings, managing active impairment periods. These factors make retrofits 30–60% more expensive per square foot than new construction installation. If you are planning a renovation that will trigger the sprinkler requirement, completing the retrofit before finishing other work reduces overall project cost.' ],
        ],

        'repair_service' => [
            [ 'q' => 'How much does fire sprinkler repair cost in Sacramento?',
              'a' => 'Fire sprinkler repair costs depend on the type and extent of the repair. Individual head replacement runs $150–$400 per head including labor and materials. Pipe repair ranges from $500–$2,500 depending on pipe size, access, and length of damaged section. Control valve or alarm valve replacement typically runs $800–$3,000. Emergency after-hours response adds a service call fee. Call (916) 849-6441 for a same-day repair estimate.' ],
            [ 'q' => 'Can I repair a fire sprinkler system myself?',
              'a' => 'No. California law requires that fire sprinkler repair be performed by a CSLB C-16 licensed fire protection contractor. Unlicensed repair can void your system warranty, trigger AHJ violations, and invalidate your property insurance. Any work that modifies or repairs a fire sprinkler system also requires a permit in most jurisdictions. Richardson holds C-16 License #1053506 and pulls all required permits.' ],
            [ 'q' => 'What happens if a fire sprinkler head is leaking?',
              'a' => 'A leaking sprinkler head is a system impairment. NFPA 25 requires that you notify your insurance carrier and local AHJ, implement a fire watch if the impaired area is occupied, and restore the system to service as quickly as possible. Do not attempt to cap or stop the head yourself — call a licensed contractor immediately. Richardson can respond same-day for leaking head repair.' ],
            [ 'q' => 'How do I know if my fire sprinkler system needs repair?',
              'a' => 'Signs that your system needs repair include: visible water staining or dripping near a sprinkler head; rust-colored water at drain points; a supervisory alarm indicating a closed valve; physical damage to heads, pipes, or hangers; and deficiency citations from your most recent NFPA 25 annual inspection. Richardson can perform a system assessment if you are unsure of your system\'s condition.' ],
            [ 'q' => 'Does Richardson repair fire sprinkler systems for all building types?',
              'a' => 'Yes. Richardson repairs NFPA 13 wet pipe, dry pipe, pre-action, and deluge systems for commercial, industrial, warehouse, and multifamily buildings across Sacramento Valley and the Bay Area. We also repair NFPA 13R residential systems in apartment complexes and condominiums.' ],
            [ 'q' => 'How quickly can Richardson respond to a fire sprinkler repair in Sacramento?',
              'a' => 'For emergency impairments — flowing heads, burst mains, or systems completely out of service — we provide 24/7 response with typical on-site arrival within 2–4 hours in Sacramento Valley. For scheduled repairs and inspection deficiency corrections, we typically schedule within 2–5 business days. Call (916) 849-6441 for emergency dispatch.' ],
        ],

        'installation_hub' => [
            [ 'q' => 'How much does fire sprinkler installation cost?',
              'a' => 'Fire sprinkler installation cost in California depends on building type, occupancy hazard classification, and project location. Light-hazard commercial (offices, retail) typically runs $2.00–$4.00 per square foot installed. Restaurants and medical offices run $3.00–$5.50/sq ft. Industrial and warehouse systems run $2.00–$6.00/sq ft depending on whether ESFR heads are required. Multifamily NFPA 13R systems typically run $1.75–$3.50/sq ft. Bay Area projects add 15–25% for labor and permit costs. Call (916) 849-6441 for a project-specific estimate returned in 24–48 hours.' ],
            [ 'q' => 'How long does fire sprinkler installation take?',
              'a' => 'The field installation phase for a typical commercial project runs 2–6 weeks. Total project timeline from contract execution to certificate of occupancy — including design, plan check, and installation — typically runs 8–16 weeks. The longest variable is AHJ plan check: Sacramento City runs 4–6 weeks, Roseville and Rocklin run 3–4 weeks, Bay Area jurisdictions vary from 4–8 weeks. Richardson submits complete packages on the first attempt to avoid correction cycles.' ],
            [ 'q' => 'Do fire sprinkler installation companies need a special license in California?',
              'a' => 'Yes. California requires fire sprinkler installation contractors to hold a CSLB C-16 (Fire Protection) contractor license. The C-16 license covers the design, installation, inspection, and service of fire protection systems — including automatic sprinkler systems, standpipes, halon systems, and fire pumps. Contractors without a C-16 license cannot legally install fire sprinklers in California. Richardson holds CSLB C-16 License #1053506 and is CSFM registered.' ],
            [ 'q' => 'What\'s the difference between new construction and tenant improvement fire sprinkler installation?',
              'a' => 'New construction fire sprinkler installation is installed in coordination with structural framing and rough MEP — underground mains, risers, and distribution piping are designed from scratch and installed before drywall. Tenant improvement (TI) installation modifies an existing system to cover a remodeled space: extending branch lines, relocating heads to match a new reflected ceiling plan, and updating hydraulic calcs to account for the modified layout. TI work in occupied buildings requires careful impairment planning and phased installation.' ],
            [ 'q' => 'Does Richardson handle both the fire sprinkler design and installation?',
              'a' => 'Yes — Richardson is a full design-build fire sprinkler installation company. We perform NFPA 13 hydraulic calculations, produce stamped shop drawings through our NICET II certified team, pull the C-16 fire sprinkler permit directly from the AHJ, and install with our own licensed field crews. You get one contract covering design through certificate of occupancy — no separate engineer, no separate permit expediter, no finger-pointing between design and field.' ],
        ],

        'industrial_sprinkler_system' => [
            [ 'q' => 'What is an industrial fire sprinkler system?',
              'a' => 'An industrial fire sprinkler system is a high-performance automatic fire suppression system designed for warehouses, distribution centers, manufacturing plants, and other high-challenge occupancies. Unlike standard commercial wet-pipe systems, industrial systems are engineered to deliver higher water densities — often 0.30–0.40+ gpm per square foot — and may incorporate ESFR ceiling-only heads, in-rack sprinklers at multiple storage levels, or dry pipe configurations for freeze-prone environments. NFPA 13 Chapter 20 governs high-piled storage fire protection in California.' ],
            [ 'q' => 'When is ESFR required vs. in-rack sprinklers?',
              'a' => 'ESFR (Early Suppression Fast Response) systems are designed for Class I–IV commodities stored at heights up to approximately 40 feet in high-bay buildings with adequate ceiling clearance. When storage involves Group A plastics, rubber tires, aerosols, or other high-challenge commodities — or when rack configuration limits water penetration to the base of the fire — in-rack sprinklers at intermediate storage levels are required in combination with the ceiling system. Richardson performs a commodity analysis on every industrial bid to determine the appropriate system.' ],
            [ 'q' => 'How much does an industrial fire sprinkler system cost in California?',
              'a' => 'Industrial fire sprinkler installation in the Sacramento Valley runs $2.00–$7.00 per square foot installed, depending on hazard classification and system type. A 50,000 sq ft ordinary-hazard warehouse runs $100,000–$175,000; a high-piled storage facility with ESFR ceiling-only protection runs $125,000–$200,000; a facility requiring both ESFR and in-rack systems can run $200,000–$350,000. Bay Area projects add 15–25% for local labor and permit costs. Call (916) 849-6441 for a commodity-based estimate within 24–48 hours.' ],
            [ 'q' => 'What is commodity classification and why does it matter?',
              'a' => 'Commodity classification is the NFPA 13 system for categorizing stored goods by their fire hazard — from Class I (non-combustible goods in wood pallets) through Class IV (materials with significant combustible packaging or plastic content), and special classifications for Group A plastics, aerosols, flammable liquids, and rubber tires. The commodity class determines the required water density, the type of sprinkler system, whether in-rack protection is needed, and the maximum allowable storage height. Richardson performs on-site commodity analysis for every industrial project.' ],
            [ 'q' => 'Can an industrial building use a standard wet pipe sprinkler system?',
              'a' => 'Yes — for ordinary-hazard industrial occupancies like light manufacturing, assembly, and warehouses storing Class I–II commodities at moderate heights, a standard NFPA 13 wet pipe system is appropriate and cost-effective. The key variable is hazard group: once storage exceeds ordinary hazard thresholds, a standard wet pipe system will not provide adequate water density at the base of the fire and an ESFR or in-rack design is required.' ],
            [ 'q' => 'Does Richardson do design and installation for industrial projects?',
              'a' => 'Yes — Richardson is a full design-build contractor for industrial fire sprinkler projects. We perform the commodity and hazard analysis, produce stamped NFPA 13 shop drawings and hydraulic calculations through our NICET II certified team, pull the C-16 fire sprinkler permit directly, and install with our licensed field crews. We serve industrial GCs and owners across Sacramento, the Central Valley, and the Bay Area.' ],
        ],

        'warehouse_sprinkler_system' => [
            [ 'q' => 'What type of fire sprinkler system is required for a warehouse in California?',
              'a' => 'The required warehouse fire sprinkler system depends on your commodity class, storage height, and ceiling height. Standard warehouses storing Class I–II commodities under 25 ft ceilings typically use a conventional ceiling-only wet-pipe system. High-bay warehouses (25–45 ft) storing Class I–III commodities typically use ESFR ceiling systems, which eliminate the need for in-rack sprinklers. Warehouses storing Class IV commodities or Group A/B/C plastics require a combination of ceiling and in-rack sprinklers per NFPA 13 Chapter 20.' ],
            [ 'q' => 'How much does a warehouse fire sprinkler system cost?',
              'a' => 'Warehouse fire sprinkler installation in the Sacramento Valley runs $1.75–$7.00 per square foot installed, depending on system type. A standard 100,000 sq ft ordinary-hazard warehouse runs $175,000–$300,000 for a ceiling-only wet-pipe system. A high-bay ESFR system for the same building runs $250,000–$400,000. High-piled storage with ESFR plus in-rack can run $450,000–$700,000. Freezer warehouses add dry-pipe complexity and typically run $350,000–$600,000. Call (916) 849-6441 for a commodity-specific estimate.' ],
            [ 'q' => 'What is ESFR and when is it required for a warehouse?',
              'a' => 'ESFR stands for Early Suppression Fast Response. ESFR sprinklers deliver a high-flow, high-pressure discharge (K-factor 14 or 25) designed to suppress a fire at the point of origin before it grows. ESFR is typically selected when a warehouse stores Class I–III commodities in rack storage at heights over 20–25 ft. The benefit is eliminating in-rack sprinklers, which reduces installation cost and allows full rack reconfiguration without re-permitting.' ],
            [ 'q' => 'Does high-piled storage require additional sprinklers beyond the ceiling system?',
              'a' => 'It depends on commodity class. Under California Fire Code Section 2301 and NFPA 13 Chapter 20, high-piled storage (storage over 12 ft) triggers a high-piled storage permit and a full fire protection plan. For Class I–III commodities, a properly designed ESFR ceiling system satisfies the high-piled requirement without in-rack sprinklers. For Class IV commodities and plastics, in-rack sprinklers are required at every other tier (or as specified by the NFPA 13 Chapter 20 tables) in addition to ceiling protection.' ],
            [ 'q' => 'Can we reconfigure our warehouse racking after the sprinkler system is installed?',
              'a' => 'If you have an ESFR ceiling-only system, yes — you can reconfigure racks freely within the limits of your approved fire protection plan (commodity class and maximum storage height cannot change without re-analysis). If you have in-rack sprinklers, any rack reconfiguration that moves in-rack heads requires a plan revision and AHJ re-submittal. This is one reason we recommend ESFR over in-rack for Class I–III operations — it preserves full operational flexibility.' ],
            [ 'q' => 'Does Richardson repair and service existing warehouse fire sprinkler systems?',
              'a' => 'Yes. Richardson provides NFPA 25 annual inspection, testing, and maintenance for warehouse fire sprinkler systems of all types — ESFR, in-rack, wet-pipe, and dry-pipe. We also perform repairs on damaged heads, broken pipe, corroded valves, and failed dry-pipe components. For 24/7 emergency sprinkler repairs call (916) 849-6441 for immediate response.' ],
        ],

        'shop_drawings_guide' => [
            [ 'q' => 'What documents are in a fire sprinkler shop drawing submittal package?',
              'a' => 'A complete fire sprinkler submittal package includes: a cover sheet with project information and symbol legend, floor plan(s) showing sprinkler head layout and pipe sizing, reflected ceiling plan coordination, hydraulic calculation sheets, equipment cut sheets (listed heads, valves, and hangers), and an installer qualifications page showing the C-16 license number and NICET certification. Some AHJs require a NFPA 13 code analysis letter as well.' ],
            [ 'q' => 'What does a GC need to review in the fire sprinkler shop drawings?',
              'a' => 'GCs should check that sprinkler head locations do not conflict with the proposed ceiling grid, lighting layout, or HVAC diffusers; that pipe mains shown routing through the building do not conflict with structural members or large ductwork; and that pipe penetrations through rated walls are shown and coordinated. GCs do not need to verify the hydraulics, but should confirm that pipe sizes shown match what is being installed.' ],
            [ 'q' => 'Does California require a NICET stamp on fire sprinkler hydraulic calculations?',
              'a' => 'Some California AHJs require NICET Level II or higher certification on hydraulic calculation submittals — SCFD Fire Prevention and several other Sacramento Valley jurisdictions include this requirement. Even where not mandated, NICET-stamped calculations signal to the plan checker that the submittal is professionally prepared, which can accelerate review. Richardson\'s design staff holds NICET Level II certification.' ],
            [ 'q' => 'What is the most common reason a fire sprinkler submittal gets rejected?',
              'a' => 'The most common correction triggers are: head coverage exceeding NFPA 13 Section 8.5 maximums (15×15 ft for light hazard), inadequate or missing seismic bracing calculations per NFPA 13 Chapter 9 (Sacramento Valley is Seismic Design Category D), and a water supply data sheet based on a flow test more than 1 year old. Richardson submits complete, current packages to avoid correction cycles that add weeks to the schedule.' ],
            [ 'q' => 'How do hydraulic calculations determine whether a fire pump is needed?',
              'a' => 'The hydraulic calculation identifies the system\'s demand: the minimum flow rate (GPM) and pressure (PSI) required at the point of connection to the water supply. This demand is plotted on a water supply curve derived from a fire hydrant flow test. If the demand falls above the available supply curve, the system requires a fire pump to boost pressure. Richardson performs this analysis as part of every new construction design and advises on pump sizing if required.' ],
        ],
    ];

    $rfp_schema_type = $seo['schema_type'] ?? '';
    if ( $rfp_schema_type && isset( $rfp_faq_map[ $rfp_schema_type ] ) ) {
        $rfp_faq_schema = [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => [],
        ];
        foreach ( $rfp_faq_map[ $rfp_schema_type ] as $rfp_item ) {
            $rfp_faq_schema['mainEntity'][] = [
                '@type'          => 'Question',
                'name'           => $rfp_item['q'],
                'acceptedAnswer' => [ '@type' => 'Answer', 'text' => $rfp_item['a'] ],
            ];
        }
        echo "\n<script type=\"application/ld+json\">\n";
        echo wp_json_encode( $rfp_faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT );
        echo "\n</script>\n";
    }
}
