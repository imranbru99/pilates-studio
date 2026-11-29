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
                'phone' => '(206) 555-0258',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@formwellpilates.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0258',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@formwellpilates.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0258',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Formwell Pilates',
            'company_phone' => '(206) 555-0258',
            'company_email' => 'hello@formwellpilates.example',
            'whatsapp' => '12065550258',
            'service_area' => 'Seattle, Capitol Hill, Ballard, Bellevue & Eastside',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Reformer Pack (8)', 'sku' => 'PL-REF-8', 'category' => 'package', 'unit_cost' => 360, 'unit_price' => 720, 'stock_qty' => 40],
            ['name' => 'Reformer Pack (12)', 'sku' => 'PL-REF-12', 'category' => 'package', 'unit_cost' => 500, 'unit_price' => 1020, 'stock_qty' => 30],
            ['name' => 'Duet Session', 'sku' => 'PL-DUET-1', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 130, 'stock_qty' => 999],
            ['name' => 'Grip Socks Pair', 'sku' => 'RTL-SOCK-1', 'category' => 'retail', 'unit_cost' => 4, 'unit_price' => 16, 'stock_qty' => 100],
            ['name' => 'Mini Ball', 'sku' => 'RTL-BALL-1', 'category' => 'retail', 'unit_cost' => 6, 'unit_price' => 22, 'stock_qty' => 50],
            ['name' => 'Formwell Studio Tank', 'sku' => 'RTL-TANK-1', 'category' => 'retail', 'unit_cost' => 10, 'unit_price' => 38, 'stock_qty' => 60],
            ['name' => 'Mat Class Pack (10)', 'sku' => 'PL-MAT-10', 'category' => 'package', 'unit_cost' => 100, 'unit_price' => 200, 'stock_qty' => 45],
            ['name' => 'Intro Assessment', 'sku' => 'PL-INTRO-1', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 75, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Avery Kim', 'email' => 'avery@unionstation.example', 'phone' => '(206) 555-3301', 'company' => 'Union Station Wellness', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98101', 'address' => '400 University St'],
            ['name' => 'Noah Brooks', 'email' => 'noah.brooks@example.com', 'phone' => '(206) 555-3310', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98102', 'address' => '500 E Pine St'],
            ['name' => 'Lena Ortiz', 'email' => 'lena@ballardlabs.example', 'phone' => '(206) 555-3399', 'company' => 'Ballard Labs', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98107', 'address' => '5400 22nd Ave NW'],
            ['name' => 'Chris Nguyen', 'email' => 'chris.nguyen@example.com', 'phone' => '(425) 555-3188', 'company' => null, 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '100 108th Ave NE'],
            ['name' => 'Harper Ellis', 'email' => 'harper@eastsidemgt.example', 'phone' => '(425) 555-3177', 'company' => 'Eastside Management', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98005', 'address' => '3000 112th Ave NE'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Reformer pack — Kim', 'service_type' => 'reformer', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 720],
            ['customer' => 1, 'title' => 'Duet block — Brooks', 'service_type' => 'duet', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 780],
            ['customer' => 2, 'title' => 'Postpartum series — Ortiz', 'service_type' => 'postpartum', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 640],
            ['customer' => 3, 'title' => 'Mat pack — Nguyen', 'service_type' => 'mat', 'status' => 'completed', 'sq_ft' => 10, 'quoted_amount' => 200, 'final_amount' => 195],
            ['customer' => 4, 'title' => 'Corporate mobility — Eastside Mgt', 'service_type' => 'corporate', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 560, 'final_amount' => 560],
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
                    'notes' => 'Seeded demo job for Formwell ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Reformer intro — Kim'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intro',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Postpartum session — Ortiz'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'session',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why We Track Reformer Springs in the Client File',
                'excerpt' => 'Guessing tension wastes the first ten minutes.',
                'cover' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Formwell logs spring settings so return visits start where you left off.",
            ],
            [
                'title' => 'Duet Booking Without Overlapping Machines',
                'excerpt' => 'Two clients need two reformers — always.',
                'cover' => 'https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our schedule checks apparatus inventory before confirming duets.",
            ],
            [
                'title' => 'Postpartum Return: Intake Before Load',
                'excerpt' => 'Clearance notes protect progress.',
                'cover' => 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every postpartum series starts with written intake on the client record.",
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
            ['category' => 'issues', 'title' => 'Reformer double-booked at peak hour', 'body' => "1. Check apparatus calendar.
2. Move one client to open tower or mat.
3. Note the conflict on both files.
4. Adjust coverage for next week."],
            ['category' => 'issues', 'title' => 'Pack expired mid-block', 'body' => "Confirm remaining sessions, offer extension per policy, and update the package end date."],
            ['category' => 'guides', 'title' => 'First reformer visit checklist', 'body' => "1. Wear grip socks.
2. Share injury history.
3. Arrive 10 minutes early.
4. Note spring preferences after session."],
            ['category' => 'guides', 'title' => 'From intro to 8-pack', 'body' => "Intro assessment.
Goal note.
Buy pack.
Book weekly.
Review at session 6."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a package job.
3. Schedule sessions against reformers.
4. Track retail grips and props.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: clients, inventory, invoices, scheduling.
Staff: check-in and session updates."],
            ['category' => 'troubleshoot', 'title' => 'Grip socks inventory zero at desk', 'body' => "Receive stock into inventory. Link retail SKUs to open orders. Recount after weekend rushes."],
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
