<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShareMenu;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ShareMenuController extends Controller
{
    public function index(Request $request)
    {
        $query = ShareMenu::query();



        if ($request->has('latest30') && $request->latest30 == 'true') {
            $thirtyDaysAgo = Carbon::now()->subDays(30)->startOfDay();
            $query->whereDate('date', '>=', $thirtyDaysAgo);
        }

        $menus = $query->orderBy('date', 'desc')->get()->map(function ($menu) {
            $dayName = Carbon::parse($menu->date)->format('l');

            return [
                'id'          => $menu->id,
                'menu_data'   => json_decode($menu->menu_data, true),
                'day_name'    => $dayName,
                'img_path'    => $menu->img_path,
                'auto_update' => (bool) $menu->auto_update,
                'created_at'  => $menu->created_at,
                'updated_at'  => $menu->updated_at,
            ];
        });



        $daysOrder = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $menus = $menus->sortBy(function ($menu) use ($daysOrder) {
            return array_search($menu['day_name'], $daysOrder);
        })->values();

        $organizedData = $this->organizeByWeeks($menus);

        return response()->json([
            'status' => true,
            'data'   => $organizedData
        ]);
    }

    private function organizeByWeeks($menus)
    {
        $weeks = [
            'Week 1' => [],
            'Week 2' => [],
            'Week 3' => [],
            'Week 4' => []
        ];

        $weekDayTracker = [
            'Week 1' => [],
            'Week 2' => [],
            'Week 3' => [],
            'Week 4' => []
        ];

        foreach ($menus as $menu) {
            $dayName = $menu['day_name'];

            for ($weekNum = 1; $weekNum <= 4; $weekNum++) {
                $weekKey = "Week $weekNum";

                if (!in_array($dayName, $weekDayTracker[$weekKey])) {
                    $weeks[$weekKey][] = [
                        'id' => $menu['id'],
                        'menu_data' => $menu['menu_data'],
                        'day_name' => $dayName,
                        'img_path' => $menu['img_path'],
                        'auto_update' => $menu['auto_update']
                    ];

                    $weekDayTracker[$weekKey][] = $dayName;
                    break;
                }
            }
        }

        return $weeks;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'menu_data'   => 'required|array',
            'day_name'    => 'required|string|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'img_path'    => 'nullable|string',
            'auto_update' => 'nullable|boolean',
        ]);

        $menu = ShareMenu::create([
            'menu_data'   => json_encode($validated['menu_data']),
            'date'        => Carbon::now(),
            'img_path'    => $validated['img_path'] ?? null,
            'auto_update' => $validated['auto_update'] ?? false,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Menu created successfully',
            'data'    => [
                'id'          => $menu->id,
                'menu_data'   => json_decode($menu->menu_data, true),
                'day_name'    => Carbon::parse($menu->date)->format('l'),
                'img_path'    => $menu->img_path,
                'auto_update' => $menu->auto_update,
            ]
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $menu = ShareMenu::find($id);

        if (!$menu) {
            return response()->json([
                'status'  => false,
                'message' => 'Menu not found'
            ], 404);
        }

        $validated = $request->validate([
            'menu_data' => 'required|array',
        ]);

        $menu->menu_data = json_encode($validated['menu_data']);
        $menu->save();

        return response()->json([
            'status'  => true,
            'message' => 'Menu updated successfully',
            'data'    => [
                'id'        => $menu->id,
                'menu_data' => json_decode($menu->menu_data, true),
                'day_name'  => Carbon::parse($menu->date)->format('l'),
            ]
        ]);
    }
}
