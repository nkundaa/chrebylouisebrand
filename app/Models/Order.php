<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'items'    => 'array',
            'timeline' => 'array',
        ];
    }

    public static function buildTimeline(string $status): array
    {
        $steps = [
            ['label' => 'Order Placed',  'done' => true],
            ['label' => 'Processing',    'done' => in_array($status, ['processing', 'shipped', 'out_for_delivery', 'delivered'])],
            ['label' => 'Shipped',       'done' => in_array($status, ['shipped', 'out_for_delivery', 'delivered'])],
            ['label' => 'Out for Delivery', 'done' => in_array($status, ['out_for_delivery', 'delivered'])],
            ['label' => 'Delivered',     'done' => $status === 'delivered'],
        ];

        $now = now();
        foreach ($steps as &$step) {
            $step['date'] = $step['done'] ? $now->format('M d, Y') : '—';
            if ($step['done']) {
                $step['date'] = $now->subHours(5 - array_search($step, $steps))->format('M d, Y');
            }
        }

        return $steps;
    }
}
