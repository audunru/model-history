<?php

namespace audunru\ModelHistory\Tests\Feature;

use audunru\ModelHistory\Tests\Models\Product;
use audunru\ModelHistory\Tests\Models\ProductWithHiddenAttribute;
use audunru\ModelHistory\Tests\Models\User;
use audunru\ModelHistory\Tests\TestCase;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2019-10-13 12:13:14'));

        $this->user = User::factory()->create();
        $this->be($this->user);
        $this->product = Product::factory()->create([
            'description' => 'Old description',
            'purchased_at' => '2021-01-14',
            'gross_cost' => 100,
            'tax_rate' => 0,
            'seller_name' => 'Old seller name',
            'seller_address' => 'Old seller address',
            'seller_phone' => 'Old seller phone',
            'seller_identification' => 'Old seller identification',
        ]);

        $this->product->update([
            'description' => 'New description',
            'purchased_at' => '2021-01-15',
            'gross_cost' => 200,
            'tax_rate' => 25,
            'seller_name' => 'New seller name',
            'seller_address' => 'New seller address',
            'seller_phone' => 'New seller phone',
            'seller_identification' => 'New seller identification',
        ]);
    }

    public function test_it_gets_history()
    {
        $response = $this->json('GET', '/history');

        $response
            ->assertOk()
            ->assertJsonStructure(['data' => [[
                'id',
                'changes',
                'owner',
                'created_at',
                'updated_at',
            ]]])
            ->assertExactJson(['data' => [[
                'id' => 1,
                'changes' => [
                    'original' => [
                        'description' => 'Old description',
                        'purchased_at' => '2021-01-14',
                        'gross_cost' => 100,
                        'tax_rate' => 0,
                        'seller_name' => 'Old seller name',
                        'seller_address' => 'Old seller address',
                        'seller_phone' => 'Old seller phone',
                        'seller_identification' => 'Old seller identification',
                    ],
                    'updated' => [
                        'description' => 'New description',
                        'purchased_at' => '2021-01-15',
                        'gross_cost' => 200,
                        'tax_rate' => 25,
                        'seller_name' => 'New seller name',
                        'seller_address' => 'New seller address',
                        'seller_phone' => 'New seller phone',
                        'seller_identification' => 'New seller identification',
                    ],
                ],
                'owner' => [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                ],
                'created_at' => '2019-10-13 12:13:14',
                'updated_at' => '2019-10-13 12:13:14',
            ]]]);
    }

    public function test_it_gets_history_after_deleting_user()
    {
        $this->user->delete();
        $response = $this->json('GET', '/history');

        $response
            ->assertOk()
            ->assertJson(['data' => [[
                'owner' => [
                    'id' => null,
                    'name' => null,
                    'email' => null,
                ],
            ]]]);
    }

    public function test_it_gets_history_with_a_change_without_owner()
    {
        $original = config('model-history.record_changes_without_owner');
        config(['model-history.record_changes_without_owner' => true]);

        Carbon::setTestNow(Carbon::parse('2019-10-13 12:14:00'));
        $this->app['auth']->forgetGuards();
        $this->product->fresh()->update(['description' => 'Newer description']);

        $response = $this->json('GET', '/history');

        $response
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.owner', [
                'id' => null,
                'name' => null,
                'email' => null,
            ])
            ->assertJsonPath('data.0.changes', [
                'original' => ['description' => 'New description'],
                'updated' => ['description' => 'Newer description'],
            ]);

        config(['model-history.record_changes_without_owner' => $original]);
    }

    public function test_it_returns_empty_objects_when_only_a_hidden_attribute_changes()
    {
        ProductWithHiddenAttribute::find($this->product->id)->update(['seller_phone' => 'Newer seller phone']);

        $response = $this->json('GET', '/history');

        // Assert the raw JSON, because decoded assertions do not see the difference between [] and {}.
        $response
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertSee('"changes":{"original":{},"updated":{}}', false);
    }

    public function test_it_changes_the_date_format()
    {
        $originalDateFormat = config('model-history.date_format');

        config(['model-history.date_format' => 'd.m.Y']);

        $response = $this->json('GET', '/history');

        $response
            ->assertOk()
            ->assertJson(['data' => [[
                'created_at' => '13.10.2019',
                'updated_at' => '13.10.2019',
            ]]]);

        config(['model-history.date_format' => $originalDateFormat]);
    }
}
