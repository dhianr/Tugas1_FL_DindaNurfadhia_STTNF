<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    private $genres = [
        [
            'id' => '1',
            'name'=> 'Fiction',
            'description'=> 'A Literaly word based on the imagination and not necessarily on fact.'
        ],
        [
            'id' => '2',
            'name'=> 'Non Fiction',
            'description'=> 'A Literaly word based on the fact and real event.'
        ],
        [
            'id' => '3',
            'name'=> 'Science Fiction',
            'description'=> 'a Genre that deals with imaginative futuristic concept.'
        ],
        [
            'id' => '4',
            'name'=> 'Comedy',
            'description'=> 'a genre that makes people laugh through funny situations, characters, or jokes..'
        ],
        [
            'id' => '5',
            'name'=> 'Mistery',
            'description'=> 'A Genre where a central crime or puzzle solved through clues and investigation.'
        ],
        [
            'id' => '6',
            'name'=> 'Psychological Realism',
            'description'=> 'a Genre focused on the internal motives, thoughts and complex mental state of characters'
        ],
    ];

    public function getGenres(){
        return $this->genres;
    }
}
