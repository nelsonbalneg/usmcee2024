<?php

namespace Tests\Feature;

use App\Http\Controllers\Student\StudentCeeReserveController;
use App\Http\Middleware\UpdateLastSeen;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Mockery;
use Tests\TestCase;

class ReservationPerformanceTest extends TestCase
{
    public function test_slot_totals_are_shared_until_cache_expires_and_isolated_by_campus(): void
    {
        Cache::flush();
        $query = Mockery::mock(\Illuminate\Database\Query\Builder::class);
        DB::shouldReceive('table')->with('rooms')->times(3)->andReturn($query);
        $query->shouldReceive('join')->andReturnSelf();
        $query->shouldReceive('where')->andReturnSelf();
        $query->shouldReceive('sum')->with('rooms.capacity')->times(3)->andReturn(50, 20, 49);

        $controller = new StudentCeeReserveController();
        $total = fn ($campus) => $controller->countActiveSlots(Request::create('/', 'GET', ['campus' => $campus]))->getData()->activeSlots;

        $this->assertSame(50, $total('Main'));
        $this->assertSame(50, $total('Main'));
        $this->assertSame(20, $total('Other'));
        $this->travel(11)->seconds();
        $this->assertSame(49, $total('Main'));
        $this->travelBack();
    }

    public function test_recent_activity_does_not_issue_an_update(): void
    {
        $user = Mockery::mock(User::class)->makePartial();
        $user->last_seen = now()->subMinutes(4)->toDateTimeString();
        $user->shouldNotReceive('newQuery');
        Auth::shouldReceive('user')->once()->andReturn($user);

        $response = (new UpdateLastSeen())->handle(Request::create('/'), fn () => response('ok'));
        $this->assertSame('ok', $response->getContent());
    }

    public function test_stale_activity_is_updated_with_a_database_guard(): void
    {
        $user = Mockery::mock(User::class)->makePartial();
        $user->id = 123;
        $user->last_seen = now()->subMinutes(6)->toDateTimeString();
        $query = Mockery::mock(Builder::class);
        $user->shouldReceive('newQuery')->once()->andReturn($query);
        $query->shouldReceive('whereKey')->with(123)->once()->andReturnSelf();
        $query->shouldReceive('where')->once()->with(Mockery::on(function ($guard) {
            $conditions = Mockery::mock(Builder::class);
            $conditions->shouldReceive('whereNull')->with('last_seen')->once()->andReturnSelf();
            $conditions->shouldReceive('orWhere')->with('last_seen', '<=', Mockery::any())->once()->andReturnSelf();
            $guard($conditions);
            return true;
        }))->andReturnSelf();
        $query->shouldReceive('update')->once()->with(Mockery::on(fn ($values) => isset($values['last_seen'])))->andReturn(1);
        Auth::shouldReceive('user')->once()->andReturn($user);

        $response = (new UpdateLastSeen())->handle(Request::create('/'), fn () => response('ok'));
        $this->assertSame('ok', $response->getContent());
    }
}
