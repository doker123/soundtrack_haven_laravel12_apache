<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Status;

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            "draft" => "Черновик",
            "published" => "Опубликовано",
            "unlisted" => "По ссылке",
            "blocked" => "Заблокировано",
        ];

        foreach ($statuses as $name => $displayName) {
            Status::updateOrCreate(
                ["name" => $name],
                ["display_name" => $displayName],
            );
        }
    }
}
