<?php

namespace Tests;

use App\Models\Entity;
use App\Models\Service;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Testing\TestResponse;

abstract class TestCase extends BaseTestCase
{
    protected function getDefaultServiceDetail(string $templateSlug): TestResponse
    {
        $company = str_replace('-', '_', substr($templateSlug, 0, -7));
        $entity = Entity::where('slug', $company)->first()
            ?? Entity::factory()->create(['slug' => $company, 'is_active' => true]);
        $service = Service::where('entity_id', $entity->id)->first()
            ?? Service::factory()->create(['entity_id' => $entity->id]);

        return $this->get($service->detailPath());
    }
}
