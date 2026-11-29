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
                'phone' => '(503) 555-0271',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@brightloomtutoring.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0271',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@brightloomtutoring.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0271',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightloom Tutoring Hub',
            'company_phone' => '(503) 555-0271',
            'company_email' => 'hello@brightloomtutoring.example',
            'whatsapp' => '15035550271',
            'service_area' => 'Portland, Beaverton, Lake Oswego, Hillsboro & Metro',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Diagnostic Intake', 'sku' => 'TUT-DIAG', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Math Coaching Pack (4 hrs)', 'sku' => 'TUT-MATH4', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 260, 'stock_qty' => 999],
            ['name' => 'Reading Fluency Pack (4 hrs)', 'sku' => 'TUT-READ4', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 260, 'stock_qty' => 999],
            ['name' => 'Homework Lab Seat (month)', 'sku' => 'TUT-LAB', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 189, 'stock_qty' => 999],
            ['name' => 'Small-Group Cohort Month', 'sku' => 'TUT-COH', 'category' => 'service', 'unit_cost' => 110, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Parent Progress Review', 'sku' => 'TUT-REV', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Workbook & Manipulative Kit', 'sku' => 'SUP-WB', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 48],
            ['name' => 'Graphing Calculator Loaner', 'sku' => 'SUP-CALC', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 22],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Park', 'email' => 'elena.park@example.com', 'phone' => '(503) 555-4301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '2100 NW Hoyt St'],
            ['name' => 'Marcus Webb', 'email' => 'marcus@beavertonpta.example', 'phone' => '(503) 555-4310', 'company' => 'Beaverton PTA Hub', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4755 SW Griffith Dr'],
            ['name' => 'Sofia Alvarez', 'email' => 'ops@lakeoswegok12.example', 'phone' => '(503) 555-4399', 'company' => 'Lake Oswego Families', 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '380 A Ave'],
            ['name' => 'Jonah Reed', 'email' => 'jonah.reed@example.com', 'phone' => '(503) 555-4188', 'company' => null, 'city' => 'Hillsboro', 'state' => 'OR', 'zip' => '97123', 'address' => '150 E Main St'],
            ['name' => 'Priya Shah', 'email' => 'priya@oakgrove.org', 'phone' => '(503) 555-4177', 'company' => 'Oak Grove Learning', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '3200 SE Powell'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Diagnostic + math plan — Park', 'service_type' => 'diagnostic', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 85],
            ['customer' => 1, 'title' => 'Homework lab — Beaverton PTA', 'service_type' => 'homework', 'status' => 'in_progress', 'sq_ft' => 20, 'quoted_amount' => 1890],
            ['customer' => 2, 'title' => 'Reading pack — Lake Oswego Families', 'service_type' => 'reading', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 520],
            ['customer' => 3, 'title' => 'Math pack — Reed algebra', 'service_type' => 'math', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 260, 'final_amount' => 260],
            ['customer' => 4, 'title' => 'Progress review — Oak Grove', 'service_type' => 'review', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 95, 'final_amount' => 95],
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
                    'notes' => 'Seeded demo job for Brightloom ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Skills check — Elena Park'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(16, 0),
                'ends_at' => now()->addDays(1)->setTime(17, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Homework lab — Beaverton PTA'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'lab',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Diagnostics Beat Guesswork Tutoring',
                'excerpt' => 'Hours only help if they hit the right gap.',
                'cover' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Brightloom maps skills first so Portland learners get realistic week counts — not a one-size slogan.",
            ],
            [
                'title' => 'Homework Labs That Actually Finish Work',
                'excerpt' => 'Start rituals matter more than longer nights.',
                'cover' => 'https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our labs log subject focus so parents see progress without nightly conflict.",
            ],
            [
                'title' => 'Sharing Notes With Teachers Without Overwhelm',
                'excerpt' => 'Short summaries beat long essays.',
                'cover' => 'https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP session notes keep classroom bridges visible for Metro families.",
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
            ['category' => 'issues', 'title' => 'Learner freezes during math homework', 'body' => "1. Switch to untimed warm-ups.
2. Revisit last concept note.
3. Shorten the first problem set.
4. Log the win on the enrollment."],
            ['category' => 'issues', 'title' => 'Missed homework lab night', 'body' => "Message staff; we mark attendance and offer a make-up seat when available."],
            ['category' => 'guides', 'title' => 'First two weeks after diagnostic', 'body' => "1. Confirm subject priorities.
2. Book a tutoring pack.
3. Schedule first homework lab.
4. Set a progress-review date."],
            ['category' => 'guides', 'title' => 'From intake to report-card goals', 'body' => "Diagnostic.
Tutoring.
Homework labs.
Parent review.
Adjust plan.
Celebrate wins."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add learners.
2. Create tutoring jobs.
3. Schedule sessions/labs.
4. Track workbooks.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: learners, inventory, invoices, scheduling.
Staff: classroom and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Calculator loaner shows zero stock', 'body' => "Recount kits. Check open loaner rows. Adjust stock and re-link SKUs."],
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
