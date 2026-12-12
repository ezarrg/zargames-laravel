<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            ['neon-requiem','Neon Requiem','Die once. Remember everything.','A neon-noir action RPG set in a rain-soaked megacity where every death rewrites the streets around you. Chain memory fragments to unlock weapons that never existed in your last life.','Action RPG','PC,PS5,XBOX','Hollow Lantern','Hollow Lantern','2024-09-12',429000,25,9.1,'#d4ff3f','#0b0d10',1],
            ['pale-orbit','Pale Orbit','Silence is the only cargo worth hauling.','A slow-burn survival sim aboard a decaying orbital freighter. Manage oxygen, negotiate with stowaways, and decide which memories to jettison before the drift begins.','Survival','PC','Quiet Signal','Quiet Signal','2023-11-03',189000,0,8.6,'#7fd1ff','#0a1420',1],
            ['tidebreaker','Tidebreaker','The sea keeps what it takes.','A hand-painted metroidvania about a lighthouse keeper diving into a flooded kingdom. Currents bend time; every shipwreck hides a family secret.','Metroidvania','PC,SWITCH','Salt & Ember','Salt & Ember','2024-02-22',279000,15,8.9,'#5fffc1','#04120e',0],
            ['iron-choir','Iron Choir','Every note is a wound.','A brutalist rhythm-strategy hybrid where you command a cathedral of war machines by conducting hymns. Miss a beat and the choir turns on you.','Rhythm Strategy','PC,PS5','Cathedral Static','Cathedral Static','2024-06-18',349000,20,8.4,'#ff6b4a','#1a0806',1],
            ['dust-accord','Dust Accord','Sign nothing you cannot burn.','A political CRPG set in a collapsing desert republic. Every treaty is a weapon; every ally is a future enemy. Forty endings, none of them clean.','CRPG','PC','Long Table','Long Table','2023-08-09',459000,30,9.3,'#ffd36e','#1a1204',1],
            ['glass-heirloom','Glass Heirloom','Inheritance is a haunted house.','A first-person gothic mystery about returning to a family estate where the furniture remembers. Solve hauntings by rearranging memory, not rooms.','Mystery','PC,PS5,XBOX','Vellum House','Vellum House','2024-10-31',329000,10,8.7,'#c9a7ff','#100a1a',0],
            ['paper-siege','Paper Siege','Fold. Deploy. Betray.','A tactical roguelike played entirely with folded paper armies. Terrain is origami; strategy is geometry; friendship is temporary.','Tactical Roguelike','PC,SWITCH','Foldwork','Foldwork','2023-05-14',199000,0,8.2,'#ffb3d9','#1a0a12',0],
            ['signal-fathom','Signal Fathom','The deep is listening.','A submarine horror game about tracing a distress call through bioluminescent trenches. Your sonar is your only map, and something is answering it.','Horror','PC,PS5','Trench Audio','Trench Audio','2024-07-07',259000,0,8.8,'#3affd9','#02140f',0],
            ['hollow-market','Hollow Market','Everything has a price. Even you.','A trading sim in a bazaar that exists between worlds. Buy curses, sell memories, and try not to become inventory.','Simulation','PC','Open Stall','Open Stall','2023-12-01',219000,35,8.1,'#ffcf3a','#1a1300',0],
            ['skyline-oxide','Skyline Oxide','Build up. Breathe down.','A city-builder where pollution is a resource and every skyscraper steals air from the district below. Balance ambition against breath.','City Builder','PC','Terrace Works','Terrace Works','2024-04-19',399000,15,8.5,'#9eff6e','#0a1a05',1],
            ['velvet-static','Velvet Static','Turn it up until it hurts.','A narrative music game about a pirate radio station broadcasting from a collapsing tower. Play the songs, keep the signal alive, choose who hears it.','Narrative','PC,SWITCH','Low Band','Low Band','2024-01-26',179000,0,8.3,'#ff8fbf','#1a0a12',0],
            ['emberwright','Emberwright','Forge what the world forgot.','A crafting adventure about a blacksmith who repairs broken legends. Every blade you reforge restores a lost story to the world.','Adventure','PC,PS5,XBOX','Anvil Chorus','Anvil Chorus','2023-09-30',309000,20,8.9,'#ffa54a','#1a0e04',1],
        ];

        Schema::disableForeignKeyConstraints();
        DB::table('games')->delete();
        Schema::enableForeignKeyConstraints();

        foreach ($games as $g) {
            Game::create([
                'slug' => $g[0],
                'title' => $g[1],
                'tagline' => $g[2],
                'description' => $g[3],
                'genre' => $g[4],
                'platform' => $g[5],
                'developer' => $g[6],
                'publisher' => $g[7],
                'release_date' => $g[8],
                'price' => $g[9],
                'discount_percent' => $g[10],
                'rating' => $g[11],
                'accent' => $g[12],
                'accent2' => $g[13],
                'featured' => (bool) $g[14],
            ]);
        }
    }
}
