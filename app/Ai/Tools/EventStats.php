<?php

namespace App\Ai\Tools;

use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Stringable;

class EventStats implements Tool
{
    public function name(): string
    {
        return 'event_stats';
    }

    public function description(): string
    {
        return 'Get total and today events';
    }

    // نخليوها بسيطة باش ماتوقع حتى مشكلة
    public function schema(JsonSchema $schema): array
    {
        return [];
    }

    public function handle(Request $request): Stringable|string
    {
        // مؤقتاً user_id ثابت باش يخدم
        $userId = 1;

        $today = now()->toDateString();

        $totalEvents = DB::table('events')
            ->where('user_id', $userId)
            ->count();

        $todayEvents = DB::table('events')
            ->where('user_id', $userId)
            ->where('event_date', $today)
            ->count();

        return "Total events: $totalEvents, Events today: $todayEvents";
    }
}