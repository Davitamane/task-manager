<?php

namespace Database\Factories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    protected $model = Task::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $englishTitles = [
            'Plan weekly sprint',
            'Write API docs',
            'Refactor auth flow',
            'Fix dashboard bug',
            'Prepare release notes',
            'Review pull requests',
            'Update project roadmap',
            'Optimize database queries',
        ];

        $georgianTitles = [
            'კვირის სპრინტის დაგეგმვა',
            'API დოკუმენტაციის დაწერა',
            'ავტორიზაციის ნაკადის რეფაქტორი',
            'დეშბორდის შეცდომის გასწორება',
            'რელიზის ჩანაწერების მომზადება',
            'pull request-ების მიმოხილვა',
            'პროექტის გზის რუკის განახლება',
            'მონაცემთა ბაზის მოთხოვნების ოპტიმიზაცია',
        ];

        $englishDescription = fake()->sentence(12);
        $georgianDescriptions = [
            'დღის ბოლოს დავალების მიმდინარეობა უნდა განახლდეს.',
            'პირველ რიგში კრიტიკული ამოცანები შესრულდეს.',
            'ცვლილებები ტესტირების შემდეგ უნდა დაინერგოს.',
            'დოკუმენტაცია უნდა შეივსოს სრულად და გასაგებად.',
            'კოდის ხარისხი და სტაბილურობა უნდა გაუმჯობესდეს.',
        ];

        return [
            'title' => [
                'en' => fake()->randomElement($englishTitles),
                'ka' => fake()->randomElement($georgianTitles),
            ],
            'description' => [
                'en' => $englishDescription,
                'ka' => fake()->randomElement($georgianDescriptions),
            ],
            'due_date' => fake()->dateTimeBetween('now', '+60 days')->format('Y-m-d'),
        ];
    }

    public function old(): static
    {
        return $this->state(fn (array $attributes) => [
            'due_date' => fake()->dateTimeBetween('-90 days', '-1 day')->format('Y-m-d'),
        ]);
    }
}
