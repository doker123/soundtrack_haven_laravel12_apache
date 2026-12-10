<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Author;
use App\Models\Role;
use App\Models\Status;
use App\Models\Track;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = $this->findAdmin();
        $userRole = Role::firstOrCreate([
            "name" => "user",
        ]);

        $publishedStatus =
            Status::where("name", "published")->first() ?? Status::first();

        $this->createUsers($userRole, $admin);
        $this->createComposers($publishedStatus);
    }
    private function findAdmin(): ?User
    {
        return User::whereHas(
            "role",
            fn($query) => $query->where("name", "admin"),
        )->first();
    }
    private function createUsers(Role $userRole, ?User $admin): void
    {
        for ($number = 1; $number <= 25; $number++) {
            $user = User::firstOrCreate(
                [
                    "email" => "user{$number}@example.com",
                ],
                [
                    "name" => "Тестовый Юзер {$number}",
                    "password" => Hash::make("password"),
                    "role_id" => $userRole->id,
                ],
            );

            $this->createTestBan($user, $admin, $number);
        }
    }
    private function createTestBan(User $user, ?User $admin, int $number): void
    {
        if (!$admin || $user->isBanned()) {
            return;
        }

        $banData = match ($number) {
            2 => [
                "reason" => "Спам в комментариях",
                "expires_at" => null,
            ],
            3 => [
                "reason" => "Оскорбления других участников",
                "expires_at" => now()->addDays(7),
            ],
            default => null,
        };

        if (!$banData) {
            return;
        }
        $user->bans()->create([
            "banned_by_id" => $admin->id,
            ...$banData,
        ]);
    }
    private function createComposers(Status $publishedStatus): void
    {
        foreach ($this->composers() as $composerData) {
            $author = Author::firstOrCreate(
                [
                    "name" => $composerData["name"],
                ],
                [
                    "bio" => $composerData["bio"],
                ],
            );

            $this->createAlbums($author, $publishedStatus);
        }
    }
    private function createAlbums(Author $author, Status $publishedStatus): void
    {
        for ($number = 1; $number <= 2; $number++) {
            $album = Album::firstOrCreate(
                [
                    "author_id" => $author->id,
                    "title" => "{$author->name} - Original Soundtrack Vol. {$number}",
                ],
                [
                    "status_id" => $publishedStatus->id,
                    "release_date" => now()
                        ->subYears(rand(1, 10))
                        ->subMonths(rand(1, 12))
                        ->toDateString(),
                    "description" => "Официальный саундтрек. Композитор: {$author->name}.",
                    "position" => $number,
                ],
            );

            $this->createTracks($author, $album, $publishedStatus);
        }
    }
    private function createTracks(
        Author $author,
        Album $album,
        Status $publishedStatus,
    ): void {
        for ($number = 1; $number <= 4; $number++) {
            Track::firstOrCreate(
                [
                    "album_id" => $album->id,
                    "title" => "Track {$number}: Theme of {$author->name} Part {$number}",
                ],
                [
                    "author_id" => $author->id,
                    "status_id" => $publishedStatus->id,
                    "duration_ms" => rand(120, 360) * 1000,
                    "file_size" => rand(4_000_000, 15_000_000),
                    "mime_type" => "audio/mpeg",
                    "storage_key" => null,
                ],
            );
        }
    }
    private function composers(): array
    {
        return [
            [
                "name" => "Mick Gordon",
                "bio" =>
                    "Австралийский композитор, наиболее известный по саундтрекам DOOM и DOOM Eternal.",
            ],
            [
                "name" => "Akira Yamaoka",
                "bio" =>
                    "Японский композитор и саунд-дизайнер, написавший музыку к серии Silent Hill.",
            ],
            [
                "name" => "Jeremy Soule",
                "bio" =>
                    "Американский композитор, автор саундтреков The Elder Scrolls.",
            ],
            [
                "name" => "Marcin Przybyłowicz",
                "bio" =>
                    "Польский композитор, автор музыки к The Witcher 3 и Cyberpunk 2077.",
            ],
            [
                "name" => "Gustavo Santaolalla",
                "bio" =>
                    "Аргентинский музыкант и композитор, автор музыки к The Last of Us.",
            ],
            [
                "name" => "Darren Korb",
                "bio" => "Штатный композитор Supergiant Games.",
            ],
            [
                "name" => "Austin Wintory",
                "bio" =>
                    "Композитор Journey, The Banner Saga и Assassin’s Creed Syndicate.",
            ],
            [
                "name" => "Jesper Kyd",
                "bio" =>
                    "Датский композитор, автор музыки к Assassin’s Creed и Hitman.",
            ],
            [
                "name" => "Gareth Coker",
                "bio" =>
                    "Британский композитор, автор саундтреков Ori и Halo Infinite.",
            ],
            [
                "name" => "Christopher Larkin",
                "bio" => "Композитор музыки к метроидвании Hollow Knight.",
            ],
            [
                "name" => "Koji Kondo",
                "bio" =>
                    "Композитор Nintendo, автор музыки Super Mario и The Legend of Zelda.",
            ],
            [
                "name" => "Nobuo Uematsu",
                "bio" =>
                    "Композитор классических саундтреков серии Final Fantasy.",
            ],
            [
                "name" => "Martin O'Donnell",
                "bio" => "Создатель саундтреков Halo и Destiny.",
            ],
            [
                "name" => "Yoko Shimomura",
                "bio" =>
                    "Автор музыки к Kingdom Hearts, Final Fantasy XV и Street Fighter II.",
            ],
            [
                "name" => "Keiichi Okabe",
                "bio" => "Композитор серий NieR Replicant и NieR:Automata.",
            ],
            [
                "name" => "Inon Zur",
                "bio" => "Автор музыки Fallout, Dragon Age и Starfield.",
            ],
            [
                "name" => "Kelly Bailey",
                "bio" => "Композитор и саунд-дизайнер Half-Life и Portal.",
            ],
            [
                "name" => "Jack Wall",
                "bio" => "Композитор Mass Effect и Call of Duty: Black Ops.",
            ],
        ];
    }
}
