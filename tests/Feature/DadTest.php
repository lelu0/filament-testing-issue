<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class DadTest extends TestCase
{
    use RefreshDatabase;

    function test_can_see_data_in_table()
    {
        $dad = \App\Models\Dad::factory()->create();
        \App\Models\Son::factory()->count(3)->create([
            'dad_id' => $dad->id,
        ]);

        $lv = Livewire::test(\App\Filament\Resources\Dads\Pages\ManageDads::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$dad])
            ->assertSee($dad->name)
            ->assertTableColumnStateSet('name', $dad->name, record: $dad);
        $lv
            ->assertTableColumnStateSet('sons_count', 3, record: $dad);
    }
}
