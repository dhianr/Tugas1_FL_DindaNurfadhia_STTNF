<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    private $authors = [
        [
            'id' => '1',
            'name' => 'Tere Liye',
            'photo' => 'tereliye.jpg',
            'bio' => 'Indonesian novelist and writer. best known of the Bumi Bulan Series.'
        ],
        [
            'id' => '2',
            'name' => 'Leila S. Chudori',
            'photo' => 'leila.jpg',
            'bio' => 'Is a Highly prominent Indonesian journalist and author.'
        ],
        [
            'id' => '3',
            'name' => 'Edgar Allan Poe',
            'photo' => 'edgar.jpg',
            'bio' => 'American writer and poet, who is best known for his tales involving mystery.'
        ],
        [
            'id' => '4',
            'name' => 'Pramoedya Ananta Toer',
            'photo' => 'pram.jpg',
            'bio' => 'Indonesian novelist and writer, the most prolific and globally recognized authors.'
        ],
        [
            'id' => '5',
            'name' => 'Fyodor Dostoevsky',
            'photo' => 'fyodor.jpg',
            'bio' => 'A Russian philosopher, novelist, short story writer, essayist and journalist.'
        ],
    ];

    public function getAuthors(){
        return $this->authors;
    }
}
