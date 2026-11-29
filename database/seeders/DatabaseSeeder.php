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
                'phone' => '(704) 555-0962',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lumaflow.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(704) 555-0962',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@lumaflow.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(704) 555-0962',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'LumaFlow Lymphedema Therapy',
            'company_phone' => '(704) 555-0962',
            'company_email' => 'hello@lumaflow.example',
            'whatsapp' => '17045550962',
            'service_area' => 'Charlotte, Matthews, Concord & Metro Carolina',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Lymphedema Evaluation', 'sku' => 'LF-EVAL', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 205, 'stock_qty' => 999],
            ['name' => 'CDT Session', 'sku' => 'LF-CDT', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 170, 'stock_qty' => 999],
            ['name' => 'Manual Drainage Visit', 'sku' => 'LF-MLD', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 155, 'stock_qty' => 999],
            ['name' => 'Compression Fitting Visit', 'sku' => 'LF-COMP', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Self-Management Coaching', 'sku' => 'LF-SELF', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 130, 'stock_qty' => 999],
            ['name' => 'Compression Wrap Pack', 'sku' => 'LF-WRAP', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 85],
            ['name' => 'Sleeve Measurement Kit', 'sku' => 'LF-MEAS', 'category' => 'supplies', 'unit_cost' => 16, 'unit_price' => 0, 'stock_qty' => 70],
            ['name' => 'Skin Care Support Kit', 'sku' => 'LF-CARE', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 95],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(704) 555-3301', 'company' => null, 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28204', 'address' => '1718 E 4th St'],
            ['name' => 'Jonah Blake', 'email' => 'jonah@matthewssurgery.example', 'phone' => '(704) 555-3310', 'company' => 'Matthews Surgical Partners', 'city' => 'Matthews', 'state' => 'NC', 'zip' => '28105', 'address' => '1500 Matthews Township Pkwy'],
            ['name' => 'Priya Singh', 'email' => 'ops@concordoncology.example', 'phone' => '(704) 555-3399', 'company' => 'Concord Oncology Rehab', 'city' => 'Concord', 'state' => 'NC', 'zip' => '28025', 'address' => '920 Church St N'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(704) 555-3188', 'company' => null, 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28207', 'address' => '2900 Randolph Rd'],
            ['name' => 'Grace Kim', 'email' => 'care@metrocarolinalymph.example', 'phone' => '(704) 555-3177', 'company' => 'Metro Carolina Lymph Network', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28211', 'address' => '4525 Cameron Valley Pkwy'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Lymphedema eval - Ortiz', 'service_type' => 'eval', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 205],
            ['customer' => 1, 'title' => 'CDT plan - Matthews Surgical', 'service_type' => 'cdt', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 2040],
            ['customer' => 2, 'title' => 'Compression fit - Concord Oncology', 'service_type' => 'compression', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 435],
            ['customer' => 3, 'title' => 'Drainage plan - Navarro', 'service_type' => 'drainage', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 1240, 'final_amount' => 1240],
            ['customer' => 4, 'title' => 'Self-care coaching - Metro Carolina', 'service_type' => 'selfcare', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 520, 'final_amount' => 520],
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
                    'notes' => 'Seeded demo job for LumaFlow ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2) : 0,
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
            ['title' => 'Eval - Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'eval',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Garment fit - Concord Oncology'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'compression',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Lymphedema Care Needs Real Garment Tracking',
                'excerpt' => 'Fit and wear schedules matter as much as the visit.',
                'cover' => 'https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?auto=format&fit=crop&w=1200&q=80',
                'body' => "LumaFlow keeps garment notes, tolerance, and plan updates on one care board.",
            ],
            [
                'title' => 'Complete Decongestive Therapy Works Better With Checkpoints',
                'excerpt' => 'Patients need visible progress, not guesswork.',
                'cover' => 'https://images.unsplash.com/photo-1544027993-37dbfe435803?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish wrap cadence and follow-up goals before the next session.",
            ],
            [
                'title' => 'Self-Management Support Should Start Early',
                'excerpt' => 'Long-term control depends on routines.',
                'cover' => 'https://images.unsplash.com/photo-1584433144859-1fc3ab64a957?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our coaching visits connect drainage visits to realistic home habits.",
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
            ['category' => 'issues', 'title' => 'Compression garment feels too tight', 'body' => "1. Review fit notes.
2. Check recent volume change.
3. Adjust wear schedule.
4. Refit before increasing hours."],
            ['category' => 'issues', 'title' => 'Wrap supplies running low', 'body' => "Open the CDT plan, review remaining kits, and restock before the next decongestion block."],
            ['category' => 'guides', 'title' => 'First lymphedema therapy visit checklist', 'body' => "1. Bring prior therapy or surgery notes.
2. Wear easy-access clothing.
3. Bring current garments if you have them.
4. Ask about home care steps."],
            ['category' => 'guides', 'title' => 'From evaluation to self-management confidence', 'body' => "Evaluation.
Decongestion.
Drainage.
Compression fit.
Home coaching.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients and referrers.
2. Create care plans.
3. Schedule therapy visits.
4. Track wraps and fit kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: plans, inventory, invoices, scheduling.
Staff: front-desk and therapy-flow updates."],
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
