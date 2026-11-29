<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(303) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ironpeakdumpsters.com'],
            [
                'name' => 'Maya Ortega',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@ironpeakdumpsters.com'],
            [
                'name' => 'Jake Brennan',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'IronPeak Dumpster Co.',
            'company_phone' => '(303) 555-0187',
            'company_email' => 'hello@ironpeakdumpsters.com',
            'whatsapp' => '13035550187',
            'service_area' => 'Denver, Aurora, Boulder, Colorado Springs & Front Range',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => '10-Yard Roll-Off Container', 'sku' => 'RO-10YD', 'category' => 'container', 'unit_cost' => 900, 'unit_price' => 325, 'stock_qty' => 18],
            ['name' => '15-Yard Roll-Off Container', 'sku' => 'RO-15YD', 'category' => 'container', 'unit_cost' => 1100, 'unit_price' => 395, 'stock_qty' => 22],
            ['name' => '20-Yard Roll-Off Container', 'sku' => 'RO-20YD', 'category' => 'container', 'unit_cost' => 1300, 'unit_price' => 465, 'stock_qty' => 28],
            ['name' => '30-Yard Roll-Off Container', 'sku' => 'RO-30YD', 'category' => 'container', 'unit_cost' => 1600, 'unit_price' => 575, 'stock_qty' => 14],
            ['name' => '40-Yard Roll-Off Container', 'sku' => 'RO-40YD', 'category' => 'container', 'unit_cost' => 1900, 'unit_price' => 685, 'stock_qty' => 10],
            ['name' => 'Driveway Protection Board Set', 'sku' => 'ACC-BRD-4', 'category' => 'accessory', 'unit_cost' => 42, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Heavy-Duty Tarps (pair)', 'sku' => 'ACC-TRP-2', 'category' => 'accessory', 'unit_cost' => 38, 'unit_price' => 55, 'stock_qty' => 40],
            ['name' => 'Concrete / Dirt Heavy Bin Fee', 'sku' => 'FEE-HVY-1', 'category' => 'fee', 'unit_cost' => 0, 'unit_price' => 125, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Vargas', 'email' => 'elena@example.com', 'phone' => '(303) 555-2201', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '1440 Larimer St'],
            ['name' => 'Tom Whitaker', 'email' => 'tom@frontangehomes.com', 'phone' => '(303) 555-2210', 'company' => 'Front Range Homes LLC', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '980 Havana St'],
            ['name' => 'Priya Shah', 'email' => 'ops@peakviewmultifamily.com', 'phone' => '(720) 555-2299', 'company' => 'Peakview Multifamily', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80301', 'address' => '2100 Pearl St'],
            ['name' => 'Derek Holt', 'email' => 'derek.holt@example.com', 'phone' => '(719) 555-2188', 'company' => null, 'city' => 'Colorado Springs', 'state' => 'CO', 'zip' => '80903', 'address' => '55 Tejon St'],
            ['name' => 'Gina Alvarez', 'email' => 'gina@ridgewaychurch.org', 'phone' => '(303) 555-2177', 'company' => 'Ridgeway Community Church', 'city' => 'Lakewood', 'state' => 'CO', 'zip' => '80226', 'address' => '7400 W Alameda Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Garage + attic cleanout — 15 yd', 'service_type' => 'residential', 'status' => 'scheduled', 'sq_ft' => 15, 'quoted_amount' => 395],
            ['customer' => 1, 'title' => 'Kitchen remodel debris — 20 yd', 'service_type' => 'construction', 'status' => 'in_progress', 'sq_ft' => 20, 'quoted_amount' => 465],
            ['customer' => 2, 'title' => 'Multifamily turnover dumpsters', 'service_type' => 'commercial', 'status' => 'quoted', 'sq_ft' => 30, 'quoted_amount' => 2100],
            ['customer' => 3, 'title' => 'Patio demo concrete bin', 'service_type' => 'concrete', 'status' => 'completed', 'sq_ft' => 10, 'quoted_amount' => 450, 'final_amount' => 475],
            ['customer' => 4, 'title' => 'Church hall renovation haul', 'service_type' => 'cleanout', 'status' => 'invoiced', 'sq_ft' => 20, 'quoted_amount' => 520, 'final_amount' => 510],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo rental for IronPeak ERP. sq_ft stores yard size for dumpster jobs.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.0831, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.0831, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.0831, 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Drop-off — Vargas 15 yd'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Swap — Front Range Homes 20 yd'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'swap',
                'starts_at' => now()->addDays(5)->setTime(13, 0),
                'ends_at' => now()->addDays(5)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Which Dumpster Size Fits a Denver Garage Cleanout?',
                'excerpt' => 'Most garage and attic piles fit a 10–15 yard bin — here is how IronPeak sizes residential cleanouts without overpaying for empty air.',
                'cover' => 'https://images.unsplash.com/photo-1604187351574-c75ca79f5807?auto=format&fit=crop&w=1400&q=80',
                'body' => "Homeowners often default to the biggest dumpster on the price sheet. That can block the driveway, annoy neighbors, and cost more than you need.\n\nIronPeak starts with debris type and volume: boxed clutter and furniture usually fit 10–15 yards; full kitchen tear-outs lean 20. We also check driveway length and HOA rules before the truck rolls.",
            ],
            [
                'title' => 'Concrete Bins vs Mixed Debris on Front Range Jobs',
                'excerpt' => 'Heavy material needs a lower fill line and a different quote — mixing concrete into a household dumpster is a common overage trap.',
                'cover' => 'https://images.unsplash.com/photo-1621905252507-b35492ae9794?auto=format&fit=crop&w=1400&q=80',
                'body' => "Concrete, brick, and dirt are dense. Landfills weigh every load, so a half-full concrete bin can still max out tonnage.\n\nAsk for a dedicated heavy-material container and respect the fill line. Mixed remodel debris belongs in a standard roll-off with a separate plan for concrete chunks.",
            ],
            [
                'title' => 'Permit Tips Before a Street Dumpster Drop in Denver',
                'excerpt' => 'Driveway drops are simplest. Street placement may need city permission — plan ahead so delivery day is not a surprise.',
                'cover' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1400&q=80',
                'body' => "If the only clear zone is the curb, ask IronPeak during quoting whether a Denver or Aurora street permit applies. We flag access gates, low wires, and parked cars so the driver can place boards and leave a safe path for neighbors.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Dumpster overfilled and cannot be tarped', 'body' => "1. Stop loading above the rim.\n2. Remove bulky items until debris is level with the top rail.\n3. Call dispatch for a swap if volume remains high.\n4. Never climb into an unstable load — wait for the driver."],
            ['category' => 'issues', 'title' => 'Unexpected overweight fee on haul', 'body' => "Heavy materials (concrete, dirt, roofing) drive tonnage. Compare ticket weight to included tons on the rental. For future jobs, request a heavy-material bin and keep fill below the marked line."],
            ['category' => 'guides', 'title' => 'How to prepare a driveway for dumpster delivery', 'body' => "Clear cars and toys from the drop zone. Note sprinkler heads and soft landscaping. Unlock gates. Tell us about low wires or steep grades. We bring protection boards for typical residential pours."],
            ['category' => 'guides', 'title' => 'Residential rental timeline from quote to haul', 'body' => "Day 0: Quote size and window.\nDay 1–2: Delivery with boards.\nDays 2–10: Load per guidelines.\nHaul day: Clear path, confirm access, receive invoice in ERP."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Add customers in CRM.\n2. Create a Job/Project with yard size and quote.\n3. Schedule deliveries and swaps.\n4. Convert completed rentals to invoices and record payments.\n5. Use AI Studio for blog drafts and troubleshooting suggestions.\n6. Update company Settings for phone, WhatsApp, and tax rate."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: rentals, inventory, invoices, scheduling.\nStaff: field-facing records and appointment updates.\nAssign roles on the Users resource."],
            ['category' => 'troubleshoot', 'title' => 'Truck cannot access drop site', 'body' => "Confirm gate width, parked cars, and overhead clearance. Reschedule with a clearer window or relocate to an approved street spot with permit. Log the failed attempt on the job notes and notify the customer."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache. The public chatbot and AI Studio will prefer live models when keys are present."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
