<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\ProjectTask;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with(['customer', 'developer']);

        if ($q = $request->string('q')->toString()) {
            $query->where(fn($qr) => $qr
                ->where('project_reference', 'like', "%{$q}%")
                ->orWhere('project_name', 'like', "%{$q}%")
                ->orWhereHas('customer', fn($c) => $c->where('name', 'like', "%{$q}%")));
        }
        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }
        if ($dev = $request->integer('developer_id')) {
            $query->where('assigned_developer_id', $dev);
        }

        $projects = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        $developers = User::role(['Super Admin', 'Admin', 'Technical Officer'])->orderBy('name')->get(['id', 'name']);

        $summary = [
            'total'       => Project::count(),
            'in_progress' => Project::whereIn('status', ['planning', 'in_progress', 'awaiting_customer_feedback', 'testing'])->count(),
            'completed'   => Project::whereIn('status', ['completed', 'delivered'])->count(),
            'contract'    => Project::sum('contract_amount'),
        ];

        return view('projects.index', compact('projects', 'developers', 'summary'));
    }

    public function create(Request $request)
    {
        return view('projects.create', [
            'project'     => new Project([
                'status'      => 'pending',
                'start_date'  => now(),
                'customer_id' => $request->integer('customer_id') ?: null,
            ]),
            'customers'   => Customer::where('status', 'active')->orderBy('name')->get(['id', 'name', 'reference']),
            'developers'  => User::role(['Super Admin', 'Admin', 'Technical Officer'])->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['project_reference'] = Project::generateReference();
        $data['outstanding_balance'] = ($data['contract_amount'] ?? 0) - ($data['amount_paid'] ?? 0);

        $project = Project::create($data);

        return redirect()->route('projects.show', $project)
            ->with('success', "Project {$project->project_reference} created.");
    }

    public function show(Project $project)
    {
        $project->load([
            'customer',
            'developer',
            'milestones' => fn($q) => $q->orderBy('due_date'),
            'milestones.tasks',
            'tasks' => fn($q) => $q->whereNull('project_milestone_id')->orderBy('due_date'),
            'tasks.assignee',
        ]);

        $developers = User::role(['Super Admin', 'Admin', 'Technical Officer'])->orderBy('name')->get(['id', 'name']);

        $progress = 0;
        if ($project->tasks->count() > 0) {
            $done = $project->tasks->where('status', 'completed')->count();
            $progress = (int) round(($done / $project->tasks->count()) * 100);
        } elseif ($project->milestones->count() > 0) {
            $done = $project->milestones->where('status', 'completed')->count();
            $progress = (int) round(($done / $project->milestones->count()) * 100);
        }

        return view('projects.show', compact('project', 'developers', 'progress'));
    }

    public function edit(Project $project)
    {
        return view('projects.edit', [
            'project'    => $project,
            'customers'  => Customer::orderBy('name')->get(['id', 'name', 'reference']),
            'developers' => User::role(['Super Admin', 'Admin', 'Technical Officer'])->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Project $project)
    {
        $data = $this->validated($request);
        $data['outstanding_balance'] = ($data['contract_amount'] ?? $project->contract_amount) - ($data['amount_paid'] ?? $project->amount_paid);
        $project->update($data);

        return redirect()->route('projects.show', $project)->with('success', 'Project updated.');
    }

    public function destroy(Project $project)
    {
        $project->milestones()->each(fn($m) => $m->tasks()->delete());
        $project->milestones()->delete();
        $project->tasks()->delete();
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted.');
    }

    // ----- Milestones -----

    public function storeMilestone(Request $request, Project $project)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date'    => ['nullable', 'date'],
        ]);
        $project->milestones()->create($data);

        return back()->with('success', 'Milestone added.');
    }

    public function completeMilestone(Project $project, ProjectMilestone $milestone)
    {
        abort_unless($milestone->project_id === $project->id, 404);
        $milestone->update([
            'status'       => 'completed',
            'completed_at' => now(),
        ]);
        return back()->with('success', 'Milestone completed.');
    }

    public function destroyMilestone(Project $project, ProjectMilestone $milestone)
    {
        abort_unless($milestone->project_id === $project->id, 404);
        $milestone->tasks()->update(['project_milestone_id' => null]);
        $milestone->delete();
        return back()->with('success', 'Milestone removed.');
    }

    // ----- Tasks -----

    public function storeTask(Request $request, Project $project)
    {
        $data = $request->validate([
            'project_milestone_id' => ['nullable', 'exists:project_milestones,id'],
            'title'                => ['required', 'string', 'max:255'],
            'description'          => ['nullable', 'string'],
            'assigned_to'          => ['nullable', 'exists:users,id'],
            'due_date'             => ['nullable', 'date'],
        ]);
        $project->tasks()->create($data);

        return back()->with('success', 'Task added.');
    }

    public function toggleTask(Project $project, ProjectTask $task)
    {
        abort_unless($task->project_id === $project->id, 404);
        $completed = $task->status === 'completed';
        $task->update([
            'status'       => $completed ? 'pending' : 'completed',
            'completed_at' => $completed ? null : now(),
        ]);
        return back()->with('success', $completed ? 'Task reopened.' : 'Task completed.');
    }

    public function destroyTask(Project $project, ProjectTask $task)
    {
        abort_unless($task->project_id === $project->id, 404);
        $task->delete();
        return back()->with('success', 'Task deleted.');
    }

    public function generateInvoice(Project $project)
    {
        $existing = Invoice::where('reference_type', Project::class)
            ->where('reference_id', $project->id)->first();
        if ($existing) {
            return redirect()->route('invoices.show', $existing)->with('success', 'Invoice already exists.');
        }

        $invoice = DB::transaction(function () use ($project) {
            $amount = (float) $project->contract_amount;
            if ($amount <= 0) abort(422, 'Project has no contract amount.');

            $invoice = Invoice::create([
                'invoice_number'      => Invoice::generateNumber(),
                'customer_id'         => $project->customer_id,
                'invoice_type'        => 'website_development',
                'invoice_date'        => now(),
                'due_date'            => now()->addDays((int) Setting::get('payment_terms_days', 7)),
                'subtotal'            => $amount,
                'discount'            => 0,
                'tax'                 => 0,
                'total'               => $amount,
                'amount_paid'         => 0,
                'outstanding_balance' => $amount,
                'status'              => 'unpaid',
                'notes'               => "Project {$project->project_reference} — {$project->project_name}",
                'reference_type'      => Project::class,
                'reference_id'        => $project->id,
            ]);

            InvoiceItem::create([
                'invoice_id'  => $invoice->id,
                'description' => "{$project->project_name} ({$project->project_reference})",
                'quantity'    => 1,
                'unit_price'  => $amount,
                'discount'    => 0,
                'total'       => $amount,
            ]);

            return $invoice;
        });

        return redirect()->route('invoices.show', $invoice)
            ->with('success', "Invoice {$invoice->invoice_number} generated for {$project->project_reference}.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'project_name'             => ['required', 'string', 'max:255'],
            'customer_id'              => ['required', 'exists:customers,id'],
            'description'              => ['nullable', 'string'],
            'start_date'               => ['nullable', 'date'],
            'expected_completion_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'assigned_developer_id'    => ['nullable', 'exists:users,id'],
            'contract_amount'          => ['required', 'numeric', 'min:0'],
            'amount_paid'              => ['nullable', 'numeric', 'min:0'],
            'status'                   => ['required', Rule::in([
                'pending', 'planning', 'in_progress', 'awaiting_customer_feedback',
                'testing', 'completed', 'delivered', 'cancelled',
            ])],
        ]);
    }
}