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
                'phone' => '(215) 555-0183',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ribbonbatch.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(215) 555-0183',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'warehouse@ribbonbatch.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(215) 555-0183',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ribbonbatch Candy Co',
            'company_phone' => '(215) 555-0183',
            'company_email' => 'hello@ribbonbatch.example',
            'whatsapp' => '12155550183',
            'service_area' => 'Philadelphia, King of Prussia, Cherry Hill, Wilmington & Delaware Valley',
            'tax_rate' => '8.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Hard Candy Case', 'sku' => 'CNDY-HARD', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 72, 'stock_qty' => 80],
            ['name' => 'Gummy Case', 'sku' => 'CNDY-GUM', 'category' => 'supplies', 'unit_cost' => 32, 'unit_price' => 84, 'stock_qty' => 70],
            ['name' => 'Ribbon Sweet Case', 'sku' => 'CNDY-RIB', 'category' => 'supplies', 'unit_cost' => 30, 'unit_price' => 78, 'stock_qty' => 50],
            ['name' => 'Private Label Pack Run', 'sku' => 'CNDY-PL', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 340, 'stock_qty' => 999],
            ['name' => 'Seasonal Run Deposit', 'sku' => 'CNDY-SEA', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 260, 'stock_qty' => 999],
            ['name' => 'Wholesale Carton (mixed)', 'sku' => 'CNDY-WH', 'category' => 'supplies', 'unit_cost' => 55, 'unit_price' => 145, 'stock_qty' => 40],
            ['name' => 'Sugar Lot Kit', 'sku' => 'SUP-SUG', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Color & Acid Kit', 'sku' => 'SUP-COLOR', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Rosa Delgado', 'email' => 'rosa@example.com', 'phone' => '(215) 555-3301', 'company' => null, 'city' => 'Philadelphia', 'state' => 'PA', 'zip' => '19123', 'address' => '400 N Broad St'],
            ['name' => 'Henry Cole', 'email' => 'henry@callowhillmarket.com', 'phone' => '(215) 555-3310', 'company' => 'Callowhill Market', 'city' => 'Philadelphia', 'state' => 'PA', 'zip' => '19123', 'address' => '1100 Spring Garden St'],
            ['name' => 'Sofia Reyes', 'email' => 'ops@kopretail.org', 'phone' => '(215) 555-3399', 'company' => 'King of Prussia Retail Desk', 'city' => 'King of Prussia', 'state' => 'PA', 'zip' => '19406', 'address' => '160 N Gulph Rd'],
            ['name' => 'Owen Grant', 'email' => 'owen.grant@example.com', 'phone' => '(215) 555-3188', 'company' => null, 'city' => 'Cherry Hill', 'state' => 'NJ', 'zip' => '08002', 'address' => '2000 Route 38'],
            ['name' => 'Ava Nguyen', 'email' => 'ava@wilmingtonshops.com', 'phone' => '(215) 555-3177', 'company' => 'Wilmington Shop Partners', 'city' => 'Wilmington', 'state' => 'DE', 'zip' => '19801', 'address' => '100 N Market St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Hard candy case — Delgado gift', 'service_type' => 'hard', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 144],
            ['customer' => 1, 'title' => 'Wholesale cartons — Callowhill Market', 'service_type' => 'wholesale', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 1160],
            ['customer' => 2, 'title' => 'Private label — KOP desk', 'service_type' => 'private', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 340],
            ['customer' => 3, 'title' => 'Gummy run — Grant shop', 'service_type' => 'gummy', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 336, 'final_amount' => 330],
            ['customer' => 4, 'title' => 'Seasonal ribbon — Wilmington', 'service_type' => 'seasonal', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 260, 'final_amount' => 260],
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
                    'notes' => 'Seeded demo job for Ribbonbatch ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.00/100), 2) : 0,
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
            ['title' => 'Warehouse pickup — Delgado'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Wholesale drop — Callowhill Market'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'wholesale',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Cook Logs Belong on Every Hard Candy Batch',
                'excerpt' => 'Temperature is texture.',
                'cover' => 'https://images.unsplash.com/photo-1582058091505-f87a2e55a40f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ribbonbatch records kettle peaks so wholesale cartons taste like the sample.",
            ],
            [
                'title' => 'Seasonal Ribbon Sweets With Real End Dates',
                'excerpt' => 'When the sugar lot ends, the SKU ends.',
                'cover' => 'https://images.unsplash.com/photo-1499195333224-1bdbf4258de7?auto=format&fit=crop&w=1200&q=80',
                'body' => "We close seasonal runs cleanly so retailers are not left with phantom inventory.",
            ],
            [
                'title' => 'Private Label Packs Without Art Chaos',
                'excerpt' => 'Approved files before packaging day.',
                'cover' => 'https://images.unsplash.com/photo-1514517220016-8b5afc0c7a4c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Private label jobs lock artwork and piece counts so cartons match the brief.",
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
            ['category' => 'issues', 'title' => 'Hard candy sticky after packaging', 'body' => "1. Review humidity notes on the batch.
2. Quarantine affected cases.
3. Adjust cooling/pack timing.
4. Update QC on the job."],
            ['category' => 'issues', 'title' => 'Wholesale carton short count', 'body' => "Recount against the order, remake missing units, and never ship under count."],
            ['category' => 'guides', 'title' => 'Onboarding as a wholesale candy retailer', 'body' => "1. Share shelf needs.
2. Pick SKUs.
3. Confirm delivery window.
4. Set reorder cadence."],
            ['category' => 'guides', 'title' => 'From kettle to carton', 'body' => "Cook.
Form.
Cool.
Pack.
Label lot.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a batch/order job.
3. Schedule pickups.
4. Track sugar and color kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: batches, inventory, invoices, scheduling.
Staff: warehouse and production updates."],
            ['category' => 'troubleshoot', 'title' => 'Sugar lot kit shows zero mid-week', 'body' => "Return unused kits on completed batches. Adjust stock after delivery. Check open jobs holding supplies."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
