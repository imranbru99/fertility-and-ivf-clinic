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
                'phone' => '(617) 555-0712',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@nestlightfertility.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(617) 555-0712',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'cycles@nestlightfertility.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(617) 555-0712',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nestlight Fertility Clinic',
            'company_phone' => '(617) 555-0712',
            'company_email' => 'hello@nestlightfertility.example',
            'whatsapp' => '16175550712',
            'service_area' => 'Boston, Cambridge, Brookline, Quincy & Metro Massachusetts',
            'tax_rate' => '6.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Fertility Consult', 'sku' => 'IVF-CON', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 350, 'stock_qty' => 999],
            ['name' => 'IVF Cycle Package', 'sku' => 'IVF-CYC', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 12500, 'stock_qty' => 999],
            ['name' => 'IUI Cycle', 'sku' => 'IVF-IUI', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 1450, 'stock_qty' => 999],
            ['name' => 'Egg Freezing Cycle', 'sku' => 'IVF-FRZ', 'category' => 'service', 'unit_cost' => 360, 'unit_price' => 7800, 'stock_qty' => 999],
            ['name' => 'Diagnostic Panel', 'sku' => 'IVF-DX', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 890, 'stock_qty' => 999],
            ['name' => 'Embryo Transfer', 'sku' => 'IVF-ET', 'category' => 'service', 'unit_cost' => 140, 'unit_price' => 3200, 'stock_qty' => 999],
            ['name' => 'Culture Media Lot', 'sku' => 'LAB-MED', 'category' => 'inventory', 'unit_cost' => 180, 'unit_price' => 0, 'stock_qty' => 24],
            ['name' => 'Cryo Storage Unit Month', 'sku' => 'CRY-STO', 'category' => 'inventory', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 120],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Park', 'email' => 'elena.park@example.com', 'phone' => '(617) 555-3301', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02116', 'address' => '200 Boylston St'],
            ['name' => 'Marcus Wei', 'email' => 'marcus@cambridgebio.example', 'phone' => '(617) 555-3310', 'company' => 'Cambridge Bio Wellness', 'city' => 'Cambridge', 'state' => 'MA', 'zip' => '02139', 'address' => '1 Broadway'],
            ['name' => 'Priya Shah', 'email' => 'ops@brooklinefamilies.org', 'phone' => '(617) 555-3399', 'company' => 'Brookline Families Fertility Net', 'city' => 'Brookline', 'state' => 'MA', 'zip' => '02445', 'address' => '333 Washington St'],
            ['name' => 'Jonah Reed', 'email' => 'jonah.reed@example.com', 'phone' => '(617) 555-3188', 'company' => null, 'city' => 'Quincy', 'state' => 'MA', 'zip' => '02169', 'address' => '1300 Hancock St'],
            ['name' => 'Sofia Alvarez', 'email' => 'sofia@bostonhope.example', 'phone' => '(617) 555-3177', 'company' => 'Boston Hope Collective', 'city' => 'Boston', 'state' => 'MA', 'zip' => '02115', 'address' => '75 Francis St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'IVF cycle start — Park', 'service_type' => 'ivf', 'status' => 'scheduled', 'sq_ft' => 180, 'quoted_amount' => 12500],
            ['customer' => 1, 'title' => 'Egg freeze — Cambridge Bio', 'service_type' => 'freeze', 'status' => 'in_progress', 'sq_ft' => 160, 'quoted_amount' => 7800],
            ['customer' => 2, 'title' => 'IUI cycle — Brookline', 'service_type' => 'iui', 'status' => 'quoted', 'sq_ft' => 75, 'quoted_amount' => 1450],
            ['customer' => 3, 'title' => 'Diagnostics — Reed', 'service_type' => 'diagnostics', 'status' => 'completed', 'sq_ft' => 60, 'quoted_amount' => 890, 'final_amount' => 890],
            ['customer' => 4, 'title' => 'Embryo transfer — Alvarez', 'service_type' => 'transfer', 'status' => 'invoiced', 'sq_ft' => 90, 'quoted_amount' => 3200, 'final_amount' => 3200],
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
                    'notes' => 'Seeded demo job for Nestlight ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2) : 0,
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
            ['title' => 'Monitoring — Park'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'monitoring',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(8, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Retrieval block — Cambridge'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'procedure',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Cycle Calendars Beat Spreadsheets',
                'excerpt' => 'Missed monitoring windows derail IVF weeks.',
                'cover' => 'https://images.unsplash.com/photo-1581093588401-fbb62c8f1e95?auto=format&fit=crop&w=1200&q=80',
                'body' => "Nestlight shares stim, trigger, and retrieval on one timeline.",
            ],
            [
                'title' => 'Lab Lots Belong on the Cycle',
                'excerpt' => 'Media surprises stop retrieval mornings.',
                'cover' => 'https://images.unsplash.com/photo-1631217868264-e07e75cd5266?auto=format&fit=crop&w=1200&q=80',
                'body' => "We decrement culture lots against the case file.",
            ],
            [
                'title' => 'Consult Notes Patients Can Re-Read',
                'excerpt' => 'Portals fail when plans live only in memory.',
                'cover' => 'https://images.unsplash.com/photo-1587854693411-b2796e3e3e1b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Next steps attach before checkout.",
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
            ['category' => 'issues', 'title' => 'Monitoring slot overbooked', 'body' => "1. Check cycle calendar conflicts.
2. Open an overflow ultrasound window.
3. Notify the patient portal.
4. Log the change on the cycle."],
            ['category' => 'issues', 'title' => 'Culture media low before retrieval', 'body' => "Transfer from reserve inventory, decrement lots, and escalate vendor reorder same day."],
            ['category' => 'guides', 'title' => 'First Nestlight consult', 'body' => "1. Bring prior labs and imaging.
2. Review pathway options.
3. Confirm insurance and cash estimates.
4. Book monitoring orientation."],
            ['category' => 'guides', 'title' => 'From consult to transfer', 'body' => "Consult.
Diagnostics.
Stim.
Retrieval.
Lab.
Transfer."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients and referring offices.
2. Create cycle jobs.
3. Schedule monitoring and procedures.
4. Track lab inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cycles, lab stock, invoices, scheduling.
Staff: floor-facing status updates."],
            ['category' => 'troubleshoot', 'title' => 'Cryo storage shows zero capacity', 'body' => "Check open freeze jobs holding units. Recount tanks. Close completed cycles."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
    }
}
