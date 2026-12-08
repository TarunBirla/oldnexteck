<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ToolkitController;
use App\Http\Controllers\CyberSecurityController;
use App\Http\Controllers\IndustryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminIndustryController;
use App\Http\Controllers\Admin\AdminToolkitController;
use App\Http\Controllers\Admin\AdminAnalyticsController;
use App\Http\Controllers\Admin\AdminSeoController;
use App\Http\Controllers\EngagementController;
use App\Http\Controllers\Admin\AdminEngagementController;
use App\Models\User;
use App\Models\Blog;
use App\Models\Industry;
use App\Models\EngagementSetting;
use App\Models\AssessmentLead;
use App\Models\EngagementEvent;

Route::get('/storage-link', function () {
    try {
        Artisan::call('storage:link');
        return response()->json([
            'status' => 'success',
            'message' => 'The [public/storage] link has been connected to [storage/app/public].'
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

Route::get('/optimize-clear', function () {
    try {
        Artisan::call('optimize:clear');
        $output = Artisan::output();
        return response()->json([
            'status' => 'success',
            'message' => 'Optimization cache cleared successfully!',
            'output' => trim($output)
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

Route::get('/view-clear', function () {
    try {
        Artisan::call('view:clear');
        $output = Artisan::output();
        return response()->json([
            'status' => 'success',
            'message' => 'Compiled views cleared successfully!',
            'output' => trim($output)
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home Page Route
Route::get('/', function () {
    try {
        Industry::ensureTableExists();
        $topIndustries = Industry::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->take(6)
            ->get();
    } catch (\Throwable $e) {
        $topIndustries = collect(Industry::getDefaultCatalog())
            ->take(6)
            ->map(function ($item) {
                $obj = (object) $item;
                $obj->image_url = asset($item['image']);
                return $obj;
            });
    }
    return view('home', compact('topIndustries'));
})->name('home');

Route::get('/home', function () {
    return redirect()->route('home', [], 301);
});

// Landing Page Route
Route::get('/landing', function () {
    return view('landing');
})->name('landing');

// Form Submission Route
Route::post('/submit-strategy-call', [LeadController::class, 'submitStrategyCall'])->name('lead.submit');

// Dedicated Service Landing Pages
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

// Frontend Blog Routes
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');

// Legacy / Broken Industry Slug 301 Redirects
Route::get('/industries/railways-pearlconrail', fn () => redirect()->route('industries.show', 'railways', 301));
Route::get('/industries/rail-engineering', fn () => redirect()->route('industries.show', 'railways', 301));
Route::get('/industries/smart-factory-automation', fn () => redirect()->route('industries.show', 'manufacturing-plants', 301));
Route::get('/industries/financial-services', fn () => redirect()->route('industries.show', 'banking-fintech', 301));
Route::get('/industries/healthcare', fn () => redirect()->route('industries.show', 'lab-medical-equipment', 301));
Route::get('/industries/retail-ecommerce', fn () => redirect()->route('industries.show', 'e-commerce', 301));

// Frontend Industry Routes
Route::get('/industries', [IndustryController::class, 'index'])->name('industries.index');
Route::get('/industries/{slug}', [IndustryController::class, 'show'])->name('industries.show');

// Frontend Cyber Security & System Audit Routes
Route::get('/cyber-security', [CyberSecurityController::class, 'index'])->name('cybersecurity.index');
Route::get('/cybersecurity', function () {
    return redirect()->route('cybersecurity.index', [], 301);
});
Route::post('/cyber-security/audit', [CyberSecurityController::class, 'submitAudit'])->name('cybersecurity.submit');

// Legacy SME Strategy & Tracking Toolkit Routes (301 Redirecting to Cyber Security)
Route::get('/toolkit', function () {
    return redirect()->route('cybersecurity.index', [], 301);
})->name('toolkit.index');
Route::post('/toolkit', [ToolkitController::class, 'store'])->name('toolkit.store');

// Smart Customer Engagement Public Pages & APIs
Route::get('/assessment', [EngagementController::class, 'showAssessmentPage'])->name('assessment.index');
Route::get('/health-check', [EngagementController::class, 'showAssessmentPage'])->name('assessment');
Route::get('/calculator', [EngagementController::class, 'showCalculatorPage'])->name('calculator.index');
Route::get('/privacy-policy', function () {
    return view('pages.privacy-policy');
})->name('privacy-policy');
Route::get('/api/engagement/settings', [EngagementController::class, 'getSettings'])->name('engagement.api.settings');
Route::post('/api/engagement/event', [EngagementController::class, 'trackEvent'])->name('engagement.api.event');
Route::post('/api/engagement/assessment', [EngagementController::class, 'submitAssessment'])->name('engagement.api.assessment');
Route::post('/api/engagement/consultation', [EngagementController::class, 'requestConsultation'])->name('engagement.api.consultation');

// Admin Guest Routes
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin Protected Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Blog Management
    Route::get('/blogs', [AdminBlogController::class, 'index'])->name('blogs.index');
    Route::get('/blogs/create', [AdminBlogController::class, 'create'])->name('blogs.create');
    Route::post('/blogs', [AdminBlogController::class, 'store'])->name('blogs.store');
    Route::get('/blogs/{id}/edit', [AdminBlogController::class, 'edit'])->name('blogs.edit');
    Route::put('/blogs/{id}', [AdminBlogController::class, 'update'])->name('blogs.update');
    Route::delete('/blogs/{id}', [AdminBlogController::class, 'destroy'])->name('blogs.destroy');

    // Industry Management
    Route::get('/industries', [AdminIndustryController::class, 'index'])->name('industries.index');
    Route::get('/industries/create', [AdminIndustryController::class, 'create'])->name('industries.create');
    Route::post('/industries', [AdminIndustryController::class, 'store'])->name('industries.store');
    Route::get('/industries/{id}/edit', [AdminIndustryController::class, 'edit'])->name('industries.edit');
    Route::put('/industries/{id}', [AdminIndustryController::class, 'update'])->name('industries.update');
    Route::delete('/industries/{id}', [AdminIndustryController::class, 'destroy'])->name('industries.destroy');

    // Lead Form Submissions
    Route::get('/leads', [AdminDashboardController::class, 'leads'])->name('leads.index');

    // Smart Customer Engagement (Leads, Analytics, Settings)
    Route::get('/engagement/leads', [AdminEngagementController::class, 'index'])->name('engagement.leads');
    Route::get('/engagement/leads/export', [AdminEngagementController::class, 'exportCsv'])->name('engagement.export');
    Route::get('/engagement/leads/{id}', [AdminEngagementController::class, 'show'])->name('engagement.leads.show');
    Route::put('/engagement/leads/{id}', [AdminEngagementController::class, 'update'])->name('engagement.leads.update');
    Route::delete('/engagement/leads/{id}', [AdminEngagementController::class, 'destroy'])->name('engagement.leads.destroy');
    Route::get('/engagement/settings', [AdminEngagementController::class, 'settings'])->name('engagement.settings');
    Route::put('/engagement/settings', [AdminEngagementController::class, 'updateSettings'])->name('engagement.settings.update');
    Route::get('/engagement/analytics', [AdminEngagementController::class, 'analytics'])->name('engagement.analytics');

    // SME Strategy & Tracking Toolkit Submissions
    Route::get('/toolkits', [AdminToolkitController::class, 'index'])->name('toolkits.index');
    Route::get('/toolkits/{id}', [AdminToolkitController::class, 'show'])->name('toolkits.show');
    Route::put('/toolkits/{id}', [AdminToolkitController::class, 'update'])->name('toolkits.update');
    Route::delete('/toolkits/{id}', [AdminToolkitController::class, 'destroy'])->name('toolkits.destroy');

    // Website Visitor Analytics & IP Tracker
    Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('analytics.index');
    Route::delete('/analytics/{id}', [AdminAnalyticsController::class, 'destroy'])->name('analytics.destroy');

    // SEO Health Dashboard & Metadata Editor
    Route::get('/seo', [AdminSeoController::class, 'index'])->name('seo.index');
    Route::get('/seo/{routeKey}/edit', [AdminSeoController::class, 'edit'])->name('seo.edit');
    Route::put('/seo/{routeKey}', [AdminSeoController::class, 'update'])->name('seo.update');
});

// Dynamic XML Sitemap Route for SEO
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// LLM / AI Search Discovery File (ChatGPT, Perplexity, Claude, Gemini)
Route::get('/llms.txt', function () {
    $path = public_path('llms.txt');
    if (file_exists($path)) {
        return response(file_get_contents($path), 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
    return abort(404);
});

// Temporary Setup Route (hit via browser after server start to setup DB tables & Admin user)
Route::get('/run-migrations', function () {
    try {
        Artisan::call('migrate', ['--force' => true]);
        return response()->json([
            'status'  => 'success',
            'message' => 'Database migration executed successfully!',
            'output'  => Artisan::output()
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Migration failed: ' . $e->getMessage()
        ], 500);
    }
});

Route::get('/setup-admin-blog', function () {
    try {
        // Run migration
        Artisan::call('migrate', ['--force' => true]);

        // Create or update Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@nexteck.co.uk'],
            [
                'name'     => 'Nexteck Admin',
                'password' => Hash::make('nexteck@123'),
            ]
        );

        // Seed or update the 5 high-ranking industry & software blogs with sort_order 1 to 5
        $blogsToSeed = [
            [
                'title'       => 'Spare Parts & OEM Sourcing in Oil, Gas & Petrochemicals: Eliminating Plant Shutdowns',
                'slug'        => 'spare-parts-oem-sourcing-oil-gas-petrochemicals',
                'sort_order'  => 1,
                'is_active'   => true,
                'description' => "Unplanned downtime in upstream drilling rigs, midstream compressor stations, and downstream refineries costs operators thousands of pounds per hour. 

In this comprehensive guide, Nexteck explains how vetted OEM supply relationships, API 6A/6D compliance, and digital predictive inventory workflows eliminate critical spare parts bottlenecks across the UK and international energy sector.

### Key Procurement Topics Covered:
1. Sourcing API 6D pipeline valves, high-pressure actuators, and mechanical seals.
2. Heat exchanger re-tubing bundles and turbomachinery rotor spares.
3. Traceable EN 10204 3.1/3.2 mill test certifications and hazardous ATEX compliance.
4. Integrating IoT and ERP alerts to order long-lead items 90 days before scheduled turnarounds.",
            ],
            [
                'title'       => 'Rotating Equipment & Drilling Consumables: Maximising Uptime in Mining & Industrial Plants',
                'slug'        => 'rotating-equipment-drilling-consumables-mining-industrial-plants',
                'sort_order'  => 2,
                'is_active'   => true,
                'description' => "Demanding site conditions in mining, quarrying, and continuous processing plants put extreme mechanical stress on rotating equipment and consumables. 

Discover how Nexteck sources abrasion-resistant manganese liners, tungsten carbide drill bits, slurry pumps, and bespoke machined components fabricated to exact client engineering drawings and CAD samples.

### Strategic Sourcing Highlights:
- Slurry pumps, gearboxes, and heavy conveyor drive systems for abrasive open-pit environments.
- Bespoke CNC machining from customer drawings when off-the-shelf catalog spares are discontinued.
- Reverse engineering legacy equipment using 3D coordinate measuring machines (CMM).
- Digital re-order thresholds that keep maintenance teams fully stocked without capital bloat.",
            ],
            [
                'title'       => 'UK Railway Rolling Stock & Track Sourcing: The pearlconrail.co.uk Supply Advantage',
                'slug'        => 'railway-rolling-stock-track-sourcing-pearlconrail-advantage',
                'sort_order'  => 3,
                'is_active'   => true,
                'description' => "Railway operations demand flawless safety compliance, EN 45545 fire integrity, and rigorous audit standards. 

In strategic partnership with pearlconrail.co.uk, Nexteck provides UK train operators, rolling stock leasing companies (ROSCOs), and track renewal contractors with direct access to vetted European and global rail component manufacturers.

### Core Rail Engineering Scope:
- Bogie assemblies, wheelsets, solid forged axles, and hydraulic suspension dampers.
- High-performance brake calipers, composite brake pads, and pneumatic compressor spares.
- Track fasteners, rail fishplates, catenary overhead wiring, and signalling hardware.
- Real-time rolling stock condition monitoring and predictive maintenance software.",
            ],
            [
                'title'       => 'Low-Cost Country Sourcing: Bridging India & Asia-Pacific Manufacturing into UK Supply Chains',
                'slug'        => 'low-cost-country-sourcing-india-asia-pacific-manufacturing',
                'sort_order'  => 4,
                'is_active'   => true,
                'description' => "Western SMEs are caught between rising domestic fabrication costs and the logistical risks of overseas procurement. 

Bridging vetted Tier-1 manufacturing capacity across India (Pune, Chennai, Gujarat) and Southeast Asia into the UK delivers 30% to 55% direct cost savings while upholding British engineering tolerances.

### How Nexteck De-Risks Global Procurement:
1. Strict bilateral NDAs, IP protection, and UK-enforceable commercial contracts.
2. Independent on-site factory inspections (Pre-production, In-Process DUPRO, and Final Random PSI).
3. Landed cost calculations including freight, import duties, and port customs clearance.
4. Vendor consolidation: replacing multiple fragmented suppliers with one audited UK bridge.",
            ],
            [
                'title'       => 'Smart Factory & Clean Water Automation: Pumps, Valves, Chemicals & Industry 4.0',
                'slug'        => 'smart-factory-clean-water-automation-pumps-valves-chemicals',
                'sort_order'  => 5,
                'is_active'   => true,
                'description' => "Continuous manufacturing plants, municipal clean water works, and effluent treatment facilities are accelerating the convergence of physical engineering and digital automation. 

Learn how combining high-efficiency pumps, resilient gate valves, REACH-compliant industrial chemicals, and custom SCADA telemetry returns over 10+ hours of operational capacity to plant managers every week.

### Practical Implementation Scope:
- Centrifugal and progressive cavity wastewater pumps with variable frequency drives (VFD).
- Specialty greases, synthetic compressor oils, and industrial solvents from audited formulators.
- PLC automation modules, servo robotics, and automated conveyor lines.
- End-to-end Nexteck SME IT Audit: eliminating manual re-keying and spreadsheet bottlenecks.",
            ],
        ];

        foreach ($blogsToSeed as $bData) {
            Blog::updateOrCreate(
                ['slug' => $bData['slug']],
                $bData
            );
        }

        return response()->json([
            'status'      => 'success',
            'message'     => 'Setup completed successfully!',
            'admin_email' => 'admin@nexteck.co.uk',
            'admin_pass'  => 'nexteck@123',
            'note'        => 'Please change the default password after logging into /admin/login'
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Setup failed: ' . $e->getMessage()
        ], 500);
    }
});

// Live Server Route to Create SME Toolkits Table Directly
Route::get('/setup-toolkit-table', function () {
    try {
        if (!\Illuminate\Support\Facades\Schema::hasTable('sme_toolkits')) {
            \Illuminate\Support\Facades\Schema::create('sme_toolkits', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->string('client_name');
                $table->string('company_name');
                $table->string('client_email');
                $table->string('phone')->nullable();
                $table->json('diagnostic_data')->nullable();
                $table->json('benchmark_data')->nullable();
                $table->json('competitor_data')->nullable();
                $table->json('opportunity_data')->nullable();
                $table->json('sop_data')->nullable();
                $table->json('kpi_data')->nullable();
                $table->string('status')->default('Submitted');
                $table->text('admin_notes')->nullable();
                $table->timestamps();
            });

            return response()->json([
                'status'  => 'success',
                'message' => 'sme_toolkits table created successfully on live server!'
            ]);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'sme_toolkits table already exists!'
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Failed to create sme_toolkits table: ' . $e->getMessage()
        ], 500);
    }
});

// Live Server Route to Create Visitors Analytics Table Directly
Route::get('/setup-analytics-table', function () {
    try {
        \App\Models\Visitor::ensureTableExists();
        return response()->json([
            'status'  => 'success',
            'message' => 'visitors analytics table created/verified successfully on live server!'
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Failed to create visitors table: ' . $e->getMessage()
        ], 500);
    }
});

// Live Server Route to Create Industries Table & Sync Database with Latest Catalog
Route::get('/setup-industries-table', function () {
    try {
        \App\Models\Industry::ensureTableExists();
        $catalog = \App\Models\Industry::getDefaultCatalog();
        $synced = 0;
        foreach ($catalog as $item) {
            $record = \App\Models\Industry::where('slug', $item['slug'])->first();
            if ($record) {
                $record->update([
                    'why_nexteck' => $item['why_nexteck'],
                    'short_desc'  => $item['short_desc'],
                    'tagline'     => $item['tagline'],
                    'title'       => $item['title']
                ]);
                $synced++;
            } else {
                \App\Models\Industry::create($item);
                $synced++;
            }
        }
        Artisan::call('optimize:clear');
        return response()->json([
            'status'  => 'success',
            'message' => "Industries table verified, {$synced} records updated with latest text, and cache cleared!"
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Failed to setup/sync industries table: ' . $e->getMessage()
        ], 500);
    }
});

Route::get('/sync-industries', function () {
    return redirect('/setup-industries-table');
});

// Live Server Route to Create Engagement Tables Directly
Route::get('/setup-engagement-tables', function () {
    try {
        EngagementSetting::ensureTableExists();
        AssessmentLead::ensureTableExists();
        EngagementEvent::ensureTableExists();
        return response()->json([
            'status'  => 'success',
            'message' => 'engagement_settings, assessment_leads, and engagement_events tables created/verified successfully on live server!'
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Failed to setup engagement tables: ' . $e->getMessage()
        ], 500);
    }
});

// Live Server Route to Create/Update SEO Tables & Columns Directly
Route::get('/setup-seo-tables', function () {
    try {
        $actions = [];

        // 1. Create seo_metadata table if missing
        $seoTableExisted = \Illuminate\Support\Facades\Schema::hasTable('seo_metadata');
        \App\Models\SeoMetadata::ensureTableExists();
        $actions['seo_metadata'] = $seoTableExisted ? 'verified (already exists)' : 'created';

        // 2. Add SEO columns to blogs table if missing
        if (\Illuminate\Support\Facades\Schema::hasTable('blogs')) {
            $addedCols = [];
            \Illuminate\Support\Facades\Schema::table('blogs', function (\Illuminate\Database\Schema\Blueprint $table) use (&$addedCols) {
                $cols = [
                    'seo_title'          => fn () => $table->string('seo_title', 255)->nullable(),
                    'meta_description'   => fn () => $table->text('meta_description')->nullable(),
                    'focus_keyword'      => fn () => $table->string('focus_keyword', 255)->nullable(),
                    'secondary_keywords' => fn () => $table->text('secondary_keywords')->nullable(),
                    'featured_image_alt' => fn () => $table->string('featured_image_alt', 255)->nullable(),
                    'author_name'        => fn () => $table->string('author_name', 150)->nullable(),
                    'canonical_url'      => fn () => $table->string('canonical_url', 500)->nullable(),
                ];
                foreach ($cols as $name => $defineCol) {
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('blogs', $name)) {
                        $defineCol();
                        $addedCols[] = $name;
                    }
                }
            });
            $actions['blogs_seo_columns'] = empty($addedCols) ? 'verified (all columns exist)' : ('added: ' . implode(', ', $addedCols));
        } else {
            $actions['blogs_seo_columns'] = 'skipped (blogs table not found)';
        }

        // 3. Ensure industries table exists and Logistics & Supply Chain record is seeded
        \App\Models\Industry::ensureTableExists();
        $logistics = collect(\App\Models\Industry::getDefaultCatalog())->firstWhere('slug', 'logistics-supply-chain');
        if ($logistics && !\App\Models\Industry::where('slug', 'logistics-supply-chain')->exists()) {
            \App\Models\Industry::create($logistics);
            $actions['logistics_industry'] = 'seeded';
        } else {
            $actions['logistics_industry'] = 'verified (already exists)';
        }

        Artisan::call('optimize:clear');

        return response()->json([
            'status'  => 'success',
            'message' => 'SEO tables, blog SEO columns, and industry catalog verified/updated successfully!',
            'details' => $actions,
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Failed to setup SEO tables: ' . $e->getMessage()
        ], 500);
    }
});




