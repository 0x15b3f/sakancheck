<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Inspection;
use Illuminate\Http\Request;

class InspectorController extends Controller
{
    public function dashboard()
    {
        $inspector = auth()->user();
        $order = ['requested' => 0, 'scheduled' => 1, 'in_progress' => 2, 'completed' => 3, 'cancelled' => 4];

        $tasks = Inspection::with('property')
            ->where(fn ($q) => $q->where('inspector_id', $inspector->id)->orWhereNull('inspector_id'))
            ->latest('id')
            ->get()
            ->sortBy(fn ($task) => $order[$task->inspection_status] ?? 9)
            ->values();

        return view('inspector.dashboard', [
            'tasks' => $tasks,
            'stats' => [
                'open' => $tasks->whereIn('inspection_status', ['requested', 'scheduled', 'in_progress'])->count(),
                'done' => $tasks->where('inspection_status', 'completed')->count(),
                'mine' => $tasks->where('inspector_id', $inspector->id)->count(),
            ],
        ]);
    }

    public function show(Inspection $inspection)
    {
        $this->authorizeTask($inspection);

        return view('inspector.show', ['inspection' => $inspection->load('property.owner')]);
    }

    public function claim(Inspection $inspection)
    {
        abort_unless($inspection->inspector_id === null, 403, 'المهمة مسندة بالفعل.');
        $inspection->update(['inspector_id' => auth()->id(), 'inspection_status' => 'scheduled', 'inspection_date' => $inspection->inspection_date ?? now()->addDay()]);
        AuditLog::record('inspection', $inspection->id, 'claimed');

        return redirect()->route('inspector.show', $inspection)->with('status', 'تم استلام المهمة. حدد نتيجة الفحص.');
    }

    public function submit(Request $request, Inspection $inspection)
    {
        $this->authorizeTask($inspection);
        abort_unless(in_array($inspection->inspection_status, ['requested', 'scheduled', 'in_progress'], true), 403, 'المهمة مكتملة بالفعل.');

        $data = $request->validate([
            'score' => ['required', 'numeric', 'min:0', 'max:100'],
            'report' => ['required', 'string', 'min:20', 'max:2000'],
            'electricity_ok' => ['nullable', 'boolean'],
            'plumbing_ok' => ['nullable', 'boolean'],
            'furniture_ok' => ['nullable', 'boolean'],
            'safety_ok' => ['nullable', 'boolean'],
        ], [
            'report.min' => 'اكتب تقريرًا واضحًا (٢٠ حرفًا على الأقل).',
        ], ['score' => 'درجة الفحص', 'report' => 'تقرير المعاينة']);

        $inspection->update([
            'inspector_id' => $inspection->inspector_id ?? auth()->id(),
            'inspection_status' => 'completed',
            'inspection_date' => $inspection->inspection_date ?? now(),
            'completed_at' => now(),
            'score' => $data['score'],
            'report' => $data['report'],
            'electricity_ok' => (bool) ($data['electricity_ok'] ?? false),
            'plumbing_ok' => (bool) ($data['plumbing_ok'] ?? false),
            'furniture_ok' => (bool) ($data['furniture_ok'] ?? false),
            'safety_ok' => (bool) ($data['safety_ok'] ?? false),
        ]);

        AuditLog::record('inspection', $inspection->id, 'completed', null, ['score' => $data['score']]);

        \App\Models\Notification::notifyUser(
            $inspection->property->owner_id,
            'اكتملت معاينة «'.$inspection->property->title.'»',
            'درجة الفحص '.ar_num($data['score']).' من ١٠٠، والتقرير بانتظار مراجعة الإدارة.'
        );
        foreach (\App\Models\User::whereHas('roles', fn ($q) => $q->where('role_code', 'admin'))->pluck('id') as $adminId) {
            \App\Models\Notification::notifyUser($adminId, 'تقرير معاينة جديد بانتظار المراجعة', 'الوحدة «'.$inspection->property->title.'» جاهزة لقرار الاعتماد.');
        }

        return redirect()->route('inspector.dashboard')->with('status', 'تم إرسال تقرير المعاينة إلى الإدارة.');
    }

    private function authorizeTask(Inspection $inspection): void
    {
        $user = auth()->user();
        abort_unless($inspection->inspector_id === null || $inspection->inspector_id === $user->id || $user->hasRole('admin'), 403, 'هذه المهمة مسندة لمفتش آخر.');
    }
}
