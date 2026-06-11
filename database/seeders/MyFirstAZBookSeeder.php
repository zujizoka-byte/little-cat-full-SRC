<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookLine;
use App\Models\BookPage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Seeder: "My First A-Z Book"
 *
 * 26 trang (A–Z), mỗi trang 7 dòng.
 * Câu mẫu đơn giản cho trẻ 3–8 tuổi:
 *   This is a/an ...   |  There is a/an ...
 *   I have a/an ...    |  I see a/an ...
 *   I like ...         |  Look at the ...
 *   Here is a/an ...   |  Do you see a/an ...?
 */
class MyFirstAZBookSeeder extends Seeder
{
    public function run(): void
    {
        // Xóa sách cũ nếu đã tồn tại (idempotent)
        Book::withTrashed()->where('slug', 'my-first-a-z-book')->forceDelete();

        $book = Book::create([
            'title'          => 'My First A-Z Book',
            'slug'           => 'my-first-a-z-book',
            'description'    => 'Learn the alphabet with fun sentences and pictures. Perfect for children ages 3–8.',
            'language'       => 'en',
            'target_age_min' => 3,
            'target_age_max' => 8,
            'status'         => 'draft',
        ]);

        foreach ($this->pages() as $sortOrder => $page) {
            $bookPage = BookPage::create([
                'book_id'    => $book->id,
                'sort_order' => $sortOrder,
                'type'       => 'multi_line',
                'letter'     => $page['letter'],
                'color'      => $page['color'],
            ]);

            foreach ($page['lines'] as $lineOrder => $line) {
                BookLine::create([
                    'book_page_id' => $bookPage->id,
                    'sort_order'   => $lineOrder,
                    'text'         => $line['text'],
                    'image_path'   => $line['emoji'],
                    'image_type'   => 'emoji',
                ]);
            }
        }

        $this->command->info("✅ Created: \"{$book->title}\" — 26 pages, 182 lines.");
    }

    // ── Data ─────────────────────────────────────────────────────────────────

    private function pages(): array
    {
        return [
            // ── A ──────────────────────────────────────────────────────────
            [
                'letter' => 'Aa', 'color' => '#e74c3c',
                'lines'  => [
                    ['text' => 'This is an apple.',     'emoji' => '🍎'],
                    ['text' => 'This is an ant.',       'emoji' => '🐜'],
                    ['text' => 'This is an alligator.', 'emoji' => '🐊'],
                    ['text' => 'This is an ax.',        'emoji' => '🪓'],
                    ['text' => 'This is an astronaut.', 'emoji' => '👨‍🚀'],
                    ['text' => 'This is an acorn.',     'emoji' => '🌰'],
                    ['text' => 'This is an airplane.',  'emoji' => '✈️'],
                ],
            ],

            // ── B ──────────────────────────────────────────────────────────
            [
                'letter' => 'Bb', 'color' => '#3498db',
                'lines'  => [
                    ['text' => 'I have a ball.',       'emoji' => '⚽'],
                    ['text' => 'I have a bear.',       'emoji' => '🐻'],
                    ['text' => 'I have a bird.',       'emoji' => '🐦'],
                    ['text' => 'I have a bee.',        'emoji' => '🐝'],
                    ['text' => 'I have a banana.',     'emoji' => '🍌'],
                    ['text' => 'I have a boat.',       'emoji' => '⛵'],
                    ['text' => 'I have a butterfly.',  'emoji' => '🦋'],
                ],
            ],

            // ── C ──────────────────────────────────────────────────────────
            [
                'letter' => 'Cc', 'color' => '#2ecc71',
                'lines'  => [
                    ['text' => 'There is a cake.', 'emoji' => '🎂'],
                    ['text' => 'There is a cat.',  'emoji' => '🐱'],
                    ['text' => 'There is a car.',  'emoji' => '🚗'],
                    ['text' => 'There is a cap.',  'emoji' => '🧢'],
                    ['text' => 'There is a cup.',  'emoji' => '☕'],
                    ['text' => 'There is a cow.',  'emoji' => '🐄'],
                    ['text' => 'There is a can.',  'emoji' => '🥫'],
                ],
            ],

            // ── D ──────────────────────────────────────────────────────────
            [
                'letter' => 'Dd', 'color' => '#9b59b6',
                'lines'  => [
                    ['text' => 'I see a dog.',      'emoji' => '🐶'],
                    ['text' => 'I see a duck.',     'emoji' => '🦆'],
                    ['text' => 'I see a dolphin.',  'emoji' => '🐬'],
                    ['text' => 'I see a drum.',     'emoji' => '🥁'],
                    ['text' => 'I see a deer.',     'emoji' => '🦌'],
                    ['text' => 'I see a diamond.',  'emoji' => '💎'],
                    ['text' => 'I see a donut.',    'emoji' => '🍩'],
                ],
            ],

            // ── E ──────────────────────────────────────────────────────────
            [
                'letter' => 'Ee', 'color' => '#f39c12',
                'lines'  => [
                    ['text' => 'I see an egg.',      'emoji' => '🥚'],
                    ['text' => 'I see an elf.',      'emoji' => '🧝'],
                    ['text' => 'I see an elk.',      'emoji' => '🦌'],
                    ['text' => 'I see an eel.',      'emoji' => '🐍'],
                    ['text' => 'I see an ear.',      'emoji' => '👂'],
                    ['text' => 'I see an engine.',   'emoji' => '⚙️'],
                    ['text' => 'I see an elephant.', 'emoji' => '🐘'],
                ],
            ],

            // ── F ──────────────────────────────────────────────────────────
            [
                'letter' => 'Ff', 'color' => '#1abc9c',
                'lines'  => [
                    ['text' => 'Look at the fish.',    'emoji' => '🐟'],
                    ['text' => 'Look at the fox.',     'emoji' => '🦊'],
                    ['text' => 'Look at the frog.',    'emoji' => '🐸'],
                    ['text' => 'Look at the flower.',  'emoji' => '🌸'],
                    ['text' => 'Look at the fire.',    'emoji' => '🔥'],
                    ['text' => 'Look at the flag.',    'emoji' => '🚩'],
                    ['text' => 'Look at the fruit.',   'emoji' => '🍓'],
                ],
            ],

            // ── G ──────────────────────────────────────────────────────────
            [
                'letter' => 'Gg', 'color' => '#e67e22',
                'lines'  => [
                    ['text' => 'Here is a giraffe.',  'emoji' => '🦒'],
                    ['text' => 'Here is a goat.',     'emoji' => '🐐'],
                    ['text' => 'Here is a gift.',     'emoji' => '🎁'],
                    ['text' => 'Here is a guitar.',   'emoji' => '🎸'],
                    ['text' => 'Here is a gorilla.',  'emoji' => '🦍'],
                    ['text' => 'Here is a grape.',    'emoji' => '🍇'],
                    ['text' => 'Here is a globe.',    'emoji' => '🌍'],
                ],
            ],

            // ── H ──────────────────────────────────────────────────────────
            [
                'letter' => 'Hh', 'color' => '#e74c3c',
                'lines'  => [
                    ['text' => 'I have a hat.',    'emoji' => '🎩'],
                    ['text' => 'I have a horse.',  'emoji' => '🐴'],
                    ['text' => 'I have a hen.',    'emoji' => '🐔'],
                    ['text' => 'I have a hippo.',  'emoji' => '🦛'],
                    ['text' => 'I have a house.',  'emoji' => '🏠'],
                    ['text' => 'I have a heart.',  'emoji' => '❤️'],
                    ['text' => 'I have a hammer.', 'emoji' => '🔨'],
                ],
            ],

            // ── I ──────────────────────────────────────────────────────────
            [
                'letter' => 'Ii', 'color' => '#3498db',
                'lines'  => [
                    ['text' => 'I have an iguana.', 'emoji' => '🦎'],
                    ['text' => 'I have an insect.', 'emoji' => '🦟'],
                    ['text' => 'I have an ice.',    'emoji' => '🧊'],
                    ['text' => 'I have an iron.',   'emoji' => '🪜'],
                    ['text' => 'I have an igloo.',  'emoji' => '🛖'],
                    ['text' => 'I have an island.', 'emoji' => '🏝️'],
                    ['text' => 'I have an ink.',    'emoji' => '🖊️'],
                ],
            ],

            // ── J ──────────────────────────────────────────────────────────
            [
                'letter' => 'Jj', 'color' => '#e91e63',
                'lines'  => [
                    ['text' => 'That is a jar.',    'emoji' => '🫙'],
                    ['text' => 'That is a jam.',    'emoji' => '🍓'],
                    ['text' => 'That is a juice.',  'emoji' => '🧃'],
                    ['text' => 'That is a jacket.', 'emoji' => '🧥'],
                    ['text' => 'That is a jeep.',   'emoji' => '🚙'],
                    ['text' => 'That is a jelly.',  'emoji' => '🍮'],
                    ['text' => 'That is a jug.',    'emoji' => '🫗'],
                ],
            ],

            // ── K ──────────────────────────────────────────────────────────
            [
                'letter' => 'Kk', 'color' => '#00bcd4',
                'lines'  => [
                    ['text' => 'I see a kite.',     'emoji' => '🪁'],
                    ['text' => 'I see a key.',      'emoji' => '🔑'],
                    ['text' => 'I see a king.',     'emoji' => '👑'],
                    ['text' => 'I see a koala.',    'emoji' => '🐨'],
                    ['text' => 'I see a kitten.',   'emoji' => '🐱'],
                    ['text' => 'I see a kettle.',   'emoji' => '🫖'],
                    ['text' => 'I see a kangaroo.', 'emoji' => '🦘'],
                ],
            ],

            // ── L ──────────────────────────────────────────────────────────
            [
                'letter' => 'Ll', 'color' => '#8bc34a',
                'lines'  => [
                    ['text' => 'Look at the lion.',    'emoji' => '🦁'],
                    ['text' => 'Look at the leaf.',    'emoji' => '🍃'],
                    ['text' => 'Look at the lamp.',    'emoji' => '💡'],
                    ['text' => 'Look at the lemon.',   'emoji' => '🍋'],
                    ['text' => 'Look at the lizard.',  'emoji' => '🦎'],
                    ['text' => 'Look at the lobster.', 'emoji' => '🦞'],
                    ['text' => 'Look at the ladder.',  'emoji' => '🪜'],
                ],
            ],

            // ── M ──────────────────────────────────────────────────────────
            [
                'letter' => 'Mm', 'color' => '#ff9800',
                'lines'  => [
                    ['text' => 'I like a monkey.',    'emoji' => '🐵'],
                    ['text' => 'I like a mouse.',     'emoji' => '🐭'],
                    ['text' => 'I like a mango.',     'emoji' => '🥭'],
                    ['text' => 'I like the moon.',    'emoji' => '🌙'],
                    ['text' => 'I like milk.',        'emoji' => '🥛'],
                    ['text' => 'I like a mushroom.',  'emoji' => '🍄'],
                    ['text' => 'I like a map.',       'emoji' => '🗺️'],
                ],
            ],

            // ── N ──────────────────────────────────────────────────────────
            [
                'letter' => 'Nn', 'color' => '#9c27b0',
                'lines'  => [
                    ['text' => 'Here is a nest.',     'emoji' => '🪺'],
                    ['text' => 'Here is a nose.',     'emoji' => '👃'],
                    ['text' => 'Here is a needle.',   'emoji' => '🪡'],
                    ['text' => 'Here is a nut.',      'emoji' => '🥜'],
                    ['text' => 'Here is a noodle.',   'emoji' => '🍜'],
                    ['text' => 'Here is a notebook.', 'emoji' => '📓'],
                    ['text' => 'Here is a nurse.',    'emoji' => '👩‍⚕️'],
                ],
            ],

            // ── O ──────────────────────────────────────────────────────────
            [
                'letter' => 'Oo', 'color' => '#ff5722',
                'lines'  => [
                    ['text' => 'I have an orange.',   'emoji' => '🍊'],
                    ['text' => 'I have an owl.',      'emoji' => '🦉'],
                    ['text' => 'I have an octopus.',  'emoji' => '🐙'],
                    ['text' => 'I have an otter.',    'emoji' => '🦦'],
                    ['text' => 'I have an olive.',    'emoji' => '🫒'],
                    ['text' => 'I have an onion.',    'emoji' => '🧅'],
                    ['text' => 'I have an ostrich.',  'emoji' => '🦚'],
                ],
            ],

            // ── P ──────────────────────────────────────────────────────────
            [
                'letter' => 'Pp', 'color' => '#f06292',
                'lines'  => [
                    ['text' => 'I see a pig.',      'emoji' => '🐷'],
                    ['text' => 'I see a panda.',    'emoji' => '🐼'],
                    ['text' => 'I see a penguin.',  'emoji' => '🐧'],
                    ['text' => 'I see a pizza.',    'emoji' => '🍕'],
                    ['text' => 'I see a peach.',    'emoji' => '🍑'],
                    ['text' => 'I see a pear.',     'emoji' => '🍐'],
                    ['text' => 'I see a parrot.',   'emoji' => '🦜'],
                ],
            ],

            // ── Q ──────────────────────────────────────────────────────────
            [
                'letter' => 'Qq', 'color' => '#7b1fa2',
                'lines'  => [
                    ['text' => 'Here is a queen.',         'emoji' => '👸'],
                    ['text' => 'Here is a quail.',         'emoji' => '🐦'],
                    ['text' => 'Here is a quilt.',         'emoji' => '🛏️'],
                    ['text' => 'Do you have a question?',  'emoji' => '❓'],
                    ['text' => 'Do you like quiet time?',  'emoji' => '🤫'],
                    ['text' => 'I see a quarter.',         'emoji' => '🪙'],
                    ['text' => 'Look at the quiz.',        'emoji' => '📝'],
                ],
            ],

            // ── R ──────────────────────────────────────────────────────────
            [
                'letter' => 'Rr', 'color' => '#c0392b',
                'lines'  => [
                    ['text' => 'I see a rabbit.',   'emoji' => '🐰'],
                    ['text' => 'I see a rose.',     'emoji' => '🌹'],
                    ['text' => 'I see a rainbow.',  'emoji' => '🌈'],
                    ['text' => 'I see a robot.',    'emoji' => '🤖'],
                    ['text' => 'I see a rocket.',   'emoji' => '🚀'],
                    ['text' => 'I see a ring.',     'emoji' => '💍'],
                    ['text' => 'I see a rice.',     'emoji' => '🍚'],
                ],
            ],

            // ── S ──────────────────────────────────────────────────────────
            [
                'letter' => 'Ss', 'color' => '#27ae60',
                'lines'  => [
                    ['text' => 'There is a snake.',      'emoji' => '🐍'],
                    ['text' => 'There is a star.',       'emoji' => '⭐'],
                    ['text' => 'There is a sun.',        'emoji' => '☀️'],
                    ['text' => 'There is a strawberry.', 'emoji' => '🍓'],
                    ['text' => 'There is a sheep.',      'emoji' => '🐑'],
                    ['text' => 'There is a ship.',       'emoji' => '🚢'],
                    ['text' => 'There is a spider.',     'emoji' => '🕷️'],
                ],
            ],

            // ── T ──────────────────────────────────────────────────────────
            [
                'letter' => 'Tt', 'color' => '#16a085',
                'lines'  => [
                    ['text' => 'Look at the tiger.',    'emoji' => '🐯'],
                    ['text' => 'Look at the turtle.',   'emoji' => '🐢'],
                    ['text' => 'Look at the train.',    'emoji' => '🚂'],
                    ['text' => 'Look at the tree.',     'emoji' => '🌳'],
                    ['text' => 'Look at the tomato.',   'emoji' => '🍅'],
                    ['text' => 'Look at the trumpet.',  'emoji' => '🎺'],
                    ['text' => 'Look at the tractor.',  'emoji' => '🚜'],
                ],
            ],

            // ── U ──────────────────────────────────────────────────────────
            [
                'letter' => 'Uu', 'color' => '#2980b9',
                'lines'  => [
                    ['text' => 'I have an umbrella.', 'emoji' => '☂️'],
                    ['text' => 'I have a unicorn.',   'emoji' => '🦄'],
                    ['text' => 'I have a ukulele.',   'emoji' => '🎸'],
                    ['text' => 'I have a uniform.',   'emoji' => '👔'],
                    ['text' => 'I have an urn.',      'emoji' => '🏺'],
                    ['text' => 'Do you see up?',      'emoji' => '☝️'],
                    ['text' => 'Look at the universe.', 'emoji' => '🌌'],
                ],
            ],

            // ── V ──────────────────────────────────────────────────────────
            [
                'letter' => 'Vv', 'color' => '#8e44ad',
                'lines'  => [
                    ['text' => 'I see a van.',        'emoji' => '🚐'],
                    ['text' => 'I see a violin.',     'emoji' => '🎻'],
                    ['text' => 'I see a volcano.',    'emoji' => '🌋'],
                    ['text' => 'I see a vest.',       'emoji' => '🦺'],
                    ['text' => 'I like vegetables.',  'emoji' => '🥦'],
                    ['text' => 'I see a vulture.',    'emoji' => '🦅'],
                    ['text' => 'Here is a vase.',     'emoji' => '💐'],
                ],
            ],

            // ── W ──────────────────────────────────────────────────────────
            [
                'letter' => 'Ww', 'color' => '#1565c0',
                'lines'  => [
                    ['text' => 'Look at the whale.',       'emoji' => '🐳'],
                    ['text' => 'Look at the wolf.',        'emoji' => '🐺'],
                    ['text' => 'Look at the watermelon.',  'emoji' => '🍉'],
                    ['text' => 'Look at the watch.',       'emoji' => '⌚'],
                    ['text' => 'Look at the worm.',        'emoji' => '🪱'],
                    ['text' => 'Look at the wheel.',       'emoji' => '🎡'],
                    ['text' => 'Look at the window.',      'emoji' => '🪟'],
                ],
            ],

            // ── X ──────────────────────────────────────────────────────────
            [
                'letter' => 'Xx', 'color' => '#37474f',
                'lines'  => [
                    ['text' => 'I see an x-ray.',    'emoji' => '🩻'],
                    ['text' => 'I have a xylophone.', 'emoji' => '🎵'],
                    ['text' => 'Look at the ox.',    'emoji' => '🐂'],
                    ['text' => 'Here is a box.',     'emoji' => '📦'],
                    ['text' => 'I see a fox.',       'emoji' => '🦊'],
                    ['text' => 'I like to mix.',     'emoji' => '🥣'],
                    ['text' => 'Do you see wax?',    'emoji' => '🕯️'],
                ],
            ],

            // ── Y ──────────────────────────────────────────────────────────
            [
                'letter' => 'Yy', 'color' => '#f9a825',
                'lines'  => [
                    ['text' => 'Look at the yak.',    'emoji' => '🐃'],
                    ['text' => 'I have a yo-yo.',     'emoji' => '🪀'],
                    ['text' => 'I like yogurt.',      'emoji' => '🫙'],
                    ['text' => 'I have yarn.',        'emoji' => '🧶'],
                    ['text' => 'I see a yard.',       'emoji' => '🌿'],
                    ['text' => 'Do you yawn?',        'emoji' => '😪'],
                    ['text' => 'I like yellow.',      'emoji' => '💛'],
                ],
            ],

            // ── Z ──────────────────────────────────────────────────────────
            [
                'letter' => 'Zz', 'color' => '#00897b',
                'lines'  => [
                    ['text' => 'Look at the zebra.',   'emoji' => '🦓'],
                    ['text' => 'I see a zoo.',         'emoji' => '🦁'],
                    ['text' => 'I have a zipper.',     'emoji' => '🤐'],
                    ['text' => 'I like zucchini.',     'emoji' => '🥒'],
                    ['text' => 'I see zero.',          'emoji' => '0️⃣'],
                    ['text' => 'Do you like the zoo?', 'emoji' => '🐘'],
                    ['text' => 'Here is a zigzag.',    'emoji' => '⚡'],
                ],
            ],
        ];
    }
}
