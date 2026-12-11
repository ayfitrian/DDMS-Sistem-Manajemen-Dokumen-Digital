<?php

namespace Database\Factories;

use App\Enums\DocumentStatus;
use App\Models\DocumentCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Document>
 */
class DocumentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'document_number' => 'DOC/' . now()->format('Y/m') . '/' . str_pad((string) fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'title' => fake()->sentence(4),
            'category_id' => DocumentCategory::factory(),
            'owner_id' => User::factory(),
            'document_date' => fake()->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
            'description' => fake()->paragraph(),
            'status' => DocumentStatus::Draft,
            'is_shared' => false,
            'current_version' => 1,
        ];
    }
}
