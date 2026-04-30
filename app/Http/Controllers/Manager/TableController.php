<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\EnsuresTenantIsSet;
use App\Models\Table;
use App\Services\TableService;
use App\Services\TenantManager;
use Illuminate\Http\Request;

class TableController extends Controller
{
    use EnsuresTenantIsSet;

    protected TableService $tableService;
    protected TenantManager $tenant;

    public function __construct(TableService $tableService, TenantManager $tenant)
    {
        $this->tableService = $tableService;
        $this->tenant = $tenant;
    }

    public function index()
    {
        $this->ensureTenantContext();
        $tables = Table::latest()->get();
        return view('manager.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('manager.tables.create');
    }

    public function store(Request $request)
    {
        $this->ensureTenantContext();

        $validated = $request->validate([
            'number'   => ['required', 'string', 'max:50'],
            'capacity' => ['nullable', 'integer', 'min:1'],
        ]);

        $validated['qr_token'] = $this->tableService->generateToken();

        try {
            $table = Table::create($validated);
        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            return back()->withInput()
                ->withErrors(['number' => 'This table number already exists in your restaurant.']);
        }

        return redirect()->route('manager.tables.index')
            ->with('success', 'Table created.');
    }

    public function edit(Table $table)
    {
        $this->ensureTenantContext();
        $this->assertTenantAccess($table);
        return view('manager.tables.edit', compact('table'));
    }

    public function update(Request $request, Table $table)
    {
        $this->ensureTenantContext();
        $this->assertTenantAccess($table);

        $table->update($request->validate([
            'number'   => ['required', 'string', 'max:50'],
            'capacity' => ['nullable', 'integer', 'min:1'],
        ]));

        return redirect()->route('manager.tables.index')
            ->with('success', 'Table updated.');
    }

    public function destroy(Table $table)
    {
        $this->ensureTenantContext();
        $this->assertTenantAccess($table);
        $table->delete();
        return redirect()->route('manager.tables.index')
            ->with('success', 'Table deleted.');
    }

    public function showQr(Table $table)
    {
        $this->ensureTenantContext();
        $this->assertTenantAccess($table);

        $qrUrl = $this->tableService->getSignedQrUrl($table);
        return view('manager.tables.qr', compact('table', 'qrUrl'));
    }
}
