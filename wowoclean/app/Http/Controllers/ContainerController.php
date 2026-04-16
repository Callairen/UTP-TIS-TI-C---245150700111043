<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreContainerRequest;
use Illuminate\Support\Facades\Validator;

class ContainerController extends Controller
{
    private static array $containers = [
        [
            'container_id'  => 'AB12345',
            'waste_type'    => 'Chemical',
            'weight_kg'     => 750,
            'status'        => 'Active',
            'tracking_logs' => [
                ['location' => 'Gudang A - Malang', 'timestamp' => '2026-04-16T08:00:00Z', 'description' => 'Kontainer diterima.'],
            ],
        ],
        [
            'container_id'  => 'BC67890',
            'waste_type'    => 'Industrial',
            'weight_kg'     => 2300,
            'status'        => 'Active',
            'tracking_logs' => [
                ['location' => 'Gudang B - Jakarta', 'timestamp' => '2026-04-16T09:00:00Z', 'description' => 'Siap dikirim.'],
            ],
        ],
    ];

    public function index()
    {
        return response()->json([
            'success' => true,
            'data'    => self::$containers,
            'meta'    => [
                'total_weight' => array_sum(array_column(self::$containers, 'weight_kg'))
            ]
        ], 200);
    }

    public function store(StoreContainerRequest $request)
{
    $validated = $request->validated();
    
    $newContainer = [
        'container_id'  => strtoupper($validated['container_id']),
        'waste_type'    => $validated['waste_type'],
        'weight_kg'     => (float) $validated['weight_kg'],
        'status'        => 'Active',
        'tracking_logs' => [
            ['location' => 'System', 'timestamp' => now()->toIso8601String(), 'description' => 'Kontainer didaftarkan.']
        ]
    ];

    self::$containers[] = $newContainer;

    return response()->json([
        'success' => true,
        'message' => 'Kontainer berhasil ditambahkan.',
        'data'    => $newContainer
    ], 201); 
}

    public function search(Request $request)
    {
        $type = $request->query('type');
        $min = $request->query('min_weight');

        $filtered = collect(self::$containers)->filter(function ($item) use ($type, $min) {
            $matchType = $type ? strtolower($item['waste_type']) == strtolower($type) : true;
            $matchWeight = $min ? $item['weight_kg'] >= $min : true;
            return $matchType && $matchWeight;
        });

        return response()->json([
            'success' => true,
            'data'    => $filtered->values()
        ], 200);
    }

    public function getLogs($id)
{
    $container = collect(self::$containers)->firstWhere('container_id', strtoupper($id));

    if (!$container) {
        return response()->json(['success' => false, 'message' => 'Kontainer tidak ditemukan.'], 404);
    }

    return response()->json([
        'success' => true,
        'data'    => $container['tracking_logs']
    ], 200);
}

    public function update(Request $request, $id)
{
    return response()->json([
        'success' => true,
        'message' => "Kontainer $id berhasil di-archive.",
        'new_status' => 'Archived'
    ], 200);
}

    public function destroy($id)
{
    return response()->json([
        'success' => true,
        'message' => "Kontainer $id berhasil dihapus."
    ], 200);
}
}